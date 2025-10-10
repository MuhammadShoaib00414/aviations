<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RolesPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define abilities for permissions
        // $abilities = [
        //     'read',
        //     'write',
        //     'create',
        // ];

        // // Define nested permissions for "Super Admin"
        // $permission_arrays = [
        //     // 'super admin' => [
        //     //     'admin' => [
        //     //         'Airline' => [
        //     //             'Airline/Operators',
        //     //             'Airline Info',
        //     //             'Airline Services',
        //     //             'Airline Handling Airports',
        //     //         ],
        //     //     ],
        //     // ],
        //     'Admin' =>  [
        //         'Airline'   =>  [
        //             'Airline Operator'  =>  [
        //                 'Create',
        //                 'View',
        //                 'Delete',
        //             ],
        //             'Airline Info'  =>  [
        //                 'View'
        //             ],
        //             'Airline Service'   =>  [
        //                 'View'
        //             ]
        //         ],
        //         'Master Aircraft Type'  =>  [
        //             'Create',
        //             'View',
        //             'Edit',
        //             'Delete',
        //         ]
        //     ],
        // ];

        // foreach ($permission_arrays as $key => $permission_arrays) {
        //     // code...
        // }

        // $full_permissions_list = [];

        // // Loop through the roles and permissions
        // foreach ($permissions_by_role as $role => $permissions) {
        //     foreach ($permissions as $admin_category => $admin_permissions) {
        //         // Check if the permission contains a sub-permission structure
        //         if (is_array($admin_permissions)) {
        //             foreach ($admin_permissions as $category => $sub_permissions) {
        //                 foreach ($sub_permissions as $sub_permission) {
        //                     foreach ($abilities as $ability) {
        //                         $permission_name = $ability . ' ' . $sub_permission;
        //                         Permission::firstOrCreate(['name' => $permission_name]);
        //                         $full_permissions_list[] = $permission_name;
        //                     }
        //                 }
        //             }
        //         }
        //     }

        //     // Create the "Super Admin" role and sync all permissions
        //     $role_instance = Role::firstOrCreate(['name' => $role]);
        //     $role_instance->syncPermissions($full_permissions_list);
        // }

        // // Assign the "Super Admin" role to a user (adjust user ID as necessary)
        // User::find(11)->assignRole('super admin');

        // Create the Super Admin role
//        $superAdminRole = Role::create(['name' => 'User']);
//
//         // Define the user ID (in this case, 11) and the model type
//         $userId = 5;
//         $modelType = 'App\Models\User';
//
//         // Check if the role_id, model_type, and model_id combination already exists
//         $exists = DB::table('model_has_roles')
//             ->where('role_id', $superAdminRole->id)
//             ->where('model_type', $modelType)
//             ->where('model_id', $userId)
//             ->exists();
//
//         // If the combination does not exist, insert the record
//         if (!$exists) {
//             DB::table('model_has_roles')->insert([
//                 'role_id' => $superAdminRole->id,
//                 'model_type' => $modelType,
//                 'model_id' => $userId,
//             ]);
//         }
//
//        // Get all permissions from the permissions table
//        $permissions = DB::table('permissions')->get();
//
//        // Attach all permissions to the Super Admin role
//        foreach ($permissions as $permission) {
//            $exists = DB::table('role_has_permissions')
//                ->where('permission_id', $permission->id)
//                ->where('role_id', $superAdminRole->id)
//                ->exists();
//
//            // If it doesn't exist, insert the new permission and role combination
//            if (!$exists) {
//                DB::table('role_has_permissions')->insert([
//                    'permission_id' => $permission->id,
//                    'role_id' => $superAdminRole->id,
//                ]);
//            }
//        }


        $systemAdminRole = Role::firstOrCreate([
            'name' => 'System Admin',
            'role_level' => 12,
            ]);

        $user = User::firstOrCreate(
            ['email' => 'admin@avsys.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('123456'),
                'type' => 'System Admin',

            ]
        );

         Employee::firstOrCreate(
            ['user_id' => $user->id],
            [
                'name' => 'System Admin',
                'first_name' => 'System',
                'last_name' => 'Admin',
                'email' => 'admin@avsys.com',
                'password' => Hash::make('123456'),
                'created_by' => $user->id

            ]
        );

        $allPermissions = Permission::pluck('id')->toArray();

        foreach ($allPermissions as $permissionId) {
            DB::table('role_has_permissions')->insertOrIgnore([
                'permission_id' => $permissionId,
                'role_id' => $systemAdminRole->id,
            ]);
        }

        DB::table('model_has_roles')->insertOrIgnore([
            'role_id' => $systemAdminRole->id,
            'model_type' => User::class,
            'model_id' => $user->id,
        ]);

        $this->command->info('✅ System Admin user and role created successfully!');
    }
}

