<?php

use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\FlightNumber;
use App\Models\Arr;
use App\Models\Catering;
use App\Models\Chat;
use App\Models\ChatSsr;
use App\Models\CKIN;
use App\Models\Dsr;
use App\Models\Fhr;
use App\Models\HRM\Employee;
use App\Models\Occ;
use App\Models\Pts;
use App\Models\TRC;
use App\Models\User;
use App\Models\ChatRecipient;
use App\Models\ZoneSeating;
use Carbon\Carbon;
use App\Models\Admin\Flight;
use App\Models\Module;
use Illuminate\Support\Facades\Auth;



if (!function_exists('trc_save')) {
    function trc_save($request, $notifier)
    {

        $flight_id = $request->flight_id;

        $trc_exist = TRC::where('flight_id', $flight_id)->first();


        $flight = Flight::where('id', $flight_id)->first();
        $flightSeq = \App\Models\Admin\FlightSequences::where('flight_id', $flight_id)->first();
        $flight_update_array = [];
        $flight_seq_update_array = [];

        // Get Flight Data Here


        if ($trc_exist) {
            // Save User Activity Here

            $oldValues = [
                'Gate' => !is_null($trc_exist->gate_trc) ? $trc_exist->gate_trc : 'N/A',
                'Stand' => !is_null($flight->pos) ? $flight->pos  : 'N/A',
                'Baggage Belt' => !is_null($flight->baggage) ?  $flight->baggage : 'N/A',
                'TRC Name' => !is_null($trc_exist->name) ? $trc_exist->name : 'N/A',
                'TRC Mobile No' => !is_null($trc_exist->mobile) ? $trc_exist->mobile : 'N/A',
                'TRC RMKS' => !is_null($trc_exist->remarks) ? $trc_exist->remarks : 'N/A',
                'Before Arrival' => !is_null($trc_exist->before_arrival) ? Carbon::parse($trc_exist->before_arrival)->format('H:i') : 'N/A',
                'Before Departure' => !is_null($trc_exist->before_departure) ? Carbon::parse($trc_exist->before_departure)->format('H:i') : 'N/A',
                'After Departure' => !is_null($trc_exist->after_departure) ? Carbon::parse($trc_exist->after_departure)->format('H:i') : 'N/A',
                'CREW' => !is_null($trc_exist->crew) ? $trc_exist->crew : 'N/A',
                'PANTRY' => !is_null($trc_exist->pantry) ? $trc_exist->pantry : 'N/A',
                'CAPTAIN' => !is_null($trc_exist->captain) ? $trc_exist->captain : 'N/A',
                'DOW' => !is_null($trc_exist->dow) ? $trc_exist->dow : 'N/A',
                'DOI' => !is_null($trc_exist->doi_trc) ? $trc_exist->doi_trc : 'N/A',
                'MTOW' => !is_null($trc_exist->mtow) ? $trc_exist->mtow : 'N/A',
                'RTOW' => !is_null($trc_exist->rtow) ? $trc_exist->rtow : 'N/A',
                'TAXI+APU' => !is_null($trc_exist->taxi) ? $trc_exist->taxi : 'N/A',
                'BLOCK FUEL' => !is_null($trc_exist->block) ? $trc_exist->block : 'N/A',
                'TRIP' => !is_null($trc_exist->trip) ? $trc_exist->trip : 'N/A',
                'E,E,T' => !is_null($trc_exist->eet) ? $trc_exist->eet : 'N/A',
                'TAKE OFF' => !is_null($trc_exist->take_off) ? $trc_exist->take_off : 'N/A',
                'UPLIFTED' => !is_null($trc_exist->uplifted) ? $trc_exist->uplifted : 'N/A',
                'ALTN' => !is_null($trc_exist->altn) ? $trc_exist->altn : 'N/A',
            ];



            $newValues = [
                'Gate' => !is_null($request->gate_trc) ? $request->gate_trc : ($oldValues['Gate'] != 'N/A' ? $oldValues['Gate'] : 'N/A'),
                'Stand' => !is_null($request->stand) ? $request->stand  : ($oldValues['Stand'] != 'N/A' ? $oldValues['Stand'] : 'N/A'),
                'Baggage Belt' => !is_null($request->baggage_belt_trc) ?  $request->baggage_belt_trc : ($oldValues['Baggage Belt'] != 'N/A' ? $oldValues['Baggage Belt'] : 'N/A'),
                'TRC Name' => !is_null($request->name) ? $request->name : ($oldValues['TRC Name'] != 'N/A' ? $oldValues['TRC Name'] : 'N/A'),
                'TRC Mobile No' => !is_null($request->mobile) ? $request->mobile : ($oldValues['TRC Mobile No'] != 'N/A' ? $oldValues['TRC Mobile No'] : 'N/A'),
                'TRC RMKS' => !is_null($request->remarks) ? $request->remarks : ($oldValues['TRC RMKS'] != 'N/A' ? $oldValues['TRC RMKS'] : 'N/A'),
                'Before Arrival' => !is_null($request->before_arrival) ? Carbon::parse($request->before_arrival)->format('H:i') : ($oldValues['Before Arrival'] != 'N/A' ? $oldValues['Before Arrival'] : 'N/A'),
                'Before Departure' => !is_null($request->before_departure) ? Carbon::parse($request->before_departure)->format('H:i') : ($oldValues['Before Departure'] != 'N/A' ? $oldValues['Before Departure'] : 'N/A'),
                'After Departure' => !is_null($request->after_departure) ? Carbon::parse($request->after_departure)->format('H:i') : ($oldValues['After Departure'] != 'N/A' ? $oldValues['After Departure'] : 'N/A'),
                'CREW' => !is_null($request->crew) ? $request->crew : ($oldValues['CREW'] != 'N/A' ? $oldValues['CREW'] : 'N/A'),
                'PANTRY' => !is_null($request->pantry) ? $request->pantry : ($oldValues['PANTRY'] != 'N/A' ? $oldValues['PANTRY'] : 'N/A'),
                'CAPTAIN' => !is_null($request->captain) ? $request->captain : ($oldValues['CAPTAIN'] != 'N/A' ? $oldValues['CAPTAIN'] : 'N/A'),
                'DOW' => !is_null($request->dow) ? $request->dow : ($oldValues['DOW'] != 'N/A' ? $oldValues['DOW'] : 'N/A'),
                'DOI' => !is_null($request->doi_trc) ? $request->doi_trc : ($oldValues['DOI'] != 'N/A' ? $oldValues['DOI'] : 'N/A'),
                'MTOW' => !is_null($request->mtow) ? $request->mtow : ($oldValues['MTOW'] != 'N/A' ? $oldValues['MTOW'] : 'N/A'),
                'RTOW' => !is_null($request->rtow) ? $request->rtow : ($oldValues['RTOW'] != 'N/A' ? $oldValues['RTOW'] : 'N/A'),
                'TAXI+APU' => !is_null($request->taxi) ? $request->taxi : ($oldValues['TAXI+APU'] != 'N/A' ? $oldValues['TAXI+APU'] : 'N/A'),
                'BLOCK FUEL' => !is_null($request->block) ? $request->block : ($oldValues['BLOCK FUEL'] != 'N/A' ? $oldValues['BLOCK FUEL'] : 'N/A'),
                'TRIP' => !is_null($request->trip) ? $request->trip : ($oldValues['TRIP'] != 'N/A' ? $oldValues['TRIP'] : 'N/A'),
                'E,E,T' => !is_null($request->eet) ? $request->eet : ($oldValues['E,E,T'] != 'N/A' ? $oldValues['E,E,T'] : 'N/A'),
                'TAKE OFF' => !is_null($request->tof_fuel) ? $request->tof_fuel : ($oldValues['TAKE OFF'] != 'N/A' ? $oldValues['TAKE OFF'] : 'N/A'),
                'UPLIFTED' => !is_null($request->uplifted) ? $request->uplifted : ($oldValues['UPLIFTED'] != 'N/A' ? $oldValues['UPLIFTED'] : 'N/A'),
                'ALTN' => !is_null($request->altn) ? $request->altn : ($oldValues['ALTN'] != 'N/A' ? $oldValues['ALTN'] : 'N/A'),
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
                $module = Module::where('name', 'TRC')->first();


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
                        'moduleId' =>  !is_null($module) ? $module->id : null,
                        'action' =>  'Updated',
                        'createdValue' =>  $previousValues,
                        'updatedValue' =>   $updatedValues,
                        'name' => !is_null($flight) && !is_null($flight->flight_info) ? $flight->flight_info : '',
                        'airlineId' => !is_null($flight) && !is_null($flight->airline_id) ? $flight->airline_id : null,
                    ]
                );
            }

            if (!is_null($request->before_arrival)) {
                $trc_exist->before_arrival = $request->before_arrival;
            }
            if (!is_null($request->before_departure)) {
                $trc_exist->before_departure = $request->before_departure;
            }
            if (!is_null($request->after_departure)) {
                $trc_exist->after_departure = $request->after_departure;
            }

            if (!is_null($request->name)) {
                $trc_exist->name = $request->name;
            }

            if (!is_null($request->mobile)) {
                $trc_exist->mobile = $request->mobile;
            }

            if (!is_null($request->remarks)) {
                $trc_exist->remarks = $request->remarks;
            }

            if (!is_null($request->gate_trc)) {
                $trc_exist->gate_trc = $request->gate_trc;
            }

            if (!is_null($request->baggage_belt)) {
                $trc_exist->baggage_belt = $request->baggage_belt;
            }
            if (!is_null($request->pos_trc)) {
                $trc_exist->pos_trc = $request->pos_trc;
            }
            if (!is_null($request->crew)) {
                $trc_exist->crew = $request->crew;
            }
            if (!is_null($request->pantry)) {
                $trc_exist->pantry = $request->pantry;
            }
            if (!is_null($request->uplifted)) {
                $trc_exist->uplifted = $request->uplifted;
            }
            if (!is_null($request->captain)) {
                $trc_exist->captain = $request->captain;
            }
            if (!is_null($request->dow)) {
                $trc_exist->dow = $request->dow;
            }
            if (!is_null($request->doi_trc)) {
                $trc_exist->doi_trc = $request->doi_trc;
            }
            if (!is_null($request->mtow)) {
                $trc_exist->mtow = $request->mtow;
            }

            if (!is_null($request->rtow)) {
                $trc_exist->rtow = $request->rtow;
            }
            if (!is_null($request->taxi)) {
                $trc_exist->taxi = $request->taxi;
            }
            if (!is_null($request->tof_fuel)) {
                $trc_exist->take_off = $request->tof_fuel;
            }

            if (!is_null($request->block)) {
                $trc_exist->block = $request->block;
            }
            if (!is_null($request->altn)) {
                $trc_exist->altn = $request->altn;
            }
            if (!is_null($request->take_off)) {
                $trc_exist->take_off = $request->take_off;
            }
            if (!is_null($request->trip)) {
                $trc_exist->trip = $request->trip;
            }
            if (!is_null($request->eet)) {
                $trc_exist->eet = $request->eet;
            }
            if (!is_null($request->dest)) {
                $trc_exist->dest = $request->dest;
            }
            if (!is_null($request->pos_2)) {
                $trc_exist->pos_2 = $request->pos_2;
            }
            if (!is_null($request->lr)) {
                $trc_exist->lr = $request->lr;
            }

            if (!is_null($request->content)) {
                $trc_exist->content = $request->content;
            }
            if (!is_null($request->uld_id)) {
                $trc_exist->uld_id = $request->uld_id;
            }
            if (!is_null($request->owner)) {
                $trc_exist->owner = $request->owner;
            }
            if (!is_null($request->pcs)) {
                $trc_exist->pcs = $request->pcs;
            }
            if (!is_null($request->wt)) {
                $trc_exist->wt = $request->wt;
            }
            if (!is_null($request->vr)) {
                $trc_exist->vr = $request->vr;
            }
            if (!is_null($request->noctoc)) {
                $trc_exist->noctoc = $request->noctoc;
            }
            if (!is_null($request->details)) {
                $trc_exist->details = $request->details;
            }

            $trc_exist->save();
        } else {
            $trc = new TRC();
            if (!is_null($request->before_arrival)) {
                $trc->before_arrival = $request->before_arrival;
            }
            if (!is_null($request->before_departure)) {
                $trc->before_departure = $request->before_departure;
            }
            if (!is_null($request->after_departure)) {
                $trc->after_departure = $request->after_departure;
            }
            if (!is_null($request->name)) {
                $trc->name = $request->name;
            }
            if (!is_null($request->mobile)) {
                $trc->mobile = $request->mobile;
            }
            if (!is_null($request->remarks)) {
                $trc->remarks = $request->remarks;
            }
            if (!is_null($request->gate_trc)) {
                $trc->gate_trc = $request->gate_trc;
            }

            if (!is_null($request->baggage_belt)) {
                $trc->baggage_belt = $request->baggage_belt;
            }
            if (!is_null($request->pos_trc)) {
                $trc->pos_trc = $request->pos_trc;
            }
            if (!is_null($request->crew)) {
                $trc->crew = $request->crew;
            }
            if (!is_null($request->pantry)) {
                $trc->pantry = $request->pantry;
            }
            if (!is_null($request->uplifted)) {
                $trc->uplifted = $request->uplifted;
            }
            if (!is_null($request->captain)) {
                $trc->captain = $request->captain;
            }
            if (!is_null($request->dow)) {
                $trc->dow = $request->dow;
            }
            if (!is_null($request->doi_trc)) {
                $trc->doi_trc = $request->doi_trc;
            }
            if (!is_null($request->mtow)) {
                $trc->mtow = $request->mtow;
            }

            if (!is_null($request->rtow)) {
                $trc->rtow = $request->rtow;
            }
            if (!is_null($request->taxi)) {
                $trc->taxi = $request->taxi;
            }
            if (!is_null($request->tof_fuel)) {
                $trc->take_off = $request->tof_fuel;
            }
            if (!is_null($request->block)) {
                $trc->block = $request->block;
            }
            if (!is_null($request->altn)) {
                $trc->altn = $request->altn;
            }
            if (!is_null($request->take_off)) {
                $trc->take_off = $request->take_off;
            }
            if (!is_null($request->trip)) {
                $trc->trip = $request->trip;
            }
            if (!is_null($request->eet)) {
                $trc->eet = $request->eet;
            }
            if (!is_null($request->altn)) {
                $trc->altn = $request->altn;
            }
            if (!is_null($request->dest)) {
                $trc->dest = $request->dest;
            }
            if (!is_null($request->pos_2)) {
                $trc->pos_2 = $request->pos_2;
            }
            if (!is_null($request->lr)) {
                $trc->lr = $request->lr;
            }

            if (!is_null($request->content)) {
                $trc->content = $request->content;
            }
            if (!is_null($request->uld_id)) {
                $trc->uld_id = $request->uld_id;
            }
            if (!is_null($request->owner)) {
                $trc->owner = $request->owner;
            }
            if (!is_null($request->pcs)) {
                $trc->pcs = $request->pcs;
            }
            if (!is_null($request->wt)) {
                $trc->wt = $request->wt;
            }
            if (!is_null($request->vr)) {
                $trc->vr = $request->vr;
            }
            if (!is_null($request->noctoc)) {
                $trc->noctoc = $request->noctoc;
            }
            if (!is_null($request->details)) {
                $trc->details = $request->details;
            }

            $trc->flight_id = $request->flight_id;

            $trc->save();

            // Save User Activity Here

            $CreatedValue = [
                ['key' => 'Gate', 'value' =>  !is_null($request->gate_trc) ? $request->gate_trc : 'N/A'],
                ['key' => 'Stand', 'value' =>  !is_null($request->stand) ? $request->stand : 'N/A'],
                ['key' => 'Baggage Belt', 'value' =>  !is_null($request->baggage_belt_trc) ? $request->baggage_belt_trc : 'N/A'],
                ['key' => 'TRC Name', 'value' =>  !is_null($request->name) ? $request->name : 'N/A'],
                ['key' => 'TRC Mobile No', 'value' =>  !is_null($request->mobile) ? $request->mobile : 'N/A'],
                ['key' => 'TRC RMKS', 'value' =>  !is_null($request->remarks) ? $request->remarks : 'N/A'],
                ['key' => 'TRC Before Arrival', 'value' =>  !is_null($request->before_arrival) ? Carbon::parse($request->before_arrival)->format('H:i') : 'N/A'],
                ['key' => 'TRC Before Departure', 'value' =>  !is_null($request->before_departure) ? Carbon::parse($request->before_departure)->format('H:i') : 'N/A'],
                ['key' => 'TRC After Departure', 'value' =>  !is_null($request->after_departure) ? Carbon::parse($request->after_departure)->format('H:i') : 'N/A'],
                ['key' => 'CREW', 'value' =>  !is_null($request->crew) ? $request->crew : 'N/A'],
                ['key' => 'PANTRY', 'value' =>  !is_null($request->pantry) ? $request->pantry : 'N/A'],
                ['key' => 'CAPTAIN', 'value' =>  !is_null($request->captain) ? $request->captain : 'N/A'],
                ['key' => 'DOW', 'value' =>  !is_null($request->dow) ? $request->dow : 'N/A'],
                ['key' => 'DOI', 'value' =>  !is_null($request->doi_trc) ? $request->doi_trc : 'N/A'],
                ['key' => 'TAXI+APU', 'value' =>  !is_null($request->taxi) ? $request->taxi : 'N/A'],
                ['key' => 'BLOCK FUEL', 'value' =>  !is_null($request->block) ? $request->block : 'N/A'],
                ['key' => 'TRIP', 'value' =>  !is_null($request->trip) ? $request->trip : 'N/A'],
                ['key' => 'E,E,T', 'value' =>  !is_null($request->eet) ? $request->eet : 'N/A'],
                ['key' => 'TAKE OFF', 'value' =>  !is_null($request->tof_fuel) ? $request->tof_fuel : 'N/A'],
                ['key' => 'UPLIFTED', 'value' =>  !is_null($request->uplifted) ? $request->uplifted : 'N/A'],
                ['key' => 'ALTN', 'value' =>  !is_null($request->altn) ? $request->altn : 'N/A'],
            ];

            $module = Module::where('name', 'TRC')->first();


            SaveUserActivity(
                [
                    'moduleId' => !is_null($module) ? $module->id : null,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' => !is_null($flight) && !is_null($flight->flight_info) ? $flight->flight_info : '',
                    'airlineId' => !is_null($flight) && !is_null($flight->airline_id) ? $flight->airline_id : null,
                ]
            );
        }


        if (!is_null($request->aircraft_type_id)) {
            $flight_update_array['aircraft_type_id'] = $request->aircraft_type_id;
            $flight_seq_update_array['aircraft_type_id'] = $request->aircraft_type_id;
        }

        if (!is_null($request->aircraft_id)) {
            $flight_update_array['aircraft_id'] = $request->aircraft_id;
            $flight_seq_update_array['aircraft_id'] = $request->aircraft_id;
        }

        if (!is_null($request->baggage_belt_trc)) {
            $flight_update_array['baggage'] = $request->baggage_belt_trc;
        }

        if (!is_null($request->gate_trc)) {
            $flight_update_array['gate'] = $request->gate_trc;
        }

        if (!is_null($request->stand)) {
            $flight_update_array['pos'] = $request->stand;
        }

        if (!is_null($request->tsat)){
            $flight->tsat = $request->tsat;
        }

        if (!is_null($request->tobt)){
            $flight->tobt = $request->tobt;
        }
        if(!is_null($request->ctot)){
            $flight->ctot = $request->ctot;
        }

        if (count($flight_update_array) > 0) {
            $flight->update($flight_update_array);
        }

        if (count($flight_seq_update_array) > 0) {
            $flightSeq->update($flight_seq_update_array);
        }

        $flight->save();




        //            $notifier->notify($chat);

        return true;
    }
}

