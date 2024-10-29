<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class GenericRoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Check if the 'administrator' role exists, if not, create it
         $adminRole = Role::firstOrCreate(['name' => 'admin']);

        // Permissions
        $permissions = [
            'airline'    => ['create', 'view', 'edit', 'delete'],
            'airline/operators'    => ['create', 'view', 'edit', 'delete'],
            'airline/info' => ['create', 'view', 'edit', 'delete'],
            'airline/services' => ['create', 'view', 'edit', 'delete'],
            'airline/handling-airports' => ['create', 'view', 'edit', 'delete'],
        ];

        // assign permissions to user having role admin first created 
        foreach ($permissions as $module => $actions) {
            // Create a slug for the module name
            // $moduleSlug = Str::slug($module);
            foreach ($actions as $action) {
                $permissionName = "{$module}.{$action}";
                $existingPermission = Permission::where('name', $permissionName)->first();

                if (!$existingPermission) {
                    $newPermission = Permission::create(['name' => $permissionName]);
                    if (!$adminRole->hasPermissionTo($newPermission)) {
                        $adminRole->givePermissionTo($newPermission);
                    }
                } else {
                    if (!$adminRole->hasPermissionTo($existingPermission)) {
                        $adminRole->givePermissionTo($existingPermission);
                    }
                }
            }
        }
    }
}
