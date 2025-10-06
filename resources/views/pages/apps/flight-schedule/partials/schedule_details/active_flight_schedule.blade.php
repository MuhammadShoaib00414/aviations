<!-- Delete selected schedule -->
<div class="row">
    <div class="col-sm-5 d-flex mt-2 align-items-center">
        <div class="input-group w-25px">
            <input required="" type="checkbox" name="text" autocomplete="off" class="input rounded h-20px w-20px"
                value="">
        </div>
        <label class="ms-3 mb-0">Select All</label>
        <a>
            <button class="rounded deleteBtn border-0 py-2 px-5 px-lg-4 fw-medium h-30px ms-5">
                Delete Selected Schedule
            </button>
        </a>
    </div>
    <div class="col-sm-7 mt-1 m-t-1">
        <div class="d-flex justify-content-end exportBtns">
            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                data-kt-menu-placement="bottom-end">
                <i class="ki-duotone ki-exit-up fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                Export
            </button>
            <div id="kt_datatable_export_menu"
                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                data-kt-menu="true">
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                        clipboard</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                        Excel</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                        CSV</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                        PDF</a>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end exportBtns mt-2">
            <a href="{{ url('occ/flight-schedule/history/' . $import_flight_schedule->id) }}"
               target="_blank"
               class="btn btn-primary btn-sm btn-filter-apply ms-3 w-75px">
                History
            </a>
        </div>
    </div>
</div>
<!-- Delete selected schedule -->

<div class="data-table table-responsive align-middle">
    <table class="table align-middle dataTable tableStandard" id="kt_table_handling_active_flights_schedules">
        <thead class="text-center h-20px">
            <tr class="align-middle">
                <th nowrap="nowrap" class="px-3" rowspan="2">Sel</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">No</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">FLT No </th>
                <th nowrap="nowrap" class="px-3" rowspan="2">EFF Date</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">End Date</th>
                <th nowrap="nowrap" class="px-3" colspan="7">Days</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">Flights Count</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">Origin</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">DEP Time (UTC)</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">DESTN</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">ARR Time (UTC)</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">A/C Type</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">A/C REGN</th>
                <th colspan="2">Last Updated</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">Action</th>
            </tr>
            <tr class="align-middle">
                <th nowrap="nowrap" class="px-3">M </th>
                <th nowrap="nowrap" class="px-3">T </th>
                <th nowrap="nowrap" class="px-3">W </th>
                <th nowrap="nowrap" class="px-3">T </th>
                <th nowrap="nowrap" class="px-3">F </th>
                <th nowrap="nowrap" class="px-3">S </th>
                <th nowrap="nowrap" class="px-3">S </th>
                <th nowrap="nowrap" class="px-3">User </th>
                <th nowrap="nowrap" class="px-3">Date</th>
            </tr>
        </thead>
        <tbody>

        </tbody>
    </table>
</div>

@push('scripts')
    <script>
        $(window).on('load', function() {
            loadActiveFlightSchedules();
        });

        function loadActiveFlightSchedules() {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_active_flights_schedules')) {
                $('#kt_table_handling_active_flights_schedules').DataTable().destroy();
            }

            Operatortables = $('#kt_table_handling_active_flights_schedules').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_handling_active_flights_schedules')
                        .closest(
                            '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                reportName: "Active Flight Schedule",
                info: true,
                language: {
                    info: "Showing _START_ to _END_ of _TOTAL_ Flights",
                    infoEmpty: "No Flights Available",
                    infoFiltered: "(filtered from _MAX_ total flights)"
                },
                ajax: {
                    url: "{{ route('occ.sinlgeFlightDetails', $import_flight_schedule->id) }}",
                    type: "GET",
                    data: function(d) {
                        // d.status    =   "Approved";
                        // d.filter_status = $('[name="filter_status"]').val();
                    }
                },
                columns: [{
                        data: 'sel',
                        searchable: false,
                        sortable: false,
                        class: 'fw-bold'
                    },
                    {
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: false,
                        class: 'fw-bold'
                    },
                    {
                        data: 'flight_number'
                    },
                    {
                        data: 'from_date'
                    },
                    {
                        data: 'to_date'
                    },
                    {
                        data: 'monday'
                    },
                    {
                        data: 'tuesday'
                    },
                    {
                        data: 'wednesday'
                    },
                    {
                        data: 'thursday'
                    },
                    {
                        data: 'friday'
                    },
                    {
                        data: 'saturday'
                    },
                    {
                        data: 'sunday'
                    },
                    {
                        data: 'flight_count'
                    },
                    {
                        data: 'origin'
                    },
                    {
                        data: 'departure_time'
                    },
                    {
                        data: 'destination'
                    },
                    {
                        data: 'arrival_time'
                    },
                    {
                        data: 'aircraft_type'
                    },
                    {
                        data: 'aircraft'
                    },
                    { data: 'last_updated_user' },
                    { data: 'last_updated_date' },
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
        }

        $(document).on('click', '#activeFlightSchedule', function() {
            loadActiveFlightSchedules();
        });
    </script>
@endpush
