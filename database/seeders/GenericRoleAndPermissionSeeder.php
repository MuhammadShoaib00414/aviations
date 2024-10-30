<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Module;

class GenericRoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {   
    $permission_arrays = [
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
        'Finance'   =>  [
            'Billing Report'    =>  [
                'View'
            ]
        ]
    ];
    
    function insertPermission($permissionString){
        // echo $permissionString."<br>";
        $permissionArray = explode('-', $permissionString);
        if (count($permissionArray) > 0) {
            if (count($permissionArray) == 1) {
                $exist  =   Permission::where('name',$permissionArray[0])->first();
                if (empty($exist)) {
                    $module     =   Module::create([
                        'parent_id' =>  0,
                        'name'      =>  $permissionArray[0],
                        'subname'   =>  $permissionArray[0],
                    ]);
                    // dd($permissionArray[0]);
                    Permission::create([
                        'name'              =>  $permissionArray[0],
                        'name_permission'   =>  Str::slug($permissionArray[0]),
                        'guard_name'        =>  'web',
                        'module_id'         =>  $module->id??null,
                    ]);
                }
            } else {
                $abilities = [
                    'create',
                    'view',
                    'edit',
                    'delete',
                ];

                $last       =   $permissionArray[count($permissionArray) - 1];
                $secondLast =   $permissionArray[count($permissionArray) - 2];
                if (in_array(strtolower($last), $abilities)) {
                    $module     =   Module::where('name',$secondLast)->first();
                    if (empty($module)) {
                        $module     =   Module::create([
                            'parent_id' =>  0,
                            'name'      =>  $secondLast,
                            'subname'   =>  $secondLast,
                        ]);
                    }
                    Permission::create([
                        'name'              =>  $secondLast.' '.$last,
                        'name_permission'   =>  Str::slug($secondLast.' '.$last),
                        'guard_name'        =>  'web',
                        'module_id'         =>  $module->id??null,
                    ]);   
                } else {
                    $module     =   Module::where('name',$last)->first();
                    if (empty($module)) {
                        $p_module     =   Module::where('name',$secondLast)->first();
                        $module     =   Module::create([
                            'parent_id' =>  $p_module->id??0,
                            'name'      =>  $last,
                            'subname'   =>  $last,
                        ]);
                    }
                    Permission::create([
                        'name'              =>  $last,
                        'name_permission'   =>  Str::slug($last),
                        'guard_name'        =>  'web',
                        'module_id'         =>  $module->id??null,
                    ]);   
                }
            }
        }
    }

    function iteratePermissions($permissions, $prefix = '') {
        foreach ($permissions as $key => $value) {
            // Check if the value is an array
            if (is_array($value)) {
                // If the key is numeric, skip prefixing (for sequential arrays)
                if (is_int($key)) {
                    $permissionString   =   $prefix . '-' . $value;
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
                $permissionString   =   $prefix .'-'. $value;
                insertPermission($permissionString);
            }
        }
    }


    // Call the function with your array
    iteratePermissions($permission_arrays);

    }
}
