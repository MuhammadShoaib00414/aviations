<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airport;
use App\Models\Admin\Department;
use App\Models\Admin\EquipmentHours;
use Exception;
use App\Models\Equipment;
use Illuminate\Http\Request;
use App\Models\EquipmentType;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Support\Arr; // Import Arr helper

use App\Models\EquipmentAssignment;
use App\Models\HRM\Employee as HRMEmployee;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Carbon\Carbon;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class EquipmentsController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function getPositions(Request $request)
    {
        $positions = Position::where('department_id', $request->department_id)->get();
        return response()->json(['positions' => $positions]);
    }

    public function getEmployees(Request $request)
    {
        $employees = Employee::where('department_id', $request->department_id)->get();
        return response()->json(['employees' => $employees]);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|unique:equipment_types,name',
            ]);

            $equipmentType = EquipmentType::create([
                'name' => $request->name,
                'created_by' => auth()->user()->id,
                'created_date' => now(),
            ]);

            // Save User Activity Here
            $CreatedValue = [
                ['key' => 'Name', 'value' => ucwords($request->name)],
            ];

            $module = Module::where('name', 'Equipment Type')->first();



            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' => ucwords($request->name)
                ]
            );

            Flasher::addSuccess('Equipment Type Created');

            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(),
                'data' => $equipmentType,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Flasher::addError('Validation error occurred.');

            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
                'flasher' => Flasher::render(),
            ], 422);
        }
    }

    public function EquipmentTypeShow(Request $request)
    {
        $equipmentTypes = EquipmentType::latest()->get();

        // Save User Visit Activity Here

        $module = Module::where('name', 'Equipment Type')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);



        $formattedequipmentTypes = $equipmentTypes->map(function ($equipmentTypes) {
            $CreatedByEmployee = HRMEmployee::where("user_id", $equipmentTypes->created_by)->first(["id", "name"]);
            $UpdatedByEmployee = HRMEmployee::where("user_id", $equipmentTypes->updated_by)->first(["id", "name"]);


            return [
                'id' => $equipmentTypes->id,
                'name' => $equipmentTypes->name,
                'created_by' => $CreatedByEmployee
                    ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($CreatedByEmployee->id)]) . '" target="_blank">' . $CreatedByEmployee->name . '</a>'
                    : 'N/A',
                'created_date' => $equipmentTypes->created_date
                    ? Carbon::parse($equipmentTypes->created_date)->format('Y-m-d H:i')
                    : 'N/A',
                'updated_by' => $UpdatedByEmployee
                    ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($UpdatedByEmployee->id)]) . '" target="_blank">' . $UpdatedByEmployee->name . '</a>'
                    : 'N/A',
                'updated_date' => $equipmentTypes->updated_date
                    ? Carbon::parse($equipmentTypes->updated_date)->format('Y-m-d H:i')
                    : 'N/A',
                'actions' => (function () use ($equipmentTypes) {
                    $buttons = [];

                    if (auth()->user()->can('Equipment Type Edit')) {
                        $buttons[] = '<button class="editBtn w-45px edit-btn" data-id="' . $equipmentTypes->id . '">Edit</button>';
                    }

                    if (auth()->user()->can('Equipment Type Delete')) {
                        $buttons[] = '<button class="deleteBtn w-45px delete-btn" data-id="' . $equipmentTypes->id . '">Delete</button>';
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


        return response()->json(['data' => $formattedequipmentTypes]);
    }


    //Equipment Type Update

    public function updatetype(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:equipment_types,name,' . $id . '|max:100',
        ]);

        $equipmentType = EquipmentType::find($id);

        if (!$equipmentType) {
            return response()->json(['message' => 'Asset type not found'], 404);
        }

        // Save User Activity Here

        $oldValues = [
            'Name' => ucwords($equipmentType->name),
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
            $module = Module::where('name', 'Equipment Type')->first();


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

        $equipmentType->update([
            'name' => $data['name'],
            'updated_by' => Auth::user()->id, // Add your logic for updated_by
            'updated_date' => now(),
        ]);

        Flasher::addSuccess('Equipment Type updated');

        return response()->json([
            'flasher' => Flasher::render(),
        ]);
    }


    //Equipment Type Update Data Show

    public function edittype($id)
    {
        $equipmentType = EquipmentType::find($id);

        if (!$equipmentType) {
            return response()->json(['message' => 'Asset type not found'], 404);
        }

        return response()->json(['equipmentType' => $equipmentType]);
    }

    //Equipment Type Delete

    public function equipmentTypeDelete($id)
    {
        $equipmentTypes = EquipmentType::find($id);

        if (!$equipmentTypes) {
            return response()->json(['message' => 'Asset type not found'], 404);
        }
        // Save User Activity Here

        $module = Module::where('name', 'Equipment Type')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' => ucwords($equipmentTypes->name)
            ]
        );

        $equipmentTypes->delete();
        Flasher::addSuccess('Equipment type deleted');

        return response()->json([
            'flasher' => Flasher::render(),
        ]);
    }




    public function getEquipmentTypes()
    {
        $equipmentTypes = EquipmentType::latest()->get(['id', 'name']); // Get the latest data

        return response()->json([
            'success' => true,
            'data' => $equipmentTypes,
        ]);
    }

    public function getNextEquipmentId($equipmentType)
    {
        // $prefix = ucfirst(strtolower(substr($equipmentType, 0, 3))); // Capitalize prefix

        // // Get the last equipment with the same prefix
        // $lastEquipment = Equipment::where('equipment_id', 'like', $prefix . '-%')
        //     ->orderBy('equipment_id', 'desc')
        //     ->first();

        // // Determine the next sequence number
        // $nextSequence = $lastEquipment
        //     ? intval(substr($lastEquipment->equipment_id, strlen($prefix) + 1)) + 1 // Adjust for hyphen
        //     : 1;

        // // Generate the next equipment_id with 4-digit padding
        // $nextEquipmentId = $prefix . '-' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
        $equipmentType = EquipmentType::find($equipmentType); // Ensure input is the equipment_type ID

        if (!$equipmentType) {
            return response()->json(['error' => 'Invalid equipment type'], 400); // Handle invalid equipment type gracefully
        }

        // Extract the first three letters of the equipment type name, convert to lowercase
        $prefix = ucfirst(strtolower(substr($equipmentType->name, 0, 3)));

        // Get the last equipment with the same prefix
        $lastEquipment = Equipment::where('equipment_id', 'like', $prefix . '-%')
            ->orderBy('equipment_id', 'desc')
            ->first();

        // Determine the next sequence number
        if ($lastEquipment) {
            // Extract the numeric part of the equipment_id
            $lastSequence = intval(substr($lastEquipment->equipment_id, strlen($prefix) + 1));
            $nextSequence = $lastSequence + 1; // Increment the sequence
        } else {
            $nextSequence = 1; // Start from 1 if no equipment exists with this prefix
        }

        // Generate the new equipment_id with a hyphen separator
        $nextEquipmentId = $prefix . '-' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
        $nextEquipmentId = strtoupper($nextEquipmentId);


        return response()->json(['nextEquipmentId' => $nextEquipmentId]);
    }
    public function NewEquipment(Request $request)
    {
        try {
            // Validate the input
            $validatedData = $request->validate([
                'equipment_type' => 'required|string',
                'Equipment_name' => 'required|string',
                'manual_equipment_id' => 'required',
                'Company_name' => 'required|string',
                'Model' => 'nullable|string',
                'Serial_number' => 'nullable|string',
                'Registration_number' => 'nullable|string',
                'QR_code' => 'nullable|string',
                'Purchase_date'      => 'nullable|date|before:tomorrow',
                'Warranty_date'      => 'nullable|date|after_or_equal:Purchase_date',
                'authorised_by' => 'nullable|string',
                'order_by' => 'nullable|string',
                'receive_by' => 'nullable|string',
                'year_of_manufacture' => 'nullable|string',
                'details' => 'nullable|string',
                'fuel_type' => 'nullable|string',
                'operational_use' => 'nullable|string',
                'purchase_cost' => 'nullable|string',
                'current_value' => 'nullable|string',
                'asset_life_span' => 'nullable|string',
                'allocate_now2' => 'nullable|boolean',
            ]);

            $equipmentType = EquipmentType::find($request->input('equipment_type')); // Ensure input is the equipment_type ID

            if (!$equipmentType) {
                return response()->json(['error' => 'Invalid equipment type'], 400); // Handle invalid equipment type gracefully
            }

            // Extract the first three letters of the equipment type name, convert to lowercase
            $prefix = ucfirst(strtolower(substr($equipmentType->name, 0, 3)));
            // Get the last equipment with the same prefix
            $lastEquipment = Equipment::where('equipment_id', 'like', $prefix . '-%')
                ->orderBy('equipment_id', 'desc')
                ->first();

            // Determine the next sequence number
            if ($lastEquipment) {
                // Extract the numeric part of the equipment_id
                $lastSequence = intval(substr($lastEquipment->equipment_id, strlen($prefix) + 1));
                $nextSequence = $lastSequence + 1; // Increment the sequence
            } else {
                $nextSequence = 1; // Start from 1 if no equipment exists with this prefix
            }

            // Generate the new equipment_id with a hyphen separator
            $equipment_id = $prefix . '-' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
            $equipment_id = strtoupper($equipment_id); // Ensure the equipment_id is in uppercase


            // if (!$request->input('allocate_now2')) {
            // }

            $equipment = Equipment::create([
                'equipment_type' => $request->input('equipment_type'), // Correct way to get input
                'equipment_id' => $equipment_id, // Placeholder for now
                'manual_equipment_id' => $request->input('manual_equipment_id'),
                'equipment_name' => $request->input('Equipment_name'),
                'company_name' => $request->input('Company_name'),
                'model' => $request->input('Model') ?? null,
                'serial_number' => $request->input('Serial_number') ?? null,
                'registration_number' => $request->input('Registration_number') ?? null,
                'qr_code' => $request->input('QR_code') ?? null,
                'purchase_date' => $request->input('Purchase_date') ?? null,
                'warranty_date' => $request->input('Warranty_date') ?? null,
                'authorised_by' => $request->input('authorised_by') ?? null,
                'order_by' => $request->input('order_by') ?? null,
                'authorised_by' => $request->input('authorised_by') ?? null,
                'receive_by' => $request->input('receive_by') ?? null,
                'year_of_manufacture' => $request->input('year_of_manufacture') ?? null,
                'details' => $request->input('details') ?? null,
                'fuel_type' => $request->input('fuel_type') ?? null,
                'operational_use' => $request->input('operational_use') ?? null,
                'purchase_cost' => $request->input('purchase_cost') ?? null,
                'current_value' => $request->input('current_value') ?? null,
                'asset_life_span' => $request->input('asset_life_span') ?? null,
                'equipment_status' => 'In Stock'

            ]);

            // else {
            //     $equipment = session(['Equipment_first_model_data' => array_merge($validatedData, ['equipment_id' => $equipment_id])]);
            //     $EQfirstModelData = session('Equipment_first_model_data');
            // }
            // if ($request->allocate_now2) {

            //     Flasher::addSuccess('Equipment has been created and ready for assign');

            //     return response()->json([
            //         'success' => true,
            //         'redirect_to_assignment' => true,
            //         'data' => $EQfirstModelData ?? null,
            //         'equipment_id' => $equipment->id ?? null,
            //         'message' => 'Equipment has been created and ready for assign!',
            //     ]);
            // }

            // Save User Activity Here

            $AuthorisedBy = $request->filled('authorised_by') ? HRMEmployee::where('id', $request->input('authorised_by'))->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $OrderedBy = $request->filled('order_by') ? HRMEmployee::where('id', $request->input('order_by'))->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $ReceivedBy = $request->filled('receive_by') ? HRMEmployee::where('id', $request->input('receive_by'))->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;



            $CreatedValue = [
                ['key' => 'Equipment Type', 'value' =>  $equipmentType != null ? ucwords($equipmentType->name) : 'N/A'],
                ['key' => 'Equipment ID', 'value' =>  $equipment_id ? $equipment_id : 'N/A'],
                ['key' => 'Manually Equipment ID', 'value' =>  $request->filled('manual_equipment_id') ? $request->input('manual_equipment_id') : 'N/A'],
                ['key' => 'Equipment Name', 'value' =>  $request->filled('Equipment_name') ? $request->input('Equipment_name') : 'N/A'],
                ['key' => 'Company Name', 'value' =>  $request->filled('Company_name') ? $request->input('Company_name') : 'N/A'],
                ['key' => 'Model', 'value' =>  $request->filled('Model') ? $request->input('Model') : 'N/A'],
                ['key' => 'Serial Number', 'value' =>  $request->filled('Serial_number') ? $request->input('Serial_number') : 'N/A'],
                ['key' => 'Registration Number', 'value' =>  $request->filled('Registration_number') ? $request->input('Registration_number') : 'N/A'],
                ['key' => 'QR Code', 'value' =>  $request->filled('QR_code') ? $request->input('QR_code') : 'N/A'],
                ['key' => 'Purchase Date', 'value' =>  $request->filled('Purchase_date') ? Carbon::parse($request->input('Purchase_date'))->format('Y-m-d') : 'N/A'],
                ['key' => 'Warranty Date', 'value' =>  $request->filled('Warranty_date') ? Carbon::parse($request->input('Warranty_date'))->format('Y-m-d') : 'N/A'],
                ['key' => 'Authorised By', 'value' =>  $AuthorisedBy != null ? ($AuthorisedBy->airport?->iata_code ?? '') . ' | ' . ($AuthorisedBy->position?->name ?? '') . ' | ' . $AuthorisedBy->name : 'N/A'],
                ['key' => 'Ordered By', 'value' =>  $OrderedBy != null ? ($OrderedBy->airport?->iata_code ?? '') . ' | ' . ($OrderedBy->position?->name ?? '') . ' | ' . $OrderedBy->name : 'N/A'],
                ['key' => 'Received By', 'value' =>  $ReceivedBy != null ? ($ReceivedBy->airport?->iata_code ?? '') . ' | ' . ($ReceivedBy->position?->name ?? '') . ' | ' . $ReceivedBy->name : 'N/A'],
                ['key' => 'Year Of Manufacture', 'value' =>  $request->filled('year_of_manufacture') ? $request->input('year_of_manufacture') : 'N/A'],
                ['key' => 'Details', 'value' =>  $request->filled('details') ? $request->input('details') : 'N/A'],
                ['key' => 'Fuel Type', 'value' =>  $request->filled('fuel_type') ? $request->input('fuel_type') : 'N/A'],
                ['key' => 'Operation Use', 'value' =>  $request->filled('operational_use')  ? $request->input('operational_use') : 'N/A'],
                ['key' => 'Purchase Cost', 'value' =>  $request->filled('purchase_cost')  ? $request->input('purchase_cost') : 'N/A'],
                ['key' => 'Current Value', 'value' =>  $request->filled('current_value')  ? $request->input('current_value') : 'N/A'],
                ['key' => 'Asset Life Span', 'value' =>  $request->filled('asset_life_span')  ? $request->input('asset_life_span') . " Years" : 'N/A'],

            ];

            $module = Module::where('name', 'Equipment List')->first();


            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' =>  $request->filled('Equipment_name') ? $request->input('Equipment_name') : '',
                ]
            );

            Flasher::addSuccess('Equipment has been Created');

            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Flasher::addError('Validation error occurred.');
            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'errors' => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            Flasher::addError($e->getMessage());
            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'message' => $e->getMessage(),
            ], 400);
        }
    }



    public function getSpecificEquipAssignData(Request $request)
    {

        $equipAssigned = EquipmentAssignment::where('equipment_id', $request->equipId)->first();

        return response()->json([
            'status' => true,
            'id' => $equipAssigned->id,
            'equipment_id' => $equipAssigned->equipment_id,
            'asset_location' => $equipAssigned->asset_location,
            'department_id' => $equipAssigned->department_id,
            'position_id' => $equipAssigned->position_id,
            'employee_id' => $equipAssigned->employee_id,
            'assignment_date' => $equipAssigned->assignment_date,
            'accountability' => $equipAssigned->accountability,
            'acc_position' => $equipAssigned->acc_position,
            'acc_department' => $equipAssigned->acc_department,
            'acc_staff' => $equipAssigned->acc_staff,
            'assign_staff' => $equipAssigned->assign_staff,
            'message' => 'Equipment Assignment Data Fetch'

        ]);
    }

    public function EquipmentAssign(Request $request)
    {


        try {
            $validated = $request->validate([
                'asset_location' => 'nullable|string',
                'accountability' => 'nullable|string',
                'acc_attachment' => 'nullable|file',
                'acc_department' => 'nullable|string',
                'acc_position' => 'nullable|string',
                'acc_staff' => 'nullable|string',
                'assign_staff' => 'nullable|string',
                'attachment' => 'nullable|file',
                'department_id' => 'nullable',
                'position_id' => 'nullable',
                'employee_id' => 'nullable',
                'assignment_date' => 'nullable|date',
            ]);

            $defaults = [
                'asset_location' => null,
                'accountability' => null,
                'acc_attachment' => null,
                'acc_department' => null,
                'acc_position' => null,
                'acc_staff' => null,
                'assign_staff' => null,
                'attachment' => null,
                'department_id' => null,
                'position_id' => null,
                'employee_id' => null,
                'assignment_date' => null,
            ];

            $validated = array_merge($defaults, $validated);

            // Handle file uploads
            if ($request->hasFile('acc_attachment')) {
                $file = $request->file('acc_attachment');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('attachments'), $filename);
                $validated['acc_attachment'] = $filename;
            }

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('attachments'), $filename);
                $validated['attachment'] = $filename;
            }


            // Equipment Data Validate Here

            $EquipmentData = json_decode($request->EquipmentData, true);

            $ValidatedEquipmentData = Validator::make($EquipmentData, [
                'equipment_type' => 'required|string',
                'Equipment_name' => 'required|string',
                'Company_name' => 'required|string',
                'manual_equipment_id' => 'required',
                'Model' => 'nullable|string',
                'Serial_number' => 'nullable|string',
                'Registration_number' => 'nullable|string',
                'QR_code' => 'nullable|string',
                'Purchase_date'      => 'nullable|date|before:tomorrow',
                'Warranty_date'      => 'nullable|date|after_or_equal:Purchase_date',
                'authorised_by' => 'nullable|string',
                'order_by' => 'nullable|string',
                'receive_by' => 'nullable|string',
                'year_of_manufacture' => 'nullable|string',
                'details' => 'nullable|string',
                'fuel_type' => 'nullable|string',
                'operational_use' => 'nullable|string',
                'purchase_cost' => 'nullable|string',
                'current_value' => 'nullable|string',
                'asset_life_span' => 'nullable|string',
                'allocate_now2' => 'nullable|boolean',
            ])->validate();

            $equipmentType = EquipmentType::find($ValidatedEquipmentData['equipment_type']); // Ensure input is the equipment_type ID

            if (!$equipmentType) {
                return response()->json(['error' => 'Invalid equipment type'], 400); // Handle invalid equipment type gracefully
            }

            // Extract the first three letters of the equipment type name, convert to lowercase
            $prefix = ucfirst(strtolower(substr($equipmentType->name, 0, 3)));
            // Get the last equipment with the same prefix
            $lastEquipment = Equipment::where('equipment_id', 'like', $prefix . '-%')
                ->orderBy('equipment_id', 'desc')
                ->first();

            // Determine the next sequence number
            if ($lastEquipment) {
                // Extract the numeric part of the equipment_id
                $lastSequence = intval(substr($lastEquipment->equipment_id, strlen($prefix) + 1));
                $nextSequence = $lastSequence + 1; // Increment the sequence
            } else {
                $nextSequence = 1; // Start from 1 if no equipment exists with this prefix
            }

            // Generate the new equipment_id with a hyphen separator
            $equipment_id = $prefix . '-' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
            $equipment_id = strtoupper($equipment_id); // Ensure the equipment_id is in uppercase



            $equipment = Equipment::create([
                'equipment_type' => $ValidatedEquipmentData['equipment_type'], // Correct way to get input
                'equipment_id' => $equipment_id, // Placeholder for now
                'manual_equipment_id' => $ValidatedEquipmentData['manual_equipment_id'],
                'equipment_name' => $ValidatedEquipmentData['Equipment_name'],
                'company_name' => $ValidatedEquipmentData['Company_name'],
                'model' => $ValidatedEquipmentData['Model'] ?? null,
                'serial_number' => $ValidatedEquipmentData['Serial_number'] ?? null,
                'registration_number' => $ValidatedEquipmentData['Registration_number'] ?? null,
                'qr_code' => $ValidatedEquipmentData['QR_code'] ?? null,
                'purchase_date' => $ValidatedEquipmentData['Purchase_date'] ?? null,
                'warranty_date' => $ValidatedEquipmentData['Warranty_date'] ?? null,
                'authorised_by' => $ValidatedEquipmentData['authorised_by'] ?? null,
                'order_by' => $ValidatedEquipmentData['order_by'] ?? null,
                'authorised_by' => $ValidatedEquipmentData['authorised_by'] ?? null,
                'receive_by' => $ValidatedEquipmentData['receive_by'] ?? null,
                'year_of_manufacture' => $ValidatedEquipmentData['year_of_manufacture'] ?? null,
                'details' => $ValidatedEquipmentData['details'] ?? null,
                'fuel_type' => $ValidatedEquipmentData['fuel_type'] ?? null,
                'operational_use' => $ValidatedEquipmentData['operational_use'] ?? null,
                'purchase_cost' => $ValidatedEquipmentData['purchase_cost'] ?? null,
                'current_value' => $ValidatedEquipmentData['current_value'] ?? null,
                'asset_life_span' => $ValidatedEquipmentData['asset_life_span'] ?? null,
                'equipment_status' => 'In Stock'

            ]);


            // $firstModelData = session('Equipment_first_model_data', []);

            // $filteredData = Arr::except($firstModelData, ['allocate_now2']);


            // if (!empty($filteredData)) {
            //     $firstModel = Equipment::updateOrCreate(
            //         ['id' => $validated['equipment_ids']],
            //         [
            //             'equipment_type' => $filteredData['equipment_type'] ?? null,
            //             'equipment_id' => $filteredData['equipment_id'] ?? null,
            //             'equipment_name' => $filteredData['Equipment_name'] ?? null,
            //             'company_name' => $filteredData['Company_name'] ?? null,
            //             'model' => $filteredData['Model'] ?? null,
            //             'serial_number' => $filteredData['Serial_number'] ?? null,
            //             'registration_number' => $filteredData['Registration_number'] ?? null,
            //             'qr_code' => $filteredData['QR_code'] ?? null,
            //             'purchase_date' => $filteredData['Purchase_date'] ?? null,
            //             'warranty_date' => $filteredData['Warranty_date'] ?? null,
            //             'authorised_by' => $filteredData['authorised_by'] ?? null,
            //             'order_by' => $filteredData['order_by'] ?? null,
            //             'receive_by' => $filteredData['receive_by'] ?? null,
            //             'year_of_manufacture' => $filteredData['year_of_manufacture'] ?? null,
            //             'details' => $filteredData['details'] ?? null,
            //             'fuel_type' => $filteredData['fuel_type'] ?? null,
            //             'operational_use' => $filteredData['operational_use'] ?? null,
            //             'purchase_cost' => $filteredData['purchase_cost'] ?? null,
            //             'current_value' => $filteredData['current_value'] ?? null,
            //             'asset_life_span' => $filteredData['asset_life_span'] ?? null,
            //             'equipment_status' => 'In Stock',
            //         ]
            //     );
            // }




            $equipmentId = $equipment->id;
            $AccStaff = Employee::find($validated['acc_staff']);
            $airport = Airport::where('iata_code', $validated['asset_location'])->first();

            EquipmentAssignment::updateOrCreate(
                ['equipment_id' =>  $equipmentId], // Search criteria
                [
                    'accountability' => $validated['accountability'] ?? 'no',
                    'acc_attachment' => $validated['acc_attachment'],
                    'acc_department' => $AccStaff != null ? $AccStaff->department_id : null,
                    'acc_position' => $AccStaff != null ? $AccStaff->designation_id : null,
                    'acc_staff' => $validated['acc_staff'],
                    'assign_staff' => $validated['assign_staff'] ?? 'no',
                    'asset_location' => $validated['asset_location'],
                    'asset_location_id' => $airport?->id ?? null,
                    'attachment' => $validated['attachment'],
                    'position_id' => null,
                    'department_id' => null,
                    'employee_id' => json_encode($validated['employee_id']),
                    'assignment_date' => $validated['assignment_date'],
                ]
            );

            // Update asset status
            Equipment::findOrFail($equipmentId)->update(['equipment_status' => 'In Use']);



            // Save User Activity Here

            $AuthorisedBy = $ValidatedEquipmentData['authorised_by'] ? HRMEmployee::where('id', $ValidatedEquipmentData['authorised_by'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $OrderedBy = $ValidatedEquipmentData['order_by'] ? HRMEmployee::where('id', $ValidatedEquipmentData['order_by'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $ReceivedBy = $ValidatedEquipmentData['receive_by'] ? HRMEmployee::where('id', $ValidatedEquipmentData['receive_by'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $AccStaff = $validated['acc_staff'] ? HRMEmployee::where('id', $validated['acc_staff'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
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
                ['key' => 'Equipment Type', 'value' =>  $equipmentType != null ? ucwords($equipmentType->name) : 'N/A'],
                ['key' => 'Equipment ID', 'value' =>  $equipment_id ? $equipment_id : 'N/A'],
                ['key' => 'Manually Equipment ID', 'value' =>  $ValidatedEquipmentData['manual_equipment_id'] ? $ValidatedEquipmentData['manual_equipment_id'] : 'N/A'],
                ['key' => 'Equipment Name', 'value' =>  $ValidatedEquipmentData['Equipment_name'] ? $ValidatedEquipmentData['Equipment_name'] : 'N/A'],
                ['key' => 'Company Name', 'value' =>  $ValidatedEquipmentData['Company_name'] ? $ValidatedEquipmentData['Company_name'] : 'N/A'],
                ['key' => 'Model', 'value' =>  $ValidatedEquipmentData['Model'] ? $ValidatedEquipmentData['Model'] : 'N/A'],
                ['key' => 'Serial Number', 'value' =>  $ValidatedEquipmentData['Serial_number'] ? $ValidatedEquipmentData['Serial_number'] : 'N/A'],
                ['key' => 'Registration Number', 'value' =>  $ValidatedEquipmentData['Registration_number'] ? $ValidatedEquipmentData['Registration_number'] : 'N/A'],
                ['key' => 'QR Code', 'value' =>  $ValidatedEquipmentData['QR_code'] ? $ValidatedEquipmentData['QR_code'] : 'N/A'],
                ['key' => 'Purchase Date', 'value' =>  $ValidatedEquipmentData['Purchase_date'] ? Carbon::parse($ValidatedEquipmentData['Purchase_date'])->format('Y-m-d') : 'N/A'],
                ['key' => 'Warranty Date', 'value' =>  $ValidatedEquipmentData['Warranty_date'] ? Carbon::parse($ValidatedEquipmentData['Warranty_date'])->format('Y-m-d') : 'N/A'],
                ['key' => 'Authorised By', 'value' =>  $AuthorisedBy != null ? ($AuthorisedBy->airport?->iata_code ?? '') . ' | ' . ($AuthorisedBy->position?->name ?? '') . ' | ' . $AuthorisedBy->name : 'N/A'],
                ['key' => 'Ordered By', 'value' =>  $OrderedBy != null ? ($OrderedBy->airport?->iata_code ?? '') . ' | ' . ($OrderedBy->position?->name ?? '') . ' | ' . $OrderedBy->name : 'N/A'],
                ['key' => 'Received By', 'value' =>  $ReceivedBy != null ? ($ReceivedBy->airport?->iata_code ?? '') . ' | ' . ($ReceivedBy->position?->name ?? '') . ' | ' . $ReceivedBy->name : 'N/A'],
                ['key' => 'Year Of Manufacture', 'value' =>  $ValidatedEquipmentData['year_of_manufacture'] ? $ValidatedEquipmentData['year_of_manufacture'] : 'N/A'],
                ['key' => 'Details', 'value' =>  $ValidatedEquipmentData['details'] ? $ValidatedEquipmentData['details'] : 'N/A'],
                ['key' => 'Fuel Type', 'value' =>  $ValidatedEquipmentData['fuel_type'] ? $ValidatedEquipmentData['fuel_type'] : 'N/A'],
                ['key' => 'Operation Use', 'value' =>  $ValidatedEquipmentData['operational_use']  ? $ValidatedEquipmentData['operational_use'] : 'N/A'],
                ['key' => 'Purchase Cost', 'value' =>  $ValidatedEquipmentData['purchase_cost']  ? $ValidatedEquipmentData['purchase_cost'] : 'N/A'],
                ['key' => 'Current Value', 'value' =>  $ValidatedEquipmentData['current_value']  ? $ValidatedEquipmentData['current_value'] : 'N/A'],
                ['key' => 'Asset Life Span', 'value' =>  $ValidatedEquipmentData['asset_life_span']  ? $ValidatedEquipmentData['asset_life_span'] . " Years" : 'N/A'],
                ['key' => 'Equipment Accountability', 'value' =>  $validated['accountability']  ? '✅' : '❌'],
                ['key' => 'Document', 'value' => $validated['accountability'] &&  $request->hasFile('acc_attachment') ? 'Attached' : 'Unattached'],
                ['key' => 'Accountable (Staff)', 'value' => $validated['accountability'] &&  $AccStaff != null ? ($AccStaff->airport?->iata_code ?? '') . ' | ' . ($AccStaff->position?->name ?? '') . ' | ' . $AccStaff->name : 'N/A'],
                ['key' => 'Equipment assign to staff', 'value' =>  $validated['assign_staff'] ? '✅' : '❌'],
                ['key' => 'Asset Location', 'value' => $validated['assign_staff'] && $validated['asset_location'] ? $validated['asset_location'] : 'N/A'],
                ['key' => 'Document', 'value' => $validated['assign_staff'] &&  $request->hasFile('attachment') ? 'Attached' : 'Unattached'],
                ['key' => 'Authorized Users', 'value' => $validated['assign_staff'] && $Employees ? implode(', ', $Employees) : 'N/A'],
                ['key' => 'Assignment Date', 'value' => $validated['assign_staff'] && $validated['assignment_date'] ? Carbon::parse($validated['assignment_date'])->format('Y-m-d') : 'N/A'],
            ];

            $module = Module::where('name', 'Equipment List')->first();


            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' =>  $ValidatedEquipmentData['Equipment_name'] ? $ValidatedEquipmentData['Equipment_name'] : '',
                ]
            );

            Flasher::addSuccess('Equipment assigned');

            return response()->json([
                'flasher' => Flasher::render(),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Add error flash message
            Flasher::addError('Validation error occurred.');

            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            // Add generic error flash message
            Flasher::addError('An unexpected error occurred.');

            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function UpdateEquipmentAssign(Request $request)
    {


        try {
            $validated = $request->validate([
                'asset_location' => 'nullable|string',
                'EditAssignEquipId' => 'nullable',
                'accountability' => 'nullable|string',
                'acc_attachment' => 'nullable|file',
                'acc_department' => 'nullable|string',
                'acc_position' => 'nullable|string',
                'acc_staff' => 'nullable|string',
                'assign_staff' => 'nullable|string',
                'attachment' => 'nullable|file',
                'department_id' => 'nullable',
                'position_id' => 'nullable',
                'employee_id' => 'nullable|exists:hrm_employees,id',
                'assignment_date' => 'nullable|date',
            ]);

            $defaults = [
                'asset_location' => null,
                'accountability' => null,
                'acc_attachment' => null,
                'acc_department' => null,
                'acc_position' => null,
                'acc_staff' => null,
                'assign_staff' => null,
                'attachment' => null,
                'department_id' => null,
                'position_id' => null,
                'employee_id' => null,
                'assignment_date' => null,
            ];

            $validated = array_merge($defaults, $validated);

            // Handle file uploads
            if ($request->hasFile('acc_attachment')) {
                $file = $request->file('acc_attachment');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('attachments'), $filename);
                $validated['acc_attachment'] = $filename;
            }

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('attachments'), $filename);
                $validated['attachment'] = $filename;
            }


            // Equipment Data Validate Here

            $EquipmentData = json_decode($request->EquipmentData, true);

            $ValidatedEquipmentData = Validator::make($EquipmentData, [
                'equipment_type' => 'required|string',
                'Equipment_name' => 'required|string',
                'equipment' => 'required',
                'Company_name' => 'required|string',
                'Equipment_ID' => 'required',
                'manual_equipment_id' => 'required',
                'Model' => 'nullable|string',
                'Serial_number' => 'nullable|string',
                'Registration_number' => 'nullable|string',
                'QR_code' => 'nullable|string',
                'Purchase_date'      => 'nullable|date|before:tomorrow',
                'Warranty_date'      => 'nullable|date|after_or_equal:Purchase_date',
                'authorised_by' => 'nullable|string',
                'order_by' => 'nullable|string',
                'receive_by' => 'nullable|string',
                'year_of_manufacture' => 'nullable|string',
                'details' => 'nullable|string',
                'fuel_type' => 'nullable|string',
                'operational_use' => 'nullable|string',
                'purchase_cost' => 'nullable|string',
                'current_value' => 'nullable|string',
                'asset_life_span' => 'nullable|string',
                'allocate_now2' => 'nullable|boolean',
            ])->validate();



            $EquipmentID = $validated['EditAssignEquipId'] ? $validated['EditAssignEquipId'] : $ValidatedEquipmentData['Equipment_ID'];
            $equipment = Equipment::find($EquipmentID);

            // Save User Activity Here

            $OldEquipment = Equipment::find($equipment->id);
            $OldEquipmentType = $OldEquipment->equipment_type != null ? EquipmentType::find($OldEquipment->equipment_type) : null;
            $OldAuthorisedBy = $OldEquipment->authorised_by ? HRMEmployee::where('id', $OldEquipment->authorised_by)->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $OldOrderedBy = $OldEquipment->order_by ? HRMEmployee::where('id', $OldEquipment->order_by)->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $OldReceivedBy = $OldEquipment->receive_by ? HRMEmployee::where('id', $OldEquipment->receive_by)->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $OldEquipmentAssign = EquipmentAssignment::where('equipment_id', $OldEquipment->id)->first();
            $OldAccStaff = $OldEquipmentAssign != null &&  $OldEquipmentAssign->acc_staff ? HRMEmployee::where('id', $OldEquipmentAssign->acc_staff)->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $OldEmployees = $OldEquipmentAssign != null &&  $OldEquipmentAssign->employee_id
                ? HRMEmployee::whereIn('id', json_decode($OldEquipmentAssign->employee_id))
                ->with(['airport:id,name,iata_code', 'position:id,name'])
                ->get()
                ->map(function ($emp) {
                    return ($emp->airport?->iata_code ?? '') . ' | ' .
                        ($emp->position?->name ?? '') . ' | ' . $emp->name;
                })
                ->toArray()
                : null;



            $oldValues = [
                'Equipment Type' => $OldEquipmentType != null ? $OldEquipmentType->name : 'N/A',
                'Equipment Id' => $OldEquipment->equipment_id ? $OldEquipment->equipment_id : 'N/A',
                'Manually Equipment Id' => $OldEquipment->manual_equipment_id ? $OldEquipment->manual_equipment_id : 'N/A',
                'Equipment Name' => $OldEquipment->equipment_name ? $OldEquipment->equipment_name : 'N/A',
                'Company Name' => $OldEquipment->company_name ? $OldEquipment->company_name : 'N/A',
                'Model' => $OldEquipment->model ? $OldEquipment->model : 'N/A',
                'Serial Number' => $OldEquipment->serial_number ? $OldEquipment->serial_number : 'N/A',
                'Registration Number' => $OldEquipment->registration_number ? $OldEquipment->registration_number : 'N/A',
                'QR Code' => $OldEquipment->qr_code ? $OldEquipment->qr_code : 'N/A',
                'Purchase Date' => $OldEquipment->purchase_date ? Carbon::parse($OldEquipment->purchase_date)->format('Y-m-d') : 'N/A',
                'Warranty Date' => $OldEquipment->warranty_date ? Carbon::parse($OldEquipment->warranty_date)->format('Y-m-d') : 'N/A',
                'Authorised By' => $OldAuthorisedBy != null ? ($OldAuthorisedBy->airport?->iata_code ?? '') . ' | ' . ($OldAuthorisedBy->position?->name ?? '') . ' | ' . $OldAuthorisedBy->name : 'N/A',
                'Ordered By' => $OldOrderedBy != null ? ($OldOrderedBy->airport?->iata_code ?? '') . ' | ' . ($OldOrderedBy->position?->name ?? '') . ' | ' . $OldOrderedBy->name : 'N/A',
                'Received By' => $OldReceivedBy != null ? ($OldReceivedBy->airport?->iata_code ?? '') . ' | ' . ($OldReceivedBy->position?->name ?? '') . ' | ' . $OldReceivedBy->name : 'N/A',
                'Year Of Manufacture' => $OldEquipment->year_of_manufacture ? $OldEquipment->year_of_manufacture : 'N/A',
                'Details' => $OldEquipment->details ? $OldEquipment->details : 'N/A',
                'Fuel Type' => $OldEquipment->fuel_type ? $OldEquipment->fuel_type : 'N/A',
                'Operation Use' => $OldEquipment->operational_use ? $OldEquipment->operational_use : 'N/A',
                'Purchase Cost' => $OldEquipment->purchase_cost ? $OldEquipment->purchase_cost : 'N/A',
                'Current Value' => $OldEquipment->current_value ? $OldEquipment->current_value : 'N/A',
                'Asset Life Span' => $OldEquipment->asset_life_span ? $OldEquipment->asset_life_span . " Years" : 'N/A',
                'Do you want to allocate?' => $OldEquipmentAssign != null ? 'Yes' : 'No',
                'Equipment Accountability' => $OldEquipmentAssign != null && $OldEquipmentAssign->accountability == "yes" ? '✅' : '❌',
                'Accountable Document' => $OldEquipmentAssign != null && $OldEquipmentAssign->acc_attachment != null ? 'Attached' : 'Unattached',
                'Accountable (Staff)' => $OldAccStaff != null ? ($OldAccStaff->airport?->iata_code ?? '') . ' | ' . ($OldAccStaff->position?->name ?? '') . ' | ' . $OldAccStaff->name : 'N/A',
                'Equipment assign to staff' => $OldEquipmentAssign != null && $OldEquipmentAssign->assign_staff == "yes"  ? '✅' : '❌',
                'Asset Location' => $OldEquipmentAssign->asset_location ? $OldEquipmentAssign->asset_location : 'N/A',
                'Assigned Document' => $OldEquipmentAssign != null && $OldEquipmentAssign->attachment != null ? 'Attached' : 'Unattached',
                'Authorized Users' => !empty($OldEmployees) ? implode(' , ', $OldEmployees) : 'N/A',
                'Assignment Date' => $OldEquipmentAssign != null && $OldEquipmentAssign->assignment_date != null ? Carbon::parse($OldEquipmentAssign->assignment_date)->format('Y-m-d') : 'N/A',
            ];

            $NewEquipType = $ValidatedEquipmentData['equipment_type'] != null ? EquipmentType::find($ValidatedEquipmentData['equipment_type']) : null;
            $NewAuthorisedBy = $ValidatedEquipmentData['authorised_by'] ? HRMEmployee::where('id', $ValidatedEquipmentData['authorised_by'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $NewOrderedBy = $ValidatedEquipmentData['order_by'] ? HRMEmployee::where('id', $ValidatedEquipmentData['order_by'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $NewReceivedBy = $ValidatedEquipmentData['receive_by'] ? HRMEmployee::where('id', $ValidatedEquipmentData['receive_by'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
            $NewAccStaff = $validated['acc_staff'] ? HRMEmployee::where('id', $validated['acc_staff'])->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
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
                'Equipment Type' => $NewEquipType != null ? $NewEquipType->name : 'N/A',
                'Equipment Id' => $ValidatedEquipmentData['equipment'] ? $ValidatedEquipmentData['equipment'] : 'N/A',
                'Manually Equipment Id' => $ValidatedEquipmentData['manual_equipment_id'] ? $ValidatedEquipmentData['manual_equipment_id'] : 'N/A',
                'Equipment Name' => $ValidatedEquipmentData['Equipment_name'] ? $ValidatedEquipmentData['Equipment_name'] : 'N/A',
                'Company Name' => $ValidatedEquipmentData['Company_name'] ? $ValidatedEquipmentData['Company_name'] : 'N/A',
                'Model' => $ValidatedEquipmentData['Model']  ? $ValidatedEquipmentData['Model'] : 'N/A',
                'Serial Number' => $ValidatedEquipmentData['Serial_number']  ? $ValidatedEquipmentData['Serial_number']  : 'N/A',
                'Registration Number' => $ValidatedEquipmentData['Registration_number']  ? $ValidatedEquipmentData['Registration_number']  : 'N/A',
                'QR Code' => $ValidatedEquipmentData['QR_code']  ? $ValidatedEquipmentData['QR_code']  : 'N/A',
                'Purchase Date' => $ValidatedEquipmentData['Purchase_date']  ? Carbon::parse($ValidatedEquipmentData['Purchase_date'])->format('Y-m-d') : 'N/A',
                'Warranty Date' => $ValidatedEquipmentData['Warranty_date']  ? Carbon::parse($ValidatedEquipmentData['Warranty_date'])->format('Y-m-d') : 'N/A',
                'Authorised By' => $NewAuthorisedBy != null ? ($NewAuthorisedBy->airport?->iata_code ?? '') . ' | ' . ($NewAuthorisedBy->position?->name ?? '') . ' | ' . $NewAuthorisedBy->name : 'N/A',
                'Ordered By' => $NewOrderedBy != null ? ($NewOrderedBy->airport?->iata_code ?? '') . ' | ' . ($NewOrderedBy->position?->name ?? '') . ' | ' . $NewOrderedBy->name : 'N/A',
                'Received By' => $NewReceivedBy != null ? ($NewReceivedBy->airport?->iata_code ?? '') . ' | ' . ($NewReceivedBy->position?->name ?? '') . ' | ' . $NewReceivedBy->name : 'N/A',
                'Year Of Manufacture' => $ValidatedEquipmentData['year_of_manufacture'] ? $ValidatedEquipmentData['year_of_manufacture'] : 'N/A',
                'Details' => $ValidatedEquipmentData['details'] ? $ValidatedEquipmentData['details'] : 'N/A',
                'Fuel Type' => $ValidatedEquipmentData['fuel_type'] ? $ValidatedEquipmentData['fuel_type'] : 'N/A',
                'Operation Use' => $ValidatedEquipmentData['operational_use'] ? $ValidatedEquipmentData['operational_use'] : 'N/A',
                'Purchase Cost' => $ValidatedEquipmentData['purchase_cost'] ? $ValidatedEquipmentData['purchase_cost'] : 'N/A',
                'Current Value' => $ValidatedEquipmentData['current_value'] ? $ValidatedEquipmentData['current_value'] : 'N/A',
                'Asset Life Span' => $ValidatedEquipmentData['asset_life_span'] ? $ValidatedEquipmentData['asset_life_span'] . " Years" : 'N/A',
                'Do you want to allocate?' => $ValidatedEquipmentData['allocate_now2'] ? 'Yes' : 'No',
                'Equipment Accountability' => $validated['accountability'] ? '✅' : '❌',
                'Accountable Document' => $request->hasFile('acc_attachment') ? 'Attached' : 'Unattached',
                'Accountable (Staff)' => $NewAccStaff != null ? ($NewAccStaff->airport?->iata_code ?? '') . ' | ' . ($NewAccStaff->position?->name ?? '') . ' | ' . $NewAccStaff->name : 'N/A',
                'Equipment assign to staff' => $validated['assign_staff']  ? '✅' : '❌',
                'Asset Location' => $validated['asset_location'] ? $validated['asset_location'] : 'N/A',
                'Assigned Document' =>  $request->hasFile('attachment') ? 'Attached' : 'Unattached',
                'Authorized Users' => !empty($NewEmployees) ? implode(' , ', $NewEmployees) : 'N/A',
                'Assignment Date' =>  $validated['assignment_date'] != null ? Carbon::parse($validated['assignment_date'])->format('Y-m-d') : 'N/A',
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
                $module = Module::where('name', 'Equipment List')->first();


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
                        'name' => $ValidatedEquipmentData['Equipment_name'] ? $ValidatedEquipmentData['Equipment_name'] : ''
                    ]
                );
            }




            $equipment->update([
                'equipment_type' => $ValidatedEquipmentData['equipment_type'], // Correct way to get input
                'equipment_id' => $ValidatedEquipmentData['equipment'], // Placeholder for now
                'manual_equipment_id' => $ValidatedEquipmentData['manual_equipment_id'],
                'equipment_name' => $ValidatedEquipmentData['Equipment_name'],
                'company_name' => $ValidatedEquipmentData['Company_name'],
                'model' => $ValidatedEquipmentData['Model'] ?? null,
                'serial_number' => $ValidatedEquipmentData['Serial_number'] ?? null,
                'registration_number' => $ValidatedEquipmentData['Registration_number'] ?? null,
                'qr_code' => $ValidatedEquipmentData['QR_code'] ?? null,
                'purchase_date' => $ValidatedEquipmentData['Purchase_date'] ?? null,
                'warranty_date' => $ValidatedEquipmentData['Warranty_date'] ?? null,
                'order_by' => $ValidatedEquipmentData['order_by'] ?? null,
                'authorised_by' => $ValidatedEquipmentData['authorised_by'] ?? null,
                'receive_by' => $ValidatedEquipmentData['receive_by'] ?? null,
                'year_of_manufacture' => $ValidatedEquipmentData['year_of_manufacture'] ?? null,
                'details' => $ValidatedEquipmentData['details'] ?? null,
                'fuel_type' => $ValidatedEquipmentData['fuel_type'] ?? null,
                'operational_use' => $ValidatedEquipmentData['operational_use'] ?? null,
                'purchase_cost' => $ValidatedEquipmentData['purchase_cost'] ?? null,
                'current_value' => $ValidatedEquipmentData['current_value'] ?? null,
                'asset_life_span' => $ValidatedEquipmentData['asset_life_span'] ?? null,
                'equipment_status' => 'In Stock'

            ]);


            // $firstModelData = session('Equipment_first_model_data', []);

            // $filteredData = Arr::except($firstModelData, ['allocate_now2']);


            // if (!empty($filteredData)) {
            //     $firstModel = Equipment::updateOrCreate(
            //         ['id' => $validated['equipment_ids']],
            //         [
            //             'equipment_type' => $filteredData['equipment_type'] ?? null,
            //             'equipment_id' => $filteredData['equipment_id'] ?? null,
            //             'equipment_name' => $filteredData['Equipment_name'] ?? null,
            //             'company_name' => $filteredData['Company_name'] ?? null,
            //             'model' => $filteredData['Model'] ?? null,
            //             'serial_number' => $filteredData['Serial_number'] ?? null,
            //             'registration_number' => $filteredData['Registration_number'] ?? null,
            //             'qr_code' => $filteredData['QR_code'] ?? null,
            //             'purchase_date' => $filteredData['Purchase_date'] ?? null,
            //             'warranty_date' => $filteredData['Warranty_date'] ?? null,
            //             'authorised_by' => $filteredData['authorised_by'] ?? null,
            //             'order_by' => $filteredData['order_by'] ?? null,
            //             'receive_by' => $filteredData['receive_by'] ?? null,
            //             'year_of_manufacture' => $filteredData['year_of_manufacture'] ?? null,
            //             'details' => $filteredData['details'] ?? null,
            //             'fuel_type' => $filteredData['fuel_type'] ?? null,
            //             'operational_use' => $filteredData['operational_use'] ?? null,
            //             'purchase_cost' => $filteredData['purchase_cost'] ?? null,
            //             'current_value' => $filteredData['current_value'] ?? null,
            //             'asset_life_span' => $filteredData['asset_life_span'] ?? null,
            //             'equipment_status' => 'In Stock',
            //         ]
            //     );
            // }




            $equipmentId = $equipment->id;
            $SpecificEquipmentAssignment = EquipmentAssignment::where('equipment_id', $equipmentId)->first();

            $AccStaff = Employee::find($validated['acc_staff']);

            $airport = Airport::where('iata_code', $validated['asset_location'])->first();

            EquipmentAssignment::updateOrCreate(
                ['equipment_id' =>  $equipmentId], // Search criteria
                [
                    'accountability' => $validated['accountability'] ?? 'no',
                    'acc_attachment' => $validated['acc_attachment'] ?? $SpecificEquipmentAssignment?->acc_attachment,
                    'acc_department' => $AccStaff != null ? $AccStaff->department_id : null,
                    'acc_position' => $AccStaff != null ? $AccStaff->designation_id : null,
                    'acc_staff' => $validated['acc_staff'],
                    'assign_staff' => $validated['assign_staff'] ?? 'no',
                    'asset_location' => $validated['asset_location'],
                    'asset_location_id' => $airport?->id ?? null,
                    'attachment' => $validated['attachment'] ?? $SpecificEquipmentAssignment?->attachment,
                    'position_id' => null,
                    'department_id' => null,
                    'employee_id' => json_encode($validated['employee_id']),
                    'assignment_date' => $validated['assignment_date'],
                ]
            );

            // Update asset status
            Equipment::findOrFail($equipmentId)->update(['equipment_status' => 'In Use']);


            Flasher::addSuccess('Equipment assigned');

            return response()->json([
                'flasher' => Flasher::render(),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Add error flash message
            Flasher::addError('Validation error occurred.');

            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            // Add generic error flash message
            Flasher::addError('An unexpected error occurred.');

            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function getAssignments(Request $request)
    {
        // Save User Visit Activity Here

        $module = Module::where('name', 'Equipment List')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        $equipments = Equipment::with(['authorisedBy', 'orderBy', 'receiveBy', 'EquipmentsAssign.department', 'EquipmentsAssign.position', 'EquipmentsAssign.employee', 'equipmentType'])
            ->whereHas('EquipmentsAssign', function ($query) use ($AuthEmployeeAirportIds) {
                $query->whereIn('asset_location_id', $AuthEmployeeAirportIds);
            })
            ->latest()->get()

            ->map(function ($equipment) {

                $EquipmentsAssign = $equipment->EquipmentsAssign;
                $hasAssignment = !empty($equipment->EquipmentsAssign);


                // Assuming this is a relationship returning one or many assignments
                //
                // Check if $EquipmentsAssign exists
                $employeeLinks = [];
                if ($EquipmentsAssign && $EquipmentsAssign->employee_id) {
                    $employeeIds = json_decode($EquipmentsAssign->employee_id, true);

                    if (is_array($employeeIds)) {
                        $employees = Employee::whereIn('id', $employeeIds)->get();

                        foreach ($employees as $emp) {
                            $employeeLinks[] = '<div style="display: flex; flex-direction: column;"><a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($emp->id)]) . '" target="_blank">' . $emp->name . '</a></div>';
                        }
                    }
                }

                $acc_employee = !empty($employeeLinks) ? implode($employeeLinks) : 'N/A';
                if ($EquipmentsAssign) {
                    // Show department name
                    $dep = Department::where('id', $EquipmentsAssign->acc_department)->select('name')->first();
                    $acc_department = $dep ? $dep->name : 'N/A';

                    // Show position name
                    $pos = Position::where('id', $EquipmentsAssign->acc_position)->select('name')->first();

                    $acc_position = $pos ? $pos->name : 'N/A';

                    // Show employee name
                    $emp = Employee::where('id', $EquipmentsAssign->acc_staff)->select('name')->first();
                    $acc_staff = $emp ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($emp->id)]) . '" target="_blank">' . $emp->name . '</a>' : 'N/A';
                } else {
                    // Handle case where $EquipmentsAssign is null
                    $acc_department = '';
                    $acc_position = '';
                    $acc_staff = '';
                }



                return [
                    'id' => $equipment->id,
                    'equipment_id' => $equipment->equipment_id,
                    'equipment_type' => $equipment->equipmentType->name ?? 'N/A',
                    'manual_equipment_id' => $equipment->manual_equipment_id ?? 'N/A',
                    'company_name' => $equipment->company_name ?? 'N/A',
                    'equipment_name' => $equipment->equipment_name ?? 'N/A',
                    'model' => $equipment->model ?? 'N/A',
                    'serial_number' => $equipment->serial_number ?? 'N/A',
                    'registration_number' => $equipment->registration_number ?? 'N/A',
                    'qr_code' => $equipment->qr_code ?? 'N/A',
                    'purchase_date' => $equipment->purchase_date ?? 'N/A',
                    'warranty_date' => $equipment->warranty_date ?? 'N/A',
                    'authorised_by' => $equipment->authorisedBy ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($equipment->authorisedBy->id)]) . '" target="_blank">' . $equipment->authorisedBy->name . '</a>' : 'N/A',
                    'order_by' => $equipment->orderBy ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($equipment->orderBy->id)]) . '" target="_blank">' . $equipment->orderBy->name . '</a>' : 'N/A',
                    'receive_by' => $equipment->receiveBy ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($equipment->receiveBy->id)]) . '" target="_blank">' . $equipment->receiveBy->name . '</a>' : 'N/A',
                    'acc_department' => $acc_department,
                    'acc_position' => $acc_position,
                    'acc_attachment' => $EquipmentsAssign->acc_attachment ?? '',
                    'acc_staff' => $acc_staff,
                    'assignment_date' => $EquipmentsAssign->assignment_date ?? 'N/A',
                    'asset_location' => $EquipmentsAssign->asset_location ?? 'N/A',
                    'asset_locationid' => $EquipmentsAssign->asset_location->id ?? 'N/A',
                    'employee' => $acc_employee,
                    'employeeid' => $EquipmentsAssign ? json_decode($EquipmentsAssign->employee_id, true) : null,
                    'attachment' => $EquipmentsAssign->attachment ?? 'N/A',
                    'year_of_manufacture' => $equipment->year_of_manufacture ?? 'N/A',
                    'details' => $equipment->details ?? 'N/A',
                    'fuel_type' => $equipment->fuel_type ?? 'N/A',
                    'operational_use' => $equipment->operational_use ?? 'N/A',
                    'purchase_cost' => $equipment->purchase_cost ?? 'N/A',
                    'current_value' => $equipment->current_value ?? 'N/A',
                    'asset_life_span' => $equipment->asset_life_span ?? 'N/A',
                    'last_maintenance_date' => $equipment->asset_life_span ?? 'N/A',
                    'maintenance_schedule' => $equipment->asset_life_span ?? 'N/A',
                    'condition' => $equipment->asset_life_span ?? 'N/A',
                    'tracking_number' => $equipment->asset_life_span ?? 'N/A',
                    'operating_hours' => $equipment->asset_life_span ?? 'N/A',
                    'mileage_usage' => $equipment->asset_life_span ?? 'N/A',
                    'fuel_consumption' => $equipment->asset_life_span ?? 'N/A',
                    'equipment_status' => $equipment->equipment_status ?? 'N/A',
                    'hasAssignment' => $hasAssignment,

                ];
            });

        // dd($equipments);
        return datatables()->of($equipments)
            ->rawColumns(['authorised_by', 'order_by', 'receive_by', 'acc_staff', 'employee'])
            ->make(true);
    }

    public function equipmentupdateDocument(Request $request)
    {
        $validated = $request->validate([
            'equipment_id' => 'required|exists:equipment_assignments,equipment_id',
            'attachment' => 'required|file',
        ]);
        $equipment = EquipmentAssignment::where('equipment_id', $validated['equipment_id'])->firstOrFail();

        // $assignment = AssetAssignment::findOrFail($validated['assignment_id']);
        // Delete the old document if it exists
        if ($equipment->attachment && Storage::exists($equipment->attachment)) {
            Storage::delete($equipment->attachment);
        }

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('attachments'), $filename);
            $equipment->attachment = $filename;
        }

        // Save the updated assignment
        $equipment->save();

        // Save User Activity Here

        $equip = $equipment ? Equipment::find($equipment->equipment_id) : null;
        $CreatedValue = [
            ['key' => 'Message', 'value' =>  'Assigned Document Updated'],
        ];

        $module = Module::where('name', 'Equipment List')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Updated',
                'createdValue' =>  $CreatedValue,
                'name' =>  $equip ? $equip->equipment_name : '',
            ]
        );

        Flasher::addSuccess('Document updated');

        return response()->json([
            'flasher' => Flasher::render(),
        ]);
    }



    public function EQuploadDocument(Request $request)
    {

        $validated = $request->validate([
            'equipment_id' => 'required|exists:equipment_assignments,equipment_id',
            'attachment' => 'required|file',
        ]);

        // $assignment = AssetAssignment::findOrFail($validated['assignment_id']);
        $equipment = EquipmentAssignment::where('equipment_id', $validated['equipment_id'])->firstOrFail();

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('attachments'), $filename);
            $equipment->attachment = $filename;
        }
        $equipment->save();

        // Save User Activity Here

        $equip = $equipment ? Equipment::find($equipment->equipment_id) : null;
        $CreatedValue = [
            ['key' => 'Message', 'value' =>  'Assigned Document Uploaded'],
        ];

        $module = Module::where('name', 'Equipment List')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  $equip ? $equip->equipment_name : '',
            ]
        );

        Flasher::addSuccess('Document uploaded');

        return response()->json([
            'flasher' => Flasher::render(),
        ]);
    }

    public function deleteDocument($id)
    {

        $equipment = EquipmentAssignment::where('equipment_id', $id)->firstOrFail();
        // dd($Comment);
        if ($equipment->attachment) {

            $filePath = public_path('/attachments/' . $equipment->attachment);

            // Check if the file exists
            if (file_exists($filePath)) {

                unlink($filePath);
                $equipment->attachment = null;
                $equipment->save();

                // Save User Activity Here

                $equip = $equipment ? Equipment::find($equipment->equipment_id) : null;
                $CreatedValue = [
                    ['key' => 'Message', 'value' =>  'Assigned Document Deleted'],
                ];

                $module = Module::where('name', 'Equipment List')->first();


                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Deleted',
                        'createdValue' =>  $CreatedValue,
                        'name' =>  $equip ? $equip->equipment_name : '',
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

    public function EQuploadAccDocument(Request $request)
    {
        $validated = $request->validate([
            'equip_acc_id' => 'required|exists:equipment_assignments,equipment_id',
            'Accattachment' => 'required|file',
        ]);

        // $assignment = AssetAssignment::findOrFail($validated['assignment_id']);
        $equipment = EquipmentAssignment::where('equipment_id', $validated['equip_acc_id'])->firstOrFail();

        if ($request->hasFile('Accattachment')) {
            $file = $request->file('Accattachment');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('attachments'), $filename);
            $equipment->acc_attachment = $filename;
            // attachments/
        }
        $equipment->save();

        // Save User Activity Here

        $equip = $equipment ? Equipment::find($equipment->equipment_id) : null;
        $CreatedValue = [
            ['key' => 'Message', 'value' =>  'Accountable Document Uploaded'],
        ];

        $module = Module::where('name', 'Equipment List')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  $equip ? $equip->equipment_name : '',
            ]
        );

        Flasher::addSuccess('Document uploaded');

        return response()->json([
            'flasher' => Flasher::render(),
        ]);
    }

    public function deleteAccDocument($id)
    {
        $equipment = EquipmentAssignment::where('equipment_id', $id)->firstOrFail();
        // dd($Comment);
        if ($equipment->acc_attachment) {

            $filePath = public_path('/attachments/' . $equipment->acc_attachment);

            // Check if the file exists
            if (file_exists($filePath)) {

                unlink($filePath);
                $equipment->acc_attachment = null;
                $equipment->save();

                // Save User Activity Here

                $equip = $equipment ? Equipment::find($equipment->equipment_id) : null;
                $CreatedValue = [
                    ['key' => 'Message', 'value' =>  'Accountable Document Deleted'],
                ];

                $module = Module::where('name', 'Equipment List')->first();


                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Deleted',
                        'createdValue' =>  $CreatedValue,
                        'name' =>  $equip ? $equip->equipment_name : '',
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

    public function edit($id)
    {
        $equipments = Equipment::findOrFail($id);

        return response()->json($equipments);
    }


    public function updateEquipment(Request $request, $id)
    {

        $equipments = Equipment::find($id);
        if (!$equipments) {
            return response()->json([
                'success' => false,
                'message' => 'Asset not found.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'Equipment_ID'       => 'nullable|integer|exists:equipments,id',
            'equipment_type'     => 'required|string|max:255',
            'manual_equipment_id' => 'required',
            'equipment'          => 'required|string|max:255',
            'Equipment_name'     => 'required|string|max:255',
            'Company_name'       => 'required|string|max:255',
            'Model'              => 'nullable|string|max:255',
            'Serial_number'      => 'nullable|string|max:255',
            'Registration_number' => 'nullable|string|max:255',
            'QR_code'            => 'nullable|string|max:255',
            'Purchase_date'      => 'nullable|date|before:tomorrow',
            'Warranty_date'      => 'nullable|date|after_or_equal:Purchase_date',
            'authorised_by'      => 'nullable|integer|exists:hrm_employees,id',
            'order_by'           => 'nullable|integer|exists:hrm_employees,id',
            'receive_by'         => 'nullable|integer|exists:hrm_employees,id',
            'year_of_manufacture' => 'nullable|string',
            'details'            => 'nullable|string|max:500',
            'fuel_type'          => 'nullable|string|max:255',
            'operational_use'    => 'nullable|string|max:255',
            'purchase_cost'      => 'nullable|numeric|min:0',
            'current_value'      => 'nullable|numeric|min:0|lte:purchase_cost',
            'asset_life_span'    => 'nullable|string|max:255',
            'allocate_now2'      => 'nullable|boolean',
        ]);


        // Handle validation errors
        if ($validator->fails()) {

            Flasher::addError('Validation errors occurred');

            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'errors' => $validator->errors(),
            ], 422);
        }

        // Save User Activity Here

        $OldEquipment = Equipment::find($equipments->id);
        $OldEquipmentType = $OldEquipment->equipment_type != null ? EquipmentType::find($OldEquipment->equipment_type) : null;
        $OldAuthorisedBy = $OldEquipment->authorised_by ? HRMEmployee::where('id', $OldEquipment->authorised_by)->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
        $OldOrderedBy = $OldEquipment->order_by ? HRMEmployee::where('id', $OldEquipment->order_by)->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
        $OldReceivedBy = $OldEquipment->receive_by ? HRMEmployee::where('id', $OldEquipment->receive_by)->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;




        $oldValues = [
            'Equipment Type' => $OldEquipmentType != null ? $OldEquipmentType->name : 'N/A',
            'Equipment Id' => $OldEquipment->equipment_id ? $OldEquipment->equipment_id : 'N/A',
            'Manually Equipment Id' => $OldEquipment->manual_equipment_id ? $OldEquipment->manual_equipment_id : 'N/A',
            'Equipment Name' => $OldEquipment->equipment_name ? $OldEquipment->equipment_name : 'N/A',
            'Company Name' => $OldEquipment->company_name ? $OldEquipment->company_name : 'N/A',
            'Model' => $OldEquipment->model ? $OldEquipment->model : 'N/A',
            'Serial Number' => $OldEquipment->serial_number ? $OldEquipment->serial_number : 'N/A',
            'Registration Number' => $OldEquipment->registration_number ? $OldEquipment->registration_number : 'N/A',
            'QR Code' => $OldEquipment->qr_code ? $OldEquipment->qr_code : 'N/A',
            'Purchase Date' => $OldEquipment->purchase_date ? Carbon::parse($OldEquipment->purchase_date)->format('Y-m-d') : 'N/A',
            'Warranty Date' => $OldEquipment->warranty_date ? Carbon::parse($OldEquipment->warranty_date)->format('Y-m-d') : 'N/A',
            'Authorised By' => $OldAuthorisedBy != null ? ($OldAuthorisedBy->airport?->iata_code ?? '') . ' | ' . ($OldAuthorisedBy->position?->name ?? '') . ' | ' . $OldAuthorisedBy->name : 'N/A',
            'Ordered By' => $OldOrderedBy != null ? ($OldOrderedBy->airport?->iata_code ?? '') . ' | ' . ($OldOrderedBy->position?->name ?? '') . ' | ' . $OldOrderedBy->name : 'N/A',
            'Received By' => $OldReceivedBy != null ? ($OldReceivedBy->airport?->iata_code ?? '') . ' | ' . ($OldReceivedBy->position?->name ?? '') . ' | ' . $OldReceivedBy->name : 'N/A',
            'Year Of Manufacture' => $OldEquipment->year_of_manufacture ? $OldEquipment->year_of_manufacture : 'N/A',
            'Details' => $OldEquipment->details ? $OldEquipment->details : 'N/A',
            'Fuel Type' => $OldEquipment->fuel_type ? $OldEquipment->fuel_type : 'N/A',
            'Operation Use' => $OldEquipment->operational_use ? $OldEquipment->operational_use : 'N/A',
            'Purchase Cost' => $OldEquipment->purchase_cost ? $OldEquipment->purchase_cost : 'N/A',
            'Current Value' => $OldEquipment->current_value ? $OldEquipment->current_value : 'N/A',
            'Asset Life Span' => $OldEquipment->asset_life_span ? $OldEquipment->asset_life_span . " Years" : 'N/A',

        ];

        $NewEquipType = $request->filled('equipment_type') != null ? EquipmentType::find($request->input('equipment_type')) : null;
        $NewAuthorisedBy = $request->filled('authorised_by') ? HRMEmployee::where('id', $request->input('authorised_by'))->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
        $NewOrderedBy = $request->filled('order_by') ? HRMEmployee::where('id', $request->input('order_by'))->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;
        $NewReceivedBy = $request->filled('receive_by') ? HRMEmployee::where('id', $request->input('receive_by'))->with(['airport:id,name,iata_code', 'position:id,name'])->first() : null;


        $newValues = [
            'Equipment Type' => $NewEquipType != null ? $NewEquipType->name : 'N/A',
            'Equipment Id' => $request->filled('equipment') ? $request->input('equipment') : 'N/A',
            'Manually Equipment Id' => $request->filled('manual_equipment_id') ? $request->input('manual_equipment_id') : 'N/A',
            'Equipment Name' => $request->filled('Equipment_name') ? $request->input('Equipment_name') : 'N/A',
            'Company Name' => $request->filled('Company_name') ? $request->input('Company_name') : 'N/A',
            'Model' => $request->filled('Model')  ? $request->input('Model') : 'N/A',
            'Serial Number' => $request->filled('Serial_number')  ? $request->input('Serial_number')  : 'N/A',
            'Registration Number' => $request->filled('Registration_number')  ? $request->input('Registration_number')  : 'N/A',
            'QR Code' => $request->filled('QR_code')  ? $request->input('QR_code')  : 'N/A',
            'Purchase Date' => $request->filled('Purchase_date')  ? Carbon::parse($request->input('Purchase_date'))->format('Y-m-d') : 'N/A',
            'Warranty Date' => $request->filled('Warranty_date')  ? Carbon::parse($request->input('Warranty_date'))->format('Y-m-d') : 'N/A',
            'Authorised By' => $NewAuthorisedBy != null ? ($NewAuthorisedBy->airport?->iata_code ?? '') . ' | ' . ($NewAuthorisedBy->position?->name ?? '') . ' | ' . $NewAuthorisedBy->name : 'N/A',
            'Ordered By' => $NewOrderedBy != null ? ($NewOrderedBy->airport?->iata_code ?? '') . ' | ' . ($NewOrderedBy->position?->name ?? '') . ' | ' . $NewOrderedBy->name : 'N/A',
            'Received By' => $NewReceivedBy != null ? ($NewReceivedBy->airport?->iata_code ?? '') . ' | ' . ($NewReceivedBy->position?->name ?? '') . ' | ' . $NewReceivedBy->name : 'N/A',
            'Year Of Manufacture' => $request->filled('year_of_manufacture') ? $request->input('year_of_manufacture') : 'N/A',
            'Details' => $request->filled('details') ? $request->input('details') : 'N/A',
            'Fuel Type' => $request->filled('fuel_type') ? $request->input('fuel_type') : 'N/A',
            'Operation Use' => $request->filled('operational_use') ? $request->input('operational_use') : 'N/A',
            'Purchase Cost' => $request->filled('purchase_cost') ? $request->input('purchase_cost') : 'N/A',
            'Current Value' => $request->filled('current_value') ? $request->input('current_value') : 'N/A',
            'Asset Life Span' => $request->filled('asset_life_span') ? $request->input('asset_life_span') . " Years" : 'N/A',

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
            $module = Module::where('name', 'Equipment List')->first();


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
                    'name' => $request->filled('Equipment_name') ? $request->input('Equipment_name') : ''
                ]
            );
        }


        // Update equipment details
        $equipments->update([
            'equipment_type' => $request->input('equipment_type'),
            'equipment_id' => $request->input('equipment'),
            'manual_equipment_id' => $request->input('manual_equipment_id'),
            'equipment_name' => $request->input('Equipment_name'),
            'company_name' => $request->input('Company_name'),
            'model' => $request->input('Model'),
            'serial_number' => $request->input('Serial_number'),
            'registration_number' => $request->input('Registration_number'),
            'qr_code' => $request->input('QR_code'),
            'purchase_date' => $request->input('Purchase_date'),
            'warranty_date' => $request->input('Warranty_date'),
            'authorised_by' => $request->input('authorised_by'),
            'order_by' => $request->input('order_by'),
            'receive_by' => $request->input('receive_by'),
            'year_of_manufacture' => $request->input('year_of_manufacture'),
            'details' => $request->input('details'),
            'fuel_type' => $request->input('fuel_type'),
            'operational_use' => $request->input('operational_use'),
            'purchase_cost' => $request->input('purchase_cost'),
            'current_value' => $request->input('current_value'),
            'asset_life_span' => $request->input('asset_life_span'),
            'allocate_now2' => $request->input('allocate_now2'),
        ]);

        // dd($request->all());

        // $equipmentassign = EquipmentAssignment::where('equipment_id', $id)->first();

        // if ($request->allocate_now2) {
        //     return response()->json([
        //         'success' => true,
        //         'redirect_to_assignment' => true,
        //         'equipment_id' => $equipments->id,
        //         'accountability' => $equipmentassign->accountability ?? null,
        //         'acc_department' => $equipmentassign->acc_department ?? null,
        //         'acc_position' => $equipmentassign->acc_position ?? null,
        //         'acc_staff' => $equipmentassign->acc_staff ?? null,
        //         'assign_staff' => $equipmentassign->assign_staff ?? null,
        //         'asset_location' => $equipmentassign->asset_location ?? null,
        //         'department_id' => $equipmentassign->department_id ?? null,
        //         'position_id' => $equipmentassign->position_id ?? null,
        //         'employee_id' => $equipmentassign->employee_id ?? null,
        //         'assignment_date' => $equipmentassign->assignment_date ?? null,
        //         'message' => 'Equipment has been created and ready for assign!',
        //     ]);
        // }

        Flasher::addSuccess('Equipment updated');

        return response()->json([
            'success' => true,
            'flasher' => Flasher::render(),
            'data' => $equipments,
        ], 200);
    }

    public function destroy($id)
    {

        $equipemts = Equipment::findOrFail($id);

        // Save User Activity Here


        $module = Module::where('name', 'Equipment List')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' =>  $equipemts ? $equipemts->equipment_name : '',
            ]
        );

        $equipemts->delete();


        $equipemtsassign = EquipmentAssignment::where('equipment_id', $id)->first();
        if ($equipemtsassign) {
            $equipemtsassign->delete();
        }

        Flasher::addSuccess('Equipment deleted');

        return response()->json([
            'flasher' => Flasher::render(),
        ]);
    }

    public function getStaffEquipment(Request $request)
    {

        $employee_id = $request->staff_id;

        $equipments = EquipmentAssignment::whereJsonContains('employee_id', $employee_id)
            ->with(['equipment', 'employee', 'department', 'position'])
            ->get();

        //        $equipments = EquipmentAssignment::where('employee_id', $employee_id)
        //            ->with(['equipment', 'employee', 'department', 'position'])
        //            ->get();

        return datatables()->of($equipments)
            ->addIndexColumn()
            ->addColumn('equipment_id', function ($row) {
                return $row->equipment->equipment_id ?? '-';
            })
            ->addColumn('equipment_type', function ($row) {

                return $row->equipment->equipmentType->name ?? '-';
            })
            ->addColumn('equipment_name', function ($row) {
                return $row->equipment->equipment_name ?? '-';
            })
            ->addColumn('model', function ($row) {
                return $row->equipment->model ?? '-';
            })
            ->addColumn('serial_number', function ($row) {
                return $row->equipment->serial_number ?? '-';
            })
            ->addColumn('registration_number', function ($row) {
                return $row->equipment->registration_number ?? '-';
            })
            ->addColumn('purchase_date', function ($row) {
                return $row->equipment->purchase_date
                    ? date('d-M-y', strtotime($row->equipment->purchase_date))
                    : '-';
            })
            // ->addColumn('assigned_by', function ($row) {
            //     $authorizedBy = Employee::where('id', $row->equipment->authorised_by)->first()->name;
            //     return $authorizedBy ?? '-';
            // })
            ->addColumn('attachment', function ($row) {
                if (!empty($row->attachment)) {
                    $filePath = public_path('attachments/' . $row->attachment);
                    if (file_exists($filePath)) {
                        // $publicUrl = asset('attachments/' . $row->equipment->registration_number);

                        return '<div class="btn-group btn-group-sm" role="group">
                                    <button class="blueBtn EquipviewDocumentBtn w-70px viewDocument rounded" data-name="' . $row->equipment->equipment_name . '" data-url="' . $row->attachment . '">View</button>
                                </div>';
                        // return '<img src="' . $publicUrl . '" alt="Attachment" class="img-fluid" style="max-width: 100px; height: auto;">';
                    }
                }
                return '-';
            })
            ->addColumn('last_location', function ($row) {

                return $row->asset_location ?? '-';
            })
            ->addColumn('operating_hours', function ($row) {

                $equipmentHour = EquipmentHours::where('equipment_id', $row->id)
                    ->orderBy('created_at', 'desc')
                    ->select('equipment_id', 'operating_hours')
                    ->first();
                return $equipmentHour ? $equipmentHour->operating_hours : '-';
            })
            ->addColumn('mileage_usage', function ($row) {
                $equipmentHour = EquipmentHours::where('equipment_id', $row->id)
                    ->orderBy('created_at', 'desc')
                    ->select('equipment_id', 'mileage')
                    ->first();
                return $equipmentHour ? $equipmentHour->mileage : '-';
            })
            ->addColumn('fuel_consumption', function ($row) {
                $equipmentHour = EquipmentHours::where('equipment_id', $row->id)
                    ->orderBy('created_at', 'desc')
                    ->select('equipment_id', 'fuel_consumption')
                    ->first();
                return $equipmentHour ? $equipmentHour->fuel_consumption : '-';
            })
            ->addColumn('action', function ($row) {
                $buttons = [];

                // Mark Hours
                if (auth()->user()->can('Asset Management Authorized Equipment Edit')) {
                    $buttons[] = '<button class="editBtn eq-model w-80px"
            data-bs-target="#markHour" data-id="' . $row->id . '" data-bs-toggle="modal">Mark Hours</button>';
                }

                // History (always visible in your example, adjust if permission-based)
                $buttons[] = '<a href="' . url('equipment-history/' . $row->id) . '" target="_blank">
        <button class="blueBtn">History</button>
    </a>';

                // Apply rounded classes
                if (count($buttons) === 1) {
                    $buttons[0] = str_replace('">', ' rounded">', $buttons[0]);
                } elseif (count($buttons) === 2) {
                    $buttons[0] = str_replace('">', ' rounded-start">', $buttons[0]);
                    $buttons[1] = str_replace('">', ' rounded-end">', $buttons[1]);
                } elseif (count($buttons) > 2) {
                    $buttons[0] = str_replace('">', ' rounded-start">', $buttons[0]);
                    $buttons[count($buttons) - 1] = str_replace('">', ' rounded-end">', $buttons[count($buttons) - 1]);
                    // middle buttons stay square
                }

                return '<div class="btn-group btn-group-sm" role="group">' . implode('', $buttons) . '</div>';
            })

            ->rawColumns(['action', 'attachment'])
            ->make(true);
    }

    public function getAccountableEquipment()
    {

        $user_id = Auth::user()->id;
        $employee_id = Employee::where('user_id', $user_id)->first()->id;

        $equipments = EquipmentAssignment::where('acc_staff', $employee_id)
            ->with(['equipment', 'employee', 'department', 'position'])
            ->where('accountability', 'yes')
            ->get();



        return datatables()->of($equipments)
            ->addIndexColumn() // Adds automatic numbering
            ->addColumn('equipment_id', function ($row) {
                return $row->equipment->equipment_id ?? '-';
            })
            ->addColumn('equipment_type', function ($row) {
                return $row->equipment->equipmentType->name ?? '-';
            })
            ->addColumn('equipment_name', function ($row) {
                return $row->equipment->equipment_name ?? '-';
            })
            ->addColumn('model', function ($row) {
                return $row->equipment->model ?? '-';
            })
            ->addColumn('serial_number', function ($row) {
                return $row->equipment->serial_number ?? '-';
            })
            ->addColumn('registration_number', function ($row) {
                return $row->equipment->registration_number ?? '-';
            })
            ->addColumn('purchase_date', function ($row) {
                return $row->equipment->purchase_date ? date('d-M-y', strtotime($row->equipment->purchase_date)) : '-';
            })
            // ->addColumn('assigned_by', function ($row) {
            //     return optional(Employee::find($row->equipment->authorised_by))->name ?? '-';
            // })

            ->addColumn('authorize_staff', function ($row) {
                $employe_id = json_decode($row->employee_id, true);
                $employeeNames = Employee::whereIn('id', $employe_id)->pluck('name')->toArray();

                return $employeeNames;
            })


            ->addColumn('attachment', function ($row) {
                if (!empty($row->attachment)) {
                    $filePath = public_path('attachments/' . $row->attachment);
                    if (file_exists($filePath)) {
                        // $publicUrl = asset('attachments/' . $row->equipment->registration_number);
                        return '<div class="btn-group btn-group-sm" role="group">
                                    <button class="blueBtn AccountEquipviewDocumentBtn w-70px viewDocument rounded" data-name="' . $row->equipment->equipment_name . '" data-url="' . $row->attachment . '">View</button>
                                </div>';
                        // return '<img src="' . $publicUrl . '" alt="Attachment" class="img-fluid" style="max-width: 100px; height: auto;">';
                    }
                }
                return '-';
            })
            ->addColumn('last_maintenance_date', function ($row) {
                return $row->equipment->last_maintenance_date ? date('d-M-y', strtotime($row->equipment->last_maintenance_date)) : '-';
            })
            ->addColumn('maintenance_schedule', function ($row) {
                return $row->equipment->maintenance_schedule ?? '-';
            })
            ->addColumn('condition', function ($row) {
                return $row->equipment->condition ?? '-';
            })
            ->addColumn('tracking_number', function ($row) {
                return $row->equipment->tracking_number ?? '-';
            })
            ->addColumn('status', function ($row) {
                return $row->equipment->status ?? '-';
            })

            ->addColumn('action', function ($row) {
                if (auth()->user()->can('Asset Management Accountable Equipment Edit')) {
                    return '<div class="btn-group btn-group-sm" role="group">
                <button class="editBtn rounded w-80px accountableEdit"
                        data-bs-target="#markMaintainance"
                        data-bs-toggle="modal"
                        data-id="' . $row->id . '">Edit</button>
            </div>';
                } else {

                    return '';
                }
            })

            ->rawColumns(['attachment', 'action']) // Ensures raw HTML is rendered
            ->make(true);
    }

    public function equipmentMarkMaintenance(Request $request)
    {
        $assignment = EquipmentAssignment::where('id', $request->equipment_id)->select('equipment_id')->first();

        $equipment = Equipment::where('id', $assignment->equipment_id)->first();
        $equipment->last_maintenance_date = $request->last_maintenance_date;
        $equipment->maintenance_schedule = $request->maintenance_schedule;
        $equipment->condition = $request->condition;
        $equipment->tracking_number = $request->tracking_number;
        $equipment->status = $request->status;
        $equipment->save();

        Flasher::addSuccess('Equipment maintenance details updated');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }

    public function storeEquipmentMarkHours(Request $request)
    {
        // dd($request->all());
        $user_id = Auth::user()->id;
        $employee_id = Employee::where('user_id', $user_id)->first()->id;

        EquipmentHours::create([
            'equipment_id' => $request->equipment_id,
            'location' => $request->location,
            'operating_hours' => $request->operating_hours,
            'mileage' => $request->mileage,
            'fuel_consumption' => $request->fuel_consumption,
            'created_by' => $employee_id,
            'updated_by' => $employee_id,
        ]);

        Flasher::addSuccess('Equipment hours marked');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }

    public function getEquipmentHistory($id)
    {
        $equipmentHistory = EquipmentHours::where('equipment_id', $id)
            ->get();

        $equ = EquipmentAssignment::where('id', $id)->select('id', 'equipment_id')->first();

        $equipment = Equipment::where('id', $equ->equipment_id)->first();
        $equipment_id = $equipment->equipment_id ?? '-';

        return view('pages.apps.hr-module.staff-list.equipmentHistory', compact('equipmentHistory', 'equipment_id'));
    }

    public function deleteEquipmentHistory($id)
    {
        $record = EquipmentHours::find($id);

        if (!$record) {
            Flasher::addSuccess('Record not found.');
            $response = [
                'flasher' => Flasher::render(),
                'success' => false,
            ];
            return response()->json($response);
        }

        $record->delete();

        Flasher::addSuccess('Record deleted successfully!');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];

        return response()->json($response);
    }

    public function updateEquipmentHistory(Request $request, $id)
    {
        $record = EquipmentHours::find($id);
        $record->location = $request->input('location');
        $record->operating_hours = $request->input('operating_hours');
        $record->mileage = $request->input('mileage');
        $record->fuel_consumption = $request->input('fuel_consumption');
        $record->save();

        Flasher::addSuccess('Equipment record updated successfully!');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];

        return response()->json($response);
    }
}
