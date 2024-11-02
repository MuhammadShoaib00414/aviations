<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Module;
use Spatie\Permission\Exceptions\PermissionAlreadyExists;

class GenericRoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permission_arrays = [
            'Admin' => [
                'Airline' => [
                    'Airline Operator' => [
                        'Create',
                        'View',
                        'Delete',
                    ],
                    'Airline Info' => [
                        'View'
                    ],
                    'Airline Service' => [
                        'View'
                    ],
                    'Airline Handling Airport' => [
                        'View',
                        'Edit'
                    ],
                    'Services' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Airline Reports' => [
                        'View'
                    ],
                    'Airline Setting' => [
                        'Create'
                    ],
                    'Airline Detail General' => [
                        'View',
                        'Edit'
                    ],
                    'Airline Detail SLA' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Airline Detail FHR' => [
                        'View',
                    ],
                    'Airline Detail FHR Seattings' => [
                        'Create',
                        'View'
                    ],
                    'Airline Detail Licence Approval' => [
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Airline Detail Approved Staff' => [
                        'View'
                    ],
                    'Airline Detail A/C Type' => [
                        'View'
                    ],
                    'Airline Detail Sub Fleet' => [
                        'View'
                    ],
                    'Airline Detail A/C Registration' => [
                        'View'
                    ],
                    'Airline Detail Delay Codes' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Airline Detail Flight Numbers' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Airline Detail Flight Schedule' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Airline Detail Library' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Airline Detail Contact' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ]
                ],
                'Master Aircraft Type' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ],
                'Aircraft Type' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ],
                'Airports' => [
                    'Hanling Airport' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Hanling Airlines' => [
                        'View',
                        'Edit',
                    ],
                    'Staff Location' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'All Airport' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ]
                ],
                'Delay Codes' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ],
                'Email Notifications' => [
                    'Delay Diversion' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'FHR' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ]
                ],
                'Flight Type' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ],
                'Flight Numbers' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ],
                'Flight' => [
                    'Live' => [
                        'View',
                        'Delete',
                    ],
                    'Cancelled' => [
                        'View',
                        'Delete',
                    ],
                    'Removed' => [
                        'View',
                        'Delete',
                    ],
                    'Manually Created' => [
                        'View',
                        'Delete',

                    ],
                    'Auto Created' => [
                        'View',
                        'Delete',

                    ],
                ],
                'Library' => [
                    'List' => [
                        'Attach',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Add Library' => [
                        'Create'

                    ],
                    'Folder Structure' => [
                        'Create',
                        'View',
                    ],
                    'Read & Sign' => [
                        'Create',
                        'View',
                    ],
                    'Airline' => [
                        'View',
                    ]
                ],
                'License Approval' => [
                    'List' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Airline' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Airport' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'GSRM' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Others' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ]
                ],
                'Modules' => [
                    'Module List' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Module Map' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Edit Permissions' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ]
                ],
                'Public Holiday' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ],
                'Telephone Directory' => [
                    'Airline' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Airport' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Vendor / Suppliers' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Staff' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'All' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ]
                ],
                'User Admin' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ],
                'User Module' => [
                    'View',
                    'Edit',
                ],
                'Roles & Permissions' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ]
            ],
            'Finance' => [
                'Billing Report' => [
                    'View'
                ]
            ],
            
        ];

        function insertPermission($permissionString) {
            $permissionArray = explode('-', $permissionString);

            if (count($permissionArray) > 0) {
                if (count($permissionArray) == 1) {
                    $name = ucfirst($permissionArray[0]);
                    // Check if permission exists
                    $exist = Permission::where('name', $name)->first();
                    if (empty($exist)) {
                        // Check if module exists
                        $module = Module::where('name', $name)->first();
                        if (empty($module)) {
                            // Create new module
                            $module = Module::create([
                                'parent_id' => 0,
                                'name' => $name,
                                'subname' => $name,
                            ]);
                        }
                        // Create permission
                        Permission::create([
                            'name' => $name,
                            'name_permission' => Str::slug($name),
                            'guard_name' => 'web',
                            'module_id' => $module->id ?? null,
                        ]);
                    }
                } else {
                    $abilities = ['create', 'view', 'edit', 'delete'];
                    $last = strtolower($permissionArray[count($permissionArray) - 1]);
                    $secondLast = $permissionArray[count($permissionArray) - 2];

                    if (in_array($last, $abilities)) {
                        $last = ucfirst($last);
                        // Check if module exists
                        $module = Module::where('name', $secondLast)->first();
                        if (empty($module)) {
                            // Create new module
                            $module = Module::create([
                                'parent_id' => 0,
                                'name' => $secondLast,
                                'subname' => $secondLast,
                            ]);
                        }
                        // Check if permission already exists
                        $permission = Permission::where('name', $secondLast . ' ' . $last)->first();
                        if (empty($permission)) {
                            // Create permission
                            Permission::create([
                                'name' => $secondLast . ' ' . $last,
                                'name_permission' => Str::slug($secondLast . ' ' . $last),
                                'guard_name' => 'web',
                                'module_id' => $module->id ?? null,
                            ]);
                        }
                    } else {
                        $last = ucfirst($last);
                        // Check if sub-module exists
                        $module = Module::where('name', $last)->first();
                        if (empty($module)) {
                            // Check for parent module
                            $p_module = Module::where('name', $secondLast)->first();
                            // Create sub-module
                            $module = Module::create([
                                'parent_id' => $p_module->id ?? 0,
                                'name' => $last,
                                'subname' => $last,
                            ]);
                        }
                        // Check if permission exists
                        $permission = Permission::where('name', $last)->first();
                        if (empty($permission)) {
                            // Create permission
                            Permission::create([
                                'name' => $last,
                                'name_permission' => Str::slug($last),
                                'guard_name' => 'web',
                                'module_id' => $module->id ?? null,
                            ]);
                        }
                    }
                }
            }
        }

        function iteratePermissions($permissions, $prefix = '')
        {
            foreach ($permissions as $key => $value) {
                // Check if the value is an array
                if (is_array($value)) {
                    // If the key is numeric, skip prefixing (for sequential arrays)
                    if (is_int($key)) {
                        $permissionString = $prefix . '-' . $value;
                        insertPermission($permissionString);
                    } else {
                        // Print the current path for associative arrays
                        $permissionString = $prefix ? $prefix . '-' . $key : $key;
                        insertPermission($permissionString);
                        // Recurse into the array
                        iteratePermissions($value, $permissionString);
                    }
                } else {
                    // Print non-array values directly
                    $permissionString = $prefix . '-' . $value;
                    insertPermission($permissionString);
                }
            }
        }

        iteratePermissions($permission_arrays);
    }
}