if (!function_exists('ckin_save')) {
    function ckin_save($request, $notifier)
    {

        $web  = $request->ckin_web ?? '';

        $ckin_staff_ids = [];
        $ckin_staff_names = [];

        $gate_staff_ids = [];
        $gate_staff_names = [];

        $gate_spvr_ids = [];
        $gate_spvr_staff_names = [];

        $spvr_ids = [];
        $spvr_names = [];

        if ($web) {
            $ckin_staffs = $request->ckin_staff;
            if (!empty($ckin_staffs)) {
                $ckin_staffs = json_decode($ckin_staffs, true);
                foreach ($ckin_staffs as $key => $ckin_staff) {
                    $ckin_staff_ids[] = $ckin_staff['id'];
                    $ckin_staff_names[] = $ckin_staff['name'];
                }

                $gate_staffs = $request->gate_staff;
                if (!empty($gate_staffs)) {
                    $gate_staffs = json_decode($gate_staffs, true);
                    foreach ($gate_staffs as $key => $gate_staff) {
                        $gate_staff_ids[] = $gate_staff['id'];
                        $gate_staff_names[] = $gate_staff['name'];
                    }
                }

                $gate_spvrs = $request->gate_spvr;

                if (!empty($gate_spvrs)) {
                    $gate_spvrs = json_decode($gate_spvrs, true);
                    foreach ($gate_spvrs as $key => $gate_spvr) {
                        $gate_spvr_ids[] = $gate_spvr['id'];
                        $gate_spvr_staff_names[] = $gate_spvr['name'];
                    }
                }


                $spvrs = $request->spvr;
                if (!empty($spvrs)) {
                    $spvrs = json_decode($spvrs, true);
                    foreach ($spvrs as $key => $spvr) {
                        $spvr_ids[] = $spvr['id'];
                        $spvr_names[] = $spvr['name'];
                    }
                }
            }
        } else {
            $ckin_staffs =  explode(',', $request->ckin_staff);
            foreach ($ckin_staffs as $key => $ckin_staff) {
                $ckin_staff_ids[] = $ckin_staff;
                $ckin_staff_names[] = Employee::where('id', $ckin_staff)->value('name');
            }

            $gate_staffs =  explode(',', $request->gate_staff);
            foreach ($gate_staffs as $key => $gate_staff) {
                $gate_staff_ids[] = $gate_staff;
                $gate_staff_names[] = Employee::where('id', $gate_staff)->value('name');
            }

            $gate_spvrs =  explode(',', $request->gate_spvr);
            foreach ($gate_spvrs as $key => $gate_spvr) {
                $gate_spvr_ids[] = $gate_spvr;
                $gate_spvr_staff_names[] = Employee::where('id', $gate_spvr)->value('name');
            }

            $spvrs =  explode(',', $request->spvr);
            foreach ($spvrs as $key => $spvr) {
                $spvr_ids[] = $spvr;
                $spvr_names[] = Employee::where('id', $spvr)->value('name');
            }
        }





        $flight_id = $request->flight_id;
        $flight = Flight::where('id', $flight_id)->first();
        $flight_details = \App\Http\Resources\FlightWatchModalResource::make($flight)->toArray($request);

        $ckin_exist = CKIN::where('flight_id', $flight_id)->first();
        $zone_exist = ZoneSeating::where('flight_id', $flight_id)->first();
        $catering_exist = Catering::where('flight_id', $flight_id)->first();

        $attributes = [
            'baggage_ckin_pcs' => $request->baggage_ckin_pcs,
            'baggage_ckin_wt' => $request->baggage_ckin_wt,
            'baggage_gate_pcs' => $request->baggage_gate_pcs,
            'baggage_gate_wt' => $request->baggage_gate_wt,
            'secured_at_ckin' => ($request->ckin_secured == 'on') ? 'yes' : $ckin_exist->secured_at_ckin ?? null,
            'secured_at_gate' => ($request->secured_gate == 'on') ? 'yes' : $ckin_exist->secured_at_gate ?? null,
            'desk_no' => $request->ckin_desk_no,
            'desk_used' => $request->ckin_desk_used,
            'ckin_opened' => $request->ckin_opened,
            'ckin_closed' => $request->ckin_closed,
            'gate_opened' => $request->bdg_gate_opened,
            'gate_closed' => $request->bdg_gate_closed,
            'bdg_started' => $request->bdg_gate_started,
            'bdg_completed' => $request->bdg_gate_completed,
            'ckin_staff' => count($ckin_staff_ids) > 0 ? json_encode($ckin_staff_ids) : null,
            'ckin_staff_names' => count($ckin_staff_names) > 0 ? json_encode($ckin_staff_names) : null,
            'gate_staff' => count($gate_staff_ids) > 0 ? json_encode($gate_staff_ids) : null,
            'gate_staff_names' => count($gate_staff_names) > 0 ? json_encode($gate_staff_names) : null,
            'gate_spvr_staff' => count($gate_spvr_ids) > 0 ? json_encode($gate_spvr_ids) : null,
            'gate_spvr_staff_names' => count($gate_spvr_staff_names) > 0 ? json_encode($gate_spvr_staff_names) : null,
            'spvr' => count($spvr_ids) > 0 ? json_encode($spvr_ids) : null,
            'spvr_names' => count($spvr_names) > 0 ? json_encode($spvr_names) : null,
            'spvr_remark' => $request->spvr_remarks,
        ];
        $ckin = CKIN::firstOrNew(['flight_id' => $flight_id]);
        foreach ($attributes as $key => $value) {
            if (!is_null($value)) {
                $ckin->$key = $value;
            }
        }
        $ckin->save();





        $flight = Flight::where('id', $flight_id)->first();
        $flight_details = \App\Http\Resources\FlightWatchModalResource::make($flight)->toArray($request);


        //First Group Begin

        $aircraft = Aircraft::where('id', $flight->aircraft_id)->first();
        if (!empty($aircraft)) {
            $aircraft->config_a = (!is_null($request->config_a) && $request->config_a != '-') ? $request->config_a : $aircraft->config_a;
            $aircraft->config_c = (!is_null($request->config_c) && $request->config_c != '-') ? $request->config_c : $aircraft->config_c;
            $aircraft->config_w = (!is_null($request->config_w) && $request->config_w != '-') ? $request->config_w : $aircraft->config_w;
            $aircraft->config_y = (!is_null($request->config_y) && $request->config_y != '-') ? $request->config_y : $aircraft->config_y;
            $aircraft->save();
        }

        if (!is_null($request->cfg_capacity_a) && $request->cfg_capacity_a != '-') {
            $capacity_a = $request->cfg_capacity_a;
        }

        if (!is_null($request->cfg_capacity_j) && $request->cfg_capacity_j != '-') {
            $capacity_j = $request->cfg_capacity_j;
        }

        if (!is_null($request->cfg_capacity_s) && $request->cfg_capacity_s != '-') {
            $capacity_s = $request->cfg_capacity_s;
        }

        if (!is_null($request->cfg_capacity_c) && $request->cfg_capacity_c != '-') {
            $capacity_c = $request->cfg_capacity_c;
        }

        if (!is_null($request->cfg_capacity_w) && $request->cfg_capacity_w != '-') {
            $capacity_w = $request->cfg_capacity_w;
        }

        if (!is_null($request->cfg_capacity_y) && $request->cfg_capacity_y != '-') {
            $capacity_y = $request->cfg_capacity_y;
        }

        if (!is_null($request->cfg_capacity_m) && $request->cfg_capacity_m != '-') {
            $capacity_m = $request->cfg_capacity_m;
        }

        if (!empty($capacity_a)) {
            $flight->capacity_f = $capacity_a;
        }

        if (!empty($capacity_c)) {
            $flight->capacity_c = $capacity_c;
        }

        if (!empty($capacity_w)) {
            $flight->capacity_w = $capacity_w;
        }

        if (!empty($capacity_y)) {
            $flight->capacity_y = $capacity_y;
        }

        if (!empty($capacity_j)) {
            $flight->capacity_j = $capacity_j;
        }

        if (!empty($capacity_s)) {
            $flight->capacity_s = $capacity_s;
        }

        if (!empty($capacity_m)) {
            $flight->capacity_m = $capacity_m;
        }


        // Save Zone Seating Data
        $seatAreas = [
            'oa' => $request->oa ? $request->oa : $zone_exist->oa ?? null,
            'ob' => $request->ob ? $request->ob : $zone_exist->ob ?? null,
            'oc' => $request->oc ? $request->oc : $zone_exist->oc ?? null,
            'od' => $request->od ? $request->od : $zone_exist->od ?? null,
            'oe' => $request->oe ? $request->oe : $zone_exist->oe ?? null,
        ];
        $zoneSeatingData = [
            'flight_id' => $flight_id,
        ];
        foreach ($seatAreas as $key => $value) {
            if (!is_null($value) && $value != '-') {
                $zoneSeatingData[$key] = $value;
            }
        }

        ZoneSeating::updateOrCreate(
            ['flight_id' => $flight_id],
            $zoneSeatingData
        );


        // Save Catering Data

        $cateringMeals = [
            'std_meal_c' => $request->std_meal_c ? $request->std_meal_c : $catering_exist->std_meal_c ?? null,
            'std_meal_f' => $request->std_meal_f ? $request->std_meal_f : $catering_exist->std_meal_f ?? null,
            'std_meal_w' => $request->std_meal_w ? $request->std_meal_w : $catering_exist->std_meal_w ?? null,
            'std_meal_y' => $request->std_meal_y ? $request->std_meal_y : $catering_exist->std_meal_y ?? null,
            'std_meal_inf' => $request->std_meal_inf ? $request->std_meal_inf : $catering_exist->std_meal_inf ?? null,
            'spcl_meal_c' => $request->spcl_meal_c ? $request->spcl_meal_c : $catering_exist->spcl_meal_c ?? null,
            'spcl_meal_f' => $request->spcl_meal_f ? $request->spcl_meal_f : $catering_exist->spcl_meal_f ?? null,
            'spcl_meal_w' => $request->spcl_meal_w ? $request->spcl_meal_w : $catering_exist->spcl_meal_w ?? null,
            'spcl_meal_y' => $request->spcl_meal_y ? $request->spcl_meal_y : $catering_exist->spcl_meal_y ?? null,
            'spcl_meal_inf' => $request->spcl_meal_inf ? $request->spcl_meal_inf : $catering_exist->spcl_meal_inf ?? null,
        ];

        $cateringData = [
            'flight_id' => $flight_id,
        ];

        foreach ($cateringMeals as $key => $value) {
            if (!is_null($value) && $value != '-') {
                $cateringData[$key] = $value;
            }
        }

        Catering::updateOrCreate(
            ['flight_id' => $flight_id],
            $cateringData
        );


        // Flight Briefing

        $flight_special = isset($request->flight_special) ? $request->flight_special : "";
        $flight_booking_status = isset($request->flight_booking_status) ? $request->flight_booking_status : "";
        $flight_schedule_info = isset($request->flight_schedule_info) ? $request->flight_schedule_info : "";
        $flight_docs_check = isset($request->flight_docs_check) ? $request->flight_docs_check : "";
        $flight_ramp = isset($request->flight_ramp) ? $request->flight_ramp : "";
        $flight_other = isset($request->flight_other) ? $request->flight_other : "";

        if (!empty($flight_special)) {
            $flight->flight_special = $flight_special;
        }

        if (!empty($flight_booking_status)) {
            $flight->flight_booking_status = $flight_booking_status;
        }

        if (!empty($flight_schedule_info)) {
            $flight->flight_schedule_info = $flight_schedule_info;
        }

        if (!empty($flight_docs_check)) {
            $flight->flight_docs_check = $flight_docs_check;
        }

        if (!empty($flight_ramp)) {
            $flight->flight_ramp = $flight_ramp;
        }

        if (!empty($flight_other)) {
            $flight->flight_other = $flight_other;
        }


        // Booked Pax

        $pax_a_booked = $request->pax_a_booked ?? null;
        $pax_c_booked = $request->pax_c_booked ?? null;
        $pax_w_booked = $request->pax_w_booked ?? null;
        $pax_y_booked = $request->pax_y_booked ?? null;
        $pax_inf_booked = $request->pax_inf_booked ?? null;

        if (!is_null($pax_a_booked) && $pax_a_booked != '-') {
            $flight->pax_a_booked = $request->pax_a_booked;
        }
        if (!is_null($pax_c_booked) && $pax_c_booked != '-') {
            $flight->pax_c_booked = $request->pax_c_booked;
        }
        if (!is_null($pax_w_booked) && $pax_w_booked != '-') {
            $flight->pax_w_booked = $request->pax_w_booked;
        }
        if (!is_null($pax_y_booked) && $pax_y_booked != '-') {
            $flight->pax_y_booked = $request->pax_y_booked;
        }
        if (!is_null($pax_inf_booked) && $pax_inf_booked != '-') {
            $flight->pax_inf_booked = $request->pax_inf_booked;
        }

        // Actual Pax

        $pax_a_actual = $request->pax_a_actual ?? null;
        $pax_c_actual = $request->pax_c_actual ?? null;
        $pax_w_actual = $request->pax_w_actual ?? null;
        $pax_y_actual = $request->pax_y_actual ?? null;
        $pax_inf_actual = $request->pax_inf_actual ?? null;
        $pax_jmp_actual = $request->pax_jmp_actual ?? null;

        if (!is_null($pax_a_actual) && $pax_a_actual != '-') {
            $flight->pax_a_actual = $request->pax_a_actual;
        }
        if (!is_null($pax_c_actual) && $pax_c_actual != '-') {
            $flight->pax_c_actual = $request->pax_c_actual;
        }
        if (!is_null($pax_w_actual) && $pax_w_actual != '-') {
            $flight->pax_w_actual = $request->pax_w_actual;
        }
        if (!is_null($pax_y_actual) && $pax_y_actual != '-') {
            $flight->pax_y_actual = $request->pax_y_actual;
        }
        if (!is_null($pax_inf_actual) && $pax_inf_actual != '-') {
            $flight->pax_inf_actual = $request->pax_inf_actual;
        }
        if (!is_null($pax_jmp_actual) && $pax_jmp_actual != '-') {
            $flight->pax_jmp_actual = $request->pax_jmp_actual;
        }

        // PAX TYPE
        $pax_adults_actual = $request->pax_adults_actual ?? null;
        $pax_m_actual = $request->pax_m_actual ?? null;
        $pax_f_actual = $request->pax_f_actual ?? null;
        $pax_ch_actual = $request->pax_ch_actual ?? null;
        $pax_inf_actual_pax = $request->pax_inf_actual_pax ?? null;
        $pax_type_jmp = $request->pax_type_jmp ?? null;

        if (!is_null($pax_adults_actual) && $pax_adults_actual !== '-') {
            $flight->pax_adults_actual = $pax_adults_actual;
        }
        if (!is_null($pax_m_actual) && $pax_m_actual !== '-') {
            $flight->pax_m_actual = $pax_m_actual;
        }
        if (!is_null($pax_f_actual) && $pax_f_actual !== '-') {
            $flight->pax_f_actual = $pax_f_actual;
        }
        if (!is_null($pax_ch_actual) && $pax_ch_actual !== '-') {
            $flight->pax_ch_actual = $pax_ch_actual;
        }
        if (!is_null($pax_inf_actual_pax) && $pax_inf_actual_pax !== '-') {
            $flight->pax_inf_actual = $pax_inf_actual_pax;
        }
        if (!is_null($pax_type_jmp) && $pax_type_jmp !== '-') {
            $flight->pax_jmp_actual = $pax_type_jmp;
        }


        $cargo_pcs = isset($request->cargo_pcs) ? $request->cargo_pcs : $flight->cargo_pcs ?? null;
        $flight->cargo_pcs = $cargo_pcs;

        $cargo = isset($request->cargo) ? $request->cargo : $flight->cargo ?? null;
        $flight->cargo = $cargo;

        $baggage_pcs = isset($request->baggage_pcs) ? $request->baggage_pcs : $flight->baggage_pcs ?? null;
        $flight->baggage_pcs = $baggage_pcs;

        $baggage = isset($request->baggage) ? $request->baggage : $flight->baggage ?? null;
        $flight->baggage = $baggage;

        $mail_pcs = isset($request->mail_pcs) ? $request->mail_pcs : $flight->mail_pcs ?? null;
        $flight->mail_pcs = $mail_pcs;

        $mail = isset($request->mail) ? $request->mail : $flight->mail ?? null;
        $flight->mail = $mail;

        $eic_pcs = isset($request->eic_pcs) ? $request->eic_pcs : $flight->eic_pcs ?? null;
        $flight->eic_pcs = $eic_pcs;

        $eic = isset($request->eic) ? $request->eic : $flight->eic ?? null;
        $flight->eic = $eic;

        $transit_pcs = isset($request->transit_pcs) ? $request->transit_pcs : $flight->transit_pcs ?? null;
        $flight->transit_pcs = $transit_pcs;

        $transit = isset($request->transit) ? $request->transit : $flight->transit ?? null;
        $flight->transit = $transit;

        $flight->save();






        //        $aircraft = Aircraft::where('id', $flight->aircraft_id)->first();
        //        if (!empty($aircraft)) {
        //            if (!empty($config_a)) {
        //                $aircraft->config_a = $config_a;
        //            }
        //            if (!empty($config_c)) {
        //                $aircraft->config_c = $config_c;
        //            }
        //            if (!empty($config_w)) {
        //                $aircraft->config_w = $config_w;
        //            }
        //            if (!empty($config_y)) {
        //                $aircraft->config_y = $config_y;
        //            }
        //            $aircraft->save();
        //        }



        //        $notifier->notify($chat);

    }
}


