<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airline;
use Carbon\Carbon;
use App\Models\Admin\Sla;
use App\Models\Admin\AirlineSlaService;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use App\Models\Admin\Service;
use App\Models\Admin\AirlineSlaServiceConfig;
use App\Models\Admin\Airport;
use App\Models\HRM\StaffAirlineSla;
use App\Models\Module;
use PhpParser\Node\NullableType;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class SlaController extends Controller
{

    public function show(Request $request)
    {
        // addJavascriptFile('assets/js/custom/lodash.min.js');
        // addJavascriptFile('assets/js/custom/crud.js');

        $airlineId = $request->input('airline_id');
        $airportId = $request->input('airport_id');

        if ($request->ajax()) {
            $customOrder = ['CKIN', 'CKIN-T', 'Gate', 'GATE-T', 'Admn', 'ADMN-T', 'SPVR', 'SPVR-T', 'TRC', 'TRC-T', 'LOFO', 'LOFO-T'];

            $query = AirlineSlaService::query();
            $query->with('airlineSlaServiceConfigs');
            $query->whereHas('airlineSla', function ($subquery) use ($airlineId, $airportId) {
                $subquery->where('airline_id', $airlineId)->where('is_deleted', '!=',  1);
                if ($airportId && $airportId != 'all_airports') {
                    $subquery->where('airport_id', $airportId);
                }
            });

            // Create a CASE statement for ordering
            $orderByCase = [];
            foreach ($customOrder as $index => $abbr) {
                $orderByCase[] = "WHEN abbr = '{$abbr}' THEN {$index}";
            }

            $orderByQuery = implode(' ', $orderByCase);

            $data = $query->where('status', 'Active')
                ->orderByRaw("CASE {$orderByQuery} ELSE 99 END") // Use ELSE for items not in the array
                ->get();




            // Process child services data
            $processedData = [];

            foreach ($data as $row) {


                $row->is_parent = true;

                $service = '';
                if ($row->departure_service == 1) {
                    $service = 'D';
                } elseif ($row->arrival_service == 1) {
                    $service = 'A';
                } elseif ($row->turnaround_service == 1) {
                    $service = 'T';
                }


                $processedData[] = $row;

                if ($row->has_child == 1 && !empty($row->child_service_data)) {
                    $childData = json_decode($row->child_service_data, true);

                    if (isset($childData['arrival']) && is_array($childData['arrival'])) {
                        foreach ($childData['arrival'] as $index => $childService) {
                            // Create a clone of parent with child data
                            $childRow = clone $row;
                            $childRow->id = $row->id . '_child_' . $index;
                            $childRow->abbr = $row->abbr . ' ' . $service . '-' . $childService['staff_req'];
                            $childRow->type = $row->type;
                            $childRow->has_child = 0; // Prevent infinite recursion

                            // Set arrival service attributes from child data
                            $childRow->arr_staff_req = $childService['staff_req'];
                            $childRow->arr_report_time = $childService['report_time'];
                            $childRow->arr_report_type = $childService['report_type'];
                            $childRow->arr_release_time = $childService['release_time'];
                            $childRow->arr_release_type = $childService['release_type'];
                            $childRow->css_class = "child-row";
                            $childRow->is_parent = false;


                            $processedData[] = $childRow;
                        }
                    }

                    if (isset($childData['departure']) && is_array($childData['departure'])) {
                        foreach ($childData['departure'] as $index => $childService) {
                            // Create a clone of parent with child data
                            $childRow = clone $row;
                            $childRow->id = $row->id . '_child_dep_' . $index; // Create a unique identifier
                            $childRow->abbr = $row->abbr . ' ' . $service . '-' . $childService['staff_req'];
                            $childRow->type = $row->type;
                            $childRow->has_child = 0; // Prevent infinite recursion

                            // Set departure service attributes from child data
                            $childRow->dep_staff_req = $childService['staff_req'] ?? null;
                            $childRow->dep_report_time = $childService['report_time'] ?? null;
                            $childRow->dep_report_type = $childService['report_type'] ?? null;
                            $childRow->dep_release_time = $childService['release_time'] ?? null;
                            $childRow->dep_release_type = $childService['release_type'] ?? null;

                            $childRow->css_class = "child-row";
                            $childRow->is_parent = false;


                            $processedData[] = $childRow;
                        }
                    }
                    //
                    if (isset($childData['turnaround']) && is_array($childData['turnaround'])) {
                        foreach ($childData['turnaround'] as $index => $childService) {
                            // Create a clone of parent with child data
                            $childRow = clone $row;
                            $childRow->id = $row->id . '_child_turn_' . $index; // Create a unique identifier
                            $childRow->abbr = $row->abbr . ' ' . $service . '-' . $childService['staff_req'];
                            $childRow->type = $row->type;
                            $childRow->has_child = 0; // Prevent infinite recursion

                            // Set turnaround service attributes from child data
                            $childRow->turn_staff_req = $childService['staff_req'] ?? null;
                            $childRow->turn_report_time = $childService['report_time'] ?? null;
                            $childRow->turn_report_type = $childService['report_type'] ?? null;
                            $childRow->turn_release_time = $childService['release_time'] ?? null;
                            $childRow->turn_release_type = $childService['release_type'] ?? null;

                            $childRow->css_class = "child-row";
                            $childRow->is_parent = false;


                            $processedData[] = $childRow;
                        }
                    }

                    //                    // Add this block in the child service processing section
                    if (isset($childData['wide_body']) && is_array($childData['wide_body'])) {
                        foreach ($childData['wide_body'] as $index => $childService) {
                            // Create a clone of parent with child data
                            $childRow = clone $row;
                            $childRow->id = $row->id . '_child_wide_body_' . $index; // Create a unique identifier
                            $childRow->abbr = $row->abbr . ' ' . $service . '-' . $childService['staff_req'];
                            $childRow->type = $row->type;
                            $childRow->has_child = 0; // Prevent infinite recursion

                            // Set wide body service attributes from child data

                            if ($service == 'D') {

                                $childRow->dep_staff_req = $childService['staff_req'] ?? null;
                                $childRow->dep_report_time =  $childService['report_time'] ?? null;
                                $childRow->dep_report_type =  $childService['report_type'] ?? null;
                                $childRow->dep_release_time = $childService['release_time'] ?? null;
                                $childRow->dep_release_type = $childService['release_type'] ?? null;
                            } elseif ($service == 'A') {
                                $childRow->arr_staff_req = $childService['staff_req'] ?? null;
                                $childRow->arr_report_time =  $childService['report_time'] ?? null;
                                $childRow->arr_report_type =  $childService['report_type'] ?? null;
                                $childRow->arr_release_time = $childService['release_time'] ?? null;
                                $childRow->arr_release_type = $childService['release_type'] ?? null;
                            } elseif ($service == 'T') {
                                $childRow->turn_staff_req = $childService['staff_req'] ?? null;
                                $childRow->turn_report_time = $childService['report_time'] ?? null;
                                $childRow->turn_report_type = $childService['report_type'] ?? null;
                                $childRow->turn_release_time = $childService['release_time'] ?? null;
                                $childRow->turn_release_type = $childService['release_type'] ?? null;
                            }

                            //                                $childRow->wide_body_staff_req = $childService['staff_req'] ?? null;
                            //                                $childRow->wide_body_report_time = $childService['report_time'] ?? null;
                            //                                $childRow->wide_body_report_type = $childService['report_type'] ?? null;
                            //                                $childRow->wide_body_release_time = $childService['release_time'] ?? null;
                            //                                $childRow->wide_body_release_type = $childService['release_type'] ?? null;

                            $childRow->css_class = "child-row";
                            $childRow->is_parent = false;

                            $processedData[] = $childRow;
                        }
                    }
                    //
                    if (isset($childData['narrow_body']) && is_array($childData['narrow_body'])) {
                        foreach ($childData['narrow_body'] as $index => $childService) {
                            $childRow = clone $row;
                            $childRow->id = $row->id . '_child_narrow_body_' . $index;
                            $childRow->abbr = $row->abbr . ' ' . $service . '-' . $childService['staff_req'];
                            $childRow->type = $row->type;
                            $childRow->has_child = 0;

                            if ($service == 'D') {

                                $childRow->dep_staff_req = $childService['staff_req'] ?? null;
                                $childRow->dep_report_time =  $childService['report_time'] ?? null;
                                $childRow->dep_report_type =  $childService['report_type'] ?? null;
                                $childRow->dep_release_time = $childService['release_time'] ?? null;
                                $childRow->dep_release_type = $childService['release_type'] ?? null;
                            } elseif ($service == 'A') {
                                $childRow->arr_staff_req = $childService['staff_req'] ?? null;
                                $childRow->arr_report_time =  $childService['report_time'] ?? null;
                                $childRow->arr_report_type =  $childService['report_type'] ?? null;
                                $childRow->arr_release_time = $childService['release_time'] ?? null;
                                $childRow->arr_release_type = $childService['release_type'] ?? null;
                            } elseif ($service == 'T') {
                                $childRow->turn_staff_req = $childService['staff_req'] ?? null;
                                $childRow->turn_report_time = $childService['report_time'] ?? null;
                                $childRow->turn_report_type = $childService['report_type'] ?? null;
                                $childRow->turn_release_time = $childService['release_time'] ?? null;
                                $childRow->turn_release_type = $childService['release_type'] ?? null;
                            }

                            //                                $childRow->narrow_body_staff_req = $childService['staff_req'] ?? null;
                            //                                $childRow->narrow_body_report_time = $childService['report_time'] ?? null;
                            //                                $childRow->narrow_body_report_type = $childService['report_type'] ?? null;
                            //                                $childRow->narrow_body_release_time = $childService['release_time'] ?? null;
                            //                                $childRow->narrow_body_release_type = $childService['release_type'] ?? null;

                            $childRow->css_class = "child-row";
                            $childRow->is_parent = false;

                            $processedData[] = $childRow;
                        }
                    }
                    //
                    if (isset($childData['Aircraft']) && is_array($childData['Aircraft'])) {
                        foreach ($childData['Aircraft'] as $index => $childService) {
                            $childRow = clone $row;
                            $childRow->id = $row->id . '_child_Aircraft_' . $index;
                            $childRow->abbr = $row->abbr . ' ' . $service . '-' . $childService['staff_req'];
                            $childRow->type = $row->type;
                            $childRow->has_child = 0;

                            if ($service == 'D') {

                                $childRow->dep_staff_req = $childService['staff_req'] ?? null;
                                $childRow->dep_report_time =  $childService['report_time'] ?? null;
                                $childRow->dep_report_type =  $childService['report_type'] ?? null;
                                $childRow->dep_release_time = $childService['release_time'] ?? null;
                                $childRow->dep_release_type = $childService['release_type'] ?? null;
                            } elseif ($service == 'A') {
                                $childRow->arr_staff_req = $childService['staff_req'] ?? null;
                                $childRow->arr_report_time =  $childService['report_time'] ?? null;
                                $childRow->arr_report_type =  $childService['report_type'] ?? null;
                                $childRow->arr_release_time = $childService['release_time'] ?? null;
                                $childRow->arr_release_type = $childService['release_type'] ?? null;
                            } elseif ($service == 'T') {
                                $childRow->turn_staff_req = $childService['staff_req'] ?? null;
                                $childRow->turn_report_time = $childService['report_time'] ?? null;
                                $childRow->turn_report_type = $childService['report_type'] ?? null;
                                $childRow->turn_release_time = $childService['release_time'] ?? null;
                                $childRow->turn_release_type = $childService['release_type'] ?? null;
                            }

                            //                                $childRow->Aircraft_staff_req = $childService['staff_req'] ?? null;
                            //                                $childRow->Aircraft_body_report_time = $childService['report_time'] ?? null;
                            //                                $childRow->Aircraft_body_report_type = $childService['report_type'] ?? null;
                            //                                $childRow->Aircraft_body_release_time = $childService['release_time'] ?? null;
                            //                                $childRow->Aircraft_body_release_type = $childService['release_type'] ?? null;

                            $childRow->css_class = "child-row";
                            $childRow->is_parent = false;

                            $processedData[] = $childRow;
                        }
                    }
                    //
                    if (isset($childData['booked_load']) && is_array($childData['booked_load'])) {
                        foreach ($childData['booked_load'] as $index => $childService) {
                            $childRow = clone $row;
                            $childRow->id = $row->id . '_child_booked_load_' . $index;
                            $childRow->abbr = $row->abbr . ' ' . $service . '-' . $childService['staff_req'];
                            $childRow->type = $row->type;
                            $childRow->has_child = 0;

                            if ($service == 'D') {

                                $childRow->dep_staff_req = $childService['staff_req'] ?? null;
                                $childRow->dep_report_time =  $childService['report_time'] ?? null;
                                $childRow->dep_report_type =  $childService['report_type'] ?? null;
                                $childRow->dep_release_time = $childService['release_time'] ?? null;
                                $childRow->dep_release_type = $childService['release_type'] ?? null;
                            } elseif ($service == 'A') {
                                $childRow->arr_staff_req = $childService['staff_req'] ?? null;
                                $childRow->arr_report_time =  $childService['report_time'] ?? null;
                                $childRow->arr_report_type =  $childService['report_type'] ?? null;
                                $childRow->arr_release_time = $childService['release_time'] ?? null;
                                $childRow->arr_release_type = $childService['release_type'] ?? null;
                            } elseif ($service == 'T') {
                                $childRow->turn_staff_req = $childService['staff_req'] ?? null;
                                $childRow->turn_report_time = $childService['report_time'] ?? null;
                                $childRow->turn_report_type = $childService['report_type'] ?? null;
                                $childRow->turn_release_time = $childService['release_time'] ?? null;
                                $childRow->turn_release_type = $childService['release_type'] ?? null;
                            }

                            //                                $childRow->booked_load_staff_req = $childService['staff_req'] ?? null;
                            //                                $childRow->booked_load_report_time = $childService['report_time'] ?? null;
                            //                                $childRow->booked_load_report_type = $childService['report_type'] ?? null;
                            //                                $childRow->booked_load_release_time = $childService['release_time'] ?? null;
                            //                                $childRow->booked_load_release_type = $childService['release_type'] ?? null;

                            $childRow->css_class = "child-row";
                            $childRow->is_parent = false;


                            $processedData[] = $childRow;
                        }
                    }
                }
            }

            //                dd($processedData);

            return DataTables::of($processedData)
                ->addIndexColumn()
                ->editColumn('abbr', function ($row) {
                    $service = '';
                    $staffReq = '';


                    // Check if it's a parent row
                    if ($row->departure_service == 1) {
                        $service = 'D';
                        $staffReq = $row->dep_staff_req ?? '';
                    } elseif ($row->arrival_service == 1) {
                        $service = 'A';
                        $staffReq = $row->arr_staff_req ?? '';
                    } elseif ($row->turnaround_service == 1) {
                        $service = 'T';
                        $staffReq = $row->turn_staff_req ?? '';
                    }

                    if ($row->is_parent) {
                        return $row->abbr . ' ' . $service  . '-' . $staffReq;
                    }

                    // Child rows sirf abbr show karain
                    return $row->abbr;
                    //




                })
                ->editColumn('configuration_type', function ($row) {

                    $configuration_type = $row->type;
                    $configs = $row->airlineSlaServiceConfigs;
                    if (isset($configs) && count($configs) > 0) {
                        $configuration = "";
                        foreach ($configs as $key => $config) {
                            if ($config->type == "A/C Type") {
                                $configuration  .=  $config->aircraftType->icao . " | ";
                            } elseif ($config->type == "Body Type") {
                                $configuration .= $config->body_type . " | ";
                            } elseif ($config->type == "Booked Load") {
                                $configuration .=  $config->passengers . " | ";
                                //                                $configuration .= '<span class="release-time">' . $config->passengers . ' | </span>';
                            }
                        }
                        $configuration = rtrim($configuration, ' | ');
                        $configuration_type .= " | " . $configuration;
                    }
                    return  $configuration_type;
                })

                ->addColumn('type', function ($row) {
                    return $row->type;
                })
                ->addColumn('turn_report_time', function ($row) {
                    return $row->turn_report_time ? formatMinutes($row->turn_report_time) : null;
                })
                ->addColumn('turn_release_time', function ($row) {
                    return $row->turn_release_time ? formatMinutes($row->turn_release_time) : null;
                })
                ->addColumn('tur_duration', function ($row) {
                    $turn_report_time = $row->turn_report_time ? $row->turn_report_time : null;
                    $turn_release_time = $row->turn_release_time ? $row->turn_release_time : null;

                    if (is_null($turn_report_time) && is_null($turn_release_time)) {
                        return null; // Show null instead of 0
                    }

                    if ($row->turn_report_type == "Before Arrival" && $row->turn_release_type == "Before Departure") {
                        $tur_duration =  abs($turn_report_time - $turn_release_time);
                        return formatMinutes($tur_duration);
                    } elseif ($row->turn_report_type == "After Arrival" && $row->turn_release_type == "After Departure") {
                        $tur_duration = abs($turn_report_time - $turn_release_time);
                        return formatMinutes($tur_duration);
                    } else {
                        $tur_duration = ($turn_report_time + $turn_release_time);
                        return formatMinutes($tur_duration);
                    }
                })

                ->addColumn('arr_report_time', function ($row) {
                    return $row->arr_report_time ? formatMinutes($row->arr_report_time) : $row->arr_report_time;
                })
                ->addColumn('arr_release_time', function ($row) {
                    return $row->arr_release_time ? formatMinutes($row->arr_release_time) : $row->arr_release_time;
                })
                ->addColumn('arr_duration', function ($row) {
                    $arr_report_time = $row->arr_report_time ? $row->arr_report_time : null;
                    $arr_release_time = $row->arr_release_time ? $row->arr_release_time : null;

                    if (is_null($arr_report_time) && is_null($arr_release_time)) {
                        return null; // Show null instead of 0
                    }

                    if ($row->arr_report_type == "After Arrival" && $row->arr_release_type == "After Arrival") {

                        $arr_duration = abs($arr_report_time - $arr_release_time);
                        return formatMinutes($arr_duration);
                    } elseif ($row->arr_report_type == "Before Arrival" && $row->arr_release_type == "Before Arrival") {
                        $arr_duration = abs($arr_report_time - $arr_release_time);
                        return formatMinutes($arr_duration);
                    } else {
                        $arr_duration = ($arr_report_time + $arr_release_time);
                        return formatMinutes($arr_duration);
                    }
                })
                ->addColumn('dep_report_time', function ($row) {
                    return $row->dep_report_time ? formatMinutes($row->dep_report_time) : $row->dep_report_time;
                })
                ->addColumn('dep_release_time', function ($row) {
                    return $row->dep_release_time ? formatMinutes($row->dep_release_time) : $row->dep_release_time;
                })
                ->editColumn('dep_duration', function ($row) {
                    $dep_report_time = $row->dep_report_time ? $row->dep_report_time : null;
                    $dep_release_time = $row->dep_release_time ? $row->dep_release_time : null;

                    if (is_null($dep_report_time) && is_null($dep_release_time)) {
                        return null; // Show null instead of 0
                    }

                    if ($row->dep_report_type == "Before Departure" && $row->dep_release_type == "Before Departure") {

                        $dep_duration =  abs($dep_report_time - $dep_release_time);
                        return formatMinutes($dep_duration);
                    } elseif ($row->dep_release_type == "After Departure" &&  $row->dep_report_type == "After Departure") {
                        $dep_duration = abs($dep_report_time - $dep_release_time);
                        return formatMinutes($dep_duration);
                    } else {
                        $dep_duration =  ($dep_report_time + $dep_release_time);
                        return formatMinutes($dep_duration);
                    }
                })
                ->addColumn('actions', function ($row) {
                    return '<button class="editBtn2" data-id="' . $row->id . '" data-details=\'' . json_encode($row) . '\'>edit00</button>' .
                        '<button class="deleteBtn2" data-id="' . $row->id . '">Delete00</button>';
                })
                ->rawColumns(['abbr', 'configuration_type', 'type', 'turn_report_time', 'turn_release_time', 'tur_duration', 'arr_report_time', 'arr_release_time', 'arr_duration', 'dep_report_time', 'dep_release_time', 'dep_duration', 'actions'])
                ->make(true);
        }

        return view('pages.apps.airlines.partials.airline.list', [
            'airlineId' => $airlineId,
        ]);
    }



    function calculateDuration($start, $end)
    {
        if ($start && $end) {
            $duration = ($start - $end);
            return formatMinutes($duration);
        }
        return ' ';
    }

    public function Add(Request $request)
    {
        //        dd($request->all());
        DB::beginTransaction();

        try {
            $validatedData = $request->validate([
                'airport_ids' => 'required|array',
                'airline_id' => 'required',
                'service_ids' => 'required|array',
            ]);

            $validatedData['airport_ids'] = array_diff($validatedData['airport_ids'], ['select-all']);
            $validatedData['service_ids'] = array_diff($validatedData['service_ids'], ['select-all']);

            foreach ($validatedData['airport_ids'] as $key => $airport_id) {
                foreach ($validatedData['service_ids'] as $serviceId) {
                    //                    $exist = Sla::where([
                    //                        'airport_id' => $airport_id,
                    //                        'airline_id' => $validatedData['airline_id'],
                    //                        'service_id' => $serviceId,
                    //                    ])->first();
                    //
                    //
                    //                    if (empty($exist)) {
                    //                        $sla = Sla::create([
                    //                            'airport_id' => $airport_id,
                    //                            'airline_id' => $validatedData['airline_id'],
                    //                            'service_id' => $serviceId,
                    //                        ]);
                    //
                    //                    } else {
                    //                        $exist->is_deleted = false;
                    //                        $exist->save();
                    //                    }
                    //
                    //                    $airlineSlaService = AirlineSlaService::where('airline_sla_id', $exist->id)->first();
                    //                    if ($airlineSlaService) {
                    //                        $airlineSlaService->status = 'Active';
                    //                        $airlineSlaService->save();
                    //                    }else{
                    //                        $servicedata = Service::find($serviceId);
                    //
                    //                        AirlineSlaService::create([
                    //                            'airline_sla_id' => $sla->id,
                    //                            'effective_from' => $request->effective_from ? $request->effective_from : Carbon::now()->format('Y-m-d'),
                    //                            'effective_to' => $request->effective_to ? $request->effective_to : null,
                    //                            'name' => $servicedata->name,
                    //                            'abbr' => $servicedata->abbr,
                    //                            'enabled' => $servicedata->enabled ?? null,
                    //                            'position'  =>  $servicedata->position ?? null,
                    //
                    //                            'include_all_stations' => $servicedata->include_all_stations,
                    //
                    //                            'turnaround_service'        => $servicedata->turnaround_service ?? null,
                    //                            'turn_staff_req'            => $servicedata->turn_staff_req ?? null,
                    //                            'turn_staff_min'            => $servicedata->turn_staff_min ?? null,
                    //                            'turn_report_time'          => $servicedata->turn_report_time ?? null,
                    //                            'turn_report_type'          => $servicedata->turn_report_type ?? null,
                    //                            'turn_release_time'         => $servicedata->turn_release_time ?? null,
                    //                            'turn_release_type'         => $servicedata->turn_release_type ?? null,
                    //
                    //                            'departure_service' => $servicedata->departure_service ?? null,
                    //                            'dep_staff_req' => $servicedata->dep_staff_req ?? null,
                    //                            'dep_staff_min' => $servicedata->dep_staff_min ?? null,
                    //                            'dep_report_time' => $servicedata->dep_report_time ?? null,
                    //                            'dep_report_type' => $servicedata->dep_report_type ?? null,
                    //                            'dep_release_time' => $servicedata->dep_release_time ?? null,
                    //                            'dep_release_type' => $servicedata->dep_release_type ?? null,
                    //
                    //                            'arrival_service' => $servicedata->arrival_service ?? null,
                    //                            'arr_staff_req' => $servicedata->arr_staff_req ?? null,
                    //                            'arr_staff_min' => $servicedata->arr_staff_min ?? null,
                    //                            'arr_report_time' => $servicedata->arr_report_time ?? null,
                    //                            'arr_report_type' => $servicedata->arr_report_type ?? null,
                    //                            'arr_release_time' => $servicedata->arr_release_time ?? null,
                    //                            'arr_release_type' => $servicedata->arr_release_type ?? null,
                    //
                    //                        ]);
                    //                    }

                    $exist = Sla::where([
                        'airport_id' => $airport_id,
                        'airline_id' => $validatedData['airline_id'],
                        'service_id' => $serviceId,
                    ])->first();

                    if (empty($exist)) {
                        $sla = Sla::create([
                            'airport_id' => $airport_id,
                            'airline_id' => $validatedData['airline_id'],
                            'service_id' => $serviceId,
                        ]);
                    } else {
                        $exist->is_deleted = false;
                        $exist->save();
                        $sla = $exist;
                    }

                    $airlineSlaService = AirlineSlaService::where('airline_sla_id', $sla->id)->first();

                    if ($airlineSlaService) {
                        $airlineSlaService->status = 'Active';
                        $airlineSlaService->save();
                    } else {
                        $servicedata = Service::find($serviceId);

                        AirlineSlaService::create([
                            'airline_sla_id' => $sla->id,
                            'effective_from' => $request->effective_from ?? Carbon::now()->format('Y-m-d'),
                            'effective_to' => $request->effective_to ?? null,
                            'name' => $servicedata->name,
                            'abbr' => $servicedata->abbr,
                            'enabled' => $servicedata->enabled ?? null,
                            'position'  => $servicedata->position ?? null,

                            'include_all_stations' => $servicedata->include_all_stations,

                            'turnaround_service'        => $servicedata->turnaround_service ?? null,
                            'turn_staff_req'            => $servicedata->turn_staff_req ?? null,
                            'turn_staff_min'            => $servicedata->turn_staff_min ?? null,
                            'turn_report_time'          => $servicedata->turn_report_time ?? null,
                            'turn_report_type'          => $servicedata->turn_report_type ?? null,
                            'turn_release_time'         => $servicedata->turn_release_time ?? null,
                            'turn_release_type'         => $servicedata->turn_release_type ?? null,

                            'departure_service' => $servicedata->departure_service ?? null,
                            'dep_staff_req' => $servicedata->dep_staff_req ?? null,
                            'dep_staff_min' => $servicedata->dep_staff_min ?? null,
                            'dep_report_time' => $servicedata->dep_report_time ?? null,
                            'dep_report_type' => $servicedata->dep_report_type ?? null,
                            'dep_release_time' => $servicedata->dep_release_time ?? null,
                            'dep_release_type' => $servicedata->dep_release_type ?? null,

                            'arrival_service' => $servicedata->arrival_service ?? null,
                            'arr_staff_req' => $servicedata->arr_staff_req ?? null,
                            'arr_staff_min' => $servicedata->arr_staff_min ?? null,
                            'arr_report_time' => $servicedata->arr_report_time ?? null,
                            'arr_report_type' => $servicedata->arr_report_type ?? null,
                            'arr_release_time' => $servicedata->arr_release_time ?? null,
                            'arr_release_type' => $servicedata->arr_release_type ?? null,
                        ]);
                    }
                }
            }

            DB::commit();

            // Save User Activity Here
            $airline = Airline::find($validatedData['airline_id']);
            $CreatedAirports = !empty($validatedData['airport_ids']) ? Airport::whereIn('id', $validatedData['airport_ids'])->pluck('iata_code')->toArray() : null;
            $CreatedServices = !empty($validatedData['service_ids']) ? Service::whereIn('id', $validatedData['service_ids'])->pluck('abbr')->toArray() : null;

            $CreatedValue = [
                ['key' => 'Airline', 'value' => $airline != null ? ($airline->name != null ? ucwords($airline->name) : strtoupper($airline->icao) . ' (' . strtoupper($airline->iata) . ')')  : 'N/A'],
                ['key' => 'Airports', 'value' =>  !empty($CreatedAirports) && isset($CreatedAirports) ? implode(' | ', $CreatedAirports) : 'N/A'],
                ['key' => 'Services', 'value' =>  !empty($CreatedServices) && isset($CreatedServices) ? implode(' | ', $CreatedServices) : 'N/A'],
                ['key' => 'Effective Date', 'value' =>  $request->filled('effective_from') ? Carbon::parse($request->effective_from)->format('Y-m-d') : Carbon::now()->format('Y-m-d')],
                ['key' => 'Discontinue Date', 'value' =>  $request->filled('effective_to') ? Carbon::parse($request->effective_to)->format('Y-m-d') : 'N/A'],
            ];

            $module = Module::where('name', 'Airline Detail SLA')->first();



            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' =>  !empty($CreatedServices) && isset($CreatedServices) ? implode(' | ', $CreatedServices) : '',
                    'airlineId' => $airline->id,
                ]
            );

            Flasher::addSuccess('SLA and associated services added');
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);


            //            return response()->json(['message' => 'SLA and associated services added']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['error' => 'Failed to add SLA and associated services. Error: ' . $e->getMessage()], 500);
        }
    }



    public function delete(Request $request, $id)
    {
        //        dd($request->all());

        $deleteType = $request->input('delete_type');
        $rowId = $request->input('row_id');


        // Save User Activity Here
        $airlineSlaService = AirlineSlaService::find($rowId);

        $sla = Sla::find($airlineSlaService->airline_sla_id);

        $DeletedService = Service::where('id', $sla->service_id)->first();
        $DeletedAirport = Airport::where('id', $sla->airport_id)->first();


        $module = Module::where('name', 'Airline Detail SLA')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' => (($DeletedAirport != null && isset($DeletedAirport)) ? $DeletedAirport->iata_code : '') . ' | ' . (($DeletedService != null && isset($DeletedService)) ? $DeletedService->abbr : ''),
                'airlineId' => $sla->airline_id,
            ]
        );

        if ($deleteType === 'child') {
            $airlineSlaService->has_child = 0;
            $airlineSlaService->child_service_data = null;
            $airlineSlaService->save();
        } elseif ($deleteType === 'parent') {

            if (!$airlineSlaService) {
                Flasher::addError('AirlineSlaService not found');
                return response()->json([
                    'flasher' => Flasher::render(),
                    'success' => false,
                ]);
            }

            try {

                // Check Type
                if ($airlineSlaService->type === 'A/C Type' || $airlineSlaService->type === 'Body Type' || $airlineSlaService->type === 'Booked Load') {
                    $airlineSlaService->delete();
                } else {
                    $sla->is_deleted = true;
                    // Soft delete related Staff AirlineSla
                    if($sla){
                        StaffAirlineSla::where('service_id', $sla->service_id)->where('airport_id', $sla->airport_id)
                            ->update(['deleted_at' => now()]);
                    }

                    $sla->save();

                }



//                if (AirlineSlaService::where('airline_sla_id', $sla->id)->count() === 0) {
//                    \DB::table('staff_airline_slas')->where(['service_id'=> $sla->service_id,'airport_id'=>$sla->airport_id])->delete();
////                    $sla->delete();
//                }

            } catch (\Exception $e) {
                Flasher::addError('Failed to delete AirlineSlaService');
                $response = [
                    'flasher' => Flasher::render(),
                    'success' => true,
                ];
                return response()->json($response);
            }
        }

        Flasher::addSuccess('AirlineSlaService deleted');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);
    }

    public function fetch(Request $request)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        $id = $request->input('id');
        $slaService = AirlineSlaService::where('id', $id)->first();

        $slaService->child_rows = json_decode($slaService->child_service_data, true);


        return response()->json($slaService);
    }

    public function getServices(Request $request)
    {
        $airlineId = $request->input('airline_id');
        $airportId = $request->input('airport_id');

        $slas = Sla::where('airline_id', $airlineId)
            ->where('airport_id', $airportId)
            ->with('services')
            ->get();

        if ($slas->isEmpty()) {
            $allServices = Service::select('id', 'name', 'abbr')->get();
            return response()->json(['allServices' => $allServices]);
        }

        $assignedServicesDetails = $slas->pluck('services')->flatten();


        $unassignedServices = Service::whereNotIn('id', $assignedServicesDetails->pluck('id'))
            ->select('id', 'name', 'abbr')
            ->get();

        return response()->json(['assignedServices' => $assignedServicesDetails, 'unassignedServices' => $unassignedServices]);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'nullable',
            'abbr' => 'nullable',
            'position' => 'nullable',
            'enabled' => 'nullable',
            'effective_from' => 'nullable',
            'effective_to' => 'nullable',
            'include_all_stations' => 'nullable',
            'turnaround_service' => 'nullable',
            'turn_staff_req' => 'nullable',
            'turn_staff_min' => 'nullable',
            'turn_report_time' => 'nullable',
            'turn_release_time' => 'nullable',
            'departure_service' => 'nullable',
            'dep_staff_req' => 'nullable',
            'dep_staff_min' => 'nullable',
            'dep_report_time' => 'nullable',
            'dep_release_time' => 'nullable',
            'arrival_service' => 'nullable',
            'arr_staff_req' => 'nullable',
            'arr_staff_min' => 'nullable',
            'arr_report_time' => 'nullable',
            'arr_release_time' => 'nullable',
        ]);

        $arr_service = $request->input('arrival_service');
        $dep_service = $request->input('departure_service');
        $turn_service = $request->input('turnaround_service');

        $servicesData = [];
        $hasChild = 0;

        // Arrival Data (Only if arrival_service is "1")
        if ($arr_service == "1") {
            $arrivalData = [];

            $staffReqs = $request->input('arr_child_staff_req', []);
            $reportTimes = $request->input('arr_child_report_time', []);
            $reportTypes = $request->input('arr_child_report_type', []);
            $releaseTimes = $request->input('arr_child_release_time', []);
            $releaseTypes = $request->input('arr_child_release_type', []);

            // Loop through data and create structured objects
            foreach ($staffReqs as $index => $staffReq) {
                $arrivalData[] = [
                    'staff_req' => $staffReq,
                    'report_time' => $reportTimes[$index] ?? null,
                    'report_type' => $reportTypes[$index] ?? null,
                    'release_time' => $releaseTimes[$index] ?? null,
                    'release_type' => $releaseTypes[$index] ?? null,
                ];
            }

            // Only add "arrival" key if data exists
            if (!empty($arrivalData)) {
                $hasChild = 1;
                $servicesData['arrival'] = $arrivalData;
            }
        }

        // Departure Data (Only if departure_service is "1")
        if ($dep_service == "1") {
            $departureData = [];


            $staffReqs = $request->input('dep_child_staff_req', []);
            $reportTimes = $request->input('dep_child_report_time', []);
            $reportTypes = $request->input('dep_child_report_type', []);
            $releaseTimes = $request->input('dep_child_release_time', []);
            $releaseTypes = $request->input('dep_child_release_type', []);


            foreach ($staffReqs as $index => $staffReq) {
                $departureData[] = [
                    'staff_req' => $staffReq,
                    'report_time' => $reportTimes[$index] ?? null,
                    'report_type' => $reportTypes[$index] ?? null,
                    'release_time' => $releaseTimes[$index] ?? null,
                    'release_type' => $releaseTypes[$index] ?? null,
                ];
            }

            if (!empty($departureData)) {
                $hasChild = 1;
                $servicesData['departure'] = $departureData;
            }
        }



        if ($turn_service == "1") {
            $turnaroundData = [];

            $staffReqs = $request->input('turn_child_staff_req', []);
            $reportTimes = $request->input('turn_child_report_time', []);
            $reportTypes = $request->input('turn_child_report_type', []);
            $releaseTimes = $request->input('turn_child_release_time', []);
            $releaseTypes = $request->input('turn_child_release_type', []);

            foreach ($staffReqs as $index => $staffReq) {
                $turnaroundData[] = [
                    'staff_req' => $staffReq,
                    'report_time' => $reportTimes[$index] ?? null,
                    'report_type' => $reportTypes[$index] ?? null,
                    'release_time' => $releaseTimes[$index] ?? null,
                    'release_type' => $releaseTypes[$index] ?? null,
                ];
            }

            if (!empty($turnaroundData)) {
                $hasChild = 1;
                $servicesData['turnaround'] = $turnaroundData;
            }
        }

        // Save User Activity Here

        $UpdatedairlineSlaService = AirlineSlaService::find($id);
        $UpdatedSla = Sla::find($UpdatedairlineSlaService->airline_sla_id);
        $UpdatedService = Service::where('id', $UpdatedSla->service_id)->first();
        $UpdatedAirport = Airport::where('id', $UpdatedSla->airport_id)->first();

        // Decode the child service data
        $childServices = $UpdatedairlineSlaService->child_service_data
            ? json_decode($UpdatedairlineSlaService->child_service_data, true)
            : [];

        // Function to format child services as flat key-value pairs
        $formatChildServices = function ($services, $prefix) {
            $result = [];
            $counter = 1;

            foreach ($services as $service) {
                $result[$prefix . '_CHILD_' . $counter . '_STAFF_REQ'] = $service['staff_req'] ?? '';
                $result[$prefix . '_CHILD_' . $counter . '_REPORT_TIME'] = ($service['report_time'] ?? '') . ' Minutes ' . ($service['report_type'] ?? '');
                $result[$prefix . '_CHILD_' . $counter . '_RELEASE_TIME'] = ($service['release_time'] ?? '') . ' Minutes ' . ($service['release_type'] ?? '');
                $counter++;
            }

            return $result;
        };

        // Prepare all old values
        $oldValues = [
            // Basic Information
            'ABBR' => $UpdatedairlineSlaService->abbr,
            'Name' => $UpdatedairlineSlaService->name,
            'INCLUDE_ALL_STATIONS' => $UpdatedairlineSlaService->include_all_stations ? "True" : "False",
        ];

        // Departure Service and its children
        $oldValues = array_merge($oldValues, [
            // Departure Parent Service
            'DEPARTURE_SERVICE' => (bool)$UpdatedairlineSlaService->departure_service,
            'DEP_STAFF_REQ' => $UpdatedairlineSlaService->dep_staff_req ?: '',
            'DEP_STAFF_MIN' => $UpdatedairlineSlaService->dep_staff_min ?: '',
            'DEP_REPORT_TIME' => $UpdatedairlineSlaService->dep_report_time
                ? $UpdatedairlineSlaService->dep_report_time . ' Minutes ' . $UpdatedairlineSlaService->dep_report_type
                : '',
            'DEP_RELEASE_TIME' => $UpdatedairlineSlaService->dep_release_time
                ? $UpdatedairlineSlaService->dep_release_time . ' Minutes ' . $UpdatedairlineSlaService->dep_release_type
                : '',
        ], $formatChildServices($childServices['departure'] ?? [], 'DEP'));

        // Arrival Service and its children
        $oldValues = array_merge($oldValues, [
            // Arrival Parent Service
            'ARRIVAL_SERVICE' => (bool)$UpdatedairlineSlaService->arrival_service,
            'ARR_STAFF_REQ' => $UpdatedairlineSlaService->arr_staff_req ? $UpdatedairlineSlaService->arr_staff_req : '',
            'ARR_STAFF_MIN' => $UpdatedairlineSlaService->arr_staff_min ? $UpdatedairlineSlaService->arr_staff_min : '',
            'ARR_REPORT_TIME' => $UpdatedairlineSlaService->arr_report_time
                ? $UpdatedairlineSlaService->arr_report_time . ' Minutes ' . $UpdatedairlineSlaService->arr_report_type
                : '',
            'ARR_RELEASE_TIME' => $UpdatedairlineSlaService->arr_release_time
                ? $UpdatedairlineSlaService->arr_release_time . ' Minutes ' . $UpdatedairlineSlaService->arr_release_type
                : '',
        ], $formatChildServices($childServices['arrival'] ?? [], 'ARR'));

        // Turnaround Service and its children
        $oldValues = array_merge($oldValues, [
            // Turnaround Parent Service
            'TURNAROUND_SERVICE' => (bool)$UpdatedairlineSlaService->turnaround_service,
            'TURN_STAFF_REQ' => $UpdatedairlineSlaService->turn_staff_req ?: '',
            'TURN_STAFF_MIN' => $UpdatedairlineSlaService->turn_staff_min ?: '',
            'TURN_REPORT_TIME' => $UpdatedairlineSlaService->turn_report_time
                ? $UpdatedairlineSlaService->turn_report_time . ' Minutes ' . $UpdatedairlineSlaService->turn_report_type
                : '',
            'TURN_RELEASE_TIME' => $UpdatedairlineSlaService->turn_release_time
                ? $UpdatedairlineSlaService->turn_release_time . ' Minutes ' . $UpdatedairlineSlaService->turn_release_type
                : '',
        ], $formatChildServices($childServices['turnaround'] ?? [], 'TURN'));


        $newValues = [
            'ABBR' => $request->abbr,
            'Name' => $request->name,
            'INCLUDE_ALL_STATIONS' => $request->input('include_all_stations')  ? "True" : "False",
        ];

        // Departure Service and its children
        $newValues = array_merge($newValues, [
            'DEPARTURE_SERVICE' => (bool)$request->input('departure_service'),
            'DEP_STAFF_REQ' => $request->input('departure_service') ? $request->input('dep_staff_req') : '',
            'DEP_STAFF_MIN' => $request->input('departure_service') ? $request->input('dep_staff_min') : '',
            'DEP_REPORT_TIME' => $request->input('departure_service') ? $request->input('dep_report_time') . ' Minutes ' . $request->input('dep_report_type') : '',
            'DEP_RELEASE_TIME' => $request->input('departure_service') ? $request->input('dep_release_time') . ' Minutes ' . $request->input('dep_release_type') : '',
        ]);


        if (!empty($servicesData['departure'])) {
            $depCounter = 1;
            foreach ($servicesData['departure'] as $depChild) {
                $newValues['DEP_CHILD_' . $depCounter . '_STAFF_REQ'] = $depChild['staff_req'] ?? '';
                $newValues['DEP_CHILD_' . $depCounter . '_REPORT_TIME'] = ($depChild['report_time'] ?? '') . ' Minutes ' . ($depChild['report_type'] ?? '');
                $newValues['DEP_CHILD_' . $depCounter . '_RELEASE_TIME'] = ($depChild['release_time'] ?? '') . ' Minutes ' . ($depChild['release_type'] ?? '');
                $depCounter++;
            }
        }

        $newValues = array_merge($newValues, [
            'ARRIVAL_SERVICE' => (bool)$request->input('arrival_service'),
            'ARR_STAFF_REQ' => $request->input('arrival_service') ? $request->input('arr_staff_req') : '',
            'ARR_STAFF_MIN' => $request->input('arrival_service') ? $request->input('arr_staff_min') : '',
            'ARR_REPORT_TIME' => $request->input('arrival_service') ? $request->input('arr_report_time') . ' Minutes ' . $request->input('arr_report_type') : '',
            'ARR_RELEASE_TIME' => $request->input('arrival_service') ? $request->input('arr_release_time') . ' Minutes ' . $request->input('arr_release_type') : '',
        ]);

        if (!empty($servicesData['arrival'])) {
            $arrCounter = 1;
            foreach ($servicesData['arrival'] as $arrChild) {
                $newValues['ARR_CHILD_' . $arrCounter . '_STAFF_REQ'] = $arrChild['staff_req'] ?? '';
                $newValues['ARR_CHILD_' . $arrCounter . '_REPORT_TIME'] = ($arrChild['report_time'] ?? '') . ' Minutes ' . ($arrChild['report_type'] ?? '');
                $newValues['ARR_CHILD_' . $arrCounter . '_RELEASE_TIME'] = ($arrChild['release_time'] ?? '') . ' Minutes ' . ($arrChild['release_type'] ?? '');
                $arrCounter++;
            }
        }

        // Turnaround Service and its children
        $newValues = array_merge($newValues, [
            'TURNAROUND_SERVICE' => (bool)$request->input('turnaround_service'),
            'TURN_STAFF_REQ' => $request->input('turnaround_service') ? $request->input('turn_staff_req') : '',
            'TURN_STAFF_MIN' => $request->input('turnaround_service') ? $request->input('turn_staff_min') : '',
            'TURN_REPORT_TIME' => $request->input('turnaround_service') ? $request->input('turn_report_time') . ' Minutes ' . $request->input('turn_report_type') : '',
            'TURN_RELEASE_TIME' => $request->input('turnaround_service') ? $request->input('turn_release_time') . ' Minutes ' . $request->input('turn_release_type') : '',
        ]);

        if (!empty($servicesData['turnaround'])) {
            $turnCounter = 1;
            foreach ($servicesData['turnaround'] as $turnChild) {
                $newValues['TURN_CHILD_' . $turnCounter . '_STAFF_REQ'] = $turnChild['staff_req'] ?? '';
                $newValues['TURN_CHILD_' . $turnCounter . '_REPORT_TIME'] = ($turnChild['report_time'] ?? '') . ' Minutes ' . ($turnChild['report_type'] ?? '');
                $newValues['TURN_CHILD_' . $turnCounter . '_RELEASE_TIME'] = ($turnChild['release_time'] ?? '') . ' Minutes ' . ($turnChild['release_type'] ?? '');
                $turnCounter++;
            }
        }


        $allKeys = array_unique(array_merge(array_keys($oldValues), array_keys($newValues)));
        $changedValues = [];
        $childServiceChanges = [];

        foreach ($allKeys as $key) {
            $oldValue = $oldValues[$key] ?? 'N/A';
            $newValue = $newValues[$key] ?? 'N/A';

            if (preg_match('/^(DEP|ARR|TURN)_CHILD_\d+$/', $key)) {
                continue;
            }

            if ($oldValue != $newValue) {
                $changedValues[] = [
                    'key' => $key,
                    'old_value' => $oldValue,
                    'new_value' => $newValue
                ];
            }
        }

        $allKeys = array_unique(array_merge(array_keys($oldValues), array_keys($newValues)));
        $changedValues = [];

        // Track child services separately
        $childServiceChanges = [];

        foreach ($allKeys as $key) {
            // Skip if it's a child service counter key (DEP_CHILD_1, etc.)
            if (preg_match('/^(DEP|ARR|TURN)_CHILD_\d+$/', $key)) {
                continue;
            }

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

        foreach (['DEP', 'ARR', 'TURN'] as $prefix) {
            $oldChildren = array_filter($oldValues, function ($k) use ($prefix) {
                return str_starts_with($k, $prefix . '_CHILD_');
            }, ARRAY_FILTER_USE_KEY);

            $newChildren = array_filter($newValues, function ($k) use ($prefix) {
                return str_starts_with($k, $prefix . '_CHILD_');
            }, ARRAY_FILTER_USE_KEY);

            $oldCount = count($oldChildren) / 3;
            $newCount = count($newChildren) / 3;

            if ($oldCount != $newCount) {
                $childServiceChanges[] = [
                    'key' => $prefix . '_CHILD_SERVICES',
                    'old_value' => $oldCount . ' child services',
                    'new_value' => $newCount . ' child services'
                ];
            }
        }

        $allChanges = array_merge($changedValues, $childServiceChanges);

        if (!empty($allChanges)) {
            $module = Module::where('name', 'Airline Detail SLA')->first();


            $previousValues = [];
            $updatedValues = [];

            foreach ($allChanges as $change) {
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
                    'name' => (($UpdatedAirport != null && isset($UpdatedAirport)) ? $UpdatedAirport->iata_code : '') . ' | ' . (($UpdatedService != null && isset($UpdatedService)) ? $UpdatedService->abbr : ''),
                    'airlineId' => $UpdatedSla->airline_id,
                ]
            );
        }


        $airlineSlaService = AirlineSlaService::find($id);
        $isTurnaroundServiceNo = $request->input('turnaround_service') === '0';
        $isDepartureServiceNo = $request->input('departure_service') === '0';
        $isArrivalServiceNo = $request->input('arrival_service') === '0';

        $airlineSlaService->update([
            'name' => $request->input('name'),
            'abbr' => $request->input('abbr'),
            'position' => $request->input('position'),
            'enabled' => $request->input('enabled'),
            'effective_from' => $request->input('effective_from'),
            'effective_to' => $request->input('effective_to'),
            'include_all_stations' => $request->input('include_all_stations'),

            'turnaround_service' => $request->input('turnaround_service'),
            'turn_staff_req' => $isTurnaroundServiceNo ? null : $request->input('turn_staff_req'),
            'turn_staff_min' => $isTurnaroundServiceNo ? null : $request->input('turn_staff_min'),
            'turn_report_time' => $isTurnaroundServiceNo ? null : $request->input('turn_report_time'),
            'turn_report_type' => $isTurnaroundServiceNo ? null : $request->input('turn_report_type'),
            'turn_release_time' => $isTurnaroundServiceNo ? null : $request->input('turn_release_time'),
            'turn_release_type' => $isTurnaroundServiceNo ? null : $request->input('turn_release_type'),

            'departure_service' => $request->input('departure_service'),
            'dep_staff_req' => $isDepartureServiceNo ? null : $request->input('dep_staff_req'),
            'dep_staff_min' => $isDepartureServiceNo ? null : $request->input('dep_staff_min'),
            'dep_report_time' => $isDepartureServiceNo ? null : $request->input('dep_report_time'),
            'dep_report_type' => $isDepartureServiceNo ? null : $request->input('dep_report_type'),
            'dep_release_time' => $isDepartureServiceNo ? null : $request->input('dep_release_time'),
            'dep_release_type' => $isDepartureServiceNo ? null : $request->input('dep_release_type'),

            'arrival_service' => $request->input('arrival_service'),
            'arr_staff_req' => $isArrivalServiceNo ? null : $request->input('arr_staff_req'),
            'arr_staff_min' => $isArrivalServiceNo ? null : $request->input('arr_staff_min'),
            'arr_report_time' => $isArrivalServiceNo ? null : $request->input('arr_report_time'),
            'arr_report_type' => $isArrivalServiceNo ? null : $request->input('arr_report_type'),
            'arr_release_time' => $isArrivalServiceNo ? null : $request->input('arr_release_time'),
            'arr_release_type' => $isArrivalServiceNo ? null : $request->input('arr_release_type'),

            'has_child' => $hasChild,
            'child_service_data' => json_encode($servicesData),
        ]);

        Flasher::addSuccess('Airline SLA service updated');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }

    public function configSubmit(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'type'        =>  ['required'],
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
            $ass = AirlineSlaService::where('id', $request->airline_sla_service_id)->first();
            //            dd($ass);
            if (!empty($ass)) {
                $sla = Sla::where('id', $ass->airline_sla_id)->first();

                $type   =   $request->type;

                $existing = AirlineSlaService::where('airline_sla_id', $ass->airline_sla_id)
                    ->where('type', '!=', 'Default')
                    ->get();

                foreach ($existing as $entry) {
                    if ($entry->type != $type) {
                        $entry->update(['status' => 'Inactive']);
                    }
                }

                //                   AirlineSlaService::where('airline_sla_id', $ass->airline_sla_id)
                //                    ->where('type', '!=', 'Default')
                //                    ->update(['status' => 'Inactive']);



                if ($type == "A/C Type") {

                    if (isset($request->aircraft_type_id) && count($request->aircraft_type_id) > 0) {


                        //                        if ($request->input('update_service') == 'update') {
                        //                            $ass->where('type' ,'!=' ,'Default' )->update([  'status'=>'Inactive']);
                        //                        }

                        //                        if ($ass && $request->input('update_service') == 'update' && $ass->type != 'Default') {
                        //                            $ass->update(['status' => 'Inactive']);
                        //                        }


                        for ($i = 0; $i < count($request->aircraft_type_id); $i++) {


                            $parentId = $request->parent_id[$i] ?? null;
                            $aircraftchildData = [];
                            $servicesData = [];

                            if (!empty($request->aircraft_child_data)) {
                                foreach ($request->aircraft_child_data as $child) {
                                    if ($child['parentId'] === $parentId) {
                                        $aircraftchildData[] = [
                                            'staff_req' => $child['staffRequired'] ?? 0,
                                            'report_time'    => $child['reportTime'] ?? 0,
                                            'report_type'    => $child['reportType'] ?? '',
                                            'release_time'   => $child['releaseTime'] ?? 0,
                                            'release_type'   => $child['releaseType'] ?? '',
                                        ];
                                    }
                                }
                                $servicesData['Aircraft'] = $aircraftchildData;
                            }



                            // Determine if the parent has children
                            $hasChild = !empty($aircraftchildData) ? 1 : 0;


                            $ass_new_data = [
                                'airline_sla_id'    =>  $sla->id,
                                'effective_from'    =>  $ass->effective_from,
                                'effective_to'      =>  $ass->effective_to,
                                'name'              =>  $ass->name,
                                'abbr' => $ass->abbr,
                                'enabled' => $ass->enabled,
                                'position'  =>  $ass->position,
                                'include_all_stations' => $ass->include_all_stations,
                                'turnaround_service' => $ass->turnaround_service,
                                'turn_staff_req' => $ass->turn_staff_req,
                                'turn_staff_min' => $ass->turn_staff_min,
                                'turn_report_time' => $ass->turn_report_time,
                                'turn_report_time_check' => $ass->turn_report_time_check,
                                'turn_release_time' => $ass->turn_release_time,
                                'turn_release_time_check' => $ass->turn_release_time_check,
                                'departure_service' => $ass->departure_service,
                                'dep_staff_req' => $ass->dep_staff_req,
                                'dep_staff_min' => $ass->dep_staff_min,
                                'dep_report_time' => $ass->dep_report_time,
                                'dep_report_time_check' => $ass->dep_report_time_check,
                                'dep_release_time' => $ass->dep_release_time,
                                'dep_release_time_check' => $ass->dep_release_time_check,
                                'arrival_service' => $ass->arrival_service,
                                'arr_staff_req' => $ass->arr_staff_req,
                                'arr_staff_min' => $ass->arr_staff_min,
                                'arr_report_time' => $ass->arr_report_time,
                                'arr_report_time_check' => $ass->arr_report_time_check,
                                'arr_release_time' => $ass->arr_release_time,
                                'arr_release_time_check' => $ass->arr_release_time_check,
                                'type'  =>  $type,
                                'has_child'         =>  $hasChild,
                                'child_service_data' => json_encode($servicesData),
                            ];
                            if ($ass->turnaround_service == 1) {
                                $ass_new_data['turn_staff_req']     =   $request->aircraft_staff_require[$i] ?? 0;
                                $ass_new_data['turn_staff_min']     =   $request->aircraft_staff_minimum[$i] ?? 0;
                                $ass_new_data['turn_report_time']   =   $request->aircraft_report_time[$i] ?? 0;
                                $ass_new_data['turn_report_type']   =   $request->aircraft_report_type[$i] ?? '';
                                $ass_new_data['turn_release_time']  =   $request->aircraft_release_time[$i] ?? 0;
                                $ass_new_data['turn_release_type']  =   $request->aircraft_release_type[$i] ?? '';
                            } elseif ($ass->departure_service == 1) {
                                $ass_new_data['dep_staff_req']     =   $request->aircraft_staff_require[$i] ?? 0;
                                $ass_new_data['dep_staff_min']     =   $request->aircraft_staff_minimum[$i] ?? 0;
                                $ass_new_data['dep_report_time']   =   $request->aircraft_report_time[$i] ?? 0;
                                $ass_new_data['dep_report_type']   =   $request->aircraft_report_type[$i] ?? '';
                                $ass_new_data['dep_release_time']  =   $request->aircraft_release_time[$i] ?? 0;
                                $ass_new_data['dep_release_type']  =   $request->aircraft_release_type[$i] ?? '';
                            } elseif ($ass->arrival_service == 1) {
                                $ass_new_data['arr_staff_req']     =   $request->aircraft_staff_require[$i] ?? 0;
                                $ass_new_data['arr_staff_min']     =   $request->aircraft_staff_minimum[$i] ?? 0;
                                $ass_new_data['arr_report_time']   =   $request->aircraft_report_time[$i] ?? 0;
                                $ass_new_data['arr_report_type']   =   $request->aircraft_report_type[$i] ?? '';
                                $ass_new_data['arr_release_time']  =   $request->aircraft_release_time[$i] ?? 0;
                                $ass_new_data['arr_release_type']  =   $request->aircraft_release_type[$i] ?? '';
                            }

                            $ass_new = AirlineSlaService::create($ass_new_data);

                            if (isset($request->aircraft_type_id[$i]) && count($request->aircraft_type_id[$i])) {
                                foreach ($request->aircraft_type_id[$i] as $key2 => $aircraft_type_id) {
                                    if (!empty($aircraft_type_id)) {
                                        $data   =   [
                                            'airline_sla_service_id'    =>  $ass_new->id,
                                            'type'                      =>  $type,
                                            'aircraft_type_id'          =>  $aircraft_type_id,
                                            'staff_required'            =>  $request->staff_required[$i] ?? 0,
                                            'staff_minimum'             =>  $request->staff_minimum[$i] ?? 0,
                                            'created_by_id'             =>  Auth::user()->id ?? 0,
                                        ];
                                        AirlineSlaServiceConfig::create($data);
                                    }
                                }
                            }
                        }
                    }
                } elseif ($type == "Body Type") {

                    $staff_required     =   0;
                    $staff_minimum      =   0;
                    $report_time        =   0;
                    $report_type        =   null;
                    $release_time       =   0;
                    $release_type       =   null;
                    $servicesData = [];
                    $hasChild = 0;

                    $body_type          =   $request->body_type;

                    if ($body_type == "Wide Body") {
                        $staff_required     =   $request->wb_staff_require;
                        $staff_minimum      =   $request->wb_staff_minimum;
                        $report_time        =   $request->wb_report_time;
                        $report_type        =   $request->wb_report_type;
                        $release_time       =   $request->wb_release_time;
                        $release_type       =   $request->wb_release_type;

                        $wideBodyData = [];
                        $staffReqs = $request->input('wd_child_staff_req', []);
                        $reportTimes = $request->input('wd_child_report_time', []);
                        $reportTypes = $request->input('wd_child_report_type', []);
                        $releaseTimes = $request->input('wd_child_release_time', []);
                        $releaseTypes = $request->input('wd_child_release_type', []);



                        foreach ($staffReqs as $index => $staffReq) {
                            $wideBodyData[] = [
                                'staff_req' => $staffReq,
                                'report_time' => $reportTimes[$index] ?? null,
                                'report_type' => $reportTypes[$index] ?? null,
                                'release_time' => $releaseTimes[$index] ?? null,
                                'release_type' => $releaseTypes[$index] ?? null,
                            ];
                        }

                        if (!empty($wideBodyData)) {
                            $hasChild = 1;
                            $servicesData['wide_body'] = $wideBodyData;
                        }
                    } elseif ($body_type == "Narrow Body") {
                        $staff_required     =   $request->nb_staff_require;
                        $staff_minimum      =   $request->nb_staff_minimum;
                        $report_time        =   $request->nb_report_time;
                        $report_type        =   $request->nb_report_type;
                        $release_time       =   $request->nb_release_time;
                        $release_type       =   $request->nb_release_type;

                        $narrowBodyData = [];
                        $staffReqs = $request->input('nb_child_staff_require', []);
                        $reportTimes = $request->input('nb_child_report_time', []);
                        $reportTypes = $request->input('nb_child_report_type', []);
                        $releaseTimes = $request->input('nb_child_release_time', []);
                        $releaseTypes = $request->input('nb_child_release_type', []);



                        foreach ($staffReqs as $index => $staffReq) {
                            $narrowBodyData[] = [
                                'staff_req' => $staffReq,
                                'report_time' => $reportTimes[$index] ?? null,
                                'report_type' => $reportTypes[$index] ?? null,
                                'release_time' => $releaseTimes[$index] ?? null,
                                'release_type' => $releaseTypes[$index] ?? null,
                            ];
                        }

                        if (!empty($narrowBodyData)) {
                            $hasChild = 1;
                            $servicesData['narrow_body'] = $narrowBodyData;
                        }
                    }

                    $ass_new_data = [
                        'airline_sla_id'    =>  $sla->id,
                        'effective_from'    =>  $ass->effective_from,
                        'effective_to'      =>  $ass->effective_to,
                        'name'              =>  $ass->name,
                        'abbr' => $ass->abbr,
                        'enabled' => $ass->enabled,
                        'position'  =>  $ass->position,
                        'include_all_stations' => $ass->include_all_stations,
                        'turnaround_service' => $ass->turnaround_service,
                        'turn_staff_req' => $ass->turn_staff_req,
                        'turn_staff_min' => $ass->turn_staff_min,
                        'turn_report_time' => $ass->turn_report_time,
                        'turn_report_time_check' => $ass->turn_report_time_check,
                        'turn_release_time' => $ass->turn_release_time,
                        'turn_release_time_check' => $ass->turn_release_time_check,
                        'departure_service' => $ass->departure_service,
                        'dep_staff_req' => $ass->dep_staff_req,
                        'dep_staff_min' => $ass->dep_staff_min,
                        'dep_report_time' => $ass->dep_report_time,
                        'dep_report_time_check' => $ass->dep_report_time_check,
                        'dep_release_time' => $ass->dep_release_time,
                        'dep_release_time_check' => $ass->dep_release_time_check,
                        'arrival_service' => $ass->arrival_service,
                        'arr_staff_req' => $ass->arr_staff_req,
                        'arr_staff_min' => $ass->arr_staff_min,
                        'arr_report_time' => $ass->arr_report_time,
                        'arr_report_time_check' => $ass->arr_report_time_check,
                        'arr_release_time' => $ass->arr_release_time,
                        'arr_release_time_check' => $ass->arr_release_time_check,
                        'type'  =>  $type,
                        'has_child' => $hasChild,
                        'child_service_data' => json_encode($servicesData),
                    ];
                    if ($ass->turnaround_service == 1) {
                        $ass_new_data['turn_staff_req']     =   $staff_required;
                        $ass_new_data['turn_staff_min']     =   $staff_minimum;
                        $ass_new_data['turn_report_time']   =   $report_time;
                        $ass_new_data['turn_report_type']   =   $report_type;
                        $ass_new_data['turn_release_time']  =   $release_time;
                        $ass_new_data['turn_release_type']  =   $release_type;
                    } elseif ($ass->departure_service == 1) {
                        $ass_new_data['dep_staff_req']     =   $staff_required;
                        $ass_new_data['dep_staff_min']     =   $staff_minimum;
                        $ass_new_data['dep_report_time']   =   $report_time;
                        $ass_new_data['dep_report_type']   =   $report_type;
                        $ass_new_data['dep_release_time']  =   $release_time;
                        $ass_new_data['dep_release_type']  =   $release_type;
                    } elseif ($ass->arrival_service == 1) {
                        $ass_new_data['arr_staff_req']     =   $staff_required;
                        $ass_new_data['arr_staff_min']     =   $staff_minimum;
                        $ass_new_data['arr_report_time']   =   $report_time;
                        $ass_new_data['arr_report_type']   =   $report_type;
                        $ass_new_data['arr_release_time']  =   $release_time;
                        $ass_new_data['arr_release_type']  =   $release_type;
                    }

                    $ass_new = AirlineSlaService::create($ass_new_data);


                    $data   =   [
                        'airline_sla_service_id'    =>  $ass_new->id,
                        'type'                      =>  $type,
                        'body_type'                 =>  $body_type,
                        'staff_required'            =>  $staff_required,
                        'staff_minimum'             =>  $staff_minimum,
                        'created_by_id'             =>  Auth::user()->id ?? 0,
                    ];

                    AirlineSlaServiceConfig::create($data);
                } elseif ($type == "Booked Load") {



                    if (isset($request->passengers) && count($request->passengers) > 0) {


                        for ($i = 0; $i < count($request->passengers); $i++) {

                            // Find child data related to this parent
                            $parentId = $request->parent_ids[$i] ?? null;
                            $childData = [];
                            $servicesData = [];

                            if (!empty($request->book_child_data)) {
                                foreach ($request->book_child_data as $child) {
                                    if ($child['parentId'] === $parentId) {
                                        $childData[] = [
                                            'staff_req' => $child['staffRequired'] ?? 0,
                                            'report_time'    => $child['reportTime'] ?? 0,
                                            'report_type'    => $child['reportType'] ?? '',
                                            'release_time'   => $child['releaseTime'] ?? 0,
                                            'release_type'   => $child['releaseType'] ?? '',
                                        ];
                                    }
                                }
                                $servicesData['booked_load'] = $childData;
                            }

                            // Determine if the parent has children
                            $hasChild = !empty($childData) ? 1 : 0;

                            $ass_new_data = [
                                'airline_sla_id'    =>  $sla->id,
                                'effective_from'    =>  $ass->effective_from,
                                'effective_to'      =>  $ass->effective_to,
                                'name'              =>  $ass->name,
                                'abbr'              =>  $ass->abbr,
                                'enabled'           =>  $ass->enabled,
                                'position'          =>  $ass->position,
                                'include_all_stations' => $ass->include_all_stations,
                                'turnaround_service' => $ass->turnaround_service,
                                'turn_staff_req'    =>  $ass->turn_staff_req,
                                'turn_staff_min'    =>  $ass->turn_staff_min,
                                'turn_report_time'  =>  $ass->turn_report_time,
                                'turn_report_time_check' => $ass->turn_report_time_check,
                                'turn_release_time' =>  $ass->turn_release_time,
                                'turn_release_time_check' => $ass->turn_release_time_check,
                                'departure_service' =>  $ass->departure_service,
                                'dep_staff_req'     =>  $ass->dep_staff_req,
                                'dep_staff_min'     =>  $ass->dep_staff_min,
                                'dep_report_time'   =>  $ass->dep_report_time,
                                'dep_report_time_check' => $ass->dep_report_time_check,
                                'dep_release_time'  =>  $ass->dep_release_time,
                                'dep_release_time_check' => $ass->dep_release_time_check,
                                'arrival_service'   =>  $ass->arrival_service,
                                'arr_staff_req'     =>  $ass->arr_staff_req,
                                'arr_staff_min'     =>  $ass->arr_staff_min,
                                'arr_report_time'   =>  $ass->arr_report_time,
                                'arr_report_time_check' => $ass->arr_report_time_check,
                                'arr_release_time'  =>  $ass->arr_release_time,
                                'arr_release_time_check' => $ass->arr_release_time_check,
                                'type'              =>  $type,
                                'has_child'         =>  $hasChild,
                                'child_service_data' => json_encode($servicesData),
                            ];

                            if ($ass->turnaround_service == 1) {
                                $ass_new_data['turn_staff_req']     = $request->book_staff_require[$i] ?? 0;
                                $ass_new_data['turn_staff_min']     = $request->book_staff_minimum[$i] ?? 0;
                                $ass_new_data['turn_report_time']   = $request->book_report_time[$i] ?? 0;
                                $ass_new_data['turn_report_type']   = $request->book_report_type[$i] ?? '';
                                $ass_new_data['turn_release_time']  = $request->book_release_time[$i] ?? 0;
                                $ass_new_data['turn_release_type']  = $request->book_release_type[$i] ?? '';
                            } elseif ($ass->departure_service == 1) {
                                $ass_new_data['dep_staff_req'] = $request->book_staff_require[$i] ?? 0;
                                $ass_new_data['dep_staff_min'] = $request->book_staff_minimum[$i] ?? 0;
                                $ass_new_data['dep_report_time'] = $request->book_report_time[$i] ?? 0;
                                $ass_new_data['dep_report_type'] = $request->book_report_type[$i] ?? '';
                                $ass_new_data['dep_release_time'] = $request->book_release_time[$i] ?? 0;
                                $ass_new_data['dep_release_type'] = $request->book_release_type[$i] ?? '';
                            } elseif ($ass->arrival_service == 1) {
                                $ass_new_data['arr_staff_req'] = $request->book_staff_require[$i] ?? 0;
                                $ass_new_data['arr_staff_min'] = $request->book_staff_minimum[$i] ?? 0;
                                $ass_new_data['arr_report_time'] = $request->book_report_time[$i] ?? 0;
                                $ass_new_data['arr_report_type'] = $request->book_report_type[$i] ?? '';
                                $ass_new_data['arr_release_time'] = $request->book_release_time[$i] ?? 0;
                                $ass_new_data['arr_release_type'] = $request->book_release_type[$i] ?? '';
                            }

                            $ass_new = AirlineSlaService::create($ass_new_data);

                            if (!empty($request->passengers[$i])) {
                                $data = [
                                    'airline_sla_service_id' => $ass_new->id,
                                    'type'                   => $type,
                                    'passengers'             => $request->passengers[$i],
                                    'staff_required'         => $request->book_staff_require[$i] ?? 0,
                                    'staff_minimum'          => $request->book_staff_minimum[$i] ?? 0,
                                    'created_by_id'          => Auth::user()->id ?? 0,
                                ];
                                AirlineSlaServiceConfig::create($data);
                            }
                        }
                    }
                }

                $reply = 1;
                Flasher::addSuccess('Config added');
            }
        } catch (\Exception $e) {
            DB::rollback();
            Flasher::addError('Error occurred while adding config');
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => false,
            ]);
            //            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);
            //            return ajax_form_response($msg, true, '');
        } else {
            DB::rollback();
            Flasher::addError('Error occurred while adding config');
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => false,
            ]);
            //            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function editConfig(Request $request)
    {

        $slaService = AirlineSlaService::with('airlineSla', 'airlineSlaServiceConfigs')->where('id', $request->airline_sla_service_id)->first();

        if (!empty($slaService)) {
            $aircraft_types = \App\Models\Admin\AircraftType::where('airline_id', $slaService->airlineSla?->airline_id)->get();
            $airlineSlaServiceConfigs = $slaService->airlineSlaServiceConfigs;

            $slaService->child_rows = json_decode($slaService->child_service_data, true);

            //            dd($slaService);
            return response()->json([
                'slaService' => $slaService,
                'airlineSlaServiceConfigs' => $airlineSlaServiceConfigs,
            ]);
            //            return view('pages.apps.airlines.partials.airline.edit_airline_sla_setting',compact('aircraft_types','ass','airlineSlaServiceConfigs'));
        }
    }

    public function configUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type'        =>  ['required'],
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
            $ass = AirlineSlaService::where('id', $request->airline_sla_service_id)->first();
            if (!empty($ass)) {
                $sla = Sla::where('id', $ass->airline_sla_id)->first();

                $type   =   $request->type;

                if ($type == "A/C Type") {
                    if (isset($request->aircraft_type_id) && count($request->aircraft_type_id) > 0) {

                        if ($request->input('update_service') == 'update') {
                            $ass->update(['status' => 'Inactive']);
                        }

                        for ($i = 0; $i < count($request->aircraft_type_id); $i++) {
                            $ass_new_data = [
                                'airline_sla_id'    =>  $sla->id,
                                'effective_from'    =>  $ass->effective_from,
                                'effective_to'      =>  $ass->effective_to,
                                'name'              =>  $ass->name,
                                'abbr' => $ass->abbr,
                                'enabled' => $ass->enabled,
                                'position'  =>  $ass->position,
                                'include_all_stations' => $ass->include_all_stations,
                                'turnaround_service' => $ass->turnaround_service,
                                'turn_staff_req' => $ass->turn_staff_req,
                                'turn_staff_min' => $ass->turn_staff_min,
                                'turn_report_time' => $ass->turn_report_time,
                                'turn_report_time_check' => $ass->turn_report_time_check,
                                'turn_release_time' => $ass->turn_release_time,
                                'turn_release_time_check' => $ass->turn_release_time_check,
                                'departure_service' => $ass->departure_service,
                                'dep_staff_req' => $ass->dep_staff_req,
                                'dep_staff_min' => $ass->dep_staff_min,
                                'dep_report_time' => $ass->dep_report_time,
                                'dep_report_time_check' => $ass->dep_report_time_check,
                                'dep_release_time' => $ass->dep_release_time,
                                'dep_release_time_check' => $ass->dep_release_time_check,
                                'arrival_service' => $ass->arrival_service,
                                'arr_staff_req' => $ass->arr_staff_req,
                                'arr_staff_min' => $ass->arr_staff_min,
                                'arr_report_time' => $ass->arr_report_time,
                                'arr_report_time_check' => $ass->arr_report_time_check,
                                'arr_release_time' => $ass->arr_release_time,
                                'arr_release_time_check' => $ass->arr_release_time_check,
                                'type'  =>  $type,
                            ];
                            if ($ass->turnaround_service == 1) {
                                $ass_new_data['turn_staff_req']     =   $request->staff_required[$i] ?? 0;
                                $ass_new_data['turn_staff_min']     =   $request->staff_minimum[$i] ?? 0;
                            } elseif ($ass->departure_service == 1) {
                                $ass_new_data['dep_staff_req']     =   $request->staff_required[$i] ?? 0;
                                $ass_new_data['dep_staff_min']     =   $request->staff_minimum[$i] ?? 0;
                            } elseif ($ass->arrival_service == 1) {
                                $ass_new_data['arr_staff_req']     =   $request->staff_required[$i] ?? 0;
                                $ass_new_data['arr_staff_min']     =   $request->staff_minimum[$i] ?? 0;
                            }

                            $ass_new = AirlineSlaService::create($ass_new_data);
                            if (isset($request->aircraft_type_id[$i]) && count($request->aircraft_type_id[$i])) {
                                foreach ($request->aircraft_type_id[$i] as $key2 => $aircraft_type_id) {
                                    if (!empty($aircraft_type_id)) {
                                        $data   =   [
                                            'airline_sla_service_id'    =>  $ass_new->id,
                                            'type'                      =>  $type,
                                            'aircraft_type_id'          =>  $aircraft_type_id,
                                            'staff_required'            =>  $request->staff_required[$i] ?? 0,
                                            'staff_minimum'             =>  $request->staff_minimum[$i] ?? 0,
                                            'created_by_id'             =>  Auth::user()->id ?? 0,
                                        ];
                                        AirlineSlaServiceConfig::create($data);
                                    }
                                }
                            }
                        }
                    }
                } elseif ($type == "Body Type") {
                    $ass->update(['status' => 'Inactive']);

                    $staff_required     =   0;
                    $staff_minimum      =   0;
                    $body_type          =   $request->body_type;

                    if ($body_type == "Wide Body") {
                        $staff_required     =   $request->wb_staff_required;
                        $staff_minimum      =   $request->wb_staff_minimum;
                    } elseif ($body_type == "Narrow Body") {
                        $staff_required     =   $request->nb_staff_required;
                        $staff_minimum      =   $request->nb_staff_minimum;
                    }

                    $ass_new_data = [
                        'airline_sla_id'    =>  $sla->id,
                        'effective_from'    =>  $ass->effective_from,
                        'effective_to'      =>  $ass->effective_to,
                        'name'              =>  $ass->name,
                        'abbr' => $ass->abbr,
                        'enabled' => $ass->enabled,
                        'position'  =>  $ass->position,
                        'include_all_stations' => $ass->include_all_stations,
                        'turnaround_service' => $ass->turnaround_service,
                        'turn_staff_req' => $ass->turn_staff_req,
                        'turn_staff_min' => $ass->turn_staff_min,
                        'turn_report_time' => $ass->turn_report_time,
                        'turn_report_time_check' => $ass->turn_report_time_check,
                        'turn_release_time' => $ass->turn_release_time,
                        'turn_release_time_check' => $ass->turn_release_time_check,
                        'departure_service' => $ass->departure_service,
                        'dep_staff_req' => $ass->dep_staff_req,
                        'dep_staff_min' => $ass->dep_staff_min,
                        'dep_report_time' => $ass->dep_report_time,
                        'dep_report_time_check' => $ass->dep_report_time_check,
                        'dep_release_time' => $ass->dep_release_time,
                        'dep_release_time_check' => $ass->dep_release_time_check,
                        'arrival_service' => $ass->arrival_service,
                        'arr_staff_req' => $ass->arr_staff_req,
                        'arr_staff_min' => $ass->arr_staff_min,
                        'arr_report_time' => $ass->arr_report_time,
                        'arr_report_time_check' => $ass->arr_report_time_check,
                        'arr_release_time' => $ass->arr_release_time,
                        'arr_release_time_check' => $ass->arr_release_time_check,
                        'type'  =>  $type,
                    ];
                    if ($ass->turnaround_service == 1) {
                        $ass_new_data['turn_staff_req']     =   $staff_required;
                        $ass_new_data['turn_staff_min']     =   $staff_minimum;
                    } elseif ($ass->departure_service == 1) {
                        $ass_new_data['dep_staff_req']     =   $staff_required;
                        $ass_new_data['dep_staff_min']     =   $staff_minimum;
                    } elseif ($ass->arrival_service == 1) {
                        $ass_new_data['arr_staff_req']     =   $staff_required;
                        $ass_new_data['arr_staff_min']     =   $staff_minimum;
                    }

                    $ass_new = AirlineSlaService::create($ass_new_data);

                    $data   =   [
                        'airline_sla_service_id'    =>  $ass_new->id,
                        'type'                      =>  $type,
                        'body_type'                 =>  $body_type,
                        'staff_required'            =>  $staff_required,
                        'staff_minimum'             =>  $staff_minimum,
                        'created_by_id'             =>  Auth::user()->id ?? 0,
                    ];
                    AirlineSlaServiceConfig::create($data);
                } elseif ($type == "Booked Load") {
                    if (isset($request->passengers) && count($request->passengers) > 0) {
                        $ass->update(['status' => 'Inactive']);
                        for ($i = 0; $i < count($request->passengers); $i++) {
                            $ass_new_data = [
                                'airline_sla_id'    =>  $sla->id,
                                'effective_from'    =>  $ass->effective_from,
                                'effective_to'      =>  $ass->effective_to,
                                'name'              =>  $ass->name,
                                'abbr' => $ass->abbr,
                                'enabled' => $ass->enabled,
                                'position'  =>  $ass->position,
                                'include_all_stations' => $ass->include_all_stations,
                                'turnaround_service' => $ass->turnaround_service,
                                'turn_staff_req' => $ass->turn_staff_req,
                                'turn_staff_min' => $ass->turn_staff_min,
                                'turn_report_time' => $ass->turn_report_time,
                                'turn_report_time_check' => $ass->turn_report_time_check,
                                'turn_release_time' => $ass->turn_release_time,
                                'turn_release_time_check' => $ass->turn_release_time_check,
                                'departure_service' => $ass->departure_service,
                                'dep_staff_req' => $ass->dep_staff_req,
                                'dep_staff_min' => $ass->dep_staff_min,
                                'dep_report_time' => $ass->dep_report_time,
                                'dep_report_time_check' => $ass->dep_report_time_check,
                                'dep_release_time' => $ass->dep_release_time,
                                'dep_release_time_check' => $ass->dep_release_time_check,
                                'arrival_service' => $ass->arrival_service,
                                'arr_staff_req' => $ass->arr_staff_req,
                                'arr_staff_min' => $ass->arr_staff_min,
                                'arr_report_time' => $ass->arr_report_time,
                                'arr_report_time_check' => $ass->arr_report_time_check,
                                'arr_release_time' => $ass->arr_release_time,
                                'arr_release_time_check' => $ass->arr_release_time_check,
                                'type'  =>  $type,
                            ];
                            if ($ass->turnaround_service == 1) {
                                $ass_new_data['turn_staff_req']     =   $request->p_staff_required[$i][$i] ?? 0;
                                $ass_new_data['turn_staff_min']     =   $request->p_staff_minimum[$i] ?? 0;
                            } elseif ($ass->departure_service == 1) {
                                $ass_new_data['dep_staff_req']     =   $request->p_staff_required[$i] ?? 0;
                                $ass_new_data['dep_staff_min']     =   $request->p_staff_minimum[$i] ?? 0;
                            } elseif ($ass->arrival_service == 1) {
                                $ass_new_data['arr_staff_req']     =   $request->p_staff_required[$i] ?? 0;
                                $ass_new_data['arr_staff_min']     =   $request->p_staff_minimum[$i] ?? 0;
                            }

                            $ass_new = AirlineSlaService::create($ass_new_data);

                            if (!empty($request->passengers[$i])) {
                                $data   =   [
                                    'airline_sla_service_id'    =>  $ass_new->id,
                                    'type'                      =>  $type,
                                    'passengers'                =>  $request->passengers[$i],
                                    'staff_required'            =>  $request->p_staff_required[$i] ?? 0,
                                    'staff_minimum'             =>  $request->p_staff_minimum[$i] ?? 0,
                                    'created_by_id'             =>  Auth::user()->id ?? 0,
                                ];
                                AirlineSlaServiceConfig::create($data);
                            }
                        }
                    }
                }
                AirlineSlaServiceConfig::where('airline_sla_service_id', $ass->id)->delete();
                $ass->delete();
                $reply = 1;
                $msg = "Config update.";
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
    }



    public function fetchServicesByAirport(Request $request)
    {
        $airportIds = $request->airport_ids;
        $airline_id = $request->airline_id;

        if (in_array('select-all', $airportIds)) {
            // Show services NOT assigned to any SLA at all
            $usedServiceIds = Sla::where('airline_id', $airline_id)
                ->where('is_deleted', 0)
                ->pluck('service_id')->unique();
        } else {
            // Show services NOT assigned to selected airports
            $usedServiceIds = Sla::whereIn('airport_id', $airportIds)->where('airline_id', $airline_id)
                ->where('is_deleted', 0)
                ->pluck('service_id')
                ->unique();
        }


        // Exclude the used services

        $services = Service::whereNotIn('id', $usedServiceIds)
            ->select('id', 'abbr')
            ->get();


        return response()->json([
            'services' => $services
        ]);
    }
}
