<?php

namespace App\Http\Controllers;

use App\Models\Admin\EmailNotificationGroup;
use App\Models\Admin\DelayCodeGroup;
use App\Models\Admin\Airline;
use App\Models\Admin\DelayCode;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class AdminDelayCodeController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }


    public function index(Request $request)
    {
        $module = Module::where('name', 'Delay Codes')->first();

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        if ($request->ajax()) {
            // Remove airline_id filter to get all DelayCode records
            // Save User Page Visit Activity



            $data = DelayCode::whereIn('airline', $AuthEmployeeAirlineIds)->with(['delayCodeGroup', 'emailNotificationGroup'])
                ->select('*')
                ->get();

            $delayCodeGroupIds = $data->pluck('delay_code_group_id')->unique()->toArray();
            $delayCodeGroups = DelayCodeGroup::whereIn('id', $delayCodeGroupIds)->get(['id', 'group_name']);

            $airlineIds = $data->pluck('airline')->unique()->toArray();
            $airlines = Airline::whereIn('id', $airlineIds)->get();

            $email_notificationIds = $data->pluck('email_notification_group')->unique()->toArray();
            $email_notification = EmailNotificationGroup::whereIn('id', $email_notificationIds)->get(['id', 'group_name']);

            // Populate email_notification_group, group, and airline_codes attributes
            foreach ($data as $row) {
                $currentemailGroup = $email_notification->where('id', $row->email_notification_group)->first();
                $row->email_notification_group = $currentemailGroup ? $currentemailGroup->group_name : '';
            }

            foreach ($data as $row) {
                $currentDelayGroup = $delayCodeGroups->where('id', $row->delay_code_group_id)->first();
                $row->group = $currentDelayGroup ? $currentDelayGroup->group_name : '';
            }

            foreach ($data as $row) {
                $currentAirline = $airlines->where('id', $row->airline)->first();
                $row->airline_codes = $currentAirline ? [
                    'iata' => $currentAirline->iata,
                    'icao' => $currentAirline->icao
                ] : ['iata' => '', 'icao' => ''];
            }

            // Add a row index for DataTables
            foreach ($data as $index => $row) {
                $row->DT_RowIndex = $index + 1;
            }

            // Return the data for DataTables
            return DataTables::of($data)
                ->addColumn('sel', function ($row) {
                    return '<input type="checkbox" class="select-checkbox" value="' . $row->id . '">';
                })
                ->addColumn('airline', function ($row) {
                    $airlineCodes = $row->airline_codes;
                    if ($row->airline) {
                        return '<a href="' . route('admin.airline-list.index', ['id' => $row->airline]) . '" target="_blank">' . $airlineCodes['iata'] . ' - ' . $airlineCodes['icao'] . '</a>';
                    }
                    return 'N/A';
                })
                ->addColumn('group', function ($row) {
                    return $row->group;
                })
                ->addColumn('email_notification_group', function ($row) {
                    return $row->email_notification_group;
                })
                ->addColumn('actions', 'pages.apps.airlines.partials.airline.actions')
                ->addIndexColumn()
                ->rawColumns(['sel', 'airline', 'actions']) // Ensure 'airline' is here
                ->make(true);
        }

        // Load the view without AJAX request
        // return view('pages.apps.airlines.partials.airline.airline_delaycodes');

        $delayCodeGroups = DelayCodeGroup::all();
        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->orderBy('name', 'asc')->get();
        $emailNotificationGroups = EmailNotificationGroup::all();

        return view('pages.apps.delay_codes.delay_code', compact('delayCodeGroups', 'airlines', 'emailNotificationGroups'));
    }

    public function store(Request $request)
    {
        try {
            // Validate the request data
            $validatedData = $request->validate([
                'numeric_code' => 'required|integer',
                'alpha_code' => 'nullable|string',
                'description' => 'nullable|string',
                'description_local' => 'nullable|string',
                'explanation' => 'nullable|string',
                'explanation_local' => 'nullable|string',
                'airline' => 'required|exists:airline,id',
                'group' => 'nullable|string',
                'group_local' => 'nullable|string',
                'new_group_local' => 'nullable|string',
                'email_notification_group_id' => 'nullable|exists:email_notification_group,id',
            ]);

            $newGroupId = null;
            if (!empty($validatedData['group'])) {
                if (is_numeric($validatedData['group'])) {
                    $existingGroup = DelayCodeGroup::find($validatedData['group']);
                    $newGroupId = $existingGroup ? $existingGroup->id : null;
                } else {
                    $existingGroup = DelayCodeGroup::where('group_name', $validatedData['group'])->first();

                    if ($existingGroup) {
                        $newGroupId = $existingGroup->id;
                    } else {
                        $newGroup = DelayCodeGroup::create([
                            'group_name' => $validatedData['group'],
                        ]);
                        $newGroupId = $newGroup->id;
                    }
                }
            }

            // Assign group ID and create the delay code
            $validatedData['group'] = $newGroupId;
            $delayCode = DelayCode::create($validatedData);
            $delayCode->email_notification_group = $validatedData['email_notification_group_id'] ?? null;
            $delayCode->delay_code_group_id = $newGroupId ?? null;
            $delayCode->save();

            // Save User Activity Here

            $airline = $validatedData['airline'] ? Airline::find($validatedData['airline']) : null;
            $DelayCodeGroup = $validatedData['group'] ? DelayCodeGroup::find($validatedData['group']) : null;
            $EmailNotificationGroup = $validatedData['email_notification_group_id'] ? EmailNotificationGroup::find($validatedData['email_notification_group_id']) : null;
            $CreatedValue = [
                ['key' => 'Code (Numeric)', 'value' =>  $validatedData['numeric_code'] ? $validatedData['numeric_code'] : 'N/A'],
                ['key' => 'Code (Alpha)', 'value' =>  $validatedData['alpha_code'] ? $validatedData['alpha_code'] : 'N/A'],
                ['key' => 'Description', 'value' =>  $validatedData['description'] ? $validatedData['description'] : 'N/A'],
                ['key' => 'Description (Local)', 'value' =>  $validatedData['description_local'] ? $validatedData['description_local'] : 'N/A'],
                ['key' => 'Explanation', 'value' =>  $validatedData['explanation'] ? $validatedData['explanation'] : 'N/A'],
                ['key' => 'Explanation (Local)', 'value' =>  $validatedData['explanation_local'] ? $validatedData['explanation_local'] : 'N/A'],
                ['key' => 'Airline', 'value' => $airline != null ? ($airline->name != null ? ucwords($airline->name) : strtoupper($airline->icao) . ' (' . strtoupper($airline->iata) . ')')  : 'N/A'],
                ['key' => 'Delay code', 'value' =>  $DelayCodeGroup ? $DelayCodeGroup->group_name : 'N/A'],
                ['key' => 'Email Notification', 'value' =>  $EmailNotificationGroup ? $EmailNotificationGroup->group_name : 'N/A'],
            ];

            $module = Module::where('name', 'Delay Codes')->first();



            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' =>  $validatedData['alpha_code'] ? $validatedData['alpha_code'] : '',
                ]
            );

            // Add success message to Flasher
            Flasher::addSuccess('The delay code has been added');

            // Return success response with Flasher message
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $errors = implode(' ', array_map(fn($messages) => implode(' ', $messages), $e->errors()));

            $response = [
                'flasher' => Flasher::addError('Validation Error: ' . $errors)->render(),
                'success' => false,
            ];

            return response()->json($response, 422);
        } catch (\Exception $e) {
            DB::rollBack();

            $response = [
                'flasher' => Flasher::addError('An error occurred: ' . $e->getMessage())->render(),
                'success' => false,
            ];

            return response()->json($response, 500);
        }
    }

    public function update(Request $request, $id)
    {

        //        $request->validate([
        //            'editnumeric_code' => 'nullable',
        //            'editalpha_code' => 'nullable',
        //            'editdescription' => 'nullable',
        //            'editdescription_local' => 'nullable',
        //            'editexplanation' => 'nullable',
        //            'editexplanation_local' => 'nullable',
        ////            'editairline' => 'required|exists:airline,id',
        //            'editgroup' => 'nullable',
        //            'editnew_group_local' => 'nullable',
        //            'editemail_notification_group_id' => 'nullable|exists:email_notification_group,id',
        //        ]);
        $existingGroup = null;
        if (is_numeric($request->input('editgroup'))) {
            $existingGroup = DelayCodeGroup::find($request->input('editgroup'));
        } else {
            $existingGroup = DelayCodeGroup::where('group_name', $request->input('editgroup'))->first();
            if (!$existingGroup) {
                $existingGroup = DelayCodeGroup::create([
                    'group_name' => $request->input('editgroup'),
                ]);
            }
            $existingGroup->refresh();
        }
        $delayCode = DelayCode::find($id);

        // Save User Activity Here

        $oldairline = $delayCode->airline != null ? Airline::find($delayCode->airline) : null;
        $oldDelayCodeGroup = $delayCode->delay_code_group_id != null ?  DelayCodeGroup::find($delayCode->delay_code_group_id) : null;
        $oldEmailNotificationGroup = $delayCode->email_notification_group != null ? EmailNotificationGroup::find($delayCode->email_notification_group) : null;

        $oldValues = [
            'Code (Numeric)' => $delayCode->numeric_code ? $delayCode->numeric_code : 'N/A',
            'Code (Alpha)' => $delayCode->alpha_code ? $delayCode->alpha_code : 'N/A',
            'Description' => $delayCode->description ? $delayCode->description : 'N/A',
            'Description (Local)' => $delayCode->description_local ? $delayCode->description_local : 'N/A',
            'Explanation' => $delayCode->explanation ? $delayCode->explanation : 'N/A',
            'Explanation (Local)' => $delayCode->explanation_local ? $delayCode->explanation_local : 'N/A',
            'Airline' => $oldairline != null ? ($oldairline->name != null ? ucwords($oldairline->name) : strtoupper($oldairline->icao) . ' (' . strtoupper($oldairline->iata) . ')')  : 'N/A',
            'Delay code' => $oldDelayCodeGroup ? $oldDelayCodeGroup->group_name : 'N/A',
            'Email Notification' => $oldEmailNotificationGroup ? $oldEmailNotificationGroup->group_name : 'N/A',

        ];


        $newAirline = $request->filled('editairline') ? Airline::find($request->input('editairline')) : null;
        $newDelayCodeGroup = $existingGroup ?  DelayCodeGroup::find($existingGroup->id) : null;
        $newEmailNotificationGroup = $request->input('editemail_notification_group_id') ? EmailNotificationGroup::find($request->input('editemail_notification_group_id')) : null;

        $newValues = [
            'Airline' => $newAirline != null ? ($newAirline->name != null ? ucwords($newAirline->name) : strtoupper($newAirline->icao) . ' (' . strtoupper($newAirline->iata) . ')')  : 'N/A',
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
            $module = Module::where('name', 'Delay Codes')->first();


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

                ]
            );
        }

        $delayCode->update([
            'numeric_code' => $request->input('editnumeric_code'),
            'alpha_code' => $request->input('editalpha_code'),
            'description' => $request->input('editdescription'),
            'description_local' => $request->input('editdescription_local'),
            'explanation' => $request->input('editexplanation'),
            'explanation_local' => $request->input('editexplanation_local'),
            'airline' => $request->input('editairline'),
            'delay_code_group_id' => $existingGroup->id,
            'new_group_local' => $request->input('editnew_group_local'),
            'email_notification_group' => $request->input('editemail_notification_group_id'),
        ]);
        Flasher::addSuccess('The delay code has been updated');

        // Return success response with Flasher message
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }


    public function destroy(Request $request)
    {
        $ids = $request->input('ids');
        if (!empty($ids)) {

            // Save User Activity Here

            $DeleyCode = DelayCode::whereIn('id', $ids)->get()->pluck('alpha_code')->toArray();


            $module = Module::where('name', 'Delay Codes')->first();

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Deleted',
                    'name' => !empty($DeleyCode) ? implode(', ', $DeleyCode) : '',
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
            return response()->json(['message' => 'No delay codes selected for deletion'], 422);
        }
    }
    public function fetchData(Request $request)
    {

        $id = $request->input('id');
        $delayCode = DelayCode::find($id);

        return response()->json($delayCode);
    }

    public function updateSelectedEntries(Request $request)
    {
        $selectedIds = $request->input('ids', []);
        DelayCode::whereIn('id', $selectedIds)
            ->update(['email_notification_group' => $request->input('email_notification_group')]);

        return response()->json(['message' => 'Selected delay codes updated']);
    }
}
