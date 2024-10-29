<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Module;
use App\Models\Permissions;
use Illuminate\Http\Request;
use App\Models\RolesPermission;
use Illuminate\Support\Facades\Config;
use Spatie\Permission\Models\Permission;

class RolesPermissionsController extends Controller
{
    // Display the list of roles and their permissions
    public function index()
    {
        // ::with('role', 'permission')->
        $rolesPermissions = Permissions::get();
        return view('pages.apps.roles.index', compact('rolesPermissions'));
    }


    public function create()
    {
        $modules = Config::get('role.modules'); // List of modules
        $permissionsByModule = [];
        foreach ($modules as $module => $permissions) {
            foreach($permissions as $subModule)
            {  
                $permissionsByModule[$module][$subModule] = Permission::where('name', 'like', "{$subModule}.%")->get();
            }
        }
        $rolesPermissions = Module::with('children', 'permissions')->where('parent_id', 0)->get();
        
// dd($rolesPermissions);
    // return view('permissions.index', compact('modules'));
        // $rolesPermissions = Permissions::get();
        return view('pages.apps.roles.add-role', compact('rolesPermissions', 'permissionsByModule'));
    }

    // Store a new role-permission assignment
    public function store(Request $request)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'permission_id' => 'required|exists:permissions,id',
        ]);

        Permissions::create($request->all());

        return redirect()->back()->with('success', 'Role permission assigned successfully');
    }

    // Update a role-permission assignment
    public function update(Request $request, Permissions $rolesPermission)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'permission_id' => 'required|exists:permissions,id',
        ]);

        $rolesPermission->update($request->all());

        return redirect()->back()->with('success', 'Role permission updated successfully');
    }

    // Delete a role-permission assignment
    public function destroy(Permissions $rolesPermission)
    {
        $rolesPermission->delete();

        return redirect()->back()->with('success', 'Role permission deleted successfully');
    }
}
