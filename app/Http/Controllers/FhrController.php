<?php

namespace App\Http\Controllers;

use File;
use Carbon\Carbon;
use App\Models\Fhr;
use App\Models\Pts;
use App\Models\TRC;
use Illuminate\Support\Str;
use App\Models\Admin\Flight;
use Illuminate\Http\Request;
use App\Models\Admin\Airport;
use App\Models\AirlineSetting;
use App\Models\HRM\RosterService;
use App\Exports\FlightReportExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Admin\AirlineFhrField;
use App\Models\Admin\AirlinePtsField;
use App\Models\HRM\RosterServiceClient;
use App\Models\Admin\AirlineStaffOption;
use App\Http\Resources\FlightCommModalResource;
use App\Models\Module;

class FhrController extends Controller
{
    public function fhrSettings($id)
    {
        $records = AirlineFhrField::where('airline_id', $id)->get();
        $pts_records = AirlinePtsField::where('airline_id', $id)->pluck('field_name')->toArray();
        $staff = AirlineStaffOption::where('airline_id', $id)->first();
        $staff_option = $staff ? $staff->field_name : '';

        $fhr_fields  = [
            'MISSED ARTG-5 EXPLANATION',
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
            'first_bag_offloaded' => '1ST BAG OFFLOADED',
            'last_bag_offloaded' => 'LAST BAG OFFLOADED',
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
            'catering_start' => 'CATERING LOADING STARTED',
            'catering_end' => 'CATERING LOADING COMPLETED',
            'accepted_pax' => 'ACCEPTED PAX',
            'boarding_start_time' => 'BOARDING START TIME',
            'pre_boarding_started' => 'PRE-BOARDING STARTED',
            'first_pax_boarded_gate' => '1ST PAX BOARDED AT GATE',
            'last_pax_boarded_gate' => 'LAST PAX BOARDED AT GATE',
            'gate_bags_collected_by_loading_team' => 'GATE BAGS COLLECT BY LOADING TEAM',
            'first_bag_baggage_belt' => '1ST BAG ON BAGGAGE BELT',
            'last_bag_baggage_belt' => 'LAST BAG ON BAGGAGE BELT',
            'mhb_ahl' => 'MHB AHL',
            'mhb_ohd' => 'MHB AHD',
            'mhb_dhr' => 'MHB DHR',
        ];

        return view('pages.apps.airlines.partials.airline.airline_fhr_setting', [
            'airline_id' => $id,
            'fhr_fields' => $fhr_fields,
            'records' => $records,
            'pts_options' => $pts_options,
            'pts_records' => $pts_records,
            'staff_option' => $staff_option
        ]);
    }

