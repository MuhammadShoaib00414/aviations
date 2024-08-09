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
        Delay Codes
    <?php $__env->stopSection(); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Delay Codes</a></li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addnewdelaymodal1" id="addNewDelayButton">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                        Add New Delay
                    </button>
                </div>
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

    <div class="delete-data fw-medium fs-5 dc-desk row align-items-baseline">
            <div class="col-sm-7 d-flex ps-4">
                <input
                    class="form-check-input border border-1 border-black mt-6 me-2 select-all-checkbox h-15px w-15px "
                    type="checkbox" id="selectAllCheckbox" aria-label="Select All">
                <p class="pt-5">Select All</p>
                <button
                    class="material-icons ms-4 text-danger fs-3 rounded  delete-selected-btn bg-transparent border-0 ">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="red"
                        viewBox="0 0 24 24" stroke-width="1.5" stroke="white" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                </button>
            </div>
            <div class="col-lg-5 col-sm-6 mt-5">
                <div class="d-flex justify-content-end">
                    <label class="w-150px">Notification Group</label>
                    <select name="email_notification_group" class="w-150px input rounded h-30px ms-lg-2">
                        <option value="" selected>Select</option>
                        <?php $__currentLoopData = $emailNotificationGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($group->id); ?>"><?php echo e($group->group_name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <button type="button" class="ms-lg-2 btn btn-primary btn-sm apply-selected-btn">Apply</button>
                </div>
            </div>
    </div>

    <div class="data-table table-responsive align-middle">
        <table class="table mt-4 align-middle" id="kt_table_deley1">
            <thead class="text-center">
                <tr class="align-middle">
                    <th class="px-5" scope="col">Sel</th>
                    <th class="px-5 align-middle text-center" scope="col">No.</th>
                    <th class="px-5" scope="col">Group</th>
                    <th class="px-5" scope="col" nowrap="nowrap">Group (Local)</th>
                    <th class="px-5" scope="col">Airline</th>
                    <th class="px-5" scope="col" nowrap="nowrap">Code - Numeric Alpha</th>
                    <th class="px-5" scope="col" nowrap="nowrap">Code - Alpha</th>
                    <th class="px-5" scope="col" nowrap="nowrap">Email Notification Group</th>
                    <th class="px-5" scope="col">Description</th>
                    <th class="px-5" scope="col" nowrap="nowrap">Description (Local)</th>
                    <th class="px-5" scope="col">Explanatiom</th>
                    <th class="px-5" scope="col" nowrap="nowrap">Explanatiom (Local)</th>
                    <th class="px-5" scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
    <div class="modal fade" id="addnewdelaymodal1" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                        Add New Delay
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">*Code (Numeric)</label>
                            <div class="input-group">
                                <input required="" type="text" id="numericCode" name="numeric_code"
                                    autocomplete="off" class="input rounded">

                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Code (Alpha)</label>
                            <div class="input-group">
                                <input required="" id="alphaCode" name="alpha_code" name="numeric_code"
                                    autocomplete="off" class="input rounded">

                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Description</label>
                            <div class="input-group">
                                <input required="" id="description" name="description" name="numeric_code"
                                    autocomplete="off" class="input rounded">

                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Description (Local)</label>
                            <div class="input-group">
                                <input required="" id="descriptionLocal" name="description_local"
                                    name="numeric_code" autocomplete="off" class="input rounded">

                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Explanation</label>
                            <div class="input-group">
                                <input required="" type="text" id="explanation" name="explanation"
                                    name="numeric_code" autocomplete="off" class="input rounded">

                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Explanation (Local)</label>
                            <div class="input-group">
                                <input required="" type="text" id="explanationLocal" name="explanation_local"
                                    name="numeric_code" autocomplete="off" class="input rounded">

                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Airline</label>
                            <div class="input-group">
                                <input list="airlineDatalistdelay" name="airlines_delay" id="airlines_delay"
                                    class="input rounded" placeholder="Select Airline" />
                                <datalist id="airlineDatalistdelay">
                                    <?php $__currentLoopData = $airlines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $airline): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option data-id="<?php echo e($airline->id); ?>"><?php echo e($airline->icao); ?> |
                                            <?php echo e($airline->iata); ?> | <?php echo e($airline->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </datalist>

                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Delay Codes</label>
                            <div class="input-group">
                                <select id="delayCodeGroupsDropdown" name="delay_code_group" type="text"
                                    class="input rounded h-25px">
                                    <option value="">Select Delay Codes</option>
                                    <?php $__currentLoopData = $delayCodeGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($group->id); ?>"><?php echo e($group->group_name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>

                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">New Group</label>
                            <div class="input-group">
                                <input required="" type="text" id="newGroup" name="new_group"
                                    name="numeric_code" autocomplete="off" class="input rounded">

                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">New Group (Local)</label>
                            <div class="input-group">
                                <input required="" type="text" id="newGroupLocal" name="new_group_local"
                                    name="numeric_code" autocomplete="off" class="input rounded">

                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Email Notification</label>
                            <div class="input-group">
                                <select id="emailNotificationGroupsDropdown" name="email_notification_group_id"
                                    type="text" class="input rounded h-25px">
                                    <option value="" disabled selected>Select Email Notification</option>
                                    <?php $__currentLoopData = $emailNotificationGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($group->id); ?>"><?php echo e($group->group_name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>

                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="submitButton float-end" id="add-btn"
                        data-dismiss="modal">Add</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade edit-modal" id="Editnewdelaymodal" tabindex="-1" role="dialog"
        aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                        Update Delay
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 ">
                            <div class="input-group mt-4">
                                <input required="" type="text" id="editnumericCode" name="editnumeric_code"
                                    autocomplete="off" class="input rounded">
                                <label class="user-label" for="editnumericCode">*Code (Numeric)</label>
                            </div>
                            <div class="input-group mt-4 ">
                                <input required="" id="editalphaCode" name="editalpha_code" name="numeric_code"
                                    autocomplete="off" class="input rounded">
                                <label class="user-label" for="editalphaCode">Code (Alpha)</label>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="input-group mt-4">
                                <input required="" id="editdescription" name="editdescription"
                                    name="numeric_code" autocomplete="off" class="input rounded">
                                <label class="user-label" for="editdescription">Description</label>
                            </div>
                            <div class="input-group mt-4">
                                <input required="" id="editdescriptionLocal" name="editdescription_local"
                                    name="numeric_code" autocomplete="off" class="input rounded">
                                <label class="user-label" for="editdescriptionLocal">Description (Local)</label>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="input-group mt-4">
                                <input required="" type="text" id="editexplanation" name="editexplanation"
                                    name="numeric_code" autocomplete="off" class="input rounded">
                                <label class="user-label" for="editexplanation">Explanation</label>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="input-group mt-4">
                                <input required="" type="text" id="editexplanationLocal"
                                    name="editexplanation_local" name="numeric_code" autocomplete="off"
                                    class="input rounded">
                                <label class="user-label" for="editexplanationLocal">Explanation (Local)</label>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <div class="input-group" class="input rounded h-25px">
                                <input list="airlineDatalistdelay2" name="airlines_delay2" id="airlines_delay2"
                                    class="input rounded" placeholder="Select Airline">
                                <datalist id="airlineDatalistdelay2">
                                    <?php $__currentLoopData = $airlines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $airline): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option data-id="<?php echo e($airline->id); ?>"><?php echo e($airline->icao); ?> |
                                            <?php echo e($airline->iata); ?> | <?php echo e($airline->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </datalist>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-2">

                            <div class="input-group ">
                                <select id="editdelayCodeGroupsDropdown" name="editdelay_code_group" type="text"
                                    class="input rounded h-25px">
                                    <option value="">Select Delay Codes</option>
                                    <?php $__currentLoopData = $delayCodeGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($group->id); ?>"><?php echo e($group->group_name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="input-group mt-4">
                                <input required="" type="text" id="editnewGroup" name="editnew_group"
                                    autocomplete="off" class="input rounded">
                                <label class="user-label" for="editnewGroup">New Group</label>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="input-group mt-4">
                                <input required="" type="text" id="editnewGroupLocal"
                                    name="editnew_group_local" autocomplete="off" class="input rounded">
                                <label class="user-label" for="editnewGroupLocal">New Group (Local)</label>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-2">
                            <div class="input-group">
                                <select id="editemailNotificationGroupsDropdown"
                                    name="editemail_notification_group_id" type="text"
                                    class="input rounded h-25px">
                                    <option value="" disabled selected>Select Email Notification</option>
                                    <?php $__currentLoopData = $emailNotificationGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($group->id); ?>"><?php echo e($group->group_name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button" class="edit-btndelay submitButton float-end" id="edit-btndelay"
                        data-dismiss="modal">Edit Delay</button>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\delay_codes\delay_code.blade.php ENDPATH**/ ?>