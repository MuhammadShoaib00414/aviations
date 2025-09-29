<div class="add-search row align-items-center mt-md-1">
    <div class="row mt-2 pe-0">
        <div class="col-sm-7 ps-lg-10 d-flex align-items-center">
            <input
                class=" border border-1 border-black me-0 select-all-checkbox h-15px w-15px selectAllCheckbox Live-selectAllCheckbox"
                flight-for="Live" type="checkbox" id="selectLiveAllCheckbox" aria-label="Select All">
            <label class="fs-5 mt-n2" for="selectLiveAllCheckbox">Select All</label>
            <button type="button" class="deleteBtn rounded h-30px fs-7 py-1 cancelFlightMultiple ms-14"
                action-from="Live">Cancel selected flights</button>
            <button type="button" class="editBtn rounded h-30px fs-7 py-1 removeFlightMultiple ms-4"
                action-from="Live">Remove selected flights</button>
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
                        <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to Clipboard</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportExcel">Export to Excel</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportCsv">Export to CSV</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportPdf">Export to PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="data-table table-responsive align-middle tableStandard">
    <table class="table dataTable align-middle" id="kt_table_live_flights">
        <thead class="text-center h-20px">
            <tr class="align-middle">
                <th nowrap="nowrap" class="px-5" rowspan="2">Sel</th>
                <th nowrap="nowrap" class="px-5" rowspan="2" class="align-middle text-center">No.</th>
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
                <th nowrap="nowrap" class="px-5" rowspan="2">Actions</th>
            </tr>
            <tr>
                <th nowrap="nowrap" class="px-13 py-0">STD
                </th>
                <th nowrap="nowrap" class="px-13 py-0">ETD
                </th>
                <th nowrap="nowrap" class="px-13 py-0">ATD
                </th>
                <th nowrap="nowrap" class="px-13 py-0">ABN
                </th>
                <th nowrap="nowrap" class="px-13 py-0">STA
                </th>
                <th nowrap="nowrap" class="px-13 py-0">ETA
                </th>
                <th nowrap="nowrap" class="px-13 py-0">TDN
                </th>
                <th nowrap="nowrap" class="px-13 py-0">ATA
                </th>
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
        $(window).on('load', function() {
            loadLiveFlights();
        });

        $(document).on('click', '#liveFlightsTab', function() {
            $(".selectAllCheckbox").prop('checked', false);
            loadLiveFlights();
        });

        function loadLiveFlights() {
            if ($.fn.DataTable.isDataTable('#kt_table_live_flights')) {
                $('#kt_table_live_flights').DataTable().destroy();
            }

            // Frontend DataTable Configuration
            DataTables = $('#kt_table_live_flights').DataTable({
                "ajax": {
                    "url": "{{ route('flights.index') }}",
                    "type": "GET",
                    "data": function(d) {
                        return {
                            flightsFor : "Live",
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
                fixedColumns: {
                    leftColumns: 4,
                },
                info: true,
                 dom: 'lfrtip',
                // dom: '<"top d-flex justify-content-between align-items-center" <"d-flex align-items-center gap-2" f> <"text-center w-50" i> <"text-end" l>> rt <"bottom d-flex justify-content-between align-items-center" ilp><"clear">',
                fixedHeader: true,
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
                        orderable: false
                    },
                    {
                        data: 'DT_RowIndex',
                        searchable: false,
                        orderable: false,
                        width: "50px"
                    },
                    {
                        data: 'flight_info', // must be the raw flight number
                        class: 'py-1 text-start text-nowrap',
                        orderable: true,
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
                    },
                    {
                        data: 'actions',
                        class: 'py-1 text-start text-nowrap',
                        searchable: false,
                        sortable: false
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
                    const $tableWrapper = $('#kt_table_live_flights').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                }
            });

            // Memory management
            $(window).on('beforeunload', function() {
                if (DataTables) {
                    DataTables.destroy();
                }
            });

            {{-- DataTables = $('#kt_table_live_flights').DataTable({
                processing: true,
                serverSide: false,
                searching: true,
                enableExport: true,
                paging: true,
                reportName: "Live Flights",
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

                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Live Flights",
                        filename: 'Live_Flights_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Live Flights"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Live Flights",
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
                ajax: {
                    url: "{{ route('flights.index') }}",
                    type: "GET",
                    beforeSend: function() {
                        $('#loader').show();
                    },
                    data: function(d) {
                        d.flightsFor = "Live";
                        d.type = $('[name="type"]').val() ?? "departure_airport_id";
                        // d.filter_status = $('[name="filter_status"]').val();
                        d.airline_id = $('[name="airline_id"]').val() ?? "";
                        d.airport_id = $('[name="airport_id"]').val();
                        d.from_date = $('[name="from_date"]').val();
                        d.to_date = $('[name="to_date"]').val();
                        d.flight = $('[name="flight"]').val();
                        d.otp = $('[name="otp"]').val();
                        d.search = $("#live-flight-search").val();
                    },
                    error: function(error) {
                        console.error("Error fetching data", error);
                        $('#loader').hide();
                    },
                    complete: function() {
                        $('#loader').hide();
                    }
                },
                columns: [{
                        data: 'sel',
                        class: 'py-1',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: false,
                    },

                    {
                        data: 'flight',
                        class: 'py-1 text-start text-nowrap',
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
                        data: 'departure',
                        class: 'py-1'
                    },
                    {
                        data: 'arrival',
                        class: 'py-1'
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
                    // {
                    //     data: 'dep_otp',
                    //     class: 'text-nowrap'
                    // },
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
                    // {

                    //     data: 'arr_otp',
                    //     class: 'text-nowrap'
                    // },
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
                    },
                    {
                        data: 'actions',
                        class: 'py-1 text-start text-nowrap',
                        searchable: false,
                        sortable: false
                    }
                ],
                drawCallback: function(settings) {
                    // Force renumbering after every draw (sorting, pagination, etc.)
                    var api = this.api();
                    api.column(1, {
                        page: 'current'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                },
            }); --}}
            // Export to CSV
            $('.exportCsv').on('click', function() {
                DataTables.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel').on('click', function() {
                DataTables.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf').on('click', function() {
                DataTables.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard').on('click', function() {
                DataTables.button('.buttons-copy').trigger();
            });

            {{--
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
            }); --}}

            {{-- $('#live-flight-search').on('input', function() {
                DataTables.ajax.reload();
            }); --}}

            $(document).on('submit', '#searchForm', function() {
                if ($("#liveFlightsTab").hasClass("active")) {
                    DataTables.ajax.reload();
                }
            });

            $(document).on('click', '.resetSearchForm', function() {
                $("#searchForm")[0].reset();
                if ($("#liveFlightsTab").hasClass("active")) {
                    DataTables.ajax.reload();
                }
            });
            $(document).on('click', '.removeFlight', function() {
                var flight_id = $(this).attr('data-id'); // Get flight ID
                console.log("Flight ID:", flight_id); // Debugging

                var flight_datetime = $(this).attr('data-date');
                var remove_from = $(this).attr('remove-from');
                var flight_info = $(this).attr('flight-info');
                $("#remove_heading").text('Remove Flight (' + flight_info + ')')
                $("#r_flight_id").val(flight_id);
                $("#r_flight_datetime").val(flight_datetime);
                $("#remove_from").val(remove_from);
                $('#removeFlightModal').modal('show');
                if (remove_from == "Live") {
                    $("#removal_reason").closest('.col-md-12').find('.text-danger').show();
                    // $("#removal_reason").attr('required', 'required');
                } else {
                    $("#removal_reason").closest('.col-md-12').find('.text-danger').hide();
                    $("#removal_reason").removeAttr('required');
                }
            });
        }
    </script>
@endpush
