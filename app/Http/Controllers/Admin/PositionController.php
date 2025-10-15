<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Department;
use App\Models\Module;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role as ModelsRole;
use Yajra\DataTables\Facades\DataTables;

class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {

        $module = Module::where('name', 'Positions')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $positions = Position::with('department', 'role')->orderBy('name')->get();
        $departments = Department::orderBy('name')->get(); // Assuming you need to pass departments for the dropdown
        $roles = ModelsRole::whereNotNull('role_level')->orderBy('name');
        //         $roles = DB::table('hrm_roles')->select('id', 'name')->get();

        $user = Auth::user();
        $isSystemAdmin = $user && $user->roles()->where('name', 'like', 'System Admin%')->exists();
        if (!$isSystemAdmin) {
            $roles->where('name', '!=', 'System Admin');
        }

        $roles = $roles->get();


        $roles = $roles->filter(function ($role) {
            return strtolower($role->name) !== 'super admin';
        });

        return view('pages.apps.Department.inner-position', compact('positions', 'departments', 'roles'));
    }

    public function SepratePositions(Request $request, $id)
    {
        // Retrieve positions that belong to the specified department
        $positions = Position::with('department')->where('department_id', $id)->get();

        // Retrieve all departments, assuming you need this for the dropdown
        $departments = Department::orderBy('name', 'asc')->get();

        //        $roles = DB::table('hrm_roles')->select('id', 'name')->get();
        $roles = ModelsRole::whereNotNull('role_level')->orderBy('name', 'asc');

        $user = Auth::user();
        $isSystemAdmin = $user && $user->roles()->where('name', 'like', 'System Admin%')->exists();
        if (!$isSystemAdmin) {
            $roles->where('name', '!=', 'System Admin');
        }


        $roles = $roles->get();



        $roles = $roles->filter(function ($role) {
            return strtolower($role->name) !== 'super admin';
        });
        // Pass the filtered positions and departments to the view
        return view('pages.apps.Department.inner-position', compact('positions', 'departments', 'roles'));
    }


    public function positionData(Request $request)
    {
        $data = Position::with('department', 'role')->orderBy('name');

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('name', function ($row) {
                return $row->name ?? '-';
            })
            ->addColumn('report_to', function ($row) use ($data) {
                $html = '<div class="text-start text-nowrap report-to-cell" data-id="' . $row->id . '" style="cursor:pointer;">';

                // Yeh visible span jo user ko dikhai dega
                $reportToName = optional($data->firstWhere('id', $row->report_to))->name ?? 'N/A';
                $html .= '<span class="report-to-text">' . $reportToName . '</span>';

                // Dropdown with all positions
                $html .= '<select class="form-control report-to-dropdown d-none">';
                $html .= '<option value="">N/A</option>';

                foreach ($data as $pos) {
                    $selected = ($pos->id == $row->report_to) ? 'selected' : '';
                    $html .= '<option value="' . $pos->id . '" ' . $selected . '>' . $pos->name . '</option>';
                }

                $html .= '</select></div>';

                return $html;
            })


            ->addColumn('alternate_report_to', function ($row) {
                return $row->alternate_report_to ?? '-';
            })
            ->addColumn('department', function ($row) {
                return $row->department->name ?? '-';
            })
            ->addColumn('role', function ($row) {
                return $row->role->name ?? '-';
            })
            ->addColumn('is_head', function ($row) {
                return $row->is_head
                    ? '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px" viewBox="0 0 16 16"><path d="M12.736 3.97..."/></svg>'
                    : '<span style="color: #ff0000;">x</span>';
            })
            ->addColumn('type', function ($row) {
                return $row->type ?? '-';
            })
            ->addColumn('show_all_leave_requests', function ($row) {
                // You can customize this logic based on how you track this
                return $row->show_all_leave_requests ? 'Yes' : 'No';
            })
            ->addColumn('updated_at', function ($row) {
                return optional($row->updated_at)->format('Y-m-d H:i') ?? '-';
            })
            ->addColumn('action', function ($row) {
                $btns = '';
                if (auth()->user()->can('Department Position Edit')) {
                    $btns .= '<button class="editBtn btn btn-sm btn-primary" data-id="' . $row->id . '">Edit</button> ';
                }
                if (auth()->user()->can('Department Position Delete')) {
                    $btns .= '<button class="deleteBtn btn btn-sm btn-danger" data-id="' . $row->id . '">Delete</button>';
                }
                return $btns;
            })
            ->rawColumns(['report_to', 'is_head', 'action'])
            ->make(true);
    }



    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'department' => 'required|integer',
            'type' => 'required|string|max:255',
            'is_head' => 'nullable|boolean',
            'role_id' => 'nullable',
        ]);

        $position = new Position();
        $position->name = $request->input('name');
        $position->color = $request->input('color');
        $position->department_id = $request->input('department');
        $position->type = $request->input('type');
        $position->cross_reporting = $request->input('cross_reporting');
        $position->is_head = $request->has('is_head');
        $position->role_id = $request->input('role_id');
        $position->save();

        // Save User Activity Here
        $department = $request->filled('department') ? Department::find($request->input('department')) : null;
        $role = $request->filled('role_id') ? ModelsRole::find($request->input('role_id')) : null;

        $CreatedValue = [
            ['key' => 'Name', 'value' =>  $request->filled('name') ? $request->input('name') : 'N/A'],
            ['key' => 'Color', 'value' =>  $request->filled('color') ? $request->input('color') : 'N/A'],
            ['key' => 'Department', 'value' =>  $department != null ? $department->name : 'N/A'],
            ['key' => 'Type', 'value' =>  $request->filled('type') ? $request->input('type') : 'N/a'],
            ['key' => 'Role', 'value' =>  $role != null ? $role->name : 'N/A'],
            ['key' => 'Head of Department', 'value' =>  $request->filled('is_head') && $request->has('is_head') ? '✅' : '❌'],
        ];

        $module = Module::where('name', 'Department Position')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  $request->filled('name') ? $request->input('name') : '',
            ]
        );

        return redirect()->back()->with('success', 'Position added');
    }
    /**
     * Display the specified resource.
     */
    public function show(Request $request, Position $position, $id)
    {

        $position =  Position::find($id);
        //        dd($position);

        return response()->json($position);
    }

    public function update(Request $request, Position $position, $id)
    {


        $position =  Position::find($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'nullable',
            'department_id' => 'nullable|exists:departments,id',
            'type' => 'required|string',
            'is_head' => 'nullable|boolean',
            'role_id' => 'nullable',
        ]);

        // Save User Activity Here
        $oldDepartment = $position->department_id != null ? Department::find($position->department_id) : null;
        $oldRole = $position->role_id != null ? ModelsRole::find($position->role_id) : null;


        $oldValues = [
            'Name' => $position->name ? $position->name : 'N/A',
            'Color' => $position->color ? $position->color : 'N/A',
            'Department' => $oldDepartment != null ? $oldDepartment->name : 'N/A',
            'Type' => $position->type != null ? $position->type : 'N/A',
            'Role' => $oldRole != null ? $oldRole->name : 'N/A',
            'Head Of Department' => $position->is_head ? '✅' : '❌',
        ];


        $newDepartment = $request->filled('department_id') != null ? Department::find($request->input('department_id')) : null;
        $newRole = $request->filled('role_id') != null ? ModelsRole::find($request->input('role_id')) : null;
        $newValues = [
            'Name' => $request->filled('name') ? $request->name : 'N/A',
            'Color' => $request->filled('color') ? $request->color : 'N/A',
            'Department' => $newDepartment != null ? $newDepartment->name : 'N/A',
            'Type' => $request->type != null ? $request->type : 'N/A',
            'Role' => $newRole != null ? $newRole->name : 'N/A',
            'Head Of Department' => $request->filled('is_head') && $request->has('is_head')  ? '✅' : '❌',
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
            $module = Module::where('name', 'Department Position')->first();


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

        // Set default value of 'is_head' to 0 if not present in request
        $data = $request->only('name', 'department_id', 'type', 'role_id', 'color');
        $data['is_head'] = $request->input('is_head', 0);
        $data['cross_reporting'] = $request->input('cross_reporting', null);

        $position->update($data);

        return redirect()->back()->with('success', 'Position updated');
    }

    public function destroy(Position $position, $id)
    {
        // $position->delete();
        $department = Position::findOrFail($id);

        // Save User Activity Here

        $module = Module::where('name', 'Department Position')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' =>  $department != null ? $department->name : '',
            ]
        );

        $department->delete();


        return redirect()->back()->with('success', 'Position deleted');
    }
    public function updateReportTo(Request $request, $id)
    {
        // Validate request
        $request->validate([
            'report_to' => 'nullable|exists:positions,id',
            'alternate_report_to' => 'nullable|exists:positions,name',
        ]);

        // Find the position
        $position = Position::find($id);
        if (!$position) {
            return redirect()->back()->with('error', 'Position not found');
        }

        // Update report_to field
        if ($request->has('report_to')) {

            // Save User Activity Here

            $ReportToPosition = Position::find($request->report_to);

            $oldValues = [
                'Position' => $position->name ? $position->name : 'N/A',
                'Report To' => $position->report_to != null ? $position->report_to : 'N/A',
            ];


            $newValues = [
                'Position' => $position->name ? $position->name : 'N/A',
                'Report To' => $ReportToPosition ? $ReportToPosition->name : 'N/A',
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
                $module = Module::where('name', 'Department Position')->first();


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
                        'name' => $position->name ? $position->name : '',
                    ]
                );
            }

            $position->report_to = $ReportToPosition ? $ReportToPosition->name : null;
            $position->parent_id = $ReportToPosition ? $ReportToPosition->id : 0;
        }

        // Update alternate_report_to field
        if ($request->has('alternate_report_to')) {
            // Save User Activity Here



            $oldValues = [
                'Position' => $position->name ? $position->name : 'N/A',
                'Alternate Report To' => $position->alternate_report_to != null ? $position->alternate_report_to : 'N/A',
            ];


            $newValues = [
                'Position' => $position->name ? $position->name : 'N/A',
                'Alternate Report To' => $request->filled('alternate_report_to') != null ? $request->input('alternate_report_to') : 'N/A',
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
                $module = Module::where('name', 'Department Position')->first();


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
                        'name' => $position->name ? $position->name : '',
                    ]
                );
            }

            $position->alternate_report_to = $request->alternate_report_to ?: null;
        }

        // Save the updated position
        $position->save();

        return redirect()->back()->with('success', 'Report to updated')->with('reload', true);
    }
}
