<div class="add-button  col-11  col-lg-2  text-md-start">
    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
        data-bs-target="#addairline">
        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
        Add Airline
    </button>
</div>


<ul class="nav nav-tabs nav-line-tabs" role="tablist">
    <li class="nav-item-inner" role="presentation">
        <a role="tab" aria-selected="true" href="#tabactype" data-bs-toggle="tab"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
            tabindex="-1"> Airline/Operators
            <span class="underline"></span>
        </a>
    </li>
    <li class="nav-item-inner ms-3" role="presentation">
        <a role="tab" aria-selected="false" href="#tabsubfleet" data-bs-toggle="tab" id="airline_info"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
            Airline Info
            <span class="underline"></span>
        </a>
    </li>
    <li class="nav-item-inner ms-3" role="presentation">
        <a role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" id="airline_service"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
            Airline Services
            <span class="underline"></span>
        </a>
    </li>

    <li class="nav-item-inner ms-3" role="presentation">
        <a role="tab" aria-selected="false" href="#airline_handling_airports_tab" data-bs-toggle="tab" id="airline_handling_airports"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
            Airline Handling Airports
            <span class="underline"></span>
        </a>
    </li>
</ul>

<div class="row mt-2">
    <div class="col searchCol ">
        <div class="d-flex align-items-center position-relative">
            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                class="input rounded py-2 w-250px ps-15" placeholder="Search Airline">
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

<div class="tab-content mb-2">
    <div class="tab-pane fade show active" id="tabactype" role="tabpanel" aria-labelledby="flightsTab-tab">
        @include('pages.apps.airlines.partials.airline.airline_operator')
    </div>
    <div class="tab-pane fade" id="tabsubfleet" role="tabpanel" aria-labelledby="flightsTab-tab">
        @include('pages.apps.airlines.partials.airline.airline_info')
    </div>
    <div class="tab-pane fade" id="tabsubfleet-l" role="tabpanel" aria-labelledby="flightsTab-tab">
        @include('pages.apps.airlines.partials.airline.airline_service')
    </div>

    <div class="tab-pane fade" id="airline_handling_airports_tab" role="tabpanel" aria-labelledby="flightsTab-tab">
        @include('pages.apps.airlines.partials.airline.airline_handling_airports')
    </div>
</div>

<div class="modal fade" id="addairline" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-ligh">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Add New Airline
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-2">
                <div class="row">
                    <div class="col-sm-12 d-flex my-5">

                        <label class="w-175px">Enter ICAO Code</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded" value="">
                        </div>
                    </div>
                    <div class="col-sm-12 d-flex">
                        <label class="w-175px">Enter IATA Code</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded" value="">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer pt-0">
                <button class="submitButton w-100px">Save Changes</button>
            </div>
        </div>
    </div>
</div>
