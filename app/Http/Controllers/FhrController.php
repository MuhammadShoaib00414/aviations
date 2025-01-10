<?php

namespace App\Http\Controllers;
use App\Models\Admin\AirlineFhrField;
use App\Models\Admin\AirlinePtsField;
use Illuminate\Http\Request;

class FhrController extends Controller
{
    public function fhrSettings($id)
    {
        $records = AirlineFhrField::where('airline_id',$id)->get();
        $pts_records = AirlinePtsField::where('airline_id', $id)->pluck('field_name')->toArray();

        $fhr_fields  = [
            'MISSED ARTSG 5 EXPLANATION',
            'DELAY EXPLANATION',
            'CHECK-IN/TKTG ISSUES',
            'RAMP/CREWDISRUPTIVE PAX ETC',
            'SAFETY/SECURITY/SYSTEM',
            'OTHER',
            'INVOL DENIED BOARDING',
        ];  

        // PTS Options
        $pts_options = [
            'jetway/steps' => 'JETWAY / STEPS',
            'jetway_on' => 'JETWAY ON',
            'back_steps_used' => 'BACK STEPS USED',
            'first_pax_off' => 'FIRST PAX OFF',
            'last_pax_off' => 'LAST PAX OFF',
            'cleaners_on_board' => 'CLEANERS ON BOARD',
            'cleaners_off' => 'CLEANERS OFF',
            'fuelling_start' => 'FUELLING START',
            'fuelling_completed' => 'FUELLING COMPLETED',
            'gate_open' => 'GATE OPEN',
            'crew_at_gate' => 'CREW AT GATE',
            'first_pax_on_board' => '1ST PAX ON BOARD',
            'last_pax_on_board' => 'LAST PAX ON BOARD',
            'first_bag_loaded' => '1ST BAG LOADED',
            'last_bag_loaded' => 'LAST BAG LOADED',
            'bag_search_started' => 'BAG SEARCH STARTED',
            'bag_search_finished' => 'BAG SEARCH FINISHED',
            'loadsheet_on_board' => 'LOADSHEET ON BOARD',
            'all_doors_closed' => 'ALL DOORS CLOSED',
            'jetway_steps_off' => 'JETWAY/STEPS OFF',
            'tug_connected' => 'TUG CONNECTED',
            'final_walk_around' => 'FINAL WALK AROUND',
            'pilot_headset' => 'PILOT HEADSET',
            'ready_to_go' => 'READY TO GO',
            'pushback' => 'PUSHBACK',
            'cabin_bags_at_checkin' => 'CABIN BAGS AT CHECK-IN',
            'cabin_bags_at_gate' => 'CABIN BAGS AT GATE',
            'all_doors_and_panels_are_closed' => 'ALL DOORS AND PANELS ARE CLOSED',
            'ckin_open' => 'CKIN OPEN',
            'ckin_closed' => 'CKIN CLOSED',
            'accepted_pax' => 'ACCEPTED PAX',
            'boarding_start_time' => 'BOARDING START TIME',
            'pre_boarding_started' => 'PRE-BOARDING STARTED',
            'first_pax_boarded_gate' => '1ST PAX BOARDED AT GATE',
            'last_pax_boarded_gate' => 'LAST PAX BOARDED AT GATE',
            'gate_bags_collected_by_loading_team' => 'GATE BAGS COLLECT BY LOADING TEAM',
            'mhb_ahl'=>'MHB AHL',
            'mhb_ohd'=>'MHB AHD',
            'mhb_dhr'=>'MHB DHR',
        ];

        return view('pages.apps.airlines.partials.airline.airline_fhr_setting',['airline_id'=>$id,'fhr_fields'=>$fhr_fields, 'records'=>$records ,'pts_options'=> $pts_options, 'pts_records'=>$pts_records]);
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

        AirlinePtsField::where('airline_id',$airline_id)->delete();
        if (isset($request->pts_option) && count($request->pts_option) > 0) {
            foreach ($request->pts_option as $key => $pts_field) {
                AirlinePtsField::create([
                    'airline_id'    =>  $airline_id,
                    'field_name'    =>  $pts_field,
                ]);
            }
        }


        return redirect()->back()->with('success', 'FHR setting update.');
    }
}
