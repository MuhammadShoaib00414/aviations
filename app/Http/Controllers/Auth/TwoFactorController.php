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

        $user = \App\Models\User::where('email', $request->email)->first();


        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            $reply  =   1;
            $fingerprint = app(DeviceFingerprintService::class)->createFingerprint($request);

            // Check if this fingerprint already exists for the current user
            $existingDevice = UserDevice::where('user_id', auth()->id())
                ->where('device_fingerprint', $fingerprint)
                ->first();

            if ($existingDevice) {
                // 👇 Matched - the user is using a known device
                // You can also check approval status if needed
                if ($existingDevice->device_approved) {
                    $reply  =   1;
                } else {
                    // Handle unapproved device (maybe show a warning or send request for approval)
                }
            } else {
                // 👇 No match - it's a new device, create it or prompt for approval
                UserDevice::create([
                    'user_id' => auth()->id(),
                    'device_fingerprint' => $fingerprint,
                    'device_name' => $request->userAgent(), // or custom logic
                    'device_approved' => false,
                ]);
            }
            session(['fingerprint' => $fingerprint]);

            // try {
            //     $userAgent = $request->header('User-Agent');
            //     $currentOs = php_uname('s');
            //     $ip = $request->ip();

            //     $location   =   [];
            //     if($ip == '127.0.0.1') {
            //         $location   =   Location::get("205.164.156.89");
            //     } else {
            //         $location   =   Location::get($ip);
            //     }
            //     $deviceToken = Cookie::get('device_token');

            //     if (!$deviceToken) {
            //         // Generate a new device token and store it in the cookie
            //         $deviceToken = Str::uuid();
            //         Cookie::queue('device_token', $deviceToken, 60 * 24 * 60); // Valid for 60 days
            //     }

            //     //macaddress is Cookie field
            //     $existingLog = UserDevicesDetails::where('user_id', $user->id)
            //         ->where('macaddress', $deviceToken)
            //         ->where('ip_address', $ip)
            //         ->where('expire_at', '>', now())
            //         ->orderBy('id','DESC')
            //         ->first();

            //     if ($existingLog) {
            //         Auth::login($user);
            //         $reply  =   1; // For redirect dashboard
            //     } else {
            //         $twoFactorCode = random_int(100000, 999999);
            //         $data   =   [
            //             'user_id' => $user->id,
            //             'two_factor_code' => $twoFactorCode,
            //             'ip_address' => $ip,
            //             'type' => 'web', // or determine the type based on your app logic
            //             'browser' => $userAgent,
            //             'macaddress' => $deviceToken,
            //             'os' => $currentOs, //Remaining
            //             'expire_at' => now()->addMonths(2), // Set the expiration time

            //         ];

            //         if (!empty($location)) {
            //             $data['ip']         =   $location->ip;
            //             $data['city']       =   $location->cityName??null;
            //             $data['region']     =   $location->regionName??null;
            //             $data['country_name']    =   $location->countryName??null;
            //             $data['country']    =   $location->currencyCode??null;
            //             $data['country_currency_code'] = $location->currencyCode ?? null;
            //             $data['country_currency_symbol'] = $location->currencyCode ?? null;
            //             $data['continent_name'] = $location->timezone ?? null;
            //             $data['timezone'] = $location->timezone ?? null;
            //             $data['postal']     =   $location->zipCode;
            //             $data['latitude']   =   $location->latitude??null;
            //             $data['longitude']   =   $location->longitude??null;
            //             // 'country_flag' => $details->country_flag['unicode'] ?? null,
            //             // 'country_flag_emoji' => $details->country_flag['emoji'] ?? null,
            //             // 'continent_code' => $details->continent['code'] ?? null,
            //             // 'org' => $details->org,
            //             // 'is_eu' => $details->is_eu,
            //         }
            //         UserDevicesDetails::create($data);

            //         // Send the 2FA code to the user's email
            //         Mail::to($user->email)->send(new \App\Mail\TwoFactorCodeMail($twoFactorCode, $user));

            //         // Store user ID in the session for 2FA verification
            //         $request->session()->put('two_factor_user_id', $user->id);

            //         $reply  =   2; //redirect to 2fa page

            //         // return redirect()->route('2fa.verify');
            //     }

            // } catch (RequestException $e) {
            //     $msg    =   $e->getMessage();
            //     \Log::info('Two factor: '.$e->getMessage());
            // }
            $lastVisited = $request->input('last_visited'); // fallback to root
            if ($lastVisited) {
                $reply  =   3;
            }
            session()->put('lastVisited', $lastVisited);

            $notifications = Notification::where('user_id', auth()->id())
                ->latest()
                ->take(20) // Limit the number of notifications
                ->get();
            session()->put('new_notifications', $notifications);
            $unreadCount = Notification::where('user_id', auth()->id())
                ->whereNull('read_at') // Only count unread notifications
                ->count();
            session()->put('notifications_read', $unreadCount);
        } else {
            $msg    =   "Invalid login credentials.";
        }

        $response   =   [
            "reply" =>  $reply,
            "msg"   =>  $msg,
            'lastview' => $lastVisited,
            "redirect" => session()->pull('lastVisited', '/choose-panel')

        ];

        return $response;
        // Return error if login credentials are invalid
        // return redirect()->back()->withErrors(['email' => 'Invalid login credentials.']);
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