if (!function_exists('ssr_save')) {
    function ssr_save($request, $notifier)
    {
        $flight_id = $request->flight_id;
        $ssrFields = $request->ssr_fields;

        // Created Value Array

        $CreatedValue = [];

        if (isset($ssrFields) && count($ssrFields) > 0) {
            ChatSsr::where('flight_id', $flight_id)->delete();

            foreach ($ssrFields as $key => $ssr) {
                $data = [
                    'flight_id' => $flight_id,
                    'ssr_name' => $key,
                    'ssr_value' => $ssr,
                ];

                if (!empty($ssr)) {

                    ChatSsr::create($data);

                    $CreatedValue[] = ['key' => (!is_null($key) ? $key : 'N/A'), 'value' => !is_null($ssr) ? $ssr : 'N/A'];
                }
            }
        }

        // Save User Activity Here



        $module = Module::where('name', 'SSR')->first();
        // Get Flight Data Here
        $Flight = !is_null($flight_id) ? Flight::find($flight_id, ['flight_info', 'airline_id']) : null;

        SaveUserActivity(
            [
                'moduleId' => !is_null($module) ? $module->id : null,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' => !is_null($Flight) && !is_null($Flight->flight_info) ? $Flight->flight_info : '',
                'airlineId' => !is_null($Flight) && !is_null($Flight->airline_id) ? $Flight->airline_id : null,
            ]
        );

        //         $notifier->notify($chat);

        return true;
    }
}

