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
        Finance
    <?php $__env->stopSection(); ?>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Finance</a></li>
                <li><a href="#" class="secondStep">Billing Report</a></li>
            </ul>
        </div>
    </div>

            <div class="row mt-4">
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
                    <label class="w-75px">Airport</label>
                    <select class="input rounded h-25px" >
                        <option value="" disabled="" selected="">Select Airport</option>
                        <option value="airline1">Airport 1</option>
                        <option value="airline2">Airport 2</option>
                        <option value="airline3">Airport 3</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-2 col-sm-6 mt-4 d-flex pe-2">
                    <input class="form-check-input w-20px h-15px mt-1" type="radio"  >
                    <label  class="w-55px mt-4 fs-5">From</label>
                    <input type="date" class=" input rounded h-25px" placeholder="">
                </div>
                <div class="col-lg-2 col-sm-6 mt-4 d-flex  ">
                    <label  class="w-75px">To </label>
                    <input type="date" placeholder=""  class="input rounded h-25px"  id="input4">
                </div>
                <div class="col-lg-2 col-sm-6 mt-4  d-flex ">
                    <input class="form-check-input w-20px h-15px mt-1" type="radio"  >
                    <label  class="w-75px mt-4 fs-5">Period</label>
                    <select class="input rounded h-25px" >
                        <option value="" disabled="" selected="">None</option>
                        <option value="flight1">1</option>
                        <option value="flight2">2</option>
                        <option value="flight3">3</option>
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6 mt-4  d-flex">
                    <label  class="w-75px">Month</label>

                    <select class="input rounded h-25px" >
                        <option value="" disabled="" selected="">None</option>
                        <option value="flight1">Jan</option>
                        <option value="flight2">Feb</option>
                        <option value="flight3">Mar</option>
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6 mt-4  d-flex">
                    <label  class="w-75px">Year</label>

                    <select class="input rounded h-25px" >
                        <option value="" disabled="" selected="">None</option>
                        <option value="flight1">2023</option>
                        <option value="flight2">2022</option>
                        <option value="flight3">2021</option>
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6 mt-1 d-flex justify-content-end">
                    <button type="submit" class="submitButton">
                        Submit
                    </button>
                </div>
            </div>

    <div class="add-search row align-items-center mt-md-1">
        <div class="add-button px-1 col-11 ms-2 col-lg-2 text-center text-md-start">
        </div>
        <div class="tab-content mb-2">
            <div class="tab-pane fade show active" id="tabflight" role="tabpanel" aria-labelledby="flightsTab-tab">
                <div class="tab-pane fade show active mb-0 mb-2" id="handlingairport" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    <div class="row">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                    class="py-2 input rounded w-250px ps-15"
                                    placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1">
                            <div class="d-flex justify-content-end exportBtns">
                                <button type="button" class="btn btn-primary btn-sm  me-3"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                    <button type="button" class="btn btn-primary btn-sm"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                        data-kt-menu="true" id="kt-toolbar-filter">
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
                <div class="data-table table-responsive  ">
                    <table class="table  dataTable no-footer mt-4 align-middle tableStandard"  id="tableFltDepartures" aria-describedby="tableFltDepartures_info">
                        <thead>
                            <tr>
                                <th class="text-nowrap px-5 align-middle" rowspan="2">Date</th>
                                <th class="text-nowrap px-5 align-middle" rowspan="2">Station</th>
                                <th class="text-nowrap px-5 align-middle" rowspan="2">Flight</th>
                                <th class="text-nowrap px-5 align-middle" rowspan="2">A/C Reg</th>
                                <th class="text-nowrap px-5 align-middle" rowspan="2">A/C Type</th>
                                <th class="text-nowrap px-5 align-middle" rowspan="2">I/B FLT No</th>
                                <th class="text-nowrap px-5 align-middle" rowspan="2">Origin</th>
                                <th class="text-nowrap px-5 align-middle" rowspan="2">STA</th>
                                <th class="text-nowrap px-5 align-middle" rowspan="2">ATA</th>
                                <th class="text-nowrap px-5 align-middle" rowspan="2">Late ARR MINs</th>
                                <th class="text-nowrap px-5 align-middle" rowspan="2">Destination</th>
                                <th class="text-nowrap px-5 align-middle" rowspan="2">STD</th>
                                <th class="text-nowrap px-5 align-middle" rowspan="2">ATD</th>
                                <th class="text-nowrap px-5 align-middle" colspan="4">Delay / Reason</th>
                                <th class="text-nowrap px-5 align-middle" colspan="6">PAX</th>
                                <th class="text-nowrap px-5 align-middle" colspan="2">UMNR</th>
                                <th class="text-nowrap px-5 align-middle" rowspan="2">No Of CKIN Counters</th>
                                <th class="text-nowrap px-5 align-middle" colspan="4">Cancelled</th>
                            <tr>
                                <th class="text-nowrap px-5 align-middle">DL Code</th>
                                <th class="text-nowrap px-5 align-middle">Minutes</th>
                                <th class="text-nowrap px-5 align-middle">Total Delay MINs</th>
                                <th class="text-nowrap px-5 align-middle">Ind.Min</th>
                                <th class="text-nowrap px-5 align-middle">IN</th>
                                <th class="text-nowrap px-5 align-middle">INF</th>
                                <th class="text-nowrap px-5 align-middle">TRA</th>
                                <th class="text-nowrap px-5 align-middle">INF</th>
                                <th class="text-nowrap px-5 align-middle">OUT</th>
                                <th class="text-nowrap px-5 align-middle">INF</th>
                                <th class="text-nowrap px-5 align-middle">IN</th>
                                <th class="text-nowrap px-5 align-middle">OUT</th>
                                <th class="text-nowrap px-5 align-middle">By</th>
                                <th class="text-nowrap px-5 align-middle">Date Time</th>
                                <th class="text-nowrap px-5 align-middle">Received at</th>
                                <th class="text-nowrap px-5 align-middle">Reason</th>
                            </tr>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="text-nowrap ps-3">2023-09-01</td>
                                <td>FAR</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>YR-ABA</td>
                                <td>A319</td>
                                <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td></td>
                                <td>RIX</td>
                                <td>06:55</td>
                                <td>06:55</td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                                <td>16</td>
                                <td>0.5</td>
                                <td>124</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>89</td>
                                <td></td>
                                <td>1</td>
                                <td></td>
                                <td>2</td>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\Finance\billingreport.blade.php ENDPATH**/ ?>