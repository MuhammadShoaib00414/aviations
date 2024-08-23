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
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">
    <?php $__env->startSection('title'); ?>
        Public Holiday
    <?php $__env->stopSection(); ?>

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Public Holiday</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                data-bs-toggle="tab" href="#taball" aria-selected="true"
                role="tab" tabindex="-1">
                All</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" id="service_sla" href="#yearTab"
                aria-selected="false" role="tab" tabindex="-1">
                2023</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" id="service_sla" href="#yearTab"
                aria-selected="false" role="tab" tabindex="-1">
                2023</button>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="taball" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="add-button  col-11  col-lg-2  text-md-start mt-3">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                    data-bs-target="#holiday">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add Holiday
                </button>
            </div>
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

            <div class="data-table table-responsive  ">
                <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="tableFltDepartures" aria-describedby="tableFltDepartures_info">
                    <thead>
                        <tr>
                            <th class="text-center align-middle w-1">No</th>
                            <th class="text-center align-middle">Name</th>
                            <th class="text-center align-middle">Date</th>
                            <th class="text-center align-middle">All Station</th>
                            <th class="text-center align-middle">Created</th>
                            <th class="text-center align-middle">Updated</th>
                            <th class="text-center align-middle">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                                <td>10:01</td>
                                <td>10:01</td>
                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                                <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                    d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                                <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                                <td>10:01</td>
                                <td>10:01</td>
                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                                <td>10:01</td>
                                <td>10:01</td>
                                <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RIX</td>
                            <td>18 Aug 23 09:45</td>
                            <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg></td>
                            <td>10:01</td>
                            <td>10:01</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade " id="yearTab" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  ">
                <table class="table table-bordered table-hover table-striped ops-table dataTable no-footer"
                    id="flightMessages" role="grid" aria-describedby="flightMessages_info">
                    <thead>
                        <tr class="ops-header" role="row">

                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="holiday" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                    Add Holiday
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
                                class="input rounded" value="">
                        </div>
                    </div>
                    <div class="col-sm-12 d-flex mt-4">
                        <label class="w-175px">Abbr</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded" value="">
                        </div>
                    </div>
                    <div class="col-sm-12 d-flex mt-4">
                        <label class="w-175px">Station</label>
                        <div class="input-group">
                            <select required="" type="text" name="text" autocomplete="off"
                                class="input rounded" value="">
                            <option>
                                Select Station
                            </option>
                        </select>
                        </div>
                    </div>
                    <div class="col-sm-12 d-flex mt-4">
                        <label class="w-175px">Date</label>
                        <div class="input-group">
                            <input required="" type="date" name="text" autocomplete="off"
                                class="input rounded" value="">
                        </div>
                    </div>
                    <div class="col-sm-12 d-flex mt-4">
                        <label class="w-175px">Notes</label>
                        <div class="input-group">
                            <textarea required="" type="text" name="text" autocomplete="off"
                                class="input rounded" value=""></textarea>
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


<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\public-holiday\publicholiday.blade.php ENDPATH**/ ?>