if (!function_exists('arr_save')) {
    function arr_save($request, $notifier)
    {

        $flight_id = $request->flight_id;
        $arr_exist = Arr::where('flight_id', $flight_id)->first();

        // Get Flight Data Here

        $Flight = !is_null($flight_id) ? Flight::find($flight_id, ['flight_info', 'airline_id']) : null;

        if ($arr_exist) {

            // Save User Activity Here

            $oldValues = [
                'LOFO' => !is_null($arr_exist->lofo) ? $arr_exist->lofo : 'N/A',
                'LOFO RMKS' => !is_null($arr_exist->lofo_remarks) ? $arr_exist->lofo_remarks : 'N/A',
                'Start Time' => !is_null($arr_exist->start_time) ? Carbon::parse($arr_exist->start_time)->format('H:i') : 'N/A',
                'End Time' => !is_null($arr_exist->end_time) ? Carbon::parse($arr_exist->end_time)->format('H:i') : 'N/A',
                'MHB AHL' => !is_null($arr_exist->mhb_ahl) ? $arr_exist->mhb_ahl : 'N/A',
                'OHD' => !is_null($arr_exist->ohd) ? $arr_exist->ohd : 'N/A',
                'DPR' => !is_null($arr_exist->dpr) ? $arr_exist->dpr : 'N/A',
            ];



            $newValues = [
                'LOFO' => !is_null($request->lofo) ? $request->lofo : 'N/A',
                'LOFO RMKS' => !is_null($request->lofo_remarks) ? $request->lofo_remarks : 'N/A',
                'Start Time' => !is_null($request->start_time) ? Carbon::parse($request->start_time)->format('H:i') : 'N/A',
                'End Time' => !is_null($request->end_time) ? Carbon::parse($request->end_time)->format('H:i') : 'N/A',
                'MHB AHL' => !is_null($request->mhb_ahl) ? $request->mhb_ahl : 'N/A',
                'OHD' => !is_null($request->ohd) ? $request->ohd : 'N/A',
                'DPR' => !is_null($request->dpr) ? $request->dpr : 'N/A',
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
                $module = Module::where('name', 'ARR')->first();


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
                        'moduleId' =>  !is_null($module) ? $module->id : null,
                        'action' =>  'Updated',
                        'createdValue' =>  $previousValues,
                        'updatedValue' =>   $updatedValues,
                        'name' => !is_null($Flight) && !is_null($Flight->flight_info) ? $Flight->flight_info : '',
                        'airlineId' => !is_null($Flight) && !is_null($Flight->airline_id) ? $Flight->airline_id : null,
                    ]
                );
            }


            if (!is_null($request->lofo)) {
                $arr_exist->lofo = $request->lofo;
            }
            if (!is_null($request->lofo_remarks)) {
                $arr_exist->lofo_remarks = $request->lofo_remarks;
            }
            if (!is_null($request->start_time)) {
                $arr_exist->start_time = $request->start_time;
            }
            if (!is_null($request->end_time)) {
                $arr_exist->end_time = $request->end_time;
            }
            if (!is_null($request->mhb_ahl)) {
                $arr_exist->mhb_ahl = $request->mhb_ahl;
            }
            if (!is_null($request->ohd)) {
                $arr_exist->ohd = $request->ohd;
            }
            if (!is_null($request->dpr)) {
                $arr_exist->dpr = $request->dpr;
            }

            $arr_exist->save();
        } else {
            $arr = new Arr;
            if (!is_null($request->lofo)) {
                $arr->lofo = $request->lofo;
            }
            if (!is_null($request->lofo_remarks)) {
                $arr->lofo_remarks = $request->lofo_remarks;
            }
            if (!is_null($request->start_time)) {
                $arr->start_time = $request->start_time;
            }
            if (!is_null($request->end_time)) {
                $arr->end_time = $request->end_time;
            }
            if (!is_null($request->mhb_ahl)) {
                $arr->mhb_ahl = $request->mhb_ahl;
            }
            if (!is_null($request->ohd)) {
                $arr->ohd = $request->ohd;
            }
            if (!is_null($request->dpr)) {
                $arr->dpr = $request->dpr;
            }
            $arr->flight_id = $request->flight_id;

            $arr->save();

            // Save User Activity Here

            $CreatedValue = [
                ['key' => 'LOFO', 'value' =>  !is_null($request->lofo) ? $request->lofo : 'N/A'],
                ['key' => 'LOFO RMKS', 'value' =>  !is_null($request->lofo_remarks) ? $request->lofo_remarks : 'N/A'],
                ['key' => 'Start Time', 'value' =>  !is_null($request->start_time) ? Carbon::parse($request->start_time)->format('H:i') : 'N/A'],
                ['key' => 'End Time', 'value' =>  !is_null($request->end_time) ? Carbon::parse($request->end_time)->format('H:i') : 'N/A'],
                ['key' => 'MHB AHL', 'value' =>  !is_null($request->mhb_ahl) ? $request->mhb_ahl : 'N/A'],
                ['key' => 'OHD', 'value' =>  !is_null($request->ohd) ? $request->ohd : 'N/A'],
                ['key' => 'DPR', 'value' =>  !is_null($request->dpr) ? $request->dpr : 'N/A'],
            ];

            $module = Module::where('name', 'ARR')->first();


            SaveUserActivity(
                [
                    'moduleId' => !is_null($module) ? $module->id : null,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' => !is_null($Flight) && !is_null($Flight->flight_info) ? $Flight->flight_info : '',
                    'airlineId' => !is_null($Flight) && !is_null($Flight->airline_id) ? $Flight->airline_id : null,
                ]
            );
        }

        $notifier->notify($flight_id);
        return true;
    }
}

