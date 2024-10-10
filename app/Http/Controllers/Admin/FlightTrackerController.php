<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FlightTrackerController extends Controller
{
    public function index(Request $request)
    {
        return view('pages.apps.flight-tracker.index');
    }
}
