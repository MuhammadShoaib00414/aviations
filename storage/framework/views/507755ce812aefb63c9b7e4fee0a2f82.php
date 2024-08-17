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
        Pax Report
    <?php $__env->stopSection(); ?>
    <style>
        a:hover {
            color: rgb(255, 0, 0) !important;
        }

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
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" class="secondStep">Pax Report</a></li>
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
        <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="3">No</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="3">Departure Date</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="7">Departure</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="7">Arrival</th>
                </tr>
                <tr>
                    <th colspan="3">Capacity</th>
                    <th colspan="3">Pax</th>
                    <th rowspan="2">INF</th>
                    <th colspan="3">Capacity</th>
                    <th colspan="3">Pax</th>
                    <th rowspan="2">INF</th>
                </tr>
                <tr>
                    <th>C</th>
                    <th>Y</th>
                    <th>TOTAL</th>
                    <th>C</th>
                    <th>Y</th>
                    <th>TOTAL</th>
                    <th>C</th>
                    <th>Y</th>
                    <th>TOTAL</th>
                    <th>C</th>
                    <th>Y</th>
                    <th>TOTAL</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        1
                    </td>
                    <td>
                        <a href="<?php echo e(url('Pax-report-detail')); ?>" class="text-dark">
                            2024-05-13
                        </a>
                    </td>
                    <td>
                        786
                    </td>
                    <td>
                        8021
                    </td>
                    <td>
                        558
                    </td>
                    <td>
                        3665
                    </td>
                    <td>
                        3636
                    </td>
                    <td>
                        5523
                    </td>
                    <td>
                        71%
                    </td>
                    <td>
                        521
                    </td>
                    <td>
                        5458
                    </td>
                    <td>
                        4151
                    </td>
                    <td>
                        633
                    </td>
                    <td>
                        4141
                    </td>
                    <td>
                        5265
                    </td>
                    <td>
                        65%
                    </td>
                </tr>
                <tr>
                    <td>
                        2
                    </td>
                    <td>
                        <a href="<?php echo e(url('Pax-report-detail')); ?>" class="text-dark">
                            2024-05-14
                        </a>
                    </td>
                    <td>
                        959
                    </td>
                    <td>
                        2323
                    </td>
                    <td>
                        2321
                    </td>
                    <td>
                        5656
                    </td>
                    <td>
                        4545
                    </td>
                    <td>
                        9595
                    </td>
                    <td>
                        83%
                    </td>
                    <td>
                        232
                    </td>
                    <td>
                        3233
                    </td>
                    <td>
                        4151
                    </td>
                    <td>
                        232
                    </td>
                    <td>
                        4415
                    </td>
                    <td>
                        2233
                    </td>
                    <td>
                        81%
                    </td>
                </tr>
                <tr>
                    <td>
                        3
                    </td>
                    <td>
                        <a href="<?php echo e(url('Pax-report-detail')); ?>" class="text-dark">
                            2024-05-15
                        </a>
                    </td>
                    <td>
                        754
                    </td>
                    <td>
                        4156
                    </td>
                    <td>
                        6265
                    </td>
                    <td>
                        8589
                    </td>
                    <td>
                        4565
                    </td>
                    <td>
                        1203
                    </td>
                    <td>
                        96%
                    </td>
                    <td>
                        256
                    </td>
                    <td>
                        2165
                    </td>
                    <td>
                        2129
                    </td>
                    <td>
                        696
                    </td>
                    <td>
                        8591
                    </td>
                    <td>
                        8416
                    </td>
                    <td>
                        91%
                    </td>
                </tr>
                <tr>
                    <td>
                        1
                    </td>
                    <td>
                        <a href="<?php echo e(url('Pax-report-detail')); ?>" class="text-dark">
                            2024-05-13
                        </a>
                    </td>
                    <td>
                        786
                    </td>
                    <td>
                        8021
                    </td>
                    <td>
                        558
                    </td>
                    <td>
                        3665
                    </td>
                    <td>
                        3636
                    </td>
                    <td>
                        5523
                    </td>
                    <td>
                        71%
                    </td>
                    <td>
                        521
                    </td>
                    <td>
                        5458
                    </td>
                    <td>
                        4151
                    </td>
                    <td>
                        633
                    </td>
                    <td>
                        4141
                    </td>
                    <td>
                        5265
                    </td>
                    <td>
                        65%
                    </td>
                </tr>
                <tr>
                    <td>
                        2
                    </td>
                    <td>
                        <a href="<?php echo e(url('Pax-report-detail')); ?>" class="text-dark">
                            2024-05-14
                        </a>
                    </td>
                    <td>
                        959
                    </td>
                    <td>
                        2323
                    </td>
                    <td>
                        2321
                    </td>
                    <td>
                        5656
                    </td>
                    <td>
                        4545
                    </td>
                    <td>
                        9595
                    </td>
                    <td>
                        83%
                    </td>
                    <td>
                        232
                    </td>
                    <td>
                        3233
                    </td>
                    <td>
                        4151
                    </td>
                    <td>
                        232
                    </td>
                    <td>
                        4415
                    </td>
                    <td>
                        2233
                    </td>
                    <td>
                        81%
                    </td>
                </tr>
                <tr>
                    <td>
                        3
                    </td>
                    <td>
                        <a href="<?php echo e(url('Pax-report-detail')); ?>" class="text-dark">
                            2024-05-15
                        </a>
                    </td>
                    <td>
                        754
                    </td>
                    <td>
                        4156
                    </td>
                    <td>
                        6265
                    </td>
                    <td>
                        8589
                    </td>
                    <td>
                        4565
                    </td>
                    <td>
                        1203
                    </td>
                    <td>
                        96%
                    </td>
                    <td>
                        256
                    </td>
                    <td>
                        2165
                    </td>
                    <td>
                        2129
                    </td>
                    <td>
                        696
                    </td>
                    <td>
                        8591
                    </td>
                    <td>
                        8416
                    </td>
                    <td>
                        91%
                    </td>
                </tr>
                <tr>
                    <td>

                    </td>
                    <td>
                        <b>TOTAL</b>
                    </td>
                    <td>
                        8416
                    </td>
                    <td>
                        15156
                    </td>
                    <td>
                        16563
                    </td>
                    <td>
                        55626
                    </td>
                    <td>
                        65631
                    </td>
                    <td>
                        74125
                    </td>
                    <td>
                        86%
                    </td>
                    <td>
                        8416
                    </td>
                    <td>
                        15156
                    </td>
                    <td>
                        16563
                    </td>
                    <td>
                        55626
                    </td>
                    <td>
                        65631
                    </td>
                    <td>
                        74125
                    </td>
                    <td>
                        86%
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="row">
        <div class="col-6">
            <div class="card p-4">
                <h2>Seat Factory Percentage</h2>
                <div>
                    <canvas id="myChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card p-4">
                <h2>PAX</h2>
                <div>
                    <canvas id="PaxChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.2.2/Chart.min.js'></script>
    <script>
        var ctx = document.getElementById("myChart").getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ["2024-05-14", "2024-05-15", "2024-05-16", "2024-05-17", "2024-05-18", "2024-05-19",
                    "2024-05-20"
                ],
                datasets: [{
                    label: 'SF(Departures),%',
                    data: [12, 77, 3, 66, 28, 55, 7],
                    backgroundColor: "rgba(153,255,51,1)"
                }, {
                    label: 'SF(Arrivals),%',
                    data: [30, 89, 5, 92, 20, 3, 10],
                    backgroundColor: "rgba(255,153,0,1)"
                }]
            }
        });
        var chart = document.getElementById("PaxChart").getContext('2d');
        var myChart = new Chart(chart, {
            type: 'bar',
            data: {
                labels: ["2024-05-14", "2024-05-15", "2024-05-16", "2024-05-17", "2024-05-18", "2024-05-19",
                    "2024-05-20"
                ],
                datasets: [{
                    label: 'PAX (Departures)',
                    data: [9000, 5000, 8050, 7000, 9500, 1500, 4500],
                    backgroundColor: "rgba(153,255,51,1)"
                }, {
                    label: 'PAX (Arrivals)',
                    data: [5600, 7500, 4566, 6000, 8000, 2500, 3000],
                    backgroundColor: "rgba(255,153,0,1)"
                }]
            }
        });
    </script>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\occ\pax-report.blade.php ENDPATH**/ ?>