if (!function_exists('pts_save')) {
    function pts_save($request, $notifier)
    {

        $flight_id = $request->flight_id;
        // Get Flight Data Here

        $Flight = !is_null($flight_id) ? Flight::find($flight_id, ['flight_info', 'airline_id']) : null;

        $Pts_exist = Pts::where('flight_id', $flight_id)->first();
        if ($Pts_exist) {

            // Save User Activity Here

            $oldValues = [
                'JETWAY STEP' => !is_null($Pts_exist->jetway_steps) ? $Pts_exist->jetway_steps : 'N/A',
                'JETWAY ON' => !is_null($Pts_exist->jetway_on) ? Carbon::parse($Pts_exist->jetway_on)->format('H:i')  : 'N/A',
                'BACK STEP UESD' => !is_null($Pts_exist->back_steps_used) ?  $Pts_exist->back_steps_used : 'N/A',
                'FIRST PAX OFF' => !is_null($Pts_exist->first_pax_off) ? Carbon::parse($Pts_exist->first_pax_off)->format('H:i') : 'N/A',
                'LAST PAX OFF' => !is_null($Pts_exist->last_pax_off) ? Carbon::parse($Pts_exist->last_pax_off)->format('H:i') : 'N/A',
                'CLEANERS ON BOARD' => !is_null($Pts_exist->clearners_on_board) ? Carbon::parse($Pts_exist->clearners_on_board)->format('H:i') : 'N/A',
                'GATE BAGS COLLECTS BY LOADING TEAM' => !is_null($Pts_exist->gate_bags_collects_by_loading_team) ? Carbon::parse($Pts_exist->gate_bags_collects_by_loading_team)->format('H:i') : 'N/A',
                'FIRST BAGS BAGGAGE BELT' => !is_null($Pts_exist->first_bag_baggage_belt) ? Carbon::parse($Pts_exist->first_bag_baggage_belt)->format('H:i') : 'N/A',
                'LAST BAGS BAGGAGE BELT' => !is_null($Pts_exist->last_bag_baggage_belt) ? Carbon::parse($Pts_exist->last_bag_baggage_belt)->format('H:i') : 'N/A',
                'MHB AHL' => !is_null($Pts_exist->mhb_ahl) ? $Pts_exist->mhb_ahl : 'N/A',
            ];



            $newValues = [
                'JETWAY STEP' => !is_null($request->jetway_steps) ? $request->jetway_steps : ($oldValues['JETWAY STEP'] != 'N/A' ? $oldValues['JETWAY STEP'] : 'N/A'),
                'JETWAY ON' => !is_null($request->jetway_on) ? Carbon::parse($request->jetway_on)->format('H:i')  : ($oldValues['JETWAY ON'] != 'N/A' ? $oldValues['JETWAY ON'] : 'N/A'),
                'BACK STEP UESD' => !is_null($request->back_steps_used) ?  $request->back_steps_used : ($oldValues['BACK STEP UESD'] != 'N/A' ? $oldValues['BACK STEP UESD'] : 'N/A'),
                'FIRST PAX OFF' => !is_null($request->first_pax_off) ? Carbon::parse($request->first_pax_off)->format('H:i') : ($oldValues['FIRST PAX OFF'] != 'N/A' ? $oldValues['FIRST PAX OFF'] : 'N/A'),
                'LAST PAX OFF' => !is_null($request->last_pax_off) ? Carbon::parse($request->last_pax_off)->format('H:i') : ($oldValues['LAST PAX OFF'] != 'N/A' ? $oldValues['LAST PAX OFF'] : 'N/A'),
                'CLEANERS ON BOARD' => !is_null($request->clearners_on_board) ? Carbon::parse($request->clearners_on_board)->format('H:i') : ($oldValues['CLEANERS ON BOARD'] != 'N/A' ? $oldValues['CLEANERS ON BOARD'] : 'N/A'),
                'GATE BAGS COLLECTS BY LOADING TEAM' => !is_null($request->gate_bags_collects_by_loading_team) ? Carbon::parse($request->gate_bags_collects_by_loading_team)->format('H:i') : ($oldValues['GATE BAGS COLLECTS BY LOADING TEAM'] != 'N/A' ? $oldValues['GATE BAGS COLLECTS BY LOADING TEAM'] : 'N/A'),
                'FIRST BAGS BAGGAGE BELT' => !is_null($request->first_bag_baggage_belt) ? Carbon::parse($request->first_bag_baggage_belt)->format('H:i') : ($oldValues['FIRST BAGS BAGGAGE BELT'] != 'N/A' ? $oldValues['FIRST BAGS BAGGAGE BELT'] : 'N/A'),
                'LAST BAGS BAGGAGE BELT' => !is_null($request->last_bag_baggage_belt) ? Carbon::parse($request->last_bag_baggage_belt)->format('H:i') : ($oldValues['LAST BAGS BAGGAGE BELT'] != 'N/A' ? $oldValues['LAST BAGS BAGGAGE BELT'] : 'N/A'),
                'MHB AHL' => !is_null($request->mhb_ahl) ? $request->mhb_ahl : ($oldValues['MHB AHL'] != 'N/A' ? $oldValues['MHB AHL'] : 'N/A'),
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
                $module = Module::where('name', 'PTS')->first();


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
                        'moduleId' =>  !is_null($module) ? $module->id : null,
                        'action' =>  'Updated',
                        'createdValue' =>  $previousValues,
                        'updatedValue' =>   $updatedValues,
                        'name' => !is_null($Flight) && !is_null($Flight->flight_info) ? $Flight->flight_info : '',
                        'airlineId' => !is_null($Flight) && !is_null($Flight->airline_id) ? $Flight->airline_id : null,
                    ]
                );
            }

            if (!is_null($request->utc_or_local)) {
                $Pts_exist->utc_or_local = $request->utc_or_local;
            }
            if (!is_null($request->first_bag_baggage_belt)) {
                $Pts_exist->first_bag_baggage_belt = $request->first_bag_baggage_belt;
            }

            if (!is_null($request->last_bag_baggage_belt)) {
                $Pts_exist->last_bag_baggage_belt = $request->last_bag_baggage_belt;
            }
            if (!is_null($request->first_bag_offloaded)) {
                $Pts_exist->first_bag_offloaded = $request->first_bag_offloaded;
            }
            if (!is_null($request->last_bag_offloaded)) {
                $Pts_exist->last_bag_offloaded = $request->last_bag_offloaded;
            }


            if (!is_null($request->catering_start)) {
                $Pts_exist->catering_start = $request->catering_start;
            }
            if (!is_null($request->catering_end)) {
                $Pts_exist->catering_end = $request->catering_end;
            }


            if (!is_null($request->jetway_steps)) {
                $Pts_exist->jetway_steps = $request->jetway_steps;
            }
            if (!is_null($request->jetway_on)) {
                $Pts_exist->jetway_on = $request->jetway_on;
            }
            if (!is_null($request->back_steps_used)) {
                $Pts_exist->back_steps_used = $request->back_steps_used;
            }
            if (!is_null($request->first_pax_off)) {
                $Pts_exist->first_pax_off = $request->first_pax_off;
            }
            if (!is_null($request->last_pax_off)) {
                $Pts_exist->last_pax_off = $request->last_pax_off;
            }
            if (!is_null($request->clearners_on_board)) {
                $Pts_exist->clearners_on_board = $request->clearners_on_board;
            }
            if (!is_null($request->clearners_off_board)) {
                $Pts_exist->clearners_off_board = $request->clearners_off_board;
            }
            if (!is_null($request->fueling_start)) {
                $Pts_exist->fueling_start = $request->fueling_start;
            }

            if (!is_null($request->fueling_completed)) {
                $Pts_exist->fueling_completed = $request->fueling_completed;
            }
            if (!is_null($request->gate_open)) {
                $Pts_exist->gate_open = $request->gate_open;
            }
            if (!is_null($request->crew_at_gate)) {
                $Pts_exist->crew_at_gate = $request->crew_at_gate;
            }
            if (!is_null($request->boarding_start_time)) {
                $Pts_exist->boarding_start_time = $request->boarding_start_time;
            }
            if (!is_null($request->pre_boarding_started)) {
                $Pts_exist->pre_boarding_started = $request->pre_boarding_started;
            }
            if (!is_null($request->first_pax_boarding_at_gate)) {
                $Pts_exist->first_pax_boarding_at_gate = $request->first_pax_boarding_at_gate;
            }
            if (!is_null($request->last_pax_boarding_at_gate)) {
                $Pts_exist->last_pax_boarding_at_gate = $request->last_pax_boarding_at_gate;
            }
            if (!is_null($request->first_pax_on_board)) {
                $Pts_exist->first_pax_on_board = $request->first_pax_on_board;
            }
            if (!is_null($request->last_pax_on_board)) {
                $Pts_exist->last_pax_on_board = $request->last_pax_on_board;
            }
            if (!is_null($request->accepted_pax)) {
                $Pts_exist->accepted_pax = $request->accepted_pax;
            }

            if (!is_null($request->first_bag_loaded)) {
                $Pts_exist->first_bag_loaded = $request->first_bag_loaded;
            }
            if (!is_null($request->last_bag_loaded)) {
                $Pts_exist->last_bag_loaded = $request->last_bag_loaded;
            }
            if (!is_null($request->gate_bags_collects_by_loading_team)) {
                $Pts_exist->gate_bags_collects_by_loading_team = $request->gate_bags_collects_by_loading_team;
            }
            if (!is_null($request->bag_search_started)) {
                $Pts_exist->bag_search_started = $request->bag_search_started;
            }
            if (!is_null($request->bag_search_finished)) {
                $Pts_exist->bag_search_finished = $request->bag_search_finished;
            }
            if (!is_null($request->loadsheet_on_board)) {
                $Pts_exist->loadsheet_on_board = $request->loadsheet_on_board;
            }
            if (!is_null($request->noctoc)) {
                $Pts_exist->noctoc = $request->noctoc;
            }
            if (!is_null($request->all_doors_closed)) {
                $Pts_exist->all_doors_closed = $request->all_doors_closed;
            }
            if (!is_null($request->jetway_steps_off)) {
                $Pts_exist->jetway_steps_off = $request->jetway_steps_off;
            }
            if (!is_null($request->tug_connected)) {
                $Pts_exist->tug_connected = $request->tug_connected;
            }
            if (!is_null($request->final_walk_around)) {
                $Pts_exist->final_walk_around = $request->final_walk_around;
            }
            if (!is_null($request->pilot_headset)) {
                $Pts_exist->pilot_headset = $request->pilot_headset;
            }
            if (!is_null($request->ready_to_go)) {
                $Pts_exist->ready_to_go = $request->ready_to_go;
            }
            if (!is_null($request->pushback)) {
                $Pts_exist->pushback = $request->pushback;
            }
            if (!is_null($request->cabin_bags_at_checkin)) {
                $Pts_exist->cabin_bags_at_checkin = $request->cabin_bags_at_checkin;
            }
            if (!is_null($request->cabin_bags_at_gate)) {
                $Pts_exist->cabin_bags_at_gate = $request->cabin_bags_at_gate;
            }
            if (!empty($request->all_doors_and_panels_are_closed) && $request->all_doors_and_panels_are_closed == "Yes") {
                $Pts_exist->all_doors_and_panels_are_closed = 1;
            } else {
                $Pts_exist->all_doors_and_panels_are_closed = null;
            }
            if (!is_null($request->ckin_open)) {
                $Pts_exist->ckin_open = $request->ckin_open;
            }
            if (!is_null($request->ckin_closed)) {
                $Pts_exist->ckin_closed = $request->ckin_closed;
            }
            if (!is_null($request->mhb_ahl)) {
                $Pts_exist->mhb_ahl = $request->mhb_ahl;
            }
            if (!is_null($request->mhb_ohd)) {
                $Pts_exist->mhb_ohd = $request->mhb_ohd;
            }
            if (!is_null($request->mhb_dhr)) {
                $Pts_exist->mhb_dhr = $request->mhb_dhr;
            }
            $Pts_exist->save();
        } else {
            $Pts = new Pts();
            if (!is_null($request->utc_or_local)) {
                $Pts->utc_or_local = $request->utc_or_local;
            }
            if (!is_null($request->first_bag_baggage_belt)) {
                $Pts->first_bag_baggage_belt = $request->first_bag_baggage_belt;
            }

            if (!is_null($request->last_bag_baggage_belt)) {
                $Pts->last_bag_baggage_belt = $request->last_bag_baggage_belt;
            }
            if (!is_null($request->first_bag_offloaded)) {
                $Pts->first_bag_offloaded = $request->first_bag_offloaded;
            }
            if (!is_null($request->last_bag_offloaded)) {
                $Pts->last_bag_offloaded = $request->last_bag_offloaded;
            }


            if (!is_null($request->catering_start)) {
                $Pts->catering_start = $request->catering_start;
            }
            if (!is_null($request->catering_end)) {
                $Pts->catering_end = $request->catering_end;
            }
            if (!is_null($request->jetway_steps)) {
                $Pts->jetway_steps = $request->jetway_steps;
            }
            if (!is_null($request->jetway_on)) {
                $Pts->jetway_on = $request->jetway_on;
            }
            if (!is_null($request->back_steps_used)) {
                $Pts->back_steps_used = $request->back_steps_used;
            }
            if (!is_null($request->first_pax_off)) {
                $Pts->first_pax_off = $request->first_pax_off;
            }
            if (!is_null($request->last_pax_off)) {
                $Pts->last_pax_off = $request->last_pax_off;
            }
            if (!is_null($request->clearners_on_board)) {
                $Pts->clearners_on_board = $request->clearners_on_board;
            }
            if (!is_null($request->clearners_off_board)) {
                $Pts->clearners_off_board = $request->clearners_off_board;
            }
            if (!is_null($request->fueling_start)) {
                $Pts->fueling_start = $request->fueling_start;
            }

            if (!is_null($request->fueling_completed)) {
                $Pts->fueling_completed = $request->fueling_completed;
            }
            if (!is_null($request->gate_open)) {
                $Pts->gate_open = $request->gate_open;
            }
            if (!is_null($request->crew_at_gate)) {
                $Pts->crew_at_gate = $request->crew_at_gate;
            }
            if (!is_null($request->boarding_start_time)) {
                $Pts->boarding_start_time = $request->boarding_start_time;
            }
            if (!is_null($request->pre_boarding_started)) {
                $Pts->pre_boarding_started = $request->pre_boarding_started;
            }
            if (!is_null($request->first_pax_boarding_at_gate)) {
                $Pts->first_pax_boarding_at_gate = $request->first_pax_boarding_at_gate;
            }
            if (!is_null($request->last_pax_boarding_at_gate)) {
                $Pts->last_pax_boarding_at_gate = $request->last_pax_boarding_at_gate;
            }
            if (!is_null($request->first_pax_on_board)) {
                $Pts->first_pax_on_board = $request->first_pax_on_board;
            }
            if (!is_null($request->last_pax_on_board)) {
                $Pts->last_pax_on_board = $request->last_pax_on_board;
            }
            if (!is_null($request->accepted_pax)) {
                $Pts->accepted_pax = $request->accepted_pax;
            }

            if (!is_null($request->first_bag_loaded)) {
                $Pts->first_bag_loaded = $request->first_bag_loaded;
            }
            if (!is_null($request->last_bag_loaded)) {
                $Pts->last_bag_loaded = $request->last_bag_loaded;
            }
            if (!is_null($request->gate_bags_collects_by_loading_team)) {
                $Pts->gate_bags_collects_by_loading_team = $request->gate_bags_collects_by_loading_team;
            }
            if (!is_null($request->bag_search_started)) {
                $Pts->bag_search_started = $request->bag_search_started;
            }
            if (!is_null($request->bag_search_finished)) {
                $Pts->bag_search_finished = $request->bag_search_finished;
            }
            if (!is_null($request->loadsheet_on_board)) {
                $Pts->loadsheet_on_board = $request->loadsheet_on_board;
            }
            if (!is_null($request->noctoc)) {
                $Pts->noctoc = $request->noctoc;
            }
            if (!is_null($request->all_doors_closed)) {
                $Pts->all_doors_closed = $request->all_doors_closed;
            }
            if (!is_null($request->jetway_steps_off)) {
                $Pts->jetway_steps_off = $request->jetway_steps_off;
            }
            if (!is_null($request->tug_connected)) {
                $Pts->tug_connected = $request->tug_connected;
            }
            if (!is_null($request->final_walk_around)) {
                $Pts->final_walk_around = $request->final_walk_around;
            }
            if (!is_null($request->pilot_headset)) {
                $Pts->pilot_headset = $request->pilot_headset;
            }
            if (!is_null($request->ready_to_go)) {
                $Pts->ready_to_go = $request->ready_to_go;
            }
            if (!is_null($request->pushback)) {
                $Pts->pushback = $request->pushback;
            }
            if (!is_null($request->cabin_bags_at_checkin)) {
                $Pts->cabin_bags_at_checkin = $request->cabin_bags_at_checkin;
            }
            if (!is_null($request->cabin_bags_at_gate)) {
                $Pts->cabin_bags_at_gate = $request->cabin_bags_at_gate;
            }
            if (!empty($request->all_doors_and_panels_are_closed) && $request->all_doors_and_panels_are_closed == "Yes") {
                $Pts->all_doors_and_panels_are_closed = 1;
            } else {
                $Pts->all_doors_and_panels_are_closed = null;
            }
            if (!is_null($request->ckin_open)) {
                $Pts->ckin_open = $request->ckin_open;
            }
            if (!is_null($request->ckin_closed)) {
                $Pts->ckin_closed = $request->ckin_closed;
            }
            if (!is_null($request->mhb_ahl)) {
                $Pts->mhb_ahl = $request->mhb_ahl;
            }
            if (!is_null($request->mhb_ohd)) {
                $Pts->mhb_ohd = $request->mhb_ohd;
            }
            if (!is_null($request->mhb_dhr)) {
                $Pts->mhb_dhr = $request->mhb_dhr;
            }
            $Pts->flight_id = $request->flight_id;

            $Pts->save();

            // Save User Activity Here

            $CreatedValue = [
                ['key' => 'JETWAY STEPS', 'value' =>  !is_null($request->jetway_steps) ? $request->jetway_steps : 'N/A'],
                ['key' => 'JETWAY ON', 'value' =>  !is_null($request->jetway_on) ? Carbon::parse($request->jetway_on)->format('H:i') : 'N/A'],
                ['key' => 'BACK STEP ON', 'value' =>  !is_null($request->back_steps_used) ? $request->back_steps_used : 'N/A'],
                ['key' => 'FIRST PAX OFF', 'value' =>  !is_null($request->first_pax_off) ? Carbon::parse($request->first_pax_off)->format('H:i') : 'N/A'],
                ['key' => 'LAST PAX OFF', 'value' =>  !is_null($request->last_pax_off) ? Carbon::parse($request->last_pax_off)->format('H:i') : 'N/A'],
                ['key' => 'CLEANERS ON BOARD', 'value' =>  !is_null($request->clearners_on_board) ? Carbon::parse($request->clearners_on_board)->format('H:i') : 'N/A'],
                ['key' => 'GATE BAGS COLLECTS BY LOADING TEAM', 'value' =>  !is_null($request->gate_bags_collects_by_loading_team) ? Carbon::parse($request->gate_bags_collects_by_loading_team)->format('H:i') : 'N/A'],
                ['key' => 'FIRST BAGS BAGGAGE BELT', 'value' =>  !is_null($request->first_bag_baggage_belt) ? Carbon::parse($request->first_bag_baggage_belt)->format('H:i') : 'N/A'],
                ['key' => 'LAST BAGS BAGGAGE BELT', 'value' =>  !is_null($request->last_bag_baggage_belt) ? Carbon::parse($request->last_bag_baggage_belt)->format('H:i') : 'N/A'],
                ['key' => 'MHB AHL', 'value' =>  !is_null($request->mhb_ahl) ? $request->mhb_ahl : 'N/A'],
            ];

            $module = Module::where('name', 'PTS')->first();


            SaveUserActivity(
                [
                    'moduleId' => !is_null($module) ? $module->id : null,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' => !is_null($Flight) && !is_null($Flight->flight_info) ? $Flight->flight_info : '',
                    'airlineId' => !is_null($Flight) && !is_null($Flight->airline_id) ? $Flight->airline_id : null,
                ]
            );
        }


        //        $notifier->notify($chat);

        return true;
    }
}

