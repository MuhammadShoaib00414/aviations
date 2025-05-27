<?php

use App\Models\Admin\FlightNumber;
use App\Models\Arr;
use App\Models\Chat;
use App\Models\ChatSsr;
use App\Models\Dsr;
use App\Models\Fhr;
use App\Models\Occ;
use App\Models\Pts;
use App\Models\User;
use App\Models\ChatRecipient;
use Carbon\Carbon;
use App\Models\Admin\Flight;

use Illuminate\Support\Facades\Auth;


if(!function_exists('ssr_save')){
     function ssr_save($request, $notifier){
         $flight_id = $request->flight_id;
         $ssrFields = $request->ssr_fields;

         $ssr_data = [];

         if (isset($ssrFields) && count($ssrFields) > 0) {
             ChatSsr::where('flight_id', $flight_id)->delete();
             $group = '';

             $group .= '
            <table class="table chat-table">
                <thead>
                    <tr>
                        <th>SSR Name</th>
                        <th>SSR Value</th>
                    </tr>
                </thead>
                <tbody>';

             foreach ($ssrFields as $key => $ssr) {
                 $data = [
                     'flight_id' => $flight_id,
                     'ssr_name' => $key,
                     'ssr_value' => $ssr,
                 ];

                 if (!empty($ssr)) {
                     $group .= '<tr>
                        <td>' . $key . '</td>
                        <td>' . $ssr . '</td>
                    </tr>';
                     ChatSsr::create($data);
                 }

                 $ssr_data[] = [
                     'ssr_name' => $key,
                     'ssr_value' => $ssr,
                 ];
             }


             $group .= '</tbody>
            </table>';

             $group = preg_replace('/\s+/', ' ', $group);
             $group = trim($group);

             $data = [
                 'flight_id' => $flight_id,
                 'sender_id' => Auth::id(),
                 'other' => "<div class='rounded'>$group</div>",
                 'message_from' => 'SSR',
                 'json_chat' => json_encode($ssr_data),
             ];

             $chat = Chat::create($data);

             if ($chat) {
                 $recipients = User::where('id', '!=', Auth::id())->pluck('id');
                 foreach ($recipients as $recipient_id) {
                     ChatRecipient::create([
                         'chat_id' => $chat->id,
                         'recipient_id' => $recipient_id,
                     ]);
                 }
             }
         }

         $notifier->notify($chat);

         return true;
     }
}

if (!function_exists('arr_save')) {
    function arr_save($request, $notifier) {


        $flight_id = $request->flight_id;

        $arr_exist = Arr::where('flight_id', $flight_id)->first();

        $group = "";
        $arr_data = [];

        $lofo = isset($request->lofo) ? ' ' . $request->lofo : ' ';
        $lofo_remarks = isset($request->lofo_remarks) ? ' ' . $request->lofo_remarks : ' ';
        $start_time = isset($request->start_time) ? ' ' . $request->start_time : ' ';
        $end_time = isset($request->end_time) ? ' ' . $request->end_time : ' ';
        $mhb_ahl = isset($request->mhb_ahl) ? ' ' . $request->mhb_ahl : ' ';
        $ohd = isset($request->ohd) ? ' ' . $request->ohd : ' ';
        $dpr = isset($request->dpr) ? ' ' . $request->dpr : ' ';

        if (
            !empty($lofo) || !empty($lofo_remarks) || !empty($start_time) || !empty($end_time)
            || !empty($mhb_ahl) || !empty($ohd) || !empty($ohd)
        ) {
            $lofo = !empty($lofo) ? $lofo : $arr_exist->lofo;
            $lofo_remarks = !empty($lofo_remarks) ? $lofo_remarks : $arr_exist->lofo_remarks;
            $start_time = !empty($start_time) ? $start_time : $arr_exist->start_time;
            $end_time = !empty($end_time) ? $end_time : $arr_exist->end_time;
            $mhb_ahl = !empty($mhb_ahl) ? $mhb_ahl : $arr_exist->mhb_ahl;
            $ohd = !empty($ohd) ? $ohd : $arr_exist->ohd;
            $dpr = !empty($dpr) ? $dpr : $arr_exist->dpr;

            $group .= '<table class="table chat-table">
                        <thead>
                            <tr>
                                <th>Lofo Staff</th>
                                <th>Lofo Remarks</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>MHB AHL</th>
                                <th>OHD</th>
                                <th>DPR</th>
                            </tr>
                        </thead>
                        <tbody>
                        <tr>
                          <td>' . $lofo . '</td>
                          <td>' . $lofo_remarks . '</td>
                          <td>' . $start_time . '</td>
                          <td>' . $end_time . '</td>
                          <td>' . $mhb_ahl . '</td>
                          <td>' . $ohd . '</td>
                          <td>' . $dpr . '</td>
                        </tr>
                        </tbody>
                    </table>';

            $group = preg_replace('/\s+/', ' ', $group);
            $group = trim($group);


            $arrData = [
                'lofo' => $lofo,
                'lofo_remarks' => $lofo_remarks,
                'start_time' => $start_time,
                'end_time' => $end_time,
                'mhb_ahl' => $mhb_ahl,
                'ohd' => $ohd,
                'dpr' => $dpr,
            ];
        }

        $data = [
            'flight_id' => $request->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "<div class='rounded'>$group</div>",
            'message_from' => 'ARR',
            'json_chat'    => json_encode($arrData),
        ];

        if ($arr_exist) {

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
        }

        $chat = Chat::create($data);
        if (!empty($chat)) {
            $users = User::select('id')->get();
            foreach ($users as $key => $user) {
                // $is_seen    =   0;
                if (Auth::user()->id != $user->id) {
                    ChatRecipient::create([
                        'chat_id' => $chat->id,
                        'recipient_id' => $user->id,
                    ]);
                }
            }
        }
        $notifier->notify($chat);


        return true;
    }
}

