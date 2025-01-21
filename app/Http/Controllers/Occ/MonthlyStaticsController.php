<?php

namespace App\Http\Controllers\Occ;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\Airport;
use App\Models\Admin\Flight;

use function Laravel\Prompts\select;

class MonthlyStaticsController extends Controller
{

    public function index()
    {
        $handling = DB::table('airports')
            ->select('id', 'iata_code', 'icao_code')
            ->where('handling_airport', 1)
            ->get();
        $airlines = DB::table('airline')
            ->select('id', 'name', 'icao', 'iata')
            ->get();
        return view('pages.apps.occ.monthly-statics', [
            'handling' => $handling,
            'airlines' => $airlines,
        ]); // Render the Blade page
    }

    public function getMonthlyStaticsData(Request $request)
    {
        $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id');

        $flights = Flight::query()
            ->with([
                'flightNumber:id,flight_number',
                'departureAirport:id,iata_code',
                'arrivalAirport:id,iata_code',
                'aircraft.aircraftType:id,icao',
                'aircraft',
                'flightDelays',
                'airline:id,name',
                'chat_ssr',
                'flight_comm_ckin',
                'hrm_emp',
                'flightSequence:id,paired_id,flight_id',
                'flightSequence.pairedFlight:id,flight_info,pax_y_actual,pax_a_actual,pax_c_actual,pax_inf_actual,std,atd,sta,ata,tdn'
                ]);

                $flights->whereIn('departure_airport_id', $handlingAirportIds);
// Apply filters conditionally
if (!$request->has('airlines_ids') || empty($request->airlines_ids)) {
    return response()->json([
        'error' => true,
        'message' => 'Airline selection is mandatory. Please select an airline.'
    ], 400); // HTTP 400 Bad Request
}

if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
    $airlinesIds = is_array($request->airlines_ids) ? $request->airlines_ids : [$request->airlines_ids];
    $flights->whereIn('airline_id', $airlinesIds);
}

if ($request->has('airport_iata_code') && !empty($request->airport_iata_code)) {
    $flights->whereHas('departureAirport', function ($query) use ($request) {
        $query->whereIn('iata_code', $request->airport_iata_code);
    });
}

if ($request->has('fromDate') && !empty($request->fromDate)) {
    $flights->where('flight_datetime', '>=', $request->fromDate);
}

if ($request->has('toDate') && !empty($request->toDate)) {
    $flights->where('flight_datetime', '<=', $request->toDate);
}
        // Now map over the results
        $flightsData = $flights->get()->map(function ($flight) {
            $convertToMinutes = function ($delay_time) {
                if (preg_match('/^\d{4}$/', $delay_time)) {
                    $hours = (int)substr($delay_time, 0, 2);
                    $minutes = (int)substr($delay_time, 2, 2);
                    return ($hours * 60) + $minutes; // Convert to total minutes
                }
                return 0; // Default to 0 if delay time is invalid
            };
        
            // Calculate the total delay by summing up all delays
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) use ($convertToMinutes) {
                return $convertToMinutes($delay->delay_date);
            });
        
            // Convert total delay minutes to hours (rounded to 2 decimal places)
            $totalDelayHours = $totalDelayMinutes / 60;
        
            // If there is no delay, return an empty string
            if ($totalDelayHours === 0) {
                $totalDelayHours = '';
            } else {
                // Otherwise, round to the nearest 0.25
                $totalDelayHours = round($totalDelayHours * 4) / 4;
            }



