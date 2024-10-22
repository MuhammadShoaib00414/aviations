<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FixedPermission;
class FixedPermissions extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $permissions = [
           
            ['name' => 'view'],
            ['name' => 'create'],
            ['name' => 'edit'],
            ['name' => 'update'],
            ['name' => 'delete']
           
        ];

        foreach ($permissions as $permission) {
            FixedPermission::create($permission);
        }
    }
}
