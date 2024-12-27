<div class="row mt-2">
    <div class="col searchCol ">
        <div class="d-flex align-items-center position-relative">
            <i  >
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" id="airlineOperatorSearch" name="datatables-search"
                 class="input rounded py-2 w-250px ps-4" placeholder="Search">
        </div>
    </div>
    <div class="col-sm-5 mt-1 ">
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
<div class="table-responsive ">
    <table class="table  no-footer mt-4 align-middle" id="kt_table_handling_airline_info">
        <thead>
            <tr>
                <th nowrap="nowrap"  class="text-center align-middle px-0 w-1">No.</th>
                <th nowrap="nowrap"  class="text-center align-middle px-0">Logo</th>
                {{-- <th nowrap="nowrap"  class="text-center align-middle px-0">Name</th> --}}
                <th nowrap="nowrap" class="text-center align-middle px-0">IATA</th>
                <th nowrap="nowrap" class="text-center align-middle px-0">ICAO</th>
            </tr>
        </thead>
    </table>
</div>
@push('scripts')
<script>
    $('#airline_info').on('click', function () {
        if ($.fn.DataTable.isDataTable('#kt_table_handling_airline_info')) {

            $('#kt_table_handling_airline_info').DataTable().destroy();
        }

        // var table_1 = $('#kt_table_handling_airline_info').DataTable();
        // table_1.destroy();

        Airline_Info_tables = $('#kt_table_handling_airline_info').DataTable({
            processing: true,
            serverSide: true,
            search: {
                custom: true,
                selector: $('[name="datatables-search"]')
            },
            enableExport: true,
            paging: false,
            reportName: "Export Handling Airlines Infos",
            lengthChange: false,
            fixedHeader: {
                header: true,
                footer: false
            },
            scrollX: true,
            // fixedColumns: {
            //     leftColumns: 3,
            //     rightColumns: 1
            // },
            order: [[2, 'asc']], // Order by the 'name' column (index 2)

            ajax: {
                url: "{{ route('admin.airline-info.index') }}",
                data: {
                    filter_status: 'Y',
                },
                type: "GET",
            },
            columns: [
                { data: 'DT_RowIndex', searchable: false, orderable: false, class: 'fw-bold p-0' }, // Not sortable
                { data: 'picture', class: 'p-0', orderable: false }, // Not sortable
                // { data: 'name', class: 'w-150px text-start py-3 h-35px' }, // Sortable
                { data: 'iata' }, // Sortable
                { data: 'icao' }, // Sortable
            ],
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
    });

</script>
@endpush
