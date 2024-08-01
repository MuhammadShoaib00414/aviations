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
        Add Library
    <?php $__env->stopSection(); ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-8 d-flex mt-4">
                <label class="w-175px">Location</label>
                <div class="dropdown w-100">
                    <input type="text" class="form-control dropdown-toggle input rounded h-25px w-200px" id="location" data-bs-toggle="dropdown"
                        aria-expanded="false" placeholder="Select An Location">
                    <ul class="dropdown-menu" aria-labelledby="location">
                        <li>
                            <input type="checkbox" id="selectAll" class="dropdown-item">
                            <label for="selectAll">Select All</label>
                        </li>
                        <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <input type="checkbox" id="location<?php echo e($location->id); ?>" class="dropdown-item"
                                    value="<?php echo e($location->id); ?>">
                                <label
                                    for="location<?php echo e($location->id); ?>"><?php echo e($location->iata_code . '-' . $location->icao_code); ?></label>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4" id="nameDiv">
                <label class="w-175px">Name</label>
                <div class="input-group">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px"
                        value="" id="name">
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Abbr</label>
                <div class="input-group">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px"
                        value="" id="abbr">
                </div>

            </div>
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-425px">Folder</label>
                <div class="input-group me-6">
                    <select type="text" class="input rounded w-200px" id="folder_id" name="folder_id">
                    <option value="" selected>Select Folder</option>
                            <?php $__currentLoopData = $folders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $folder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($folder->id); ?>"><?php echo e($folder->name); ?></option>
                                <?php $__currentLoopData = $folder->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($child->id); ?>">-- <?php echo e($child->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <label class=" w-350px">New Folder</label>
                <div class="input-group">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px"
                        value="" id="new_folder">
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Type</label>
                <div class="input-group">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px"
                        value="" id="type">
                </div>

            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Issue Date</label>
                <div class="input-group">
                    <input required="" type="date" name="text" autocomplete="off" class="input rounded w-200px"
                        value="" id="issue_date">
                </div>

            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Effective Date</label>
                <div class="input-group">
                    <input required="" type="date" name="text" autocomplete="off" class="input rounded w-200px"
                        value="" id="effective_date">
                </div>

            </div>
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-125px">Read & Sign</label>
                <div class="input-group ms-6 w-25px">
                    <input required="" type="checkbox" id="toggleInputButton" name="text" autocomplete="off"
                        class="input rounded w-20px h-20px" value="">
                </div>

            </div>
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Edition No</label>
                <div class="input-group ">
                    <input required="" type="text" name="text" autocomplete="off"
                        class="input rounded w-200px" value="" id="edition">
                </div>

            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Details / Notes</label>
                <div class="input-group">
                    <textarea required="" name="text" autocomplete="off" class="input rounded w-200px" id="details"></textarea>
                </div>

            </div>
            <div class="col-sm-8 d-flex mt-4 ps-0">
                <button class="submitButton w-50px" onclick="library_save()">Add</button>
            </div>

        </div>
    </div>
    <div class="modal fade" id="readAndsignModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Assign Document</h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="assignForm">
                    <div class="form-group">
                        <label for="userSelect">Select User:</label>
                        <select class="form-control target-dropdown" id="userSelect">
                            <?php $__currentLoopData = $users ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($user->id); ?>"><?php echo e($user->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="timeLimit">Time Limit:</label>
                        <input type="datetime-local" class="form-control target-time-limit" id="timeLimit">
                    </div>
                    <button type="submit" class="btn btn-primary">Assign</button>
                </form>
            </div>
        </div>
    </div>
