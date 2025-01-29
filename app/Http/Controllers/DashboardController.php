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
    public function index()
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
//        $startDate = Carbon::today()->subDays(6)->format('Y-m-d H:i:s');
//        $endDate = Carbon::today()->format('Y-m-d H:i:s');

        $startDate = Carbon::today()->subDays(6)->startOfDay(); // 00:00:00 of 6 days ago
        $endDate = Carbon::today()->endOfDay();





//        $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id')->toArray();
//        $airportIataCodes  = Airport::where('handling_airport', 1)
//            ->pluck('iata_code', 'id')
//            ->toArray();
//
//        $airportData = [];
//
//        $flightData = Flight::where('status', 'Active')
//            ->whereNotNull('airline_id')
//            ->whereNull('deleted_at')
//            ->whereBetween('scheduled_arrival_time', [$startDate, $endDate]) // Filter for the past week
//            ->where(function ($query) use ($handlingAirportIds) {
//                $query->whereIn('departure_airport_id', $handlingAirportIds)
//                    ->orWhereIn('arrival_airport_id', $handlingAirportIds);
//            })
//            ->get();



//        foreach ($handlingAirportIds as $airportId) {
//            $airportData[$airportId] = [
//                'airport_iata' => $airportIataCodes[$airportId], // IATA code
//                'on_time' => 0,
//                'within_15_mins' => 0,
//                'within_30_mins' => 0,
//                'above_60_mins' => 0,
//                'total_flights' => 0,
//            ];
//        }
//
//        // Categorize flights per airport
//        foreach ($flightData as $flight) {
//            if (!empty($flight->atd) && !empty($flight->std)) {
//                $departureAirportId = $flight->departure_airport_id;
//                $arrivalAirportId = $flight->arrival_airport_id;
//
//                $actualTime = Carbon::parse($flight->atd);
//                $scheduledTime = Carbon::parse($flight->std);
//
//                // Check departure airport
//                if (in_array($departureAirportId, $handlingAirportIds)) {
//                    $this->calculateTimeCategories(
//                        $actualTime,
//                        $scheduledTime,
//                        $airportData[$departureAirportId]['on_time'],
//                        $airportData[$departureAirportId]['within_15_mins'],
//                        $airportData[$departureAirportId]['within_30_mins'],
//                        $airportData[$departureAirportId]['above_60_mins']
//                    );
//                    $airportData[$departureAirportId]['total_flights']++;
//                }
//
//                // Check arrival airport
//                if (in_array($arrivalAirportId, $handlingAirportIds)) {
//                    $this->calculateTimeCategories(
//                        $actualTime,
//                        $scheduledTime,
//                        $airportData[$arrivalAirportId]['on_time'],
//                        $airportData[$arrivalAirportId]['within_15_mins'],
//                        $airportData[$arrivalAirportId]['within_30_mins'],
//                        $airportData[$arrivalAirportId]['above_60_mins']
//                    );
//                    $airportData[$arrivalAirportId]['total_flights']++;
//                }
//            }
//        }
//        // Prepare data for each chart category
//        $onTimeData = [];
//        $within30MinData = [];
//        $within15MinData = [];
//        $above60MinData = [];
//        $airportLabels = [];
//
//        foreach ($airportData as $airportId => $airport) {
//            // Store the IATA code for the airport
//            $airportLabels[] = $airport['airport_iata'];
//
//            // Store flight counts for each category
//            $onTimeData[] = $airport['on_time'];
//            $within30MinData[] = $airport['within_30_mins'];
//            $within15MinData[] = $airport['within_15_mins'];
//            $above60MinData[] = $airport['above_60_mins'];
//        }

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
            ->whereBetween('scheduled_arrival_time', [$startDate, $endDate])
            ->where(fn($query) => $query
                ->whereIn('departure_airport_id', $handlingAirportIds)
                ->orWhereIn('arrival_airport_id', $handlingAirportIds)
            )
            ->get(['departure_airport_id', 'arrival_airport_id', 'atd', 'std']);

        $flight_count = $flightData->count();


// Categorize flights per airport
        foreach ($flightData as $flight) {
            if (!$flight->atd || !$flight->std) continue;

            $actualTime = Carbon::parse($flight->atd);
            $scheduledTime = Carbon::parse($flight->std);

            foreach (['departure_airport_id', 'arrival_airport_id'] as $airportField) {
                $airportId = $flight->$airportField;
                if (!isset($airportData[$airportId])) continue;

                $this->calculateTimeCategories(
                    $actualTime,
                    $scheduledTime,
                    $airportData[$airportId]['on_time'],
                    $airportData[$airportId]['within_15_mins'],
                    $airportData[$airportId]['within_30_mins'],
                    $airportData[$airportId]['above_60_mins']
                );
                $airportData[$airportId]['total_flights']++;
            }
        }


        $airportLabels = array_column($airportData, 'airport_iata');
        $onTimeData = array_column($airportData, 'on_time');
        $within15MinData = array_column($airportData, 'within_15_mins');
        $within30MinData = array_column($airportData, 'within_30_mins');
        $above60MinData = array_column($airportData, 'above_60_mins');


//        dd($airportLabels, $onTimeData, $within30MinData, $within15MinData, $above60MinData);




//        $airportFlightCounts = collect($handlingAirportIds)->mapWithKeys(function ($airportId) use ($flightData, $airportIataMap) {
//            $flightCount = $flightData->filter(function ($flight) use ($airportId) {
//                return $flight->departure_airport_id === $airportId || $flight->arrival_airport_id === $airportId;
//            })->count();
//
//
//            return [
//                $airportIataMap[$airportId] => $flightCount
//            ];
//        });
//
//        $airportFlightCountsArray = $airportFlightCounts->toArray();
//        dd($airportFlightCountsArray);


//        $data = $flightData->map(function ($flight, $key) use ($airport_iata) {
//
//
//        });





        return view('pages.dashboards.index', compact(
            'publicHolidays', 'licenceAproval', 'leaves', 'leavetypes',
            'employees', 'employee', 'userDetail', 'attendances', 'read_and_sign',
            'read_and_sign_count', 'onTimeData', 'within30MinData', 'within15MinData',
            'above60MinData', 'airportLabels','flight_count',
        ));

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

}
