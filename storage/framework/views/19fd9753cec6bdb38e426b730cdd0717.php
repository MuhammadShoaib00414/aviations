<div class="add-search row align-items-center mt-md-1">
    <div class="add-button px-0 col-11 ms-3 col-lg-3 text-md-start">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
            data-bs-target="#addnewlicensemodal">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add New Licenses/Approval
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
    <div class="data-table table-responsive align-middle">
        <table class="table mt-4 align-middle">
            <thead class="text-center">
                <tr class="align-middle">
                    <th class="align-middle text-center" scope="col">No.</th>
                    <th scope="col" class="w-10">Decode</th>
                    <th scope="col" class="w-10">Name</th>
                    <th scope="col" class="w-10">Attached Licenses/Approvals</th>
                    <th scope="col" class="w-10">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                            <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                            data-bs-target="#editlicensemodal">Edit/Attach Licenses</button>
                            <button type="button" class="deleteBtn rounded-end">Detach All Licenses</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<div class="modal fade" id="addnewlicensemodal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content  bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                    Add New License Approval
                </h5>

                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="row">
                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Name*</label>
                        <div class="input-group">
                            <input type="text" class="rounded input">

                        </div>
                    </div>
                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Abbr</label>
                        <div class="input-group">
                            <input type="text" class="rounded input">

                        </div>
                    </div>
                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Type</label>
                        <div class="input-group">
                            <select type="text" class="rounded input"></select>

                        </div>
                    </div>

                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Send Notification</label>
                        <div class="input-group">
                            <input type="checkbox" class="rounded input ms-4 w-25px" value=""
                                id="flexSwitch20x30">
                        </div>
                    </div>


                </div>

            </div>
            <div class="modal-footer pt-0">

                <button type="button" class="submitButton float-end">Add</button>

            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="editlicensemodal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content  bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                    Edit/Attach License
                </h5>

                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="row">
                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Service</label>
                        <div class="input-group">
<select class="input rounded" id=""></select>
                        </div>
                    </div>
                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">License</label>
                        <div class="input-group">
                            <select class="input rounded" id=""></select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer pt-0">
                <button type="button" class="submitButton float-end">Save</button>
            </div>
        </div>
    </div>
</div>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airlines\partials\airline\airline_approval.blade.php ENDPATH**/ ?>