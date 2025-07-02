<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role as ModelsRole;
use Yajra\DataTables\Facades\DataTables;

class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {

        $positions = Position::with('department', 'role')->orderBy('name')->get();
        $departments = Department::orderBy('name')->get(); // Assuming you need to pass departments for the dropdown
        $roles = ModelsRole::whereNotNull('role_level')->orderBy('name')->get();
        //         $roles = DB::table('hrm_roles')->select('id', 'name')->get();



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
        $roles = ModelsRole::whereNotNull('role_level')->orderBy('name', 'asc')->get();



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
        // dd( $request->all());
        $request->validate([
            'name' => 'required|string|max:255',
            'department' => 'required|integer',
            'type' => 'required|string|max:255',
            'is_head' => 'nullable|boolean',
            'role_id' => 'nullable',
        ]);

        $position = new Position();
        $position->name = $request->input('name');
        $position->department_id = $request->input('department');
        $position->type = $request->input('type');
        $position->is_head = $request->has('is_head');
        $position->role_id = $request->has('role_id');
        $position->save();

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
            'department_id' => 'nullable|exists:departments,id',
            'type' => 'required|string',
            'is_head' => 'nullable|boolean',
            'role_id' => 'nullable',
        ]);

        // Set default value of 'is_head' to 0 if not present in request
        $data = $request->only('name', 'department_id', 'type', 'role_id');
        $data['is_head'] = $request->input('is_head', 0);

        $position->update($data);

        return redirect()->back()->with('success', 'Position updated');
    }

    public function destroy(Position $position, $id)
    {
        // $position->delete();
        $department = Position::findOrFail($id);
        $department->delete();


        return redirect()->back()->with('success', 'Position deleted');
    }
    public function updateReportTo(Request $request, $id)
    {
        // Validate request
        $request->validate([
            'report_to' => 'nullable|exists:positions,name',
            'alternate_report_to' => 'nullable|exists:positions,name',
        ]);

        // Find the position
        $position = Position::find($id);
        if (!$position) {
            return redirect()->back()->with('error', 'Position not found');
        }

        // Update report_to field
        if ($request->has('report_to')) {
            $position->report_to = $request->report_to ?: null;
        }

        // Update alternate_report_to field
        if ($request->has('alternate_report_to')) {
            $position->alternate_report_to = $request->alternate_report_to ?: null;
        }

        // Save the updated position
        $position->save();

        return redirect()->back()->with('success', 'Report to updated')->with('reload', true);
    }
}
