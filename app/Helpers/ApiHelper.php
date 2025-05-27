<?php

use App\Models\Admin\FlightNumber;
use App\Models\Arr;
use App\Models\Chat;
use App\Models\ChatSsr;
use App\Models\Dsr;
use App\Models\Occ;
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


