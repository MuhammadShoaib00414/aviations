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
    Flight Tracker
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
                <li><a href="#" class="secondStep">Flight Tracker</a></li>
            </ul>
        </div>
    </div>
    <div class="container-fluid">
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
            <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex pe-2">
                <label class="w-55px">From</label>
                <input type="date" class=" input w-115px rounded h-25px" placeholder="">
            </div>
            <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex  ">
                <label class="w-40px">To </label>
                <input type="date" placeholder="" class="input w-115px rounded h-25px" id="input4">
            </div>
            <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
                <label class="w-60px">Year</label>
                <input class="input w-115px rounded h-25px">
            </div>
            <div class="col-lg-2 col-sm-6 mt-1 d-flex justify-content-end">
                <button type="submit" class="submitButton" >
                    Submit
                </button>
            </div>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="col-lg-8 col-sm-6">
            <div class="container m-0 ps-0">
                <div class="row mt-4">
                    <div class="col-3"><img class="ops-airline-logo w-150px" src="<?php echo e(asset('storage/airline_img/BA.png')); ?>">
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <h3 class="w-275px">British Airways 120 <br>
                            <h6 class="flights-trckers-9">BA120 | BAW9WQ</h6>
                            <h6 class="flights-trckers-9">SVC TYPE;</h6>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="container-fluid m-0 ps-0">
                <div class="row">
                    <div class="col-lg-3 col-sm-6">
                        <h1 class="flights-trckers-12">SAW &nbsp;&nbsp;&nbsp;</h1>
                        <P><B>Istanbul, Turkey</B><br>
                            Sabha Gorgen International Airport <br><b>STD:</b> 20 Sep 23 09:23
                        </P>
                        <P class="mb-0">
                            <b>ATD:</b> 20 Sep 23 09:23
                        </P>
                    </div>
                    <div class="col-6">
                        <hr class="flights-trckers-14">
                        <img src="assets/media/1.png" class="air-logo-1 flights-trckers-15 mt-3">
                    </div>
                    <div class="col-lg-3 col-sm-6 text-end">
                        <h1 class="flights-trckers-12">
                            FRA</h1>
                        <P><B>Franfur Ar-mn, Germany</B><br>
                            Franfur Ar-mn International Airport <br> <b>STD:</b> 20 Sep 23 09:23
                        </P>
                        <P class="mb-0"> <b>ETA:</b> 20 Sep 23 09:23
                        </P>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6">

        </div>
    </div>
<div class="d-flex justify-content-between">
    <ul class="nav nav-tabs nav-line-tabs flights-trckers-20 " role="tablist">
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="true" href="#tabactype" data-bs-toggle="tab"
            class="active nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  ">
                Flight
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabmess" data-bs-toggle="tab" tabindex="-1">
                Flight Messages
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" tabindex="-1">
                PRL
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" tabindex="-1">
                PNL
            </a>
        </li>

        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" tabindex="-1">
                MVT
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" tabindex="-1">
                LDM
            </a>
        </li>

        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" tabindex="-1">
                LIR
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" tabindex="-1">
                CPM
            </a>
        </li>

        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" tabindex="-1">
                CAL
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" tabindex="-1">
                PSM
            </a>
        </li>

        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" tabindex="-1">
                PTM
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" tabindex="-1">
                UCM
            </a>
        </li>

        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" tabindex="-1">
                PTM
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" tabindex="-1">
                LDS
            </a>
        </li>

        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" tabindex="-1">
                NOTOC
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" tabindex="-1">
                ONLOAD
            </a>
        </li>

        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" tabindex="-1">
                OTHS
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" tabindex="-1">
                SOD
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                role="tab" aria-selected="false" href="#abc" data-bs-toggle="tab" tabindex="-1">
                SOD History
            </a>


        </li>
    </ul>
    <span class="p-2">
        <a class="submitButton submitButton-green mt-0 w-100px pt-3 ps-3" href="<?php echo e(url('Flight-History')); ?>">
            Flight History
        </a>
    </span>
