<div class="row">
    <div class="col-md-12 flight-container border-bottom no-padding" data-num="1">
        <div class="form-group m-0 col-sm-12 assigned-container no-padding gray-border-bottom no-margin"
            data-num="1">
            @if (isset($departureCombinedData))
                <form id="saveReportForm" method="POST">
                    @csrf <!-- Include CSRF token for security -->
                    <input type="hidden" name="airport_id" value="{{ $airportId }}">
                    <input type="hidden" name="airline_ids[]" id="airline_ids"
                        value="{{ implode(',', $airline_ids) }}">
                    <input type="hidden" name="fromDate" value="{{ $fromDate }}">
                    <input type="hidden" name="toDate" value="{{ $toDate }}">

                    @php $currentDate = null; @endphp
                    @foreach ($departureCombinedData as $flight)
                        @php
                            $isDeparture = $flight->departure_airport_id == $airportId;
                            $isArrival = $flight->arrival_airport_id == $airportId;
                            $flightDate = \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y');
                            $airline = \App\Models\HRM\Airline::where('id', $flight->airline_id)->first();
                            $departure_airport = \App\Models\Admin\Airport::find($flight->departure_airport_id);
                            $arrival_airport = \App\Models\Admin\Airport::find($flight->arrival_airport_id);
                            $hasService = false; // Initialize flag
                            $departure_date = $flight->departure_date;
                            $arrival_date = $flight->arrival_date;
                        @endphp

                        @foreach ($flight->services as $service)
                            @php
                                $rosterService = \DB::table('roster_services')
                                    ->where('flight_id', $flight->id)
                                    ->where('service_id', $service->id)
                                    ->first();
                            @endphp

                            @if(
                                ($service->departure_service == 1 && $flight->departure_airport_id == $airportId) ||
                                    ($service->arrival_service == 1 && $flight->arrival_airport_id == $airportId) ||
                                    ($service->turnaround_service == 1 && $flight->arrival_airport_id == $flights_number?->paired_id))
                                @php
                                    $hasService = true;
                                @endphp
                                @break
                            @endif
                        @endforeach


                        <!-- @if ($hasService) -->
                        <div class="row flight-row">
                            <input type="hidden" name="flight_ids[]" value="{{ $flight->id }}"
                                class="flight-id">
                            <!-- Display services -->
                            @foreach ($flight->services as $index => $service)
                                @php
                                    $flights = \App\Models\Admin\Flight::find($flightID);
                                    $services = \DB::table('airline_sla_services')->find($service->id);

                                    // Determine the base time (arrival or departure time)
                                   $baseTime = $services && $services->arrival_service == 1
                                            ? \Carbon\Carbon::parse($flights?->scheduled_arrival_time)
                                            : \Carbon\Carbon::parse($flights?->scheduled_departure_time);

                                    // Calculate time_in (start time)
                                    $reportTime = intval($services->dep_report_time);
                                    $timeIn = $baseTime->copy()->subMinutes($reportTime);

                                    // Calculate time_out (end time)
                                    $releaseTime = intval($services->dep_release_time);
                                    $timeOut = $releaseTime > 0
                                            ? $baseTime->copy()->addMinutes($releaseTime)
                                            : $baseTime;

                                    // Format times
                                    $formattedTimeIndata = $timeIn->format('Y-m-d H:i');
                                    $formattedTimeOutdata = $timeOut->format('Y-m-d H:i');

                                    $rosterService = \DB::table('roster_services')
                                        ->where('flight_id', $flight->id)
                                        ->where('service_id', $service->id)
                                        ->first();

                                    // if ($rosterService) {
                                    //     $timeIntimeOut = \DB::table('roster_service_employee')
                                    //         ->where('roster_service_id', $rosterService->id)->where('employee_id', 55)
                                    //         ->first();

                                    //     if ($timeIntimeOut) {
                                    //         // E
                                    //         $timeIn = $timeIntimeOut->time_in
                                    //             ? Carbon\Carbon::parse($timeIntimeOut->time_in)->format(
                                    //                 'Y-m-d H:i',
                                    //             )
                                    //             : null;

                                    //         $timeOut = $timeIntimeOut->time_out
                                    //             ? Carbon\Carbon::parse($timeIntimeOut->time_out)->format(
                                    //                 'Y-m-d H:i',
                                    //             )
                                    //             : null;

                                    //         $timePlnIn = $timeIntimeOut->sla_time_in
                                    //             ? Carbon\Carbon::parse($timeIntimeOut->sla_time_in)->format(
                                    //                 'Y-m-d H:i',
                                    //             )
                                    //             : null;

                                    //         $timePlnOut = $timeIntimeOut->sla_time_out
                                    //             ? Carbon\Carbon::parse($timeIntimeOut->sla_time_out)->format(
                                    //                 'Y-m-d H:i',
                                    //             )
                                    //             : null;
                                    //         $timeActIn = $timeIntimeOut->actual_time_in
                                    //             ? Carbon\Carbon::parse($timeIntimeOut->actual_time_in)->format(
                                    //                 'Y-m-d H:i',
                                    //             )
                                    //             : null;
                                    //         $timeActOut = $timeIntimeOut->actual_time_out
                                    //             ? Carbon\Carbon::parse($timeIntimeOut->actual_time_out)->format(
                                    //                 'Y-m-d H:i',
                                    //             )
                                    //             : null;
                                    //     } else {
                                    //         $timeIn = null;
                                    //         $timeOut = null;
                                    //     }
                                    // } else {
                                    //     $timeIn = $formattedTimeIndata ?? '';
                                    //     $timeOut = $formattedTimeOutdata ?? '';
                                    // }

                                    $employee_services = [];
                                    if ($rosterService) {
                                        $employee_services = \DB::table('roster_service_employee')
                                        ->select('roster_service_id', \DB::raw('GROUP_CONCAT(employee_id) as employee_ids'))
                                        ->where('roster_service_id', $rosterService->id)
                                        ->groupBy('roster_service_id') // Group by roster_service_id for GROUP_CONCAT
                                        ->pluck('employee_ids', 'roster_service_id') // Pluck employee_ids as the value and roster_service_id as the key
                                        ->toArray();
                                    }

                                    $totalStaffReq = 0;
                                    $totalStaffMin = 0;
                                    $totalStaffAct = 0;
                                    $roster_services = \DB::table('roster_services')
                                        ->where('flight_id', $flight->id)
                                        ->get();
                                    foreach ($roster_services as $roster_service) {
                                        $services = \DB::table('airline_sla_services')->find(
                                            $roster_service->service_id,
                                        );
                                        $totalStaffReq += $services->dep_staff_req ?? 0;
                                        $totalStaffMin += $services->dep_staff_min ?? 0;
                                        $staffAct = \DB::table('roster_service_employee')
                                            ->where('roster_service_id', $roster_service->id)
                                            ->count();
                                        $totalStaffAct += $staffAct;
                                    }
                                @endphp


                                @if (
                                    ($service->departure_service == 1 && $flight->departure_airport_id == $airportId) ||
                                        ($service->arrival_service == 1 && $flight->arrival_airport_id == $airportId) ||
                                        ($service->turnaround_service == 1 && $flight->arrival_airport_id == $flights_number?->paired_id))
                                    @php
                                        // Count selected user IDs
                                        $selectedUserCount = count(
                                            array_filter($employee_services, function ($employee_ids) use ($employeeDetails) {
                                                // Convert the comma-separated employee_ids into an array
                                                $ids = explode(',', $employee_ids);
                                                
                                                // Return true if any of the employee IDs are present in $employeeDetails
                                                return !empty(array_filter($ids, function($id) use ($employeeDetails) {
                                                    return $employeeDetails->has($id);  // Assuming $employeeDetails->has() is checking for the presence of the ID
                                                }));
                                            })
                                        );
                                    @endphp
                                 
                                    @if ($selectedUserCount > 0)
                                        <div id="sla-info-container">
                                            @foreach ($employee_services as $index => $data)
                                                @php
                                                 if ($rosterService) {
                                                    $timeIntimeOut = \DB::table('roster_service_employee')
                                                        ->where('roster_service_id', $rosterService->id)->where('employee_id', $data)
                                                        ->first();

                                                    if ($timeIntimeOut) {
                                                        // E
                                                        $timeIn = $timeIntimeOut->time_in
                                                            ? Carbon\Carbon::parse($timeIntimeOut->time_in)->format(
                                                                'Y-m-d H:i',
                                                            )
                                                            : null;

                                                        $timeOut = $timeIntimeOut->time_out
                                                            ? Carbon\Carbon::parse($timeIntimeOut->time_out)->format(
                                                                'Y-m-d H:i',
                                                            )
                                                            : null;

                                                        $timePlnIn = $timeIntimeOut->sla_time_in
                                                            ? Carbon\Carbon::parse($timeIntimeOut->sla_time_in)->format(
                                                                'Y-m-d H:i',
                                                            )
                                                            : null;

                                                        $timePlnOut = $timeIntimeOut->sla_time_out
                                                            ? Carbon\Carbon::parse($timeIntimeOut->sla_time_out)->format(
                                                                'Y-m-d H:i',
                                                            )
                                                            : null;
                                                        $timeActIn = $timeIntimeOut->actual_time_in
                                                            ? Carbon\Carbon::parse($timeIntimeOut->actual_time_in)->format(
                                                                'Y-m-d H:i',
                                                            )
                                                            : null;
                                                        $timeActOut = $timeIntimeOut->actual_time_out
                                                            ? Carbon\Carbon::parse($timeIntimeOut->actual_time_out)->format(
                                                                'Y-m-d H:i',
                                                            )
                                                            : null;
                                                    } else {
                                                        $timeIn = null;
                                                        $timeOut = null;
                                                    }
                                                } else {
                                                    $timeIn = $formattedTimeIndata ?? '';
                                                    $timeOut = $formattedTimeOutdata ?? '';
                                                }   
                                                 
                                                $start_date = !empty($fromDate)?$fromDate . " 00:00:00":"";
                                                $end_date = !empty($toDate)?$toDate . " 23:59:59":""; 

                                                @endphp
                                                <div
                                                    class="col-sm-12 no-padding sla-info sla-info-template">
                                                    <div class="row justify-content-evenly">
                                                        <div class="col-lg-3 col-sm-6 p-0">
                                                            <div class="row">
                                                                <div class="col-3 px-0 py-2">
                                                                    <span
                                                                        class="label font-md assigned-service label-warning-ActStaff default-label-staff">
                                                                        {{ $service->service_abbr }}</span>

                                                                    <span
                                                                        class="assigned-service-num"></span>
                                                                </div>

                                                                <p class="col-9 my-2 fw-semibold">
                                                                    <span
                                                                        class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">
                                                                        {{ $isDeparture ? 'DEP' : ($isArrival ? 'ARR' : 'TA') }}
                                                                    </span>
                                                                    

                                                                    
                                                                    @if($isArrival)
                                                                         {{$service->arr_staff_req  ?? 0 }}
                                                                        @else
                                                                         {{$service->dep_staff_req ?? 0}}
                                                                        @endif
                                                                        <input class="assigned-sla-type"
                                                                        name="t_8" type="hidden"
                                                                        value="a" />
                                                                </p>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-8 p-0">
                                                                    <div class="input-group">
                                                                    <select name="service_{{ $service->id }}_users[]" multiple class="input rounded multiselect h-20px"
                                                                    required>
                                                                            <option value="" disabled>Select
                                                                                Staff</option>
                                                                                @php
                                                                                
                                                                                @endphp
                                                                            @foreach ($employees as $employee)
                                                                                @php
                                                                                $user = \DB::table('users')->where('id',$employee->id)->first();
                                                                               
                                                                                    $userDetails = $employeeDetails->get(
                                                                                        $employee->id,
                                                                                    );
                                                                                    $emp_id = \DB::table(
                                                                                        'hrm_employees',
                                                                                    )
                                                                                        ->where(
                                                                                            'user_id',
                                                                                            $employee->id,
                                                                                        )
                                                                                        ->first();
                                                                                        $isEligible = $flight_details['departure_airport_id'] == $user->airport_id || 
                                                                                        $flight_details['arrival_airport_id'] == $user->airport_id;
                                                                                        $selectedIds = explode(',', $data);           
                                                                              //  $onLeave = \DB::table('hrm_leaves')
                                                                                //    ->where('employee_id', $emp_id->id)
                                                                                  //  ->where('status', 'approved')
                                                                                    //->where(function ($query) use ($fromDate, $toDate) {
                                                                                      //  $query->whereBetween('start_date', [$fromDate, $toDate])
                                                                                        //    ->orWhereBetween('end_date', [$fromDate, $toDate]);
                                                                                    //})
                                                                                   // ->exists();

                                                                                    $flightDateTime = \Carbon\Carbon::parse($flight->flight_datetime); // Parse flight datetime
                                                    
                                                                                    // Check if the employee is on leave during the flight datetime
                                                                                    $onLeave = \DB::table('hrm_leaves')
                                                                                        ->where('employee_id', $emp_id->id)
                                                                                        ->where('status', 'approved')
                                                                                        ->where(function ($query) use ($flightDateTime) {
                                                                                            $query->where('start_date', '<=', $flightDateTime)
                                                                                                ->where('end_date', '>=', $flightDateTime); // Check if flight datetime is within leave period
                                                                                        })
                                                                                        ->exists();

                                                                                $employeeOffDays = \DB::table('employee_off_days')
                                                                                    ->where('employee_id', $emp_id->id)
                                                                                    ->value('off_days');

                                                                                $offDays = $employeeOffDays ? json_decode($employeeOffDays, true) : [];

                                                                                $daysInRange = [];
                                                                                if(!empty($fromDate) && !empty($toDate)){
                                                                                    $period = \Carbon\CarbonPeriod::create($fromDate, $toDate);
                                                                                    
                                                                                    foreach ($period as $date) {
                                                                                        $daysInRange[] = $date->format('l');
                                                                                    }
                                                                                }


                                                                                $hasOffDayInRange = !empty(array_intersect($offDays, $daysInRange));   
                                                                                @endphp
                                                                                
                                                                                   
                                                                                 @if($isEligible)
                                                                                
                                                                                <option value="{{ $emp_id->id }}" 
                                                                                    {{ in_array($emp_id->id, $selectedIds) ? 'selected' : '' }} 
                                                                                    {{ $onLeave || $hasOffDayInRange || $emp_id->hasNotAvailable($flightDateTime, $emp_id) ? 'disabled' : ''}}
                                                                                >
                                                                                    {{ $employee->name }}
                                                                                    @if($onLeave)
                                                                                        - (On Leave)
                                                                                    @elseif($hasOffDayInRange)
                                                                                        - (Day Off)
                                                                                    @endif
                                                                                    @elseif($emp_id->hasNotAvailable($flightDateTime, $emp_id))
                                                                                        - (Not Available)
                                                                                    @endif
                                                                                </option>
                                                                                @endif
                                                                            @endforeach
                                                                        </select> 
                                                                      
                                                                    </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col d-none">
                                                                    <div
                                                                        class="staffBtns d-flex text-end">
                                                                        <button type="button"
                                                                            class="button bg-transparent border-0 ms-1">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                viewBox="0 0 24 24"
                                                                                class="icon clonestaff" style="cursor:pointer;">
                                                                                <path
                                                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                                                    stroke-width="1.5">
                                                                                </path>
                                                                                <path d="M8 12H16"
                                                                                    stroke-width="1.5">
                                                                                </path>
                                                                                <path d="M12 16V8"
                                                                                    stroke-width="1.5">
                                                                                </path>
                                                                            </svg>
                                                                        </button>
                                                                        <div
                                                                            class="button bg-transparent border-0 removeButtonstaff">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                viewBox="0 0 24 24"
                                                                                class="iconMinus" style="display: none; cursor:pointer;"">
                                                                                <path stroke-linecap="round"
                                                                                    stroke-linejoin="round"
                                                                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                                            </svg>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-7"></div>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-4 col-sm-6 p-0">
                                                            <div class="row">
                                                                <div class="col pe-0 ps-5">
                                                                    <p
                                                                        class="no-padding staffTime mt-2 h-6px">
                                                                        Start Time
                                                                        <span
                                                                            class="label label-warning-slaStaff default-label-staff">SLA</span>
                                                                    </p>
                                                                </div>
                                                                <div class="col-6 d-flex mb-2">
                                                                    <input type="text"
                                                                        id="start_time_sla"
                                                                        name="start_time_sla[]"
                                                                        value="{{ $timeIn }}"
                                                                        autocomplete="off"
                                                                        class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col pe-0 ps-5">
                                                                    <p
                                                                        class="no-padding staffTime mt-1 h-6px">
                                                                        Start Time
                                                                        <span
                                                                            class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                                                    </p>
                                                                </div>
                                                                <div class="col-6 d-flex">
                                                                    <div class="no-padding">
                                                                        <input type="text"
                                                                            id="start_time_pln"
                                                                            name="start_time_pln[]"
                                                                            value="{{ $timePlnIn }}"
                                                                            autocomplete="off"
                                                                            class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                                                    </div>
                                                                    <a id=""
                                                                        class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton copy_sla_start_time">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            fill="none"
                                                                            viewBox="0 0 24 24"
                                                                            stroke-width="1.5"
                                                                            stroke="currentColor"
                                                                            class="w-6 h-6 h-20px copy_sla_start_time">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                            </path>
                                                                        </svg>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col pe-0 ps-5">
                                                                    <p class="no-padding staffTime mt-3">
                                                                        Start Time
                                                                        <span
                                                                            class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                                                    </p>
                                                                </div>
                                                                <div class="col-6 mt-2 d-flex">
                                                                    <div class="no-padding">
                                                                        <input type="text"
                                                                            id="start_time_act"
                                                                            name="start_time_act[]"
                                                                            value="{{ $timeActIn }}"
                                                                            autocomplete="off"
                                                                            class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                                                    </div>
                                                                    <a id=""
                                                                        class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton copy_act_start_time">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            fill="none"
                                                                            viewBox="0 0 24 24"
                                                                            stroke-width="1.5"
                                                                            stroke="currentColor"
                                                                            class="w-6 h-6 h-20px copy_act_start_time">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                            </path>
                                                                        </svg>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-4 col-sm-6 p-0">
                                                            <div class="row">
                                                                <div class="col px-0">
                                                                    <p
                                                                        class="no-padding staffTime mt-1 mb-2 h-6px">
                                                                        Release Time
                                                                        <span
                                                                            class="label label-warning-slaStaff default-label-staff">SLA</span>
                                                                    </p>
                                                                </div>
                                                                <div class="col-6 d-flex mb-2">
                                                                    <input type="text"
                                                                        id="release_time_sla"
                                                                        name="release_time_sla[]"
                                                                        value="{{ $timeOut }}"
                                                                        autocomplete="off"
                                                                        class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col px-0">
                                                                    <p
                                                                        class="no-padding staffTime mt-1 h-6px">
                                                                        Release Time
                                                                        <span
                                                                            class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                                                    </p>
                                                                </div>
                                                                <div class="col-6 d-flex">
                                                                    <div class="no-padding">
                                                                        <input type="text"
                                                                            id="release_time_pln"
                                                                            name="release_time_pln[]"
                                                                            value="{{ $timePlnOut }}"
                                                                            autocomplete="off"
                                                                            class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                                                    </div>
                                                                    <a id=""
                                                                        class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton copy_sla_release_time">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            fill="none"
                                                                            viewBox="0 0 24 24"
                                                                            stroke-width="1.5"
                                                                            stroke="currentColor"
                                                                            class="w-6 h-6 h-20px copy_sla_release_time">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                            </path>
                                                                        </svg>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col px-0">
                                                                    <p class="no-padding staffTime mt-3">
                                                                        Release Time
                                                                        <span
                                                                            class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                                                    </p>
                                                                </div>
                                                                <div class="col-6 d-flex mt-2">
                                                                    <div class="no-padding">
                                                                        <input type="text"
                                                                            id="release_time_act"
                                                                            name="release_time_act[]"
                                                                            value="{{ $timeActOut }}"
                                                                            autocomplete="off"
                                                                            class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                                                    </div>
                                                                    <a id=""
                                                                        class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton copy_act_release_time">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            fill="none"
                                                                            viewBox="0 0 24 24"
                                                                            stroke-width="1.5"
                                                                            stroke="currentColor"
                                                                            class="w-6 h-6 h-20px copy_act_release_time">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                            </path>
                                                                        </svg>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div id="sla-info-container">
                                            <div class="col-sm-12 no-padding sla-info sla-info-template">
                                                <div class="row justify-content-evenly">
                                                    <div class="col-lg-3 col-sm-6 p-0">
                                                        <div class="row">
                                                            <div class="col-3 px-0 py-2">
                                                                <span
                                                                    class="label font-md assigned-service label-warning-ActStaff default-label-staff">
                                                                    {{ $service->service_abbr }}</span>

                                                                <span class="assigned-service-num"></span>
                                                            </div>

                                                            <p class="col-9 my-2 fw-semibold">
                                                                <span
                                                                    class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">
                                                                    {{ $isDeparture ? 'DEP' : ($isArrival ? 'ARR' : 'TA') }}
                                                                </span>
                                                                <span class="sla-staff-required">Required:
                                                                @if($isArrival)
                                                                    {{$services->dep_staff_req }}
                                                                @else
                                                                    {{$services->arr_staff_req}}
                                                                @endif
                                                                    {{-- {{ $isDeparture ? $services->dep_staff_req : ($isArrival ? $services->arr_staff_req : '') }} --}}
                                                                </span>
                                                                <input class="assigned-sla-type"
                                                                    name="t_8" type="hidden"
                                                                    value="a" />
                                                            </p>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-8 p-0">
                                                                <div class="input-group">
                                                                <select name="service_{{ $service->id }}_users[]" multiple class="input rounded multiselect h-20px"
                                                                required>
                                                                        <option value="" disabled>Select
                                                                            Staff</option>
                                                                            @foreach ($employees as $employee)
                                                                                @php
                                                                                $user = \DB::table('users')->where('id',$employee->id)->first();
                                                                               
                                                                                    $userDetails = $employeeDetails->get(
                                                                                        $employee->id,
                                                                                    );
                                                                                    $emp_id = \DB::table(
                                                                                        'hrm_employees',
                                                                                    )
                                                                                        ->where(
                                                                                            'user_id',
                                                                                            $employee->id,
                                                                                        )
                                                                                        ->first();
                                                                                        $isEligible = $flight_details['departure_airport_id'] == $user->airport_id || 
                                                                                        $flight_details['arrival_airport_id'] == $user->airport_id;        
                                                                            
                                                                                    $flightDateTime = \Carbon\Carbon::parse($flight->flight_datetime); // Parse flight datetime
                                                    
                                                                                    // Check if the employee is on leave during the flight datetime
                                                                                    $onLeave = \DB::table('hrm_leaves')
                                                                                        ->where('employee_id', $emp_id->id)
                                                                                        ->where('status', 'approved')
                                                                                        ->where(function ($query) use ($flightDateTime) {
                                                                                            $query->where('start_date', '<=', $flightDateTime)
                                                                                                ->where('end_date', '>=', $flightDateTime); // Check if flight datetime is within leave period
                                                                                        })
                                                                                        ->exists();
                                                                                $employeeOffDays = \DB::table('employee_off_days')
                                                                                    ->where('employee_id', $emp_id->id)
                                                                                    ->value('off_days');

                                                                                $offDays = $employeeOffDays ? json_decode($employeeOffDays, true) : [];
                                                                                
                                                                                $daysInRange = [];
                                                                                
                                                                                if(!empty($froamDate) && !empty($toDate)){
                                                                                    $period = \Carbon\CarbonPeriod::create($fromDate, $toDate);
                                                                                    
                                                                                    foreach ($period as $date) {
                                                                                        $daysInRange[] = $date->format('l');
                                                                                    }
                                                                                }


                                                                                $hasOffDayInRange = !empty(array_intersect($offDays, $daysInRange)); 
                                                                                @endphp
                                                                               
                                                                                 @if($isEligible)
                                                                                <option
                                                                                    value="{{ $emp_id->id }}"
                                                                                    {{ $onLeave || $hasOffDayInRange || $emp_id->hasNotAvailable($flightDateTime, $emp_id) ? 'disabled' : ''}}
                                                                                   >
                                                                                    {{ $employee->name }}
                                                                                    @if($onLeave)
                                                                                    - (On Leave)
                                                                                    @elseif($hasOffDayInRange)
                                                                                        - (Day Off)
                                                                                    @endif
                                                                                    @elseif($emp_id->hasNotAvailable($flightDateTime, $emp_id))
                                                                                        - (Not Available)
                                                                                    @endif
                                                                                </option>
                                                                                @endif
                                                                            @endforeach

                                                                    </select>
                                                                   
                                                                </div>
                                                            </div>
                                                            <div class="col d-none">
                                                                <div class="staffBtns d-flex text-end">
                                                                    <div id=""
                                                                        class="button bg-transparent border-0 ms-1">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            viewBox="0 0 24 24"
                                                                            class="icon clonestaff" style="cursor:pointer;">
                                                                            <path
                                                                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                                                stroke-width="1.5"></path>
                                                                            <path d="M8 12H16"
                                                                                stroke-width="1.5"></path>
                                                                            <path d="M12 16V8"
                                                                                stroke-width="1.5"></path>
                                                                        </svg>

                                                                    </div>
                                                                    <div
                                                                        class="button bg-transparent border-0 removeButtonstaff">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            viewBox="0 0 24 24"
                                                                            class="iconMinus" style="display: none; cursor:pointer;">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                                        </svg>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-7"></div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-4 col-sm-6 p-0">
                                                        <div class="row">
                                                            <div class="col pe-0 ps-5">
                                                                <p
                                                                    class="no-padding staffTime mt-2 h-6px">
                                                                    Start Time
                                                                    <span
                                                                        class="label label-warning-slaStaff default-label-staff">SLA</span>
                                                                </p>
                                                            </div>
                                                            <div class="col-6 d-flex mb-2">
                                                                <input type="text"
                                                                    id="start_time_sla"
                                                                    name="start_time_sla[]"
                                                                    value="{{ $timeIn }}"
                                                                    autocomplete="off"
                                                                    class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col pe-0 ps-5">
                                                                <p
                                                                    class="no-padding staffTime mt-1 h-6px">
                                                                    Start Time
                                                                    <span
                                                                        class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                                                </p>
                                                            </div>
                                                            <div class="col-6 d-flex">
                                                                <div class="no-padding">
                                                                    <input type="text"
                                                                        id="start_time_pln"
                                                                        name="start_time_pln[]"
                                                                        autocomplete="off"
                                                                        class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                                                </div>
                                                                <a id=""
                                                                    class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton copy_sla_start_time">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        fill="none"
                                                                        viewBox="0 0 24 24"
                                                                        stroke-width="1.5"
                                                                        stroke="currentColor"
                                                                        class="w-6 h-6 h-20px copy_sla_start_time">
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round"
                                                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                        </path>
                                                                    </svg>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col pe-0 ps-5">
                                                                <p class="no-padding staffTime mt-3">
                                                                    Start Time
                                                                    <span
                                                                        class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                                                </p>
                                                            </div>
                                                            <div class="col-6 mt-2 d-flex">
                                                                <div class="no-padding">
                                                                    <input type="text"
                                                                        id="start_time_act"
                                                                        name="start_time_act[]"
                                                                        autocomplete="off"
                                                                        class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                                                </div>
                                                                <a id=""
                                                                    class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton copy_act_start_time">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        fill="none"
                                                                        viewBox="0 0 24 24"
                                                                        stroke-width="1.5"
                                                                        stroke="currentColor"
                                                                        class="w-6 h-6 h-20px copy_act_start_time">
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round"
                                                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                        </path>
                                                                    </svg>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-4 col-sm-6 p-0">
                                                        <div class="row">
                                                            <div class="col px-0">
                                                                <p
                                                                    class="no-padding staffTime mt-1 mb-2 h-6px">
                                                                    Release Time
                                                                    <span
                                                                        class="label label-warning-slaStaff default-label-staff">SLA</span>
                                                                </p>
                                                            </div>
                                                            <div class="col-6 d-flex mb-2">
                                                                <input type="text"
                                                                    id="release_time_sla"
                                                                    name="release_time_sla[]"
                                                                    value="{{ $timeOut }}"
                                                                    autocomplete="off"
                                                                    class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col px-0">
                                                                <p
                                                                    class="no-padding staffTime mt-1 h-6px">
                                                                    Release Time
                                                                    <span
                                                                        class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                                                </p>
                                                            </div>
                                                            <div class="col-6 d-flex">
                                                                <div class="no-padding">
                                                                    <input type="text"
                                                                        id="release_time_pln"
                                                                        name="release_time_pln[]"
                                                                        value=""
                                                                        autocomplete="off"
                                                                        class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                                                </div>
                                                                <a id=""
                                                                    class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton copy_sla_release_time">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        fill="none"
                                                                        viewBox="0 0 24 24"
                                                                        stroke-width="1.5"
                                                                        stroke="currentColor"
                                                                        class="w-6 h-6 h-20px copy_sla_release_time">
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round"
                                                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                        </path>
                                                                    </svg>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col px-0">
                                                                <p class="no-padding staffTime mt-3">
                                                                    Release Time
                                                                    <span
                                                                        class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                                                </p>
                                                            </div>
                                                            <div class="col-6 d-flex mt-2">
                                                                <div class="no-padding">
                                                                    <input type="text"
                                                                        id="release_time_act"
                                                                        name="release_time_act[]"
                                                                        autocomplete="off"
                                                                        class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                                                </div>
                                                                <a id=""
                                                                    class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton copy_act_release_time">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        fill="none"
                                                                        viewBox="0 0 24 24"
                                                                        stroke-width="1.5"
                                                                        stroke="currentColor"
                                                                        class="w-6 h-6 h-20px copy_act_release_time">
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round"
                                                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                        </path>
                                                                    </svg>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>


                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            @endforeach
                        </div>
                    <!-- @endif -->
                @endforeach

                </form>
            @endif
        </div>
    </div>
</div>