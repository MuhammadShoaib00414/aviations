<div class="row mt-2">
    <div class="col-sm-12 mt-1 ">
        <div class="d-flex justify-content-end exportBtns">
            <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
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
                    <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                </div>
            </div>
            <div id="kt_datatable_export_buttons" class="d-none"></div>

            <div data-kt-docs-table-toolbar="base">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end" fdprocessedid="s394fo">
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
<div class="data-table table-responsive  ">
    <table class="table tableStandard table-bordered border-dark mt-0 align-middle staffListTable" id="optnetworkTable">
        <thead class="text-center">
            <tr>
                <th style="line-height:2" class="text-dark px-3">No</th>
                <th style="line-height:2" class="text-dark px-5">Airline</th>
                <th style="line-height:2" class="text-dark px-5" nowrap="nowrap">Date</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Flight Number</th>
                <th style="line-height:2" class="text-dark px-5">Note</th>
                <th style="line-height:2" class="text-dark px-5">From</th>
                <th style="line-height:2" class="text-dark px-5">To</th>
                <th style="line-height:2" class="text-dark px-5">AC</th>
                <th style="line-height:2" class="text-dark px-5">AC Type</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">STD</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">ATD</th>
                <th style="line-height:2" class="text-dark px-5">PTD</th>
                <th style="line-height:2" class="text-dark px-5">ETD</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">ABN</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">DL</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">TIME</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">DL</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">TIME</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">DL</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">TIME</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">STA</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">PTA</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">ETA</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">ATA</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">TDN</th>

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

        // Update the DataTable when any filter is changed
        // $('.multiselect, .datepicker, input[name="filter"], .type, .filter, #tabSelector').on('change', function () {
        //     table.ajax.reload();
        // });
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
