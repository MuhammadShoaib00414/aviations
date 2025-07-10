@push('script-page')
    <script>
        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#useradd-sidenav',
            offset: 300
        })
    </script>
@endpush
<style>
    table {
        transition: opacity 0.5s ease;
    }

    .loader-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(95, 95, 95, 0.6);
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .plane-animation {
        width: 200px;
        height: 200px;
        background-image: url('/storage/uploads/sample/loader-blue.png');
        background-size: contain;
        background-repeat: no-repeat;
        animation: fly-plane 2s linear infinite;
        /* Faster speed (1s instead of 2s) */
    }

    @keyframes fly-plane {
        0% {
            transform: rotate(0deg);
        }

        25% {
            transform: rotate(90deg);
            /* Negative values for anti-clockwise */
        }

        50% {
            transform: rotate(180deg);
        }

        75% {
            transform: rotate(270deg);
        }

        100% {
            transform: rotate(360deg);
            /* Full anti-clockwise rotation */
        }
    }

    .form-check-input {
        --bs-form-check-bg: transparent;
        height: 1.25rem;
        margin-top: 0.2rem;
        vertical-align: top;
        background-color: var(--bs-form-check-bg);
        background-repeat: no-repeat;
        background-size: contain;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        print-color-adjust: exact;
    }

    #kt_table_handling_airline_service tr {
        background-color: white !important;
        height: 35px;
    }

    #kt_table_handling_airline_service p {
        margin-bottom: 0rem !important
    }

    #kt_table_handling_airline_service .checkbox-container:has(> input:disabled:checked)::after {
        line-height: 15px !important
    }
    .custom-tooltip {
        background-color: transparent !important;
    }
</style>
@php
    $services = \App\Models\Admin\Service::select('id', 'abbr')->get();
@endphp
<div id="flash-message-container">
    {!! Flasher::render() !!}
</div>
<div id="plane-loader" class="loader-overlay">
    <div class="plane-animation"></div>
