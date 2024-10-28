<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RolesPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define abilities for permissions
        $abilities = [
            'read',
            'write',
            'create',
        ];

        // Define nested permissions for "Super Admin"
        $permission_arrays = [
            // 'super admin' => [
            //     'admin' => [
            //         'Airline' => [
            //             'Airline/Operators',
            //             'Airline Info',
            //             'Airline Services',
            //             'Airline Handling Airports',
            //         ],
            //     ],
            // ],
            'Admin' =>  [
                'Airline'   =>  [
                    'Airline Operator'  =>  [
                        'Create',
                        'View',
                        'Delete',
                    ],
                    'Airline Info'  =>  [
                        'View'
                    ],
                    'Airline Service'   =>  [
                        'View'
                    ]
                ],
                'Master Aircraft Type'  =>  [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ]
            ],
        ];

        foreach ($permission_arrays as $key => $permission_arrays) {
            // code...
        }

        $full_permissions_list = [];

        // Loop through the roles and permissions
        foreach ($permissions_by_role as $role => $permissions) {
            foreach ($permissions as $admin_category => $admin_permissions) {
                // Check if the permission contains a sub-permission structure
                if (is_array($admin_permissions)) {
                    foreach ($admin_permissions as $category => $sub_permissions) {
                        foreach ($sub_permissions as $sub_permission) {
                            foreach ($abilities as $ability) {
                                $permission_name = $ability . ' ' . $sub_permission;
                                Permission::firstOrCreate(['name' => $permission_name]);
                                $full_permissions_list[] = $permission_name;
                            }
                        }
                    }
                }
            }

            // Create the "Super Admin" role and sync all permissions
            $role_instance = Role::firstOrCreate(['name' => $role]);
            $role_instance->syncPermissions($full_permissions_list);
        }

        // Assign the "Super Admin" role to a user (adjust user ID as necessary)
        User::find(11)->assignRole('super admin');
    }
}
