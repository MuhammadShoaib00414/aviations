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
        Public Holiday
    <?php $__env->stopSection(); ?>
    <?php echo $__env->make('pages.apps.inner-navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    <div class="tab-content">
        <div class="tab-pane fade show active" id="taball" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="add-button  col-11  col-lg-2  text-md-start mt-3">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                    data-bs-target="#holiday">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add Holiday
                </button>
            </div>

            

            <div class="col ms-0 searchCol">
                <div class="d-flex align-items-center position-relative my-1">
                    <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    <input type="text" id="search-input" class="input rounded py-2 w-250px ps-15"
                        placeholder="Search">
                </div>
            </div>
            <div class="data-table table-responsive  ">

                    <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="example">
                    <thead>
                        <tr>
                            <th class="text-center align-middle w-1">No</th>
                            <th class="text-center align-middle">Name</th>
                            <th class="text-center align-middle">Date</th>
                            <th class="text-center align-middle">All Station</th>
                            <th class="text-center align-middle">Created</th>
                            <th class="text-center align-middle">Updated</th>
                            <th class="text-center align-middle">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $i = 1;
                        ?>
                        <?php $__currentLoopData = $publicHolidays; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($i++); ?></td>
                                <td><?php echo e($data->name); ?></td>
                                <td><?php echo e($data->date); ?></td>
                                <?php if($data->station_id == 1): ?>
                                    <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                            fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                            </path>
                                        </svg></td>
                                <?php else: ?>
                                    <td>
                                        <i style="color: #ff0000;">
                                            <span class="">x</span>
                                        </i>
                                    </td>
                                <?php endif; ?>
                                <?php
                                    $createdAt = $data->created_at;
                                    $updatedAt = $data->updated_at;
                                    // Ensure $createdAt and $updatedAt are instances of DateTime
                                    $createdAtObject = new DateTime($createdAt);
                                    $updatedAtObject = new DateTime($updatedAt);
                                    // Modify the dates
                                    $createdAtObject->modify('+2 days');
                                    $updatedAtObject->modify('+2 days');
                                    // Format the dates
                                    $newCreatedAt = $createdAtObject->format('Y-m-d');
                                    $newUpdatedAt = $updatedAtObject->format('Y-m-d');
                                ?>

                                <td><?php echo e($newCreatedAt); ?></td>
                                <td><?php echo e($newUpdatedAt); ?></td>

                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('Edit Leave Type')): ?>
                                            <button type="button" class="editBtn" data-bs-toggle="modal"
                                                data-bs-target="#editpublicholiday<?php echo e($data->id); ?>">Edit</button>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('Delete Leave Type')): ?>
                                            <button type="button" class="deleteBtn rounded-end" data-bs-toggle="modal"
                                                data-bs-target="#confirmDelete<?php echo e($data->id); ?>">Delete</button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <!-- Delete confirmation modal -->
                            <div class="modal fade" id="confirmDelete<?php echo e($data->id); ?>" tabindex="-1" role="dialog"
                                aria-labelledby="confirmDeleteLabel<?php echo e($data->id); ?>" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content bg-light">
                                        <div class="modal-header darkbluebg text-white px-2 py-0">
                                            <h5 class="modal-title fs-6 text-white fw-light"
                                                id="confirmDeleteLabel<?php echo e($data->id); ?>">
                                                <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>"
                                                    height="35px">
                                                Confirm Delete
                                            </h5>
                                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                                data-bs-dismiss="modal" aria-label="Close">
                                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body py-2 p-10"
                                            style="font-size: 18px;font-weight: 500;margin-bottom: 40px;margin-top: 16px;">
                                            Are you sure you want to delete public holiday "<?php echo e($data->name); ?>"?
                                        </div>
                                        <div class="modal-footer pt-0">
                                            <!-- Delete button -->
                                            <form action="<?php echo e(route('admin.public-holiday.destroy', $data->id)); ?>"
                                                method="POST">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                            <!-- Cancel button -->
                                            <button type="button" class="btn btn-secondary btn-sm"
                                                data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Edit leave type modal -->
                            <div class="modal fade" id="editpublicholiday<?php echo e($data->id); ?>" tabindex="-1"
                                role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content bg-light">
                                        <div class="modal-header darkbluebg text-white px-2 py-0">
                                            <h5 class="modal-title fs-6 text-white fw-light">
                                                <img class="py-2 px-1"
                                                    src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                                                Edit Leave Type
                                            </h5>
                                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                                data-bs-dismiss="modal" aria-label="Close">
                                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body py-2">
                                            <form action="<?php echo e(route('admin.public-holiday.update', $data->id)); ?>"
                                                method="POST">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PUT'); ?>
                                                <div class="row">
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Name</label>
                                                        <div class="input-group">
                                                            <input required type="text" name="name"
                                                                autocomplete="off" class="input rounded"
                                                                value="<?php echo e(old('name', $data->name)); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Abbr</label>
                                                        <div class="input-group">
                                                            <input required type="text" name="abbr"
                                                                autocomplete="off" class="input rounded"
                                                                value="<?php echo e(old('abbr', $data->abbr)); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Station</label>
                                                        <div class="input-group">
                                                            <select required name="station_id" class="input rounded">
                                                                <option value="">Select Station/Airport</option>
                                                                <option value="0"
                                                                    <?php echo e(old('station_id', $data->station_id) == 0 ? 'selected' : ''); ?>>
                                                                    No</option>
                                                                <option value="1"
                                                                    <?php echo e(old('station_id', $data->station_id) == 1 ? 'selected' : ''); ?>>
                                                                    Yes</option>
                                                            </select>

                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Date</label>
                                                        <div class="input-group">
                                                            <input required type="text" name="date"
                                                                autocomplete="off"
                                                                class="input rounded current_date datepicker"
                                                                value="<?php echo e(old('date', $data->date)); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Notes</label>
                                                        <div class="input-group">
                                                            <textarea name="notes" autocomplete="off" class="input rounded"><?php echo e(old('notes', $data->notes)); ?></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary btn-sm"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit"
                                                        class="btn btn-primary btn-sm">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade " id="yearTab" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  ">
                <table class="table table-bordered table-hover table-striped ops-table dataTable no-footer"
                    id="flightMessages" role="grid" aria-describedby="flightMessages_info">
                    <thead>
                        <tr class="ops-header" role="row">

                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
                </table>
            </div>
        </div>
    </div>
    <form action="<?php echo e(route('admin.public-holiday.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="modal fade" id="holiday" tabindex="-1" role="dialog" aria-labelledby="holidayLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-light">
                            <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                            Add Holiday
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Name</label>
                                <div class="input-group">
                                    <input required type="text" name="name" autocomplete="off"
                                        class="input rounded" value="<?php echo e(old('name')); ?>">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Abbr</label>
                                <div class="input-group">
                                    <input required type="text" name="abbr" autocomplete="off"
                                        class="input rounded" value="<?php echo e(old('abbr')); ?>">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Station</label>
                                <div class="input-group">
                                    <select required name="station_id" class="input rounded">
                                        <option value="">Select Station/Airport</option>
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>


                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Date</label>
                                <div class="input-group">
                                    <input required type="text" name="date" autocomplete="off"
                                        class="input rounded  current_date datepicker" value="<?php echo e(old('date')); ?>">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Notes</label>
                                <div class="input-group">
                                    <textarea name="notes" autocomplete="off" class="input rounded"><?php echo e(old('notes')); ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="submit" class="submitButton w-100px">Save Changes</button>
                    </div>
                </div>
            </div>
        </div>
    </form>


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
        var now = new Date();
        var month = (now.getMonth() + 1).toString().padStart(2, '0');
        var day = now.getDate().toString().padStart(2, '0');
        var today = now.getFullYear() + '-' + month + '-' + day;
        $('.current_dates').val(today);
    });
    $(document).ready(function() {
        // $("#toggleInput").hide();

        // $("#toggleInputButton").click(function() {
        //     $("#toggleInput").slideToggle(500);
        // });
        $('#search-input').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $('#example tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });

    });
</script>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\public-holiday\publicholiday.blade.php ENDPATH**/ ?>