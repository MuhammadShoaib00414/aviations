<?php

namespace App\Http\Middleware;

use App\Models\UserDevice;
use Closure;
use Illuminate\Support\Facades\Auth;

class EnsureDeviceIsApproved
{
    public function handle($request, Closure $next)
    {
        if (session()->has('adminId')) {
            return $next($request);
        }
        $user = Auth::user();

        // Allow guests and login
        // if (!$user) {
        //     return $next($request);
        // }

        // Check if user has approved device (adjust as needed)
        // $deviceApproved = UserDevice::where('user_id',$user->id)->where('device_fingerprint', session('fingerprint'))->where('device_approved', true)->exists();
        // $deviceApproved = UserDevice::where('user_id', $user->id)
        //     ->where('device_fingerprint', session('fingerprint'))
        //     ->where('device_approved', true)
        //     // ->where('device_status', 'Active')
        //     ->exists();
        $deviceApproved = UserDevice::where('user_id', $user->id)
            ->where('device_fingerprint', session('fingerprint'))
            ->where('device_approved', true)
            ->latest()
            ->first();

        // Allow /choose-panel page if device is NOT approved
        if (!$deviceApproved && $request->is('choose-panel') && $deviceApproved->device_status == 'Inactive') {
            return $next($request);
        }

        // If device is approved, allow everything
        if ($deviceApproved) {
            return $next($request);
        }

        Auth::logout();
        return redirect()->route('login')->withErrors(['device' => 'Unauthorized device.']);
    }
    // public function handle($request, Closure $next)
    // {
    //     $user = Auth::user();

    //     if (!$user) {
    //         return $next($request);
    //     }

    //     $deviceApproved = UserDevice::where('user_id', $user->id)
    //         ->where('device_fingerprint', session('fingerprint'))
    //         ->where('device_approved', true)
    //         ->where('device_status', 'Active')
    //         ->exists();

    //     // ❌ Remove redirect or logout — just tag request
    //     if (!$deviceApproved) {
    //         // You can share this with views or responses
    //         $request->merge(['device_unapproved' => true]);
    //     }

    //     return $next($request);
    // }
}
