<?php

namespace App\Http\Controllers;

use App\Models\Admin\FlightDelays;
use App\Models\ClientConfiguration;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Safety;
use App\Models\HRM\Leave;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Admin\Flight;
use App\Models\Announcement;
use App\Models\HRM\Employee;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\HRM\LeaveType;
use App\Models\PublicHoliday;
use App\Models\HRM\Attendance;
use App\Models\SettingsTemplate;
use App\Models\Admin\ReadAndSign;
use App\Models\HRM\AttachLicense;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\StaffAttendance;
use App\Models\Admin\DelayCode;
use App\Models\HRM\RosterServiceClient;
use App\Services\EmployeePermissionService;
use Spatie\Permission\Models\Role as ModelsRole;

use Kreait\Firebase\Factory;

class DashboardController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function firebaseToken(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $uid = $user->id;
        $name = $user->name;

        $factory = (new Factory)->withServiceAccount(storage_path(config('firebase.fireabse_credentials')));
        $auth = $factory->createAuth();

        $customToken = $auth->createCustomToken($uid, ['name' => $name]);

        return response()->json([
            'firebase_token' => $customToken->toString()
        ]);
    }

    public function index(Request $request)
    {

        addVendors(['amcharts', 'amcharts-maps', 'amcharts-stock']);

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        $employee = Employee::where('user_id', \Auth::user()->id)->first();

        $today = Carbon::now();
        $cutoffDate = Carbon::now()->addDays(30);


        //            $publicHolidays = PublicHoliday::where('user_id', \Auth::user()->id)->get();
        $publicHolidays = PublicHoliday::whereDate('date', '>=', $today)
            ->orderBy('date', 'asc') // Optional: upcoming holidays first
            ->get();


        $licenceAproval = AttachLicense::with('license')
            ->where('employee_id', $employee->id)
            ->get()
            ->filter(function ($license) use ($today, $cutoffDate) {
                try {
                    $dex = Carbon::createFromFormat('Y-m-d', $license->dex);
                    return $dex->between($today, $cutoffDate);
                } catch (\Exception $e) {
                    return false; // skip if date is invalid
                }
            });

        //        dd($licenceAproval);

        $leaves = Leave::with('leaveType')->where('employee_id', $employee->id)->get();

        $leavetypes = LeaveType::get();
        $employees = Employee::where('user_id', '=', \Auth::user()->id)->first();
        $employee = Employee::find($employee->id);
        $userDetail = Employee::with('user', 'airports')->find($employee->id);



        $handlingAirports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)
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

        $airportLabels = array_column($airportData, 'airport_iata');



        $user_id = Auth::user()->id;
        $employee_role = User::where('id', $user_id)->first();

        $sections = [];

        if ($employee_role && $employee_role->type) {
            $role = ModelsRole::where('name', $employee_role->type)->first();

            if ($role) {
                $template = SettingsTemplate::where('role_id', $role->id)->first();


                if ($template && is_array($template->template_sections)) {
                    $sections = $template->template_sections;
                }
            }
        }
        $todayDate = Carbon::today()->toDateString();

        $announcements = Announcement::where('status', 'active')
            ->whereDate("announcement_date", "<=", $todayDate)
            ->whereDate("end_date", ">=", $todayDate)
            ->where(function ($query) use ($employee) {
                $query->whereJsonContains('departments_id', (string) $employee->department_id)
                    ->orWhereJsonContains('position_id', (string) $employee->designation_id)
                    ->orWhereJsonContains('station_id', (string) $employee->airport_id);
            })->get();

        $safetyAndSecurity = Safety::latest()->limit(25)->get();

        $CriticalAnnouncements = Announcement::query()
            ->whereDate("announcement_date", "<=", $todayDate)
            ->whereDate("end_date", ">=", $todayDate)
            ->where('critical_announcement', 'yes')
            ->where(function ($query) use ($employee) {
                $query->whereJsonContains('departments_id', (string) $employee->department_id)
                    ->orWhereJsonContains('position_id', (string) $employee->designation_id)
                    ->orWhereJsonContains('station_id', (string) $employee->airport_id);
            })
            ->latest()
            ->get();

        $duties = RosterServiceClient::query()
            ->where('employee_id', $employee->id)
            ->where('is_active', 1)
            ->whereMonth('date', Carbon::now()->month)
            ->whereYear('date', Carbon::now()->year)
            ->orderByDesc('date')
            ->get();


        $config = ClientConfiguration::select('location_required')->first();

        return view('pages.dashboards.index', compact(
            'publicHolidays',
            'licenceAproval',
            'leaves',
            'leavetypes',
            'employees',
            'employee',
            'userDetail',
            'airportLabels',
            'sections',
            'announcements',
            'safetyAndSecurity',
            'CriticalAnnouncements',
            'duties',
            'config'
        ));
    }

    public function otpByStation(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        //        dd($request->all());
        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $endDate = Carbon::parse($request->end_date)->endOfDay();

        //       dd($startDate, $endDate);

        $handlingAirports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)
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
        // $flightData = Flight::where('status', 'Active')
        //     ->whereNotNull('airline_id')
        //     ->whereNull('deleted_at')
        //     ->whereBetween('flight_datetime', [$startDate, $endDate])
        //     ->where(
        //         fn($query) => $query
        //             ->whereIn('departure_airport_id', $handlingAirportIds)
        //     )
        //     ->get(['departure_airport_id', 'airline_id', 'atd', 'std']);
        $flightData = Flight::where('status', 'Active')
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->whereNotNull('airline_id')
            ->whereNull('deleted_at')
            ->whereBetween('flight_datetime', [$startDate, $endDate])
            ->where(function ($query) use ($handlingAirportIds) {
                $query->whereIn('departure_airport_id', $handlingAirportIds)
                    ->orWhereIn('arrival_airport_id', $handlingAirportIds);
            })
            ->whereExists(function ($subQuery) {
                $subQuery->selectRaw(1)
                    ->from('airline_otp_settings')
                    ->whereColumn('airline_otp_settings.airline_id', 'flights.airline_id')
                    ->whereColumn('airline_otp_settings.airport_id', 'flights.departure_airport_id')
                    ->where(function ($inner) {
                        $inner->where('airline_otp_settings.otp_data', true)
                            ->orWhere(function ($q) {
                                $q->where('airline_otp_settings.call_sign_operator', true)
                                    ->whereRaw("flights.call_sign LIKE CONCAT(airline_otp_settings.call_sign, '%')");
                            });
                    });
            })
            ->get(['departure_airport_id', 'airline_id', 'atd', 'std']);
        //        return $flightData;


        $flight_count = $flightData->count();

        // For each flight, OTP By Station
        foreach ($flightData as $flight) {

            $departureAirportId = $flight->departure_airport_id;
            $actualTime = $flight->atd ? Carbon::parse($flight->atd) : null;
            $scheduledTime = $flight->std ? Carbon::parse($flight->std) : null;

            if ($actualTime && $scheduledTime) {
                $this->calculateTimeCategories(
                    $actualTime,
                    $scheduledTime,
                    $airportData[$departureAirportId]['on_time'],
                    $airportData[$departureAirportId]['within_15_mins'],
                    $airportData[$departureAirportId]['within_30_mins'],
                    $airportData[$departureAirportId]['above_60_mins']
                );
                $airportData[$departureAirportId]['total_flights']++;
            }
        }

        $airportLabels = array_column($airportData, 'airport_iata');
        $onTimeData = array_column($airportData, 'on_time');
        $within15MinData = array_column($airportData, 'within_15_mins');
        $within30MinData = array_column($airportData, 'within_30_mins');
        $above60MinData = array_column($airportData, 'above_60_mins');
        $totalFlightsData = array_column($airportData, 'total_flights');
        $totalFlightsSum = array_sum($totalFlightsData);


        $data   =   [
            'fromDate'         => $startDate->format('d M Y'),
            'toDate'           => $endDate->format('d M Y'),
            'flight_count'      =>  $totalFlightsSum,
            'airportLabels'     =>  $airportLabels,
            'onTimeData'        =>  $onTimeData,
            'within15MinData'   =>  $within15MinData,
            'within30MinData'   =>  $within30MinData,
            'above60MinData'    =>  $above60MinData,
            'total_flights'     => $totalFlightsData,
        ];

        return response()->json($data);
    }


    // On Time Performance
    public function onTimePerfermance(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $endDate = Carbon::parse($request->end_date)->endOfDay();

        $handlingAirports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)
            ->get(['id', 'iata_code'])
            ->keyBy('id');

        $handlingAirportIds = $handlingAirports->keys()->toArray();
        $airportData = $handlingAirports->mapWithKeys(fn($airport) => [
            $airport->id => [
                'on_time' => 0,
                'within_15_mins' => 0,
                'within_30_mins' => 0,
                'above_60_mins' => 0,
                'total_flights' => 0,
            ]
        ])->toArray();



        // Fetch active flights within the date range
        // $flightData = Flight::where('status', 'Active')
        //     ->whereNotNull('airline_id')
        //     ->whereNull('deleted_at')
        //     ->whereBetween('flight_datetime', [$startDate, $endDate])
        //     ->where(
        //         fn($query) => $query
        //             ->whereIn('departure_airport_id', $handlingAirportIds)
        //     )
        //     ->get(['departure_airport_id', 'airline_id', 'atd', 'std']);
        $flightData = Flight::where('status', 'Active')
            ->whereNotNull('airline_id')
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->whereNull('deleted_at')
            ->whereBetween('flight_datetime', [$startDate, $endDate])
            ->where(function ($query) use ($handlingAirportIds) {
                $query->whereIn('departure_airport_id', $handlingAirportIds)
                    ->orWhereIn('arrival_airport_id', $handlingAirportIds);
            })
            ->whereExists(function ($subQuery) {
                $subQuery->selectRaw(1)
                    ->from('airline_otp_settings')
                    ->whereColumn('airline_otp_settings.airline_id', 'flights.airline_id')
                    ->whereColumn('airline_otp_settings.airport_id', 'flights.departure_airport_id')
                    ->where(function ($inner) {
                        $inner->where('airline_otp_settings.otp_data', true)
                            ->orWhere(function ($q) {
                                $q->where('airline_otp_settings.call_sign_operator', true)
                                    ->whereRaw("flights.call_sign LIKE CONCAT(airline_otp_settings.call_sign, '%')");
                            });
                    });
            })
            ->get(['departure_airport_id', 'airline_id', 'atd', 'std']);
        // For each flight, OTP By Station
        foreach ($flightData as $flight) {

            $departureAirportId = $flight->departure_airport_id;

            $actualTime = $flight->atd ? Carbon::parse($flight->atd) : null;
            $scheduledTime = $flight->std ? Carbon::parse($flight->std) : null;



            if ($actualTime && $scheduledTime) {
                $this->calculateTimeCategories(
                    $actualTime,
                    $scheduledTime,
                    $airportData[$departureAirportId]['on_time'],
                    $airportData[$departureAirportId]['within_15_mins'],
                    $airportData[$departureAirportId]['within_30_mins'],
                    $airportData[$departureAirportId]['above_60_mins']
                );
                $airportData[$departureAirportId]['total_flights']++;
            }
        }

        $onTimeData = array_column($airportData, 'on_time');
        $within15MinData = array_column($airportData, 'within_15_mins');
        $within30MinData = array_column($airportData, 'within_30_mins');
        $above60MinData = array_column($airportData, 'above_60_mins');
        $totalFlightsData = array_column($airportData, 'total_flights');
        $totalFlightsSum = array_sum($totalFlightsData);


        $onTimeSum = array_sum($onTimeData);
        $within15MinSum = array_sum($within15MinData);
        $within30MinSum = array_sum($within30MinData);
        $above60MinSum = array_sum($above60MinData);


        $data   =   [
            'fromDate'         => $startDate->format('d-M-Y'),
            'toDate'           => $endDate->format('d-M-Y'),
            'flight_count'      =>  $totalFlightsSum,
            'onTimeSum'         =>  $onTimeSum,
            'within15MinSum'    =>  $within15MinSum,
            'within30MinSum'    =>  $within30MinSum,
            'above60MinSum'     =>  $above60MinSum,
            'totalFlightsSum'  => $totalFlightsSum,

        ];



        return response()->json($data);
    }


    public function otpByAirline(Request $request)
    {
        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $endDate = Carbon::parse($request->end_date)->endOfDay();

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $handlingAirports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)
            ->get(['id', 'iata_code'])
            ->keyBy('id');

        $handlingAirportIds = $handlingAirports->keys()->toArray();



        // Fetch active flights within the date range
        // $flightData = Flight::where('status', 'Active')
        //     ->whereNotNull('airline_id')
        //     ->whereNull('deleted_at')
        //     ->whereBetween('flight_datetime', [$startDate, $endDate])
        //     ->where(
        //         fn($query) => $query
        //             ->whereIn('departure_airport_id', $handlingAirportIds)
        //             ->orWhereIn('arrival_airport_id', $handlingAirportIds)
        //     )
        //     ->get(['departure_airport_id', 'arrival_airport_id', 'airline_id', 'atd', 'std', 'ata', 'sta']);
        // $flightData = Flight::where('status', 'Active')
        //     ->whereNotNull('airline_id')
        //     ->whereNull('deleted_at')
        //     ->whereBetween('flight_datetime', [$startDate, $endDate])
        //     ->where(function ($query) use ($handlingAirportIds) {
        //         $query->whereIn('departure_airport_id', $handlingAirportIds)
        //             ->orWhereIn('arrival_airport_id', $handlingAirportIds);
        //     })
        //     ->whereExists(function ($subQuery) {
        //         $subQuery->selectRaw(1)
        //             ->from('airline_otp_settings')
        //             ->whereColumn('airline_otp_settings.airline_id', 'flights.airline_id')
        //             ->whereColumn('airline_otp_settings.airport_id', 'flights.departure_airport_id')
        //             ->where(function ($inner) {
        //                 $inner->where('airline_otp_settings.call_sign_operator', true)
        //                     ->orWhere(function ($q) {
        //                         $q->where('airline_otp_settings.call_sign_operator', false)
        //                             ->whereRaw("flights.call_sign LIKE CONCAT(airline_otp_settings.call_sign, '%')");
        //                     });
        //             });
        //     })
        //     ->get(['departure_airport_id', 'airline_id', 'atd', 'std']);
        $flightData = Flight::where('status', 'Active')
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->whereNotNull('airline_id')
            ->whereNull('deleted_at')
            ->whereBetween('flight_datetime', [$startDate, $endDate])
            ->where(function ($query) use ($handlingAirportIds) {
                $query->whereIn('departure_airport_id', $handlingAirportIds)
                    ->orWhereIn('arrival_airport_id', $handlingAirportIds);
            })
            ->whereExists(function ($subQuery) {
                $subQuery->selectRaw(1)
                    ->from('airline_otp_settings')
                    ->whereColumn('airline_otp_settings.airline_id', 'flights.airline_id')
                    ->where(function ($inner) {
                        $inner->whereColumn('airline_otp_settings.airport_id', 'flights.departure_airport_id')
                            ->orWhereColumn('airline_otp_settings.airport_id', 'flights.arrival_airport_id');
                    })
                    ->where(function ($inner) {
                        $inner->where('airline_otp_settings.otp_data', true)
                            ->orWhere(function ($q) {
                                $q->where('airline_otp_settings.call_sign_operator', true)
                                    ->whereRaw("flights.call_sign LIKE CONCAT(airline_otp_settings.call_sign, '%')");
                            });
                    });
            })

            ->get(['id','flight_info','departure_airport_id', 'arrival_airport_id', 'airline_id', 'atd', 'std', 'ata', 'sta']);

        //        //OTP By Airline - Arrival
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
                    'within_60_min' => 0,
                    'above_60_min' => 0,
                ];
            }

            if (in_array($arrivalAirportId, $handlingAirportIds)) {

                    if (!$flight->ata || !$flight->sta) {
//                        Log::info("Skipping flight ID: {$flight->id} {$flight->flight_info} because ATA/STA is null", [
//                            'ata' => $flight->ata,
//                            'sta' => $flight->sta,
//                        ]);
                        continue; // skip this flight

                    }

                $actualTime = $flight->ata ? Carbon::parse($flight->ata) : null;
                $scheduledTime = $flight->sta ? Carbon::parse($flight->sta) : null;


                $this->calculateAirlineTimeCategories(
                    $actualTime,
                    $scheduledTime,
                    $arrivalAirlineData[$airlineId]['on_time'],
                    $arrivalAirlineData[$airlineId]['within_15_min'],
                    $arrivalAirlineData[$airlineId]['within_30_min'],
                    $arrivalAirlineData[$airlineId]['within_60_min'],
                    $arrivalAirlineData[$airlineId]['above_60_min']
                );

                $arrivalAirlineData[$airlineId]['total_flights']++;
            }
        }


        // OTP By Airline - Departure
        $departureAirlineData = [];

        foreach ($flightData as $flight) {
//            if (!$flight->atd || !$flight->std) {
//                Log::info("Skipping flight ID: {$flight->id} {$flight->flight_info} because ATA/STA is null", [
//                    'ata' => $flight->ata,
//                    'sta' => $flight->sta,
//                ]);
//                continue; // skip this flight
//
//            }
            $airlineId = $flight->airline_id;
            $departureAirportId = $flight->departure_airport_id; // Fixed typo

            if (!isset($departureAirlineData[$airlineId])) {
                $departureAirlineData[$airlineId] = [
                    'total_flights' => 0,
                    'on_time' => 0,
                    'within_15_min' => 0,
                    'within_30_min' => 0,
                    'within_60_min' => 0,
                    'above_60_min' => 0,

                ];
            }

            if (in_array($departureAirportId, $handlingAirportIds)) {

                if (!$flight->atd || !$flight->std) {
//                Log::info("Skipping flight ID: {$flight->id} {$flight->flight_info} because ATA/STA is null", [
//                    'ata' => $flight->ata,
//                    'sta' => $flight->sta,
//                ]);
                     continue; // skip this flight

               }
                $actualTime = $flight->atd ? Carbon::parse($flight->atd) : null;
                $scheduledTime = $flight->std ? Carbon::parse($flight->std) : null;




                if ($actualTime && $scheduledTime) {

                    $this->calculateAirlineTimeCategories(
                        $actualTime,
                        $scheduledTime,
                        $departureAirlineData[$airlineId]['on_time'],
                        $departureAirlineData[$airlineId]['within_15_min'],
                        $departureAirlineData[$airlineId]['within_30_min'],
                        $departureAirlineData[$airlineId]['within_60_min'],
                        $departureAirlineData[$airlineId]['above_60_min']
                    );

                    $departureAirlineData[$airlineId]['total_flights']++;
                }
            }
        }





        // Filter out airlines with zero flights

        $arrivalAirlineData = collect($arrivalAirlineData)
            ->filter(function ($data) {
                return $data['total_flights'] > 0;
            })
            ->map(function ($data, $airlineId) {
                $airline = Airline::where('id', $airlineId)->select('name')->first();
                $data['airline_name'] = $airline ? $airline->name : '-';
                return $data;
            })
            ->sortByDesc('total_flights')
            ->toArray();


        $departureAirlineData = collect($departureAirlineData)
            ->filter(function ($data) {
                return $data['total_flights'] > 0;
            })
            ->map(function ($data, $airlineId) {
                $airline =  Airline::where('id', $airlineId)->select('name')->first();
                $data['airline_name'] = $airline ? $airline->name : '-';
                return $data;
            })
            ->sortByDesc('total_flights')
            ->toArray();


        //                dd($arrivalAirlineData, $departureAirlineData);



        return view('pages.dashboards.partials.otp_by_airline', compact(
            'arrivalAirlineData',
            'departureAirlineData',
            'startDate',
            'endDate'
        ));
    }


    public function fetchTotalFlights(Request $request)
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $endDate = Carbon::parse($request->end_date)->endOfDay();


        // Handling airports
        $handlingAirportIds = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id')->toArray();


        $flights = Flight::with([
            'flightDelays',
        ])->where('status', 'Active')
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->whereNotNull('airline_id')
            ->whereNull('deleted_at')
            ->whereBetween('flight_datetime', [$startDate, $endDate])
            ->where(function ($query) use ($handlingAirportIds) {
                $query->whereIn('departure_airport_id', $handlingAirportIds)
                    ->orWhereIn('arrival_airport_id', $handlingAirportIds);
            })
            ->whereExists(function ($subQuery) {
                $subQuery->selectRaw(1)
                    ->from('airline_otp_settings')
                    ->whereColumn('airline_otp_settings.airline_id', 'flights.airline_id')
                    ->where(function ($inner) {
                        $inner->whereColumn('airline_otp_settings.airport_id', 'flights.departure_airport_id')
                            ->orWhereColumn('airline_otp_settings.airport_id', 'flights.arrival_airport_id');
                    })
                    ->where(function ($inner) {
                        $inner->where('airline_otp_settings.otp_data', true)
                            ->orWhere(function ($q) {
                                $q->where('airline_otp_settings.call_sign_operator', true)
                                    ->whereRaw("flights.call_sign LIKE CONCAT(airline_otp_settings.call_sign, '%')");
                            });
                    });
            })

            ->get(['id', 'departure_airport_id', 'arrival_airport_id', 'airline_id', 'atd', 'std', 'ata', 'sta']);


        // - Arrival

        $arrivalTotal = 0;
        $arrivalOnTime = 0;
        $totalArrDelayedFlights = 0;
        $arrControllableDelayCount = 0;
        $arrUncontrollableDelayCount = 0;
        $totalArrDelayMinutes = 0;

        foreach ($flights as $flight) {
            if (in_array($flight->arrival_airport_id, $handlingAirportIds)) {

                $arrivalTotal++;
                if ($flight->ata && $flight->sta) {
                    $actual = Carbon::parse($flight->ata);
                    $scheduled = Carbon::parse($flight->sta);

                    $differenceInMinutes = $actual->diffInMinutes($scheduled, true);

                    if ($differenceInMinutes === 0 || $differenceInMinutes < 0) {
                        $arrivalOnTime++;
                    }
                }


                foreach ($flight->flightDelays as $delay) {
                    $data = DelayCode::where('flight_delay_id', $delay->id)
                        ->select('id', 'group_type')->first();

                    if ($data) {
                        if ($data->group_type === 'controllable_delays') {
                            $arrControllableDelayCount++;
                        } elseif ($data->group_type === 'uncontrollable_delays') {
                            $arrUncontrollableDelayCount++;
                        }
                    }

                    // sum of delay min
                    if (!empty($delay->delay_date)) {
                        $minutes = $this->convertDelayToMinutes($delay->delay_date);
                        $totalArrDelayMinutes += $minutes;
                    }

                    // Count Data
                    $totalArrDelayedFlights++;
                }
            }
        }


        $arrAverageDelayMin = $totalArrDelayedFlights > 0 ? round($totalArrDelayMinutes / $totalArrDelayedFlights, 2) : 0;
        $onTimeArrAverage = $arrivalTotal > 0 ? round(($arrivalOnTime / $arrivalTotal) * 100, 2) : 0;
        $controllableArrDelayPercentage = $arrivalTotal > 0 ? round(($arrControllableDelayCount / $arrivalTotal) * 100, 2) : 0;
        $uncontrollableArrDelayPercentage = $arrivalTotal > 0 ? round(($arrUncontrollableDelayCount / $arrivalTotal) * 100, 2) : 0;

        // Departure
        // === DEPARTURE STATS ===
        $departureTotal = 0;
        $departureOnTime = 0;
        $totalDepDelayedFlights = 0;
        $depControllableDelayCount = 0;
        $depUncontrollableDelayCount = 0;
        $totalDepDelayMinutes = 0;

        foreach ($flights as $flight) {
            if (in_array($flight->departure_airport_id, $handlingAirportIds)) {


                if ($flight->atd && $flight->std) {
                    $actual = Carbon::parse($flight->atd);
                    $scheduled = Carbon::parse($flight->std);


                    $differenceInMinutes = $actual->diffInMinutes($scheduled, true);

                    if ($differenceInMinutes === 0 || $differenceInMinutes < 0) {
                        $departureOnTime++;
                    }

                    $departureTotal++;


                    foreach ($flight->flightDelays as $delay) {
                        $data = DelayCode::where('flight_delay_id', $delay->id)
                            ->select('id', 'group_type')->first();

                        if ($data) {
                            if ($data->group_type === 'controllable_delays') {
                                $depControllableDelayCount++;
                            } elseif ($data->group_type === 'uncontrollable_delays') {
                                $depUncontrollableDelayCount++;
                            }
                        }

                        // sum of delay min
                        if (!empty($delay->delay_date)) {
                            $minutes = $this->convertDelayToMinutes($delay->delay_date);
                            $totalDepDelayMinutes += $minutes;
                        }

                        $totalDepDelayedFlights++;
                    }
                }
            }
        }


        $depAverageDelayMin = $totalDepDelayedFlights > 0 ? round($totalDepDelayMinutes / $totalDepDelayedFlights, 2) : 0;
        $onTimeDepAverage = $departureTotal > 0 ? round(($departureOnTime / $departureTotal) * 100, 2) : 0;
        $controllableDepDelayPercentage = $departureTotal > 0 ? round(($depControllableDelayCount / $departureTotal) * 100, 2) : 0;
        $uncontrollableDepDelayPercentage = $departureTotal > 0 ? round(($depUncontrollableDelayCount / $departureTotal) * 100, 2) : 0;


        $tableView = view(
            ' pages.dashboards.partials.totalFlight',
            compact(
                'arrivalTotal',
                'arrAverageDelayMin',
                'onTimeArrAverage',
                'controllableArrDelayPercentage',
                'uncontrollableArrDelayPercentage',
                'totalArrDelayedFlights',
                'departureTotal',
                'depAverageDelayMin',
                'onTimeDepAverage',
                'controllableDepDelayPercentage',
                'uncontrollableDepDelayPercentage',
                'totalDepDelayedFlights',
                'startDate',
                'endDate'
            )
        )->render();

        return response()->json([
            'data' => $tableView,
            'arrivalTotal' => $arrivalTotal,
            'arrAverageDelayMin' => $arrAverageDelayMin,
            'onTimeArrAverage' => $onTimeArrAverage,
            'controllableArrDelayPercentage' => $controllableArrDelayPercentage,
            'uncontrollableArrDelayPercentage' => $uncontrollableArrDelayPercentage,
            'totalArrDelayedFlights' => $totalArrDelayedFlights,
            'departureTotal' => $departureTotal,
            'depAverageDelayMin' => $depAverageDelayMin,
            'onTimeDepAverage' => $onTimeDepAverage,
            'controllableDepDelayPercentage' => $controllableDepDelayPercentage,
            'uncontrollableDepDelayPercentage' => $uncontrollableDepDelayPercentage,
            'totalDepDelayedFlights' => $totalDepDelayedFlights,
        ]);


        //        return view('pages.dashboards.partials.totalFlight', compact(
        //        'arrivalTotal',  'arrAverageDelayMin', 'onTimeArrAverage', 'controllableArrDelayPercentage',
        //         'uncontrollableArrDelayPercentage',  'totalArrDelayedFlights',
        //        'departureTotal', 'depAverageDelayMin','onTimeDepAverage', 'controllableDepDelayPercentage',
        //         'uncontrollableDepDelayPercentage', 'totalDepDelayedFlights', 'startDate', 'endDate'
        //        ));
    }


    function convertDelayToMinutes($value)
    {
        $value = trim($value);

        // If length is 4 and all digits: assume HHMM
        if (ctype_digit($value) && strlen($value) === 4) {
            $hours = intval(substr($value, 0, 2));
            $minutes = intval(substr($value, 2, 2));
            return ($hours * 60) + $minutes;
        }

        // Otherwise, treat as raw minutes
        return is_numeric($value) ? intval($value) : 0;
    }


    // Fetch Attendance
    public function fetchAttendance(Request $request)
    {

        $start_date = $request->start_date;
        $end_date  = $request->end_date;


        $employee = Employee::where('user_id', \Auth::user()->id)->select('id')->first();
        $startDate = Carbon::parse($start_date)->startOfDay();
        $endDate = Carbon::parse($end_date)->endOfDay();

        $attendances = StaffAttendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startDate, $endDate])->get();

        return view('pages.dashboards.partials.attendance', compact('attendances', 'startDate', 'endDate'));
    }

    public function fetchRecords(Request $request)
    {

        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $endDate = Carbon::parse($request->end_date)->endOfDay();

        $employee = Employee::where('user_id', \Auth::user()->id)->select('id')->first();

        $read_and_sign = ReadAndSign::with('library')
            ->where('employee_id', $employee->id)
            ->whereNull('signed_at')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $read_and_sign_count = $read_and_sign->count();

        $html = view('pages.dashboards.fetch-read-and-sign-records', compact('read_and_sign', 'employee'))->render();
        return response()->json([
            'html' => $html,
            'read_and_sign_count' => $read_and_sign_count,
            'start_date' => $startDate->format('d M Y'),
            'end_date' => $endDate->format('d M Y'),
        ]);
    }


    private function calculateTimeCategories($actualTime, $scheduledTime, &$onTimeCount, &$within15MinsCount, &$within30MinsCount, &$above60MinsCount)
    {
        if (!$actualTime || !$scheduledTime) {
            return;
        }

        //        $differenceInMinutes = $actualTime->diffInMinutes($scheduledTime, false);

        $differenceInMinutes = $actualTime->diffInMinutes($scheduledTime, true);

        //        dd($differenceInMinutes);

        if ($differenceInMinutes === 0 || $differenceInMinutes < 0) {
            //        if ($actualTime->lessThanOrEqualTo($scheduledTime)) {
            $onTimeCount++;
        } elseif ($differenceInMinutes > 0 && $differenceInMinutes <= 15) {
            $within15MinsCount++;
        } elseif ($differenceInMinutes > 15 && $differenceInMinutes <= 30) {
            $within30MinsCount++;
        } elseif ($differenceInMinutes > 60) {
            $above60MinsCount++;
        }
    }

    private function calculateAirlineTimeCategories($actualTime, $scheduledTime, &$onTimeCount, &$within15MinsCount, &$within30MinsCount, &$within60MinsCount, &$above60MinsCount)
    {
        if (!$actualTime || !$scheduledTime) {
            return;
        }

        //        $differenceInMinutes = $actualTime->diffInMinutes($scheduledTime, false);

        $differenceInMinutes = $actualTime->diffInMinutes($scheduledTime, true);

        //        dd($differenceInMinutes);

        if ($differenceInMinutes === 0 || $differenceInMinutes < 0) {
            //        if ($actualTime->lessThanOrEqualTo($scheduledTime)) {
            $onTimeCount++;
        } elseif ($differenceInMinutes > 0 && $differenceInMinutes <= 15) {
            $within15MinsCount++;
        } elseif ($differenceInMinutes > 15 && $differenceInMinutes <= 30) {
            $within30MinsCount++;
        } elseif ($differenceInMinutes > 30 && $differenceInMinutes <= 60) {
            $within60MinsCount++;
        } elseif ($differenceInMinutes > 60) {
            $above60MinsCount++;
        }
    }
}
