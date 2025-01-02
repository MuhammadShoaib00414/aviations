<?php

namespace App\Http\Controllers;

use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use App\Models\Admin\Service;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
            addJavascriptFile('assets/js/custom/lodash.min.js');
            addJavascriptFile('assets/js/custom/crud.js');

        if ($request->ajax()) {
            $instance = Service::query()
                ->orderBy('id', 'asc');

            return DataTables::of($instance)
                ->addIndexColumn()
                ->editColumn('name', function ($row) {
                    return $row->name ?: '  ';
                })
                ->editColumn('decode', function ($row) {
                    return $row->abbr ?: '  ';
                })
                // ->editColumn('include_all_stations', function ($row) {
                //     return $row->include_all_stations == 1 ? '✔' : ($row->include_all_stations === null ? '✘' : '✘');
                // })

                ->editColumn('turn_staff_req', function ($row) {
                    return $row->turn_staff_req ?: '  ';
                })
                ->editColumn('turn_staff_min', function ($row) {
                    return $row->turn_staff_min ?: ' ';
                })
                ->addColumn('turn_report_time', function ($row) {
                    return $row->turn_report_time?formatMinutes($row->turn_report_time):null;
                })
                ->addColumn('turn_release_time', function ($row) {
                    return $row->turn_release_time?formatMinutes($row->turn_release_time):null;
                })
                ->editColumn('tur_duration', function ($row) {
                    $turn_report_time = $row->turn_report_time ? $row->turn_report_time : null;
                    $turn_release_time = $row->turn_release_time ? $row->turn_release_time : null;

                    if (is_null($turn_report_time) && is_null($turn_release_time)) {
                        return null; // Show null instead of 0
                    }

                    if($row->turn_report_type == "Before Arrival" && $row->turn_release_type == "Before Departure") {
                        $tur_duration =  abs($turn_report_time - $turn_release_time);
                        return formatMinutes($tur_duration);
                     }elseif($row->turn_report_type == "After Arrival" && $row->turn_release_type == "After Departure") {
                        $tur_duration = abs($turn_report_time - $turn_release_time);
                        return formatMinutes($tur_duration);
                    }
                    else{
                        $tur_duration = ($turn_report_time + $turn_release_time);
                        return formatMinutes($tur_duration);
                    }

                })

                ->editColumn('arr_staff_req', function ($row) {
                    return $row->arr_staff_req ?: '  ';
                })
                ->editColumn('arr_staff_min', function ($row) {
                    return $row->arr_staff_min ?: '  ';
                })
                ->addColumn('arr_report_time', function ($row) {
                    return $row->arr_report_time?formatMinutes($row->arr_report_time):null;
                })
                ->addColumn('arr_release_time', function ($row) {
                    return $row->arr_release_time?formatMinutes($row->arr_release_time):null;
                })
                ->addColumn('arr_duration', function ($row) {
                    $arr_report_time = $row->arr_report_time ? $row->arr_report_time : null;
                    $arr_release_time = $row->arr_release_time ? $row->arr_release_time : null;

                    if (is_null($arr_report_time) && is_null($arr_release_time)) {
                        return null; // Show null instead of 0
                    }

                    if ($row->arr_report_type == "After Arrival" && $row->arr_release_type == "After Arrival") {

                        $arr_duration = abs($arr_report_time - $arr_release_time);
                        return formatMinutes($arr_duration);
                    } elseif ($row->arr_report_type == "Before Arrival" && $row->arr_release_type == "Before Arrival") {

                        $arr_duration = abs($arr_report_time - $arr_release_time);
                        return formatMinutes($arr_duration);
                    }else{
                        $arr_duration = ($arr_report_time + $arr_release_time);
                        return formatMinutes($arr_duration);
                    }

                })

                ->editColumn('dep_staff_req', function ($row) {
                    return $row->dep_staff_req ?: '  ';
                })
                ->editColumn('dep_staff_min', function ($row) {
                    return $row->dep_staff_min ?: '  ';
                })
                ->addColumn('dep_report_time', function ($row) {
                    return $row->dep_report_time?formatMinutes($row->dep_report_time):null;
                })
                ->addColumn('dep_release_time', function ($row) {
                    return $row->dep_release_time?formatMinutes($row->dep_release_time):null;
                })
                ->editColumn('dep_duration', function ($row) {

                    $dep_report_time = $row->dep_report_time ? $row->dep_report_time : null;
                    $dep_release_time = $row->dep_release_time ? $row->dep_release_time : null;

                    if (is_null($dep_report_time) && is_null($dep_release_time)) {
                        return null; // Show null instead of 0
                    }

                    if($row->dep_report_type == "Before Departure" && $row->dep_release_type == "Before Departure" ) {

                        $dep_duration =  abs($dep_report_time - $dep_release_time);
                        return formatMinutes($dep_duration);
                    }elseif ($row->dep_release_type == "After Departure" &&  $row->dep_report_type == "After Departure") {
                        $dep_duration = abs($dep_report_time - $dep_release_time);
                        return formatMinutes($dep_duration);

                    }else{
                        $dep_duration =  ($dep_report_time + $dep_release_time);
                        return formatMinutes($dep_duration);
                    }


                })

                ->editColumn('effective_from', function ($row) {
                    return $row->effective_from ?: '  ';
                })
                ->editColumn('effective_to', function ($row) {
                    return $row->effective_to ?: '  ';
                })
                // ->addColumn('actions', function ($row) {
                //     return '<td>
                //     <div class="btn-group btn-group-sx pt-2" role="group" aria-label="Basic example" style="padding: 0px;">
                //     <button type="button" class="editBtn rounded-start" id="editBtn_' . $row->id . '" data-service-id="' . $row->id . '"
                //         style="width: 148%;">Edit</button>
                //     <button type="button" class="deleteBtn rounded-end" id="Delete_' . $row->id . '" data-service-id="' . $row->id . '">Delete</button>
                //     </div>
                //     </td>';
                // })
                ->addColumn('actions', function ($row) {
                    $editButton = '';
                    $deleteButton = '';

                    // Check if the user has permission to edit

                    if (auth()->user()->can('Services Edit')) {
                        $editButton = '<button type="button" class="editBtn rounded-start h-25px w-45px" id="editBtn_' . $row->id . '" data-service-id="' . $row->id . '" style="width: 148%;">Edit</button>';
                    }

                    // Check if the user has permission to delete
                    if (auth()->user()->can('Services Delete')) {
                        $deleteButton = '<button type="button" class="deleteBtn rounded-end h-25px w-45px" id="Delete_' . $row->id . '" data-service-id="' . $row->id . '">Delete</button>';
                    }

                    return '<td>
                                <div class="btn-group btn-group-sx pt-2" role="group" aria-label="Basic example" style="padding: 0px;">
                                    ' . $editButton . '
                                    ' . $deleteButton . '
                                </div>
                            </td>';
                })


                ->rawColumns(['id', 'turn_report_time','turn_release_time','tur_duration','arr_report_time','arr_release_time','arr_duration','dep_duration','dep_report_time','dep_release_time','actions'])
                ->make();
        }
    }

    public function create(){
        return view('pages.apps.airlines.partials.addService');
    }

    public function store(Request $request)
    {

        $request->validate([
            'abbr' => 'required',
            'name' => 'required',
            'include_all_stations' => 'nullable',
            'arrival_service' => 'nullable',
            'arr_staff_req' => 'nullable',
            'arr_staff_min' => 'nullable',
            'arr_report_time' => 'nullable',
            'arr_report_time_check' => 'nullable',
            'arr_release_time' => 'nullable',
            'arr_release_time_check' => 'nullable',

            'departure_service' => 'nullable',
            'dep_staff_req' => 'nullable',
            'dep_staff_min' => 'nullable',
            'dep_report_time' => 'nullable',
            'dep_report_time_check' => 'nullable',
            'dep_release_time' => 'nullable',
            'dep_release_time_check' => 'nullable',

            'turnaround_service' => 'nullable',
            'turn_staff_req' => 'nullable',
            'turn_staff_min' => 'nullable',
            'turn_report_time' => 'nullable',
            'turn_report_type' => 'nullable',
            'turn_release_time' => 'nullable',
            'turn_release_type' => 'nullable',
        ]);

        DB::beginTransaction();

        $id = $request->input('id');

        $data = [
            'abbr' => $request->abbr,
            'name' => $request->name,
            'include_all_stations' => ($request->input('include_all_stations') == "yes") ? 1 : 0,
            // 'effective_from' =>   !empty($request->effective_from)?$effective_from:null;
            // 'effective_to' =>   !empty($request->effective_to)?$effective_to:null;

            'arrival_service' => $request->input('arrival_service'),
            'arr_staff_req' => $request->input('arrival_service') ? $request->input('arr_staff_req') : null,
            'arr_staff_min' => $request->input('arrival_service') ? $request->input('arr_staff_min') : null,
            'arr_report_time' => $request->input('arrival_service') ? $request->input('arr_report_time') : null,
            'arr_report_type' => $request->input('arrival_service') ? $request->input('arr_report_type') : null,
            'arr_release_time' => $request->input('arrival_service') ? $request->input('arr_release_time') : null,
            'arr_release_type' => $request->input('arrival_service') ? $request->input('arr_release_type') : null,

            'departure_service' => $request->input('departure_service'),
            'dep_staff_req' => $request->input('departure_service') ? $request->input('dep_staff_req') : null,
            'dep_staff_min' => $request->input('departure_service') ? $request->input('dep_staff_min') : null,
            'dep_report_time' => $request->input('departure_service') ? $request->input('dep_report_time') : null,
            'dep_report_type' => $request->input('departure_service') ? $request->input('dep_report_type') : null,
            'dep_release_time' => $request->input('departure_service') ? $request->input('dep_release_time') : null,
            'dep_release_type' => $request->input('departure_service') ? $request->input('dep_release_type') : null,

            'turnaround_service' => $request->input('turnaround_service'),
            'turn_staff_req' => $request->input('turnaround_service') ? $request->input('turn_staff_req') : null,
            'turn_staff_min' => $request->input('turnaround_service') ? $request->input('turn_staff_min') : null,
            'turn_report_time' => $request->input('turnaround_service') ? $request->input('turn_report_time') : null,
            'turn_report_type' => $request->input('turnaround_service') ? $request->input('turn_report_type') : null,
            'turn_release_time' => $request->input('turnaround_service') ? $request->input('turn_release_time') : null,
            'turn_release_type' => $request->input('turnaround_service') ? $request->input('turn_release_type') : null,
        ];

        try {
            if ($id) {
                Service::where('id', $id)->update($data);
                Flasher::addSuccess('Service successfully updated!');
//                $message = 'Service successfully updated';
            } else {
                Service::create($data);
                Flasher::addSuccess('Service successfully created!');
//                $message = 'Service successfully created';
            }
            DB::commit();
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => true,
            ]);

//            return response()->json(['message' => $message, 'redirect' => url('/admin/airlines')]);
        } catch (\Exception $e) {

            DB::rollback();
            Flasher::addError('Error creating/updating record: ' . $e->getMessage());
            return response()->json([
                'flasher' =>Flasher::render(),
                'error' => true,
            ]);

//            return response()->json(['message' => 'Error creating/updating record: ' . $e->getMessage()], 500);
        }
    }

    public function edit($id)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');
        $service = Service::find($id);

        if (!$service) {
            return abort(404);
        }

        return view('pages.apps.airlines.partials.editService', ['service' => $service]);
    }

    public function delete($id)
    {
        $service = Service::find($id);
        if (!$service) {
            return redirect()->back()->with('error', 'Service not found!');
        }

        $service->delete();

        return redirect()->back()->with('success', 'Service successfully deleted.');
    }
}
