<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\OtherOperator;
use App\Models\Module;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;


class OtherOperatorController extends Controller
{

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $operators = OtherOperator::select(['id', 'name', 'iata', 'icao']);
            return DataTables::of($operators)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {

                    $buttons = '<div class="btn-group btn-group-sm">';
                    if (auth()->user()->can('Airline Other Operator Edit')) {
                        $buttons .= '<button class="editBtn editOperator edit-btn rounded-start w-45px" data-id="' . $row->id . '">Edit</button>';
                    }
                    if (auth()->user()->can('Airline Other Operator Delete')) {
                        $buttons .= '<button class="deleteBtn deleteOperator delete-btn rounded-end w-45px" data-id="' . $row->id . '">Delete</button>';
                    }
                    $buttons .= '</div>';
                    return $buttons;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }


    public function store(Request $request)
    {

        OtherOperator::create([
            'name' => $request->name,
            'icao' => $request->icao,
            'iata' => $request->iata,
        ]);

        // Save User Activity Here

        $CreatedValue = [
            ['key' => 'Name', 'value' => ucwords($request->name)],
            ['key' => 'Icao', 'value' => $request->icao],
            ['key' => 'Iata', 'value' => $request->iata],
        ];

        $module = Module::where('name', 'Airline Other Operator')->first();



        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' => ucwords($request->name)
            ]
        );

        Flasher::addSuccess('Operator added');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }

    public function delete($id)
    {
        $operator = OtherOperator::find($id);
        if ($operator) {

            // Save User Activity Here
            $module = Module::where('name', 'Airline Other Operator')->first();

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Deleted',
                    'name' => ucwords($operator->name),
                ]
            );

            $operator->delete();
            Flasher::addSuccess('Operator deleted');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
        }
    }

    public function edit($id)
    {
        $operator = OtherOperator::find($id);

        if ($operator) {
            return response()->json($operator);
        } else {
            return response()->json(null, 404);
        }
    }

    public function update(Request $request)
    {
        $operator = OtherOperator::find($request->id);

        if (!$operator) {
            return response()->json(['success' => false, 'message' => 'Operator not found'], 404);
        }

        // Save User Activity Here

        $oldValues = [
            'Name' => ucwords($operator->name),
            'Icao' => $operator->icao,
            'Iata' => $operator->iata,
        ];

        $newValues = [
            'Name' => ucwords($request->name),
            'Icao' => $request->icao,
            'Iata' => $request->iata,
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
            $module = Module::where('name', 'Airline Other Operator')->first();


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
                    'name' => ucwords($request->name)
                ]
            );
        }


        $operator->update([
            'name' => $request->name,
            'icao' => $request->icao,
            'iata' => $request->iata,
        ]);

        Flasher::addSuccess('Operator updated');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }
}
