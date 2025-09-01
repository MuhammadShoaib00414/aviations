<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Employee;
use App\Models\Position;
use App\Models\AssetType;
use App\Models\Department;
use App\Models\Admin\Airport;
use App\Models\HRM\Employee as HRMEmployee;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssetsInvController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }
    
    public function index()
    {

        $assetTypes = AssetType::all();
        $department = Department::all();
        $position = Position::all();
        $employee = Employee::all();
        $handling = airport::select('id', 'iata_code')->where('handling_airport', 1)->get();
        return view('pages.apps.inventory.index', compact('assetTypes', 'department', 'position', 'employee', 'handling'));
    }

    public function getAssignments(Request $request)
    {

        // Save User Visit Activity Here

        $module = Module::where('name', 'Inventory Report')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        $query = Asset::latest()->whereIn('current_location_id', $AuthEmployeeAirportIds)->with(['assignment.department', 'assignment.position', 'assignment.employee', 'assetType']);

        // Apply filters
        if ($request->asset_type) {
            $query->whereHas('assetType', function ($q) use ($request) {
                $q->where('id', $request->asset_type);
            });
        }
        if ($request->department) {
            $query->whereHas('assignment.department', function ($q) use ($request) {
                $q->where('name', $request->department);
            });
        }
        if ($request->asset_location) {
            $query->where('current_location', $request->asset_location);
        }
        if ($request->asset_status) {
            $query->where('asset_status', $request->asset_status);
        }
        if ($request->date_from && $request->date_to) {
            $query->whereBetween('purchase_date', [$request->date_from, $request->date_to]);
        }

        $assets = $query->get()->map(function ($asset) {
            $assignment = $asset->assignment;

            $authorisedByEmployee = HRMEmployee::find($asset->authorised_by, ["id", "name"]);
            $orderByEmployee = HRMEmployee::find($asset->order_by, ["id", "name"]);
            $receiveByEmployee = HRMEmployee::find($asset->receive_by, ["id", "name"]);


            $employeeLinks = [];
            if ($assignment && $assignment->employee_id) {
                $employeeIds = json_decode($assignment->employee_id, true);

                if (is_array($employeeIds)) {
                    $employees = Employee::whereIn('id', $employeeIds)->get();

                    foreach ($employees as $emp) {
                        $employeeLinks[] = '<div style="display: flex; flex-direction: column;"><a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($emp->id)]) . '" target="_blank">' . $emp->name . '</a></div>';
                    }
                }
            }

            $acc_employee = !empty($employeeLinks) ? implode($employeeLinks) : 'N/A';



            return [
                'no' => $asset->id, // Add a counter for the 'No' column
                'asset_id' => $asset->asset_id ?? 'N/A',
                'asset_type' => $asset->assetType->name ?? 'N/A',
                'asset_name' => $asset->asset_name ?? 'N/A',
                'brand' => $asset->brand ?? 'N/A',
                'model' => $asset->model ?? 'N/A',
                'serial_number' => $asset->serial_number ?? 'N/A',
                'details' => $asset->details ?? 'N/A',
                'purchase_date' => $asset->purchase_date ?? 'N/A',
                'warranty_expiry_date' => $asset->warranty_expiry_date ?? 'N/A',
                'purchase_cost' => $asset->purchase_cost ?? 'N/A',
                'condition' => $asset->condition ?? 'N/A',
                'current_location' => $asset->current_location ?? 'N/A',
                'authorised_by' => $authorisedByEmployee ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($authorisedByEmployee->id)]) . '" target="_blank">' . $authorisedByEmployee->name . '</a>'  : '',
                'order_by' => $orderByEmployee ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($orderByEmployee->id)]) . '" target="_blank">' . $orderByEmployee->name . '</a>'  : '',
                'receive_by' => $receiveByEmployee ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($receiveByEmployee->id)]) . '" target="_blank">' . $receiveByEmployee->name . '</a>'  : '',
                'position' => $assignment->position->name ?? 'N/A',
                'accountability' => $assignment->department->name ?? 'N/A',
                'asset_status' => $asset->asset_status ?? 'N/A',
                'assigned_by' => $assignment->assignedBy->name ?? 'N/A',
                'employee_assigned_to' => $assignment ? $acc_employee  : '',
                'assignment_date' => $assignment->assigning_date ?? 'N/A',
                'usage_purpose' => $assignment->usage_purpose ?? 'N/A',
                'asset_location' => $asset->current_location ?? 'N/A',
                'action' => '<button class="btn btn-success btn-sm edit-btn" data-id="' . $asset->id . '">Edit</button> 
                                 <button class="btn btn-danger btn-sm delete-btn" data-id="' . $asset->id . '">Delete</button>',
            ];
        });

        return datatables()->of($assets)
            ->rawColumns(['authorised_by', 'order_by', 'receive_by', 'employee_assigned_to'])
            ->make(true);
    }
}
