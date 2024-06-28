<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airport;
use App\Models\Admin\Aircraft;
use App\Models\Admin\Delay;
use App\Models\AirportTerminal;
use App\Models\Admin\Airline;
use Validator,DB,Auth;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use function Laravel\Prompts\select;

class AirportController extends Controller
{
    public function index(Request $request) {

        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        if ($request->ajax()) {
            $instance = Airport::query()
            ->with('airportTerminals')
            ->orderBy('name', 'ASC');

            // if ($request->has('filter_status')) {
            //     $instance->whereStatus($request->get('filter_status'));
            // }else {
            // }
                $instance->where('handling_airport',1);

            return DataTables::of($instance)
                ->addIndexColumn()
                ->editColumn('iata_code', function ($row){
                    return $row->iata_code ?: '--';
                })
                ->editColumn('icao_code', function ($row){
                    return $row->icao_code ?: '--';
                })
                ->editColumn('city', function ($row){
                    return $row->city ?: '--';
                })
                ->editColumn('city', function ($row){
                    return $row->city ?: '--';
                })
                ->editColumn('timezone', function ($row){
                    $timezone = "--";
                    if($row->timezone) {
                        $timezone = "UTC " . decimalToTime($row->timezone);
                    }
                    return $timezone;
                })
                ->addColumn('country', function ($row){
                    return $row?->country?->name ?: '--';
                })
                ->addColumn('terminals', function($row) {
                    $airportTerminals = $row->airportTerminals; // Adjust this based on your actual data source
                    return view('pages.apps.airport.partials.airport_terminsal', compact('airportTerminals'))->render();
                })
                ->addColumn('handling_airports',function($row) {
                    return '<div class="text-center">
                                <i class="fa-solid fa-xmark" style="color: #ff0000;">
                                    <span class="d-none">x</span>
                                </i>
                            </div>';
                })
                ->addColumn('staff_locations',function($row) {

                    if($row->staff_locations == 'Active') {
                        return '<div class="text-center">
                                <i class="fa-solid fa-check" style="color: #00ff00;"> </i>
                            </div>';
                    }else{
                        return '<div class="text-center">
                                <i class="fa-solid fa-xmark" style="color: #ff0000;">
                                    <span class="d-none">x</span>
                                </i>
                            </div>';
                    }
                })
                ->addColumn('flight_watch',function($row) {
                    if($row->flight_watch == 1) {

                    }else{
                        return '<div class="text-center">
                                <i class="fa-solid fa-xmark" style="color: #ff0000;">
                                    <span class="d-none">x</span>
                                </i>
                            </div>';
                    }
                })
                ->addColumn('email_fordwarding',function($row) {
                    return '<div class="text-center">
                                <i class="fa-solid fa-xmark" style="color: #ff0000;">
                                    <span class="d-none">x</span>
                                </i>
                            </div>';
                })
                ->addColumn('actions', function ($row) {
                    $actions    =   "";
                    $actions .= '<div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="blueBtn p-2 text-nowrap rounded-start airportTerminal" data-id="'.$row->id.'" airport-name="'.$row->name.'">Edit Terminal</button>
                            <button type="button" class="greenBtn p-2 text-nowrap ">Licenses Approvals</button>
                            <button type="button" class="editBtn removeHandlingAirport btn-disable p-2 text-nowrap rounded-end" data-url="'.route('admin.airport.remove_handling').'" data-id="'.$row->id.'">Remove</button>
                        </div>';
                    return $actions;
                })
               ->filterColumn('country', function($query, $keyword) {
                    $query->whereHas("country",function ($q) use ($keyword){
                        $q->where("name", $keyword);
                    });
                })
                ->rawColumns(['terminals','handling_airports', 'staff_locations','flight_watch','email_fordwarding','actions'])
                ->make();
        }

        $airports = Airport::query()->select('id', 'name')->where('staff_locations', 'Inactive')->where('status', 'Active')->limit(59)->get();

        return view('pages.apps.airport.index' , compact('airports'));
    }

