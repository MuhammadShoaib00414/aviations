<div class="add-button col-lg-2 py-6 text-center text-md-start">
    <button class="border-0 py-4 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal" data-bs-target="#addaircraft">
        <span class="rounded me-1 text-white py-1 px-2" style="background: #00a100;">+</span>
        Add Airport
    </button>
</div>

<div class="d-flex flex-stack mb-5">
    <div class="d-flex align-items-center position-relative my-1">
        <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
            <span class="path1"></span>
            <span class="path2"></span>
        </i>
        <input type="text" data-kt-docs-table-filter="search" name="datatables-search" class="form-control form-control-solid w-250px ps-15" placeholder="Search Airports"/>
    </div>
    <div class="d-flex justify-content-end">
        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
            <i class="ki-duotone ki-exit-down fs-2">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            Export Report
        </button>
        <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
        <div  data-kt-docs-table-toolbar="base">
            <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                <i class="ki-duotone ki-filter fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                Filters
            </button>
            <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true" id="kt-toolbar-filter">
                <div class="px-7 py-5">
                    <div class="fs-4 text-dark fw-bold">Filter Options</div>
                </div>
                <div class="separator border-gray-200"></div>
                <div class="px-7 py-5">
                    <section class="mb-10">
                        <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                        <div class="d-flex flex-column flex-wrap fw-semibold">
                            <select class="form-select form-select-sm form-select-solid" name="filter_status" id="filter_status">
                                <option selected value="Active">Online</option>
                                <option value="Inactive">Offline</option>>
                            </select>
                        </div>
                    </section>

                    <div class="d-flex justify-content-end">
                        <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                        <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="addaircraft" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="background: #F4F6FC;">
            <div class="modal-header" style="background: #4e54c8;color: white !important;font-weight: 0 !important;padding: 5px !important;">
                <h5 class="modal-title" id="toddlersLabel" style="width: 39%;color: white;font-size: 14px;font-weight: 100 !important;white-space: nowrap;">
                    <img src="{{image('modal-icon.png')}}" style="width: 9%;padding: 0px 2px 3px 2px;">
                    Add New Airport
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;background: #f30012;border: none;border-radius: 100%;width: 25px;height: 25px;">
                    <span aria-hidden="true" style="font-size: 22px;position: relative;top: -6px;*">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-12">
                        <label style="margin-left: 11%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 20%;text-align: left;">ICAO</label>
                        <input type="text" style="width: 55%;border: none;" placeholder="Enter ICAO Code">
                    </div>
                    <div class="col-sm-12">
                        <label style="margin-left: 11%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 20%;text-align: left;">IATA</label>
                        <input type="text" style="width: 55%;border: none;" placeholder="Enter IATA Code">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="" style="float: inline-end;color: white;background: green;border: none;padding: 2px 16px;">Add
                    Airport</button>
            </div>
        </div>
    </div>
</div>

<table class="table table-condensed table-striped table-bordered table-sm align-middle" id="kt_table_handling_airports">
    <thead class="bg-gray-300">
        <tr>
            <th scope="col">No.</th>
            <th scope="col">Name</th>
            <th scope="col">IATA</th>
            <th scope="col">ICAO</th>
            <th scope="col">City</th>
            <th scope="col">Country</th>
            <th scope="col">Time-zone</th>
            <th scope="col">Handling&nbsp;Airports</th>
            <th scope="col">Staff&nbsp;Locations</th>
            <th scope="col">Flight&nbsp;Watch</th>
            <th scope="col">Email&nbsp;Forwarding</th>
            <th class="no_export" scope="col">Actions</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>
@push('scripts')
    <script>
        $(window).on('load', function () {
           const TblCrud = new Crud({
                search: {
                    custom: true,
                    selector: $('[name="datatables-search"]')
                },
                data: {
                    filter_status: 'Active',
                },
                enableExport: true,
                reportName: "Export Handling Airports",
                datatables: "#kt_table_handling_airports",
                pageLength: 50,
                columns: [
                    { data: 'DT_RowIndex', searchable: false, sortable: false, class: 'fw-bold' },
                    { data: 'name', class: 'w-100px'  },
                    { data: 'iata_code' },
                    { data: 'icao_code' },
                    { data: 'city' },
                    { data: 'country' },
                    { data: 'timezone' },
                    { data: 'handling_airports', class: 'text-center' },
                    { data: 'staff_locations', class: 'text-center' },
                    { data: 'flight_watch', class: 'text-center' },
                    { data: 'email_fordwarding', class: 'text-center' },
                    { data: 'actions', class: 'text-center', searchable: false, sortable: false },
                ],
                routes: {
                    index: "{{route('admin.airports.index')}}",
                },
                order: [[1, 'ASC']]
            });
            $('.btn-filter-reset, .btn-filter-apply').on('click', (e) => {
                const btn           = $(e.currentTarget);
                const filter_status = $('[name="filter_status"]');
                if(btn.is('.btn-filter-apply')){
                    TblCrud.data.filter_status   = filter_status.val();
                }
                if(btn.is('.btn-filter-reset')){
                    TblCrud.data.filter_status   = 'Active';
                    filter_status.eq(1).prop('selected', true);
                }
                TblCrud.refreshTable();
            });
        });
    </script>
@endpush
