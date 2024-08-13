<div class="tab-content">
    <ul class="nav nav-tabs nav-line-tabs" role="tablist" style="border-bottom: none;">
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="true" href="#tabactype"
                data-bs-toggle="tab"class="active nav-link subNav rounded-0 py-2 px-2 fs-6 mb-2  text-dark border-0 position-relative text-center">
                A/C Type
                <span class="underline"></span>
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#tabsubfleet" data-bs-toggle="tab"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mb-2  text-dark border-0 position-relative text-center ms-1"
                tabindex="-1">
                Sub Fleet
                <span class="underline"></span>
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#tabreg" data-bs-toggle="tab"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mb-2  text-dark border-0 position-relative text-center ms-1"
                tabindex="-1">
                A/C Registration
                <span class="underline"></span>
            </a>
        </li>

    </ul>
    <div class="tab-content">
        <div class="tab-pane fade active show" id="tabactype" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="add-search row align-items-center mt-md-1">
                <div class="add-button px-1 col-11 ms-2 col-lg-4  text-md-start">
                    <button type="button" class="rounded border-0 py-1 px-1 px-lg-4 fw-medium mt-md-1 mt-2"
                        data-bs-toggle="modal" data-bs-target="#addaircraft" data-bs-whatever="@mdo">
                        <span class="rounded me-1 text-white py-0 px-1"
                            style="padding: 0px 4px 2px 4px !important;    background: #00a100;">+</span>
                        Add New Aircraft
                    </button>
                </div>
                <div class="row mt-2">
                    <div class="col ms-0 searchCol">
                        <div class="d-flex align-items-center position-relative my-1">
                            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                class="input rounded py-2 w-250px ps-15" placeholder="Search " fdprocessedid="26sw7l">
                        </div>
                    </div>

                    <div class="col-sm-5 mt-1 m-t-1">
                        <div class="d-flex justify-content-end exportBtns">
                            <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end" fdprocessedid="j5ao89">
                                <i class="ki-solid ki-exit-down fs-2">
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
                                    data-kt-menu-placement="bottom-end" fdprocessedid="keu6vp">
                                    <i class="ki-solid ki-filter fs-2">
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
            </div>

            <div class="data-table table-responsive align-middle">
                <table class="table mt-0 align-middle tableStandard" id="kt_table_handling_aircraft">
                    <thead class="text-center">
                        <tr class="align-middle">
                            <th class="px-5 text-nowrap" class="align-middle text-center" rowspan="2">No.</th>
                            <th class="px-5 text-nowrap" rowspan="2">Name</th>
                            <th class="px-5 text-nowrap" rowspan="2">ICAO</th>
                            <th class="px-5 text-nowrap" rowspan="2">IATA</th>
                            <th class="px-5 text-nowrap" rowspan="2">Subfleet</th>
                            <th class="px-5 text-nowrap" rowspan="2">Number of aircraft</th>
                            <th class="px-5 text-nowrap" colspan="3" style="text-align: center;">Airline
                            </th>
                            <th class="px-5 text-nowrap" rowspan="2">Fleet Type</th>
                            <th class="px-5 text-nowrap" colspan="4" style="text-align: center;">
                                Configuration
                            </th>
                            <th class="px-5 text-nowrap" rowspan="2">Flexi Config</th>
                            <th class="px-5 text-nowrap" colspan="2" style="text-align: center;">
                                FCM Requirement
                            </th>
                            <th class="px-5 text-nowrap" colspan="2" style="text-align: center;">
                                CCM Requirement
                            </th>
                            <th class="px-5 text-nowrap" rowspan="2">Actions</th>
                        </tr>
                        <tr>
                            <th class="px-5 text-nowrap">Name</th>
                            <th class="px-5 text-nowrap">IATA</th>
                            <th class="px-5 text-nowrap">ICAO</th>
                            <th class="px-5 text-nowrap">F</th>
                            <th class="px-5 text-nowrap">C</th>
                            <th class="px-5 text-nowrap">W</th>
                            <th class="px-5 text-nowrap">Y</th>
                            <th class="px-5 text-nowrap">Minimum</th>
                            <th class="px-5 text-nowrap">Policy</th>
                            <th class="px-5 text-nowrap">Minimum</th>
                            <th class="px-5 text-nowrap">Policy</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="tabsubfleet" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="add-search row align-items-center mt-md-1">
                <div class="add-button px-1 col-11 ms-2 col-lg-4  text-md-start">
                    <button type="button" class="rounded border-0 py-1 px-1 px-lg-4 fw-medium mt-md-1 mt-2"
                        data-bs-toggle="modal" data-bs-target="#addaircraft" data-bs-whatever="@mdo">
                        <span class="rounded me-1 text-white py-0 px-1"
                            style="padding: 0px 4px 2px 4px !important;    background: #00a100;">+</span>
                        Add New Aircraft
                    </button>
                </div>
                <div class="row mt-2">
                    <div class="col ms-0 searchCol">
                        <div class="d-flex align-items-center position-relative my-1">
                            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                class="input rounded py-2 w-250px ps-15" placeholder="Search "
                                fdprocessedid="26sw7l">
                        </div>
                    </div>

                    <div class="col-sm-5 mt-1 m-t-1">
                        <div class="d-flex justify-content-end exportBtns">
                            <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end" fdprocessedid="j5ao89">
                                <i class="ki-solid ki-exit-down fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                Export Report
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
                                    <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                                </div>
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                                </div>
                            </div>
                            <div id="kt_datatable_export_buttons" class="d-none"></div>
                            <div data-kt-docs-table-toolbar="base">
                                <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
                                    data-kt-menu-placement="bottom-end" fdprocessedid="keu6vp">
                                    <i class="ki-solid ki-filter fs-2">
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
            </div>
            <div class="data-table table-responsive align-middle">
                <table class="table mt-0 align-middle tableStandard">
                    <thead class="text-center">
                        <tr class="align-middle">
                            <th class="px-5 text-nowrap" class="align-middle text-center" rowspan="2">No.</th>
                            <th class="px-5 text-nowrap" rowspan="2">Name</th>
                            <th class="px-5 text-nowrap" rowspan="2">ICAO</th>
                            <th class="px-5 text-nowrap" rowspan="2">IATA</th>
                            <th class="px-5 text-nowrap" rowspan="2">Subfleet</th>
                            <th class="px-5 text-nowrap" rowspan="2">Number of aircraft</th>
                            <th class="px-5 text-nowrap" colspan="3" style="text-align: center;">Airline
                            </th>
                            <th class="px-5 text-nowrap" rowspan="2">Fleet Type</th>
                            <th class="px-5 text-nowrap" colspan="4" style="text-align: center;">
                                Configuration
                            </th>
                            <th class="px-5 text-nowrap" rowspan="2">Flexi Config</th>
                            <th class="px-5 text-nowrap" colspan="2" style="text-align: center;">
                                FCM Requirement
                            </th>
                            <th class="px-5 text-nowrap" colspan="2" style="text-align: center;">
                                CCM Requirement
                            </th>
                            <th class="px-5 text-nowrap" rowspan="2">Actions</th>
                        </tr>
                        <tr>
                            <th class="px-5 text-nowrap">Name</th>
                            <th class="px-5 text-nowrap">IATA</th>
                            <th class="px-5 text-nowrap">ICAO</th>
                            <th class="px-5 text-nowrap">F</th>
                            <th class="px-5 text-nowrap">C</th>
                            <th class="px-5 text-nowrap">W</th>
                            <th class="px-5 text-nowrap">Y</th>
                            <th class="px-5 text-nowrap">Minimum</th>
                            <th class="px-5 text-nowrap">Policy</th>
                            <th class="px-5 text-nowrap">Minimum</th>
                            <th class="px-5 text-nowrap">Policy</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>EC-HDS</td>
                            <td>ECHDS</td>
                            <td>Empty</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td> </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example"
                                    style="padding: 0px;">
                                    <button type="button" class="" style="width: 148%;">Edit</button>


                                    <button type="button" class="deleteBtn">Delete</button>
                                </div>
                            </td>

                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="tabreg" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="add-search row align-items-center mt-md-1">
                <div class="add-button px-1 col-11 ms-2 col-lg-4  text-md-start">
                    <button type="button" class="rounded border-0 py-1 px-1 px-lg-4 fw-medium mt-md-1 mt-2"
                        data-bs-toggle="modal" data-bs-target="#addaircraft" data-bs-whatever="@mdo">
                        <span class="rounded me-1 text-white py-0 px-1"
                            style="padding: 0px 4px 2px 4px !important;    background: #00a100;">+</span>
                        Add New Aircraft
                    </button>
                </div>
                <div class="row mt-2">
                    <div class="col ms-0 searchCol">
                        <div class="d-flex align-items-center position-relative my-1">
                            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                class="input rounded py-2 w-250px ps-15" placeholder="Search "
                                fdprocessedid="26sw7l">
                        </div>
                    </div>

                    <div class="col-sm-5 mt-1 m-t-1">
                        <div class="d-flex justify-content-end exportBtns">
                            <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end" fdprocessedid="j5ao89">
                                <i class="ki-solid ki-exit-down fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                Export Report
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
                                    <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                                </div>
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                                </div>
                            </div>
                            <div id="kt_datatable_export_buttons" class="d-none"></div>
                            <div data-kt-docs-table-toolbar="base">
                                <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
                                    data-kt-menu-placement="bottom-end" fdprocessedid="keu6vp">
                                    <i class="ki-solid ki-filter fs-2">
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
            </div>
            <div class="data-table table-responsive align-middle">
                <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                    <thead class="text-center">
                        <tr>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">No</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">AC Reg</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">MVT</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">HEX Code</th>
                            <th colspan="3" class="px-5 align-middle" nowrap="nowrap">Type</th>
                            <th colspan="3" class="px-5 align-middle" nowrap="nowrap">Airline</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Fleet Type</th>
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
                            <th nowrap="nowrap" class="px-5">F</th>
                            <th nowrap="nowrap" class="px-5">C</th>
                            <th nowrap="nowrap" class="px-5">W</th>
                            <th nowrap="nowrap" class="px-5">Y</th>
                        </tr>
                    </thead>

                </table>
            </div>

        </div>
        </div>
    </div>
    <div class="modal fade" id="addaircraft" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form id="create-modal-form" data-url="<?php echo e(route('admin.airport-aircraft.store')); ?>">
                <div class="modal-content" style="background: #F4F6FC;">
                    <div class="modal-header"
                        style="background: #4e54c8;color: white !important;font-weight: 0 !important;padding: 5px !important;">
                        <h5 class="modal-title" id="toddlersLabel"
                            style="width: 39%;color: white;font-size: 14px;font-weight: 100 !important;white-space: nowrap;">
                            <img src="<?php echo e(image('assets/media/modal-icon.png')); ?>"
                                style="width: 9%;padding: 0px 2px 3px 2px;">
                            Add New Aircraft
                        </h5>

                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"
                            style="color: white;background: #f30012;border: none;border-radius: 100%;width: 25px;height: 25px;">
                            <span aria-hidden="true" style="font-size: 22px;position: relative;top: -6px;">×</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <div class="row">
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">A/C
                                    Registration</label>


                                <input type="text" name="name" style="width:55%;border: none;">
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">A/C
                                    Type</label>



                                <select type="text" style="width:55%;border: none;height: 22px;"></select>
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Sub
                                    Fleet</label>



                                <select type="text" style="width:55%;border: none;height: 22px;"></select>
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Airline</label>


                                <select type="text" style="width:55%;border: none;height: 22px;"></select>
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Engine</label>


                                <select type="text" style="width:55%;border: none;height: 22px;"></select>
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Cons.
                                    Number MSN</label>


                                <input type="text" style="width:55%;border: none;">
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Line
                                    Number</label>


                                <input type="text" style="width:55%;border: none;">
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">First
                                    Flight</label>


                                <input type="text" style="width:55%;border: none;">
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Airframe
                                    Status</label>
                                <select type="text" style="width:55%;border: none;height: 22px;"></select>
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Config</label>
                                <label style="padding: 0px 0px 0px 10px;width: 6%;text-align: left;">F</label><input
                                    type="text" style="width: 7%;border: none;"><label
                                    style="padding: 0px 0px 0px 10px;width: 6%;text-align: left;">C</label><input
                                    type="text" style="width: 7%;border: none;"><label
                                    style="padding: 0px 0px 0px 10px;width: 6%;text-align: left;">W</label><input
                                    type="text" style="width: 7%;border: none;"><label
                                    style="padding: 0px 0px 0px 10px;width: 6%;text-align: left;">Y</label><input
                                    type="text" style="width: 7%;border: none;">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="float-end">
                            <button type="submit" class="greenBtn">Add</button>
                            <button type="button" class="blueBtn">Back</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->startPush('scripts'); ?>
    <script>
        $('#aircraft').on('click', function() {
            const TblCrudAirport_Aircraft = new Crud({
                search: {
                    custom: true,
                    selector: $('[name="datatables-search"]')
                },
                data: {
                    filter_status: 'Y',
                },
                enableExport: true,
                reportName: "Export Handling Airport Aircraft",
                datatables: "#kt_table_handling_aircraft",
                pageLength: 50,
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: false,
                        class: 'fw-bold'
                    },
                    {
                        data: 'name',
                        class: 'w-100px'
                    },
                    {
                        data: 'icao'
                    },
                    {
                        data: 'iata'
                    },
                    {
                        data: 'sub_fleet'
                    },
                    {
                        data: 'num_aircraft'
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
                        data: 'fleet_type'
                    },
                    {
                        data: 'config_f'
                    },
                    {
                        data: 'config_c'
                    },
                    {
                        data: 'config_w'
                    },
                    {
                        data: 'config_c'
                    },
                    {
                        data: 'flexi_config'
                    },
                    {
                        data: 'min_fcm'
                    },
                    {
                        data: 'poi_fcm'
                    },
                    {
                        data: 'min_ccm'
                    },
                    {
                        data: 'poi_ccm'
                    },
                    {
                        data: 'actions'
                    },



                ],
                routes: {
                    index: "<?php echo e(route('admin.airport-aircraft.index', ['id' => $id])); ?>",

                },
                order: [
                    [1, 'ASC']
                ]
            });
            $('.btn-filter-reset, .btn-filter-apply').on('click', (e) => {
                const btn = $(e.currentTarget);
                const filter_status = $('[name="filter_status"]');
                if (btn.is('.btn-filter-apply')) {
                    TblCrudAirport_Aircraft.data.filter_status = filter_status.val();
                }
                if (btn.is('.btn-filter-reset')) {
                    TblCrudAirport_Aircraft.data.filter_status = 'Y';
                    filter_status.eq(1).prop('selected', true);
                }
                TblCrudAirport_Aircraft.refreshTable();
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airlines\partials\airline\airline_aircraft.blade.php ENDPATH**/ ?>