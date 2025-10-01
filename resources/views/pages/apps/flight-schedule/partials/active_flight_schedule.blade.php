<div class="row">
    <div class="col-sm-21 mt-1 m-t-1">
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
                    <button class="menu-link px-3 tableExportBtns copyToClipboard1">Copy to
                        Clipboard</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportExcel1">Export to
                        Excel</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportCsv1">Export to
                        CSV</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportPdf1">Export to
                        PDF</button>
                </div>
            </div>
        </div>
    </div>
</div>

<table class="table dataTable no-footer mt-4 align-middle tableStandard"
    id="kt_table_handling_active_flights_schedules">
    <thead class="text-center h-20px">
        <tr class="align-middle">
            <th rowspan="2" class="text-nowrap px-5">No</th>
            <th rowspan="2" class="text-nowrap px-5 text-center">Template</th>
            <th rowspan="2" class="text-nowrap px-5">Airline</th>
            <th rowspan="2" class="text-nowrap px-5">IATA</th>
            <th rowspan="2" class="text-nowrap px-5">ICAO</th>
            <th rowspan="2" class="text-nowrap px-5">Flights</th>
            <th colspan="2" class="text-nowrap text-center px-5">Period</th>
            <th rowspan="2" class="text-nowrap px-5">Created</th>
            <th colspan="2" class="text-nowrap text-center px-5">Last Updated</th>
            <th rowspan="2" class="text-nowrap px-5">Status</th>
            <th rowspan="2" class="text-nowrap px-5">Actions</th>
        </tr>
        <tr>
            <th class="px-5">From</th>
            <th class="px-5">To </th>
            <th class="px-5">User</th>
            <th class="px-5">Time </th>
        </tr>
    </thead>
    <tbody>
    </tbody>
</table>
@push('scripts')
    <script>
        $(window).on('load', function() {
            loadActiveFlightSchedules();
        });

        function loadActiveFlightSchedules() {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_active_flights_schedules')) {
                $('#kt_table_handling_active_flights_schedules').DataTable().destroy();
            }

            Operatortable = $('#kt_table_handling_active_flights_schedules').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_handling_active_flights_schedules').closest(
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
                    url: "{{ route('occ.flightSchedule') }}",
                    type: "GET",
                    data: function(d) {
                        d.status = "Approved";
                        d.filter_status = $('[name="filter_status"]').val();
                    }
                },
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Flight-Schedule-Active-",
                        filename: 'Flight-Schedule-Active-_' + new Date().toISOString()
                            .slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Flight-Schedule-Active-"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Flight-Schedule-Active-",
                        orientation: 'landscape',
                        pageSize: 'A2',
                        customize: (doc) => {
                            doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                            doc.content[1].layout = {
                                hLineWidth: () => 0.5,
                                vLineWidth: () => 0.1,
                                paddingLeft: () => 4,
                                paddingRight: () => 4
                            };
                        }
                    },
                    {
                        extend: 'copyHtml5', // Add Copy Button
                        text: 'Copy to Clipboard', // Customize button text
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    }
                ],
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'template_name',
                    },
                    {
                        data: 'picture',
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
                    },
                    {
                        data: 'to_date',
                    },
                    {
                        data: 'created_at',
                    },
                    {
                        data: 'user',
                    },
                    {
                        data: 'updated_at',
                    },
                    {
                        data: 'status'
                    },
                    {
                        data: 'actions'
                    },
                ],
                "order": [],
                "columnDefs": [{
                    "orderable": true, // Columns sortable hain
                    "sorting": false, // Initial state me sorting off
                }],
            });
            // Export to CSV
            $('.exportCsv1').on('click', function() {
                Operatortable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel1').on('click', function() {
                Operatortable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf1').on('click', function() {
                Operatortable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard1').on('click', function() {
                Operatortable.button('.buttons-copy').trigger();
            });
            $('.btn-filter-reset, .btn-filter-apply').on('click', function(e) {
                const btn = $(e.currentTarget);
                const filter_status = $('[name="filter_status"]');

                if (btn.is('.btn-filter-apply')) {
                    Operatortable.settings()[0].ajax.data.filter_status = filter_status.val();
                }

                if (btn.is('.btn-filter-reset')) {
                    Operatortable.settings()[0].ajax.data.filter_status = 'Y';
                    filter_status.eq(1).prop('selected', true);
                }

                Operatortable.ajax.reload();
            });
        }

        $(document).on('click', '#activeFlightSchedule', function() {
            loadActiveFlightSchedules();
        });
    </script>
@endpush
