<style>
    .ldm-body {
        background-color: #FFF9CF;
        min-height: 100px;
        font-size: 0.8rem;
    }

    .pnl-body {
        background-color: #FFF9CF;
        min-height: 100px;
        font-size: 0.8rem;
    }
</style>
<div class="flight_watch_container">
    <div id="form_and_time_container">
        <div id="time_container" class="text-center">
            <span class="timeNow">Today: <?php echo e(date('D, d M y')); ?></span>
            <h4 class="timeNow redTime">
                Time Now: <span class="timeNow" id="timeNow" style="color: #ff0400"></span>
            </h4>
        </div>
        <div class="col-12 rounded mt-5 p-5 border">
            <div class="d-flex flex-row weeklyDates">
                <div class="d-flex gap-4 justify-content-center flex-grow-1">
                    <?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="p-2 text-center <?php echo e(now()->format('d M y') === \Carbon\Carbon::parse($date)->format('d M y') ? 'current-date' : ''); ?>"
                            style="background-color: #C1DCFF;border-radius:5px; border:1px solid #ececec;">
                            <a href="#" class="custom_date_selector" id="<?php echo e($date); ?>">
                                <p class="m-0 p-0 fw-bold"><?php echo e($date); ?></p>
                            </a>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
    <div id="fleetwatch_message_block" style="clear: both"></div>
    <div id="mytimeline" class="position-relative" style="min-height: 50px; width: 100%; margin-bottom: 20px;"></div>
    <div class="col-sm-12">
        <span class="color_item"><span class="flight_color available"></span> - Scheduled</span>
        <span class="color_item"><span class="flight_color on_time"></span> - On Time</span>
        <span class="color_item"><span class="flight_color delayed"></span> - Delayed</span>
        <span class="color_item"><span class="flight_color et_delayed"></span> - ETD/ETA</span>
        <span class="color_item"><span class="flight_color diversion"></span> - Diversion</span>
        <span class="color_item"><span class="flight_color created_by_email"></span> - Auto Created</span>
        <span class="color_item"><span class="flight_color edited_by_email"></span> - Auto Edited</span>
        <span class="color_item"><span class="flight_color edited"></span> - Schedule Update</span>
        <span class="color_item"><span class="flight_color manually_created"></span> - Manually Created</span>
        <span style="display: none;" class="my-2" id="loading-fleetwatch-form">
            <div class="d-flex align-items-center">
                <?php echo getSvgIcon('custom/loader.svg', 'svg-icon svg-icon-3hx svg-icon-primary'); ?> Loading, please wait...
            </div>
        </span>
    </div>
    <div class="clearfix"></div>
    <hr>
    <div class="main">
        <ul class="nav-tabs nav-line-tabs" role="tablist">
            <li class="nav-item px-2" role="presentation">
                <a data-bs-toggle="tab" class="nav-link active ms-3" href="#turnaroundTable" role="tab" aria-selected="true"
                    id="turnarounTable-na">Turnaround Service</a>
            </li>
            <li class="nav-item px-2" role="presentation">
                <a data-bs-toggle="tab" class="nav-link me-3" href="#turnaroundTable2" role="tab" aria-selected="false" tabindex="-1"
                    id="turnarounTable2-na">Turnaround Details</a>
            </li>
        </ul>
        <div class="tab-content" id="turnAroundTables">
            <div id="turnaroundTable" role="tabpanel" class="tab-pane fade show active tableStandard">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col pe-0 ps-5">
                            <div class="w-125px">
                                <label class="control-label">Airline/Operator</label>
                                <input type="text" class="input-field w-100px">
                                <button id="plus">+</button>
                            </div>
                        </div>
                        <div class="col pe-0 ps-5">
                            <div class="w-125px">
                                <label class="control-label w-100px text-start w-100px">A/C Type</label>
                                <input type="text" class="input-field w-100px">
                                <button id="plus">+</button>
                            </div>
                        </div>
                        <div class="col pe-0 ps-5">
                            <div class="w-125px">
                                <label class="control-label w-100px text-start">A/C REGN</label>
                                <input type="text" class="input-field w-100px">
                                <button id="plus">+</button>
                            </div>
                        </div>
                        <div class="col pe-0 ps-5">
                            <div class="w-125px">
                                <label class="control-label w-100px text-start">Flight No</label>
                                <input type="text" class="input-field w-100px">
                                <button type="button" id="plus" data-toggle="modal"
                                    data-target="#flightnomodal">+</button>
                            </div>
                        </div>
                        <div class="col pe-0 ps-5">
                            <div class="w-125px">
                                <label class="control-label w-100px text-start">Date</label>
                                <input type="text" class="input-field" value="31 August, 2023">
                            </div>
                        </div>
                        <div class="col pe-0 ps-5">
                            <div class="w-125px">
                                <label class="control-label w-100px text-start">Call Sign</label>
                                <input type="text" class="input-field w-100px">
                                <button id="plus">+</button>
                            </div>
                        </div>
                        <div class="col pe-0 ps-5">
                            <div class="w-125px">
                                <label class="control-label w-100px text-start">Gate</label>
                                <input type="text" class="input-field w-100px">
                                <button id="plus">+</button>
                            </div>
                        </div>
                        <div class="col pe-0 ps-5">
                            <div class="w-125px">
                                <label class="control-label w-100px text-start">STAND</label>
                                <input type="text" class="input-field w-100px">
                                <button id="plus">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="row exportBtnsRow mt-5">
                        <div class="col ms-2 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                    class="form-control form-control-solid w-250px ps-15" placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 mb-2">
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
                    <div class="table-responsive">
                        <table
                            class="table table-bordered border-dark text-center dataTable no-footer turnAroundTable1"
                            role="grid">
                            <thead class="text-center">
                                <tr>
                                    <th class="flightTh" rowspan="3">AIRLINE</th>
                                    <th class="flightTh" rowspan="3">FLT No.</th>
                                    <th class="flightTh" rowspan="3">FLT date</th>
                                    <th class="flightTh" rowspan="3">Airport</th>
                                    <th class="flightTh" colspan="3"><img
                                            src="<?php echo e(asset('storage/turnIcon/arrPicc.png')); ?>" height="40px"></th>
                                    <th class="flightTh" colspan="11"><img
                                            src="<?php echo e(asset('storage/turnIcon/depPic.png')); ?>"></th>
                                </tr>
                                <tr>
                                    <th class="flightTh">AIBT | ATA</th>
                                    <th class="flightTh">Open Pax Door</th>
                                    <th class="flightTh">Last Deboarded Pax</th>
                                    <th class="flightTh">1st Agent Gate</th>
                                    <th class="flightTh">2nd Agent Gate</th>
                                    <th class="flightTh">1st Pax Boarded</th>
                                    <th class="flightTh">Pax no show indentification</th>
                                    <th class="flightTh">Waiting List Clear</th>
                                    <th class="flightTh">Last Pax Boarded</th>
                                    <th class="flightTh">Last Baggage On Aircraft</th>
                                    <th class="flightTh">Close Pax Door</th>
                                    <th class="flightTh">AOBT | ATD</th>
                                </tr>
                                <tr>
                                    <th class="flightTh"><img src="<?php echo e(asset('storage/turnIcon/arrPicc.png')); ?>"
                                            height="27px"></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-door-open"></i></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-user-slash"></i></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-person"></i></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-person"></i></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-user-group"></i></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-user-check"></i></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-clock"></i></th>
                                    <th class="flightTh"><svg fill="#646464" height="25px" width="25px"
                                            version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 128 128"
                                            xml:space="preserve">
                                            <path d="M44.7,46.3c-2.1-13.7,17.6-17.8,20.8-3.9l5.4,26.8l20.1,0c5.8,0,8.9,4.7,8.9,9v36.4c0,8.9-12.6,8.8-12.6-0.2V86.2H61.6
                                   c-6,0-9.7-4.1-10.6-8.8L44.7,46.3z" />
                                            <path
                                                d="M54.1,30.3c6.5,0,11.8-5.2,11.9-11.8C66,12,60.7,6.7,54.1,6.7c-6.5,0-11.8,5.2-11.8,11.7C42.3,25,47.5,30.3,54.1,30.3" />
                                            <path
                                                d="M28.4,60.6c-1.4-7.6,8.6-9.4,10-1.8l4.4,23.9c1,5,4.6,9.2,9.8,10.8c1.6,0.5,3.3,0.5,4.8,0.6l14.5,0.1
                                   c7.7,0,7.7,10.1-0.1,10.1l-15.2-0.1c-2.3,0-4.7-0.3-7-1c-9-2.7-15.3-10.1-16.9-18.7L28.4,60.6z" />
                                        </svg></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-briefcase"></i></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-door-closed"></i></th>
                                    <th class="flightTh"><img src="<?php echo e(asset('storage/turnIcon/depPic.png')); ?>"
                                            height="25px"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-center="" >
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="<?php echo e(asset('storage/airline_img/fn.png')); ?>">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>HAM</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-center">-</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-danger">0%</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td class="text-success">100%</td>
                                </tr>
                                <tr>
                                    <td data-center="" >
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="<?php echo e(asset('storage/airline_img/fn.png')); ?>">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>FRA</td>
                                   <td class="text-success">100%</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-center">-</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td class="text-warning"> 57%</td>
                                    <td class="text-danger">0%</td>
                                </tr>
                                <tr>
                                    <td data-center="" >
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="<?php echo e(asset('storage/airline_img/fn.png')); ?>">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>HAM</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-center">-</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td class="text-danger">0%</td>
                                    <td class="text-success">100%</td>
                                </tr>
                                <tr>
                                    <td data-center="" >
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="<?php echo e(asset('storage/airline_img/fn.png')); ?>">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>SAW</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-center">-</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-warning"> 57%</td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td class="text-success">100%</td>
                                </tr>
                                <tr>
                                    <td data-center="" >
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="<?php echo e(asset('storage/airline_img/fn.png')); ?>">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>MUC</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-center">-</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td class="text-warning"> 57%</td>
                                    <td class="text-success">100%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div id="turnaroundTable2" role="tabpanel" class="tab-pane fade tableStandard">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col pe-0 ps-5">
                            <div class="w-125px">
                                <label class="control-label">Airline/Operator</label>
                                <input type="text" class="input-field w-100px">
                                <button id="plus">+</button>
                            </div>
                        </div>
                        <div class="col pe-0 ps-5">
                            <div class="w-125px">
                                <label class="control-label w-100px text-start w-100px">A/C Type</label>
                                <input type="text" class="input-field w-100px">
                                <button id="plus">+</button>
                            </div>
                        </div>
                        <div class="col pe-0 ps-5">
                            <div class="w-125px">
                                <label class="control-label w-100px text-start">A/C REGN</label>
                                <input type="text" class="input-field w-100px">
                                <button id="plus">+</button>
                            </div>
                        </div>
                        <div class="col pe-0 ps-5">
                            <div class="w-125px">
                                <label class="control-label w-100px text-start">Flight No</label>
                                <input type="text" class="input-field w-100px">
                                <button type="button" id="plus" data-toggle="modal"
                                    data-target="#flightnomodal">+</button>
                            </div>
                        </div>
                        <div class="col pe-0 ps-5">
                            <div class="w-125px">
                                <label class="control-label w-100px text-start">Date</label>
                                <input type="text" class="input-field" value="31 August, 2023">
                            </div>
                        </div>
                        <div class="col pe-0 ps-5">
                            <div class="w-125px">
                                <label class="control-label w-100px text-start">Call Sign</label>
                                <input type="text" class="input-field w-100px">
                                <button id="plus">+</button>
                            </div>
                        </div>
                        <div class="col pe-0 ps-5">
                            <div class="w-125px">
                                <label class="control-label w-100px text-start">Gate</label>
                                <input type="text" class="input-field w-100px">
                                <button id="plus">+</button>
                            </div>
                        </div>
                        <div class="col pe-0 ps-5">
                            <div class="w-125px">
                                <label class="control-label w-100px text-start">STAND</label>
                                <input type="text" class="input-field w-100px">
                                <button id="plus">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="row exportBtnsRow mt-5">
                        <div class="col ms-2 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                    class="form-control form-control-solid w-250px ps-15" placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 mb-2">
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
                    <div class="table-responsive">
                        <table
                            class="table table-bordered border-dark text-center dataTable no-footer turnAroundTable1"
                            role="grid">
                            <thead class="text-center">
                                <tr>
                                    <th class="flightTh" rowspan="2">AIRLINE</th>
                                    <th class="flightTh" rowspan="2">FLT No.</th>
                                    <th class="flightTh" rowspan="2">FLT date</th>
                                    <th class="flightTh" rowspan="2">Airport</th>
                                    <th class="flightTh" colspan="2"><img
                                            src="<?php echo e(asset('storage/turnIcon/arrPicc.png')); ?>" height="35px"></th>
                                    <th class="flightTh" colspan="5"><img
                                            src="<?php echo e(asset('storage/turnIcon/depPic.png')); ?>"></th>
                                    <th class="flightTh" colspan="1"><img
                                            src="<?php echo e(asset('storage/turnIcon/arrPicc.png')); ?>" height="35px"></th>
                                    <th class="flightTh" colspan="1"><img
                                            src="<?php echo e(asset('storage/turnIcon/depPic.png')); ?>"></th>
                                </tr>
                                <tr>
                                    <th class="flightTh">P1</th>
                                    <th class="flightTh">P2</th>
                                    <th class="flightTh">P4</th>
                                    <th class="flightTh">P5</th>
                                    <th class="flightTh">P6</th>
                                    <th class="flightTh">P7</th>
                                    <th class="flightTh">P8</th>
                                    <th class="flightTh">P3</th>
                                    <th class="flightTh">P9</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-center="" >
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="<?php echo e(asset('storage/airline_img/fn.png')); ?>">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>HAM</td>
                                    <td class="text-success"></td>
                                    <td class="text-success"></td>
                                    <td class="text-center"></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-danger"></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                </tr>
                                <tr>
                                    <td data-center="" >
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="<?php echo e(asset('storage/airline_img/fn.png')); ?>">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>FRA</td>
                                    <td class="text-success"></td>
                                    <td class="text-success"></td>
                                    <td class="text-center"></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-danger"></td>
                                    <td class="text-danger">0%</td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                </tr>
                                <tr>
                                    <td data-center="" >
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="<?php echo e(asset('storage/airline_img/fn.png')); ?>">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>HAM</td>
                                    <td class="text-success"></td>
                                    <td class="text-success"></td>
                                    <td class="text-center"></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-danger"></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td class="text-danger">0%</td>
                                </tr>
                                <tr>
                                    <td data-center="" >
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="<?php echo e(asset('storage/airline_img/fn.png')); ?>">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>SAW</td>
                                    <td class="text-success"></td>
                                    <td class="text-success"></td>
                                    <td class="text-center"></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-danger"></td>
                                    <td class="text-warning">57%</td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                </tr>
                                <tr>
                                    <td data-center="" >
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="<?php echo e(asset('storage/airline_img/fn.png')); ?>">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>MUC</td>
                                    <td class="text-success"></td>
                                    <td class="text-success"></td>
                                    <td class="text-center"></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-danger"></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td class="text-warning">57%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo $__env->make('partials.modals.flight_details_popup', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->startPush('scripts'); ?>
    <script type="text/javascript">
        jQuery(function() {
            jQuery('#airline').on('change', function() {
                const $select = $(this);
                const numSelected = $select.select2('data').length;
                if (numSelected > 0) {
                    $select.next('span.select2').find('ul').html(function() {
                        return `<li class="class="select2-selection__choice">${numSelected} selected</li>`;
                    });
                }
            });
            jQuery('#airport').on('change', function() {
                const $select = $(this);
                const numSelected = $select.select2('data').length;
                if (numSelected > 0) {
                    $select.next('span.select2').find('ul').html(function() {
                        return `<li class="class="select2-selection__choice">${numSelected} selected</li>`;
                    });
                }
            });

            jQuery('#airline').on('change', function() {
                var inputDate = document.getElementById('input_date').value;
                var airlines = jQuery(this).val();
                customMethod(inputDate, airlines)
            });

            jQuery('#airport').on('change', function() {
                var inputDate = document.getElementById('input_date').value;
                var airports = jQuery(this).val();
                customMethod(inputDate, [], airports)
            });

            jQuery('#go_to_date_form').on('submit', function(e) {
                e.preventDefault();
                var inputDate = document.getElementById('input_date').value;
                customMethod(inputDate)
            });

            jQuery('.custom_date_selector').on('click', function(e) {
                e.preventDefault();
                let selected_date = jQuery(this).attr('id');
                // $('#input_date').val(selected_date);
                customMethod(selected_date)
            })

            $('#btn_next_date').on('click', function() {
                // var inputDate = document.getElementById('input_date');
                var currentDate = new Date($('#input_date').val());
                currentDate.setDate(currentDate.getDate() + 1);
                nextdate = formatDate(currentDate)
                $('#input_date').val(nextdate);
                // customMethod(nextdate)
            })

            $('#btn_prev_date').on('click', function() {
                // var inputDate = document.getElementById('input_date');
                var currentDate = new Date($('#input_date').val());
                currentDate.setDate(currentDate.getDate() - 1);
                prevdate = formatDate(currentDate)
                $('#input_date').val(prevdate);
                // customMethod(prevdate)
            });

            var FlightInfoModal = document.getElementById('kt_modal_scrollable_2');
            FlightInfoModal.addEventListener('show.bs.modal', function(event) {
                var firstTab = document.querySelector('#popupNav_id .nav-link:first-child');
                var firstTabPane = document.querySelector('#myTabContent .tab-pane:first-child');
                document.querySelectorAll('#popupNav_id .nav-link').forEach(function(tab) {
                    tab.classList.remove('active');
                });
                document.querySelectorAll('#myTabContent .tab-pane').forEach(function(tabPane) {
                    tabPane.classList.remove('show');
                    tabPane.classList.remove('active');
                });
                firstTab.classList.add('active');
                firstTabPane.classList.add('show');
                firstTabPane.classList.add('active');
            });
        });


        function formatDate(currentDate) {
            var year = currentDate.getFullYear();
            var month = ('0' + (currentDate.getMonth() + 1)).slice(-2);
            var day = ('0' + currentDate.getDate()).slice(-2);
            return formattedDate = year + '-' + month + '-' + day;
        }

        function formatDateString(inputDate) {
            const date = new Date(inputDate);
            if (isNaN(date)) {
                throw new Error('Invalid date');
            }
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');
            const seconds = String(date.getSeconds()).padStart(2, '0');

            return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
        }

        function customMethod(date, airline = [], airport = []) {
            let start_date = date + " 00:00:00";
            let end_date = date + " 23:59:59";
            let formattedStartDate = formatDateString(start_date);
            let formattedEndDate = formatDateString(end_date);
            timeline.setVisibleChartRange(formattedStartDate, formattedEndDate);
            timeline.redraw();
            var request, loading = $("#loading-fleetwatch-data");
            var requestData = {
                type: "GET",
                dataType: "JSON",
                url: baseUrl + "/api/turn-around/ajax-get-range",
                data: {
                    start_date: formattedStartDate,
                    end_date: formattedEndDate,
                    airline: airline,
                    airport: airport
                }
            };
            loading.show();
            request = $.ajax(requestData);
            request.done(function(data) {
                if (typeof data.success !== "undefined") {
                    var flights = [],
                        flightItem, maintenanceItem, flt, jsonData = data.jsonData;
                    flights = prepareDataForTimeline(jsonData, true);
                    timeline.setData(flights);
                    timeline.redraw();
                    updateFlightTracker(data);
                }
            });
            request.fail(function(jqXHR, textStatus) {
                showMessage("Request failed: " + textStatus, "Error!", MESSAGE_DANGER, messageBlock);
            });
            request.always(function() {
                loading.delay(2000).fadeOut(500);
            });
        }

        function open_fligtaware() {
            window.open('https://flightaware.com/live/flight/' + flightNumber.replace(/\s/g, ''), '_blank');
        }
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\partials\widgets\custom\turnaround_watch_details.blade.php ENDPATH**/ ?>