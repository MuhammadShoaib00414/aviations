<?php

namespace App\Http\Controllers;

use App\Models\Admin\Flight;
use Illuminate\Http\Request;
use App\Exports\MonthlyDataExport;
use Illuminate\Support\Facades\DB;
use App\Exports\BillingReportExport;
use Maatwebsite\Excel\Facades\Excel;

class BillingReportController extends Controller
{
    public function index2()
    {
        $handling = DB::table('airports')
            ->select('id', 'iata_code', 'icao_code')
            ->where('handling_airport', 1)
            ->get();

        $airlines = DB::table('airline')
            ->select('id', 'name', 'icao', 'iata')
            ->get();
        return view('pages.apps.Finance.billingreport2', [
            'handling' => $handling,
            'airlines' => $airlines,
        ]); // Render the Blade page
    }

    public function getBillingReportData2(Request $request)
    {
        $query = DB::table('flights')
        ->join('airports as departure_airports', 'flights.departure_airport_id', '=', 'departure_airports.id')
        ->join('airports as arrival_airports', 'flights.arrival_airport_id', '=', 'arrival_airports.id')
        ->leftJoin('aircraft', 'flights.aircraft_id', '=', 'aircraft.id')
        ->leftJoin('aircraft_registration_prefix as RCReg', 'aircraft.prefix_id', '=', 'RCReg.id')
        ->leftJoin('aircraft_types as ACType', 'flights.aircraft_type_id', '=', 'ACType.id')
        ->leftJoin('flight_numbers', 'flights.flight_number_id', '=', 'flight_numbers.flight_number')
        ->leftJoin('flight_delays', 'flights.id', '=', 'flight_delays.flight_id') // Delay for the current flight
        ->leftJoin('airline', 'flights.airline_id', '=', 'airline.id')
        ->leftJoin('flight_sequences', 'flights.id', '=', 'flight_sequences.flight_id')
        ->leftJoin('flights as sq', 'flight_sequences.paired_id', '=', 'sq.id') // Paired flight
        ->leftJoin('flight_delays as paired_delays', 'sq.id', '=', 'paired_delays.flight_id') // Delay for the paired flight (fo)
        ->leftJoin('chat_ssr as umnr', 'flights.id', '=', 'umnr.flight_id')
        ->leftJoin('chat_ssr as umnr_sq', 'sq.id', '=', 'umnr_sq.flight_id') // chat_ssr for the paired flight
        ->leftJoin('flight_comm_ckin as ckin', 'flights.id', '=', 'ckin.flight_id') // chat_ssr for the paired flight
        ->leftJoin('hrm_employees as cancel_by', 'flights.updated_by_id', '=', 'cancel_by.id') // chat_ssr for the paired flight
        ->where('departure_airports.handling_airport', 1);
              
// Check if airlines_ids is provided
if (!$request->has('airlines_ids') || empty($request->airlines_ids)) {
    return response()->json([
        'error' => true,
        'message' => 'Airline selection is mandatory. Please select an airline.'
    ], 400); // Return an appropriate HTTP status code (e.g., 400 Bad Request)
}

// Proceed with the query
if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
    $query->where('flights.airline_id', $request->airlines_ids);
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

if ($request->has('year') && !empty($request->year)) {
    $query->whereYear('flights.flight_datetime', $request->year);
}

if ($request->has('month') && !empty($request->month)) {
    $query->whereMonth('flights.flight_datetime', $request->month);
}

if ($request->has('period') && !empty($request->period)) {
    $period = $request->period;

    // Handle Monthly
    if (str_contains($period, 'monthly')) {
        $query->whereYear('flights.flight_datetime', $request->year)
              ->whereMonth('flights.flight_datetime', $request->month);
    }

    // Handle Bi-Monthly 1-15
    if (str_contains($period, 'bi-monthly-1-15')) {
        $query->whereBetween('flights.flight_datetime', [
            "{$request->year}-{$request->month}-01",
            "{$request->year}-{$request->month}-15"
        ]);
    }

    // Handle Bi-Monthly 16-End of Month
    if (preg_match('/bi-monthly-16-(\d+)/', $period, $matches)) {
        $endOfMonth = $matches[1];
        $query->whereBetween('flights.flight_datetime', [
            "{$request->year}-{$request->month}-16",
            "{$request->year}-{$request->month}-{$endOfMonth}"
        ]);
    }
}
    $query->select(
        'flights.*',
        'departure_airports.iata_code as departure_airport_code',
        'arrival_airports.iata_code as arrival_airport_code',
        'aircraft.name as aircraft_name',
        'RCReg.prefix as registration_prefix',
        'ACType.icao as aircraft_type',
        'flight_numbers.flight_number as flight_number',
        'flight_delays.delay_type', // Delay type for current flight
        'flight_delays.delay_code as delay_code', // Delay code for current flight
        'flight_delays.delay_date as delay_time', // Delay time for current flight
        'paired_delays.delay_type as delay_type_fo',      // Delay type for paired flight (fo)
        'paired_delays.delay_code as delay_code_fo',      // Delay code for paired flight (fo)
        'paired_delays.delay_date as delay_time_fo',      // Delay time for paired flight (fo)
        'airline.name as airline_name',
        'flight_sequences.paired_id',
        'flight_sequences.flight_id',
        'aircraft.icao_code as ACR',
        'sq.flight_info as fo',
        'sq.std as stdtime',
        'sq.atd as atdtime',
        'sq.sta as statime',
        'sq.ata as atatime',
        'sq.pax_y_actual as pax_y_fo',
        'sq.pax_c_actual as pax_c_fo',
        'sq.pax_a_actual as pax_a_fo',
        'sq.pax_inf_actual as pax_inf_fo',
        DB::raw("CASE WHEN umnr.ssr_name = 'MAAS' THEN umnr.ssr_value ELSE NULL END as umnr_value"),
        DB::raw("CASE WHEN umnr_sq.ssr_name = 'MAAS' THEN umnr_sq.ssr_value ELSE NULL END as umnr_out_value"),
        'ckin.desk_no as No_Of_Ckin',
        'cancel_by.name as cancel_by_name',
        DB::raw('sq.pax_y_actual + sq.pax_c_actual + sq.pax_a_actual as total_pax_In'),
        DB::raw('NULL as pax_tra'), // Placeholder for pax_tra
        DB::raw('NULL as inf') // Placeholder for inf
    )->distinct();

        $query->orderBy('flights.flight_datetime', 'DESC');
        // $query->orderBy('flights.flight_datetime', 'ASC')
        // ->limit(500); 
        // Map the data and modify `flight_datetime`
        $data = $query->get()->map(function ($item) {
            $item->flight_datetime = date('Y-m-d', strtotime($item->flight_datetime));
            return $item;
        });

        // dd($data);
        // Return JSON response
        return response()->json([
            'data' => $data,
        ]);
    }

