<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Safety;
use Carbon\Carbon;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class SafetyController extends Controller
{

    public function index(Request $request)
    {

        // Save User Visit Activity Here

        $module = Module::where('name', 'Safety Security')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);


        return view("pages.apps.safety.index");
    }


    public function GetSafetyData(Request $request)
    {
        if ($request->ajax()) {
            $safeties = Safety::select(['id', 'headline', 'description', 'published_date']);

            return DataTables::of($safeties)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $id = $row->id;
                    $button = '<div class="btn-group btn-group-sm" role="group">';

                    if (auth()->user()->can('Safety Security Edit')) {

                        $button .= '<button data-id="' . $id . '" class="editBtn rounded-start w-45px">Edit</button>';
                    }

                    if (auth()->user()->can('Safety Security Edit')) {

                        $button .= '<button data-id="' . $id . '" class="deleteBtn rounded-end w-45px">Delete</button>';
                    }

                    $button .= '</div>';
                    return $button;
                })->rawColumns(['action'])->make(true);
        }
    }


    public function store(Request $request)
    {
        // Validate Here

        $Validation = Validator::make($request->all(), [
            "headline" => "required|min:3|max:255",
            "description" => "required|min:3|max:255",
            "published_date" => "required|date",
        ]);

        if ($Validation->fails()) {
            Flasher::addError("Validation Error");
            return response()->json([
                "status" => false,
                "flasher" => Flasher::render(),
                "errors" => $Validation->errors(),
            ]);
        }

        // Store Here

        $safety = new Safety();
        $safety->headline = $request->headline;
        $safety->description = $request->description;
        $safety->published_date = $request->published_date;
        $safety->save();


        // Save User Activity Here
        $CreatedValue = [
            ['key' => 'Headline', 'value' => ucwords($request->headline)],
            ['key' => 'Description', 'value' => ucwords($request->description)],
            ['key' => 'Published Date', 'value' => Carbon::parse($request->published_date)->format('Y-m-d')],

        ];

        $module = Module::where('name', 'Safety Security')->first();



        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' => ucwords($request->headline)
            ]
        );


        Flasher::addSuccess("Safety Created");

        return response()->json([
            "status" => true,
            "flasher" => Flasher::render(),
        ]);
    }




    public function update(Request $request, string $id)
    {
        $safety = Safety::find($id);

        if (!$safety) {
            Flasher::addError("Safety not found");
            return response()->json([
                "status" => false,
                "flasher" => Flasher::render(),
            ]);
        }

        // Validate Here
        $Validation = Validator::make($request->all(), [
            "headline" => "required|min:3|max:255",
            "description" => "required|min:3|max:255",
            "published_date" => "required|date",
        ]);
        if ($Validation->fails()) {
            Flasher::addError("Validation Error");
            return response()->json([
                "status" => false,
                "flasher" => Flasher::render(),
                "errors" => $Validation->errors(),
            ]);
        }


        // Save User Activity Here

        $oldValues = [
            'Headline' => ucwords($safety->headline),
            'Description' => ucwords($safety->description),
            'Published Date' => Carbon::parse($safety->published_date)->format('Y-m-d'),

        ];

        $newValues = [
            'Headline' => ucwords($request->headline),
            'Description' => ucwords($request->description),
            'Published Date' => Carbon::parse($request->published_date)->format('Y-m-d'),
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
            $module = Module::where('name', 'Safety Security')->first();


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
                    'name' => ucwords($request->headline),
                ]
            );
        }



        // Update Here

        $safety->headline = $request->headline;
        $safety->description = $request->description;
        $safety->published_date = $request->published_date;
        $safety->update();

        Flasher::addSuccess("Safety Updated");

        return response()->json([
            "status" => true,
            "flasher" => Flasher::render(),
        ]);
    }


    public function destroy(Request $request)
    {

        $id = $request->id;
        $safety = Safety::find($id);

        if (!$safety) {
            Flasher::addError("Safety not found");
            return response()->json([
                "status" => false,
                "flasher" => Flasher::render(),
            ]);
        }

        $module = Module::where('name', 'Safety Security')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' => ucwords($safety->headline)
            ]
        );

        $safety->delete();

        Flasher::addSuccess("Safety Deleted");

        return response()->json([
            "status" => true,
            "flasher" => Flasher::render(),
        ]);
    }
}
