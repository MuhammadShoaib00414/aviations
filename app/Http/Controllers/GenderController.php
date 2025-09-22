<?php

namespace App\Http\Controllers;

use App\Models\Gender;
use App\Models\HRM\Employee;
use App\Models\Module;
use Carbon\Carbon;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class GenderController extends Controller
{
    public function index(Request $request)
    {

        $module = Module::where('name', 'Gender Setting')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        return view('pages.apps.hr-module.genderSetting.index');
    }

    public function data()
    {
        $genders = Gender::orderBy('name', 'asc')->get();

        $formattedgenders = $genders->map(function ($gender) {
            $CreatedByEmployee = Employee::where("user_id", $gender->created_by)->first(["id", "name"]);
            $UpdatedByEmployee = Employee::where("user_id", $gender->updated_by)->first(["id", "name"]);

            // Build buttons dynamically
            $buttons = [];
            if (auth()->user()->can('Gender Setting Edit')) {
                $buttons[] = '<button class="editBtn w-45px edit-btn" data-id="' . $gender->id . '">Edit</button>';
            }
            if (auth()->user()->can('Gender Setting Delete')) {
                $buttons[] = '<button class="deleteBtn w-45px delete-btn" data-id="' . $gender->id . '">Delete</button>';
            }

            // Apply rounded classes
            $count = count($buttons);
            foreach ($buttons as $i => &$btn) {
                if ($count === 1) {
                    $btn = str_replace('w-45px', 'w-45px rounded', $btn);
                } elseif ($i === 0) {
                    $btn = str_replace('w-45px', 'w-45px rounded-start', $btn);
                } elseif ($i === $count - 1) {
                    $btn = str_replace('w-45px', 'w-45px rounded-end', $btn);
                }
            }

            return [
                'id' => $gender->id,
                'name' => e(ucwords($gender->name)), // escape to keep JSON safe
                'created_by' => $CreatedByEmployee
                    ? '<a href="' . route('hr.profile.user', ['id' => \Crypt::encrypt($CreatedByEmployee->id)]) . '" target="_blank">' . e($CreatedByEmployee->name) . '</a>'
                    : 'N/A',
                'created_date' => $gender->created_at
                    ? Carbon::parse($gender->created_at)->format('Y-m-d H:i')
                    : 'N/A',
                'updated_by' => $UpdatedByEmployee
                    ? '<a href="' . route('hr.profile.user', ['id' => \Crypt::encrypt($UpdatedByEmployee->id)]) . '" target="_blank">' . e($UpdatedByEmployee->name) . '</a>'
                    : 'N/A',
                'updated_date' => $gender->updated_at
                    ? Carbon::parse($gender->updated_at)->format('Y-m-d H:i')
                    : 'N/A',
                'actions' => '<div class="btn-group btn-group-sm">' . implode('', $buttons) . '</div>',
            ];
        });

        return response()->json(['data' => $formattedgenders]);
    }


    public function store(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            Flasher::addError($validator->errors()->first());

            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),

                'message' => $validator->errors()->first(),
            ], 422);
        }


        $gender = new Gender();
        $gender->name = $request->name;
        $gender->created_by = auth()->user()->id;
        $gender->created_at_time = now();
        $gender->save();

        // Save User Activity Here

        $CreatedValue = [
            ['key' => 'Name', 'value' =>  $request->filled('name') ? $request->input('name') : 'N/A']
        ];

        $module = Module::where('name', 'Gender Setting')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  $request->filled('name') ? $request->input('name') : '',
            ]
        );

        Flasher::addSuccess('Gender created');

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
            'message' => 'Gender created',
        ]);
    }

    public function edit(string $id)
    {

        $gender = Gender::find($id);

        if (!$gender) {
            return response()->json(['message' => 'Gender not found'], 404);
        }

        return response()->json(['gender' => $gender]);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            Flasher::addError($validator->errors()->first());

            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),

                'message' => $validator->errors()->first(),
            ], 422);
        }
        $gender = Gender::find($request->genderId);

        if (!$gender) {
            Flasher::addError('Gender not found');

            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
                'message' => 'Gender not found',
            ], 404);
        }

        // Save User Activity Here


        $oldValues = [
            'Name' => $gender->name ? $gender->name : 'N/A',
        ];


        $newValues = [
            'Name' => $request->filled('name') ? $request->name : 'N/A',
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
            $module = Module::where('name', 'Gender Setting')->first();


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
                    'name' => $request->filled('name') ? $request->name : '',
                ]
            );
        }

        $gender->name = $request->name;
        $gender->updated_by = auth()->user()->id;
        $gender->updated_at_time = now();
        $gender->save();

        Flasher::addSuccess('Gender updated');

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
            'message' => 'Gender updated',
        ]);
    }

    public function destroy(string $id)
    {
        $gender = Gender::find($id);

        if (!$gender) {
            Flasher::addError('Gender not found');

            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
                'message' => 'Gender not found',
            ], 404);
        }
        // Save User Activity Here

        $module = Module::where('name', 'Gender Setting')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' =>  $gender != null ? $gender->name : '',
            ]
        );
        $gender->delete();
        Flasher::addSuccess('Gender deleted');

        return response()->json([
            'flasher' => Flasher::render(),
        ]);
    }

    public function updateEmployeeGender()
    {
        $employees = Employee::all();

        foreach ($employees as $employee) {
            $gender = DB::table('genders')
                ->where('name', $employee->gender)
                ->first();

            if ($gender) {
                $employee->gender_id = $gender->id;
                $employee->save();
            }
        }

        return "Employees genders updated!";
    }
}
