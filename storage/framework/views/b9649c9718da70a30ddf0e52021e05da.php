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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>

    </style>
    <?php $__env->startSection('title'); ?>
        Show Flight
    <?php $__env->stopSection(); ?>

    <button type="button" class="submitButton submitButton-red" data-aircraft-id="<?php echo e($aircraft_id); ?>"
            onclick="deleteAircraft(this)">Delete
    </button>
    <h2>Found Flights <?php echo e($count_flights); ?></h2>
    <div class="row mt-2 mb-4">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                       class="input rounded py-2 w-250px ps-15" placeholder="Search Airline">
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
                                        data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset
                                </button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                        data-kt-docs-table-filter="filter">Apply
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive  ">
        <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle"
               id="kt_table_aircraft">
            <thead class="text-center">
            <tr>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">No</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Flight</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Sector</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Aircraft</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Departure</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Arrival</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Message</th>
                <th colspan="3" class="px-5 align-middle" nowrap="nowrap">PAX BKD</th>
                <th colspan="3" class="px-5 align-middle" nowrap="nowrap">PAX ACT</th>


            </tr>
            <tr>
                <th nowrap="nowrap">C</th>
                <th nowrap="nowrap">Y</th>
                <th nowrap="nowrap">INF</th>
                <th nowrap="nowrap">C</th>
                <th nowrap="nowrap">Y</th>
                <th nowrap="nowrap">INF</th>

            </tr>
            </thead>
            <tbody>


            <?php $__currentLoopData = $flights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="text-nowrap"><?php echo e($loop->iteration); ?></td>
                    <td class="text-nowrap"><?php echo e($flight->flight_info); ?></td>

                    <td class="text-nowrap">
                        <?php $__currentLoopData = $flight->sector_ldm; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sectorLdm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div>
                                <strong>PAX Booked:</strong> <?php echo e($sectorLdm->pax_c_booked); ?>, <?php echo e($sectorLdm->pax_y_booked); ?> <br>
                                <strong>PAX Actual:</strong> <?php echo e($sectorLdm->pax_c_actual); ?>, <?php echo e($sectorLdm->pax_y_actual); ?> <br>
                                <strong>Baggage:</strong> <?php echo e($sectorLdm->baggage); ?> pcs <br>
                                <strong>Cargo:</strong> <?php echo e($sectorLdm->cargo); ?> kg
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </td>
                    <td class="text-nowrap"><?php echo e($flight->aircraft->name); ?></td>
                    <td class="text-nowrap">
                        STD: <?php echo e(date('d/M/y H:i', strtotime($flight->std))); ?> <br>
                        PTD: <?php echo e(date('d/M/y H:i', strtotime($flight->ptd))); ?> <br>
                        ETD: <?php echo e(date('d/M/y H:i', strtotime($flight->etd))); ?> <br>
                        ATD: <?php echo e(date('d/M/y H:i', strtotime($flight->atd))); ?> <br>
                        ABN: <?php echo e(date('d/M/y H:i', strtotime($flight->abn))); ?> <br>
                        ETOT: <?php echo e(date('d/M/y H:i', strtotime($flight->etot))); ?>

                    </td>
                    <td class="text-nowrap">
                        STA: <?php echo e(date('d/M/y H:i', strtotime($flight->sta))); ?> <br>
                        PTA: <?php echo e(date('d/M/y H:i', strtotime($flight->pta))); ?> <br>
                        ETA: <?php echo e(date('d/M/y H:i', strtotime($flight->eta))); ?> <br>
                        TDN: <?php echo e(date('d/M/y H:i', strtotime($flight->tdn))); ?> <br>
                        ATA: <?php echo e(date('d/M/y H:i', strtotime($flight->ata))); ?> <br>
                        RTR : <?php echo e(date('d/M/y H:i', strtotime($flight->rtr))); ?> <br>
                        FR : <?php echo e(date('d/M/y H:i', strtotime($flight->fr))); ?> <br>
                        FRB : <?php echo e(date('d/M/y H:i', strtotime($flight->frb))); ?> <br>
                    </td>

                    <td class="text-nowrap">
                        <div class="d-flex">

                            <?php $__currentLoopData = $flight->messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php

                                    $message_parts = explode("\n", $message->message);
                                ?>

                                <?php $__currentLoopData = $message_parts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $part): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(Str::contains($part, 'PRL')): ?>
                                        <span class="py-1 w-50px label bg-color-pink">PRL</span>
                                    <?php elseif(Str::contains($part, 'MVT D')): ?>
                                        <span class="py-1 w-50px label bg-color-green">MVT D<span
                                                class="py-1 label rounded bg-color-grayDark">5</span></span>
                                    <?php elseif(Str::contains($part, 'MVT A')): ?>
                                        <span class="py-1 w-50px label bg-color-blue">MVT A</span>
                                    <?php elseif(Str::contains($part, 'PSM')): ?>
                                        <span class="py-1 w-50px label bg-color-yellow">PSM</span>
                                    <?php elseif(Str::contains($part, 'PTM')): ?>
                                        <span class="py-1 w-50px label bg-color-pink">PTM<span
                                                class="py-1 label rounded bg-color-grayDark">2</span></span>
                                    <?php elseif(Str::contains($part, 'CPM')): ?>
                                        <span class="py-1 w-50px label bg-color-green">CPM</span>
                                    <?php elseif(Str::contains($part, 'LDM')): ?>
                                        <span class="py-1 w-50px label bg-color-red">LDM</span>
                                    <?php elseif(Str::contains($part, 'LDS')): ?>
                                        <span class="py-1 w-50px label bg-color-grayDark">LDS</span>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </td>
                    <td class="text-nowrap"><?php echo e($flight->pax_c_booked); ?></td>
                    <td class="text-nowrap"><?php echo e($flight->pax_y_booked); ?></td>
                    <td class="text-nowrap"><?php echo e($flight->pax_inf_booked); ?></td>
                    <td class="text-nowrap"><?php echo e($flight->pax_c_actual); ?></td>
                    <td class="text-nowrap"><?php echo e($flight->pax_y_actual); ?></td>
                    <td class="text-nowrap"><?php echo e($flight->pax_inf_actual); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </tbody>
        </table>
        <div class="col-lg-12 col-md-12 col-12">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-start mb-2">
                    <?php echo e($flights->links('pagination::bootstrap-5')); ?>

                </ul>
            </nav>
        </div>
    </div>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <script>
        function deleteAircraft(button) {
            var aircraftId = $(button).data('aircraft-id');

            // Show a confirmation dialog
            Swal.fire({
                title: 'Are you sure?',
                text: 'You are about to delete this.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/delete-aircraft_id/' + aircraftId,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            // Show a success message
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: 'Deleted successfully.',
                                showConfirmButton: false,
                                timer: 1500
                            });

                            window.location.reload();
                        },
                        error: function (xhr, status, error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to delete: ' + xhr.responseText
                            });
                        }
                    });
                }
            });
        }

    </script>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\aircraft_registration\aircraft-show-flight.blade.php ENDPATH**/ ?>