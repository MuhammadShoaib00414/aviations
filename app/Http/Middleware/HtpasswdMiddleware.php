<?php
// In app/Http/Middleware/HtpasswdMiddleware.php
// In app/Http/Middleware/AuthenticateBoth.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class HtpasswdMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated via .htpasswd and Laravel
        if (!session()->has('htpasswd_authenticated') ) {
            return redirect()->route('htpasswd-login');  // If not, redirect to .htpasswd login
        }

        return $next($request);  // Proceed if both authentications are complete
    }
}