</div>
    <?php $__env->startPush('scripts'); ?>
        <script>
            $(document).ready(function() {
                var selectAllCheckbox = document.getElementById('selectAll');
                var locationCheckboxes = document.querySelectorAll('.dropdown-item:not(#selectAll)');

                selectAllCheckbox.addEventListener('change', function() {
                    locationCheckboxes.forEach(function(checkbox) {
                        checkbox.checked = selectAllCheckbox.checked;
                    });
                });

                locationCheckboxes.forEach(function(checkbox) {
                    checkbox.addEventListener('change', function() {
                        if (!this.checked) {
                            selectAllCheckbox.checked = false;
                        } else {
                            var allChecked = true;
                            locationCheckboxes.forEach(function(locationCheckbox) {
                                if (!locationCheckbox.checked) {
                                    allChecked = false;
                                }
                            });
                            selectAllCheckbox.checked = allChecked;
                        }
                    });
                });
            });
            $('#toggleInputButton').change(function() {
                if ($(this).is(":checked")) {
                    $('#readAndsignModal').modal('show');
                } else {
                    $('#readAndsignModal').modal('hide');
                }
            });

        $('#assignForm').submit(function(e) {
            e.preventDefault();
            $('#readAndsignModal').modal('hide'); 
            $('#addnewlibrarymodal').modal('show'); 
        });

            // function library_save() {
            //     var selectedLocations = [];
            //     $('input[type=checkbox].dropdown-item:checked').each(function() {
            //         var value = $(this).val();
            //         if (value !== 'on') {
            //             selectedLocations.push(value);
            //         }
            //     });

            //     var name = $('#name').val();
            //     var abb = $('#abbr').val();
            //     var folder_id = $('#folder_id').val();
            //     var new_folder = $('#new_folder').val();
            //     var type = $('#type').val();
            //     var issue_date = $('#issue_date').val();
            //     var effective_date = $('#effective_date').val();
            //     var edition = $('#edition').val();
            //     var details = $('#details').val();

            //     console.log('the selected locations are', selectedLocations);
            //     $.ajax({
            //         type: 'POST',
            //         url: 'library/library_save',
            //         data: {
            //             location: selectedLocations,
            //             name: name,
            //             abbr: abb,
            //             folder_id: folder_id,
            //             new_folder: new_folder,
            //             type: type,
            //             issue_date: issue_date,
            //             effective_date: effective_date,
            //             edition: edition,
            //             details: details,
            //         },
            //         headers: {
            //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //         },
                    // success: function(response) {
                    //     console.log(response);

                    //     Swal.fire({
                    //         icon: 'success',
                    //         title: response.message,
                    //         confirmButtonText: 'OK',
                    //     }).then((result) => {
                    //         if (result.isConfirmed) {
                    //             window.location.href = response.redirect;
                    //         }
                    //     });
                    // },
            //         error: function() {
            //             Swal.fire({
            //                 icon: 'error',
            //                 title: 'Error occurred.',
            //                 confirmButtonText: 'OK',
            //             });
            //         },
            //     });
            // }
            function library_save() {
                const selectedUser = $('#userSelect').val();
                const timeLimit = $('#timeLimit').val();

                var selectedLocations = [];
                $('input[type=checkbox].dropdown-item:checked').each(function() {
                    var value = $(this).val();
                    if (value !== 'on') {
                        selectedLocations.push(value);
                    }
                });
                var id = $('#library_id').val();
                var name = $('#name').val();
                var abb = $('#abbr').val();
                var folder_id = $('#folder_id').val();
                var new_folder = $('#new_folder').val();
                var type = $('#type').val();
                var issue_date = $('#issue_date').val();
                var effective_date = $('#effective_date').val();
                var edition = $('#edition').val();
                var details = $('#details').val();

                console.log('the selected locations are', selectedLocations);

                var data = {
                    id: id,
                    location: selectedLocations,
                    name: name,
                    abbr: abb,
                    folder_id: folder_id,
                    new_folder: new_folder,
                    type: type,
                    issue_date: issue_date,
                    effective_date: effective_date,
                    edition: edition,
                    details: details,
                    selectedUser: selectedUser,
                    timeLimit: timeLimit
                };

                $.ajax({
                    type: 'POST',
                    url: 'library/library_save',
                    data: data,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        console.log(response);
                        $('#readAndsignModal').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: response.message,
                            confirmButtonText: 'OK',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = response.redirect;
                            }
                        });
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error occurred.',
                            confirmButtonText: 'OK',
                        });
                    },
                });
            }

           
        </script>
    <?php $__env->stopPush(); ?>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\library\add-library.blade.php ENDPATH**/ ?>