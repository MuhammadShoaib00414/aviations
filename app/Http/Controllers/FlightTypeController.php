<?php

namespace App\Http\Controllers;

use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use App\Models\Admin\Flighttype;
use App\Models\Module;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class FlightTypeController extends Controller
{
    const FLIGHT_TYPE_ADDED_SUCCESSFULLY = "Flight type added";

    public function index(Request $request)
    {
        $module = Module::where('name', 'Flight Type')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        return view('pages.apps.flight-type.index');
    }

    public function allFlightType(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = Flighttype::all();

                return DataTables::of($data)
                    // ->addColumn('sel', function ($row) {
                    //     return '<input type="checkbox" class="select-fn-checkbox" value="' . $row->id . '">';
                    // })


                    //                    ->addColumn('actions', function ($row) {
                    //                        return '<td>
                    //                            <div class="btn-group btn-group-sx" role="group" tyle="padding: 0px;">
                    //                            <button type="button" class="editBtn editFlightType rounded-start" data-id="'.$row->id.'" style="width: 148%;">Edit</button>
                    //                            <button type="button" class="deleteBtn deleteFlightType rounded-end" data-id="'.$row->id.'">Delete</button>
                    //                        </div>
                    //                        </td>';
                    //                    })

                    ->addColumn('actions', function ($row) {
                        $actions = '<div class="btn-group btn-group-sm" role="group">';
                        if (auth()->user()->can('Flight Type Edit')) {
                            $actions .= '<button type="button" class="editBtn editFlightType rounded-start w-45px" data-id="' . $row->id . '" style="width: 148%;">Edit</button>';
                        }
                        if (auth()->user()->can('Flight Type Delete')) {
                            $actions .= '<button type="button" class="deleteBtn deleteFlightType rounded-end w-45px" data-id="' . $row->id . '">Delete</button>';
                        }

                        $actions .= '</div>';

                        return  $actions;
                    })
                    ->addColumn('created_by', function ($row) {
                        $emp = \App\Models\Employee::where('user_id', $row->created_by)->select('id', 'name')->first();
                        if ($emp) {
                            $url = route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($emp->id)]);
                            return '<a href="' . $url . '" target="_blank">' . e($emp->name) . '</a>';
                        }
                        return '-';
                    })

                    ->addColumn('created_by_time', function ($row) {
                        return $row->created_by_time ? Carbon::parse($row->created_by_time)->format('Y-m-d H:i') : '-';
                    })

                    ->addColumn('updated_by', function ($row) {
                        $emp = \App\Models\Employee::where('user_id', $row->updated_by)->select('id', 'name')->first();
                        if ($emp) {
                            $url = route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($emp->id)]);
                            return '<a href="' . $url . '" target="_blank">' . e($emp->name) . '</a>';
                        }
                        return '-';
                    })

                    ->addColumn('updated_by_time', function ($row) {
                        return $row->updated_by_time ? Carbon::parse($row->updated_by_time)->format('Y-m-d H:i') : '-';
                    })
                    ->addIndexColumn()
                    ->rawColumns(['actions', 'created_by', 'updated_by'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {

            $flight_type = Flighttype::create([
                'name'  =>  $request->name,
                'code'  =>  $request->code ?? null,
                'description'  =>  $request->description ?? null,
                'application'  =>  $request->application ?? null,
                'content'  =>  $request->content ?? null,
                'created_by'  =>  auth()->user()->id,
                'created_by_time' => now(),
            ]);

            // Save User Activity Here

            $CreatedValue = [
                ['key' => 'Name', 'value' => $request->name],
                ['key' => 'Code', 'value' => $request->code ? $request->code : ''],
                ['key' => 'Description', 'value' => $request->description ? ucwords($request->description) : ''],
                ['key' => 'Application', 'value' => $request->application ? ucwords($request->application) : ''],
                ['key' => 'Content', 'value' => $request->content ? ucwords($request->content) : ''],

            ];

            $module = Module::where('name', 'Flight Type')->first();


            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' => ucwords($request->name),
                ]
            );

            if (!empty($flight_type)) {
                $reply  =   1;
                Flasher::addSuccess('Flight type added');
                //                $msg    =   "Flight type added";
            } else {
                Flasher::addError('Flight type not creat!');
                //                $msg    =   "Flight type not creat.";
            }
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
            //            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);
            //            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
            //            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function edit(Request $request)
    {
        $flight_type    =   Flighttype::where('id', $request->id)->first();
        return view('pages.apps.flight-type.edit', ['flight_type' => $flight_type]);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'        =>  ['required'],
            'name'        =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {

            $FlightType = Flighttype::where('id', $request->id)->first();
            // Save User Activity Here
            $oldValues = [
                'Name' => ucwords($FlightType->name),
                'Code' => $FlightType->code ? $FlightType->code : '',
                'Description' => $FlightType->description ? ucwords($FlightType->description) : '',
                'Application' => $FlightType->application ? ucwords($FlightType->application) : '',
                'Content' => $FlightType->content ? ucwords($FlightType->content) : '',
            ];

            // Naye values prepare karo (new values)
            $newValues = [
                'Name' => ucwords($request->name),
                'Code' => $request->code ? $request->code : '',
                'Description' => $request->description ? ucwords($request->description) : '',
                'Application' => $request->application ? ucwords($request->application) : '',
                'Content' => $request->content ? ucwords($request->content) : '',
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
                $module = Module::where('name', 'Flight Type')->first();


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
                        'name' => ucwords($request->name),
                    ]
                );
            }
            $flight_type = Flighttype::where('id', $request->id)->update([
                'name'  =>  $request->name,
                'code'  =>  $request->code ?? null,
                'description'  =>  $request->description ?? null,
                'application'  =>  $request->application ?? null,
                'content'  =>  $request->content ?? null,
                'updated_by'  =>  auth()->user()->id,
                'updated_by_time' => now(),
            ]);
            $reply  =   1;
            Flasher::addSuccess('Flight type update');
            //            $msg    =   "Flight type update";
        } catch (\Exception $e) {
            DB::rollback();
            Flasher::addError('Flight number not creat!');
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
            //            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);
            //            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
            //            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'        =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $FlightType = Flighttype::where('id', $request->id)->first();
            $module = Module::where('name', 'Flight Type')->first();
            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Deleted',
                    'name' => ucwords($FlightType->name)
                ]
            );

            Flighttype::where('id', $request->id)->delete();
            $reply  =   1;
            Flasher::addSuccess('Flight type delete');
            //            $msg    =   "Flight type delete";
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
            //            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);
            //            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
            //            return ajax_form_response($msg, false, 'error_exception');
        }
    }
}
