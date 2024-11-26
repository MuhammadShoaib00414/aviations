<?php

namespace App\Http\Controllers;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use App\Models\Admin\Flighttype;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class FlightTypeController extends Controller
{
    const FLIGHT_TYPE_ADDED_SUCCESSFULLY = "Flight type added successfully";

    public function index()
    {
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
                    ->addIndexColumn()
                    ->rawColumns(['actions'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name'        =>  ['required'],
        ]);

        if($validator->fails()){
            $errors = $validator->errors()->toArray();
            foreach($errors as $error){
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
                'code'  =>  $request->code??null,
                'description'  =>  $request->description??null,
                'application'  =>  $request->application??null,
                'content'  =>  $request->content??null,
            ]);
            if (!empty($flight_type)) {
                $reply  =   1;
                Flasher::addSuccess('Flight type added successfully!');
//                $msg    =   "Flight type added successfully";
            } else {
                Flasher::addError('Flight type not creat!');
//                $msg    =   "Flight type not creat.";
            }
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'flasher' =>Flasher::render(),
                'error' => true,
            ]);
//            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => true,
            ]);
//            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            return response()->json([
                'flasher' =>Flasher::render(),
                'error' => true,
            ]);
//            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function edit(Request $request){
        $flight_type    =   Flighttype::where('id',$request->id)->first();
        return view('pages.apps.flight-type.edit',['flight_type' => $flight_type]);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'id'        =>  ['required'],
            'name'        =>  ['required'],
        ]);

        if($validator->fails()){
            $errors = $validator->errors()->toArray();
            foreach($errors as $error){
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $flight_type = Flighttype::where('id',$request->id)->update([
                'name'  =>  $request->name,
                'code'  =>  $request->code??null,
                'description'  =>  $request->description??null,
                'application'  =>  $request->application??null,
                'content'  =>  $request->content??null,
            ]);
            $reply  =   1;
            Flasher::addSuccess('Flight type update successfully!');
//            $msg    =   "Flight type update successfully";
        } catch (\Exception $e) {
            DB::rollback();
            Flasher::addError('Flight number not creat!');
            return response()->json([
                'flasher' =>Flasher::render(),
                'error' => true,
            ]);
//            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => true,
            ]);
//            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            return response()->json([
                'flasher' =>Flasher::render(),
                'error' => true,
            ]);
//            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function delete(Request $request){
        $validator = Validator::make($request->all(),[
            'id'        =>  ['required'],
        ]);

        if($validator->fails()){
            $errors = $validator->errors()->toArray();
            foreach($errors as $error){
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            Flighttype::where('id',$request->id)->delete();
            $reply  =   1;
            Flasher::addSuccess('Flight type delete successfully!');
//            $msg    =   "Flight type delete successfully";
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'flasher' =>Flasher::render(),
                'error' => true,
            ]);
//            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => true,
            ]);
//            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            return response()->json([
                'flasher' =>Flasher::render(),
                'error' => true,
            ]);
//            return ajax_form_response($msg, false, 'error_exception');
        }
    }
}