if (!function_exists('pts_save')) {
    function pts_save($request, $notifier) {

        $flight_id = $request->flight_id;

        $Pts_exist = Pts::where('flight_id', $flight_id)->first();
        // $all_doors_and_panels_closed = $request->all_doors_and_panels_are_closed ? 1 : '';

        // Group 1
        $group_1 = "";
        $pts_data = [];
        $utc_or_local = isset($request->utc_or_local) ? $request->utc_or_local : '';

        $jetway_steps = !empty($request->jetway_steps) ? $request->jetway_steps : '';
        $jetway_on = !empty($request->jetway_on) ? $request->jetway_on : '';
        $back_steps_used = !empty($request->back_steps_used) ? $request->back_steps_used : '';
        $first_pax_off = !empty($request->first_pax_off) ? $request->first_pax_off : '';
        $last_pax_off = !empty($request->last_pax_off) ? $request->last_pax_off : '';
        $clearners_on_board = !empty($request->clearners_on_board) ? $request->clearners_on_board : '';
        $clearners_off_board = !empty($request->clearners_off_board) ? $request->clearners_off_board : '';
        $fueling_start = !empty($request->fueling_start) ? $request->fueling_start : '';
        $fueling_completed = !empty($request->fueling_completed) ? $request->fueling_completed : '';
        $gate_open = !empty($request->gate_open) ? $request->gate_open : '';
        $crew_at_gate = !empty($request->crew_at_gate) ? $request->crew_at_gate : '';
        $first_pax_on_board = !empty($request->first_pax_on_board) ? $request->first_pax_on_board : '';
        $last_pax_on_board = !empty($request->last_pax_on_board) ? $request->last_pax_on_board : '';
        $first_bag_loaded = !empty($request->first_bag_loaded) ? $request->first_bag_loaded : '';
        $last_bag_loaded = !empty($request->last_bag_loaded) ? $request->last_bag_loaded : '';
        $bag_search_started = !empty($request->bag_search_started) ? $request->bag_search_started : '';
        $bag_search_finished = !empty($request->bag_search_finished) ? $request->bag_search_finished : '';
        $loadsheet_on_board = !empty($request->loadsheet_on_board) ? $request->loadsheet_on_board : '';
        $all_doors_closed = !empty($request->all_doors_closed) ? $request->all_doors_closed : '';
        $jetway_steps_off = !empty($request->jetway_steps_off) ? $request->jetway_steps_off : '';
        $tug_connected = !empty($request->tug_connected) ? $request->tug_connected : '';
        $final_walk_around = !empty($request->final_walk_around) ? $request->final_walk_around : '';
        $pilot_headset = !empty($request->pilot_headset) ? $request->pilot_headset : '';
        $ready_to_go = !empty($request->ready_to_go) ? $request->ready_to_go : '';
        $pushback = !empty($request->pushback) ? $request->pushback : '';
        $cabin_bags_at_checkin = !empty($request->cabin_bags_at_checkin) ? $request->cabin_bags_at_checkin : '';
        $cabin_bags_at_gate = !empty($request->cabin_bags_at_gate) ? $request->cabin_bags_at_gate : '';

        $all_doors_and_panels_are_closed = !empty($request->all_doors_and_panels_are_closed) && ($request->all_doors_and_panels_are_closed == "Yes") ? $request->all_doors_and_panels_are_closed : '';

        $ckin_open = !empty($request->ckin_open) ? $request->ckin_open : '';
        $ckin_closed = !empty($request->ckin_closed) ? $request->ckin_closed : '';
        $accepted_pax = !empty($request->accepted_pax) ? $request->accepted_pax : '';
        $boarding_start_time = !empty($request->boarding_start_time) ? $request->boarding_start_time : '';
        $pre_boarding_started = !empty($request->pre_boarding_started) ? $request->pre_boarding_started : '';
        $first_pax_boarding_at_gate = !empty($request->first_pax_boarding_at_gate) ? $request->first_pax_boarding_at_gate : '';
        $last_pax_boarding_at_gate = !empty($request->last_pax_boarding_at_gate) ? $request->last_pax_boarding_at_gate : '';
        $gate_bags_collects_by_loading_team = !empty($request->gate_bags_collects_by_loading_team) ? $request->gate_bags_collects_by_loading_team : '';

        $catering_start = !empty($request->catering_start) ? $request->catering_start : '';
        $catering_end = !empty($request->catering_end) ? $request->catering_end : '';
        $first_bag_offloaded = !empty($request->first_bag_offloaded) ? $request->first_bag_offloaded : '';
        $last_bag_offloaded = !empty($request->last_bag_offloaded) ? $request->last_bag_offloaded : '';
        $first_bag_baggage_belt = !empty($request->first_bag_baggage_belt) ? $request->first_bag_baggage_belt : '';
        $last_bag_baggage_belt = !empty($request->last_bag_baggage_belt) ? $request->last_bag_baggage_belt : '';

        $mhb_ahl = !empty($request->mhb_ahl) ? $request->mhb_ahl : '';
        $mhb_ohd = !empty($request->mhb_ohd) ? $request->mhb_ohd : '';
        $mhb_dhr = !empty($request->mhb_dhr) ? $request->mhb_dhr : '';


        $group_1 .= '<table class="table chat-table"><tbody>';

        if (!empty($jetway_steps)) {
            $jetway_steps = !empty($jetway_steps) ? highlightChanges($Pts_exist->jetway_steps ?? '', $jetway_steps) : ($Pts_exist->jetway_steps ?? null);

            $group_1 .= '<tr>';
            $group_1 .= '<td>JETWAY / STEPS</td>';
            $group_1 .= '<th>' . $jetway_steps . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($jetway_on)) {
            $jetway_on = !empty($jetway_on) ? highlightChanges($Pts_exist->jetway_on ?? '', $jetway_on) : $Pts_exist->jetway_on ?? null;

            $group_1 .= '<tr>';
            $group_1 .= '<td>JETWAY ON</td>';
            $group_1 .= '<th>' . $jetway_on . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($back_steps_used)) {
            $back_steps_used = !empty($back_steps_used) ? highlightChanges($Pts_exist->back_steps_used ?? '', $back_steps_used) : $Pts_exist->back_steps_used ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>BACK STEPS USED</td>';
            $group_1 .= '<th>' . $back_steps_used . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($first_pax_off)) {
            $first_pax_off = !empty($first_pax_off) ? highlightChanges($Pts_exist->first_pax_off ?? '', $first_pax_off) : $Pts_exist->first_pax_off ?? null;

            $group_1 .= '<tr>';
            $group_1 .= '<td>FIRST PAX OFF</td>';
            $group_1 .= '<th>' . $first_pax_off . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($last_pax_off)) {
            $last_pax_off = !empty($last_pax_off) ? highlightChanges($Pts_exist->last_pax_off ?? '', $last_pax_off) : $Pts_exist->last_pax_off ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>LAST PAX OFF</td>';
            $group_1 .= '<th>' . $last_pax_off . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($clearners_off_board)) {
            $clearners_on_board = !empty($clearners_on_board) ? highlightChanges($Pts_exist->clearners_on_board ?? '', $clearners_on_board) : $Pts_exist->clearners_on_board ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CLEANERS ON BOARD</td>';
            $group_1 .= '<th>' . $clearners_on_board . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($clearners_off_board)) {
            $clearners_off_board = !empty($clearners_off_board) ? highlightChanges($Pts_exist->clearners_off_board ?? '', $clearners_off_board) : $Pts_exist->clearners_off_board ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CLEANERS OFF</td>';
            $group_1 .= '<th>' . $clearners_off_board . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($fueling_start)) {
            $fueling_start = !empty($fueling_start) ? highlightChanges($Pts_exist->fueling_start ?? '', $fueling_start) : $Pts_exist->fueling_start ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>FUELLING START</td>';
            $group_1 .= '<th>' . $fueling_start . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($fueling_completed)) {
            $fueling_completed = !empty($fueling_completed) ? highlightChanges($Pts_exist->fueling_completed ?? '', $fueling_completed) : $Pts_exist->fueling_completed ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>FUELLING COMPLETED</td>';
            $group_1 .= '<th>' . $fueling_completed . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($gate_open)) {
            $gate_open = !empty($gate_open) ? highlightChanges($Pts_exist->gate_open ?? '', $gate_open) : $Pts_exist->gate_open ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>GATE OPEN</td>';
            $group_1 .= '<th>' . $gate_open . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($crew_at_gate)) {
            $crew_at_gate = !empty($crew_at_gate) ? highlightChanges($Pts_exist->crew_at_gate ?? '', $crew_at_gate) : $Pts_exist->crew_at_gate ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CREW AT GATE</td>';
            $group_1 .= '<th>' . $crew_at_gate . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($first_pax_on_board)) {
            $first_pax_on_board = !empty($first_pax_on_board) ? highlightChanges($Pts_exist->first_pax_on_board ?? '', $first_pax_on_board) : $Pts_exist->first_pax_on_board ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>1ST PAX ON BOARD</td>';
            $group_1 .= '<th>' . $first_pax_on_board . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($last_pax_on_board)) {
            $last_pax_on_board = !empty($last_pax_on_board) ? highlightChanges($Pts_exist->last_pax_on_board ?? '', $last_pax_on_board) : $Pts_exist->last_pax_on_board ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>LAST PAX ON BOARD</td>';
            $group_1 .= '<th>' . $last_pax_on_board . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($first_bag_loaded)) {
            $first_bag_loaded = !empty($first_bag_loaded) ? highlightChanges($Pts_exist->first_bag_loaded ?? '', $first_bag_loaded) : $Pts_exist->first_bag_loaded ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>1ST BAG LOADED</td>';
            $group_1 .= '<th>' . $first_bag_loaded . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($last_bag_loaded)) {
            $last_bag_loaded = highlightChanges(
                $Pts_exist->last_bag_loaded ?? '',
                $last_bag_loaded
            ) ?: ($Pts_exist->last_bag_loaded ?? null);

            $group_1 .= '<tr>';
            $group_1 .= '<td>LAST BAG LOADED</td>';
            $group_1 .= '<th>' . $last_bag_loaded . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($first_bag_offloaded)) {
            $first_bag_offloaded = highlightChanges(
                $Pts_exist->first_bag_offloaded ?? '',
                $first_bag_offloaded
            ) ?: ($Pts_exist->first_bag_offloaded ?? null);

            $group_1 .= '<tr>';
            $group_1 .= '<td>1ST BAG OFFLOADED</td>';
            $group_1 .= '<th>' . $first_bag_offloaded . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($last_bag_offloaded)) {
            $last_bag_offloaded = highlightChanges(
                $Pts_exist->last_bag_offloaded ?? '',
                $last_bag_offloaded
            ) ?: ($Pts_exist->last_bag_offloaded ?? null);

            $group_1 .= '<tr>';
            $group_1 .= '<td>LAST BAG OFFLOADED</td>';
            $group_1 .= '<th>' . $last_bag_offloaded . '</th>';
            $group_1 .= '</tr>';
        }


        if (!empty($bag_search_started)) {
            $bag_search_started = !empty($bag_search_started) ? highlightChanges($Pts_exist->bag_search_started ?? '', $bag_search_started) : $Pts_exist->bag_search_started ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>BAG SEARCH STARTED</td>';
            $group_1 .= '<th>' . $bag_search_started . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($bag_search_finished)) {
            $bag_search_finished = !empty($bag_search_finished) ? highlightChanges($Pts_exist->bag_search_finished ?? '', $bag_search_finished) : $Pts_exist->bag_search_finished ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>BAG SEARCH FINISHED</td>';
            $group_1 .= '<th>' . $bag_search_finished . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($loadsheet_on_board)) {
            $loadsheet_on_board = !empty($loadsheet_on_board) ? highlightChanges($Pts_exist->loadsheet_on_board ?? '', $loadsheet_on_board) : $Pts_exist->loadsheet_on_board ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>LOADSHEET ON BOARD</td>';
            $group_1 .= '<th>' . $loadsheet_on_board . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($all_doors_closed)) {
            $all_doors_closed = !empty($all_doors_closed) ? highlightChanges($Pts_exist->all_doors_closed ?? '', $all_doors_closed) : $Pts_exist->all_doors_closed ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>ALL DOORS CLOSED</td>';
            $group_1 .= '<th>' . $all_doors_closed . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($jetway_steps_off)) {
            $jetway_steps_off = !empty($jetway_steps_off) ? highlightChanges($Pts_exist->jetway_steps_off ?? '', $jetway_steps_off) : $Pts_exist->jetway_steps_off ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>JETWAY/STEPS OFF</td>';
            $group_1 .= '<th>' . $jetway_steps_off . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($tug_connected)) {
            $tug_connected = !empty($tug_connected) ? highlightChanges($Pts_exist->tug_connected ?? '', $tug_connected) : $Pts_exist->tug_connected ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>TUG CONNECTED</td>';
            $group_1 .= '<th>' . $tug_connected . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($final_walk_around)) {
            $final_walk_around = !empty($final_walk_around) ? highlightChanges($Pts_exist->final_walk_around ?? '', $final_walk_around) : $Pts_exist->final_walk_around ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>FINAL WALK AROUND</td>';
            $group_1 .= '<th>' . $final_walk_around . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($pilot_headset)) {
            $pilot_headset = !empty($pilot_headset) ? highlightChanges($Pts_exist->pilot_headset ?? '', $pilot_headset) : $Pts_exist->pilot_headset ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>PILOT HEADSET</td>';
            $group_1 .= '<th>' . $pilot_headset . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($ready_to_go)) {
            $ready_to_go = !empty($ready_to_go) ? highlightChanges($Pts_exist->ready_to_go ?? '', $ready_to_go) : $Pts_exist->ready_to_go ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>READY TO GO</td>';
            $group_1 .= '<th>' . $ready_to_go . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($pushback)) {
            $pushback = !empty($pushback) ? highlightChanges($Pts_exist->pushback ?? '', $pushback) : $Pts_exist->pushback ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>PUSHBACK</td>';
            $group_1 .= '<th>' . $pushback . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($cabin_bags_at_checkin)) {
            $cabin_bags_at_checkin = !empty($cabin_bags_at_checkin) ? highlightChanges($Pts_exist->cabin_bags_at_checkin ?? '', $cabin_bags_at_checkin) : $Pts_exist->cabin_bags_at_checkin ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CABIN BAGS AT CHECK-IN</td>';
            $group_1 .= '<th>' . $cabin_bags_at_checkin . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($cabin_bags_at_gate)) {
            $cabin_bags_at_gate = !empty($cabin_bags_at_gate) ? highlightChanges($Pts_exist->cabin_bags_at_gate ?? '', $cabin_bags_at_gate) : $Pts_exist->cabin_bags_at_gate ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CABIN BAGS AT GATE</td>';
            $group_1 .= '<th>' . $cabin_bags_at_gate . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($all_doors_and_panels_are_closed)) {

            $all_doors_and_panels_are_closed = "Yes";

            if (
                !empty($Pts_exist->all_doors_and_panels_are_closed)
                && $all_doors_and_panels_are_closed != "Yes"
            ) {
                $all_doors_and_panels_are_closed = "Yes";
            }

            // Add row to group
            $group_1 .= '<tr>';
            $group_1 .= '<td>ALL DOORS AND PANEL ARE CLOSED</td>';
            $group_1 .= '<th>' . $all_doors_and_panels_are_closed . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($ckin_open)) {
            $ckin_open = !empty($ckin_open) ? highlightChanges($Pts_exist->ckin_open ?? '', $ckin_open) : $Pts_exist->ckin_open ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CKIN OPENED</td>';
            $group_1 .= '<th>' . $ckin_open . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($ckin_closed)) {
            $ckin_closed = !empty($ckin_closed) ? highlightChanges($Pts_exist->ckin_closed ?? '', $ckin_closed) : $Pts_exist->ckin_closed ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CKIN CLOSED</td>';
            $group_1 .= '<th>' . $ckin_closed . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($catering_start)) {
            $catering_start = !empty($catering_start) ? highlightChanges($Pts_exist->catering_start ?? '', $catering_start) : $Pts_exist->catering_start ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CATERING LOADING STARTED</td>';
            $group_1 .= '<th>' . $catering_start . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($catering_end)) {
            $catering_end = !empty($catering_end) ? highlightChanges($Pts_exist->catering_end ?? '', $catering_end) : $Pts_exist->catering_end ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CATERING LOADING COMPLETED</td>';
            $group_1 .= '<th>' . $catering_end . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($accepted_pax)) {
            $accepted_pax = !empty($accepted_pax) ? highlightChanges($Pts_exist->accepted_pax ?? '', $accepted_pax) : $Pts_exist->accepted_pax ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>ACCEPTED PAX</td>';
            $group_1 .= '<th>' . $accepted_pax . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($boarding_start_time)) {
            $boarding_start_time = !empty($boarding_start_time) ? highlightChanges($Pts_exist->boarding_start_time ?? '', $boarding_start_time) : $Pts_exist->boarding_start_time ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>BOARDING START TIME</td>';
            $group_1 .= '<th>' . $boarding_start_time . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($pre_boarding_started)) {
            $pre_boarding_started = !empty($pre_boarding_started) ? highlightChanges($Pts_exist->pre_boarding_started ?? '', $pre_boarding_started) : $Pts_exist->pre_boarding_started ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>PRE-BOARDING STARTED</td>';
            $group_1 .= '<th>' . $pre_boarding_started . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($first_pax_boarding_at_gate)) {
            $first_pax_boarding_at_gate = !empty($first_pax_boarding_at_gate) ? highlightChanges($Pts_exist->first_pax_boarding_at_gate ?? '', $first_pax_boarding_at_gate) : $Pts_exist->first_pax_boarding_at_gate ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>1ST PAX BOARDED AT GATE</td>';
            $group_1 .= '<th>' . $first_pax_boarding_at_gate . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($last_pax_boarding_at_gate)) {
            $last_pax_boarding_at_gate = !empty($last_pax_boarding_at_gate) ? highlightChanges($Pts_exist->last_pax_boarding_at_gate ?? '', $last_pax_boarding_at_gate) : $Pts_exist->last_pax_boarding_at_gate ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>LAST PAX BOARDED AT GATE</td>';
            $group_1 .= '<th>' . $last_pax_boarding_at_gate . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($gate_bags_collects_by_loading_team)) {
            $gate_bags_collects_by_loading_team = highlightChanges(
                $Pts_exist->gate_bags_collects_by_loading_team ?? '',
                $gate_bags_collects_by_loading_team
            );

            $group_1 .= '<tr>';
            $group_1 .= '<td>GATE BAGS COLLECT BY LOADING TEAM</td>';
            $group_1 .= '<th>' . $gate_bags_collects_by_loading_team . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($first_bag_baggage_belt)) {
            $first_bag_baggage_belt = !empty($first_bag_baggage_belt) ? highlightChanges($Pts_exist->first_bag_baggage_belt ?? '', $first_bag_baggage_belt) : $Pts_exist->first_bag_baggage_belt ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>1ST BAG ON BAGGAGE BELT</td>';
            $group_1 .= '<th>' . $first_bag_baggage_belt . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($last_bag_baggage_belt)) {
            $last_bag_baggage_belt = !empty($last_bag_baggage_belt) ? highlightChanges($Pts_exist->last_bag_baggage_belt ?? '', $last_bag_baggage_belt) : $Pts_exist->last_bag_baggage_belt ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>LAST BAG ON BAGGAGE BELT</td>';
            $group_1 .= '<th>' . $last_bag_baggage_belt . '</th>';
            $group_1 .= '</tr>';
        }


        if (!empty($mhb_ahl)) {
            $mhb_ahl = !empty($mhb_ahl) ? highlightChanges($Pts_exist->mhb_ahl ?? '', $mhb_ahl) : $Pts_exist->mhb_ahl ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>MHB AHL</td>';
            $group_1 .= '<th>' . $mhb_ahl . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($mhb_ohd)) {
            $mhb_ohd = !empty($mhb_ohd) ? highlightChanges($Pts_exist->mhb_ohd ?? '', $mhb_ohd) : $Pts_exist->mhb_ohd ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>MHB OHD</td>';
            $group_1 .= '<th>' . $mhb_ohd . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($mhb_dhr)) {
            $mhb_dhr = !empty($mhb_dhr) ? highlightChanges($Pts_exist->mhb_dhr ?? '', $mhb_dhr) : $Pts_exist->mhb_dhr ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>MHB DPR</td>';
            $group_1 .= '<th>' . $mhb_dhr . '</th>';
            $group_1 .= '</tr>';
        }


        $group_1 .= '</tbody></table>';

        $group_1 = preg_replace('/\s+/', ' ', $group_1);
        $group_1 = trim($group_1);

         $pts_data = [
            'utc_or_local' => $utc_or_local,
            'jetway_steps' => $jetway_steps,
            'jetway_on' => $jetway_on,
            'back_steps_used' => $back_steps_used,
            'first_pax_off' => $first_pax_off,
            'last_pax_off' => $last_pax_off,
            'clearners_on_board' => $clearners_on_board,
            'clearners_off_board' => $clearners_off_board,
            'fueling_start' => $fueling_start,
            'fueling_completed' => $fueling_completed,
            'gate_open' => $gate_open,
            'crew_at_gate' => $crew_at_gate,
            'first_pax_on_board' => $first_pax_on_board,
            'last_pax_on_board' => $last_pax_on_board,
            'first_bag_loaded' => $first_bag_loaded,
            'last_bag_loaded' => $last_bag_loaded,
            'bag_search_started' => $bag_search_started,
            'bag_search_finished' => $bag_search_finished,
            'loadsheet_on_board' => $loadsheet_on_board,
            'all_doors_closed' => $all_doors_closed,
            'jetway_steps_off' => $jetway_steps_off,
            'tug_connected' => $tug_connected,
            'final_walk_around' => $final_walk_around,
            'pilot_headset' => $pilot_headset,
            'ready_to_go' => $ready_to_go,
            'pushback' => $pushback,
            'cabin_bags_at_checkin' => $cabin_bags_at_checkin,
            'cabin_bags_at_gate' => $cabin_bags_at_gate,
            'all_doors_and_panels_are_closed' => $all_doors_and_panels_are_closed,

            // Group 2
            'ckin_opened' => $ckin_open ?? '',
            'ckin_closed' => $ckin_closed ?? '',
            'accepted_pax' => $accepted_pax ?? '',
            'boarding_start_time' => $boarding_start_time ?? '',
            'pre_boarding_started' => $pre_boarding_started ?? '',
            'first_pax_boarding_at_gate' => $first_pax_boarding_at_gate ?? '',
            'last_pax_boarding_at_gate' => $last_pax_boarding_at_gate ?? '',
            'gate_bags_collects_by_loading_team' => $gate_bags_collects_by_loading_team ?? '',
            'catering_start' => $catering_start ?? '',
            'catering_end' => $catering_end ?? '',
            'first_bag_offloaded' => $first_bag_offloaded ?? '',
            'last_bag_offloaded' => $last_bag_offloaded ?? '',
            'first_bag_baggage_belt' => $first_bag_baggage_belt ?? '',
            'last_bag_baggage_belt' => $last_bag_baggage_belt ?? '',
            'mhb_ahl' => $mhb_ahl ?? '',
            'mhb_ohd' => $mhb_ohd ?? '',
            'mhb_dhr' => $mhb_dhr ?? '',

         ];


        if ($Pts_exist) {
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
        }

        if (!empty($group_1)) {

            $data = [
                'flight_id' => $request->flight_id,
                'sender_id' => Auth::user()->id,
                'other' => "<div class='rounded'>$group_1</div>",
                'message_from' => 'PTS',
                 'json_data' => json_encode($pts_data),
            ];

            $chat = Chat::create($data);
            if (!empty($chat)) {
                $users = User::select('id')->get();
                foreach ($users as $key => $user) {
                    // $is_seen    =   0;
                    if (Auth::user()->id != $user->id) {
                        ChatRecipient::create([
                            'chat_id' => $chat->id,
                            'recipient_id' => $user->id,
                        ]);
                    }
                }
            }
        }

        $notifier->notify($chat);




        return true;
    }
}

