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
    <div class="row">
        <div class="col-md-1">
            <?php
                $image_path = ($import_flight_schedule->Airline->picture) ? asset('storage/airline_img/' . $import_flight_schedule->Airline->picture) : asset('storage/airline_img/no_logo.png');
            ?>
            <img class="logo-img w-125px"src="<?php echo e($image_path); ?>" alt="">
        </div>
    </div>
    <div class="row">
        <div class="col-md-2 mt-4">
            <a href="<?php echo e(route('occ.createFlightSchedule',$import_flight_schedule->id).'?airline_id='.$import_flight_schedule->airline_id); ?>">
            <button type="button" class="submitButton w-150px">Create New Schedule</button>
            </a>
        </div>
    </div>
    <div class="navigation mb-0 mt-4">
        <ul class="nav nav-tabs nav-line-tabs mb-4" role="tablist">
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" href="#Active" data-bs-toggle="tab" class="active nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded-0" id="activeFlightSchedule">
                    Active
                </a>
            </li>

            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded-0" role="tab" aria-selected="false" href="#handlingAirport" data-bs-toggle="tab" tabindex="-1">
                    DUS
                </a>
            </li>

            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded-0" role="tab" aria-selected="false" href="#Deleted" data-bs-toggle="tab" tabindex="-1">
                    DELETED
                </a>
            </li>
        </ul>
    </div>
    <div class="tab-content flight-schedule-tab tableStandard">

        <div class="tab-pane fade show active" id="Active" role="tabpanel" aria-labelledby="flightsTab-tab">
            <?php echo $__env->make('pages.apps.flight-schedule.partials.schedule_details.active_flight_schedule', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>

        <div class="tab-pane fade show" id="handlingAirport" role="tabpanel" aria-labelledby="flightsTab-tab">
            handlingAirport
        </div>

        <div class="tab-pane fade show" id="Deleted" role="tabpanel" aria-labelledby="flightsTab-tab">
            Deleted
        </div>
    </div>

    <div class="modal fade modal-lg" id="editFlightModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                        Edit Flight
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form action="<?php echo e(route('occ.sinlgeFlightDetailUpdate')); ?>" id="createForm" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body" id="editFlightModalBody">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px" for="template_name">Template Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" name="template_name" id="template_name" autocomplete="off" class="input rounded required" >
                                    <div class="text-danger" id="error_template_name"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="submitButton">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php $__env->startPush('scripts'); ?>
<script>
    $(document).ready(function(){

        $(document).on('click','.editSchedule',function(){
            var id = $(this).attr('data-id');
            $.ajax({
                type:'GET',
                url:"<?php echo e(url('/occ/single-flight-detail/edit')); ?>/"+id,
                success:function(data){
                    $("#editFlightModalBody").html(data);
                    $("#editFlightModal").modal('show');
                }
            });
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
<?php endif; ?>

<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-schedule\sinlgeFlightDetails.blade.php ENDPATH**/ ?>