<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\Position;
use App\Models\Department;
use App\Models\Admin\Airport;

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


        // -----------------------------
        // SYSTEM ADMIN
        // -----------------------------

        // Update Handling Airport Null

        Airport::where('handling_airport', 1)->update(['handling_airport' => null]);

        $this->command->info('✅ Updated handling_airport field to null where it was 1!');

        $systemAdminRole = Role::firstOrCreate([
            'name' => 'System Admin',
            'role_level' => 1,
            ]);

        $user = User::firstOrCreate(
            ['email' => 'admin@avsysdev.com'],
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
                'email' => 'admin@avsysdev.com',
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




        // -----------------------------
        // CLIENT USER
        // -----------------------------


        $clientRole = Role::firstOrCreate([
            'name' => 'Super Admin',
            'role_level' => 12,
        ]);

        // Create Department for ClientUser

        $adminDepartment = Department::firstOrCreate([
                'name' => 'Admin',
                 'abbr' => 'ADM',
        ]);

        $this->command->info('🏢 Department "Admin" created successfully!');

        // Create Position for ClientUser
        $position = Position::firstOrCreate([
            'name' => 'Admin Manger',
            'color' => '#007bff',
            'report_to' => null,
            'alternate_report_to' => null,
            'cross_reporting' => 0,
            'department_id' => $adminDepartment->id,
            'type' => 'Management',
            'is_head' => 0,
            'role_id' => $clientRole->id,
            'parent_id' => 0,
        ]);
        $this->command->info('💼 Position "Admin Manager" created successfully!');


        $clientUser = User::firstOrCreate(
            ['email' => 'client@avsysdev.com'],
            [
                'name' => 'Client',
                'password' => Hash::make('123456'),
                'type' => 'Super Admin',
                'user_type' => 'client_user',
            ]
        );

        Employee::firstOrCreate(
            ['user_id' => $clientUser->id],
            [
                'name' => 'Client',
                'first_name' => 'Client',
                'last_name' => 'User',
                'email' => 'client@avsysdev.com',
                'password' => Hash::make('123456'),
                'department_id' => $adminDepartment->id,
                'designation_id' => $position->id,
                'created_by' => $clientUser->id, // Created by system admin
            ]
        );

        // -----------------------------
        // Assign only allowed permissions to client
        // -----------------------------

        $excludedPermissions = [
            'Admin Error Inbox',
            'Admin Error',
            'Admin Error Create',
            'Admin Error View',
            'Admin Error Edit',
            'Admin Error Delete',
            'Admin Error Attachment',
            'Admin Error Attachment View',
            'Admin Error Attachment Edit',
            'Admin Error Attachment Delete',
            'Master Aircraft Type',
            'Master Aircraft Type Create',
            'Master Aircraft Type View',
            'Master Aircraft Type Edit',
            'Master Aircraft Type Delete',
            'Setting',
            'Main Dashboard',
            'Main Dashboard Create',
            'Main Dashboard View',
            'Main Dashboard Edit',
            'Main Dashboard Delete',
            'Company Settings',
            'Company Settings Create',
            'Company Settings View',
            'Notification Settings',
            'Notification Settings View',
            'Notification Settings Edit',
            'System Security',
            'System Control',
            'System Access',
            'System Access View',
            'Security Monitoring',
            'Security Monitoring View',
            'Security Dashboard',
            'Security Dashboard View',
            'Live Traffic',
            'Live Traffic View',
            'Login History',
            'Login History View',
        ];

        $clientPermissions = Permission::whereNotIn('name', $excludedPermissions)->pluck('id')->toArray();

        foreach ($clientPermissions as $permissionId) {
            DB::table('role_has_permissions')->insertOrIgnore([
                'permission_id' => $permissionId,
                'role_id' => $clientRole->id,
            ]);
        }

        DB::table('model_has_roles')->insertOrIgnore([
            'role_id' => $clientRole->id,
            'model_type' => User::class,
            'model_id' => $clientUser->id,
        ]);

        Permission::whereNotIn('name', $excludedPermissions)->update(['is_show' => 1]);

       

        $this->command->info('✅ Client user and role created successfully!');

    }
}