if (!function_exists('dsr_save')){
    function dsr_save($request, $notifier)
    {
        $flight_id = $request->flight_id;

        $dsr_exits = Dsr::where('flight_id', $flight_id)->first();

        $group = "";
        $dsr_data = [];

        $flight_no = isset($request->flight_no) ? ' ' . $request->flight_no : ' ';
        $doi = isset($request->doi) ? ' ' . $request->doi : ' ';
        $date = isset($request->date) ? ' ' . $request->date : ' ';
        $pax_name = isset($request->pax_name) ? ' ' . $request->pax_name : ' ';
        $currency = isset($request->currency) ? ' ' . $request->currency : ' ';
        $amount = isset($request->amount) ? ' ' . $request->amount : ' ';
        $pnr = isset($request->pnr) ? ' ' . $request->pnr : ' ';
        $fop = isset($request->fop) ? ' ' . $request->fop : ' ';
        $service_type = isset($request->service_type) ? ' ' . $request->service_type : ' ';

        if (
            !empty($flight_no) || !empty($doi) || !empty($date) || !empty($pax_name)
            || !empty($currency) || !empty($amount) || !empty($pnr) || !empty($fop) || !empty($service_type)
        ) {

            $flight_info = FlightNumber::where('id', $request->flight_no)->value('flight_info');

            //            $flight_no          =   !empty($flight_no)?$flight_no:$dsr_exits->flt_no;
            //            $doi                =   !empty($doi)?$doi:$dsr_exits->doi;
            //            $date               =   !empty($date)?$date:$dsr_exits->date;
            //            $pax_name           =   !empty($pax_name)?$pax_name:$dsr_exits->pax_name;
            //            $currency           =   !empty($currency)?$currency:$dsr_exits->currency;
            //            $amount             =   !empty($amount)?$amount:$dsr_exits->amount;
            //            $pnr                =   !empty($pnr)?$pnr:$dsr_exits->pnr;
            //            $fop                =   !empty($fop)?$fop:$dsr_exits->fop;
            //            $service_type       =   !empty($service_type)?$service_type:$dsr_exits->service_type;

            $group .= '<table class="table chat-table">
                        <thead>
                            <tr>
                                <th>Flight No</th>
                                <th>DOI</th>
                                <th>Date</th>
                                <th>Pax Name</th>
                                <th>Currency</th>
                                <th>Amount</th>
                                <th>PNR</th>
                                <th>FOP</th>
                                <th>Service Type</th>
                            </tr>
                        </thead>
                        <tbody>
                        <tr>
                          <td>' . $flight_info . '</td>
                          <td>' . $doi . '</td>
                          <td>' . $date . '</td>
                          <td>' . $pax_name . '</td>
                          <td>' . $currency . '</td>
                          <td>' . $amount . '</td>
                          <td>' . $pnr . '</td>
                          <td>' . $fop . '</td>
                          <td>' . $service_type . '</td>
                        </tr>
                        </tbody>
                    </table>';

            $group = preg_replace('/\s+/', ' ', $group);
            $group = trim($group);

            $dsr_data = [
                'flight_no' => $flight_info,
                'doi' => $doi,
                'date' => $date,
                'pax_name' => $pax_name,
                'currency' => $currency,
                'amount' => $amount,
                'pnr' => $pnr,
                'fop' => $fop,
                'service_type' => $service_type,
            ];
        }


        if ($dsr_exits) {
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
        }
        else {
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
        }

        $data = [
            'flight_id' => $request->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "<div class='rounded'>$group</div>",
            'message_from' => 'DSR',
            'json_chat'    => json_encode($dsr_data),
        ];

        $chat = Chat::create($data);

        if (!empty($chat)) {
            $users = User::select('id')->get();
            foreach ($users as $key => $user) {
                // $is_seen    =   0;
                if (Auth::user()->id != $user->id) {
                    ChatRecipient::create([
                        'chat_id' => $chat->id,
                        'recipient_id' => $user->id,
                    ]);
                }
            }
        }
        $notifier->notify($chat);

        return true;

    }
}

