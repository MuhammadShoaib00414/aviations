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
     Organisation
    <?php $__env->stopSection(); ?>
    <?php echo $__env->make('pages.apps.inner-navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="row">
        <div class="col-sm-5 d-flex mt-4">
            <label class="w-125px">Select Department</label>
            <div class="input-group w-150px">
                <select name="department_id" id="department-select" class="input rounded w-150px">
                    <option value="">Select</option>
                    <option value="all" <?php if($id === 'all'): ?> selected <?php endif; ?>>All</option>
                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($department->id); ?>"
                            <?php if($department->id == $id): ?> selected <?php endif; ?>>
                            <?php echo e($department->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>&nbsp;&nbsp;
            <a href="#" id="positions-link">
                <button type="button" class="submitButton mt-0">Submit</button>
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-3 col-sm-12 mt-5">
            <div class="border scroll-y h-lg-auto mh-650px p-3"  style="display: none;">
                <h3>
                    Auto Layout Options
                </h3>
                <div class="detailBox" >
                    <h5 class="mt-4">Page Fit Mode</h5>
                    <div class="form-check">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            None
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Page Width
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Page Height
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Fit to Page
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Print Preview
                        </span>
                    </div>
                </div>
                <div class="detailBox">
                    <h5 class="mt-4">Orientation</h5>
                    <div class="form-check">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault3"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            Top
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault3"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Bottom
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault3"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Left
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault3"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Right
                        </span>
                    </div>
                </div>
                <div class="detailBox">
                    <h5 class="mt-4">Items Vertical Alignment</h5>
                    <div class="form-check">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault4"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            Top
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault4"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            Middle
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault4"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Bottom
                        </span>
                    </div>
                </div>
                <div class="detailBox">
                    <h5 class="mt-4">tems Horizontal Alignment</h5>
                    <div class="form-check">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault5"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            Auto
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault5"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Vertical
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault5"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Horizontal
                        </span>
                    </div>
                </div>
                <div class="detailBox">
                    <h5 class="mt-4">Leaves Placement</h5>
                    <div class="form-check">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault6"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            Auto
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault6"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Normal
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault6"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Dot
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault6"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Line
                        </span>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-lg-9 col-sm-12">
            <ol class="level-3-wrapper list-style-none position-relative d-grid my-0 mx-auto ps-0 w-100">
                <?php $__currentLoopData = $heads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $head): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="mt-5">
                        <?php if($head->is_head == 1): ?>
                            <div class="bg-opacity-25 bg-dark mb-4 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    <!-- Displaying the name of the first employee under the head -->
                                    <?php if($head->employees->isNotEmpty()): ?>
                                        <?php echo e($head->employees->first()->name); ?> |
                                    <?php endif; ?>
                                    FRA
                                </div>
                                <div class="d-flex">
                                    <?php if($head->user): ?>
                                        <img src="<?php echo e(asset('uploads/avatar/' . $head->user->avatar)); ?>" height="35px" class="rounded">
                                    <?php else: ?>
                                        <img src="/storage/uploads/avatar/avatar.png" height="35px" class="rounded">
                                    <?php endif; ?>
                                    <span class="fs-5 text-dark ms-2 mt-2"><?php echo e($head->name); ?></span>
                                </div>
                            </div>
                        <?php endif; ?>
                        <ol class="level-4-wrapper position-relative w-75 ms-auto list-style-none ps-0">
                            <?php $__currentLoopData = $head->employees->skip(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <h4 class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                            <?php echo e($employee->name); ?> | FRA
                                        </div>
                                        <div class="d-flex">
                                            <?php if($employee->user->avatar): ?>
                                                <img src="<?php echo e(asset('uploads/avatar/' . $employee->user->avatar)); ?>" height="35px" class="rounded">
                                            <?php else: ?>
                                                <img src="/storage/uploads/avatar/avatar.png" height="35px" class="rounded">
                                            <?php endif; ?>
                                            <span class="fs-7 text-dark ms-2 mt-2"><?php echo e($employee->position->report_to); ?></span>
                                        </div>
                                    </h4>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ol>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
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
   document.addEventListener('DOMContentLoaded', function() {
        const departmentSelect = document.getElementById('department-select');
        const positionsLink = document.getElementById('positions-link');

        departmentSelect.addEventListener('change', function() {
            const selectedDepartmentId = this.value;
            if (selectedDepartmentId) {
                positionsLink.href = `/organisation-department/${selectedDepartmentId}`;
            } else {
                positionsLink.href = '#';
            }
        });

        // Set the positions link href initially based on the selected department
        const selectedDepartmentId = departmentSelect.value;
        if (selectedDepartmentId) {
            positionsLink.href = `/organisation-department/${selectedDepartmentId}`;
        } else {
            positionsLink.href = '#';
        }
    });
</script>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\Department\inner-organisation.blade.php ENDPATH**/ ?>