<div class="add-search row align-items-center mt-md-1">
    <div class="add-button px-1 col-11 ms-2 col-lg-3 text-md-start">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-toggle="modal" data-target="#editflightnumbermodal">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add New Flight No.
        </button>
    </div>
    <div class="tab-content">
        <div class="tab-pane fade show active admin-depart-4" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row">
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
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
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
                                data-kt-menu-placement="bottom-end">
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
        </div>
    </div>
</div>
<div class="delete-data fw-medium fs-5 dc-desk row align-items-baseline">
    <div class="width100">
        <div class="col-sm-7 d-flex ps-1">
            <input class="form-check-input border border-1 border-black mt-6 me-2 select-all-checkbox h-15px w-15px " type="checkbox" id="selectAllCheckbox" aria-label="Select All">
            <p class="pt-5">Select All</p>
            <button class="material-icons ms-4 text-danger fs-3 rounded  delete-selected-btn bg-transparent border-0 ">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="red" viewBox="0 0 24 24" stroke-width="1.5" stroke="white" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                </svg>
            </button>
        </div>
    </div>
</div>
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
                <td>From</td>
                <td>To </td>
                <td>User</td>
                <td>Date</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><input class="form-check-input border border-1 border-black h-15px w-15px" type="radio" name="radioNoLabel"id="radioNoLabel1" value="" aria-label="...">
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
                <td>
                    <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                        <button type="button" class="editBtn">Permanent Delete</button>
                        <button type="button" class="deleteBtn">Delete</button>
                    </div>
                    <div class="justify-content-center d-flex p-0 " role="group" aria-label="Basic example">
                        <input type="text" placeholder="From" class="d-block">
                    </div>

                </td>

            </tr>

        </tbody>
    </table>




</div>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airlines\partials\airline\airline_schedule.blade.php ENDPATH**/ ?>