if (!function_exists('fhr_save')){
    function fhr_save($request, $notifier)
    {
        $group = "";
        $fhr_data = [];
        if (isset($request->records) && count($request->records) > 0) {


            $group .= '<table class="table chat-table">
                           <tbody>';
            foreach ($request->records as $key => $record) {
                $normalizedName = str_replace('_', ' ', $record['name']);
                $record['name'] = $normalizedName;
                $group .= '
                    <tr>
                        <td>' . $normalizedName . ':</td>
                    </tr>
                    <tr>
                        <td><div class="border">' . $record['value'] . '</div></td>
                    </tr>';

                $fhr_data[] = [
                    'name' => $normalizedName,
                    'value' => $record['value'],
                ];
            }

            $group .= '</tbody>
                        </table>';
        } else {
            return;
        }

        $group = preg_replace('/\s+/', ' ', $group);
        $group = trim($group);

        $flight_id = $request->flight_id;
        $records = $request->records;

        foreach ($records as $record) {
            $normalizedName = str_replace('_', ' ', $record['name']);
            $record['name'] = $normalizedName;

            $exist = Fhr::where(['flight_id' => $flight_id, 'name' => $record['name']])->first();
            if (!empty($exist)) {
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
            }
        }

        $data = [
            'flight_id' => $request->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "<div class='rounded'>$group</div>",
            'message_from' => 'FHR',
            'json_chat'    => json_encode($fhr_data),

        ];


        $chat = Chat::create($data);
        if (!empty($chat)) {
            $users = User::select('id')->get();
            foreach ($users as $key => $user) {
                // $is_seen    =   0;
                if (Auth::user()->id != $user->id) {
                    ChatRecipient::create([
                        'chat_id' => $chat->id,
                        'recipient_id' => $user->id,
                    ]);
                }
            }
        }
        $notifier->notify($chat);

        return true;

    }
}