if (!function_exists('dsr_save')) {
    function dsr_save($request, $notifier)
    {
        $flight_id = $request->flight_id;

        $dsr_exits = Dsr::where('flight_id', $flight_id)->first();

        // Get Flight Data Here

        $Flight = !is_null($flight_id) ? Flight::find($flight_id, ['flight_info', 'airline_id']) : null;

        if ($dsr_exits) {

            // Save User Activity Here

            $OldFlightNo = !is_null($dsr_exits->flt_no) ? FlightNumber::find($dsr_exits->flt_no, ['flight_info']) : null;

            $oldValues = [
                'Flight No' => !is_null($OldFlightNo) && !is_null($OldFlightNo->flight_info) ? $OldFlightNo->flight_info : 'N/A',
                'DOI' => !is_null($dsr_exits->doi) ? Carbon::parse($dsr_exits->doi)->format('Y-m-d') : 'N/A',
                'Date' => !is_null($dsr_exits->date) ? Carbon::parse($dsr_exits->date)->format('Y-m-d') : 'N/A',
                'Pax Name' => !is_null($dsr_exits->pax_name) ? $dsr_exits->pax_name : 'N/A',
                'Currency' => !is_null($dsr_exits->currency) ? $dsr_exits->currency : 'N/A',
                'Amount' => !is_null($dsr_exits->amount) ? $dsr_exits->amount : 'N/A',
                'PNR' => !is_null($dsr_exits->pnr) ? $dsr_exits->pnr : 'N/A',
                'FOP' => !is_null($dsr_exits->fop) ? $dsr_exits->fop : 'N/A',
                'Service Type' => !is_null($dsr_exits->service_type) ? $dsr_exits->service_type : 'N/A',
            ];

            $NewFlightNo = !is_null($request->flight_no) ? FlightNumber::find($request->flight_no, ['flight_info']) : null;

            $newValues = [
                'Flight No' => !is_null($NewFlightNo) && !is_null($NewFlightNo->flight_info)
                    ? $NewFlightNo->flight_info
                    : ($oldValues['Flight No'] !== 'N/A' ? $oldValues['Flight No'] : 'N/A'),
                'DOI' => !is_null($request->doi)
                    ? Carbon::parse($request->doi)->format('Y-m-d')
                    : ($oldValues['DOI'] !== 'N/A' ? $oldValues['DOI'] : 'N/A'),
                'Date' => !is_null($request->date)
                    ? Carbon::parse($request->date)->format('Y-m-d')
                    : ($oldValues['Date'] !== 'N/A' ? $oldValues['Date'] : 'N/A'),
                'Pax Name' => $request->pax_name ?? ($oldValues['Pax Name'] !== 'N/A' ? $oldValues['Pax Name'] : 'N/A'),
                'Currency' => $request->currency ?? ($oldValues['Currency'] !== 'N/A' ? $oldValues['Currency'] : 'N/A'),
                'Amount' => $request->amount ?? ($oldValues['Amount'] !== 'N/A' ? $oldValues['Amount'] : 'N/A'),
                'PNR' => $request->pnr ?? ($oldValues['PNR'] !== 'N/A' ? $oldValues['PNR'] : 'N/A'),
                'FOP' => $request->fop ?? ($oldValues['FOP'] !== 'N/A' ? $oldValues['FOP'] : 'N/A'),
                'Service Type' => $request->service_type ?? ($oldValues['Service Type'] !== 'N/A' ? $oldValues['Service Type'] : 'N/A'),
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
                $module = Module::where('name', 'DSR')->first();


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
                        'moduleId' =>  !is_null($module) ? $module->id : null,
                        'action' =>  'Updated',
                        'createdValue' =>  $previousValues,
                        'updatedValue' =>   $updatedValues,
                        'name' => !is_null($Flight) && !is_null($Flight->flight_info) ? $Flight->flight_info : '',
                        'airlineId' => !is_null($Flight) && !is_null($Flight->airline_id) ? $Flight->airline_id : null,
                    ]
                );
            }


            if (!is_null($request->flight_no)) {
                $dsr_exits->flt_no = $request->flight_no;
            }

            if (!is_null($request->doi)) {
                $dsr_exits->doi = date('Y-m-d', strtotime($request->doi));
            }
            if (!is_null($request->date)) {
                $dsr_exits->date = date('Y-m-d', strtotime($request->date));
            }
            if (!is_null($request->pax_name)) {
                $dsr_exits->pax_name = $request->pax_name;
            }
            if (!is_null($request->currency)) {
                $dsr_exits->currency = $request->currency;
            }
            if (!is_null($request->amount)) {
                $dsr_exits->amount = $request->amount;
            }
            if (!is_null($request->pnr)) {
                $dsr_exits->pnr = $request->pnr;
            }
            if (!is_null($request->fop)) {
                $dsr_exits->fop = $request->fop;
            }
            if (!is_null($request->service_type)) {
                $dsr_exits->service_type = $request->service_type;
            }
            $dsr_exits->save();
        } else {
            $dsr = new Dsr;
            if (!is_null($request->flight_no)) {
                $dsr->flt_no = $request->flight_no;
            }
            if (!is_null($request->doi)) {
                $dsr->doi = date('Y-m-d', strtotime($request->doi));
            }
            if (!is_null($request->date)) {
                $dsr->date = date('Y-m-d', strtotime($request->date));
            }
            if (!is_null($request->pax_name)) {
                $dsr->pax_name = $request->pax_name;
            }
            if (!is_null($request->currency)) {
                $dsr->currency = $request->currency;
            }
            if (!is_null($request->amount)) {
                $dsr->amount = $request->amount;
            }
            if (!is_null($request->pnr)) {
                $dsr->pnr = $request->pnr;
            }
            if (!is_null($request->fop)) {
                $dsr->fop = $request->fop;
            }
            if (!is_null($request->service_type)) {
                $dsr->service_type = $request->service_type;
            }
            $dsr->flight_id = $request->flight_id;

            $dsr->save();

            // Save User Activity Here

            $FlightNo = !is_null($request->flight_no) ? FlightNumber::find($request->flight_no, ['flight_info']) : null;

            $CreatedValue = [
                ['key' => 'Flight No', 'value' =>  !is_null($FlightNo) && !is_null($FlightNo->flight_info) ? $FlightNo->flight_info : 'N/A'],
                ['key' => 'DOI', 'value' =>  !is_null($request->doi) ? Carbon::parse($request->doi)->format('Y-m-d') : 'N/A'],
                ['key' => 'Date', 'value' =>  !is_null($request->date) ? Carbon::parse($request->date)->format('Y-m-d') : 'N/A'],
                ['key' => 'Pax Name', 'value' =>  !is_null($request->pax_name) ? $request->pax_name : 'N/A'],
                ['key' => 'Currency', 'value' =>  !is_null($request->currency) ? $request->currency : 'N/A'],
                ['key' => 'Amount', 'value' =>  !is_null($request->amount) ? $request->amount : 'N/A'],
                ['key' => 'PNR', 'value' =>  !is_null($request->pnr) ? $request->pnr : 'N/A'],
                ['key' => 'FOP', 'value' =>  !is_null($request->fop) ? $request->fop : 'N/A'],
                ['key' => 'Service Type', 'value' =>  !is_null($request->service_type) ? $request->service_type : 'N/A'],
            ];

            $module = Module::where('name', 'DSR')->first();


            SaveUserActivity(
                [
                    'moduleId' => !is_null($module) ? $module->id : null,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' => !is_null($Flight) && !is_null($Flight->flight_info) ? $Flight->flight_info : '',
                    'airlineId' => !is_null($Flight) && !is_null($Flight->airline_id) ? $Flight->airline_id : null,
                ]
            );
        }

        //        $notifier->notify($chat);

        return true;
    }
}