    public function handling_airline(Request $request)
    {
        if ($request->ajax()) {
            $instance = Airline::query()->orderBy('name', 'asc');

            $h_airports = Airport::with('airportTerminals')->select('id', 'iata_code')->where('handling_airport',1)->orderBy('iata_code','ASC')->get();

            return DataTables::of($instance)
                ->addIndexColumn() 
                
                ->addColumn('name', function ($row) {
                    $icao = !empty($row->icao) ? $row->icao :' ';
                    $iata = !empty($row->iata) ? $row->iata :' ';

                    $icao = '<div style="width:30px!important">'.$icao.'</div>|&nbsp;';
                    $iata = '<div style="width:20px!important">'.$iata.'</div>|&nbsp;';

                    $name = !empty($row->name) ? $row->name : '--';

                    $name =  $icao. $iata . $name;

                    return '<a href="' . route('admin.airline-list.index', ['id' => $row->id]) . '" style="display: flex; align-items: center;">' . $name. '</a>';
                })
                ->addColumn('h_airports', function ($row) use ($h_airports) {
                    $handling_airports = [];


                    foreach ($h_airports as $h_airport) {
                        $chkboxes = "";
                        if (isset($h_airport->airportTerminals) && count($h_airport->airportTerminals) > 0) {
                            $airline = $row;
                            $airportTerminals = $h_airport->airportTerminals;
                            $handling_airports[] = view('pages.apps.airport.partials.airport_terminals_checkboxes', compact('h_airport','airportTerminals','airline'))->render();
                            
                        } else {
                            $hAirports = $row->airlineHandlingAirports;

                            $airportAssigned = $hAirports->contains('airport_id', $h_airport->id);

                            $isChecked = $airportAssigned ? 'checked' : '';
                            if($isChecked == "checked"){
                                $chkboxes .= '<div style="margin-bottom: 0px;">';

                                $chkboxes .= '<input type="checkbox" ' . $isChecked . ' disabled class="form-check-input" airline="'.$row->id.'" readonly value="'.$h_airport->id.'" style="width:1.25rem;height: 1.25rem;margin-right: 0.5rem;margin-left: 4px;">';

                                $chkboxes .= '</div>';
                            }
                            
                            $handling_airports[]    =   $chkboxes;
                        }
                    }

                    return $handling_airports;
                })
                ->rawColumns(['name','h_airports'])
                ->make(true);
        }
    }

    public function all_airports(Request $request)
    {
        if ($request->ajax()) {
            $instance = Airport::query()->with('airportTerminals')->orderBy('name', 'ASC');

            return DataTables::of($instance)
                ->addIndexColumn() 
                
                ->editColumn('city', function ($row){
                    return $row->city ?: '--';
                })
                ->editColumn('timezone', function ($row){
                    $timezone = "--";
                    if($row->timezone) {
                        $timezone = "UTC " . decimalToTime($row->timezone);
                    }
                    return $timezone;
                })
                ->addColumn('country', function ($row){
                    return $row?->country?->name ?: '--';
                })
                ->addColumn('terminals', function($row) {
                    $airportTerminals = $row->airportTerminals; // Adjust this based on your actual data source
                    return view('pages.apps.airport.partials.airport_terminsal', compact('airportTerminals'))->render();
                })
                ->addColumn('actions', function ($row) {
                    $actions    =   "";
                  
                  
                    $actions .= '<div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="blueBtn p-2 text-nowrap rounded-start allAirportTerminal" data-id="'.$row->id.'" airport-name="'.$row->name.'">Edit Terminal</button>
                                <button type="button" data-id="'.$row->id.'" class="greenBtn p-2 text-nowrap editAirport">Edit</button>
                                <button type="button" class="deleteBtn deleteAirport btn-disable p-2 text-nowrap rounded-end" data-url="'.route('admin.airport.deleteAirport').'" data-id="'.$row->id.'">Delete</button>
                            </div>';

                    return $actions;
                })
                ->rawColumns(['name','city','timezone','country','terminals','actions'])
                ->make(true);
        }
    }

