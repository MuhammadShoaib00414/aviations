<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airport;
use App\Models\Admin\ReadAndSign;
use App\Models\Admin\Flight;
use App\Models\HRM\AttachLicense;
use App\Models\HRM\Attendance;
use App\Models\HRM\Employee;
use App\Models\HRM\Leave;
use App\Models\HRM\LeaveType;
use App\Models\PublicHoliday;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {

            addVendors(['amcharts', 'amcharts-maps', 'amcharts-stock']);

            $employee = Employee::where('user_id', \Auth::user()->id)->first();


            $publicHolidays = PublicHoliday::where('user_id', \Auth::user()->id)->get();
            $licenceAproval = AttachLicense::with('license')->where('employee_id', $employee->id)->get();

            $leaves = Leave::with('leaveType')->where('employee_id', $employee->id)->get();

            $leavetypes = LeaveType::get();
            $employees = Employee::where('user_id', '=', \Auth::user()->id)->first();
            $employee = Employee::find($employee->id);
            $userDetail = Employee::with('user', 'airports')->find($employee->id);


            $attendances = Attendance::where('employee_id', $employee->id)->get();

            $read_and_sign = ReadAndSign::with('library')->where('employee_id', $employee->id)->get();
            $read_and_sign_count = ReadAndSign::with('library')->where('employee_id', $employee->id)->where('signed_at', '=', null)->count();

            // OTP Section

            $startDate = Carbon::today()->subDays(6)->startOfDay();
            $endDate = Carbon::today()->endOfDay();



//            dd($startDate, $endDate);

            $handlingAirports = Airport::where('handling_airport', 1)
                ->get(['id', 'iata_code'])
                ->keyBy('id');

            $handlingAirportIds = $handlingAirports->keys()->toArray();
            $airportData = $handlingAirports->mapWithKeys(fn($airport) => [
                $airport->id => [
                    'airport_iata' => $airport->iata_code,
                    'on_time' => 0,
                    'within_15_mins' => 0,
                    'within_30_mins' => 0,
                    'above_60_mins' => 0,
                    'total_flights' => 0,
                ]
            ])->toArray();

            // Fetch active flights within the date range
            $flightData = Flight::where('status', 'Active')
                ->whereNotNull('airline_id')
                ->whereNull('deleted_at')
                ->whereBetween('flight_datetime', [$startDate, $endDate])
                ->where(fn($query) => $query
                    ->whereIn('departure_airport_id', $handlingAirportIds)
                    ->orWhereIn('arrival_airport_id', $handlingAirportIds)
                )
                ->get(['departure_airport_id', 'arrival_airport_id','airline_id', 'atd', 'std','ata','sta']);


            $flight_count = $flightData->count();

            // For each flight, OTP By Station
            foreach ($flightData as $flight) {

                $departureAirportId = $flight->departure_airport_id;
                $arrivalAirportId = $flight->arrival_airport_id;

                if (in_array($departureAirportId, $handlingAirportIds)) {

                        $this->calculateTimeCategories(
                            $actualTime = Carbon::parse($flight->atd),
                            $scheduledTime = Carbon::parse($flight->std),
                            $airportData[$departureAirportId]['on_time'],
                            $airportData[$departureAirportId]['within_15_mins'],
                            $airportData[$departureAirportId]['within_30_mins'],
                            $airportData[$departureAirportId]['above_60_mins']
                        );
                        $airportData[$departureAirportId]['total_flights']++;
                }

                if (in_array($arrivalAirportId, $handlingAirportIds)) {
                    $this->calculateTimeCategories(
                        $actualTime = Carbon::parse($flight->ata),
                        $scheduledTime = Carbon::parse($flight->sta),
                        $airportData[$arrivalAirportId]['on_time'],
                        $airportData[$arrivalAirportId]['within_15_mins'],
                        $airportData[$arrivalAirportId]['within_30_mins'],
                        $airportData[$arrivalAirportId]['above_60_mins']
                    );
                    $airportData[$arrivalAirportId]['total_flights']++;
                }
            }

            $airportLabels = array_column($airportData, 'airport_iata');
            $onTimeData = array_column($airportData, 'on_time');
            $within15MinData = array_column($airportData, 'within_15_mins');
            $within30MinData = array_column($airportData, 'within_30_mins');
            $above60MinData = array_column($airportData, 'above_60_mins');


        //OTP By Airline - Arrival
        $arrivalAirlineData = [];

        foreach ($flightData as $flight) {
            $airlineId = $flight->airline_id;
            $arrivalAirportId = $flight->arrival_airport_id;

            if (!isset($arrivalAirlineData[$airlineId])) {
                $arrivalAirlineData[$airlineId] = [
                    'total_flights' => 0,
                    'on_time' => 0,
                    'within_15_min' => 0,
                    'within_30_min' => 0,
                    'above_60_min' => 0,
                ];
            }

            if (in_array($arrivalAirportId, $handlingAirportIds)) {
                $this->calculateTimeCategories(
                    Carbon::parse($flight->ata),
                    Carbon::parse($flight->sta),
                    $arrivalAirlineData[$airlineId]['on_time'],
                    $arrivalAirlineData[$airlineId]['within_15_min'],
                    $arrivalAirlineData[$airlineId]['within_30_min'],
                    $arrivalAirlineData[$airlineId]['above_60_min']
                );

                $arrivalAirlineData[$airlineId]['total_flights']++;
            }
        }


        // OTP By Airline - Departure
        $departureAirlineData = [];

        foreach ($flightData as $flight) {
            $airlineId = $flight->airline_id;
            $departureAirportId = $flight->departure_airport_id; // Fixed typo

            if (!isset($departureAirlineData[$airlineId])) {
                $departureAirlineData[$airlineId] = [
                    'total_flights' => 0,
                    'on_time' => 0,
                    'within_15_min' => 0,
                    'within_30_min' => 0,
                    'above_60_min' => 0,
                ];
            }

            if (in_array($departureAirportId, $handlingAirportIds)) {
                $this->calculateTimeCategories(
                    Carbon::parse($flight->atd),
                    Carbon::parse($flight->std),
                    $departureAirlineData[$airlineId]['on_time'],
                    $departureAirlineData[$airlineId]['within_15_min'],
                    $departureAirlineData[$airlineId]['within_30_min'],
                    $departureAirlineData[$airlineId]['above_60_min']
                );

                $departureAirlineData[$airlineId]['total_flights']++;
            }
        }



        return view('pages.dashboards.index', compact(
                'publicHolidays', 'licenceAproval', 'leaves', 'leavetypes',
                'employees', 'employee', 'userDetail', 'attendances', 'read_and_sign',
                'read_and_sign_count', 'onTimeData', 'within30MinData', 'within15MinData',
                'above60MinData', 'airportLabels','flight_count','arrivalAirlineData','departureAirlineData'
            ));

    }

    public function otpByStation(Request $request)
    {
//        dd($request->all());
        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $endDate = Carbon::parse($request->end_date)->endOfDay();

        $handlingAirports = Airport::where('handling_airport', 1)
            ->get(['id', 'iata_code'])
            ->keyBy('id');

        $handlingAirportIds = $handlingAirports->keys()->toArray();
        $airportData = $handlingAirports->mapWithKeys(fn($airport) => [
            $airport->id => [
                'airport_iata' => $airport->iata_code,
                'on_time' => 0,
                'within_15_mins' => 0,
                'within_30_mins' => 0,
                'above_60_mins' => 0,
                'total_flights' => 0,
            ]
        ])->toArray();

        // Fetch active flights within the date range
        $flightData = Flight::where('status', 'Active')
            ->whereNotNull('airline_id')
            ->whereNull('deleted_at')
            ->whereBetween('flight_datetime', [$startDate, $endDate])
            ->where(fn($query) => $query
                ->whereIn('departure_airport_id', $handlingAirportIds)
                ->orWhereIn('arrival_airport_id', $handlingAirportIds)
            )
            ->get(['departure_airport_id', 'arrival_airport_id','airline_id', 'atd', 'std','ata','sta']);


        $flight_count = $flightData->count();

        // For each flight, OTP By Station
        foreach ($flightData as $flight) {

            $departureAirportId = $flight->departure_airport_id;
            $arrivalAirportId = $flight->arrival_airport_id;

            if (in_array($departureAirportId, $handlingAirportIds)) {

                $this->calculateTimeCategories(
                    $actualTime = Carbon::parse($flight->atd),
                    $scheduledTime = Carbon::parse($flight->std),
                    $airportData[$departureAirportId]['on_time'],
                    $airportData[$departureAirportId]['within_15_mins'],
                    $airportData[$departureAirportId]['within_30_mins'],
                    $airportData[$departureAirportId]['above_60_mins']
                );
                $airportData[$departureAirportId]['total_flights']++;
            }

            if (in_array($arrivalAirportId, $handlingAirportIds)) {
                $this->calculateTimeCategories(
                    $actualTime = Carbon::parse($flight->ata),
                    $scheduledTime = Carbon::parse($flight->sta),
                    $airportData[$arrivalAirportId]['on_time'],
                    $airportData[$arrivalAirportId]['within_15_mins'],
                    $airportData[$arrivalAirportId]['within_30_mins'],
                    $airportData[$arrivalAirportId]['above_60_mins']
                );
                $airportData[$arrivalAirportId]['total_flights']++;
            }
        }

        $airportLabels = array_column($airportData, 'airport_iata');
        $onTimeData = array_column($airportData, 'on_time');
        $within15MinData = array_column($airportData, 'within_15_mins');
        $within30MinData = array_column($airportData, 'within_30_mins');
        $above60MinData = array_column($airportData, 'above_60_mins');

        $data   =   [
            'flight_count'      =>  $flight_count,
            'airportLabels'     =>  $airportLabels,
            'onTimeData'        =>  $onTimeData,
            'within15MinData'   =>  $within15MinData,
            'within30MinData'   =>  $within30MinData,
            'above60MinData'    =>  $above60MinData,
        ];

        return response()->json($data);

        // return view('pages.dashboards.partials.otp_by_station', compact(
        //     'airportLabels', 'onTimeData', 'within15MinData',
        //     'within30MinData', 'above60MinData','flight_count'
        // ));


    }


    public function otpByAirline(Request $request)
    {
//        dd($request->all());
        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $endDate = Carbon::parse($request->end_date)->endOfDay();

        $handlingAirports = Airport::where('handling_airport', 1)
            ->get(['id', 'iata_code'])
            ->keyBy('id');

        $handlingAirportIds = $handlingAirports->keys()->toArray();
        $airportData = $handlingAirports->mapWithKeys(fn($airport) => [
            $airport->id => [
                'airport_iata' => $airport->iata_code,
                'on_time' => 0,
                'within_15_mins' => 0,
                'within_30_mins' => 0,
                'above_60_mins' => 0,
                'total_flights' => 0,
            ]
        ])->toArray();

        // Fetch active flights within the date range
        $flightData = Flight::where('status', 'Active')
            ->whereNotNull('airline_id')
            ->whereNull('deleted_at')
            ->whereBetween('flight_datetime', [$startDate, $endDate])
            ->where(fn($query) => $query
                ->whereIn('departure_airport_id', $handlingAirportIds)
                ->orWhereIn('arrival_airport_id', $handlingAirportIds)
            )
            ->get(['departure_airport_id', 'arrival_airport_id','airline_id', 'atd', 'std','ata','sta']);


        //OTP By Airline - Arrival
        $arrivalAirlineData = [];

        foreach ($flightData as $flight) {
            $airlineId = $flight->airline_id;
            $arrivalAirportId = $flight->arrival_airport_id;

            if (!isset($arrivalAirlineData[$airlineId])) {
                $arrivalAirlineData[$airlineId] = [
                    'total_flights' => 0,
                    'on_time' => 0,
                    'within_15_min' => 0,
                    'within_30_min' => 0,
                    'above_60_min' => 0,
                ];
            }

            if (in_array($arrivalAirportId, $handlingAirportIds)) {
                $this->calculateTimeCategories(
                    Carbon::parse($flight->ata),
                    Carbon::parse($flight->sta),
                    $arrivalAirlineData[$airlineId]['on_time'],
                    $arrivalAirlineData[$airlineId]['within_15_min'],
                    $arrivalAirlineData[$airlineId]['within_30_min'],
                    $arrivalAirlineData[$airlineId]['above_60_min']
                );

                $arrivalAirlineData[$airlineId]['total_flights']++;
            }
        }


        // OTP By Airline - Departure
        $departureAirlineData = [];

        foreach ($flightData as $flight) {
            $airlineId = $flight->airline_id;
            $departureAirportId = $flight->departure_airport_id; // Fixed typo

            if (!isset($departureAirlineData[$airlineId])) {
                $departureAirlineData[$airlineId] = [
                    'total_flights' => 0,
                    'on_time' => 0,
                    'within_15_min' => 0,
                    'within_30_min' => 0,
                    'above_60_min' => 0,
                ];
            }

            if (in_array($departureAirportId, $handlingAirportIds)) {
                $this->calculateTimeCategories(
                    Carbon::parse($flight->atd),
                    Carbon::parse($flight->std),
                    $departureAirlineData[$airlineId]['on_time'],
                    $departureAirlineData[$airlineId]['within_15_min'],
                    $departureAirlineData[$airlineId]['within_30_min'],
                    $departureAirlineData[$airlineId]['above_60_min']
                );

                $departureAirlineData[$airlineId]['total_flights']++;
            }
        }

        return view('pages.dashboards.partials.otp_by_airline', compact(
            'arrivalAirlineData', 'departureAirlineData'
        ));


    }

    public function fetchRecords(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

         $employee = Employee::where('user_id', \Auth::user()->id)->first();



        $publicHolidays = PublicHoliday::where('user_id', \Auth::user()->id)->get();
        $licenceAproval = AttachLicense::with('license')->where('employee_id', $employee->id)->get();

        $leaves = Leave::with('leaveType')->where('employee_id', $employee->id)->get();

        $leavetypes = LeaveType::get();
        $employees = Employee::where('user_id', '=', \Auth::user()->id)->first();
        $employee = Employee::find($employee->id);
        $userDetail = Employee::with('user', 'airports')->find($employee->id);


        $attendances = Attendance::where('employee_id', $employee->id)->get();

        $read_and_sign = ReadAndSign::with('library')->whereBetween('created_at', [$startDate, $endDate])->where('employee_id', $employee->id)->get();

        $read_and_sign_count = ReadAndSign::with('library')->where('employee_id', $employee->id)->where('signed_at', '=', null)->count();


        return view('pages.dashboards.fetch-read-and-sign-records', compact(
            'publicHolidays',
            'licenceAproval',
            'leaves',
            'leavetypes',
            'employees',
            'employee'
            ,
            'userDetail',
            'attendances',
            'read_and_sign',
            'read_and_sign_count'
        ))->render();
    }


    private function calculateTimeCategories($actualTime, $scheduledTime, &$onTimeCount, &$within15MinsCount, &$within30MinsCount, &$above60MinsCount)
    {
        $differenceInMinutes = $actualTime->diffInMinutes($scheduledTime, false);

        if ($differenceInMinutes === 0 || $differenceInMinutes < 0) {
            $onTimeCount++;
        } elseif ($differenceInMinutes > 0 && $differenceInMinutes <= 15) {
            $within15MinsCount++;
        } elseif ($differenceInMinutes > 15 && $differenceInMinutes <= 30) {
            $within30MinsCount++;
        }  elseif ($differenceInMinutes > 60) {
            $above60MinsCount++;
        }
    }

}

