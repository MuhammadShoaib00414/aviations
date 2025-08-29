<table class="table dataTable no-footer mt-4 tableStandard" id="attendanceTable">
    <thead>
        <tr>
            <th class="text-center align-middle text-nowrap px-5">No</th>
            <th class="text-center align-middle text-nowrap px-5">Date</th>
            <th class="text-center align-middle text-nowrap px-5">Day</th>
            <th class="text-center align-middle text-nowrap px-5">Staff Name</th>
            <th class="text-center align-middle text-nowrap px-5">Station</th>
            <th class="text-center align-middle text-nowrap px-5">Clock In</th>
            <th class="text-center align-middle text-nowrap px-5">Clock Out</th>
            <th class="text-center align-middle text-nowrap px-5">Total Hours</th>
            <th class="text-center align-middle text-nowrap px-5">Created By
            <th class="text-center align-middle text-nowrap px-5">Created At</th>
            <th class="text-center align-middle text-nowrap px-5">Updated By</th>
            <th class="text-center align-middle text-nowrap px-5">Updated At</th>
            <th class="text-center align-middle text-nowrap px-5">Attendance Info</th>
            <th class="text-center align-middle text-nowrap px-5">Action</th>
        </tr>
    </thead>
    <tbody>
        @php
            $employeeGroups = $attendances->flatten()->groupBy('employee_id');
            $currentCounter = 1;
        @endphp

        @foreach ($employeeGroups as $employeeId => $employeeAttendances)
            @php
                //            $employeeName = $employeeAttendances->first()->employee->name ?? '-';

                $employee = $employeeAttendances->first()->employee ?? null;

                $employeeName = $employee
                    ? '<a href="' .
                        route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) .
                        '" target="_blank">' .
                        e($employee->name) .
                        '</a>'
                    : '-';
                $employeeTotal = 0;

                // Regroup by date for this employee
                $dateGroups = $employeeAttendances->groupBy('date');
            @endphp

            @foreach ($dateGroups as $date => $dateAttendances)
                @php
                    $dayName = date('l', strtotime($date));
                    $groupCount = $dateAttendances->count();
                @endphp

                @foreach ($dateAttendances as $index => $attendance)
                    @php
                        $hours = 0;
                        if ($attendance->time_in && $attendance->time_out) {
                            $hours = (strtotime($attendance->time_out) - strtotime($attendance->time_in)) / 3600;
                            $employeeTotal += $hours;
                        }
                    @endphp
                    <tr>
                        @if ($index === 0)
                            <td rowspan="{{ $groupCount }}">{{ $currentCounter }}</td>
                            <td rowspan="{{ $groupCount }}">{{ $date }}</td>
                            <td rowspan="{{ $groupCount }}">{{ $dayName }}</td>
                        @else
                            <!-- Hidden cells for DataTables to maintain column count -->
                            <td style="display:none;"></td>
                            <td style="display:none;"></td>
                            <td style="display:none;"></td>
                        @endif
                        <td>{!! $employeeName !!}</td>
                        {{--                    <td>{{ $employeeName }}</td> --}}
                        <td>{{ $attendance->station->iata_code ?? 'FRA' }}</td>
                        <td>{{ $attendance->time_in ?? '' }}</td>
                        <td>{{ $attendance->time_out ?? '' }}</td>
                        <td>{{ number_format($hours, 2) }}</td>
                        <td>
                            @php
                                $emp = \App\Models\HRM\Employee::where('user_id', $attendance->created_by)->first();
                                $empName = $emp ? $emp->name : '';
                            @endphp

                            {{ $empName ?? '' }}
                        </td>
                        <td>{{ $attendance->created_by_time ? \Carbon\Carbon::parse($attendance->created_by_time)->format('Y-m-d H:i') : '' }}</td>
                        <td>
                            @php
                                $emp = \App\Models\HRM\Employee::where('user_id', $attendance->updated_by)->first();
                                $empName = $emp ? $emp->name : '';
                            @endphp
                            {{ $empName }}</td>
                        <td>{{ $attendance->updated_by_time ? \Carbon\Carbon::parse($attendance->updated_by_time)->format('Y-m-d H:i') : '' }}</td>
                        <td class="text-center">
                            <button class="attendance-info-btn outline-0 border-0 bg-transparent"
                                data-id="{{ $attendance->id }}">
                                <i class="fa-solid fa-circle-info mt-3" style="color: rgb(71, 69, 69) !important"></i>
                            </button>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                @can('Attendance Edit')
                                    <button class="editBtn editAttendanceBtn rounded-start w-45px"
                                        data-id="{{ $attendance->id }}">Edit</button>
                                @endcan
                                @can('Attendance Delete')
                                    <button class="deleteBtn delAttendanceBtn rounded-end w-45px"
                                        data-id="{{ $attendance->id }}">Delete</button>
                                @endcan

                            </div>
                        </td>
                    </tr>
                @endforeach

                @php $currentCounter++; @endphp
            @endforeach

            <!-- Employee Total row after each employee's records -->
            <tr class="summary-row">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td class="totalTd text-light oceanBg"></td>
                <td class="totalTd text-center text-light oceanBg">{{ $employee?->name }} Total</td>
                <td class="totalTd text-light oceanBg">{{ number_format($employeeTotal, 2) }}</td>
                <td class="totalTd  text-light oceanBg"></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        @endforeach
    </tbody>
</table>