    public function saveFhrSettings(Request $request)
    {

        $airline_id     =   $request->airline_id;

        $oldAirlineFHRField = AirlineFhrField::where('airline_id', $airline_id)->pluck('field_name')->toArray();
        $oldAirlinePTSField = AirlinePtsField::where('airline_id', $airline_id)->pluck('field_name')->toArray();
        $oldAirlineStaffOption = AirlineStaffOption::where('airline_id', $airline_id)->pluck('field_name')->toArray();


        $oldValues = [
            'FHR Fields' => !empty($oldAirlineFHRField) ? implode(', ', $oldAirlineFHRField) : 'N/A',
            'Select PTS option' => !empty($oldAirlinePTSField) ? implode(', ', $oldAirlinePTSField) : 'N/A',
            'Show off Option' => !empty($oldAirlineStaffOption) ? implode(', ', $oldAirlineStaffOption) : 'N/A',
        ];


//        $newAirlineFHRField = array_values($request->fhr_fields);
//        $newAirlinePTSField = array_values($request->pts_option);
//        $newAirlineStaffOption = $request->staff_option;
//
//
//        $newValues = [
//            'FHR Fields' => !empty($newAirlineFHRField) ? implode(', ', $newAirlineFHRField) : 'N/A',
//            'Select PTS option' => !empty($newAirlinePTSField) ? implode(', ', $newAirlinePTSField) : 'N/A',
//            'Show off Option' => isset($newAirlineStaffOption) ? $newAirlineStaffOption : 'N/A',
//        ];

        $fhrFields        = array_values((array) $request->fhr_fields);
        $ptsFields        = array_values((array) $request->pts_option);
        $staffOption      = $request->staff_option ?? '';

        $newValues = [
            'FHR Fields'         => !empty($fhrFields) ? implode(', ', $fhrFields) : 'N/A',
            'Select PTS option'  => !empty($ptsFields) ? implode(', ', $ptsFields) : 'N/A',
            'Show off Option'    => $staffOption !== '' ? $staffOption : 'N/A',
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
            $module = Module::where('name', 'Airline Detail FHR')->first();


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
                    'airlineId' => $airline_id,
                ]
            );
        }

        AirlineFhrField::where('airline_id', $airline_id)->delete();
        if (isset($request->fhr_fields) && count($request->fhr_fields) > 0) {
            foreach ($request->fhr_fields as $key => $fhr_field) {
                AirlineFhrField::create([
                    'airline_id'    =>  $airline_id,
                    'field_name'    =>  $fhr_field,
                ]);
            }
        }

        AirlinePtsField::where('airline_id', $airline_id)->delete();
        if (isset($request->pts_option) && count($request->pts_option) > 0) {
            foreach ($request->pts_option as $key => $pts_field) {
                AirlinePtsField::create([
                    'airline_id'    =>  $airline_id,
                    'field_name'    =>  $pts_field,
                ]);
            }
        }

        AirlineStaffOption::where('airline_id', $airline_id)->delete();
        if (isset($request->staff_option)) {
            AirlineStaffOption::create([
                'airline_id'    =>  $airline_id,
                'field_name'    =>  $request->staff_option,
            ]);
        }



        return redirect()->back()->with('success', 'FHR setting update.');
    }

    public function fhrReport($id, Request $request)
    {

        $flight =  Flight::with(
            'airline:id,name,iata,icao,callsign,picture',
            'departureAirport:id,country_id,name,city,icao_code,iata_code',
            'arrivalAirport',
            'departureAirport.country:id,name',
            'arrivalAirport.country:id,name',
            'aircraftType',
            'aircraft',
            'flightSequence:id,paired_id,flight_id',
            'flightSequence.pairedFlight:id,flight_info,std,atd,sta,ata,tdn'
        )
            ->where('id', $id)
            ->first();

        $flight_details = FlightCommModalResource::make($flight)->toArray($request);


        // Find Out-Bound or In-Bound
        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();


        $handling_airport = "";
        $inbound_pairing_flight = "";
        $outbound_pairing_flight = "";
        $sequence_flight = \App\Models\Admin\FlightSequences::where('flight_id', $id)->first();
        if (!empty($sequence_flight)) {
            $airline_id = $sequence_flight->airline_id;
            $departure_airport_id = $sequence_flight->departure_airport_id;
            $arrival_airport_id = $sequence_flight->arrival_airport_id;

            if (in_array($departure_airport_id, $h_airports)) {
                $handling_airport = $departure_airport_id;
                $endDateTime = Carbon::create($sequence_flight->scheduled_departure_time);
                $startDateTime = $endDateTime->copy()->subHours(24);

                $inbound_pairing_flight = \App\Models\Admin\FlightSequences::where('arrival_airport_id', $departure_airport_id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDateTime, $endDateTime) {
                        $query->where('scheduled_arrival_time', '>=', $startDateTime)
                            ->where('scheduled_departure_time', '<=', $endDateTime);
                    })
                    ->where(function ($query) use ($sequence_flight) {
                        $query->where('paired_id', $sequence_flight->flight_id)
                            ->orWhere('flight_id', $sequence_flight->paired_id);
                    })
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_arrival_time', 'DESC')
                    ->first();
            } elseif (in_array($arrival_airport_id, $h_airports)) {
                $startDateTime = Carbon::create($sequence_flight->scheduled_arrival_time);
                $endDateTime = $startDateTime->copy()->addHours(24);
                $handling_airport = $arrival_airport_id;

                $outbound_pairing_flight = \App\Models\Admin\FlightSequences::where('departure_airport_id', $departure_airport_id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDateTime, $endDateTime) {
                        $query->where('scheduled_arrival_time', '>=', $startDateTime)
                            ->where('scheduled_departure_time', '<=', $endDateTime);
                    })
                    ->where(function ($query) use ($sequence_flight) {
                        $query->where('paired_id', $sequence_flight->flight_id)
                            ->orWhere('flight_id', $sequence_flight->paired_id);
                    })
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time', 'DESC')
                    ->first();
            }
        }


        $fhr = Fhr::where('flight_id', $id)->get();
        $pts = Pts::where('flight_id', $id)->first();
        $trc = TRC::where('flight_id', $id)->first();

        // Show Staff
        $staffs = RosterService::where('flight_id', $id)->get();

        // Show staff Option Name & Count
        $staff_option = AirlineStaffOption::where('airline_id', $flight->airline_id)->first();

        // Airline Operation Type
        $airline_operation_type = AirlineSetting::where('airline_id', $flight->airline_id)->value('airline_operations_type');

        // Calculate Total Schedule Time on Land
        $on_land = strtotime($flight->std ?? '00:00:00');
        $off_land = strtotime($flight->flightSequence->pairedFlight->sta ?? '00:00:00');
        $totalLandMinute = $off_land < $on_land ? ($on_land - $off_land) / 60 : 0;
        $totalScheduleTimeOnLand = gmdate('H:i', max(0, $on_land - $off_land));

        // Calculate Total Time on Land
        $on_land = strtotime($flight->atd ?? '00:00:00');
        $off_land = strtotime($flight->flightSequence->pairedFlight->ata ?? '00:00:00');
        $totalLandMinute = $off_land < $on_land ? ($on_land - $off_land) / 60 : 0;
        $totalTimeOnLand = gmdate('H:i', max(0, $on_land - $off_land));
        // dd($on_land, $flight->atd, $off_land, $totalLandMinute, $flight->flightSequence->pairedFlight->ata, $totalTimeOnLand, $flight, $inbound_pairing_flight);
        // Calculate Total Cleaning
        $on_board = strtotime($pts->clearners_on_board ?? '00:00:00');
        $off_board = strtotime($pts->clearners_off_board ?? '00:00:00');
        $totalCleaningMinute = $off_board > $on_board ? ($off_board - $on_board) / 60 : 0;
        $totalCleaningTime = gmdate('H:i', max(0, $off_board - $on_board));

        // Calculate Boarding Time
        $bording_start = strtotime($pts->boarding_start_time ?? '00:00:00');
        $bording_end  = strtotime($pts->last_pax_boarding_at_gate ?? '00:00:00');
        $totalBoardingMinute = $bording_end > $bording_start ? ($bording_end - $bording_start) / 60 : 0;
        $totalBoardingTime =  gmdate('H:i', max(0, $bording_end - $bording_start));

        // Calculate Fueling Time
        $fueling_start = strtotime($pts->fueling_start ?? '00:00:00');
        $fueling_end   = strtotime($pts->fueling_completed ?? '00:00:00');
        $totalFuelingMinute = $fueling_end > $fueling_start ? ($fueling_end - $fueling_start) / 60 : 0;
        $totalFuelingTime =  gmdate('H:i', max(0, $fueling_end - $fueling_start));

        // Calculate Cargo and Baggage Loading Time
        $loading_start = strtotime($pts->first_bag_loaded ?? '00:00:00');
        $loading_end   = strtotime($pts->last_bag_loaded ?? '00:00:00');
        $totalLoadingMinute = $loading_end > $loading_start ? ($loading_end - $loading_start) / 60 : 0;
        $totalLoadingTime = gmdate('H:i', max(0, $loading_end - $loading_start));

        //Calculate Cargo and Baggage Unloading Time
        $unloading_start = strtotime($pts->first_bag_offloaded ?? '00:00:00');
        $unloading_end  = strtotime($pts->last_bag_offloaded ?? '00:00:00');
        $totalUnloadingMinute = $unloading_end > $unloading_start ? ($unloading_end - $unloading_start) / 60 : 0;
        $totalUnloadingTime = gmdate('H:i', max(0, $unloading_end - $unloading_start));

        // Calulate Catering Time
        $catering_start = strtotime($pts->catering_start ?? '00:00:00');
        $catering_end = strtotime($pts->catering_end ?? '00:00:00');
        $totalCateringMinute = $catering_end > $catering_start ? ($catering_end - $catering_start) / 60 : 0;
        $totalCateringTime = gmdate('H:i', max(0, $catering_end - $catering_start));


        return view(
            'pages.apps.airlines.partials.airline.fhr-detail-report',
            compact(
                'flight',
                'fhr',
                'pts',
                'totalCleaningTime',
                'totalCateringMinute',
                'totalBoardingTime',
                'inbound_pairing_flight',
                'outbound_pairing_flight',
                'totalTimeOnLand',
                'totalScheduleTimeOnLand',
                'totalFuelingTime',
                'totalLoadingTime',
                'totalUnloadingTime',
                'totalCateringTime',
                'totalLandMinute',
                'totalCleaningMinute',
                'totalBoardingMinute',
                'totalFuelingMinute',
                'totalLoadingMinute',
                'totalUnloadingMinute',
                'trc',
                'staffs',
                'flight_details',
                'staff_option',
                'airline_operation_type'
            )
        );
    }

    public function fhrReportExport($id, Request $request)
    {
        // Validate the request
        // $request->all();
        $request->validate([
            'graphImage' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ]);
        $flight =  Flight::with(
            'airline:id,name,iata,icao,callsign,picture',
            'departureAirport:id,country_id,name,city,icao_code,iata_code',
            'arrivalAirport',
            'departureAirport.country:id,name',
            'arrivalAirport.country:id,name',
            'aircraftType',
            'aircraft'
        )
            ->where('id', $id)
            ->first();

        $flight_details = FlightCommModalResource::make($flight)->toArray($request);


        // Find Out-Bound or In-Bound
        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();


        $handling_airport = "";
        $inbound_pairing_flight = "";
        $outbound_pairing_flight = "";
        $sequence_flight = \App\Models\Admin\FlightSequences::where('flight_id', $id)->first();
        if (!empty($sequence_flight)) {
            $airline_id = $sequence_flight->airline_id;
            $departure_airport_id = $sequence_flight->departure_airport_id;
            $arrival_airport_id = $sequence_flight->arrival_airport_id;

            if (in_array($departure_airport_id, $h_airports)) {
                $handling_airport = $departure_airport_id;
                $endDateTime = Carbon::create($sequence_flight->scheduled_departure_time);
                $startDateTime = $endDateTime->copy()->subHours(24);

                $inbound_pairing_flight = \App\Models\Admin\FlightSequences::where('arrival_airport_id', $departure_airport_id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDateTime, $endDateTime) {
                        $query->where('scheduled_arrival_time', '>=', $startDateTime)
                            ->where('scheduled_departure_time', '<=', $endDateTime);
                    })
                    ->where(function ($query) use ($sequence_flight) {
                        $query->where('paired_id', $sequence_flight->flight_id)
                            ->orWhere('flight_id', $sequence_flight->paired_id);
                    })
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_arrival_time', 'DESC')
                    ->first();
            } elseif (in_array($arrival_airport_id, $h_airports)) {
                $startDateTime = Carbon::create($sequence_flight->scheduled_arrival_time);
                $endDateTime = $startDateTime->copy()->addHours(24);
                $handling_airport = $arrival_airport_id;

                $outbound_pairing_flight = \App\Models\Admin\FlightSequences::where('departure_airport_id', $departure_airport_id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDateTime, $endDateTime) {
                        $query->where('scheduled_arrival_time', '>=', $startDateTime)
                            ->where('scheduled_departure_time', '<=', $endDateTime);
                    })
                    ->where(function ($query) use ($sequence_flight) {
                        $query->where('paired_id', $sequence_flight->flight_id)
                            ->orWhere('flight_id', $sequence_flight->paired_id);
                    })
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time', 'DESC')
                    ->first();
            }
        }


        $fhr = Fhr::where('flight_id', $id)->get();
        $pts = Pts::where('flight_id', $id)->first();
        $trc = TRC::where('flight_id', $id)->first();

        // Show Staff
        $staffs = RosterService::where('flight_id', $id)->get();

        // Show staff Option Name & Count
        $staff_option = AirlineStaffOption::where('airline_id', $flight->airline_id)->first();

        // Airline Operation Type
        $airline_operation_type = AirlineSetting::where('airline_id', $flight->airline_id)->value('airline_operations_type');



        // Calculate Total Time on Land
        $on_land = strtotime($flight->atd ?? '00:00:00');
        $off_land = strtotime($flight->ata ?? '00:00:00');
        $totalLandMinute = $off_land > $on_land ? ($off_land - $on_land) / 60 : 0;
        $totalTimeOnLand = gmdate('H:i', max(0, $off_land - $on_land));

        // Calculate Total Cleaning
        $on_board = strtotime($pts->clearners_on_board ?? '00:00:00');
        $off_board = strtotime($pts->clearners_off_board ?? '00:00:00');
        $totalCleaningMinute = $off_board > $on_board ? ($off_board - $on_board) / 60 : 0;
        $totalCleaningTime = gmdate('H:i', max(0, $off_board - $on_board));

        // Calculate Boarding Time
        $bording_start = strtotime($pts->boarding_start_time ?? '00:00:00');
        $bording_end  = strtotime($pts->last_pax_boarding_at_gate ?? '00:00:00');
        $totalBoardingMinute = $bording_end > $bording_start ? ($bording_end - $bording_start) / 60 : 0;
        $totalBoardingTime =  gmdate('H:i', max(0, $bording_end - $bording_start));

        // Calculate Fueling Time
        $fueling_start = strtotime($pts->fueling_start ?? '00:00:00');
        $fueling_end   = strtotime($pts->fueling_completed ?? '00:00:00');
        $totalFuelingMinute = $fueling_end > $fueling_start ? ($fueling_end - $fueling_start) / 60 : 0;
        $totalFuelingTime =  gmdate('H:i', max(0, $fueling_end - $fueling_start));

        // Calculate Cargo and Baggage Loading Time
        $loading_start = strtotime($pts->first_bag_loaded ?? '00:00:00');
        $loading_end   = strtotime($pts->last_bag_loaded ?? '00:00:00');
        $totalLoadingMinute = $loading_end > $loading_start ? ($loading_end - $loading_start) / 60 : 0;
        $totalLoadingTime = gmdate('H:i', max(0, $loading_end - $loading_start));

        //Calculate Cargo and Baggage Unloading Time
        $unloading_start = strtotime($pts->first_bag_offloaded ?? '00:00:00');
        $unloading_end  = strtotime($pts->last_bag_offloaded ?? '00:00:00');
        $totalUnloadingMinute = $unloading_end > $unloading_start ? ($unloading_end - $unloading_start) / 60 : 0;
        $totalUnloadingTime = gmdate('H:i', max(0, $unloading_end - $unloading_start));

        // Calulate Catering Time
        $catering_start = strtotime($pts->catering_start ?? '00:00:00');
        $catering_end = strtotime($pts->catering_end ?? '00:00:00');
        $totalCateringMinute = $catering_end > $catering_start ? ($catering_end - $catering_start) / 60 : 0;
        $totalCateringTime = gmdate('H:i', max(0, $catering_end - $catering_start));

        $airlineLogoPath = null;
        if ($flight && $flight->airline->picture) {
            $airlineLogoPath = public_path('storage/airline_img/' . $flight->airline->picture);
        }
        $companyLogoPath = null;
        $companyLogoPath = \App\Models\ClientConfiguration::first();
        if ($companyLogoPath && $companyLogoPath->logo_path) {
            $companyLogoPath = public_path($companyLogoPath->logo_path); // Use the path directly from the database
        }

        $data = compact(
            'flight',
            'fhr',
            'pts',
            'totalCleaningTime',
            'totalCateringMinute',
            'totalBoardingTime',
            'inbound_pairing_flight',
            'outbound_pairing_flight',
            'totalTimeOnLand',
            'totalFuelingTime',
            'totalLoadingTime',
            'totalUnloadingTime',
            'totalCateringTime',
            'totalLandMinute',
            'totalCleaningMinute',
            'totalBoardingMinute',
            'totalFuelingMinute',
            'totalLoadingMinute',
            'totalUnloadingMinute',
            'trc',
            'staffs',
            'flight_details',
            'staff_option',
            'airline_operation_type',
            'airlineLogoPath',
            'companyLogoPath'
        );
        if (!file_exists(public_path('images'))) {
            mkdir(public_path('images'), 0777, true);
        }
        $data['graphImage'] = $request->input('graphImage');
        // Save graph image
        if ($request->hasFile('graphImage')) {
            $file = $request->file('graphImage');
            $filename = 'graph_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $data['graphImage'] = public_path('images/' . $filename);
        }
        // dd($data);
        return Excel::download(new FlightReportExport($data), 'FlightReport_' . Str::random(6) . '.xlsx');

        // return view('pages.apps.airlines.partials.airline.fhr-detail-report',
        //     compact('flight', 'fhr','pts','totalCleaningTime','totalCateringMinute',
        //         'totalBoardingTime','inbound_pairing_flight','outbound_pairing_flight'
        //     ,'totalTimeOnLand','totalFuelingTime','totalLoadingTime','totalUnloadingTime',
        //     'totalCateringTime','totalLandMinute','totalCleaningMinute','totalBoardingMinute',
        //     'totalFuelingMinute','totalLoadingMinute','totalUnloadingMinute','trc','staffs','flight_details'));
    }
}
