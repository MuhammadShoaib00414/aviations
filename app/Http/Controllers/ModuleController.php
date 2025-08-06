<?php

namespace App\Http\Controllers;

use App\DataTables\AircraftDataTable;
use App\Models\Admin\Aircraft;
use App\Models\Admin\MasterAircraftType;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\FixedPermission;
use App\Models\Module;
use App\Models\Permissions;
use Yajra\DataTables\Facades\DataTables;

class ModuleController extends Controller
{
    // public function index(Request $request)
    // {
    //     addJavascriptFile('assets/js/custom/lodash.min.js');
    //     addJavascriptFile('assets/js/custom/crud.js');

    //     if ($request->ajax()) {
    //         $data = Module::leftJoin('modules as parent', 'modules.parent_id', '=', 'parent.id')
    //             ->select('modules.*', 'parent.name as parent_name') // Select parent name
    //             ->orderBy('modules.id')
    //             ->get();


    //         return DataTables::of($data)
    //             ->addColumn('hidden', function ($row) {
    //                 return $row->hidden_menu ? 'Yes' : 'No';
    //             })
    //             ->make(true);
    //     }

    //     return view('pages.apps.modules.index');
    // }
    public function index(Request $request)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        if ($request->ajax()) {
            // Save User Page Activity
            $module = Module::where('name', 'Modules')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => $request->path(),
            ]);

            $data = Module::leftJoin('modules as parent', 'modules.parent_id', '=', 'parent.id')
                ->leftJoin('permissions', 'modules.id', '=', 'permissions.module_id') // Join permissions table
                ->leftJoin('fixed_permissions', 'permissions.name', '=', 'fixed_permissions.name') // Join fixed_permissions table
                ->select('modules.*', 'parent.name as parent_name', \DB::raw('GROUP_CONCAT(DISTINCT fixed_permissions.name SEPARATOR " | ") as permissions')) // Group permissions
                ->groupBy('modules.id') // Group by module ID to avoid duplicates
                ->orderBy('modules.id')
                ->get();

            return DataTables::of($data)
                ->addColumn('hidden', function ($row) {
                    return $row->hidden_menu ? 'Yes' : 'No';
                })
                ->make(true);
        }

        return view('pages.apps.modules.index');
    }


    public function save(Request $request)
    {
        try {
            // Validate incoming request data
            $validatedData = $request->validate([
                'name' => 'required|string',
                'parent_id' => 'nullable|integer|exists:modules,id', // Ensure parent_id references a valid module
                'subname' => 'nullable|string',
                'permission_name' => 'nullable|string',
                'icon' => 'nullable|string',
                'hidden_menu' => 'nullable|boolean',
                'new_tab' => 'nullable|boolean',
                'quick_links' => 'nullable|boolean',
            ]);

            // Check if we're updating an existing module or creating a new one
            $module = $request->id ? Module::find($request->id) : new Module();

            // Set the module attributes
            $module->name = $validatedData['name'];
            $module->parent_id = $validatedData['parent_id'] ?? 0; // Defaults to 0 if no parent is selected
            $module->subname = $validatedData['subname'];
            $module->permission_name = $validatedData['permission_name'];
            $module->icon = $validatedData['icon'];
            $module->hidden_menu = $validatedData['hidden_menu'] ?? 0;
            $module->new_tab = $validatedData['new_tab'] ?? 0;
            $module->quick_links = $validatedData['quick_links'] ?? 0;

            // Save the module to the database
            $module->save();

            // Handle permissions
            $permission = \DB::table('permissions')
                ->where('name', $validatedData['name'])
                ->first();

            // Get parent_id from the newly created/updated module
            $parent_id = Module::find($module->id)->parent_id;

            if (!$permission) {
                // Insert new permission if it doesn't exist
                \DB::table('permissions')->insert([
                    'name' => $validatedData['name'], // Use module name as permission name
                    'guard_name' => 'web', // Assuming 'web' as the guard name
                    'module_id' => $parent_id, // Use parent module name as parent group, if exists
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Redirect back with success message
            return redirect()->back()->with('success', 'Module ' . ($request->id ? 'updated' : 'created') . '');
        } catch (\Exception $e) {
            // Log the error for debugging purposes
            \Log::error('Error in saving module: ' . $e->getMessage());

            // Redirect back with error message
            return redirect()->back()->with('error', 'An error occurred while saving the module. Please try again.');
        }
    }




    public function edit($id)
    {
        $module = Module::find($id);
        $parent_modules = Module::all(); // Assuming you want all modules as parent options

        if ($module) {
            return response()->json([
                'module' => $module,
                'parent_modules' => $parent_modules,
            ]);
        }

        return response()->json(['error' => 'Module not found'], 404);
    }


    public function update(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string',
                'subname' => 'nullable|string', // Add subname validation
                'link' => 'nullable|string', // Add link validation
                'icon' => 'nullable|string', // Add icon validation
                'hidden' => 'boolean', // For hidden status
                'new_tab' => 'boolean', // For new tab status
                'quick_links' => 'boolean', // For quick links
                'parent_id' => 'nullable|exists:modules,id' // Validate parent module ID
            ]);

            $module = Module::findOrFail($id);

            $module->name = $validatedData['name'];
            $module->subname = $validatedData['subname']; // Update subname

            $module->icon = $validatedData['icon']; // Update icon
            $module->hidden_menu = $validatedData['hidden']; // Update hidden status
            $module->new_tab = $validatedData['new_tab']; // Update new tab status
            $module->quick_links = $validatedData['quick_links']; // Update quick links
            $module->parent_id = $validatedData['parent_id']; // Update parent ID

            $module->save();

            return redirect()->back()->with('success', 'Module updated');

            //            return response()->json(['success' => 'Module successfully updated']);
        } catch (\Exception $e) {
            //            return response()->json(['error' => 'Internal server error'], 500);
            return redirect()->back()->with('error', 'An error occurred while updating the module. Please try again.');
        }
    }



    public function delete(Request $request, $id)
    {
        $module = Module::findOrFail($id);
        $module->delete();
        return redirect()->back()->with('success', 'Module deleted');
    }

    public function getPermissionsByModuleId($moduleId)
    {
        $permissions  = \DB::table('permissions')->where('module_id', $moduleId)->get();
        //    dd( $permissions );

        return response()->json($permissions);
    }


    public function permissionsstore(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        try {
            // Save the new permission
            $data = \DB::table('permissions')->insert([
                'name' => $request->name,
                'guard_name' => 'web',
                'module_id' => $request->parent_id, // Use the passed module ID
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['data' => $request->parent_id, 'success' => true, 'message' => 'Permission added']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to add permission']);
        }
    }

    // Fetch permissions for a specific module
    // public function fetchPermissions($moduleId)
    // {
    //     $permissions = \DB::table('permissions')->where('module_id', $moduleId)->get();
    //     return response()->json($permissions);
    // }

    // Save permission changes
    public function savePermissions(Request $request)
    {

        $permissions = $request->permissions;

        Permissions::where('module_id', $permissions[0]['moduleId'])->delete();
        // dd( $permissions[0]['moduleId']);
        foreach ($permissions as $permission) {
            // Permissions::where('id', $permission['moduleId'])->delete();
            // Check if 'value' exists in the current permission array
            if (!array_key_exists('value', $permission)) {
                // Skip this permission if 'value' is not present
                continue;
            }
            // Permissions::where('id', $permission['moduleId'])->delete();
            // Check if a permission with the given module_id already exists
            $existingPermission = \DB::table('permissions')
                ->where('module_id', $permission['id'])
                ->first();
            if ($existingPermission) {
                \DB::table('permissions')
                    ->where('module_id', $permission['id'])
                    ->update([
                        'rights' => $permission['value'],  // Update the rights
                        'updated_at' => now(),             // Optional: update timestamp
                    ]);
            } else {

                // Permissions::where('id', $permission['moduleId'])->delete();

                $module = FixedPermission::findOrFail($permission['id']);

                // If it doesn't exist, insert a new record
                \DB::table('permissions')->insert([
                    'name' => $module->name,
                    'guard_name' => 'web',
                    'module_id' => $permission['moduleId'],
                    'rights' => $permission['value'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return redirect()->back()->with('success', 'Permissions saved');
    }

    // Delete permission
    public function deletePermission($id)
    {
        // dd($id);
        try {
            $parent_id = \DB::table('permissions')->where('id', $id)->first();

            \DB::table('permissions')->where('id', $id)->delete();
            return response()->json(['success' => true, 'data' => $parent_id->module_id]);
        } catch (\Exception $e) {
            return response()->json(['success' => false]);
        }
    }
    public function permissionsedit($id)
    {
        // Fetch permission by ID
        $permission = FixedPermission::where('id', $id)->first();

        // Return the permission details as JSON
        return response()->json($permission);
    }

    public function permissionsupdate(Request $request, $id)
    {
        // dd($request->all(), $id);
        // Validate the input
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Update the permission in the database
        FixedPermission::where('id', $id)->update([
            'name' => $request->name,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Permission updated']);
    }
}
