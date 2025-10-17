<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airport;
use App\Models\Admin\Flight;
use App\Models\Department;
use App\Models\Module;
use App\Models\SubDepartment;
use Illuminate\Http\Request;
use App\Models\PublicHoliday;
use App\Services\EmployeePermissionService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PublicHolidayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        $module = Module::where('name', 'Public Holiday')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $publicHolidays = PublicHoliday::orderBy('name', 'asc')->get()->filter(function ($publicHolidays) use ($AuthEmployeeAirportIds) {
            if (empty($publicHolidays->station_id) || $publicHolidays->station_id == '[]') {
                return true;
            }

            $stationIds = json_decode($publicHolidays->station_id, true) ?? [];

            return count(array_intersect($stationIds, $AuthEmployeeAirportIds)) > 0;
        });
        $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->get();
        return view('pages.apps.public-holiday.publicholiday', compact('publicHolidays', 'airports', 'AuthEmployeeAirportIds'));
    }

    public function create()
    {
        return view('public_holidays.create');
    }

    public function store(Request $request)
    {
        //    dd($request->all());


        // Validate the request data
        $request->validate([
            'name' => 'required|string|max:255',
            'abbr' => 'required|string',
            // 'station_id' => 'required|exists:airports,id',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);
        try {
            // Create a new PublicHoliday instance
            $publicHoliday = new PublicHoliday();
            $publicHoliday->name = $request->name;
            $publicHoliday->abbr = $request->abbr;
            $publicHoliday->station_id = json_encode($request->airline_ids);
            $publicHoliday->date = $request->date;
            $publicHoliday->notes = $request->notes;
            $publicHoliday->user_id = \Auth::id();
            $publicHoliday->created_by = \Auth::id();
            $publicHoliday->created_by_time = now();
            $publicHoliday->save();

            // Save User Activity Here
            $airport = !empty($request->airline_ids) ? Airport::whereIn('id', $request->airline_ids)->pluck('iata_code')->toArray() : [];

            $CreatedValue = [
                ['key' => 'Name', 'value' => $request->name ? ucwords($request->name) : '-'],
                ['key' => 'ABBR', 'value' => $request->abbr ? $request->abbr : ''],
                ['key' => 'Stations', 'value' => !empty($airport) ? implode(', ', $airport) : '-'],
                ['key' => 'Date', 'value' => $request->date ? Carbon::parse($request->date)->format('Y m d') : '-'],
                ['key' => 'Note', 'value' => $request->notes ? $request->notes : '-'],
            ];

            $module = Module::where('name', 'Public Holiday')->first();

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' => $request->name ? ucwords($request->name) : '-',
                ]
            );

            // Redirect back with success message
            return redirect()->back()->with('success', 'Public Holiday added');
        } catch (\Exception $e) {
            // Log the error message
            \Log::error('Error adding Public Holiday: ' . $e->getMessage());

            // Redirect back with error message
            return redirect()->back()->with('error', 'An error occurred while adding the Public Holiday. Please try again.');
        }
    }


    public function edit(PublicHoliday $publicHoliday)
    {
        return view('public_holidays.edit', compact('publicHoliday'));
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        try {
            // Validate the incoming request data
            $request->validate([
                'name' => 'required|string|max:255',
                'abbr' => 'required|string',
                // 'station_id' => 'required|exists:airports,id',
                'date' => 'required|date',
                'notes' => 'nullable|string',
            ]);

            // Find the PublicHoliday record by its ID
            $publicHoliday = PublicHoliday::findOrFail($id);

            // Get previously selected airports from database
            $previousSelectedAirports = $publicHoliday->station_id ? json_decode($publicHoliday->station_id) :[];

            // Get authorized airports for current user
            $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
            $authAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

            // Find unauthorized airports that were previously selected but not in request
            $unauthorizedButPreviouslySelected = array_diff(
                $previousSelectedAirports,
                $request->airline_ids ?? [],
                $authAirportIds
            );

            // Merge them with requested airports
            $finalAirlineIds = array_merge(
                $request->airline_ids ?? [],
                $unauthorizedButPreviouslySelected
            );


            // Save User Activity Here

            $oldairport = $publicHoliday->station_id != null ? Airport::whereIn('id', json_decode($publicHoliday->station_id))->pluck('iata_code')->toArray() : [];

            $oldValues = [
                'Name' =>  $publicHoliday->name ? ucwords($publicHoliday->name) : '',
                'ABBR' =>  $publicHoliday->abbr ? $publicHoliday->abbr : '',
                'Stations' =>  !empty($oldairport) ? implode(', ', $oldairport) : '',
                'Date' =>  $publicHoliday->date ? Carbon::parse($publicHoliday->date)->format('Y m d') : '',
                'Notes' =>  $publicHoliday->notes ? ucwords($publicHoliday->notes) : '',
            ];


            $newairport = !empty($finalAirlineIds) ? Airport::whereIn('id', $finalAirlineIds)->pluck('iata_code')->toArray() : [];

            $newValues = [
                'Name' =>  $request->name ? ucwords($request->name) : '',
                'ABBR' =>  $request->abbr ? $request->abbr : '',
                'Stations' =>  !empty($newairport) ? implode(', ', $newairport) : '',
                'Date' =>  $request->date ? Carbon::parse($request->date)->format('Y m d') : '',
                'Notes' =>  $request->notes ? ucwords($request->notes) : '',
            ];

            $changedValues = [];

            foreach ($newValues as $key => $newValue) {
                if ($oldValues[$key] != $newValue) {
                    $changedValues[] = [
                        'key' => $key,
                        'old_value' => $oldValues[$key],
                        'new_value' => $newValue
                    ];
                }
            }

            if (!empty($changedValues)) {
                $module = Module::where('name', 'Public Holiday')->first();


                $previousValues = [];
                $updatedValues = [];

                foreach ($changedValues as $change) {
                    $previousValues[] = [
                        'key' => $change['key'],
                        'value' => $change['old_value']
                    ];

                    $updatedValues[] = [
                        'key' => $change['key'],
                        'value' => $change['new_value']
                    ];
                }

                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Updated',
                        'createdValue' =>  $previousValues,
                        'updatedValue' =>   $updatedValues,
                        'name' => $request->name ? ucwords($request->name) : ''
                    ]
                );
            }



            // Update the PublicHoliday fields
            $publicHoliday->name = $request->name;
            $publicHoliday->abbr = $request->abbr;
            $publicHoliday->station_id = json_encode($finalAirlineIds);
            $publicHoliday->date = $request->date;
            $publicHoliday->notes = $request->notes;
            $publicHoliday->updated_by = \Auth::id();
            $publicHoliday->updated_by_time = now();
            $publicHoliday->save();

            // Redirect back with a success message
            return redirect()->back()->with('success', 'Public Holiday updated');
        } catch (\Exception $e) {
            // Handle any errors that may occur
            return redirect()->back()->with('error', 'Failed to update Public Holiday.');
        }
    }
    public function destroy($id)
    {
        $publicHoliday = PublicHoliday::find($id);

        if (!$publicHoliday) {
            return redirect()->back()->with('error', 'Public Holiday not found.');
        }
        // Save User Activity Here

        $module = Module::where('name', 'Public Holiday')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' => ucwords($publicHoliday->name)
            ]
        );
        $publicHoliday->delete();
        return redirect()->back()->with('success', 'Public Holiday deleted');
    }
}
