<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class FlightWatchPerformanceMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);
        
        $response = $next($request);
        
        $endTime = microtime(true);
        $responseTime = ($endTime - $startTime) * 1000; // Convert to milliseconds
        
        // Only track flight watch related requests
        if (str_contains($request->path(), 'flight-watch')) {
            $this->trackPerformance($request, $response, $responseTime);
        }
        
        return $response;
    }
    
    private function trackPerformance(Request $request, Response $response, float $responseTime): void
    {
        $endpoint = $request->path();
        $method = $request->method();
        $statusCode = $response->getStatusCode();
        
        // Track request count
        $totalRequests = Cache::increment('flight_watch_total_requests');
        
        // Track response time
        $avgResponseTime = Cache::get('flight_watch_avg_response_time', 0);
        $newAvgResponseTime = ($avgResponseTime * ($totalRequests - 1) + $responseTime) / $totalRequests;
        Cache::put('flight_watch_avg_response_time', $newAvgResponseTime, 3600);
        
        // Track cache hits/misses
        if ($response->headers->get('X-Cache-Hit')) {
            Cache::increment('flight_watch_cache_hits');
        } else {
            Cache::increment('flight_watch_cache_misses');
        }
        
        // Track slow requests (> 2 seconds)
        if ($responseTime > 2000) {
            Log::warning('Slow flight watch request detected', [
                'endpoint' => $endpoint,
                'method' => $method,
                'response_time' => $responseTime,
                'status_code' => $statusCode,
                'user_agent' => $request->userAgent(),
                'ip' => $request->ip()
            ]);
        }
        
        // Track endpoint usage
        $endpointStats = Cache::get('flight_watch_endpoint_stats', []);
        if (!isset($endpointStats[$endpoint])) {
            $endpointStats[$endpoint] = [
                'count' => 0,
                'avg_response_time' => 0,
                'last_accessed' => null
            ];
        }
        
        $endpointStats[$endpoint]['count']++;
        $endpointStats[$endpoint]['avg_response_time'] = 
            ($endpointStats[$endpoint]['avg_response_time'] * ($endpointStats[$endpoint]['count'] - 1) + $responseTime) / 
            $endpointStats[$endpoint]['count'];
        $endpointStats[$endpoint]['last_accessed'] = now()->toISOString();
        
        Cache::put('flight_watch_endpoint_stats', $endpointStats, 3600);
        
        // Add performance headers to response
        $response->headers->set('X-Response-Time', round($responseTime, 2) . 'ms');
        $response->headers->set('X-Cache-Hit', $response->headers->get('X-Cache-Hit', 'false'));
        $response->headers->set('X-Total-Requests', $totalRequests);
    }
}

