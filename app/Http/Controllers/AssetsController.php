<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Employee;
use App\Models\Position;
use App\Models\AssetType;
use App\Models\Department;
use App\Models\AssetReturn;
use Illuminate\Http\Request;
use App\Models\Admin\Airport;
use App\Models\AssetAssignment;
use App\Models\HRM\Employee as HRMEmployee;
use App\Models\Module;
use App\Models\User;
use Carbon\Carbon;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Arr; // Import Arr helper
use Illuminate\Support\Facades\Validator;

class AssetsController extends Controller
{
    public function getPositionsByDepartment($departmentId)
    {
        try {
            $positions = Position::where('department_id', $departmentId)->get();
            return response()->json(['positions' => $positions]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch positions.'], 500);
        }
    }
    //     public function getPositionsByDepartment($departmentId)
    // {
    //     $positions = Position::where('department_id', $departmentId)->get();
    //     return response()->json(['positions' => $positions]);
    // }

    // public function getStaffByDepartment($positionId)
    // {
    //     $staff = Employee::where('designation_id', $positionId)->get();
    //     return response()->json(['staff' => $staff]);
    // }


    public function index()
    {

        $assetTypes = AssetType::orderBy('name', 'asc')->get(); // Assuming 'name' is the column for alphabetical order
        $departments = Department::orderBy('name', 'asc')->get(); // Assuming 'name' is the column for alphabetical order
        $positions = Position::orderBy('name', 'asc')->get(); // Assuming 'name' is the column for alphabetical order
        $employees = Employee::where('deleted_at', null)->orderBy('name', 'asc')->with(['airport:id,name,iata_code', 'position:id,name'])->get();
        $handling = airport::select('id', 'iata_code')->where('handling_airport', 1)->get();
        return view('pages.apps.assets.index', compact('assetTypes', 'departments', 'positions', 'employees', 'handling'));
    }

    public function show($id)
    {
        try {
            // Find the asset by ID
            $asset = Asset::with(['assignment'])->findOrFail($id);
            // Return the asset data as a JSON response
            return response()->json($asset);
        } catch (\Exception $e) {
            // Handle errors if asset not found or other issues
            return response()->json(['error' => 'Asset not found'], 404);
        }
    }

    public function getassetTypes()
    {
        $assetType = AssetType::latest()->get(['id', 'name']);

        return response()->json([
            'success' => true,
            'data' => $assetType,
        ]);
    }

    public function AssetType(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|unique:asset_types|max:100',
            ]);

            AssetType::create([
                'name' => $data['name'],
                'created_by' => auth()->user()->id,
                'created_date' => now(),
            ]);

            // Save User Activity Here
            $CreatedValue = [
                ['key' => 'Name', 'value' => ucwords($data['name'])],
            ];

