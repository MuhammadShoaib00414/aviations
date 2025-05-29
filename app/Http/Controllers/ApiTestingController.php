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
        // $flight = Flight::where('id',3826)->first();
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

        $new_message = \App\Models\Admin\IMAPMsgs::where('id',44414)->first();
        // dd($new_message);
        createFlightSchedule($new_message);
        die();

        $message_body = "MVT
VY1817/20.ECNLX.BCN
AA2047/2051
SI";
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
        updateFlightData12AM();
        die();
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
