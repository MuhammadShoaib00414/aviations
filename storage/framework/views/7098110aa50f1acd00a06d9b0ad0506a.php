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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>

    </style>
    <?php $__env->startSection('title'); ?>
    Aircraft
    <?php $__env->stopSection(); ?>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#" >Admin</a></li>
                <li><a href="#" class="secondStep">Aircraft</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                role="tab" aria-selected="true" href="#aircraft_main" data-bs-toggle="tab" tabindex="-1">
                Aircraft</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 ms-3 "
                role="tab" aria-selected="false" href="#aircraft_fleet" data-bs-toggle="tab" tabindex="-1">
                Fleet</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 ms-3 "
                role="tab" aria-selected="false" href="#aircraft_sub-fleet" data-bs-toggle="tab" tabindex="-1">
                Sub Fleet</button>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active " id="aircraft_main" role="tabpanel" aria-labelledby="flightsTab-tab">

            <div class="add-button px-0 col-11 ms-0 col-lg-4  text-md-start">
                <a href="<?php echo e(url('/add-aircraft')); ?>">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-toggle="modal" data-target="#addStaff">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                        Add Aircraft
                    </button>
                </a>
            </div>

            <div class="row mt-2 mb-4">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search Airline">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 m-t-1">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-down fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export Report
                        </button>
                        <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
                            <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                <i class="ki-duotone ki-filter fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                Filters
                            </button>
                            <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true" id="kt-toolbar-filter">
                                <div class="px-7 py-5">
                                    <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                </div>
                                <div class="separator border-gray-200"></div>
                                <div class="px-7 py-5">
                                    <section class="mb-10">
                                        <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                        <div class="d-flex flex-column flex-wrap fw-semibold">
                                            <select class="form-select form-select-sm form-select-solid" name="filter_status" id="filter_status">
                                                <option selected="" value="Y">Online</option>
                                                <option value="N">Offline</option>&gt;
                                            </select>
                                        </div>
                                    </section>

                                    <div class="d-flex justify-content-end">
                                        <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                        <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive  " >
                <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle" id="kt_table_aircraft">
                    <thead class="text-center">
                        <tr>
                            <th rowspan="2" class="px-5 align-middle">Id</th>
                            <th rowspan="2" class="px-5 align-middle">Name</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Crew</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Passengers</th>
                            <th rowspan="2" class="px-5 align-middle">Propulsion</th>
                            <th rowspan="2" class="px-5 align-middle">Mvt_name</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Engine Model</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Engine Power</th>
                            <th colspan="2" class="px-5 align-middle" nowrap="nowrap">Alternative Engine Variant</th>
                            <th colspan="2" class="px-5 align-middle" nowrap="nowrap">Alternative Engine Variant</th>
                            <th rowspan="2" class="px-5 align-middle">Speed</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Mmo (max. Mach)</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Service Ceiling</th>
                            <th rowspan="2" class="px-5 align-middle">Range</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Empty Weight</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Max. Takeoff Weight</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Max. Landing Weight</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Wing Span</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Wing Area</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Length</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Height</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">First Flight</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Production Status</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Developed from</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">ICAO Code</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">IATA Code</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">FAA TCDS</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">EASA TCDS</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Data for (Version)</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Variants</th>
                        </tr>
                        <tr>
                            <th colspan="1" nowrap="nowrap">Engine Model</th>
                            <th colspan="1" nowrap="nowrap">Engine Power</th>
                            <th colspan="1" nowrap="nowrap">Engine Model</th>
                            <th colspan="1" nowrap="nowrap">Engine Power</th>
                        </tr>
                    </thead>

                </table>
            </div>

        </div>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade " id="aircraft_fleet" role="tabpanel" aria-labelledby="flightsTab-tab">

            <div class="add-button px-0 col-11 ms-0 col-lg-4  text-md-start">
                <a href="<?php echo e(url('/add-fleet')); ?>">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-toggle="modal" data-target="#addStaff">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                        Add Fleet
                    </button>
                </a>
            </div>

            <div class="row mt-2 mb-4">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search Airline">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 m-t-1">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-down fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export Report
                        </button>
                        <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
                            <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                <i class="ki-duotone ki-filter fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                Filters
                            </button>
                            <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true" id="kt-toolbar-filter">
                                <div class="px-7 py-5">
                                    <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                </div>
                                <div class="separator border-gray-200"></div>
                                <div class="px-7 py-5">
                                    <section class="mb-10">
                                        <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                        <div class="d-flex flex-column flex-wrap fw-semibold">
                                            <select class="form-select form-select-sm form-select-solid" name="filter_status" id="filter_status">
                                                <option selected="" value="Y">Online</option>
                                                <option value="N">Offline</option>&gt;
                                            </select>
                                        </div>
                                    </section>

                                    <div class="d-flex justify-content-end">
                                        <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                        <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive  ">
                <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                    <thead class="text-center">
                        <tr>
                            <th rowspan="2" class="px-5 align-middle">Id</th>
                            <th rowspan="2" class="px-5 align-middle">Name</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Iata Code</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Icao Code</th>
                            <th rowspan="1" class="px-5 align-middle" colspan="4">Congif</th>
                            <th rowspan="1" class="px-5 align-middle" nowrap="nowrap">Flexi Config</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Detail</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Wake Category</th>
                            <th colspan="2" class="px-5 align-middle" nowrap="nowrap">FCM Req</th>
                            <th colspan="2" class="px-5 align-middle" nowrap="nowrap">CCM Req</th>
                            <th rowspan="1" class="px-5 align-middle" colspan="4">Aircraft</th>
                        </tr>
                        <tr>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">F</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">C</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">W</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Y</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Yes / No</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Policy</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Policy</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Name</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Iata Code</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Icao Code</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td>543</td>
                            <td>64k</td>
                            <td class="text-nowrap">2</td>
                            <td>8</td>
                            <td class="text-nowrap">7</td>
                            <td class="text-nowrap">4</td>
                            <td class="text-nowrap">Yes</td>
                            <td class="text-nowrap"> - </td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">23</td>
                            <td class="text-nowrap">45</td>
                            <td class="text-nowrap">32</td>
                            <td class="text-nowrap">56</td>
                            <td class="text-nowrap">Boeing 777-300</td>
                            <td class="text-nowrap">773 77W</td>
                            <td class="text-nowrap">B773 B77W</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td>543</td>
                            <td>64k</td>
                            <td class="text-nowrap">2</td>
                            <td>8</td>
                            <td class="text-nowrap">7</td>
                            <td class="text-nowrap">4</td>
                            <td class="text-nowrap">Yes</td>
                            <td class="text-nowrap"> - </td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">23</td>
                            <td class="text-nowrap">45</td>
                            <td class="text-nowrap">32</td>
                            <td class="text-nowrap">56</td>
                            <td class="text-nowrap">Boeing 777-300</td>
                            <td class="text-nowrap">773 77W</td>
                            <td class="text-nowrap">B773 B77W</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td>543</td>
                            <td>64k</td>
                            <td class="text-nowrap">2</td>
                            <td>8</td>
                            <td class="text-nowrap">7</td>
                            <td class="text-nowrap">4</td>
                            <td class="text-nowrap">Yes</td>
                            <td class="text-nowrap"> - </td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">23</td>
                            <td class="text-nowrap">45</td>
                            <td class="text-nowrap">32</td>
                            <td class="text-nowrap">56</td>
                            <td class="text-nowrap">Boeing 777-300</td>
                            <td class="text-nowrap">773 77W</td>
                            <td class="text-nowrap">B773 B77W</td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td>543</td>
                            <td>64k</td>
                            <td class="text-nowrap">2</td>
                            <td>8</td>
                            <td class="text-nowrap">7</td>
                            <td class="text-nowrap">4</td>
                            <td class="text-nowrap">Yes</td>
                            <td class="text-nowrap"> - </td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">23</td>
                            <td class="text-nowrap">45</td>
                            <td class="text-nowrap">32</td>
                            <td class="text-nowrap">56</td>
                            <td class="text-nowrap">Boeing 777-300</td>
                            <td class="text-nowrap">773 77W</td>
                            <td class="text-nowrap">B773 B77W</td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td>543</td>
                            <td>64k</td>
                            <td class="text-nowrap">2</td>
                            <td>8</td>
                            <td class="text-nowrap">7</td>
                            <td class="text-nowrap">4</td>
                            <td class="text-nowrap">Yes</td>
                            <td class="text-nowrap"> - </td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">23</td>
                            <td class="text-nowrap">45</td>
                            <td class="text-nowrap">32</td>
                            <td class="text-nowrap">56</td>
                            <td class="text-nowrap">Boeing 777-300</td>
                            <td class="text-nowrap">773 77W</td>
                            <td class="text-nowrap">B773 B77W</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade " id="aircraft_sub-fleet" role="tabpanel" aria-labelledby="flightsTab-tab">

            <div class="add-button px-0 col-11 ms-0 col-lg-4  text-md-start">
                <a href="<?php echo e(url('/add-sub-fleet')); ?>">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-toggle="modal" data-target="#addStaff">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                        Add Sub Fleet
                    </button>
                </a>
            </div>

            <div class="row mt-2 mb-4">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search Airline">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 m-t-1">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-down fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export Report
                        </button>
                        <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
                            <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                <i class="ki-duotone ki-filter fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                Filters
                            </button>
                            <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true" id="kt-toolbar-filter">
                                <div class="px-7 py-5">
                                    <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                </div>
                                <div class="separator border-gray-200"></div>
                                <div class="px-7 py-5">
                                    <section class="mb-10">
                                        <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                        <div class="d-flex flex-column flex-wrap fw-semibold">
                                            <select class="form-select form-select-sm form-select-solid" name="filter_status" id="filter_status">
                                                <option selected="" value="Y">Online</option>
                                                <option value="N">Offline</option>&gt;
                                            </select>
                                        </div>
                                    </section>

                                    <div class="d-flex justify-content-end">
                                        <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                        <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive  ">
                <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                    <thead class="text-center">
                        <tr>
                            <th rowspan="2" class="px-5 align-middle">Id</th>
                            <th rowspan="2" class="px-5 align-middle">Name</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Iata Code</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Icao Code</th>
                            <th rowspan="1" class="px-5 align-middle" colspan="4">Congif</th>
                            <th rowspan="1" class="px-5 align-middle" nowrap="nowrap">Flexi Config</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Detail</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Wake Category</th>
                            <th colspan="2" class="px-5 align-middle" nowrap="nowrap">FCM Req</th>
                            <th colspan="2" class="px-5 align-middle" nowrap="nowrap">CCM Req</th>
                            <th rowspan="1" class="px-5 align-middle" colspan="3">Aircraft</th>
                            <th rowspan="1" class="px-5 align-middle" colspan="3">Fleet</th>
                            <th rowspan="1" class="px-5 align-middle" colspan="3">Airline</th>
                        </tr>
                        <tr>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">F</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">C</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">W</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Y</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Yes / No</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Policy</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Policy</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Name</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Iata Code</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Icao Code</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Name</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Iata Code</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Icao Code</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Name</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Iata Code</th>
                            <th colspan="1" class="px-5 align-middle" nowrap="nowrap">Icao Code</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-nowrap">1</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td class="text-nowrap">543</td>
                            <td class="text-nowrap">64k</td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">8</td>
                            <td class="text-nowrap">7</td>
                            <td class="text-nowrap">4</td>
                            <td class="text-nowrap">Yes</td>
                            <td class="text-nowrap"> - </td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">23</td>
                            <td class="text-nowrap">45</td>
                            <td class="text-nowrap">32</td>
                            <td class="text-nowrap">56</td>
                            <td class="text-nowrap">Boeing 777-300</td>
                            <td class="text-nowrap">773 77W</td>
                            <td class="text-nowrap">B773 B77W</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td class="text-nowrap">543</td>
                            <td class="text-nowrap">63k</td>
                            <td class="text-nowrap">FlyOne</td>
                            <td class="text-nowrap">5F</td>
                            <td class="text-nowrap">FIA</td>
                        </tr>
                        <tr>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td class="text-nowrap">543</td>
                            <td class="text-nowrap">64k</td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">8</td>
                            <td class="text-nowrap">7</td>
                            <td class="text-nowrap">4</td>
                            <td class="text-nowrap">Yes</td>
                            <td class="text-nowrap"> - </td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">23</td>
                            <td class="text-nowrap">45</td>
                            <td class="text-nowrap">32</td>
                            <td class="text-nowrap">56</td>
                            <td class="text-nowrap">Boeing 777-300</td>
                            <td class="text-nowrap">773 77W</td>
                            <td class="text-nowrap">B773 B77W</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td class="text-nowrap">543</td>
                            <td class="text-nowrap">63k</td>
                            <td class="text-nowrap">FlyOne</td>
                            <td class="text-nowrap">5F</td>
                            <td class="text-nowrap">FIA</td>
                        </tr>
                        <tr>
                            <td class="text-nowrap">3</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td class="text-nowrap">543</td>
                            <td class="text-nowrap">64k</td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">8</td>
                            <td class="text-nowrap">7</td>
                            <td class="text-nowrap">4</td>
                            <td class="text-nowrap">Yes</td>
                            <td class="text-nowrap"> - </td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">23</td>
                            <td class="text-nowrap">45</td>
                            <td class="text-nowrap">32</td>
                            <td class="text-nowrap">56</td>
                            <td class="text-nowrap">Boeing 777-300</td>
                            <td class="text-nowrap">773 77W</td>
                            <td class="text-nowrap">B773 B77W</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td class="text-nowrap">543</td>
                            <td class="text-nowrap">63k</td>
                            <td class="text-nowrap">FlyOne</td>
                            <td class="text-nowrap">5F</td>
                            <td class="text-nowrap">FIA</td>
                        </tr>
                        <tr>
                            <td class="text-nowrap">4</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td class="text-nowrap">543</td>
                            <td class="text-nowrap">64k</td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">8</td>
                            <td class="text-nowrap">7</td>
                            <td class="text-nowrap">4</td>
                            <td class="text-nowrap">Yes</td>
                            <td class="text-nowrap"> - </td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">23</td>
                            <td class="text-nowrap">45</td>
                            <td class="text-nowrap">32</td>
                            <td class="text-nowrap">56</td>
                            <td class="text-nowrap">Boeing 777-300</td>
                            <td class="text-nowrap">773 77W</td>
                            <td class="text-nowrap">B773 B77W</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td class="text-nowrap">543</td>
                            <td class="text-nowrap">63k</td>
                            <td class="text-nowrap">FlyOne</td>
                            <td class="text-nowrap">5F</td>
                            <td class="text-nowrap">FIA</td>
                        </tr>
                        <tr>
                            <td class="text-nowrap">5</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td class="text-nowrap">543</td>
                            <td class="text-nowrap">64k</td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">8</td>
                            <td class="text-nowrap">7</td>
                            <td class="text-nowrap">4</td>
                            <td class="text-nowrap">Yes</td>
                            <td class="text-nowrap"> - </td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">23</td>
                            <td class="text-nowrap">45</td>
                            <td class="text-nowrap">32</td>
                            <td class="text-nowrap">56</td>
                            <td class="text-nowrap">Boeing 777-300</td>
                            <td class="text-nowrap">773 77W</td>
                            <td class="text-nowrap">B773 B77W</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td class="text-nowrap">543</td>
                            <td class="text-nowrap">63k</td>
                            <td class="text-nowrap">FlyOne</td>
                            <td class="text-nowrap">5F</td>
                            <td class="text-nowrap">FIA</td>
                        </tr>
                        <tr>
                            <td class="text-nowrap">6</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td class="text-nowrap">543</td>
                            <td class="text-nowrap">64k</td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">8</td>
                            <td class="text-nowrap">7</td>
                            <td class="text-nowrap">4</td>
                            <td class="text-nowrap">Yes</td>
                            <td class="text-nowrap"> - </td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">23</td>
                            <td class="text-nowrap">45</td>
                            <td class="text-nowrap">32</td>
                            <td class="text-nowrap">56</td>
                            <td class="text-nowrap">Boeing 777-300</td>
                            <td class="text-nowrap">773 77W</td>
                            <td class="text-nowrap">B773 B77W</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td class="text-nowrap">543</td>
                            <td class="text-nowrap">63k</td>
                            <td class="text-nowrap">FlyOne</td>
                            <td class="text-nowrap">5F</td>
                            <td class="text-nowrap">FIA</td>
                        </tr>
                        <tr>
                            <td class="text-nowrap">7</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td class="text-nowrap">543</td>
                            <td class="text-nowrap">64k</td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">8</td>
                            <td class="text-nowrap">7</td>
                            <td class="text-nowrap">4</td>
                            <td class="text-nowrap">Yes</td>
                            <td class="text-nowrap"> - </td>
                            <td class="text-nowrap">2</td>
                            <td class="text-nowrap">23</td>
                            <td class="text-nowrap">45</td>
                            <td class="text-nowrap">32</td>
                            <td class="text-nowrap">56</td>
                            <td class="text-nowrap">Boeing 777-300</td>
                            <td class="text-nowrap">773 77W</td>
                            <td class="text-nowrap">B773 B77W</td>
                            <td class="text-nowrap">Fleet 1</td>
                            <td class="text-nowrap">543</td>
                            <td class="text-nowrap">63k</td>
                            <td class="text-nowrap">FlyOne</td>
                            <td class="text-nowrap">5F</td>
                            <td class="text-nowrap">FIA</td>
                        </tr>
                    </tbody>
                </table>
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

