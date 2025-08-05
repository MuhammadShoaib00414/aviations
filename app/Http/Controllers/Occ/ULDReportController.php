<?php

namespace App\Http\Controllers\Occ;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Module;
use Illuminate\Http\Request;

class ULDReportController extends Controller
{
    public function index(Request $request)
    {

        // Save User Page Activity

        $module = Module::where('name', 'ULD Reports')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $airports = Airport::where('handling_airport', 1)->orderBy('name', "ASC")->get();
        $airlines = Airline::select('id', 'name', 'icao', 'iata')->orderBy('name', "ASC")->get();
        return view('pages.apps.occ.uld-report', compact('airports', 'airlines'));
    }
}
