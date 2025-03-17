<?php

namespace App\Http\Controllers;

use App\Models\Admin\EmailNotificationGroup;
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
    
            Flasher::addSuccess('Email Notification Group created successfully!');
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
    
            Flasher::addSuccess('Email Notification Group updated successfully!');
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
        $group->delete();

        Flasher::addSuccess('Email notification group deleted successfully!');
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
