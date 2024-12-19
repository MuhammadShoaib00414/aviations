<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\BlockedIP;
class BlockIPMiddleware
{
    public function handle($request, Closure $next)
    {
        // Get the current user's IP address
        $ipAddress = $request->ip();
        // dd($ipAddress);

        // Check if the IP exists in the blocked_ips table
        if (BlockedIP::where('ip_address', $ipAddress)->exists()) {
            // Abort the request with a 403 Forbidden response
            abort(403, 'Access Denied. Your IP has been blocked.');
        }

        // Allow request to proceed
        return $next($request);
    }
}