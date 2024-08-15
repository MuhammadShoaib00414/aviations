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
        OTP-Network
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
                <li><a href="#" aria-current="page">OTP</a></li>
                <li><a href="#">Network</a></li>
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
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex ">
            <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
            <label class="w-45px mt-4 fs-5">Period</label>
            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">None</option>
                <option value="flight1">1</option>
                <option value="flight2">2</option>
                <option value="flight3">3</option>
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
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <label class="w-35px">Year</label>

            <select class="input w-115px rounded h-25px">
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
    <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                data-bs-toggle="tab" href="#dashboard" aria-selected="true" role="tab" tabindex="-1">
                Dashboard</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" id="service_sla" href="#delayedflights" aria-selected="false" role="tab"
                tabindex="-1">
                Delayed Flights</button>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane show active" id="dashboard" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row">
                <div class="col-6 mt-4">
                    <div class="darkbluebg px-2 py-1 text-light">Punctuality</div>
                    <div class="data-table table-responsive  ">
                        <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                            <thead>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5" colspan="2">Time</th>
                                    <th class="text-center align-middle text-nowrap px-5">No.</th>
                                    <th class="text-center align-middle text-nowrap px-5">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="colorBox w-60px h-20px bg-success"></div>
                                    </td>
                                    <td class="text-start">On-Time</td>
                                    <td>12</td>
                                    <td>52%</td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="colorBox w-60px h-20px bg-success bg-opacity-50"></div>
                                    </td>
                                    <td class="text-start">Within 15 mins</td>
                                    <td>4</td>
                                    <td>70%</td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="colorBox w-60px h-20px bg-danger bg-opacity-25"></div>
                                    </td>
                                    <td class="text-start">Within 30 mins</td>
                                    <td>4</td>
                                    <td>70%</td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="colorBox w-60px h-20px bg-danger bg-opacity-50"></div>
                                    </td>
                                    <td class="text-start">Within 60 mins</td>
                                    <td>12</td>
                                    <td>52%</td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="colorBox w-60px h-20px bg-danger"></div>
                                    </td>
                                    <td class="text-start">Above 60 mins</td>
                                    <td>12</td>
                                    <td>52%</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-start" colspan="2">
                                        Total
                                    </td>
                                    <td>365</td>
                                    <td>100%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-6 mt-4">
                    <div class="darkbluebg px-2 py-1 text-light">Reasons Of Delay</div>
                    <div class="row mt-2">
                        <div class="col mt-1 ">
                            <div class="d-flex justify-content-end exportBtns">
                                <button type="button" class="btn btn-primary btn-sm  me-3"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end"
                                    fdprocessedid="5ztvpj">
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
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end"
                                        fdprocessedid="sfj2f8">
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
                    <div class="data-table table-responsive  ">
                        <table class="table  dataTable no-footer mt-4 align-middle tableStandard"
                            style="height: 146px">
                            <thead>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5">Code</th>
                                    <th class="text-center align-middle text-nowrap px-5">Reason</th>
                                    <th class="text-center align-middle text-nowrap px-5">No.</th>
                                    <th class="text-center align-middle text-nowrap px-5">Duration</th>
                                    <th class="text-center align-middle text-nowrap px-5">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-start ps-3 text-nowrap">BA RA</td>
                                    <td class="text-start text-nowrap">AIRCRAFT ROTATION</td>
                                    <td>62</td>
                                    <td>05:55</td>
                                    <td>34.3%</td>
                                </tr>
                                <tr>
                                    <td class="text-start ps-3 text-nowrap">BA AF</td>
                                    <td class="text-start text-nowrap">AIRPORT FCLTY / 3rd PTY SPT / LCL POWER</td>
                                    <td>18</td>
                                    <td>02:33</td>
                                    <td>9.9%</td>
                                </tr>
                                <tr>
                                    <td class="text-start ps-3 text-nowrap">BA TD</td>
                                    <td class="text-start text-nowrap">AIRCRAFT DEFECTS</td>
                                    <td>11</td>
                                    <td>02:50</td>
                                    <td>6.1%</td>
                                </tr>
                                <tr>
                                    <td class="text-start ps-3 text-nowrap">BA GA</td>
                                    <td class="text-start text-nowrap">TURNAROUND COORDINATION</td>
                                    <td>10</td>
                                    <td>02:02</td>
                                    <td>5.5%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-6 mt-4">
                    <div class="darkbluebg px-2 py-1 text-light">Punctuality</div>
                    <div id="kt_charts_widget_27_5" class="min-h-auto mb-3 h-250px"></div>
                </div>
                <div class="col-6 mt-4">
                    <div class="darkbluebg px-2 py-1 text-light">Reasons Of Delay</div>
                    <div class="card-body pt-2 pb-4">
                        <div class="d-flex justify-content-center w-100">
                            <div class="d-flex fs-6 fw-semibold align-items-center">
                                <div class="bullet w-8px h-6px rounded-2 bg-danger me-3"></div>
                                <div class="text-gray-500 flex-grow-1 me-4">BA RA</div>
                            </div>
                            <div class="d-flex fs-6 fw-semibold align-items-center my-3">
                                <div class="bullet w-8px h-6px rounded-2 bg-success me-3"></div>
                                <div class="text-gray-500 flex-grow-1 me-4">BA GA</div>
                            </div>
                            <div class="d-flex fs-6 fw-semibold align-items-center">
                                <div class="bullet w-8px h-6px rounded-2 me-3" style="background-color: #E4E6EF">
                                </div>
                                <div class="text-gray-500 flex-grow-1 me-4">Others</div>
                            </div>
                        </div>
                        <div class="d-flex flex-center me-5 pt-2">
                            <div id="kt_card_widget_4_chart" style="min-width: 200px; min-height: 200px"
                                data-kt-size="200" data-kt-line="50">
                                <span></span><canvas height="20" width="10"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade " id="delayedflights" role="tabpanel" aria-labelledby="flightsTab-tab">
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
                <table class="table  dataTable mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th class="px-4">No</th>
                            <th class="px-4">Airline</th>
                            <th class="px-4">Date</th>
                            <th class="px-4 text-nowrap">Flight Number</th>
                            <th class="px-4">Note</th>
                            <th class="px-4">From</th>
                            <th class="px-4">To</th>
                            <th class="px-4">AC</th>
                            <th class="px-4 text-nowrap">AC Type</th>
                            <th class="px-4">STD</th>
                            <th class="px-4">PTD</th>
                            <th class="px-4">ETD</th>
                            <th class="px-4">ATD</th>
                            <th class="px-4">ABN</th>
                            <th class="px-4">DL</th>
                            <th class="px-4">TIME</th>
                            <th class="px-4">DL</th>
                            <th class="px-4">TIME</th>
                            <th class="px-4">DL</th>
                            <th class="px-4">TIME</th>
                            <th class="px-4">STA</th>
                            <th class="px-4">PTA</th>
                            <th class="px-4">ETA</th>
                            <th class="px-4">ATA</th>
                            <th class="px-4">TDN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>4</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>5</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>6</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>7</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>8</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>9</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>10</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>11</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>12</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\occ\punctuality\punctuality-network.blade.php ENDPATH**/ ?>