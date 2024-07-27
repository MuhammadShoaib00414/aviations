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
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script> -->

    <?php $__env->startSection('title'); ?>
        Master Aircraft Type
    <?php $__env->stopSection(); ?>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#" >Admin</a></li>
                <li><a href="#" class="secondStep w-200px" >Master Aircraft Type</a></li>
            </ul>
        </div>
    </div>
    <div class="add-button px-0 col-11 ms-0 col-lg-4 text-md-start">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" id="addMasterAircraftType" >
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add Master Aircraft Type
        </button>
    </div>

    <div class="row mt-2">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search Master Aircraft Type">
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
                                <label class="w-150px fs-5 fw-semibold mb-3">Status:</label>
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

    <div class="data-table table-responsive  ">
        <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="masterAircraftTypeTable">
            <thead class="text-center">
                <tr>
                    <th  class="px-1 align-middle">Id</th>
                    <th  class="px-5 align-middle">Name</th>
                    <th  class="px-5 align-middle" nowrap="nowrap">IATA</th>
                    <th  class="px-5 align-middle" nowrap="nowrap">ICAO</th>
                    <!-- <th rowspan="1" class="px-5 align-middle" colspan="4">Default Configuration</th>
                    <th colspan="2" class="px-5 align-middle" nowrap="nowrap">FCM Requirements</th>
                    <th colspan="2" class="px-5 align-middle" nowrap="nowrap">CCM Requirements</th> -->
                    <th  class="px-5 align-middle" nowrap="nowrap">Action</th>
                </tr>
                <!-- <tr>
                    <th class="px-5 align-middle" nowrap="nowrap">F</th>
                    <th class="px-5 align-middle" nowrap="nowrap">C</th>
                    <th class="px-5 align-middle" nowrap="nowrap">W</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Y</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Policy</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Policy</th>
                </tr> -->
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <!-- Add Modal Begin-->
    <div class="modal fade" id="addMasterAircraftTypeModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-ligh" >
                        <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                        <span id="modalLable">Master Aircraft Type</span>
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-0">
                            <label class="w-175px" for="nameInput">Name</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="nameInput">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px" for="iataInput">IATA</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="iataInput" maxlength="3" pattern="[A-Za-z0-9]{3}" title="IATA code must be 3 alphanumeric characters">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px" for="icaoInput">ICAO</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="icaoInput" maxlength="4" pattern="[A-Za-z0-9]{4}" title="ICAO code must be 4 alphanumeric characters">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-150px">Default Configuration</label>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-150px" for="fInput">F</label>
                            <div class="input-group">
                                <input type="number" class="rounded input w-85px me-2" id="fInput">
                            </div>
                            <label class="w-150px" for="cInput">C</label>
                            <div class="input-group">
                                <input type="number" class="rounded input w-85px me-2" id="cInput">
                            </div>
                            <label class="w-150px" for="wInput">W</label>
                            <div class="input-group">
                                <input type="number" class="rounded input w-85px me-2" id="wInput">
                            </div>
                            <label class="w-150px" for="yInput">Y</label>
                            <div class="input-group">
                                <input type="number" class="rounded input w-85px" id="yInput">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-200px">FCM Requirements</label>
                            <div class="input-group d-flex">
                                <input type="number" class="rounded w-150px input" id="fcmMinInput" placeholder="minimum">
                                <input type="number" class="rounded w-150px ms-4 input" id="fcmPolicyInput" placeholder="policy">
                            </div>
                        </div>
                        <input type="hidden" id="editAircraftTypeId">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-200px">CCM Requirements</label>
                            <div class="input-group d-flex">
                                <input type="number" class="rounded w-150px input" id="ccmMinInput" placeholder="minimum">
                                <input type="number" class="rounded w-150px ms-4 input" id="ccmPolicyInput" placeholder="policy">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <div class="d-flex">
                         
                        <button class="submitButton" id="actionBtn" onclick="Aircrafttype_save()">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Add Modal End-->

    <?php $__env->startPush('scripts'); ?>
    <script>
        $(document).ready(function() {
            var ATtable =   $('#masterAircraftTypeTable').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": "<?php echo e(route('admin.master-aircraft-type.index')); ?>",
                "pageLength": 500,
                "columns": [{
                        "data": "id"
                    },
                    {
                        "data": "name",
                        "class": "text-nowrap text-start"
                    },
                    {
                        "data": "iata"
                    },
                    {
                        "data": "icao"
                    },
                    // {
                    //     "data": "config_a"
                    // },
                    // {
                    //     "data": "config_c"
                    // },
                    // {
                    //     "data": "config_w"
                    // },
                    // {
                    //     "data": "config_y"
                    // },
                    // {
                    //     "data": "min_ccm"
                    // },
                    // {
                    //     "data": "policy_ccm"
                    // },
                    // {
                    //     "data": "min_fcm"
                    // },
                    // {
                    //     "data": "policy_fcm"
                    // },
                    {
                        "data": null,
                        "class": "text-nowrap",
                        "orderable": false,
                        "searchable": false,
                        "render": function(data, type, row) {
                            var editBtnId = 'editBtn_' + row.id;
                            var deleteBtnId = 'deleteBtn_' + row.id;
                            return '<button id="' + editBtnId + '" class="editBtn rounded-start" onclick="editMasterAircraftType(' + row.id + ')">Edit</button>' +
                                '<button id="' + deleteBtnId + '" class="deleteBtn rounded-end" data-id="' + row.id + '">Delete</button>';
                        }

                    }
                ]
            });
            $('[data-kt-docs-table-filter="search"]').on('keyup', function() {
                var searchText = $(this).val();
                ATtable.search(searchText).draw();
            });

            $('#masterAircraftTypeTable').on('click', '[id^="deleteBtn_"]', function() {
                var id = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You are about to delete this record.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/master-aircraft-type/delete/' + id,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'Master aircraft type deleted successfully.',
                                    showConfirmButton: false,
                                    timer: 1500
                                });

                                $('#masterAircraftTypeTable').DataTable().ajax.reload();
                            },
                            error: function(xhr, status, error) {

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Failed to delete record: ' + error
                                });
                            }
                        });
                    }
                });
            });

            $(document).on('click','#addMasterAircraftType', function (e) {
                $(this).find('input').val('');
                $('#editAircraftTypeId').val('');
                $("#modalLable").text("Add Master Aircraft Type");
                $("#actionBtn").text("Add");
                $("#addMasterAircraftTypeModal").modal('show');
            });
        });

        function editMasterAircraftType(id) {
            $.ajax({
                url: '/master-aircraft-type/edit/' + id,
                type: 'GET',
                success: function(response) {
                    $('#editAircraftTypeId').val(response.id);
                    $('#nameInput').val(response.name);
                    $('#iataInput').val(response.iata);
                    $('#icaoInput').val(response.icao);
                    $('#fInput').val(response.config_a);
                    $('#cInput').val(response.config_c);
                    $('#wInput').val(response.config_w);
                    $('#yInput').val(response.config_y);
                    $('#fcmMinInput').val(response.min_fcm);
                    $('#fcmPolicyInput').val(response.policy_fcm);
                    $('#ccmMinInput').val(response.min_ccm);
                    $('#ccmPolicyInput').val(response.policy_ccm);
                    $("#modalLable").text("Edit Master Aircraft Type")
                    $("#actionBtn").text("Update");

                    $('#addMasterAircraftTypeModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching aircraft type:', error);
                }
            });
        }

        function Aircrafttype_save() {
            const id = document.getElementById('editAircraftTypeId').value;
            const name = document.getElementById('nameInput').value;
            const iata = document.getElementById('iataInput').value;
            const icao = document.getElementById('icaoInput').value;
            const f = document.getElementById('fInput').value;
            const c = document.getElementById('cInput').value;
            const w = document.getElementById('wInput').value;
            const y = document.getElementById('yInput').value;
            const fcmMin = document.getElementById('fcmMinInput').value;
            const fcmPolicy = document.getElementById('fcmPolicyInput').value;
            const ccmMin = document.getElementById('ccmMinInput').value;
            const ccmPolicy = document.getElementById('ccmPolicyInput').value;

            const payload = {
                id: id,
                name: name,
                iata: iata,
                icao: icao,
                f: f,
                c: c,
                w: w,
                y: y,
                fcmMin: fcmMin,
                fcmPolicy: fcmPolicy,
                ccmMin: ccmMin,
                ccmPolicy: ccmPolicy
            };

            const method = id ? 'PUT' : 'POST';

            $.ajax({
                type: method,
                url: '/master-aircraft-type/' + (id ? 'update/' + id : 'add'),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: JSON.stringify(payload),
                contentType: 'application/json',
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'Master Aircraft type ' + (id ? 'updated' : 'saved') + ' successfully',
                        showConfirmButton: false,
                        timer: 1500
                    });

                    $('#masterAircraftTypeTable').DataTable().ajax.reload();
                    $('#addMasterAircraftTypeModal').modal('hide');
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to ' + (id ? 'update' : 'save') + ' aircraft type'
                    });
                }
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\master-aircraft-type\index.blade.php ENDPATH**/ ?>