<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\UserLogs;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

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
        $user = \App\Models\User::where('email', $request->email)->first();
        
     
        // Validate the incoming request
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Retrieve the user based on the email
        $user = \App\Models\User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            // Generate 6-digit code
            $twoFactorCode = random_int(100000, 999999);

            // Save the code in the database and set expiration to 2 months from now
            $user->update([
                'two_factor_code' => $twoFactorCode,
                'two_factor_expires_at' => now()->addMonths(2),
            ]);


            UserLogs::create([
                'user_id' => Auth::id(),
                'ip_address' => $request->ip(),
                'type' => 'web', // or determine the type based on your app logic
                'browser' => $request->header('User-Agent'), // Get browser info from User-Agent header
                'os' => php_uname('s'), // Get OS info
                'country' => 'Country', // You may want to use a service to determine this
                'expire_at' => now()->addMonths(2), // Set the expiration time
            ]);
    

            // Send the code via email
            
            Mail::to($user->email)->send(new \App\Mail\TwoFactorCodeMail($twoFactorCode, $user));

            // Store user ID in session to allow login after 2FA verification
            $request->session()->put('two_factor_user_id', $user->id);

            // Redirect to the 2FA verification screen
            return redirect()->route('2fa.verify');
        }

        return redirect()->back()->withErrors(['email' => 'Invalid login credentials.']);
    }
    public function verify(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'two_factor_code' => ['required', 'integer', 'digits:6'], // Use 'digits:6' to enforce a 6-digit numeric code
            'valid_code_confirmation' => ['required', 'accepted'], // Correct rule for a checkbox
        ]);

        // Retrieve the user ID from the session
        $userId = $request->session()->get('two_factor_user_id');
        $user = \App\Models\User::find($userId);

        if (!$user) {
            return back()->withErrors(['two_factor_code' => 'User session not found.']);
        }

        // Check if the code is correct and not expired
        $expiresAt = \Carbon\Carbon::parse($user->two_factor_expires_at);

        if ($user->two_factor_code === $request->two_factor_code && $expiresAt->isFuture()) {
            // Clear the 2FA code after successful verification
           
            // Log the user in
            Auth::login($user);

            return redirect()->route('dashboard');
        }

        return back()->withErrors(['two_factor_code' => 'The verification code is invalid or expired.']);
    }

}


