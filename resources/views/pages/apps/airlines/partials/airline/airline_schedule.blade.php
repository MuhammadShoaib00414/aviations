
            <div class="row">
                @can('Airline Detail Flight Schedule')
                @if ($mode === 'edit')
                    <div class="add-button px-1 col-11 ms-2 col-lg-3 text-md-start">
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-toggle="modal" data-target="#editflightnumbermodal">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                            Add New Flight No.
                        </button>
                    </div>
                @endif
                @endCan
                <div class="col mt-1 m-t-1">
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
            @can('Airline Detail Flight Schedule Delete')
            @if ($mode === 'edit')
                <div class="delete-data fw-medium fs-5 dc-desk row align-items-baseline h-45px">
                    <div class="w-100 d-flex ">
                        <div class="col-sm-1 w-90px ps-1 d-flex">
                            <input class="border border-1 border-black mt-6 select-all-checkbox h-15px w-15px" flight-for="Live" type="checkbox" id="selectAllFNCheckbox" aria-label="Select All">
                            <label class="mt-6" for="selectAllFNCheckbox">Select All</label>
                        </div>
                        <div class="col-sm-4 ps-1 mt-4">
                            <button type="button" class="deleteBtn rounded fs-7 py-1">Delete selected scheduled flight</button>
                        </div>
                    </div>
                </div>
            @endif
            @endCan
<div class="data-table table-responsive align-middle">
    <table class="table align-middle">
        <thead class="text-center">
            <tr class="align-middle">
                <th rowspan="2">Sel</th>
                <th class="align-middle text-center" rowspan="2">No.</th>
                <th rowspan="2">Airline</th>
                <th rowspan="2">Template</th>
                <th rowspan="2">Airlines</th>
                <th colspan="2" class="text-center">Period</th>
                <th rowspan="2">Created</th>
                <th colspan="2" class="text-center">Last Updated
                </th>
                <th class="w-200px" rowspan="2">Actions</th>
            </tr>
            <tr>
                <th>From</th>
                <th>To </th>
                <th>User</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><input class="h-15px w-15px" type="checkbox" name="radioNoLabel"id="radioNoLabel1" value="" aria-label="...">
                </td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td ></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td class="text-center">
                @can('Airline Detail Flight Schedule Delete')
                    <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                        <button type="button" class="editBtn">Permanent Delete</button>
                        <button type="button" class="deleteBtn">Delete</button>
                    </div>
                    <div class="justify-content-center d-flex p-0 " role="group" aria-label="Basic example">
                        <input type="text" placeholder="From" class="d-block">
                    </div>
                @endCan

                </td>

            </tr>

        </tbody>
    </table>
</div>
