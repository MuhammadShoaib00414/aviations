<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class DetectVPN
{
    public function handle(Request $request, Closure $next)
    {
        $ip = $request->ip();
        \Log::info('Current IP: ' . $request->ip());
        // Cache the result for 24 hours to avoid excessive API calls
        $isVpn = Cache::remember('vpn_check_' . $ip, 60 * 24, function () use ($ip) {
            $response = Http::get("https://www.ipqualityscore.com/api/json/ip/5tDA59h7ECl58YaJ6rfKf25d7w4xyLIO/" . $ip, [
                'strictness' => 1,
                'allow_public_access_points' => 'true'
            ]);
            
            $result = $response->json();
            return $result['proxy'] || $result['vpn'] || $result['tor'];
        });

        if ($isVpn) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'VPN/Proxy usage is not allowed'
                ], 403);
            }
            
            return redirect()->route('login')
                ->with('error', 'VPN/Proxy usage is not allowed. Please disable it and try again.');
        }

        return $next($request);
    }
}