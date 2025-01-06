<?php

namespace App\Http\Controllers;
use App\Models\Admin\AirlineFhrField;
use Illuminate\Http\Request;

class FhrController extends Controller
{
    public function fhrSettings($id)
    {
        $records = AirlineFhrField::where('airline_id',$id)->get();

        return view('pages.apps.airlines.partials.airline.airline_fhr_setting',['airline_id'=>$id,'records'=>$records]);
    }

    public function saveFhrSettings(Request $request)
    {
        $airline_id     =   $request->airline_id;

        AirlineFhrField::where('airline_id',$airline_id)->delete();
        if (isset($request->fhr_fields) && count($request->fhr_fields) > 0) {
            foreach ($request->fhr_fields as $key => $fhr_field) {
                AirlineFhrField::create([
                    'airline_id'    =>  $airline_id,
                    'field_name'    =>  $fhr_field,
                ]);
            }
        }

        return redirect()->back()->with('success', 'FHR setting update.');
    }
}
