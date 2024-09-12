<div class="card-body pt-2">
    <div class="data-table table-responsive align-middle">
        {{-- <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
            <thead class="text-center">
            <tr>
                <th class="text-nowrap ">No</th>
                <th class="text-nowrap px-5">Date</th>
                <th class="text-nowrap px-5">Station</th>
                <th class="text-nowrap px-5">Service</th>
                <th class="text-nowrap px-2">PLN Start Time</th>
                <th class="text-nowrap px-2">ACT Start Time</th>
                <th class="text-nowrap px-2">PLN End time</th>
                <th class="text-nowrap px-2">ACT End time</th>
                <th class="text-nowrap px-2">PNL Duration</th>
                <th class="text-nowrap px-2">ACT Duration</th>
                <th class="text-nowrap px-5">Time In</th>
                <th class="text-nowrap px-5">Time Out</th>
            </tr>
            </thead>
            <tbody>

            @foreach($attendances as  $attendance)
                @php

                    $roster_service_employee =  \App\Models\HRM\RosterServiceClient::
                    where('roster_id', $attendance->roster_id)->
                    where('employee_id', $attendance->employee_id)->first();
                     $plannedDuration = $roster_service_employee && $roster_service_employee->time_in && $roster_service_employee->time_out
                         ? \Carbon\Carbon::parse($roster_service_employee->time_in)->diff(\Carbon\Carbon::parse($roster_service_employee->time_out))->format('%H hours %I minutes')
                         : 'N/A';
                     $actualDuration = $roster_service_employee && $roster_service_employee->actual_time_in && $roster_service_employee->actual_time_out
                         ? \Carbon\Carbon::parse($roster_service_employee->actual_time_in)->diff(\Carbon\Carbon::parse($roster_service_employee->actual_time_out))->format('%H hours %I minutes')
                         : 'N/A';
                @endphp
                <tr>
                    <td rowspan="2">{{ $loop->iteration }}</td>
                    <td rowspan="2">{{ $attendance->date ?? 'N/A' }}</td>
                    <td rowspan="2">{{ $attendance->airline->icao ?? 'N/A' }}</td>
                    <td>CKIN</td>
                    <td>{{ date('H:i', strtotime($roster_service_employee->time_in)) }}</td>
                    <td>{{ date('H:i', strtotime($roster_service_employee->actual_time_in)) }}</td>
                    <td>{{ date('H:i', strtotime($roster_service_employee->time_out)) }}</td>
                    <td>{{ date('H:i', strtotime($roster_service_employee->actual_time_out)) }}</td>
                    <td>{{ $plannedDuration }}</td>
                    <td>{{ $actualDuration }}</td>
                    <td rowspan="2">{{ date('H:i', strtotime($attendance->time_in)) }}</td>
                    <td rowspan="2">{{ date('H:i', strtotime($attendance->time_out)) }}</td>
                </tr>
            @endforeach



            </tbody>
        </table> --}}
        <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
            <thead class="text-center">
                <tr>
                    <th class="text-nowrap ">No</th>
                    <th class="text-nowrap px-5">Date</th>
                    <th class="text-nowrap px-5">Station</th>
                    <th class="text-nowrap px-5">Service</th>
                    <th class="text-nowrap px-2">PLN Start Time</th>
                    <th class="text-nowrap px-2">ACT Start Time</th>
                    <th class="text-nowrap px-2">PLN End time</th>
                    <th class="text-nowrap px-2">ACT End time</th>
                    <th class="text-nowrap px-2">PNL Duration</th>
                    <th class="text-nowrap px-2">ACT Duration</th>
                    <th class="text-nowrap px-5">Time In</th>
                    <th class="text-nowrap px-5">Time Out</th>
                </tr>
            </thead>
            <tbody>

                <tr>
                    <td rowspan="3">1</td>
                    <td rowspan="3">2024-02-26</td>
                    <td rowspan="3">FRA</td>
                    <td>CKIN</td>
                    <td>06:29</td>
                    <td>12:30</td>
                    <td>06:29</td>
                    <td>12:30</td>
                    <td>08</td>
                    <td>07</td>
                    <td rowspan="3">08:00</td>
                    <td rowspan="3">15:45</td>
                </tr>
                <tr>
                    <td>TRC</td>
                   <td>01:29</td>
                    <td>15:30</td>
                    <td>19:29</td>
                    <td>13:10</td>
                </tr>
                <tr>
                    <td>GATE</td>
                   <td>06:29</td>
                    <td>12:30</td>
                    <td>06:29</td>
                    <td>12:30</td>
                </tr>
                <tr>
                    <td rowspan="3">1</td>
                    <td rowspan="3">2024-02-26</td>
                    <td rowspan="3">FRA</td>
                    <td>CKIN</td>
                    <td>06:29</td>
                    <td>12:30</td>
                    <td>06:29</td>
                    <td>12:30</td>
                    <td>08</td>
                    <td>07</td>
                    <td rowspan="3">08:00</td>
                    <td rowspan="3">15:45</td>
                </tr>
                <tr>
                    <td>TRC</td>
                   <td>01:29</td>
                    <td>15:30</td>
                    <td>19:29</td>
                    <td>13:10</td>
                </tr>
                <tr>
                    <td>GATE</td>
                   <td>06:29</td>
                    <td>12:30</td>
                    <td>06:29</td>
                    <td>12:30</td>
                </tr>
                <tr>
                    <td rowspan="2">1</td>
                    <td rowspan="2">2024-02-26</td>
                    <td rowspan="2">FRA</td>
                    <td>CKIN</td>
                    <td>06:29</td>
                    <td>12:30</td>
                    <td>06:29</td>
                    <td>12:30</td>
                    <td>08</td>
                    <td>07</td>
                    <td rowspan="2">08:00</td>
                    <td rowspan="2">15:45</td>
                </tr>
                <tr>
                    <td>GATE</td>
                   <td>06:29</td>
                    <td>12:30</td>
                    <td>06:29</td>
                    <td>12:30</td>
                </tr>
                <tr>
                    <td rowspan="2">1</td>
                    <td rowspan="2">2024-02-26</td>
                    <td rowspan="2">FRA</td>
                    <td>CKIN</td>
                    <td>06:29</td>
                    <td>12:30</td>
                    <td>06:29</td>
                    <td>12:30</td>
                    <td>08</td>
                    <td>07</td>
                    <td rowspan="2">08:00</td>
                    <td rowspan="2">15:45</td>
                </tr>
                <tr>
                    <td>GATE</td>
                   <td>06:29</td>
                    <td>12:30</td>
                    <td>06:29</td>
                    <td>12:30</td>
                </tr>
                <tr>
                    <td rowspan="1">1</td>
                    <td rowspan="1">2024-02-26</td>
                    <td rowspan="1">FRA</td>
                    <td>CKIN</td>
                    <td>06:29</td>
                    <td>12:30</td>
                    <td>06:29</td>
                    <td>12:30</td>
                    <td>08</td>
                    <td>07</td>
                    <td rowspan="1">08:00</td>
                    <td rowspan="1">15:45</td>
                </tr>
                <tr>
                    <td rowspan="3">1</td>
                    <td rowspan="3">2024-02-26</td>
                    <td rowspan="3">FRA</td>
                    <td>CKIN</td>
                    <td>06:29</td>
                    <td>12:30</td>
                    <td>06:29</td>
                    <td>12:30</td>
                    <td>08</td>
                    <td>07</td>
                    <td rowspan="3">08:00</td>
                    <td rowspan="3">15:45</td>
                </tr>
                <tr>
                    <td>TRC</td>
                   <td>01:29</td>
                    <td>15:30</td>
                    <td>19:29</td>
                    <td>13:10</td>
                </tr>
                <tr>
                    <td>GATE</td>
                   <td>06:29</td>
                    <td>12:30</td>
                    <td>06:29</td>
                    <td>12:30</td>
                </tr>
                <tr>
                    <td rowspan="2">1</td>
                    <td rowspan="2">2024-02-26</td>
                    <td rowspan="2">FRA</td>
                    <td>CKIN</td>
                    <td>06:29</td>
                    <td>12:30</td>
                    <td>06:29</td>
                    <td>12:30</td>
                    <td>08</td>
                    <td>07</td>
                    <td rowspan="2">08:00</td>
                    <td rowspan="2">15:45</td>
                </tr>
                <tr>
                    <td>GATE</td>
                   <td>06:29</td>
                    <td>12:30</td>
                    <td>06:29</td>
                    <td>12:30</td>
                </tr>
                <tr>
                    <td rowspan="3">1</td>
                    <td rowspan="3">2024-02-26</td>
                    <td rowspan="3">FRA</td>
                    <td>CKIN</td>
                    <td>06:29</td>
                    <td>12:30</td>
                    <td>06:29</td>
                    <td>12:30</td>
                    <td>08</td>
                    <td>07</td>
                    <td rowspan="3">08:00</td>
                    <td rowspan="3">15:45</td>
                </tr>
                <tr>
                    <td>TRC</td>
                   <td>01:29</td>
                    <td>15:30</td>
                    <td>19:29</td>
                    <td>13:10</td>
                </tr>
                <tr>
                    <td>GATE</td>
                   <td>06:29</td>
                    <td>12:30</td>
                    <td>06:29</td>
                    <td>12:30</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
