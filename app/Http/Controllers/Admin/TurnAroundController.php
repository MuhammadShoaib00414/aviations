<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airline;
use App\Models\Admin\FlightSchedule;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TurnAroundController extends Controller
{
    function index(Request $request)
    {
        // Save User Page Visit Activity

        $module = Module::where('name', 'Turnaround Watch')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        addCssFile('assets/plugins/global/plugins.bundle.css');
        addCssFile('assets/js/custom/timeline/timeline.css');
        addCssFile('assets/js/custom/timeline/timeline-theme.css');
        addCssFile('assets/css/custom.mini.css');

        addJavascriptFile('assets/plugins/global/plugins.bundle.js');
        addJavascriptFile('https://www.gstatic.com/charts/loader.js');
        addJavascriptFile('assets/js/custom/timeline/timeline_variable_turnover.js');
        addJavascriptFile('assets/js/custom/timeline/turnaround_timeline.js');
        addJavascriptFile('assets/js/custom/timeline/timeline_002.js');
        //

        $dates = [];
        $threeDaysAgo = strtotime('-3 days');
        for ($i = 0; $i < 7; $i++) {
            $dates[] = date('d M y', strtotime("+$i days", $threeDaysAgo));
        }

        return view('partials.widgets.custom.turnaround_watch', compact('dates'));
    }

    public function getTurnAroundData(Request $request)
    {

        $startDate          = Carbon::parse($request->get('start_date'));
        $endDate            = Carbon::parse($request->get('end_date'));
        $airline_id         = $request->get('airline');
        $airport_id         = $request->get('airport');
        $data               = [];

        $flightSchedules    = FlightSchedule::with('flight', 'departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
            ->whereNotNull('arrival_airport_id')
            ->whereBetween('flight_datetime', [$startDate, $endDate])
            ->where(function ($query) use ($airport_id) {
                ($airport_id) ? $query->whereIn('departure_airport_id', $airport_id)
                    ->orWhereIn('arrival_airport_id', $airport_id) : '';
            })
            ->get();

        foreach ($flightSchedules as $indexx => $schedule) {
            if (empty($schedule?->departureAirport?->iata_code))
                continue;

            $flightDatetime = Carbon::parse($schedule->flight_datetime);
            $departurTime   = Carbon::parse($schedule->scheduled_departure_time);
            $arrivalTime    = Carbon::parse($schedule->scheduled_arrival_time);

            $start_datetime = [
                (string) $flightDatetime->year,
                $flightDatetime->month - 1,
                (string) $flightDatetime->day,
                (string) $departurTime->hour,
                $departurTime->minute,
                $departurTime->second,
            ];
            $end_datetime = [
                (string) $flightDatetime->year,
                $flightDatetime->month - 1,
                (string) $flightDatetime->day,
                (string) $arrivalTime->hour,
                $arrivalTime->minute,
                $arrivalTime->second,
            ];

            $departureAirport       = $schedule->departureAirport->iata_code;
            $arrivalAirport         = $schedule->arrivalAirport->iata_code ?? '';
            $flight_info            = $schedule->flight?->flight_info;
            $aircraft_regisration   = $schedule->aircraft?->name;
            $aircraft_type_icao     = $schedule->aircraft?->aircraftType?->icao ?  '(' . $schedule->aircraft?->aircraftType?->icao . ')' : '';

            if ($schedule->departureAirport->handling_airport == 1)
                $departure_class = 'handling_station';
            else
                $departure_class = '';

            if ($schedule->arrivalAirport->handling_airport == 1)
                $arrival_class = 'handling_station';
            else
                $arrival_class = '';


            // get first 2 character of string
            $temp_airline = substr($flight_info, 0, 2);

            /// change EZ code to U2, Because flight_info EZY2197 / U22197 belong to EasyJet
            /// although EZ is the code of Evergreen International Airlines and Sun Air of Scandinavia
            if ($temp_airline == 'EZ' || $temp_airline == 'EJ')
                $temp_airline = 'U2';

            if ($airline_id > 0)
                $airline = Airline::where('iata', $temp_airline)->whereIn('id', $airline_id)->where('active', 'Y')->first();
            else
                $airline = Airline::where('iata', $temp_airline)->where('active', 'Y')->first();

            if (empty($airline))
                continue;

            $airline_picture = $airline_name = '';
            if ($airline) {
                $airline_picture = $airline->picture ?? '';
                $airline_name = $airline->name ?? '';
            }
            $ai_array = json_decode($schedule->additional_info, true);
            $delayDurationExists = array_reduce($ai_array, function ($carry, $item) {
                $keys = array_keys($item);
                return $carry || array_key_exists('delay_duration', $item) || array_key_exists('delay_description_89', $item) || array_filter($keys, function ($key) {
                    return strpos($key, 'delay_description') !== false;
                });
            }, false);

            if ($delayDurationExists)
                $className = 'delayed';
            else
                $className = 'created_by_email';


            //            'className' => 'on_time',
            //            'className' => 'delayed-on_time',
            //            'className' => 'delayed',
            //            'className' => 'cancelled',
            //            'className' => 'diverted',
            //            'className' => 'scheduled',
            //            'className' => 'scheduled-on_time',
            //            'className' => 'scheduled-delayed',
            //            'className' => 'scheduled-cancelled',
            //            'className' => 'scheduled-diverted',
            //            'className' => 'scheduled-diverted',
            //            'className' => 'handling_station', // yellow color


            //            <img class='fleetwatch-airline-logo' src='" . asset('storage/airline_img/' . $airline_picture) . "' alt='" . $airline_name . "'/>

            $data[] = [
                'start_date' => $start_datetime,
                'end_date' => $end_datetime,
                'group' => "<a data-airline='" . $airline_name . "' data-num='" . $aircraft_regisration . "'  target='_blank' href='#'>
                              <img class='fleetwatch-airline-logo' src='" . asset('storage/airline_img/' . $airline_picture) . "' alt='" . $airline_name . "'/>
                            </a>",
                'className' => $className,
                'content' => "<div id='flight-{$schedule->flight_id}' class='row fw-flight-item' onclick='openModal($schedule->flight_id)'>
                        <div class='col-sm-12 flightStandard'>
                            <span class='flight_number_box_left " . $departure_class . "'>$departureAirport</span>
                            <span class='flight_number_box_center'>$flight_info<br/>
                                <span class='flight_number_box_center_row_2'>{$aircraft_regisration}{$aircraft_type_icao}</span>
                            </span>
                            <span class='flight_number_box_right " . $arrival_class . "'>$arrivalAirport</span>
                        </div>
                     </div>"
            ];
        }

        $jsonData['jsonData']       = $data;
        $jsonData['flightsOPS']     = [
            "DEPARTURE" => "",
            "ARRIVAL"   => "",
            "ALL"       => ""
        ];
        $jsonData['flightTables']   = [
            "DEPARTURE" => "",
            "ARRIVAL"   => "",
            "ALL"       => ""
        ];
        $jsonData['success']        = true;

        return response()->json($jsonData);
    }
}
