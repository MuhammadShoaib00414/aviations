<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        User Tracker
    @endsection
    <div class=" d-flex align-items-start mb-1">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" class="secondStep">User Tracker</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                data-bs-toggle="tab" href="#loginTracking" aria-selected="true" role="tab" tabindex="-1">
                Login Tracking</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#pageView" aria-selected="false" role="tab" tabindex="-1">
                Page View</button>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane show  active" id="loginTracking" role="loginTracking">
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                            class="input rounded py-2 w-250px ps-15" placeholder="Search ">
                    </div>
                </div>

                <div class="col-sm-5 mt-1 m-t-1">
                    <div class="d-flex justify-content-end exportBtns pe-9">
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
                                            <select class="form-select form-select-sm form-select-solid"
                                                name="filter_status" id="filter_status">
                                                <option selected="" value="Y">Online</option>
                                                <option value="N">Offline</option>&gt;
                                            </select>
                                        </div>
                                    </section>

                                    <div class="d-flex justify-content-end">
                                        <button
                                            class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                            data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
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
            <div class="table-responsive">
                <table class="table tableStandard mt-2">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5">No</th>
                            <th class="text-center align-middle text-nowrap px-5">First Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Last Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Base</th>
                            <th class="text-center align-middle text-nowrap px-5">Country</th>
                            <th class="text-center align-middle text-nowrap px-5">City</th>
                            <th class="text-center align-middle text-nowrap px-5">IP</th>
                            <th class="text-center align-middle text-nowrap px-5">Log Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>DE</td>
                            <td>Dusseldorf</td>
                            <td>123.321.321</td>
                            <td>2024-07-30 06:31</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>DE</td>
                            <td>Molbergen</td>
                            <td>963.3.369</td>
                            <td>2024-07-30 07:31</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>DE</td>
                            <td>Munster</td>
                            <td>951.15.951</td>
                            <td>2024-07-30 07:51</td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>DE</td>
                            <td>Ratingen</td>
                            <td>75.53.357</td>
                            <td>2024-07-30 08:15</td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>DE</td>
                            <td>Dusseldorf</td>
                            <td>123.321.321</td>
                            <td>2024-07-30 06:31</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>DE</td>
                            <td>Molbergen</td>
                            <td>963.3.369</td>
                            <td>2024-07-30 07:31</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>DE</td>
                            <td>Munster</td>
                            <td>951.15.951</td>
                            <td>2024-07-30 07:51</td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>DE</td>
                            <td>Ratingen</td>
                            <td>75.53.357</td>
                            <td>2024-07-30 08:15</td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>DE</td>
                            <td>Dusseldorf</td>
                            <td>123.321.321</td>
                            <td>2024-07-30 06:31</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>DE</td>
                            <td>Molbergen</td>
                            <td>963.3.369</td>
                            <td>2024-07-30 07:31</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>DE</td>
                            <td>Munster</td>
                            <td>951.15.951</td>
                            <td>2024-07-30 07:51</td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>DE</td>
                            <td>Ratingen</td>
                            <td>75.53.357</td>
                            <td>2024-07-30 08:15</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
        <div class="tab-pane" id="pageView">
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                            class="input rounded py-2 w-250px ps-15" placeholder="Search ">
                    </div>
                </div>

                <div class="col-sm-5 mt-1 m-t-1">
                    <div class="d-flex justify-content-end exportBtns pe-9">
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
                                            <select class="form-select form-select-sm form-select-solid"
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
            <div class="table-responsive">
                <table class="table tableStandard mt-2">
                    <thead>
                        <tr>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">No</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">First Name</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Last Name</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Base</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Module</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">URL</th>
                            <th colspan="2" class="text-center align-middle text-nowrap px-5">Required</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Access</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Log Date</th>
                        </tr>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5">Permissions</th>
                            <th class="text-center align-middle text-nowrap px-5">User Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>Staff Watch</td>
                            <td>Staff-watch/123321/edit</td>
                            <td>View</td>
                            <td></td>
                            <td class="text-success">GRANTED</td>
                            <td>2024-07-30 06:31</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>Staff Watch</td>
                            <td>Staff-watch/123321/edit</td>
                            <td>Edit</td>
                            <td></td>
                            <td class="text-success">GRANTED</td>
                            <td>2024-07-30 07:31</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>Staff Watch</td>
                            <td>Staff-watch/123321/edit</td>
                            <td>View</td>
                            <td></td>
                            <td class="text-success">GRANTED</td>
                            <td>2024-07-30 07:51</td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>Staff Watch</td>
                            <td>Staff-watch/123321/edit</td>
                            <td>Edit</td>
                            <td></td>
                            <td class="text-success">GRANTED</td>
                            <td>2024-07-30 08:15</td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>Staff Watch</td>
                            <td>Staff-watch/123321/edit</td>
                            <td>View</td>
                            <td></td>
                            <td class="text-success">GRANTED</td>
                            <td>2024-07-30 06:31</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>Staff Watch</td>
                            <td>Staff-watch/123321/edit</td>
                            <td>Edit</td>
                            <td></td>
                            <td class="text-success">GRANTED</td>
                            <td>2024-07-30 07:31</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>Staff Watch</td>
                            <td>Staff-watch/123321/edit</td>
                            <td>View</td>
                            <td></td>
                            <td class="text-success">GRANTED</td>
                            <td>2024-07-30 07:51</td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>Staff Watch</td>
                            <td>Staff-watch/123321/edit</td>
                            <td>Edit</td>
                            <td></td>
                            <td class="text-success">GRANTED</td>
                            <td>2024-07-30 08:15</td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>Staff Watch</td>
                            <td>Staff-watch/123321/edit</td>
                            <td>View</td>
                            <td></td>
                            <td class="text-success">GRANTED</td>
                            <td>2024-07-30 06:31</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>Staff Watch</td>
                            <td>Staff-watch/123321/edit</td>
                            <td>Edit</td>
                            <td></td>
                            <td class="text-success">GRANTED</td>
                            <td>2024-07-30 07:31</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>Staff Watch</td>
                            <td>Staff-watch/123321/edit</td>
                            <td>View</td>
                            <td></td>
                            <td class="text-success">GRANTED</td>
                            <td>2024-07-30 07:51</td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>Shubh</td>
                            <td>Opmanyu</td>
                            <td>DUS</td>
                            <td>Staff Watch</td>
                            <td>Staff-watch/123321/edit</td>
                            <td>Edit</td>
                            <td></td>
                            <td class="text-success">GRANTED</td>
                            <td>2024-07-30 08:15</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-default-layout>
