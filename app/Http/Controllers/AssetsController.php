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
use App\Services\EmployeePermissionService;
use Carbon\Carbon;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Arr; // Import Arr helper
use Illuminate\Support\Facades\Validator;

class AssetsController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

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


    public function index(Request $request)
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $assetTypes = AssetType::orderBy('name', 'asc')->get(); // Assuming 'name' is the column for alphabetical order
        $departments = Department::orderBy('name', 'asc')->get(); // Assuming 'name' is the column for alphabetical order
        $positions = Position::orderBy('name', 'asc')->get(); // Assuming 'name' is the column for alphabetical order
        $employees = Employee::where('deleted_at', null)->whereIn('airport_id', $AuthEmployeeAirportIds)->orderBy('name', 'asc')->with(['airport:id,name,iata_code', 'position:id,name'])->get();
        $handling = Airport::whereIn('id', $AuthEmployeeAirportIds)->select('id', 'iata_code')->where('handling_airport', 1)->orderBy('iata_code')->get();

        // Save User Visit Activity Here

        $module = Module::where('name', 'Assets')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);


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

    public function AssetTypeShow(Request $request)
    {
        $assettype = AssetType::latest()->get();

        // Save User Visit Activity Here

        $module = Module::where('name', 'Asset Type')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);


        $formattedassettype = $assettype->map(function ($assettype) {
            $CreatedByEmployee = HRMEmployee::where("user_id", $assettype->created_by)->first(["id", "name"]);
            $UpdatedByEmployee = HRMEmployee::where("user_id", $assettype->updated_by)->first(["id", "name"]);
            return [
                'id' => $assettype->id,
                'name' => $assettype->name,
                'created_by' => $CreatedByEmployee
                    ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($CreatedByEmployee->id)]) . '" target="_blank">' . $CreatedByEmployee->name . '</a>'
                    : 'N/A',
                'created_date' => $assettype->created_date
                    ? Carbon::parse($assettype->created_date)->format('Y m d H:i')
                    : 'N/A',
                'updated_by' => $UpdatedByEmployee
                    ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($UpdatedByEmployee->id)]) . '" target="_blank">' . $UpdatedByEmployee->name . '</a>'
                    : 'N/A',
                'updated_date' => $assettype->updated_date
                    ? Carbon::parse($assettype->updated_date)->format('Y m d H:i')
                    : 'N/A',
                'actions' => (function () use ($assettype) {
                    $buttons = [];

                    if (auth()->user()->can('Asset Type Edit')) {
                        $buttons[] = '<button class="editBtn w-45px edit-btn" data-id="' . $assettype->id . '">Edit</button>';
                    }

                    if (auth()->user()->can('Asset Type Delete')) {
                        $buttons[] = '<button class="deleteBtn w-45px delete-btn" data-id="' . $assettype->id . '">Delete</button>';
                    }

                    // Apply rounded classes
                    if (count($buttons) === 1) {
                        $buttons[0] = str_replace('w-45px', 'w-45px rounded', $buttons[0]);
                    } elseif (count($buttons) === 2) {
                        $buttons[0] = str_replace('w-45px', 'w-45px rounded-start', $buttons[0]);
                        $buttons[1] = str_replace('w-45px', 'w-45px rounded-end', $buttons[1]);
                    }

                    return '<div class="btn-group btn-group-sm">' . implode('', $buttons) . '</div>';
                })(),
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
            $airport = Airport::where('iata_code', $request->input('current_location'))->first();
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
                    'current_location_id' => $airport?->id ?? null,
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


            // Save User Activity Here

            $AuthorisedBy = $request->filled('authorised_by') ? HRMEmployee::where('id', $request->input('authorised_by'))->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $OrderedBy = $request->filled('order_by') ? HRMEmployee::where('id', $request->input('order_by'))->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $ReceivedBy = $request->filled('receive_by') ? HRMEmployee::where('id', $request->input('receive_by'))->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;


            $CreatedValue = [
                ['key' => 'Asset Type', 'value' =>  $assetType != null ? ucwords($assetType->name) : 'N/A'],
                ['key' => 'Asset ID', 'value' =>  $asset_id ? $asset_id : 'N/A'],
                ['key' => 'Manually Asset ID', 'value' =>  $request->filled('manually_asset_id') ? $request->input('manually_asset_id') : 'N/A'],
                ['key' => 'Asset Name', 'value' =>  $request->filled('asset_name') ? $request->input('asset_name') : 'N/A'],
                ['key' => 'Brand', 'value' =>  $request->filled('brand') ? $request->input('brand') : 'N/A'],
                ['key' => 'Model', 'value' =>  $request->filled('model') ? $request->input('model') : 'N/A'],
                ['key' => 'Serial Number', 'value' =>  $request->filled('serial_number') ? $request->input('serial_number') : 'N/A'],
                ['key' => 'Details', 'value' =>  $request->filled('details') ? $request->input('details') : 'N/A'],
                ['key' => 'Purchase Date', 'value' =>  $request->filled('purchase_date') ? Carbon::parse($request->input('purchase_date'))->format('Y m d') : 'N/A'],
                ['key' => 'Warranty Date', 'value' =>  $request->filled('warranty_expiry_date') ? Carbon::parse($request->input('warranty_expiry_date'))->format('Y m d') : 'N/A'],
                ['key' => 'Purchase Cost', 'value' =>  $request->filled('purchase_cost') ? $request->input('purchase_cost') : 'N/A'],
                ['key' => 'Condition', 'value' =>  $request->filled('condition') ? $request->input('condition') : 'N/A'],
                ['key' => 'Current Location', 'value' =>  $request->filled('current_location')  ? $request->input('current_location') : 'N/A'],
                ['key' => 'Authorised By', 'value' =>  $AuthorisedBy != null ? ($AuthorisedBy->airport?->iata_code ?? '') . ' | ' . ($AuthorisedBy->position?->name ?? '') . ' | ' . $AuthorisedBy->name : 'N/A'],
                ['key' => 'Ordered By', 'value' =>  $OrderedBy != null ? ($OrderedBy->airport?->iata_code ?? '') . ' | ' . ($OrderedBy->position?->name ?? '') . ' | ' . $OrderedBy->name : 'N/A'],
                ['key' => 'Received By', 'value' =>  $ReceivedBy != null ? ($ReceivedBy->airport?->iata_code ?? '') . ' | ' . ($ReceivedBy->position?->name ?? '') . ' | ' . $ReceivedBy->name : 'N/A'],
                ['key' => 'Do you want to allocate?', 'value' =>  $request->filled('allocate_now') && $request->input('allocate_now') ? 'Yes' : 'No'],

            ];

            $module = Module::where('name', 'Asset')->first();


            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' =>  $request->filled('asset_name') ? $request->input('asset_name') : '',
                ]
            );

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

        // Save User Activity Here

        $OldAssetType = $asset->asset_type != null ? AssetType::find($asset->asset_type) : null;
        $OldAuthorisedBy = $asset->authorised_by ? HRMEmployee::where('id', $asset->authorised_by)->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
        $OldOrderedBy = $asset->order_by ? HRMEmployee::where('id', $asset->order_by)->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
        $OldReceivedBy = $asset->receive_by ? HRMEmployee::where('id', $asset->receive_by)->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;


        $oldValues = [
            'Asset Type' => $OldAssetType != null ? $OldAssetType->name : 'N/A',
            'Asset Id' => $asset->asset_id ? $asset->asset_id : 'N/A',
            'Manually Asset Id' => $asset->manual_asset_id ? $asset->manual_asset_id : 'N/A',
            'Asset Name' => $asset->asset_name ? $asset->asset_name : 'N/A',
            'Brand' => $asset->brand ? $asset->brand : 'N/A',
            'Model' => $asset->model ? $asset->model : 'N/A',
            'Serial Number' => $asset->serial_number ? $asset->serial_number : 'N/A',
            'Details' => $asset->details ? $asset->details : 'N/A',
            'Purchase Date' => $asset->purchase_date ? Carbon::parse($asset->purchase_date)->format('Y m d') : 'N/A',
            'Warranty Date' => $asset->warranty_expiry_date ? Carbon::parse($asset->warranty_expiry_date)->format('Y m d') : 'N/A',
            'Purchase Cost' => $asset->purchase_cost ? $asset->purchase_cost : 'N/A',
            'Condition' => $asset->condition ? $asset->condition : 'N/A',
            'Current Location' => $asset->current_location ? $asset->current_location : 'N/A',
            'Authorised By' => $OldAuthorisedBy != null ? ($OldAuthorisedBy->airport?->iata_code ?? '') . ' | ' . ($OldAuthorisedBy->position?->name ?? '') . ' | ' . $OldAuthorisedBy->name : 'N/A',
            'Ordered By' => $OldOrderedBy != null ? ($OldOrderedBy->airport?->iata_code ?? '') . ' | ' . ($OldOrderedBy->position?->name ?? '') . ' | ' . $OldOrderedBy->name : 'N/A',
            'Received By' => $OldReceivedBy != null ? ($OldReceivedBy->airport?->iata_code ?? '') . ' | ' . ($OldReceivedBy->position?->name ?? '') . ' | ' . $OldReceivedBy->name : 'N/A',
        ];

        $NewAssetType = $validatedData['asset_type'] != null ? AssetType::find($validatedData['asset_type']) : null;
        $NewAuthorisedBy = $validatedData['authorised_by'] ? HRMEmployee::where('id', $validatedData['authorised_by'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
        $NewOrderedBy = $validatedData['order_by'] ? HRMEmployee::where('id', $validatedData['order_by'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
        $NewReceivedBy = $validatedData['receive_by'] ? HRMEmployee::where('id', $validatedData['receive_by'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;


        $newValues = [
            'Asset Type' => $NewAssetType != null ? $NewAssetType->name : 'N/A',
            'Asset Id' => $validatedData['asset'] ? $validatedData['asset'] : 'N/A',
            'Manually Asset Id' => $validatedData['manually_asset_id'] ? $validatedData['manually_asset_id'] : 'N/A',
            'Asset Name' => $validatedData['asset_name'] ? $validatedData['asset_name'] : 'N/A',
            'Brand' => $validatedData['brand'] ? $validatedData['brand'] : 'N/A',
            'Model' => $validatedData['model'] ? $validatedData['model'] : 'N/A',
            'Serial Number' => $validatedData['serial_number'] ? $validatedData['serial_number'] : 'N/A',
            'Details' => $validatedData['details'] ? $validatedData['details'] : 'N/A',
            'Purchase Date' => $validatedData['purchase_date'] ? Carbon::parse($validatedData['purchase_date'])->format('Y m d') : 'N/A',
            'Warranty Date' => $validatedData['warranty_expiry_date'] ? Carbon::parse($validatedData['warranty_expiry_date'])->format('Y m d') : 'N/A',
            'Purchase Cost' => $validatedData['purchase_cost'] ? $validatedData['purchase_cost'] : 'N/A',
            'Condition' => $validatedData['condition'] ? $validatedData['condition'] : 'N/A',
            'Current Location' => $validatedData['current_location'] ? $validatedData['current_location'] : 'N/A',
            'Authorised By' => $NewAuthorisedBy != null ? ($NewAuthorisedBy->airport?->iata_code ?? '') . ' | ' . ($NewAuthorisedBy->position?->name ?? '') . ' | ' . $NewAuthorisedBy->name : 'N/A',
            'Ordered By' => $NewOrderedBy != null ? ($NewOrderedBy->airport?->iata_code ?? '') . ' | ' . ($NewOrderedBy->position?->name ?? '') . ' | ' . $NewOrderedBy->name : 'N/A',
            'Received By' => $NewReceivedBy != null ? ($NewReceivedBy->airport?->iata_code ?? '') . ' | ' . ($NewReceivedBy->position?->name ?? '') . ' | ' . $NewReceivedBy->name : 'N/A',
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
            $module = Module::where('name', 'Asset')->first();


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
                    'name' => $validatedData['asset_name'] ? $validatedData['asset_name'] : ''
                ]
            );
        }

        $airport = Airport::where('iata_code', $validatedData['current_location'])->first();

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
            'current_location_id' => $airport?->id ?? null,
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

            $airport = Airport::whereIn('iata_code', $assetData['current_location'])->first();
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
                'current_location_id' => $airport?->id ?? null,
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

            // Save User Activity Here

            $AuthorisedBy = $assetData['authorised_by'] ? HRMEmployee::where('id', $assetData['authorised_by'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $OrderedBy = $assetData['order_by'] ? HRMEmployee::where('id', $assetData['order_by'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $ReceivedBy = $assetData['receive_by'] ? HRMEmployee::where('id', $assetData['receive_by'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $AccStaff = $validated['staff_id'] ? HRMEmployee::where('id', $validated['staff_id'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $Employees = $validated['employee_id']
                ? HRMEmployee::whereIn('id', $validated['employee_id'])
                ->with(['airport:id,name,iata_code', 'position:id,name'])
                ->get()
                ->map(function ($emp) {
                    return ($emp->airport?->iata_code ?? '') . ' | ' . ($emp->position?->name ?? '') . ' | ' . $emp->name;
                })
                ->toArray()
                : null;


            $CreatedValue = [
                ['key' => 'Asset Type', 'value' =>  $assetType != null ? ucwords($assetType->name) : 'N/A'],
                ['key' => 'Asset ID', 'value' =>  $assetType_id ? $assetType_id : 'N/A'],
                ['key' => 'Manually Asset ID', 'value' =>  $assetValidated['manually_asset_id'] ? $assetValidated['manually_asset_id'] : 'N/A'],
                ['key' => 'Asset Name', 'value' =>  $assetValidated['asset_name'] ? $assetValidated['asset_name'] : 'N/A'],
                ['key' => 'Brand', 'value' =>  $assetValidated['brand'] ? $assetValidated['brand'] : 'N/A'],
                ['key' => 'Model', 'value' =>  $assetValidated['model'] ? $assetValidated['model'] : 'N/A'],
                ['key' => 'Serial Number', 'value' =>  $assetValidated['serial_number'] ? $assetValidated['serial_number'] : 'N/A'],
                ['key' => 'Details', 'value' =>  $assetData['details'] ? $assetData['details'] : 'N/A'],
                ['key' => 'Purchase Date', 'value' =>  $assetValidated['purchase_date'] ? Carbon::parse($assetValidated['purchase_date'])->format('Y m d') : 'N/A'],
                ['key' => 'Warranty Date', 'value' =>  $assetValidated['warranty_expiry_date'] ? Carbon::parse($assetValidated['warranty_expiry_date'])->format('Y m d') : 'N/A'],
                ['key' => 'Purchase Cost', 'value' =>  $assetValidated['purchase_cost'] ? $assetValidated['purchase_cost'] : 'N/A'],
                ['key' => 'Condition', 'value' =>  $assetValidated['condition'] ? $assetValidated['condition'] : 'N/A'],
                ['key' => 'Current Location', 'value' =>  $assetData['current_location']  ? $assetData['current_location'] : 'N/A'],
                ['key' => 'Authorised By', 'value' =>  $AuthorisedBy != null ? ($AuthorisedBy->airport?->iata_code ?? '') . ' | ' . ($AuthorisedBy->position?->name ?? '') . ' | ' . $AuthorisedBy->name : 'N/A'],
                ['key' => 'Ordered By', 'value' =>  $OrderedBy != null ? ($OrderedBy->airport?->iata_code ?? '') . ' | ' . ($OrderedBy->position?->name ?? '') . ' | ' . $OrderedBy->name : 'N/A'],
                ['key' => 'Received By', 'value' =>  $ReceivedBy != null ? ($ReceivedBy->airport?->iata_code ?? '') . ' | ' . ($ReceivedBy->position?->name ?? '') . ' | ' . $ReceivedBy->name : 'N/A'],
                ['key' => 'Do you want to allocate?', 'value' =>  $assetData['allocate_now'] ? 'Yes' : 'No'],
                ['key' => 'Asset Accountability', 'value' =>  $request->filled('flexCheckAccountability') && $request->flexCheckAccountability ? '✅' : '❌'],
                ['key' => 'Document', 'value' => $request->flexCheckAccountability &&  $request->hasFile('attachmentD') ? 'Attached' : 'Unattached'],
                ['key' => 'Accountable (Staff)', 'value' => $request->flexCheckAccountability &&  $AccStaff != null ? ($AccStaff->airport?->iata_code ?? '') . ' | ' . ($AccStaff->position?->name ?? '') . ' | ' . $AccStaff->name : 'N/A'],
                ['key' => 'Asset assign to staff', 'value' =>  $request->filled('flexCheckstaff') && $request->flexCheckstaff ? '✅' : '❌'],
                ['key' => 'Document', 'value' => $request->flexCheckstaff &&  $request->hasFile('attachmentE') ? 'Attached' : 'Unattached'],
                ['key' => 'Employees', 'value' => $request->flexCheckstaff && $Employees ? implode(', ', $Employees) : 'N/A'],
                ['key' => 'Assigning Date', 'value' => $request->flexCheckstaff && $validated['assigning_date'] ? Carbon::parse($validated['assigning_date'])->format('Y m d') : 'N/A'],
                ['key' => 'Review Date', 'value' => $request->flexCheckstaff && $validated['review_date'] ? Carbon::parse($validated['review_date'])->format('Y m d') : 'N/A'],
                ['key' => 'Usage Purpose', 'value' => $request->flexCheckstaff && $validated['usage_purpose'] ? $validated['usage_purpose'] : 'N/A'],
            ];

            $module = Module::where('name', 'Asset')->first();


            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' =>  $assetValidated['asset_name'] ? $assetValidated['asset_name'] : '',
                ]
            );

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

            // Save User Activity Here

            $OldAssetType = $asset->asset_type != null ? AssetType::find($asset->asset_type) : null;
            $OldAuthorisedBy = $asset->authorised_by ? HRMEmployee::where('id', $asset->authorised_by)->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $OldOrderedBy = $asset->order_by ? HRMEmployee::where('id', $asset->order_by)->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $OldReceivedBy = $asset->receive_by ? HRMEmployee::where('id', $asset->receive_by)->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $OldAssetAssign = AssetAssignment::where('asset_id', $asset->id)->first();
            $OldAccStaff = $OldAssetAssign != null &&  $OldAssetAssign->staff_id ? HRMEmployee::where('id', $OldAssetAssign->staff_id)->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $OldEmployees = $OldAssetAssign != null &&  $OldAssetAssign->employee_id
                ? HRMEmployee::whereIn('id', json_decode($OldAssetAssign->employee_id))
                ->with(['airport:id,name,iata_code', 'position:id,name'])
                ->get()
                ->map(function ($emp) {
                    return ($emp->airport?->iata_code ?? '') . ' | ' . ($emp->position?->name ?? '') . ' | ' . $emp->name;
                })
                ->toArray()
                : null;



            $oldValues = [
                'Asset Type' => $OldAssetType != null ? $OldAssetType->name : 'N/A',
                'Asset Id' => $asset->asset_id ? $asset->asset_id : 'N/A',
                'Manually Asset Id' => $asset->manual_asset_id ? $asset->manual_asset_id : 'N/A',
                'Asset Name' => $asset->asset_name ? $asset->asset_name : 'N/A',
                'Brand' => $asset->brand ? $asset->brand : 'N/A',
                'Model' => $asset->model ? $asset->model : 'N/A',
                'Serial Number' => $asset->serial_number ? $asset->serial_number : 'N/A',
                'Details' => $asset->details ? $asset->details : 'N/A',
                'Purchase Date' => $asset->purchase_date ? Carbon::parse($asset->purchase_date)->format('Y m d') : 'N/A',
                'Warranty Date' => $asset->warranty_expiry_date ? Carbon::parse($asset->warranty_expiry_date)->format('Y m d') : 'N/A',
                'Purchase Cost' => $asset->purchase_cost ? $asset->purchase_cost : 'N/A',
                'Condition' => $asset->condition ? $asset->condition : 'N/A',
                'Current Location' => $asset->current_location ? $asset->current_location : 'N/A',
                'Authorised By' => $OldAuthorisedBy != null ? ($OldAuthorisedBy->airport?->iata_code ?? '') . ' | ' . ($OldAuthorisedBy->position?->name ?? '') . ' | ' . $OldAuthorisedBy->name : 'N/A',
                'Ordered By' => $OldOrderedBy != null ? ($OldOrderedBy->airport?->iata_code ?? '') . ' | ' . ($OldOrderedBy->position?->name ?? '') . ' | ' . $OldOrderedBy->name : 'N/A',
                'Received By' => $OldReceivedBy != null ? ($OldReceivedBy->airport?->iata_code ?? '') . ' | ' . ($OldReceivedBy->position?->name ?? '') . ' | ' . $OldReceivedBy->name : 'N/A',
                'Received By' => $OldReceivedBy != null ? ($OldReceivedBy->airport?->iata_code ?? '') . ' | ' . ($OldReceivedBy->position?->name ?? '') . ' | ' . $OldReceivedBy->name : 'N/A',
                'Do you want to allocate?' => $OldAssetAssign != null ? 'Yes' : 'No',
                'Asset Accountability' => $OldAssetAssign != null && $OldAssetAssign->staff_id != null ? '✅' : '❌',
                'Accountable Document' => $OldAssetAssign != null && $OldAssetAssign->attachmentD != null ? 'Attached' : 'Unattached',
                'Accountable (Staff)' => $OldAccStaff != null ? ($OldAccStaff->airport?->iata_code ?? '') . ' | ' . ($OldAccStaff->position?->name ?? '') . ' | ' . $OldAccStaff->name : 'N/A',
                'Asset assign to staff' => $OldAssetAssign != null && $OldAssetAssign->is_assigned  ? '✅' : '❌',
                'Assigned Document' => $OldAssetAssign != null && $OldAssetAssign->attachmentE != null ? 'Attached' : 'Unattached',
                'Employees' => !empty($OldEmployees) ? implode(' , ', $OldEmployees) : 'N/A',
                'Assigning Date' => $OldAssetAssign != null && $OldAssetAssign->assigning_date != null ? Carbon::parse($OldAssetAssign->assigning_date)->format('Y m d') : 'N/A',
                'Review Date' => $OldAssetAssign != null && $OldAssetAssign->review_date != null ? Carbon::parse($OldAssetAssign->review_date)->format('Y m d') : 'N/A',
                'Usage Purpose' => $OldAssetAssign != null && $OldAssetAssign->usage_purpose != null ? $OldAssetAssign->usage_purpose : 'N/A',
            ];

            $NewAssetType = $assetValidated['asset_type'] != null ? AssetType::find($assetValidated['asset_type']) : null;
            $NewAuthorisedBy = $assetValidated['authorised_by'] ? HRMEmployee::where('id', $assetValidated['authorised_by'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $NewOrderedBy = $assetValidated['order_by'] ? HRMEmployee::where('id', $assetValidated['order_by'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $NewReceivedBy = $assetValidated['receive_by'] ? HRMEmployee::where('id', $assetValidated['receive_by'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $NewAccStaff = $validated['staff_id'] ? HRMEmployee::where('id', $validated['staff_id'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $NewEmployees = $validated['employee_id']
                ? HRMEmployee::whereIn('id', $validated['employee_id'])
                ->with(['airport:id,name,iata_code', 'position:id,name'])
                ->get()
                ->map(function ($emp) {
                    return ($emp->airport?->iata_code ?? '') . ' | ' . ($emp->position?->name ?? '') . ' | ' . $emp->name;
                })
                ->toArray()
                : null;


            $newValues = [
                'Asset Type' => $NewAssetType != null ? $NewAssetType->name : 'N/A',
                'Asset Id' => $assetValidated['asset'] ? $assetValidated['asset'] : 'N/A',
                'Manually Asset Id' => $assetValidated['manually_asset_id'] ? $assetValidated['manually_asset_id'] : 'N/A',
                'Asset Name' => $assetValidated['asset_name'] ? $assetValidated['asset_name'] : 'N/A',
                'Brand' => $assetValidated['brand'] ? $assetValidated['brand'] : 'N/A',
                'Model' => $assetValidated['model'] ? $assetValidated['model'] : 'N/A',
                'Serial Number' => $assetValidated['serial_number'] ? $assetValidated['serial_number'] : 'N/A',
                'Details' => $assetValidated['details'] ? $assetValidated['details'] : 'N/A',
                'Purchase Date' => $assetValidated['purchase_date'] ? Carbon::parse($assetValidated['purchase_date'])->format('Y m d') : 'N/A',
                'Warranty Date' => $assetValidated['warranty_expiry_date'] ? Carbon::parse($assetValidated['warranty_expiry_date'])->format('Y m d') : 'N/A',
                'Purchase Cost' => $assetValidated['purchase_cost'] ? $assetValidated['purchase_cost'] : 'N/A',
                'Condition' => $assetValidated['condition'] ? $assetValidated['condition'] : 'N/A',
                'Current Location' => $assetValidated['current_location'] ? $assetValidated['current_location'] : 'N/A',
                'Authorised By' => $NewAuthorisedBy != null ? ($NewAuthorisedBy->airport?->iata_code ?? '') . ' | ' . ($NewAuthorisedBy->position?->name ?? '') . ' | ' . $NewAuthorisedBy->name : 'N/A',
                'Ordered By' => $NewOrderedBy != null ? ($NewOrderedBy->airport?->iata_code ?? '') . ' | ' . ($NewOrderedBy->position?->name ?? '') . ' | ' . $NewOrderedBy->name : 'N/A',
                'Received By' => $NewReceivedBy != null ? ($NewReceivedBy->airport?->iata_code ?? '') . ' | ' . ($NewReceivedBy->position?->name ?? '') . ' | ' . $NewReceivedBy->name : 'N/A',
                'Do you want to allocate?' => $assetValidated['allocate_now'] ? 'Yes' : 'No',
                'Asset Accountability' => $request->filled('flexCheckAccountability') && $request->flexCheckAccountability != null ? '✅' : '❌',
                'Accountable Document' => $request->flexCheckAccountability && $request->hasFile('attachmentD') ? 'Attached' : 'Unattached',
                'Accountable (Staff)' => $request->flexCheckAccountability && $NewAccStaff != null ? ($NewAccStaff->airport?->iata_code ?? '') . ' | ' . ($NewAccStaff->position?->name ?? '') . ' | ' . $NewAccStaff->name : 'N/A',
                'Asset assign to staff' => $request->filled('flexCheckstaff') && $request->flexCheckstaff != null  ? '✅' : '❌',
                'Assigned Document' => $request->flexCheckstaff && $request->hasFile('attachmentE') ? 'Attached' : 'Unattached',
                'Employees' =>  $request->flexCheckstaff && !empty($NewEmployees) ? implode(' , ', $NewEmployees) : 'N/A',
                'Assigning Date' => $request->flexCheckstaff && $validated['assigning_date'] ? Carbon::parse($validated['assigning_date'])->format('Y m d') : 'N/A',
                'Review Date' => $request->flexCheckstaff && $validated['review_date'] ? Carbon::parse($validated['review_date'])->format('Y m d') : 'N/A',
                'Usage Purpose' => $request->flexCheckstaff && $validated['usage_purpose'] ? $validated['usage_purpose'] : 'N/A',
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
                $module = Module::where('name', 'Asset')->first();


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
                        'name' => $assetValidated['asset_name'] ? $assetValidated['asset_name'] : ''
                    ]
                );
            }

            $airport = Airport::where('iata_code', $assetData['current_location'])->first();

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
                    'current_location_id' => $airport?->id ?? null,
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

            // Save User Activity Here


            $AccStaff = $validated['staff_id'] ? HRMEmployee::where('id', $validated['staff_id'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $Employees = $validated['employee_id']
                ? HRMEmployee::whereIn('id', $validated['employee_id'])
                ->with(['airport:id,name,iata_code', 'position:id,name'])
                ->get()
                ->map(function ($emp) {
                    return ($emp->airport?->iata_code ?? '') . ' | ' . ($emp->position?->name ?? '') . ' | ' . $emp->name;
                })
                ->toArray()
                : null;


            $CreatedValue = [
                ['key' => 'Asset Accountability', 'value' =>  $request->filled('flexCheckAccountability') && $request->flexCheckAccountability ? '✅' : '❌'],
                ['key' => 'Document', 'value' => $request->flexCheckAccountability && $request->hasFile('attachmentD') ? 'Attached' : 'Unattached'],
                ['key' => 'Accountable (Staff)', 'value' => $request->flexCheckAccountability && $AccStaff != null ? ($AccStaff->airport?->iata_code ?? '') . ' | ' . ($AccStaff->position?->name ?? '') . ' | ' . $AccStaff->name : 'N/A'],
                ['key' => 'Asset assign to staff', 'value' =>  $request->filled('flexCheckstaff') && $request->flexCheckstaff ? '✅' : '❌'],
                ['key' => 'Document', 'value' =>  $request->flexCheckstaff && $request->hasFile('attachmentE') ? 'Attached' : 'Unattached'],
                ['key' => 'Employees', 'value' => $request->flexCheckstaff &&  $Employees ? implode(', ', $Employees) : 'N/A'],
                ['key' => 'Assigning Date', 'value' => $request->flexCheckstaff && $validated['assigning_date'] ? Carbon::parse($validated['assigning_date'])->format('Y m d') : 'N/A'],
                ['key' => 'Review Date', 'value' => $request->flexCheckstaff && $validated['review_date'] ? Carbon::parse($validated['review_date'])->format('Y m d') : 'N/A'],
                ['key' => 'Usage Purpose', 'value' => $request->flexCheckstaff && $validated['usage_purpose'] ? $validated['usage_purpose'] : 'N/A'],
            ];

            $module = Module::where('name', 'Asset')->first();
            $asset = $asset_id ? Asset::find($asset_id) : null;

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Updated',
                    'createdValue' =>  $CreatedValue,
                    'name' =>  'Assign ' . ($asset != null ? $asset->asset_name  : '') . ' Asset',
                ]
            );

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
        // Save User Visit Activity Here
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $module = Module::where('name', 'Asset List')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $assets = Asset::whereIn('current_location_id', $AuthEmployeeAirportIds)->with(['assignment.department', 'assignment.position', 'assignment.employee', 'assignment.empdepdartment', 'assignment.emppostion', 'assetType'])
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

        // Save User Activity Here

        $asset = $validated['assignment_id'] ? Asset::find($validated['assignment_id']) : null;
        $CreatedValue = [
            ['key' => 'Message', 'value' =>  'Accountable Document Updated'],
        ];

        $module = Module::where('name', 'Asset')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Updated',
                'createdValue' =>  $CreatedValue,
                'name' =>  $asset ? $asset->asset_name : '',
            ]
        );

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

                // Save User Activity Here

                $asset = $id ? Asset::find($id) : null;
                $CreatedValue = [
                    ['key' => 'Message', 'value' =>  'Accountable Document Deleted'],
                ];

                $module = Module::where('name', 'Asset')->first();


                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Deleted',
                        'createdValue' =>  $CreatedValue,
                        'name' =>  $asset ? $asset->asset_name : '',
                    ]
                );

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
        // Save User Activity Here

        $asset = $validated['assignment_id'] ? Asset::find($validated['assignment_id']) : null;
        $CreatedValue = [
            ['key' => 'Message', 'value' =>  'Accountable Document Uploaded'],
        ];

        $module = Module::where('name', 'Asset')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  $asset ? $asset->asset_name : '',
            ]
        );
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
        // Save User Activity Here

        $asset = $assignment ? Asset::find($assignment->asset_id) : null;
        $CreatedValue = [
            ['key' => 'Message', 'value' =>  'Assigned Document Updated'],
        ];

        $module = Module::where('name', 'Asset')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Updated',
                'createdValue' =>  $CreatedValue,
                'name' =>  $asset ? $asset->asset_name : '',
            ]
        );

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
                // Save User Activity Here

                $asset = $assignment ? Asset::find($assignment->asset_id) : null;
                $CreatedValue = [
                    ['key' => 'Message', 'value' =>  'Assigned Document Deleted'],
                ];

                $module = Module::where('name', 'Asset')->first();


                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Deleted',
                        'createdValue' =>  $CreatedValue,
                        'name' =>  $asset ? $asset->asset_name : '',
                    ]
                );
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
        // Save User Activity Here

        $asset = $assignment ? Asset::find($assignment->asset_id) : null;
        $CreatedValue = [
            ['key' => 'Message', 'value' =>  'Assigned Document Uploaded'],
        ];

        $module = Module::where('name', 'Asset')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  $asset ? $asset->asset_name : '',
            ]
        );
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
        $ReturnFrom = $Assignment?->staff_id != null ? HRMEmployee::where('id', $Assignment?->staff_id)->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;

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


        // Save User Activity Here

        $ReturnTo = $validated['employee_id'] ? HRMEmployee::where('id', $validated['employee_id'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;


        $CreatedValue = [
            ['key' => 'Asset Name', 'value' =>  $asset != null ? $asset->asset_name : 'N/A'],
            ['key' => 'Return Form', 'value' =>  $ReturnFrom != null ? ($ReturnFrom->airport?->iata_code ?? '') . ' | ' . ($ReturnFrom->position?->name ?? '') . ' | ' . $ReturnFrom->name : 'N/A'],
            ['key' => 'Document', 'value' =>  $request->hasFile('return_attachment') ? 'Attached' : 'Unattached'],
            ['key' => 'Employee Return To', 'value' =>  $ReturnTo != null ? ($ReturnTo->airport?->iata_code ?? '') . ' | ' . ($ReturnTo->position?->name ?? '') . ' | ' . $ReturnTo->name : 'N/A'],
            ['key' => 'Return Date', 'value' =>  $request->filled('Return_Date') ? Carbon::parse($request->Return_Date)->format('Y m d') : 'N/A'],
            ['key' => 'Reason Of Return', 'value' =>  $request->filled('Return_Reason') ? $request->Return_Reason : 'N/A'],
        ];

        $module = Module::where('name', 'Asset')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Updated',
                'createdValue' =>  $CreatedValue,
                'name' => 'Unassign ' . ($asset != null ? $asset->asset_name  : '') . ' Asset',
            ]
        );

        Flasher::addSuccess('Document Unassigned');

        return response()->json([
            'flasher' => Flasher::render(),
        ]);
    }

    public function destroy($id)
    {
        // Find and delete the asset
        $asset = Asset::findOrFail($id);

        // Save User Activity Here


        $module = Module::where('name', 'Asset')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' =>  $asset ? $asset->asset_name : '',
            ]
        );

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
