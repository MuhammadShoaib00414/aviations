<div class="add-search row align-items-center mt-md-1">
    <div class="row mt-2 pe-0">
        <div class="col-sm-6 ps-6 d-flex align-items-center">
            <input
                class=" border border-1 border-black me-2 select-all-checkbox h-15px w-15px selectAllCheckbox AutoCreated-selectAllCheckbox"
                flight-for="AutoCreated" type="checkbox" id="selectAutoCreatedAllCheckbox" aria-label="Select All">
            <label class="fs-5 mt-n3" for="selectAutoCreatedAllCheckbox">Select All</label>
            <button type="button" class="deleteBtn rounded h-30px fs-7 py-1 cancelFlightMultiple ms-9"
                action-from="AutoCreated">Cancel selected flights</button>
            <button type="button" class="editBtn rounded h-30px fs-7 py-1 removeFlightMultiple ms-4"
                action-from="AutoCreated">Remove selected flights</button>
        </div>
        <div class="col-sm-6 mt-1 m-t-1 pe-0">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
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
                        <button class="menu-link px-3 tableExportBtns copyToClipboard1">Copy to Clipboard</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportExcel1">Export to Excel</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportCsv1">Export to CSV</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportPdf1">Export to PDF</button>
                    </div>
                </div>
                <div id="kt_datatable_export_buttons" class="d-none"></div>
                <div data-kt-docs-table-toolbar="base">
                    <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-filter fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Filters
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                        id="kt-toolbar-filter">
                        <div class="px-7 py-5">
                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                        </div>
                        <div class="separator border-gray-200"></div>
                        <div class="px-7 py-5">
                            <section class="mb-10">
                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                    <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                        id="filter_status">
                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                    data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                    data-kt-docs-table-filter="filter">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="data-table table-responsive align-middle tableStandard">
    <table class="table dataTable align-middle" id="kt_table_auto_created_flights">
        <thead class="text-center">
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
                <th nowrap="nowrap" class="px-13">STD
                </th>
                <!-- <th nowrap="nowrap" class="px-13">PTD</th> -->
                <th nowrap="nowrap" class="px-13">ETD
                </th>
                <th nowrap="nowrap" class="px-13">ATD
                </th>
                <th nowrap="nowrap" class="px-13">ABN
                </th>
                <th nowrap="nowrap" class="px-13">STA
                </th>
                <!-- <th nowrap="nowrap" class="px-13">PTA</th> -->

                <th nowrap="nowrap" class="px-13">ETA
                </th>
                <th nowrap="nowrap" class="px-13">TDN
                </th>
                <th nowrap="nowrap" class="px-13">ATA
                </th>
                <th nowrap="nowrap" class="px-13">User
                </th>
                <th nowrap="nowrap" class="px-13">Date
                </th>
                <th nowrap="nowrap" class="px-13">Schedule
                </th>
                <th nowrap="nowrap" class="px-13">User
                </th>
                <th nowrap="nowrap" class="px-13">Date
                </th>
            </tr>
        </thead>
        <tbody>

        </tbody>
    </table>
</div>

@push('scripts')
    <script>
        $(document).on('click', '#autoCreatedFlightsTab', function() {
            loadAutoCreatedlights();
        });

        function loadAutoCreatedlights() {
            if ($.fn.DataTable.isDataTable('#kt_table_auto_created_flights')) {
                $('#kt_table_auto_created_flights').DataTable().destroy();
            }

            DataTables = $('#kt_table_auto_created_flights').DataTable({

                reportName: "Auto Created Flights",
                processing: true,
                serverSide: false,
                searching: true,
                enableExport: true,
                paging: true,
                reportName: "Export Airline Handling Airports",
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 4,
                },
                ajax: {
                    url: "{{ route('flights.index') }}",
                    type: "GET",
                    data: function(d) {
                        d.flightsFor = "AutoCreated";
                        // d.filter_status = $('[name="filter_status"]').val();
                        d.airline_id = $('[name="airline_id"]').val();
                        d.airport_id = $('[name="airport_id"]').val();
                        d.from_date = $('[name="from_date"]').val();
                        d.to_date = $('[name="to_date"]').val();
                        d.flight = $('[name="flight"]').val();
                        d.search = $("#auto-created-flight-search").val();
                    }
                },
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Auto Created Flights",
                        filename: 'Auto_Created_Flights_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Auto Created Flights"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Auto Created Flights",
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
                        data: 'sel',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: false,
                        class: 'fw-bold'
                    },
                    {
                        data: 'actions',
                        searchable: false,
                        sortable: false,
                        class: 'text-start text-nowrap'
                    },
                    {
                        data: 'flight',
                        class: 'text-start text-nowrap'
                    },
                    {
                        data: 'call_sign',
                        class: 'text-start text-nowrap'
                    },
                    {
                        data: 'staff_assigned'
                    },
                    {
                        data: 'departure'
                    },
                    {
                        data: 'arrival'
                    },
                    {
                        data: 'aircraft_type'
                    },
                    {
                        data: 'aircraft'
                    },
                    {
                        data: 'svc_type'
                    },
                    {
                        data: 'std',
                        class: 'text-nowrap'
                    },
                    // { data: 'ptd',class: 'text-nowrap' },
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
                    // { data: 'pta',class: 'text-nowrap' },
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
                        class: 'text-start text-nowrap py-1'
                    },
                    {
                        data: 'last_updated_user',
                        class: 'text-nowrap py-1'
                    },
                    {
                        data: 'last_updated_at',
                        class: 'text-nowrap py-1'
                    },
                    {
                        data: 'schedule',
                        class: 'text-nowrap py-1'
                    },
                    {
                        data: 'created_by_user',
                        class: 'text-nowrap py-1'
                    },
                    {
                        data: 'created_at',
                        class: 'text-nowrap py-1'
                    },
                ]
            });
          // Export to CSV
          $('.exportCsv1').on('click', function() {
                DataTables.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel1').on('click', function() {
                DataTables.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf1').on('click', function() {
                DataTables.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard1').on('click', function() {
                DataTables.button('.buttons-copy').trigger();
            });
            $('.btn-filter-reset, .btn-filter-apply').on('click', function(e) {
                const btn = $(e.currentTarget);
                const filter_status = $('[name="filter_status"]');

                if (btn.is('.btn-filter-apply')) {
                    DataTables.settings()[0].ajax.data.filter_status = filter_status.val();
                }

                if (btn.is('.btn-filter-reset')) {
                    DataTables.settings()[0].ajax.data.filter_status = 'Y';
                    filter_status.eq(1).prop('selected', true);
                }

                DataTables.ajax.reload();
            });

            $('#auto-created-flight-search').on('input', function() {
                DataTables.ajax.reload();
            });

            $(document).on('submit', '#searchForm', function() {
                if ($("#autoCreatedFlightsTab").hasClass("active")) {
                    DataTables.ajax.reload();
                }
            });

            $(document).on('click', '.resetSearchForm', function() {
                $("#searchForm")[0].reset();
                if ($("#autoCreatedFlightsTab").hasClass("active")) {
                    DataTables.ajax.reload();
                }
            });
        }
    </script>
@endpush
