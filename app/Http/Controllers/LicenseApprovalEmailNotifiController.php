<?php

namespace App\Http\Controllers;

use App\Models\LicenseApprovalEmailNotifi;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LicenseApprovalEmailNotifiController extends Controller
{
    /**
     * Display a listing of the license approvals.
     */
    public function index(Request $request)
    {
        $licenseApprovals = LicenseApprovalEmailNotifi::all();
        // Save User Page Visit Activity

        $module = Module::where('name', 'Licenses & Approvals')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => 'email-notification/Licenses-&-Approvals',
        ]);

        // dd($licenseApprovals);
        return view('pages.apps.emailNotification.license-approval', compact('licenseApprovals'));
    }

    /**
     * Store a newly created license approval in storage.
     */
    public function store(Request $request)
    {

        LicenseApprovalEmailNotifi::create([
            'name' => $request->name,
            'type' => $request->type,
            'email_addresses' => $request->email_addresses,
            'reminder_period' => $request->reminder_period,
            'daily_reminder' => $request->has('daily_reminder'),
            'disabled' => $request->has('disabled'),
            'notes' => $request->notes,
            'email_subject' => $request->email_subject,
            'cc' => $request->cc,
            'bcc' => $request->bcc,
            'email_body' => $request->email_body,
        ]);

        // Save User Activity Here

        $CreatedValue = [
            ['key' => 'Name', 'value' =>  $request->filled('name') ? $request->input('name') : 'N/A'],
            ['key' => 'Type', 'value' =>  $request->filled('type') ? $request->input('type') : 'N/A'],
            ['key' => 'Email Addresses', 'value' =>  $request->filled('email_addresses') ? $request->input('email_addresses') : 'N/A'],
            ['key' => 'Reminder Period', 'value' =>  $request->filled('reminder_period')  ? $request->input('reminder_period') . ' Days' : 'N/A'],
            ['key' => 'Daily Reminder', 'value' =>  $request->filled('daily_reminder') && $request->input('daily_reminder')  ? 'ON' : 'OFF'],
            ['key' => 'Disabled', 'value' =>  $request->filled('disabled') && $request->input('disabled')  ? 'ON' : 'OFF'],
            ['key' => 'Notes', 'value' =>  $request->input('notes') ? $request->input('notes') : 'N/A'],
            ['key' => 'Email Subject', 'value' =>  $request->input('email_subject') ? $request->input('email_subject') : 'N/A'],
            ['key' => 'CC', 'value' =>  $request->input('cc') ? $request->input('cc') : 'N/A'],
            ['key' => 'BC', 'value' =>  $request->input('bc') ? $request->input('bc') : 'N/A'],
        ];

        $module = Module::where('name', 'Licenses & Approvals')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  $request->filled('name') ? $request->input('name') : 'N/A',
            ]
        );

        return redirect()->route('admin.license-approvals.index')->with('success', 'License approval created');
    }

    /**
     * Show the form for editing the specified license approval.
     */
    public function edit($id)
    {
        $licenseApproval = LicenseApprovalEmailNotifi::findOrFail($id);
        // dd($licenseApproval);
        return response()->json($licenseApproval);
    }

    /**
     * Update the specified license approval in storage.
     */
    public function update(Request $request, $id)
    {
        $licenseApproval = LicenseApprovalEmailNotifi::findOrFail($id);

        // Save User Activity Here


        $oldValues = [
            'Name' => $licenseApproval->name ? $licenseApproval->name : 'N/A',
            'TYpe' => $licenseApproval->type ? $licenseApproval->type : 'N/A',
            'Email Addresses' => $licenseApproval->email_addresses ? $licenseApproval->email_addresses : 'N/A',
            'Reminder Period' => $licenseApproval->reminder_period ? $licenseApproval->reminder_period . ' Days' : 'N/A',
            'Daily Reminder' => $licenseApproval->daily_reminder ? 'ON' : 'OFF',
            'Disabled' => $licenseApproval->disabled ? 'ON' : 'OFF',
            'Notes' => $licenseApproval->notes ? $licenseApproval->notes : 'N/A',
            'Email Subject' => $licenseApproval->email_subject ? $licenseApproval->email_subject : 'N/A',
            'CC' => $licenseApproval->cc ? $licenseApproval->cc : 'N/A',
            'BC' => $licenseApproval->bc ? $licenseApproval->bc : 'N/A',
        ];



        $newValues = [
            'Name' => $request->name ? $request->name : 'N/A',
            'TYpe' => $request->type ? $request->type : 'N/A',
            'Email Addresses' => $request->email_addresses ? $request->email_addresses : 'N/A',
            'Reminder Period' => $request->reminder_period ? $request->reminder_period . ' Days' : 'N/A',
            'Daily Reminder' => $request->daily_reminder ? 'ON' : 'OFF',
            'Disabled' => $request->disabled ? 'ON' : 'OFF',
            'Notes' => $request->notes ? $request->notes : 'N/A',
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
            $module = Module::where('name', 'Licenses & Approvals')->first();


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


        $licenseApproval->update([
            'name' => $request->name,
            'type' => $request->type,
            'email_addresses' => $request->email_addresses,
            'reminder_period' => $request->reminder_period,
            'daily_reminder' => $request->has('daily_reminder'),
            'disabled' => $request->has('disabled'),
            'notes' => $request->notes,
            'email_subject' => $request->email_subject,
            'cc' => $request->cc,
            'bcc' => $request->bcc,
            'email_body' => $request->email_body,
        ]);


        return redirect()->route('admin.license-approvals.index')->with('success', 'License approval updated');
    }

    /**
     * Remove the specified license approval from storage.
     */
    public function destroy($id)
    {
        $licenseApproval = LicenseApprovalEmailNotifi::findOrFail($id);

        // Save User Activity Here

        $module = Module::where('name', 'Licenses & Approvals')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' =>  $licenseApproval != null ? $licenseApproval->name : '',
            ]
        );

        $licenseApproval->delete();

        return redirect()->route('admin.license-approvals.index')->with('success', 'License approval deleted');
    }
}