if (!function_exists('fhr_save')) {
    function fhr_save($request, $notifier)
    {

        $flight_id = $request->flight_id;
        $records = $request->records;


        // Get Data Here
        $Flight = !is_null($flight_id) ? Flight::find($flight_id, ['flight_info', 'airline_id']) : null;
        $module = Module::where('name', 'Flight Comms FHR')->first();
        $createdRecords = [];
        $updatedRecords = [];

        foreach ($records as $record) {
            $normalizedName = str_replace('_', ' ', $record['name']);
            $record['name'] = $normalizedName;

            $exist = Fhr::where(['flight_id' => $flight_id, 'name' => $record['name']])->first();
            if (!empty($exist)) {

                // Save Data Here

                if (
                    $exist->value !== $record['value'] ||
                    (is_null($exist->value) !== is_null($record['value']))
                ) {
                    $updatedRecords[] = [
                        'key' => !is_null($normalizedName) ? $normalizedName : 'N/A',
                        'old_value' => !is_null($exist->value) ? $exist->value : 'N/A',
                        'new_value' => !is_null($record['value']) ? $record['value'] : 'N/A',
                    ];
                }


                $exist->update([
                    'name' => $normalizedName,
                    'value' => $record['value'],
                ]);
            } else {
                Fhr::create([
                    'flight_id' => $flight_id,
                    'name' => $normalizedName,
                    'value' => $record['value'],
                ]);

                // Save Data Here

                if (!is_null($normalizedName) && !is_null($record['value'])) {
                    $createdRecords[] = [
                        'key' => $normalizedName,
                        'value' => $record['value']
                    ];
                }
            }
        }

        // Save Created Log Here

        if (!empty($createdRecords)) {
            $createdValues = array_map(function ($record) {
                return ['key' => $record['key'], 'value' => $record['value']];
            }, $createdRecords);

            SaveUserActivity([
                'moduleId' => $module ? $module->id : null,
                'action' => 'Created',
                'createdValue' => $createdValues,
                'name' => !is_null($Flight) && !is_null($Flight->flight_info) ? $Flight->flight_info : '',
                'airlineId' => !is_null($Flight) && !is_null($Flight->airline_id) ? $Flight->airline_id : null,
            ]);
        }

        // Save Updated Log Here

        if (!empty($updatedRecords)) {
            $previousValues = [];
            $updatedValues = [];

            foreach ($updatedRecords as $record) {
                $previousValues[] = ['key' => $record['key'], 'value' => $record['old_value']];
                $updatedValues[] = ['key' => $record['key'], 'value' => $record['new_value']];
            }

            SaveUserActivity([
                'moduleId' => $module ? $module->id : null,
                'action' => 'Updated',
                'createdValue' => $previousValues,
                'updatedValue' => $updatedValues,
                'name' => !is_null($Flight) && !is_null($Flight->flight_info) ? $Flight->flight_info : '',
                'airlineId' => !is_null($Flight) && !is_null($Flight->airline_id) ? $Flight->airline_id : null,
            ]);
        }



        //        $group = "";
        //        $fhr_data = [];
        //        if (isset($request->records) && count($request->records) > 0) {
        //
        //
        //            $group .= '<table class="table chat-table">
        //                           <tbody>';
        //            foreach ($request->records as $key => $record) {
        //                $normalizedName = str_replace('_', ' ', $record['name']);
        //                $record['name'] = $normalizedName;
        //                $group .= '
        //                    <tr>
        //                        <td>' . $normalizedName . ':</td>
        //                    </tr>
        //                    <tr>
        //                        <td><div class="border">' . $record['value'] . '</div></td>
        //                    </tr>';
        //
        ////                $fhr_data[] = [
        ////                    'name' => $normalizedName,
        ////                    'value' => $record['value'],
        ////                ];
        //            }

        //            $group .= '</tbody>
        //                        </table>';
        //        } else {
        //            return;
        //        }

        //        $group = preg_replace('/\s+/', ' ', $group);
        //        $group = trim($group);



        //        $data = [
        //            'flight_id' => $request->flight_id,
        //            'sender_id' => Auth::user()->id,
        //            'other' => "<div class='rounded'>$group</div>",
        //            'message_from' => 'FHR',
        //            'json_chat'    => json_encode($fhr_data),
        //
        //        ];


        //        $chat = Chat::create($data);
        //        if (!empty($chat)) {
        //            $users = User::select('id')->get();
        //            foreach ($users as $key => $user) {
        //                // $is_seen    =   0;
        //                if (Auth::user()->id != $user->id) {
        //                    ChatRecipient::create([
        //                        'chat_id' => $chat->id,
        //                        'recipient_id' => $user->id,
        //                    ]);
        //                }
        //            }
        //        }
        //        $notifier->notify($chat);

        return true;
    }
}

