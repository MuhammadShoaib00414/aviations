<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Stevebauman\Location\Facades\Location;
use Illuminate\Http\Request;
class LogSuccessfulLogin
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
//    public function handle(Login $event)
//    {
//        // Use a real IP for testing
//        // $ip = '8.8.8.8'; // Google's DNS IP for testing
//        $ip = request()->ip();
//        // $ip = '72.229.28.185';
//        $location = Location::get($ip);
//        // dd($location);
//        if ($location) {
//            DB::table('user_logs')->insert([
//                'user_id' => auth()->id(),
//                'event' => 'login',
//                'ip_address' => $ip,
//                'latitude' => $location->latitude,
//                'longitude' => $location->longitude,
//                'city' => $location->cityName,
//                'country' => $location->countryName,
//                'created_at' => now()
//            ]);
//        }
//    }
//    public function destroy(Request $request)
//    {
//        $user = Auth::user();
//        $ip = request()->ip();
//        // $ip = '8.8.8.8';
//        $location = Location::get($ip);
//
//        // Log logout event
//        DB::table('user_logs')->insert([
//            'user_id' => $user->id,
//            'event' => 'logout',
//            'ip_address' => $ip,
//            'latitude' => $location ? $location->latitude : null,
//            'longitude' => $location ? $location->longitude : null,
//            'created_at' => now()
//        ]);
//
//        Auth::guard('web')->logout();
//        $request->session()->invalidate();
//        $request->session()->regenerateToken();
//
//        return redirect('/');
//    }
}
