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
        OPS Report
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
                <li><a href="#" class="secondStep">OPS Report</a></li>
            </ul>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex">
            <label class="w-60px">Airline</label>
            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">Select Airline</option>
                <option value="airline1">Airline 1</option>
                <option value="airline2">Airline 2</option>
                <option value="airline3">Airline 3</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <label class="w-60px">Airport</label>
            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">Select Airport</option>
                <option value="airline1">Airport 1</option>
                <option value="airline2">Airport 2</option>
                <option value="airline3">Airport 3</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <label class="w-60px">Type</label>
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
        <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex pe-2">
            <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
            <label class="w-45px mt-4 fs-5">From</label>
            <input type="date" class=" input w-115px rounded h-25px" placeholder="">
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex  ">
            <label class="w-60px">To </label>
            <input type="date" placeholder="" class="input w-115px rounded h-25px" id="input4">
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <label class="w-60px">Year</label>

            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">None</option>
                <option value="flight1">2023</option>
                <option value="flight2">2022</option>
                <option value="flight3">2021</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <label class="w-60px">Month</label>

            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">None</option>
                <option value="flight1">Jan</option>
                <option value="flight2">Feb</option>
                <option value="flight3">Mar</option>
            </select>
        </div>

        <div class="col-lg-3 col-sm-6 mt-4 px-2  d-flex ">
            <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
            <label class="w-100px  mt-4 fs-5">Period</label>
            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">None</option>
                <option value="flight1">1</option>
                <option value="flight2">2</option>
                <option value="flight3">3</option>
            </select>
        </div>
        <div class="col-lg-1 col-sm-6 mt-1 d-flex justify-content-end">
            <button type="submit" class="submitButton">
                Submit
            </button>
        </div>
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
        <table class="table  dataTable mt-4 tableStandard">
            <thead>
                <tr>
                    <th rowspan="2" class="px-4 align-middle">Date </th>
                    <th rowspan="2" class="px-4 align-middle text-nowrap">Flight Number </th>
                    <th rowspan="2" class="px-4 align-middle">From </th>
                    <th rowspan="2" class="px-4 align-middle">TO</th>
                    <th rowspan="2" class="px-4 align-middle">Notes </th>
                    <th rowspan="2" class="px-4 align-middle">CAPT </th>
                    <th rowspan="2" class="px-4 align-middle">A/C </th>
                    <th rowspan="2" class="px-4 align-middle">STD </th>
                    <th rowspan="2" class="px-4 align-middle">PTD </th>
                    <th rowspan="2" class="px-4 align-middle">ATD </th>
                    <th rowspan="2" class="px-4 align-middle">ABN </th>
                    <th rowspan="2" class="px-4 align-middle">PKD</th>
                    <th colspan="2" class="px-4 align-middle">Delay Code</th>
                    <th colspan="3" class="px-4 align-middle">PAX</th>
                    <th rowspan="2" class="px-4 align-middle">Baggage</th>
                    <th rowspan="2" class="px-4 align-middle">MAIL</th>
                    <th rowspan="2" class="px-4 align-middle">CARGO</th>
                    <th rowspan="2" class="px-4 align-middle">STA</th>
                    <th rowspan="2" class="px-4 align-middle">PTA </th>
                    <th rowspan="2" class="px-4 align-middle">ATA </th>
                    <th rowspan="2" class="px-4 align-middle">TDN </th>
                    <th rowspan="2" class="px-4 align-middle">DEP </th>
                    <th rowspan="2" class="px-4 align-middle">REM.FUEL</th>
                <tr>
                    <th class="px-4 align-middle">Code</th>
                    <th class="px-4 align-middle">Time</th>
                    <th class="px-4 align-middle">BKD
                    </th>
                    <th class="px-4 align-middle">ACT
                    </th>
                    <th class="px-4 align-middle">INF
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16 </td>
                    <td>
                        BA-947 </td>
                    <td>
                        MUC </td>
                    <td>
                        LHR </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        G-DBCE </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:48 </td>
                    <td>
                        06:09 </td>
                    <td>
                    </td>
                    <td>
                        UNKNOWN </td>
                    <td class="text-nowrap">
                        00:02 00:26 </td>
                    <td>
                        13/101 </td>
                    <td>
                        12/100 </td>
                    <td>
                        1030 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:41 </td>
                    <td>
                        07:32 </td>
                </tr>
                <tr>
                    <td>
                        2024-05-16
                    </td>
                    <td>
                        VY-1869 </td>
                    <td>
                        STR </td>
                    <td>
                        BCN </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="text-nowrap">
                        EC-MHB </td>
                    <td>
                        08:20 </td>
                    <td>
                        08:20 </td>
                    <td>
                        09:05 </td>
                    <td>
                        09:13 </td>
                    <td>
                        41 </td>
                    <td>
                        84 </td>
                    <td>
                        00:45 </td>
                    <td>
                        193 </td>
                    <td>
                        189 </td>
                    <td>
                        1 </td>
                    <td>
                        855 </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        10:30 </td>
                    <td>
                        10:30 </td>
                    <td>
                        11:05 </td>
                    <td>
                        11:00 </td>
                    <td>
                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16 </td>
                    <td>
                        BA-947 </td>
                    <td>
                        MUC </td>
                    <td>
                        LHR </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        G-DBCE </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:48 </td>
                    <td>
                        06:09 </td>
                    <td>
                    </td>
                    <td>
                        UNKNOWN </td>
                    <td class="text-nowrap">
                        00:02 00:26 </td>
                    <td>
                        13/101 </td>
                    <td>
                        12/100 </td>
                    <td>
                        1030 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:41 </td>
                    <td>
                        07:32 </td>
                </tr>
                <tr>
                    <td>
                        2024-05-16
                    </td>
                    <td>
                        VY-1869 </td>
                    <td>
                        STR </td>
                    <td>
                        BCN </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="text-nowrap">
                        EC-MHB </td>
                    <td>
                        08:20 </td>
                    <td>
                        08:20 </td>
                    <td>
                        09:05 </td>
                    <td>
                        09:13 </td>
                    <td>
                        41 </td>
                    <td>
                        84 </td>
                    <td>
                        00:45 </td>
                    <td>
                        193 </td>
                    <td>
                        189 </td>
                    <td>
                        1 </td>
                    <td>
                        855 </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        10:30 </td>
                    <td>
                        10:30 </td>
                    <td>
                        11:05 </td>
                    <td>
                        11:00 </td>
                    <td>
                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16 </td>
                    <td>
                        BA-947 </td>
                    <td>
                        MUC </td>
                    <td>
                        LHR </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        G-DBCE </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:48 </td>
                    <td>
                        06:09 </td>
                    <td>
                    </td>
                    <td>
                        UNKNOWN </td>
                    <td class="text-nowrap">
                        00:02 00:26 </td>
                    <td>
                        13/101 </td>
                    <td>
                        12/100 </td>
                    <td>
                        1030 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:41 </td>
                    <td>
                        07:32 </td>
                </tr>
                <tr>
                    <td>
                        2024-05-16
                    </td>
                    <td>
                        VY-1869 </td>
                    <td>
                        STR </td>
                    <td>
                        BCN </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="text-nowrap">
                        EC-MHB </td>
                    <td>
                        08:20 </td>
                    <td>
                        08:20 </td>
                    <td>
                        09:05 </td>
                    <td>
                        09:13 </td>
                    <td>
                        41 </td>
                    <td>
                        84 </td>
                    <td>
                        00:45 </td>
                    <td>
                        193 </td>
                    <td>
                        189 </td>
                    <td>
                        1 </td>
                    <td>
                        855 </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        10:30 </td>
                    <td>
                        10:30 </td>
                    <td>
                        11:05 </td>
                    <td>
                        11:00 </td>
                    <td>
                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16 </td>
                    <td>
                        BA-947 </td>
                    <td>
                        MUC </td>
                    <td>
                        LHR </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        G-DBCE </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:48 </td>
                    <td>
                        06:09 </td>
                    <td>
                    </td>
                    <td>
                        UNKNOWN </td>
                    <td class="text-nowrap">
                        00:02 00:26 </td>
                    <td>
                        13/101 </td>
                    <td>
                        12/100 </td>
                    <td>
                        1030 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:41 </td>
                    <td>
                        07:32 </td>
                </tr>
                <tr>
                    <td>
                        2024-05-16
                    </td>
                    <td>
                        VY-1869 </td>
                    <td>
                        STR </td>
                    <td>
                        BCN </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="text-nowrap">
                        EC-MHB </td>
                    <td>
                        08:20 </td>
                    <td>
                        08:20 </td>
                    <td>
                        09:05 </td>
                    <td>
                        09:13 </td>
                    <td>
                        41 </td>
                    <td>
                        84 </td>
                    <td>
                        00:45 </td>
                    <td>
                        193 </td>
                    <td>
                        189 </td>
                    <td>
                        1 </td>
                    <td>
                        855 </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        10:30 </td>
                    <td>
                        10:30 </td>
                    <td>
                        11:05 </td>
                    <td>
                        11:00 </td>
                    <td>
                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16 </td>
                    <td>
                        BA-947 </td>
                    <td>
                        MUC </td>
                    <td>
                        LHR </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        G-DBCE </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:48 </td>
                    <td>
                        06:09 </td>
                    <td>
                    </td>
                    <td>
                        UNKNOWN </td>
                    <td class="text-nowrap">
                        00:02 00:26 </td>
                    <td>
                        13/101 </td>
                    <td>
                        12/100 </td>
                    <td>
                        1030 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:41 </td>
                    <td>
                        07:32 </td>
                </tr>
                <tr>
                    <td>
                        2024-05-16
                    </td>
                    <td>
                        VY-1869 </td>
                    <td>
                        STR </td>
                    <td>
                        BCN </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="text-nowrap">
                        EC-MHB </td>
                    <td>
                        08:20 </td>
                    <td>
                        08:20 </td>
                    <td>
                        09:05 </td>
                    <td>
                        09:13 </td>
                    <td>
                        41 </td>
                    <td>
                        84 </td>
                    <td>
                        00:45 </td>
                    <td>
                        193 </td>
                    <td>
                        189 </td>
                    <td>
                        1 </td>
                    <td>
                        855 </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        10:30 </td>
                    <td>
                        10:30 </td>
                    <td>
                        11:05 </td>
                    <td>
                        11:00 </td>
                    <td>
                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16 </td>
                    <td>
                        BA-947 </td>
                    <td>
                        MUC </td>
                    <td>
                        LHR </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        G-DBCE </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:48 </td>
                    <td>
                        06:09 </td>
                    <td>
                    </td>
                    <td>
                        UNKNOWN </td>
                    <td class="text-nowrap">
                        00:02 00:26 </td>
                    <td>
                        13/101 </td>
                    <td>
                        12/100 </td>
                    <td>
                        1030 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:41 </td>
                    <td>
                        07:32 </td>
                </tr>
                <tr>
                    <td>
                        2024-05-16
                    </td>
                    <td>
                        VY-1869 </td>
                    <td>
                        STR </td>
                    <td>
                        BCN </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="text-nowrap">
                        EC-MHB </td>
                    <td>
                        08:20 </td>
                    <td>
                        08:20 </td>
                    <td>
                        09:05 </td>
                    <td>
                        09:13 </td>
                    <td>
                        41 </td>
                    <td>
                        84 </td>
                    <td>
                        00:45 </td>
                    <td>
                        193 </td>
                    <td>
                        189 </td>
                    <td>
                        1 </td>
                    <td>
                        855 </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        10:30 </td>
                    <td>
                        10:30 </td>
                    <td>
                        11:05 </td>
                    <td>
                        11:00 </td>
                    <td>
                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16 </td>
                    <td>
                        BA-947 </td>
                    <td>
                        MUC </td>
                    <td>
                        LHR </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        G-DBCE </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:48 </td>
                    <td>
                        06:09 </td>
                    <td>
                    </td>
                    <td>
                        UNKNOWN </td>
                    <td class="text-nowrap">
                        00:02 00:26 </td>
                    <td>
                        13/101 </td>
                    <td>
                        12/100 </td>
                    <td>
                        1030 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:41 </td>
                    <td>
                        07:32 </td>
                </tr>
                <tr>
                    <td>
                        2024-05-16
                    </td>
                    <td>
                        VY-1869 </td>
                    <td>
                        STR </td>
                    <td>
                        BCN </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="text-nowrap">
                        EC-MHB </td>
                    <td>
                        08:20 </td>
                    <td>
                        08:20 </td>
                    <td>
                        09:05 </td>
                    <td>
                        09:13 </td>
                    <td>
                        41 </td>
                    <td>
                        84 </td>
                    <td>
                        00:45 </td>
                    <td>
                        193 </td>
                    <td>
                        189 </td>
                    <td>
                        1 </td>
                    <td>
                        855 </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        10:30 </td>
                    <td>
                        10:30 </td>
                    <td>
                        11:05 </td>
                    <td>
                        11:00 </td>
                    <td>
                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16 </td>
                    <td>
                        BA-947 </td>
                    <td>
                        MUC </td>
                    <td>
                        LHR </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        G-DBCE </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:48 </td>
                    <td>
                        06:09 </td>
                    <td>
                    </td>
                    <td>
                        UNKNOWN </td>
                    <td class="text-nowrap">
                        00:02 00:26 </td>
                    <td>
                        13/101 </td>
                    <td>
                        12/100 </td>
                    <td>
                        1030 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:41 </td>
                    <td>
                        07:32 </td>
                </tr>
                <tr>
                    <td>
                        2024-05-16
                    </td>
                    <td>
                        VY-1869 </td>
                    <td>
                        STR </td>
                    <td>
                        BCN </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="text-nowrap">
                        EC-MHB </td>
                    <td>
                        08:20 </td>
                    <td>
                        08:20 </td>
                    <td>
                        09:05 </td>
                    <td>
                        09:13 </td>
                    <td>
                        41 </td>
                    <td>
                        84 </td>
                    <td>
                        00:45 </td>
                    <td>
                        193 </td>
                    <td>
                        189 </td>
                    <td>
                        1 </td>
                    <td>
                        855 </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        10:30 </td>
                    <td>
                        10:30 </td>
                    <td>
                        11:05 </td>
                    <td>
                        11:00 </td>
                    <td>
                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16 </td>
                    <td>
                        BA-947 </td>
                    <td>
                        MUC </td>
                    <td>
                        LHR </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        G-DBCE </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:48 </td>
                    <td>
                        06:09 </td>
                    <td>
                    </td>
                    <td>
                        UNKNOWN </td>
                    <td class="text-nowrap">
                        00:02 00:26 </td>
                    <td>
                        13/101 </td>
                    <td>
                        12/100 </td>
                    <td>
                        1030 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:41 </td>
                    <td>
                        07:32 </td>
                </tr>
                <tr>
                    <td>
                        2024-05-16
                    </td>
                    <td>
                        VY-1869 </td>
                    <td>
                        STR </td>
                    <td>
                        BCN </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="text-nowrap">
                        EC-MHB </td>
                    <td>
                        08:20 </td>
                    <td>
                        08:20 </td>
                    <td>
                        09:05 </td>
                    <td>
                        09:13 </td>
                    <td>
                        41 </td>
                    <td>
                        84 </td>
                    <td>
                        00:45 </td>
                    <td>
                        193 </td>
                    <td>
                        189 </td>
                    <td>
                        1 </td>
                    <td>
                        855 </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        10:30 </td>
                    <td>
                        10:30 </td>
                    <td>
                        11:05 </td>
                    <td>
                        11:00 </td>
                    <td>
                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16 </td>
                    <td>
                        BA-947 </td>
                    <td>
                        MUC </td>
                    <td>
                        LHR </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        G-DBCE </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:20 </td>
                    <td>
                        05:48 </td>
                    <td>
                        06:09 </td>
                    <td>
                    </td>
                    <td>
                        UNKNOWN </td>
                    <td class="text-nowrap">
                        00:02 00:26 </td>
                    <td>
                        13/101 </td>
                    <td>
                        12/100 </td>
                    <td>
                        1030 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:30 </td>
                    <td>
                        07:41 </td>
                    <td>
                        07:32 </td>
                </tr>
                <tr>
                    <td>
                        2024-05-16
                    </td>
                    <td>
                        VY-1869 </td>
                    <td>
                        STR </td>
                    <td>
                        BCN </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="text-nowrap">
                        EC-MHB </td>
                    <td>
                        08:20 </td>
                    <td>
                        08:20 </td>
                    <td>
                        09:05 </td>
                    <td>
                        09:13 </td>
                    <td>
                        41 </td>
                    <td>
                        84 </td>
                    <td>
                        00:45 </td>
                    <td>
                        193 </td>
                    <td>
                        189 </td>
                    <td>
                        1 </td>
                    <td>
                        855 </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                        10:30 </td>
                    <td>
                        10:30 </td>
                    <td>
                        11:05 </td>
                    <td>
                        11:00 </td>
                    <td>
                    </td>
                    <td>
                        0
                    </td>
                </tr>
            </tbody>
        </table>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\occ\ops-report.blade.php ENDPATH**/ ?>