    public function deleteAirport(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'id'        =>  ['required', 'integer'],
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
            $airport = Airport::where('id',$request->id)->first();
            if (!empty($airport)) {
                $airport->delete();
                $msg = "Airport delete successfully.";
                $reply = 1;
            } 
            
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response($data, true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function remove_handling(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'id'        =>  ['required', 'integer'],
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
            Airport::where('id',$request->id)->update(['handling_airport' => 0]);
            $reply  =   1;
            $msg    =   "Airport remove from handling airports.";
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response($data, true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function airportTerminalStore(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'terminal_airport_id'        =>  ['required', 'integer'],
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
            if (isset($request->old_terminals) && count($request->old_terminals) > 0) {
                foreach ($request->old_terminals as $id => $old_terminal) {
                    if (!empty($old_terminal)) {
                        AirportTerminal::where('id',$id)->update([
                            'terminal_name' =>  'T-'.$old_terminal,
                        ]);
                    } else {
                        AirportTerminal::where('id',$id)->delete();
                    }
                }
            }
            
            if (isset($request->terminals) && count($request->terminals) > 0) {
                foreach ($request->terminals as $key => $terminal) {
                    if (!empty($terminal)) {
                        AirportTerminal::create([
                            'airport_id'    =>  $request->terminal_airport_id,
                            'terminal_name' =>  'T-'.$terminal,
                            'created_by_id' =>  Auth::user()->id??0,
                        ]);
                    }
                }
            }
            $reply  =   1;
            $msg    =   "Airport terminals added.";
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response($data, true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function allAirportTerminals($id)
    {
        $airportTerminals = AirportTerminal::where('airport_id',$id)->get();
        $result = "";
        if (isset($airportTerminals) &&  count($airportTerminals) > 0) {
            foreach ($airportTerminals as $key => $airportTerminal) {
                $terminal_name = ltrim($airportTerminal->terminal_name,'T-');
                $result .= '<div class="row">
                    <div class="col-sm-12 d-flex my-2">

                        <label class="w-100px">Terminal:</label>
                        <div class="input-group">
                            <input type="text" name="old_terminals['.$airportTerminal->id.']" autocomplete="off" class="input rounded terminals" value="'.$terminal_name.'">
                        </div>
                        <button type="button" data-id="'.$airportTerminal->id.'" class="close rounded-circle deleteBtn removeTerminal" style="margin-left: 10px;width: 25px !important;height: 25px;display: flex;justify-content: center!important;align-items: center!important;display: none;"><span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>

                    </div>
                </div>';
            }
        }
        return $result;
    }

    public function airportTerminalDelete(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'id'        =>  ['required', 'integer'],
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
            AirportTerminal::where('id',$request->id)->delete();
            $reply  =   1;
            $msg    =   "Airport terminals delete.";
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response($data, true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function store(Request $request,Airport $airport){
        dd($request->all());
    }

    public function sla(Request $request,$id){

        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');
        return view('pages.apps.airport.partials.airport_detail',['id' => $id]);
    }
    public function aircraft(Request $request,$id) {

        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        if ($request->ajax()) {
            $instance = Aircraft::query()
            ->where('airport_id',$id)

            ->orderBy('id', 'desc');

            // if ($request->has('filter_status')) {
            //     $instance->whereActive($request->get('filter_status'));
            // }else {
            //     $instance->whereActive('Y');
            // }

            return DataTables::of($instance)
            ->addIndexColumn()

            // ->addColumn('picture', function ($row){
            //     $image_path = ($row->picture) ? asset('storage/airline_img/' . $row->picture) : asset('storage/airline_img/no_logo.png');
            //     return '<div class="btn-group btn-group-sm" role="group">
            //                  <img src="' . $image_path . '" alt="' . $row->name . '" width="100" height="25"/>
            //             </div>';
            // })
            ->editColumn('name', function ($row){
                return $row->name ?: '--';
            })
            ->editColumn('icao', function ($row){
                return $row->icao_code ?: '--';
            })
            ->editColumn('iata', function ($row){
                return $row->iata_code ?: '--';
            })
            ->editColumn('sub_fleet', function ($row){
                return '--';
            })
            ->editColumn('num_aircraft', function ($row){
                return '--';
            })
            ->editColumn('airline_name', function ($row){
                return $row->airline->name  ?: '--';
            })
            ->editColumn('airline_iata', function ($row){
                return  $row->airline->iata  ?: '--';
            })
            ->editColumn('airline_icao', function ($row){
                return  $row->airline->icao ?: '--';
            })

            ->editColumn('fleet_type', function ($row){
                return '--';
            })

            ->editColumn('config_f', function ($row){
                return '--';
            })

            ->editColumn('config_c', function ($row){
                return $row->config_c ? : '--';
            })

            ->editColumn('config_w', function ($row){
                return $row->config_w ? : '--';
            })

            ->editColumn('config_y', function ($row){
                return $row->config_y ? : '--';
            })
            ->editColumn('flexi_config', function ($row){
                return $row->flexi_config ? : '--';
            })

            ->editColumn('min_fcm', function ($row){
                return $row->min_fcm ? : '--';
            })

            ->editColumn('poi_fcm', function ($row){
                return  '--';
            })
            ->editColumn('min_ccm', function ($row){
                return $row->min_ccm ? : '--';

            })

            ->editColumn('poi_ccm', function ($row){
                return  '--';
            })
            ->addColumn('actions', function ($row) {
                return '<td>
                <div class="btn-group btn-group-sx" role="group"
                    aria-label="Basic example" style="padding: 0px;">
                    <button type="button" class="editBtn"
                        style="width: 148%;">Edit</button>


                    <button type="button" class="deleteBtn">Delete</button>
                </div>
            </td>';

            })

            // ->filterColumn('country', function($query, $keyword) {
            //     $query->whereHas("country",function ($q) use ($keyword){
            //         $q->where("name", $keyword);
            //     });
            // })
            ->rawColumns(['id','actions'])
            ->make();
        }

    }


    // public function deleycode(Request $request) {

    //     addJavascriptFile('assets/js/custom/lodash.min.js');
    //     addJavascriptFile('assets/js/custom/crud.js');

    //     if ($request->ajax()) {
    //         $instance = Delay::query()
    //         ->orderBy('id', 'ASC');



    //         return DataTables::of($instance)
    //             ->addIndexColumn()
    //             ->editColumn('delay_id', function ($row){
    //                 return $row->delay_id ?: '--';
    //             })
    //             ->editColumn('position', function ($row){
    //                 return $row->position ?: '--';
    //             })
    //             ->editColumn('city', function ($row){
    //                 return $row->city ?: '--';
    //             })
    //             ->editColumn('city', function ($row){
    //                 return $row->city ?: '--';
    //             })
    //             ->editColumn('timezone', function ($row){
    //                 $timezone = "--";
    //                 if($row->timezone) {
    //                     $timezone = "UTC " . decimalToTime($row->timezone);
    //                 }
    //                 return $timezone;
    //             })
    //             ->addColumn('country', function ($row){
    //                 return $row?->country?->name ?: '--';
    //             })
    //             ->addColumn('handling_airports',function($row) {
    //                 return '<div class="text-center">
    //                             <i class="fa-solid fa-xmark" style="color: #ff0000;">
    //                                 <span class="d-none">x</span>
    //                             </i>
    //                         </div>';
    //             })
    //             ->addColumn('staff_locations',function($row) {

    //                 if($row->staff_locations == 'Active') {
    //                     return '<div class="text-center">
    //                             <i class="fa-solid fa-check" style="color: #00ff00;"> </i>
    //                         </div>';
    //                 }else{
    //                 return '<div class="text-center">
    //                             <i class="fa-solid fa-xmark" style="color: #ff0000;">
    //                                 <span class="d-none">x</span>
    //                             </i>
    //                         </div>';
    //                 }
    //             })
    //             ->addColumn('flight_watch',function($row) {
    //                 if($row->flight_watch == 1) {

    //                 }else{
    //                     return '<div class="text-center">
    //                             <i class="fa-solid fa-xmark" style="color: #ff0000;">
    //                                 <span class="d-none">x</span>
    //                             </i>
    //                         </div>';
    //                 }
    //             })
    //             ->addColumn('email_fordwarding',function($row) {
    //                 return '<div class="text-center">
    //                             <i class="fa-solid fa-xmark" style="color: #ff0000;">
    //                                 <span class="d-none">x</span>
    //                             </i>
    //                         </div>';
    //             })
    //             ->addColumn('actions', function ($row) {
    //                 if($row->status == "Active") {
    //                     return '<div class="btn-group btn-group-sm" role="group">
    //                             <button type="button" class="deleteBtn btn-disable p-2" data-url="'.route('admin.airport.update_airport_status', ['status'=> 'Inactive','airport' => $row->id]).'">Make Offline</button>
    //                             <button type="button" class="greenBtn p-2">Licenses Approvals</button>
    //                             <a href="'.route('admin.airport-sla.index', ['id' => $row->id]).'" class="editBtn p-2" >Edit</a>

    //                         </div>';
    //                 }else{
    //                     return '<div class="btn-group btn-group-sm" role="group">
    //                             <button type="button" class="blueBtn btn-enable p-2" data-url="'.route('admin.airport.update_airport_status', ['status'=> 'Active','airport' => $row->id]).'">Make Online</button>
    //                             <button type="button" class="greenBtn p-2">Licenses Approvals</button>
    //                             <button type="button" class="editBtn p-2">Edit</button>

    //                         </div>';
    //                 }
    //             })
    //            ->filterColumn('country', function($query, $keyword) {
    //                 $query->whereHas("country",function ($q) use ($keyword){
    //                     $q->where("name", $keyword);
    //                 });
    //             })
    //             ->rawColumns(['id'])
    //             ->make();
    //     }


    // }
    public function update_airport_status($status, Airport $airport) {
        try {
            $message = "Airport Disabled Successfully!";
            $airport->status = trim($status);
            $airport->save();
            if ($status == "Active") {
                $message = "Airport Enabled Successfully!";
            }
            return response()->json(['status'=>'success','message'=>$message]);
        }catch (\Exception $exception) {
            return response()->json(['message' => 'An Error Occurred! Please try again.']);
        }
    }

}