<script>
        $(document).ready(function() {
            // var AircraftTable = $('#kt_table_aircraft').DataTable({
            //         processing: true,
            //         serverSide: true,
            //         searching: true,
            //         ajax: {
            //             url: "/aircraft",
            //             type: "GET",
            //         },
            //         columns: [
                    //     { data: 'crew', name: 'crew', className: 'text-center' },
                    //     { data: 'passengers', name: 'passengers', className: 'text-center' },
                    //     { data: 'propulsion', name: 'propulsion', className: 'text-center' },
                    //     { data: 'mvt_name', name: 'mvt_name', className: 'text-center' },
                    //     { data: 'engine_model', name: 'engine_model', className: 'text-center' },
                    //     { data: 'engine_power', name: 'engine_power', className: 'text-center' },
                    //     { data: 'alt_engine_model', name: 'alt_engine_model', className: 'text-center' },
                    //     { data: 'alt_engine_power', name: 'alt_engine_power', className: 'text-center' }
                    //     { data: 'speed', name: 'speed', className: 'text-center' },
                    //     { data: 'mmo', name: 'mmo', className: 'text-center' },
                    //     { data: 'service_ceiling', name: 'service_ceiling', className: 'text-center' },
                    //     { data: 'range', name: 'range', className: 'text-center' },
                    //     { data: 'empty_weight', name: 'empty_weight', className: 'text-center' },
                    //     { data: 'max_takeoff_weight', name: 'max_takeoff_weight', className: 'text-center' },
                    //     { data: 'max_landing_weight', name: 'max_landing_weight', className: 'text-center' },n
                    //     { data: 'wing_span', name: 'wing_span', className: 'text-center' },
                    //     { data: 'wing_area', name: 'wing_area', className: 'text-center' },
                    //     { data: 'length', name: 'length', className: 'text-center' },
                    //     { data: 'height', name: 'height', className: 'text-center' },
                    //     { data: 'first_flight', name: 'first_flight', className: 'text-center' },
                    //     { data: 'production_status', name: 'production_status', className: 'text-center' },
                    //     { data: 'developed_from', name: 'developed_from', className: 'text-center' },
                    //     { data: 'icao_code', name: 'icao_code', className: 'text-center' },
                    //     { data: 'iata_code', name: 'iata_code', className: 'text-center' },
                    //     { data: 'faa_tcds', name: 'faa_tcds', className: 'text-center' },
                    //     { data: 'easa_tcds', name: 'easa_tcds', className: 'text-center' },
                    //     { data: 'data_version', name: 'data_version', className: 'text-center' },
                    //     { data: 'variants', name: 'variants', className: 'text-center' },
                    // ],
            //         order: [[1, 'asc']],
            //     });

            var AircraftTable =   $('#kt_table_aircraft').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '/aircraft',
            type: 'GET',
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name', className: 'text-center' },
            { data: 'crew', name: 'crew', className: 'text-center' },
                        { data: 'passengers', name: 'passengers', className: 'text-center' },
                        { data: 'propulsion', name: 'propulsion', className: 'text-center' },
                        { data: 'mvt_name', name: 'mvt_name', className: 'text-center' },
                        { data: 'engine_model', name: 'engine_model', className: 'text-center' },
                        { data: 'engine_power', name: 'engine_power', className: 'text-center' },
                        { data: 'engine_model_2', name: 'engine_model_2', className: 'text-center' },
                        { data: 'engine_power_2', name: 'engine_power_2', className: 'text-center' },
                        { data: 'engine_model_3', name: 'engine_model_3', className: 'text-center' },
                        { data: 'engine_power_3', name: 'engine_power_3', className: 'text-center' },
                        { data: 'speed', name: 'speed', className: 'text-center' },
                        { data: 'mmo', name: 'mmo', className: 'text-center' },
                        { data: 'service_ceiling', name: 'service_ceiling', className: 'text-center' },
                        { data: 'range', name: 'range', className: 'text-center' },
                        { data: 'empty_weight', name: 'empty_weight', className: 'text-center' },
                        { data: 'max_takeoff_weight', name: 'max_takeoff_weight', className: 'text-center' },
                        { data: 'max_landing_weight', name: 'max_landing_weight', className: 'text-center' },
                        { data: 'wing_span', name: 'wing_span', className: 'text-center' },
                        { data: 'wing_area', name: 'wing_area', className: 'text-center' },
                        { data: 'Length', name: 'length', className: 'text-center' },
                        { data: 'Height', name: 'height', className: 'text-center' },
                        { data: 'first_flight', name: 'first_flight', className: 'text-center' },
                        { data: 'production_status', name: 'production_status', className: 'text-center' },
                        { data: 'developed_from', name: 'developed_from', className: 'text-center' },
                        { data: 'icao_code', name: 'icao_code', className: 'text-center' },
                        { data: 'iata_code', name: 'iata_code', className: 'text-center' },
                        { data: 'FAA_TCDS', name: 'faa_tcds', className: 'text-center' },
                        { data: 'EASA_TCDS', name: 'easa_tcds', className: 'text-center' },
                        { data: 'DATA_FOR', name: 'data_version', className: 'text-center' },
                        { data: 'Variants', name: 'variants', className: 'text-center' },


        ]
    });

        });
</script>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\aircraft\aircraft-home.blade.php ENDPATH**/ ?>