@php
    use Carbon\Carbon;
    use Carbon\CarbonInterval;
@endphp
<div class="row mt-4">
    <div class="col-lg-4 col-sm-6 d-flex">
        <label class="w-75px">Flights</label>
        <div class="input-group">
            <select autocomplete="off" class="input rounded h-25px">
                <option selected>FRA | Published on: 27/Jan/24 | From: 01/Feb/24 To: 29/Feb/24</option>
                <option>FRA | Published on: 27/Jan/24 | From: 15/Feb/24 To: 29/Feb/24</option>
                <option>FRA | Published on: 22/Jan/24 | From: 01/Feb/24 To: 29/Feb/24</option>
                <option>FRA | Published on: 20/Jan/24 | From: 01/Feb/24 To: 29/Feb/24</option>
            </select>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 d-flex">
        <div class="mt-n2" role="group" aria-label="Basic example">
            <button type="button" class="submitButton submitButton-yellow w-100px">Load
                Flights</button>
            <button type="button" class="submitButton submitButton-green w-100px">Publish</button>
        </div>
    </div>
</div>
<ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
    <li class="nav-item-inner ms-2" role="presentation">
        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
            role="tab" aria-selected="false" href="#StaffListLoad" data-bs-toggle="tab" tabindex="-1">
            Staff List
            <span class="underline"></span>
        </a>
    </li>
    <li class="nav-item-inner ms-2" role="presentation">
        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
            aria-selected="false" href="#FlightsLoad" data-bs-toggle="tab" tabindex="-1">
            Flights
            <span class="underline"></span>
        </a>
    </li>
    <li class="nav-item-inner ms-2" role="presentation">
        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
            aria-selected="false" href="#SettingsLoad" data-bs-toggle="tab" tabindex="-1">
            Settings
            <span class="underline"></span>
        </a>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade  show active" id="StaffListLoad" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive align-top">
            <table class="table tableStandard table-bordered table-hover border-dark mt-2 align-top">
                <thead class="">
                    <tr>
                        <th class="px-5">No</th>
                        <th nowrap="nowrap" class="px-5">Details</th>
                        <th class="w-75">Roster</th>
                    </tr>
                </thead>
                <tbody>

                    @php
                        $i = 1;
                    @endphp
                    @foreach ($groupedRosters as $employeeId => $employeeRosters)
                        @php
                            $employee = \App\Models\HRM\Employee::where('user_id', $employeeId)->first();
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="row">
                                    <div class="col-2">
                                        <div class="darkbluebg text-light mb-1 rounded w-75px">
                                            @php
                                                $roster = $employeeRosters->first()->roster;
                                                $airport_name = \App\Models\Admin\Airport::find($roster->airport_id);
                                            @endphp

                                            {{ $airport_name->iata_code ?? 'N/A' }}
                                        </div>
                                        @if ($employee->user && $employee->user->avatar)
                                            <div class="staff-img d-flex align-items-start">
                                                <img src="{{ $employee->user->avatar }}" height="75px"
                                                    class="align-self-start rounded">
                                            </div>
                                        @else
                                            <div class="staff-img d-flex align-items-start">
                                                <img src="/storage/uploads/avatar/avatar.png" height="75px"
                                                    class="align-self-start rounded">
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-10 d-flex">
                                        <div class="w-175px fs-5">
                                            <p>{{ $employee->first_name }} - {{ $employee->last_name }}</p>
                                            Max Weekly:
                                            <div class="text-warning fw-bold">{{ $employee->max_hours / 4 }}:00</div>
                                            Shifts:
                                            <div class="text-warning fw-bold">3</div>
                                        </div>
                                        <div class="d-flex flex-column align-items-center w-100">
                                            <div class="d-flex">
                                                <div class="w-175px h-50px fs-5">
                                                    Max Monthly:
                                                    <div class="text-warning fw-bold">{{ $employee->max_hours }}:00
                                                    </div>
                                                </div>
                                                <div class="w-125px h-50px fs-5">
                                                    Actual:
                                                    <div class="text-warning fw-bold">00:00</div>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center flex-column mt-3 w-200px">
                                                @php
                                                    $progressPercentage = min(10, ($employee->max_hours / 100) * 4);
                                                @endphp
                                                <div
                                                    class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                    <span>Monthly Progress</span>
                                                    <span>{{ $progressPercentage }}%</span>
                                                </div>
                                                <div class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                    <div class="bg-warning rounded h-8px" role="progressbar"
                                                        style="width: {{ $progressPercentage }}%;"
                                                        aria-valuenow="{{ $progressPercentage }}" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-0">
                                <div class="data-table table-responsive align-middle">

                                    <table
                                        class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">

                                        <thead>
                                            <thead>
                                                <tr>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">No</th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Shift</th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Start Time
                                                    </th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">End Time
                                                    </th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Duration
                                                    </th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Rest Time
                                                    </th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Overlap
                                                        Time
                                                    </th>
                                                    <th colspan="3" class="text-center">Setting (Hrs)</th>
                                                </tr>
                                                <tr>
                                                    <th nowrap="nowrap" class="px-5">Max</th>
                                                    <th nowrap="nowrap" class="px-5">Min</th>
                                                    <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                                </tr>
                                            </thead>

                                            @php
                                                $employeeRostersGrouped = $employeeRosters->groupBy(function ($item) {
                                                    $service = \DB::table('airline_sla_services')->find(
                                                        $item->service->service_id,
                                                    );
                                                    $flight = \App\Models\Admin\Flight::find($item->service->flight_id);
                                                    $flightsArrivalTime =
                                                        $service && $service->arrival_service == 1
                                                            ? \Carbon\Carbon::parse($flight->scheduled_arrival_time)
                                                            : \Carbon\Carbon::parse($flight->scheduled_departure_time);
                                                    return $flightsArrivalTime->format('Y-m-d');
                                                });

                                                $index = 0;
                                                $totalDurationMinutes = 0;
                                            @endphp


                                            @foreach ($employeeRostersGrouped as $date => $rosters)
                                                @php
                                                    $index++;
                                                    $totalDurationMinutes = 0;
                                                    $service = \DB::table('airline_sla_services')->find(
                                                        $rosters->first()->service->service_id,
                                                    );
                                                    $flight = \App\Models\Admin\Flight::find(
                                                        $rosters->first()->service->flight_id,
                                                    );

                                                    $flightsArrivalTime =
                                                        $service && $service->arrival_service == 1
                                                            ? Carbon::parse($flight->scheduled_arrival_time)
                                                            : Carbon::parse($flight->scheduled_departure_time);

                                                    $depReportTime = intval($service->dep_report_time);
                                                    $depReleaseTime = intval($service->dep_release_time);

                                                    $depReportInterval = CarbonInterval::minutes($depReportTime);

                                                    $startTime = $flightsArrivalTime->copy()->sub($depReportInterval);

                                                    $endTime =
                                                        $depReleaseTime && $depReleaseTime != 0
                                                            ? $flightsArrivalTime->copy()->addMinutes($depReleaseTime)
                                                            : $flightsArrivalTime;

                                                    $durationDifference =
                                                        $endTime && $startTime
                                                            ? $endTime->diff($startTime)->format('%H:%I')
                                                            : 'N/A';

                                                    $formattedStartTime = $startTime
                                                        ? $startTime->format('j-M-y H:i')
                                                        : 'N/A';
                                                    $formattedEndTime = $endTime
                                                        ? $endTime->format('j-M-y H:i')
                                                        : 'N/A';

                                                    if ($durationDifference != 'N/A') {
                                                        [$hours, $minutes] = explode(':', $durationDifference);
                                                        $totalDurationMinutes += $hours * 60 + $minutes;
                                                    }

                                                    $totalHours = floor($totalDurationMinutes / 60);
                                                    $totalMinutes = $totalDurationMinutes % 60;
                                                    $totalDurationFormatted = sprintf(
                                                        '%02d:%02d',
                                                        $totalHours,
                                                        $totalMinutes,
                                                    );

                                                    $service_sla = \DB::table('services')
                                                        ->where('id', $rosters->first()->service->service_id)
                                                        ->first();
                                                @endphp
                                                @php
                                                    $services = [];
                                                    $totalDurationMinutes = 0;

                                                    foreach ($rosters as $roster) {
                                                        $service = \DB::table('airline_sla_services')->find(
                                                            $roster->service->service_id,
                                                        );
                                                        $flight = \App\Models\Admin\Flight::find(
                                                            $roster->service->flight_id,
                                                        );
                                                        $departure_airport = \App\Models\Admin\Airport::find(
                                                            $flight->departure_airport_id,
                                                        );
                                                        $arrival_airport = \App\Models\Admin\Airport::find(
                                                            $flight->arrival_airport_id,
                                                        );
                                                        $service_sla = \DB::table('services')
                                                            ->where('id', $roster->service->service_id)
                                                            ->first();
                                                        $flightsArrivalTime =
                                                            $service && $service->arrival_service == 1
                                                                ? \Carbon\Carbon::parse($flight->scheduled_arrival_time)
                                                                : \Carbon\Carbon::parse(
                                                                    $flight->scheduled_departure_time,
                                                                );

                                                        $depReportTime = intval($service->dep_report_time);
                                                        $depReleaseTime = intval($service->dep_release_time);
                                                        $depReportInterval = CarbonInterval::minutes($depReportTime);

                                                        $startTime = $flightsArrivalTime
                                                            ->copy()
                                                            ->sub($depReportInterval);
                                                        $endTime =
                                                            $depReleaseTime && $depReleaseTime != 0
                                                                ? $flightsArrivalTime
                                                                    ->copy()
                                                                    ->addMinutes($depReleaseTime)
                                                                : $flightsArrivalTime;

                                                        $durationDifference =
                                                            $startTime && $endTime
                                                                ? $endTime->diff($startTime)->format('%H:%I')
                                                                : 'N/A';

                                                        $formattedStartTime = $startTime
                                                            ? $startTime->format('j-M-y H:i')
                                                            : 'N/A';
                                                        $formattedEndTime = $endTime
                                                            ? $endTime->format('j-M-y H:i')
                                                            : 'N/A';

                                                        if ($durationDifference != 'N/A') {
                                                            [$hours, $minutes] = explode(':', $durationDifference);
                                                            $totalDurationMinutes += $hours * 60 + $minutes;
                                                        }
                                                        $services[] = [
                                                            'start_datetime' => $startTime,
                                                            'end_datetime' => $endTime,
                                                        ];
                                                    }

                                                    $totalHours = floor($totalDurationMinutes / 60);
                                                    $totalMinutes = $totalDurationMinutes % 60;
                                                    $totalDurationFormatted = sprintf(
                                                        '%02d:%02d',
                                                        $totalHours,
                                                        $totalMinutes,
                                                    );

                                                    $totalMinutes24Hours = 24 * 60; // 1440 minutes
                                                    $remainingMinutes = $totalMinutes24Hours - $totalDurationMinutes;

                                                    $remainingHours = floor($remainingMinutes / 60);
                                                    $remainingMinutes = $remainingMinutes % 60;
                                                    $remainingDurationFormatted = sprintf(
                                                        '%02d:%02d',
                                                        $remainingHours,
                                                        $remainingMinutes,
                                                    );
                                                    // $totalTimeSpent = calculateTotalTimeSpent($services);
                                                    // usort($services, function ($a, $b) {
                                                    //     return $a['start_datetime']->lt($b['start_datetime']) ? -1 : 1;
                                                    // });

                                                    // $totalTimeSpent = [];
                                                    // $lastEndTime = \Carbon\Carbon::createFromTimestamp(0);

                                                    // foreach ($services as $index => $service) {
                                                    //     $start = $service['start_datetime'];
                                                    //     $end = $service['end_datetime'];

                                                    //     // Ensure no overlap by adjusting the start time
                                                    //     if ($lastEndTime !== null && $start->lt($lastEndTime)) {
                                                    //         $start = $lastEndTime;
                                                    //     }

                                                    //     // Calculate time spent only if the adjusted start time is before the end time
                                                    //     if ($start->lt($end)) {
                                                    //         $minutesSpent = $start->diffInMinutes($end);
                                                    //     } else {
                                                    //         $minutesSpent = 0;
                                                    //     }

                                                    //     $hours = floor($minutesSpent / 60);
                                                    //     $minutes = $minutesSpent % 60;
                                                    //     $totalTimeSpent[$index] = sprintf(
                                                    //         '%02d:%02d',
                                                    //         $hours,
                                                    //         $minutes,
                                                    //     );

                                                    //     // Update the last end time for the next iteration
                                                    //     $lastEndTime = $end->gt($lastEndTime) ? $end : $lastEndTime;
                                                    // }

                                                    usort($services, function ($a, $b) {
                                                        return $a['start_datetime']->lt($b['start_datetime']) ? -1 : 1;
                                                    });

                                                    $totalTimeSpentMinutes = 0;
                                                    $lastEndTime = Carbon::createFromTimestamp(0);

                                                    foreach ($services as $service) {
                                                        $start = $service['start_datetime'];
                                                        $end = $service['end_datetime'];

                                                        // Ensure no overlap by adjusting the start time
                                                        if ($lastEndTime !== null && $start->lt($lastEndTime)) {
                                                            $start = $lastEndTime;
                                                        }

                                                        // Calculate time spent only if the adjusted start time is before the end time
                                                        if ($start->lt($end)) {
                                                            $totalTimeSpentMinutes += $start->diffInMinutes($end);
                                                        }

                                                        // Update the last end time for the next iteration
                                                        $lastEndTime = $end->gt($lastEndTime) ? $end : $lastEndTime;
                                                    }

                                                    // Total minutes in 24 hours
                                                    $totalMinutes24Hours = 24 * 60; // 1440 minutes
                                                    $remainingMinutes = $totalMinutes24Hours - $totalTimeSpentMinutes;

                                                    // Format the remaining time
                                                    $remainingHours = floor($remainingMinutes / 60);
                                                    $remainingMinutes = $remainingMinutes % 60;
                                                    $remainingTimeFormatted = sprintf(
                                                        '%02d:%02d',
                                                        $remainingHours,
                                                        $remainingMinutes,
                                                    );

                                                @endphp

                                                {{-- var_dump( $totalTimeSpent[0]); --}}

                                                <tr data-bs-toggle="collapse"
                                                    data-bs-target="#collapse_{{ $date }}_{{ $index }}"
                                                    aria-expanded="false"
                                                    aria-controls="collapse_{{ $date }}_{{ $index }}">
                                                    <td>{{ $index }}</td>
                                                    <td>
                                                        <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                    </td>
                                                    <td class="text-nowrap">{{ $formattedStartTime }}</td>
                                                    <td class="text-nowrap">{{ $formattedEndTime }}</td>
                                                    <td>{{ $totalDurationFormatted }}</td>
                                                    <td> 
                                                        {{-- {{ $remainingDurationFormatted }} --}}
                                                        {{ $remainingTimeFormatted}}
                                                    </td>
                                                    <td>
                                                        
                                                        {{ sprintf('%02d:%02d', floor($totalTimeSpentMinutes / 60), $totalTimeSpentMinutes % 60) }} 
                                                       
                                                       
                                                    </td>
                                                    <td>{{ $rosters->first()->roster->max_hours ?? '0' }}</td>
                                                    <td>{{ $rosters->first()->roster->min_hours ?? '0' }}</td>
                                                    <td>{{ $rosters->first()->roster->min_res_time ?? '0' }}</td>
                                                </tr>

                                                <tr class="collapse"
                                                    id="collapse_{{ $date }}_{{ $index }}">
                                                    <td colspan="10">
                                                        <div class="p-3">
                                                            <table
                                                                class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                <thead>
                                                                    <tr>

                                                                        <th>No</th>
                                                                        <th>Flight Number</th>
                                                                        <th>Sector</th>
                                                                        <th>Departure Arrival</th>
                                                                        <th>Service</th>
                                                                        <th>Report Time</th>
                                                                        <th>Release Time</th>
                                                                        <th>Duration</th>

                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($rosters as $roster)
                                                                        @php
                                                                            $service = \DB::table(
                                                                                'airline_sla_services',
                                                                            )->find($roster->service->service_id);

                                                                            $flight = \App\Models\Admin\Flight::find(
                                                                                $roster->service->flight_id,
                                                                            );
                                                                            $departure_airport = \App\Models\Admin\Airport::find(
                                                                                $flight->departure_airport_id,
                                                                            );
                                                                            $arrival_airport = \App\Models\Admin\Airport::find(
                                                                                $flight->arrival_airport_id,
                                                                            );
                                                                            $service_sla = \DB::table('services')
                                                                                ->where(
                                                                                    'id',
                                                                                    $roster->service->service_id,
                                                                                )
                                                                                ->first();
                                                                            $flightsArrivalTime =
                                                                                $service &&
                                                                                $service->arrival_service == 1
                                                                                    ? \Carbon\Carbon::parse(
                                                                                        $flight->scheduled_arrival_time,
                                                                                    )
                                                                                    : \Carbon\Carbon::parse(
                                                                                        $flight->scheduled_departure_time,
                                                                                    );
                                                                            $depReportTime = intval(
                                                                                $service->dep_report_time,
                                                                            );
                                                                            $depReleaseTime = intval(
                                                                                $service->dep_release_time,
                                                                            );
                                                                            $depReportInterval = CarbonInterval::minutes(
                                                                                $depReportTime,
                                                                            );
                                                                            $startTime = $flightsArrivalTime
                                                                                ->copy()
                                                                                ->sub($depReportInterval);
                                                                            $endTime =
                                                                                $depReleaseTime && $depReleaseTime != 0
                                                                                    ? $flightsArrivalTime
                                                                                        ->copy()
                                                                                        ->addMinutes($depReleaseTime)
                                                                                    : $flightsArrivalTime;
                                                                            $durationDifference =
                                                                                $startTime && $endTime
                                                                                    ? $endTime
                                                                                        ->diff($startTime)
                                                                                        ->format('%H:%I')
                                                                                    : 'N/A';
                                                                            $formattedStartTime = $startTime
                                                                                ? $startTime->format('j-M-y H:i')
                                                                                : 'N/A';
                                                                            $formattedEndTime = $endTime
                                                                                ? $endTime->format('j-M-y H:i')
                                                                                : 'N/A';
                                                                        @endphp

                                                                        <tr>
                                                                            <td>{{ $loop->iteration }}</td>
                                                                            <td>{{ $flight->flight_info ?? 'N/A' }}
                                                                            </td>
                                                                            <td class="text-nowrap">
                                                                                {{ $departure_airport->iata_code ?? 'N/A' }}
                                                                                -
                                                                                {{ $arrival_airport->iata_code ?? 'N/A' }}
                                                                            </td>
                                                                            <td style="display: ruby-text;">
                                                                                {{ $flightsArrivalTime->format('d M y H:i') }}
                                                                                @if ($service->arrival_service == 1)
                                                                                    <div
                                                                                        class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                                                                        STA</div>
                                                                                @else
                                                                                    <div
                                                                                        class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                                                                        STD </div>
                                                                                @endif

                                                                            </td>
                                                                            <td>{{ $service->abbr ?? 'N/A' }}</td>
                                                                            <td>{{ $formattedStartTime }}</td>
                                                                            <td>{{ $formattedEndTime }}</td>
                                                                            <td>{{ $durationDifference }}</td>

                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </thead>
                                    </table>

                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>


        </div>
    </div>
    <div class="tab-pane fade  " id="FlightsLoad" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive align-top">
            @include('pages.apps.hr-module.staff-roaster.partial.flights')

        </div>
    </div>
    <div class="tab-pane fade  " id="SettingsLoad" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="table-responsive">
            <table class="table tableStandard my-2">
                <thead>
                    <tr>
                        <td>
                            <h3>General Settings</h3>
                        </td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Staff Assignment</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>Max Hours</td>
                        <td>10</td>
                    </tr>
                    <tr>
                        <td>Min Hours</td>
                        <td>3</td>
                    </tr>
                    <tr>
                        <td>Min Rest Time</td>
                        <td>10.5</td>
                    </tr>
                    <tr>
                        <td>Airport License Check</td>
                        <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16">
                                <path
                                    d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                </path>
                            </svg></td>
                    </tr>
                    <tr>
                        <td>Airline License Check</td>
                        <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16">
                                <path
                                    d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                </path>
                            </svg></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="table-responsive">
            <table class="table tableStandard my-2">
                <thead>
                    <tr>
                        <td>
                            <h3>Manual Staff Assignment</h3>
                        </td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                1. Flight</div>
                        </td>
                        <td>A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                    </tr>
                    <tr>
                        <td>Services Assigned</td>
                        <td>Staff Assigned</td>
                    </tr>
                    <tr>
                        <td>1) TKGT</td>
                        <td>1) FRA-Mahesh Gur</td>
                    </tr>
                    <tr>
                        <td>1) TKGT-T</td>
                        <td>1) FRA-Lingou Ratatouille</td>
                    </tr>
                    <tr>
                        <td>
                            <div class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                2. Flight</div>
                        </td>
                        <td>A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                    </tr>
                    <tr>
                        <td>Services Assigned</td>
                        <td>Staff Assigned</td>
                    </tr>
                    <tr>
                        <td>1) TKGT</td>
                        <td>1) FRA-Mahesh Gur</td>
                    </tr>
                    <tr>
                        <td>1) TKGT-T</td>
                        <td>1) FRA-Lingou Ratatouille</td>
                    </tr>
                    <tr>
                        <td>
                            <div class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                3. Flight</div>
                        </td>
                        <td>A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                    </tr>
                    <tr>
                        <td>Services Assigned</td>
                        <td>Staff Assigned</td>
                    </tr>
                    <tr>
                        <td>1) TKGT</td>
                        <td>1) FRA-Mahesh Gur</td>
                    </tr>
                    <tr>
                        <td>
                            <div class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                4. Flight</div>
                        </td>
                        <td>A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                    </tr>
                    <tr>
                        <td>Services Assigned</td>
                        <td>Staff Assigned</td>
                    </tr>
                    <tr>
                        <td>1) TKGT</td>
                        <td>1) FRA-Mahesh Gur</td>
                    </tr>
                    <tr>
                        <td>1) TKGT-T</td>
                        <td>1) FRA-Lingou Ratatouille</td>
                    </tr>
                    <tr>
                        <td>
                            <div class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                5. Flight</div>
                        </td>
                        <td>A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                    </tr>
                    <tr>
                        <td>Services Assigned</td>
                        <td>Staff Assigned</td>
                    </tr>
                    <tr>
                        <td>1) TKGT-T</td>
                        <td>1) FRA-Lingou Ratatouille</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        $(document).ready(function() {
            $(".toggleTable").hide();
            $(".toggleRow").click(function() {
                $(this).closest('tr').next().find('.toggleTable').slideToggle(500);
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            // Use Bootstrap's collapse functionality and jQuery for managing the open state
            const collapseElements = document.querySelectorAll('[data-bs-toggle="collapse"]');

            collapseElements.forEach(element => {
                element.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-bs-target');
                    const targetElement = document.querySelector(targetId);

                    // Collapse all other elements
                    collapseElements.forEach(el => {
                        const elTargetId = el.getAttribute('data-bs-target');
                        if (elTargetId !== targetId) {
                            const elTargetElement = document.querySelector(elTargetId);
                            if (elTargetElement.classList.contains('show')) {
                                elTargetElement.classList.remove('show');
                            }
                        }
                    });

                    // Toggle the current element
                    targetElement.classList.toggle('show');
                });
            });
        });
    </script>
@endpush
