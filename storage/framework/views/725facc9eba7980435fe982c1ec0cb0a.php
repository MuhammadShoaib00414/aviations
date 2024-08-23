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
    <style>
        #emailGroupsTable_filter {
            display: none;
        }
    </style>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">
    <?php $__env->startSection('title', 'Delay Diversion'); ?>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page">Email Notification</a></li>
                <li><a href="#">Delay Diversion</a></li>
            </ul>
        </div>
    </div>
    <div class="add-button  col-11  col-lg-3  text-md-start mt-2">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 " data-bs-toggle="modal"
        data-bs-target="#<?php echo e($modalId); ?>">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add New Email Group
        </button>
    </div>
    <div class="row mt-2">
        <div class="col searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                class="input rounded py-2 w-250px ps-15" placeholder="Search">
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
        <table class="table  dataTable mt-4 tableStandard" id="emailGroupsTable">
            <thead>
                <tr>
                    <th class="text-nowrap px-5 w-1">No</th>
                    <th class="text-nowrap px-5">Group Name</th>
                    <th class="text-nowrap px-5">Email Address</th>
                    <th class="text-nowrap px-5">Diverted Flights</th>
                    <th class="text-nowrap px-5">Auto Created Flights</th>
                    <th class="text-nowrap px-5">Disabled</th>
                    <th class="text-nowrap px-5">Details</th>
                    <th class="text-nowrap px-5">Actions</th>
                </tr>
            </thead>
        </table>
    </div>
    <div class="modal fade" id="<?php echo e($modalId); ?>" tabindex="-1" role="dialog" aria-labelledby="<?php echo e($modalLabel); ?>"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-light" id="<?php echo e($modalLabel); ?>">
                    <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                    <?php echo e($modalTitle); ?>

                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-2">

                <div class="row">
                    <div class="col-sm-12 my-5 d-flex">
                        <label class="mb-0 w-125px"><?php echo e($groupNameLabel); ?></label>
                        <div class="input-group">
                            <input required="" type="text" name="group_name" autocomplete="off"
                                class="input rounded">
                        </div>
                    </div>
                    <div class="col-sm-12 mt-2 d-flex">
                        <label class="mb-0 w-125px">Email Addresses</label>
                        <div class="input-group mb-2">
                            <textarea required="" type="text" name="email_addresses" autocomplete="off" class="input rounded" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="col-sm-12 mt-2 d-flex">

                        <label class="w-125px text-start mt-1">Diverted Flights</label>
                        <div class="form-check ps-0 pe-10">
                            <input name="diverted_flights" class="mt-2 border-0" type="checkbox" role="switch"
                                id="divertedFlightsSwitch">
                        </div>
                        <label class="w-150px text-start mt-1">Auto Created
                            Flights</label>
                        <div class="form-check ps-0 pe-10">
                            <input name="auto_created_flights" class="mt-2 border-0" type="checkbox"
                                role="switch" id="autoCreatedFlightsSwitch">
                        </div>
                        <label class="w-50px text-start mt-1">Disabled</label>
                        <div class="form-check">
                            <input name="disabled" class="mt-2 border-0" type="checkbox" role="switch"
                                id="disabledSwitch">
                        </div>
                    </div>
                    <div class="col-sm-12 mt-2 d-flex">
                        <label class="mb-0 w-125px">Details</label>
                        <div class="input-group mb-2">
                            <textarea required="" type="text" name="details" autocomplete="off" class="input rounded" rows="3"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="submitButton w-125px" id="submitFormBtn"><?php echo e($submitButtonLabel); ?></button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="editEmailGroupModal" tabindex="-1" role="dialog"
    aria-labelledby="editEmailGroupLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold" id="editEmailGroupLabel">
                    <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                    Edit Email Group
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-2">
                <div class="row mt-3">
                    <div class="col-sm-12 d-flex">
                        <label class="mb-0 w-125px">Group Name</label>
                        <div class="input-group">
                            <input required="" type="text" name="editgroup_name" autocomplete="off"
                                class="input rounded">
                        </div>
                    </div>
                    <div class="col-sm-12 mt-2 d-flex">
                        <label class="mb-0 w-125px">Email Addresses</label>
                        <div class="input-group">
                            <textarea required="" type="text" name="editemail_addresses" autocomplete="off" class="input rounded"
                                rows="3"></textarea>
                        </div>
                    </div>
                    <div class="col-sm-12 mt-2 d-flex">
                        <label class="w-125px text-start mt-1">Diverted Flights</label>
                        <div class="form-check ps-0 pe-10">
                            <input name="editdiverted_flights" class="mt-2 border-0" type="checkbox"
                                role="switch" id="editdivertedFlightsSwitch">
                        </div>
                        <label class="w-150px text-start mt-1">Auto Created
                            Flights</label>
                        <div class="form-check ps-0 pe-10">
                            <input name="editauto_created_flights" class="mt-2 border-0" type="checkbox"
                                role="switch" id="editautoCreatedFlightsSwitch">
                        </div>
                        <label class="w-50px text-start mt-1">Disabled</label>
                        <div class="form-check">
                            <input name="editdisabled" class="mt-2 border-0" type="checkbox" role="switch"
                                id="editdisabledSwitch">
                        </div>
                    </div>
                    <div class="col-sm-12 mt-2 d-flex">
                        <label class="mb-0 w-125px">Details</label>
                        <div class="input-group">
                            <textarea required="" type="text" name="editdetails" autocomplete="off" class="input rounded"
                                rows="3"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="submitButton" id="editemailbtn">Update</button>
            </div>
        </div>
    </div>
