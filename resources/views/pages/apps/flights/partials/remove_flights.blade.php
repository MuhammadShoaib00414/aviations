<div class="add-search row align-items-center mt-md-1">
    <div class="row mt-2 pe-0">
        <div class="col-sm-7 ps-lg-10 d-flex align-items-center">
            <input
                class=" border border-1 border-black me-0 select-all-checkbox h-15px w-15px selectAllCheckbox Remove-selectAllCheckbox"
                flight-for="Remove" type="checkbox" id="selectRemoveAllCheckbox" aria-label="Select All">
            <label class="fs-5 mt-n2" for="selectRemoveAllCheckbox">Select All</label>
            <button type="button" class="blueBtn rounded h-30px fs-7 py-1 restoreFlightMultiple ms-15"
                action-from="Remove">Restore selected flights</button>
            <button type="button" class="deleteBtn rounded h-30px fs-7 py-1 removeFlightMultiple ms-4"
                action-from="Remove">Cancel selected flights</button>
        </div>
        <div class="col-sm-5 mt-1 m-t-1 pe-0">
            <div class="d-flex justify-content-end exportBtns me-5">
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
                        <button class="menu-link px-3 tableExportBtns copyToClipboard3">Copy to Clipboard</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportExcel3">Export to Excel</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportCsv3">Export to CSV</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportPdf3">Export to PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="data-table table-responsive align-middle tableStandard">
    <table class="table dataTable align-middle" id="kt_table_remove_flights">
        <thead class="text-center h-20px">
            <tr class="align-middle">
                <th nowrap="nowrap" class="px-5" rowspan="2">Sel</th>
                <th nowrap="nowrap" class="px-5" class="align-middle text-center" rowspan="2">No.</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Actions</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Flight</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Call sign</th>
                <th nowrap="nowrap" class="px-5 text-center" rowspan="2">
                    Staff Assigned
                </th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Departure</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Arrival</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">A/C Type</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Aircraft</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">SVC Type</th>
                <th nowrap="nowrap" class="px-5 text-center" colspan="4">
                    Departure Time
                </th>
                <th nowrap="nowrap" class="px-5 text-center" colspan="4">
                    Arrival Time
                </th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Messages</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Notes</th>
                <th nowrap="nowrap" class="px-5 text-center" colspan="2">
                    Last Update
                </th>
                <th nowrap="nowrap" class="px-5 text-center" colspan="3">
                    Created
                </th>

            </tr>
            <tr>
                <th nowrap="nowrap" class="px-13 py-0">STD
                </th>
                <!-- <th nowrap="nowrap" class="px-13 py-0">PTD</th> -->
                <th nowrap="nowrap" class="px-13 py-0">ETD
                </th>
                <th nowrap="nowrap" class="px-13 py-0">ATD
                </th>
                <th nowrap="nowrap" class="px-13 py-0">ABN
                </th>
                {{-- <th nowrap="nowrap" class="px-13 py-0">OTP
                </th> --}}
                <th nowrap="nowrap" class="px-13 py-0">STA
                </th>
                <!-- <th nowrap="nowrap" class="px-13 py-0">PTA</th> -->
                <th nowrap="nowrap" class="px-13 py-0">ETA
                </th>
                <th nowrap="nowrap" class="px-13 py-0">TDN
                </th>
                <th nowrap="nowrap" class="px-13 py-0">ATA
                </th>
                {{-- <th nowrap="nowrap" class="px-13 py-0">OTP
                </th> --}}
                <th nowrap="nowrap" class="px-13 py-0">User
                </th>
                <th nowrap="nowrap" class="px-13 py-0">Date
                </th>
                <th nowrap="nowrap" class="px-13 py-0">Schedule
                </th>
                <th nowrap="nowrap" class="px-13 py-0">User
                </th>
                <th nowrap="nowrap" class="px-13 py-0">Date
                </th>
            </tr>
        </thead>
        <tbody>

        </tbody>
    </table>
</div>

