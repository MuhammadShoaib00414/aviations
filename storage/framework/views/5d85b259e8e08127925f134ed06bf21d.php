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
    Uld-Report
    <?php $__env->stopSection(); ?>
    <style>
        label {
            display: inline-block;
            max-width: 100%;
            margin-bottom: 5px;
            text-align: end;
            margin-top: 0.15rem;
            padding-right: 8px;
            font-weight: 500;
        }

        .input:focus~label,
        input:valid~label,
        select:valid~label,
        textarea:valid~label {
            display: inline-block !important;
            max-width: 100% !important;
            text-align: end !important;
            padding-right: 8px !important;
            font-weight: 500 !important;
            color: black
        }

        .mt-1-3 {
            margin-top: 0.35rem
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" class="secondStep">Uld Report</a></li>
            </ul>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex">
            <label class="w-70px">Airline</label>
            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">Select Airline</option>
                <option value="airline1">Airline 1</option>
                <option value="airline2">Airline 2</option>
                <option value="airline3">Airline 3</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <label class="w-70px">Airport</label>
            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">Select Airport</option>
                <option value="airline1">Airport 1</option>
                <option value="airline2">Airport 2</option>
                <option value="airline3">Airport 3</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <label class="w-70px">Type</label>
            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">Select Type</option>
                <option value="airline1">Type 1</option>
                <option value="airline2">Type 2</option>
                <option value="airline3">Type 3</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
            <label class="w-45px mt-4 fs-5">Sector</label>
            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">Select Sector</option>
                <option value="airline1">Sector 1</option>
                <option value="airline2">Sector 2</option>
                <option value="airline3">Sector 3</option>
            </select>
        </div>
        <div class="col-lg-3 col-sm-6 mt-4 px-2  d-flex">
            <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
            <label class="w-115px mt-4 fs-5 ms-n2">Flight Number</label>
            <select class="input w-115px rounded h-25px ms-n3">
                <option value="" disabled="" selected="">Select Flight </option>
                <option value="airline1">Flight Number 1</option>
                <option value="airline2">Flight Number 2</option>
                <option value="airline3">Flight Number 3</option>
            </select>
        </div>

        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <label class="w-70px text-nowrap">Uld Type</label>
            <input class="input w-115px rounded h-25px" />
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <label class="w-70px">Datetime</label>
            <input class="input w-115px rounded h-25px" />
        </div>
        <div class="col mt-1 d-flex justify-content-end">
            <button type="submit" class="submitButton">
                Submit
            </button>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  active"
                data-bs-toggle="tab" href="#tabuldm" aria-selected="true"
                role="tab" tabindex="-1">
                ULD Movements</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#tabulds" aria-selected="false"
                role="tab" tabindex="-1">
                ULD Stock By Type</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#tabuldi" aria-selected="false"
                role="tab" tabindex="-1">
                ULD Stock By ID</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#tabuldus" aria-selected="false"
                role="tab" tabindex="-1">
                ULD Search</button>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active " id="tabuldm" role="tabpanel" aria-labelledby="flightsTab-tab">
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
                <table class="table  dataTable mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th class="text-center align-middle w-1" rowspan="2">No</th>
                            <th colspan="4">Flight Details</th>
                            <th colspan="4">Container Details</th>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <th>Flight No</th>
                            <th>Sector</th>
                            <th>Date</th>
                            <th>Id</th>
                            <th>Type</th>
                            <th>Owner</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="w-1">1</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="<?php echo e(url('Report')); ?>">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">2</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="<?php echo e(url('Report')); ?>">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">3</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="<?php echo e(url('Report')); ?>">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">4</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="<?php echo e(url('Report')); ?>">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">5</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="<?php echo e(url('Report')); ?>">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">6</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="<?php echo e(url('Report')); ?>">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">7</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="<?php echo e(url('Report')); ?>">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">8</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="<?php echo e(url('Report')); ?>">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">9</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="<?php echo e(url('Report')); ?>">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">10</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="<?php echo e(url('Report')); ?>">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">11</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="<?php echo e(url('Report')); ?>">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade " id="tabulds" role="tabpanel" aria-labelledby="flightsTab-tab">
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
                <table class="table  dataTable mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th rowspan="3" class="w-1">No</th>
                            <th rowspan="3">Type</th>
                            <th rowspan="3">Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>PAG</td>
                            <td>58</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>AKE</td>
                            <td>94</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>AMP</td>
                            <td>6</td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>PMC</td>
                            <td>7</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>Total</td>
                            <td>165</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade " id="tabuldi" role="tabpanel" aria-labelledby="flightsTab-tab">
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
                <table class="table  dataTable mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th class="text-center align-middle w-1" rowspan="2">No</th>
                            <th class="text-center align-middle" rowspan="2">ID</th>
                            <th class="text-center align-middle" rowspan="2">Type</th>
                            <th class="text-center align-middle" rowspan="2">Owner</th>
                            <th colspan="2">Last Arrival Flight</th>
                            <th class="text-center align-middle" rowspan="2">Movement</th>
                        </tr>
                        <tr>
                            <th>Flight No</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td> 1</td>
                            <td><a class="text-danger" target="_blank" href="#"> AKE1166AI</a></td>
                            <td> PAG</td>
                            <td> AI</td>
                            <td> AI-121</td>
                            <td> 23-08-31</td>
                            <td> (+) AI-121 / 2023 08:31</td>
                        </tr>
                        <tr>
                            <td> 2</td>
                            <td><a class="text-danger" target="_blank" href="#"> AKE1166AI</a></td>
                            <td> PAG</td>
                            <td> AI</td>
                            <td> AI-121</td>
                            <td> 23-08-31</td>
                            <td> (+) AI-121 / 2023 08:31</td>
                        </tr>
                        <tr>
                            <td> 3</td>
                            <td><a class="text-danger" target="_blank" href="#"> AKE1166AI</a></td>
                            <td> PAG</td>
                            <td> AI</td>
                            <td> AI-121</td>
                            <td> 23-08-31</td>
                            <td> (+) AI-121 / 2023 08:31 <br>(+) AI-121 / 2023 08:31 <br>(+) AI-121 / 2023 08:31 </td>
                        </tr>
                        <tr>
                            <td> 4</td>
                            <td><a class="text-danger" target="_blank" href="#"> AKE1166AI</a></td>
                            <td> PAG</td>
                            <td> AI</td>
                            <td> AI-121</td>
                            <td> 23-08-31</td>
                            <td> (+) AI-121 / 2023 08:31 <br>(+) AI-121 / 2023 08:31 <br>(+) AI-121 / 2023 08:31 </td>
                        </tr>
                        <tr>
                            <td> 5</td>
                            <td><a class="text-danger" target="_blank" href="#"> AKE1166AI</a></td>
                            <td> PAG</td>
                            <td> AI</td>
                            <td> AI-121</td>
                            <td> 23-08-31</td>
                            <td> (+) AI-121 / 2023 08:31 <br>(+) AI-121 / 2023 08:31 <br>(+) AI-121 / 2023 08:31 <br>(+)
                                AI-121 / 2023 08:31 </td>
                        </tr>
                        <tr>
                            <td> 6</td>
                            <td><a class="text-danger" target="_blank" href="#"> AKE1166AI</a></td>
                            <td> PAG</td>
                            <td> AI</td>
                            <td> AI-121</td>
                            <td> 23-08-31</td>
                            <td> (+) AI-121 / 2023 08:31 <br>(+) AI-121 / 2023 08:31 <br>(+) AI-121 / 2023 08:31 </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade " id="tabuldus" role="tabpanel" aria-labelledby="flightsTab-tab">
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
            <div class="row mt-2 border-top">
                <div class="col-lg-2 col-sm-6 mt-4 d-flex">
                    <label class="w-75px">Airline</label>
                    <select class="input rounded h-25px" >
                        <option value="" disabled="" selected="">Select Airline</option>
                        <option value="airline1">Airline 1</option>
                        <option value="airline2">Airline 2</option>
                        <option value="airline3">Airline 3</option>
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6 mt-4  d-flex">
                    <label class="w-100px">Uld Type</label>
                    <select class="input rounded h-25px" >
                        <option value="" disabled="" selected="">Select Type</option>
                        <option value="airline1">Type 1</option>
                        <option value="airline2">Type 2</option>
                        <option value="airline3">Type 3</option>
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6 mt-4  d-flex">
                    <input class="form-check-input w-20px h-15px mt-1" type="radio"  >
                    <label  class="w-75px mt-4 fs-5">Uld Id</label>
                    <select class="input rounded h-25px" >
                        <option value="" disabled="" selected="">Select Uld Id</option>
                        <option value="airline1">Uld Id 1</option>
                        <option value="airline2">Uld Id 2</option>
                        <option value="airline3">Uld Id 3</option>
                    </select>
                </div>
                <div class="col-lg-1 col-sm-6 mt-1 d-flex justify-content-end">
                    <button type="submit" class="submitButton">
                        Submit
                    </button>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\occ\uld-report.blade.php ENDPATH**/ ?>