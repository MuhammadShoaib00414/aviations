<?php

namespace App\Http\Controllers;

use App\Models\Admin\EmailNotificationGroup;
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
        $submitButtonLabel = 'Add Notification';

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
        ]);

        try {
            $emailNotificationGroup = new EmailNotificationGroup([
                'group_name' => $request->input('group_name'),
                'email_addresses' => $request->input('email_addresses'),
                'diverted_flights' => $request->input('diverted_flights', false),
                'auto_created_flights' => $request->input('auto_created_flights', false),
                'details' => $request->input('details'),
                'disabled' => $request->input('disabled', false),
            ]);

            $emailNotificationGroup->save();

            return response()->json(['status' => 'success', 'message' => 'Email Notification Group created successfully']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'An error occurred while creating the email notification group.']);
        }
    }

    public function update(Request $request, $id)
    {
        $emailNotificationGroup = EmailNotificationGroup::find($id);
    
        if (!$emailNotificationGroup) {
            return response()->json([
                'status' => 'error',
                'message' => 'Email notification group not found.',
            ], 404);
        }
    
        $emailNotificationGroup->update([
            'group_name' => $request->input('group_name'),
            'email_addresses' => $request->input('email_addresses'),
            'diverted_flights' => $request->input('diverted_flights'),
            'auto_created_flights' => $request->input('auto_created_flights'),
            'details' => $request->input('details'),
            'disabled' => $request->input('disabled'),
        ]);
        return response()->json([
            'status' => 'success',
            'message' => 'Email notification group updated successfully.',
        ]);
    }
    

    public function destroy($id)
    {
        try {
            $group = EmailNotificationGroup::findOrFail($id);
            $group->delete();

            return response()->json(['status' => 'success', 'message' => 'Email notification group deleted successfully.']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 'error', 'message' => 'Email notification group not found.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'An error occurred while deleting the email notification group.']);
        }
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
