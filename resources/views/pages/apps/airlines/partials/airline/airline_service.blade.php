@php
    $services = \App\Models\Admin\Service::select('id', 'abbr')->get();
@endphp
<style>
    #kt_table_handling_airline_service tr {
        background-color: white !important
    }

    .checkbox-container:has(> input:disabled:checked)::after {
        line-height: 15px !important;
    }
</style>
<div class="row mt-2">
    <div class="col-12 mt-1 ">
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
<div class="data-table table-responsive align-middle">
    <div id="airline-service-container">
        <table class="table mt-4 align-middle" id="kt_table_handling_airline_service">
            <thead>
                <tr>
                    <th class="text-center text-nowrap align-middle px-2">No</th>
                    <th class="text-center text-nowrap align-middle px-2">Airline</th>
                    {{-- <th class="text-center text-nowrap align-middle px-2">Name</th> --}}
                    <th class="text-center text-nowrap align-middle px-2">IATA</th>
                    <th class="text-center text-nowrap align-middle px-2">ICAO</th>
                    <th class="text-center text-nowrap align-middle px-2">Airport</th>
                </tr>
            </thead>
            {{-- <tbody id="airline_service_body"></tbody> --}}
        </table>
    </div>
</div>

@push('scripts')
    <script>
        $(document).on('click', '#airline_service', function() {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_airline_service')) {
                $('#kt_table_handling_airline_service').DataTable().destroy();
            }

            Airline_Service_tables = $('#kt_table_handling_airline_service').DataTable({
                reportName: "Export Airline Handling Airports",
                serverSide: false,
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
                scrollX: true,
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Airline Services",
                        filename: 'Airline_Services_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        title: () => "Airline Information",
                        text: 'CSV',
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Airline Information",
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
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_handling_airline_service').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                drawCallback: function(settings) {
                    var table = this.api();
                    table.column(0, {
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }
            });

            $.ajax({
                url: "{{ route('admin.airline-service.index') }}",
                method: 'GET',
                beforeSend: function() {
                    $('#loader').show();
                },
                success: function(response) {
                    $('#airline-service-container').html(response.html);

                    if ($.fn.DataTable.isDataTable('#kt_table_handling_airline_service')) {
                        $('#kt_table_handling_airline_service').DataTable().destroy();
                    }

                    Airline_Service_tables = $('#kt_table_handling_airline_service').DataTable({
                        reportName: "Export Airline Handling Airports",
                        serverSide: false,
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
                        scrollX: true,
                        fixedColumns: {
                            leftColumns: 5
                        },
                        buttons: [{
                                extend: 'excelHtml5',
                                title: () => "Airline Services",
                                filename: 'Airline_Services_' + new Date().toISOString()
                                    .slice(0, 10),
                                exportOptions: {
                                    columns: ':visible' // Export only visible columns
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                title: () => "Airline Information",
                                text: 'CSV',
                            },
                            {
                                extend: 'pdfHtml5',
                                title: () => "Airline Information",
                                orientation: 'landscape',
                                pageSize: 'A2',
                                customize: (doc) => {
                                    doc.pageMargins = [10, 10, 10,
                                        10
                                    ]; // Reduce margins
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
                        ordering: true,
                        order: [],
                        columnDefs: [{
                                targets: 0,
                                orderable: false
                            },
                            {
                                targets: 4,
                                orderable: true
                            },
                            {
                                targets: '_all',
                                orderable: true
                            }
                        ],
                        initComplete: function() {
                            // Add order event listener for the Airport column (index 4)
                            this.api().on('order.dt', (e, settings, order) => {
                                const columnIndex = order[0]
                                    .col; // Index of the sorted column
                                // console.log(columnIndex);
                                if (order[0].col >=
                                    4) { // Check if sorted by Airport column
                                    const sortColumn = 'airport';
                                    const direction = order[0]
                                        .dir; // 'asc' or 'desc'
                                    fetchSortedAirportData(direction,
                                        sortColumn); // Fetch sorted data
                                    console.log(direction, sortColumn);
                                }
                            });
                            const $tableWrapper = $('#kt_table_handling_airline_service')
                                .closest(
                                    '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(0, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        }
                    });
                },

                error: function(error) {
                    console.error("Error fetching data", error);
                    $('#loader').hide();
                },
                complete: function() {
                    $('#loader').hide();
                }
            });
            // Export to CSV
            $('.exportCsv3').on('click', function() {
                Airline_Service_tables.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel3').on('click', function() {
                Airline_Service_tables.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf3').on('click', function() {
                Airline_Service_tables.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard3').on('click', function() {
                Airline_Service_tables.button('.buttons-copy').trigger();
            });
        });

        function fetchSortedAirportData(direction, sortColumn) {
            $.ajax({
                url: "{{ route('admin.airline-service.index') }}",
                method: 'GET',
                data: {
                    sort_column: sortColumn, // Tell server to sort by airport
                    sort_direction: direction // 'asc' or 'desc'
                },
                beforeSend: function() {
                    $('#loader').show();
                },
                success: function(response) {
                    // Clear existing data and redraw table
                    $('#airline-service-container').html(response.html);
                    if ($.fn.DataTable.isDataTable('#kt_table_handling_airline_service')) {
                        $('#kt_table_handling_airline_service').DataTable().destroy();
                    }
                    Airline_Service_tables = $('#kt_table_handling_airline_service').DataTable({
                        reportName: "Export Airline Handling Airports",
                        serverSide: false,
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
                        scrollX: true,
                        fixedColumns: {
                            leftColumns: 5
                        },
                        buttons: [{
                                extend: 'excelHtml5',
                                title: () => "Airline Services",
                                filename: 'Airline_Services_' + new Date().toISOString()
                                    .slice(0, 10),
                                exportOptions: {
                                    columns: ':visible' // Export only visible columns
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                title: () => "Airline Information",
                                text: 'CSV',
                            },
                            {
                                extend: 'pdfHtml5',
                                title: () => "Airline Information",
                                orientation: 'landscape',
                                pageSize: 'A2',
                                customize: (doc) => {
                                    doc.pageMargins = [10, 10, 10,
                                        10
                                    ]; // Reduce margins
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
                        ordering: true,
                        order: [],
                        columnDefs: [{
                                targets: 0,
                                orderable: false
                            },
                            {
                                targets: 4,
                                orderable: true
                            },
                            {
                                targets: '_all',
                                orderable: true
                            }
                        ],
                        initComplete: function() {
                            // Add order event listener for the Airport column (index 4)
                            this.api().on('order.dt', (e, settings, order) => {
                                const columnIndex = order[0]
                                    .col; // Index of the sorted column
                                // console.log(columnIndex);
                                if (order[0].col <=
                                    3) { // Check if sorted by Airport column
                                    const sortColumn = 'airline';
                                    const direction = order[0].dir; // 'asc' or 'desc'
                                    fetchSortedAirlineData(direction,
                                        sortColumn); // Fetch sorted data
                                    console.log(direction, sortColumn);
                                }
                            });
                            const $tableWrapper = $('#kt_table_handling_airline_service').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(0, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        }
                    });
                },
                error: function(error) {
                    console.error("Error fetching sorted data", error);
                },
                complete: function() {
                    $('#loader').hide();
                }
            });
        }

        function fetchSortedAirlineData(direction, sortColumn) {
            $.ajax({
                url: "{{ route('admin.airline-service.index') }}",
                method: 'GET',
                data: {
                    sort_column: sortColumn, // Tell server to sort by airport
                    sort_direction: direction // 'asc' or 'desc'
                },
                beforeSend: function() {
                    $('#loader').show();
                },
                success: function(response) {
                    // Clear existing data and redraw table
                    $('#airline-service-container').html(response.html);
                    if ($.fn.DataTable.isDataTable('#kt_table_handling_airline_service')) {
                        $('#kt_table_handling_airline_service').DataTable().destroy();
                    }
                    Airline_Service_tables = $('#kt_table_handling_airline_service').DataTable({
                        reportName: "Export Airline Handling Airports",
                        serverSide: false,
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
                        scrollX: true,
                        fixedColumns: {
                            leftColumns: 5
                        },
                        buttons: [{
                                extend: 'excelHtml5',
                                title: () => "Airline Services",
                                filename: 'Airline_Services_' + new Date().toISOString()
                                    .slice(0, 10),
                                exportOptions: {
                                    columns: ':visible' // Export only visible columns
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                title: () => "Airline Information",
                                text: 'CSV',
                            },
                            {
                                extend: 'pdfHtml5',
                                title: () => "Airline Information",
                                orientation: 'landscape',
                                pageSize: 'A2',
                                customize: (doc) => {
                                    doc.pageMargins = [10, 10, 10,
                                        10
                                    ]; // Reduce margins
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
                        ordering: true,
                        order: [],
                        columnDefs: [{
                                targets: 0,
                                orderable: false
                            },
                            {
                                targets: 4,
                                orderable: true
                            },
                            {
                                targets: '_all',
                                orderable: true
                            }
                        ],
                        initComplete: function() {
                            // Add order event listener for the Airport column (index 4)
                            this.api().on('order.dt', (e, settings, order) => {
                                const columnIndex = order[0]
                                    .col; // Index of the sorted column
                                // console.log(columnIndex);
                                if (order[0].col >=
                                    4) { // Check if sorted by Airport column
                                    const sortColumn = 'airport';
                                    const direction = order[0].dir; // 'asc' or 'desc'
                                    fetchSortedAirportData(direction,
                                        sortColumn); // Fetch sorted data
                                    console.log(direction, sortColumn);
                                }
                            });
                            const $tableWrapper = $('#kt_table_handling_airline_service').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(0, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        }
                    });
                },
                error: function(error) {
                    console.error("Error fetching sorted data", error);
                },
                complete: function() {
                    $('#loader').hide();
                }
            });
        }
    </script>
@endpush
