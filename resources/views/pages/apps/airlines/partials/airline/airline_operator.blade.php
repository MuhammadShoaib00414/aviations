<div class="row mt-2">
    {{-- <div class="col searchCol ">
        <div class="d-flex align-items-center position-relative">
            <i  >
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" id="airlineOperatorSearch" name="datatables-search"
                 class="input rounded py-2 w-250px ps-4" placeholder="Search">
        </div>
    </div> --}}
    <div class="col-sm-12 mt-1 ">
        <div class="d-flex justify-content-end exportBtns">
            @can('Airline Operator Export')
            <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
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
            @endCan
            <div id="kt_datatable_export_buttons" class="d-none"></div>
            @can('Airline Operator Fillter')

            <div data-kt-docs-table-toolbar="base">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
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
            @endCan
        </div>
    </div>
</div>

<div class="table-responsive align-middle ">
    <table class="table mt-4 align-middle" id="kt_table_handling_airlines">
        <thead>
            <tr>
                <th class="text-center text-nowrap align-middle py-3 px-5 w-1">No</th>
                <th class="text-center text-nowrap align-middle py-3 px-5 p-0">
                    Airline
                </th>
                <th class="text-center text-nowrap align-middle py-3 px-1 w-65px">IATA</th>
                <th class="text-center text-nowrap align-middle py-3 px-1 w-65px">ICAO</th>
                <th class="text-center text-nowrap align-middle py-3 px-2 w-65px">IATA Form No</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">Contact 1</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">Contact 2</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">Contact 3</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">Contact 4</th>
                <th class="text-center text-nowrap align-middle py-3 px-5 w-175px">Action</th>
            </tr>

        </thead>
    </table>
</div>

@push('scripts')
    <script>
         $.fn.dataTable.ext.order['data-attribute'] = function(settings, colIndex) {
            return this.api()
                .column(colIndex, { order: 'applied' })
                .nodes()
                .map(function(td, i) {
                    return $(td).attr('data-sort') || '';
                });
        };
        $(window).on('load', function() {
            // var table_1 = $('#kt_table_handling_airlines').DataTable();
            // table_1.destroy();

            if ($.fn.DataTable.isDataTable('#kt_table_handling_airlines')) {

                    $('#kt_table_handling_airlines').DataTable().destroy();
                }

            Operatortables = $('#kt_table_handling_airlines').DataTable({
                processing: true,
            searching: true,
            paging: true,
            pageLength: 500,
            lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
            dom: 'lfrtip',
            fixedHeader: true,
            scrollX: true,   // Enable horizontal scrolling
                reportName: "Export Handling Airlines Services",
                ajax: {
                    url: "{{ route('admin.airlines.index') }}",
                    type: "GET",
                    data: function(d) {
                        d.filter_status = $('[name="filter_status"]').val();
                    }
                },
                columns: [{
                        data: null,
                        searchable: false,
                        orderable: false,
                        class: 'fw-bold p-0'
                    },
                    {
                        data: 'picture',
                        class: 'p-0',
                        orderable: true,
                    },
                    {
                        data: 'iata',
                        orderable: true
                    },
                    {
                        data: 'icao',
                        orderable: true,
                        class: 'h-35px'
                    },
                    {
                        data: 'iata_form',
                        orderable: true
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
                        data: 'actions',
                        class: 'text-center w-150px',
                        orderable: false // Actions typically do not need sorting
                    }
                ],
                order: [
                    [2, 'asc']
                ],
                columnDefs: [{
                    targets: 1,
                    orderable: true,
                    type: 'data-attribute',
                }],
                drawCallback: function(settings) {
                    var table = this.api();
                    table.column(0, { order: 'applied' }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }
            });
            // $.fn.dataTable.ext.order['alt-text'] = function(settings, colIndex) {
            //     return this.api()
            //         .column(colIndex, {
            //             order: 'applied'
            //         })
            //         .nodes()
            //         .map(function(td, i) {
            //             return $(td).find('img').attr('alt') || ''; // Extract alt text
            //         });
            // };



            // $('#airlineOperatorSearch').on('keyup', function() {
            //     Operatortables.search($('#airlineOperatorSearch').val()).draw();
            // });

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
