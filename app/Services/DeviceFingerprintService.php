<?php

namespace App\Services;

use Jenssegers\Agent\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeviceFingerprintService
{
    protected $agent;

    public function __construct()
    {
        $this->agent = new Agent();
    }

    public function createFingerprint(Request $request)
    {
        $components = [
            // $request->ip(),
            $this->normalizeEmail($userEmail ?? Auth::user()->email ?? ''),
            $this->getStableBrowserSignature(),
            $this->getStablePlatformSignature(),
            $this->getDeviceType(),
            $request->header('User-Agent'), // Full user agent
            $request->header('Accept-Language'), // Language preferences
            // $this->getScreenResolution($request), // If available via JS
            // $this->getTimezoneOffset(), // If available via JS
            // $this->getWebGLRenderer(), // If available via JS
            $request->header('HTTP2-Settings', 'none'),
            // TLS/SSL fingerprint (requires HTTPS)
            $request->header('SSL_CIPHER', 'none'),
            config('app.key')
        ];

        return [
            'fingerprint' => hash('sha256', implode('|', $components)),
            'platform_data' => $this->getPlatformDetails()
        ];
    }

    protected function normalizeEmail($email)
    {
        return strtolower(trim($email));
    }

    public function getPlatformDetails()
    {
        return [
            'platform' => $this->agent->platform(),
            'platform_version' => $this->agent->version($this->agent->platform()),
            'device_type' => $this->getDeviceType(),
            'browser' => $this->agent->browser(),
            'browser_version' => $this->agent->version($this->agent->browser()),
            'simplified_platform' => $this->getSimplifiedPlatform(),
            'is_mobile' => $this->agent->isMobile(),
            'is_tablet' => $this->agent->isTablet(),
            'is_desktop' => $this->agent->isDesktop()
        ];
    }

    protected function getStableBrowserSignature()
    {
        $signatureParts = [
            $this->agent->browser(),
            $this->getMajorVersion($this->agent->version($this->agent->browser()))
        ];

        return implode('|', $signatureParts);
    }

    protected function getStablePlatformSignature()
    {
        return $this->getSimplifiedPlatform() . '|' . 
               $this->getMajorVersion($this->agent->version($this->agent->platform()));
    }

    protected function getSimplifiedPlatform()
    {
        $platform = strtolower($this->agent->platform());

        if (str_contains($platform, 'win')) {
            return 'windows';
        }
        if (str_contains($platform, 'mac')) {
            return 'mac';
        }
        if (str_contains($platform, 'linux')) {
            return 'linux';
        }
        if (str_contains($platform, 'android')) {
            return 'android';
        }
        if (str_contains($platform, 'ios') || str_contains($platform, 'iphone')) {
            return 'ios';
        }

        return $platform;
    }

    protected function getDeviceType()
    {
        if ($this->agent->isMobile()) {
            return $this->agent->isTablet() ? 'tablet' : 'phone';
        }
        return 'desktop';
    }

    protected function getMajorVersion($version)
    {
        if (!empty($version) && preg_match('/^(\d+)/', $version, $matches)) {
            return $matches[1];
        }
        return 'unknown';
    }
}
// class DeviceFingerprintService
// {

//     protected $agent;

//     public function createFingerprint(Request $request)
//     {
//         $agent = new Agent();

//         $components = [
//             $request->header('User-Agent'),
//             $request->ip(),
//             $agent->device(),
//             $agent->platform(),
//             $agent->browser(),
//             $request->header('Accept-Language'),
//             $this->getBrowserSignature($request->header('User-Agent')),

//             config('app.key') // Adds application-specific salt
//         ];

//         return hash('sha256', implode('|', $components));
//     }
//     protected function getBrowserSignature($userAgent)
//     {
//         // Extract the stable parts of the User-Agent
//         $signatureParts = [];

//         // Match browser name and version
//         if (preg_match('/(Firefox|Chrome|Safari|Edge|Opera|IE)[\/\s](\d+)/i', $userAgent, $matches)) {
//             $signatureParts[] = $matches[1]; // Browser name
//             $signatureParts[] = $matches[2]; // Major version
//         }

//         // Match OS
//         if (preg_match('/(Windows NT|Macintosh|Linux|Android|iOS)/i', $userAgent, $matches)) {
//             $signatureParts[] = $matches[1];
//         }

//         return implode('|', $signatureParts);
//     }
// }
