<?php

namespace App\Http\Controllers\Apps;

use App\DataTables\UsersDataTable;
use App\Http\Controllers\Controller;
use App\Models\HRM\Employee;
// use App\Models\Role;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password; // Add this at the top if not included
use Illuminate\Support\Facades\Mail;     // For sending email
use App\Mail\ResetPasswordEmail;
use App\Models\Module;
use Flasher\Laravel\Facade\Flasher;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role as ModelsRole;

class UserManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(UsersDataTable $dataTable)
    {
        return $dataTable->render('pages.apps.user-management.users.list');
    }

    public function userAdminList()
    {
        $roles = ModelsRole::all();
        $employees = Employee::with('staffcompany')->with(['branch', 'department', 'designation', 'user'])->get();






        return view('pages.apps.user-management.users.list', compact('employees', 'roles'));
    }
    // Add this method to your UserManagementController
    public function getRolePermissions(Request $request)
    {
        $roleId = $request->role_id;

        // Find the role and its permissions
        $role = Role::find($roleId);
        $role_has_permissions = DB::table('role_has_permissions')
            ->where('role_id', $role->id)
            ->pluck('permission_id')
            ->toArray();

        // Build the permissionsByModule structure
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
                $subLinks = [];
                $childRowSpan = 0;
                $subLinks1 = [];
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
                                    "row_span"      => 1,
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

        return response()->json([
            'success' => true,
            'permissionsByModule' => $permissionsByModule,
            'role_has_permissions' => $role_has_permissions,
        ]);
    }






    public function updateUserType(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $selectedAction = $request->input('action');
    
        if ($selectedAction === 'Reset password') {
            $user = $employee->user;
    
            // Generate password reset token and URL
            $token = Password::createToken($user);
            $resetLink = url('/password/reset', $token);
    
            // Send email with reset link
            Mail::to($user->email)->send(new ResetPasswordEmail($user, $resetLink));
    
            Flasher::addSuccess('Password reset email has been sent.');
    
            return response()->json(['success' => true, 'flash' => true]);
        }
    
        if ($selectedAction === 'Delete session') {
            $user = $employee->user;
    
            DB::table('sessions')->where('user_id', $user->id)->delete();
    
            Flasher::addSuccess('User has been logged out from all sessions.');
    
            return response()->json(['success' => true, 'flash' => true]);
        }
    
        if ($selectedAction === 'Block IP') {
            $user = $employee->user;
            $userIp = $request->ip();
    
            DB::table('blocked_ips')->insert([
                'ip_address' => $userIp,
                'user_id' => $user->id,
                'reason' => 'Blocked by admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    
            Flasher::addSuccess('User IP has been blocked.');
    
            return response()->json(['success' => true, 'flash' => true]);
        }
    
        if ($selectedAction === 'Delete staff') {
            $employee->is_active = 0;
            $employee->save();
            Flasher::addSuccess('Employee status set to inactive.');
    
            return response()->json(['success' => true, 'flash' => true]);
        }
    
        if ($selectedAction === 'Activate staff') {
            $employee->is_active = 1;
            $employee->save();
            Flasher::addSuccess('Employee status set to active.');
    
            return response()->json(['success' => true, 'flash' => true]);
        }
    
        if ($selectedAction === 'Permanent delete staff') {
            $employee->delete();
            Flasher::addSuccess('Employee permanently deleted.');
    
            return response()->json(['success' => true, 'flash' => true]);
        }
    
        // Handle privilege assignment and dynamic role creation
        $role_id = $request->input('privilege');
        $newRoleName = $request->input('new_role_name'); // New role name dynamically generated from JS
        $user = $employee->user;
    
        if (!empty($newRoleName)) {
            // Check if the new role exists, create it if it doesn't
            $role = Role::firstOrCreate(['name' => $newRoleName]);
    
            // Optionally sync permissions (if provided)
            if ($request->has('permissions')) {
                $role->syncPermissions($request->input('permissions'));
            }
        } else {
            $role = Role::find($role_id);
        }
    
        if (!empty($role)) {
            // Save the role's name in the user's `type` field
            $user->type = $role->name;
            $user->assignRole($role->name);
            $user->save();
        }
    
        Flasher::addSuccess('User type updated successfully.');
    
        return response()->json(['success' => true, 'flash' => true]);
    }
    


    public function viewUserLog($userId)
    {
        $logs = DB::table('user_logs')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.user-logs', compact('logs'));
    }




    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('pages.apps.user-management.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }

    public function profile()
    {
        $user = auth()->user();
        return view('pages.apps.user-management.profile', compact('user'));
    }
}
