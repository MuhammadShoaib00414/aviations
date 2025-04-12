<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airport;
use App\Models\Announcement;
use App\Models\Department;
use App\Models\Position;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class AnnouncementController extends Controller
{

    public function index()
    {

        $departments = Department::orderBy('name', "ASC")->get();
        $positions = Position::orderBy('name', 'ASC')->get();
        $airports = Airport::where('handling_airport', 1)->orderBy('name', "ASC")->get();

        return view('pages.apps.announcement.index', compact('departments', 'airports', 'positions'));
    }


    public function getAnnouncementData(Request $request)
    {

        if ($request->ajax()) {
            $announcements = Announcement::query();

            return DataTables::of($announcements)
                // ->addColumn('station', function ($row) {
                //     return optional(Airport::find($row->station_id))->iata_code ?? '-';
                // })
                // ->addColumn('station_id', function ($row) {
                //     return optional(Airport::find($row->station_id))->id ?? '-';
                // })
                ->addColumn('station', function ($row) {
                    $ids = json_decode($row->station_id, true);
                    $ids = is_array($ids) ? $ids : explode(',', $row->station_id);
                    $ids = array_filter((array) $ids);
                    $names = Airport::whereIn('id', $ids)->pluck('iata_code')->toArray();
                    return implode(', ', $names);
                })

                ->addColumn('station_id', function ($row) {
                    return html_entity_decode($row->station_id);
                })

                ->addColumn('departments', function ($row) {
                    $ids = json_decode($row->departments_id, true);
                    $ids = is_array($ids) ? $ids : explode(',', $row->departments_id);
                    $ids = array_filter((array) $ids);
                    $names = Department::whereIn('id', $ids)->pluck('name')->toArray();
                    return implode(', ', $names);
                })

                ->addColumn('department_id', function ($row) {
                    return html_entity_decode($row->departments_id);
                })

                ->addColumn('positions', function ($row) {
                    $ids = json_decode($row->position_id, true);
                    $ids = is_array($ids) ? $ids : explode(',', $row->position_id);
                    $ids = array_filter((array) $ids);
                    $names = Position::whereIn('id', $ids)->pluck('name')->toArray();
                    return implode(', ', $names);
                })

                ->addColumn('position_id', function ($row) {
                    return html_entity_decode($row->position_id);
                })

                ->addColumn('action', function ($row) {
                    $id = $row->id;
                    return '<div class="btn-group btn-group-sm" role="group">
                            <button data-id="' . $id . '" class="editBtn rounded-start w-45px h-20px">Edit</button>
                            <button data-id="' . $id . '" class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                        </div>';
                })

                ->rawColumns(['department_id', 'position_id', 'action'])
                ->make(true);
        }
    }


    public function getPosition(Request $request)
    {
        $DepartmentId = $request->DepartmentId;

        $positions = Position::whereIn('department_id', $DepartmentId)->orderBy('name', "ASC")->get();

        return response()->json([
            'status' => true,
            'positions' => $positions,
        ]);
    }


    public function store(Request $request)
    {

        // Validate Data Here

        $Validation = Validator::make($request->all(), [
            'title' => 'required|min:3|max:255',
            'announcement' => 'required|min:3',
            'department_id' => 'required|array',
            'position_id' => 'required',
            'station_id' => 'required',
            'end_date' => 'required|date',
        ]);

    
        if ($Validation->fails()) {

            Flasher::addError("Validation Error");

            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
                'errors' => $Validation->errors(),
            ]);
        }

        // Store Data Here


        $announcement = new Announcement();
        $announcement->title = $request->title;
        $announcement->announcement = $request->announcement;
        $announcement->departments_id = json_encode($request->department_id);
        $announcement->position_id = json_encode($request->position_id);
        $announcement->station_id = json_encode($request->station_id);
        $announcement->end_date = $request->end_date;
        $announcement->save();

        Flasher::addSuccess("Announcement Created Successfully");

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
        ]);
    }



    public function update(Request $request, string $id)
    {
        $id = $request->id;
        $announcement = Announcement::find($id);

        if (!$announcement) {
            Flasher::addError("Announcement not found");
            return response()->json([
                "status" => false,
                "flasher" => Flasher::render(),
            ]);
        }

        // Validate Data Here

        $Validation = Validator::make($request->all(), [
            'title' => 'required|min:3|max:255',
            'announcement' => 'required|min:3',
            'department_id' => 'required|array',
            'position_id' => 'required',
            'station_id' => 'required',
            'end_date' => 'required|date',
        ]);


        if ($Validation->fails()) {

            Flasher::addError("Validation Error");

            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
                'errors' => $Validation->errors(),
            ]);
        }



        // Update Here

        $announcement->title = $request->title;
        $announcement->announcement = $request->announcement;
        $announcement->departments_id = json_encode($request->department_id);
        $announcement->position_id = json_encode($request->position_id);
        $announcement->station_id = $request->station_id;
        $announcement->end_date = $request->end_date;
        $announcement->update();

        Flasher::addSuccess("Announcement Updated Successfully");

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
        ]);
    }


    public function destroy(Request $request)
    {
        $id = $request->id;
        $announcement = Announcement::find($id);

        if (!$announcement) {
            Flasher::addError("Announcement not found");
            return response()->json([
                "status" => false,
                "flasher" => Flasher::render(),
            ]);
        }

        $announcement->delete();

        Flasher::addSuccess("Announcement Deleted Successfully");

        return response()->json([
            "status" => true,
            "flasher" => Flasher::render(),
        ]);
    }
}
