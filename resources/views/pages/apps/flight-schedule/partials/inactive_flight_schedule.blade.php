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
                    <button class="menu-link px-3 tableExportBtns copyToClipboard12">Copy to
                        Clipboard</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportExcel12">Export to
                        Excel</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportCsv12">Export to
                        CSV</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportPdf12">Export to
                        PDF</button>
                </div>
            </div>
        </div>
    </div>
</div>

<table class="table dataTable no-footer mt-4 align-middle tableStandard"
    id="kt_table_handling_inactive_flights_schedules">

    <thead class="text-center h-20px">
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
                    initComplete: function() {
                        const $tableWrapper = $('#kt_table_handling_inactive_flights_schedules')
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
                        url: "{{ route('occ.flightSchedule') }}",
                        type: "GET",
                        data: function(d) {
                            d.status = "Pending";
                            d.filter_status = $('[name="filter_status"]').val();
                        }
                    },
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Flight-Schedule-Inactive-",
                            filename: 'Flight-Schedule-Inactive-_' + new Date().toISOString()
                                .slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Flight-Schedule-Inactive-"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Flight-Schedule-Inactive-",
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
                    ],
                //      drawCallback: function(settings) {
                //     var table = this.api();
                //     table.column(1, {
                //         order: 'applied'
                //     }).nodes().each(function(cell, i) {
                //         cell.innerHTML = i + 1;
                //     });
                // }
                });
                // Export to CSV
                $('.exportCsv12').on('click', function() {
                    Operatortables.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel12').on('click', function() {
                    Operatortables.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf12').on('click', function() {
                    Operatortables.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard12').on('click', function() {
                    Operatortables.button('.buttons-copy').trigger();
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
                                loadActiveFlightSchedules();
                            }
                        }
                    });
                }
            });

        });
    </script>
@endpush
