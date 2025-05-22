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
                <li><a href="{{ url('/airline-library-index/' . $airline->id) }}" aria-current="page">Airline Library</a></li>
                <li><a href="#">Read & Sign</a></li>
            </ul>
        </div>
    </div>
    <main class="container-fluid">
        <div class="row pe-0">
            <div class="col-12 px-0">


                <div class="tab-pane fade active show" id="filter" role="tabpanel"
                     aria-labelledby="flightsTab-tab">
                    <div class="add-search row align-items-center">
                        <div class="row mt-2 pe-0">
                            <div class="col mt-1 m-t-1 pe-0">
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
                                            <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                                clipboard</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" data-kt-export="excel">Export
                                                as
                                                Excel</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                                CSV</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                                PDF</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="data-table table-responsive align-middle mt-1">
                        <table class="table align-middle tableStandard"
                               id="kt_table_read_and_sign_library_filter">
                            <thead class="text-center h-20px">
                            <tr class="align-middle">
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
        </div>

    </main>

    @push('scripts')
        <script>
            const ReadAndSignTable = $('#kt_table_read_and_sign_library_filter').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                fixedHeader: true,
                scrollX: true,
                dom: 'lfrtip',
                fixedColumns: {
                    leftColumns:3,
                },
                initComplete: function() {
                        const $tableWrapper = $('#kt_table_read_and_sign_library_filter').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                    .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                ajax: {
                    url: "{{ route('admin.airline.readSign', ['airlineId' => $airline->id]) }}",
                    type: "GET",
                },
                columns: [
                    {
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
                        render: function (data, type, row) {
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

            $('#readSearchField').on('keyup', function() {
                ReadAndSignTable.search(this.value).draw();
            });

        </script>
    @endpush

</x-default-layout>