if (!function_exists('occ_save')) {
    function occ_save($request, $notifier)
    {
        $fromDate = Carbon::createFromFormat('d-M-Y', $request->from)->format('Y-m-d');
        $toDate = Carbon::createFromFormat('d-M-Y', $request->to)->format('Y-m-d');

        $web  = $request->web ?? '';

        if ($web) {
            $airport = $request->airport ?? '';
            $flight_no = $request->flight_no ?? '';
        } else {
            $airport =  explode(',', $request->airport);
            $flight_no = explode(',', $request->flight_no);
        }


        $flight_id = $request->flight_id;

        $occ = new Occ;

        if (!is_null($request->from)) {
            $occ->from = $fromDate;
        }
        if (!is_null($request->to)) {
            $occ->to = $toDate;
        }
        if (!is_null($airport)) {
            $occ->airport = json_encode($airport);
        }
        if (!is_null($flight_no)) {
            $occ->flight_no = json_encode($flight_no);
        }
        if (!is_null($request->airline)) {
            $occ->airline = $request->airline;
        }
        if (!is_null($request->type)) {
            $occ->type_departure_arrival = $request->type;
        }
        if (!is_null($request->broadcast_message)) {
            $occ->broadcast_message = $request->broadcast_message;
        }
        $occ->flight_id = $request->flight_id;

        $occ->save();

        // Save User Activity Here
        $Flight = !is_null($request->flight_id) ? Flight::find($request->flight_id, ['flight_info', 'airline_id']) : null;
        $Airline = !is_null($request->airline) ? Airline::find($request->airline, ['id', 'name']) : null;
        $FlightNumbers = !is_null($flight_no) ? FlightNumber::whereIn('id', $flight_no)->pluck('flight_info')->toArray() : null;
        $Airports = !is_null($airport) ? Airport::whereIn('id', $airport)->pluck('iata_code')->toArray() : null;

        $CreatedValue = [
            ['key' => 'From', 'value' =>  !is_null($request->from) && !is_null($fromDate) ? $fromDate : 'N/A'],
            ['key' => 'To', 'value' =>  !is_null($request->to) && !is_null($toDate) ? $toDate : 'N/A'],
            ['key' => 'Airline', 'value' =>  $Airline != null ? ucwords($Airline->name) : 'N/A'],
            ['key' => 'Flight Number', 'value' =>  !is_null($FlightNumbers) && !empty($FlightNumbers) ? implode(', ', $FlightNumbers) : 'N/A'],
            ['key' => 'Airport', 'value' =>  !is_null($Airports) && !empty($Airports) ? implode(', ', $Airports) : 'N/A'],
            ['key' => 'Type', 'value' =>  !is_null($request->type) ? ucwords($request->type) : 'N/A'],
            ['key' => 'Broadcast Message', 'value' =>  !is_null($request->broadcast_message) ? $request->broadcast_message : 'N/A'],
        ];

        $module = Module::where('name', 'Flight Comms OCC')->first();


        SaveUserActivity(
            [
                'moduleId' => !is_null($module) ? $module->id : null,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>   $Flight != null && $Flight->flight_info != null ? $Flight->flight_info : '',
                'airlineId' => $Flight != null && $Flight->airline_id != null ? $Flight->airline_id : null,
            ]
        );

        // Save User Activity Here


        //         $group = "";
        //         $occ_data = [];
        //
        //
        $from = isset($request->from) ? $request->from : '';
        $to = isset($request->to) ? $request->to : '';
        $airline = isset($request->to) ? $request->airline : '';
        $flight_no = $flight_no ?? [];
        $airport = $airport ?? [];
        $type = $request->type ?? '';


        $flights = Flight::query();

        if (!empty($from) && !empty($to)) {
            $flights->whereBetween('flight_datetime', [$fromDate, $toDate]);
        }

        if (!empty($airline)) {
            $flights->where('airline_id', $airline);
        }

        if (!empty($flight_no)) { // Corrected this condition
            $flights->whereIn('master_id', $flight_no);
        }

        if (!empty($type) || !empty($airport)) {
            if ($type === "arrival") {
                $flights->whereIn('arrival_airport_id', $airport);
            } elseif ($type === "departure") {
                $flights->whereIn('departure_airport_id', $airport);
            } else {
                $flights->where(function ($query) use ($airport) {
                    $query->whereIn('departure_airport_id', $airport)
                        ->orWhereIn('arrival_airport_id', $airport);
                });
            }
        }

        $flight_ids = $flights->pluck('id')->toArray();

        //         $notifier->notify($chat);

        return $flight_ids;
    }
}


function highlightChanges($original, $new)
{
    $highlighted = '';
    if (empty($original)) {
        return $new;
    }
    $length = max(strlen($original), strlen($new));

    for ($i = 0; $i < $length; $i++) {
        $originalChar = $original[$i] ?? '';
        $newChar = $new[$i] ?? '';

        if ($originalChar === $newChar) {
            $highlighted .= $originalChar;
        } else {
            $highlighted .= '<span style="color: blue;">' . e($newChar) . '</span>';
        }
    }

    return $highlighted;
}
