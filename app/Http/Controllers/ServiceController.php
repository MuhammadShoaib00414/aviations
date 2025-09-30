<?php

namespace App\Http\Controllers;

use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use App\Models\Admin\Service;
use App\Models\Department;
use App\Models\Module;
use App\Models\User;
use App\Models\UserActivity;
use App\Models\Admin\Sla;
use App\Models\Admin\AirlineSlaService;
use App\Models\HRM\StaffAirlineSla;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        if ($request->ajax()) {
            $instance = Service::query()
                ->whereNull('deleted_at')
                ->orderBy('id', 'asc');

            return DataTables::of($instance)
                ->addIndexColumn()
                ->editColumn('name', function ($row) {
                    return $row->name ?: '  ';
                })
                ->editColumn('decode', function ($row) {
                    return $row->abbr ?: '  ';
                })

                ->editColumn('department', function ($row) {
                    if ($row->department_id) {
                        $department = Department::where('id', $row->department_id)->select('name')->first();
                        return $department ? $department->name : '  ';
                    }
                    return '  ';
                })
                // ->editColumn('include_all_stations', function ($row) {
                //     return $row->include_all_stations == 1 ? '✔' : ($row->include_all_stations === null ? '✘' : '✘');
                // })

                ->editColumn('turn_staff_req', function ($row) {
                    return $row->turn_staff_req ?: '  ';
                })
                ->editColumn('turn_staff_min', function ($row) {
                    return $row->turn_staff_min ?: ' ';
                })
                ->addColumn('turn_report_time', function ($row) {
                    return $row->turn_report_time ? formatMinutes($row->turn_report_time) : null;
                })
                ->addColumn('turn_release_time', function ($row) {
                    return $row->turn_release_time ? formatMinutes($row->turn_release_time) : null;
                })
                ->editColumn('tur_duration', function ($row) {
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

                ->editColumn('arr_staff_req', function ($row) {
                    return $row->arr_staff_req ?: '  ';
                })
                ->editColumn('arr_staff_min', function ($row) {
                    return $row->arr_staff_min ?: '  ';
                })
                ->addColumn('arr_report_time', function ($row) {
                    return $row->arr_report_time ? formatMinutes($row->arr_report_time) : null;
                })
                ->addColumn('arr_release_time', function ($row) {
                    return $row->arr_release_time ? formatMinutes($row->arr_release_time) : null;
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

                ->editColumn('dep_staff_req', function ($row) {
                    return $row->dep_staff_req ?: '  ';
                })
                ->editColumn('dep_staff_min', function ($row) {
                    return $row->dep_staff_min ?: '  ';
                })
                ->addColumn('dep_report_time', function ($row) {
                    return $row->dep_report_time ? formatMinutes($row->dep_report_time) : null;
                })
                ->addColumn('dep_release_time', function ($row) {
                    return $row->dep_release_time ? formatMinutes($row->dep_release_time) : null;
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

                ->editColumn('effective_from', function ($row) {
                    return $row->effective_from ?: '  ';
                })
                ->editColumn('effective_to', function ($row) {
                    return $row->effective_to ?: '  ';
                })
                // ->addColumn('actions', function ($row) {
                //     return '<td>
                //     <div class="btn-group btn-group-sx pt-2" role="group" aria-label="Basic example" style="padding: 0px;">
                //     <button type="button" class="editBtn rounded-start" id="editBtn_' . $row->id . '" data-service-id="' . $row->id . '"
                //         style="width: 148%;">Edit</button>
                //     <button type="button" class="deleteBtn rounded-end" id="Delete_' . $row->id . '" data-service-id="' . $row->id . '">Delete</button>
                //     </div>
                //     </td>';
                // })
                ->addColumn('actions', function ($row) {
                    $editButton = '';
                    $deleteButton = '';

                    // Check if the user has permission to edit

                    if (auth()->user()->can('Services List Edit')) {
                        $editButton = '<button type="button" class="editBtn rounded-start w-45px" id="editBtn_' . $row->id . '" data-service-id="' . $row->id . '">Edit</button>';
                    }

                    // Check if the user has permission to delete
                    if (auth()->user()->can('Services List Delete')) {
                        $deleteButton = '<button type="button" class="deleteBtn rounded-end w-45px" id="Delete_' . $row->id . '" data-service-id="' . $row->id . '">Delete</button>';
                    }

                    return '<td>
                                <div class="btn-group btn-group-sx pt-2" role="group" aria-label="Basic example" style="padding: 0px;">
                                    ' . $editButton . '
                                    ' . $deleteButton . '
                                </div>
                            </td>';
                })


                ->rawColumns(['id', 'turn_report_time', 'turn_release_time', 'tur_duration', 'arr_report_time', 'arr_release_time', 'arr_duration', 'dep_duration', 'dep_report_time', 'dep_release_time', 'actions'])
                ->make();
        }
    }


    public function getServiceLog()
    {
        $module = Module::where('name', 'Services List')->first();

        if (!$module) {
            return response()->json(['error' => 'Module not found.'], 404);
        }

        $serviceLogs = UserActivity::where('module_id', $module->id)->get();

        $data = $serviceLogs->map(function ($log) {
            $createdValue = json_decode($log->created_value, true);
            $updatedValue = json_decode($log->updated_value, true);
            $createdValueFormattedData = "";
            $updatedValueFormattedData = "";

            if (is_array($createdValue)) {
                foreach ($createdValue as $item) {
                    if (isset($item['key']) && isset($item['value'])) {
                        $key = str_replace('_', ' ', $item['key']);
                        $value = $item['value'];


                        if (is_bool($value)) {
                            $value = $value ? 'True' : 'False';
                        }


                        if ($value !== "" && $value !== null) {
                            $createdValueFormattedData .= strtoupper($key) . ": " . $value . "<br>";
                        }
                    }
                }
            }

            if (is_array($updatedValue)) {
                foreach ($updatedValue as $item) {
                    if (isset($item['key']) && isset($item['value'])) {
                        $key = str_replace('_', ' ', $item['key']);
                        $value = $item['value'];


                        if (is_bool($value)) {
                            $value = $value ? 'True' : 'False';
                        }


                        if ($value !== "" && $value !== null) {
                            $updatedValueFormattedData .= strtoupper($key) . ": " . $value . "<br>";
                        }
                    }
                }
            }

            $action = '';

            if ($log->action == 'Created') {
                $action = '<span class="text-success">Created</span>';
            } else if ($log->action == 'Updated') {
                $action = '<span class="text-info">Updated</span>';
            } else if ($log->action == 'Deleted') {
                $action = '<span class="text-danger">Deleted</span>';
            }

            $user = User::find($log->user_id);



            return [
                'sla' => $log->name ?? '-',
                'previous_value' => $updatedValueFormattedData ? $createdValueFormattedData : '-',
                'new_value' => $updatedValueFormattedData ?  $updatedValueFormattedData : $createdValueFormattedData,
                'action' => $action,
                'user' => $user ? ucwords($user->name) : '-',
                'time' => $log->time  ? Carbon::parse($log->time)->format('Y-m-d H:i') : '-',
            ];
        });

        return datatables()->of($data)
            ->addIndexColumn()
            ->rawColumns(['action', 'previous_value', 'new_value'])
            ->make(true);
    }

    public function create()
    {

        $departments = Department::orderBy('name', 'asc')->get();
        return view('pages.apps.airlines.partials.addService', compact('departments'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'abbr' => 'required',
            'name' => 'required',
            'color' => 'required',
            'department_id' => 'nullable',
            'include_all_stations' => 'nullable',
            'arrival_service' => 'nullable',
            'arr_staff_req' => 'nullable',
            'arr_staff_min' => 'nullable',
            'arr_report_time' => 'nullable',
            'arr_report_time_check' => 'nullable',
            'arr_release_time' => 'nullable',
            'arr_release_time_check' => 'nullable',

            'departure_service' => 'nullable',
            'dep_staff_req' => 'nullable',
            'dep_staff_min' => 'nullable',
            'dep_report_time' => 'nullable',
            'dep_report_time_check' => 'nullable',
            'dep_release_time' => 'nullable',
            'dep_release_time_check' => 'nullable',

            'turnaround_service' => 'nullable',
            'turn_staff_req' => 'nullable',
            'turn_staff_min' => 'nullable',
            'turn_report_time' => 'nullable',
            'turn_report_type' => 'nullable',
            'turn_release_time' => 'nullable',
            'turn_release_type' => 'nullable',
        ]);

        DB::beginTransaction();

        $id = $request->input('id');

        $data = [
            'abbr' => $request->abbr,
            'name' => $request->name,
            'color' => $request->color,
            'department_id' => $request->department_id,
            'include_all_stations' => ($request->input('include_all_stations') == "yes") ? 1 : 0,
            // 'effective_from' =>   !empty($request->effective_from)?$effective_from:null;
            // 'effective_to' =>   !empty($request->effective_to)?$effective_to:null;

            'arrival_service' => $request->input('arrival_service'),
            'arr_staff_req' => $request->input('arrival_service') ? $request->input('arr_staff_req') : null,
            'arr_staff_min' => $request->input('arrival_service') ? $request->input('arr_staff_min') : null,
            'arr_report_time' => $request->input('arrival_service') ? $request->input('arr_report_time') : null,
            'arr_report_type' => $request->input('arrival_service') ? $request->input('arr_report_type') : null,
            'arr_release_time' => $request->input('arrival_service') ? $request->input('arr_release_time') : null,
            'arr_release_type' => $request->input('arrival_service') ? $request->input('arr_release_type') : null,

            'departure_service' => $request->input('departure_service'),
            'dep_staff_req' => $request->input('departure_service') ? $request->input('dep_staff_req') : null,
            'dep_staff_min' => $request->input('departure_service') ? $request->input('dep_staff_min') : null,
            'dep_report_time' => $request->input('departure_service') ? $request->input('dep_report_time') : null,
            'dep_report_type' => $request->input('departure_service') ? $request->input('dep_report_type') : null,
            'dep_release_time' => $request->input('departure_service') ? $request->input('dep_release_time') : null,
            'dep_release_type' => $request->input('departure_service') ? $request->input('dep_release_type') : null,

            'turnaround_service' => $request->input('turnaround_service'),
            'turn_staff_req' => $request->input('turnaround_service') ? $request->input('turn_staff_req') : null,
            'turn_staff_min' => $request->input('turnaround_service') ? $request->input('turn_staff_min') : null,
            'turn_report_time' => $request->input('turnaround_service') ? $request->input('turn_report_time') : null,
            'turn_report_type' => $request->input('turnaround_service') ? $request->input('turn_report_type') : null,
            'turn_release_time' => $request->input('turnaround_service') ? $request->input('turn_release_time') : null,
            'turn_release_type' => $request->input('turnaround_service') ? $request->input('turn_release_type') : null,
        ];

        try {
            if ($id) {
                $service = Service::findOrFail($id);
                $oldDepartment = $service->department_id != null ? Department::find($service->department_id) : null;

                $oldValues = [
                    'ABBR' => $service->abbr,
                    'Name' => $service->name,
                    'Color' => $service->color,
                    'Department' => $oldDepartment != null ? $oldDepartment->name : '',
                    'INCLUDE_ALL_STATIONS' => $service->include_all_stations ? "True" : "False",

                    'DEPARTURE_SERVICE' => (bool)$service->departure_service,
                    'DEP_STAFF_REQ' => $service->dep_staff_req ? $service->dep_staff_req : '',
                    'DEP_STAFF_MIN' => $service->dep_staff_min ? $service->dep_staff_min : '',
                    'DEP_REPORT_TIME' => $service->dep_report_time ? $service->dep_report_time . ' Minutes ' . $service->dep_report_type : '',
                    'DEP_RELEASE_TIME' => $service->dep_release_time ?  $service->dep_release_time . ' Minutes ' . $service->dep_release_type : '',

                    'ARRIVAL_SERVICE' => (bool)$service->arrival_service,
                    'ARR_STAFF_REQ' => $service->arr_staff_req ? $service->arr_staff_req : '',
                    'ARR_STAFF_MIN' => $service->arr_staff_min ? $service->arr_staff_min : '',
                    'ARR_REPORT_TIME' => $service->arr_report_time ? $service->arr_report_time . ' Minutes ' . $service->arr_report_type : '',
                    'ARR_RELEASE_TIME' => $service->arr_release_time ?  $service->arr_release_time . ' Minutes ' . $service->arr_release_type : '',

                    'TURNAROUND_SERVICE' => (bool)$service->turnaround_service,
                    'TURN_STAFF_REQ' => $service->turn_staff_req ? $service->turn_staff_req : '',
                    'TURN_STAFF_MIN' => $service->turn_staff_min ? $service->turn_staff_min : '',
                    'TURN_REPORT_TIME' => $service->turn_report_time ? $service->turn_report_time . ' Minutes ' . $service->turn_report_type : '',
                    'TURN_RELEASE_TIME' => $service->turn_release_time ? $service->turn_release_time . ' Minutes ' . $service->turn_release_type : ''
                ];

                $newDepartment = $request->filled('department_id')  ? Department::find($request->department_id) : null;

                $newValues = [
                    'ABBR' => $request->abbr,
                    'Name' => $request->name,
                    'Color' => $request->color,
                    'Department' => $newDepartment != null ? $newDepartment->name : '',
                    'INCLUDE_ALL_STATIONS' => ($request->input('include_all_stations') == "yes") ? "True" : "False",

                    'DEPARTURE_SERVICE' => (bool)$request->input('departure_service'),
                    'DEP_STAFF_REQ' => $request->input('departure_service') ? $request->input('dep_staff_req') : '',
                    'DEP_STAFF_MIN' => $request->input('departure_service') ? $request->input('dep_staff_min') : '',
                    'DEP_REPORT_TIME' => $request->input('departure_service') ? $request->input('dep_report_time') . ' Minutes ' . $request->input('dep_report_type') : '',
                    'DEP_RELEASE_TIME' => $request->input('departure_service') ? $request->input('dep_release_time') . ' Minutes ' . $request->input('dep_release_type') : '',

                    'ARRIVAL_SERVICE' => (bool)$request->input('arrival_service'),
                    'ARR_STAFF_REQ' => $request->input('arrival_service') ? $request->input('arr_staff_req') : '',
                    'ARR_STAFF_MIN' => $request->input('arrival_service') ? $request->input('arr_staff_min') : '',
                    'ARR_REPORT_TIME' => $request->input('arrival_service') ? $request->input('arr_report_time') . ' Minutes ' . $request->input('arr_report_type') : '',
                    'ARR_RELEASE_TIME' => $request->input('arrival_service') ? $request->input('arr_release_time') . ' Minutes ' . $request->input('arr_release_type') : '',

                    'TURNAROUND_SERVICE' => (bool)$request->input('turnaround_service'),
                    'TURN_STAFF_REQ' => $request->input('turnaround_service') ? $request->input('turn_staff_req') : '',
                    'TURN_STAFF_MIN' => $request->input('turnaround_service') ? $request->input('turn_staff_min') : '',
                    'TURN_REPORT_TIME' => $request->input('turnaround_service') ? $request->input('turn_report_time') . ' Minutes ' . $request->input('turn_report_type') : '',
                    'TURN_RELEASE_TIME' => $request->input('turnaround_service') ? $request->input('turn_release_time') . ' Minutes ' . $request->input('turn_release_type') : ''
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
                    $module = Module::where('name', 'Services List')->first();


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
                            'name' => $request->abbr
                        ]
                    );
                }

                Service::where('id', $id)->update($data);
                Flasher::addSuccess('Service updated');
                //                $message = 'Service updated';
            } else {
                Service::create($data);
                $department = $request->filled('department_id')  ? Department::find($request->department_id) : null;


                $CreatedValue = [
                    ['key' => 'ABBR', 'value' => $request->abbr],
                    ['key' => 'Name', 'value' => $request->name],
                    ['key' => 'Color', 'value' => $request->color],
                    ['key' => 'Department', 'value' => $department ? $department->name : ''],
                    ['key' => 'INCLUDE_ALL_STATIONS', 'value' => ($request->input('include_all_stations') == 'yes') ? "True" : 'False'],

                    ['key' => 'DEPARTURE_SERVICE', 'value' => (bool) $request->input('departure_service')],
                    ['key' => 'DEP_STAFF_REQ', 'value' => $request->input('departure_service') ? $request->input('dep_staff_req') : ''],
                    ['key' => 'DEP_STAFF_MIN', 'value' => $request->input('departure_service') ? $request->input('dep_staff_min') : ''],
                    ['key' => 'DEP_REPORT_TIME', 'value' => $request->input('departure_service') ? $request->input('dep_report_time') . ' Minutes ' . $request->input('dep_report_type')  : ''],
                    ['key' => 'DEP_RELEASE_TIME', 'value' => $request->input('departure_service') ? $request->input('dep_release_time') . ' Minutes ' . $request->input('dep_release_type')  : ''],

                    ['key' => 'ARRIVAL_SERVICE', 'value' => (bool) $request->input('arrival_service')],
                    ['key' => 'ARR_STAFF_REQ', 'value' => $request->input('arrival_service') ? $request->input('arr_staff_req') : ''],
                    ['key' => 'ARR_STAFF_MIN', 'value' => $request->input('arrival_service') ? $request->input('arr_staff_min') : ''],
                    ['key' => 'ARR_REPORT_TIME', 'value' => $request->input('arrival_service') ? $request->input('arr_report_time') . ' Minutes ' . $request->input('arr_report_type')  : ''],
                    ['key' => 'ARR_RELEASE_TIME', 'value' => $request->input('arrival_service') ? $request->input('arr_release_time') . ' Minutes ' . $request->input('arr_release_type')  : ''],

                    ['key' => 'TURNAROUND_SERVICE', 'value' => (bool) $request->input('turnaround_service')],
                    ['key' => 'TURN_STAFF_REQ', 'value' => $request->input('turnaround_service') ? $request->input('turn_staff_req') : ''],
                    ['key' => 'TURN_STAFF_MIN', 'value' => $request->input('turnaround_service') ? $request->input('turn_staff_min') : ''],
                    ['key' => 'TURN_REPORT_TIME', 'value' => $request->input('turnaround_service') ? $request->input('turn_report_time') . ' Minutes ' . $request->input('turn_report_type')  : ''],
                    ['key' => 'TURN_RELEASE_TIME', 'value' => $request->input('turnaround_service') ? $request->input('turn_release_time') . ' Minutes ' . $request->input('turn_release_type') : ''],
                ];

                $module = Module::where('name', 'Services List')->first();



                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Created',
                        'createdValue' =>  $CreatedValue,
                        'name' => $request->abbr
                    ]
                );


                Flasher::addSuccess('Service created');
                //                $message = 'Service created';
            }
            DB::commit();
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);

            //            return response()->json(['message' => $message, 'redirect' => url('/admin/airlines')]);
        } catch (\Exception $e) {

            DB::rollback();
            Flasher::addError('Error creating/updating record: ' . $e->getMessage());
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);

            //            return response()->json(['message' => 'Error creating/updating record: ' . $e->getMessage()], 500);
        }
    }


    public function edit($id)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');
        $service = Service::find($id);

        if (!$service) {
            return abort(404);
        }

        $departments = Department::orderBy('name', 'asc')->get();

        return view('pages.apps.airlines.partials.editService', ['service' => $service, 'departments' => $departments]);
    }

    public function delete($id)
    {
        $service = Service::find($id);
//        dd($service);

        // Save User Activity Here

        $module = Module::where('name', 'Services List')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' => $service->abbr
            ]
        );


        if (!$service) {
            return redirect()->back()->with('error', 'Service not found');
        }
//
        $service->update(['deleted_at' => now()]);

        // Sla
        $slas = Sla::where('service_id', $id)->get();

        foreach ($slas as $sla) {
            $sla->update(['is_deleted' => 1]);

            // Airline SLA Services
            AirlineSlaService::where('airline_sla_id', $sla->id)
                ->update(['status' => 'Inactive']);
        }

        // Staff Airline Sla
        StaffAirlineSla::where('service_id', $id)
            ->update(['deleted_at' => now()]);


        return redirect()->back()->with('success', 'Service deleted.');
    }
}
