<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin\Airport;
use Flasher\Laravel\Facade\Flasher;
use Yajra\DataTables\Facades\DataTables;

class StaffLocationController extends Controller
{
    public function index(Request $request)
    {

        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        if ($request->ajax()) {
            $instance = Airport::query()
                ->where('staff_locations', 'Active')
                ->where('status', 'Active');



            return DataTables::of($instance)
                ->addIndexColumn()
                ->editColumn('iata_code', function ($row) {
                    return $row->iata_code ?: '--';
                })
                ->editColumn('icao_code', function ($row) {
                    return $row->icao_code ?: '--';
                })
                ->editColumn('city', function ($row) {
                    return $row->city ?: '--';
                })
                ->addColumn('country', function ($row) {
                    return $row?->country?->name ?: '--';
                })
                ->editColumn('timezone', function ($row) {
                    $timezone = "--";
                    if ($row->timezone) {
                        $timezone = "UTC " . decimalToTime($row->timezone);
                    }
                    return $timezone;
                })

                ->addColumn('handling_airports', function ($row) {
                    if ($row->handling_airport == 1) {
                        return '<div class="text-center">
                                <i class="fa-solid fa-check" style="color: #28a745 !important;">
                                    <span class="d-none">✓</span>
                                </i>
                            </div>';
                    } else {
                        return '<div class="text-center">
                        <i class="fa-solid fa-xmark" style="color: #ff0000 !important;">
                            <span class="d-none">x</span>
                        </i>
                    </div>';
                    }
                })
                ->addColumn('email_fordwarding', function ($row) {
                    if ($row->stop_emails == 1) {
                        return '<div class="text-center">
                                    <i class="fa-solid fa-xmark" style="color: #ff0000 !important;">
                                        <span class="d-none">x</span>
                                    </i>
                                </div>';
                    } else {
                        return '<div class="text-center">
                                    <i class="fa-solid fa-check" style="color: #28a745 !important;">
                                        <span class="d-none">✓</span>
                                    </i>
                                </div>';
                    }
                })
                ->addColumn('actions', function ($row) {
                    if ($row->status == "Active") {
                        return '<div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="btn btn-danger btn-disable btn-sm p-2" 
                                        data-url="' . route('admin.airport.update_stafflocation', ['staff_locations' => 'Inactive', 'airport' => $row->id]) . '">
                                        Remove
                                    </button>
                                </div>';
                    }
                })
                ->filterColumn('country', function ($query, $keyword) {
                    $query->whereHas("country", function ($q) use ($keyword) {
                        $q->where("name", $keyword);
                    });
                })
                ->rawColumns(['handling_airports', 'email_fordwarding', 'actions'])
                ->make();
        }




        return view('pages.apps.airport.index');
    }
    public function store(Request $request)
{
    $request->validate([
        'airport_id' => 'required|exists:airports,id',
    ]);

    $airport = Airport::findOrFail($request->airport_id);
    $airport->staff_locations = 'Active'; 
    $airport->save();

    Flasher::addSuccess("Staff location added successfully!");

    return response()->json([
        'status' => true,
        'flasher' => Flasher::render(), // Optional
    ]);
}

    public function update_airport_stafflocation($staff_locations, Airport $airport)
    {
        $airport->staff_locations = $staff_locations;
        $airport->save();

        Flasher::addSuccess("Staff location remove successfully!");

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
        ]);
    }
}
