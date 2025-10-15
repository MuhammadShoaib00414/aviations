<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use Flasher\Laravel\Facade\Flasher;
use App\Models\EmailNotificationFhr;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class EmailNotificationFhrController extends Controller
{

    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        if ($request->ajax()) {
            $fhrs = EmailNotificationFhr::whereIn('airline_id',$AuthEmployeeAirlineIds)->whereIn('airport_id',$AuthEmployeeAirportIds)->with('airline', 'creator', 'updater')
                ->selectRaw('name, airline_id,
                MAX(disabled) as disabled,
                MAX(notes) as notes,
                MAX(created_by) as created_by,
                MAX(created_by_time) as created_by_time,
                MAX(updated_by) as updated_by,
                MAX(updated_by_time) as updated_by_time,
                MAX(created_at) as created_at,
                MAX(updated_at) as updated_at,
                MAX(atd_minutes) as atd_minutes')  // Add this line
                ->groupBy('name', 'airline_id')
                ->get();

            // Save User Page Visit Activity

            $module = Module::where('name', 'FHR')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'email-notification/FHR',
            ]);

            return DataTables::of($fhrs)
                ->addIndexColumn()
                ->addColumn('airline_logo', function ($row) {
                    if ($row->airline && file_exists(public_path('storage/airline_img/' . $row->airline->picture))) {
                        return $row->airline && isset($row->airline->picture)
                            ? '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->airline_id]) . '">
                            <img src="' . asset('storage/airline_img/' . $row->airline->picture) . '" style="max-width: 80px; max-height: 28px;" data-bs-toggle="tooltip" data-bs-placement="right"
                                        data-bs-custom-class="custom-tooltip" data-bs-title="' . $row->airline->name . '">
                          </a>'
                            : 'N/A';
                    }
                    return '';
                })
                ->addColumn('emails', function ($row)  use ($AuthEmployeeAirportIds){
                    $html = '';
                    // Get all entries for this name and airline
                    $entries = EmailNotificationFhr::whereIn('airport_id',$AuthEmployeeAirportIds)->where('name', $row->name)
                        ->where('airline_id', $row->airline_id)
                        ->get();

                    foreach ($entries as $entry) {
                        if ($entry->airport_id && $entry->emails) {
                            $airport = Airport::find($entry->airport_id);
                            if ($airport) {
                                $emailsArray = json_decode($entry->emails, true);
                                $html .= '<div class="d-flex"><p class="fw-bold w-35px mb-0">' .
                                    $airport->iata_code . '</p> ' . implode('; ', $emailsArray) . '<br></div>';
                            }
                        }
                    }
                    return $html;
                })
                ->addColumn('atd_minutes', function ($row) {
                    return $row->atd_minutes ?? 'N/A';
                })

                ->addColumn('disabled_icon', function ($row) {
                    if ($row->disabled) {
                        return '✔️';
                    } else {
                        return '❌';
                    }
                })
                ->addColumn('created_at_formatted', function ($row) {
                    return $row->created_by_time ? Carbon::parse($row->created_by_time)->format('Y-m-d H:i') : '';
                })
                ->addColumn('updated_at_formatted', function ($row) {
                    return $row->updated_by_time ? Carbon::parse($row->updated_by_time)->format('Y-m-d H:i') : '';
                })
                ->addColumn('actions', function ($row) {
                    $firstId = EmailNotificationFhr::where('name', $row->name)
                        ->where('airline_id', $row->airline_id)
                        ->first()->id;
                    $buttons = '';
                    if (auth()->user()->can('FHR Edit')) {

                        $buttons .= '<button type="button" class="editBtn w-45px rounded-start" data-id="' . $firstId . '">Edit</button>';
                    }
                    if (auth()->user()->can('FHR Delete')) {

                        $buttons .= '<button type="button" class="deleteBtn w-45px rounded-end" data-id="' . $firstId . '">Delete</button>';
                    }
                    return '<div class="btn-group btn-group-sx" role="group">' . $buttons . '</div>';
                })
                ->rawColumns(['airline_logo', 'emails', 'disabled_icon', 'actions'])
                ->make(true);
        }



        $handling_airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->get();
        $edit_handling_airports = Airport::where('handling_airport', 1)->get();
        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->orderBy('name', 'asc')->get();
        return view('pages.apps.emailNotification.fhr', compact('airlines', 'handling_airports','edit_handling_airports','AuthEmployeeAirportIds'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
//            'name' => 'required|string|max:255',
            'name' => 'required|string|max:255|unique:email_notification_fhrs,name',
            'airline_id' => 'required|exists:airline,id',
            'notes' => 'nullable|string',
            'atd_minutes' => 'nullable|integer',
        ]);

        $airline = $request->filled('airline_id') ? Airline::find($request->airline_id) : '';

        $CreatedValue = [
            ['key' => 'Name', 'value' =>  $request->filled('name') ? $request->name : 'N/A'],
            ['key' => 'Airline', 'value' =>  $airline != null ? ($airline->name != null ? ucwords($airline->name) : strtoupper($airline->icao) . ' (' . strtoupper($airline->iata) . ')')  : 'N/A'],
        ];

        if (!is_array($request->airpot_ids)) {
            return response()->json(['success' => false, 'message' => 'Invalid data format']);
        }
        foreach ($request->airpot_ids as $entry) {
            if (!is_array($entry)) continue;

            $airport_id = key($entry);
            $email = current($entry);

            if (!empty($email)) {
                $emailsArray = preg_split('/[,\r\n]+/', $email);

                $emailsArray = array_filter(array_map('trim', $emailsArray));
                // dd($emailsArray);

                EmailNotificationFhr::create([
                    'name' => $request->name,
                    'airline_id' => $request->airline_id,
                    'airport_id' => $airport_id,
                    'emails' => json_encode($emailsArray),
                    'atd_minutes' => $request->atd_minutes,
                    'disabled' => $request->has('disabled'),
                    'notes' => $request->notes,
                    'created_by' => Auth::id(),
                    'created_by_time' => now(),
                ]);
            }
        }

        foreach ($request->airpot_ids as $item) {
            if (!is_array($item)) continue;

            $airport_id = key($item);
            $email = current($item);

            $airport = Airport::find($airport_id);

            $CreatedValue[] = [
                'key' => $airport != null ? $airport->iata_code : '',
                'value' => $email,
            ];
        }

        $CreatedValue[] = ['key' => 'ATA Minutes', 'value' => $request->filled('atd_minutes') ? $request->atd_minutes : 'N/A'];
        $CreatedValue[] = ['key' => 'Notes', 'value' => $request->filled('notes') ? $request->notes : 'N/A'];
        $CreatedValue[] = ['key' => 'Disabled', 'value' => $request->filled('disabled') && $request->disabled == 'on' ? '✅' : '❌'];

        if ($request->has('airpot_ids') && !empty($request->airpot_ids)) {
            $module = Module::where('name', 'FHR')->first();



            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' =>  $request->filled('name') ? $request->name : 'N/A',
                ]
            );
        }

        Flasher::addSuccess('FHR created');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);
        // return response()->json(['success' => true, 'message' => 'FHR created.']);

    }

    public function update(Request $request, $id)
    {
        $originalFhr = EmailNotificationFhr::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|',
            'airline_id' => 'required|exists:airline,id',
            'notes' => 'nullable|string',
            'atd_minutes' => 'nullable|integer',
        ]);

        if (!is_array($request->airpot_ids)) {
            return response()->json(['success' => false, 'message' => 'Invalid data format']);
        }

        // Get the original FHR record

        $originalName = $originalFhr->name;
        $originalAirlineId = $originalFhr->airline_id;

        // Save User Activity Here

        $airline = $originalFhr->airline_id != null ? Airline::find($originalFhr->airline_id) : null;

        $oldValues = [
            'Name' => $originalFhr->name != null ? $originalFhr->name : 'N/A',
            'Airline' => $airline != null ? ($airline->name != null ? ucwords($airline->name) : strtoupper($airline->icao) . ' (' . strtoupper($airline->iata) . ')')  : 'N/A',
        ];

        $oldEmailNotifications = EmailNotificationFhr::where('name', $originalName)
            ->where('airline_id', $originalAirlineId)
            ->get();

        foreach ($oldEmailNotifications as $item) {
            $oldAirport = $item->airport_id != null ? Airport::find($item->airport_id) : null;

            $oldValues[($oldAirport != null) ? $oldAirport->iata_code : 'N/A'] =
                $item->emails ? implode(', ', json_decode($item->emails, true)) : 'N/A';
        }

        $oldValues['ATD Minutes'] = $originalFhr->atd_minutes != null ? $originalFhr->atd_minutes : 'N/A';
        $oldValues['Notes'] = $originalFhr->notes != null ? $originalFhr->notes : 'N/A';
        $oldValues['Disabled'] = $originalFhr->disabled != null && $originalFhr->disabled  ? '✅' : '❌';


        $newAirline = $request->filled('airline_id') ? Airline::find($request->airline_id) : '';

        $newValues = [
            'Name' => $originalFhr->name != null ? $originalFhr->name : 'N/A',
            'Airline' => $newAirline != null ? ($newAirline->name != null ? ucwords($newAirline->name) : strtoupper($newAirline->icao) . ' (' . strtoupper($newAirline->iata) . ')')  : 'N/A',
        ];

        foreach ($request->airpot_ids as $item) {
            if (!is_array($item)) continue;

            $airport_id = key($item);
            $email = current($item);

            $airport = Airport::find($airport_id);
            $newValues[$airport != null ? $airport->iata_code : ''] = $email;
        }


        $newValues['ATD Minutes'] = $request->atd_minutes != null ? $request->atd_minutes : 'N/A';
        $newValues['Notes'] = $request->notes != null ? $request->notes : 'N/A';
        $newValues['Disabled'] = $request->disabled != null && $request->disabled  ? '✅' : '❌';

        $allKeys = array_unique(array_merge(array_keys($oldValues), array_keys($newValues)));
        $changedValues = [];

        foreach ($allKeys as $key) {
            $oldValue = $oldValues[$key] ?? 'N/A';
            $newValue = $newValues[$key] ?? 'N/A';

            // Compare values
            if ($oldValue != $newValue) {
                $changedValues[] = [
                    'key' => $key,
                    'old_value' => $oldValue,
                    'new_value' => $newValue
                ];
            }
        }


        if (!empty($changedValues)) {
            $module = Module::where('name', 'FHR')->first();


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
                    'name' => $request->filled('name') ? $request->name : 'N/A',
                ]
            );
        }

        // Delete existing entries for this FHR group
        EmailNotificationFhr::where('name', $originalName)
            ->where('airline_id', $originalAirlineId)
            ->delete();

        // Process each airport email entry
        foreach ($request->airpot_ids as $entry) {
            if (!is_array($entry)) continue;

            $airport_id = key($entry); // Get the airport ID
            $email = current($entry); // Get the email value

            // Only create record if email is not null
            if (!empty($email)) {
                // Convert email string to array (split by commas or newlines)
                $emailsArray = preg_split('/[,\r\n]+/', $email);
                // Clean the array
                $emailsArray = array_filter(array_map('trim', $emailsArray));

                // Create new FHR record with the updated values
                EmailNotificationFhr::create([
                    'name' => $request->name,
                    'airline_id' => $request->airline_id,
                    'airport_id' => $airport_id,
                    'emails' => json_encode($emailsArray),
                    'atd_minutes' => $request->atd_minutes,
                    'disabled' => $request->has('disabled'),
                    'notes' => $request->notes,
                    'created_by' => $originalFhr->created_by,
                    'created_by_time' => $originalFhr->created_by_time,
                    'updated_by' => Auth::id(),
                    'updated_by_time' => now()
                ]);
            }
        }

        Flasher::addSuccess('FHR updated');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);
        // return response()->json(['success' => true, 'message' => 'FHR updated.']);


        //  return redirect()->route('admin.settings.index')
        //                 ->with('success', 'Template created');
    }

    public function show($id)
    {
        try {
            $fhr = EmailNotificationFhr::findOrFail($id);
            $baseFhr = $fhr->load('airline', 'creator', 'updater');

            // Get all entries with same name and airline_id
            $allFhrEntries = EmailNotificationFhr::where('name', $fhr->name)
                ->where('airline_id', $fhr->airline_id)
                ->get();

            // Prepare airport_ids array for form
            $airportIds = [];
            foreach ($allFhrEntries as $entry) {
                $emails = json_decode($entry->emails, true);
                $airportIds[] = [
                    $entry->airport_id => implode(', ', $emails)
                ];
            }

            $baseFhr->airpot_ids = $airportIds;

            return response()->json([
                'success' => true,
                'data' => $baseFhr
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading FHR: ' . $e->getMessage()
            ], 500);
        }
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {

        $fhr = EmailNotificationFhr::where('id', $id)->first();



        // Save User Activity Here

        $module = Module::where('name', 'FHR')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' =>  $fhr->name != null ? $fhr->name : '',
            ]
        );

        try {
            EmailNotificationFhr::where('name', $fhr->name)
                ->delete();
//            $fhr->forceDelete();
        } catch (\Exception $e) {
            dd($e->getMessage()); // This will show any database errors
        }
        Flasher::addSuccess('FHR deleted');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);
        // return response()->json(['success' => true, 'message' => 'FHR deleted.']);
    }
}
