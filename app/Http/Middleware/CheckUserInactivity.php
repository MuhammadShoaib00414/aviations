<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CheckUserInactivity
{
    public function handle($request, Closure $next)
    {
        // Only check for authenticated users
        if (Auth::check()) {
            $user = Auth::user();
            
            // Get last activity from session
            $lastActivity = session('last_activity');
            
            if ($lastActivity) {
                $lastActivityTime = Carbon::parse($lastActivity);
                
                // Check if user was inactive for 30 minutes
                if (Carbon::now()->diffInMinutes($lastActivityTime) >= 30) {
                    Auth::logout();
                    session()->flush();
                    return redirect()
                        ->route('login')
                        ->with('error', 'You have been logged out due to 30 minutes of inactivity.');
                }
            }
            
            // Update last activity time
            session(['last_activity' => Carbon::now()]);
        }
        
        return $next($request);
    }
}