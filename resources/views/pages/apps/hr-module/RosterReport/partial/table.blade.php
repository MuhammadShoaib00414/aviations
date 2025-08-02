{{-- @if ($data['periodType'] == 'monthly')
    <table class="table dataTable no-footer mt-4 tableStandard" id="RosterTable">
        <thead class="h-20px">
            <tr>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">No</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Employee</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Station</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Department</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Position</th>

                @php
                    $days = $data['periodData'];
                    $types = $data['leaveTypes'];
                @endphp

                @foreach ($days as $day)
                    <th colspan="1" class="text-center align-middle text-nowrap px-2">
                        {{ \Carbon\Carbon::parse($day['date'])->format('D') }}
                    </th>
                @endforeach

                @if (!empty($types))
                    @foreach ($types as $type)
                        <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-success"
                            style="background-color: {{ $type->color }} !important">
                            {{ ucwords($type->title) }}
                            Days
                        </th>
                    @endforeach
                @endif
                @if ($data['status'] == 'approved-pending')
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-orange text-light"
                        style="background-color: rgb(255, 0, 0) !important">Pending Leaves
                    </th>
                @endif

                <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-orange text-light"
                    style="background-color: rgb(0, 136, 255) !important">Leave Balance
                </th>
            </tr>
            <tr>
                @foreach ($days as $day)
                    <th class="text-center align-middle text-nowrap px-2 w-40px">{{ $day['day'] }}</th>
                @endforeach
            </tr>


        </thead>
        <tbody>
            @php
                $leavesData = $data['leavesData']['report_data'];
                $leaveTypes = $data['leavesData']['leave_types'];

                $count = 1;
            @endphp

            @foreach ($leavesData as $leaveData)
                <tr>
                    <td class="text-center">{{ $count }}</td>
                    <td><a href="{{ route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($leaveData['employee_id'])]) }}"
                            target="_blank"> {{ $leaveData['employee_name'] }} </a></td>
                    <td>{{ $leaveData['station'] }}</td>
                    <td>{{ $leaveData['department'] }}</td>
                    <td>{{ $leaveData['position'] }}</td>
                    @foreach ($leaveData['date_wise_leaves'] as $date => $leaveTypeId)
                        <td class="text-center">
                            @if (!is_null($leaveTypeId))
                                @php
                                    $leaveColor =
                                        $leaveData['leave_type_stats'][$leaveTypeId]['color'] ?? 'rgb(0, 136, 255)';
                                    $isPending = false;
                                    foreach ($leaveData['leaveStatus'] as $leave) {
                                        if (
                                            $leave['status'] == 'Pending' &&
                                            $date >= $leave['start_date'] &&
                                            $date <= $leave['end_date'] &&
                                            $leaveData['leave_type_stats'][$leaveTypeId]['title'] == $leave['type']
                                        ) {
                                            $isPending = true;
                                            break;
                                        }
                                    }

                                    if ($isPending) {
                                        $leaveColor = 'red';
                                    }
                                @endphp
                                <div class="w-20px h-20px" style="background-color: {{ $leaveColor }}"></div>
                            @endif
                        </td>
                    @endforeach

                    @foreach ($leaveData['leave_type_stats'] as $typeId => $stats)
                        <td class="text-center">{{ $stats['used_days'] }}</td>
                    @endforeach
                    @if ($data['status'] == 'approved-pending')
                        <td class="text-center">{{ $leaveData['totalPendingLeaves'] }}</td>
                    @endif
                    <td class="text-center">{{ $leaveData['total_remaining_days'] }}</td>
                </tr>
                @php $count++; @endphp
            @endforeach
        </tbody>
    </table>
@endif --}}

