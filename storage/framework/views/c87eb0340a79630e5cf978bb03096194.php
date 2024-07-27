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

    <div class="navigation my-0 ">
        <ul class="nav nav-tabs nav-line-tabs mb-4 " role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link active " data-bs-toggle="tab" href="#Flight-Schedule" aria-selected="true" role="tab" tabindex="-1">Flight Schedule</a>
            </li>
        </ul>
        <ul class="nav nav-tabs nav-line-tabs mb-4" role="tablist">
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" href="#Active" data-bs-toggle="tab" class="active nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded-0">
                    Active
                </a>
            </li>
            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded-0" role="tab" aria-selected="false" href="#Inactive" data-bs-toggle="tab" tabindex="-1">
                    Inactive
                </a>
            </li>
        </ul>
    </div>
    <div class="tab-content flight-schedule-tab tableStandard">
        <div class="tab-pane fade show active" id="Active" role="tabpanel" aria-labelledby="flightsTab-tab">

                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2  "  data-bs-toggle="modal" data-bs-target="#Create-Schedule">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span>
                        Create Schedule
                    </button>
                <a href="<?php echo e(url('/Upload-Schedule')); ?>" class="text-dark">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 ms-2" >
                        Upload Schedule
                    </button>
                </a>
            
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
                <table class="table align-middle">
                    <thead class="text-center">
                        <tr class="align-middle">
                            <th rowspan="2" class="px-5">No</th>
                            <th class="align-middle text-center w-150px" rowspan="2">Template</th>
                            <th rowspan="2">Airline</th>
                            <th colspan="2" class="text-center">Period</th>
                            <th rowspan="2" class="w-125px">Created</th>
                            <th colspan="2" class="text-center">Last Updated
                            </th>
                            <th rowspan="2">Status</th>
                            <th class="w-200px" rowspan="2">Actions</th>
                        </tr>
                        <tr>
                            <td>From</td>
                            <td>To </td>
                            <td>User</td>
                            <td>Date</td>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1
                            </td>
                            <td class="text-start"><a href="<?php echo e(url('/SingleFlight')); ?>" class="text-start">LO DUS S23 UPDATE</a></td>
                            <td>   <img class="ops-airline-logo w-70px"
                                                src="<?php echo e(asset('storage/airline_img/lot.png')); ?>"></td>
                            <td nowrap="nowrap">2024-01-30</td>
                            <td nowrap="nowrap">2024-01-30</td>
                            <td nowrap="nowrap">2024-01-30

                                05:13
                            </td>
                            <td nowrap="nowrap">Jannat Khan</td>
                            <td nowrap="nowrap">2024-01-30

                                05:13
                            </td>
                           <td></td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="deleteBtn rounded-start">Delete</button>
                                    <button type="button" class="editBtn w-275px">Permanent Delete</button>
                                    <input type="text" placeholder="From" class="rounded-end rounded-start-0 input">
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1
                            </td>
                            <td nowrap="nowrap" class="text-start"><a href="<?php echo e(url('/SingleFlight')); ?>" class="text-start"> BT 23/24 Winter Schedule</a></td>
                            <td>   <img class="ops-airline-logo w-70px"
                                                src="<?php echo e(asset('storage/airline_img/bt.png')); ?>"></td>
                            <td nowrap="nowrap">2024-10-29</td>
                            <td nowrap="nowrap">2024-01-29</td>
                            <td nowrap="nowrap">2024-10-29 08:08
                            </td>
                            <td nowrap="nowrap">Ejaz Khan</td>
                            <td nowrap="nowrap">2024-01-29 08:08
                            </td>
                           <td></td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="deleteBtn rounded-start">Delete</button>
                                    <button type="button" class="editBtn w-275px">Permanent Delete</button>
                                    <input type="text" placeholder="From" class="rounded-end rounded-start-0 input">
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1
                            </td>
                            <td nowrap="nowrap"><a href="<?php echo e(url('/SingleFlight')); ?>">XC 30AUG24-01APR25 Winter Schedule</a></td>
                            <td>   <img class="ops-airline-logo w-70px"
                                                src="<?php echo e(asset('storage/airline_img/xc.png')); ?>"></td>
                            <td nowrap="nowrap">2024-08-29</td>
                            <td nowrap="nowrap">2024-04-01</td>
                            <td nowrap="nowrap">2024-08-29

                                05:13
                            </td>
                            <td nowrap="nowrap">Burak Kahraman</td>
                            <td nowrap="nowrap">
                                2024-08-29
                                05:13
                            </td>
                           <td></td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="deleteBtn rounded-start">Delete</button>
                                    <button type="button" class="editBtn w-275px">Permanent Delete</button>
                                    <input type="text" placeholder="From" class="rounded-end rounded-start-0 input">
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1
                            </td>
                            <td class="text-start"><a href="<?php echo e(url('/SingleFlight')); ?>" class="text-start">LO DUS S23 UPDATE</a></td>
                            <td>   <img class="ops-airline-logo w-70px"
                                                src="<?php echo e(asset('storage/airline_img/lot.png')); ?>"></td>
                            <td nowrap="nowrap">2024-01-30</td>
                            <td nowrap="nowrap">2024-01-30</td>
                            <td nowrap="nowrap">2024-01-30

                                05:13
                            </td>
                            <td nowrap="nowrap">Jannat Khan</td>
                            <td nowrap="nowrap">2024-01-30

                                05:13
                            </td>
                           <td></td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="deleteBtn rounded-start">Delete</button>
                                    <button type="button" class="editBtn w-275px">Permanent Delete</button>
                                    <input type="text" placeholder="From" class="rounded-end rounded-start-0 input">
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1
                            </td>
                            <td nowrap="nowrap" class="text-start"><a href="<?php echo e(url('/SingleFlight')); ?>" class="text-start"> BT 23/24 Winter Schedule</a></td>
                            <td>   <img class="ops-airline-logo w-70px"
                                                src="<?php echo e(asset('storage/airline_img/bt.png')); ?>"></td>
                            <td nowrap="nowrap">2024-10-29</td>
                            <td nowrap="nowrap">2024-01-29</td>
                            <td nowrap="nowrap">2024-10-29 08:08
                            </td>
                            <td nowrap="nowrap">Ejaz Khan</td>
                            <td nowrap="nowrap">2024-01-29 08:08
                            </td>
                           <td></td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="deleteBtn rounded-start">Delete</button>
                                    <button type="button" class="editBtn w-275px">Permanent Delete</button>
                                    <input type="text" placeholder="From" class="rounded-end rounded-start-0 input">
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1
                            </td>
                            <td nowrap="nowrap"><a href="<?php echo e(url('/SingleFlight')); ?>">XC 30AUG24-01APR25 Winter Schedule</a></td>
                            <td>   <img class="ops-airline-logo w-70px"
                                                src="<?php echo e(asset('storage/airline_img/xc.png')); ?>"></td>
                            <td nowrap="nowrap">2024-08-29</td>
                            <td nowrap="nowrap">2024-04-01</td>
                            <td nowrap="nowrap">2024-08-29

                                05:13
                            </td>
                            <td nowrap="nowrap">Burak Kahraman</td>
                            <td nowrap="nowrap">
                                2024-08-29
                                05:13
                            </td>
                           <td></td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="deleteBtn rounded-start">Delete</button>
                                    <button type="button" class="editBtn w-275px">Permanent Delete</button>
                                    <input type="text" placeholder="From" class="rounded-end rounded-start-0 input">
                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="Create-Schedule" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                        Create Schedule
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Name</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off" class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Airline</label>
                            <div class="input-group ">
                                <select type="text" class="input rounded">
                                    <option selected disabled>Select Airline</option>
                                    <option value="1">Airline 1</option>
                                    <option value="2">Airline 2</option>
                                    <option value="3">Airline 3</option>
                                    <option value="4">Airline 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">From</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off" class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">To</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off" class="input rounded" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button class="submitButton w-125px"> Create Schedule</button>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-schedule_back_2_march_2024\Flight-Schedule.blade.php ENDPATH**/ ?>