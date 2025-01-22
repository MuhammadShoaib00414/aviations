<?php

namespace App\Http\Controllers\Occ;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Flight;
use App\Models\Admin\FlightNumber;
use App\Models\Admin\FlightSequences;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OpsReportController extends Controller
{
    public function index()
    {
        $airlines = Airline::select('id', 'name', 'icao', 'iata')->get();
        $flightno = FlightNumber::select('id', 'flight_info')->get();
        $handling = airport::select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->get();

        $itineraries = Flight::whereNotNull('itinerary')->distinct()->pluck('itinerary');

        return view('pages.apps.occ.ops-report', [
            'itineraries' => $itineraries,
            'handling' => $handling,
            'flightno' => $flightno,
            'airlines' => $airlines,
        ]); // Render the Blade page
    }
    public function OpsReportData(Request $request)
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
                'flightSequence:id,paired_id,flight_id',
                'flightSequence.pairedFlight:id,flight_info,std,atd,sta,ata,tdn'
            ]);

        if ($request->has('type') && !empty($request->type)) {
            $depart = $request->type;
            if ($depart !== 'all') {
                $flights->whereIn($depart, $handlingAirportIds);
            }
        }
        // if ($request->has('type') && !empty($request->type)) {
        //     $depart = $request->type;
        //     if ($depart == 'all') {
        //         $flights  = Flight::select()
        //             ->with([
        //                 'flightNumber:id,flight_number', // Add required fields for optimization
        //                 'departureAirport:id,iata_code',
        //                 'arrivalAirport:id,iata_code',
        //                 'aircraft.aircraftType:id,icao',
        //                 'aircraft',
        //                 'flightDelays',
        //                 'airline:id,name',
        //                 'flightSequence:id,paired_id,flight_id',
        //                 'flightSequence.pairedFlight:id,flight_info,std,atd,sta,ata,tdn'
        //             ]);
        //     } else {
        //         $flights  = Flight::whereIn($depart, $handlingAirportIds)
        //             ->with([
        //                 'flightNumber:id,flight_number', // Add required fields for optimization
        //                 'departureAirport:id,iata_code',
        //                 'arrivalAirport:id,iata_code',
        //                 'aircraft.aircraftType:id,icao',
        //                 'aircraft',
        //                 'flightDelays',
        //                 'airline:id,name',
        //                 'flightSequence:id,paired_id,flight_id',
        //                 'flightSequence.pairedFlight:id,flight_info,std,atd,sta,ata,tdn'
        //             ]);
        //     }
        // }

        if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
            $flights->whereIn('airline_id', $request->airlines_ids);
        }
        if ($request->has('airport_iata_code') && !empty($request->airport_iata_code)) {
            $flights->whereHas('departureAirport', function ($query) use ($request) {
                $query->whereIn('iata_code', $request->airport_iata_code);
            });
        }
        if ($request->has('flight_number') && !empty($request->flight_number)) {
            $flights->whereIn('flight_info', $request->flight_number);
        }

        if ($request->has('itern') && !empty($request->itern)) {
            $flights->whereIn('itinerary', $request->itern);
        }

        if ($request->has('fromDate') && !empty($request->fromDate)) {
            $flights->where('flight_datetime', '>=', $request->fromDate);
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


        //  map results
        $flightsData = $flights->get()->map(function ($flight) {
            return [
                'id'    => $flight->id,
                'date'  => $flight->flight_datetime ? \Carbon\Carbon::parse($flight->flight_datetime)->format('Y-m-d') : 'N/A',
                'flight_number' => $flight->flightNumber ? $flight->flightNumber->flight_number : 'Unknown',
                'flight_info'   => $flight->flight_info,
                'from'  => $flight->departureAirport->iata_code ?? '',
                'to'    => $flight->arrivalAirport->iata_code ?? '',
                'notes' => "",   // Replace with actual logic
                'capt'  => "",   // Replace with actual logic 
                'A/C' => $flight->aircraft ? $flight->aircraft->icao_code : '',
                'std' => $flight->std ? \Carbon\Carbon::parse($flight->std)->format('H:i') : '',
                // 'ptd' => $flight->std ? \Carbon\Carbon::parse($flight->std)->format('H:i') : '',
                'ptd' => $flight->ptd ? \Carbon\Carbon::parse($flight->ptd)->format('H:i') : '',
                'atd' => $flight->atd ? \Carbon\Carbon::parse($flight->atd)->format('H:i') : '',
                'abn' => $flight->abn ? \Carbon\Carbon::parse($flight->abn)->format('H:i') : '',
                'pkd' => (
                    (int) $flight->pax_y_actual 
                + (int) $flight->pax_inf_actual
                + (int) $flight->pax_a_actual
                + (int) $flight->pax_c_actual
                + (int) $flight->pax_w_actual
            
                )
                ?: '',
                // 'dlcode' => $flight->flightDelays
                //     ? $flight->flightDelays->delay_type . '-' . $flight->flightDelays->delay_code : 'N/A',
                // 'delay_time' => $flight->flightDelays?->delay_date
                //     ? substr($flight->flightDelays->delay_date, 0, 2) . ':' . substr($flight->flightDelays->delay_date, 2, 2) : 'N/A',
                'dlcode'     => $flight->flightDelays->isNotEmpty()
                    ? $flight->flightDelays->first()->delay_type . '-' . $flight->flightDelays->first()->delay_code
                    : '',
                
                'delay_time' => $flight->flightDelays->isNotEmpty() && $flight->flightDelays->first()->delay_date
                    ? substr($flight->flightDelays->first()->delay_date, 0, 2) . ':' . substr($flight->flightDelays->first()->delay_date, 2, 2)
                    : '',

                'pax_bkd' => (
                    (int) $flight->pax_y_booked 
                + (int) $flight->pax_inf_booked
                + (int) $flight->pax_a_booked
                + (int) $flight->pax_c_booked
                + (int) $flight->pax_w_booked
            
                )
                ?: '',
                'pax_act' => trim((($flight->pax_c_actual ?? '') . '/' . ($flight->pax_y_actual ?? '')),
                    '/N/A'
                ),
                'pax_inf' => $flight->pax_inf_actual ?? '',
                'baggage' => $flight->baggage ?? '',
                'mail' => $flight->mail ?? '',
                'cargo' => $flight->cargo ?? '',
                'sta' => $flight->sta ? \Carbon\Carbon::parse($flight->sta)->format('H:i') : '',
                'pta' => $flight->sta ? \Carbon\Carbon::parse($flight->sta)->format('H:i') : '',
                'ata' => $flight->ata ? \Carbon\Carbon::parse($flight->ata)->format('H:i') : '',
                'tdn' => $flight->tdn ? \Carbon\Carbon::parse($flight->tdn)->format('H:i') : '',
                // 'sta' => $flight->flightSequence?->pairedFlight?->sta ? \Carbon\Carbon::parse($flight->std)->format('H:i') : 'N/A',
                // 'pta' => $flight->flightSequence?->pairedFlight?->pta ? \Carbon\Carbon::parse($flight->pta)->format('H:i') : 'N/A',
                // 'ata' => $flight->flightSequence?->pairedFlight?->ata ? \Carbon\Carbon::parse($flight->ata)->format('H:i') : 'N/A',
                // 'tdn' => $flight->flightSequence?->pairedFlight?->tdn ? \Carbon\Carbon::parse($flight->tdn)->format('H:i') : 'N/A',
                // 'sta' => $flight->flightSequence?->pairedFlight?->sta ? \Carbon\Carbon::parse($flight->std)->format('H:i') : 'N/A',
                'dep' => $flight->flightSequence?->pairedFlight?->flight_info ?? '', // Paired flight STA
                'rem_fuel' => $flight->fuel ?? '',
            ];
        });

        // dd($flightsData);

        return response()->json(['data' => $flightsData]);
        // dd($flightsData);
        // dd($flightsReport);

        // dd($flightsReport->pluck('flightDelays'));

        // return view('pages.apps.occ.ops-report', compact('flightsReport'));
        // return response()->json($flightsReport);

        // return response()->json([
        //     'data' => $flightsData, // Use the items() method to get the actual data
        // ]);
    }
}
