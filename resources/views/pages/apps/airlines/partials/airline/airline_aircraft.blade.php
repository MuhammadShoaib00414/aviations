    <ul class="nav nav-tabs nav-line-tabs" role="tablist" style="border-bottom: none;">
        @can('Airline Detail A/c Type')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" id="subTabActype" href="#tabactype" data-bs-toggle="tab"
                    class="nav-link top-button py-0 px-2 fs-6 mt-2 active"
                    style="background:#eeeeef;border-radius: 0;margin: 4px;color: black;">
                    A/C Type
                </a>
            </li>
        @endCan
        @can('Airline Detail Sub Fleet')
            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button py-0 px-2 fs-6 mt-2" id="subTabSubfleet" role="tab" aria-selected="false"
                    href="#tabsubfleet" data-bs-toggle="tab"
                    style="background: #eeeeef;border-radius: 0;margin: 4px;color: black;" tabindex="-1">
                    Sub Fleet
                </a>
            </li>
        @endCan
        @can('Airline Detail A/c Registration')
            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button py-0 px-2 fs-6 mt-2" id="subTabRegistration" role="tab"
                    aria-selected="false" href="#tabreg" data-bs-toggle="tab"
                    style="background: #eeeeef;border-radius: 0;margin: 4px;color: black;" tabindex="-1">
                    A/C Registration
                </a>
            </li>
        @endCan

    </ul>

    <div class="tab-content mb-2">
        <div class="tab-pane fade active show" id="tabactype" role="tabpanel" aria-labelledby="flightsTab-tab">

            <div class="row mt-2">
                {{-- <div class="col searchCol ">
                            <div class="d-flex align-items-center position-relative">
                                <i>
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" id="airlineOperatorSearch"
                                    name="datatables-search" class="input rounded py-2 w-250px ps-4"
                                    placeholder="Search" fdprocessedid="1ijwd">
                            </div>
                        </div> --}}
                <div class="col mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end" fdprocessedid="5ytvr9">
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
                                <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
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
                            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end" fdprocessedid="6e9sr">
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

            <div class="data-table table-responsive align-middle">
                <table class="table mt-4 align-middle" id="kt_table_handling_aircraft">
                    <thead class="text-center">
                        <tr>
                            <th rowspan="2" class="px-1 align-middle">Id</th>
                            <th rowspan="1" class="px-5 align-middle" colspan="3">Aircraft Type</th>
                            <th rowspan="1" class="px-5 align-middle" colspan="3">Airline</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Sub Fleet</th>
                            <th rowspan="1" class="px-5 align-middle" colspan="4">Default Configuration</th>
                            <th colspan="2" class="px-5 align-middle" nowrap="nowrap">FCM Requirements</th>
                            <th colspan="2" class="px-5 align-middle" nowrap="nowrap">CCM Requirements</th>
                            <th colspan="2" class="px-5 align-middle" nowrap="nowrap"> Configuration</th>
                            <th rowspan="1" class="px-5 align-middle" colspan="5">Specialization</th>
                        </tr>
                        <tr>
                            <th class="px-5 align-middle" nowrap="nowrap">Name</th>
                            <th class="px-5 align-middle" nowrap="nowrap">IATA</th>
                            <th class="px-5 align-middle" nowrap="nowrap">ICAO</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Airline</th>
                            <th class="px-5 align-middle" nowrap="nowrap">IATA</th>
                            <th class="px-5 align-middle" nowrap="nowrap">ICAO</th>
                            <th class="px-5 align-middle" nowrap="nowrap">F</th>
                            <th class="px-5 align-middle" nowrap="nowrap">C</th>
                            <th class="px-5 align-middle" nowrap="nowrap">W</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Y</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Policy</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Policy</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Crew</th>
                            <th class="px-5 align-middle" nowrap="nowrap">passenger</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Speed</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Ceiling</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Range</th>
                            <th class="px-5 align-middle" nowrap="nowrap">MTOW</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Landing Weight</th>

                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="tabsubfleet" role="tabpanel" aria-labelledby="flightsTab-tab">

            <div class="row">
                {{-- <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i>
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-filter="search" name="datatables-search"
                                    class="form-control form-control-solid w-250px ps-15" placeholder="Search ">
                            </div>
                        </div> --}}
                <div class="col mt-1 m-t-1">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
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
                                <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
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
            <div class="data-table table-responsive align-middle">
                <table class="table mt-4 align-middle" id="kt_table_handling_subfleet">
                    <thead class="text-center">
                        <tr>
                            <th rowspan="2" class="px-1 align-middle">Id</th>
                            <th rowspan="1" class="px-5 align-middle" colspan="3">Aircraft Type</th>
                            <th rowspan="1" class="px-5 align-middle" colspan="3">Airline</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Sub Fleet</th>
                            <th rowspan="1" class="px-5 align-middle" colspan="4">Default Configuration</th>
                            <th colspan="2" class="px-5 align-middle" nowrap="nowrap">FCM Requirements</th>
                            <th colspan="2" class="px-5 align-middle" nowrap="nowrap">CCM Requirements</th>
                            <th colspan="2" class="px-5 align-middle" nowrap="nowrap"> Configuration</th>
                            <th rowspan="1" class="px-5 align-middle" colspan="5">Specialization</th>
                        </tr>
                        <tr>
                            <th class="px-5 align-middle" nowrap="nowrap">Name</th>
                            <th class="px-5 align-middle" nowrap="nowrap">IATA</th>
                            <th class="px-5 align-middle" nowrap="nowrap">ICAO</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Airline</th>
                            <th class="px-5 align-middle" nowrap="nowrap">IATA</th>
                            <th class="px-5 align-middle" nowrap="nowrap">ICAO</th>
                            <th class="px-5 align-middle" nowrap="nowrap">F</th>
                            <th class="px-5 align-middle" nowrap="nowrap">C</th>
                            <th class="px-5 align-middle" nowrap="nowrap">W</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Y</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Policy</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Policy</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Crew</th>
                            <th class="px-5 align-middle" nowrap="nowrap">passenger</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Speed</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Ceiling</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Range</th>
                            <th class="px-5 align-middle" nowrap="nowrap">MTOW</th>
                            <th class="px-5 align-middle" nowrap="nowrap">Landing Weight</th>

                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="tabreg" role="tabpanel" aria-labelledby="flightsTab-tab">



            <ul class="nav nav-tabs nav-line-tabs" role="tablist">

                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="true" href="#tabactype2" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
                        tabindex="-1"> Airline
                        <span class="underline"></span>
                    </a>
                </li>


                <li class="nav-item-inner ms-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#other_operator_tab" data-bs-toggle="tab"
                        id="other_operator"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
                        Other Operators
                        <span class="underline"></span>
                    </a>
                </li>

            </ul>

            <div class="tab-content mb-2">
                <div class="tab-pane fade show active" id="tabactype2" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    <div class="row">
                        {{-- <div class="col ms-0 searchCol">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i>
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" data-kt-filter="search" name="datatables-search"
                                        class="form-control form-control-solid w-250px ps-15" placeholder="Search ">
                                </div>
                            </div> --}}
                        <div class="col mt-1 m-t-1">
                            <div class="d-flex justify-content-end exportBtns">
                                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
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
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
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
                                    <button type="button" class="btn btn-primary btn-sm w-95px"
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
                                                    data-kt-docs-table-filter="reset">Reset
                                                </button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="filter">Apply
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table mt-4 align-middle tableStandard"
                            id="kt_table_handling_aircraft_registration">
                            <thead class="text-center">
                                <tr>
                                    <th rowspan="2" class="text-center align-middle px-5 text-nowrap">No</th>
                                    <th rowspan="2" class="text-center align-middle px-5 text-nowrap">AC Reg</th>
                                    <th rowspan="2" class="text-center align-middle px-5 text-nowrap">MVT</th>
                                    <th rowspan="2" class="text-center align-middle px-5 text-nowrap">HEX Code</th>
                                    <th colspan="3" class="text-center align-middle px-5 text-nowrap">Type</th>
                                    <th colspan="3" class="text-center align-middle px-5 text-nowrap">Airline</th>
                                    <th colspan="4" class="text-center align-middle px-5 text-nowrap">Configuration
                                    </th>
                                    <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Flexi Config
                                    </th>
                                    <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Engine</th>
                                    <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Delivered
                                    </th>
                                    <th rowspan="2" class="text-center align-middle px-5 text-nowrap">MSN</th>
                                    <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Line Number
                                    </th>
                                    <th rowspan="2" class="text-center align-middle px-5 text-nowrap">First Flight
                                    </th>
                                    <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Status</th>
                                    <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Email
                                        Forwarding</th>
                                    {{-- <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Action</th> --}}
                                </tr>
                                <tr>
                                    <th class="text-center align-middle px-5 text-nowrap">IATA</th>
                                    <th class="text-center align-middle px-5 text-nowrap">ICAO</th>
                                    <th class="text-center align-middle px-5 text-nowrap">Subfleet</th>
                                    <th class="text-center align-middle px-5 text-nowrap">Name</th>
                                    <th class="text-center align-middle px-5 text-nowrap">IATA</th>
                                    <th class="text-center align-middle px-5 text-nowrap">ICAO</th>
                                    <th class="text-center align-middle px-5 text-nowrap">F</th>
                                    <th class="text-center align-middle px-5 text-nowrap">C</th>
                                    <th class="text-center align-middle px-5 text-nowrap">W</th>
                                    <th class="text-center align-middle px-5 text-nowrap">Y</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="other_operator_tab" role="tabpanel" aria-labelledby="other_operator">
                    <div class="table-responsive">
                        <table class="table mt-4 align-middle tableStandard"
                               id="kt_table_other_operator">
                            <thead class="text-center">
                            <tr>
                                <th rowspan="2" class="text-center align-middle px-5 text-nowrap">No</th>
                                <th rowspan="2" class="text-center align-middle px-5 text-nowrap">AC Reg</th>
                                <th rowspan="2" class="text-center align-middle px-5 text-nowrap">MVT</th>
                                <th rowspan="2" class="text-center align-middle px-5 text-nowrap">HEX Code</th>
                                <th colspan="3" class="text-center align-middle px-5 text-nowrap">Type</th>
                                <th colspan="3" class="text-center align-middle px-5 text-nowrap">Owner
                                    Operator</th>
                                <th colspan="4" class="text-center align-middle px-5 text-nowrap">Configuration
                                </th>
                                <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Flexi Config
                                </th>
                                <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Engine</th>
                                <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Delivered
                                </th>
                                <th rowspan="2" class="text-center align-middle px-5 text-nowrap">MSN</th>
                                <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Line Number
                                </th>
                                <th rowspan="2" class="text-center align-middle px-5 text-nowrap">First Flight
                                </th>
                                <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Status</th>
                                <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Email
                                    Forwarding</th>
                                {{-- <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Action</th> --}}
                            </tr>
                            <tr>
                                <th class="text-center align-middle px-5 text-nowrap">IATA</th>
                                <th class="text-center align-middle px-5 text-nowrap">ICAO</th>
                                <th class="text-center align-middle px-5 text-nowrap">Subfleet</th>
                                <th class="text-center align-middle px-5 text-nowrap">Name</th>
                                <th class="text-center align-middle px-5 text-nowrap">IATA</th>
                                <th class="text-center align-middle px-5 text-nowrap">ICAO</th>
                                <th class="text-center align-middle px-5 text-nowrap">F</th>
                                <th class="text-center align-middle px-5 text-nowrap">C</th>
                                <th class="text-center align-middle px-5 text-nowrap">W</th>
                                <th class="text-center align-middle px-5 text-nowrap">Y</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>

            </div>


        </div>

    </div>

    @push('scripts')
        <script>
            // DataTables for Aircraft Type
            function loadAircraftTypes() {
                if ($.fn.DataTable.isDataTable('#kt_table_handling_aircraft')) {
                    $('#kt_table_handling_aircraft').DataTable().destroy();
                }
                var aicraftTable = $('#kt_table_handling_aircraft').DataTable({
                    processing: true,
                    serverSide: false,
                    pageLength: 500,
                    fixedHeader: true,
                    scrollX: true,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedColumns: {
                        leftColumns: 4
                    },
                    ajax: "{{ route('admin.airport-aircraft.index', ['id' => $id]) }}",
                    columns: [{
                            data: 'DT_RowIndex',
                            searchable: false,
                            orderable: false,
                            class: 'fw-bold'
                        },
                        {
                            data: 'name'
                        },
                        {
                            data: 'iata'
                        },
                        {
                            data: 'icao'
                        },
                        {
                            data: 'airline_name'
                        },
                        {
                            data: 'airline_iata'
                        },
                        {
                            data: 'airline_icao'
                        },
                        {
                            data: 'sub_fleet'
                        },
                        {
                            "data": "config_a"
                        },
                        {
                            "data": "config_c"
                        },
                        {
                            "data": "config_w"
                        },
                        {
                            "data": "config_y"
                        },
                        {
                            "data": "min_ccm"
                        },
                        {
                            "data": "policy_ccm"
                        },
                        {
                            "data": "min_fcm"
                        },
                        {
                            "data": "policy_fcm"
                        },
                        {
                            "data": "crew"
                        },
                        {
                            "data": "passenger"
                        },
                        {
                            "data": "speed"
                        },
                        {
                            "data": "ceiling"
                        },
                        {
                            "data": "range"
                        },
                        {
                            "data": "mtow"
                        },
                        {
                            "data": "landing_weight"
                        }

                    ],
                    order: [
                        [1, 'ASC']
                    ]
                });
                // $('[data-kt-docs-table-filter="search"]').on('keyup', function () {
                //     var searchText = $(this).val();
                //     aicraftTable.search(searchText).draw();
                // });
                aicraftTable.fixedHeader.adjust();
            }

            // DataTables for Subfleet
            function loadAircraftSubfleet() {
                if ($.fn.DataTable.isDataTable('#kt_table_handling_subfleet')) {
                    $('#kt_table_handling_subfleet').DataTable().destroy();
                }
                var subfleetTable = $('#kt_table_handling_subfleet').DataTable({
                    // processing: true,
                    // serverSide: true,
                    // pageLength: 500,
                    processing: true,
                    serverSide: false,
                    pageLength: 500,
                    fixedHeader: true,
                    scrollX: true,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedColumns: {
                        leftColumns: 4
                    },
                    ajax: "{{ route('admin.airport-subfleet.index', ['id' => $id]) }}",
                    columns: [{
                            data: 'DT_RowIndex',
                            searchable: false,
                            orderable: false,
                            class: 'fw-bold'
                        },
                        {
                            data: 'name'
                        },
                        {
                            data: 'iata'
                        },
                        {
                            data: 'icao'
                        },
                        {
                            data: 'airline_name'
                        },
                        {
                            data: 'airline_iata'
                        },
                        {
                            data: 'airline_icao'
                        },
                        {
                            data: 'sub_fleet'
                        },
                        {
                            "data": "config_a"
                        },
                        {
                            "data": "config_c"
                        },
                        {
                            "data": "config_w"
                        },
                        {
                            "data": "config_y"
                        },
                        {
                            "data": "min_ccm"
                        },
                        {
                            "data": "policy_ccm"
                        },
                        {
                            "data": "min_fcm"
                        },
                        {
                            "data": "policy_fcm"
                        },
                        {
                            "data": "crew"
                        },
                        {
                            "data": "passenger"
                        },
                        {
                            "data": "speed"
                        },
                        {
                            "data": "ceiling"
                        },
                        {
                            "data": "range"
                        },
                        {
                            "data": "mtow"
                        },
                        {
                            "data": "landing_weight"
                        }

                    ],
                    order: [
                        [1, 'ASC']
                    ]
                });
                subfleetTable.fixedHeader.adjust();
                /*$('[data-kt-docs-filter="search"]').on('keyup', function () {
                    var searchText = $(this).val();
                    subfleetTable.search(searchText).draw();
                });*/
            }

            function loadAircraftRegistration() {
                if ($.fn.DataTable.isDataTable('#kt_table_handling_aircraft_registration')) {
                    $('#kt_table_handling_aircraft_registration').DataTable().destroy();
                }
                var aircraftRegTable = $('#kt_table_handling_aircraft_registration').DataTable({
                    processing: true,
                    searching: true,
                    serverSide: false,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    fixedHeader: true,
                    scrollX: true,
                    dom: 'lfrtip',

                    // autoWidth: false,
                    fixedColumns: {
                        leftColumns: 4
                    },

                    ajax: "{{ route('admin.airport-aircraft_registration.index', ['id' => $id]) }}",
                    columns: [{
                            data: 'DT_RowIndex',
                            searchable: false,
                            orderable: false,
                            class: 'fw-bold'
                        },

                        {
                            data: 'name',
                            "class": "text-nowrap px-5"
                        },
                        {
                            data: "mvt_name",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "hex_code",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: 'icao'
                        },
                        {
                            data: 'iata'
                        },
                        {
                            data: "type_subfleet",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },

                        {
                            data: "airline_name",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },

                        {
                            data: 'airline_iata'
                        },
                        {
                            data: 'airline_icao'
                        },
                        {
                            data: "config_a",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "config_c",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "config_w",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "config_y",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "flexi_config",
                            class: "text-nowrap px-5",
                            render: function(data, type, row) {
                                if (data === 1) {
                                    return '<span class="badge badge-light-success">Yes</span>';
                                } else {
                                    return '<span class="badge badge-light-danger">No</span>';
                                }
                            }
                        },
                        {
                            data: "engine_name",
                            class: "text-nowrap px-5",
                            render: function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "delivery_date",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "msn",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "line_number",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "first_flight",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "airframe_status",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                if (data === 1) {
                                    return '<span class="badge badge-light-success">Active</span>';
                                } else {
                                    return '<span class="badge badge-light-danger">Inactive</span>';
                                }
                            }
                        },
                        {
                            data: "stop_emails",
                            "render": function(data, type, row) {
                                if (data === null || data === 0) {
                                    return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px" viewBox="0 0 16 16">' +
                                        '<path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path>' +
                                        '</svg>';
                                } else {
                                    return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-lg text-success w-15px h-16px" viewBox="0 0 16 16">' +
                                        '<path d="M6.61 11.22a.75.75 0 0 0 1.08 0l5.5-5.5a.75.75 0 0 0-1.06-1.06L7.5 9.44 5.97 7.91a.75.75 0 0 0-1.06 1.06l2.5 2.5z"></path>' +
                                        '</svg>';
                                }
                            }
                        },

                        // { data: 'actions' },
                    ],
                    // order: [[1, 'ASC']]
                });

                // $('[data-kt-filter="search"]').on('keyup', function () {
                //     var searchText = $(this).val();
                //     aircraftRegTable.search(searchText).draw();
                // });
                // $.fn.dataTable.tables({ visible: true, api: true }).fixedHeader.adjust();
                aircraftRegTable.fixedHeader.adjust();
            }

            function loadOtherOperators() {
                if ($.fn.DataTable.isDataTable('#kt_table_other_operator')) {
                    $('#kt_table_other_operator').DataTable().destroy();
                }
                var aircraftRegTable = $('#kt_table_other_operator').DataTable({
                    processing: true,
                    searching: true,
                    serverSide: false,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    fixedHeader: true,
                    scrollX: true,
                    dom: 'lfrtip',

                    // autoWidth: false,
                    fixedColumns: {
                        leftColumns: 4
                    },

                    ajax: "{{ route('admin.airport-aircraft_operator.index', ['id' => $id]) }}",
                    columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        orderable: false,
                        class: 'fw-bold'
                    },

                        {
                            data: 'name',
                            "class": "text-nowrap px-5"
                        },
                        {
                            data: "mvt_name",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "hex_code",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: 'icao'
                        },
                        {
                            data: 'iata'
                        },
                        {
                            data: "type_subfleet",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            "data": "owner_operator_name",
                            "class": "text-nowrap px-5 align-middle",
                            "render": function(data, type, row) {
                                return '<a href="' + '{{ url('/admin/airlines/list') }}/' + row
                                    .owner_operator_id + '">' + data + '</a>';
                            }
                        },
                        {
                            "data": "owner_operator_iata",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return '<a href="' + '{{ url('/admin/airlines/list') }}/' + row
                                    .owner_operator_id + '">' + data + '</a>';
                            }
                        },
                        {
                            "data": "owner_operator_icao",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return '<a href="' + '{{ url('/admin/airlines/list') }}/' + row
                                    .owner_operator_id + '">' + data + '</a>';
                            }
                        },

                        {
                            data: "config_a",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "config_c",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "config_w",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "config_y",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "flexi_config",
                            class: "text-nowrap px-5",
                            render: function(data, type, row) {
                                if (data === 1) {
                                    return '<span class="badge badge-light-success">Yes</span>';
                                } else {
                                    return '<span class="badge badge-light-danger">No</span>';
                                }
                            }
                        },
                        {
                            data: "engine_name",
                            class: "text-nowrap px-5",
                            render: function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "delivery_date",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "msn",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "line_number",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "first_flight",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "airframe_status",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                if (data === 1) {
                                    return '<span class="badge badge-light-success">Active</span>';
                                } else {
                                    return '<span class="badge badge-light-danger">Inactive</span>';
                                }
                            }
                        },
                        {
                            data: "stop_emails",
                            "render": function(data, type, row) {
                                if (data === null || data === 0) {
                                    return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px" viewBox="0 0 16 16">' +
                                        '<path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path>' +
                                        '</svg>';
                                } else {
                                    return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-lg text-success w-15px h-16px" viewBox="0 0 16 16">' +
                                        '<path d="M6.61 11.22a.75.75 0 0 0 1.08 0l5.5-5.5a.75.75 0 0 0-1.06-1.06L7.5 9.44 5.97 7.91a.75.75 0 0 0-1.06 1.06l2.5 2.5z"></path>' +
                                        '</svg>';
                                }
                            }
                        },

                        // { data: 'actions' },
                    ],
                    // order: [[1, 'ASC']]
                });

                // $('[data-kt-filter="search"]').on('keyup', function () {
                //     var searchText = $(this).val();
                //     aircraftRegTable.search(searchText).draw();
                // });
                // $.fn.dataTable.tables({ visible: true, api: true }).fixedHeader.adjust();
                aircraftRegTable.fixedHeader.adjust();
            }



            $(document).ready(function() {
                $(document).on("click", "#aircraft", function() {
                    loadAircraftTypes();
                });

                $(document).on("click", "#subTabActype", function() {
                    loadAircraftTypes();
                });

                $(document).on("click", "#subTabSubfleet", function() {
                    loadAircraftSubfleet();
                });

                $(document).on("click", "#subTabRegistration", function() {
                    loadAircraftRegistration();
                });

                $(document).on("click", "#other_operator", function() {
                    loadOtherOperators();
                });
            });
        </script>
    @endpush