</div>
    <?php $__env->startPush('scripts'); ?>
        <script>
            $(document).ready(function() {

                $('#<?php echo e($modalId); ?>').on('hidden.bs.modal', function() {
                    resetFormFields();
                });
                $('#<?php echo e($modalId); ?>').on('show.bs.modal', function(e) {
                    if ($(e.relatedTarget).hasClass('add-new-btn')) {
                        resetFormFields();
                    }
                });
                $('#submitFormBtn').on('click', function() {
                    var formData = {
                        group_name: $('input[name="group_name"]').val(),
                        email_addresses: $('textarea[name="email_addresses"]').val(),
                        diverted_flights: $('#divertedFlightsSwitch').prop('checked') ? 1 : 0,
                        auto_created_flights: $('#autoCreatedFlightsSwitch').prop('checked') ? 1 : 0,
                        details: $('textarea[name="details"]').val(),
                        disabled: $('#disabledSwitch').prop('checked') ? 1 : 0,
                    };
                    var url = "<?php echo e(route('admin.emailNotificationGroups.store')); ?>";

                    $.ajax({
                        type: 'POST',
                        url: url,
                        headers: {
                            'X-CSRF-TOKEN': "<?php echo e(csrf_token()); ?>",
                        },
                        data: formData,
                        success: function(data) {
                            console.log(data);
                            $('#<?php echo e($modalId); ?>').modal('hide');
                            $('#emailGroupsTable').DataTable().ajax.reload();
                            Swal.fire({
                                icon: 'success',
                                title: 'Added Successfully',
                                text: 'The data has been Added successfully!',
                            });
                        },
                        error: function(xhr, textStatus, errorThrown) {
                            var response = xhr.responseJSON;
                            Swal.fire({
                                icon: 'error',
                                title: 'Something Wrong!!',
                                text: 'Something Wrong!!',
                            });
                            if (response.errors) {
                                console.log(response.errors);
                            } else {
                                console.error(xhr.responseText);
                            }
                        }
                    });
                });
                $('#emailGroupsTable').DataTable({
                    processing: true,
                    serverSide: true,
                    searching: true,
                    ajax: "<?php echo e(route('admin.emailNotificationGroups.index')); ?>",
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            }
                        },
                        {
                            data: 'group_name',
                            name: 'group_name'
                        },
                        {
                            data: 'email_addresses',
                            name: 'email_addresses'
                        },
                        {
                            data: 'diverted_flights',
                            name: 'diverted_flights',
                            render: function(data) {
                                return data ?
                                    '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"class="bi bi-check-lg text-success h-15px w-15px" viewBox="0 0 16 16"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"></path></svg>' :
                                    '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16"><path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path></svg>';
                            }
                        },
                        {
                            data: 'auto_created_flights',
                            name: 'auto_created_flights',
                            render: function(data) {
                                return data ?
                                    '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"class="bi bi-check-lg text-success h-15px w-15px" viewBox="0 0 16 16"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"></path></svg>' :
                                    '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16"><path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path></svg>';
                            }
                        },
                        {
                            data: 'disabled',
                            name: 'disabled',
                            render: function(data) {
                                return data ?
                                    '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"class="bi bi-check-lg text-success h-15px w-15px" viewBox="0 0 16 16"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"></path></svg>' :
                                    '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16"><path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path></svg>';
                            }
                        },
                        {
                            data: 'details',
                            name: 'details'
                        },
                        {
                            data: 'actions',
                            name: 'actions',
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row) {
                                return '<button class=" editBtn edit-btn rounded-start" data-id="' + row
                                    .id + '">Edit</button>' +
                                    '<button class=" deleteBtn delete-btn rounded-end" data-id="' + row
                                    .id + '">Delete</button>';
                            }
                        }
                    ],
                });
                $('#dataTableSearchInput').on('keyup', function() {
                    $('#emailGroupsTable').DataTable().search(this.value).draw();
                })
                $('#emailGroupsTable').on('click', '.edit-btn', function() {
                    var groupId = $(this).data('id');

                    $.ajax({
                        type: 'GET',
                        url: "<?php echo e(route('admin.emailNotificationGroups.edit', ':id')); ?>".replace(':id',
                            groupId),
                        success: function(data) {
                            console.log("Received Data:", data);
                            if (data.status === 'success') {
                                populateEditModal(data.emailNotificationGroup);
                            } else {
                                console.error(data.message);
                            }
                        },
                        error: function(xhr, textStatus, errorThrown) {
                            console.error(xhr.responseText);
                        }
                    });
                });

                function populateEditModal(data) {
                    if (data) {
                        $('input[name="editgroup_name"]').val(data.group_name);
                        $('textarea[name="editemail_addresses"]').val(data.email_addresses);
                        $('#editdivertedFlightsSwitch').prop('checked', data.diverted_flights == 1);
                        $('#editautoCreatedFlightsSwitch').prop('checked', data.auto_created_flights == 1);
                        $('textarea[name="editdetails"]').val(data.details);
                        $('#editdisabledSwitch').prop('checked', data.disabled == 1);
                        $('#editemailbtn').data('id', data.id);
                        $('#editEmailGroupLabel').text('Edit Email Group');
                        $('#editEmailGroupModal').modal('show');
                    } else {
                        console.error("Data is undefined or null.");
                    }
                }

                $('#editemailbtn').on('click', function() {
                    var formData = {
                        group_name: $('input[name="editgroup_name"]').val(),
                        email_addresses: $('textarea[name="editemail_addresses"]').val(),
                        diverted_flights: $('#editdivertedFlightsSwitch').prop('checked') ? 1 : 0,
                        auto_created_flights: $('#editautoCreatedFlightsSwitch').prop('checked') ? 1 : 0,
                        details: $('textarea[name="editdetails"]').val(),
                        disabled: $('#editdisabledSwitch').prop('checked') ? 1 : 0,
                    };
                    console.log('formData:', formData);
                    var groupId = $(this).data('id');
                    var url = "<?php echo e(route('admin.emailNotificationGroups.update', ':id')); ?>".replace(':id',
                        groupId);

                    console.log(groupId);
                    $.ajax({
                        type: 'PUT',
                        url: url,
                        headers: {
                            'X-CSRF-TOKEN': "<?php echo e(csrf_token()); ?>",
                        },
                        data: formData,
                        success: function(data) {
                            console.log(data);
                            $('#editEmailGroupModal').modal('hide');
                            $('#emailGroupsTable').DataTable().ajax.reload();
                            Swal.fire({
                                icon: 'success',
                                title: 'Update Successfully',
                                text: 'The data has been Update successfully!',
                            });
                        },
                        error: function(xhr, textStatus, errorThrown) {
                            var response = xhr.responseJSON;
                            if (response.errors) {
                                console.log(response.errors);
                            } else {
                                console.error(xhr.responseText);
                            }
                        }
                    });
                });


                $('#emailGroupsTable').on('click', '.delete-btn', function() {
                    var groupId = $(this).data('id');
                    var deleteUrl = "<?php echo e(route('admin.emailNotificationGroups.destroy', ':id')); ?>";
                    deleteUrl = deleteUrl.replace(':id', groupId);

                    Swal.fire({
                        title: 'Are you sure?',
                        text: 'You won\'t be able to revert this!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete(deleteUrl)
                                .then(function(response) {
                                    Swal.fire({
                                        title: 'Deleted!',
                                        text: 'Your record has been deleted.',
                                        icon: 'success',
                                        timer: 1500,
                                        showConfirmButton: false
                                    });
                                    $('#emailGroupsTable').DataTable().ajax.reload();
                                })
                                .catch(function(error) {
                                    console.error('Error deleting record:', error);
                                    Swal.fire({
                                        title: 'Error!',
                                        text: 'Failed to delete record.',
                                        icon: 'error',
                                        timer: 1500,
                                        showConfirmButton: false
                                    });
                                });
                        }
                    });
                });


                function resetFormFields() {
                    $('input[name="group_name"]').val('');
                    $('textarea[name="email_addresses"]').val('');
                    $('#divertedFlightsSwitch').prop('checked', false);
                    $('#autoCreatedFlightsSwitch').prop('checked', false);
                    $('textarea[name="details"]').val('');
                    $('#disabledSwitch').prop('checked', false);
                    $('#submitFormBtn').removeAttr('data-edit-id');
                }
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
<?php endif; ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\emailNotification\index.blade.php ENDPATH**/ ?>