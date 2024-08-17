<?php if (isset($component)) { $__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e = $attributes; } ?>
<?php $component = App\View\Components\DefaultLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('default-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\DefaultLayout::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php $__env->startSection('title'); ?>
        Modules
    <?php $__env->stopSection(); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Modules</a></li>
            </ul>
        </div>
    </div>
    <div class="add-button  col-11  col-lg-2 mt-2 text-md-start">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
            data-bs-target="#addNewModule">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add New Module
        </button>
    </div>
    <div class="navigation mt-1 ">
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                    data-bs-toggle="tab" href="#modulesList" aria-selected="true" role="tab" tabindex="-1">
                    Module List</button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                    data-bs-toggle="tab" id="service_sla" href="#modulesMap" aria-selected="false" role="tab"
                    tabindex="-1">
                    Module Map</button>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active tableStandard" id="modulesList" role="tabpanel"
            aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="col searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                            class="input rounded py-2 w-250px ps-15" placeholder="Search">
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
            <div class="data-table table-responsive  ">
                <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Hidden</th>
                            <th class="text-center align-middle text-nowrap px-5">Link</th>
                            <th class="text-center align-middle text-nowrap px-5">Category</th>
                            <th class="text-center align-middle text-nowrap px-5">Permissions</th>
                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td class="text-nowrap text-start">Aircraft Registration</td>
                            <td></td>
                            <td>Aircraft</td>
                            <td>Admin</td>
                            <td class="text-start">View | Create | Edit | Delete</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewModule">Edit</button>
                                    <button type="button" class="greenBtn" data-bs-toggle="modal"
                                        data-bs-target="#editPermissions">Edit Permissions</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td class="text-nowrap text-start">Aircraft Types</td>
                            <td> <svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor"class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>Aircrafttypes</td>
                            <td>Admin</td>
                            <td class="text-start">View | Create | Edit | Delete</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewModule">Edit</button>
                                    <button type="button" class="greenBtn" data-bs-toggle="modal"
                                        data-bs-target="#editPermissions">Edit Permissions</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td class="text-nowrap text-start">Airline Library</td>
                            <td></td>
                            <td>Airline-library</td>
                            <td>Admin</td>
                            <td class="text-nowrap text-start">View | Create | Edit | Delete | Read and Sign</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewModule">Edit</button>
                                    <button type="button" class="greenBtn" data-bs-toggle="modal"
                                        data-bs-target="#editPermissions">Edit Permissions</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td class="text-nowrap text-start">Airlines</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor"class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>Airline</td>
                            <td>Admin</td>
                            <td class="text-start">View | Create | Edit | Delete</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewModule">Edit</button>
                                    <button type="button" class="greenBtn" data-bs-toggle="modal"
                                        data-bs-target="#editPermissions">Edit Permissions</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td class="text-nowrap text-start">Library</td>
                            <td></td>
                            <td>library</td>
                            <td>Admin</td>
                            <td class="text-nowrap text-start">View | Create | Edit | Delete | Read and Sign</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewModule">Edit</button>
                                    <button type="button" class="greenBtn" data-bs-toggle="modal"
                                        data-bs-target="#editPermissions">Edit Permissions</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td class="text-nowrap text-start">Modules</td>
                            <td></td>
                            <td>module</td>
                            <td>Admin</td>
                            <td class="text-start">View | Create</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewModule">Edit</button>
                                    <button type="button" class="greenBtn" data-bs-toggle="modal"
                                        data-bs-target="#editPermissions">Edit Permissions</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td class="text-nowrap text-start">Aircraft Registration</td>
                            <td></td>
                            <td>Aircraft</td>
                            <td>Admin</td>
                            <td class="text-start">View | Create | Edit | Delete</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewModule">Edit</button>
                                    <button type="button" class="greenBtn" data-bs-toggle="modal"
                                        data-bs-target="#editPermissions">Edit Permissions</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td class="text-nowrap text-start">Aircraft Registration</td>
                            <td></td>
                            <td>Aircraft</td>
                            <td>Admin</td>
                            <td class="text-start">View | Create | Edit | Delete</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewModule">Edit</button>
                                    <button type="button" class="greenBtn" data-bs-toggle="modal"
                                        data-bs-target="#editPermissions">Edit Permissions</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- ------------services tab----------- -->
        <div class="tab-pane fade tableStandard" id="modulesMap" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="col searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                            class="input rounded py-2 w-250px ps-15" placeholder="Search">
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
            <div class="data-table table-responsive  ">
                <table class="table  dataTable no-footer mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Department Name</th>
                            <th class="text-center align-middle text-nowrap px-5 w-75">List Of Modules</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                1
                            </td>
                            <td>
                                Admin
                            </td>
                            <td class="p-0">
                                <table class="table m-0 no-footer tableStandard">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle text-nowrap px-5">Name</th>
                                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Dashboard</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Airline</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Aircraft</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Aircraft Registration</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Aircraft Type</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Delay Codes</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Airline Library</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Modules</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Airport</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Department</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>License Approval</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Organisation</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>User Admin</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>User Modules</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                2
                            </td>
                            <td>
                                Finance
                            </td>
                            <td class="p-0">
                                <table class="table m-0 no-footer tableStandard">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle text-nowrap px-5">Name</th>
                                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Billing Report</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                3
                            </td>
                            <td>
                                OCC
                            </td>
                            <td class="p-0">
                                <table class="table m-0 no-footer tableStandard">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle text-nowrap px-5">Name</th>
                                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Aircraft Utilization</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Flight Comms</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Flight Schedule</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Flight Schedule Upload</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Flight Tracker</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Flight Watch</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Monthly Statics</td>
                                            <td>
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addNewModule" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                        Add New Module
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Name</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded " value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Subname</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded " value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Link</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded " value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Icon</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded " value="">
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-3">
                            <label class="w-175px">Hiden</label>
                            <div class="input-group form-check">
                                <input class="form-check-input border-dark border-opacity-50 h-20px w-20px"
                                    type="checkbox" value="" id="defaultCheck1">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-3">
                            <label class="w-175px">New Tab</label>
                            <div class="input-group form-check">
                                <input class="form-check-input border-dark border-opacity-50 h-20px w-20px"
                                    type="checkbox" value="" id="defaultCheck1">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-3">
                            <label class="w-175px">Quick Links</label>
                            <div class="input-group form-check">
                                <input class="form-check-input border-dark border-opacity-50 h-20px w-20px"
                                    type="checkbox" value="" id="defaultCheck1">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Department</label>
                            <div class="input-group">
                                <select class=" input rounded">
                                    <option value="">Select </option>
                                    <option value="">Admin</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Categories</label>
                            <div class="input-group">
                                <select class=" input rounded">
                                    <option value="">Select </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">New Category</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded " value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button class="submitButton">Add</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editNewModule" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                        Edit Module
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Name</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded " value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Subname</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded " value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Link</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded " value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Icon</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded " value="">
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-3">
                            <label class="w-175px">Hiden</label>
                            <div class="input-group form-check">
                                <input class="form-check-input border-dark border-opacity-50 h-20px w-20px"
                                    type="checkbox" value="" id="defaultCheck1">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-3">
                            <label class="w-175px">New Tab</label>
                            <div class="input-group form-check">
                                <input class="form-check-input border-dark border-opacity-50 h-20px w-20px"
                                    type="checkbox" value="" id="defaultCheck1">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-3">
                            <label class="w-175px">Quick Links</label>
                            <div class="input-group form-check">
                                <input class="form-check-input border-dark border-opacity-50 h-20px w-20px"
                                    type="checkbox" value="" id="defaultCheck1">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Department</label>
                            <div class="input-group">
                                <select class=" input rounded">
                                    <option value="">Select </option>
                                    <option value="">Admin</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Categories</label>
                            <div class="input-group">
                                <select class=" input rounded">
                                    <option value="">Select </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">New Category</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded " value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Subcategories</label>
                            <div class="input-group">
                                <select class=" input rounded">
                                    <option value="">Select </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">New Subcategory</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded " value="">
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
    <div class="modal fade" id="editPermissions" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                        Edit Permissions
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <button class="submitButton submitButton-green w-150px" data-bs-target="#addpermission"
                        data-bs-toggle="modal">Add New Permission</button>
                    <div class="data-table table-responsive  ">
                        <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                            <thead>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5">No</th>
                                    <th class="text-center align-middle text-nowrap px-5">All</th>
                                    <th class="text-center align-middle text-nowrap px-5">Dept</th>
                                    <th class="text-center align-middle text-nowrap px-5">None</th>
                                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>View</td>
                                    <td>
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input h-15px w-15px" type="radio"
                                                name="flexRadioDefault" id="flexRadioDefault1">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input h-15px w-15px" type="radio"
                                                name="flexRadioDefault" id="flexRadioDefault2">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input h-15px w-15px" type="radio"
                                                name="flexRadioDefault" id="flexRadioDefault3">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start"
                                                data-bs-toggle="modal" data-bs-target="#editNewModule">Edit</button>
                                            <button type="button" class="deleteBtn rounded-end">Delete</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Create</td>
                                    <td>
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input h-15px w-15px" type="radio"
                                                name="flexRadioDefault4" id="flexRadioDefault4">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input h-15px w-15px" type="radio"
                                                name="flexRadioDefault4" id="flexRadioDefault5">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input h-15px w-15px" type="radio"
                                                name="flexRadioDefault4" id="flexRadioDefault6">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start"
                                                data-bs-toggle="modal" data-bs-target="#editNewModule">Edit</button>
                                            <button type="button" class="deleteBtn rounded-end">Delete</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Edit</td>
                                    <td>
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input h-15px w-15px" type="radio"
                                                name="flexRadioDefault7" id="flexRadioDefault7">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input h-15px w-15px" type="radio"
                                                name="flexRadioDefault7" id="flexRadioDefault8">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input h-15px w-15px" type="radio"
                                                name="flexRadioDefault7" id="flexRadioDefault9">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start"
                                                data-bs-toggle="modal" data-bs-target="#editNewModule">Edit</button>
                                            <button type="button" class="deleteBtn rounded-end">Delete</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Delete</td>
                                    <td>
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input h-15px w-15px" type="radio"
                                                name="flexRadioDefault10" id="flexRadioDefault10">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input h-15px w-15px" type="radio"
                                                name="flexRadioDefault10" id="flexRadioDefault11">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input h-15px w-15px" type="radio"
                                                name="flexRadioDefault10" id="flexRadioDefault12">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start"
                                                data-bs-toggle="modal" data-bs-target="#editNewModule">Edit</button>
                                            <button type="button" class="deleteBtn rounded-end">Delete</button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button class="submitButton w-100px">Save Changes</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addpermission" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                        Add Permissions
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Name</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded " value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button class="submitButton-red submitButton" data-bs-target="#editPermissions" data-bs-toggle="modal">Back</button>
                    <button class="submitButton ">Save</button>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e)): ?>
<?php $attributes = $__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e; ?>
<?php unset($__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e)): ?>
<?php $component = $__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e; ?>
<?php unset($__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e); ?>
<?php endif; ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\modules\index.blade.php ENDPATH**/ ?>