                    // Get STA and ATA times
        $sta = $flight->flightSequence?->pairedFlight?->sta
        ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->sta)
        : null;

    $ata = $flight->flightSequence?->pairedFlight?->ata
        ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->ata)
        : null;

    // Calculate late arrival minutes if both STA and ATA exist
    $lateArrivalMinutes = null;
    if ($sta && $ata && $ata->greaterThan($sta)) {
        $lateArrivalMinutes = $ata->diffInMinutes($sta);
    }

    // Format late arrival in "hours.minutes" format
    $lateArrivalHours = $lateArrivalMinutes !== null
        ? sprintf(
            '%d.%02d',
            intdiv($lateArrivalMinutes, 60),
            $lateArrivalMinutes % 60
        )
        : null;

        // Sum all delay times (delay_date) and format as HH:mm
        $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) {
            // Parse each delay_date (e.g., '0012') into minutes
            if (preg_match('/^\d{4}$/', $delay->delay_date)) {
                $hours = (int)substr($delay->delay_date, 0, 2);
                $minutes = (int)substr($delay->delay_date, 2, 2);
                return ($hours * 60) + $minutes; // Convert to total minutes
            }
            return 0; // Skip invalid formats
        });

        // Convert total minutes to HH:mm format
        $totalDelayTime = $totalDelayMinutes > 0
            ? sprintf(
                '%02d:%02d',
                intdiv($totalDelayMinutes, 60), // Hours
                $totalDelayMinutes % 60        // Minutes
            )
            : ''; // Show '' if total delay is 0 minutes
        
            return [
                'flight_datetime'        => $flight->flight_datetime ? \Carbon\Carbon::parse($flight->flight_datetime)->format('Y-m-d') : '',
                'departure_airport_code' => $flight->departureAirport->iata_code ?? '',
                'flight_info'            =>  $flight->flight_info,
                'arrival_airport_code'   => $flight->arrivalAirport->iata_code ?? '',
              
                'std'                    => $flight->std 
                ? \Carbon\Carbon::parse($flight->std)->format('d H:i') 
                : '',
               
                'fo'                     => $flight->flightSequence?->pairedFlight?->flight_info ?? '', // Only include flight_info of pairedFlight
                'statime'                => $flight->flightSequence?->pairedFlight?->sta 
                                         ? (\Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->sta)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime)) 
                                         ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->sta)->format('H:i') 
                                         : \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->sta)->format('d H:i')) 
                                         : '',
                'ACR'                    => $flight->aircraft ? $flight->aircraft->icao_code : '',
                'aircraft_type'          => $flight->aircraft?->aircraftType ? $flight->aircraft->aircraftType->icao : '',

                'atatime'                => $flight->flightSequence?->pairedFlight?->ata 
                                         ? (\Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->ata)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime)) 
                                         ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->ata)->format('H:i') 
                                         : \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->ata)->format('d H:i')) 
                                         : '',
                // 'late_arrival_minutes'   => $lateArrivalHours ?? '', // Late arrival formatted as "hours.minutes"


                'atd'                    => $flight->atd 
                                         ? \Carbon\Carbon::parse($flight->atd)->format('d H:i') 
                                         : '',                   

                'delay_code'             => $flight->flightDelays->pluck('delay_code')->implode('/'),
                'delay_type'             => $flight->flightDelays->pluck('delay_type')->unique()->implode('/'),
                'delay_time_combined'    => $flight->flightDelays->pluck('delay_date')
                                        ->map(function ($delay_time) {
                    // Check if the delay time is in the format of 'HHMM' (4 digits)
                                        if (preg_match('/^\d{4}$/', $delay_time)) {
                        // Format each delay_time as HH:mm (e.g., '0008' => '00:08')
                                        return \Carbon\Carbon::createFromFormat('Hi', $delay_time)->format('H:i');
                                        }
                    // If it's not in the 'HHMM' format, return the raw value (e.g., 'CTOT 1005')
                                        return $delay_time;
                                        })
                                        ->implode('/'),  // Concatenate formatted delay times with '/'

                'total_delay_time'      => $totalDelayTime, // Total delay time in HH:mm
                'total_delay'           => $totalDelayHours ? number_format($totalDelayHours, 2) : '', // Format the total delay in hours
'total_pax_In' => (
    isset($flight->flightSequence?->pairedFlight?->pax_y_actual, $flight->flightSequence?->pairedFlight?->pax_a_actual, $flight->flightSequence?->pairedFlight?->pax_c_actual)
        ? ((int) $flight->flightSequence?->pairedFlight?->pax_y_actual
            + (int) $flight->flightSequence?->pairedFlight?->pax_a_actual
            + (int) $flight->flightSequence?->pairedFlight?->pax_c_actual)
        : ''
),
'pax_inf_fo' => isset($flight->flightSequence?->pairedFlight?->pax_inf_actual)
    ? (int) $flight->flightSequence?->pairedFlight?->pax_inf_actual
    : '',
