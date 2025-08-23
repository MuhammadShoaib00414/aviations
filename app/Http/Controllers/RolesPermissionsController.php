<?php

namespace App\Http\Controllers;

use App\Models\HRM\Employee;
use App\Models\Module;
// use App\Models\Permissions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// use App\Models\RolesPermission;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class RolesPermissionsController extends Controller
{
    // Display the list of roles and their permissions
    public function index(Request $request)
    {


        // ::with('role', 'permission')->
        $roles = Role::whereNotNull('role_level');

        $user = Auth::user();
        $isSystemAdmin = $user && $user->roles()->where('name', 'like', 'System Admin%')->exists();
        if (!$isSystemAdmin) {
            $roles->where('name', '!=', 'System Admin');
        }

        $roles = $roles->get();
        // $roles = ModelsRole::all();
        $employees = Employee::with('staffcompany')
            ->with(['branch', 'department', 'designation', 'user'])
            ->get();

        // Save User Page Activity
        $module = Module::where('name', 'Roles & Permissions')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        // $roles = $roles_all->filter(function ($role) {
        //     return preg_match('/^[^\s]+\s[^\s]+\s[^\s]+$/u', $role->name) || preg_match('/ [A-Za-z]+ [A-Za-z]+$/', $role->name) ||
        //         preg_match('/^.*\s([A-Za-zÃ¶Ã¤Ã¼ÃŸÃ–Ã„Ãœ]+\s[A-Za-zÃ¶Ã¤Ã¼ÃŸÃ–Ã„Ãœ]+)$/u', $role->name) ||
        //         $role->name === 'Super Admin';
        // });


        return view('pages.apps.roles.index', compact('roles'));
    }


    public function create(Request $request)
    {


        // $role = Role::findByName('admin');
        // $permissions = $role->permissions;

        // // If you want to get just the permission names
        // $permissionNames = $role->permissions->pluck('name');

        // // Displaying permissions
        // dd($permissionNames);

        $modules = Module::with('childModules')->where('parent_id', 0)->get();
        $permissionsByModule = [];

        // Save User Page Activity
        $module = Module::where('name', 'Roles & Permissions')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'Create',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        // foreach ($modules as $module) {
        //     $moduleRow = [
        //         "name"          => $module->name,
        //         "permission_id" => $module->permission ? $module->permission->id : "",
        //         "row_span"      => 0,
        //     ];

        //     $childrenLinks = [];
        //     foreach ($module->childModules as $child) {
        //         $subLinks   =   [];
        //         $childRowSpan = 0;
        //         $subLinks1  =   [];
        //         if ($child->childModules->isNotEmpty()) {
        //             foreach ($child->childModules as $child1) {
        //                 $subLinks1 = [];
        //                 $child1RowSpan = 0;

        //                 if ($child1->childModules->isNotEmpty()) {
        //                     foreach ($child1->childModules as $child2) {
        //                         $permissions = [];
        //                         foreach ($child2->permissions as $permission) {
        //                             if (preg_match('/\b(Create|View|Delete|Edit)\b$/', $permission->name, $matches)) {
        //                                 $permissions[] = [
        //                                     'permission_id' => $permission->id,
        //                                     'name'          => $matches[1],
        //                                 ];
        //                             }
        //                         }

        //                         $subLinks1[] = [
        //                             "name"          => $child2->name,
        //                             "permission_id" => $child2->permission ? $child2->permission->id : "",
        //                             "children"      => $permissions,
        //                             "row_span"      => 1, // Each child2 counts as 1 row span
        //                         ];
        //                         $child1RowSpan += 1;
        //                     }
        //                 } else {
        //                     $permissions = [];
        //                     foreach ($child1->permissions as $permission) {
        //                         if (preg_match('/\b(Create|View|Delete|Edit)\b$/', $permission->name, $matches)) {
        //                             $permissions[] = [
        //                                 'permission_id' => $permission->id,
        //                                 'name'          => $matches[1],
        //                             ];
        //                         }
        //                     }

        //                     $subLinks1[] = [
        //                         "name"          => "",
        //                         "permission_id" => "",
        //                         "children"      => $permissions,
        //                         "row_span"      => 1,
        //                     ];
        //                     $child1RowSpan += 1;
        //                 }

        //                 $subLinks[] = [
        //                     "name"          => $child1->name,
        //                     "permission_id" => $child1->permission ? $child1->permission->id : "",
        //                     "children"      => $subLinks1,
        //                     "row_span"      => $child1RowSpan,
        //                 ];
        //                 $childRowSpan += $child1RowSpan;
        //             }
        //         } else {
        //             $permissions = [];
        //             foreach ($child->permissions as $permission) {
        //                 if (preg_match('/\b(Create|View|Delete|Edit)\b$/', $permission->name, $matches)) {
        //                     $permissions[] = [
        //                         'permission_id' => $permission->id,
        //                         'name'          => $matches[1],
        //                     ];
        //                 }
        //             }

        //             $subLinks1[] = [
        //                 "name"          => "",
        //                 "permission_id" => "",
        //                 "children"      => $permissions,
        //                 "row_span"      => 1,
        //             ];

        //             $subLinks[] = [
        //                 "name"          => "",
        //                 "permission_id" => "",
        //                 "children"      => $subLinks1,
        //                 "row_span"      => 1,
        //             ];

        //             $childRowSpan = 1;
        //         }

        //         $childrenLinks[] = [
        //             "name"          => $child->name,
        //             "permission_id" => $child->permission ? $child->permission->id : "",
        //             "children"      => $subLinks,
        //             "row_span"      => $childRowSpan,
        //         ];
        //         $moduleRow['row_span'] += $childRowSpan;
        //     }

        //     $moduleRow['children'] = $childrenLinks;
        //     $permissionsByModule[] = $moduleRow;
        // }
        foreach ($modules as $module) {
            if (!$module->permission) {
                continue;
            }
            $moduleRow = [
                "name"          => $module->subname,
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
                                    if (!$permission) {
                                        continue;
                                    }
                                    if (preg_match('/\b(Create|View|Delete|Edit)\b$/', $permission->name, $matches)) {
                                        $permissions[] = [
                                            'permission_id' => $permission->id,
                                            'name'          => $matches[1],
                                        ];
                                    }
                                }
                                if (!$child2->permission) {
                                    continue;
                                }
                                $subLinks1[] = [
                                    "name"          => $child2->subname,
                                    "permission_id" => $child2->permission ? $child2->permission->id : "",
                                    "children"      => $permissions,
                                    "row_span"      => 1, // Each child2 counts as 1 row span
                                ];
                                $child1RowSpan += 1;
                            }
                        } else {
                            $permissions = [];
                            foreach ($child1->permissions as $permission) {
                                if (!$permission) {
                                    continue;
                                }
                                if (preg_match('/\b(Create|View|Delete|Edit)\b$/', $permission->name, $matches)) {
                                    $permissions[] = [
                                        'permission_id' => $permission->id,
                                        'name'          => $matches[1],
                                    ];
                                }
                            }
                            if (!$child1->permission) {
                                continue;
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
                            "name"          => $child1->subname,
                            "permission_id" => $child1->permission ? $child1->permission->id : "",
                            "children"      => $subLinks1,
                            "row_span"      => $child1RowSpan,
                        ];
                        $childRowSpan += $child1RowSpan;
                    }
                } else {
                    $permissions = [];
                    foreach ($child->permissions as $permission) {
                        if (!$permission) {
                            continue;
                        }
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
                if (!$child->permission) {
                    continue;
                }
                $childrenLinks[] = [
                    "name"          => $child->subname,
                    "permission_id" => $child->permission ? $child->permission->id : "",
                    "children"      => $subLinks,
                    "row_span"      => $childRowSpan,
                ];
                $moduleRow['row_span'] += $childRowSpan;
            }

            $moduleRow['children'] = $childrenLinks;
            $permissionsByModule[] = $moduleRow;
        }

        // dd($permissionsByModule);
        return view('pages.apps.roles.add-role', compact('permissionsByModule'));
    }

    // Store a new role-permission assignment
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required|unique:roles,name',
            'role_level' => 'required',
        ]);

        // $role = Role::create(['name' => $request->input('name' , 'role_level' => $request->input('role_level')]);
        $role = Role::create([
            'name' => $request->input('name'),
            'role_level' => $request->input('role_level')
        ]);

        $role->syncPermissions($request->input('permissions'));
        if ($role) {
            return redirect()->back()->with('success', 'Role permission assigned');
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
    public function edit($id, Request $request)
    {
        $role = Role::find($id);

        // Save User Page Activity
        $module = Module::where('name', 'Roles & Permissions')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'Edit',
            'ipAddress' => $request->ip(),
            'path' => 'roles/' . ($role != null ? $role->name : '') . '/edit',
        ]);

        $role_has_permissions = DB::table('role_has_permissions')->where('role_id', $role->id)->pluck('permission_id')->toArray();

        $modules = Module::with('childModules')->where('parent_id', 0)->get();
        $permissionsByModule = [];

        foreach ($modules as $module) {
            if (!$module->permission) {
                continue;
            }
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
                                    if (!$permission) {
                                        continue;
                                    }
                                    if (preg_match('/\b(Create|View|Delete|Edit)\b$/', $permission->name, $matches)) {
                                        $permissions[] = [
                                            'permission_id' => $permission->id,
                                            'name'          => $matches[1],
                                        ];
                                    }
                                }
                                if (!$child2->permission) {
                                    continue;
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
                                if (!$permission) {
                                    continue;
                                }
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
                        if (!$child1->permission) {
                            continue;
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
                        if (!$permission) {
                            continue;
                        }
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
                if (!$child->permission) {
                    continue;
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

        return view('pages.apps.roles.edit', compact('role', 'permissionsByModule', 'role_has_permissions'));
    }

    // Update a role-permission assignment
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                Rule::unique('roles')->ignore($id),
            ],
            'role_level' => [
                'required',
                'integer',
                'between:1,10',
            ]
        ]);

        $role = Role::findOrFail($id);
        $role->update(['name' => $request->input('name'), 'role_level' => $request->input('role_level')]);

        $syncStatus = $role->syncPermissions($request->input('permissions', [])); // Sync permissions

        return redirect()->back()->with(
            'success',
            $syncStatus ? 'Role permission updated' : 'Role not updated! Something went wrong'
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

        return redirect()->back()->with('success', 'Role permission deleted');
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


    public function permmison_name_change(Request $request)
    {
        $modules = Module::with('childModules')->where('parent_id', 0)->get();
        // dd($modules);
        // Save User Page Activity
        $module = Module::where('name', 'Roles & Permissions')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'Edit',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $permissionsByModule = [];

        foreach ($modules as $module) {
            if (!$module->permission) {
                continue;
            }
            $moduleRow = [
                "name"          => $module->name,
                "subname"       => $module->subname, // Add subname for parent module
                "permission_id" => $module->permission ? $module->permission->id : "",
                "module_id" => $module->id,  // Add this
                "row_span"      => 0,
            ];

            $childrenLinks = [];
            foreach ($module->childModules as $child) {
                $subLinks = [];
                $childRowSpan = 0;

                if ($child->childModules->isNotEmpty()) {
                    foreach ($child->childModules as $child1) {
                        $subLinks1 = [];
                        $child1RowSpan = 0;

                        if ($child1->childModules->isNotEmpty()) {
                            foreach ($child1->childModules as $child2) {
                                $permissions = [];
                                foreach ($child2->permissions as $permission) {
                                    if (!$permission) {
                                        continue;
                                    }
                                    if (preg_match('/\b(Create|View|Delete|Edit)\b$/', $permission->name, $matches)) {
                                        $permissions[] = [
                                            'permission_id' => $permission->id,
                                            'name'          => $matches[1],
                                        ];
                                    }
                                }
                                if (!$child2->permission) {
                                    continue;
                                }
                                $subLinks1[] = [
                                    "name"          => $child2->name,
                                    "subname"       => $child2->subname, // Add subname for child2
                                    "permission_id" => $child2->permission ? $child2->permission->id : "",
                                    "module_id" => $child2->id,
                                    "children"      => $permissions,
                                    "row_span"      => 1, // Each child2 counts as 1 row span
                                ];
                                $child1RowSpan += 1;
                            }
                        } else {
                            $permissions = [];
                            foreach ($child1->permissions as $permission) {
                                if (!$permission) {
                                    continue;
                                }
                                if (preg_match('/\b(Create|View|Delete|Edit)\b$/', $permission->name, $matches)) {
                                    $permissions[] = [
                                        'permission_id' => $permission->id,
                                        'name'          => $matches[1],
                                    ];
                                }
                            }

                            $subLinks1[] = [
                                "name"          => "",
                                "subname"       => "", // Add subname for empty children
                                "module_id" => "",
                                "permission_id" => "",
                                "children"      => $permissions,
                                "row_span"      => 1,
                            ];
                            $child1RowSpan += 1;
                        }
                        if (!$child1->permission) {
                            continue;
                        }
                        $subLinks[] = [
                            "name"          => $child1->name,
                            "subname"       => $child1->subname, // Add subname for child1
                            "permission_id" => $child1->permission ? $child1->permission->id : "",
                            "module_id" => $child1->id,
                            "children"      => $subLinks1,
                            "row_span"      => $child1RowSpan,
                        ];
                        $childRowSpan += $child1RowSpan;
                    }
                } else {
                    $permissions = [];
                    foreach ($child->permissions as $permission) {
                        if (!$permission) {
                            continue;
                        }
                        if (preg_match('/\b(Create|View|Delete|Edit)\b$/', $permission->name, $matches)) {
                            $permissions[] = [
                                'permission_id' => $permission->id,
                                'name'          => $matches[1],
                            ];
                        }
                    }

                    $subLinks[] = [
                        "name"          => "",
                        "subname"       => "", // Add subname for empty children
                        "permission_id" => "",
                        "children"      => $permissions,
                        "row_span"      => 1,
                    ];
                    $childRowSpan = 1;
                }
                if (!$child->permission) {
                    continue;
                }
                $childrenLinks[] = [
                    "name"          => $child->name,
                    "subname"       => $child->subname, // Add subname for child
                    "permission_id" => $child->permission ? $child->permission->id : "",
                    "module_id" => $child->id,
                    "children"      => $subLinks,
                    "row_span"      => $childRowSpan,
                ];
                $moduleRow['row_span'] += $childRowSpan;
            }

            $moduleRow['children'] = $childrenLinks;
            $permissionsByModule[] = $moduleRow;
        }

        // dd($permissionsByModule);
        return view('role_name_change', compact('permissionsByModule'));
    }


    public function permmison_name_change_store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required|unique:roles,name',
        ]);

        $role = Role::create(['name' => $request->input('name')]);
        $role->syncPermissions($request->input('permissions'));
        if ($role) {
            return redirect()->back()->with('success', 'Role permission assigned');
        } else {
            return redirect()->back()->with('success', 'Role not assigned something went wrong');
        }
    }

    public function updateModuleName(Request $request)
    {
        $request->validate([
            'module_id' => 'required|exists:modules,id',
            'new_name' => 'required|string|max:255',
            'type' => 'required|in:module,submodule,link,sublink'
        ]);

        try {
            $module = Module::findOrFail($request->module_id);
            $module->subname = $request->new_name;
            $module->save();

            return response()->json([
                'success' => true,
                'message' => 'Name updated'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update name'
            ], 500);
        }
    }
}
