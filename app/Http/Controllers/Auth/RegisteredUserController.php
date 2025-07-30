<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use App\Providers\RouteServiceProvider;
use App\Services\DeviceFingerprintService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        addJavascriptFile('assets/js/custom/authentication/sign-up/general.js');

        return view('pages.auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'last_login_at' => \Illuminate\Support\Carbon::now()->toDateTimeString(),
            'last_login_ip' => $request->getClientIp()
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }

    public function register(Request $request)
{
    // ... normal registration

    $fingerprint = app(DeviceFingerprintService::class)->createFingerprint($request);
    dd($fingerprint);
    // $user->update([
    //     'device_fingerprint' => $fingerprint,
    //     'device_approved' => false, // Wait for admin approval
    //     'device_name' => $request->input('device_name', 'Unknown Device')
    // ]);

    // Notify admin to approve device
}

  public function forgetPassword()
  {
      return view('pages.auth.forgot-password');
  }


    public function sendOtp(Request $request)
    {
        $validator = \Validator::make(
            $request->all(),
            [
                'email' => 'required|email|exists:users,email',
            ]
        );
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }

        $otp = rand(100000, 999999);
        $now = Carbon::now();
//
        DB::table('password_otps')->updateOrInsert(
            ['email' => $request->email],
            [
                'otp' => $otp,
                'expires_at' => $now->copy()->addMinutes(10),
                'last_sent_at' => $now,
                'created_at' => $now,
                'updated_at' => $now
            ]
        );


        $name = optional(User::where('email', $request->email)->first())->name ?? 'User';
        Mail::send('email.password_otp', ['name' => $name, 'otp' => $otp], function ($message) use ($request) {
            $message->to($request->email)->subject('Your Password Reset OTP');
        });

        session(['email_for_reset' => $request->email]);

        return redirect()->route('otp.verify')->with('success', 'OTP sent successfully Check Your Email!');
    }

    public function showOtpForm()
    {

        return view('pages.auth.otp-verify');
    }

    public function verifyOtp(Request $request)
    {
        $validator = \Validator::make(
            $request->all(),
            [
                'otp' => 'required|digits:6',
            ]
        );
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }

        $email = session('email_for_reset');

//        $record = DB::table('password_otps')
//            ->where('email', $request->email)
//            ->where('otp', $request->otp)
//            ->first();
        $record = DB::table('password_otps')->where('email', $email)->first();
        if (!$record || $record->otp !== $request->otp || Carbon::parse($record->expires_at)->isPast()) {
            return back()->with('error', 'Invalid or expired OTP');
        }

//        if (!$record || Carbon::parse($record->expires_at)->isPast()) {
//            return back()->withErrors(['otp' => 'Invalid or expired OTP']);
//        }

        session(['otp_verified' => true]);

        return redirect()->route('reset.password.form');
    }


    public function resendOtp(Request $request) {
        $email = session('email_for_reset');
        $record = DB::table('password_otps')->where('email', $email)->first();
        $now = Carbon::now();

        if ($record && Carbon::parse($record->last_sent_at)->diffInSeconds($now) < 60) {
            return back()->with('error', 'Please wait before requesting again.');
        }

        return $this->sendOtp(new Request(['email' => $email]))->with('success', 'OTP resent successfully Check Your Email!');
    }

    public function showResetPassword() {
        if (!session('otp_verified')) return redirect()->route('forget-password');

        return view('pages.auth.forgot-reset-password');
    }

    public function submitResetPasswordForm(Request $request) {


        $validator = \Validator::make(
            $request->all(),
            [
                'password' => 'required|confirmed'
            ]
        );
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }

        $email = session('email_for_reset');
        $user = User::where('email', $email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        session()->forget(['otp_verified', 'email_for_reset']);
        return redirect('/login')->with('success', 'Password reset successfully!');
    }


}