</div>
<div class="card p-5">
    <div class="d-flex justify-content-end">
        @can('Staff Profile Service Edit')
            <div class="form-check form-switch d-flex align-items-center w-275px">
                <label class="form-check-label w-150px fw-mediu mb-0" for="ahaSwitch">
                    Edit Airline Services
                </label>
                <input class="form-check-input ms-1 w-75px h-25px" type="checkbox" id="toggleEditBtn">
            </div>
        @endcan

    </div>
    <div class="row mt-1 justify-content-between">
        <div class="col mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                @can('Airline Operator Export')
                    <button type="button" class="btn btn-primary btn-sm w-75px h-25px pt-1" data-kt-menu-trigger="click"
                        style="background-color: #00bec1 !important;" data-kt-menu-placement="bottom-end">
                        {{-- <i class="ki-duotone ki-exit-up fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i> --}}
                        Export
                    </button>
                @endCan
                @can('Airline Operator Clipboard')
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
                @endCan
            </div>
        </div>


        <div class="data-table table-responsive align-middle">
            <div id="airline-service-container">
                <table class="table mt-4 align-middle tableStandard" id="kt_table_handling_airline_service">
                    <thead>
                        <tr>
                            <th class="text-center text-nowrap align-middle px-2">No</th>
                            <th class="text-center text-nowrap align-middle px-2">Airline</th>
                            <th class="text-center text-nowrap align-middle px-2">IATA</th>
                            <th class="text-center text-nowrap align-middle px-2">ICAO</th>
                            <th class="text-center text-nowrap align-middle px-2">Airport</th>
                        </tr>
                    </thead>
                    {{-- <tbody id="airline_service_body"></tbody> --}}
                </table>
            </div>
        </div>

    </div>
</div>

@push('scripts')
    <script>
        function updateMasterCheckbox(row) {
            var totalEnabled = row.find('.airline-service-checkbox:not(.disabled-checkbox)').length;
            var checkedEnabled = row.find('.airline-service-checkbox:not(.disabled-checkbox):checked').length;
            var masterCheckbox = row.find('.all-service-check');
            if (checkedEnabled === totalEnabled && totalEnabled > 0) {
                masterCheckbox.prop('checked', true);
            } else {
                masterCheckbox.prop('checked', false);
            }
        }
        $(document).ready(function() {
            document.getElementById('plane-loader').style.display = 'none';
            let CheckemployeeId = "{{ $employee->id }}";






            $(document).on('change', '.airline-service-checkbox', function() {
                let checkbox = $(this);
                let airlineId = checkbox.data('airline-id');
                let serviceId = checkbox.data('service-id');
                let airportId = checkbox.data('airport-id');
                var row = $(this).closest('tr');
                updateMasterCheckbox(row);

                let isChecked = checkbox.is(':checked');

                // Show loading state
                checkbox.prop('disabled', true);

                $.ajax({
                    url: "{{ route('hr.staffservices-airline-toggle') }}",
                    method: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        airline_id: airlineId,
                        service_id: serviceId,
                        airport_id: airportId,
                        employeeId: CheckemployeeId,
                        status: isChecked ? 1 : 0
                    },
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);

                        // toastr.success(response.message ||
                        //     'Service status updated successfully.');
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON.message ||
                            'Failed to update service status.');
                        // Rollback checkbox state
                        checkbox.prop('checked', !isChecked);
                    },
                    complete: function() {
                        checkbox.prop('disabled', false);
                    }
                });
            });

            $(document).on('change', '.all-service-check', function() {
                var row = $(this).closest('tr');
                var isMasterChecked = $(this).prop('checked');
                var bulkData = [];
                row.find('.airline-service-checkbox:not(.disabled-checkbox)').each(function() {
                    $(this).prop('checked', isMasterChecked);

                    if (!$(this).hasClass('disabled-checkbox')) {
                        let checkbox = $(this);
                        let airlineId = checkbox.data('airline-id');
                        let serviceId = checkbox.data('service-id');
                        let airportId = checkbox.data('airport-id');
                        let isChecked = checkbox.is(':checked');


                        bulkData.push({
                            airline_id: $(this).data('airline-id'),
                            service_id: $(this).data('service-id'),
                            airport_id: $(this).data('airport-id'),
                            status: isChecked ? 1 : 0
                        });

                        checkbox.prop('disabled', true);



                    }


                });
                if (bulkData.length > 0) {
                    $.ajax({
                        url: "{{ route('hr.BulkStaffServices-airline-toggle') }}",
                        method: "POST",
                        data: {
                            _token: '{{ csrf_token() }}',
                            updates: bulkData,
                            employeeId: CheckemployeeId,
                        },
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);

                            // toastr.success(response.message ||
                            //     'Service status updated successfully.');
                        },
                        error: function(xhr) {
                            toastr.error(xhr.responseJSON.message ||
                                'Failed to update service status.');
                            checkbox.prop('checked', !isChecked);
                            row.find(
                                '.airline-service-checkbox:not(.disabled-checkbox)'
                            ).prop('checked', !isChecked);

                        },
                        complete: function() {
                            row.find(
                                '.airline-service-checkbox:not(.disabled-checkbox)'
                            ).prop('disabled', false);
                        }
                    });
                }
            });

            // initializeAirlineServiceTable();
        });
        let isEditMode = false;

        $(document).on('click', '#toggleEditBtn', function() {
            // Toggle the edit mode
            isEditMode = !isEditMode; // Change the mode on button click

            // Toggle the button text between "Edit" and "View"
            $('#toggleEditBtn').text(isEditMode ? 'View' : 'Edit');

            // Initialize or reinitialize the DataTable when toggling mode
            initializeAirlineServiceTable(isEditMode);
        });


        var Airline_Service_tables;

        $(document).on('click', '#serviceTab', function() {
            initializeAirlineServiceTable();
        });

        function initializeAirlineServiceTable() {
            document.getElementById('plane-loader').style.display = 'flex';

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
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_handling_airline_service').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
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
                ]
            });

            let employeeId = "{{ $employee->id }}";
            $.ajax({
                url: "{{ route('hr.staffservices-airline') }}",
                method: 'GET',
                data: {
                    editMode: isEditMode,
                    employeeId: employeeId // Send the editMode state in the request
                },
                beforeSend: function() {
                    $('#loader').show();
                },
                success: function(response) {
                    document.getElementById('plane-loader').style.display = 'none';

                    $('#airline-service-container').html(response.html);
                    $(document).find('#kt_table_handling_airline_service tbody tr').each(function() {
                        updateMasterCheckbox($(this));
                    });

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
                            const $tableWrapper = $('#kt_table_handling_airline_service').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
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
                        },
                        //         initComplete: function() {
                        //     // Add order event listener for the Airport column (index 4)
                        //     this.api().on('order.dt', (e, settings, order) => {
                        //         if (order[0].col === 4) { // Check if sorted by Airport column
                        //             const direction = order[0].dir; // 'asc' or 'desc'
                        //             fetchSortedAirportData(direction); // Fetch sorted data
                        //             console.log(direction);
                        //         }
                        //     });
                        // },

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
        };

        function fetchSortedAirportData(direction, sortColumn) {
            $.ajax({
                url: "{{ route('hr.staffservices-airline') }}",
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
                            const $tableWrapper = $('#kt_table_handling_airline_service').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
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
                        },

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
                url: "{{ route('hr.staffservices-airline') }}",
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
                            const $tableWrapper = $('#kt_table_handling_airline_service').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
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
                        },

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
