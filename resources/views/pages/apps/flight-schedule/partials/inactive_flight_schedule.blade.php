<table class="table dataTable no-footer mt-4 align-middle tableStandard"
    id="kt_table_handling_inactive_flights_schedules">

    <thead class="text-center">
        <tr class="align-middle">
            <th class="px-5" rowspan="2">No</th>
            <th class="px-5" class="align-middle text-center w-150px" rowspan="2">Template</th>
            <th class="px-5" rowspan="2">Airline</th>
            <th class="px-5" rowspan="2">IATA</th>
            <th class="px-5" rowspan="2">ICAO</th>
            <th class="px-5" rowspan="2">Flights</th>
            <th class="px-5" colspan="2">Period</th>
            <th class="px-5" rowspan="2">Created</th>
            <th class="px-5" colspan="2">Last Updated
            </th>
            <th class="px-5" rowspan="2">Status</th>
            <th class="px-5" rowspan="2">Actions</th>
        </tr>
        <tr>
            <th class="px-5">From</th>
            <th class="px-5">To </th>
            <th class="px-5">User</th>
            <th class="px-5">Date</th>
        </tr>
    </thead>
    <tbody>
    </tbody>
</table>
@push('scripts')
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(document).on("click", "#inactiveFlightSchedule", function() {
                if ($.fn.DataTable.isDataTable('#kt_table_handling_inactive_flights_schedules')) {
                    $('#kt_table_handling_inactive_flights_schedules').DataTable().destroy();
                }

                Operatortables = $('#kt_table_handling_inactive_flights_schedules').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true,
                    reportName: "Active Flight Schedule",
                    ajax: {
                        url: "{{ route('occ.flightSchedule') }}",
                        type: "GET",
                        data: function(d) {
                            d.status = "Pending";
                            d.filter_status = $('[name="filter_status"]').val();
                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            searchable: false,
                            sortable: false,
                            class: 'fw-bold'
                        },
                        {
                            data: 'template_name',
                            class: 'text-nowrap text-start px-3'
                        },
                        {
                            data: 'picture',
                            class: ' px-3'
                        },
                        {
                            data: 'iata'
                        },
                        {
                            data: 'icao'
                        },
                        {
                            data: 'flights_count'
                        },
                        {
                            data: 'from_date',
                            class: 'text-nowrap px-3'
                        },
                        {
                            data: 'to_date',
                            class: 'text-nowrap px-3'
                        },
                        {
                            data: 'created_at',
                            class: 'text-nowrap px-3'
                        },
                        {
                            data: 'user',
                            class: 'text-nowrap px-3'
                        },
                        {
                            data: 'updated_at',
                            class: 'text-nowrap px-3'
                        },
                        {
                            data: 'status',
                            class: 'text-nowrap px-3'
                        },
                        {
                            data: 'actions'
                        },
                    ]
                });

                $('.btn-filter-reset, .btn-filter-apply').on('click', function(e) {
                    const btn = $(e.currentTarget);
                    const filter_status = $('[name="filter_status"]');

                    if (btn.is('.btn-filter-apply')) {
                        Operatortables.settings()[0].ajax.data.filter_status = filter_status.val();
                    }

                    if (btn.is('.btn-filter-reset')) {
                        Operatortables.settings()[0].ajax.data.filter_status = 'Y';
                        filter_status.eq(1).prop('selected', true);
                    }

                    Operatortables.ajax.reload();
                });
            });

            $(document).on('click', '.activeSchedule', function() {
                if (confirm("Are you sure?")) {


                    $.ajax({
                        type: 'POST',
                        url: "{{ route('occ.flightScheduleChangeStatus') }}",
                        data: {
                            'id': $(this).attr('data-id'),
                            'status': 'Active',
                        },
                        success: function(data) {
                            if (data.status == false) {
                                toastr.error(data.message);
                            } else {
                                toastr.success(data.message);
                                Operatortables.ajax.reload();
                            }
                        }
                    });
                }
            });
        });
    </script>
@endpush
