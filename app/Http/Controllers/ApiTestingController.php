<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Admin\IMAPMsgs;
use App\Models\Admin\Flight;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ApiTestingController extends Controller
{

    public function imapMessageParse()
    {
        // $flight = Flight::where('id',3228)->first();
        // if (!empty($flight)) {
        //     \App\Models\Admin\FlightSequences::where('flight_id',$flight->id)->delete();
        //     $messages = \App\Models\Admin\Messages::where('flight_id',$flight->id)->get();
        //     if (isset($messages) && count($messages) > 0) {
        //         foreach ($messages as $key => $message) {
        //             IMAPMsgs::where('id',$message->message_id)->delete();
        //             $message->delete();
        //         }
        //     }
        //     $flight->forceDelete();
        // }
        // die();
        // $new_message = \App\Models\Admin\IMAPMsgs::where('id',10807)->first();
        // createFlightSchedule($new_message);
        

        $message_body = "CPM
AI2025/14.VTTSD.C30R21Y248
-11P/PMC06412R7/FRA/1985/C
-12P/PMC4132AI/FRA/1240/C
-13P/PMC92310R7/FRA/1855/C
-21P/PMC4218AI/FRA/1040/C
-22P/PMC40971R7/FRA/1890/C
-23P/PMC29938R7/FRA/1834/C
-31P/PMC06303R7/FRA/2130/C
-33L/AKE11778R7/FRA/725/BY0-33R/AKE40082R7/FRA/725/BY0
-34L/AKE78178R7/FRA/785/BY0-34R/AKE30274R7/FRA/705/BY0
-41L/AKE16071R7/FRA/714/BT0-41R/AKE13071R7/FRA/693/BT0
-42L/AKE39870R7/FRA/300/BC/440/BY0-42R/N
-43L/AKE39033R7/FRA/693/BT0-43R/AKE/FRA/97/BC/185/BS/484/BU0
-44L/AKE76846R7/FRA/240/C-44R/AKE24054R7/FRA/689/BT0
-5/FRA/337/BT/20/BXT/107/BY/151/D.VR265
SI WCHC/1/5

This is an automated e-mail from Altea Flight Management.
Please do not reply.";
        $message_id = 1;
        $message_source = "Test";
        if($message_body) {
            $message_type       = IMAPMsgs::getMsgType($message_body);
            if(empty($message_type)) {
                $message_type       = Str::before($message_body, "\n");
            }
            $exist = IMAPMsgs::where(['message' => $message_body])->first();
            if (empty($exist)) {
                $new_message = IMAPMsgs::create([
                    'message_type'      => trim($message_type),
                    'message_no'        => $message_id,
                    'message'           => utf8_encode($message_body),
                    'source'            => $message_source,
                    'subject'           => $message_subject??"Subject",
                    'attachment'        => "",
                    'received_datetime' => $message_received??"2025-04-29",
                    'created_at'        => Carbon::now()->toDateTimeString(),
                    'updated_at'        => Carbon::now()->toDateTimeString(),
                    'is_manual'         => 1
                ]);
                /*
                 * ==========================================
                 * Creating Flight Schedule for new Message
                 * ==========================================
                 * */
                createFlightSchedule($new_message);
            }else{
                dd($exist);
                dd("Message# {$message_id} skipped with type {$message_type} since it's a duplicate record.");
            }
        }
    }

    public function flightAware($flightId)
    {
        updateFlightByFlightAwareJob($flightId);
    }

    public function flightRadar($flightId)
    {
        // flightDiverted($flightId);
        $callFrom   =   'UpdateMissingData';
        updateFlight($flightId,$callFrom);            
    }

    public function flightSequences($date)
    {
        flightSequenceByFlightNumber($date);
    }

    public function futureFlightSequences()
    {
        futureFlightSequenceByFlightNumber();
    }

    public function syncAircraftTypes()
    {
        $aircraftTypes =  \App\Models\Admin\AircraftType::all();
        foreach ($aircraftTypes as $key => $aircraftType) {
            $mat = \App\Models\Admin\MasterAircraftType::where(['icao'=>$aircraftType->icao,'iata' =>$aircraftType->iata_name])->first();
            if (!empty($mat)) {
                $aircraftType->update(['aircraft_type_master_id' => $mat->id]);
            } else {
                $mat = \App\Models\Admin\MasterAircraftType::create([
                    'name'=>$aircraftType->name,
                    'icao'=>$aircraftType->icao,
                    'iata' =>$aircraftType->iata_name
                ]);
                if (!empty($mat)) {
                    $aircraftType->update(['aircraft_type_master_id' => $mat->id]);
                }
            }
        }
    }

    public function readExcel(Request $request)
    {
        
        $path = public_path('BA Delay Codes.xlsx'); // adjust the path
        $data = Excel::toArray([], $path);
        if (isset($data[0]) && count($data['0']) > 0) {
            foreach ($data[0] as $key => $row) {
                if ($key > 1) {
                    $airline_code = $row[3];
                    $numeric_code = $row[4];
                    $alpha_code = $row[5];
                    $description = $row[7];
                    $airline = \App\Models\Admin\Airline::where('iata',$airline_code)->first();
                    if (!empty($airline)) {
                        $dc_exist = \App\Models\Admin\DelayCode::where([
                            'airline'   =>  $airline->id,
                            'numeric_code'  =>  $numeric_code,
                            'alpha_code'    =>  $alpha_code
                        ])
                        ->first();
                        if (empty($dc_exist)) {
                            \App\Models\Admin\DelayCode::create([
                                'airline'   =>  $airline->id,
                                'numeric_code'  =>  $numeric_code,
                                'alpha_code'    =>  $alpha_code,
                                'description'   =>  $description,
                            ]);
                        }
                    }
                 } 
            }
        }

    }

}
