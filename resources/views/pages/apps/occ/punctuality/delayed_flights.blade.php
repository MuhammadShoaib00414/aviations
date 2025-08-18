<div class="row mt-2">
    <div class="col-sm-12 mt-1 ">
        <div class="d-flex justify-content-end exportBtns me-5">
            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                data-kt-menu-placement="bottom-end" fdprocessedid="6avpvp">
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
                    <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to
                        Clipboard</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportExcel">Export to
                        Excel</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportCsv">Export to
                        CSV</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportPdf">Export to
                        PDF</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="data-table table-responsive  ">
    <table class="table tableStandard table-bordered border-dark mt-0 align-middle staffListTable" id="optnetworkTable">
        <thead class="text-center">
            <tr>
                <th class="text-dark px-3">No</th>
                <th class="text-dark px-5 align-middle" nowrap="nowrap">Airline</th>
                <th class="text-dark px-5 align-middle" nowrap="nowrap" nowrap="nowrap">Date</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">Flight Number</th>
                <th class="text-dark px-5 align-middle" nowrap="nowrap">Note</th>
                <th class="text-dark px-5 align-middle" nowrap="nowrap">From</th>
                <th class="text-dark px-5 align-middle" nowrap="nowrap">To</th>
                <th class="text-dark px-5 align-middle" nowrap="nowrap">AC</th>
                <th class="text-dark px-5 align-middle" nowrap="nowrap">AC Type</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">STD</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">ATD</th>
                <th class="text-dark px-5 align-middle" nowrap="nowrap">PTD</th>
                <th class="text-dark px-5 align-middle" nowrap="nowrap">ETD</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">ABN</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">DL</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">TIME</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">DL</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">TIME</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">DL</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">TIME</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">STA</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">PTA</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">ETA</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">ATA</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">TDN</th>

            </tr>

        </thead>
        <tbody>

        </tbody>
    </table>
</div>

@push('scripts')
    <script>
        var table = $('#optnetworkTable').DataTable({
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
            scrollX: true, // Enable horizontal scrolling
            fixedColumns: {
                leftColumns: 5 // Freeze the first five columns
            },
            language: {
                info: "_TOTAL_ entries"
            },
            ajax: {
                url: "{{ url('get-opt-data') }}",
                type: "GET",
                data: function(d) {
                    // Gather filter data dynamically
                    d.airline_id = $('select[name="airline[]"]').val();
                    d.airport_iata_code = $('select[name="airport_iata_code[]"]').val();
                    d.type = $('select[name="type"]').val(); // type is single select
                    d.itern = $('select[name="itinerary[]"]').val();
                    d.flight_number = $('select[name="flights[]"]').val();
                    d.from_date = $('input[name="date_from"]').val();
                    d.to_date = $('input[name="date_to"]').val();
                    d.year = $('#yearSelect').val();
                    d.month = $('#monthSelect').val();
                    d.period = $('#periodSelect').val();
                }
            },
            buttons: [{
                    extend: 'excelHtml5',
                    title: () => "OTP-By-Network",
                    filename: 'OTP-By-Network_' + new Date().toISOString().slice(0, 10),
                    exportOptions: {
                        columns: ':visible' // Export only visible columns
                    }
                },
                {
                    extend: 'csvHtml5',
                    text: 'CSV',
                    title: () => "OTP-By-Network"
                },
                {
                    extend: 'pdfHtml5',
                    title: () => "OTP-By-Network",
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
            drawCallback: function(settings) {
                    var table = this.api();
                    table.column(1, {
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                },
            columns: [{
                    data: 'no',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'airline',
                    render: function(data) {
                        return `
                                    <div class="d-flex align-items-center">
                                        ${data.logo_url ? `<img src="/storage/airline_img/${data.logo_url}" alt="${data.name}" class="me-2" style="max-width: 60px; max-height: 40px;">` : ''}
                                    </div>
                                `;
                    },
                    orderable: false,
                    searchable: true
                },
                {
                    data: 'date'
                },
                {
                    data: 'flight_number',
                    render: function(data) {
                        return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                    },
                    orderable: true,
                    searchable: true
                },
                {
                    data: 'note'
                },
                {
                    data: 'from'
                },
                {
                    data: 'to'
                },
                {
                    data: 'ac'
                },
                {
                    data: 'ac_type'
                },
                {
                    data: 'std'
                },
                {
                    data: 'atd'
                },
                {
                    data: 'ptd'
                },
                {
                    data: 'etd'
                },
                {
                    data: 'abn'
                },
                {
                    data: 'dl1',
                    render: function(data) {
                        return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                    }
                },
                {
                    data: 'time1',
                    render: function(data) {
                        return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                    }
                },
                {
                    data: 'dl2',
                    render: function(data) {
                        return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                    }
                },
                {
                    data: 'time2',
                    render: function(data) {
                        return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                    }
                },
                {
                    data: 'dl3',
                    render: function(data) {
                        return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                    }
                },
                {
                    data: 'time3',
                    render: function(data) {
                        return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                    }
                },
                {
                    data: 'sta'
                },
                {
                    data: 'pta'
                },
                {
                    data: 'eta'
                },
                {
                    data: 'ata'
                },
                {
                    data: 'tdn'
                }
            ]
        });

        // Export to CSV
        $('.exportCsv').on('click', function() {
            table.button('.buttons-csv').trigger(); // Trigger CSV export
        });

        // Export to Excel
        $('.exportExcel').on('click', function() {
            table.button('.buttons-excel').trigger(); // Trigger Excel export
        });

        // Export to PDF
        $('.exportPdf').on('click', function() {
            table.button('.buttons-pdf').trigger(); // Trigger PDF export
        });

        // Trigger Copy to Clipboard
        $('.copyToClipboard').on('click', function() {
            table.button('.buttons-copy').trigger();
        });
        $('#service_sla').on('click', function() {
            // $('#approvedstaff_table').hide(); // Hide the first table
            // $('#approvedstaff_tables_edit').show(); // Show the edit table

            // Ensure proper column alignment for the edit table
            var table = $('#optnetworkTable').DataTable();
            table.columns.adjust().fixedColumns().relayout();
        });

        // Optional: Trigger the DataTable reload when the search button is clicked
        $('#generateBtn').on('click', function() {
            table.ajax.reload();
        });

        // Optional: Add functionality for the Reset button
        $('#resetBtn').on('click', function() {
            // Reset all filters
            $('select[name="airline[]"], select[name="airport[]"], select[name="itinerary[]"], select[name="flights[]"], select[name="year[]"], select[name="month[]"], select[name="period"]')
                .val([]).trigger('change');
            $('input[name="date_from"], input[name="date_to"]').val('');
            table.ajax.reload();
        });
    </script>
@endpush
