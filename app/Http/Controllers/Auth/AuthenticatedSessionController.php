<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        addJavascriptFile('assets/js/custom/authentication/sign-in/general.js');
        return view('pages.auth.login');
    }

    public function store(LoginRequest $request)
    {
        
        // Check if the incoming IP address is blocked
        $userIp = $request->ip();
        $isBlocked = DB::table('blocked_ips')->where('ip_address', $userIp)->exists();

        if ($isBlocked) {
            return redirect()->back()->withErrors(['message' => 'Your IP address is blocked and you cannot log in from this location.']);
        }

        // Proceed with normal authentication
        $request->authenticate();
        $request->session()->regenerate();

        // Log the login event
        DB::table('user_logs')->insert([
            'user_id' => $request->user()->id,
            'event' => 'login',
            'ip_address' => $userIp,
            'created_at' => Carbon::now(),
        ]);

        // Update last login details
        $request->user()->update([
            'last_login_at' => Carbon::now()->toDateTimeString(),
            'last_login_ip' => $userIp
        ]);

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    public function destroy(Request $request)
    {
        // Log the logout event
        DB::table('user_logs')->insert([
            'user_id' => $request->user()->id,
            'event' => 'logout',
            'ip_address' => $request->ip(),
            'created_at' => Carbon::now(),
        ]);

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}


