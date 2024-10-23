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
            'Airline'    => ['create', 'view', 'edit', 'delete'],
            'Airline Operators'    => ['create', 'view', 'edit', 'delete'],
            'Airline Info' => ['create', 'view', 'edit', 'delete'],
            'Airline Services' => ['create', 'view', 'edit', 'delete'],
            'Airline Handling Airports' => ['create', 'view', 'edit', 'delete'],
        ];

        // assign permissions to user having role admin first created 
        foreach ($permissions as $module => $actions) {
            // Create a slug for the module name
            $moduleSlug = Str::slug($module);
            foreach ($actions as $action) {
                $permissionName = "{$moduleSlug}-{$action}";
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
