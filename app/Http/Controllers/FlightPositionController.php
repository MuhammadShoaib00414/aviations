<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FlightPositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $currentDate = Carbon::now();
        $today = $currentDate->format('l, d F Y');
       
        $flight_positions = DB::table('flight_positions')->get();
        $thirtyMinutesAgo = now()->subMinutes(30);

        $loginLocations = DB::table('user_logs as l1')
            ->join('users', 'l1.user_id', '=', 'users.id')
            ->select(
                'l1.latitude',
                'l1.longitude',
                'l1.created_at',
                'l1.event',
                'users.name as user_name',
                DB::raw('(
                    SELECT event 
                    FROM user_logs as l2 
                    WHERE l2.user_id = l1.user_id 
                    ORDER BY l2.created_at DESC 
                    LIMIT 1
                ) as last_event')
            )
            ->whereNotNull('l1.latitude')
            ->whereNotNull('l1.longitude')
            ->where(function ($query) use ($thirtyMinutesAgo) {
                $query->where('l1.event', '=', 'login')
                    ->orWhere(function ($q) use ($thirtyMinutesAgo) {
                        $q->where('l1.event', '=', 'logout')
                            ->where('l1.created_at', '>=', $thirtyMinutesAgo);
                    });
            })
            ->get();
        // dd($loginLocations);

        return view('pages.apps.airport-map-view.index', compact('loginLocations', 'today', 'lat', 'lng'));


    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}