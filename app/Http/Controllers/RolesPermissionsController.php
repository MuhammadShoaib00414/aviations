<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Permissions;
use Illuminate\Http\Request;
use App\Models\RolesPermission;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Config;
use Spatie\Permission\Models\Permission;

class RolesPermissionsController extends Controller
{
    // Display the list of roles and their permissions
    public function index()
    {
        // ::with('role', 'permission')->
        $roles = Role::all();
        return view('pages.apps.roles.index', compact('roles'));
    }


    public function create()
    {
        $permissionsByModule = $this->permissionsByModule();
        return view('pages.apps.roles.add-role', compact( 'permissionsByModule'));
    }

    // Store a new role-permission assignment
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
        ]);

        $role = Role::create(['name' => $request->input('name')]);
        $role->syncPermissions($request->input('permissions'));
        if($role)
        {
            return redirect()->back()->with('success', 'Role permission assigned successfully');
        } else {
            return redirect()->back()->with('success', 'Role not assigned something went wrong');
        }
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $role = Role::find($id);
        $permissionsByModule = $this->permissionsByModule();
        return view('pages.apps.roles.edit',compact('role', 'permissionsByModule'));
    }

    // Update a role-permission assignment
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                Rule::unique('roles')->ignore($id),
            ]
        ]);
    
        $role = Role::findOrFail($id);
        $role->update(['name' => $request->input('name')]);
    
        $syncStatus = $role->syncPermissions($request->input('permissions', [])); // Sync permissions
    
        return redirect()->back()->with(
            'success', 
            $syncStatus ? 'Role permission updated successfully' : 'Role not updated! Something went wrong'
        );
    }
    

    // Delete a role-permission assignment
    public function destroy($id)
    {
        $role = Role::with('permissions')->find($id);

        if ($role) {
            if ($role->permissions) {
                $role->revokePermissionTo($role->permissions);
            }
            $role->delete();
        }

        return redirect()->back()->with('success', 'Role permission deleted successfully');
    }

    private function permissionsByModule(){
        
        $modules = Config::get('role.modules'); // List of modules
        // dd($modules);
        $permissionsByModule = [];
        foreach ($modules as $module => $permissions) {
            foreach($permissions as $subModule)
            {  
                $permissionsByModule[$module][$subModule] = Permission::where('name', 'like', "{$subModule}.%")->get();
            }
        }
        return $permissionsByModule;
    }
}