</div>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="tabactype" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row my-4">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                            class="input rounded py-2 w-250px ps-15" placeholder="Search " />
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ps-0 ">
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
                                                <option selected value="Y">Online</option>
                                                <option value="N">Offline</option>>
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
            <div class="table-responsive">
                <table class="data-table table-responsive align-middle tableStandard table " >
                    <thead>
                        <tr role="row">
                            <th class="">AIRLINE</th>
                            <th class="">FLT</th>
                            <th class="">NOTES</th>
                            <th class="">DEP</th>
                            <th class="">STD</th>
                            <th class="">PTD</th>
                            <th class="">ETD</th>
                            <th class="">ATD</th>
                            <th class="">ABN</th>
                            <th class="">ARR</th>
                            <th class="">STA</th>
                            <th class="">PTA</th>
                            <th class="">ETA</th>
                            <th class="">TDN</th>
                            <th class="">ATA</th>
                            <th class="">A/C</th>
                            <th class="">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="ops-body  even" role="row">
                            <td class="fs-7" data-center="">
                                <img class="ops-airline-logo w-70px"
                                src="<?php echo e(asset('storage/airline_img/BA.png')); ?>">
                            </td>
                            <td class="fs-7">
                                <a target="_blank" href="#">BA120</a>
                            </td>
                            <td class="fs-7">
                                <span class="text-danger"></span>
                            </td>
                            <td class="fs-7">FRA</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 07:35</td>
                            <td class="fs-7">07:35</td>
                            <td class="fs-7">---</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>07:55</span>
                            </td>
                            <td class="fs-7">08:11</td>
                            <td class="fs-7">RIX</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 16:56</td>
                            <td class="fs-7">09:45</td>
                            <td class="fs-7">10:01</td>
                            <td class="fs-7">09:53</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>09:57</span>
                            </td>
                            <td class="fs-7" nowrap="nowrap">YR-ABA(A319)</td>
                            <td class="fs-7" nowrap="nowrap">
                                <span>Landed 09:57</span>
                            </td>
                        </tr>
                        <tr class="ops-body  even" role="row">
                            <td class="fs-7" data-center="">
                                <img class="ops-airline-logo w-70px"
                                                    src="<?php echo e(asset('storage/airline_img/BA.png')); ?>">
                            </td>
                            <td class="fs-7">
                                <a target="_blank" href="#">BA120</a>
                            </td>
                            <td class="fs-7">
                                <span class="text-danger"></span>
                            </td>
                            <td class="fs-7">FRA</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 07:35</td>
                            <td class="fs-7">07:35</td>
                            <td class="fs-7">---</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>07:55</span>
                            </td>
                            <td class="fs-7">08:11</td>
                            <td class="fs-7">RIX</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 09:45</td>
                            <td class="fs-7">09:45</td>
                            <td class="fs-7">10:01</td>
                            <td class="fs-7">09:53</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>09:57</span>
                            </td>
                            <td class="fs-7" nowrap="nowrap">YR-ABA(A319)</td>
                            <td class="fs-7" nowrap="nowrap">
                                <span>Landed 09:57</span>
                            </td>
                        </tr>
                        <tr class="ops-body  even" role="row">
                            <td class="fs-7" data-center="">
                                <img class="ops-airline-logo w-70px"
                                                    src="<?php echo e(asset('storage/airline_img/BA.png')); ?>">
                            </td>
                            <td class="fs-7">
                                <a target="_blank" href="#">BA120</a>
                            </td>
                            <td class="fs-7">
                                <span class="text-danger"></span>
                            </td>
                            <td class="fs-7">FRA</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 07:35</td>
                            <td class="fs-7">07:35</td>
                            <td class="fs-7">---</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>07:55</span>
                            </td>
                            <td class="fs-7">08:11</td>
                            <td class="fs-7">RIX</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 09:45</td>
                            <td class="fs-7">09:45</td>
                            <td class="fs-7">10:01</td>
                            <td class="fs-7">09:53</td>
                            <td class="fs-7" class="status">
                                <span class="red"><span class="circle-1"></span></span>
                                <span>09:57</span>
                            </td>
                            <td class="fs-7" nowrap="nowrap">YR-ABA(A319)</td>
                            <td class="fs-7" nowrap="nowrap">
                                <span>Landed 09:57</span>
                            </td>
                        </tr>
                        <tr class="ops-body  even" role="row">
                            <td class="fs-7" data-center="">
                                <img class="ops-airline-logo w-70px"
                                                    src="<?php echo e(asset('storage/airline_img/BA.png')); ?>">
                            </td>
                            <td class="fs-7">
                                <a target="_blank" href="#">BA120</a>
                            </td>
                            <td class="fs-7">
                                <span class="text-danger"></span>
                            </td>
                            <td class="fs-7">FRA</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 07:35</td>
                            <td class="fs-7">07:35</td>
                            <td class="fs-7">---</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>07:55</span>
                            </td>
                            <td class="fs-7">08:11</td>
                            <td class="fs-7">RIX</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 09:45</td>
                            <td class="fs-7">09:45</td>
                            <td class="fs-7">10:01</td>
                            <td class="fs-7">09:53</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>09:57</span>
                            </td>
                            <td class="fs-7" nowrap="nowrap">YR-ABA(A319)</td>
                            <td class="fs-7" nowrap="nowrap">
                                <span>Landed 09:57</span>
                            </td>
                        </tr>
                        <tr class="ops-body  even" role="row">
                            <td class="fs-7" data-center="">
                                <img class="ops-airline-logo w-70px"
                                                    src="<?php echo e(asset('storage/airline_img/BA.png')); ?>">
                            </td>
                            <td class="fs-7">
                                <a target="_blank" href="#">BA120</a>
                            </td>
                            <td class="fs-7">
                                <span class="text-danger"></span>
                            </td>
                            <td class="fs-7">FRA</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 07:35</td>
                            <td class="fs-7">07:35</td>
                            <td class="fs-7">---</td>
                            <td class="fs-7" class="status">
                                <span class="red"><span class="circle-1"></span></span>
                                <span>07:55</span>
                            </td>
                            <td class="fs-7">08:11</td>
                            <td class="fs-7">RIX</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 09:45</td>
                            <td class="fs-7">09:45</td>
                            <td class="fs-7">10:01</td>
                            <td class="fs-7">09:53</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>09:57</span>
                            </td>
                            <td class="fs-7" nowrap="nowrap">YR-ABA(A319)</td>
                            <td class="fs-7" nowrap="nowrap">
                                <span>Landed 09:57</span>
                            </td>
                        </tr>
                        <tr class="ops-body  even" role="row">
                            <td class="fs-7" data-center="">
                                <img class="ops-airline-logo w-70px"
                                                    src="<?php echo e(asset('storage/airline_img/BA.png')); ?>">
                            </td>
                            <td class="fs-7">
                                <a target="_blank" href="#">BA120</a>
                            </td>
                            <td class="fs-7">
                                <span class="text-danger"></span>
                            </td>
                            <td class="fs-7">FRA</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 21:35</td>
                            <td class="fs-7">07:35</td>
                            <td class="fs-7">---</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>07:55</span>
                            </td>
                            <td class="fs-7">08:11</td>
                            <td class="fs-7">RIX</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 09:45</td>
                            <td class="fs-7">09:45</td>
                            <td class="fs-7">10:01</td>
                            <td class="fs-7">09:53</td>
                            <td class="fs-7" class="status">
                                <span class="red"><span class="circle-1"></span></span>
                                <span>09:57</span>
                            </td>
                            <td class="fs-7" nowrap="nowrap">YR-ABA(A319)</td>
                            <td class="fs-7" nowrap="nowrap">
                                <span>Landed 09:57</span>
                            </td>
                        </tr>
                        <tr class="ops-body  even" role="row">
                            <td class="fs-7" data-center="">
                                <img class="ops-airline-logo w-70px"
                                                    src="<?php echo e(asset('storage/airline_img/BA.png')); ?>">
                            </td>
                            <td class="fs-7">
                                <a target="_blank" href="#">BA120</a>
                            </td>
                            <td class="fs-7">
                                <span class="text-danger"></span>
                            </td>
                            <td class="fs-7">FRA</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 23:35</td>
                            <td class="fs-7">07:35</td>
                            <td class="fs-7">08:00</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>07:55</span>
                            </td>
                            <td class="fs-7">08:11</td>
                            <td class="fs-7">RIX</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 09:45</td>
                            <td class="fs-7">09:45</td>
                            <td class="fs-7">10:01</td>
                            <td class="fs-7">09:53</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>09:57</span>
                            </td>
                            <td class="fs-7" nowrap="nowrap">YR-ABA(A319)</td>
                            <td class="fs-7" nowrap="nowrap">
                                <span>Landed 09:57</span>
                            </td>
                        </tr>
                        <tr class="ops-body  even" role="row">
                            <td class="fs-7" data-center="">
                                <img class="ops-airline-logo w-70px"
                                                    src="<?php echo e(asset('storage/airline_img/BA.png')); ?>">
                            </td>
                            <td class="fs-7">
                                <a target="_blank" href="#">BA120</a>
                            </td>
                            <td class="fs-7">
                                <span class="text-danger"></span>
                            </td>
                            <td class="fs-7">FRA</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 07:35</td>
                            <td class="fs-7">07:35</td>
                            <td class="fs-7">08:00</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>07:55</span>
                            </td>
                            <td class="fs-7">08:11</td>
                            <td class="fs-7">RIX</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 09:45</td>
                            <td class="fs-7">09:45</td>
                            <td class="fs-7">10:01</td>
                            <td class="fs-7">09:53</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>09:57</span>
                            </td>
                            <td class="fs-7" nowrap="nowrap">YR-ABA(A319)</td>
                            <td class="fs-7" nowrap="nowrap">
                                <span>Landed 09:57</span>
                            </td>
                        </tr>
                        <tr class="ops-body  even" role="row">
                            <td class="fs-7" data-center="">
                                <img class="ops-airline-logo w-70px"
                                                    src="<?php echo e(asset('storage/airline_img/BA.png')); ?>">
                            </td>
                            <td class="fs-7">
                                <a target="_blank" href="#">BA120</a>
                            </td>
                            <td class="fs-7">
                                <span class="text-danger"></span>
                            </td>
                            <td class="fs-7">FRA</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 07:35</td>
                            <td class="fs-7">07:35</td>
                            <td class="fs-7">08:00</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>07:55</span>
                            </td>
                            <td class="fs-7">08:11</td>
                            <td class="fs-7">RIX</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 09:45</td>
                            <td class="fs-7">09:45</td>
                            <td class="fs-7">10:01</td>
                            <td class="fs-7">09:53</td>
                            <td class="fs-7" class="status">
                                <span class="red"><span class="circle-1"></span></span>
                                <span>09:57</span>
                            </td>
                            <td class="fs-7" nowrap="nowrap">YR-ABA(A319)</td>
                            <td class="fs-7" nowrap="nowrap">
                                <span>Landed 09:57</span>
                            </td>
                        </tr>


                        <tr class="ops-body  even" role="row">
                            <td class="fs-7" data-center="">
                                <img class="ops-airline-logo w-70px"
                                                    src="<?php echo e(asset('storage/airline_img/BA.png')); ?>">
                            </td>
                            <td class="fs-7">
                                <a target="_blank" href="#">BA120</a>
                            </td>
                            <td class="fs-7">
                                <span class="text-danger"></span>
                            </td>
                            <td class="fs-7">FRA</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 07:35</td>
                            <td class="fs-7">07:35</td>
                            <td class="fs-7">---</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>07:55</span>
                            </td>
                            <td class="fs-7">08:11</td>
                            <td class="fs-7">RIX</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 09:45</td>
                            <td class="fs-7">09:45</td>
                            <td class="fs-7">10:01</td>
                            <td class="fs-7">09:53</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>09:57</span>
                            </td>
                            <td class="fs-7" nowrap="nowrap">YR-ABA(A319)</td>
                            <td class="fs-7" nowrap="nowrap">
                                <span>Landed 09:57</span>
                            </td>
                        </tr>
                        <tr class="ops-body  even" role="row">
                            <td class="fs-7" data-center="">
                                <img class="ops-airline-logo w-70px"
                                                    src="<?php echo e(asset('storage/airline_img/BA.png')); ?>">
                            </td>
                            <td class="fs-7">
                                <a target="_blank" href="#">BA120</a>
                            </td>
                            <td class="fs-7">
                                <span class="text-danger"></span>
                            </td>
                            <td class="fs-7">FRA</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 07:35</td>
                            <td class="fs-7">07:35</td>
                            <td class="fs-7">---</td>
                            <td class="fs-7" class="status">
                                <span class="deleteBtn rounded-circle h-10px w-10px d-inline-block"></span>
                                <span>07:55</span>
                            </td>
                            <td class="fs-7">08:11</td>
                            <td class="fs-7">RIX</td>
                            <td class="fs-7" nowrap="nowrap">2024-08-01 09:45</td>
                            <td class="fs-7">09:45</td>
                            <td class="fs-7">10:01</td>
                            <td class="fs-7">09:53</td>
                            <td class="fs-7" class="status">
                                <span class="red"><span class="circle-1"></span></span>
                                <span>09:57</span>
                            </td>
                            <td class="fs-7" nowrap="nowrap">YR-ABA(A319)</td>
                            <td class="fs-7" nowrap="nowrap">
                                <span>Landed 09:58</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade " id="tabmess" role="tabpanel" aria-labelledby="flightsTab-tab">
            ............
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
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

<script></script>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-tracker\flighttracker.blade.php ENDPATH**/ ?>