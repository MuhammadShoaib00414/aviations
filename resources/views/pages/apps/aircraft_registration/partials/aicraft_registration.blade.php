<div class="row mt-2">

    @can('Aircraft Registration Create')
        <div class="add-button px-0 col-sm-6 ms-0 col-lg-4 text-md-start">
            <!-- <a href="{{ url('/add-aircraft_reg') }}"> -->
            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2"
                    data-bs-toggle="modal"
                    data-bs-target="#addNewaircraftreg">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Add New Aircraft
            </button>
            <!-- </a> -->
        </div>
    @endcan
        <div class="row mt-2">
             <div class="col searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i  >
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" id="aircraftSearch" name="datatables-search"  class="input rounded py-2 w-250px ps-4" >
            </div>
        </div>

             <div class="col-lg-8 col-sm-6 mt-1 m-t-1">
        <div class="d-flex justify-content-end exportBtns">
            <button type="button" class="btn btn-primary btn-sm me-3" id="bulk-delete-btn">
                <i class="ki-duotone ki-pencil fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                Delete
            </button>
            <button type="button" class="btn btn-primary btn-sm me-3" id="bulk-change-btn">
                <i class="ki-duotone ki-pencil fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                Bulk Change
            </button>
            <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                    data-kt-menu-trigger="click"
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
                                data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset
                            </button>
                            <button class="btn-filter-apply btn btn-sm btn-primary"
                                    data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        </div>
</div>
<div class="data-table table-responsive  ">
    <div class="scroll-buttons">
        <button type="button" class="btn btn-primary btn-sm w-95px" id="scrollLeft">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button type="button" class="btn btn-primary btn-sm w-95px" id="scrollRight">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>
    <table class="table tableStandard table-bordered border-dark mt-0 align-middle"
           id="kt_table_aircraft_registration">
        <thead class="text-center">
        <tr>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Sel</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">No</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">AC Reg</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">MVT</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">HEX Code</th>
            <th colspan="3" class="px-5 align-middle" nowrap="nowrap">Type</th>
            <th colspan="3" class="px-5 align-middle" nowrap="nowrap">Owner Operator</th>
            <th colspan="3" class="px-5 align-middle" nowrap="nowrap">Airline</th>
            <th colspan="4" class="px-5 align-middle" nowrap="nowrap">Configuration</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Flexi Config</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Engine</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Delivered</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">MSN</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Line Number</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">First Flight</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Status</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Email Forwarding</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Action</th>


        </tr>
        <tr>
            <th nowrap="nowrap" class="px-5">IATA</th>
            <th nowrap="nowrap" class="px-5">ICAO</th>
            <th nowrap="nowrap" class="px-5">Subfleet</th>
            <th nowrap="nowrap" class="px-5">Name</th>
            <th nowrap="nowrap" class="px-5">IATA</th>
            <th nowrap="nowrap" class="px-5">ICAO</th>
            <th nowrap="nowrap" class="px-5">Name</th>
            <th nowrap="nowrap" class="px-5">IATA</th>
            <th nowrap="nowrap" class="px-5">ICAO</th>
            <th nowrap="nowrap" class="px-5">F</th>
            <th nowrap="nowrap" class="px-5">C</th>
            <th nowrap="nowrap" class="px-5">W</th>
            <th nowrap="nowrap" class="px-5">Y</th>
        </tr>
        </thead>

    </table>
</div>
