<div class="row mt-2">
    <div class="col searchCol ">
        <div class="d-flex align-items-center position-relative">
            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" id="airlineOperatorSearch" name="datatables-search"
                class="input rounded py-2 w-250px ps-15" placeholder="Search">
        </div>
    </div>
    <div class="col-sm-5 mt-1 ">
        <div class="d-flex justify-content-end exportBtns">
            <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                data-kt-menu-placement="bottom-end">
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
                <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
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

<div class="data-table table-responsive align-middle ">
    <table class="table mt-4 align-middle" id="kt_table_handling_airlines">
        <thead>
            <tr>
                <th class="text-center text-nowrap align-middle py-3 px-5 w-1">No</th>
                <th class="text-center text-nowrap align-middle py-3 px-5 p-0" onclick="sortTableByLogo()">
                    Logo
                </th>
                <th class="text-center text-nowrap align-middle py-3 px-5">Name</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">ICAO</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">IATA</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">IATA Form No</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">Contact 1</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">Contact 2</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">Contact 3</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">Contact 4</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">Action</th>
            </tr>

        </thead>
    </table>
</div>

@push('scripts')
    <script>
        $(window).on('load', function() {
            Operatortables = $('#kt_table_handling_airlines').DataTable({
                processing: true,
                enableExport: true,
                paging: false,
                searching: false,
                lengthChange: false,
                fixedHeader: true,
                scrollX: true,
                reportName: "Export Handling Airlines Services",
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 3,
                    rightColumns: 1
                },
                ajax: {
                    url: "{{ route('admin.airlines.index') }}",
                    type: "GET",
                    data: function(d) {
                        d.filter_status = $('[name="filter_status"]').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: true,
                        class: 'fw-bold p-0'
                    },
                    {
                        data: 'picture',
                        class: ' p-0',
                        orderable: true
                    },
                    {
                        data: 'name',
                        class: 'text-start py-3'
                    },
                    {
                        data: 'icao'
                    },
                    {
                        data: 'iata'
                    },
                    {
                        data: 'iata_form'
                    },
                    {
                        data: 'contact1'
                    },
                    {
                        data: 'contact2'
                    },
                    {
                        data: 'contact3'
                    },
                    {
                        data: 'contact4'
                    },
                    {
                        data: 'actions'
                    },
                ],
                order: [
                    [2, 'asc']
                ], // Default sorting by Name (you can change this)
                columnDefs: [{
                    targets: 1, // Target the "Logo" column (picture)
                    orderable: true,
                    type: 'alt-text',
                }]
            });
            $.fn.dataTable.ext.order['alt-text'] = function(settings, colIndex) {
                return this.api()
                    .column(colIndex, {
                        order: 'applied'
                    })
                    .nodes()
                    .map(function(td, i) {
                        return $(td).find('img').attr('alt') || ''; // Extract alt text
                    });
            };
            $('#airlineOperatorSearch').on('keyup', function() {
                Operatortables.search($('#airlineOperatorSearch').val()).draw();
            });

            $('.btn-filter-reset, .btn-filter-apply').on('click', function(e) {
                const btn = $(e.currentTarget);
                const filter_status = $('[name="filter_status"]');

                if (btn.is('.btn-filter-apply')) {
                    Operatortables.settings()[0].ajax.data.filter_status = filter_status.val();
                }

                if (btn.is('.btn-filter-reset')) {
                    Operatortables.settings()[0].ajax.data.filter_status = 'Y';
                    filter_status.eq(1).prop('selected', true);
                }

                Operatortables.ajax.reload();
            });

            $(document).on('click', '[id^="AirlineDelete"]', function() {
                if (confirm('Are you sure you want to delete this item?')) {
                    var id = $(this).attr('data-id');
                    $.ajax({
                        url: '/admin/airlines/' + id,
                        type: 'POST',
                        data: {
                            '_method': 'DELETE'
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            // Operatortables.ajax.reload();
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        },
                        error: function(xhr, status, error) {
                            console.error('Error deleting airline:', error);
                            toastr.error("Failed to delete airline.");
                        }
                    });
                }
            });

        });
    </script>
@endpush
