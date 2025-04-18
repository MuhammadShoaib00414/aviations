<?php

namespace App\Http\Controllers;

use App\Models\UserDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
    $device->device_approved = false;
    $device->save();
    Auth::logout();

    return response()->json(['message' => 'Device registration requested.']);
}
}
