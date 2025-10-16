<?php

namespace App\Http\Controllers;

use App\Models\UserDevice;
use Illuminate\Http\Request;
use App\Mail\DeviceApprovedMail;
use App\Models\HRM\Employee;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\Facades\DataTables;

class DeviceController extends Controller
{

    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }


    public function index(Request $request)
    {

        // Save User Page Visit Activity

        $module = Module::where('name', 'Device Registration')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);


        return view('pages.apps.device-registration.index');
    }

    public function requestRegistration(Request $request)
    {
        $user = auth()->user();
        $fingerprint = session('fingerprint');
        $deviceName = $request->input('device_name', $request->header('User-Agent'));

        $device = UserDevice::firstOrNew([
            'user_id' => $user->id,
            'device_fingerprint' => $fingerprint,
        ]);

        $device->device_name = $device->device_name ?? $deviceName;
        $device->requested_at = now();
        $device->device_status = 'Inactive';
        $device->device_approved = false;
        $device->save();
        Auth::logout();

        return response()->json(['message' => 'Device registration requested.']);
    }

    public function DeviceRequest(Request $request)
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        if ($request->ajax()) {
            $status = $request->get('status', 'pending');

            $query = UserDevice::with(
                'user:id,name',
                'approver:id,name',
                'user.employee:id,user_id,designation_id,department_id,airport_id',
                'user.employee.department:id,name',
                'user.employee.devicedesignation:id,name',
                'user.employee.airport:id,iata_code',

            )->whereHas('user.employee',function($query) use ($AuthEmployeeAirportIds){
                $query->whereIn('airport_id',$AuthEmployeeAirportIds);

            })->where('status', $status);

            // Save User Page Visit Activity

            if ($status == 'approved') {

                $module = Module::where('name', 'Register Devices')->first();

                SaveUserVisitActivity([
                    'moduleId' =>  $module->id,
                    'action' =>  'View',
                    'ipAddress' => $request->ip(),
                    'path' => 'Device-registration/approved-devices',
                ]);
            } else if ($status == 'pending') {
                $module = Module::where('name', 'Pending Devices')->first();

                SaveUserVisitActivity([
                    'moduleId' =>  $module->id,
                    'action' =>  'View',
                    'ipAddress' => $request->ip(),
                    'path' => 'Device-registration/pending-devices',
                ]);
            } else if ($status == 'rejected') {
                $module = Module::where('name', 'Rejected Devices')->first();

                SaveUserVisitActivity([
                    'moduleId' =>  $module->id,
                    'action' =>  'View',
                    'ipAddress' => $request->ip(),
                    'path' => 'Device-registration/rejected-devices',
                ]);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('user_name', function ($device) {
                    return $device->user->name ?? '-';
                })
                ->addColumn('device_name', function ($device) {
                    return $device->device_name ?? 'N/A';
                })
                ->addColumn('device_fingerprint', function ($device) {
                    return $device->device_fingerprint ?? 'N/A';
                })
                ->addColumn('device_type', function ($device) {
                    return $device->device_type ?? 'N/A';
                })
                ->addColumn('updated_by', function ($device) {
                    return $device->updated_by_user->name ?? 'N/A';
                })
                ->addColumn('device_status', function ($device) {
                    return  $device->device_status ?? 'Inactive';
                })
//                ->addColumn('airport', function ($device) {
//                    return optional($device->user->employee->airport)->iata_code ?? 'N/A';
//                })
                ->addColumn('airport', function ($device) {
                    return $device->user?->employee?->airport?->iata_code ?? '-';
                })
                ->addColumn('position', function ($device) {
                    return $device->user?->employee?->devicedesignation?->name ?? '-';
                })
//                ->addColumn('position', function ($device) {
//                    return $device->user->employee->devicedesignation->name ?? '-';
//                })
                ->addColumn('department', function ($device) {
                    return $device->user?->employee?->department?->name ?? '-';
                })

                //                ->addColumn('department', function ($device) {
//                    return  $device->user->employee->department->name ?? '-';
//                })
                ->addColumn('requested_at', function ($device) {
                    return optional($device->requested_at)->format('Y-m-d H:i') ?? 'N/A';
                })
                ->addColumn('rejected_at', function ($device) {
                    return optional($device->requested_at)->format('Y-m-d H:i') ?? 'N/A';
                })
                ->addColumn('approved_at', function ($device) {
                    return $device->approved_at ? $device->approved_at->format('Y-m-d H:i') : 'N/A';
                })
                ->addColumn('approved_by', function ($device) {
                    return optional($device->approver)->name ?? 'N/A';
                })
                ->addColumn('actions', function ($device) {
                    $btnGroup = '<div class="btn-group btn-group-sm" role="group">';

                    switch ($device->status) {
                        case 'approved':
                            if (auth()->user()->can('Register Devices Delete')) {
                                $btnGroup .= '
                                <button class="deleteBtn rounded w-45px softDeleteBtn" data-id="' . $device->id . '">Delete</button>
                            ';
                            }

                            break;

                        case 'pending':
                            if (auth()->user()->can('Pending Devices Edit')) {
                                $btnGroup .= '
                                <button class="blueBtn rounded-start w-55px registerBtn" data-id="' . $device->id . '">Register</button>
                                <button class="deleteBtn rounded-end w-55px rejectBtn" data-id="' . $device->id . '">Reject</button>
                            ';
                            }

                            break;

                        case 'temporary':
                            $btnGroup .= '
                                <button class="editBtn rounded-start w-45px" data-bs-toggle="modal" data-bs-target="#editNewDevice">Edit</button>
                                <button class="deleteBtn rounded-end w-45px">Delete</button>
                            ';
                            break;

                        case 'rejected':
                            if (auth()->user()->can('Rejected Devices Delete')) {
                                $btnGroup .= '
                            <button class="blueBtn restoreBtn rounded-start w-55px" data-id="' . $device->id . '">Restore</button>';
                            }

                            if (auth()->user()->can('Rejected Devices Delete')) {
                                $btnGroup .= '
                                <button class="deleteBtn rounded-end w-55px softDeleteBtn" data-id="' . $device->id . '">Delete</button>
                            ';
                            }
                            break;
                    }

                    $btnGroup .= '</div>';
                    return $btnGroup;
                })
                ->rawColumns(['actions']) // <-- important!
                ->make(true);
        }
        return response()->json(['error' => 'Invalid access'], 404);
    }



    public function restore($id)
    {
        $device = UserDevice::findOrFail($id);

        if ($device->status === 'rejected') {
            $device->status = 'pending';
            $device->rejected_at = null;
            $device->requested_at = now();
            $device->save();

            // Save User Activity

            $employee = Employee::where('user_id', $device->user_id)->first();
            $department = $employee && $employee->department ? $employee->department->name : 'N/A';
            $position = $employee && $employee->position ? $employee->position->name : 'N/A';
            $airport = $employee && $employee->airport ? $employee->airport->iata_code : 'N/A';

            $CreatedValue = [
                ['key' => 'Name', 'value' =>  $employee != null ? $employee->name : 'N/A'],
                ['key' => 'Department', 'value' =>  $department],
                ['key' => 'Position', 'value' =>  $position],
                ['key' => 'Station', 'value' =>  $airport],
                ['key' => 'Device Type', 'value' =>  $device != null ? ucwords($device->device_type) : 'N/A'],
                ['key' => 'Action', 'value' =>  'Device Restored'],
            ];

            $module = Module::where('name', 'Device Registration')->first();



            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Updated',
                    'createdValue' =>  $CreatedValue,
                    'name' => $employee != null ? $employee->name . ' Device Restored' : 'Device Restored',
                ]
            );

            Flasher::addSuccess('Device restored to pending!');

            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(),
            ], 200);
        }

        return response()->json(['success' => false, 'message' => 'Device not in rejected state.'], 400);
    }


    public function approve($id)
    {
        $user = auth()->user();
        $device = UserDevice::with('user')->findOrFail($id); // Ensure user relationship is loaded

        $device->status = 'approved';
        $device->approved_by = $user->id;
        $device->device_approved = true;
        $device->device_status = 'Active';
        $device->approved_at = now();
        $device->rejected_at = null;
        $device->save();

        // Save User Activity

        $employee = Employee::where('user_id', $device->user_id)->first();
        $department = $employee && $employee->department ? $employee->department->name : 'N/A';
        $position = $employee && $employee->position ? $employee->position->name : 'N/A';
        $airport = $employee && $employee->airport ? $employee->airport->iata_code : 'N/A';

        $CreatedValue = [
            ['key' => 'Name', 'value' =>  $employee != null ? $employee->name : 'N/A'],
            ['key' => 'Department', 'value' =>  $department],
            ['key' => 'Position', 'value' =>  $position],
            ['key' => 'Station', 'value' =>  $airport],
            ['key' => 'Device Type', 'value' =>  $device != null ? ucwords($device->device_type) : 'N/A'],
            ['key' => 'Action', 'value' =>  'Device Approved'],
        ];

        $module = Module::where('name', 'Device Registration')->first();



        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Updated',
                'createdValue' =>  $CreatedValue,
                'name' => $employee != null ? $employee->name . ' Device Approved' : 'Device Approved',
            ]
        );

        // // Send approval email
        // if ($device->user && $device->user->email) {
        //     Mail::to($device->user->email)->send(new DeviceApprovedMail($device));
        // }
        try {
            Mail::to($device->user->email)->send(new DeviceApprovedMail($device));
        } catch (\Exception $e) {
            \Log::error('Mail sending failed: ' . $e->getMessage());
        }

        Flasher::addSuccess('Device approved!');

        return response()->json([
            'success' => true,
            'flasher' => Flasher::render(),
        ], 200);
    }

    public function reject($id)
    {
        $device = UserDevice::findOrFail($id);
        $user   = auth()->user();

        if ($device->status !== 'rejected') {
            $device->status = 'rejected';
            $device->device_approved = false;
            $device->rejected_at = now();
            $device->approved_at = null;
            $device->approved_by = $user->id;

            $device->save();

            // Save User Activity

            $employee = Employee::where('user_id', $device->user_id)->first();
            $department = $employee && $employee->department ? $employee->department->name : 'N/A';
            $position = $employee && $employee->position ? $employee->position->name : 'N/A';
            $airport = $employee && $employee->airport ? $employee->airport->iata_code : 'N/A';

            $CreatedValue = [
                ['key' => 'Name', 'value' =>  $employee != null ? $employee->name : 'N/A'],
                ['key' => 'Department', 'value' =>  $department],
                ['key' => 'Position', 'value' =>  $position],
                ['key' => 'Station', 'value' =>  $airport],
                ['key' => 'Device Type', 'value' =>  $device != null ? ucwords($device->device_type) : 'N/A'],
                ['key' => 'Action', 'value' =>  'Device Declined'],
            ];

            $module = Module::where('name', 'Device Registration')->first();



            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Updated',
                    'createdValue' =>  $CreatedValue,
                    'name' => $employee != null ? $employee->name . ' Device Declined' : 'Device Declined',
                ]
            );

            Flasher::addSuccess('Device rejected');

            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(),
            ], 200);
        }

        return response()->json(['message' => 'Device is already rejected.'], 400);
    }

    public function destroy($id)
    {
        $device = UserDevice::findOrFail($id);
        // Save User Activity

        $employee = Employee::where('user_id', $device->user_id)->first();
        $department = $employee && $employee->department ? $employee->department->name : 'N/A';
        $position = $employee && $employee->position ? $employee->position->name : 'N/A';
        $airport = $employee && $employee->airport ? $employee->airport->iata_code : 'N/A';

        $CreatedValue = [
            ['key' => 'Name', 'value' =>  $employee != null ? $employee->name : 'N/A'],
            ['key' => 'Department', 'value' =>  $department],
            ['key' => 'Position', 'value' =>  $position],
            ['key' => 'Station', 'value' =>  $airport],
            ['key' => 'Device Type', 'value' =>  $device != null ? ucwords($device->device_type) : 'N/A'],
            ['key' => 'Action', 'value' =>  'Device Deleted'],
        ];

        $module = Module::where('name', 'Device Registration')->first();



        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'createdValue' =>  $CreatedValue,
                'name' => $employee != null ? $employee->name . ' Device Deleted' : 'Device Deleted',
            ]
        );

        $device->delete();

        Flasher::addSuccess('Device deleted');

        return response()->json([
            'success' => true,
            'flasher' => Flasher::render(),
        ], 200);
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:user_devices,id',
            'status' => 'required|in:Active,Inactive',
        ]);
        $user = auth()->user();

        $device = UserDevice::find($request->id);
        $device->device_status = $request->status;
        $device->approved_by = $user->id;
        $device->approved_at = now();
        $device->save();

        // Save User Activity

        $employee = Employee::where('user_id', $device->user_id)->first();
        $department = $employee && $employee->department ? $employee->department->name : 'N/A';
        $position = $employee && $employee->position ? $employee->position->name : 'N/A';
        $airport = $employee && $employee->airport ? $employee->airport->iata_code : 'N/A';
        $status = $request->status === 'Active' ? 'Device Activated' : ($request->status === 'Inactive' ? 'Device In Activated' : 'N/A');

        $CreatedValue = [
            ['key' => 'Name', 'value' =>  $employee != null ? $employee->name : 'N/A'],
            ['key' => 'Department', 'value' =>  $department],
            ['key' => 'Position', 'value' =>  $position],
            ['key' => 'Station', 'value' =>  $airport],
            ['key' => 'Device Type', 'value' =>  $device != null ? ucwords($device->device_type) : 'N/A'],
            ['key' => 'Action', 'value' =>  $status],
        ];

        $module = Module::where('name', 'Device Registration')->first();



        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Updated',
                'createdValue' =>  $CreatedValue,
                'name' => $employee != null ? $employee->name . ' ' . $status : '',
            ]
        );

        Flasher::addSuccess('Device Status updated!');

        return response()->json([
            'success' => true,
            'flasher' => Flasher::render(),
        ], 200);
    }
}
