<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Stevebauman\Location\Facades\Location;
class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        addJavascriptFile('assets/js/custom/authentication/sign-in/general.js');
        return view('pages.auth.login');
    }

    public function store(LoginRequest $request)
    {
//        dd($request->all());
        $userIp = $request->ip();
//          $userIp = '39.63.242.174';

        // Check if IP is blocked
        $isBlocked = DB::table('blocked_ips')->where('ip_address', $userIp)
                      ->where('blocked_until', '>', Carbon::now())
                      ->exists();

        if ($isBlocked) {
            return redirect()->back()
                ->withErrors(['message' => 'Your IP address is blocked. Please try again later.']);
        }

        // Check for VPN only during login attempt
        try {
            $isVpn = $this->checkVpnUsage($userIp);

            if ($isVpn) {
                return redirect()->back()
                    ->withErrors(['message' => 'VPN usage is not allowed. Please disable VPN and try again.']);
            }

            // Proceed with normal authentication
            $request->authenticate();
            $request->session()->regenerate();
//
//            // Log successful login
//            $this->logLoginAttempt($request->user(), $userIp, true);

            // Update last login details
            $request->user()->update([
                'last_login_at' => Carbon::now()->toDateTimeString(),
                'last_login_ip' => $userIp
            ]);

            return redirect()->intended(RouteServiceProvider::HOME);

        } catch (\Exception $e) {
            // Log failed login attempt
            $this->logLoginAttempt(null, $userIp, false);

            return redirect()->back()
                ->withErrors(['email' => 'These credentials do not match our records.']);
        }
    }

    private function checkVpnUsage($ip)
    {
        // Debug line to see the IP
        \Log::info('Checking IP: ' . $ip);

        // Check if cached result exists
        $cachedResult = Cache::get('vpn_check_' . $ip);
        \Log::info('Cached Result: ', ['result' => $cachedResult]);

        return Cache::remember('vpn_check_' . $ip, 60, function () use ($ip) {
            try {
                // Debug API call
                \Log::info('Making API call for IP: ' . $ip);

                $response = Http::get("https://www.ipqualityscore.com/api/json/ip/5tDA59h7ECl58YaJ6rfKf25d7w4xyLIO/" . $ip, [
                    'strictness' => 1,
                    'allow_public_access_points' => 'true'
                ]);

                $result = $response->json();
                \Log::info('API Response: ', $result);

                return false; // Temporarily return false to allow all access

            } catch (\Exception $e) {
                \Log::error('VPN check failed: ' . $e->getMessage());
                return false;
            }
        });
    }

//    private function logLoginAttempt($user, $ip, $success)
//    {
//        $location = Location::get($ip);
//        dd($location);
//        DB::table('user_logs')->insert([
//            'user_id' => $user ? $user->id : null,
//            'event' => $success ? 'login_success' : 'login_failed',
//            'ip_address' => $ip,
//            'created_at' => Carbon::now(),
//        ]);
//    }

    // public function destroy(Request $request)
    // {
    //     Auth::guard('web')->logout();
    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();

    //     return redirect('/');
    // }
    public function destroy(Request $request)
    {
        $user = Auth::user();
        $ip = request()->ip();

        // For testing, use a fixed IP
//         $ip = '72.229.28.185';
        $location = Location::get($ip);

        try {
            // Log logout event with debug info
            DB::table('user_logs')->insert([
                'user_id' => $user->id,
                'event' => 'logout',  // Make sure this is exactly 'logout'
                'ip_address' => $ip,
                'latitude' => $location ? $location->latitude : null,
                'longitude' => $location ? $location->longitude : null,
                'city' => $location ? $location->cityName : null,
                'country' => $location ? $location->countryName : null,
                'created_at' => now()
            ]);

            \Log::info('Logout logged for user: ' . $user->id);
        } catch (\Exception $e) {
            \Log::error('Error logging logout: ' . $e->getMessage());
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        session()->forget('lastVisited');

//        return redirect('/');
    }

    public function autoLogout()
    {

        $user = Auth::user();
        $ip = request()->ip();

        // For testing, use a fixed IP
//        $ip = '39.63.242.174';
        $location = Location::get($ip);

        DB::table('user_logs')->insert([
            'user_id' => $user->id,
            'event' => 'logout',  // Make sure this is exactly 'logout'
            'ip_address' => $ip,
            'latitude' => $location ? $location->latitude : null,
            'longitude' => $location ? $location->longitude : null,
            'city' => $location ? $location->cityName : null,
            'country' => $location ? $location->countryName : null,
            'created_at' => now()
        ]);

        Auth::logout();
    }
}