@push('scripts')
    <script>
        $(document).on('click', '#removeFlightsTab', function() {
            $(".selectAllCheckbox").prop('checked', false);
            loadRemoveFlights();
        });

        function loadRemoveFlights() {
            if ($.fn.DataTable.isDataTable('#kt_table_remove_flights')) {
                $('#kt_table_remove_flights').DataTable().destroy();
            }

            DataTables = $('#kt_table_remove_flights').DataTable({
                "ajax": {
                    "url": "{{ route('flights.index') }}",
                    "type": "GET",
                    "data": function(d) {
                        return {
                            flightsFor : "Remove",
                            type : $('[name="type"]').val() ?? "departure_airport_id",
                            airline_id : $('[name="airline_id"]').val() ?? "",
                            airport_id : $('[name="airport_id"]').val()??"",
                            from_date : $('[name="from_date"]').val(),
                            to_date : $('[name="to_date"]').val(),

                            draw: d.draw,
                            start: d.start,
                            length: d.length,
                            search: d.search,
                            order: d.order,
                            columns: d.columns,
                        };
                    }
                },
                serverSide: true,
                searching: true,
                deferRender: true,

                // Processing indicator settings
                loadingRecords: "Loading...",
                processing: true,

                // Pagination settings
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],

                // Remove virtual scrolling for pagination
                scrollY: false,
                scrollX: true,
                scrollCollapse: false,
                scroller: false,

                dom: 'lfrtip',
                fixedHeader: true,
                fixedColumns: {
                    leftColumns: 4,
                },
                info: true,
                language: {
                    info: "Showing _START_ to _END_ of _TOTAL_ Flights",
                    infoEmpty: "No Flights Available",
                    infoFiltered: "(filtered from _MAX_ total flights)"
                },
                buttons: [
                    {
                        extend: 'excelHtml5',
                        title: () => "Flights",
                        filename: 'Flights_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible',
                            modifier: {
                                search: 'applied',
                                order: 'applied'
                            }
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Flights",
                        exportOptions: {
                            columns: ':visible'
                        }
                    }
                ],

                columns: [
                    {
                        data: 'sel',
                        class: 'py-1',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'DT_RowIndex',
                        searchable: false,
                        orderable: false,
                        width: "50px"
                    },
                    {
                        data: 'actions',
                        class: 'py-1 text-start text-nowrap',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'flight_info',
                        class: 'py-1 text-start text-nowrap',
                        render: function(data, type, row) {
                            if (!data) return '-';
                            return `<a href="/flight-tracker-history/${row.id}" target="_blank">${data}</a>`;
                        }
                    },
                    {
                        data: 'call_sign',
                        class: 'py-1 text-start text-nowrap',
                    },
                    {
                        data: 'staff_assigned',
                        class: 'py-1'
                    },
                    {
                        data: 'departure_airport',
                        class: 'py-1 text-start'
                    },
                    {
                        data: 'arrival_airport',
                        class: 'py-1 text-start'
                    },
                    {
                        data: 'aircraft_type',
                        class: 'py-1'
                    },
                    {
                        data: 'aircraft',
                        class: 'py-1'
                    },
                    {
                        data: 'svc_type',
                        class: 'py-1'
                    },
                    {
                        data: 'std',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'etd',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'atd',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'abn',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'sta',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'eta',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'tdn',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'ata',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'messages',
                        class: 'text-start text-nowrap'
                    },
                    {
                        data: 'notes',
                        class: 'text-start text-nowrap'
                    },
                    {
                        data: 'last_updated_user',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'last_updated_at',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'schedule',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'created_by_user',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'created_at',
                        class: 'text-nowrap'
                    }
                ],

                stateSave: false,
                retrieve: false,
                destroy: false,
                  "order": [],
                    "columnDefs": [{
                        "orderable": true, // Columns sortable hain
                        "sorting": false, // Initial state me sorting off
                    }],
   initComplete: function() {
                    const $tableWrapper = $('#kt_table_remove_flights').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                }
            });

            // Export to CSV
            $('.exportCsv3').on('click', function() {
                DataTables.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel3').on('click', function() {
                DataTables.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf3').on('click', function() {
                DataTables.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard3').on('click', function() {
                DataTables.button('.buttons-copy').trigger();
            });

            $(document).on('submit', '#searchForm', function() {
                if ($("#removeFlightsTab").hasClass("active")) {
                    DataTables.ajax.reload();
                }
            });

            $(document).on('click', '.resetSearchForm', function() {
                $("#searchForm")[0].reset();
                if ($("#removeFlightsTab").hasClass("active")) {
                    DataTables.ajax.reload();
                }
            });
        }
    </script>
@endpush