            $module = Module::where('name', 'Asset Type')->first();



            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' => ucwords($data['name'])
                ]
            );

            // Add success message to the flasher
            Flasher::addSuccess('Asset Type created');

            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(), // Render the flasher script
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Flasher::addError('Validation error occurred. please Check if name already exist');

            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
                'flasher' => Flasher::render(),
            ], 422);
        }
    }

    public function AssetTypeShow()
    {
        $assettype = AssetType::latest()->get();

        $formattedassettype = $assettype->map(function ($assettype) {
            $CreatedByEmployee = HRMEmployee::where("user_id", $assettype->created_by)->first(["id", "name"]);
            $UpdatedByEmployee = HRMEmployee::where("user_id", $assettype->updated_by)->first(["id", "name"]);
            return [
                'id' => $assettype->id,
                'name' => $assettype->name,
                'created_by' => $CreatedByEmployee ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($CreatedByEmployee->id)]) . '" target="_blank">' . $CreatedByEmployee->name . '</a>' : 'N/A',
                'created_date' => $assettype->created_date ? Carbon::parse($assettype->created_date)->format('Y m d H:i') : 'N/A',
                'updated_by' => $UpdatedByEmployee ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($UpdatedByEmployee->id)]) . '" target="_blank">' . $UpdatedByEmployee->name . '</a>' : 'N/A',
                'updated_date' => $assettype->updated_date ? Carbon::parse($assettype->updated_date)->format('Y m d H:i')  : 'N/A',
                'actions' => '
                        <div class="btn-group btn-group-sm">' .
                    (auth()->user()->can('Asset Type Edit') ?
                        '<button class="editBtn w-45px rounded-start edit-btn" data-id="' . $assettype->id . '">Edit</button>'
                        : '') .
                    (auth()->user()->can('Asset Type Delete') ?
                        '<button class="deleteBtn w-45px rounded-end delete-btn" data-id="' . $assettype->id . '">Delete</button>'
                        : '') .
                    '</div>',
            ];
        });

        return response()->json(['data' => $formattedassettype]);
    }

    public function updatetype(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:asset_types,name,' . $id . '|max:100',
        ]);

        $assetType = AssetType::find($id);

        if (!$assetType) {
            return response()->json(['message' => 'Asset type not found'], 404);
        }


        // Save User Activity Here

        $oldValues = [
            'Name' => ucwords($assetType->name),
        ];

        $newValues = [
            'Name' => ucwords($data['name']),
        ];

        $changedValues = [];

        foreach ($newValues as $key => $newValue) {
            if ($oldValues[$key] != $newValue) {
                $changedValues[] = [
                    'key' => $key,
                    'old_value' => $oldValues[$key],
                    'new_value' => $newValue
                ];
            }
        }

        if (!empty($changedValues)) {
            $module = Module::where('name', 'Asset Type')->first();


            $previousValues = [];
            $updatedValues = [];

            foreach ($changedValues as $change) {
                $previousValues[] = [
                    'key' => $change['key'],
                    'value' => $change['old_value']
                ];

                $updatedValues[] = [
                    'key' => $change['key'],
                    'value' => $change['new_value']
                ];
            }

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Updated',
                    'createdValue' =>  $previousValues,
                    'updatedValue' =>   $updatedValues,
                    'name' => ucwords($data['name'])
                ]
            );
        }


        $assetType->update([
            'name' => $data['name'],
            'updated_by' => Auth::user()->id, // Add your logic for updated_by
            'updated_date' => now(),
        ]);
        Flasher::addSuccess('Asset Type updated');

        return response()->json([
            'success' => true,
            'flasher' => Flasher::render(),
        ]);
    }

    public function edittype($id)
    {
        $assetType = AssetType::find($id);

        if (!$assetType) {
            return response()->json(['message' => 'Asset type not found'], 404);
        }

        return response()->json(['assetType' => $assetType]);
    }

    public function assetTypeDelete($id)
    {
        $assettype = AssetType::find($id);

        if (!$assettype) {
            return response()->json(['message' => 'Asset type not found'], 404);
        }

        // Save User Activity Here

        $module = Module::where('name', 'Asset Type')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' => ucwords($assettype->name)
            ]
        );

        $assettype->delete();
        Flasher::addSuccess('Asset type deleted');

        return response()->json([
            'flasher' => Flasher::render(),
        ]);
    }

    public function NewAsset(Request $request)
    {

        // dd($request->all());
        try {
            // Validate the input
            $validatedData = $request->validate([
                'asset_type' => 'required|string',
                'asset_name' => 'required|string',
                'manually_asset_id' => 'required',
                'brand' => 'nullable|string',
                'model' => 'nullable|string',
                'serial_number' => 'nullable|string',
                'details' => 'nullable|string',
                'purchase_date' => 'nullable|string',
                'warranty_expiry_date' => 'nullable|string',
                'purchase_cost' => 'nullable|string',
                'condition' => 'nullable|string',
                'current_location' => 'nullable|string',
                'authorised_by' => 'nullable|string',
                'order_by' => 'nullable|string',
                'receive_by' => 'nullable|string',
                'allocate_now' => 'nullable|boolean',
            ]);

            $assetType = AssetType::find($request->input('asset_type')); // Ensure input is the asset_type ID

            if (!$assetType) {
                return response()->json(['error' => 'Invalid asset type'], 400); // Handle invalid asset type gracefully
            }

            // Extract the first three letters of the asset type name, convert to lowercase
            // $prefix = strtolower(substr($assetType->name, 0, 3)); // "watch" becomes "wat"
            $prefix = ucfirst(strtolower(substr($assetType->name, 0, 3))); // "watch" becomes "Wat"

            // Get the last asset with the same prefix
            $lastAsset = Asset::where('asset_id', 'like', $prefix . '-%')
                ->orderBy('asset_id', 'desc')
                ->first();

            // Determine the next sequence number
            if ($lastAsset) {
                // Extract the numeric part of the asset_id
                $lastSequence = intval(substr($lastAsset->asset_id, strlen($prefix) + 1));
                $nextSequence = $lastSequence + 1; // Increment the sequence
            } else {
                $nextSequence = 1; // Start from 1 if no asset exists with this prefix
            }

            // Generate the new asset_id with a hyphen separator
            $asset_id = $prefix . '-' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
            $asset_id = strtoupper($asset_id);

            if (!$request->input('allocate_now')) {
                $asset = Asset::create([
                    'asset_type' => $request->input('asset_type'), // Correct way to get input
                    'asset_id' => $asset_id, // Placeholder for now
                    'manual_asset_id' => $request->input('manually_asset_id'),
                    'asset_name' => $request->input('asset_name'),
                    'brand' => $request->input('brand'),
                    'model' => $request->input('model'),
                    'serial_number' => $request->input('serial_number'),
                    'details' => $request->input('details'),
                    'purchase_date' => $request->input('purchase_date'),
                    'warranty_expiry_date' => $request->input('warranty_expiry_date'),
                    'purchase_cost' => $request->input('purchase_cost'),
                    'condition' => $request->input('condition'),
                    'current_location' => $request->input('current_location'),
                    'authorised_by' => $request->input('authorised_by'),
                    'order_by' => $request->input('order_by'),
                    'receive_by' => $request->input('receive_by'),
                    'asset_status' => 'In Hand',
                ]);
            }
            //  else {
            //     $asset = session(['first_model_data' => array_merge($validatedData, ['asset_id' => $asset_id])]);
            //     $firstModelData = session('first_model_data');
            // }
            if ($request->allocate_now) {
                return response()->json([
                    'success' => true,
                    'redirect_to_assignment' => true,
                    'data' => $firstModelData ?? null,
                    'asset_id_new' => $asset->id ?? NULL,
                    'message' => 'Asset created and ready for assignment',
                ]);
            }

            Flasher::addSuccess('Asset added');
            // If not allocating, return a success message
            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(),
                'asset' => $asset, // Optional: Include the updated asset details

                // 'message' => 'Asset created',
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Flasher::addError('Validation error occurred.');
            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'errors' => $e->errors(),
            ], 422);
        }
    }


    public function updateAsset(Request $request, $id)
    {
        // dd($request->all());

        // Find the asset by ID or fail
        $asset = Asset::find($id);

        if (!$asset) {
            return response()->json([
                'success' => false,
                'message' => 'Asset not found.',
            ], 404);
        }

        // dd($request->all());

        // Validate only fields that are present in the request
        $validatedData = $request->validate([
            'asset' => 'nullable|string',
            'manually_asset_id' => 'required',
            'asset_type' => 'nullable|string',
            'asset_name' => 'nullable|string',
            'brand' => 'nullable|string',
            'model' => 'nullable|string',
            'serial_number' => 'nullable|string',
            'details' => 'nullable|string',
            'purchase_date' => 'nullable|date',
            'warranty_expiry_date' => 'nullable|date',
            'purchase_cost' => 'nullable|numeric',
            'condition' => 'nullable|string',
            'current_location' => 'nullable|string',
            'authorised_by' => 'nullable|string',
            'order_by' => 'nullable|string',
            'receive_by' => 'nullable|string',
            'allocate_now' => 'nullable|boolean',
        ]);
        // Update the asset with validated data
        $asset->update([
            'asset_id' => $validatedData['asset'],
            'manual_asset_id' => $validatedData['manually_asset_id'],
            'asset_type' => $validatedData['asset_type'],
            'asset_name' => $validatedData['asset_name'],
            'brand' => $validatedData['brand'],
            'model' => $validatedData['model'],
            'serial_number' => $validatedData['serial_number'],
            'details' => $validatedData['details'],
            'purchase_date' => $validatedData['purchase_date'],
            'warranty_expiry_date' => $validatedData['warranty_expiry_date'],
            'purchase_cost' => $validatedData['purchase_cost'],
            'condition' => $validatedData['condition'],
            'current_location' => $validatedData['current_location'] ?? null,
            'authorised_by' => $validatedData['authorised_by'] ?? null,
            'order_by' => $validatedData['order_by'] ?? null,
            'receive_by' => $validatedData['receive_by'] ?? null,
        ]);

        $assetassign = AssetAssignment::where('asset_id', $id)->first();

        if ($request->allocate_now) {
            return response()->json([
                'success' => true,
                'redirect_to_assignment' => true,
                'asset_id_new' => $asset->id,
                'department_id' => $assetassign->department_id ?? null,
                'position_id' => $assetassign->position_id ?? null,
                'staff_id' => $assetassign->staff_id ?? null,
                'employee_id' => $assetassign->employee_id ?? null,
                'assigning_date' => $assetassign->assigning_date ?? null,
                'review_date' => $assetassign->review_date ?? null,
                'usage_purpose' => $assetassign->usage_purpose ?? null,
                'message' => 'Asset updated',
            ]);
        }

        Flasher::addSuccess('Asset Updated');

        return response()->json([
            'success' => true,
            'flasher' => Flasher::render(),
            'asset' => $asset,
        ], 200);
    }

    public function GetSpecificAssignAsset(Request  $request)
    {
        // dd($request->assetId);
        $assetassign = AssetAssignment::where('asset_id', $request->assetId)->first();
        return response()->json([
            'success' => true,
            'asset_id' => $assetassign->asset_id ?? null,
            'staff_id' => $assetassign->staff_id ?? null,
            'employee_id' => $assetassign->employee_id ?? null,
            'assigning_date' => $assetassign->assigning_date ?? null,
            'review_date' => $assetassign->review_date ?? null,
            'usage_purpose' => $assetassign->usage_purpose ?? null,
            'message' => 'Asset Get',
        ]);
    }

    public function assignAsset(Request $request)
    {


        try {


            // Validate Assignment Date Here

            $validated = $request->validate([
                'asset_id' => 'nullable',
                'flexCheckAccountability' => 'nullable',
                'attachmentD' => 'nullable|file',
                'staff_id' => 'nullable|exists:hrm_employees,id',
                'flexCheckstaff' => 'nullable',
                'attachmentE' => 'nullable|file',
                'employee_id' => 'nullable|exists:hrm_employees,id',
                'assigning_date' => 'nullable|date',
                'review_date' => 'nullable|date',
                'usage_purpose' => 'nullable|string',
            ]);

            $validated['department_id'] = $validated['department_id'] ?? null;
            $validated['position_id'] = $validated['position_id'] ?? null;
            $validated['attachmentD'] = $validated['attachmentD'] ?? null;
            $validated['attachmentE'] = $validated['attachmentE'] ?? null;
            $validated['employee_id'] = $validated['employee_id'] ?? null;

            $emp_department = null;
            $emp_position = null;


            // Validate Asset Data Here

            $assetData = json_decode($request->assetData, true);

            $assetValidated = Validator::make($assetData, [
                'asset_type' => 'required',
                'asset_name' => 'required|string',
                'manually_asset_id' => 'required',
                'brand' => 'nullable|string',
                'model' => 'nullable|string',
                'serial_number' => 'nullable|string',
                'details' => 'nullable|string',
                'purchase_date' => 'nullable|string',
                'warranty_expiry_date' => 'nullable|string',
                'purchase_cost' => 'nullable|string',
                'condition' => 'nullable|string',
                'current_location' => 'nullable|string',
                'authorised_by' => 'nullable|string',
                'order_by' => 'nullable|string',
                'receive_by' => 'nullable|string',
                'allocate_now' => 'nullable|boolean',
            ])->validate();

            $assetType = AssetType::find($assetValidated['asset_type']); // Ensure input is the asset_type ID

            if (!$assetType) {
                return response()->json(['error' => 'Invalid asset type'], 400); // Handle invalid asset type gracefully
            }

            // Extract the first three letters of the asset type name, convert to lowercase
            // $prefix = strtolower(substr($assetType->name, 0, 3)); // "watch" becomes "wat"
            $prefix = ucfirst(strtolower(substr($assetType->name, 0, 3))); // "watch" becomes "Wat"

            // Get the last asset with the same prefix
            $lastAsset = Asset::where('asset_id', 'like', $prefix . '-%')
                ->orderBy('asset_id', 'desc')
                ->first();

            // Determine the next sequence number
            if ($lastAsset) {
                // Extract the numeric part of the asset_id
                $lastSequence = intval(substr($lastAsset->asset_id, strlen($prefix) + 1));
                $nextSequence = $lastSequence + 1; // Increment the sequence
            } else {
                $nextSequence = 1; // Start from 1 if no asset exists with this prefix
            }

            // Generate the new asset_id with a hyphen separator
            $assetType_id = $prefix . '-' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
            $assetType_id = strtoupper($assetType_id);

            $asset = Asset::create([
                'asset_type' => $assetValidated['asset_type'],
                'asset_id' => $assetType_id,
                'manual_asset_id' => $assetValidated['manually_asset_id'],
                'asset_name' => $assetValidated['asset_name'],
                'brand' => $assetValidated['brand'] ?? null,
                'model' => $assetValidated['model'] ?? null,
                'serial_number' => $assetValidated['serial_number'] ?? null,
                'details' => $assetData['details'] ?? null,
                'purchase_date' => $assetValidated['purchase_date'] ?? null,
                'warranty_expiry_date' => $assetValidated['warranty_expiry_date'] ?? null,
                'purchase_cost' => $assetValidated['purchase_cost'] ?? null,
                'condition' => $assetValidated['condition'] ?? null,
                'current_location' => $assetData['current_location'] ?? null,
                'asset_status' => 'Assigned to staff',
                'authorised_by' => $assetData['authorised_by'] ?? null,
                'order_by' => $assetData['order_by'] ?? null,
                'receive_by' => $assetData['receive_by'] ?? null,
            ]);

            // Fetch employee details
            // if ($validated['employee_id']) {
            //     $employee = Employee::select('designation_id', 'department_id')
            //         ->where('id', $validated['employee_id'])
            //         ->first();

            //     if ($employee) {
            //         $emp_department = $employee->department_id;
            //         $emp_position = $employee->designation_id;
            //     }
            // }
            // dd($emp_department);
            // Handle file uploads

            if ($request->hasFile('attachmentD')) {
                $file = $request->file('attachmentD');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('attachments'), $filename);
                $validated['attachmentD'] = $filename;
            }
            if ($request->hasFile('attachmentE')) {
                $file = $request->file('attachmentE');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('attachments'), $filename);
                $validated['attachmentE'] = $filename;
            }

            // $firstModelData = session('first_model_data', []); // Ensure it's always an array
            // $filteredData = Arr::except($firstModelData, ['allocate_now']);

            // if (!empty($filteredData)) {
            //     $firstModel = Asset::updateOrCreate($filteredData);

            //     // $firstModel = $firstModel->id;
            //     // dd($firstModel);

            // } else {
            //     $firstModel = null;
            // }


            $asset_id = $asset->id;
            // dd($asset_id);
            if ($request->flexCheckAccountability && $request->flexCheckstaff) {
                // Both checked
                $Accedemployee = Employee::where('id', $validated['staff_id'])->first();

                AssetAssignment::updateOrCreate(
                    ['asset_id' => $asset_id], // Search criteria
                    [
                        'attachmentD' => $validated['attachmentD'] ?? null,
                        'department_id' => $Accedemployee->department_id,
                        'position_id' => $Accedemployee->designation_id,
                        'staff_id' => $validated['staff_id'] ?? null,
                        'attachmentE' => $validated['attachmentE'] ?? null,
                        'employee_id' => json_encode($validated['employee_id']),
                        'emp_department_id' => null,
                        'emp_position_id' => null,
                        'assigning_date' => $validated['assigning_date'],
                        'review_date' => $validated['review_date'],
                        'usage_purpose' => $validated['usage_purpose'],
                        'assigned_by' => auth()->user()->id,
                        'is_assigned' => true,
                    ]
                );

                // Update asset status
                Asset::findOrFail($asset_id)->update(['asset_status' => 'Assigned to staff']);
            } elseif ($request->flexCheckAccountability) {
                // Only Accountability checked
                $Accedemployee = Employee::where('id', $validated['staff_id'])->first();
                AssetAssignment::updateOrCreate(
                    ['asset_id' => $asset_id], // Search criteria
                    [
                        'attachmentD' => $validated['attachmentD'] ?? null,
                        'department_id' => $Accedemployee->department_id,
                        'position_id' => $Accedemployee->designation_id,
                        'staff_id' => $validated['staff_id'] ?? null,
                        'assigned_by' => auth()->user()->id,
                        'is_assigned' => false,
                    ]
                );

                // Update asset status
                Asset::findOrFail($asset_id)->update(['asset_status' => 'Assigned to Department']);
            } elseif ($request->flexCheckstaff) {
                // Only Staff checked


                AssetAssignment::updateOrCreate(
                    ['asset_id' => $asset_id], // Search criteria
                    [
                        'attachmentE' => $validated['attachmentE'] ?? null,
                        'employee_id' => json_encode($validated['employee_id']),
                        'emp_department_id' => null,
                        'emp_position_id' => null,
                        'assigning_date' => $validated['assigning_date'],
                        'review_date' => $validated['review_date'],
                        'usage_purpose' => $validated['usage_purpose'],
                        'assigned_by' => auth()->user()->id,
                        'is_assigned' => true,
                    ]
                );

                // Update asset status
                Asset::findOrFail($asset_id)->update(['asset_status' => 'Assigned to staff']);
            }
            Flasher::addSuccess('Asset assigned');

            return response()->json([
                'flasher' => Flasher::render(),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Flasher::addError('Validation error occurred.');
            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'errors' => $e->errors(),
            ], 422);
        }
    }

    public function updateassignAsset(Request $request)
    {
        try {


            // Validate Assignment Date Here

            $validated = $request->validate([
                'asset_id' => 'nullable',
                'flexCheckAccountability' => 'nullable',
                'attachmentD' => 'nullable|file',
                'staff_id' => 'nullable|exists:hrm_employees,id',
                'flexCheckstaff' => 'nullable',
                'attachmentE' => 'nullable|file',
                'employee_id' => 'nullable|exists:hrm_employees,id',
                'assigning_date' => 'nullable|date',
                'review_date' => 'nullable|date',
                'usage_purpose' => 'nullable|string',
            ]);

            $validated['department_id'] = $validated['department_id'] ?? null;
            $validated['position_id'] = $validated['position_id'] ?? null;
            $validated['attachmentD'] = $validated['attachmentD'] ?? null;
            $validated['attachmentE'] = $validated['attachmentE'] ?? null;
            $validated['employee_id'] = $validated['employee_id'] ?? null;

            $emp_department = null;
            $emp_position = null;


            // Validate Asset Data Here

            $assetData = json_decode($request->assetData, true);

            $assetValidated = Validator::make($assetData, [
                'asset_type' => 'required',
                'asset' => 'required',
                'assetId' => 'required',
                'manually_asset_id' => 'required',
                'asset_name' => 'required|string',
                'brand' => 'nullable|string',
                'model' => 'nullable|string',
                'serial_number' => 'nullable|string',
                'details' => 'nullable|string',
                'purchase_date' => 'nullable|string',
                'warranty_expiry_date' => 'nullable|string',
                'purchase_cost' => 'nullable|string',
                'condition' => 'nullable|string',
                'current_location' => 'nullable|string',
                'authorised_by' => 'nullable|string',
                'order_by' => 'nullable|string',
                'receive_by' => 'nullable|string',
                'allocate_now' => 'nullable|boolean',
            ])->validate();


            $AssetFindID = $validated['asset_id'] ? $validated['asset_id'] : $assetValidated['assetId'];
            $asset = Asset::find($AssetFindID);

            $asset->update(
                [
                    'asset_type' => $assetValidated['asset_type'],
                    'asset_id' => $assetValidated['asset'],
                    'manual_asset_id' => $assetValidated['manually_asset_id'],
                    'asset_name' => $assetValidated['asset_name'],
                    'brand' => $assetValidated['brand'] ?? null,
                    'model' => $assetValidated['model'] ?? null,
                    'serial_number' => $assetValidated['serial_number'] ?? null,
                    'details' => $assetData['details'] ?? null,
                    'purchase_date' => $assetValidated['purchase_date'] ?? null,
                    'warranty_expiry_date' => $assetValidated['warranty_expiry_date'] ?? null,
                    'purchase_cost' => $assetValidated['purchase_cost'] ?? null,
                    'condition' => $assetValidated['condition'] ?? null,
                    'current_location' => $assetData['current_location'] ?? null,
                    'asset_status' => 'Assigned to staff',
                    'authorised_by' => $assetData['authorised_by'] ?? null,
                    'order_by' => $assetData['order_by'] ?? null,
                    'receive_by' => $assetData['receive_by'] ?? null,
                ]
            );

            // Fetch employee details
            // if ($validated['employee_id']) {
            //     $employee = Employee::select('designation_id', 'department_id')
            //         ->where('id', $validated['employee_id'])
            //         ->first();

            //     if ($employee) {
            //         $emp_department = $employee->department_id;
            //         $emp_position = $employee->designation_id;
            //     }
            // }
            // dd($emp_department);
            // Handle file uploads



            // $firstModelData = session('first_model_data', []); // Ensure it's always an array
            // $filteredData = Arr::except($firstModelData, ['allocate_now']);

            // if (!empty($filteredData)) {
            //     $firstModel = Asset::updateOrCreate($filteredData);

            //     // $firstModel = $firstModel->id;
            //     // dd($firstModel);

            // } else {
            //     $firstModel = null;
            // }

            if ($request->hasFile('attachmentD')) {
                $file = $request->file('attachmentD');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('attachments'), $filename);
                $validated['attachmentD'] = $filename;
            }
            if ($request->hasFile('attachmentE')) {
                $file = $request->file('attachmentE');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('attachments'), $filename);
                $validated['attachmentE'] = $filename;
            }


            $asset_id = $asset->id;
            $AssetSpecificAssignment = AssetAssignment::where('asset_id', $asset_id)->first();
            // dd($asset_id);
            if ($request->flexCheckAccountability && $request->flexCheckstaff) {
                // Both checked
                $Accedemployee = Employee::where('id', $validated['staff_id'])->first();

                AssetAssignment::updateOrCreate(
                    ['asset_id' => $asset_id],
                    [
                        'attachmentD' => $validated['attachmentD'] ?? $AssetSpecificAssignment?->attachmentD,
                        'department_id' => $Accedemployee->department_id,
                        'position_id' => $Accedemployee->designation_id,
                        'staff_id' => $validated['staff_id'] ?? null,
                        'attachmentE' => $validated['attachmentE'] ?? $AssetSpecificAssignment?->attachmentE,
                        'employee_id' => $validated['employee_id'] ?  json_encode($validated['employee_id']) : null,
                        'emp_department_id' => null,
                        'emp_position_id' => null,
                        'assigning_date' => $validated['assigning_date'],
                        'review_date' => $validated['review_date'],
                        'usage_purpose' => $validated['usage_purpose'],
                        'assigned_by' => auth()->user()->id,
                        'is_assigned' => true,
                    ]
                );

                // Update asset status
                Asset::findOrFail($asset_id)->update(['asset_status' => 'Assigned to staff']);
            } elseif ($request->flexCheckAccountability) {
                // Only Accountability checked
                $Accedemployee = Employee::where('id', $validated['staff_id'])->first();
                AssetAssignment::updateOrCreate(
                    ['asset_id' => $asset_id], // Search criteria
                    [
                        'attachmentD' => $validated['attachmentD'] ?? $AssetSpecificAssignment?->attachmentD,
                        'department_id' => $Accedemployee->department_id,
                        'position_id' => $Accedemployee->designation_id,
                        'employee_id' =>  null,
                        'emp_department_id' => null,
                        'emp_position_id' => null,
                        'staff_id' => $validated['staff_id'] ?? null,
                        'assigned_by' => auth()->user()->id,
                        'is_assigned' => false,
                    ]
                );

                // Update asset status
                Asset::findOrFail($asset_id)->update(['asset_status' => 'Assigned to Department']);
            } elseif ($request->flexCheckstaff) {
                // Only Staff checked



                AssetAssignment::updateOrCreate(
                    ['asset_id' => $asset_id], // Search criteria
                    [
                        'attachmentE' => $validated['attachmentE'] ?? $AssetSpecificAssignment?->attachmentE,
                        'employee_id' => $validated['employee_id'] ?  json_encode($validated['employee_id']) : null,
                        'emp_department_id' => null,
                        'emp_position_id' => null,
                        'assigning_date' => $validated['assigning_date'],
                        'review_date' => $validated['review_date'],
                        'usage_purpose' => $validated['usage_purpose'],
                        'assigned_by' => auth()->user()->id,
                        'is_assigned' => true,
                    ]
                );

                // Update asset status
                Asset::findOrFail($asset_id)->update(['asset_status' => 'Assigned to staff']);
            }
            Flasher::addSuccess('Asset assigned');

            return response()->json([
                'flasher' => Flasher::render(),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Flasher::addError('Validation error occurred.');
            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'errors' => $e->errors(),
            ], 422);
        }
    }

    public function SpecificAssignAsset(Request $request)
    {

        try {


            // Validate Assignment Date Here

            $validated = $request->validate([
                'asset_id' => 'nullable',
                'flexCheckAccountability' => 'nullable',
                'attachmentD' => 'nullable|file',
                'staff_id' => 'nullable|exists:hrm_employees,id',
                'flexCheckstaff' => 'nullable',
                'attachmentE' => 'nullable|file',
                'employee_id' => 'nullable|exists:hrm_employees,id',
                'assigning_date' => 'nullable|date',
                'review_date' => 'nullable|date',
                'usage_purpose' => 'nullable|string',
            ]);

            $validated['department_id'] = $validated['department_id'] ?? null;
            $validated['position_id'] = $validated['position_id'] ?? null;
            $validated['attachmentD'] = $validated['attachmentD'] ?? null;
            $validated['attachmentE'] = $validated['attachmentE'] ?? null;
            $validated['employee_id'] = $validated['employee_id'] ?? null;

            $emp_department = null;
            $emp_position = null;

            if ($request->hasFile('attachmentD')) {
                $file = $request->file('attachmentD');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('attachments'), $filename);
                $validated['attachmentD'] = $filename;
            }
            if ($request->hasFile('attachmentE')) {
                $file = $request->file('attachmentE');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('attachments'), $filename);
                $validated['attachmentE'] = $filename;
            }



            $asset_id = $validated['asset_id'];
            $AssetSpecificAssignment = AssetAssignment::where('asset_id', $asset_id)->first();
            // dd($asset_id);
            if ($request->flexCheckAccountability && $request->flexCheckstaff) {
                // Both checked
                $Accedemployee = Employee::where('id', $validated['staff_id'])->first();

                AssetAssignment::updateOrCreate(
                    ['asset_id' => $asset_id],
                    [
                        'attachmentD' => $validated['attachmentD'] ?? $AssetSpecificAssignment?->attachmentD,
                        'department_id' => $Accedemployee->department_id,
                        'position_id' => $Accedemployee->designation_id,
                        'staff_id' => $validated['staff_id'] ?? null,
                        'attachmentE' => $validated['attachmentE'] ?? $AssetSpecificAssignment?->attachmentE,
                        'employee_id' => $validated['employee_id'] ?  json_encode($validated['employee_id']) : null,
                        'emp_department_id' => null,
                        'emp_position_id' => null,
                        'assigning_date' => $validated['assigning_date'],
                        'review_date' => $validated['review_date'],
                        'usage_purpose' => $validated['usage_purpose'],
                        'assigned_by' => auth()->user()->id,
                        'is_assigned' => true,
                    ]
                );

                // Update asset status
                Asset::findOrFail($asset_id)->update(['asset_status' => 'Assigned to staff']);
            } elseif ($request->flexCheckAccountability) {
                // Only Accountability checked
                $Accedemployee = Employee::where('id', $validated['staff_id'])->first();
                AssetAssignment::updateOrCreate(
                    ['asset_id' => $asset_id], // Search criteria
                    [
                        'attachmentD' => $validated['attachmentD'] ?? $AssetSpecificAssignment?->attachmentD,
                        'department_id' => $Accedemployee->department_id,
                        'position_id' => $Accedemployee->designation_id,
                        'employee_id' =>  null,
                        'emp_department_id' => null,
                        'emp_position_id' => null,
                        'staff_id' => $validated['staff_id'] ?? null,
                        'assigned_by' => auth()->user()->id,
                        'is_assigned' => false,
                    ]
                );

                // Update asset status
                Asset::findOrFail($asset_id)->update(['asset_status' => 'Assigned to Department']);
            } elseif ($request->flexCheckstaff) {
                // Only Staff checked


                AssetAssignment::updateOrCreate(
                    ['asset_id' => $asset_id], // Search criteria
                    [
                        'attachmentE' => $validated['attachmentE'] ?? $AssetSpecificAssignment?->attachmentE,
                        'employee_id' => $validated['employee_id'] ?  json_encode($validated['employee_id']) : null,
                        'emp_department_id' => null,
                        'emp_position_id' => null,
                        'assigning_date' => $validated['assigning_date'],
                        'review_date' => $validated['review_date'],
                        'usage_purpose' => $validated['usage_purpose'],
                        'assigned_by' => auth()->user()->id,
                        'is_assigned' => true,
                    ]
                );

                // Update asset status
                Asset::findOrFail($asset_id)->update(['asset_status' => 'Assigned to staff']);
            }
            Flasher::addSuccess('Asset assigned');

            return response()->json([
                'flasher' => Flasher::render(),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Flasher::addError('Validation error occurred.');
            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'errors' => $e->errors(),
            ], 422);
        }
    }


    public function getAssignments(Request $request)
    {
        $assets = Asset::with(['assignment.department', 'assignment.position', 'assignment.employee', 'assignment.empdepdartment', 'assignment.emppostion', 'assetType'])
            ->latest()->get()
            ->map(function ($asset) {
                $assignment = $asset->assignment;
                $hasAssignment = !empty($asset->assignment);

                $authorisedByEmployee = HRMEmployee::find($asset->authorised_by, ["id", "name"]);
                $orderByEmployee = HRMEmployee::find($asset->order_by, ["id", "name"]);
                $receiveByEmployee = HRMEmployee::find($asset->receive_by, ["id", "name"]);




                $employeeLinks = [];
                if ($assignment && $assignment->employee_id) {
                    $employeeIds = json_decode($assignment->employee_id, true);

                    if (is_array($employeeIds)) {
                        $employees = Employee::whereIn('id', $employeeIds)->get();

                        foreach ($employees as $emp) {
                            $employeeLinks[] = '<div style="display: flex; flex-direction: column;"><a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($emp->id)]) . '" target="_blank">' . $emp->name . '</a></div>';
                        }
                    }
                }

                $acc_employee = !empty($employeeLinks) ? implode($employeeLinks) : 'N/A';

                return [
                    'id' => $asset->id,
                    'asset_id' => $asset->asset_id,
                    'manually_asset_id' => $asset->manual_asset_id,
                    'asset_type' => $asset->assetType->name ?? '', // Access the name of the asset type
                    'asset_name' => $asset->asset_name ?? '',
                    'brand' => $asset->brand ?? '',
                    'model' => $asset->model ?? '',
                    'serial_number' => $asset->serial_number ?? '',
                    'details' => $asset->details ?? '',
                    'purchase_date' => $asset->purchase_date ?? '',
                    'warranty_expiry_date' => $asset->warranty_expiry_date ?? '',
                    'purchase_cost' => $asset->purchase_cost ?? '',
                    'condition' => $asset->condition ?? '',
                    'current_location' => $asset->current_location ?? null,
                    'authorised_by' => $authorisedByEmployee ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($authorisedByEmployee->id)]) . '" target="_blank">' . $authorisedByEmployee->name . '</a>'  : '',
                    'order_by' => $orderByEmployee ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($orderByEmployee->id)]) . '" target="_blank">' . $orderByEmployee->name . '</a>'  : '',
                    'receive_by' => $receiveByEmployee ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($receiveByEmployee->id)]) . '" target="_blank">' . $receiveByEmployee->name . '</a>'  : '',
                    'department_id' => $assignment->department->id ?? null,
                    'department_acc' => $assignment->department->name ?? null,
                    'position_id' => $assignment->position->id ?? null,
                    'position_acc' => $assignment->position->name ?? null,
                    'staff_id_uni' => $assignment?->staff->id ?? null,
                    'staff_id' => $assignment?->staff ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($assignment->staff->id)]) . '" target="_blank">' . $assignment->staff->name . '</a>' : '',
                    'staff_name' => $assignment?->staff ? $assignment->staff->name : '',
                    'documentD' => $assignment->attachmentD ?? null,
                    'department' => $assignment->empdepdartment->name ?? null,
                    'position' => $assignment->emppostion->name ?? null,
                    'employee_id' => $assignment ? json_decode($assignment->employee_id, true) : null,
                    'employee' => $assignment ? $acc_employee  : '',
                    'documentE' => $assignment->attachmentE ?? '',
                    'asset_status' => $asset->asset_status ?? '',
                    'assigned_by' => $assignment?->assignedBy ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($assignment->assignedBy->id)]) . '" target="_blank">' . $assignment->assignedBy->name . '</a>' : '',
                    'assignment_date' => $assignment->assigning_date ?? '',
                    'review_date' => $assignment->review_date ?? '',
                    'usage_purpose' => $assignment->usage_purpose ?? '',
                    'asset_location' => $asset->current_location ?? '',
                    'is_assigned' => $assignment->is_assigned ?? '',
                    'hasAssignment' => $hasAssignment,
                ];
            });

        return datatables()->of($assets)
            ->rawColumns(['authorised_by', 'order_by', 'receive_by', 'staff_id', 'assigned_by', 'employee'])
            ->make(true);
    }

    public function updateDocument(Request $request)
    {
        $validated = $request->validate([
            'assignment_id' => 'required|exists:asset_assignments,asset_id',
            'attachmentD' => 'required|file',
        ]);
        $assignment = AssetAssignment::where('asset_id', $validated['assignment_id'])->firstOrFail();

        // $assignment = AssetAssignment::findOrFail($validated['assignment_id']);
        // Delete the old document if it exists
        if ($assignment->attachmentD && Storage::exists($assignment->attachmentD)) {
            Storage::delete($assignment->attachmentD);
        }

        if ($request->hasFile('attachmentD')) {
            $file = $request->file('attachmentD');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('attachments'), $filename);
            $assignment->attachmentD = $filename;
        }

        // Save the updated assignment
        $assignment->save();
        Flasher::addSuccess('Document updated');

        return response()->json([
            'flasher' => Flasher::render(),
        ]);
    }

    public function deleteDocument($id)
    {
        // Fetch the asset assignment by ID
        $assignment = AssetAssignment::where('asset_id', $id)->firstOrFail();

        if ($assignment->attachmentD) {
            // Construct the full file path
            $filePath = public_path('/attachments/'  . $assignment->attachmentD);

            // Check if the file exists
            if (file_exists($filePath)) {
                // Delete the file from the server
                unlink($filePath);
                $assignment->attachmentD = null; // Remove the file reference in the database
                $assignment->save();
                Flasher::addSuccess('Document deleted');

                return response()->json([
                    'flasher' => Flasher::render(),
                ]);
            } else {
                Flasher::addSuccess('File not found on server');

                return response()->json([
                    'flasher' => Flasher::render(),
                ], 404);
            }
        }
        Flasher::addSuccess('No document found to delete');

        return response()->json([
            'flasher' => Flasher::render(),
        ], 404);
    }

    public function uploadDocument(Request $request)
    {
        $validated = $request->validate([
            'assignment_id' => 'required|exists:asset_assignments,asset_id',
            'attachmentD' => 'required|file',
        ]);

        // $assignment = AssetAssignment::findOrFail($validated['assignment_id']);
        $assignment = AssetAssignment::where('asset_id', $validated['assignment_id'])->firstOrFail();

        // Handle file upload
        if ($request->hasFile('attachmentD')) {
            $file = $request->file('attachmentD');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('attachments'), $filename);

            // Save the file path in the database
            $assignment->attachmentD = $filename;
            $assignment->save();
        }
        Flasher::addSuccess('Document uploaded');
        return response()->json([
            'flasher' => Flasher::render(),
        ]);
    }


    public function updateDocumentE(Request $request)
    {
        $validated = $request->validate([
            'assignment_id' => 'required|exists:asset_assignments,asset_id',
            'attachmentE' => 'required|file',
        ]);
        // $assignment = AssetAssignment::findOrFail($validated['assignment_id']);
        $assignment = AssetAssignment::where('asset_id', $validated['assignment_id'])->firstOrFail();

        // Delete the old document if it exists
        if ($assignment->attachmentE && Storage::exists($assignment->attachmentE)) {
            Storage::delete($assignment->attachmentE);
        }

        if ($request->hasFile('attachmentE')) {
            $file = $request->file('attachmentE');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('attachments'), $filename);
            $assignment->attachmentE =  $filename;
        }

        // Save the updated assignment
        $assignment->save();
        Flasher::addSuccess('Document updated');

        return response()->json([
            'success' => true,
            'flasher' => Flasher::render(),
        ]);
    }

    // assign document delete

    public function deleteDocumentE($id)
    {
        // Fetch the asset assignment by ID
        // $assignment = AssetAssignment::findOrFail($id);
        $assignment = AssetAssignment::where('asset_id', $id)->firstOrFail();

        if ($assignment->attachmentE) {
            // Construct the full file path
            $filePath = public_path('/attachments/' . $assignment->attachmentE);

            // Check if the file exists
            if (file_exists($filePath)) {
                // Delete the file from the server
                unlink($filePath);
                $assignment->attachmentE = null; // Remove the file reference in the database
                $assignment->save();

                Flasher::addSuccess('Document deleted');

                return response()->json([
                    'flasher' => Flasher::render(),
                ]);
            } else {
                Flasher::addSuccess('File not found on server');

                return response()->json([
                    'flasher' => Flasher::render(),
                ], 404);
            }
        }

        Flasher::addSuccess('No document found to delete');

        return response()->json([
            'flasher' => Flasher::render(),
        ], 404);
    }


    // assign document Uploads

    public function uploadDocumentE(Request $request)
    {
        $validated = $request->validate([
            'assignment_id' => 'required|exists:asset_assignments,asset_id',
            'attachmentE' => 'required|file',
        ]);
        $assignment = AssetAssignment::where('asset_id', $validated['assignment_id'])->firstOrFail();

        // $assignment = AssetAssignment::findOrFail($validated['assignment_id']);
        // Handle file upload
        if ($request->hasFile('attachmentE')) {
            $file = $request->file('attachmentE');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('attachments'), $filename);

            // Save the file path in the database
            $assignment->attachmentE = $filename;
            $assignment->save();
        }
        Flasher::addSuccess('Document uploaded');

        return response()->json([
            'flasher' => Flasher::render(),
        ]);
    }

    public function getNextAssetId($assetType)
    {

        // $prefix = ucfirst(strtolower(substr($assetType, 0, 3))); // Capitalize prefix

        // // Get the last asset with the same prefix
        // $lastAsset = Asset::where('asset_id', 'like', $prefix . '-%')
        //     ->orderBy('asset_id', 'desc')
        //     ->first();

        // // Determine the next sequence number
        // $nextSequence = $lastAsset
        //     ? intval(substr($lastAsset->asset_id, strlen($prefix) + 1)) + 1 // Adjust for hyphen
        //     : 1;

        // // Generate the next asset_id with 4-digit padding
        // $nextAssetId = $prefix . '-' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
        $assetType = AssetType::find($assetType); // Ensure input is the asset_type ID

        if (!$assetType) {
            return response()->json(['error' => 'Invalid asset type'], 400); // Handle invalid asset type gracefully
        }

        // Extract the first three letters of the asset type name, convert to lowercase
        // $prefix = strtolower(substr($assetType->name, 0, 3)); // "watch" becomes "wat"
        $prefix = ucfirst(ucwords(substr($assetType->name, 0, 3))); // "watch" becomes "Wat"

        // Get the last asset with the same prefix
        $lastAsset = Asset::where('asset_id', 'like', $prefix . '-%')
            ->orderBy('asset_id', 'desc')
            ->first();

        // Determine the next sequence number
        if ($lastAsset) {
            // Extract the numeric part of the asset_id
            $lastSequence = intval(substr($lastAsset->asset_id, strlen($prefix) + 1));
            $nextSequence = $lastSequence + 1; // Increment the sequence
        } else {
            $nextSequence = 1; // Start from 1 if no asset exists with this prefix
        }

        // Generate the new asset_id with a hyphen separator
        $nextAssetId = $prefix . '-' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
        $nextAssetId = strtoupper($nextAssetId);

        return response()->json(['nextAssetId' => $nextAssetId]);
    }

    public function returnform(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'asset_name' => 'required|exists:assets,asset_name',
            'returned_from' => 'required',
            'return_attachment' => 'nullable|file',
            'employee_id' => 'required|exists:hrm_employees,id',
        ]);

        if ($request->hasFile('attachmentE')) {
            $file = $request->file('attachmentE');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('attachments'), $filename);
            $validated['attachmentE'] = $filename;
        }

        if ($request->hasFile('return_attachment')) {
            $file = $request->File('return_attachment');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('attachments'), $filename);
            $validated['return_attachment'] = $filename;
        }

        $Employee = Employee::where('id', $validated['employee_id'])->first();

        AssetReturn::create([
            'asset_id' => $validated['asset_id'],
            'asset_name' => $validated['asset_name'],
            'returned_from' => json_encode($validated['returned_from']),
            'attachment' => $validated['return_attachment'] ?? null,
            'department_return_to' => $Employee->department_id,
            'position_return_to' => $Employee->designation_id,
            'employee_return_to' => $validated['employee_id'],
            'return_date' => $request->Return_Date ?? null,
            'reason_of_return' => $request->Return_Reason ?? null,
        ]);

        $Assignment = AssetAssignment::where('asset_id', $validated['asset_id'])->firstOrFail();
        $Assignment->update([
            'attachmentD' => null,
            'department_id' => null,
            'position_id' => null,
            'staff_id' => null,
            'attachmentE' => null,
            'employee_id' => null,
            'assigning_date' => null,
            'review_date' => null,
            'usage_purpose' => null,
            'assigned_by' => auth()->user()->id,
            'is_assigned' => false,
        ]);

        $asset = Asset::findOrFail($validated['asset_id']);
        $asset->update([
            'asset_status' => 'In Hand',
        ]);

        Flasher::addSuccess('Document Unassigned');

        return response()->json([
            'flasher' => Flasher::render(),
        ]);
    }

    public function destroy($id)
    {
        // Find and delete the asset
        $asset = Asset::findOrFail($id);
        $asset->delete();

        // Find and delete the related AssetAssignment, if it exists
        $assignment = AssetAssignment::where('asset_id', $id)->first();
        if ($assignment) {
            $assignment->delete();
        }

        Flasher::addSuccess('Asset deleted');

        return response()->json([
            'flasher' => Flasher::render(),
        ]);
    }

    public function getUserProfileAssets(Request $request)
    {

        $employee_id = $request->staff_id;

        $assets = AssetAssignment::whereJsonContains('employee_id', $employee_id)
            ->with(['asset', 'asset.assetType'])
            ->get();


        return datatables()->of($assets)
            ->addIndexColumn()
            ->addColumn('asset_id', function ($row) {
                $asset_id = $row->asset?->asset_id ?? '-';
                return $asset_id;
            })
            ->addColumn('asset_type', function ($row) {
                $asset_type = $row->asset?->assetType->name ?? '-';
                // $asset_type =  '-';
                return $asset_type;
            })
            ->addColumn('asset_name', function ($row) {
                $asset_name =  $row->asset?->asset_name ?? '-';

                return $asset_name;
            })
            ->addColumn('warranty_expiry_date', function ($row) {
                $asset_warranty_expiry_date = $row->asset?->warranty_expiry_date ?? '-';
                return $asset_warranty_expiry_date;
            })
            ->addColumn('purchase_cost', function ($row) {
                $asset_purchase_cost = $row->asset?->purchase_cost ?? '-';
                return $asset_purchase_cost;
            })
            ->addColumn('condition', function ($row) {
                $condition = $row->asset?->condition ?? '-';
                return $condition;
            })
            ->addColumn('assigned_by', function ($row) {
                //                $assignedBy = Employee::where('id', $row->employee_id)->first()->name;
                //                return $assignedBy ?? '-';
                $user = User::find($row->assigned_by);
                $employee = Employee::where('user_id', $user->id)->first();
                return $employee ? $employee?->name : '-';
            })
            ->addColumn('assignment_date', function ($row) {
                return $row->assigning_date
                    ? date('d-M-y', strtotime($row->assigning_date))
                    : '-';
            })
            ->addColumn('review_date', function ($row) {
                return $row->review_date
                    ? date('d-M-y', strtotime($row->review_date))
                    : '-';
            })
            ->addColumn('usage_purpose', function ($row) {
                return $row->usage_purpose ?? '-';
            })
            ->make(true);
    }

    public function accountableAsset(Request $request)
    {
        $staff_id = $request->staff_id;

        $assets = AssetAssignment::where('staff_id', $staff_id)
            ->with(['asset', 'asset.assetType'])
            ->get();

        return datatables()->of($assets)
            ->addIndexColumn()
            ->addColumn('asset_id', function ($row) {
                $asset_id = $row->asset?->asset_id ?? '-';
                return $asset_id;
            })
            ->addColumn('asset_type', function ($row) {
                $asset_type = $row->asset?->assetType->name ?? '-';
                // $asset_type =  '-';
                return $asset_type;
            })
            ->addColumn('asset_name', function ($row) {
                $asset_name =  $row->asset?->asset_name ?? '-';

                return $asset_name;
            })
            ->addColumn('warranty_expiry_date', function ($row) {
                $asset_warranty_expiry_date = $row->asset?->warranty_expiry_date ?? '-';
                return $asset_warranty_expiry_date;
            })
            ->addColumn('purchase_cost', function ($row) {
                $asset_purchase_cost = $row->asset?->purchase_cost ?? '-';
                return $asset_purchase_cost;
            })
            ->addColumn('condition', function ($row) {
                $condition = $row->asset?->condition ?? '-';
                return $condition;
            })
            ->addColumn('assigned_by', function ($row) {
                //                $assignedBy = Employee::where('id', $row->employee_id)->first()->name;
                //                return $assignedBy ?? '-';
                $user = User::find($row->assigned_by);
                $employee = Employee::where('user_id', $user->id)->first();
                return $employee ? $employee?->name : '-';
            })

            ->addColumn('authorize_staff', function ($row) {
                $employe_id = json_decode($row->employee_id, true);
                $employeeNames = Employee::whereIn('id', $employe_id)->pluck('name')->toArray();

                return $employeeNames;
            })

            ->addColumn('assignment_date', function ($row) {
                return $row->assigning_date
                    ? date('d-M-y', strtotime($row->assigning_date))
                    : '-';
            })
            ->addColumn('review_date', function ($row) {
                return $row->review_date
                    ? date('d-M-y', strtotime($row->review_date))
                    : '-';
            })
            ->addColumn('usage_purpose', function ($row) {
                return $row->usage_purpose ?? '-';
            })
            ->make(true);
    }
}
