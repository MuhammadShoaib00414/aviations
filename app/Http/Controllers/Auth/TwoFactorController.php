<?php

namespace App\Http\Controllers\Auth;

use GuzzleHttp\Client;
use ipinfo\ipinfo\IPinfo;
use App\Models\UserDevice;
use Illuminate\Support\Str;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\UserDevicesDetails;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cookie;
use App\Providers\RouteServiceProvider;
use App\Services\DeviceFingerprintService;
use Stevebauman\Location\Facades\Location;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class TwoFactorController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     *
     * @param  \Illuminate\Foundation\Auth\EmailVerificationRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */


    public function index()
    {
        addJavascriptFile('assets/js/custom/authentication/verify/two-factor.js');
        return view('pages.auth.two-factor');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
        $reply  =   0;
        $msg    =   "";
        $lastVisited = null;

        $user = \App\Models\User::where('email', $request->email)->first();


        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            $reply  =   1;
            
            $fingerprintdata = app(DeviceFingerprintService::class)->createFingerprint($request);
            $fingerprint = $fingerprintdata['fingerprint'];
            // Check if this fingerprint already exists for the current user
            $existingDevice = UserDevice::where('user_id', auth()->id())
            ->where('device_fingerprint', $fingerprint)
            ->whereNull('deleted_at')
            ->first();

            if ($existingDevice) {
                if ($existingDevice->device_approved) {
                    $reply  =   1;

                    $lastVisited = $request->input('last_visited'); // fallback to root
                    if ($lastVisited) {
                        $reply  =   3;
                    }
                    session()->put('lastVisited', $lastVisited);
                    $controller = app(\App\Http\Controllers\NotificationController::class);
                    $response = $controller->getUserNotifications(); // this returns a JsonResponse
                    
                    $notifications = $response->getData(); // this gives you the decoded data object
                    
                    // dd($notifications);
                    // $notifications = Notification::where('user_id', auth()->id())
                    //     ->latest()
                    //     ->take(20) // Limit the number of notifications
                    //     ->get();
                    session()->put('new_notifications', $notifications);
                    $unreadCount = Notification::where('user_id', auth()->id())
                        ->whereNull('read_at') // Only count unread notifications
                        ->count();
                    session()->put('notifications_read', $unreadCount);

                } else {
                    $reply  =   4;
                }
            } else {
                UserDevice::create([
                    'user_id' => auth()->id(),
                    'device_fingerprint' => $fingerprint,
                    'device_name' =>  $this->generateDeviceName($fingerprintdata['platform_data']),
                    'device_type' => $fingerprintdata['platform_data']['device_type'],
                    'platform' => $fingerprintdata['platform_data']['platform'],
                    'platform_version' => $fingerprintdata['platform_data']['platform_version'],
                    'simplified_platform' => $fingerprintdata['platform_data']['simplified_platform'],
                    'browser' => $fingerprintdata['platform_data']['browser'],
                    'browser_version' => $fingerprintdata['platform_data']['browser_version'],
                    'is_mobile' => $fingerprintdata['platform_data']['is_mobile'],
                    'is_tablet' => $fingerprintdata['platform_data']['is_tablet'],
                    'is_desktop' => $fingerprintdata['platform_data']['is_desktop'],

                    'device_approved' => false,
                ]);
                $reply  =   4;
                $msg    = 'This device is not approved.';

            }
            session(['fingerprint' => $fingerprint]);

          

        } else {
            $msg    =   "Invalid login credentials.";
        }
        $response   =   [
            "reply" =>  $reply,
            "msg"   =>  $msg,
            'lastview' => $lastVisited,
            "redirect" => session()->pull('lastVisited', null)

        ];

        return $response;
        // Return error if login credentials are invalid
        // return redirect()->back()->withErrors(['email' => 'Invalid login credentials.']);
    }
    protected function generateDeviceName($platformData)
    {
        $browser = $platformData['browser'];
        $platform = $platformData['simplified_platform'];
        $type = $platformData['device_type'];
        
        return ucfirst($platform) . ' ' . ucfirst($type) . ' on ' . $browser;
    }

    public function verify(Request $request)
    {
        $request->validate([
            'two_factor_code' => ['required', 'integer', 'digits:6'], // Use 'digits:6' to enforce a 6-digit numeric code
            'valid_code_confirmation' => ['required', 'accepted'], // Correct rule for a checkbox
        ]);
        $userId = $request->session()->get('two_factor_user_id');
        $user = \App\Models\User::find($userId);
        $currentOs = php_uname('s'); // Get current OS info
        $userLogs = UserDevicesDetails::where('user_id', $userId)->where('os', $currentOs)->where('expire_at', '>', now())->orderBy('id', 'DESC')->first();
        if (!$user) {
            return back()->withErrors(['two_factor_code' => 'User session not found.']);
        }

        $expiresAt = \Carbon\Carbon::parse($userLogs->expire_at);
        if ($userLogs->two_factor_code === $request->two_factor_code && $expiresAt->isFuture()) {
            Auth::login($user);
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['two_factor_code' => 'The verification code is invalid or expired.']);
    }
}
