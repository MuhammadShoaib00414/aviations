<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use App\Models\SettingsTemplate;
use App\Models\ClientConfiguration;
use App\Models\company_dayoff_settings;
use App\Models\HRM\Employee;
use App\Models\Module;
use App\Models\User;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role as ModelsRole;
use Spatie\Permission\Models\Permission;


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

        $permissionData = $this->clientPermission();

        $query = SettingsTemplate::with('role')->latest();
//        dd($query);

        $user = Auth::user();
        $isSystemAdmin = $user && $user->roles()->where('name', 'like', 'System Admin%')->exists();


        if (!$isSystemAdmin) {
            $query->whereDoesntHave('role', function ($q) {
                $q->where('name', 'System Admin');
            });
        }

        $templates = $query->get();

        $logo_test = ClientConfiguration::first();
        $logo = $logo_test ?? null;


        $dayOffSetting = company_dayoff_settings::getSettings();


        return view('pages.apps.settings.index', [
            'templates' => $templates,
            'logo' => $logo,
            'permissionData' => $permissionData,
            'dayOffSetting' => $dayOffSetting,
        ]);
    }

    protected function clientPermission()
    {
        $role = ModelsRole::where('role_level', 12)->first();
        $user = User::where('user_type', 'client_user')->first();
        $employee = null;
        if ($user) {
            $employee = Employee::where('user_id', $user->id)->first();
        }



        $role_has_permissions = $role != null ? DB::table('role_has_permissions')->where('role_id', $role->id)->pluck('permission_id')->toArray() : [];

        $modules = Module::with('childModules')->where('parent_id', 0)->get();
        $permissionsByModule = [];

        foreach ($modules as $module) {
            $moduleRow = [
                "name"          => $module->name,
                "permission_id" => $module->permission ? $module->permission->id : "",
                "row_span"      => 0,
            ];

            $childrenLinks = [];
            foreach ($module->childModules as $child) {
                $subLinks   =   [];
                $childRowSpan = 0;
                $subLinks1  =   [];
                if ($child->childModules->isNotEmpty()) {
                    foreach ($child->childModules as $child1) {
                        $subLinks1 = [];
                        $child1RowSpan = 0;

                        if ($child1->childModules->isNotEmpty()) {
                            foreach ($child1->childModules as $child2) {
                                $permissions = [];
                                foreach ($child2->permissions as $permission) {
                                    if (preg_match('/\b(Create|View|Delete|Edit)\b$/', $permission->name, $matches)) {
                                        $permissions[] = [
                                            'permission_id' => $permission->id,
                                            'name'          => $matches[1],
                                        ];
                                    }
                                }

                                $subLinks1[] = [
                                    "name"          => $child2->name,
                                    "permission_id" => $child2->permission ? $child2->permission->id : "",
                                    "children"      => $permissions,
                                    "row_span"      => 1, // Each child2 counts as 1 row span
                                ];
                                $child1RowSpan += 1;
                            }
                        } else {
                            $permissions = [];
                            foreach ($child1->permissions as $permission) {
                                if (preg_match('/\b(Create|View|Delete|Edit)\b$/', $permission->name, $matches)) {
                                    $permissions[] = [
                                        'permission_id' => $permission->id,
                                        'name'          => $matches[1],
                                    ];
                                }
                            }

                            $subLinks1[] = [
                                "name"          => "",
                                "permission_id" => "",
                                "children"      => $permissions,
                                "row_span"      => 1,
                            ];
                            $child1RowSpan += 1;
                        }

                        $subLinks[] = [
                            "name"          => $child1->name,
                            "permission_id" => $child1->permission ? $child1->permission->id : "",
                            "children"      => $subLinks1,
                            "row_span"      => $child1RowSpan,
                        ];
                        $childRowSpan += $child1RowSpan;
                    }
                } else {
                    $permissions = [];
                    foreach ($child->permissions as $permission) {
                        if (preg_match('/\b(Create|View|Delete|Edit)\b$/', $permission->name, $matches)) {
                            $permissions[] = [
                                'permission_id' => $permission->id,
                                'name'          => $matches[1],
                            ];
                        }
                    }

                    $subLinks1[] = [
                        "name"          => "",
                        "permission_id" => "",
                        "children"      => $permissions,
                        "row_span"      => 1,
                    ];

                    $subLinks[] = [
                        "name"          => "",
                        "permission_id" => "",
                        "children"      => $subLinks1,
                        "row_span"      => 1,
                    ];

                    $childRowSpan = 1;
                }

                $childrenLinks[] = [
                    "name"          => $child->name,
                    "permission_id" => $child->permission ? $child->permission->id : "",
                    "children"      => $subLinks,
                    "row_span"      => $childRowSpan,
                ];
                $moduleRow['row_span'] += $childRowSpan;
            }

            $moduleRow['children'] = $childrenLinks;
            $permissionsByModule[] = $moduleRow;
        }

        return [
            'employee' => $employee,
            'role' => $role,
            'permissionsByModule' => $permissionsByModule,
            'role_has_permissions' => $role_has_permissions,
        ];
    }

    public function StoreClientPermission(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'name' => 'required|min:2',
            'user_name' => 'required|min:2',
            'user_email' => 'required|email',
        ]);

        if ($validation->fails()) {
            $firstErrorMessage = $validation->errors()->first();
            Flasher::addError($firstErrorMessage);
            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
                'errors' => $validation->errors(),
            ]);
        }

        $AlreadyExistEmail = User::where('email', $request->user_email)->whereNull('user_type')->first();

        if ($AlreadyExistEmail) {
            Flasher::addError('This email already exists. Please use a different email address.');
            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
            ]);
        }


        $NewUser = User::where('email', $request->user_email)->first();

        if ($NewUser == null && !$request->filled('password')) {
            Flasher::addError('Password Field is Required.');
            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
            ]);
        }

        if ($request->filled('password') && strlen($request->input('password')) < 6) {
            Flasher::addError('Password field  must be at least 6 characters.');
            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
            ]);
        }


        // Step 1 Create Client Role And Assigned Permission

        $oldClientRoles = ModelsRole::where('role_level', 12)->where('name', '!=', $request->input('name'))->get();

        if (!empty($oldClientRoles)) {

            foreach ($oldClientRoles as $oldRole) {


                if ($oldRole) {
                    if ($oldRole->permissions) {
                        $oldRole->revokePermissionTo($oldRole->permissions);
                    }
                    $oldRole->delete();
                }
            }
        }

        $oldUser = User::where('user_type', 'client_user')->where('email', '!=', $request->input('user_email'))->first();
        if ($oldUser) {
            $oldEmployee = Employee::where('user_id', $oldUser->id)->first();
            $oldEmployee?->forceDelete();
            $oldUser?->forceDelete();
        }

        $role = ModelsRole::updateOrCreate([
            'name' => $request->input('name'),
        ], [

            'role_level' => 12,
        ]);

        $role->syncPermissions($request->input('permissions'));


        // Step 2 Set Permission Is Show to 1

        $permissionIds = $request->input('permissions', []);
        Permission::whereIn('id', $permissionIds)->update(['is_show' => 1]);
        Permission::whereNotIn('id', $permissionIds)->update(['is_show' => 0]);
        // Step 3 Create Client User

        $userData = [
            'name' => $request->input('user_name'),
            'type' => $role->name,
            'user_type' => 'client_user',
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->input('password'));
        }

        $user = User::updateOrCreate(
            ['email' => $request->user_email],
            $userData
        );

        $employeeData = [
            'name' => $request->input('user_name'),
            'first_name' => $request->input('user_name'),
            'user_id' => $user->id,
            'created_by' => Auth::user()->id

        ];

        if ($request->filled('password')) {
            $employeeData['password'] = Hash::make($request->input('password'));
        }


        $employee = Employee::updateOrCreate(
            ['email' => $request->user_email],
            $employeeData
        );

        // Step 4 Assigned Role to Client User


        $user->syncRoles([$role->name]);

        Flasher::addSuccess('Permission assigned');
        return response()->json([
            'success' => true,
            'flasher' => Flasher::render(),
        ]);
    }

    public function create(Request $request)
    {

        // Get used role IDs
        $usedRoleIds = SettingsTemplate::pluck('role_id')->toArray();
        $filteredRoles = ModelsRole::whereNotNull('role_level');

        $user = Auth::user();
        $isSystemAdmin = $user && $user->roles()->where('name', 'like', 'System Admin%')->exists();
        if (!$isSystemAdmin) {
            $filteredRoles->where('name', '!=', 'System Admin');
        }

        $filteredRoles = $filteredRoles->get()->map(function ($role) use ($usedRoleIds) {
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
        $filteredRoles = ModelsRole::whereNotNull('role_level');

        $user = Auth::user();
        $isSystemAdmin = $user && $user->roles()->where('name', 'like', 'System Admin%')->exists();
        if (!$isSystemAdmin) {
            $filteredRoles->where('name', '!=', 'System Admin');
        }

        $filteredRoles = $filteredRoles->get()->map(function ($role) use ($usedRoleIds) {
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
