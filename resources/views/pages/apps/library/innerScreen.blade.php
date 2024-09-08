<x-default-layout>
    <style>
        #emailGroupsTable_filter {
            display: none;
        }
    </style>
    @section('title', 'Read And Sign')
    {{-- <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}"> --}}
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="{{ url('/Library') }}" aria-current="page">Library</a></li>
                    <li><a href="#">Read & Sign</a></li>
            </ul>
        </div>
    </div>
    <main class="container-fluid">
        <div class="row">
            <div class="col-12">
                <ul class="nav nav-tabs nav-line-tabs my-2" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" data-bs-toggle="tab" aria-selected="true" role="tab"
                            tabindex="-1">WING 04_2024 views </a>
                    </li>
                </ul>
                <h5>
                    Created On 02 Feb 24 12:45
                </h5>
                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                    <button class="editBtn rounded-start w-75px">View</button>
                    <button class="blueBtn  rounded-end w-75px">Download</button>
                </div>
                <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
                    <li class="nav-item-inner" role="presentation">
                        <a role="tab" aria-selected="true" href="#filter" data-bs-toggle="tab"
                            class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  active">
                            Filters
                        </a>
                    </li>
                    <li class="nav-item-inner" role="presentation">
                        <a role="tab" aria-selected="false" href="#staff" data-bs-toggle="tab"
                            class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                            id="airline_info" role="tab" aria-selected="false" href="#tabsubfleet"
                            data-bs-toggle="tab" tabindex="-1">
                            Staff
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="filter" role="tabpanel"
                        aria-labelledby="flightsTab-tab">
                        <div class="add-search row align-items-center">
                            <div class="row mt-2">
                                <div class="col ms-0 searchCol">
                                    <div class="d-flex align-items-center position-relative my-1">
                                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <input type="text" data-kt-docs-table-filter="search"
                                            name="datatables-search" class="input rounded py-2 w-250px ps-15"
                                            placeholder="Search">
                                    </div>
                                </div>
                                <div class="col-sm-5 mt-1 m-t-1">
                                    <div class="d-flex justify-content-end exportBtns">
                                        <button type="button" class="btn btn-primary btn-sm  me-3"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                            <i class="ki-duotone ki-exit-down fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            Export Report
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
                                        <div id="kt_datatable_export_buttons" class="d-none"></div>
                                        <div data-kt-docs-table-toolbar="base">
                                            <button type="button" class="btn btn-primary btn-sm"
                                                data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                                <i class="ki-duotone ki-filter fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                Filters
                                            </button>
                                            <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                                data-kt-menu="true" id="kt-toolbar-filter">
                                                <div class="px-7 py-5">
                                                    <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                                </div>
                                                <div class="separator border-gray-200"></div>
                                                <div class="px-7 py-5">
                                                    <section class="mb-10">
                                                        <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                        <div class="d-flex flex-column flex-wrap fw-semibold">
                                                            <select
                                                                class="form-select form-select-sm form-select-solid"
                                                                name="filter_status" id="filter_status">
                                                                <option selected="" value="Y">Online</option>
                                                                <option value="N">Offline</option>&gt;
                                                            </select>
                                                        </div>
                                                    </section>

                                                    <div class="d-flex justify-content-end">
                                                        <button
                                                            class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                            data-kt-menu-dismiss="true"
                                                            data-kt-docs-table-filter="reset">Reset</button>
                                                        <button class="btn-filter-apply btn btn-sm btn-primary"
                                                            data-kt-menu-dismiss="true"
                                                            data-kt-docs-table-filter="filter">Apply</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                        <div class="data-table table-responsive align-middle mt-1">
                            <table class="table align-middle tableStandard"
                                id="kt_table_read_and_sign_library_filter">
                                <thead class="text-center">
                                    <tr class="align-middle">
                                        <th rowspan="2">No</th>
                                        <th rowspan="2">Station</th>
                                        <th rowspan="2">Departments</th>
                                        <th rowspan="2">Positions</th>
                                        <th rowspan="2">Staff</th>
                                        <th colspan="2">Created</th>
                                    </tr>
                                    <tr class="align-middle">
                                        <th>User</th>
                                        <th>Datetime</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="staff" role="tabpanel" aria-labelledby="flightsTab-tab">
                        <div class="add-search row align-items-center mt-md-1">
                            <div class="row mt-2">
                                <div class="col ms-0 searchCol">
                                    <div class="d-flex align-items-center position-relative my-1">
                                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <input type="text" data-kt-docs-table-filter="search"
                                            name="datatables-search" class="input rounded py-2 w-250px ps-15"
                                            placeholder="Search">
                                    </div>
                                </div>
                                <div class="col-sm-5 mt-1 m-t-1">
                                    <div class="d-flex justify-content-end exportBtns">
                                        <button type="button" class="btn btn-primary btn-sm  me-3"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                            <i class="ki-duotone ki-exit-down fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            Export Report
                                        </button>
                                        <div id="kt_datatable_export_menu"
                                            class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                            data-kt-menu="true">
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="copy">Copy
                                                    to
                                                    clipboard</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3"
                                                    data-kt-export="excel">Export
                                                    as
                                                    Excel</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="csv">Export
                                                    as
                                                    CSV</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="pdf">Export
                                                    as
                                                    PDF</a>
                                            </div>
                                        </div>
                                        <div id="kt_datatable_export_buttons" class="d-none"></div>
                                        <div data-kt-docs-table-toolbar="base">
                                            <button type="button" class="btn btn-primary btn-sm"
                                                data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                                <i class="ki-duotone ki-filter fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                Filters
                                            </button>
                                            <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                                data-kt-menu="true" id="kt-toolbar-filter">
                                                <div class="px-7 py-5">
                                                    <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                                </div>
                                                <div class="separator border-gray-200"></div>
                                                <div class="px-7 py-5">
                                                    <section class="mb-10">
                                                        <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                        <div class="d-flex flex-column flex-wrap fw-semibold">
                                                            <select
                                                                class="form-select form-select-sm form-select-solid"
                                                                name="filter_status" id="filter_status">
                                                                <option selected="" value="Y">Online</option>
                                                                <option value="N">Offline</option>&gt;
                                                            </select>
                                                        </div>
                                                    </section>

                                                    <div class="d-flex justify-content-end">
                                                        <button
                                                            class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                            data-kt-menu-dismiss="true"
                                                            data-kt-docs-table-filter="reset">Reset</button>
                                                        <button class="btn-filter-apply btn btn-sm btn-primary"
                                                            data-kt-menu-dismiss="true"
                                                            data-kt-docs-table-filter="filter">Apply</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                        <div class="data-table table-responsive align-middle mt-1">
                            <table class="table align-middle tableStandard" id="kt_table_read_and_sign_library_staff">
                                <thead class="text-center">
                                    <tr class="align-middle">
                                        <th rowspan="1">No</th>
                                        <th rowspan="1">Staff</th>
                                        <th rowspan="1">Station</th>
                                        <th rowspan="1">Last Viewed</th>
                                        <th rowspan="1">Viewed & Signed</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    @push('scripts')
        <script>
            const ReadAndSignTable = $('#kt_table_read_and_sign_library_filter').DataTable({
                processing: true,
                serverSide: true,
                searching: true,
                fixedHeader: true,  
                scrollX: true,  
                fixedColumns: {
                    leftColumns:3,
                },
                ajax: {
                    url: "{{ route('admin.ReadAndSign_filter.index') }}",
                    type: "GET",
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'station',
                        name: 'station',
                        class: 'text-nowrap'
                    }, // Station column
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

                columnDefs: [{
                    targets: [0],
                    width: "5%"
                }, ],
                order: [
                    [1, 'asc']
                ],
                rawColumns: [0],
            });
            const ReadAndSignTableStaff = $('#kt_table_read_and_sign_library_staff').DataTable({
                processing: true,
                serverSide: true,
                searching: true,
                fixedHeader: true,  
                scrollX: true,  
                fixedColumns: {
                    leftColumns:4,
                },
                ajax: {
                    url: "{{ route('admin.ReadAndSign_filter.index') }}", // Ensure this route returns the correct data for staff
                    type: "GET",
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'staff',
                        name: 'staff',
                        class: 'text-nowrap'
                    }, // Use 'staff' instead of 'users.name'
                    {
                        data: 'station',
                        name: 'station',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'viewed_at',
                        name: 'viewed_at',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'signed_at',
                        name: 'signed_at',
                        class: 'text-nowrap'
                    },
                ],
                columnDefs: [{
                        targets: [0],
                        width: "5%"
                    },
                    {
                        targets: [1],
                        width: "5%"
                    },
                ],
                order: [
                    [1, 'asc']
                ],
                rawColumns: [0],
            });
        </script>
    @endpush

</x-default-layout>
