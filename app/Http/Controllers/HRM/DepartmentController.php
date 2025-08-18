<?php

namespace App\Http\Controllers\HRM;

use Carbon\Carbon;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\HRM\Shift;
use App\Models\Department;
use App\Models\SubDepartment;
use App\Models\Designation;
use Illuminate\Http\Request;
use App\Models\HRM\Condition;
use Flasher\Laravel\Facade\Flasher;
use App\Http\Controllers\Controller;
use App\Models\ClientConfiguration;
use App\Models\Module;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Spatie\Permission\Models\Role as ModelsRole;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        // dd('sa');
        // if (\Auth::user()->can('Manage Department')) {
        $module = Module::where('name', 'Department')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $departments = Department::orderBy('name', 'asc')->get();
        $department = Department::first();
        $branch = Branch::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');

        return view('pages.apps.Department.index', compact('departments', 'department', 'branch'));
        // } else {
        // return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function create()
    {
        if (\Auth::user()->can('Department Create')) {
            $branch = Branch::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');

            return view('department.create', compact('branch'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'library' => 'nullable|boolean',
            'sub_department' => 'nullable|boolean',
            'sub_department_name' => 'nullable|string|max:255',
        ]);

        $department = new Department();
        $department->name = $request->name;
        $department->abbr = $request->abbr;
        $department->library = $request->has('library');
        $department->sub_department = $request->has('sub_department');

        $department->save();

        // Check if sub_department is true and sub_department_name is provided
        if ($department->sub_department && $request->filled('sub_department_name')) {
            $subDepartment = new SubDepartment();
            $subDepartment->department_id = $department->id;
            $subDepartment->name = $request->sub_department_name;
            $subDepartment->save();
        }

        // Save User Activity Here
        $CreatedValue = [
            ['key' => 'Name', 'value' =>  $request->filled('name') ? $request->input('name') : 'N/A'],
            ['key' => 'Abbreviation', 'value' =>  $request->filled('abbr') ? $request->input('abbr') : 'N/A'],
            ['key' => 'Library', 'value' =>  $request->filled('library') && $request->input('library') ? '✅' : '❌'],
            ['key' => 'Sub Department', 'value' =>  $request->filled('sub_department') && $request->input('sub_department') ? '✅' : '❌'],
            ['key' => 'Sub Department Name', 'value' =>  $request->filled('sub_department_name') ? $request->input('sub_department_name') : 'N/A'],
        ];

        $module = Module::where('name', 'Department')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  $request->filled('name') ? $request->input('name') : '',
            ]
        );

        return redirect()->back()->with('success', 'Department added');
    }

    public function show(Department $department)
    {
        return redirect()->route('department.index');
    }

    public function edit($id)
    {
        $department = Department::with('subDepartments')->find($id);
        if (!$department) {
            return response()->json(null, 404);
        }

        return response()->json([
            'id' => $department->id,
            'name' => $department->name,
            'abbr' => $department->abbr,
            'library' => (bool) $department->library,
            'sub_department' => $department->subDepartments->isNotEmpty(), // True if there are sub-departments
            'sub_departments' => $department->subDepartments->pluck('name'), // Returns an array of sub-department names
        ]);
    }

    public function update(Request $request, $id)
    {
        //         dd($request->all());
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $department = Department::findOrFail($id);

        // Save User Activity Here
        $oldSubDepartment = SubDepartment::where('department_id', $id)->first();


        $oldValues = [
            'Name' => $department->name ? $department->name : 'N/A',
            'ABBR' => $department->abbr ? $department->abbr : 'N/A',
            'Library' => $department->library ? '✅' : '❌',
            'Sub Department' => $department->sub_department ? '✅' : '❌',
            'Sub Department Name' => $oldSubDepartment ? $oldSubDepartment->name : 'N/A',
        ];



        $newValues = [
            'Name' => $request->filled('name') ? $request->name : 'N/A',
            'ABBR' => $request->filled('abbr') ? $request->abbr : 'N/A',
            'Library' => $request->has('library') ? '✅' : '❌',
            'Sub Department' => $request->has('sub_department') ? '✅' : '❌',
            'Sub Department Name' => $request->filled('sub_department_name') ? $request->sub_department_name : ($oldSubDepartment ? $oldSubDepartment->name : 'N/A'),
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
            $module = Module::where('name', 'Department')->first();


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
                    'name' => $request->filled('name') ? $request->name : '',
                ]
            );
        }


        $department->name = $request->name;
        $department->abbr = $request->abbr;
        $department->library = $request->has('library');
        $department->sub_department = $request->has('sub_department');
        $department->save();

        if ($department->sub_department == "1" && $request->filled('sub_department_name')) {
            if ($department->sub_department == "1") {
                $subDepartment = $department->subDepartments()->first();

                if ($subDepartment) {
                    $subDepartment->name = $request->sub_department_name;
                    $subDepartment->save();
                } else {
                    $subDepartment = new SubDepartment();
                    $subDepartment->department_id = $department->id;
                    $subDepartment->name = $request->sub_department_name;
                    $subDepartment->save();
                }
            }
        } elseif ($request->sub_department == "0") {
            $subDepartment = $department->subDepartments()->first();
            if ($subDepartment) {
                $subDepartment->delete();
            }

            Department::where('id', $id)->update(['sub_department' => 0]);
        }

        return redirect()->back()->with('success', 'Department updated');
    }

    public function destroy($id)
    {
        $department = Department::findOrFail($id);

        // Save User Activity Here

        $module = Module::where('name', 'Department')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' =>  $department != null ? $department->name : '',
            ]
        );

        $department->delete();

        return redirect()->back()->with('success', 'Department Deleted');
    }


    public function shift_index(Request $request)
    {
        $module = Module::where('name', 'Shifts')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        // Fetch all the shift records from the database
        $shifts = Shift::orderBy('shift_name', 'asc')->get();
        return view('pages.apps.hr-module.shifts.index', compact('shifts'));
    }

    public function shift_store(Request $request)
    {
        // Use the validator to handle validation for AJAX requests
        $validator = Validator::make($request->all(), [
            'shift_name' => 'required|string|max:255',
            'shift_type' => 'required|string|max:255',
            'start_time' => 'required|date_format:H:i',
            'end_time' =>  'required|date_format:H:i',

        ]);

        // Return validation errors if validation fails
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $start_time = Carbon::createFromFormat('H:i', $request->start_time)->format('H:i');
        $end_time = Carbon::createFromFormat('H:i', $request->end_time)->format('H:i');
        // Store the shift in the database
        $shift = Shift::create([
            'shift_name' => $request->shift_name,
            'shift_type' => $request->shift_type,
            'start_time' => $start_time,
            'end_time' => $end_time,
            'status' => 'active',
            'user_name' => auth()->user()->name,
        ]);

        // Save User Activity Here

        $CreatedValue = [
            ['key' => 'Name', 'value' => $request->shift_name ? ucwords($request->shift_name) : '-'],
            ['key' => 'Type', 'value' => $request->shift_type ? $request->shift_type : ''],
            ['key' => 'Start Time', 'value' => $start_time ?  Carbon::parse($start_time)->format('h:i A') : '-'],
            ['key' => 'End Time', 'value' => $end_time ? Carbon::parse($end_time)->format('h:i A') : '-'],
        ];

        $module = Module::where('name', 'Shifts')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' => $request->shift_name ? ucwords($request->shift_name) : '-',
            ]
        );

        // Add success message to the flasher
        Flasher::addSuccess('Shift created');

        return response()->json([
            'success' => true,
            'flasher' => Flasher::render(), // Render the flasher script
        ]);
        // Return success response
        // return redirect()->route('hr.shift.index')->with('success', 'Shift created successfully!');
    }

    public function shift_update(Request $request, $id)
    {
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'shift_name' => 'required|string|max:255',
            'shift_type' => 'required|string|max:255',
            // 'start_time' => 'required|date_format:Y-m-d H:i',
            // 'end_time' => 'required|date_format:Y-m-d H:i|after:start_time',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $shift = Shift::findOrFail($id);

        // Save User Activity Here


        $oldValues = [
            'Name' =>  $shift->shift_name ? ucwords($shift->shift_name) : '',
            'Type' =>  $shift->shift_type ? $shift->shift_type : '',
            'Start Time' =>  $shift->start_time ? Carbon::parse($shift->start_time)->format('h:i A') : '',
            'End Time' =>  $shift->end_time ?  Carbon::parse($shift->end_time)->format('h:i A') : '',

        ];



        $newValues = [
            'Name' =>  $request->shift_name ? ucwords($request->shift_name) : '',
            'Type' =>  $request->shift_type ? $request->shift_type : '',
            'Start Time' =>  $request->start_time ? Carbon::parse($request->start_time)->format('h:i A') : '',
            'End Time' =>  $request->end_time ? Carbon::parse($request->end_time)->format('h:i A') : '',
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
            $module = Module::where('name', 'Shifts')->first();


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
                    'name' => $request->shift_name ? ucwords($request->shift_name) : ''
                ]
            );
        }


        $shift->update([
            'shift_name' => $request->shift_name,
            'shift_type' => $request->shift_type,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return response()->json(['success' => 'Shift updated']);
    }

    public function shift_destroy($id)
    {
        $shift = Shift::findOrFail($id);
        // Save User Activity Here

        $module = Module::where('name', 'Shifts')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' => ucwords($shift->shift_name)
            ]
        );

        $shift->delete(); // Soft delete
        return redirect()->back()->with('success', 'Shift Deleted.');
    }

    public function condition_store(Request $request)
    {
        $request->validate([
            'condition_name' => 'required|string|max:255',
            // 'condition_abbr' => 'required|string|max:255',
        ]);

        $condition = Condition::create([
            'name' => $request->input('condition_name'),
            'abbr' => strtoupper($request->input('condition_abbr')),
            'user_name' => auth()->user()->name,
        ]);


        $CreatedValue = [
            ['key' => 'Name', 'value' => $request->condition_name ? $request->condition_name : ''],
            ['key' => 'ABBR', 'value' => $request->condition_abbr ? $request->condition_abbr : ''],
        ];

        $module = Module::where('name', 'Condition')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' => $request->condition_name
            ]
        );

        // session()->flash('success', 'Condition successfully added!');

        Flasher::addSuccess('New Condition Added');

        return response()->json([
            'id' => $condition->id,
            'flasher' => Flasher::render(),

            'name' => $condition->name,
            'message' => 'New Condition Added'
        ]);
    }
    public function getConditionsData(Request $request)
    {
        $module = Module::where('name', 'Condition')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => 'trainings-and-other-duties/condition',
        ]);

        $conditions = Condition::select('id', 'name', 'abbr')->get();
        return response()->json(['data' => $conditions]);
    }


    public function condition_update(Request $request, $id)
    {
        $request->validate([
            'condition_name' => 'required|string|max:255',
            // 'condition_abbr' => 'required|string|max:255',
        ]);

        $condition = Condition::findOrFail($id);

        $OLdValues = [
            'ABBR' => $condition->name ? $condition->name : '',
            'Name' => $condition->abbr ? $condition->abbr : '',

        ];

        $NewValues = [
            'ABBR' => $request->condition_name ? $request->condition_name : '',
            'Name' => $request->condition_abbr ? $request->condition_abbr : '',
        ];


        $changedValues = [];

        foreach ($NewValues as $key => $newValue) {
            if ($OLdValues[$key] != $newValue) {
                $changedValues[] = [
                    'key' => $key,
                    'old_value' => $OLdValues[$key],
                    'new_value' => $newValue
                ];
            }
        }

        if (!empty($changedValues)) {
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

            $module = Module::where('name', 'Condition')->first();

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Updated',
                    'createdValue' =>  $previousValues,
                    'updatedValue' =>   $updatedValues,
                    'name' => $request->condition_name
                ]
            );
        }

        $condition->update([
            'name' => $request->input('condition_name'),
            'abbr' => strtoupper($request->input('condition_abbr')),
        ]);



        Flasher::addSuccess("Condition updated");
        return response()->json([
            'status' => true,
            'flasher' =>  Flasher::render(),
            'id' => $condition->id,
            'name' => $condition->name,
        ]);
        return response()->json([
            'id' => $condition->id,
            'name' => $condition->name,
            'message' => 'Condition updated'
        ]);
    }
    public function Conditiondestroy($id)
    {
        $item = Condition::findOrFail($id);

        $module = Module::where('name', 'Condition')->first();
        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' => $item->name
            ]
        );

        $item->delete();

        Flasher::addSuccess("Condition Deleted");
        return response()->json([
            'status' => true,
            'flasher' =>  Flasher::render(),
        ]);
    }

    public function HRSetting(Request $request)
    {
        $departments = Department::get();
        $roles = ModelsRole::all();

        return view('pages.apps.hr-module.setting.index', compact('departments', 'roles'));
    }

    public function departmentData(Request $request)
    {
        $departments = Department::get();
        //        dd($departments);


        return DataTables::of($departments)
            ->addIndexColumn()
            ->addColumn('name', function ($row) {
                return $row->name ?? '-';
            })
            ->addColumn('abbr', function ($row) {
                return $row->abbr ?? '-';
            })

            ->addColumn('staff_count', function ($row) {
                return $row->employees->count() ?? 0;
            })

            ->addColumn('sub_department', function ($row) {
                if ($row->sub_department == '1') {
                    return '✔️';
                } else {
                    return '❌';
                }
            })

            ->addColumn('library', function ($row) {
                if ($row->library) {
                    return '✔️';
                } else {
                    return '❌';
                }
            })

            ->addColumn('last_updated', function ($row) {
                return $row->updated_at
                    ? date('d-M-y H:i', strtotime($row->updated_at))
                    : '-';
            })
            ->addColumn('action', function ($row) {
                $buttons = '<div class="btn-group btn-group-sx" role="group" aria-label="Basic example">';

                if (auth()->user()->can('Department Organization View')) {
                    $buttons .= '<a href="' . url('organisation-department/' . $row->id) . '">
                        <button type="button" class="blueBtn h-25px rounded-start">Organisation</button>
                     </a>';
                }

                if (auth()->user()->can('Department Edit')) {
                    $buttons .= '<button type="button" class="editBtn depEditBtn h-25px w-65px" data-id="' . $row->id . '">Edit</button>';
                }

                if ($row->sub_department) {
                    $buttons .= '<button type="button" class="bg-primary-active text-white border-0"
                          data-bs-toggle="modal" data-bs-target="#subDepartment"
                          data-department-id="' . $row->id . '">Sub-Department</button>';
                }

                if (auth()->user()->can('Department Position View')) {
                    $buttons .= '<a href="' . url('positions-department/' . $row->id) . '">
                        <button type="button" class="greenBtn h-25px w-65px">Positions</button>
                     </a>';
                }

                if (auth()->user()->can('Department Delete')) {

                    $buttons .= '<button type="button" class="deleteBtn depDelete h-25px rounded-end w-65px"
                                    data-id="' . $row->id . '"
                                    data-name="' . e($row->name) . '">Delete
                                 </button>';
                }

                $buttons .= '</div>';

                return $buttons;
            })

            ->rawColumns(['library', 'sub_department', 'action']) // or whatever columns contain HTML


            ->make(true);
    }

    public function leave_settings(Request $request)
    {
        $logo = ClientConfiguration::first();

        $module = Module::where('name', 'Leave Setting')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        return view('pages.apps.hr-module.leaveSetting.index', compact('logo'));
    }

    public function leave_settings_update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'leave_type' => 'required|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            Flasher::addError($validator->errors()->first());

            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),

                'message' => $validator->errors()->first(),
            ], 422);
        }


        $ClientConfig = ClientConfiguration::first();



        $oldValues = [
            'Leave Type' => $ClientConfig != null && $ClientConfig->leave_type  ? str_replace('_', ' ', ucwords($ClientConfig->leave_type)) : 'N/A',
            'Start Date' => $ClientConfig != null && $ClientConfig->bid_start_date  ? Carbon::parse($ClientConfig->bid_start_date)->format('Y-m-d') : 'N/A',
            'End Date' => $ClientConfig != null && $ClientConfig->bid_end_date  ? Carbon::parse($ClientConfig->bid_end_date)->format('Y-m-d') : 'N/A',
        ];


        $newValues = [
            'Leave Type' => $request->filled('leave_type')  ? str_replace('_', ' ', ucwords($request->leave_type)) : 'N/A',
            'Start Date' => $request->filled('start_date')  ? Carbon::parse($request->start_date)->format('Y-m-d') : 'N/A',
            'End Date' => $request->filled('end_date')  ? Carbon::parse($request->end_date)->format('Y-m-d') : 'N/A',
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
            $module = Module::where('name', 'Leave Setting')->first();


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
                    'name' => 'Leave Setting',
                ]
            );
        }


        $config = ClientConfiguration::firstOrNew();
        $config->leave_type = $request->leave_type;
        $config->bid_start_date = $request->start_date;
        $config->bid_end_date = $request->end_date;
        $config->save();

        Flasher::addSuccess('Leave settings updated');

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
            'message' => 'Leave settings updated',
        ]);
    }

    public function attendance_settings(Request $request)
    {
        $logo = ClientConfiguration::first();

        $module = Module::where('name', 'Attendance Setting')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        return view('pages.apps.hr-module.attendanceSetting.index', compact('logo'));
    }

    public function attendance_settings_update(Request $request)
    {

        $ClientConfig = ClientConfiguration::first();



        $oldValues = [
            'Attendance on Proxy' => $ClientConfig != null && $ClientConfig->attendance_proxy  ? str_replace('_', ' ', ucwords($ClientConfig->attendance_proxy))  : 'N/A',
            'Location Required' => $ClientConfig != null && $ClientConfig->location_required  ? ucwords($ClientConfig->location_required) : 'N/A',
            'IP Required' => $ClientConfig != null && $ClientConfig->ip_require  ? ucwords($ClientConfig->ip_require) : 'N/A',
        ];


        $newValues = [
            'Attendance on Proxy' => $request->filled('attendance_proxy')  ? str_replace('_', ' ', ucwords($request->attendance_proxy))  : 'N/A',
            'Location Required' => $request->filled('location_required')  ? ucwords($request->location_required) : 'N/A',
            'IP Required' => $request->filled('ip_require')  ? ucwords($request->ip_require) : 'N/A',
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
            $module = Module::where('name', 'Attendance Setting')->first();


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
                    'name' => 'Attendance Setting',
                ]
            );
        }

        $config = ClientConfiguration::firstOrNew();
        $config->attendance_proxy = $request->attendance_proxy;
        $config->location_required = $request->location_required;
        $config->ip_require = $request->ip_require;
        $config->save();

        Flasher::addSuccess('Attendance settings updated');

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
            'message' => 'Attendance settings updated',
        ]);
    }
}
