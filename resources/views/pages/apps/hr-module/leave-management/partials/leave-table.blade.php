@if ($data['periodType'] == 'monthly')
    <table class="table dataTable no-footer mt-4 tableStandard" id="LeaveTable">
        <thead class="h-25px">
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
@elseif ($data['periodType'] == 'weekly')
    <table class="table dataTable no-footer mt-4 tableStandard" id="LeaveTable">
        <thead class="h-25px">
            <tr>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">No</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Employee</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Station</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Department</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Position</th>

                @php
                    $month = $data['periodData'];
                    $types = $data['leaveTypes'];

                @endphp

                @foreach ($month as $mon => $weeks)
                    <th colspan="{{ count($weeks) }}" class="text-center align-middle text-nowrap px-2">
                        {{ $mon }}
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
                @foreach ($month as $mon => $weeks)
                    @foreach ($weeks as $wee)
                        <th class="text-center align-middle text-nowrap px-2">
                            {{ $wee['week'] }}
                        </th>
                    @endforeach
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

                    @foreach ($leaveData['date_wise_leaves'] as $weekKey => $leaveTypes)
                        <td class="text-center">
                            @if (empty($leaveTypes))
                            @elseif (is_array($leaveTypes) && count($leaveTypes) === 1)
                                @php
                                    $type = $leaveTypes[0];
                                    $dates = $leaveData['weekly_details'][$weekKey][$type]['dates'] ?? [];
                                    usort($dates, function ($a, $b) {
                                        return strtotime($a) - strtotime($b);
                                    });
                                    $tooltipText = !empty($dates)
                                        ? implode(
                                            ', ',
                                            array_map(fn($date) => \Carbon\Carbon::parse($date)->format('d M'), $dates),
                                        )
                                        : 'No Dates';

                                @endphp
                                @if (!is_null($type))
                                    @php
                                        $leaveColor =
                                            $leaveData['leave_type_stats'][$type]['color'] ?? 'rgb(0, 136, 255)';
                                        $isPending = false;

                                        foreach ($leaveData['leaveStatus'] as $leave) {
                                            [$weekStartStr, $weekEndStr] = explode('|', $weekKey);
                                            $weekStart = \Carbon\Carbon::parse(trim($weekStartStr));
                                            $weekEnd = \Carbon\Carbon::parse(trim($weekEndStr));

                                            $leaveStart = \Carbon\Carbon::parse($leave['start_date']);
                                            $leaveEnd = \Carbon\Carbon::parse($leave['end_date']);

                                            if (
                                                $leave['status'] == 'Pending' &&
                                                $leaveStart->lte($weekEnd) &&
                                                $leaveEnd->gte($weekStart) &&
                                                $leaveData['leave_type_stats'][$type]['title'] == $leave['type']
                                            ) {
                                                $isPending = true;
                                                break;
                                            }
                                        }

                                        if ($isPending) {
                                            $leaveColor = 'red';
                                        }
                                    @endphp
                                    <div data-bs-toggle="tooltip" data-bs-placement="top"
                                        data-bs-title="{{ $tooltipText }}" class="w-20px h-20px"
                                        style="background-color: {{ $leaveColor }}"></div>
                                @endif
                            @elseif (is_array($leaveTypes) && count($leaveTypes) > 1)
                                <div style="display: flex; justify-content: center; gap: 2px; width: 35px;">
                                    @foreach ($leaveTypes as $type)
                                        @php
                                            $dates = $leaveData['weekly_details'][$weekKey][$type]['dates'] ?? [];
                                            usort($dates, function ($a, $b) {
                                                return strtotime($a) - strtotime($b);
                                            });
                                            $tooltipText = !empty($dates)
                                                ? implode(
                                                    ', ',
                                                    array_map(
                                                        fn($date) => \Carbon\Carbon::parse($date)->format('d M'),
                                                        $dates,
                                                    ),
                                                )
                                                : 'No Dates';

                                        @endphp
                                        @if (!is_null($type))
                                            @php
                                                $leaveColor =
                                                    $leaveData['leave_type_stats'][$type]['color'] ??
                                                    'rgb(0, 136, 255)';
                                                $isPending = false;

                                                foreach ($leaveData['leaveStatus'] as $leave) {
                                                    [$weekStartStr, $weekEndStr] = explode('|', $weekKey);
                                                    $weekStart = \Carbon\Carbon::parse(trim($weekStartStr));
                                                    $weekEnd = \Carbon\Carbon::parse(trim($weekEndStr));

                                                    $leaveStart = \Carbon\Carbon::parse($leave['start_date']);
                                                    $leaveEnd = \Carbon\Carbon::parse($leave['end_date']);

                                                    if (
                                                        $leave['status'] == 'Pending' &&
                                                        $leaveStart->lte($weekEnd) &&
                                                        $leaveEnd->gte($weekStart) &&
                                                        $leaveData['leave_type_stats'][$type]['title'] == $leave['type']
                                                    ) {
                                                        $isPending = true;
                                                        break;
                                                    }
                                                }

                                                if ($isPending) {
                                                    $leaveColor = 'red';
                                                }
                                            @endphp
                                            <div data-bs-toggle="tooltip" data-bs-placement="top"
                                                data-bs-title="{{ $tooltipText }}" class="w-20px h-20px"
                                                style="background-color: {{ $leaveColor }}">
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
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
                @php
                    $count++;
                @endphp
            @endforeach
        </tbody>
    </table>
@elseif ($data['periodType'] == 'yearly')
    <table class="table dataTable no-footer mt-4 tableStandard" id="LeaveTable">
        <thead class="h-25px">
            <tr>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">No</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Employee</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Station</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Department</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Position</th>

                @php
                    $month = $data['periodData'];
                    $types = $data['leaveTypes'];
                @endphp

                @foreach ($month as $mon => $weeks)
                    <th class="text-center align-middle text-nowrap px-2">
                        {{ $mon }}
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
            <tr style="display: none;">
                @foreach ($month as $mon => $weeks)
                    <th></th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php
                $leavesData = $data['leavesData']['report_data'];
                $status = $data['status'];
                $leaveTypesArr = $data['leavesData']['leave_types'];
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

                    @foreach ($leaveData['date_wise_leaves'] as $monthKey => $leaveTypes)
                        <td class="text-center">
                            @if (!empty($leaveTypes))
                                @php
                                    $leaveTypesCollection = collect($leaveTypes);
                                    $leaveTypeDays = [];
                                    foreach ($leaveTypes['leave_types'] as $typeId => $data) {
                                        $typeName = is_array($leaveTypesArr)
                                            ? $leaveTypesArr[$typeId] ?? 'Unknown'
                                            : $leaveTypesArr->get($typeId) ?? 'Unknown';

                                        $leaveTypeDays[] = "$typeName {$data['days']}";
                                    }
                                    $tooltipText = implode(' / ', $leaveTypeDays);
                                @endphp
                                <div data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-title="{{ $tooltipText }}" class="w-35px h-25px">
                                    {{ $leaveTypes['total_days'] }}</div>
                            @endif
                        </td>
                    @endforeach



                    @foreach ($leaveData['leave_type_stats'] as $typeId => $stats)
                        <td class="text-center">{{ $stats['used_days'] }}</td>
                    @endforeach

                    @if ($status == 'approved-pending')
                        <td class="text-center">{{ $leaveData['totalPendingLeaves'] }}</td>
                    @endif
                    <td class="text-center">{{ $leaveData['total_remaining_days'] }}</td>
                </tr>
                @php
                    $count++;
                @endphp
            @endforeach
        </tbody>
    </table>
@endif
