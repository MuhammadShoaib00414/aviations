<?php

namespace App\Http\Controllers;

use App\Models\Admin\EmailNotificationGroup;
use App\Models\Admin\DelayCodeGroup;
use App\Models\Admin\Airline;
use App\Models\Admin\DelayCode;
use App\Models\Admin\Flight;
use App\Models\Admin\FlightDelays;
use App\Models\Admin\AirlineFlightDelay;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Jobs\SendDelayNotificationJob;
use App\Models\Module;

class DelayCodeController extends Controller
{
    public function index(Request $request)
    {


        set_time_limit(120);

        if ($request->ajax()) {
            //            $flight_id = Flight::where('airline_id',$request->airline_id)->pluck('id')->toArray();
            //
            //            $flightsDelays = FlightDelays::whereIn('flight_id', $flight_id)->get();
            //
            //            $dataFlight = $flightsDelays->unique('delay_code')->map(function ($item) {
            //                return [
            //                    'delay_code' => $item->delay_code,
            //                    'delay_type' => $item->delay_type,
            //                ];
            //            });
            //
            //            foreach ($dataFlight as $record) {
            //                DelayCode::updateOrCreate(
            //                    [
            //                        'numeric_code' => $record['delay_type'] . $record['delay_code'],
            //                        'airline' => $request->airline_id,
            //                    ]
            //                );
            //            }


            /*$flightDelays = FlightDelays::whereIn(
                'flight_id', Flight::where('airline_id', $request->airline_id)->pluck('id')
            )->select('delay_code', 'delay_type')
            ->distinct()
            ->get();


            $dataToInsert = $flightDelays->map(function ($item) use ($request) {
                return [
                    'numeric_code' => $item->delay_type .  $item->delay_code,
                    'airline' => $request->airline_id,
                ];
            })->unique('numeric_code')->toArray();


            foreach ($dataToInsert as $record) {
                DelayCode::updateOrCreate(
                    ['numeric_code' => $record['numeric_code']],
                    ['airline' => $record['airline']]
                );
            }*/

            $airlineId = $request->input('airline_id');
            $data = DelayCode::where('airline', $airlineId)
                ->with(['delayCodeGroup', 'emailNotificationGroup'])
                ->select('*')
                ->get();
            $delayCodeGroupIds = $data->pluck('delay_code_group_id')->unique()->toArray();
            $delayCodeGroups = DelayCodeGroup::whereIn('id', $delayCodeGroupIds)->get(['id', 'group_name','group_local']);
            $airlineIds = $data->pluck('airline')->unique()->toArray();
            $airlines = Airline::whereIn('id', $airlineIds)->get();

            $email_notificationIds = $data->pluck('email_notification_group')->unique()->toArray();
            $email_notification = EmailNotificationGroup::whereIn('id', $email_notificationIds)->get(['id', 'group_name']);


            foreach ($data as $row) {
                $currentemailGroup = $email_notification->where('id', $row->email_notification_group)->first();
                $email = $currentemailGroup ? $currentemailGroup->group_name : '';
                $row->email_notification_group = $email;
            }
            foreach ($data as $row) {
                $currentDelayGroup = $delayCodeGroups->where('id', $row->delay_code_group_id)->first();
                $group = $currentDelayGroup ? $currentDelayGroup->group_name : '';
                $row->group = $group;
                $groupLocal = $currentDelayGroup && $currentDelayGroup->group_local ? $currentDelayGroup->group_local : '';
                $row->groupLocal = $groupLocal;
            }
            foreach ($data as $row) {
                $currentAirline = $airlines->where('id', $row->airline)->first();
                $iata = $currentAirline->iata;
                $icao = $currentAirline->icao;
                $row->airline_codes = compact('iata', 'icao');
            }

            foreach ($data as $index => $row) {
                $row->DT_RowIndex = $index + 1;
            }
            return DataTables::of($data)
                ->addColumn('sel', function ($row) {
                    return '<input type="checkbox" class="select-checkbox" value="' . $row->id . '">';
                })
                ->addColumn('airline', function ($row) {
                    $airlineCodes = $row->airline_codes;
                    return $airlineCodes['iata'] . ' - ' . $airlineCodes['icao'];
                })
                ->addColumn('group', function ($row) {
                    return $row->group;
                })
                ->addColumn('groupLocal', function ($row) {
                    return $row->groupLocal;
                })
                ->addColumn('email_notification_group', function ($row) {
                    return $row->email_notification_group;
                })
                ->addColumn('group_type', function ($row) {
                    if ($row->group_type == 'controllable_delays') {
                        return 'Controllable Delays';
                    } elseif ($row->group_type == 'uncontrollable_delays') {
                        return 'Uncontrollable Delays';
                    } else {
                        return '';
                    }
                })
                ->addColumn('actions', 'pages.apps.airlines.partials.airline.actions')
                ->addIndexColumn()
                ->rawColumns(['sel', 'actions'])
                ->make(true);
        }
        return view('pages.apps.airlines.partials.airline.airline_delaycodes');
    }
    public function store(Request $request, $airlineId)
    {
        // dd($request->all());
        return DB::transaction(function () use ($request, $airlineId) {
            try {
                $validatedData = $request->validate([
                    'numeric_code' => 'nullable|string',
                    'alpha_code' => 'nullable|string',
                    'description' => 'nullable|string',
                    'description_local' => 'nullable|string',
                    'explanation' => 'nullable|string',
                    'explanation_local' => 'nullable|string',
                    // 'airline' => 'required|exists:airline,id', ye tab use hogai jab mein ye without airline delaycode add kr raha hounga
                    'delay_code_group_id' => 'nullable|string',
                    'group_local' => 'nullable|string',
                    'new_group_local' => 'nullable|string',
                    'email_notification_group_id' => 'nullable|exists:email_notification_group,id',
                ]);
                $validatedData['airline'] = $airlineId; // Set the airline ID from the route parameter


                $delayCode = DelayCode::create($validatedData);
                $delayCode->email_notification_group = $validatedData['email_notification_group_id'] ?? null;
                $delayCode->delay_code_group_id     = $validatedData['delay_code_group_id'] ?? null;
                $delayCode->save();

                // Save User Activity Here

                $airline = Airline::find($airlineId);
                $DelayCodeGroup = $validatedData['delay_code_group_id'] ? DelayCodeGroup::find($validatedData['delay_code_group_id']) : null;
                $EmailNotificationGroup = $validatedData['email_notification_group_id'] ? EmailNotificationGroup::find($validatedData['email_notification_group_id']) : null;
                $CreatedValue = [
                    ['key' => 'Airline', 'value' => $airline != null ? ($airline->name != null ? ucwords($airline->name) : strtoupper($airline->icao) . ' (' . strtoupper($airline->iata) . ')')  : 'N/A'],
                    ['key' => 'Code (Numeric)', 'value' =>  $validatedData['numeric_code'] ? $validatedData['numeric_code'] : 'N/A'],
                    ['key' => 'Code (Alpha)', 'value' =>  $validatedData['alpha_code'] ? $validatedData['alpha_code'] : 'N/A'],
                    ['key' => 'Description', 'value' =>  $validatedData['description'] ? $validatedData['description'] : 'N/A'],
                    ['key' => 'Description (Local)', 'value' =>  $validatedData['description_local'] ? $validatedData['description_local'] : 'N/A'],
                    ['key' => 'Explanation', 'value' =>  $validatedData['explanation'] ? $validatedData['explanation'] : 'N/A'],
                    ['key' => 'Explanation (Local)', 'value' =>  $validatedData['explanation_local'] ? $validatedData['explanation_local'] : 'N/A'],
                    ['key' => 'Delay code', 'value' =>  $DelayCodeGroup ? $DelayCodeGroup->group_name : 'N/A'],
                    ['key' => 'Email Notification', 'value' =>  $EmailNotificationGroup ? $EmailNotificationGroup->group_name : 'N/A'],
                ];

                $module = Module::where('name', 'Airline Detail Delay Codes')->first();



                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Created',
                        'createdValue' =>  $CreatedValue,
                        'name' =>  $validatedData['alpha_code'] ? $validatedData['alpha_code'] : '',
                        'airlineId' => $airline->id,
                    ]
                );

                Flasher::addSuccess('Delay code added');
                $data = [
                    'flasher' => Flasher::render(),
                    'success' => true,
                ];
                return response()->json($data);
            } catch (\Exception $e) {

                DB::rollBack();
                throw $e;
            }
        });
    }

    public function addGroup(Request $request)
    {
        $validatedData = $request->validate([
            'new_group' => 'required|string',
            'new_group_local' => 'nullable|string',
        ]);

        try {
            $existingGroup = DelayCodeGroup::where('group_name', $validatedData['new_group'])->first();

            if (!$existingGroup) {
                $newGroup = DelayCodeGroup::create([
                    'group_name' => $validatedData['new_group'],
                    'group_local' => $validatedData['new_group_local'] ?? null,
                ]);

                $CreatedValue = [
                    ['key' => 'Group Name', 'value' =>  $validatedData['new_group'] ? $validatedData['new_group'] : 'N/A'],
                    ['key' => 'Group Name (Local)', 'value' =>  $validatedData['new_group_local'] ? $validatedData['new_group_local'] : 'N/A'],
                ];

                $module = Module::where('name', 'Delay Codes')->first();



                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Created',
                        'createdValue' =>  $CreatedValue,
                        'name' =>  $validatedData['new_group'] ? $validatedData['new_group'] : '',
                    ]
                );

                Flasher::addSuccess('Group added');
                $response = [
                    'flasher' => Flasher::render(),
                    'success' => true,
                    'group' => $newGroup,
                ];
                return response()->json($response);
            } else {
                Flasher::addError('Group already exists');
                $response = [
                    'flasher' => Flasher::render(),
                    'error' => true,
                ];
                return response()->json($response, 400);
                //                return response()->json([
                //                    'error' => 'Group already exists',
                //                ], 400);
            }
        } catch (\Exception $e) {
            // Handle general exception with an error message
            Flasher::addError('Failed to add group due to an unexpected error.');
            $response = [
                'flasher' => Flasher::render(),
                'error' => true,
            ];
            return response()->json($response, 500);
        }
    }


    public function update(Request $request, $id)
    {

        // Validate incoming request data
        $request->validate([
            'editnumeric_code' => 'nullable|string',
            'editalpha_code' => 'nullable|string',
            'editdescription' => 'nullable|string',
            'editdescription_local' => 'nullable|string',
            'editexplanation' => 'nullable|string',
            'editexplanation_local' => 'nullable|string',
            'editairline' => 'required|exists:airline,id',
            'editgroup' => 'nullable|string',
            'editnew_group_local' => 'nullable|string',
            'editemail_notification_group_id' => 'nullable|exists:email_notification_group,id',
        ]);

        // Check if the group already exists or create a new one if it doesn't
        $existingGroup = null;
        if (!empty($request->input('editgroup'))) {
            if (is_numeric($request->input('editgroup'))) {
                // If the group is an ID, fetch the group by its ID
                $existingGroup = DelayCodeGroup::find($request->input('editgroup'));
            } else {
                // If the group is a name, check if it exists by name or create a new group
                $existingGroup = DelayCodeGroup::where('group_name', $request->input('editgroup'))->first();
                if (!$existingGroup) {
                    $existingGroup = DelayCodeGroup::create([
                        'group_name' => $request->input('editgroup'),
                        'group_local' => $request->input('editnew_group_local'),
                    ]);
                }
            }
        }

        // Find the delay code by ID and update its details
        $delayCode = DelayCode::find($id);
        if (!$delayCode) {
            return response()->json(['error' => 'Delay code not found'], 404);
        }

        // Save User Activity Here

        $airline = $delayCode->airline != null ? Airline::find($delayCode->airline) : null;


        $oldDelayCodeGroup = $delayCode->delay_code_group_id != null ?  DelayCodeGroup::find($delayCode->delay_code_group_id) : null;
        $oldEmailNotificationGroup = $delayCode->email_notification_group != null ? EmailNotificationGroup::find($delayCode->email_notification_group) : null;

        $oldValues = [
            'Airline' => $airline != null ? ($airline->name != null ? ucwords($airline->name) : strtoupper($airline->icao) . ' (' . strtoupper($airline->iata) . ')')  : 'N/A',
            'Code (Numeric)' => $delayCode->numeric_code ? $delayCode->numeric_code : 'N/A',
            'Code (Alpha)' => $delayCode->alpha_code ? $delayCode->alpha_code : 'N/A',
            'Description' => $delayCode->description ? $delayCode->description : 'N/A',
            'Description (Local)' => $delayCode->description_local ? $delayCode->description_local : 'N/A',
            'Explanation' => $delayCode->explanation ? $delayCode->explanation : 'N/A',
            'Explanation (Local)' => $delayCode->explanation_local ? $delayCode->explanation_local : 'N/A',
            'Delay code' => $oldDelayCodeGroup ? $oldDelayCodeGroup->group_name : 'N/A',
            'Email Notification' => $oldEmailNotificationGroup ? $oldEmailNotificationGroup->group_name : 'N/A',

        ];


        $newDelayCodeGroup = $existingGroup != null ?  DelayCodeGroup::find($existingGroup->id) : null;
        $newEmailNotificationGroup = $request->filled('editemail_notification_group_id') ? EmailNotificationGroup::find($request->input('editemail_notification_group_id')) : null;

        $newValues = [
            'Airline' => $airline != null ? ($airline->name != null ? ucwords($airline->name) : strtoupper($airline->icao) . ' (' . strtoupper($airline->iata) . ')')  : 'N/A',
            'Code (Numeric)' => $request->input('editnumeric_code') ? $request->input('editnumeric_code') : 'N/A',
            'Code (Alpha)' => $request->input('editalpha_code') ? $request->input('editalpha_code') : 'N/A',
            'Description' => $request->input('editdescription') ? $request->input('editdescription') : 'N/A',
            'Description (Local)' => $request->input('editdescription_local') ? $request->input('editdescription_local') : 'N/A',
            'Explanation' => $request->input('editexplanation') ? $request->input('editexplanation') : 'N/A',
            'Explanation (Local)' => $request->input('editexplanation_local') ? $request->input('editexplanation_local') : 'N/A',
            'Delay code' => $newDelayCodeGroup ? $newDelayCodeGroup->group_name : 'N/A',
            'Email Notification' => $newEmailNotificationGroup ? $newEmailNotificationGroup->group_name : 'N/A',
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
            $module = Module::where('name', 'Airline Detail Delay Codes')->first();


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
                    'name' => $request->input('editalpha_code') ? $request->input('editalpha_code') : '',
                    'airlineId' => $airline->id,
                ]
            );
        }


        // Update the delay code with validated data
        $delayCode->update([
            'numeric_code' => $request->input('editnumeric_code'),
            'alpha_code' => $request->input('editalpha_code'),
            'description' => $request->input('editdescription'),
            'description_local' => $request->input('editdescription_local'),
            'explanation' => $request->input('editexplanation'),
            'explanation_local' => $request->input('editexplanation_local'),
            'airline' => $request->input('editairline'),
            'delay_code_group_id' => $existingGroup ? $existingGroup->id : null,
            'email_notification_group' => $request->input('editemail_notification_group_id'),
        ]);

        Flasher::addSuccess('Delay Updated');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
            'delay_code_group_id' => $existingGroup ? $existingGroup->id : null,
        ];
        return response()->json($response);
    }



    public function destroy(Request $request)
    {
        $ids = $request->input('ids');
        if (!empty($ids)) {
            // Save User Activity Here

            $DeleyCode = DelayCode::whereIn('id', $ids)->get()->pluck('alpha_code')->toArray();


            $module = null;
            if ($request->filled('airlineId')) {
                $module = Module::where('name', 'Airline Detail Delay Codes')->first();
            } else {
                $module = Module::where('name', 'Delay Codes')->first();
            }

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Deleted',
                    'name' =>  !empty($DeleyCode) ? implode(', ', $DeleyCode) : '',
                    'airlineId' => $request->airlineId,
                ]
            );


            DelayCode::whereIn('id', $ids)->delete();


            Flasher::addSuccess('Delay codes deleted');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];

            return response()->json($response);
        } else {
            return response()->json([
                'message' => 'No delay codes selected for deletion',
            ], 422);
        }
    }

    public function fetchData(Request $request)
    {
        $id = $request->input('id');

        // Eager load related data (DelayCodeGroup and EmailNotificationGroup)
        $delayCode = DelayCode::with(['delayCodeGroup', 'emailNotificationGroup'])->find($id);

        // Ensure the delay code exists before returning data
        if (!$delayCode) {
            return response()->json(['error' => 'Delay Code not found'], 404);
        }

        return response()->json($delayCode);
    }


    public function updateSelectedEntries(Request $request)
    {
        $selectedIds = $request->input('ids', []);
        DelayCode::whereIn('id', $selectedIds)
            ->update(['email_notification_group' => $request->input('email_notification_group')]);


        Flasher::addSuccess('Notification group updated');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);


        //         return response()->json(['message' => 'Notification group updated']);
    }


    public function updateTypeData(Request $request)
    {

        $selectedIds = $request->input('ids', []);
        DelayCode::whereIn('id', $selectedIds)
            ->update(['group_type' => $request->input('group_type')]);


        Flasher::addSuccess('Type updated');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);


        //         return response()->json(['message' => 'Notification group updated']);
    }

    // Import Delay Code from Excel



    public function uploadDelayCodes(Request $request)
    {

        // Validate if a file is uploaded
        $file = $request->file('file');
        if (!$file) {
            return response()->json(['error' => 'No file uploaded'], 400);
        }

        $spreadsheet = IOFactory::load($file->getPathname());
        $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $delayCodes = [];
        foreach ($sheetData as $key => $row) {
            if ($key == 1) {
                continue;  // Skip the header row
            }

            // Airline
            $airline = Airline::where('iata', $row['A'])->first();
            $airline_id = $airline ? $airline->id : null;

            // Group
            $group = DelayCodeGroup::where('group_name', $row['D'])->first();
            $group_id = $group ? $group->id : null;

            DelayCode::create([
                'delay_code_group_id' => $group_id,
                'airline' => $airline_id,
                'numeric_code' => $row['B'],
                'alpha_code' => $row['C'],
                'description' => $row['E'],
                'explanation' => $row['F'],
                'group_local' => $row['G'],
                'description_local' => $row['H'],
                'explanation_local' => $row['I'],
            ]);


            $delayCodes[] = [
                'airline' => $row['A'] ?? '',
                'numeric_alpha' => $row['B'] ?? '',
                'alpha' => $row['C'] ?? '',
                'group' => $row['D'] ?? '',
                'description' => $row['E'] ?? '',
                'explanation' => $row['F'] ?? '',
                'group_local' => $row['G'] ?? '',
                'description_local' => $row['H'] ?? '',
                'explanation_local' => $row['I'] ?? ''
            ];
        }

        return response()->json(['data' => $delayCodes]);
    }


    public function detectAndNotifyDelayCode($airline_id, $delay_code)
    {
        dd('reach');
        $delayCode = DelayCode::where('airline', $airline_id)
            ->where('numeric_code', $delay_code)
            ->with('emailNotificationGroup')
            ->first();

        if (!$delayCode) {
            return response()->json(['message' => 'No delay details found.']);
        }

        // Fetch employee emails from the notification group
        $notificationGroup = $delayCode->emailNotificationGroup;

        if ($notificationGroup && $notificationGroup->email_addresses) {
            // Split the email addresses into an array
            $emailAddresses = array_map('trim', explode(',', $notificationGroup->email_addresses));

            // Prepare delay details for the email
            $delayDetails = [
                'numeric_code' => $delayCode->numeric_code,
                'delay_type'   => $delayCode->delay_code_group_id, // Example type
                'description'  => $delayCode->description,
            ];

            // Step 3: Dispatch the queued job for each email address
            foreach ($emailAddresses as $email) {
                SendDelayCodeNotificationJob::dispatch($email, $delayDetails);
            }

            return response()->json(['message' => 'Delay notifications queued.']);
        }

        return response()->json(['message' => 'No valid email addresses found for this group.'], 404);
    }
}
