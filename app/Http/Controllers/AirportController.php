<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\TimeZone;
use Validator, DB, Auth;
use App\Models\Admin\Delay;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Country;
use App\Models\Admin\Aircraft;
use App\Models\Admin\SubFleet;
use App\Models\AirportTerminal;
use App\Models\TerminalDistance;
use App\Models\Admin\AircraftType;


use App\Models\Admin\OtherOperator;
use App\Services\EmployeePermissionService;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Auth as FacadesAuth;

use function Laravel\Prompts\select;
use Yajra\DataTables\Facades\DataTables;

class AirportController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index(Request $request)
    {
        // $countries = \App\Models\Admin\Country::all();
        // foreach ($countries as $key => $country) {
        //     $temp_timezones = DB::table('temp_timezone')
        //             ->where('country_code', $country->iso_code)
        //             ->get();
        //     if (isset($temp_timezones) && count($temp_timezones) > 0) {
        //         foreach ($temp_timezones as $key => $temp_timezone) {
        //             TimeZone::create([
        //                 'country_id'    =>  $country->id,
        //                 'timezone'      =>  $temp_timezone->timezone,
        //                 'gmt_offset'    =>  $temp_timezone->gmt_offset,
        //                 'dst_offset'    =>  $temp_timezone->dst_offset,
        //                 'raw_offset'    =>  $temp_timezone->raw_offset
        //             ]);
        //         }
        //     }
        // }

        // $airports = Airport::all();
        // foreach ($airports as $key => $airport) {
        //     $tz = TimeZone::where('timezone',$airport->tz_database_time_zone)->first();
        //     if (!empty($tz)) {
        //         $airport->update([
        //             'timezone_id'   =>  $tz->id,
        //         ]);
        //     }
        // }

        // die();
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        $authEmployeeId = FacadesAuth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        if (!$request->ajax()) {
            // Save User Page Visit Activity

            $module = Module::where('name', 'Airports')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => $request->path(),
            ]);
        }


        if ($request->ajax()) {
            $instance = Airport::query()
                ->whereIn('id', $AuthEmployeeAirportIds)->with('airportTerminals')
                ->orderBy('name', 'ASC');

            // if ($request->has('filter_status')) {
            //     $instance->whereStatus($request->get('filter_status'));
            // }else {
            // }
            $instance->where('handling_airport', 1);

            // Save User Page Visit Activity

            $module = Module::where('name', 'Hanling Airport')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'admin/airports/handling-airports',
            ]);



            return DataTables::of($instance)
                ->addIndexColumn()
                ->editColumn('iata_code', function ($row) {
                    return $row->iata_code ?: '--';
                })
                ->editColumn('icao_code', function ($row) {
                    return $row->icao_code ?: '--';
                })
                ->editColumn('city', function ($row) {
                    return $row->city ?: '--';
                })
                ->editColumn('city', function ($row) {
                    return $row->city ?: '--';
                })
                ->editColumn('timezone', function ($row) {
                    //                    $timezone = "--";
                    //                    if ($row->timezone) {
                    //                        $timezone = "UTC " . decimalToTime($row->timezone);
                    //                    }
                    //                    return $timezone;

                    $timezone = "--";
                    if ($row->timezone) {
                        $timezone = decimalToTime($row->timezone);
                        if ($timezone > 0) {
                            $timezone = '+' . $timezone;
                        }
                        $timezone = "UTC " . $timezone;
                    }
                    return $timezone;
                })
                ->addColumn('country', function ($row) {
                    return $row?->country?->name ?: '--';
                })
                ->addColumn('terminals', function ($row) {
                    $airportTerminals = $row->airportTerminals; // Adjust this based on your actual data source
                    return view('pages.apps.airport.partials.airport_terminsal', compact('airportTerminals'))->render();
                })
                ->addColumn('handling_airports', function ($row) {
                    if ($row->handling_airport) {
                        return '✔️';
                    } else {
                        return '<div class="text-center">
                               ❌
                            </div>';
                    }
                })
                ->addColumn('staff_locations', function ($row) {

                    if ($row->staff_locations == 'Active') {
                        return '✔️';
                    } else {
                        return '<div class="text-center">
                               ❌
                            </div>';
                    }
                })
                ->addColumn('flight_watch', function ($row) {
                    if ($row->flight_watch == 1) {
                        return '✔️';
                    } else {
                        return '<div class="text-center">
                                 ❌
                                </div>';
                    }
                })
                ->addColumn('email_fordwarding', function ($row) {
                    if ($row->stop_emails == 1) {
                        return '<div class="text-center">
                                 ❌
                                </div>';
                    } else {
                        return '✔️';
                    }
                })
                ->addColumn('actions', function ($row) {
                    $buttons = [];

                    // Collect buttons into array (without rounded classes first)
                    if (auth()->user()->can('Hanling Airport Edit')) {
                        $buttons[] = '<button type="button" data-id="' . $row->id . '" href="' . route('admin.airport.editAirportForm', $row->id) . '" data-title="' . $row->name . '" class="editBtn h-25px text-nowrap editAirportBtn w-65px">Edit</button>';
                    }

                    if (auth()->user()->can('Hanling Airport Create')) {
                        $buttons[] = '<button type="button" class="blueBtn h-25px text-nowrap airportTerminal" data-id="' . $row->id . '" airport-name="' . $row->name . '">Edit Terminal</button>';
                    }

                    if (auth()->user()->can('Handling Airport Licenses Approvals')) {
                        $buttons[] = '<button type="button" class="greenBtn h-25px text-nowrap licenseApprovalBtn"
                         data-id="' . $row->id . '"
                         data-iata="' . $row->iata_code . '">Licenses & Approvals</button>';
                    }

                    if (auth()->user()->can('Hanling Airport Delete')) {
                        $buttons[] = '<button type="button" class="removeBtn h-25px removeHandlingAirport btn-disable text-nowrap w-65px" data-url="' . route('admin.airport.remove_handling') . '" data-id="' . $row->id . '">Remove</button>';
                    }

                    // Apply rounded classes
                    $count = count($buttons);
                    if ($count === 1) {
                        $buttons[0] = str_replace('class="', 'class="rounded ', $buttons[0]);
                    } elseif ($count > 1) {
                        $buttons[0] = str_replace('class="', 'class="rounded-start ', $buttons[0]);
                        $buttons[$count - 1] = str_replace('class="', 'class="rounded-end ', $buttons[$count - 1]);
                    }

                    // Build final HTML
                    $actions = '<div class="btn-group btn-group-sm" role="group">' . implode('', $buttons) . '</div>';

                    return $actions;
                })
                ->filterColumn('country', function ($query, $keyword) {
                    $query->whereHas("country", function ($q) use ($keyword) {
                        $q->where("name", $keyword);
                    });
                })
                ->rawColumns(['terminals', 'handling_airports', 'staff_locations', 'flight_watch', 'email_fordwarding', 'actions'])
                ->make();
        }

        // $airports = Airport::query()->select('id', 'name')->where('staff_locations', 'Inactive')->where('status', 'Active')->limit(59)->get();
        $airports = Airport::whereIn('id',$AuthEmployeeAirportIds)->where('handling_airport', 1)->get();

        return view('pages.apps.airport.index', compact('airports','AuthEmployeeAirportIds'));
    }

    public function handling_airline(Request $request)
    {
        if ($request->ajax()) {

            // Save User Page Visit Activity

            $module = Module::where('name', 'Hanling Airlines')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'admin/airports/handling-airlines',
            ]);

            $authEmployeeId = FacadesAuth::user()?->employee()?->first()?->id ?? null;
            $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);
            $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


            $instance = Airline::query()->whereIn('id', $AuthEmployeeAirlineIds)->orderBy('name', 'asc');
            $h_airports = Airport::with('airportTerminals')->select('id', 'iata_code')->whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->orderBy('iata_code', 'ASC')->get();

            return DataTables::of($instance)
                ->addIndexColumn()
                ->addColumn('picture', function ($row) {
                    $image_path = ($row->picture) ? asset('storage/airline_img/' . $row->picture) : asset('storage/airline_img/no_logo.png');
                    return '<td data-sort="' . $row->name . '">
                    <div class="btn-group btn-group-sm" role="group">
                        <a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id, 'mode' => 'edit']) . '">
                            <img src="' . $image_path . '" alt="' . $row->name . '" style="max-width: 80px; max-height: 28px;" data-bs-toggle="tooltip" data-bs-placement="right"
                                        data-bs-custom-class="custom-tooltip" data-bs-title="' . $row->name . '"/>
                        </a>
                    </div>
                </td>';
                })

                ->addColumn('name', function ($row) {
                    $icao = !empty($row->icao) ? $row->icao : ' ';
                    $iata = !empty($row->iata) ? $row->iata : ' ';

                    $icao = '<div style="width:30px!important">' . $icao . '</div>|&nbsp;';
                    $iata = '<div style="width:20px!important">' . $iata . '</div>|&nbsp;';

                    $name = !empty($row->name) ? $row->name : '--';

                    $name = $iata . $icao . $name;
                    //                    $name =  $icao. $iata . $name;

                    return '<a href="' . route('admin.airline-list.index', ['id' => $row->id]) . '" style="display: flex; align-items: center;" target="_blank">' . $name . '</a>';
                })
                ->addColumn('h_airports', function ($row) use ($h_airports) {
                    $handling_airports = [];


                    foreach ($h_airports as $h_airport) {
                        $chkboxes = "";
                        if (isset($h_airport->airportTerminals) && count($h_airport->airportTerminals) > 0) {
                            $airline = $row;
                            $airportTerminals = $h_airport->airportTerminals;
                            $handling_airports[] = view('pages.apps.airport.partials.airport_terminals_checkboxes', compact('h_airport', 'airportTerminals', 'airline'))->render();
                        } else {
                            $hAirports = $row->airlineHandlingAirports;

                            $airportAssigned = $hAirports->contains('airport_id', $h_airport->id);

                            $isChecked = $airportAssigned ? 'checked' : '';
                            if ($isChecked == "checked") {
                                $chkboxes .= '<div style="margin-bottom: 0px;">';

                                $chkboxes .= '<input type="checkbox" ' . $isChecked . ' disabled class="form-check-input" airline="' . $row->id . '" readonly value="' . $h_airport->id . '" style="width:1.25rem;height: 1.25rem;margin-right: 0.5rem;margin-left: 4px;">';

                                $chkboxes .= '</div>';
                            }

                            $handling_airports[] = $chkboxes;
                        }
                    }

                    return $handling_airports;
                })
                ->rawColumns(['name', 'h_airports', 'picture'])
                ->make(true);
        }
    }

    /*public function all_airports(Request $request)
    {
        if ($request->ajax()) {
            $columns = [
                0 => 'id', // Assuming the primary key is 'id'
                1 => 'name',
                2 => 'iata_code',
                3 => 'icao_code',
                4 => 'local_code',
                5 => 'elevation_ft',
                6 => 'city',
                7 => 'country', // Assuming you have a relation for country
                8 => 'timezone',
            ];

            $instance = Airport::query();

            // Apply search filter if any
            if ($search = $request->input('search.value')) {
                $instance->where(function($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                          ->orWhere('iata_code', 'like', "%{$search}%")
                          ->orWhere('icao_code', 'like', "%{$search}%")
                          ->orWhere('local_code', 'like', "%{$search}%")
                          ->orWhere('city', 'like', "%{$search}%")
                          ->orWhereHas('country', function($q) use ($search) {
                              $q->where('name', 'like', "%{$search}%");
                          })
                          ->orWhere('timezone', 'like', "%{$search}%");
                });
            }

            // Apply ordering
            if ($request->has('order')) {
                $orderColumnIndex = $request->input('order.0.column');
                $orderDirection = $request->input('order.0.dir');
                $orderColumn = $columns[$orderColumnIndex];

                $instance->orderBy($orderColumn, $orderDirection);
            }

            return DataTables::of($instance)
                ->addIndexColumn()
                ->editColumn('city', function ($row) {
                    return $row->city ?: '--';
                })
                ->editColumn('timezone', function ($row) {
                    $timezone = "--";
                    if ($row->timezone) {
                        $timezone = "UTC " . decimalToTime($row->timezone);
                    }
                    return $timezone;
                })
                ->addColumn('country', function ($row) {
                    return $row->country?->name ?: '--';
                })
                ->addColumn('actions', function ($row) {
                    $actions = '<div class="btn-group btn-group-sm" role="group">
                                    <button type="button" data-id="'.$row->id.'" href="'.route('admin.airport.editAirportForm', $row->id).'" data-title="'.$row->name.'" class="rounded-start greenBtn p-2 text-nowrap editAirport">Edit</button>
                                    <button type="button" class="deleteBtn deleteAirport btn-disable p-2 text-nowrap rounded-end" data-url="'.route('admin.airport.deleteAirport').'" data-id="'.$row->id.'">Delete</button>
                                </div>';

                    return $actions;
                })
                ->rawColumns(['name', 'city', 'timezone', 'country', 'actions'])
                ->make(true);
        }
    }*/

    public function all_airports(Request $request)
    {
        if ($request->ajax()) {
            // Use eager loading to reduce the number of queries
            $instance = Airport::with('country')->newQuery();

            // Save User Page Visit Activity

            $module = Module::where('name', 'All Airport')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'admin/airports/all-airports',
            ]);

            return DataTables::of($instance)
                ->addColumn('sel', function ($row) {
                    return '<input type="checkbox" class="aa-select-checkbox" value="' . $row->id . '">';
                })
                ->addIndexColumn()
                ->editColumn('city', function ($row) {
                    return $row->city ?: '--';
                })
                ->editColumn('timezone', function ($row) {
                    $timezone = "--";
                    if ($row->timezone) {
                        $timezone = decimalToTime($row->timezone);
                        if ($timezone > 0) {
                            $timezone = '+' . $timezone;
                        }
                        $timezone = "UTC " . $timezone;
                    }
                    return $timezone;
                })
                ->addColumn('country', function ($row) {
                    return $row->country?->name ?: '--';
                })
                ->filter(function ($query) use ($request) {
                    if ($request->has('search') && !empty($request->input('search')['value'])) {
                        $search = $request->input('search')['value'];
                        $query->where(function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%")
                                ->orWhere('iata_code', 'like', "%{$search}%")
                                ->orWhere('icao_code', 'like', "%{$search}%")
                                ->orWhere('local_code', 'like', "%{$search}%")
                                ->orWhere('city', 'like', "%{$search}%")
                                ->orWhere('timezone', 'like', "%{$search}%")
                                ->orWhereHas('country', function ($q) use ($search) {
                                    $q->where('name', 'like', '%' . $search . '%');
                                });
                        });
                    }
                })
                ->addColumn('actions', function ($row) {
                    $actions = '<div class="btn-group btn-group-sm" role="group">';

                    if (auth()->user()->can('All Airport Edit')) {
                        $actions .= '<button type="button" data-id="' . $row->id . '" href="' . route('admin.airport.editAirportForm', $row->id) . '" data-title="' . $row->name . '" class="rounded-start editBtn text-nowrap editAirport w-45px">Edit</button>';
                    }

                    if (auth()->user()->can('All Airport Delete')) {
                        $actions .= '<button type="button" class="deleteBtn deleteAirport btn-disable text-nowrap rounded-end w-45px" data-url="' . route('admin.airport.deleteAirport') . '" data-id="' . $row->id . '">Delete</button>';
                    }

                    $actions .= '</div>';

                    return $actions;
                })
                ->rawColumns(['sel', 'name', 'city', 'timezone', 'country', 'actions'])
                ->make(true);
        }
    }

    public function editAirportForm($id)
    {
        $airport = Airport::where('id', $id)->first();
        $countries = \App\Models\Admin\Country::all();
        $timezones = TimeZone::all();
        $data = [
            'airport' => $airport,
            'countries' => $countries,
            'timezones' => $timezones,
        ];
        return view('pages.apps.airport.partials.edit_airport_form', $data);
    }

    public function updateAirportData(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'id' => ['required', 'integer'],
            'name' => ['required'],
            'iata_code' => [
                'nullable',
                'string',
                'size:3',
                'regex:/^[A-Z]+$/',
                'uppercase',
            ],
            'icao_code' => [
                'required',
                'string',
                'size:4',
                'regex:/^[A-Z]+$/',
                'uppercase',
            ],
            'local_code' => [
                'nullable',
                'string',
                'size:4',
                'uppercase',
                function ($attribute, $value, $fail) {
                    if ($value && !preg_match('/^[A-Z0-9]+$/', $value)) {
                        $fail('LID must be alphanumeric and uppercase.');
                    }
                    if ($value && ctype_digit($value)) {
                        $fail('LID cannot be entirely numeric.');
                    }
                },
            ],

        ], [
            'iata_code.size' => 'IATA  must be exactly 3 letters.',
            'iata_code.regex' => 'IATA  must contain only uppercase letters (A-Z).',
            'iata_code.uppercase' => 'IATA  must be in uppercase.',
            'icao_code.required' => 'ICAO  is mandatory.',
            'icao_code.size' => 'ICAO  must be exactly 4 letters.',
            'icao_code.regex' => 'ICAO  must contain only uppercase letters (A-Z).',
            'icao_code.uppercase' => 'ICAO  must be in uppercase.',
            'local_code.size' => 'LID must be exactly 4 letters.',
            'local_code.uppercase' => 'LID must be in uppercase.',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                Flasher::addError($error[0]);
                return redirect()->back()->withInput();
                // return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg = "";
        $reply = 0;
        $data = [];
        DB::beginTransaction();
        try {
            $airport = Airport::where('id', $request->id)->first();
            if (!empty($airport)) {
                $tz_database_time_zone = $airport->tz_database_time_zone;
                $timezone = $airport->timezone;
                if ($request->timezone_id != "") {
                    $tz = TimeZone::where('id', $request->timezone_id)->first();
                    if (!empty($tz)) {
                        $tz_database_time_zone = $tz->timezone;
                        $timezone = $tz->gmt_offset;
                    }
                }
                // Save User Activity Here
                $OldCountry = Country::where('id', $airport->country_id)->first();

                $oldValues = [
                    'Name' => isset($airport->name) && $airport->name != null ? $airport->name : 'N/A',
                    'IATA' => isset($airport->iata_code) && $airport->iata_code != null ? $airport->iata_code : 'N/A',
                    'ICAO' => isset($airport->icao_code) && $airport->icao_code != null ? $airport->icao_code : 'N/A',
                    'LID' => isset($airport->local_code) && $airport->local_code != null ? $airport->local_code : 'N/A',
                    'Elevation' => isset($airport->elevation_ft) && $airport->elevation_ft != null ? $airport->elevation_ft : 'N/A',
                    'Country' => isset($OldCountry) && $OldCountry != null ? $OldCountry->name : 'N/A',
                    'CITY' => isset($airport->city) && $airport->city != null ? $airport->city : 'N/A',
                    'Latitude' => isset($airport->latitude) && $airport->latitude != null ? $airport->latitude : 'N/A',
                    'Longitude' => isset($airport->longitude) && $airport->longitude != null ? $airport->longitude : 'N/A',
                    'Time-Zone' => isset($airport->tz_database_time_zone) && $airport->tz_database_time_zone != null ? $airport->tz_database_time_zone : 'N/A',
                    'Handling Airport' => isset($airport->handling_airport) && $airport->handling_airport != null && $airport->handling_airport ? '✅' : '❌',
                    'Operated' => isset($airport->operated) && $airport->operated != null && $airport->operated ? '✅' : '❌',
                    'Flight Watch' => isset($airport->flight_watch) && $airport->flight_watch != null && $airport->flight_watch ? '✅' : '❌',
                    'Email Hub' => isset($airport->email_hub) && $airport->email_hub != null && $airport->email_hub ? '✅' : '❌',
                    'Stop Email Forwarding' => isset($airport->stop_emails) && $airport->stop_emails != null && $airport->stop_emails ? '✅' : '❌',
                ];

                $oldAirportTerminal = AirportTerminal::where('airport_id', $airport->id)->get();
                $oldterminalCount = 1;
                foreach ($oldAirportTerminal as $terminal) {
                    $key = 'Terminal ' . $oldterminalCount;
                    $oldValues[$key] = $terminal->terminal_name ?? 'N/A';
                    $oldterminalCount++;
                }



                $NewCountry = Country::where('id', $request->country_id)->first();


                $newValues = [
                    'Name' => isset($request->name) && $request->name != null ? $request->name : 'N/A',
                    'IATA' => isset($request->iata_code) && $request->iata_code != null ? $request->iata_code : 'N/A',
                    'ICAO' => isset($request->icao_code) && $request->icao_code != null ? $request->icao_code : 'N/A',
                    'LID' => isset($request->local_code) && $request->local_code != null ? $request->local_code : 'N/A',
                    'Elevation' => isset($request->elevation_ft) && $request->elevation_ft != null ? $request->elevation_ft : 'N/A',
                    'Country' => isset($NewCountry) && $NewCountry != null ? $NewCountry->name : 'N/A',
                    'CITY' => isset($request->city) && $request->city != null ? $request->city : 'N/A',
                    'Latitude' => isset($request->latitude) && $request->latitude != null ? $request->latitude : 'N/A',
                    'Longitude' => isset($request->longitude) && $request->longitude != null ? $request->longitude : 'N/A',
                    'Time-Zone' => isset($tz_database_time_zone) && $tz_database_time_zone != null ? $tz_database_time_zone : 'N/A',
                    'Handling Airport' => isset($request->handling_airport) && $request->handling_airport != null && $request->handling_airport ? '✅' : '❌',
                    'Operated' => isset($request->operated) && $request->operated != null && $request->operated ? '✅' : '❌',
                    'Flight Watch' => isset($request->flight_watch) && $request->flight_watch != null && $request->flight_watch ? '✅' : '❌',
                    'Email Hub' => isset($request->email_hub) && $request->email_hub != null && $request->email_hub ? '✅' : '❌',
                    'Stop Email Forwarding' => isset($request->stop_emails) && $request->stop_emails != null && $request->stop_emails ? '✅' : '❌',
                ];

                $newterminalCount = 1;


                if (isset($request->old_terminals) && count($request->old_terminals) > 0) {
                    foreach ($request->old_terminals as $id => $old_terminal) {
                        if (!empty($old_terminal)) {
                            $key = 'Terminal ' . $newterminalCount;
                            $newValues[$key] = 'T-' . $old_terminal;
                            $newterminalCount++;
                        }
                    }
                }

                if (isset($request->new_terminals) && count($request->new_terminals) > 0) {
                    foreach ($request->new_terminals as $terminal) {
                        if (!empty($terminal)) {
                            $key = 'Terminal ' . $newterminalCount;
                            $newValues[$key] = 'T-' . $terminal;
                            $newterminalCount++;
                        }
                    }
                }



                $allKeys = array_unique(array_merge(array_keys($oldValues), array_keys($newValues)));
                $changedValues = [];
                foreach ($allKeys as $key) {
                    $oldValue = $oldValues[$key] ?? 'N/A';
                    $newValue = $newValues[$key] ?? 'N/A';

                    if ($oldValue != $newValue) {
                        $changedValues[] = [
                            'key' => $key,
                            'old_value' => $oldValue,
                            'new_value' => $newValue
                        ];
                    }
                }


                if (!empty($changedValues)) {
                    $module = Module::where('name', 'Airports')->first();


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
                            'moduleId' =>  $module->id,
                            'action' =>  'Updated',
                            'createdValue' =>  $previousValues,
                            'updatedValue' =>   $updatedValues,
                            'name' => isset($request->name) && $request->name != null ? $request->name : '',
                        ]
                    );
                }

                $airport->update([
                    'name' => $request->name,
                    'iata_code' => $request->iata_code,
                    'icao_code' => $request->icao_code,
                    'local_code' => $request->local_code,
                    'elevation_ft' => $request->elevation_ft,
                    'country_id' => $request->country_id,
                    'city' => $request->city,
                    'longitude' => $request->longitude,
                    'latitude' => $request->latitude,
                    'timezone_id' => $request->timezone_id,
                    'tz_database_time_zone' => $tz_database_time_zone,
                    'timezone' => $timezone,
                    'handling_airport' => $request->handling_airport ? 1 : NULL,
                    'operated' => $request->operated ? 1 : NULL,
                    'flight_watch' => $request->flight_watch ? 1 : NULL,
                    'email_hub' => $request->email_hub ? 1 : NULL,
                    'stop_emails' => $request->stop_emails ? 1 : NULL,
                ]);
                // dd($request->old_terminals, $request->new_terminals);

                if (isset($request->old_terminals) && count($request->old_terminals) > 0) {
                    $old_terminal_ids = [];
                    foreach ($request->old_terminals as $id => $old_terminal) {
                        $old_terminal_ids[] = $id;
                        if (!empty($old_terminal)) {
                            AirportTerminal::where('id', $id)->update([
                                'terminal_name' => 'T-' . $old_terminal,
                            ]);
                        } else {
                            AirportTerminal::where('id', $id)->delete();
                        }
                    }
                    $existing_at_ids = AirportTerminal::where('airport_id', $request->id)->pluck('id')->toArray();
                    AirportTerminal::whereIn('id', array_diff($existing_at_ids, $old_terminal_ids))->delete();
                }
                if (isset($request->new_terminals) && count($request->new_terminals) > 0) {
                    foreach ($request->new_terminals as $key => $terminal) {
                        if (!empty($terminal)) {
                            AirportTerminal::create([
                                'airport_id' => $request->id,
                                'terminal_name' => 'T-' . $terminal,
                                'created_by_id' => Auth::user()->id ?? 0,
                            ]);
                        }
                    }
                }

                if (isset($request->terminals) && count($request->terminals) > 0) {
                    foreach ($request->terminals as $key => $terminal) {
                        if (!empty($terminal)) {
                            AirportTerminal::create([
                                'airport_id' => $request->id,
                                'terminal_name' => 'T-' . $terminal,
                                'created_by_id' => Auth::user()->id ?? 0,
                            ]);
                        }
                    }
                }
                // Flasher::addSuccessr('Airport update!');

                // return redirect()->back()->with('success', 'Airport update');
                // return response()->json([
                //     'success' => true,
                //     'flasher' =>Flasher::render(),
                // ]);
                //                Flasher::addSuccess('Airport update!');
                ////                $msg = "Airport update.";
                //                $reply = 1;
            } else {
                Flasher::addError('No Airport found');
                //                $msg = "No airport found.";
            }

            DB::commit();

            return redirect()->back()->with('success', 'Airport update');
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);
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
            return redirect()->back()->with('success', 'Airport update');

            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);
            //            return ajax_form_response($data, true, $msg);
        } else {
            DB::rollback();
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
            //            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function addAirportForm()
    {
        $countries = \App\Models\Admin\Country::all();
        $timezones = TimeZone::all();
        $data = [
            'countries' => $countries,
            'timezones' => $timezones,
        ];
        return view('pages.apps.airport.partials.add_airport_form', $data);
    }

    public function saveAirport(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'iata_code' => [
                'nullable',
                'string',
                'size:3',
                'regex:/^[A-Z]+$/',
                'uppercase',
            ],
            'icao_code' => [
                'required',
                'string',
                'size:4',
                'regex:/^[A-Z]+$/',
                'uppercase',
            ],
            'local_code' => [
                'nullable',
                'string',
                'size:4',
                'uppercase',
                function ($attribute, $value, $fail) {
                    if ($value && !preg_match('/^[A-Z0-9]+$/', $value)) {
                        $fail('LID must be alphanumeric and uppercase.');
                    }
                    if ($value && ctype_digit($value)) {
                        $fail('LID cannot be entirely numeric.');
                    }
                },
            ],

        ], [
            'iata_code.size' => 'IATA  must be exactly 3 letters.',
            'iata_code.regex' => 'IATA  must contain only uppercase letters (A-Z).',
            'iata_code.uppercase' => 'IATA  must be in uppercase.',
            'icao_code.required' => 'ICAO  is mandatory.',
            'icao_code.size' => 'ICAO  must be exactly 4 letters.',
            'icao_code.regex' => 'ICAO  must contain only uppercase letters (A-Z).',
            'icao_code.uppercase' => 'ICAO  must be in uppercase.',
            'local_code.size' => 'LID must be exactly 4 letters.',
            'local_code.uppercase' => 'LID  must be in uppercase.',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                Flasher::addError($error[0]);
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg = "";
        $reply = 0;
        $data = [];
        DB::beginTransaction();
        try {

            $tz_database_time_zone = NULL;
            $timezone = NULL;
            if ($request->timezone_id != "") {
                $tz = TimeZone::where('id', $request->timezone_id)->first();
                if (!empty($tz)) {
                    $tz_database_time_zone = $tz->timezone;
                    $timezone = $tz->gmt_offset;
                }
            }
            $l_airport = Airport::select('openflight_id')->orderBy('id', 'DESC')->first();
            $airport = Airport::create([
                'name' => $request->name,
                'iata_code' => $request->iata_code,
                'icao_code' => $request->icao_code,
                'local_code' => $request->local_code,
                'elevation_ft' => $request->elevation_ft,
                'country_id' => $request->country_id,
                'city' => $request->city,
                'longitude' => $request->longitude,
                'latitude' => $request->latitude,
                'timezone_id' => $request->timezone_id,
                'tz_database_time_zone' => $tz_database_time_zone,
                'timezone' => $timezone,
                'handling_airport' => $request->handling_airport ? 1 : NULL,
                'operated' => $request->operated ? 1 : NULL,
                'flight_watch' => $request->flight_watch ? 1 : NULL,
                'email_hub' => $request->email_hub ? 1 : NULL,
                'stop_emails' => $request->stop_emails ? 1 : NULL,
                'openflight_id' => ($l_airport?->openflight_id + 1),
            ]);

            $country = Country::where('id', $request->country_id)->first();

            $CreatedValue = [
                ['key' => 'Name', 'value' => $request->filled('name') && isset($request->name) ? $request->name : 'N/A'],
                ['key' => 'IATA', 'value' =>  $request->filled('iata_code') && isset($request->iata_code) ? $request->iata_code : 'N/A'],
                ['key' => 'ICAO', 'value' =>  $request->filled('icao_code') && isset($request->icao_code) ? $request->icao_code : 'N/A'],
                ['key' => 'LID', 'value' =>  $request->filled('local_code') && isset($request->local_code) ? $request->local_code : 'N/A'],
                ['key' => 'Elevation', 'value' =>  $request->filled('elevation_ft') && isset($request->elevation_ft) ? $request->elevation_ft : 'N/A'],
                ['key' => 'Country', 'value' =>  $country != null ? $country->name : ''],
                ['key' => 'CITY', 'value' =>  $request->filled('city') && isset($request->city) ? $request->city : 'N/A'],
                ['key' => 'Latitude', 'value' =>  $request->filled('latitude') && isset($request->latitude) ? $request->latitude : 'N/A'],
                ['key' => 'Longitude', 'value' =>  $request->filled('longitude') && isset($request->longitude) ? $request->longitude : 'N/A'],
                ['key' => 'Time-Zone', 'value' =>  isset($tz_database_time_zone) ? $tz_database_time_zone : 'N/A'],
                ['key' => 'Handling Airport', 'value' =>  $request->filled('handling_airport') && isset($request->handling_airport) && $request->handling_airport ? '✅' : '❌'],
                ['key' => 'Operated', 'value' =>  $request->filled('operated') && isset($request->operated) && $request->operated ? '✅' : '❌'],
                ['key' => 'Flight watch', 'value' =>  $request->filled('flight_watch') && isset($request->flight_watch) && $request->flight_watch ? '✅' : '❌'],
                ['key' => 'Email hub', 'value' =>  $request->filled('email_hub') && isset($request->email_hub) && $request->email_hub ? '✅' : '❌'],
                ['key' => 'Stop Email Forwarding', 'value' =>  $request->filled('stop_emails') && isset($request->stop_emails) && $request->stop_emails ? '✅' : '❌'],
            ];




            if (!empty($airport)) {
                if (isset($request->terminals) && count($request->terminals) > 0) {
                    foreach ($request->terminals as $key => $terminal) {
                        if (!empty($terminal)) {
                            AirportTerminal::create([
                                'airport_id' => $airport->id,
                                'terminal_name' => 'T-' . $terminal,
                                'created_by_id' => Auth::user()->id ?? 0,
                            ]);
                            $CreatedValue[] = [
                                'key' => 'Terminal ' . ($key + 1),
                                'value' => 'T-' . $terminal,
                            ];
                        }
                    }
                }

                $module = Module::where('name', 'Airports')->first();



                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Created',
                        'createdValue' =>  $CreatedValue,
                        'name' =>  $request->filled('name') && isset($request->name) ? $request->name : '',
                    ]
                );

                Flasher::addSuccess('Airport Added');

                $reply = 1;
            } else {
                Flasher::addError('Airport not added');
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

    public function deleteAirport(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => ['required', 'integer'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg = "";
        $reply = 0;
        $data = [];
        DB::beginTransaction();
        try {

            $airport = Airport::where('id', $request->id)->first();
            if (!empty($airport)) {
                $module = Module::where('name', 'Airports')->first();

                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Deleted',
                        'name' =>  $airport->name != null ? $airport->name : '',
                    ]
                );

                $airport->delete();
                Flasher::addSuccess('Airport delete');
                //                $msg = "Airport delete.";
                $reply = 1;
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
            //            return ajax_form_response($data, true, $msg);
        } else {
            DB::rollback();
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
            //            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function deleteMultipleAirport(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'airport_ids' => ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg = "";
        $reply = 0;
        $data = [];
        DB::beginTransaction();
        try {
            $airports = Airport::whereIn('id', $request->airport_ids)->pluck('name')->toArray();
            $module = Module::where('name', 'Airports')->first();

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Deleted',
                    'name' =>  !empty($airports) != null ? implode(' | ', $airports) : '',
                ]
            );
            Airport::whereIn('id', $request->airport_ids)->delete();
            $msg = "Airports deleted.";
            $reply = 1;
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response($data, true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function remove_handling(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => ['required', 'integer'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg = "";
        $reply = 0;
        $data = [];
        DB::beginTransaction();
        try {

            $RemoveHandlingAirport = Airport::where('id', $request->id)->first();

            $updatedValue = [
                ['key' => 'Airport', 'value' => isset($RemoveHandlingAirport->name) && $RemoveHandlingAirport->name != null ? $RemoveHandlingAirport->name : 'N/A'],
                ['key' => 'Message', 'value' =>  'This Airport has been removed from Handling Airports'],

            ];
            $module = Module::where('name', 'Hanling Airport')->first();

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Deleted',
                    'updatedValue' =>  $updatedValue,
                    'name' =>  isset($RemoveHandlingAirport->name) && $RemoveHandlingAirport->name != null ? $RemoveHandlingAirport->name : '',
                ]
            );

            Airport::where('id', $request->id)->update(['handling_airport' => 0]);


            $reply = 1;
            Flasher::addSuccess('Airport remove from handling airports');
        } catch (\Exception $e) {
            DB::rollback();
            Flasher::addError('An error occur');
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
            Flasher::addError('An error occur');
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
        }
    }

    public function airportTerminalStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'terminal_airport_id' => ['required', 'integer'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg = "";
        $reply = 0;
        $data = [];
        DB::beginTransaction();
        try {
            // Save User Activity Here
            $oldAirportTerminal = AirportTerminal::where('airport_id', $request->terminal_airport_id)->get();

            $oldValues = [];

            $oldterminalCount = 1;
            foreach ($oldAirportTerminal as $terminal) {
                $key = 'Terminal ' . $oldterminalCount;
                $oldValues[$key] = $terminal->terminal_name ?? 'N/A';
                $oldterminalCount++;
            }


            $newValues = [];
            $newterminalCount = 1;



            if (isset($request->old_terminals) && count($request->old_terminals) > 0) {
                foreach ($request->old_terminals as $id => $old_terminal) {
                    if (!empty($old_terminal)) {
                        $key = 'Terminal ' . $newterminalCount;
                        $newValues[$key] = 'T-' . $old_terminal;
                        $newterminalCount++;
                    }
                }
            }

            if (isset($request->terminals) && count($request->terminals) > 0) {
                foreach ($request->terminals as $terminal) {
                    if (!empty($terminal)) {
                        $key = 'Terminal ' . $newterminalCount;
                        $newValues[$key] = 'T-' . $terminal;
                        $newterminalCount++;
                    }
                }
            }


            $airport = Airport::where('id', $request->terminal_airport_id)->first();
            $allKeys = array_unique(array_merge(array_keys($oldValues), array_keys($newValues)));
            $changedValues = [];
            foreach ($allKeys as $key) {
                $oldValue = $oldValues[$key] ?? 'N/A';
                $newValue = $newValues[$key] ?? 'N/A';

                if ($oldValue != $newValue) {
                    $changedValues[] = [
                        'key' => $key,
                        'old_value' => $oldValue,
                        'new_value' => $newValue
                    ];
                }
            }


            if (!empty($changedValues)) {
                $module = Module::where('name', 'Hanling Airport')->first();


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
                        'moduleId' =>  $module->id,
                        'action' =>  'Updated',
                        'createdValue' =>  $previousValues,
                        'updatedValue' =>   $updatedValues,
                        'name' => isset($airport->name) && $airport->name != null ? $airport->name : '',
                    ]
                );
            }




            if (isset($request->old_terminals) && count($request->old_terminals) > 0) {
                foreach ($request->old_terminals as $id => $old_terminal) {
                    if (!empty($old_terminal)) {
                        AirportTerminal::where('id', $id)->update([
                            'terminal_name' => 'T-' . $old_terminal,
                        ]);
                    } else {
                        AirportTerminal::where('id', $id)->delete();
                    }
                }
            }

            if (isset($request->terminals) && count($request->terminals) > 0) {
                foreach ($request->terminals as $key => $terminal) {
                    if (!empty($terminal)) {
                        AirportTerminal::create([
                            'airport_id' => $request->terminal_airport_id,
                            'terminal_name' => 'T-' . $terminal,
                            'created_by_id' => Auth::user()->id ?? 0,
                        ]);
                    }
                }
            }
            $reply = 1;
            Flasher::addSuccess('Airport terminals added');
        } catch (\Exception $e) {
            DB::rollback();
            Flasher::addError('Flight number not create');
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
            Flasher::addError('Flight number not create');
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
        }
    }

    public function allAirportTerminals($id)
    {
        $airportTerminals = AirportTerminal::where('airport_id', $id)->get();
        $result = "";
        if (isset($airportTerminals) && count($airportTerminals) > 0) {
            foreach ($airportTerminals as $key => $airportTerminal) {
                $terminal_name = ltrim($airportTerminal->terminal_name, 'T-');
                $result .= '<div class="row">
                    <div class="col-sm-12 d-flex mt-7">

                        <label class="w-100px">Terminal:</label>
                        <div class="input-group">
                            <input type="text" name="old_terminals[' . $airportTerminal->id . ']" autocomplete="off" class="input rounded terminals" value="' . $terminal_name . '">
                        </div>
                        <button type="button" data-id="' . $airportTerminal->id . '" class="button border-0 bg-transparent px-0 removeTerminal ps-2" style="display: none;"> <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                </svg>
                        </button>

                    </div>
                </div>';
            }
        }
        return $result;
    }

    public function airportTerminalDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => ['required', 'integer'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg = "";
        $reply = 0;
        $data = [];
        DB::beginTransaction();
        try {

            $RemoveAirportTerminal = AirportTerminal::where('id', $request->id)->first();
            $RemovedAirport = Airport::where('id', $RemoveAirportTerminal->airport_id)->first();


            $module = Module::where('name', 'Hanling Airport')->first();
            SaveUserActivity(
                [
                    'moduleId' => $module->id,
                    'action' => 'Deleted',
                    'name' => (isset($RemovedAirport->name) && $RemovedAirport->name != null)
                        ? $RemovedAirport->name . " | " .
                        ((isset($RemoveAirportTerminal->terminal_name) && $RemoveAirportTerminal->terminal_name != null)
                            ? $RemoveAirportTerminal->terminal_name
                            : '')
                        : 'N/A',
                ]
            );

            AirportTerminal::where('id', $request->id)->delete();
            $reply = 1;
            $msg = "Airport terminals delete.";
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response($data, true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function store(Request $request, Airport $airport)
    {
        dd($request->all());
    }

    public function sla(Request $request, $id)
    {

        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');
        return view('pages.apps.airport.partials.airport_detail', ['id' => $id]);
    }

    public function aircraft(Request $request, $id)
    {
        //
        //        addJavascriptFile('assets/js/custom/lodash.min.js');
        //        addJavascriptFile('assets/js/custom/crud.js');

        if ($request->ajax()) {
            //            $instance = AircraftType::where('airline_id', $id)->get();
            /*$instance = AircraftType::with([
                    'airline:id,name,iata,icao',
                    'sub_fleet:id,name',
                ])
                ->withCount([
                    'aircraft as count' => function ($q) use ($id) {
                        $q->where('airline_id', $id);
                    }
                ])
                ->where('parent',0)
                ->where('airline_id', $id)
                ->get();*/
            $instance = AircraftType::with([
                'airline:id,name,iata,icao',
                'sub_fleet:id,name',
            ])
                ->select('aircraft_types.*')
                ->where('aircraft_types.parent', 0)
                ->where('aircraft_types.airline_id', $id)
                ->addSelect([
                    'count' => function ($q) use ($id) {
                        $q->selectRaw('COUNT(*)')
                            ->from('aircraft')
                            ->where('airline_id', $id)
                            ->whereNull('deleted_at')
                            ->whereIn('aircraft_type_id', function ($sub) {
                                $sub->select('id')
                                    ->from('aircraft_types as at2')
                                    ->whereColumn('at2.parent', 'aircraft_types.id')
                                    ->orWhereColumn('at2.id', 'aircraft_types.id');
                            });
                    }
                ])
                ->get();


            $symbols = getCabinSymbolsByAirline($id);

            $typeMap = [
                'First class' => 'config_a',
                'Business class' => 'config_c',
                'Premium economy' => 'config_w',
                'Economy class' => 'config_y',
            ];



            $dataTables = DataTables::of($instance)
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

                ->addColumn('sub_fleet', function ($row) {
                    $sub_fleet = "-";
                    if (!empty($row->sub_fleet)) {
                        $sub_fleet = $row->sub_fleet->name;
                    }
                    return $sub_fleet;
                })
                ->addColumn('count', function ($row) {
                    $url = route('admin.aircraft.registrations.byType', $row->id);
                    return '<a href="' . $url . '" target="_blank">' . $row->count . '</a>';
                })

                ->editColumn('airline_name', function ($row) {
                    return $row->airline->name ?: '-';
                })
                ->editColumn('airline_iata', function ($row) {
                    return $row->airline->iata ?: '-';
                })
                ->editColumn('airline_icao', function ($row) {
                    return $row->airline->icao ?: '-';
                })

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

                ->addColumn('body_type', function ($row) {
                    return $row->body_type ?: '-';
                })
                ->addColumn(
                    'flexi_config',
                    fn($row) =>
                    $row->aircraft->contains('flexi_config', 1) ? 1 : 0
                )
                ->addColumn('action', function ($row) {
                    $canEdit = \Auth::user()->can('Airline Detail A/C Type Edit');
                    $canDelete = \Auth::user()->can('Airline Detail A/C Type Delete');


                    $buttons = '';
                    if ($canEdit) {
                        $buttons .= '<button id="editBtn_' . $row->id .
                            '" class="w-45px rounded-start editBtn" onclick="editAircraftType(' .
                            $row->id . ')">Edit</button>';
                    }


                    if ($canDelete) {
                        $buttons .= '<button id="deleteBtn_' . $row->id .
                            '" class="w-45px rounded-end deleteBtn delAircraftBtn " data-id="' . $row->id .
                            '">Delete</button>';
                    }

                    return $buttons ?: '-';
                });


            $rawCols = ['name', 'iata', 'icao', 'count', 'body_type', 'performance_data', 'action'];

            if (empty($symbols)) {
                $dataTables->addColumn('config_placeholder', fn() => '-');
            } else {
                $dynamicConfigCols = []; // collect karne ke liye

                foreach ($symbols as $item) {
                    $type = $item['type'];
                    $columnKey = $typeMap[$type] ?? null;

                    if ($columnKey) {
                        $dynamicConfigCols[] = $columnKey; // later rawColumns mein add karenge

                        $dataTables->addColumn($columnKey, function ($row) use ($columnKey, $item) {
                            $value = $row->$columnKey ?? '-';

                            // If null, show "-" and disable editing
//                            if ($value === null) {
//                                return '<span class="config-edit" data-editable="false">-</span>';
//                            }

                            return '<span class="config-edit editable"
                                data-id="' . $row->id . '"
                                data-column="' . $columnKey . '"
                                data-value="' . $value . '">'
                                . e($value) .
                                '</span>';

                        });
                    }
                }

                // merge base + dynamic config columns
                $rawCols = array_merge($rawCols, $dynamicConfigCols);
            }

            return $dataTables
                ->rawColumns($rawCols) // ✅ ab <span> render hoga HTML
                ->make(true);

        }
    }

    public function subFleet(Request $request, $id)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');
        if ($request->ajax()) {
            $instance = AircraftType::where('airline_id', $id)
                ->where('sub_fleet_id', '!=', null)->with('sub_fleet')->get();

            $symbols = getCabinSymbolsByAirline($id);

            $typeMap = [
                'First class' => 'config_a',
                'Business class' => 'config_c',
                'Premium economy' => 'config_w',
                'Economy class' => 'config_y',
            ];

            $dataTables =   DataTables::of($instance)
                ->addIndexColumn()
                ->editColumn('name', function ($row) {
                    return $row->name ?: '--';
                })
                ->editColumn('icao', function ($row) {
                    return $row->icao ?: '--';
                })
                ->editColumn('iata', function ($row) {
                    return $row->iata_name ?: '--';
                })
                ->editColumn('sub_fleet', function ($row) {
                    $sub_fleet = "-";

                    if (!empty($row->sub_fleet)) {
                        $sub_fleet = $row->sub_fleet->name;
                    }
                    return $sub_fleet;
                })
                ->editColumn('airline_name', function ($row) {
                    return $row->airline->name ?: '--';
                })
                ->editColumn('airline_iata', function ($row) {
                    return $row->airline->iata ?: '--';
                })
                ->editColumn('airline_icao', function ($row) {
                    return $row->airline->icao ?: '--';
                })
                ->addColumn('actions', function ($row) {
                    return '<td>
                <div class="btn-group btn-group-sx" role="group"
                    aria-label="Basic example" style="padding: 0px;">
                    <button type="button" class="editBtn"
                        style="width: 148%;">Edit</button>


                    <button type="button" class="deleteBtn">Delete</button>
                </div>
            </td>';
                });

            if (empty($symbols)) {
                $dataTables->addColumn('config_placeholder', fn() => '-');
            } else {
                foreach ($symbols as $item) {
                    $type = $item['type'];
                    $columnKey = $typeMap[$type] ?? null;

                    if ($columnKey) {
                        $dataTables->addColumn($columnKey, function ($row) use ($columnKey) {
                            return isset($row->$columnKey) ? $row->getAttribute($columnKey) : '-';
                        });
                    }
                }
            }


            return $dataTables
                ->rawColumns(['id', 'action'])
                ->make(true);
        }
    }

    public function aircraftRegistration(Request $request, $id)
    {
        //        addJavascriptFile('assets/js/custom/lodash.min.js');
        //        addJavascriptFile('assets/js/custom/crud.js');

        if ($request->ajax()) {
            $instance = Aircraft::where('airline_id', $id)
                ->with(['airline:id,name,iata,icao', 'aircraft_type.sub_fleet', 'engine:id,name'])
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
                ->whereNull('type')
                ->get();

            $symbols = getCabinSymbolsByAirline($id);

            $typeMap = [
                'First class' => 'config_a',
                'Business class' => 'config_c',
                'Premium economy' => 'config_w',
                'Economy class' => 'config_y',
            ];

            $dataTables = DataTables::of($instance)
                ->addIndexColumn()
                ->addColumn('id', function ($row) {
                    return $row->id;
                })
                ->editColumn('name', function ($row) {
                    return $row->name ?: '-';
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
                    return '<p class="w-35px mb-0 d-inline-flex"> ' . $icao . '</p>';
                })
                ->addColumn('type_subfleet', function ($row) {
                    return $row->aircraft_type && $row->aircraft_type->sub_fleet
                        ? $row->aircraft_type->sub_fleet->name
                        : '-';
                })
                ->editColumn('airline_name', function ($row) {
                    return $row->airline->name ?: '--';
                })
                ->editColumn('airline_iata', function ($row) {
                    return $row->airline->iata ?: '--';
                })
                ->editColumn('airline_icao', function ($row) {
                    return $row->airline->icao ?: '--';
                })
                ->addColumn('engine_name', function ($row) {
                    return $row->engine ? $row->engine->name : '';
                })
                ->addColumn('body_type', function ($row) {
                    return $row->body_type ? $row->body_type : '';
                });

            $rawCols = ['id', 'aircraft_name', 'icao', 'actions'];
            if (empty($symbols)) {
                $dataTables->addColumn('config_placeholder', fn() => '-');
            } else {
                $dynamicConfigCols = []; // collect karne ke liye

                foreach ($symbols as $item) {
                    $type = $item['type'];
                    $columnKey = $typeMap[$type] ?? null;

                    if ($columnKey) {
                        $dynamicConfigCols[] = $columnKey; // later rawColumns mein add karenge

                        $dataTables->addColumn($columnKey, function ($row) use ($columnKey, $item) {
                            $value = $row->$columnKey ?? '-';

                            // If null, show "-" and disable editing
//                            if ($value === null) {
//                                return '<span class="config-edit" data-editable="false">-</span>';
//                            }

                            return '<span class="config-edit editable"
                                data-id="' . $row->id . '"
                                data-column="' . $columnKey . '"
                                data-value="' . $value . '">'
                                . e($value) .
                                '</span>';

                        });
                    }
                }

                // merge base + dynamic config columns
                $rawCols = array_merge($rawCols, $dynamicConfigCols);
            }

            return $dataTables
                ->rawColumns($rawCols) // ✅ ab <span> render hoga HTML
                ->make(true);

//            if (empty($symbols)) {
//                $dataTables->addColumn('config_placeholder', fn() => '-');
//            } else {
//                foreach ($symbols as $item) {
//                    $type = $item['type'];
//                    $columnKey = $typeMap[$type] ?? null;
//
//                    if ($columnKey) {
//                        $dataTables->addColumn($columnKey, function ($row) use ($columnKey) {
//                            return isset($row->$columnKey) ? $row->getAttribute($columnKey) : '-';
//                        });
//                    }
//                }
//            }
//
//            return $dataTables
//                ->rawColumns(['id', 'aircraft_name', 'icao', 'actions'])
//                ->make();
        }
    }

    public function aircraftOtherOperator(Request $request, $id)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        if ($request->ajax()) {
            $instance = Aircraft::where('airline_id', $id)
                ->with('aircraft_type.sub_fleet', 'engine')->where('type', 'operator')->get();

            $symbols = getCabinSymbolsByAirline($id);
            //            dd($symbols);
            $typeMap = [
                'First class' => 'config_a',
                'Business class' => 'config_c',
                'Premium economy' => 'config_w',
                'Economy class' => 'config_y',
            ];

            $dataTables =  DataTables::of($instance)
                ->addIndexColumn()
                ->editColumn('name', function ($row) {
                    return $row->name ?: '-';
                })
                ->addColumn('aircraft_name', function ($row) {

                    return $row->aircraft_type->name ?? '-';
                })
                ->editColumn('icao', function ($row) {
                    if ($row->aircraft_type) {
                        return $row->aircraft_type->icao;
                    } else {
                        return '-';
                    }
                })
                ->editColumn('iata', function ($row) {
                    if ($row->aircraft_type) {
                        return $row->aircraft_type->iata_name;
                    } else {
                        return '-';
                    }
                })
                ->addColumn('type_subfleet', function ($row) {
                    return $row->aircraft_type && $row->aircraft_type->sub_fleet
                        ? $row->aircraft_type->sub_fleet->name
                        : '-';
                })
                ->addColumn('owner_operator_name', function ($row) {
                    $owner_operator_name = "";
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
                ->addColumn('engine_name', function ($row) {
                    return $row->engine ? $row->engine->name : '';
                });

            if (empty($symbols)) {
                $dataTables->addColumn('config_placeholder', fn() => '-');
            } else {
                foreach ($symbols as $item) {
                    $type = $item['type'];
                    $columnKey = $typeMap[$type] ?? null;

                    if ($columnKey) {
                        $dataTables->addColumn($columnKey, function ($row) use ($columnKey) {
                            return isset($row->$columnKey) ? $row->getAttribute($columnKey) : '-';
                        });
                    }
                }
            }


            return $dataTables
                ->rawColumns(['id', 'aircraft_name', 'actions'])
                ->make();
        }
    }




    // public function deleycode(Request $request) {

    //     addJavascriptFile('assets/js/custom/lodash.min.js');
    //     addJavascriptFile('assets/js/custom/crud.js');

    //     if ($request->ajax()) {
    //         $instance = Delay::query()
    //         ->orderBy('id', 'ASC');


    //         return DataTables::of($instance)
    //             ->addIndexColumn()
    //             ->editColumn('delay_id', function ($row){
    //                 return $row->delay_id ?: '--';
    //             })
    //             ->editColumn('position', function ($row){
    //                 return $row->position ?: '--';
    //             })
    //             ->editColumn('city', function ($row){
    //                 return $row->city ?: '--';
    //             })
    //             ->editColumn('city', function ($row){
    //                 return $row->city ?: '--';
    //             })
    //             ->editColumn('timezone', function ($row){
    //                 $timezone = "--";
    //                 if($row->timezone) {
    //                     $timezone = "UTC " . decimalToTime($row->timezone);
    //                 }
    //                 return $timezone;
    //             })
    //             ->addColumn('country', function ($row){
    //                 return $row?->country?->name ?: '--';
    //             })
    //             ->addColumn('handling_airports',function($row) {
    //                 return '<div class="text-center">
    //                             <i class="fa-solid fa-xmark" style="color: #ff0000 !important;">
    //                                 <span class="d-none">x</span>
    //                             </i>
    //                         </div>';
    //             })
    //             ->addColumn('staff_locations',function($row) {

    //                 if($row->staff_locations == 'Active') {
    //                     return '<div class="text-center">
    //                             <i class="fa-solid fa-check" style="color: #00ff00;"> </i>
    //                         </div>';
    //                 }else{
    //                 return '<div class="text-center">
    //                             <i class="fa-solid fa-xmark" style="color: #ff0000 !important;">
    //                                 <span class="d-none">x</span>
    //                             </i>
    //                         </div>';
    //                 }
    //             })
    //             ->addColumn('flight_watch',function($row) {
    //                 if($row->flight_watch == 1) {

    //                 }else{
    //                     return '<div class="text-center">
    //                             <i class="fa-solid fa-xmark" style="color: #ff0000 !important;">
    //                                 <span class="d-none">x</span>
    //                             </i>
    //                         </div>';
    //                 }
    //             })
    //             ->addColumn('email_fordwarding',function($row) {
    //                 return '<div class="text-center">
    //                             <i class="fa-solid fa-xmark" style="color: #ff0000 !important;">
    //                                 <span class="d-none">x</span>
    //                             </i>
    //                         </div>';
    //             })
    //             ->addColumn('actions', function ($row) {
    //                 if($row->status == "Active") {
    //                     return '<div class="btn-group btn-group-sm" role="group">
    //                             <button type="button" class="deleteBtn btn-disable p-2" data-url="'.route('admin.airport.update_airport_status', ['status'=> 'Inactive','airport' => $row->id]).'">Make Offline</button>
    //                             <button type="button" class="greenBtn p-2">Licenses Approvals</button>
    //                             <a href="'.route('admin.airport-sla.index', ['id' => $row->id]).'" class="editBtn p-2" >Edit</a>

    //                         </div>';
    //                 }else{
    //                     return '<div class="btn-group btn-group-sm" role="group">
    //                             <button type="button" class="blueBtn btn-enable p-2" data-url="'.route('admin.airport.update_airport_status', ['status'=> 'Active','airport' => $row->id]).'">Make Online</button>
    //                             <button type="button" class="greenBtn p-2">Licenses Approvals</button>
    //                             <button type="button" class="editBtn p-2">Edit</button>

    //                         </div>';
    //                 }
    //             })
    //            ->filterColumn('country', function($query, $keyword) {
    //                 $query->whereHas("country",function ($q) use ($keyword){
    //                     $q->where("name", $keyword);
    //                 });
    //             })
    //             ->rawColumns(['id'])
    //             ->make();
    //     }


    // }
    public function update_airport_status($status, Airport $airport)
    {
        try {
            $message = "Airport Disabled";
            $airport->status = trim($status);
            $airport->save();
            if ($status == "Active") {
                $message = "Airport Enabled";
            }
            return response()->json(['status' => 'success', 'message' => $message]);
        } catch (\Exception $exception) {
            return response()->json(['message' => 'An Error Occurred! Please try again.']);
        }
    }

    public function searchAirport(Request $request)
    {
        $query = $request->query('query');

        // Search for airport by ICAO or IATA code
        $airport = Airport::where('icao_code', strtoupper($query))
            ->orWhere('iata_code', strtoupper($query))
            ->first();

        if ($airport) {
            return response()->json([
                'id' => $airport->id,
                'icao_code' => $airport->icao_code,
                'iata_code' => $airport->iata_code
            ]);
        } else {
            return response()->json(null);
        }
    }

    /**
     * Display airport map in a new tab
     */
    public function showMap($code)
    {
        // Find airport by ICAO or IATA code
        $airport = Airport::where('icao_code', strtoupper($code))
            ->orWhere('iata_code', strtoupper($code))
            ->first();

        if (!$airport) {
            abort(404, 'Airport not found');
        }

        // Return the airport map view
        return view('pages.apps.airport.map', compact('airport'));
    }

    public function getTerminalsByAirport($airport_id)
    {
        // Fetch terminals by airport ID
        $terminals = AirportTerminal::where('airport_id', $airport_id)
            ->orderBy('terminal_name')
            ->pluck('terminal_name', 'id'); // [id => name]

        return response()->json($terminals);
    }

    public function TerminalDistancestore(Request $request)
    {
        $request->validate([
            'airport_id'     => 'required|exists:airports,id',
            'terminal_from'  => 'required|array',
            'terminal_to'    => 'required|array',
            'distance'       => 'required|array',
        ]);

        foreach ($request->terminal_from as $index => $from) {
            $to = $request->terminal_to[$index];
            $distance = $request->distance[$index];

            // Prevent storing same terminal-to-terminal (like A to A)
            if ($from === $to) {
                return response()->json([
                    'info' => true,
                    'message' => 'From and To terminals cannot be the same.',
                ]);
            }

            // Update if exists, else insert
            TerminalDistance::updateOrCreate(
                [
                    'airport_id'    => $request->airport_id,
                    'terminal_from' => $from,
                    'terminal_to'   => $to,
                ],
                [
                    'distance' => $distance,
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Distances saved or updated successfully.',
        ]);
    }

    public function fetchByAirport($airport_id)
    {
        $distances = TerminalDistance::where('airport_id', $airport_id)->get();
        return response()->json($distances);
    }
}
