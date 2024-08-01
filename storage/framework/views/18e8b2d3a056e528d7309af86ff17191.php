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
        Flights
    <?php $__env->stopSection(); ?>

    <div class="navigation my-0 ">
        <ul class="nav nav-tabs nav-line-tabs mb-5 " role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link active " data-bs-toggle="tab" href="#handlingairport" aria-selected="true"
                    role="tab" tabindex="-1">Home / Admin / Flights</a>
            </li>


        </ul>

    </div>
            <div class="row  align-items-center">
                <div class="col-lg-2 col-sm-6 d-flex align-items-center">
                    <label class="w-50px me-3">Airline</label>
                    <div class="input-group">
                        <select type="text" class="input rounded w-125px h-25px">
                            <option selected disabled>Select Airline</option>
                            <option value="1">Airline 1</option>
                            <option value="2">Airline 2</option>
                            <option value="3">Airline 3</option>
                            <option value="4">Airline 4</option>
                        </select>
                        <!-- <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px" value=""> -->
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6 d-flex align-items-center">
                    <label class="w-50px me-3">Airport</label>
                    <div class="input-group">
                        <select type="text" class="input rounded w-125px h-25px">
                            <option selected disabled>Select Airport</option>
                            <option value="1">Airport 1</option>
                            <option value="2">Airport 2</option>
                            <option value="3">Airport 3</option>
                            <option value="4">Airport 4</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6 d-flex align-items-center">
                    <label class="w-50px me-3">From</label>
                    <div class="input-group">
                        <input required="" type="date" name="text" autocomplete="off"
                            class="input rounded w-125px h-25px" value="">
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6 d-flex align-items-center">
                    <label class="w-50px me-3">To</label>
                    <div class="input-group">
                        <input required="" type="date" name="text" autocomplete="off"
                            class="input rounded w-125px h-25px" value="">
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6 d-flex align-items-center pe-0">
                    <label class="w-100px me-3">Flight ID</label>
                    <div class="input-group">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded w-125px h-25px">
                    </div>
                </div>
                <div class="col-lg-1 col-sm-6 ps-3">
                    <button class="submitButton">Submit</button>
                </div>
            </div>
    <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="true" href="#LiveFlights" data-bs-toggle="tab"
                class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0 active">
                Live
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#cancelFlights" data-bs-toggle="tab"
                class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0"
                id="airline_info" role="tab" aria-selected="false" href="#tabsubfleet" data-bs-toggle="tab"
                tabindex="-1">
                Cancelled
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#removeFlights" data-bs-toggle="tab"
                class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0"
                id="airline_service" role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab"
                tabindex="-1">
                Removed
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0"
                id="airline_service" role="tab" aria-selected="false" href="#tabsubfleet-l"
                data-bs-toggle="tab" tabindex="-1">
                Manual Created
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0"
                id="airline_service" role="tab" aria-selected="false" href="#tabsubfleet-l"
                data-bs-toggle="tab" tabindex="-1">
                Auto Created
            </a>
        </li>


    </ul>

    <div class="tab-content">
        <div class="tab-pane fade active show" id="LiveFlights" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="add-search row align-items-center mt-md-1">
                <div class="delete-data fw-medium fs-5 dc-desk row align-items-baseline">
                    <div class="width100">
                        <div class="col-sm-1 w-125px ps-1 d-flex">
                            <input
                                class="form-check-input border border-1 border-black mt-6 me-2 select-all-checkbox h-15px w-15px "
                                type="checkbox" id="selectAllCheckbox" aria-label="Select All">
                            <p class="pt-5">Select All</p>
                        </div>
                        <div class="col-sm-4 ps-1 mt-5">
                            <button type="button" class="deleteBtn rounded fs-7 py-1">Cancel selected flights</button>
                            <button type="button" class="blueBtn rounded fs-7 py-1">Restore selected flights</button>
                        </div>

                    </div>
                </div>
                <div class="row mb-2 mt-4">
                    <div class="col ms-0 searchCol">
                        <div class="d-flex align-items-center position-relative my-1">
                            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                class="input rounded py-2 w-250px ps-15" placeholder="Search">
                        </div>
                    </div>
                    <div class="col-sm-5 mt-1 m-t-1">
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


            </div>

            <div class="data-table table-responsive align-middle tableStandard mt-3">
                <table class="table align-middle">
                    <thead class="text-center">
                        <tr class="align-middle">
                            <th nowrap="nowrap" class="px-5" rowspan="2">Sel</th>
                            <th nowrap="nowrap" class="px-5" class="align-middle text-center" rowspan="2">No.
                            </th>
                            <th nowrap="nowrap" class="px-5" rowspan="3">Actions</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Flight</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">SVC Type</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Departure</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Arrival</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">A/C Type</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Aircraft</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Call Sign</th>
                            <th nowrap="nowrap" class="px-5 text-center" rowspan="2">
                                Staff Assigned
                            </th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="5">
                                Departure Time
                            </th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="5">
                                Arrival Time
                            </th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="5">
                                PAX BKD
                            </th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="5">
                                PAX ACT
                            </th>
                            <th nowrap="nowrap" class="px-5" colspan="5" rowspan="2"
                                class="align-middle text-center">
                                Messages
                            </th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Notes</th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="2">
                                Last Update
                            </th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="2">
                                Created
                            </th>

                        </tr>
                        <tr>
                            <th nowrap="nowrap" class="px-13">STD
                            </th>
                            <th nowrap="nowrap" class="px-13">PTD
                            </th>
                            <th nowrap="nowrap" class="px-13">ETD
                            </th>
                            <th nowrap="nowrap" class="px-13">ATD
                            </th>
                            <th nowrap="nowrap" class="px-13">ABN
                            </th>
                            <th nowrap="nowrap" class="px-13">STA
                            </th>
                            <th nowrap="nowrap" class="px-13">PTA
                            </th>
                            <th nowrap="nowrap" class="px-13">ETA
                            </th>
                            <th nowrap="nowrap" class="px-13">TDN
                            </th>
                            <th nowrap="nowrap" class="px-13">ATA
                            </th>
                            <th nowrap="nowrap" class="px-13">F
                            </th>
                            <th nowrap="nowrap" class="px-13">C
                            </th>
                            <th nowrap="nowrap" class="px-13">W
                            </th>
                            <th nowrap="nowrap" class="px-13">Y
                            </th>
                            <th nowrap="nowrap" class="px-13">INF
                            </th>
                            <th nowrap="nowrap" class="px-13">F
                            </th>
                            <th nowrap="nowrap" class="px-13">C
                            </th>
                            <th nowrap="nowrap" class="px-13">W
                            </th>
                            <th nowrap="nowrap" class="px-13">Y
                            </th>
                            <th nowrap="nowrap" class="px-13">INF
                            </th>
                            <th nowrap="nowrap" class="px-13">User
                            </th>
                            <th nowrap="nowrap" class="px-13">Date
                            </th>
                            <th nowrap="nowrap" class="px-13">Schedule
                            </th>
                            <th nowrap="nowrap" class="px-13">Date
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <a href="<?php echo e(url('/Edit-flight')); ?>"><button type="button" class="greenBtn rounded-start" >Edit</button></a>
                                    <button type="button" class="deleteBtn">Cancel</button>
                                    <button type="button" class="editBtn rounded-end">Remove</button>
                                </div>
                            </td>
                            <td><a href="<?php echo e(url('/Flight-Tracker')); ?>">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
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
                            <td>195</td>
                            <td>10</td>
                            <td>
                                <div class="d-flex">
                                    <span class="py-1 w-50px label bg-color-pink">PRL<span
                                            class="py-1 label rounded bg-color-grayDark">22</span></span>
                                    <span class="py-1 w-50px label bg-color-green">MVT D</span>
                                    <span class="py-1 w-50px label bg-color-blue">MVT A<span
                                            class="py-1 label rounded bg-color-grayDark">4</span></span>
                                </div>
                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <a href="<?php echo e(url('/Edit-flight')); ?>"><button type="button" class="greenBtn rounded-start" >Edit</button></a>
                                    <button type="button" class="deleteBtn">Cancel</button>
                                    <button type="button" class="editBtn rounded-end">Remove</button>
                                </div>
                            </td>
                            <td><a href="<?php echo e(url('/Flight-Tracker')); ?>">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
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
                            <td>195</td>
                            <td>10</td>
                            <td>
                                <div class="d-flex">
                                    <span class="py-1 w-50px label bg-color-pink">PRL<span
                                            class="py-1 label rounded bg-color-grayDark">11</span></span>
                                    <span class="py-1 w-50px label bg-color-green">MVT D</span>
                                    <span class="py-1 w-50px label bg-color-purple">MVT D</span>
                                    <span class="py-1 w-50px label bg-color-blue">MVT A<span
                                            class="py-1 label rounded bg-color-grayDark">14</span></span>
                                </div>
                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <a href="<?php echo e(url('/Edit-flight')); ?>"><button type="button" class="greenBtn rounded-start" >Edit</button></a>
                                    <button type="button" class="deleteBtn">Cancel</button>
                                    <button type="button" class="editBtn rounded-end">Remove</button>
                                </div>
                            </td>
                            <td><a href="<?php echo e(url('/Flight-Tracker')); ?>">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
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
                            <td>195</td>
                            <td>10</td>
                            <td>
                                <div class="d-flex">
                                    <span class="py-1 w-50px label bg-color-red">PRL<span
                                            class="py-1 label rounded bg-color-grayDark">22</span></span>
                                    <span class="py-1 w-50px label bg-color-green">MVT D</span>
                                    <span class="py-1 w-50px label bg-color-blue">MVT A<span
                                            class="py-1 label rounded bg-color-grayDark">4</span></span>
                                </div>
                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <a href="<?php echo e(url('/Edit-flight')); ?>"><button type="button" class="greenBtn rounded-start" >Edit</button></a>
                                    <button type="button" class="deleteBtn">Cancel</button>
                                    <button type="button" class="editBtn rounded-end">Remove</button>
                                </div>
                            </td>
                            <td><a href="<?php echo e(url('/Flight-Tracker')); ?>">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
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
                            <td>195</td>
                            <td>10</td>
                            <td>
                                <div class="d-flex">
                                    <span class="py-1 w-50px label bg-color-pink">PRL<span
                                            class="py-1 label rounded bg-color-grayDark">22</span></span>
                                    <span class="py-1 w-50px label bg-color-yellow">MVT D</span>

                                </div>
                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <a href="<?php echo e(url('/Edit-flight')); ?>"><button type="button" class="greenBtn rounded-start" >Edit</button></a>
                                    <button type="button" class="deleteBtn">Cancel</button>
                                    <button type="button" class="editBtn rounded-end">Remove</button>
                                </div>
                            </td>
                            <td><a href="<?php echo e(url('/Flight-Tracker')); ?>">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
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
                            <td>195</td>
                            <td>10</td>
                            <td>
                                <div class="d-flex">
                                    <span class="py-1 w-50px label bg-color-pink">PRL<span
                                            class="py-1 label rounded bg-color-grayDark">22</span></span>
                                    <span class="py-1 w-50px label bg-color-green">MVT D</span>
                                    <span class="py-1 w-50px label bg-color-blue">MVT A<span
                                            class="py-1 label rounded bg-color-grayDark">4</span></span>
                                    <span class="py-1 w-50px label bg-color-red">PRL<span
                                            class="py-1 label rounded bg-color-grayDark">22</span></span>
                                    <span class="py-1 w-50px label bg-color-purple">MVT D</span>
                                    <span class="py-1 w-50px label bg-color-yellow">MVT A<span
                                            class="py-1 label rounded bg-color-grayDark">4</span></span>
                                </div>
                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <a href="<?php echo e(url('/Edit-flight')); ?>"><button type="button" class="greenBtn rounded-start" >Edit</button></a>
                                    <button type="button" class="deleteBtn">Cancel</button>
                                    <button type="button" class="editBtn rounded-end">Remove</button>
                                </div>
                            </td>
                            <td><a href="<?php echo e(url('/Flight-Tracker')); ?>">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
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
                            <td>195</td>
                            <td>10</td>
                            <td>
                                <div class="d-flex">
                                    <span class="py-1 w-50px label bg-color-pink">PRL<span
                                            class="py-1 label rounded bg-color-grayDark">22</span></span>
                                    <span class="py-1 w-50px label bg-color-green">MVT D</span>
                                    <span class="py-1 w-50px label bg-color-blue">MVT A<span
                                            class="py-1 label rounded bg-color-grayDark">4</span></span>
                                </div>
                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <a href="<?php echo e(url('/Edit-flight')); ?>"><button type="button" class="greenBtn rounded-start" >Edit</button></a>
                                    <button type="button" class="deleteBtn">Cancel</button>
                                    <button type="button" class="editBtn rounded-end">Remove</button>
                                </div>
                            </td>
                            <td><a href="<?php echo e(url('/Flight-Tracker')); ?>">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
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
                            <td>195</td>
                            <td>10</td>
                            <td>
                                <div class="d-flex">
                                    <span class="py-1 w-50px label bg-color-pink">PRL<span
                                            class="py-1 label rounded bg-color-grayDark">22</span></span>
                                    <span class="py-1 w-50px label bg-color-green">MVT D</span>
                                    <span class="py-1 w-50px label bg-color-blue">MVT A<span
                                            class="py-1 label rounded bg-color-grayDark">4</span></span>
                                </div>
                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <a href="<?php echo e(url('/Edit-flight')); ?>"><button type="button" class="greenBtn rounded-start" >Edit</button></a>
                                    <button type="button" class="deleteBtn">Cancel</button>
                                    <button type="button" class="editBtn rounded-end">Remove</button>
                                </div>
                            </td>
                            <td><a href="<?php echo e(url('/Flight-Tracker')); ?>">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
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
                            <td>195</td>
                            <td>10</td>
                            <td>
                                <div class="d-flex">
                                    <span class="py-1 w-50px label bg-color-pink">PRL<span
                                            class="py-1 label rounded bg-color-grayDark">22</span></span>
                                    <span class="py-1 w-50px label bg-color-green">MVT D</span>
                                    <span class="py-1 w-50px label bg-color-blue">MVT A<span
                                            class="py-1 label rounded bg-color-grayDark">4</span></span>
                                </div>
                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <a href="<?php echo e(url('/Edit-flight')); ?>"><button type="button" class="greenBtn rounded-start" >Edit</button></a>
                                    <button type="button" class="deleteBtn">Cancel</button>
                                    <button type="button" class="editBtn rounded-end">Remove</button>
                                </div>
                            </td>
                            <td><a href="<?php echo e(url('/Flight-Tracker')); ?>">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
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
                            <td>195</td>
                            <td>10</td>
                            <td>
                                <div class="d-flex">
                                    <span class="py-1 w-50px label bg-color-pink">PRL<span
                                            class="py-1 label rounded bg-color-grayDark">22</span></span>
                                    <span class="py-1 w-50px label bg-color-green">MVT D</span>
                                    <span class="py-1 w-50px label bg-color-blue">MVT A<span
                                            class="py-1 label rounded bg-color-grayDark">4</span></span>
                                </div>
                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade " id="cancelFlights" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="add-search row align-items-center mt-md-1">
                <div class="delete-data fw-medium fs-5 dc-desk row align-items-baseline">
                    <div class="width100">
                        <div class="col-sm-1 w-125px ps-1 d-flex">
                            <input
                                class="form-check-input border border-1 border-black mt-6 me-2 select-all-checkbox h-15px w-15px "
                                type="checkbox" id="selectAllCheckbox" aria-label="Select All">
                            <p class="pt-5">Select All</p>
                        </div>
                        <div class="col-sm-4 ps-1 mt-5">
                            <button type="button" class="editBtn rounded fs-7 py-1">Remove selected flights</button>
                            <button type="button" class="blueBtn rounded fs-7 py-1">Restore selected flights</button>

                        </div>

                    </div>
                </div>
                <div class="row mb-2 mt-4">
                    <div class="col ms-0 searchCol">
                        <div class="d-flex align-items-center position-relative my-1">
                            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                class="input rounded py-2 w-250px ps-15" placeholder="Search">
                        </div>
                    </div>
                    <div class="col-sm-5 mt-1 m-t-1">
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


            </div>

            <div class="data-table table-responsive align-middle tableStandard mt-3">
                <table class="table align-middle">
                    <thead class="text-center">
                        <tr class="align-middle">
                            <th nowrap="nowrap" class="px-5" rowspan="2">Sel</th>
                            <th nowrap="nowrap" class="px-5" class="align-middle text-center" rowspan="2">No.
                            </th>
                            <th nowrap="nowrap" class="px-5" rowspan="3">Actions</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Flight</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">SVC Type</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Departure</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Arrival</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">A/C Type</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Aircraft</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Call Sign</th>
                            <th nowrap="nowrap" class="px-5 text-center" rowspan="2">
                                Staff Assigned
                            </th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="5">
                                Departure Time
                            </th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="5">
                                Arrival Time
                            </th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="5">
                                PAX BKD
                            </th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="5">
                                PAX ACT
                            </th>
                            <th nowrap="nowrap" class="px-5" colspan="5" rowspan="2"
                                class="align-middle text-center">
                                Messages
                            </th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Notes</th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="2">
                                Last Update
                            </th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="2">
                                Created
                            </th>

                        </tr>
                        <tr>
                            <th nowrap="nowrap" class="px-13">STD
                            </th>
                            <th nowrap="nowrap" class="px-13">PTD
                            </th>
                            <th nowrap="nowrap" class="px-13">ETD
                            </th>
                            <th nowrap="nowrap" class="px-13">ATD
                            </th>
                            <th nowrap="nowrap" class="px-13">ABN
                            </th>
                            <th nowrap="nowrap" class="px-13">STA
                            </th>
                            <th nowrap="nowrap" class="px-13">PTA
                            </th>
                            <th nowrap="nowrap" class="px-13">ETA
                            </th>
                            <th nowrap="nowrap" class="px-13">TDN
                            </th>
                            <th nowrap="nowrap" class="px-13">ATA
                            </th>
                            <th nowrap="nowrap" class="px-13">F
                            </th>
                            <th nowrap="nowrap" class="px-13">C
                            </th>
                            <th nowrap="nowrap" class="px-13">W
                            </th>
                            <th nowrap="nowrap" class="px-13">Y
                            </th>
                            <th nowrap="nowrap" class="px-13">INF
                            </th>
                            <th nowrap="nowrap" class="px-13">F
                            </th>
                            <th nowrap="nowrap" class="px-13">C
                            </th>
                            <th nowrap="nowrap" class="px-13">W
                            </th>
                            <th nowrap="nowrap" class="px-13">Y
                            </th>
                            <th nowrap="nowrap" class="px-13">INF
                            </th>
                            <th nowrap="nowrap" class="px-13">User
                            </th>
                            <th nowrap="nowrap" class="px-13">Date
                            </th>
                            <th nowrap="nowrap" class="px-13">Schedule
                            </th>
                            <th nowrap="nowrap" class="px-13">Date
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="blueBtn rounded-start">Restore</button>
                                    <button type="button" class="editBtn rounded-end">Remove</button>
                                </div>
                            </td>
                            <td><a href="#">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>195</td>
                            <td>10</td>
                            <td>

                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="blueBtn rounded-start">Restore</button>
                                    <button type="button" class="editBtn rounded-end">Remove</button>
                                </div>
                            </td>
                            <td><a href="#">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>195</td>
                            <td>10</td>
                            <td>

                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="blueBtn rounded-start">Restore</button>
                                    <button type="button" class="editBtn rounded-end">Remove</button>
                                </div>
                            </td>
                            <td><a href="#">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>195</td>
                            <td>10</td>
                            <td>

                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="blueBtn rounded-start">Restore</button>
                                    <button type="button" class="editBtn rounded-end">Remove</button>
                                </div>
                            </td>
                            <td><a href="#">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>195</td>
                            <td>10</td>
                            <td>

                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="blueBtn rounded-start">Restore</button>
                                    <button type="button" class="editBtn rounded-end">Remove</button>
                                </div>
                            </td>
                            <td><a href="#">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>195</td>
                            <td>10</td>
                            <td>

                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="blueBtn rounded-start">Restore</button>
                                    <button type="button" class="editBtn rounded-end">Remove</button>
                                </div>
                            </td>
                            <td><a href="#">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>195</td>
                            <td>10</td>
                            <td>

                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="blueBtn rounded-start">Restore</button>
                                    <button type="button" class="editBtn rounded-end">Remove</button>
                                </div>
                            </td>
                            <td><a href="#">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>195</td>
                            <td>10</td>
                            <td>

                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>




            </div>
        </div>
        <div class="tab-pane fade " id="removeFlights" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="add-search row align-items-center mt-md-1">
                <div class="delete-data fw-medium fs-5 dc-desk row align-items-baseline">
                    <div class="width100">
                        <div class="col-sm-1 w-125px ps-1 d-flex">
                            <input
                                class="form-check-input border border-1 border-black mt-6 me-2 select-all-checkbox h-15px w-15px "
                                type="checkbox" id="selectAllCheckbox" aria-label="Select All">
                            <p class="pt-5">Select All</p>
                        </div>
                        <div class="col-sm-4 ps-1 mt-5">
                            <button type="button" class="deleteBtn rounded fs-7 py-1">Cancel selected flights</button>
                            <button type="button" class="blueBtn rounded fs-7 py-1">Restore selected flights</button>
                        </div>

                    </div>
                </div>
                <div class="row mb-2 mt-4">
                    <div class="col ms-0 searchCol">
                        <div class="d-flex align-items-center position-relative my-1">
                            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                class="input rounded py-2 w-250px ps-15" placeholder="Search">
                        </div>
                    </div>
                    <div class="col-sm-5 mt-1 m-t-1">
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


            </div>

            <div class="data-table table-responsive align-middle tableStandard mt-3">
                <table class="table align-middle">
                    <thead class="text-center">
                        <tr class="align-middle">
                            <th nowrap="nowrap" class="px-5" rowspan="2">Sel</th>
                            <th nowrap="nowrap" class="px-5" class="align-middle text-center" rowspan="2">No.
                            </th>
                            <th nowrap="nowrap" class="px-5" rowspan="3">Actions</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Flight</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">SVC Type</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Departure</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Arrival</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">A/C Type</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Aircraft</th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Call Sign</th>
                            <th nowrap="nowrap" class="px-5 text-center" rowspan="2">
                                Staff Assigned
                            </th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="5">
                                Departure Time
                            </th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="5">
                                Arrival Time
                            </th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="5">
                                PAX BKD
                            </th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="5">
                                PAX ACT
                            </th>
                            <th nowrap="nowrap" class="px-5" colspan="5" rowspan="2"
                                class="align-middle text-center">
                                Messages
                            </th>
                            <th nowrap="nowrap" class="px-5" rowspan="2">Notes</th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="2">
                                Last Update
                            </th>
                            <th nowrap="nowrap" class="px-5 text-center" colspan="2">
                                Created
                            </th>

                        </tr>
                        <tr>
                            <th nowrap="nowrap" class="px-13">STD
                            </th>
                            <th nowrap="nowrap" class="px-13">PTD
                            </th>
                            <th nowrap="nowrap" class="px-13">ETD
                            </th>
                            <th nowrap="nowrap" class="px-13">ATD
                            </th>
                            <th nowrap="nowrap" class="px-13">ABN
                            </th>
                            <th nowrap="nowrap" class="px-13">STA
                            </th>
                            <th nowrap="nowrap" class="px-13">PTA
                            </th>
                            <th nowrap="nowrap" class="px-13">ETA
                            </th>
                            <th nowrap="nowrap" class="px-13">TDN
                            </th>
                            <th nowrap="nowrap" class="px-13">ATA
                            </th>
                            <th nowrap="nowrap" class="px-13">F
                            </th>
                            <th nowrap="nowrap" class="px-13">C
                            </th>
                            <th nowrap="nowrap" class="px-13">W
                            </th>
                            <th nowrap="nowrap" class="px-13">Y
                            </th>
                            <th nowrap="nowrap" class="px-13">INF
                            </th>
                            <th nowrap="nowrap" class="px-13">F
                            </th>
                            <th nowrap="nowrap" class="px-13">C
                            </th>
                            <th nowrap="nowrap" class="px-13">W
                            </th>
                            <th nowrap="nowrap" class="px-13">Y
                            </th>
                            <th nowrap="nowrap" class="px-13">INF
                            </th>
                            <th nowrap="nowrap" class="px-13">User
                            </th>
                            <th nowrap="nowrap" class="px-13">Date
                            </th>
                            <th nowrap="nowrap" class="px-13">Schedule
                            </th>
                            <th nowrap="nowrap" class="px-13">Date
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="blueBtn rounded-start">Restore</button>
                                    <button type="button" class="deleteBtn rounded-end">Cancel</button>
                                </div>
                            </td>
                            <td><a href="#">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>195</td>
                            <td>10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="blueBtn rounded-start">Restore</button>
                                    <button type="button" class="deleteBtn rounded-end">Cancel</button>
                                </div>
                            </td>
                            <td><a href="#">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>195</td>
                            <td>10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="blueBtn rounded-start">Restore</button>
                                    <button type="button" class="deleteBtn rounded-end">Cancel</button>
                                </div>
                            </td>
                            <td><a href="#">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>195</td>
                            <td>10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="blueBtn rounded-start">Restore</button>
                                    <button type="button" class="deleteBtn rounded-end">Cancel</button>
                                </div>
                            </td>
                            <td><a href="#">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>195</td>
                            <td>10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="blueBtn rounded-start">Restore</button>
                                    <button type="button" class="deleteBtn rounded-end">Cancel</button>
                                </div>
                            </td>
                            <td><a href="#">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>195</td>
                            <td>10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="blueBtn rounded-start">Restore</button>
                                    <button type="button" class="deleteBtn rounded-end">Cancel</button>
                                </div>
                            </td>
                            <td><a href="#">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>195</td>
                            <td>10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="blueBtn rounded-start">Restore</button>
                                    <button type="button" class="deleteBtn rounded-end">Cancel</button>
                                </div>
                            </td>
                            <td><a href="#">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>195</td>
                            <td>10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="blueBtn rounded-start">Restore</button>
                                    <button type="button" class="deleteBtn rounded-end">Cancel</button>
                                </div>
                            </td>
                            <td><a href="#">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>195</td>
                            <td>10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><input class="form-check-input border border-1 border-black w-15px h-15px"
                                    type="radio" name="radioNoLabel" id="radioNoLabel1" value=""
                                    aria-label="...">
                            </td>
                            <td>1</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="blueBtn rounded-start">Restore</button>
                                    <button type="button" class="deleteBtn rounded-end">Cancel</button>
                                </div>
                            </td>
                            <td><a href="#">H4401</a></td>
                            <td></td>
                            <td>KIV</td>
                            <td>FRA</td>
                            <td>A21N</td>
                            <td>YR-WIN</td>
                            <td></td>
                            <td></td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td nowrap="nowrap">2024-01-20 05:10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>195</td>
                            <td>10</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>




            </div>
        </div>
    </div>



    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <?php $__env->startPush('scripts'); ?>
    <?php $__env->stopPush(); ?>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flights-admin\index.blade.php ENDPATH**/ ?>