<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin\Flight;
use App\Models\Admin\Airport;
use App\Models\Admin\FlightSequences;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\JsonResponse;

class OptimizedFlightWatchController extends Controller
{
    /**
     * Optimized method for fetching flight data with better performance
     */
    public function getOptimizedFlights(Request $request): JsonResponse
    {
        // Cache key based on request parameters
        $cacheKey = $this->generateCacheKey($request);
        
        return Cache::remember($cacheKey, 300, function () use ($request) {
            return $this->fetchOptimizedFlightData($request);
        });
    }

    private function generateCacheKey(Request $request): string
    {
        $params = [
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'airline' => $request->get('airline'),
            'airport' => $request->get('airport')
        ];
        
        return 'optimized_flights_' . md5(serialize($params));
    }

    private function fetchOptimizedFlightData(Request $request): JsonResponse
    {
        $startDate = Carbon::parse($request->get('start_date'));
        $endDate = Carbon::parse($request->get('end_date'));
        $airlineId = $request->get('airline');
        $airportId = $request->get('airport');

        // Get handling airports from cache
        $hAirports = Cache::remember('h_airports', 3600, function() {
            return Airport::where('handling_airport', 1)->pluck('id')->toArray();
        });

        // Optimized query with minimal data selection
        $query = FlightSequences::select([
                'id',
                'flight_id',
                'airline_id',
                'departure_airport_id',
                'arrival_airport_id',
                'scheduled_departure_time',
                'scheduled_arrival_time',
                'flight_info'
            ])
            ->with([
                'flight:id,status,std,etd,atd,sta,eta,ata,gate,gate_dep',
                'airline:id,name,picture',
                'departureAirport:id,iata_code',
                'arrivalAirport:id,iata_code'
            ])
            ->whereHas('flight', function($query) {
                $query->where('status', '!=', 'Removed');
            })
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('scheduled_arrival_time', [$startDate, $endDate])
                      ->orWhereBetween('scheduled_departure_time', [$startDate, $endDate]);
            });

        // Apply filters
        if ($airportId) {
            $query->where(function ($subQuery) use ($airportId) {
                $subQuery->whereIn('departure_airport_id', $airportId)
                         ->orWhereIn('arrival_airport_id', $airportId);
            });
        }

        if ($airlineId) {
            $query->where('airline_id', $airlineId);
        }

        // Only include flights related to handling airports
        $query->where(function ($subQuery) use ($hAirports) {
            $subQuery->whereIn('departure_airport_id', $hAirports)
                     ->orWhereIn('arrival_airport_id', $hAirports);
        });

        $flights = $query->orderBy('scheduled_departure_time')->get();

        // Process data efficiently
        $locations = $this->processLocations($flights);
        $events = $this->processEvents($flights);

        return response()->json([
            'locations' => $locations,
            'events' => $events,
            'success' => true
        ]);
    }

    private function processLocations($flights): array
    {
        $airlines = $flights->pluck('airline')->unique('id')->filter();
        
        return $airlines->map(function($airline) {
            return [
                'id' => $airline->id,
                'name' => $airline->name
            ];
        })->values()->toArray();
    }

    private function processEvents($flights): array
    {
        return $flights->map(function($schedule) {
            $departureTime = Carbon::parse($schedule->scheduled_departure_time);
            $arrivalTime = Carbon::parse($schedule->scheduled_arrival_time);
            
            $flightName = $schedule->flight_info;
            $departureAirport = $schedule->departureAirport?->iata_code ?? '';
            $arrivalAirport = $schedule->arrivalAirport?->iata_code ?? '';
            
            // Create event name with route information
            $eventName = "{$departureAirport} - {$flightName} - {$arrivalAirport}";
            
            // Determine event class based on flight status
            $eventClass = $this->getEventClass($schedule->flight);
            
            return [
                'name' => $eventName,
                'location' => $schedule->airline_id,
                'start' => $departureTime->toISOString(),
                'end' => $arrivalTime->toISOString(),
                'class' => $eventClass,
                'disabled' => $schedule->flight?->status === 'Cancelled'
            ];
        })->toArray();
    }

    private function getEventClass($flight): string
    {
        if (!$flight) return '';
        
        switch ($flight->status) {
            case 'Delayed':
                return 'delayed';
            case 'Cancelled':
                return 'cancelled';
            case 'On Time':
                return 'on_time';
            default:
                return '';
        }
    }

    /**
     * Clear cache for flight data
     */
    public function clearCache(): JsonResponse
    {
        Cache::forget('h_airports');
        Cache::flush();
        
        return response()->json([
            'success' => true,
            'message' => 'Cache cleared successfully'
        ]);
    }
}

