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
    Flight Schedule
    <?php $__env->stopSection(); ?>
    <div class="row">
        <div class="col-md-1">
                <img class="logo-img w-125px"src="<?php echo e(asset('storage/airline_img/lot.png')); ?>"
                    alt="">

        </div>
    </div>
    <div class="row">
        <div class="col-md-2 mt-4">
            <a href="<?php echo e(url('/Create-Schedule')); ?>">
            <button type="button" class="submitButton w-150px">Create New Schedule</button>
            </a>
        </div>
    </div>
    <div class="navigation mb-0 mt-4">
        <ul class="nav nav-tabs nav-line-tabs mb-4" role="tablist">
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" href="#Active" data-bs-toggle="tab" class="active nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded-0">
                    Active
                </a>
            </li>
            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded-0" role="tab" aria-selected="false" href="#Inactive" data-bs-toggle="tab" tabindex="-1">
                    DUS
                </a>
            </li>
            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded-0" role="tab" aria-selected="false" href="#Inactive" data-bs-toggle="tab" tabindex="-1">
                    DELETED
                </a>
            </li>
        </ul>
    </div>
    <div class="tab-content flight-schedule-tab tableStandard">
        <div class="tab-pane fade show active" id="Active" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="col-sm-1 d-flex mt-2">
                <div class="input-group w-25px">
                    <input required="" type="checkbox" name="text" autocomplete="off" class="input rounded h-20px w-20px"
                    value="">
                </div>
                <label class="ms-3 w-125px">Select All</label>

            </div>
            <div class="add-button px-0 col-11 ms-0 col-lg-6  text-md-start d-flex mb-4">
                <a>
                    <button class="rounded deleteBtn border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 ms-2" >
                        Delete Selected Schedule
                    </button>
                </a>
            </div>
            <div class="row mb-4">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search">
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
            <div class="data-table table-responsive align-middle">
                <table class="table align-middle tableStandard">
                    <thead class="text-center">
                        <tr class="align-middle">
                            <th  nowrap="nowrap" class="px-3" rowspan="2">Sel</th>
                            <th  nowrap="nowrap" class="px-3" rowspan="2">No</th>
                            <th  nowrap="nowrap" class="px-3" rowspan="2">FLT No </th>
                            <th  nowrap="nowrap" class="px-3" rowspan="2">EFF Date</th>
                            <th  nowrap="nowrap" class="px-3" rowspan="2">End Date</th>
                            <th  nowrap="nowrap" class="px-3" colspan="7">FREQ Days</th>
                            <th  nowrap="nowrap" class="px-3" rowspan="2">Flights Count</th>
                            <th  nowrap="nowrap" class="px-3" rowspan="2">Origin</th>
                            <th  nowrap="nowrap" class="px-3" rowspan="2">DEP Time (UTC)</th>
                            <th  nowrap="nowrap" class="px-3" rowspan="2">DESTN</th>
                            <th  nowrap="nowrap" class="px-3" rowspan="2">ARR Time (UTC)</th>
                            <th  nowrap="nowrap" class="px-3" rowspan="2">A/C Type</th>
                            <th  nowrap="nowrap" class="px-3" rowspan="2">A/C REGN</th>
                            <th  colspan="2">Last Updated</th>
                            <th  nowrap="nowrap" class="px-3" rowspan="2">Action</th>
                        </tr>
                        <tr class="align-middle">
                            <th  nowrap="nowrap" class="px-3" >M </th>
                            <th  nowrap="nowrap" class="px-3" >T </th>
                            <th  nowrap="nowrap" class="px-3" >W </th>
                            <th  nowrap="nowrap" class="px-3" >T </th>
                            <th  nowrap="nowrap" class="px-3" >F </th>
                            <th  nowrap="nowrap" class="px-3" >S </th>
                            <th  nowrap="nowrap" class="px-3" >S </th>
                            <th  nowrap="nowrap" class="px-3" >User </th>
                            <th  nowrap="nowrap" class="px-3" >Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap">1</td>
                            <td  nowrap="nowrap">LO405</td>
                            <td  nowrap="nowrap">2024-07-12</td>
                            <td  nowrap="nowrap">2024-07-12 </td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap">29</td>
                            <td  nowrap="nowrap">WAW</td>
                            <td  nowrap="nowrap">18:05</td>
                            <td  nowrap="nowrap">DUS</td>
                            <td  nowrap="nowrap">20:00</td>
                            <td  nowrap="nowrap">E90</td>
                            <td  nowrap="nowrap"></td>
                            <td  nowrap="nowrap"></td>
                            <td  nowrap="nowrap">2024-07-11 16:24</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button class="blueBtn rounded-start w-125px" >Edit Schedule</button>
                                    <button class="deleteBtn w-125px">Delete Flight</button>
                                    <button class="editBtn rounded-end w-125px">Delete Schedule</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap">1</td>
                            <td  nowrap="nowrap">LO405</td>
                            <td  nowrap="nowrap">2024-07-12</td>
                            <td  nowrap="nowrap">2024-07-12 </td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap">29</td>
                            <td  nowrap="nowrap">WAW</td>
                            <td  nowrap="nowrap">18:05</td>
                            <td  nowrap="nowrap">DUS</td>
                            <td  nowrap="nowrap">20:00</td>
                            <td  nowrap="nowrap">E90</td>
                            <td  nowrap="nowrap"></td>
                            <td  nowrap="nowrap"></td>
                            <td  nowrap="nowrap">2024-07-11 16:24</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button class="blueBtn rounded-start w-125px" >Edit Schedule</button>
                                    <button class="deleteBtn w-125px">Delete Flight</button>
                                    <button class="editBtn rounded-end w-125px">Delete Schedule</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap">1</td>
                            <td  nowrap="nowrap">LO405</td>
                            <td  nowrap="nowrap">2024-07-12</td>
                            <td  nowrap="nowrap">2024-07-12 </td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap">29</td>
                            <td  nowrap="nowrap">WAW</td>
                            <td  nowrap="nowrap">18:05</td>
                            <td  nowrap="nowrap">DUS</td>
                            <td  nowrap="nowrap">20:00</td>
                            <td  nowrap="nowrap">E90</td>
                            <td  nowrap="nowrap"></td>
                            <td  nowrap="nowrap"></td>
                            <td  nowrap="nowrap">2024-07-11 16:24</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button class="blueBtn rounded-start w-125px" >Edit Schedule</button>
                                    <button class="deleteBtn w-125px">Delete Flight</button>
                                    <button class="editBtn rounded-end w-125px">Delete Schedule</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap">1</td>
                            <td  nowrap="nowrap">LO405</td>
                            <td  nowrap="nowrap">2024-07-12</td>
                            <td  nowrap="nowrap">2024-07-12 </td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap">29</td>
                            <td  nowrap="nowrap">WAW</td>
                            <td  nowrap="nowrap">18:05</td>
                            <td  nowrap="nowrap">DUS</td>
                            <td  nowrap="nowrap">20:00</td>
                            <td  nowrap="nowrap">E90</td>
                            <td  nowrap="nowrap"></td>
                            <td  nowrap="nowrap"></td>
                            <td  nowrap="nowrap">2024-07-11 16:24</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button class="blueBtn rounded-start w-125px" >Edit Schedule</button>
                                    <button class="deleteBtn w-125px">Delete Flight</button>
                                    <button class="editBtn rounded-end w-125px">Delete Schedule</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap">1</td>
                            <td  nowrap="nowrap">LO405</td>
                            <td  nowrap="nowrap">2024-07-12</td>
                            <td  nowrap="nowrap">2024-07-12 </td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap">29</td>
                            <td  nowrap="nowrap">WAW</td>
                            <td  nowrap="nowrap">18:05</td>
                            <td  nowrap="nowrap">DUS</td>
                            <td  nowrap="nowrap">20:00</td>
                            <td  nowrap="nowrap">E90</td>
                            <td  nowrap="nowrap"></td>
                            <td  nowrap="nowrap"></td>
                            <td  nowrap="nowrap">2024-07-11 16:24</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button class="blueBtn rounded-start w-125px" >Edit Schedule</button>
                                    <button class="deleteBtn w-125px">Delete Flight</button>
                                    <button class="editBtn rounded-end w-125px">Delete Schedule</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap">1</td>
                            <td  nowrap="nowrap">LO405</td>
                            <td  nowrap="nowrap">2024-07-12</td>
                            <td  nowrap="nowrap">2024-07-12 </td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap">29</td>
                            <td  nowrap="nowrap">WAW</td>
                            <td  nowrap="nowrap">18:05</td>
                            <td  nowrap="nowrap">DUS</td>
                            <td  nowrap="nowrap">20:00</td>
                            <td  nowrap="nowrap">E90</td>
                            <td  nowrap="nowrap"></td>
                            <td  nowrap="nowrap"></td>
                            <td  nowrap="nowrap">2024-07-11 16:24</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button class="blueBtn rounded-start w-125px" >Edit Schedule</button>
                                    <button class="deleteBtn w-125px">Delete Flight</button>
                                    <button class="editBtn rounded-end w-125px">Delete Schedule</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap">1</td>
                            <td  nowrap="nowrap">LO405</td>
                            <td  nowrap="nowrap">2024-07-12</td>
                            <td  nowrap="nowrap">2024-07-12 </td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                            <td  nowrap="nowrap">29</td>
                            <td  nowrap="nowrap">WAW</td>
                            <td  nowrap="nowrap">18:05</td>
                            <td  nowrap="nowrap">DUS</td>
                            <td  nowrap="nowrap">20:00</td>
                            <td  nowrap="nowrap">E90</td>
                            <td  nowrap="nowrap"></td>
                            <td  nowrap="nowrap"></td>
                            <td  nowrap="nowrap">2024-07-11 16:24</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button class="blueBtn rounded-start w-125px" >Edit Schedule</button>
                                    <button class="deleteBtn w-125px">Delete Flight</button>
                                    <button class="editBtn rounded-end w-125px">Delete Schedule</button>
                                </div>
                            </td>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-schedule_back_2_march_2024\sinlgeFlightDetails.blade.php ENDPATH**/ ?>