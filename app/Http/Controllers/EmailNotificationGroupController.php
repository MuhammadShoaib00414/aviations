<?php

namespace App\Http\Controllers;

use App\Models\Admin\EmailNotificationGroup;
use App\Models\Module;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class EmailNotificationGroupController extends Controller
{
    public function index(Request $request)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');


        $modalId = 'addNewEmailGroup';
        $modalLabel = 'toddlersLabel';
        $modalTitle = 'Add New Email Group';
        $groupNameLabel = 'Group Name';
        $submitButtonLabel = 'Save';

        if ($request->ajax()) {
            // Save User Page Visit Activity

            $module = Module::where('name', 'Delay Diversion')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'email-notification/delay-diversion',
            ]);


            $data = EmailNotificationGroup::query();

            return DataTables::of($data)
                ->addColumn('DT_RowIndex', function ($row) {
                    return $row->id;
                })
                ->addColumn('actions', function ($row) {
                    return '<a href="' . route('admin.emailNotificationGroups.update', $row->id) . '" class="btn btn-sm btn-primary">Edit</a>
                        <button class="btn btn-sm btn-danger delete-btn" data-id="' . $row->id . '">Delete</button>';
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        $emailNotificationGroups = EmailNotificationGroup::all();

        return view('pages.apps.emailNotification.index', compact('emailNotificationGroups', 'modalId', 'modalLabel', 'modalTitle', 'groupNameLabel', 'submitButtonLabel'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'group_name' => 'required|string|max:255',
            'email_addresses' => 'required|string',
            'diverted_flights' => 'boolean',
            'auto_created_flights' => 'boolean',
            'details' => 'string|nullable',
            'disabled' => 'boolean',
            'cc' => 'string|nullable',
            'bc' => 'string|nullable',
            'email_body' => 'string|nullable',
            'email_subject' => 'string|nullable',
        ]);

        try {
            $emailNotificationGroup = new EmailNotificationGroup([
                'group_name' => $request->input('group_name'),
                'email_addresses' => $request->input('email_addresses'),
                'diverted_flights' => $request->input('diverted_flights', false),
                'auto_created_flights' => $request->input('auto_created_flights', false),
                'details' => $request->input('details'),
                'disabled' => $request->input('disabled', false),
                'cc' => $request->input('cc'),
                'bc' => $request->input('bc'),
                'email_body' => $request->input('email_body'),
                'email_subject' => $request->input('email_subject'),
            ]);

            $emailNotificationGroup->save();

            // Save User Activity Here

            $CreatedValue = [
                ['key' => 'Group Name', 'value' =>  $request->filled('group_name') ? $request->input('group_name') : 'N/A'],
                ['key' => 'Email Addresses', 'value' =>  $request->filled('email_addresses') ? $request->input('email_addresses') : 'N/A'],
                ['key' => 'Diverted Flights', 'value' =>  $request->filled('diverted_flights') && $request->input('diverted_flights')  ? '✅' : '❌'],
                ['key' => 'Auto Created Flights', 'value' =>  $request->filled('auto_created_flights') && $request->input('auto_created_flights')  ? '✅' : '❌'],
                ['key' => 'Disabled', 'value' =>  $request->filled('disabled') && $request->input('disabled')  ? '✅' : '❌'],
                ['key' => 'Details', 'value' =>  $request->input('details') ? $request->input('details') : 'N/A'],
                ['key' => 'Email Subject', 'value' =>  $request->input('email_subject') ? $request->input('email_subject') : 'N/A'],
                ['key' => 'CC', 'value' =>  $request->input('cc') ? $request->input('cc') : 'N/A'],
                ['key' => 'BC', 'value' =>  $request->input('bc') ? $request->input('bc') : 'N/A'],
            ];

            $module = Module::where('name', 'Delay Diversion')->first();


            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' =>  $request->filled('group_name') ? $request->input('group_name') : 'N/A',
                ]
            );

            Flasher::addSuccess('Email Notification Group created');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];

            return response()->json($response);
        } catch (\Exception $e) {
            Flasher::addError('An error occurred while creating the email notification group.');
            $response = [
                'flasher' => Flasher::render(),
                'success' => false,
            ];
            return response()->json($response);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'group_name' => 'required|string|max:255',
            'email_addresses' => 'required|string',
            'diverted_flights' => 'boolean',
            'auto_created_flights' => 'boolean',
            'details' => 'string|nullable',
            'disabled' => 'boolean',
            'cc' => 'string|nullable',
            'bc' => 'string|nullable',
            'email_body' => 'string|nullable',
            'email_subject' => 'string|nullable', // Add validation for email_subject
        ]);

        try {
            $emailNotificationGroup = EmailNotificationGroup::findOrFail($id);

            // Save User Activity Here


            $oldValues = [
                'Group Name' => $emailNotificationGroup->group_name ? $emailNotificationGroup->group_name : 'N/A',
                'Email Addresses' => $emailNotificationGroup->email_addresses ? $emailNotificationGroup->email_addresses : 'N/A',
                'Diverted Flights' => $emailNotificationGroup->diverted_flights ? '✅' : '❌',
                'Auto Created Flights' => $emailNotificationGroup->diverted_flights ? '✅' : '❌',
                'Disabled' => $emailNotificationGroup->diverted_flights ? '✅' : '❌',
                'Details' => $emailNotificationGroup->details ? $emailNotificationGroup->details : 'N/A',
                'Email Subject' => $emailNotificationGroup->email_subject ? $emailNotificationGroup->email_subject : 'N/A',
                'CC' => $emailNotificationGroup->cc ? $emailNotificationGroup->cc : 'N/A',
                'BC' => $emailNotificationGroup->bc ? $emailNotificationGroup->bc : 'N/A',
            ];



            $newValues = [
                'Group Name' => $request->group_name ? $request->group_name : 'N/A',
                'Email Addresses' => $request->email_addresses ? $request->email_addresses : 'N/A',
                'Diverted Flights' => $request->diverted_flights ? '✅' : '❌',
                'Auto Created Flights' => $request->diverted_flights ? '✅' : '❌',
                'Disabled' => $request->diverted_flights ? '✅' : '❌',
                'Details' => $request->details ? $request->details : 'N/A',
                'Email Subject' => $request->email_subject ? $request->email_subject : 'N/A',
                'CC' => $request->cc ? $request->cc : 'N/A',
                'BC' => $request->bc ? $request->bc : 'N/A',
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
                $module = Module::where('name', 'Delay Diversion')->first();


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
                        'name' => $request->group_name ? $request->group_name : 'N/A',
                    ]
                );
            }

            $emailNotificationGroup->update([
                'group_name' => $request->input('group_name'),
                'email_addresses' => $request->input('email_addresses'),
                'diverted_flights' => $request->input('diverted_flights', false),
                'auto_created_flights' => $request->input('auto_created_flights', false),
                'details' => $request->input('details'),
                'disabled' => $request->input('disabled', false),
                'cc' => $request->input('cc'),
                'bc' => $request->input('bc'),
                'email_body' => $request->input('email_body'),
                'email_subject' => $request->input('email_subject'), // Add email_subject field
            ]);

            Flasher::addSuccess('Email Notification Group updated!');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];

            return response()->json($response);
        } catch (\Exception $e) {
            Flasher::addError('An error occurred while updating the email notification group.');
            $response = [
                'flasher' => Flasher::render(),
                'success' => false,
            ];
            return response()->json($response);
        }
    }


    public function destroy($id)
    {

        $group = EmailNotificationGroup::findOrFail($id);
        // Save User Activity Here

        $module = Module::where('name', 'Delay Diversion')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' =>  $group != null ? $group->group_name : '',
            ]
        );

        $group->delete();

        Flasher::addSuccess('Email notification group deleted!');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);
    }
    /**
     * Display the specified resource for editing.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $emailNotificationGroup = EmailNotificationGroup::find($id);

        if ($emailNotificationGroup) {
            return response()->json([
                'status' => 'success',
                'emailNotificationGroup' => $emailNotificationGroup,
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Email notification group not found.',
            ], 404);
        }
    }
}