    public function index()
    {
        $handling = DB::table('airports')
            ->select('id', 'iata_code', 'icao_code')
            ->where('handling_airport', 1)
            ->get();

        $airlines = DB::table('airline')
            ->select('id', 'name', 'icao', 'iata')
            ->get();

        return view('pages.apps.Finance.billingreport', [
            'handling' => $handling,
            'airlines' => $airlines,
        ]); // Render the Blade page
    }

    public function getBillingReportData(Request $request)
    {
        $query = DB::table('flights')
        ->join('airports as departure_airports', 'flights.departure_airport_id', '=', 'departure_airports.id')
        ->join('airports as arrival_airports', 'flights.arrival_airport_id', '=', 'arrival_airports.id')
        ->leftJoin('aircraft', 'flights.aircraft_id', '=', 'aircraft.id')
        ->leftJoin('aircraft_registration_prefix as RCReg', 'aircraft.prefix_id', '=', 'RCReg.id')
        ->leftJoin('aircraft_types as ACType', 'flights.aircraft_type_id', '=', 'ACType.id')
        ->leftJoin('flight_numbers', 'flights.flight_number_id', '=', 'flight_numbers.flight_number')
        ->leftJoin('flight_delays', 'flights.id', '=', 'flight_delays.flight_id') // Delay for the current flight
        ->leftJoin('airline', 'flights.airline_id', '=', 'airline.id')
        ->leftJoin('flight_sequences', 'flights.id', '=', 'flight_sequences.flight_id')
        ->leftJoin('flights as sq', 'flight_sequences.paired_id', '=', 'sq.id') // Paired flight
        ->leftJoin('flight_delays as paired_delays', 'sq.id', '=', 'paired_delays.flight_id') // Delay for the paired flight (fo)
        ->leftJoin('chat_ssr as umnr', 'flights.id', '=', 'umnr.flight_id')
        ->leftJoin('chat_ssr as umnr_sq', 'sq.id', '=', 'umnr_sq.flight_id') // chat_ssr for the paired flight
        ->leftJoin('flight_comm_ckin as ckin', 'flights.id', '=', 'ckin.flight_id') // chat_ssr for the paired flight
        ->leftJoin('hrm_employees as cancel_by', 'flights.updated_by_id', '=', 'cancel_by.id') // chat_ssr for the paired flight
        ->where('departure_airports.handling_airport', 1);
        
// Check if airlines_ids is provided
if (!$request->has('airlines_ids') || empty($request->airlines_ids)) {
    return response()->json([
        'error' => true,
        'message' => 'Airline selection is mandatory. Please select an airline.'
    ], 400); // Return an appropriate HTTP status code (e.g., 400 Bad Request)
}

// Proceed with the query
if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
    $query->where('flights.airline_id', $request->airlines_ids);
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

if ($request->has('year') && !empty($request->year)) {
    $query->whereYear('flights.flight_datetime', $request->year);
}

if ($request->has('month') && !empty($request->month)) {
    $query->whereMonth('flights.flight_datetime', $request->month);
}

if ($request->has('period') && !empty($request->period)) {
    $period = $request->period;

    // Handle Monthly
    if (str_contains($period, 'monthly')) {
        $query->whereYear('flights.flight_datetime', $request->year)
              ->whereMonth('flights.flight_datetime', $request->month);
    }

    // Handle Bi-Monthly 1-15
    if (str_contains($period, 'bi-monthly-1-15')) {
        $query->whereBetween('flights.flight_datetime', [
            "{$request->year}-{$request->month}-01",
            "{$request->year}-{$request->month}-15"
        ]);
    }

    // Handle Bi-Monthly 16-End of Month
    if (preg_match('/bi-monthly-16-(\d+)/', $period, $matches)) {
        $endOfMonth = $matches[1];
        $query->whereBetween('flights.flight_datetime', [
            "{$request->year}-{$request->month}-16",
            "{$request->year}-{$request->month}-{$endOfMonth}"
        ]);
    }
}

    $query->select(
        'flights.*',
        'departure_airports.iata_code as departure_airport_code',
        'arrival_airports.iata_code as arrival_airport_code',
        'aircraft.name as aircraft_name',
        'RCReg.prefix as registration_prefix',
        'ACType.icao as aircraft_type',
        'flight_numbers.flight_number as flight_number',
        'flight_delays.delay_type', // Delay type for current flight
        'flight_delays.delay_code as delay_code', // Delay code for current flight
        'flight_delays.delay_date as delay_time', // Delay time for current flight
        'paired_delays.delay_type as delay_type_fo',      // Delay type for paired flight (fo)
        'paired_delays.delay_code as delay_code_fo',      // Delay code for paired flight (fo)
        'paired_delays.delay_date as delay_time_fo',      // Delay time for paired flight (fo)
        'airline.name as airline_name',
        'flight_sequences.paired_id',
        'flight_sequences.flight_id',
        'aircraft.icao_code as ACR',
        'sq.flight_info as fo',
        'sq.std as stdtime',
        'sq.atd as atdtime',
        'sq.sta as statime',
        'sq.ata as atatime',
        'sq.pax_y_actual as pax_y_fo',
        'sq.pax_c_actual as pax_c_fo',
        'sq.pax_a_actual as pax_a_fo',
        'sq.pax_inf_actual as pax_inf_fo',
        DB::raw("CASE WHEN umnr.ssr_name = 'UMNR' THEN umnr.ssr_value ELSE NULL END as umnr_value"),
        DB::raw("CASE WHEN umnr_sq.ssr_name = 'UMNR' THEN umnr_sq.ssr_value ELSE NULL END as umnr_out_value"),
        'ckin.desk_no as No_Of_Ckin',
        'cancel_by.name as cancel_by_name',
        DB::raw('sq.pax_y_actual + sq.pax_c_actual + sq.pax_a_actual as total_pax_In'),
        DB::raw('NULL as pax_tra'), // Placeholder for pax_tra
        DB::raw('NULL as inf') // Placeholder for inf
    )->distinct();

        $query->orderBy('flights.flight_datetime', 'DESC');
        // $query->orderBy('flights.flight_datetime', 'ASC')
        // ->limit(500); 
        // Map the data and modify `flight_datetime`
        $data = $query->get()->map(function ($item) {
            $item->flight_datetime = date('Y-m-d', strtotime($item->flight_datetime));
            return $item;
        });

        // dd($data);
        // Return JSON response
        return response()->json([
            'data' => $data,
        ]);
    }


