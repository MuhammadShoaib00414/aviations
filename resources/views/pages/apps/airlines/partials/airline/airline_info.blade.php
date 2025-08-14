<div class="row mt-2">
    <div class="col-12 mt-1 ">
        <div class="d-flex justify-content-end exportBtns">
            @can('Airline Operator Export')
                <button type="button" class="btn btn-primary btn-sm  w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-up fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
            @endCan
            @can('Airline Operator Clipboard')
                <div id="kt_datatable_export_menu"
                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                    data-kt-menu="true">
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns copyToClipboard2">Copy to Clipboard</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportExcel2">Export to Excel</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportCsv2">Export to CSV</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportPdf2">Export to PDF</button>
                    </div>
                </div>
            @endCan
        </div>
    </div>
</div>
<div class="table-responsive ">
    <table class="table  no-footer mt-4 align-middle" id="kt_table_handling_airline_info">
        <thead>
            <tr>
                <th nowrap="nowrap" class="text-center align-middle px-0 w-1">No.</th>
                <th nowrap="nowrap" class="text-center align-middle px-0">Logo</th>
                {{-- <th nowrap="nowrap"  class="text-center align-middle px-0">Name</th> --}}
                <th nowrap="nowrap" class="text-center align-middle px-0">IATA</th>
                <th nowrap="nowrap" class="text-center align-middle px-0">ICAO</th>
            </tr>
        </thead>
    </table>
</div>
@push('scripts')
    <script>
        $('#airline_info').on('click', function() {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_airline_info')) {

                $('#kt_table_handling_airline_info').DataTable().destroy();
            }

            Airline_Info_tables = $('#kt_table_handling_airline_info').DataTable({
                reportName: "Export Handli ng Airlines Infos",
                dom: 'frtip', // Define the layout, but the buttons won't appear automatically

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
                fixedHeader: {
                    header: true,
                    footer: false
                },
                scrollX: true,
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Airline Information",
                        filename: 'Airline_Info_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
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
                columnDefs: [{
                    targets: 1, // Picture column index
                    orderable: true,
                    type: 'html',
                    render: function(data, type, row) {
                        if (type === 'sort') {
                            return $(data).attr('data-sort'); // Use data-sort value for sorting
                        }
                        return data; // Default render
                    }
                }],
                ajax: {
                    url: "{{ route('admin.airline-info.index') }}",
                    data: {
                        filter_status: 'Y',
                    },
                    type: "GET",
                },
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        orderable: true,
                        class: 'fw-bold p-0'
                    }, // Not sortable
                    {
                        data: 'picture',
                        class: 'p-0 h-35px',
                        orderable: true

                    }, // Not sortable
                    // { data: 'name', class: 'w-150px text-start py-3 h-35px' }, // Sortable
                    {
                        data: 'iata'
                    }, // Sortable
                    {
                        data: 'icao'
                    }, // Sortable
                ],
                order: [
                    [1, 'asc']
                ],
                drawCallback: function(settings) {
                    var table = this.api();
                    table.column(0, {
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }
            });
            // Export to CSV
            $('.exportCsv2').on('click', function() {
                Airline_Info_tables.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel2').on('click', function() {
                Airline_Info_tables.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf2').on('click', function() {
                Airline_Info_tables.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard2').on('click', function() {
                Airline_Info_tables.button('.buttons-copy').trigger();
            });

            $('.btn-filter-reset, .btn-filter-apply').on('click', (e) => {
                const btn = $(e.currentTarget);
                const filter_status = $('[name="filter_status"]');

                if (btn.is('.btn-filter-apply')) {
                    Airline_Info_tables.settings()[0].ajax.data.filter_status = filter_status.val();
                }

                if (btn.is('.btn-filter-reset')) {
                    Airline_Info_tables.settings()[0].ajax.data.filter_status = 'Y';
                    filter_status.eq(1).prop('selected', true);
                }

                Airline_Info_tables.ajax.reload();
            });
            Airline_Info_tables.on('draw.dt', function() {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll(
                    '[data-bs-toggle="tooltip"]'));
                var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            });
        });
    </script>
@endpush
