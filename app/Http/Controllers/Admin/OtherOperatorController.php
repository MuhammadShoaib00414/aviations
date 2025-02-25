<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\OtherOperator;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;


class OtherOperatorController extends Controller
{

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $operators = OtherOperator::select(['id','name', 'iata', 'icao']);
            return DataTables::of($operators)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {

                    return '<div class="btn-group btn-group-sm">
                    <button class="editBtn editOperator  edit-btn rounded-start w-45px" data-id="' . $row->id . '">
                            Edit
                        </button>
                        <button class="deleteBtn deleteOperator delete-btn rounded-end w-45px" data-id="' . $row->id . '">
                            Delete
                        </button></div>';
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

        Flasher::addSuccess('Operator successfully added!');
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
            $operator->delete();
            Flasher::addSuccess('Operator successfully deleted!');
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

        $operator->update([
            'name' => $request->name,
            'icao' => $request->icao,
            'iata' => $request->iata,
        ]);

        Flasher::addSuccess('Operator successfully updated!');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }


}