@if ($data['periodType'] == 'monthly')
    <table class="table dataTable no-footer mt-4 tableStandard" id="RosterTable">
        <thead class="h-20px">
            <tr>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">No</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Employee</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Station</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Department</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Position</th>

                @php
                    $days = $data['periodData'];
                    $types = $data['leaveTypes'];
                @endphp

                @foreach ($days as $day)
                    <th colspan="1" class="text-center align-middle text-nowrap px-2">
                        {{ \Carbon\Carbon::parse($day['date'])->format('D') }}
                    </th>
                @endforeach

                <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-orange text-light"
                    style="background-color: rgb(0, 136, 255) !important">Duties Hours
                </th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-orange text-light"
                    style="background-color: #F0A640 !important">Day Offs
                </th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-orange text-light"
                    style="background-color: #E77F7F !important">Leaves
                </th>
                @if ($data['status'] == 'approved-pending')
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-orange text-light"
                        style="background-color: rgb(255, 0, 0) !important">Pending Leaves
                    </th>
                @endif
            </tr>
            <tr>
                @foreach ($days as $day)
                    <th class="text-center align-middle text-nowrap px-2 w-40px">{{ $day['day'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php
                $leavesData = $data['leavesData']['report_data'];
                $leaveTypes = $data['leavesData']['leave_types'];
                $count = 1;
            @endphp

            @foreach ($leavesData as $leaveData)
                <tr>
                    <td class="text-center">{{ $count }}</td>
                    <td><a href="{{ route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($leaveData['employee_id'])]) }}"
                            target="_blank"> {{ $leaveData['employee_name'] }} </a></td>
                    <td>{{ $leaveData['station'] }}</td>
                    <td>{{ $leaveData['department'] }}</td>
                    <td>{{ $leaveData['position'] }}</td>

                    @foreach ($days as $day)
                        @php
                            $dateStr = $day['date'];
                            $dateData = $leaveData['date_wise_data'][$dateStr] ?? null;
                        @endphp

                        <td class="text-center">
                            @if ($dateData)
                                @if ($dateData['is_day_off'])
                                    {{-- Display orange box for off days --}}
                                    <div class="mx-auto"
                                        style="width:60px; height:20px; border-radius:5px; background-color: #F0A640;">
                                        Day Off</div>
                                @elseif($dateData['leave_type'])
                                    {{-- Display leave with appropriate color --}}
                                    @php
                                        $leaveColor =
                                            $leaveData['leave_type_stats'][$dateData['leave_type']]['color'] ??
                                            'rgb(0, 136, 255)';
                                        $leavetitle =
                                            $leaveData['leave_type_stats'][$dateData['leave_type']]['title'] ??
                                            'rgb(0, 136, 255)';
                                        $isPending =
                                            $dateData['leave_status'] &&
                                            strtolower($dateData['leave_status']) == 'pending';
                                    @endphp
                                    <div class="h-20px mx-auto"
                                        style="width: fit-content; padding:8px; border-radius:5px; background-color: {{ $isPending ? 'red' : $leaveColor }};">
                                        <span>{{ $leavetitle }}</span>
                                    </div>
                                @elseif($dateData['has_duty'])
                                    {{-- Display duty timings --}}
                                    <div class="text-xs">
                                        {{ \Carbon\Carbon::parse($dateData['first_duty_start'])->format('H:i') }} -
                                        {{ \Carbon\Carbon::parse($dateData['last_duty_end'])->format('H:i') }}
                                    </div>
                                @else
                                    <div class="text-xs">Unassigned</div>
                                @endif
                            @else
                                {{-- Date not in range --}}
                                <div class="w-20px h-20px mx-auto" style="background-color: lightgray;"></div>
                            @endif
                        </td>
                    @endforeach

                    {{-- Leave type stats columns --}}
                    <td class="text-center font-weight-bold">{{ $leaveData['formatted_duty_time'] }} </td>
                    <td class="text-center font-weight-bold">{{ $leaveData['total_days_off'] }}</td>
                    <td class="text-center font-weight-bold">{{ $leaveData['total_approved_leaves'] }}</td>


                    @if ($data['status'] == 'approved-pending')
                        <td class="text-center">{{ $leaveData['total_pending_leaves'] }}</td>
                    @endif
                </tr>
                @php $count++; @endphp
            @endforeach
        </tbody>
    </table>
@endif
