<style>
    .view {
        margin: auto;
        width: 100%;
        white-space: nowrap;
    }

    .sticky-col {
        position: -webkit-sticky;
        position: sticky;
        border: 1px solid #ddd !important;
        background-color: white !important;
    }

    .first-col {
        width: 50px;
        min-width: 50px;
        max-width: 50px;
        background-color: white !important;
        left: 0px;
    }

    .second-col {
        width: 150px;
        min-width: 150px;
        max-width: 150px;
        background-color: white !important;
        left: 50px;
    }

    .third-col {
        width: 150px;
        min-width: 150px;
        max-width: 150px;
        background-color: white !important;
        left: 200px;
    }
</style>

<div class="row mt-2">
    <div class="col searchCol">
        <div class="d-flex align-items-center position-relative my-1">
            <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                class="input rounded py-2 w-250px ps-15" placeholder="Search ">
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

<div class="view table-responsive">
    <table class="table tableStandard" id="kt_table_handling_airlines">
        {{-- <thead>
            <tr>
                <th class="text-nowrap px-5">No.</th>
                <th class="text-nowrap px-5">Name</th>
                <th class="text-nowrap px-5">IATA Code</th>
                <th class="text-nowrap px-5">Airlines</th>
            </tr>
        </thead>
        <tbody></tbody> --}}
        <thead>
            <tr>
                <th class="sticky-col first-col">No</th>
                <th class="sticky-col second-col">Name</th>
                <th class="sticky-col third-col">IATA</th>
                <th>Employer</th>
                <th>Employer</th>
                <th>Employer</th>
                <th>Employer</th>
                <th>Employer</th>
                <th>Employer</th>
                <th>Employer</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="sticky-col first-col">1</td>
                <td class="sticky-col second-col">Mark</td>
                <td class="sticky-col third-col">Mark</td>
                <td>Ham</td>
                <td>Micro</td>
                <td>Micro</td>
                <td>Micro</td>
                <td>Micro</td>
                <td>Micro</td>
                <td>Micro</td>
            </tr>
            <tr>
                <td class="sticky-col first-col">2</td>
                <td class="sticky-col second-col">Jacob</td>
                <td class="sticky-col third-col">Jacob</td>
                <td>Smith</td>
                <td>Adob Adob Adob AdobAdob Adob Adob Adob Adob</td>
                <td>Adob Adob Adob AdobAdob Adob Adob Adob Adob</td>
                <td>Adob Adob Adob AdobAdob Adob Adob Adob Adob</td>
                <td>Adob Adob Adob AdobAdob Adob Adob Adob Adob</td>
                <td>Adob Adob Adob AdobAdob Adob Adob Adob Adob</td>
                <td>Adob Adob Adob AdobAdob Adob Adob Adob Adob</td>
                <td>Adob Adob Adob AdobAdob Adob Adob Adob Adob</td>
            </tr>
            <tr>
                <td class="sticky-col first-col">3</td>
                <td class="sticky-col second-col">Larry</td>
                <td class="sticky-col third-col">Larry</td>
                <td>Wen</td>
                <td>Goog Goog Goog GoogGoog Goog Goog Goog Goog Goog</td>
                <td>Goog Goog Goog GoogGoog Goog Goog Goog Goog Goog</td>
                <td>Goog Goog Goog GoogGoog Goog Goog Goog Goog Goog</td>
                <td>Goog Goog Goog GoogGoog Goog Goog Goog Goog Goog</td>
                <td>Goog Goog Goog GoogGoog Goog Goog Goog Goog Goog</td>
                <td>Goog Goog Goog GoogGoog Goog Goog Goog Goog Goog</td>
                <td>Goog Goog Goog GoogGoog Goog Goog Goog Goog Goog</td>
            </tr>
        </tbody>
    </table>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@push('scripts')
    <script>
    $(window).on('load', function() {
        airlineTables = $('#kt_table_handling_airlines').DataTable({
            search: {
                custom: true,
                selector: $('[name="datatables-search"]')
            },
            processing: true,
            serverSide: true,
            searching: false,
            enableExport: true,
            paging: false,
            reportName: "Export Handling Airlines",
            pageLength: 50,
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    sortable: false,
                    class: 'fw-bold'
                },
                {
                    data: 'name',
                    class: 'text-nowrap text-start'
                },
                {
                    data: 'code'
                },
                {
                    data: 'country'
                },
                {
                    data: 'status'
                },
                {
                    data: 'actions',
                    class: 'text-center',
                    searchable: false,
                    sortable: false
                },
            ],
            routes: {
                index: "{{ route('admin.airlines.index') }}",
            },
            order: [
                [1, 'ASC']
            ]
        });
            $('.btn-filter-reset, .btn-filter-apply').on('click', (e) => {
                const btn = $(e.currentTarget);
                const filter_status = $('[name="filter_status"]');
                if (btn.is('.btn-filter-apply')) {
                    airlineTables.data.filter_status = filter_status.val();
                }
                if (btn.is('.btn-filter-reset')) {
                    airlineTables.data.filter_status = 'Active';
                    filter_status.eq(1).prop('selected', true);
                }
                airlineTables.refreshTable();
            });
        });
    </script>
@endpush
