<?php
namespace App\Services;

use Jenssegers\Agent\Agent;
use Illuminate\Http\Request;

class DeviceFingerprintService
{
    public function createFingerprint(Request $request)
    {
        $agent = new Agent();
        
        $components = [
            $request->header('User-Agent'),
            $request->ip(),
            $agent->device(),
            $agent->platform(),
            $agent->browser(),
            $request->header('Accept-Language'),
            config('app.key') // Adds application-specific salt
        ];

        return hash('sha256', implode('|', $components));
    }
}