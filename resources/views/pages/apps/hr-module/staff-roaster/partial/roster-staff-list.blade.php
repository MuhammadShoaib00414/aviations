@php
    use Carbon\Carbon;
    use Carbon\CarbonInterval;
@endphp
<table class="table tableStandards table-bordered border-dark align-middle mb-0" >
    <thead class="h-20px">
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
    $flightsArrivalTime = null;

    if ($flight) {
    $flightsArrivalTime =
    $service && $service->arrival_service == 1
    ? \Carbon\Carbon::parse($flight->scheduled_arrival_time)
    : \Carbon\Carbon::parse($flight->scheduled_departure_time);
    } else {
    // Default to current date if flight not found
    $flightsArrivalTime = \Carbon\Carbon::now();
    }

    return $flightsArrivalTime->format('Y-m-d');
    });

    $totalDurationMinutes = 0;
    @endphp

    @php
    $indexData = 1;
    @endphp
    @foreach ($employeeRostersGrouped as $date => $rosters)
    @php
    $services = [];
    $totalDurationMinutes = 0;

    foreach ($rosters as $roster) {
    $timeIn = Carbon::parse($roster->time_in);
    $timeOut = Carbon::parse($roster->time_out);

    // Get the difference in hours and minutes
    $diffInHoursAndMinutes = $timeOut->diff($timeIn)->format('%h:%i');

    $service = \DB::table('airline_sla_services')->find(
    $roster->service->service_id,
    );
    $flight = \App\Models\Admin\Flight::find(
    $roster->service->flight_id,
    );
    $departure_airport = \App\Models\Admin\Airport::find(
    $flight?->departure_airport_id,
    );
    $arrival_airport = \App\Models\Admin\Airport::find(
    $flight?->arrival_airport_id,
    );
    $service_sla = \DB::table('services')
    ->where('id', $roster->service->service_id)
    ->first();
    $flightsArrivalTime =
    $service && $service->arrival_service == 1
    ? \Carbon\Carbon::parse($flight?->sta)
    : \Carbon\Carbon::parse($flight?->std);

    $depReportTime = $service ? intval($service->dep_report_time) : 0;
    $depReleaseTime = $service ? intval($service->dep_release_time) : 0;
    $depReportInterval = CarbonInterval::minutes($depReportTime);

    $startTime = $flightsArrivalTime->copy()->sub($depReportInterval);
    $endTime =
    $depReleaseTime && $depReleaseTime != 0
    ? $flightsArrivalTime->copy()->addMinutes($depReleaseTime)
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

    // Total hours in a day
    $totalHoursInDay = Carbon::createFromTime(24, 0); // 24 hours, 00 minutes

    // Assuming $diffInHoursAndMinutes = '1:15'
    [$hours, $minutes] = explode(':', $diffInHoursAndMinutes); // Separate hours and minutes

    // Convert $diffInHoursAndMinutes to Carbon object
    $diffTime = Carbon::createFromTime($hours, $minutes);

    // Subtract the time difference from 24 hours
    $remainingTime = $totalHoursInDay
    ->subHours($diffTime->hour)
    ->subMinutes($diffTime->minute);

    // Format the remaining time as "H:i" (hours:minutes)
    $remainingHoursAndMinutes = $remainingTime->format('H:i');

    // Now, format the remaining hours and minutes (since elapsedHours is in whole hours, minutes will be 0)

    @endphp



    {{-- var_dump( $totalTimeSpent[0]); --}}

    <tr data-bs-toggle="collapse" data-bs-target="#collapse_{{ $date }}_{{ $employeeId }}" aria-expanded="false"
        aria-controls="collapse_{{ $date }}_{{ $employeeId }}">
        <td style="padding: 3px 8px!important;" class=" text-center">
            {{ $indexData }}</td>
        <td style="padding: 3px 8px!important;">
            <div class="deleteBtn rounded py-1 lh-lg w-75px text-center">Night</div>
        </td>
        <td style="padding: 3px 8px!important;" class="text-nowrap">

            {{ \Carbon\Carbon::parse($roster->time_in)->format('Y-m-d H:i') }}

        </td>
        <td style="padding: 3px 8px!important;" class="text-nowrap">

            {{ \Carbon\Carbon::parse($roster->time_out)->format('Y-m-d H:i') }}
        </td>
        <td style="padding: 3px 8px!important;">
            {{ $diffInHoursAndMinutes }}</td>
        <td style="padding: 3px 8px!important;">
            {{-- {{ $remainingDurationFormatted }} --}}
            {{ $remainingHoursAndMinutes }}
        </td>
        <td style="padding: 3px 8px!important;">

            {{ sprintf('%02d:%02d', floor($totalTimeSpentMinutes / 60), $totalTimeSpentMinutes % 60) }}


        </td>
        <td style="padding: 3px 8px!important;">
            {{ $rosters->first()->roster->max_hours ?? '0' }}</td>
        <td style="padding: 3px 8px!important;">
            {{ $rosters->first()->roster->min_hours ?? '0' }}</td>
        <td style="padding: 3px 8px!important;">
            {{ $rosters->first()->roster->min_res_time ?? '0' }}</td>
    </tr>
    @php
    $indexData++;
    @endphp

    @endforeach
    </thead>
</table>
