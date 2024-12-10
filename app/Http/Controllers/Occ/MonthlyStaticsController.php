<?php

namespace App\Http\Controllers\Occ;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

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
            ->where('departure_airports.handling_airport', 1);
        // Apply filters if they are provided
        if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
            $query->whereIn('flights.airline_id', $request->airlines_ids);
        }

        if ($request->has('airport_iata_code') && !empty($request->airport_iata_code)) {
            $query->whereIn('departure_airports.iata_code', $request->airport_iata_code);
        }

        if ($request->has('fromDate') && !empty($request->fromDate)) {
            $query->where('flights.flight_datetime', '>=', $request->fromDate);
        }

        if ($request->has('toDate') && !empty($request->toDate)) {
            $query->where('flights.flight_datetime', '<=', $request->toDate);
        }

        if ($request->has('includeSSR') && $request->includeSSR) {
            // Assuming you want to include SSR records in your query
            // $query->whereNotNull('flight_delays.ssr');
        }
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

        // / Get the start and end date for the filter, defaulting to the last 15 days if not provided
        $time_in = $request->fromDate ? date('Y-m-d', strtotime($request->fromDate)) : null;
        $time_out = $request->toDate ? date('Y-m-d', strtotime($request->toDate)) : null;


        // Default to last 15 days if no start or end date provided
        if (is_null($time_in) && is_null($time_out)) {
            $time_in = Carbon::now()->subDays(30)->format('Y-m-d');
            $time_out = Carbon::now()->format('Y-m-d');
        }

        // Apply the date filter (if applicable)
        $query->whereBetween('flights.flight_datetime', [$time_in, $time_out]);

        // Map the data to modify `flight_datetime` format
        $data = $query->get()->map(function ($item) {
            $item->flight_datetime = date('Y-m-d', strtotime($item->flight_datetime));
            return $item;
        });

        return response()->json([
            'data' => $data,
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
            $time_in = \Carbon\Carbon::now()->subDays(30)->format('Y-m-d');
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
