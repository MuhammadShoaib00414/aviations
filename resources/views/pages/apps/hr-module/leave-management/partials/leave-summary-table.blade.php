<table class="table dataTable no-footer mt-4 tableStandard" id="LeaveSummaryTable">
    <thead class="h-25px">
        <tr>
            <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
            <th class="text-center align-middle text-nowrap px-3">Leave Type</th>
            @if (!empty($periodData))
                @foreach ($periodData as $data)
                    <th class="text-center align-middle text-nowrap px-3">{{ $data['label'] }}</th>
                @endforeach
                <th class="text-center align-middle text-nowrap px-3">Total Leaves</th>
            @endif

        </tr>
    </thead>
    <tbody>
    <tbody>
        @php
            $count = 1;
        @endphp
        @if (!empty($leaveData['data']))
            @foreach ($leaveData['data'] as $leave)
                @php
                    $leaveType = $leave['leave_type'];
                    $totalLeave = $leave['total_leaves'];
                    $values = collect($leave)->except('leave_type')->map(fn($v) => $v ?? 0)->values()->toArray();

                @endphp

                <tr>
                    <td>{{ $count }}</td>
                    <td>{{ $leaveType }}</td>
                    @foreach ($values as $val)
                        <td>{{ $val }}</td>
                    @endforeach

                </tr>
                @php
                    $count++;
                @endphp
            @endforeach

        @endif
    </tbody>
</table>
