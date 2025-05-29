<x-default-layout>
    <style>
        #emailGroupsTable_filter {
            display: none;
        }
           #kt_table_read_and_sign_library_filter tbody tr{
            height: 35px;
        }
    </style>
    @section('title', 'Read And Sign')
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="{{ url('/Library') }}" aria-current="page">Library</a></li>
                <li><a href="#" class="w-200px">Read & Sign</a></li>
            </ul>
        </div>
    </div>
    <main class="container-fluid">
        <div class="row">
            <div class="col-12 ps-0">
                <div class="add-search row align-items-center">
                    <div class="row mt-2 pe-0">
                        <div class="col pe-0">
                            <div class="d-flex justify-content-end exportBtns">
                                <button type="button" class="btn btn-primary btn-sm w-95px"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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


                </div>
                <div class="data-table table-responsive align-middle mt-1">
                    <table class="table align-middle tableStandard" id="kt_table_read_and_sign_library_filter">
                        <thead class="text-center h-25px">
                            <tr class="align-middle h-20px">
                                <th rowspan="2" class="px-5">No</th>
                                <th rowspan="2" class="px-5">Library</th>
                                <th rowspan="2" class="px-5">Station</th>
                                <th rowspan="2" class="px-5 text-nowrap">View Staff</th>
                                <th rowspan="2" class="px-5">Departments</th>
                                <th rowspan="2" class="px-5">Positions</th>
                                <th rowspan="2" class="px-5">Staff</th>
                                <th colspan="2" class="px-5">Created</th>
                            </tr>
                            <tr class="align-middle">
                                <th class="px-5">User</th>
                                <th class="px-5">Time</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>

    </main>

    @push('scripts')
        <script>
            ReadAndSignTable = $('#kt_table_read_and_sign_library_filter').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_read_and_sign_library_filter').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 4,
                },
                fixedColumns: {
                    leftColumns: 3,
                },
                ajax: {
                    url: "{{ route('admin.ReadAndSign_filter.index') }}",
                    type: "GET",
                },
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Read&Sign",
                        filename: 'Read&Sign_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Read&Sign"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Read&Sign",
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
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        class: 'text-center'
                    },
                    {
                        data: 'library',
                        name: 'library',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'station',
                        name: 'station',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'view_staff', // Your 'view_staff' column data
                        name: 'view_staff',
                        orderable: false,
                        searchable: false,
                        class: 'text-center',
                        render: function(data, type, row) {
                            // Return the View link with the dynamic URL
                            return '<a href="' + row.view_staff + '">View</a>';
                        }
                    },
                    {
                        data: 'department',
                        name: 'department',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'position',
                        name: 'position',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'staff',
                        name: 'staff',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'user_name',
                        name: 'user_name',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        class: 'text-nowrap'
                    },
                ],


                order: [
                    [8, 'desc']
                ],
                rowCallback: function(row, data, index) {
                    // Indexing starts from 1, so we add 1 to the index for correct numbering
                    $('td', row).eq(0).html(index + 1); // Add the row number to the first column
                }

            });
            // Export to CSV
            $('.exportCsv').on('click', function() {
                ReadAndSignTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel').on('click', function() {
                ReadAndSignTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf').on('click', function() {
                ReadAndSignTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard').on('click', function() {
                ReadAndSignTable.button('.buttons-copy').trigger();
            });
            $('#readSearchField').on('keyup', function() {
                ReadAndSignTable.search(this.value).draw();
            });
        </script>
    @endpush

</x-default-layout>