if (!function_exists('occ_save')){
     function occ_save($request,$notifier)
     {
         $fromDate = Carbon::createFromFormat('d-M-Y', $request->from)->format('Y-m-d');
         $toDate = Carbon::createFromFormat('d-M-Y', $request->to)->format('Y-m-d');

         $web  = $request->web ?? '';

         if($web){
             $airport = $request->airport ?? '';
             $flight_no = $request->flight_no ?? '';
         }else{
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

         $group = "";
         $occ_data = [];


         $from = isset($request->from) ? $request->from : '';
         $to = isset($request->to) ? $request->to : '';
         $airline = isset($request->to) ? $request->airline : '';
         $flight_no = $flight_no ?? [];
         $airport = $airport ?? [];
         $type = $request->type ?? '';
         $broadcast_message = isset($request->broadcast_message) ? $request->broadcast_message : '';

         if (!empty($broadcast_message)) {


             $group .= '<table class="table chat-table">

                        <tbody>
                        <tr>
                          <th>' . $broadcast_message . '</th>
                        </tr>
                        </tbody>
                    </table>';

             $group = preg_replace('/\s+/', ' ', $group);
             $group = trim($group);

             $occ_data = [
                 'broadcast_message' => $broadcast_message,
             ];
         }

         $flight_id = $request->flight_id;

         $data = [
             'flight_id' => $flight_id, // User's specific flight ID
             'sender_id' => Auth::user()->id,
             'other' => "<div class='rounded'>$group</div>",
             'message_from' => 'Broadcast Message',
             'json_chat'    => json_encode($occ_data),
         ];
         $chat = Chat::create($data);

         if (!empty($chat)) {
             $users = User::select('id')->get();
             foreach ($users as $key => $user) {
                 // $is_seen    =   0;
                 if (Auth::user()->id != $user->id) {
                     ChatRecipient::create([
                         'chat_id' => $chat->id,
                         'recipient_id' => $user->id,
                     ]);
                 }
             }
         }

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


         //        $data = [];

         foreach ($flight_ids as $flightid) {
             $data = [
                 'flight_id' => $flightid,
                 'sender_id' => Auth::user()->id,
                 'other' => "<div class='p-1 rounded'>$group</div>",
                 'message_from' => 'Broadcast Message',
                 'json_chat'    => json_encode($occ_data),
             ];
             Chat::create($data);
         }

         //        if (!empty($flight_ids)) {
         //            Chat::insert($data);
         //        }

         $notifier->notify($chat);

         return true;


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



