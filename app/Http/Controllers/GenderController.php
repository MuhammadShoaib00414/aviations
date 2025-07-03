<?php

namespace App\Http\Controllers;

use App\Models\Gender;
use App\Models\HRM\Employee;
use Carbon\Carbon;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class GenderController extends Controller
{
    public function index()
    {

        return view('pages.apps.hr-module.genderSetting.index');
    }

    public function data()
    {

        $genders = Gender::orderBY('name', 'asc')
            ->get();

        $formattedgenders = $genders->map(function ($gender) {
            $CreatedByEmployee = Employee::where("user_id", $gender->created_by)->first(["id", "name"]);
            $UpdatedByEmployee = Employee::where("user_id", $gender->updated_by)->first(["id", "name"]);
            return [
                'id' => $gender->id,
                'name' => ucwords($gender->name),
                'created_by' => $CreatedByEmployee ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($CreatedByEmployee->id)]) . '" target="_blank">' . $CreatedByEmployee->name . '</a>' : 'N/A',
                'created_date' => $gender->created_at_time ? Carbon::parse($gender->created_at_time)->format('Y-m-d H:i:s') : 'N/A',
                'updated_by' => $UpdatedByEmployee ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($UpdatedByEmployee->id)]) . '" target="_blank">' . $UpdatedByEmployee->name . '</a>' : 'N/A',
                'updated_date' => $gender->updated_at_time ? Carbon::parse($gender->updated_at_time)->format('Y-m-d H:i:s') : 'N/A',
                'actions' => '
                        <div class="btn-group btn-group-sm">' .
                    (auth()->user()->can('Gender Setting Edit') ?
                        '<button class="editBtn w-45px rounded-start edit-btn" data-id="' . $gender->id . '">Edit</button>'
                        : '') .
                    (auth()->user()->can('Gender Setting Delete') ?
                        '<button class="deleteBtn w-45px rounded-end delete-btn" data-id="' . $gender->id . '">Delete</button>'
                        : '') .
                    '</div>',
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
