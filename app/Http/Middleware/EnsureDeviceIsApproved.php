<?php

namespace App\Http\Middleware;

use App\Models\UserDevice;
use Closure;
use Illuminate\Support\Facades\Auth;

class EnsureDeviceIsApproved
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();

        // Allow guests and login
        if (!$user) {
            return $next($request);
        }

        // Check if user has approved device (adjust as needed)
        // $deviceApproved = UserDevice::where('user_id',$user->id)->where('device_fingerprint', session('fingerprint'))->where('device_approved', true)->exists();
        $deviceApproved = UserDevice::where('user_id', $user->id)
        ->where('device_fingerprint', session('fingerprint'))
        ->where('device_approved', true)
        ->where('device_status', 'Active')
        ->exists();
    
        // Allow /choose-panel page if device is NOT approved
        if (!$deviceApproved && $request->is('choose-panel')) {
            return $next($request);
        }

        // If device is approved, allow everything
        if ($deviceApproved) {
            return $next($request);
        }

        // ❌ Not approved and trying to access other pages → Logout
        Auth::logout();
        return redirect()->route('login')->withErrors(['device' => 'Unauthorized device.']);
    }
}

