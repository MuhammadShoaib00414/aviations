
<div class="data-table table-responsive  ">
    <table class="table tableStandard table-bordered border-dark mt-0 align-middle staffListTable" id="terminateStaffTable">
        <thead class="text-center">
        <tr>
            <th style="line-height:2" class="text-dark px-3">No</th>
            <th style="line-height:2" class="text-dark px-5">Picture</th>
            <th style="line-height:2" class="text-dark px-5" nowrap="nowrap">First Name</th>
            <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Last Name</th>
            <th style="line-height:2" class="text-dark px-5">Location</th>
            <th style="line-height:2" class="text-dark px-5">Station</th>
            <th style="line-height:2" class="text-dark px-5">Company</th>
            <th style="line-height:2" class="text-dark px-5">Department</th>
            <th style="line-height:2" class="text-dark px-5">Position</th>
            <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Staff No</th>
            <th style="line-height:2" class="text-dark px-5">Email</th>
            <th style="line-height:2" class="text-dark px-5">DOJ</th>
            <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Min Hrs</th>
            <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Max Hrs</th>
            <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Annual Leave</th>
            <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Date Of Termination</th>
            <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Reason</th>

        </tr>

        </thead>
        <tbody>

        </tbody>
    </table>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            var terminateStaffTable

            $(document).on('click', '#terminateStaffTab', function () {
                initializeTerminateStaffDataTable();
            });

            function initializeTerminateStaffDataTable() {
                if ($.fn.DataTable.isDataTable('#terminateStaffTable')) {
                    $('#terminateStaffTable').DataTable().destroy();
                }
                terminateStaffTable = $('#terminateStaffTable').DataTable({
                    processing: true,
                    searching: true,
                    enableExport: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    fixedColumns: {
                        leftColumns: 2
                    },
                    scrollX: true,

                    ajax: {
                        url: "{{ url('get-terminateStaff-data') }}",
                        type: "GET",
                    },
                    columns: [
                         { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                        { data: 'picture', name: 'picture', orderable: false, searchable: false },
                        { data: 'first_name', name: 'first_name' },
                        { data: 'last_name', name: 'last_name' },
                        { data: 'branch_id', name: 'branch_id' },
                        { data: 'station', name: 'station' },
                        { data: 'company', name: 'company' },
                        { data: 'department', name: 'department' },
                        { data: 'position', name: 'position' },
                        { data: 'staff_no', name: 'staff_no' },
                        { data: 'email', name: 'email' },
                        { data: 'company_doj', name: 'company_doj' },
                        { data: 'min_hours', name: 'min_hours' },
                        { data: 'max_hours', name: 'max_hours' },
                        { data: 'annual_leave', name: 'annual_leave' },
                        { data: 'terminated_at', name: 'terminated_at', orderable: false, searchable: false },
                        { data: 'reasonTermination', name: 'reasonTermination', orderable: false, searchable: false }
                    ],
                    order: [[1, 'asc']],
                });
            }

        });
    </script>
@endpush
