<div class="fleetwatch_form">
    <ul class="nav nav-tabs nav-line-tabs fs-6 p-0" id="flight_watch_main_tab" role="tablist">
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                id="flightMessagesTab-tab_1" data-bs-toggle="tab" data-bs-target="#flightMessagesTab_1" type="button"
                role="tab" aria-controls="home" aria-selected="false" tabindex="-1">
                Flights</button>
        </li>
        <li class="nav-item-inner" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                id="flightMessagesTab-tab" data-bs-toggle="tab" data-bs-target="#flightMessagesTab" type="button"
                role="tab" aria-controls="home" aria-selected="false" tabindex="-1">
                Flight Messages</button>
        </li>
        <li class="nav-item-inner" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                id="flightInformationTab-tab" data-bs-toggle="tab" data-bs-target="#flightInformationTab" type="button"
                role="tab" aria-controls="home" aria-selected="true"> Flight
                Information</button>
        </li>
        <li class="nav-item-inner" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                id="mvtTab-tab" data-bs-toggle="tab" data-bs-target="#mvtTab" type="button" role="tab"
                aria-controls="home" aria-selected="false" tabindex="-1">MVT</button>
        </li>
    </ul>
    <div class="tab-content">
        {{-- Let me check --}}
        {{-- Flight Watch Messages --}}
        <div class="tab-pane active show fade" id="flightMessagesTab_1">
            <ul class="nav nav-tabs nav-line-tabs" role="tablist">
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
                        role="tab" aria-selected="true" href="#departureTab" data-bs-toggle="tab" tabindex="-1">
                        Departure
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                        role="tab" aria-selected="false" href="#arrivalTab" data-bs-toggle="tab" tabindex="-1">
                        Arrival
                        <span class="underline"></span>
                    </a>
                </li>

                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                        role="tab" aria-selected="false" href="#allFlightsTab" data-bs-toggle="tab" tabindex="-1">
                        All
                        <span class="underline"></span>
                    </a>
                </li>

            </ul>

            <div class="tab-content mt-5">
                {{-- Departure Begin --}}
                <div class="tab-pane fade show active bg-color-white editable_div w-100" id="departureTab">
                    <div id="flightMessages_wrapper" class="dataTables_wrapper no-footer">
                        <div class="row exportBtnsRow">
                            <div class="col searchCol">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" id="mySearchButtonDeparture"
                                        data-kt-docs-table-filter="search" name="datatables-search"
                                        class="input rounded py-2 w-250px ps-15" placeholder="Search">
                                </div>
                            </div>
                            <div class="col-sm-5 mt-1 mb-2">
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
                                            <a class="menu-link px-3" data-kt-export="copy"
                                                id="flight_departure_copy">Copy to
                                                clipboard</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a class="menu-link px-3" data-kt-export="excel"
                                                id="flight_departure_excel">Export as
                                                Excel</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a class="menu-link px-3" data-kt-export="csv"
                                                id="flight_departure_csv">Export as
                                                CSV</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a class="menu-link px-3" data-kt-export="pdf"
                                                id="flight_departure_pdf">Export as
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
                        {{-- departures flight --}}
                        <div class="table-responsive">
                            <table
                                class="table table-striped table-sm table-primary dataTable tableStandard border-top"
                                id="departure_all" role="grid" aria-describedby="flightMessages_info">
                                <thead class="text-center">
                                    <tr>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">Airline
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">Flt No
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">Notes
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">A/C REG
                                            (TYPE)</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">ADEP</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">STD.</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">DEP</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">ABN</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">POS</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">GATE</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">CKIN CTRS
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap" colspan="5">PAX</th>
                                        <th class="text-center align-middle px-3 text-nowrap" colspan="2">DELAY</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">ADES</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">STA</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">ARR</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">FLT INFO
                                        </th>
                                    </tr>
                                    <tr>
                                        <th class="text-center align-middle px-3 text-nowrap">F</th>
                                        <th class="text-center align-middle px-3 text-nowrap">C</th>
                                        <th class="text-center align-middle px-3 text-nowrap">W</th>
                                        <th class="text-center align-middle px-3 text-nowrap">Y</th>
                                        <th class="text-center align-middle px-3 text-nowrap">INF</th>
                                        <th class="text-center align-middle px-3 text-nowrap">CODE</th>
                                        <th class="text-center align-middle px-3 text-nowrap">TIME</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>
                {{-- Departure End --}}

                {{-- Arrival Begin --}}
                <div class="tab-pane fade show bg-color-white editable_div" id="arrivalTab">
                    <div id="flightMessages_wrapper" class="dataTables_wrapper no-footer">
                        <div class="row exportBtnsRow">
                            <div class="col searchCol">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" id="mySearchButtonArrival"
                                        data-kt-docs-table-filter="search" name="datatables-search"
                                        class="input rounded py-2 w-250px ps-15" placeholder="Search">
                                </div>
                            </div>
                            <div class="col-sm-5 mt-1 mb-2">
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
                                            <a class="menu-link px-3" data-kt-export="copy"
                                                id="flight_arrival_copy">Copy to
                                                clipboard</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a class="menu-link px-3" data-kt-export="excel"
                                                id="flight_arrival_excel">Export as
                                                Excel</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a class="menu-link px-3" data-kt-export="csv"
                                                id="flight_arrival_csv">Export as
                                                CSV</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a class="menu-link px-3" data-kt-export="pdf"
                                                id="flight_arrival_pdf">Export as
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
                        {{-- departures flight --}}
                        <div class="table-responsive">
                            <table
                                class="table table-striped table-sm table-primary dataTable tableStandard border-top"
                                id="arrival_all" role="grid" aria-describedby="flightMessages_info">
                                <thead class="text-center">
                                    <tr>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">Airline
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">Flt No
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">Notes
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">A/C REG
                                            (TYPE)</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">ADEP</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">STD.</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">DEP</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">ABN</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">POS</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">GATE</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">CKIN CTRS
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap" colspan="5">PAX</th>
                                        <th class="text-center align-middle px-3 text-nowrap" colspan="2">DELAY</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">ADES</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">STA</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">ARR</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">FLT INFO
                                        </th>
                                    </tr>
                                    <tr>
                                        <th class="text-center align-middle px-3 text-nowrap">F</th>
                                        <th class="text-center align-middle px-3 text-nowrap">C</th>
                                        <th class="text-center align-middle px-3 text-nowrap">W</th>
                                        <th class="text-center align-middle px-3 text-nowrap">Y</th>
                                        <th class="text-center align-middle px-3 text-nowrap">INF</th>
                                        <th class="text-center align-middle px-3 text-nowrap">CODE</th>
                                        <th class="text-center align-middle px-3 text-nowrap">TIME</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
                {{-- Arrival End --}}


                {{-- Arrival Begin --}}
                <div class="tab-pane fade show bg-color-white editable_div" id="allFlightsTab">
                    <div id="flightMessages_wrapper" class="dataTables_wrapper no-footer">
                        <div class="row exportBtnsRow">
                            <div class="col searchCol">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" id="mySearchButtonAllFlights"
                                        data-kt-docs-table-filter="search" name="datatables-search"
                                        class="input rounded py-2 w-250px ps-15" placeholder="Search">
                                </div>
                            </div>
                            <div class="col-sm-5 mt-1 mb-2">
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
                                            <a class="menu-link px-3" data-kt-export="copy"
                                                id="flight_arrival_copy">Copy to
                                                clipboard</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a class="menu-link px-3" data-kt-export="excel"
                                                id="flight_arrival_excel">Export as
                                                Excel</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a class="menu-link px-3" data-kt-export="csv"
                                                id="flight_arrival_csv">Export as
                                                CSV</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a class="menu-link px-3" data-kt-export="pdf"
                                                id="flight_arrival_pdf">Export as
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
                        {{-- departures flight --}}
                        <div class="table-responsive">
                            <table
                                class="table table-striped table-sm table-primary dataTable tableStandard border-top"
                                id="all_flights1" role="grid" aria-describedby="flightMessages_info">
                                <thead class="text-center">
                                    <tr>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">Airline
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">Flt No
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">Notes
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">A/C REG
                                            (TYPE)</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">ADEP</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">STD.</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">DEP</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">ABN</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">POS</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">GATE</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">CKIN CTRS
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap" colspan="5">PAX</th>
                                        <th class="text-center align-middle px-3 text-nowrap" colspan="2">DELAY</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">ADES</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">STA</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">ARR</th>
                                        <th class="text-center align-middle px-3 text-nowrap" rowspan="2">FLT INFO
                                        </th>
                                    </tr>
                                    <tr>
                                        <th class="text-center align-middle px-3 text-nowrap">F</th>
                                        <th class="text-center align-middle px-3 text-nowrap">C</th>
                                        <th class="text-center align-middle px-3 text-nowrap">W</th>
                                        <th class="text-center align-middle px-3 text-nowrap">Y</th>
                                        <th class="text-center align-middle px-3 text-nowrap">INF</th>
                                        <th class="text-center align-middle px-3 text-nowrap">CODE</th>
                                        <th class="text-center align-middle px-3 text-nowrap">TIME</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
                {{-- Arrival End --}}
            </div>
            <div class="clearfix"></div>
        </div>
        {{-- Flight Watch Messages --}}

        <div class="tab-pane fade" id="flightMessagesTab">
            <ul class="nav nav-tabs nav-line-tabs" role="tablist">
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
                        role="tab" aria-selected="true" href="#receivedMessagesTab" data-bs-toggle="tab"
                        tabindex="-1">
                        Received Messages
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                        role="tab" aria-selected="false" href="#manualEntryTab" data-bs-toggle="tab"
                        tabindex="-1">
                        Manual Entry
                        <span class="underline"></span>
                    </a>
                </li>
            </ul>

            <div class="tab-content mt-5">
                <div class="tab-pane fade show active bg-color-white editable_div w-100" id="receivedMessagesTab">
                    <div id="flightMessages_wrapper" class="dataTables_wrapper no-footer">
                        <div class="row exportBtnsRow">
                            <div class="col searchCol">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" id="mySearchButtonMessages"
                                        data-kt-docs-table-filter="search" name="datatables-search"
                                        class="input rounded py-2 w-250px ps-15" placeholder="Search">
                                </div>
                            </div>
                            <div class="col-sm-5 mt-1 mb-2">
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
                                            <a class="menu-link px-3" data-kt-export="copy"
                                                id="flight_message_copy">Copy to
                                                clipboard</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a class="menu-link px-3" data-kt-export="excel"
                                                id="flight_message_excel">Export as
                                                Excel</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a class="menu-link px-3" data-kt-export="csv"
                                                id="flight_message_csv">Export as
                                                CSV</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a class="menu-link px-3" data-kt-export="pdf"
                                                id="flight_message_pdf">Export as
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
                        {{-- flightmessagestable --}}
                        <div class="table-responsive">
                            <table
                                class="table table-striped table-sm table-primary dataTable tableStandard border-top"
                                id="flightMessages" role="grid" aria-describedby="flightMessages_info">
                                <thead class="text-center">
                                    <tr>
                                        <th class="text-center align-middle px-3 text-nowrap"
                                            aria-controls="flightMessages" rowspan="1" colspan="1"
                                            aria-label="AIRLINE: activate to sort column ascending">Airline
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap"
                                            aria-controls="flightMessages" rowspan="1" colspan="1"
                                            aria-label="FLT: activate to sort column ascending">Flt. No
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap"
                                            aria-controls="flightMessages" rowspan="1" colspan="1"
                                            aria-label="FLT: activate to sort column ascending">Sector
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap"
                                            aria-controls="flightMessages" rowspan="1" colspan="1"
                                            aria-label="FLT: activate to sort column ascending">DEP Time
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap"
                                            aria-controls="flightMessages" rowspan="1" colspan="1"
                                            aria-label="FLT: activate to sort column ascending">ARR Time
                                        </th>
                                        <th class="text-center align-middle px-3 text-nowrap"
                                            aria-controls="flightMessages" rowspan="1" colspan="1"
                                            aria-label="FLT: activate to sort column ascending">Messages
                                        </th>

                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                        {{-- <div class="dataTables_info" id="flightMessages_info" role="status" aria-live="polite">
                            Showing 1 to 14 of 14 entries</div> --}}

                    </div>

                </div>
                <div class="tab-pane fade show bg-color-white editable_div" id="manualEntryTab">

                    <div class="col-md-12 px-5">
                        <form accept-charset="UTF-8" class="form-horizontal" id="formParseMessages">
                            @csrf
                            <div class="form-group">
                                <div class="col-sm-8">
                                    <label class="control-label">Manual Input <span class="text-danger">*</span></label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <textarea class="form-control input rounded" rows="10" placeholder="Insert Your Message" required="required" name="message" id="message"></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <label class="control-label">*Messages Can Only Be Input Within The Range Of +/- 48 hours</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-sm btn-primary" id="manual_entry">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>

        <div class="tab-pane fade" id="flightInformationTab">
            <div class="flighInfoHtmlContent">
            </div>
            <div class="flighInfoHtmlContent2">
                @include('partials.widgets.custom.flight_information_create')
            </div>
            <div class="clearfix"></div>
        </div>

        <div class="tab-pane fade" id="mvtTab">
            <ul class="nav nav-tabs nav-line-tabs" role="tablist">
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
                        role="tab" aria-selected="true" href="#depMVT" data-bs-toggle="tab" tabindex="-1">
                        Departure
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                        role="tab" aria-selected="false" href="#arrMVT" data-bs-toggle="tab" tabindex="-1">
                        Arrival
                        <span class="underline"></span>
                    </a>
                </li>
            </ul>
            <div class="tab-content mt-5">
                <div class="tab-pane fade bg-color-white editable_div active show  " id="depMVT" role="tabpanel">
                    <div class="border p-5">
                        <form method="POST" action="#" accept-charset="UTF-8" class="form-inline"
                            id="formMVTDeparture">
                            <input name="_token" type="hidden" value="RgOAzrqblkxIit23uBsnHDCmTVyCnvClYlPy3901">
                            <div class="d-flex flex-column">
                                <label><input type="checkbox">
                                COR </label>
                                <label class="margin-right-25" id="mvt_type">MVT</label>
                            </div>
                            <div class="form-group width100">
                                <ul class="nav nav-tabs nav-line-tabs" role="tablist">
                                    <li class="nav-item-inner" role="presentation">
                                        <label><input type="radio" role="tab" class="active" name="toogle_me"
                                                href="#adtab" data-bs-toggle="tab" checked="checked"
                                                data-waschecked="true" value="ad" aria-selected="true">
                                            AD </label>

                                    </li>
                                    <li class="nav-item-inner ms-3" role="presentation">
                                        <label><input type="radio" name="toogle_me" role="tab" href="#edtab"
                                                data-bs-toggle="tab" value="ed" tabindex="-1"
                                                aria-selected="false"> ED
                                        </label>
                                    </li>
                                </ul>
                            </div>
                        </form>
                        <div class="tab-content mt-5">
                            <div class="tab-pane fade bg-color-white editable_div active show" id="adtab"
                                role="tabpanel">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6 ">
                                        <div class="form-group d-flex">
                                            <label id="mvt_flt_no">PC5036</label>
                                            <label>/</label>
                                            <label id="mvt_dep_date">18</label>
                                            <label>.</label>
                                            <div class="input-group ms-5">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded w-25">
                                                {{-- <label class="user-label fs-8"id="mvt_dep_ap">HAM</label> --}}
                                            </div>
                                        </div>
                                        <div class="form-group d-flex w-50" id="mvt_ad_container">
                                            <div class="input-group mt-4 w-50">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">AD</label>
                                            </div>
                                            <div class="input-group mt-4 w-50 mx-5">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded ">
                                                <label class="user-label fs-8">EA</label>
                                            </div>
                                            <div class="input-group mt-4 w-50">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">SAW</label>
                                            </div>
                                        </div>

                                        <div class="form-group d-flex">
                                            <div class="input-group mt-4">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">DL</label>
                                            </div>
                                            <div class="input-group mt-4 mx-5">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">1</label>
                                            </div>
                                            <div class="input-group mt-4">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded me-5">
                                                <label class="user-label fs-8">2</label>
                                            </div>
                                            <div class="input-group mt-4">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">3</label>
                                            </div>
                                        </div>
                                        <div class="form-group d-flex" id="mvt_pax_container">
                                            <div class="input-group mt-4 me-3">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">PX</label>
                                            </div>
                                            <div class="input-group mt-4 mx-3">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">F</label>
                                            </div>
                                            <div class="input-group mt-4 mx-3">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">C</label>
                                            </div>
                                            <div class="input-group mt-4 mx-3">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">W</label>
                                            </div>
                                            <div class="input-group mt-4 mx-3">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">Y</label>
                                            </div>
                                            <div class="input-group mt-4 ms-3">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">INF</label>
                                            </div>
                                        </div>
                                        <div class="form-group d-flex" id="mvt_baggage_container">

                                            <div class="input-group mt-4 ">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">C (Kgs)</label>
                                            </div>
                                            <div class="input-group mt-4 ms-5">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">M (Kgs)</label>
                                            </div>
                                            <div class="input-group mt-4  mx-5 ">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">B</label>
                                            </div>
                                            <div class="input-group mt-4">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">T</label>
                                            </div>
                                            <div class="input-group mt-4 ms-5">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">E (Kgs)</label>
                                            </div>

                                        </div>
                                        <div class="form-group d-flex" id="mvt_fuel_container">
                                            <div class="input-group mt-4 w-50">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">FOB</label>
                                            </div>
                                            <div class="input-group mt-4 w-50 mx-5">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">TOF (Kgs)</label>
                                            </div>
                                            <div class="d-flex">
                                                <label class=" fs-8 mt-4">EET</label>
                                                <div class="input-group mt-4 ms-4">
                                                    <input type="text"required="" name="text" autocomplete="off"
                                                        class="input rounded flatpickr-input  kt_datepicker_8">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group d-flex" id="mvt_pic_container">
                                            <div class="input-group mt-4">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded ">
                                                <label class="user-label fs-8">PIC</label>
                                            </div>

                                        </div>
                                        <div class="form-group ">
                                            <div class="input-group mt-4">
                                                <textarea type="text" name="text" rows="4" id="mvt_si" name="mvt_si" cols="50"
                                                    class="input rounded"></textarea>
                                                <label class="user-label fs-8">SI</label>
                                            </div>

                                        </div>
                                        <div class="form-group">
                                            <input id="mvt_flight_id" name="mvt_flight_id" type="hidden"
                                                value="7442">
                                            <input type="submit" id="mvt-send-departure" class="btn-sm btn btn-primary mt-4"
                                                value="Send and Save Message">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 ">
                                        <h5>Departure Message</h5>
                                        <p class="color-red">Required
                                            fields: AC, Departure airport</p>
                                        <textarea rows="10" class="input rounded">
                                                    MVT
                                                    PC996/26.TCRBI.FRA
                                                    AD1509/1528 EA1755 SAW
                                                    DL93/32/0006/0005
                                                    EDL33/0008
                                                    DLA32A///
                                                    DLA33A///
                                                    PX218
                                                    SI LATE LOADING CREW - LACK OF LOADING BELT
                                                    Source: fraltxh@dhs.avinetmail.net
                                                    Received: 2024-01-26 16:47:28
                                                    Updated: 2024-01-26 16:47:28</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade bg-color-white editable_div" id="edtab" role="tabpanel">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6 ">
                                        <div class="form-group d-flex">
                                            <label id="mvt_flt_no">PC5036</label>
                                            <label>/</label>
                                            <label id="mvt_dep_date">18</label>
                                            <label>.</label>
                                            <div class="input-group ms-5">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded w-25">
                                                {{-- <label class="user-label fs-8"id="mvt_dep_ap">HAM</label> --}}
                                            </div>
                                        </div>
                                        <div class="form-group d-flex" id="mvt_ad_container">
                                            <div class="input-group mt-4 w-25">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded w-150px">
                                                <label class="user-label fs-8">ED</label>
                                            </div>
                                            <div class="input-group mt-4 w-25 ms-5">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded w-150px">
                                                <label class="user-label fs-8">EA</label>
                                            </div>
                                        </div>

                                        <div class="form-group d-flex">
                                            <div class="input-group mt-4">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">DL</label>
                                            </div>
                                            <div class="input-group mt-4 mx-5">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">1</label>
                                            </div>
                                            <div class="input-group mt-4">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">2</label>
                                            </div>
                                            <div class="input-group mt-4 ms-5">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded">
                                                <label class="user-label fs-8">3</label>
                                            </div>
                                        </div>

                                        <div class="form-group ">
                                            <div class="input-group mt-4">
                                                <textarea type="text" name="text" rows="4" id="mvt_si" name="mvt_si" cols="50"
                                                    class="input rounded"></textarea>
                                                <label class="user-label fs-8">SI</label>
                                            </div>

                                        </div>
                                        <div class="form-group">
                                            <input id="mvt_flight_id" name="mvt_flight_id" type="hidden"
                                                value="7442">
                                            <input type="submit" id="mvt-send-departure" class="btn-sm btn btn-primary mt-4"
                                                value="Send and Save Message">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 ">
                                        <h5>Departure Message (Delay)</h5>
                                        <p class="color-red">Required
                                            fields: AC, Departure airport</p>
                                        <textarea rows="10" class="input rounded">
                                            MVT
                                            PC996/26.TCRBI.FRA
                                            AD1509/1528 EA1755 SAW
                                            DL93/32/0006/0005
                                            EDL33/0008
                                            DLA32A///
                                            DLA33A///
                                            PX218
                                            SI LATE LOADING CREW - LACK OF LOADING BELT
                                            Source: fraltxh@dhs.avinetmail.net
                                            Received: 2024-01-26 16:47:28
                                            Updated: 2024-01-26 16:47:28</textarea>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade bg-color-white editable_div" id="arrMVT" role="tabpanel">
                    <div class="row border p-5">
                        <div class="col-sm-12 col-md-6 ">
                            <div class="form-group d-flex">
                                <label id="mvt_flt_no">PC5036</label>
                                <label>/</label>
                                <label id="mvt_dep_date">18</label>
                                <label>.</label>
                                <div class="input-group ms-5">
                                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-25">
                                    {{-- <label class="user-label fs-8"id="mvt_dep_ap">HAM</label> --}}
                                </div>
                            </div>
                            <div class="form-group d-flex w-50" id="mvt_ad_container">
                                <label class="mt-4">AA</label>
                                <div class="input-group mt-4 ms-5">
                                    <input required="" type="text" name="text" autocomplete="off"
                                        class="input rounded">
                                </div>
                                <div class="input-group mt-4 mx-5">
                                    <input required="" type="text" name="text" autocomplete="off"
                                        class="input rounded ">
                                </div>
                            </div>

                            <div class="form-group d-flex">
                                <div class="input-group mt-4">
                                    <input required="" type="text" name="text" autocomplete="off"
                                        class="input rounded">
                                    <label class="user-label fs-8">RIF</label>
                                </div>
                            </div>
                            <div class="form-group " id="mvt_pic_container">
                                <div class="input-group mt-4">
                                    <input required="" type="text" name="text" autocomplete="off"
                                        class="input rounded w-25">
                                    <label class="user-label fs-8">PIC</label>
                                </div>
                            </div>
                            <div class="form-group ">
                                <div class="input-group mt-4">
                                    <textarea type="text" name="text" rows="4" id="mvt_si" name="mvt_si" cols="50"
                                        class="input rounded"></textarea>
                                    <label class="user-label fs-8">SI</label>
                                </div>

                            </div>
                            <div class="form-group">
                                <input id="mvt_flight_id" name="mvt_flight_id" type="hidden" value="7442">
                                <input type="submit" id="mvt-send-departure" class="btn-sm btn btn-primary mt-4"
                                    value="Send and Save Message">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 ">
                            <h5>Arrival Message</h5>
                            <p class="color-red">Required
                                fields: AC, Arrival airport</p>
                            <textarea rows="10" class="input rounded">
                                MVT PC996/26.TCRBI.FRA
                                AD1509/1528 EA1755 SAW
                                DL93/32/0006/0005
                                EDL33/0008
                                DLA32A///
                                DLA33A///
                                PX218
                                SI LATE LOADING CREW - LACK OF LOADING BELT
                                Source: fraltxh@dhs.avinetmail.net
                                Received: 2024-01-26 16:47:28
                                Updated: 2024-01-26 16:47:28</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
</div>
