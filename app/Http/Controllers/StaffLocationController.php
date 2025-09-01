<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin\Airport;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class StaffLocationController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index(Request $request)
    {

        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        if ($request->ajax()) {
            // Save User Page Visit Activity

            $module = Module::where('name', 'Staff Location')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'admin/airports/staff-location',
            ]);

            $instance = Airport::query()
                ->whereIn('id', $AuthEmployeeAirportIds)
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
                               ✔️
                            </div>';
                    } else {
                        return '<div class="text-center">
                 ❌
                    </div>';
                    }
                })
                ->addColumn('email_fordwarding', function ($row) {
                    if ($row->stop_emails == 1) {
                        return '<div class="text-center">
                                ❌
                                </div>';
                    } else {
                        return '<div class="text-center">
                                 ✔️
                                </div>';
                    }
                })
                ->addColumn('actions', function ($row) {
                    $canDelete = auth()->user()->can('Staff Location Delete');

                    if ($canDelete) {
                        if ($row->status == "Active") {
                            return '<div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="StaffLocationRemoveBtn removeBtn rounded"
                                        data-url="' . route('admin.airport.update_stafflocation', ['staff_locations' => 'Inactive', 'airport' => $row->id]) . '">
                                        Remove
                                    </button>
                                </div>';
                        }
                    }

                    return '';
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


        $createdValue = [
            ['key' => 'Airport', 'value' => isset($airport->name) && $airport->name != null ? $airport->name : 'N/A'],
            ['key' => 'Message', 'value' =>  'This Airport has been added to Staff Location'],

        ];

        $module = Module::where('name', 'Staff Location')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $createdValue,
                'name' =>  isset($airport->name) && $airport->name != null ? $airport->name : '',
            ]
        );

        Flasher::addSuccess("Staff location added.");

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(), // Optional
        ]);
    }

    public function update_airport_stafflocation($staff_locations, Airport $airport)
    {
        $airport->staff_locations = $staff_locations;
        $airport->save();


        $createdValue = [
            ['key' => 'Airport', 'value' => isset($airport->name) && $airport->name != null ? $airport->name : 'N/A'],
            ['key' => 'Message', 'value' =>  'This Airport has been removed from Staff Location'],

        ];

        $module = Module::where('name', 'Staff Location')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'createdValue' =>  $createdValue,
                'name' =>  isset($airport->name) && $airport->name != null ? $airport->name : '',
            ]
        );

        Flasher::addSuccess("Staff location remove.");

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
        ]);
    }
}
