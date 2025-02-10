<?php

namespace App\Http\Controllers\Occ;

use App\Models\Admin\Flight;
use Illuminate\Http\Request;
use App\Models\Admin\Airport;
use InvalidArgumentException;
use Illuminate\Support\Carbon;
use App\Exports\DailyFhrExport;

use App\Exports\WeeklyFhrExport;
use App\Exports\MonthlyFhrExport;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use function Laravel\Prompts\select;
use Maatwebsite\Excel\Facades\Excel;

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
        
        if (!$request->has('airlines_ids') || empty($request->airlines_ids)) {
            return response()->json([
                'error' => true,
                'message' => 'Airline selection is mandatory. Please select an airline.'
            ], 400); 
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
                return 0;
            };

            
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) use ($convertToMinutes) {
                return $convertToMinutes($delay->delay_date);
            });

           
            $totalDelayHours = $totalDelayMinutes / 60;

            
            if ($totalDelayHours === 0) {
                $totalDelayHours = '';
            } else {
                
                $totalDelayHours = round($totalDelayHours * 4) / 4;
            }



            
            $sta = $flight->flightSequence?->pairedFlight?->sta
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->sta)
                : null;

            $ata = $flight->flightSequence?->pairedFlight?->ata
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->ata)
                : null;

            $lateArrivalMinutes = null;
            if ($sta && $ata && $ata->greaterThan($sta)) {
                $lateArrivalMinutes = $ata->diffInMinutes($sta);
            }

           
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
                    return ($hours * 60) + $minutes; 
                }
                return 0; 
            });

            // Convert total minutes to HH:mm format
            $totalDelayTime = $totalDelayMinutes > 0
                ? sprintf(
                    '%02d:%02d',
                    intdiv($totalDelayMinutes, 60), // Hours
                    $totalDelayMinutes % 60        
                )
                : ''; 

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

    public function getAirlineFHRData(Request $request, $id)
    {
        $filters = [
            'fromDate' => $request->fromDate,
            'toDate' => $request->toDate,
            'year' => $request->year,
            'month' => $request->month,
            'yearly' => $request->yearly,
            'monthly' => $request->monthly,
            'quarterly' => $request->quarterly,
            'weekly' => $request->weekly,
            'daily' => $request->daily,
        ];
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
            ])  ->whereIn('departure_airport_id', $handlingAirportIds)
                ->where('airline_id', $id);

        

        if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
            $airlinesIds = is_array($request->airlines_ids) ? $request->airlines_ids : [$request->airlines_ids];
            $flights->whereIn('airline_id', $airlinesIds);
        }

        if ($request->has('airport_iata') && !empty($request->airport_iata)) {
            $flights->whereHas('departureAirport', function ($query) use ($request) {
                $query->whereIn('iata_code', $request->airport_iata);
            });
        }

        if ($request->has('fromDate') && !empty($request->fromDate)) {
            $flights->where('flight_datetime', '>=', $request->fromDate);
        }
        
        if (empty(array_filter($filters))) {
            // If no filter is applied, show only yesterday's data
            $yesterday = date('Y-m-d 00:00:00', strtotime('-1 day'));
            $today = date('Y-m-d 23:59:59', strtotime('-1 day'));
        
            $flights->whereBetween('flight_datetime', [$yesterday, $today]);
        }

        if ($request->has('toDate') && !empty($request->toDate)) {
            $toDate = Carbon::parse($request->toDate)->endOfDay();
            $flights->where('flight_datetime', '<=', $toDate);
        }
        if ($request->has('year') && !empty($request->year)) {
            $flights->whereIn(DB::raw('YEAR(flight_datetime)'), $request->year);
        }

        if ($request->has('month') && !empty($request->month)) {
            $flights->whereIn(DB::raw('MONTH(flight_datetime)'), $request->month);
        }

        if ($request->has('monthly') && !empty($request->monthly)) {
            $flights->whereMonth('flight_datetime', $request->monthly);
        }

        if ($request->has('yearly') && !empty($request->yearly)) {
            $flights->whereYear('flight_datetime', $request->yearly);
        }

        if ($request->has('quarterly') && !empty($request->quarterly)) {
            $quarters = [
                1 => [1, 2, 3],
                2 => [4, 5, 6],
                3 => [7, 8, 9],
                4 => [10, 11, 12],
            ];
            $flights->whereIn(DB::raw('MONTH(flight_datetime)'), $quarters[$request->quarterly]);
        }

        if ($request->has('weekly') && !empty($request->weekly)) {
            $weeks = [
                1 => [1, 7],
                2 => [8, 14],
                3 => [15, 21],
                4 => [22, 28],
                5 => [29, 31]
            ];
            $weekRange = $weeks[$request->weekly];

            $flights->whereBetween(DB::raw('DAY(flight_datetime)'), $weekRange);
        }

        if ($request->has('daily') && !empty($request->daily)) {
            $flights->whereRaw('DAYOFWEEK(flight_datetime) = ?', [$request->daily]);

            // $flights->whereRaw('DAY(flight_datetime) = ?', [$request->daily]);
        }


        // Now map over the results
        $flightsData = $flights->get()->map(function ($flight) {
            $convertToMinutes = function ($delay_time) {
                if (preg_match('/^\d{4}$/', $delay_time)) {
                    $hours = (int)substr($delay_time, 0, 2);
                    $minutes = (int)substr($delay_time, 2, 2);
                    return ($hours * 60) + $minutes; // Convert to total minutes
                }
                return 0;
            };

            
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) use ($convertToMinutes) {
                return $convertToMinutes($delay->delay_date);
            });

           
            $totalDelayHours = $totalDelayMinutes / 60;

            
            if ($totalDelayHours === 0) {
                $totalDelayHours = '';
            } else {
                
                $totalDelayHours = round($totalDelayHours * 4) / 4;
            }



            
            $sta = $flight->flightSequence?->pairedFlight?->sta
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->sta)
                : null;

            $ata = $flight->flightSequence?->pairedFlight?->ata
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->ata)
                : null;

            $lateArrivalMinutes = null;
            if ($sta && $ata && $ata->greaterThan($sta)) {
                $lateArrivalMinutes = $ata->diffInMinutes($sta);
            }

           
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
                    return ($hours * 60) + $minutes; 
                }
                return 0; 
            });

            // Convert total minutes to HH:mm format
            $totalDelayTime = $totalDelayMinutes > 0
                ? sprintf(
                    '%02d:%02d',
                    intdiv($totalDelayMinutes, 60), // Hours
                    $totalDelayMinutes % 60        
                )
                : ''; 

            return [
                'id'                     => $flight->id,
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
                'fhr'                       => null
            ];
        });

        return response()->json([
            'data' => $flightsData,
        ]);
    }

    public function getAirlineFHRDataExport(Request $request, $id)
    {
// dd($id);
// dd($request->all());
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
            ])  ->whereIn('departure_airport_id', $handlingAirportIds)
                ->where('airline_id', $id);

        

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
            $toDate = Carbon::parse($request->toDate)->endOfDay();
            $flights->where('flight_datetime', '<=', $toDate);
        }
        if ($request->has('year') && !empty($request->year)) {
            $flights->whereYear('flight_datetime', $request->year);
        }

        if ($request->has('month') && !empty($request->month)) {
            $flights->whereMonth('flight_datetime', $request->month);
        }

        // Now map over the results
        $data = $flights->get()->map(function ($flight) {
            $convertToMinutes = function ($delay_time) {
                if (preg_match('/^\d{4}$/', $delay_time)) {
                    $hours = (int)substr($delay_time, 0, 2);
                    $minutes = (int)substr($delay_time, 2, 2);
                    return ($hours * 60) + $minutes; // Convert to total minutes
                }
                return 0;
            };

            
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) use ($convertToMinutes) {
                return $convertToMinutes($delay->delay_date);
            });

           
            $totalDelayHours = $totalDelayMinutes / 60;

            
            if ($totalDelayHours === 0) {
                $totalDelayHours = '';
            } else {
                
                $totalDelayHours = round($totalDelayHours * 4) / 4;
            }



            
            $sta = $flight->flightSequence?->pairedFlight?->sta
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->sta)
                : null;

            $ata = $flight->flightSequence?->pairedFlight?->ata
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->ata)
                : null;

            $lateArrivalMinutes = null;
            if ($sta && $ata && $ata->greaterThan($sta)) {
                $lateArrivalMinutes = $ata->diffInMinutes($sta);
            }

           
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
                    return ($hours * 60) + $minutes; 
                }
                return 0; 
            });

            // Convert total minutes to HH:mm format
            $totalDelayTime = $totalDelayMinutes > 0
                ? sprintf(
                    '%02d:%02d',
                    intdiv($totalDelayMinutes, 60), // Hours
                    $totalDelayMinutes % 60        
                )
                : ''; 

            return [
                'id'                     => $flight->id,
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
                'fhr'                       => 'FHR'
            ];
        });
        
