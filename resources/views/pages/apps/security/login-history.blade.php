<x-default-layout>
    @section('title')
        Login History
    @endsection
    <style>
        .callout.callout-info {
            border-left-color: #117a8b;
        }

        .callout {
            border-left: 5px solid #e9ecef;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Security</a></li>
                <li><a href="#" class="secondStep">Login History</a></li>
            </ul>
        </div>
    </div>
    <div class="callout callout-info p-4 my-3 bg-white rounded shadow-sm">
        Login logs older than 6 months will be automatically deleted.
    </div>
    <div class="row mt-2">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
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
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-4 tableStandard">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Username</th>
                    <th class="text-center align-middle text-nowrap px-5">IP Address</th>
                    <th class="text-center align-middle text-nowrap px-5">Date & Time</th>
                    <th class="text-center align-middle text-nowrap px-5">Login Status</th>
                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="">1</td>
                    <td class="">Ander Romaniaka</td>
                    <td class="">46.36.112.131</td>
                    <td class="">2024-11-24 10:15</td>
                    <td class=""><span
                            class="label-warning-PlnStaff rounded text-center p-1 text-light fw-normal">Successful</span>
                    </td>
                    <td class="d-flex justify-content-center">
                        <a href="{{url('live-traffic')}}" target="_blank">
                            <button type="submit"
                                class="submitButton fs-8 h-20px my-0 d-flex justify-content-between align-items-center w-95px me-0">
                                IP Lookup
                                <i class="fa-search fs-7 fa-solid"></i>
                            </button>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td class="">2</td>
                    <td class="">Orge Mathew</td>
                    <td class="">185.119.3.140</td>
                    <td class="">2024-12-06 18:21</td>
                    <td class=""><span
                            class="label-warning-PlnStaff rounded text-center p-1 text-light fw-normal">Successful</span>
                    </td>
                    <td class="d-flex justify-content-center">
                        <a href="{{url('live-traffic')}}" target="_blank">
                            <button type="submit"
                                class="submitButton fs-8 h-20px my-0 d-flex justify-content-between align-items-center w-95px me-0">
                                IP Lookup
                                <i class="fa-search fs-7 fa-solid"></i>
                            </button>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td class="">3</td>
                    <td class="">Linea Keblucia</td>
                    <td class="">41.140.209.153</td>
                    <td class="">2024-12-11 22:04</td>
                    <td class=""><span
                            class="label-red rounded text-center p-1 text-light fw-nd-flex justify-content-centerormal">Failed</span>
                    </td>
                    <td class="d-flex justify-content-center">
                        <a href="{{url('live-traffic')}}" target="_blank">
                            <button type="submit"
                                class="submitButton fs-8 h-20px my-0 d-flex justify-content-between align-items-center w-95px me-0">
                                IP Lookup
                                <i class="fa-search fs-7 fa-solid"></i>
                            </button>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td class="">4</td>
                    <td class="">Carmelio Foller</td>
                    <td class="">185.191.171.19</td>
                    <td class="">2024-12-19 07:32</td>
                    <td class=""><span
                            class="label-warning-PlnStaff rounded text-center p-1 text-light fw-normal">Successful</span>
                    </td>
                    <td class="d-flex justify-content-center">
                        <a href="{{url('live-traffic')}}" target="_blank">
                            <button type="submit"
                                class="submitButton fs-8 h-20px my-0 d-flex justify-content-between align-items-center w-95px me-0">
                                IP Lookup
                                <i class="fa-search fs-7 fa-solid"></i>
                            </button>
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    @push('scripts')
        <script></script>
    @endpush
</x-default-layout>
