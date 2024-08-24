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
    Edit Library
    <?php $__env->stopSection(); ?>



    <div class="">
        <div class="row">
            <div class="col-sm-8 d-flex mt-4">
                <label class="w-175px me-2">Location</label>
                <div class="dropdown">
                    <input type="text" class="form-control dropdown-toggle" id="location" data-bs-toggle="dropdown"
                        aria-expanded="false" value="" autocomplete="off">
                    <ul class="dropdown-menu" aria-labelledby="location">
                        <li>
                            <input type="checkbox" id="selectAll" class="dropdown-item">
                            <label for="selectAll">Select All</label>
                        </li>
                        <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>
                            <input type="checkbox" id="location<?php echo e($location->id); ?>" class="dropdown-item"
                                value="<?php echo e($location->id); ?>"
                                <?php if($library->libraryLocations->pluck('location_id')->contains($location->id)): ?> checked
                            <?php endif; ?>>
                            <label
                                for="location<?php echo e($location->id); ?>"><?php echo e($location->iata_code . '-' . $location->icao_code); ?></label>
                        </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
            <br>
            <div class="col-sm-8 d-flex mt-4" id="nameDiv">
                <label class="w-175px">Name</label>
                <div class="input-group">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px"
                        value="<?php echo e($library->name ?? ''); ?>" id="name">
                </div>
            </div><br>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Abbr</label>
                <div class="input-group">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px"
                        value="<?php echo e($library->abbr ?? ''); ?>" id="abbr">
                </div>

            </div><br>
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
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px" value=""
                        id="new_folder">
                </div>
            </div>
            <br>
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Type</label>
                <div class="input-group">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px"
                        value="<?php echo e($library->type ?? ''); ?>" id="type">
                </div>

            </div><br>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Issue Date</label>
                <div class="input-group">
                    <input required="" type="date" name="text" autocomplete="off" class="input rounded w-200px"
                        value="<?php echo e($library->issue_date ?? ''); ?>" id="issue_date">
                </div>

            </div>
            <br>
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Effective Date</label>
                <div class="input-group">
                    <input required="" type="date" name="text" autocomplete="off" class="input rounded w-200px"
                        value="<?php echo e($library->effective_date ?? ''); ?>" id="effective_date">
                </div>

            </div><br>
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
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px"
                        value="<?php echo e($library->edition_no ?? ''); ?>" id="edition">
                </div>

            </div><br>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Details / Notes</label>
                <div class="input-group">
                    <textarea required="" name="text" autocomplete="off" class="input rounded w-200px"
                        id="details"><?php echo e($library->details ?? ''); ?></textarea>
                </div>


            </div>
            <input type="hidden" id="assigned_by"
                value="<?php echo e($library->readAndSign->first()->assigned_by ?? Auth::user()->id); ?>">

            <div class="col-sm-8 d-flex mt-4 ps-0">
                <button class="submitButton w-80px" onclick="library_save()">Update</button>
            </div>

        </div>
    </div>
    <!-- Modal content -->
    <div class="modal fade" id="readAndsignModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Assign Document</h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="assignForm">
                        <div class="form-group">
                            <div class="form-group">
                                <label for="departmentSelect">Department</label>
                                <select class="form-control" id="departmentSelect">
                                    <option value="">Select Department</option>
                                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($department->id); ?>"
                                        <?php echo e(isset($library->readAndSign->first()->department_id) && $library->readAndSign->first()->department_id == $department->id ? 'selected' : ''); ?>>
                                        <?php echo e($department->name); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="positionSelect">Position</label>
                                <select class="form-control" id="positionSelect" multiple="multiple">
                                    <option value="">Select Position</option>
                                    <?php $__currentLoopData = $positions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $position): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($position->id); ?>"
                                        <?php echo e(isset($library->readAndSign->first()->position_id) && in_array($position->id, $library->readAndSign->pluck('position_id')->toArray()) ? 'selected' : ''); ?>>
                                        <?php echo e($position->name); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="employeeSelect">Employee</label>
                                <select class="form-control" id="employeeSelect" multiple="multiple">
                                    <option value="">Select Employee</option>
                                    <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($employee->id); ?>"
                                        <?php echo e(isset($library->readAndSign->first()->employee_id) && in_array($employee->id, $library->readAndSign->pluck('employee_id')->toArray()) ? 'selected' : ''); ?>>
                                        <?php echo e($employee->name); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="timeLimit">Time Limit:</label>
                            <input type="datetime-local" class="form-control target-time-limit" id="timeLimit"
                                value="<?php echo e($library->readAndSign->first()->time_limit ?? ''); ?>">
                        </div>

                        <button type="submit" class="btn btn-primary">Assign</button>
                    </form>
                </div>
            </div>
        </div>
    </div>



    <?php $__env->startPush('scripts'); ?>
    <!-- Add these in your layout file if not already included -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#userSelect').select2({
            dropdownParent: $('#readAndsignModal'), // Ensures the dropdown is within the modal
            width: '100%' // Adjusts the width to fit the container
        });
        var selectAllCheckbox = document.getElementById('selectAll');
        var locationCheckboxes = document.querySelectorAll('.dropdown-item:not(#selectAll)');
        var locationInput = document.getElementById('location');
        var folderSelect = document.getElementById('folder_id');

        // Function to update the input field with selected locations
        function updateLocationInput() {
            var selectedLocations = [];
            locationCheckboxes.forEach(function(checkbox) {
                if (checkbox.checked) {
                    var label = checkbox.nextElementSibling.textContent;
                    selectedLocations.push(label);
                }
            });
            locationInput.value = selectedLocations.join(', ');
        }

        // Function to set the selected folder in the dropdown
        function updateFolderSelect() {
            // Set the folder dropdown to the selected folder
            var selectedFolderId = "<?php echo e($library->folder_id ?? ''); ?>";
            if (selectedFolderId) {
                folderSelect.value = selectedFolderId;
            }
        }

        // Initialize the input field with selected locations
        updateLocationInput();

        // Initialize the folder select with the selected folder
        updateFolderSelect();

        selectAllCheckbox.addEventListener('change', function() {
            locationCheckboxes.forEach(function(checkbox) {
                checkbox.checked = selectAllCheckbox.checked;
            });
            updateLocationInput(); // Update the input field when "Select All" is toggled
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
                updateLocationInput(); // Update the input field when any checkbox is toggled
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

    function library_save() {
        const selectedUser = $('#userSelect').val();
        const timeLimit = $('#timeLimit').val();
        const assignedBy = $('#assigned_by').val();

        var selectedLocations = [];
        $('input[type=checkbox].dropdown-item:checked').each(function() {
            var value = $(this).val();
            if (value !== 'on') {
                selectedLocations.push(value);
            }
        });

        // Outside modal fields
        var id = "<?php echo e($library->id); ?>";
        var name = $('#name').val();
        var abb = $('#abbr').val();
        var folder_id = $('#folder_id').val();
        var new_folder = $('#new_folder').val();
        var type = $('#type').val();
        var issue_date = $('#issue_date').val();
        var effective_date = $('#effective_date').val();
        var edition = $('#edition').val();
        var details = $('#details').val();

        // Inside modal fields
        var department_id = $('#departmentSelect').val();
        var position_id = $('#positionSelect').val(); // This returns an array
        var employee_id = $('#employeeSelect').val(); // This returns an array

        console.log('The selected locations are', selectedLocations);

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
            timeLimit: timeLimit,
            assigned_by: assignedBy,
            department_id: department_id,
            position_id: position_id,
            employee_id: employee_id
        };

        $.ajax({
            type: 'POST',
            url: '<?php echo e(route('admin.library_save')); ?>', // Ensure this route exists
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
    <script>
    $(document).ready(function() {
        // Initialize Select2 for multiple selections
        $('#positionSelect').select2({
            width: '100%',
            multiple: true,
            placeholder: 'Select Positions'
        });
        $('#employeeSelect').select2({
            width: '100%',
            multiple: true,
            placeholder: 'Select Employees'
        });

        // When a department is selected, load the related positions
        $('#departmentSelect').change(function() {
            let departmentId = $(this).val();
            if (departmentId) {
                $.ajax({
                    url: '/positions-by-department', // Direct URL instead of route name
                    method: 'GET',
                    data: {
                        department_id: departmentId
                    },
                    success: function(positions) {
                        let positionDropdown = $('#positionSelect');
                        positionDropdown.empty();
                        $.each(positions, function(key, position) {
                            positionDropdown.append('<option value="' + position
                                .id + '">' + position.name + '</option>');
                        });
                    }
                });
            }
        });

        // When positions are selected, load the related employees
        $('#positionSelect').change(function() {
            let positionIds = $(this).val();
            if (positionIds.length > 0) {
                $.ajax({
                    url: '/employees-by-positions', // Direct URL instead of route name
                    method: 'GET',
                    data: {
                        position_ids: positionIds
                    },
                    success: function(employees) {
                        let employeeDropdown = $('#employeeSelect');
                        employeeDropdown.empty();
                        $.each(employees, function(key, employee) {
                            employeeDropdown.append('<option value="' + employee
                                .id + '">' + employee.name + '</option>');
                        });
                    }
                });
            }
        });

        // Toggle the modal based on the checkbox state
        $('#toggleInputButton').change(function() {
            if ($(this).is(":checked")) {
                $('#readAndsignModal').modal('show');
            } else {
                $('#readAndsignModal').modal('hide');
            }
        });

        // Handle form submission for assigning documents
        $('#assignForm').submit(function(e) {
            e.preventDefault();
            $('#readAndsignModal').modal('hide');
            $('#addnewlibrarymodal').modal('show');
        });
    });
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
<?php endif; ?><?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\library\editLibrary.blade.php ENDPATH**/ ?>