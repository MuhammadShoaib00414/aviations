<?php

namespace App\Http\Controllers;

use App\Models\UserDevice;
use Illuminate\Http\Request;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class DeviceController extends Controller
{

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
        if ($request->ajax()) {
            $status = $request->get('status', 'pending');

            $query = UserDevice::with('user:id,name', 'approver:id,name')->where('status', $status);

            return DataTables::of($query)
                ->addColumn('user_name', function ($device) {
                    return $device->user->name ?? 'N/A';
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
                // ->addColumn('action', function ($device) {
                //     return '
                //         <div class="btn-group btn-group-sm" role="group">
                //             <button class="blueBtn rounded-start h-20px" data-id="'.$device->id.'">Register</button>
                //             <button class="deleteBtn rounded-end h-20px" data-id="'.$device->id.'">Reject</button>
                //         </div>';
                // })
                ->addColumn('actions', function ($device) {
                    $btnGroup = '<div class="btn-group btn-group-sm" role="group">';

                    switch ($device->status) {
                        case 'approved':
                            $btnGroup .= '
                                <button class="deleteBtn rounded-end w-45px h-20px softDeleteBtn" data-id="' . $device->id . '">Delete</button>
                            ';
                            break;

                        case 'pending':
                            $btnGroup .= '
                                <button class="blueBtn rounded-start h-20px registerBtn" data-id="' . $device->id . '">Register</button>
                                <button class="greenBtn h-20px" data-bs-toggle="modal" data-bs-target="#temporaryRegisterDevice">Temporary Register</button>
                                <button class="deleteBtn rounded-end h-20px rejectBtn" data-id="' . $device->id . '">Reject</button>
                            ';
                            break;

                        case 'temporary':
                            $btnGroup .= '
                                <button class="editBtn rounded-start w-45px h-20px" data-bs-toggle="modal" data-bs-target="#editNewDevice">Edit</button>
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            ';
                            break;

                        case 'rejected':
                            $btnGroup .= '
                            <button class="greenBtn restoreBtn rounded-start h-20px" data-id="' . $device->id . '">Restore</button>
                            <button class="deleteBtn rounded-end w-45px h-20px softDeleteBtn" data-id="' . $device->id . '">Delete</button>
                        ';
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

            Flasher::addSuccess('Device restored to pending!');

            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(),
            ], 200);
            // return response()->json(['success' => true, 'message' => 'Device restored to pending.']);
        }

        return response()->json(['success' => false, 'message' => 'Device not in rejected state.'], 400);
    }

    public function approve($id)
    {
        $user   = auth()->user();
        $device = UserDevice::findOrFail($id);
        $device->status = 'approved';
        $device->approved_by = $user->id;
        $device->device_approved = true;
        $device->approved_at = now();
        $device->rejected_at = null;
        $device->save();

        Flasher::addSuccess('Device approved!');

        return response()->json([
            'success' => true,
            'flasher' => Flasher::render(),
        ], 200);
        // return response()->json(['success' => true, 'message' => 'Device approved']);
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

            Flasher::addSuccess('Device rejected successfully!');

            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(),
            ], 200);
            // return response()->json(['message' => 'Device rejected successfully.']);
        }

        return response()->json(['message' => 'Device is already rejected.'], 400);
    }

    public function destroy($id)
    {
        $device = UserDevice::findOrFail($id);
        $device->delete();

        Flasher::addSuccess('Device deleted successfully!');

        return response()->json([
            'success' => true,
            'flasher' => Flasher::render(),
        ], 200);
        // return response()->json(['message' => 'Device deleted successfully.']);
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:user_devices,id',
            'status' => 'required|in:Active,Inactive',
        ]);

        $device = UserDevice::find($request->id);
        $device->device_status = $request->status;
        $device->save();

        Flasher::addSuccess('Device Status updated!');

        return response()->json([
            'success' => true,
            'flasher' => Flasher::render(),
        ], 200);
        // return response()->json(['message' => 'Status updated']);
    }
}
