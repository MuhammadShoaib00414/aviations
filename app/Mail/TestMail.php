<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;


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
use App\Models\Admin\AirlineFhrField;
use App\Models\Admin\AirlinePtsField;
use App\Models\HRM\RosterServiceClient;
use App\Models\Admin\AirlineStaffOption;
use App\Http\Resources\FlightCommModalResource;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;

class TestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($flight_id)
    {
        $this->data = $flight_id;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $request =  new \Illuminate\Http\Request();
        $id = $this->data['flight_id'];
        $flight =  Flight::with(
            'airline:id,name,iata,icao,callsign,picture',
            'departureAirport:id,country_id,name,city,icao_code,iata_code',
            'arrivalAirport',
            'departureAirport.country:id,name',
            'arrivalAirport.country:id,name','aircraftType','aircraft')
            ->where('id', $id)
            ->first();

        $flight_details = FlightCommModalResource::make($flight)->toArray($request);


        // Find Out-Bound or In-Bound
        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();


        $handling_airport= "";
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
            }
            elseif (in_array($arrival_airport_id, $h_airports)) {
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
        $totalLoadingTime =gmdate('H:i', max(0, $loading_end - $loading_start));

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
        $flight->update(['atd_email_send' => 0]);
        $htmlContent = View::make('email.fhr_report', compact('flight', 'fhr','pts','totalCleaningTime','totalCateringMinute',
                'totalBoardingTime','inbound_pairing_flight','outbound_pairing_flight'
            ,'totalTimeOnLand','totalFuelingTime','totalLoadingTime','totalUnloadingTime',
            'totalCateringTime','totalLandMinute','totalCleaningMinute','totalBoardingMinute',
            'totalFuelingMinute','totalLoadingMinute','totalUnloadingMinute','trc','staffs',
             'flight_details','staff_option','airline_operation_type'))->render();

    // return $this->html($htmlContent)
    //             ->subject('Flight Report');
    $exportFileName = 'FHR_Report_' . $flight->flight_info . '_' . now()->format('Y-m-d') . '.xlsx';
    
    $export = new FlightReportExport([
        'flight' => $flight,
        'fhr' => $fhr,
        'pts' => $pts,
        'totalCleaningTime' => $totalCleaningTime,
        'totalCateringMinute' => $totalCateringMinute,
        'totalBoardingTime' => $totalBoardingTime,
        'inbound_pairing_flight' => $inbound_pairing_flight,
        'outbound_pairing_flight' => $outbound_pairing_flight,
        'totalTimeOnLand' => $totalTimeOnLand,
        'totalFuelingTime' => $totalFuelingTime,
        'totalLoadingTime' => $totalLoadingTime,
        'totalUnloadingTime' => $totalUnloadingTime,
        'totalCateringTime' => $totalCateringTime,
        'totalLandMinute' => $totalLandMinute,
        'totalCleaningMinute' => $totalCleaningMinute,
        'totalBoardingMinute' => $totalBoardingMinute,
        'totalFuelingMinute' => $totalFuelingMinute,
        'totalLoadingMinute' => $totalLoadingMinute,
        'totalUnloadingMinute' => $totalUnloadingMinute,
        'trc' => $trc,
        'staffs' => $staffs,
        'flight_details' => $flight_details,
        'staff_option' => $staff_option,
        'airline_operation_type' => $airline_operation_type,
        'graphImage' => $data['graphImage'] ?? null
    ]);

    $tempDir = storage_path('app/temp');
    if (!file_exists($tempDir)) {
        mkdir($tempDir, 0755, true);
    }

    $tempPath = $tempDir . '/' . $exportFileName;
    Excel::store($export, 'temp/' . $exportFileName);

    return $this->html($htmlContent)
        ->subject('Flight Report - ' . $flight->flight_info)
        ->attach($tempPath, [
            'as' => $exportFileName,
            'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);

        

        // return $this->view('email.test_email')->with(['flight'=> $flight])->subject('Ragarding to employee ticket generated.');
    }
}
