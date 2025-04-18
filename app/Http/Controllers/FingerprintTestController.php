<?php

namespace App\Http\Controllers;

use App\Services\DeviceFingerprintService;
use Illuminate\Http\Request;

class FingerprintTestController extends Controller
{
    public function show()
    {
        return view('fingerprint-test', [
            'fingerprint' => session('fingerprint'),
            'message' => session('message')
        ]);
    }

    public function check(Request $request)
    {
        dd($request->all());
        $fingerprint = app(DeviceFingerprintService::class)->createFingerprint($request);
        
        return back()->with([
            'current_fingerprint' => $fingerprint,
            'message' => 'Current device fingerprint generated!'
        ]);
    }
}