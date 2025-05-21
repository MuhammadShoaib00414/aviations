<?php

namespace App\Http\Controllers;

use App\Models\Safety;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class SafetyController extends Controller
{

    public function index()
    {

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

                    if (auth()->user()->can('Safety & Security Edit')) {

                        $button .= '<button data-id="' . $id . '" class="editBtn rounded-start w-45px">Edit</button>';
                    }

                    if (auth()->user()->can('Safety & Security Edit')) {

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

        Flasher::addSuccess("Safety Created Successfully");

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

        // Update Here

        $safety->headline = $request->headline;
        $safety->description = $request->description;
        $safety->published_date = $request->published_date;
        $safety->update();

        Flasher::addSuccess("Safety Updated Successfully");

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

        $safety->delete();

        Flasher::addSuccess("Safety Deleted Successfully");

        return response()->json([
            "status" => true,
            "flasher" => Flasher::render(),
        ]);
    }
}
