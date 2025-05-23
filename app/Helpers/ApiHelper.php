<?php

use App\Models\Arr;
use App\Models\Chat;
use App\Models\User;
use App\Models\ChatRecipient;
use Illuminate\Support\Facades\Auth;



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


