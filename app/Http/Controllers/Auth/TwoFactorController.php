<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\UserDevicesDetails;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use ipinfo\ipinfo\IPinfo;
use GuzzleHttp\Client;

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

    //     public function verify(Request $request)
// {
//     // Validate the incoming request
//     $request->validate([
//         'two_factor_code' => ['required', 'integer', 'digits:6'], // Use 'digits:6' to enforce a 6-digit numeric code
//         'valid_code_confirmation' => ['required', 'accepted'], // Correct rule for a checkbox
//     ]);

    //     $user = Auth::user();

    //     // Check if the code is correct and not expired
//     // Ensure two_factor_expires_at is a Carbon instance
//     $expiresAt = \Carbon\Carbon::parse($user->two_factor_expires_at);

    //     if ($user->two_factor_code === $request->two_factor_code && $expiresAt->isFuture()) {
//         // Clear the 2FA code after successful verification
//         $user->resetTwoFactorCode();
//         return redirect()->route('dashboard');
//     }

    //     return back()->withErrors(['two_factor_code' => 'The verification code is invalid or expired.']);
// }

    //     public function store(Request $request)
//     {
//         // dd($request->all());
//         $credentials = $request->only('email', 'password');

    //         if (Auth::attempt($credentials)) {
//             // Generate 6-digit code
//             $user = Auth::user();
//             $twoFactorCode = random_int(100000, 999999);

    //             // Save the code in the session or database
//             $user->update([
//                 'two_factor_code' => $twoFactorCode,
//                 'two_factor_expires_at' => now()->addMonths(2), // Set expiration to 2 months from now
//             ]);
//             // Send the code via email
//             Mail::to($user->email)->send(new \App\Mail\TwoFactorCodeMail($twoFactorCode));

    //             // Redirect to the 2FA verification screen
//             return redirect()->route('2fa.verify');
//         }

    //         return redirect()->back()->withErrors(['email' => 'Invalid login credentials.']);
//     }
    // public function store(LoginRequest $request): RedirectResponse
    // {

    //     $request->authenticate();

    //     $request->session()->regenerate();

    //     return redirect()->intended(RouteServiceProvider::HOME);
    // }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = \App\Models\User::where('email', $request->email)->first();
        if ($user && Hash::check($request->password, $user->password)) {

            try {
                $currentOs = php_uname('s'); // Get current OS info
                $currentBrowser = $request->header('User-Agent'); // Get browser info from User-Agent
                $access_token = '28e1690b8ee50e'; // Replace this with your actual token
                $client = new Client();
                $response = $client->get('https://api.ipify.org?format=json');
                $publicIpData = json_decode($response->getBody(), true);
                $publicIpAddress = $publicIpData['ip']; // Extract the public IP from the response
                $ipinfoClient = new IPinfo($access_token);
                $details = $ipinfoClient->getDetails($publicIpAddress);


                $macAddress = exec('getmac');

                // Remove the unwanted parts like 'Media disconnected'
                if (preg_match('/([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})/', $macAddress, $matches)) {
                    $macAddress = $matches[0]; // This will contain the MAC address (e.g., 9C-B6-D0-F0-50-24)
                }
            } catch (RequestException $e) {
                Log::info('Two factor: '.$e->getMessage());
                return "failed";
            }

             
           
            // Check if the user has a log entry with matching OS and IP address
            $existingLog = UserDevicesDetails::where('user_id', $user->id)
                ->where('macaddress', $macAddress)
                ->where('ip_address', $request->ip())
                ->where('expire_at', '>', now())
                ->orderBy('id','DESC')
                ->first();
           
            if ($existingLog) {
                // If the OS and IP address match, skip 2FA and log the user in
                Auth::login($user);
                return 'dashboard';
                // return redirect()->route('dashboard'); // Redirect to the dashboard
            } else {
                // If no matching log, generate 2FA code and send email
                $twoFactorCode = random_int(100000, 999999);
                // Log the current login attempt
                UserDevicesDetails::create([
                    'user_id' => $user->id,
                    'two_factor_code' => $twoFactorCode,
                    'ip_address' => $request->ip(),
                    'type' => 'web', // or determine the type based on your app logic
                    'browser' => $currentBrowser,
                    'macaddress' => $macAddress,
                    'os' => $currentOs,
                    'ip' => $details->ip,
                    'city' => $details->city,
                    'region' => $details->region,
                    'country' => $details->country,
                    'country_name' => $details->country_name,
                    'country_flag' => $details->country_flag['unicode'] ?? null,
                    'country_flag_emoji' => $details->country_flag['emoji'] ?? null,
                    'country_currency_code' => $details->country_currency['code'] ?? null,
                    'country_currency_symbol' => $details->country_currency['symbol'] ?? null,
                    'continent_code' => $details->continent['code'] ?? null,
                    'continent_name' => $details->continent['name'] ?? null,
                    'latitude' => $details->latitude,
                    'longitude' => $details->longitude,
                    'org' => $details->org,
                    'postal' => $details->postal,
                    'timezone' => $details->timezone,
                    'is_eu' => $details->is_eu,
                    'expire_at' => now()->addMonths(2), // Set the expiration time
                ]);
    
                // Send the 2FA code to the user's email
                Mail::to($user->email)->send(new \App\Mail\TwoFactorCodeMail($twoFactorCode, $user));
    
                // Store user ID in the session for 2FA verification
                $request->session()->put('two_factor_user_id', $user->id);
    
                return redirect()->route('2fa.verify');
            }
        }
    
        // Return error if login credentials are invalid
        return redirect()->back()->withErrors(['email' => 'Invalid login credentials.']);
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
        $userLogs = UserDevicesDetails::where('user_id',$userId)->where('os',$currentOs)->where('expire_at', '>', now())->orderBy('id','DESC')->first();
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


