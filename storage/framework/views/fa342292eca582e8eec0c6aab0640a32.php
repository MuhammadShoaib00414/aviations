
<div class="add-button px-1 col-12 col-lg-12 text-center text-md-start desk">
    <div class="row">
        <div class="col-lg-2 col-sm-6 px-2 d-flex  mt-2">
            <label style="display: inline-block;max-width: 100%;margin-bottom: 5px;text-align: end;margin-top: 0.15rem;padding-right: 8px;font-weight: 500;" class="w-60px">Airport</label>
            <div class="input-group">
                <select class="input rounded h-25px" name="airport_id">
                    <?php $__empty_1 = true; $__currentLoopData = $airport1; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $airport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <option value="<?php echo e($airport->id); ?>"><?php echo e($airport->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <option value="" disabled>No airports available</option>
                    <?php endif; ?>
                </select>
            </div>
        </div>
        <div class="col-lg-2 col-sm-6 mt-2 px-2 d-flex ">
            <label style="display: inline-block;max-width: 100%;margin-bottom: 5px;text-align: end;margin-top: 0.15rem;padding-right: 8px;font-weight: 500;" class="w-80px">From</label>
            <div class="input-group">
                <input type="text" name=" " placeholder="YYYY-MM-DD" id=" " autocomplete="off"
                    class="input rounded w-100px h-25px">
            </div>
        </div>
        <div class="col-lg-2 col-sm-6 mt-2 px-2 d-flex ">
            <label style="display: inline-block;max-width: 100%;margin-bottom: 5px;text-align: end;margin-top: 0.15rem;padding-right: 8px;font-weight: 500;" class="w-60px">To </label>
            <div class="input-group">
                <div class="input-group">
                    <input type="text" name=" " placeholder="YYYY-MM-DD" id=" " autocomplete="off"
                        class="input rounded w-100px h-25px">
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-sm-6">
            <button type="button" class=" submitButton float-end">Submit</button>
        </div>
        <div class="col-lg-4 col-sm-6">
            <a href="<?php echo e(url('/fhr_setting')); ?>" class=" submitButton submitButton-green float-end w-90px pt-3 ps-3">FHR Setting</a>
        </div>
    </div>
</div>
<div class="add-search row align-items-center mt-md-1">
    <div class="tab-content">
        <div class="tab-pane fade show active admin-depart-4 tableStandard" role="tabpanel"
            aria-labelledby="flightsTab-tab">
            <div class="row">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                            class="input rounded py-2 w-250px ps-15" placeholder="Search ">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 m-t-1">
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


        </div>

    </div>
</div>
<div class="data-table table-responsive align-middle">
    <table class="table mt-4 align-middle">
        <thead class="text-center">
            <tr class="align-middle">

                <th rowspan="2" class="text-nowrap px-5">Date</th>
                <th rowspan="2" class="text-nowrap px-5">Station</th>
                <th rowspan="2" class="text-nowrap px-5">DEP FLT NO.</th>


                <th rowspan="2" class="text-nowrap px-5">To</th>
                <th rowspan="2" class="text-nowrap px-5">STD</th>
                <th rowspan="2" class="text-nowrap px-5">ARR FLT NO.</th>
                <th rowspan="2" class="text-nowrap px-5">From</th>
                <th rowspan="2" class="text-nowrap px-5">STA</th>
                <th rowspan="2" class="text-nowrap px-5">A/C Reg</th>
                <th rowspan="2" class="text-nowrap px-5">A/C Type</th>
                <th rowspan="2" class="text-nowrap px-5">ATA</th>
                <th rowspan="2" class="text-nowrap px-5">ATD</th>
                <th colspan="2" class="text-nowrap px-5">DL Code</th>
                <th colspan="6" class="text-nowrap px-5">PAX</th>
                <th rowspan="2" class="text-nowrap px-5">FHR</th>
            <tr>
                <th class="px-5">Code</th>
                <th class="px-5">Time</th>
                <th class="px-5">IN </th>
                <th class="px-5">INF</th>
                <th class="px-5">TRA</th>
                <th class="px-5">INF </th>
                <th class="px-5"> OUT</th>
                <th class="px-5">INF</th>
            </tr>
            </tr>
        </thead>
        <tbody>
            <tr>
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
                <td>
                    <a href="<?php echo e(url('/FHR-Report')); ?>">
                        FHR
                    </a>
                </td>

            </tr>

        </tbody>
    </table>
</div>
<style>
    /* label {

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

    } */
</style>
<?php $__env->startPush('scripts'); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>

    <script src="<?php echo e(asset('datetimepicker/jquery.datetimepicker.full.min.js')); ?>"></script>
    <script>
        jQuery(document).ready(function() {
            // 'use strict';

            jQuery('#from_date, #to_date').datetimepicker({
                format: 'Y-m-d',
                timepicker: true
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airlines\partials\airline\airline_fhr.blade.php ENDPATH**/ ?>