    public function exportBillingReport(Request $request)
{

    $requestData = $request->all();

// Normalize "null" strings to actual null values
foreach ($requestData as $key => $value) {
    if ($value === "null") {
        $requestData[$key] = null;
    }
}
// dd([
//     'original' => $request->all(),
//     'normalized' => $requestData,
// ]);
// Use the normalized data
$request->merge($requestData);

    $query = DB::table('flights')
    ->join('airports as departure_airports', 'flights.departure_airport_id', '=', 'departure_airports.id')
    ->join('airports as arrival_airports', 'flights.arrival_airport_id', '=', 'arrival_airports.id')
    ->leftJoin('aircraft', 'flights.aircraft_id', '=', 'aircraft.id')
    ->leftJoin('aircraft_registration_prefix as RCReg', 'aircraft.prefix_id', '=', 'RCReg.id')
    ->leftJoin('aircraft_types as ACType', 'flights.aircraft_type_id', '=', 'ACType.id')
    ->leftJoin('flight_numbers', 'flights.flight_number_id', '=', 'flight_numbers.flight_number')
    ->leftJoin('flight_delays', 'flights.id', '=', 'flight_delays.flight_id') // Delay for the current flight
    ->leftJoin('airline', 'flights.airline_id', '=', 'airline.id')
    ->leftJoin('flight_sequences', 'flights.id', '=', 'flight_sequences.flight_id')
    ->leftJoin('flights as sq', 'flight_sequences.paired_id', '=', 'sq.id') // Paired flight
    ->leftJoin('flight_delays as paired_delays', 'sq.id', '=', 'paired_delays.flight_id') // Delay for the paired flight (fo)
    ->leftJoin('chat_ssr as umnr', 'flights.id', '=', 'umnr.flight_id')
    ->leftJoin('chat_ssr as umnr_sq', 'sq.id', '=', 'umnr_sq.flight_id') // chat_ssr for the paired flight
    ->leftJoin('flight_comm_ckin as ckin', 'flights.id', '=', 'ckin.flight_id') // chat_ssr for the paired flight
    ->leftJoin('hrm_employees as cancel_by', 'flights.updated_by_id', '=', 'cancel_by.id') // chat_ssr for the paired flight
    ->where('departure_airports.handling_airport', 1);

    
// Check if airlines_ids is provided
if (!$request->has('airlines_ids') || empty($request->airlines_ids)) {
    return response()->json([
        'error' => true,
        'message' => 'Airline selection is mandatory. Please select an airline.'
    ], 400); // Return an appropriate HTTP status code (e.g., 400 Bad Request)
}

// Proceed with the query
if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
    $query->where('flights.airline_id', $request->airlines_ids);
}

if ($request->has('airport_iata_code') && !empty($request->airport_iata_code) && $request->airport_iata_code[0] !== null) {
    $query->whereIn('departure_airports.iata_code', $request->airport_iata_code);

}

if ($request->has('fromDate') && !empty($request->fromDate)) {
    $query->where('flights.flight_datetime', '>=', $request->fromDate);
}

if ($request->has('toDate') && !empty($request->toDate)) {
    $query->where('flights.flight_datetime', '<=', $request->toDate);
}

if ($request->has('year') && !empty($request->year)) {
    $query->whereYear('flights.flight_datetime', $request->year);
}

if ($request->has('month') && !empty($request->month)) {
    $query->whereMonth('flights.flight_datetime', $request->month);
}

if ($request->has('period') && !empty($request->period)) {
    $period = $request->period;

    // Handle Monthly
    if (str_contains($period, 'monthly')) {
        $query->whereYear('flights.flight_datetime', $request->year)
              ->whereMonth('flights.flight_datetime', $request->month);
    }

    // Handle Bi-Monthly 1-15
    if (str_contains($period, 'bi-monthly-1-15')) {
        $query->whereBetween('flights.flight_datetime', [
            "{$request->year}-{$request->month}-01",
            "{$request->year}-{$request->month}-15"
        ]);
    }

    // Handle Bi-Monthly 16-End of Month
    if (preg_match('/bi-monthly-16-(\d+)/', $period, $matches)) {
        $endOfMonth = $matches[1];
        $query->whereBetween('flights.flight_datetime', [
            "{$request->year}-{$request->month}-16",
            "{$request->year}-{$request->month}-{$endOfMonth}"
        ]);
    }
}
// Apply other filters if necessary (e.g., period)
$query->select(
    DB::raw('DATE(flights.flight_datetime) as Date'), // Extract only the date
    'departure_airports.iata_code as Station',
    'flights.flight_info as Flight',
    'aircraft.icao_code as ACR',
    'ACType.icao as aircraft_type',
    'sq.flight_info as fo', // I/B FLT NO
    'arrival_airports.iata_code as arrival_airport_code', // TO
    DB::raw('DATE_FORMAT(sq.sta, "%H:%i") as STA'),
    DB::raw('DATE_FORMAT(sq.ata, "%H:%i") as ATA'),
    DB::raw("
    CASE 
        WHEN TIME_TO_SEC(sq.ata) > TIME_TO_SEC(sq.sta) THEN 
            DATE_FORMAT(SEC_TO_TIME(TIME_TO_SEC(sq.ata) - TIME_TO_SEC(sq.sta)), '%H:%i')
        ELSE 
            NULL
    END as Late_Arr_HH_MM
"),
'arrival_airports.iata_code as destination_airport_code', // TO

DB::raw('DATE_FORMAT(sq.std, "%H:%i") as STD'),
DB::raw('DATE_FORMAT(sq.atd, "%H:%i") as ATD'),
DB::raw("
    CASE 
        WHEN flight_delays.delay_type IS NOT NULL AND flight_delays.delay_code IS NOT NULL THEN 
            CONCAT(flight_delays.delay_type, ' ', flight_delays.delay_code)
        WHEN flight_delays.delay_type IS NOT NULL THEN 
            flight_delays.delay_type
        WHEN flight_delays.delay_code IS NOT NULL THEN 
            flight_delays.delay_code
        ELSE 
            NULL
    END as Delay_Type_Code
"),
    DB::raw("
    CASE
        WHEN LENGTH(flight_delays.delay_date) = 4 AND LENGTH(paired_delays.delay_date) = 4 THEN 
            CONCAT(
                CONCAT(SUBSTR(flight_delays.delay_date, 1, 2), ':', SUBSTR(flight_delays.delay_date, 3, 2)),
                '/',
                CONCAT(SUBSTR(paired_delays.delay_date, 1, 2), ':', SUBSTR(paired_delays.delay_date, 3, 2))
            )
        WHEN LENGTH(flight_delays.delay_date) = 4 THEN
            CONCAT(SUBSTR(flight_delays.delay_date, 1, 2), ':', SUBSTR(flight_delays.delay_date, 3, 2))
        WHEN LENGTH(paired_delays.delay_date) = 4 THEN
            CONCAT(SUBSTR(paired_delays.delay_date, 1, 2), ':', SUBSTR(paired_delays.delay_date, 3, 2))
        ELSE 
            NULL
    END as delay_time_combined
"),
DB::raw("
    CASE 
        WHEN flight_delays.delay_date IS NOT NULL AND paired_delays.delay_date IS NOT NULL THEN 
            SEC_TO_TIME(
                TIME_TO_SEC(flight_delays.delay_date) + TIME_TO_SEC(paired_delays.delay_date)
            )
        WHEN flight_delays.delay_date IS NOT NULL THEN 
            flight_delays.delay_date
        WHEN paired_delays.delay_date IS NOT NULL THEN 
            paired_delays.delay_date
        ELSE 
            NULL
    END as total_delay_time
"),

DB::raw("
    CASE 
        WHEN LENGTH(flight_delays.delay_date) = 4 AND LENGTH(paired_delays.delay_date) = 4 THEN
            ROUND(
                ROUND((
                    (CAST(SUBSTRING(flight_delays.delay_date, 1, 2) AS UNSIGNED) * 60 + CAST(SUBSTRING(flight_delays.delay_date, 3, 2) AS UNSIGNED))
                    +
                    (CAST(SUBSTRING(paired_delays.delay_date, 1, 2) AS UNSIGNED) * 60 + CAST(SUBSTRING(paired_delays.delay_date, 3, 2) AS UNSIGNED))
                ) / 60, 2) * 4
            ) / 4
        WHEN LENGTH(flight_delays.delay_date) = 4 THEN
            ROUND(
                ROUND((
                    (CAST(SUBSTRING(flight_delays.delay_date, 1, 2) AS UNSIGNED) * 60 + CAST(SUBSTRING(flight_delays.delay_date, 3, 2) AS UNSIGNED))
                ) / 60, 2) * 4
            ) / 4
        WHEN LENGTH(paired_delays.delay_date) = 4 THEN
            ROUND(
                ROUND((
                    (CAST(SUBSTRING(paired_delays.delay_date, 1, 2) AS UNSIGNED) * 60 + CAST(SUBSTRING(paired_delays.delay_date, 3, 2) AS UNSIGNED))
                ) / 60, 2) * 4
            ) / 4
        ELSE 
            NULL
    END as total_delay_in_hours
"),
    DB::raw("sq.pax_y_actual + sq.pax_c_actual + sq.pax_a_actual as Total_PAX"),
    'sq.pax_inf_actual as PAX_INF',
    DB::raw('NULL as PAX_TRA'), // Default value for PAX_TRA
    DB::raw('NULL as PAX_INF'), // Default value for PAX_TRA
    DB::raw('CASE WHEN umnr.ssr_name = "UMNR" THEN umnr.ssr_value ELSE NULL END as UMNR_IN'),
    DB::raw('CASE WHEN umnr_sq.ssr_name = "UMNR" THEN umnr_sq.ssr_value ELSE NULL END as UMNR_OUT'),
    'ckin.desk_no as CKIN_Counters',
    DB::raw('sq.pax_y_actual + sq.pax_c_actual as Total_PAX_Out'),
    'flights.pax_inf_actual as PAX_INF_in',
    'cancel_by.name as Cancel_By',
    'flights.cancellation_received_at as DateTime', // Specify the table for this column
    'flights.cancellation_received_at as Cancellation_Received_At', // Specify the table for this column
    'flights.cancellation_reason as Cancellation_Reason' // Specify the table for this column
)->distinct();
// Fetch the data for export
$data = $query->get([
    'Date',
    'Station',
    'Flight',
    'ACR',
    'aircraft_type',
    'fo', 
    'arrival_airport_code as Destination',
    'STA',
    'ATA',
    'STD',
    'ATD',
    'Delay_Type',
    'Delay_Code',
    'Total_PAX',
    'PAX_INF',
    'UMNR_IN',
    'UMNR_OUT',
    'CKIN_Counters',
    'Total_PAX_Out',
    'Cancelled_By',
    'Cancellation_Received_At',
    'Cancellation_Reason',
]);

// dd($data);
// Export the data to Excel
return Excel::download(new BillingReportExport($data),'billing_report_' . now()->format('Y_m_d_His') . '.xlsx');
}
    // $query = $request->all();
    // return Excel::download(new BillingReportExport($query), 'billing_report.xlsx');




public function exportToExcel(Request $request)
{
$requestData = $request->all();

// Normalize "null" strings to actual null values
foreach ($requestData as $key => $value) {
    if ($value === "null") {
        $requestData[$key] = null;
    }
}
// dd([
//     'original' => $request->all(),
//     'normalized' => $requestData,
// ]);
// Use the normalized data
$request->merge($requestData);
    $query = DB::table('flights')
    ->join('airports as departure_airports', 'flights.departure_airport_id', '=', 'departure_airports.id')
    ->join('airports as arrival_airports', 'flights.arrival_airport_id', '=', 'arrival_airports.id')
    ->leftJoin('aircraft', 'flights.aircraft_id', '=', 'aircraft.id')
    ->leftJoin('aircraft_registration_prefix as RCReg', 'aircraft.prefix_id', '=', 'RCReg.id')
    ->leftJoin('aircraft_types as ACType', 'flights.aircraft_type_id', '=', 'ACType.id')
    ->leftJoin('flight_numbers', 'flights.flight_number_id', '=', 'flight_numbers.flight_number')
    ->leftJoin('flight_delays', 'flights.id', '=', 'flight_delays.flight_id') // Delay for the current flight
    ->leftJoin('airline', 'flights.airline_id', '=', 'airline.id')
    ->leftJoin('flight_sequences', 'flights.id', '=', 'flight_sequences.flight_id')
    ->leftJoin('flights as sq', 'flight_sequences.paired_id', '=', 'sq.id') // Paired flight
    ->leftJoin('flight_delays as paired_delays', 'sq.id', '=', 'paired_delays.flight_id') // Delay for the paired flight (fo)
    ->leftJoin('chat_ssr as umnr', 'flights.id', '=', 'umnr.flight_id')
    ->leftJoin('chat_ssr as umnr_sq', 'sq.id', '=', 'umnr_sq.flight_id') // chat_ssr for the paired flight
    ->leftJoin('flight_comm_ckin as ckin', 'flights.id', '=', 'ckin.flight_id') // chat_ssr for the paired flight
    ->leftJoin('hrm_employees as cancel_by', 'flights.updated_by_id', '=', 'cancel_by.id') // chat_ssr for the paired flight
    ->where('departure_airports.handling_airport', 1);

    
// Check if airlines_ids is provided
if (!$request->has('airlines_ids') || empty($request->airlines_ids)) {
    return response()->json([
        'error' => true,
        'message' => 'Airline selection is mandatory. Please select an airline.'
    ], 400); // Return an appropriate HTTP status code (e.g., 400 Bad Request)
}

// Proceed with the query
if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
    $query->where('flights.airline_id', $request->airlines_ids);
}

if ($request->has('airport_iata_code') && !empty($request->airport_iata_code) && $request->airport_iata_code[0] !== null) {
    $query->whereIn('departure_airports.iata_code', $request->airport_iata_code);
}

if ($request->has('fromDate') && !empty($request->fromDate)) {
    $query->where('flights.flight_datetime', '>=', $request->fromDate);
}

if ($request->has('toDate') && !empty($request->toDate)) {
    $query->where('flights.flight_datetime', '<=', $request->toDate);
}

if ($request->has('year') && !empty($request->year)) {
    $query->whereYear('flights.flight_datetime', $request->year);
}

if ($request->has('month') && !empty($request->month)) {
    $query->whereMonth('flights.flight_datetime', $request->month);
}

if ($request->has('period') && !empty($request->period)) {
    $period = $request->period;

    // Handle Monthly
    if (str_contains($period, 'monthly')) {
        $query->whereYear('flights.flight_datetime', $request->year)
              ->whereMonth('flights.flight_datetime', $request->month);
    }

    // Handle Bi-Monthly 1-15
    if (str_contains($period, 'bi-monthly-1-15')) {
        $query->whereBetween('flights.flight_datetime', [
            "{$request->year}-{$request->month}-01",
            "{$request->year}-{$request->month}-15"
        ]);
    }

    // Handle Bi-Monthly 16-End of Month
    if (preg_match('/bi-monthly-16-(\d+)/', $period, $matches)) {
        $endOfMonth = $matches[1];
        $query->whereBetween('flights.flight_datetime', [
            "{$request->year}-{$request->month}-16",
            "{$request->year}-{$request->month}-{$endOfMonth}"
        ]);
    }
}
// Apply other filters if necessary (e.g., period)
$query->select(
    DB::raw('DATE(flights.flight_datetime) as flight_datetime'), // Extract only the date
    // 'flights.flight_datetime', // Add this to include flight_datetime in the results    'departure_airports.iata_code as Station',
    'departure_airports.iata_code as Station',
    'flights.flight_info as Flight',
    'aircraft.icao_code as ACR',
    'ACType.icao as aircraft_type',
    'sq.flight_info as fo', // I/B FLT NO
    DB::raw('DATE_FORMAT(sq.sta, "%H:%i") as STA'),
    DB::raw('DATE_FORMAT(sq.ata, "%H:%i") as ATA'),
    DB::raw("
    CASE 
        WHEN TIME_TO_SEC(sq.ata) > TIME_TO_SEC(sq.sta) THEN 
            DATE_FORMAT(SEC_TO_TIME(TIME_TO_SEC(sq.ata) - TIME_TO_SEC(sq.sta)), '%H:%i')
        ELSE 
            NULL
    END as Late_Arr_HH_MM
"),
DB::raw('DATE_FORMAT(sq.std, "%H:%i") as STD'),
DB::raw('DATE_FORMAT(sq.atd, "%H:%i") as ATD'),
DB::raw("
    CASE 
        WHEN flight_delays.delay_type IS NOT NULL AND flight_delays.delay_code IS NOT NULL THEN 
            CONCAT(flight_delays.delay_type, ' ', flight_delays.delay_code)
        WHEN flight_delays.delay_type IS NOT NULL THEN 
            flight_delays.delay_type
        WHEN flight_delays.delay_code IS NOT NULL THEN 
            flight_delays.delay_code
        ELSE 
            NULL
    END as Delay_Type_Code
"),
    DB::raw("
    CASE
        WHEN LENGTH(flight_delays.delay_date) = 4 AND LENGTH(paired_delays.delay_date) = 4 THEN 
            CONCAT(
                CONCAT(SUBSTR(flight_delays.delay_date, 1, 2), ':', SUBSTR(flight_delays.delay_date, 3, 2)),
                '/',
                CONCAT(SUBSTR(paired_delays.delay_date, 1, 2), ':', SUBSTR(paired_delays.delay_date, 3, 2))
            )
        WHEN LENGTH(flight_delays.delay_date) = 4 THEN
            CONCAT(SUBSTR(flight_delays.delay_date, 1, 2), ':', SUBSTR(flight_delays.delay_date, 3, 2))
        WHEN LENGTH(paired_delays.delay_date) = 4 THEN
            CONCAT(SUBSTR(paired_delays.delay_date, 1, 2), ':', SUBSTR(paired_delays.delay_date, 3, 2))
        ELSE 
            NULL
    END as total_delay_time
"),

DB::raw("
    CASE 
        WHEN LENGTH(flight_delays.delay_date) = 4 AND LENGTH(paired_delays.delay_date) = 4 THEN
            ROUND(
                ROUND((
                    (CAST(SUBSTRING(flight_delays.delay_date, 1, 2) AS UNSIGNED) * 60 + CAST(SUBSTRING(flight_delays.delay_date, 3, 2) AS UNSIGNED))
                    +
                    (CAST(SUBSTRING(paired_delays.delay_date, 1, 2) AS UNSIGNED) * 60 + CAST(SUBSTRING(paired_delays.delay_date, 3, 2) AS UNSIGNED))
                ) / 60, 2) * 4
            ) / 4
        WHEN LENGTH(flight_delays.delay_date) = 4 THEN
            ROUND(
                ROUND((
                    (CAST(SUBSTRING(flight_delays.delay_date, 1, 2) AS UNSIGNED) * 60 + CAST(SUBSTRING(flight_delays.delay_date, 3, 2) AS UNSIGNED))
                ) / 60, 2) * 4
            ) / 4
        WHEN LENGTH(paired_delays.delay_date) = 4 THEN
            ROUND(
                ROUND((
                    (CAST(SUBSTRING(paired_delays.delay_date, 1, 2) AS UNSIGNED) * 60 + CAST(SUBSTRING(paired_delays.delay_date, 3, 2) AS UNSIGNED))
                ) / 60, 2) * 4
            ) / 4
        ELSE 
            NULL
    END as total_delay_in_hours
"),
    DB::raw("sq.pax_y_actual + sq.pax_c_actual + sq.pax_a_actual as Total_PAX"),
    'sq.pax_inf_actual as PAX_INF',
    DB::raw('sq.pax_y_actual + sq.pax_c_actual as Total_PAX_Out'),
    'flights.pax_inf_actual as PAX_INF_in',

    DB::raw('CASE WHEN umnr.ssr_name = "MAAS" THEN umnr.ssr_value ELSE NULL END as MAAS_IN'),
    DB::raw('CASE WHEN umnr_sq.ssr_name = "MAAS" THEN umnr_sq.ssr_value ELSE NULL END as MAAS_OUT'),
    'ckin.desk_no as CKIN_Counters',

    'cancel_by.name as Cancel_By',
    'flights.cancellation_received_at as DateTime', // Specify the table for this column
    'flights.cancellation_received_at as Cancellation_Received_At', // Specify the table for this column
    'flights.cancellation_reason as Cancellation_Reason' // Specify the table for this column
)->distinct()->orderBy('flight_datetime', 'asc');;

// Fetch the data for export
$data = $query->get([
    'flight_datetime',
    'Station',
    'Flight',
    'ACR',
    'aircraft_type',
    'fo', 
    'arrival_airport_code as Destination',
    'STA',
    'ATA',
    'STD',
    'ATD',
    'Delay_Type',
    'Delay_Code',
    'Total_PAX',
    'PAX_INF',
    'UMNR_IN',
    'UMNR_OUT',
    'CKIN_Counters',
    'Total_PAX_Out',
    'Cancelled_By',
    'Cancellation_Received_At',
    'Cancellation_Reason',
]);

    return Excel::download(new MonthlyDataExport($data), 'Billing_V2_data.xlsx');
}
}
