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
                    style="background-color: #F0A640 !important">Days Off
                </th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-orange text-light"
                    style="background-color: #FFC700 !important">Not Available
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
                                @if ($dateData['is_day_off'] && $dateData['is_holiday'])
                                    {{-- Display orange box for off days --}}
                                    <div class="mx-auto w-85px"
                                        style="width:60px; height:20px; border-radius:5px; background-color: #F0A640;padding-top:1px">
                                        Public Holiday</div>
                                @elseif ($dateData['is_day_off'])
                                    {{-- Display orange box for off days --}}
                                    <div class="mx-auto w-85px"
                                        style="width:60px; height:20px; border-radius:5px; background-color: #F0A640;padding-top:1px">
                                        Day Off</div>
                                @elseif ($dateData['not_available'])
                                    <div class="mx-auto w-85px"
                                        style="width:60px; height:20px; border-radius:5px; background-color: #FFC700;padding-top:1px">
                                        Not Available</div>
                                @elseif ($dateData['partial_available'])
                                    <div class="mx-auto w-85px"
                                        style="width:60px; height:20px; border-radius:5px; background-color: #FFC700;padding-top:1px">
                                        Not Available</div>        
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
                                    <div class="h-20px mx-auto w-85px"
                                        style="width: fit-content; padding:1px 8px; border-radius:5px; background-color: {{ $isPending ? 'red' : $leaveColor }};">
                                        <span>{{ $leavetitle }}</span>
                                    </div>
                                @elseif($dateData['has_duty'])
                                    @php
                                        $timeInHours = $dateData['daily_duty_hours'];
                                        $hours = floor($timeInHours);
                                        $minutes = round(($timeInHours - $hours) * 60);
                                        $formattedTime =
                                            ($hours ? $hours . ' hr ' : '') . ($minutes ? $minutes . ' min' : '');
                                    @endphp
                                    {{-- Display duty timings --}}
                                    <div class="text-xs">
                                        {{ \Carbon\Carbon::parse($dateData['first_duty_start'])->format('H:i') }} -
                                        {{ \Carbon\Carbon::parse($dateData['last_duty_end'])->format('H:i') }}
                                    </div>
                                    <div class="text-xs">{{ $formattedTime }}</div>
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
                    <td class="text-center font-weight-bold">{{ $leaveData['total_not_available'] }}</td>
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
