{{--@php--}}
{{--    $leaveData = [];--}}
{{--    $previousBalances = []; // Track carry forward per leave type--}}

{{--    foreach ($leaves as $leave) {--}}
{{--        $year = \Carbon\Carbon::parse($leave->created_at)->format('Y');--}}
{{--        $leaveType = $leave->leave_type_id;--}}

{{--        // Ensure there's a previous balance for this leave type--}}
{{--        if (!isset($previousBalances[$leaveType])) {--}}
{{--            $previousBalances[$leaveType] = 0;--}}
{{--        }--}}

{{--        // Initialize year and leave type if not already set--}}
{{--        if (!isset($leaveData[$year][$leaveType])) {--}}
{{--            $leaveData[$year][$leaveType] = [--}}
{{--                'year' => $year,--}}
{{--                'entitlement' => $leave->leaveType->days,--}}
{{--                'leave_type' => $leave->leaveType->title,--}}
{{--                'pending' => 0,--}}
{{--                'used' => 0,--}}
{{--                'carry_forward' => $previousBalances[$leaveType], // Carry forward from previous year--}}
{{--                'balance' => 0,--}}
{{--            ];--}}
{{--        }--}}

{{--        // Update pending and used leave counts--}}
{{--        if ($leave->status == 'Approved') {--}}
{{--            $leaveData[$year][$leaveType]['used'] += $leave->total_leave_days;--}}
{{--        } else {--}}
{{--            $leaveData[$year][$leaveType]['pending'] += $leave->total_leave_days;--}}
{{--        }--}}

{{--        // Calculate current balance including carry forward--}}
{{--        $leaveData[$year][$leaveType]['balance'] =--}}
{{--            $leaveData[$year][$leaveType]['entitlement']--}}
{{--            - $leaveData[$year][$leaveType]['used']--}}
{{--            + $leaveData[$year][$leaveType]['carry_forward'];--}}

{{--        // Store this year's balance to be used as carry forward next year--}}
{{--        $previousBalances[$leaveType] = $leaveData[$year][$leaveType]['balance'];--}}
{{--    }--}}
{{--@endphp--}}

<div class="card-body pt-2">
    <div class="row">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table tableStandard" id="entitlementTable">
                    <thead>
                    <tr>
                        <th class="px-4 py-1">{{ __('Year') }}</th>
                        <th class="px-4 py-1">{{ __('Entitlement (Days)') }}</th>
                        <th class="px-4 py-1">{{ __('Leave Type') }}</th>
                        <th class="px-4 py-1">{{ __('Pending (Days)') }}</th>
                        <th class="px-4 py-1">{{ __('Used (Days)') }}</th>
                        <th class="px-4 py-1">{{ __('Balance (Days)') }}</th>
                    </tr>
                    </thead>
                    <tbody>
{{--                    @foreach ($leaveData as $year => $types)--}}
{{--                        @foreach ($types as $type)--}}
{{--                            <tr>--}}
{{--                                <td>{{ $type['year'] }}</td>--}}
{{--                                <td>{{ $type['entitlement'] }}</td>--}}
{{--                                <td>{{ $type['leave_type'] }}</td>--}}
{{--                                <td>{{ $type['pending'] }}</td>--}}
{{--                                <td>{{ $type['used'] }}</td>--}}
{{--                                <td>{{ $type['balance'] }}</td>--}}
{{--                            </tr>--}}
{{--                        @endforeach--}}
{{--                    @endforeach--}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {

        var entitlementTable;

        $(document).on('click','#entitlementTab',function(){
            initializeEntitlementDataTable();
        });

        function initializeEntitlementDataTable() {
            if ($.fn.DataTable.isDataTable('#entitlementTable')) {
                $('#entitlementTable').DataTable().destroy();
            }

            entitlementTable=  $('#entitlementTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                dom: 'lfrtip',
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                fixedHeader: true,
                ajax: "{{ url('leave-entitlement-data') }}",
                columns: [
                    { data: 'year', name: 'year' },
                    { data: 'entitlement', name: 'entitlement' },
                    { data: 'leave_type', name: 'leave_type' },
                    { data: 'pending', name: 'pending' },
                    { data: 'used', name: 'used' },
                    { data: 'balance', name: 'balance' }
                ],
                order: [[0, 'desc']]
            });
        }

    });

</script>
