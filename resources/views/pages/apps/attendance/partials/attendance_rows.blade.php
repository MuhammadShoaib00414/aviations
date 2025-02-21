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
        <th class="text-center align-middle text-nowrap px-5">Updated By</th>
        <th class="text-center align-middle text-nowrap px-5">Updated At</th>
        <th class="text-center align-middle text-nowrap px-5">Attendance Info</th>
        <th class="text-center align-middle text-nowrap px-5">Action</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($attendances as $groupKey => $attendanceGroup)
        @php
            $first = $attendanceGroup->first();
            $rowspan = $attendanceGroup->count();
        @endphp

        @foreach ($attendanceGroup as $index => $attendance)
            <tr>
                @if ($index === 0)
                    <td rowspan="{{ $rowspan }}">{{ $loop->parent->index + 1 }}</td>
                    <td rowspan="{{ $rowspan }}">{{ $first->date }}</td>
                    <td rowspan="{{ $rowspan }}">{{ date('l', strtotime($first->date)) }}</td>
                @endif
                <td>{{ $attendance->employee->name ?? 'N/A' }}</td>
                <td>FRA</td>
                <td>{{ $attendance->time_in ?? 'N/A' }}</td>
                <td>{{ $attendance->time_out ?? 'N/A' }}</td>
                <td>
                    @if ($attendance->time_in && $attendance->time_out)
                        {{ number_format((strtotime($attendance->time_out) - strtotime($attendance->time_in)) / 3600, 2) }}
                    @else
                        N/A
                    @endif
                </td>
                <td>Ali</td>
                <td>{{ $attendance->updated_at }}</td>
                <td class="text-center">
                    <button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent">
                        <i class="fa-solid fa-circle-info mt-3" style="color: rgb(71, 69, 69) !important"></i>
                    </button>
                </td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm" role="group">

                            <button class="editBtn rounded-start w-45px h-20px">Edit</button>


                            <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>

                    </div>
                </td>
            </tr>
        @endforeach
    @endforeach
    </tbody>
</table>