if ($data->isEmpty()) {
    return redirect()->back()->with('alert', 'No data available for export.');
}
    return Excel::download(new MonthlyFhrExport($data), 'Fhr_Month_V2_data.xlsx');
    }

    public function getAirlineFHRDataWeeklyExport(Request $request, $id)
    {
        // dd($request->all());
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
            ])  ->whereIn('departure_airport_id', $handlingAirportIds)
                ->where('airline_id', $id);

        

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
            $toDate = Carbon::parse($request->toDate)->endOfDay();
            $flights->where('flight_datetime', '<=', $toDate);
        }
        if ($request->has('year') && !empty($request->year)) {
            $flights->whereYear('flight_datetime', $request->year);
        }

        if ($request->has('month') && !empty($request->month)) {
            $flights->whereMonth('flight_datetime', $request->month);
        }


        // Now map over the results
        $data = $flights->get()->map(function ($flight) {
            $convertToMinutes = function ($delay_time) {
                if (preg_match('/^\d{4}$/', $delay_time)) {
                    $hours = (int)substr($delay_time, 0, 2);
                    $minutes = (int)substr($delay_time, 2, 2);
                    return ($hours * 60) + $minutes; // Convert to total minutes
                }
                return 0;
            };

            
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) use ($convertToMinutes) {
                return $convertToMinutes($delay->delay_date);
            });

           
            $totalDelayHours = $totalDelayMinutes / 60;

            
            if ($totalDelayHours === 0) {
                $totalDelayHours = '';
            } else {
                
                $totalDelayHours = round($totalDelayHours * 4) / 4;
            }



            
            $sta = $flight->flightSequence?->pairedFlight?->sta
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->sta)
                : null;

            $ata = $flight->flightSequence?->pairedFlight?->ata
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->ata)
                : null;

            $lateArrivalMinutes = null;
            if ($sta && $ata && $ata->greaterThan($sta)) {
                $lateArrivalMinutes = $ata->diffInMinutes($sta);
            }

           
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
                    return ($hours * 60) + $minutes; 
                }
                return 0; 
            });

            // Convert total minutes to HH:mm format
            $totalDelayTime = $totalDelayMinutes > 0
                ? sprintf(
                    '%02d:%02d',
                    intdiv($totalDelayMinutes, 60), // Hours
                    $totalDelayMinutes % 60        
                )
                : ''; 

            return [
                'id'                     => $flight->id,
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

    // $threeMonthsAgo = Carbon::now()->subMonths(3);
    // $data = $data->filter(function ($item) use ($threeMonthsAgo) {
    //     return Carbon::parse($item['flight_datetime'])->gte($threeMonthsAgo); // gte = greater than or equal to
    // });
if ($data->isEmpty()) {
    return redirect()->back()->with('alert', 'No data available for export.');
}
    return Excel::download(new WeeklyFhrExport($data), 'Fhr_Weekly_V2_data.xlsx');
    }

    public function getAirlineFHRDataDailyExport(Request $request, $id)
    {
        try {
        // dd($request->all());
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
            ])  ->whereIn('departure_airport_id', $handlingAirportIds)
                ->where('airline_id', $id);

        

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
            $toDate = Carbon::parse($request->toDate)->endOfDay();
            $flights->where('flight_datetime', '<=', $toDate);
        }
        if ($request->has('year') && !empty($request->year)) {
            $flights->whereYear('flight_datetime', $request->year);
        }

        if ($request->has('month') && !empty($request->month)) {
            $flights->whereMonth('flight_datetime', $request->month);
        }


        // Now map over the results
        $data = $flights->get()->map(function ($flight) {
            $convertToMinutes = function ($delay_time) {
                if (preg_match('/^\d{4}$/', $delay_time)) {
                    $hours = (int)substr($delay_time, 0, 2);
                    $minutes = (int)substr($delay_time, 2, 2);
                    return ($hours * 60) + $minutes; // Convert to total minutes
                }
                return 0;
            };

            
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) use ($convertToMinutes) {
                return $convertToMinutes($delay->delay_date);
            });

           
            $totalDelayHours = $totalDelayMinutes / 60;

            
            if ($totalDelayHours === 0) {
                $totalDelayHours = '';
            } else {
                
                $totalDelayHours = round($totalDelayHours * 4) / 4;
            }



            
            $sta = $flight->flightSequence?->pairedFlight?->sta
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->sta)
                : null;

            $ata = $flight->flightSequence?->pairedFlight?->ata
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->ata)
                : null;

            $lateArrivalMinutes = null;
            if ($sta && $ata && $ata->greaterThan($sta)) {
                $lateArrivalMinutes = $ata->diffInMinutes($sta);
            }

           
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
                    return ($hours * 60) + $minutes; 
                }
                return 0; 
            });

            // Convert total minutes to HH:mm format
            $totalDelayTime = $totalDelayMinutes > 0
                ? sprintf(
                    '%02d:%02d',
                    intdiv($totalDelayMinutes, 60), // Hours
                    $totalDelayMinutes % 60        
                )
                : ''; 

            return [
                'id'                     => $flight->id,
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
        })->sortBy('flight_datetime');

    // $threeMonthsAgo = Carbon::now()->subMonths(3);
    // $data = $data->filter(function ($item) use ($threeMonthsAgo) {
    //     return Carbon::parse($item['flight_datetime'])->gte($threeMonthsAgo); // gte = greater than or equal to
    // });
if ($data->isEmpty()) {
    return redirect()->back()->with('alert', 'No data available for export.');
}
    return Excel::download(new DailyFhrExport($data), 'Fhr_Daily_V2_data.xlsx');

} catch (InvalidArgumentException $e) {
    return redirect()->back()->with('alert', 'The date range cannot exceed 31 days.');
}
    }
}
