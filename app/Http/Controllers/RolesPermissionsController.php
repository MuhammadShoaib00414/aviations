<?php

namespace App\Http\Controllers;

use App\Models\Module;
// use App\Models\Permissions;
use Illuminate\Http\Request;
// use App\Models\RolesPermission;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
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
        $modules = Module::with('childModules')->where('parent_id', 0)->get();
        $permissionsByModule = [];

        foreach ($modules as $module) {
            $records    =   [
                "name"          =>  $module->name,
                "permission_id" =>  $module->permission ? $module->permission->id : "",
                "row_span"      =>  1,
            ];

            foreach ($module->childModules as $child) {

                $subLinks = [];
                $row_span = 0;
                if (count($child->childModules) > 0) {
                    foreach ($child->childModules as $child1) {
                        $permissions    =   [];
                        if (isset($child1->permissions) && count($child1->permissions) > 0) {
                            $actions = ['Create', 'View', 'Delete', 'Edit'];
                            foreach ($child1->permissions as $permission) {
                                if (preg_match('/\b(Create|View|Delete|Edit)$/', $permission->name, $matches)) {
                                    $permissions[] = [
                                        'permission_id' => $permission->id,
                                        'name' => $matches[1],
                                    ];
                                }
                            }
                        }
                        $row_span += 1;
                        $records['row_span'] += 1;
                        $subLinks[]  =   [
                            "name"          =>  $child1->name,
                            "permission_id" =>  $child1->permission ? $child1->permission->id : "",
                            "children"      =>  $permissions,
                        ];
                    }
                } else {
                    $permissions    =   [];
                    if (isset($child->permissions) && count($child->permissions) > 0) {
                        $actions = ['Create', 'View', 'Delete', 'Edit'];
                        foreach ($child->permissions as $permission) {
                            if (preg_match('/\b(Create|View|Delete|Edit)$/', $permission->name, $matches)) {
                                $permissions[] = [
                                    'permission_id' => $permission->id,
                                    'name' => $matches[1],
                                ];
                            }
                        }
                    }
                    $row_span += 1;
                    $subLinks[]  =   [
                        "name"          =>  "",
                        "permission_id" =>  "",
                        "children"      =>  $permissions,
                    ];
                }

                $records['children'][] = [
                    "name"          =>  $child->name,
                    "permission_id" =>  $child->permission ? $child->permission->id : "",
                    "children"      =>  $subLinks,
                    "row_span"      =>  $row_span,
                ];

            }

            $permissionsByModule[] = $records;
        }
            // dd($permissionsByModule);
        return view('pages.apps.roles.add-role', compact('permissionsByModule'));
        dd($permissionsByModule);
        function buildModuleHierarchy($module) {
            $data = [
                'id' => $module->id,
                'name' => $module->name,
                'permission_id' => $module->permission ? $module->permission->id : "",
                'children' => [],
                'row_span' => 0,  // Initialize row span
            ];

            foreach ($module->childModules as $child) {
                $childData = buildModuleHierarchy($child);
                $data['children'][] = $childData;
                $data['row_span'] += $childData['row_span']; // Accumulate child row spans
            }

            // If no children, check for permissions and add them
            if (empty($data['children']) && isset($module->permissions) && count($module->permissions) > 0) {
                $actions = ['Create', 'View', 'Delete', 'Edit'];
                foreach ($module->permissions as $permission) {
                    if (preg_match('/\b(Create|View|Delete|Edit)$/', $permission->name, $matches)) {
                        $data['children'][] = [
                            'permission_id' => $permission->id,
                            'name' => $permission->name,
                            'display_name' => $matches[1],
                            // 'row_span' => 1  // Each permission counts as 1 row
                        ];
                        // $data['row_span']++;  // Increment row span for each permission
                    }
                }
            }

            // If no children and no permissions, set row span to 1 (for the module itself)
            if ($data['row_span'] === 0) {
                $data['row_span'] = 1;
            }

            return $data;
        }

        foreach ($modules as $module) {
            // dd(buildModuleHierarchy($module));
            $permissionsByModule[] = buildModuleHierarchy($module);
        }
        // die();
        // dd($permissionsByModule);
        return view('pages.apps.roles.add-role', compact('permissionsByModule'));
    }

    // Store a new role-permission assignment
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
        ]);

        $role = Role::create(['name' => $request->input('name')]);
        $role->syncPermissions($request->input('permissions'));
        if ($role) {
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
        // $permissionsByModule = $this->permissionsByModule();
        $modules = Module::with('childModules')->where('parent_id', 0)->get();
        $permissionsByModule = [];

        foreach ($modules as $module) {
            $records    =   [
                "name"          =>  $module->name,
                "permission_id" =>  $module->permission ? $module->permission->id : "",
                "row_span"      =>  1,
            ];

            foreach ($module->childModules as $child) {

                $subLinks = [];
                $row_span = 0;
                if (count($child->childModules) > 0) {
                    foreach ($child->childModules as $child1) {
                        $permissions    =   [];
                        if (isset($child1->permissions) && count($child1->permissions) > 0) {
                            $actions = ['Create', 'View', 'Delete', 'Edit'];
                            foreach ($child1->permissions as $permission) {
                                if (preg_match('/\b(Create|View|Delete|Edit)$/', $permission->name, $matches)) {
                                    $permissions[] = [
                                        'permission_id' => $permission->id,
                                        'name' => $matches[1],
                                    ];
                                }
                            }
                        }
                        $row_span += 1;
                        $records['row_span'] += 1;
                        $subLinks[]  =   [
                            "name"          =>  $child1->name,
                            "permission_id" =>  $child1->permission ? $child1->permission->id : "",
                            "children"      =>  $permissions,
                        ];
                    }
                } else {
                    $permissions    =   [];
                    if (isset($child->permissions) && count($child->permissions) > 0) {
                        $actions = ['Create', 'View', 'Delete', 'Edit'];
                        foreach ($child->permissions as $permission) {
                            if (preg_match('/\b(Create|View|Delete|Edit)$/', $permission->name, $matches)) {
                                $permissions[] = [
                                    'permission_id' => $permission->id,
                                    'name' => $matches[1],
                                ];
                            }
                        }
                    }
                    $row_span += 1;
                    $subLinks[]  =   [
                        "name"          =>  "",
                        "permission_id" =>  "",
                        "children"      =>  $permissions,
                    ];
                }

                $records['children'][] = [
                    "name"          =>  $child->name,
                    "permission_id" =>  $child->permission ? $child->permission->id : "",
                    "children"      =>  $subLinks,
                    "row_span"      =>  $row_span,
                ];

            }

            $permissionsByModule[] = $records;
        }
        $role_has_permissions = DB::table('role_has_permissions')->where('role_id', $role->id)->pluck('permission_id')->toArray();
       
        // return view('pages.apps.roles.add-role', compact('permissionsByModule'));
        return view('pages.apps.roles.edit', compact('role', 'permissionsByModule','role_has_permissions'));
    }

    // Update a role-permission assignment
    public function update(Request $request, $id)
    {
        // dd($id, $request->all());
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

    // private function permissionsByModule(){

    //     $modules = Config::get('role.modules'); // List of modules
    //     // dd($modules);
    //     $permissionsByModule = [];
    //     foreach ($modules as $module => $permissions) {
    //         foreach($permissions as $subModule)
    //         {  
    //             $permissionsByModule[$module][$subModule] = Permission::where('name', 'like', "{$subModule}.%")->get();
    //         }
    //     }
    //     return $permissionsByModule;
    // }

    private function permissionsByModule()
    {
        $modules = Module::with('childModules')->where('parent_id', 0)->get();

        $permissionsByModule = [];
        function buildModuleHierarchy($module)
        {
            $data = [
                'id' => $module->id,
                'name' => $module->name,
                'permission_id' => $module->permission ? $module->permission->id : "",
                'children' => [],
            ];

            foreach ($module->childModules as $child) {
                $data['children'][] = buildModuleHierarchy($child);
            }

            if (count($data['children']) < 1) {
                if (isset($module->permissions) && count($module->permissions) > 0) {
                    $actions = ['Create', 'View', 'Delete', 'Edit'];
                    foreach ($module->permissions as $key => $permission) {
                        if (preg_match('/\b(Create|View|Delete|Edit)$/', $permission->name, $matches)) {
                            $data['children'][] = [
                                'permission_id' => $permission->id,
                                'name' => $permission->name,
                                'display_name' => $matches[1]
                            ];
                        }
                    }
                }
            }

            return $data;
        }
        foreach ($modules as $module) {
            $permissionsByModule[] = buildModuleHierarchy($module);
        }

        return $permissionsByModule;

    }
}
