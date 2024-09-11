<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FlightWatchModalResource;
use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Airline;
use App\Models\Admin\Flight;
use App\Models\Admin\IMAPMsgs;
use App\Models\Admin\Messages;
use App\Models\Catering;
use App\Models\FlightSectorLdm;
use App\Models\HRM\Employee;
use App\Models\ZoneSeating;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Admin\FlightDelays;
use App\Models\TRC;
use App\Models\Admin\Airport;
use App\Models\Admin\FlightSequences;
use App\Models\Admin\FlightDayPairing;
use App\Models\Admin\FlightNumber;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use DateTime;

class StaffWatchController extends Controller
{
    public function getTimelineData(Request $request) {

        //return file_get_contents(asset('staff_watch.json'));

        $h_airports             = Airport::where('handling_airport',1)->pluck('id')->toArray();
        $startDate              = Carbon::parse($request->get('start_date'));
        $endDate                = Carbon::parse($request->get('end_date'));
        $airline_id             = $request->get('airline');
        $airport_id             = $request->get('airport');
        $currentDate            = Carbon::now();
        $jsonData               = [];
        $flights                = [];
        $response               = [];

        $start_datetime         = [(string)$startDate->year, $startDate->month - 1, (string)$startDate->day, (string)$startDate->hour, $startDate->minute, 0];
        $end_datetime           = [(string)$endDate->year, $endDate->month - 1, (string)$endDate->day, (string)$endDate->hour, $endDate->minute, 0];

        $flightSchedules        = FlightSequences::with(
                                    'departureAirport', 'arrivalAirport','airline', 'aircraft',
                                    'aircraft.aircraftType:id,icao'
                                )
                                ->where(function ($query) use ($startDate, $endDate) {
                                    $query->where('scheduled_arrival_time', '>=', $startDate)
                                        ->where('scheduled_departure_time', '<=', $endDate);
                                });
        if ($airport_id) {
            $flightSchedules    = $flightSchedules->where(function ($query) use ($airport_id) {
                $query->whereIn('departure_airport_id', $airport_id)
                    ->orWhereIn('arrival_airport_id', $airport_id);
            });
        }

        $flightSchedules        = $flightSchedules
                                ->orderBy('airline_id', 'ASC')
                                ->orderBy('row', 'ASC')
                                ->orderBy('column', 'ASC')
                                ->get();

        foreach ($flightSchedules as $schedule) {
            $flights[] = $schedule->flight->toArray();
        }

//        $employees = employee::where('is_active', 1)->get();
//        foreach ($employees as $employee) {
//
//            $flightDatetime = Carbon::parse($schedule->flight->flight_datetime);
//            $departureTime  = Carbon::parse($schedule->scheduled_departure_time);
//            $arrivalTime    = Carbon::parse($schedule->scheduled_arrival_time);
//            $employee_name  = $employee->first_name.' '.$employee->last_name;
//
//            /*$jsonData[] = [
//                'start_date'    => $start_datetime,
//                'end_date'      => $end_datetime,
//                "group"         => "<a data-uname='{$employee_name}' data-id='{$employee->id}' class='color-green' target='_blank' href='#'>{$employee_name}</a>",
//                'className'     => "unassigned",
//                'content'       => "<div class='row fw-flight-item'>
//                                        <div class='col-12 flightStandard'>
//                                            <span class='staff_watch_box_center_100'>Unassigned Staff</span>
//                                        </div>
//                                    </div>"
//            ];*/
//
//            /*$jsonData[] = [
//                'start_date'    => $start_datetime,
//                'end_date'      => $end_datetime,
//                "group"         => "<a data-uname='{$employee_name}' data-id='{$employee->id}' class='color-green' target='_blank' href='#'>{$employee_name}</a>",
//                'className'     => "leave",
//                'content'       => "<div class='row fw-flight-item' data-location='MUC' data-u data-staff='{$employee_name}' data-leave='NOT AVAILABLE' data-from='2024-09-05 00:00:00' data-to='2024-09-05 23:59:00' data-rmks='-' data-airline=''>
//                                        <div class='col-12 flightStandard'>
//                                            <span class='staff_watch_box_center_100'>NOT AVAILABLE</span>
//                                        </div>
//                                    </div>"
//            ];*/
//
//            /*$jsonData[] = [
//                'start_date'    => $start_datetime,
//                'end_date'      => $end_datetime,
//                "group"         => "<a data-uname='{$employee_name}' data-id='{$employee->id}' class='color-green' target='_blank' href='#'>{$employee_name}</a>",
//                'className'     => "day_off",
//                'content'       => "<div class='row fw-flight-item' data-location='MUC' data-u data-staff='{$employee_name}' data-leave='DAY OFF' data-from='2024-09-05 00:00:00' data-to='2024-09-05 23:59:00' data-rmks='-' data-airline=''>
//                                        <div class='col-12 flightStandard'>
//                                            <span class='staff_watch_box_center_100'>DAY OFF</span>
//                                        </div>
//                                    </div>"
//            ];*/
//
//            /*$jsonData[] = [
//                'start_date'    => $start_datetime,
//                'end_date'      => $end_datetime,
//                "group"         => "<a data-id='{$employee->id}' class='color-green' target='_blank' href='#'>{$employee_name}</a>",
//                'className'     => "GATE",
//                'content'       => "<div class='row fw-flight-item' data-id='{$employee->id}' data-service_type='departure_service' data-airline_service_id='1110' data-sla='GATE' data-flight_id='817020'>
//                                        <div class='col-12 flightStandard dep'>
//                                            <span class='staff_watch_box_left'>GATE</span>
//                                            <span class='staff_watch_box_center_empty'></span>
//                                            <span class='staff_watch_box_right'>BA 919</span>
//                                        </div>
//                                    </div>"
//            ];*/
//
//        }


        $airportId                  = 343;
        $airline_ids                = [37,38,39,40,41,42,43,44,45,46,47,48,49,50,51];
        $departureFlights           = DB::table('flights')
                                    ->where(function ($query) use ($airportId) {
                                        $query->where('departure_airport_id', $airportId)
                                            ->orWhere('arrival_airport_id', $airportId);
                                    })
                                    ->whereIn('airline_id', $airline_ids)
                                    ->whereBetween(DB::raw('DATE(flight_datetime)'), [$startDate, $endDate])
                                    ->get();
        $departureAirlineSlaData    = DB::table('airline_sla')
                                    ->leftJoin('airline_sla_services', 'airline_sla.service_id', '=', 'airline_sla_services.id')
                                    ->whereIn('airline_sla.airline_id', $airline_ids)
                                    ->where('airline_sla.airport_id', $airportId)
                                    ->where(function ($query) {
                                        $query->where('airline_sla_services.departure_service', 1)
                                            ->orWhere('airline_sla_services.arrival_service', 1)
                                            ->orWhere('airline_sla_services.turnaround_service', 1);
                                    })
                                    ->select('airline_sla.*', 'airline_sla_services.*', 'airline_sla_services.name as service_name', 'airline_sla_services.abbr as service_abbr')
                                    ->get();
        $departureCombinedData      = $departureFlights->map(function ($flight) use ($departureAirlineSlaData) {
                                        $services = $departureAirlineSlaData->where('airline_id', $flight->airline_id);
                                        $flight->services = $services->values();
                                        return $flight;
                                    });

        foreach ($departureCombinedData as $datum) {

            $flightDatetime = Carbon::parse($datum->flight_datetime);
            $departureTime  = Carbon::parse($datum->scheduled_departure_time);
            $arrivalTime    = Carbon::parse($datum->scheduled_arrival_time);
            $employee_name  = 'Demo Staff'.rand(1,1000);
            $employee_id    = rand(1,1000);
            $services       = $datum->services;

            $start_datetime = [(string)$departureTime->year, $departureTime->month - 1, (string)$departureTime->day, (string)$departureTime->hour, $departureTime->minute, 0];
            $end_datetime   = [(string)$arrivalTime->year, $arrivalTime->month - 1, (string)$arrivalTime->day, (string)$arrivalTime->hour, $arrivalTime->minute, 0];

            if($services->count() > 0){
                $service = $services->first();
                $jsonData[] = [
                    'start_date'    => $start_datetime,
                    'end_date'      => $end_datetime,
                    "group"         => "<a data-id='{$employee_id}' class='color-green' target='_blank' href='#'>{$employee_name}</a>",
                    'className'     => $service->abbr,
                    'content'       => "<div class='row fw-flight-item' data-id='{$employee_id}' data-service_type='departure_service' data-airline_service_id='1110' data-sla='GATE' data-flight_id='817020'>
                                        <div class='col-12 flightStandard dep'>
                                            <span class='staff_watch_box_left'>{$service->abbr}</span>
                                            <span class='staff_watch_box_center_empty'></span>
                                            <span class='staff_watch_box_right'>{$datum->flight_info}</span>
                                        </div>
                                    </div>"
                ];
            }else{
                $jsonData[] = [
                    'start_date' => $start_datetime,
                    'end_date' => $end_datetime,
                    "group" => "<a data-uname='{$employee_name}' data-id='{$employee_id}' class='color-green' target='_blank' href='#'>{$employee_name}</a>",
                    'className' => "unassigned",
                    'content' => "<div class='row fw-flight-item'>
                                        <div class='col-12 flightStandard'>
                                            <span class='staff_watch_box_center_100'>Unassigned Staff</span>
                                        </div>
                                    </div>"
                ];
            }

        }

        $response['start_visible_period']       = $startDate;
        $response['end_visible_period']         = $endDate;
        $response['jsonData']                   = $jsonData;
        $response['flights']                    = $flights;
        $response['success']                    = true;

        return response()->json($response);
    }
}
