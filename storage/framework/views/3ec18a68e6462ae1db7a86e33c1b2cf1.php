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
        Department Positions
    <?php $__env->stopSection(); ?>
    <?php echo $__env->make('pages.apps.inner-navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
            data-bs-target="#addNewPosition">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add Position
        </button>

    </div>
    <div class="row mt-2">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" id="search-input" class="input rounded py-2 w-250px ps-15" placeholder="Search">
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
        <table class="table  dataTable no-footer mt-4 tableStandard" id="example">

            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Name</th>
                    <th class="text-center align-middle text-nowrap px-5">Reports To</th>
                    <th class="text-center align-middle text-nowrap px-5">Alternate Reports To</th>
                    <th class="text-center align-middle text-nowrap px-5">Department </th>
                    <th class="text-center align-middle text-nowrap px-5">Head</th>
                    <th class="text-center align-middle text-nowrap px-5">Type</th>
                    <th class="text-center align-middle text-nowrap px-5">Show All Leave Requests</th>
                    <th class="text-center align-middle text-nowrap px-5">Last Updated</th>
                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $positions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $position): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="text-center align-middle"><?php echo e($index + 1); ?></td>
                        <td class="text-start text-nowrap"><?php echo e($position->name); ?></td>
                        <td class="text-start text-nowrap report-to-cell" data-id="<?php echo e($position->id); ?>"
                            style="cursor:pointer;">
                            <span class="report-to-text"><?php echo e($position->report_to ?? 'N/A'); ?></span>
                            <select class="form-control report-to-dropdown d-none">
                                <option value="" >N/A
                                </option>
                                <?php $__currentLoopData = $positions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pos): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($pos->name); ?>"
                                        <?php echo e($pos->id == $position->report_to ? 'selected' : ''); ?>><?php echo e($pos->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                
                            </select>
                        </td>


                        <td class="text-start text-nowrap alternate-report-to-cell" data-id="<?php echo e($position->id); ?>"
                            style="cursor:pointer;">
                            <input type="hidden" name="alternate_report" value="alternate_report"
                                id="alternate_report">
                            <span class="alternate-report-to-text"><?php echo e($position->alternate_report_to ?? 'N/A'); ?></span>
                            <select class="form-control alternate-report-to-dropdown d-none">
                                <option value="" >N/A
                                </option>
                                <?php $__currentLoopData = $positions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pos): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($pos->name); ?>"
                                        <?php echo e($pos->id == $position->alternate_report_to ? 'selected' : ''); ?>>
                                        <?php echo e($pos->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                
                            </select>
                        </td>
                        <td class="text-start text-nowrap"><?php echo e($position->department->name ?? 'N/A'); ?></td>
                        <td class="text-center align-middle">
                            <?php if($position->is_head): ?>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-check-lg text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path
                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                    </path>
                                </svg>
                            <?php else: ?>
                                <i style="color: #ff0000;">
                                    <span class="">x</span>
                                </i>
                            <?php endif; ?>
                        </td>
                        <td class="text-center align-middle"><?php echo e($position->type); ?></td>
                        <td class="text-center align-middle">
                            <!-- Show All Leave Requests Logic Here -->
                        </td>
                        <td class="text-center align-middle"><?php echo e($position->updated_at->format('Y-m-d H:i')); ?></td>
                        <td class="text-center align-middle">
                            <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                    data-bs-target="#editPositionModal" data-id="<?php echo e($position->id); ?>">Edit</button>
                                <button type="button" class="deleteBtn deleteBtns rounded-end"
                                    data-id="<?php echo e($position->id); ?>">Delete</button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>

        </table>

        <!-- Edit Position Modal -->

        <!-- Edit Position Modal -->
        <div class="modal fade" id="editPositionModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-light">
                            <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                            Edit Position
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <form id="editPositionForm" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <input type="hidden" name="id" autocomplete="off" class="input rounded"
                                value="">
                            <div class="row">
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-175px">Name</label>
                                    <div class="input-group w-75">
                                        <input required type="text" name="name" autocomplete="off"
                                            class="input rounded" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-175px">Department</label>
                                    <div class="input-group w-75">
                                        <select name="department_id" class="input rounded">
                                            <option value="">Select</option>
                                            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($department->id); ?>"><?php echo e($department->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-175px">Type</label>
                                    <div class="input-group w-75">
                                        <select name="type" class="input rounded">
                                            <option value="staff">Staff</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-3">
                                    <label class="w-175px">Head of Department</label>
                                    <div class="input-group w-75 form-check">
                                        <input class="form-check-input border-dark border-opacity-50 h-20px w-20px"
                                            type="checkbox" name="is_head" value="1" id="editIsHead">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer pt-0 pe-0">
                                
                                <button type="submit" class="submitButton">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="modal fade" id="addNewPosition" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-light">
                            <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                            Add New Position
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <form id="addNewPositionForm" method="POST"
                            action="<?php echo e(route('admin.department-positions.store')); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="row">
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-175px">Name</label>
                                    <div class="input-group w-75">
                                        <input required type="text" name="name" autocomplete="off"
                                            class="input rounded" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-175px">Department</label>
                                    <div class="input-group w-75">
                                        <select name="department" class="input rounded">
                                            <option value="">Select</option>
                                            <!-- Assuming you have a departments collection passed to the view -->
                                            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($department->id); ?>">
                                                    <?php echo e($department->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-175px">Type</label>
                                    <div class="input-group w-75">
                                        <select name="type" class="input rounded">
                                            <option value="">Select</option>
                                            <!-- Assuming you have types collection or you can define them directly here -->
                                            <option value="staff">Staff</option>
                                            
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-3">
                                    <label class="w-175px">Head of Department</label>
                                    <div class="input-group w-75 form-check">
                                        <input class="form-check-input border-dark border-opacity-50 h-20px w-20px"
                                            type="checkbox" name="is_head" value="1" id="defaultCheck1">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer pt-0">
                                <button type="submit" class="submitButton">Add</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Delete Confirmation Modal -->
        <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-light">
                            <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                            Confirm Deletion
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <p>Are you sure you want to delete this position?</p>
                        <form id="deletePositionForm" method="POST" action="">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <div class="modal-footer pt-0">
                                <button type="button" class="submitButton" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="submitButton">Delete</button>
                            </div>
                        </form>
                    </div>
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
<script>
    $(document).ready(function() {
        // Handle click on the "Reports To" cell to show the dropdown
        $(document).on('click', '.report-to-cell', function() {
            var $cell = $(this);
            $cell.find('.report-to-text').addClass('d-none');
            $cell.find('.report-to-dropdown').removeClass('d-none').focus();
        });
        $(document).on('change', '.report-to-dropdown', function() {
            var $dropdown = $(this);
            var newReportToId = $dropdown.val();
            var positionId = $dropdown.closest('.report-to-cell').data('id');
            $.ajax({
                url: '/positions-update/' + positionId,
                method: 'POST',
                data: {
                    _token: '<?php echo e(csrf_token()); ?>',
                    report_to: newReportToId
                },
                success: function(response) {
                    var newReportToName = $dropdown.find('option:selected').text();
                    $dropdown.addClass('d-none');
                    $dropdown.siblings('.report-to-text').text(newReportToName).removeClass(
                        'd-none');
                    window.location.reload();
                },
                error: function(xhr, status, error) {
                    console.error('Error updating report_to:', error);
                }
            });
        });

        // Handle click outside the dropdown to save and hide it
        $(document).on('click', function(event) {
            if (!$(event.target).closest('.report-to-cell').length) {
                $('.report-to-dropdown').each(function() {
                    var $dropdown = $(this);
                    if (!$dropdown.hasClass('d-none')) {
                        $dropdown.addClass('d-none');
                        $dropdown.siblings('.report-to-text').removeClass('d-none');
                    }
                });
            }
        });


        $(document).on('click', '.alternate-report-to-cell', function() {
            var $cell = $(this);
            $cell.find('.alternate-report-to-text').addClass('d-none');
            $cell.find('.alternate-report-to-dropdown').removeClass('d-none').focus();
        });
        $(document).on('change', '.alternate-report-to-dropdown', function() {
            var $dropdown = $(this);
            // var $alternate_report = $('#alternate_report').val();

            var newReportToId = $dropdown.val();
            var positionId = $dropdown.closest('.alternate-report-to-cell').data('id');
            $.ajax({
                url: '/positions-update/' + positionId,
                method: 'POST',
                data: {
                    _token: '<?php echo e(csrf_token()); ?>',
                    alternate_report_to: newReportToId
                },
                success: function(response) {
                    var newReportToName = $dropdown.find('option:selected').text();
                    $dropdown.addClass('d-none');
                    $dropdown.siblings('.alternate-report-to-text').text(newReportToName)
                        .removeClass(
                            'd-none');
                    window.location.reload();
                },
                error: function(xhr, status, error) {
                    console.error('Error updating report_to:', error);
                }
            });
        });

        // Handle click outside the dropdown to save and hide it
        $(document).on('click', function(event) {
            if (!$(event.target).closest('.report-to-cell').length) {
                $('.report-to-dropdown').each(function() {
                    var $dropdown = $(this);
                    if (!$dropdown.hasClass('d-none')) {
                        $dropdown.addClass('d-none');
                        $dropdown.siblings('.report-to-text').removeClass('d-none');
                    }
                });
            }
        });
    });


    $('#search-input').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#example tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Handle the edit button click event
        $(document).on('click', '.editBtn', function() {
            var positionId = $(this).data('id');
            // Fetch the position details using AJAX or preload them in a data attribute
            $.get('/department-positions/' + positionId, function(data) {
                $('#editPositionForm').attr('action', '/department-positions/' + positionId);
                $('#editPositionForm input[name="id"]').val(positionId);
                $('#editPositionForm input[name="name"]').val(data.name);
                $('#editPositionForm select[name="department_id"]').val(data.department_id);
                $('#editPositionForm select[name="type"]').val(data.type);
                $('#editIsHead').prop('checked', data.is_head);
                $('#editPositionModal').modal('show');
            });
        });


        // Handle the delete button click event
        $(document).on('click', '.deleteBtns', function() {
            var positionId = $(this).data('id');
            $('#deletePositionForm').attr('action', '/department-positions/' + positionId);
            $('#deleteConfirmationModal').modal('show');
        });

    });
</script>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\Department\inner-position.blade.php ENDPATH**/ ?>