// 'pax_tra' => '',
// 'inf' => '',
'total_pax_out' => (
    isset($flight->pax_y_actual, $flight->pax_a_actual, $flight->pax_c_actual)
        ? ((int) $flight->pax_y_actual
            + (int) $flight->pax_a_actual
            + (int) $flight->pax_c_actual)
        : ''
),
               'pax_inf_actual'             => isset($flight->pax_inf_actual)
                                            ? (int) $flight->pax_inf_actual
                                            : '',
                'baggage_pcs'               => isset($flight->baggage_pcs)
                                            ? (int) $flight->baggage_pcs
                                            : '',
                'baggage'                   => isset($flight->baggage) 
                                            ? (int) $flight->baggage 
                                            : '',
                'baggage_pcs_in'            => $flight->flightSequence?->pairedFlight?->baggage_pcs ?? '',
                                           
                'baggage_in'                => isset($flight->flightSequence?->pairedFlight?->baggage) 
                                            ? (int) $flight->flightSequence?->pairedFlight?->baggage 
                                            : '',                            
                'cargo_pcs'                 => isset($flight->cargo_pcs) 
                                            ? (int) $flight->cargo_pcs 
                                            : '',
                'cargo'                     => isset($flight->cargo) ? 
                                            (int) $flight->cargo :
                                            '',
                'cargo_pcs_in'              => isset($flight->flightSequence?->pairedFlight?->cargo_pcs) 
                                            ? (int) $flight->flightSequence?->pairedFlight?->cargo_pcs 
                                            : '',
                'cargo_in'                     => isset($flight->flightSequence?->pairedFlight?->cargo) ? 
                                            (int) $flight->flightSequence?->pairedFlight?->cargo :
                                            '',
                'No_Of_Ckin'                => $flight->flight_comm_ckin?->desk_no,
            ];
        });

        return response()->json([
            'data' => $flightsData,
        ]);
    }

    public function getAirlineFHRData(Request $request, $id){


        // Query flights with necessary joins
        $query = DB::table('flights')
            ->join('airports as departure_airports', 'flights.departure_airport_id', '=', 'departure_airports.id')
            ->join('airports as arrival_airports', 'flights.arrival_airport_id', '=', 'arrival_airports.id')
            ->leftJoin('aircraft', 'flights.aircraft_id', '=', 'aircraft.id')
            ->leftJoin('aircraft_registration_prefix as RCReg', 'aircraft.prefix_id', '=', 'RCReg.id')
            ->leftJoin('aircraft_types as ACType', 'flights.aircraft_type_id', '=', 'ACType.id')
            ->leftJoin('flight_numbers', 'flights.flight_number_id', '=', 'flight_numbers.flight_number')
            ->leftJoin('flight_delays', 'flights.id', '=', 'flight_delays.flight_id')
            ->leftJoin('airline', 'flights.airline_id', '=', 'airline.id')
            ->leftJoin('flight_sequences', 'flights.id', '=', 'flight_sequences.flight_id')
            ->leftJoin('flights as sq', 'flight_sequences.paired_id', '=', 'sq.id')
            ->where('flights.airline_id', $id)
            ->where('departure_airports.handling_airport', 1);

        if ($request->has('airport_iata') && !empty($request->airport_iata)) {
            $query->where('departure_airports.iata_code', $request->airport_iata);
        }

        $time_in = $request->fromDate ? date('Y-m-d', strtotime($request->fromDate)) : null;
        $time_out = $request->toDate ? date('Y-m-d', strtotime($request->toDate)) : null;

        // Set default date range to last 15 days if start and end are null
        if (is_null($time_in) && is_null($time_out)) {
            $time_in = \Carbon\Carbon::now()->subDays(2)->format('Y-m-d');
            $time_out = Carbon::now()->format('Y-m-d');
        }

        $query->whereBetween('flights.flight_datetime', [$time_in, $time_out]);



        $query->select(
            'flights.*',
            'departure_airports.iata_code as departure_airport_code',
            'arrival_airports.iata_code as arrival_airport_code',
            'aircraft.name as aircraft_name',
            'RCReg.prefix as registration_prefix',
            'ACType.icao as aircraft_type',
            'flight_numbers.flight_number as flight_number',
            'flight_delays.delay_type',
            'flight_delays.delay_code',
            'flight_delays.delay_date as delay_time',
            'airline.name as airline_name',
            'flight_sequences.paired_id',
            'flight_sequences.flight_id',
            'aircraft.icao_code as ACR',
            'sq.flight_info as fo',
            'sq.std as stdtime',
            'sq.atd as atdtime',
            'sq.sta as statime',
            'sq.ata as atatime'
        );

        $query->orderBy('flights.flight_datetime', 'DESC');


        // Map the data to modify `flight_datetime` format
        $data = $query->get()->map(function ($item) {
            $item->flight_datetime = date('Y-m-d', strtotime($item->flight_datetime));
            $item->fhr = null; // Add FHR link
            return $item;
        });

        return response()->json([
            'data' => $data,
        ]);
    }


}
