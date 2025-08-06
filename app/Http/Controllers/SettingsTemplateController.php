<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use App\Models\SettingsTemplate;
use App\Models\ClientConfiguration;
use App\Models\Module;
use Spatie\Permission\Models\Role as ModelsRole;

class SettingsTemplateController extends Controller
{
    public function index(Request $request)
    {
        // Save User Page Activity
        $module = Module::where('name', 'Setting')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);


        $templates = SettingsTemplate::with('role')->latest()->get();
        $logo = ClientConfiguration::first();
        return view('pages.apps.settings.index', [
            'templates' => $templates,
            'logo' => $logo,
        ]);
    }

    public function create(Request $request)
    {

        // Get used role IDs
        $usedRoleIds = SettingsTemplate::pluck('role_id')->toArray();
        $filteredRoles = ModelsRole::whereNotNull('role_level')->get()->map(function ($role) use ($usedRoleIds) {
            // Add a property to check if role is used
            $role->has_template = in_array($role->id, $usedRoleIds);
            return $role;
        });

        // Save User Page Activity
        $module = Module::where('name', 'Setting')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'Create',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        // Filter roles as before, but keep all roles
        // $filteredRoles = $roles->filter(function ($role) {
        //     return !preg_match('/ [A-Za-z]+ [A-Za-z]+$/', $role->name) && $role->name !== 'Super Admin';
        // });

        $sections = [
            ['title' => 'Safety & Security', 'key' => 'safety_security'],
            ['title' => 'Read & Sign', 'key' => 'read_sign'],
            ['title' => 'Licenses & Approvals', 'key' => 'license_approval'],
            ['title' => 'OTP By Station', 'key' => 'otp_station'],
            ['title' => 'Attendance', 'key' => 'attendance'],
            ['title' => 'OTP By Airline - Departure', 'key' => 'otp_airline_departure'],
            ['title' => 'Total Searched Flights', 'key' => 'total_searched_flights'],
            ['title' => 'Current Affairs', 'key' => 'current_affairs'],
            ['title' => 'Quick Links', 'key' => 'quick_links'],
            ['title' => 'Today Tasks', 'key' => 'today_tasks'],
            ['title' => 'Today Announcement', 'key' => 'today_announcement'],
            ['title' => 'Calender', 'key' => 'calender'],
            ['title' => 'My Leaves', 'key' => 'my_leaves'],
            ['title' => 'Upcoming Holidays', 'key' => 'upcoming_holidays'],
            ['title' => 'On-Time Performance (OTP)', 'key' => 'OTP'],
        ];

        return view('pages.apps.settings.create', [
            'roles' => $filteredRoles,
            'sections' => $sections
        ]);
    }

    public function store(Request $request)
    {
        // Check if template already exists for this role
        $existingTemplate = SettingsTemplate::where('role_id', $request->role_id)->first();
        if ($existingTemplate) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'A template already exists for this role.');
        }

        $validatedData = $request->validate([
            'template_name' => 'required|string|max:255',
            'role_id' => 'required|exists:roles,id',
            'sections' => 'array',
            'logout_time' => 'required|integer'
        ]);

        $templateSections = collect($request->input('sections', []))->map(function ($section) {
            return [
                'title' => $section['title'] ?? '',
                'status' => $section['status'] ?? false,
                'position' => $section['position'] ?? null
            ];
        })->toArray();

        $settingsTemplate = SettingsTemplate::create([
            'template_name' => $validatedData['template_name'],
            'role_id' => $validatedData['role_id'],
            'template_sections' => $templateSections,
            'logout_time' => $validatedData['logout_time']
        ]);

        // Save User Activity Here
        $Role = $validatedData['role_id'] ? ModelsRole::where('id', $validatedData['role_id'])->first() : null;

        $CreatedValue = [
            ['key' => 'Template Name', 'value' =>  $validatedData['template_name'] ? $validatedData['template_name'] : 'N/A'],
            ['key' => 'Role', 'value' =>  $Role != null ? ucwords($Role->name)  : 'N/A'],
        ];

        $sections = $request->input('sections', []);
        foreach ($sections as $section) {
            $statusValue = 'No';

            if (isset($section['status']) && $section['status'] == '1') {
                $statusValue = 'Yes';
            }

            $CreatedValue[] = [
                'key' => ucwords($section['title']),
                'value' => $statusValue
            ];
        }

        $CreatedValue[] = ['key' => 'Logout Time', 'value' => $validatedData['logout_time'] ? $validatedData['logout_time'] . ' Min'  : 'N/A'];




        $module = Module::where('name', 'Main Dashboard')->first();



        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  $validatedData['template_name'] ? $validatedData['template_name'] : '',
            ]
        );


        return redirect()->route('admin.settings.index')
            ->with('success', 'Template created');
    }

    public function edit($id, Request $request)
    {
        $template = SettingsTemplate::findOrFail($id);

        // $roles = ModelsRole::all();

        // Save User Page Activity
        $module = Module::where('name', 'Setting')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'Edit',
            'ipAddress' => $request->ip(),
            'path' => 'setting/' . ($template != null ? $template->template_name : '') . '/edit',
        ]);



        // Get used role IDs
        $usedRoleIds = SettingsTemplate::pluck('role_id')->toArray();
        $filteredRoles = ModelsRole::whereNotNull('role_level')->get()->map(function ($role) use ($usedRoleIds) {
            // Add a property to check if role is used
            $role->has_template = in_array($role->id, $usedRoleIds);
            return $role;
        });

        // Filter roles and mark used ones
        // $filteredRoles = $roles->filter(function ($role) {
        //     return !preg_match('/ [A-Za-z]+ [A-Za-z]+$/', $role->name) && $role->name !== 'Super Admin';
        // })->map(function($role) use ($usedRoleIds) {
        //     $role->has_template = in_array($role->id, $usedRoleIds);
        //     return $role;
        // });

        $sections = [
            ['title' => 'Safety & Security', 'key' => 'safety_security'],
            ['title' => 'Read & Sign', 'key' => 'read_sign'],
            ['title' => 'Licenses & Approvals', 'key' => 'license_approval'],
            ['title' => 'OTP By Station', 'key' => 'otp_station'],
            ['title' => 'Attendance', 'key' => 'attendance'],
            ['title' => 'OTP By Airline - Departure', 'key' => 'otp_airline_departure'],
            ['title' => 'Total Searched Flights', 'key' => 'total_searched_flights'],
            ['title' => 'Current Affairs', 'key' => 'current_affairs'],
            ['title' => 'Quick Links', 'key' => 'quick_links'],
            ['title' => 'Today Tasks', 'key' => 'today_tasks'],
            ['title' => 'Today Announcement', 'key' => 'today_announcement'],
            ['title' => 'Calender', 'key' => 'calender'],
            ['title' => 'My Leaves', 'key' => 'my_leaves'],
            ['title' => 'Upcoming Holidays', 'key' => 'upcoming_holidays'],
            ['title' => 'On-Time Performance (OTP)', 'key' => 'OTP'],
        ];

        return view('pages.apps.settings.edit', [
            'template' => $template,
            'roles' => $filteredRoles,
            'sections' => $sections
        ]);
    }


    public function destroy($id)
    {
        $template = SettingsTemplate::findOrFail($id);

        // Save User Activity Here

        $module = Module::where('name', 'Main Dashboard')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' =>  $template != null ? ucwords($template->template_name) : '',
            ]
        );

        $template->delete();

        return redirect()->route('admin.settings.index')->with('success', 'Template deleted');
    }

    public function update(Request $request, $id)
    {
        $template = SettingsTemplate::findOrFail($id);

        $validatedData = $request->validate([
            'template_name' => 'required|string|max:255',
            'role_id' => 'required|exists:roles,id',
            'sections' => 'array',
            'logout_time' => 'required|integer'

        ]);

        $templateSections = collect($request->input('sections', []))->map(function ($section) {
            return [
                'title' => $section['title'] ?? '',
                'status' => $section['status'] ?? false,
                'position' => $section['position'] ?? null
            ];
        })->toArray();

        // Save User Activity Here


        $OldRole = $template != null ? ModelsRole::where('id', $template->role_id)->first() : null;
        $oldValues = [
            'Template Name' => $template != null ? ucwords($template->template_name) : 'N/A',
            'Role' => $OldRole != null ? ucwords($OldRole->name)  : 'N/A',
        ];



        foreach ($template->template_sections as $section) {
            $statusValue = 'No';

            if (isset($section['status']) && $section['status'] == '1') {
                $statusValue = 'Yes';
            }



            $oldValues[ucwords($section['title'])] =
                $statusValue;
        }

        $oldValues['Logout Time'] = $template != null ? $template->logout_time . ' Min' : 'N/A';



        $NewRole = $validatedData['role_id'] ? ModelsRole::where('id', $validatedData['role_id'])->first() : null;
        $newValues = [
            'Template Name' => $validatedData['template_name']  ? ucwords($validatedData['template_name']) : 'N/A',
            'Role' => $NewRole != null ? ucwords($NewRole->name)  : 'N/A',
        ];

        $sections = $request->input('sections', []);
        foreach ($sections as $section) {
            $statusValue = 'No';

            if (isset($section['status']) && $section['status'] == '1') {
                $statusValue = 'Yes';
            }

            $newValues[ucwords($section['title'])] = $statusValue;
        }


        $newValues['Logout Time'] = $validatedData['logout_time'] ? $validatedData['logout_time'] . ' Min' : 'N/A';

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
            $module = Module::where('name', 'Main Dashboard')->first();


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
                    'name' => $validatedData['template_name']  ? ucwords($validatedData['template_name']) : '',
                ]
            );
        }

        $template->update([
            'template_name' => $validatedData['template_name'],
            'role_id' => $validatedData['role_id'],
            'template_sections' => $templateSections,
            'logout_time' => $validatedData['logout_time']
        ]);

        return redirect()->route('admin.settings.index')->with('success', 'Template updated');
    }
}
