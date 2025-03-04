<?php

namespace App\Http\Controllers;

use App\Models\LicenseApprovalEmailNotifi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class LicenseApprovalEmailNotifiController extends Controller
{
     /**
     * Display a listing of the license approvals.
     */
    public function index()
    {
        $licenseApprovals = LicenseApprovalEmailNotifi::all();
        return view('pages.apps.emailNotification.license-approval', compact('licenseApprovals'));
    }

    /**
     * Store a newly created license approval in storage.
     */
    public function store(Request $request)
    {
        // $validator = Validator::make($request->all(), [
        //     'name' => 'required|string|max:255',
        //     'type' => 'required|string|max:255',
        //     'email_addresses' => 'required|string',
        //     'reminder_period' => 'required|integer|in:7,14,30,60,90',
        //     'daily_reminder' => 'boolean',
        //     'disabled' => 'boolean',
        //     'email_subject' => 'nullable|string|max:255',
        //     'cc' => 'nullable|string|max:255',
        //     'bcc' => 'nullable|string|max:255',
        //     'email_body' => 'nullable|string',
        //     'notes' => 'nullable|string',
        // ]);

        // if ($validator->fails()) {
        //     return redirect()->back()
        //         ->withErrors($validator)
        //         ->withInput();
        // }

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

        return redirect()->route('admin.license-approvals.index')->with('success', 'License approval created successfully');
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

        // $validator = Validator::make($request->all(), [
        //     'name' => 'required|string|max:255',
        //     'type' => 'required|string|max:255',
        //     'email_addresses' => 'required|string',
        //     'reminder_period' => 'required|integer|in:7,14,30,60,90',
        //     'daily_reminder' => 'boolean',
        //     'disabled' => 'boolean',
        //     'email_subject' => 'nullable|string|max:255',
        //     'cc' => 'nullable|string|max:255',
        //     'bcc' => 'nullable|string|max:255',
        //     'email_body' => 'nullable|string',
        //     'notes' => 'nullable|string',
        // ]);

        // if ($validator->fails()) {
        //     return redirect()->back()
        //         ->withErrors($validator)
        //         ->withInput();
        // }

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

        return redirect()->route('admin.license-approvals.index')->with('success', 'License approval updated successfully');
    }

    /**
     * Remove the specified license approval from storage.
     */
    public function destroy($id)
    {
        $licenseApproval = LicenseApprovalEmailNotifi::findOrFail($id);
        $licenseApproval->delete();

        return redirect()->route('admin.license-approvals.index')->with('success', 'License approval deleted successfully');
    }
}
