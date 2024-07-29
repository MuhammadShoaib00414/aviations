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
        Create Flight Schedule
    <?php $__env->stopSection(); ?>
    <form method="POST" action="<?php echo e(route('occ.saveFlightSchedule')); ?>">
        <?php echo csrf_field(); ?>
        <div class="row">
            <input type="hidden" name="import_flight_schedule_id" value="<?php echo e($id); ?>">
            <input type="hidden" name="airline_id"    value="<?php echo e(\Request::get('airline_id')); ?>">
          
            <div class="col-sm-8 d-flex mt-4">
                <label class="w-150px" for="flight_number_id">Flight Number</label>
                <div class="col-md-2 col-xxl-1 ps-0 my-2 col-6">
                   
                    <select class="form-select w-200px"  data-control="select2" data-close-on-select="false" data-placeholder="Select Flight" data-allow-clear="true" id="flight_number_id" name="flight_number_id[]" multiple="multiple">
                        <?php if(isset($flight_numbers) && count($flight_numbers) > 0): ?>
                            <?php $__currentLoopData = $flight_numbers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flight_number): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($flight_number->id); ?>"><?php echo e($flight_number->flight_info); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>


            <div class="col-sm-8 d-flex mt-4">
                <label class="w-150px">Add Flight Number</label>
                <div class="input-group w-25px">
                    <input  type="checkbox" name="create_flight" id="toggleInputButton" autocomplete="off" class="input rounded h-20px w-20px" value="">
                </div>
            </div>

            <div id="toggleInput">
                <div class="row">
                    <div class="col-sm-8 d-flex mt-4">
                        <label class=" w-150px text-danger">New Flight Number</label>
                        <div class="input-group">
                            <input type="text"  name="new_flight_number" autocomplete="off"
                                class="input rounded flatpickr-input w-200px">
                        </div>
                    </div>
                </div>

                <div class="col-sm-3 d-flex mt-4">
                    <label class="w-125px text-danger" for="departure_airport">Dept Airport</label>
                    <div class="input-group me-4 ms-2">
                        <input type="text" name="departure_airport" class="input rounded w-200px">
                    </div>

                    <label class="w-125px text-danger" for="arrival_airport">Arr Airport</label>
                    <div class="input-group">
                        <input type="text" name="arrival_airport" class="input rounded w-200px">
                    </div>
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class="w-150px" for="from_date">Effective Date</label>
                <div class="input-group">
                    <input required="" type="date" name="from_date" autocomplete="off" class="input rounded w-200px" value="">
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class="w-150px" for="to_date">Discontinue Date</label>
                <div class="input-group">
                    <input required="" type="date" name="to_date" autocomplete="off" class="input rounded w-200px" value="">
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class="w-150px" for="schedule_days">Frequency</label>
                <div class="input-group">
                    <select name="schedule_days[]" required class="form-select w-200px" data-control="select2" data-close-on-select="false" data-placeholder="Select Frequency" data-allow-clear="true" multiple>
                        <?php for($i = 1; $i <= 7; $i++): ?>
                        <option value="<?php echo e($i); ?>"><?php echo e($i); ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class="w-150px" for="departure_time">Departure Time</label>
                <div class="input-group">
                    <input type="text" required="" name="departure_time" autocomplete="off"
                        class="input rounded flatpickr-input  kt_datepicker_8 w-200px">
                </div>

            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class="w-150px" for="arrival_time">Arrival Time</label>
                <div class="input-group">
                    <input type="text" required="" name="arrival_time" autocomplete="off"
                        class="input rounded flatpickr-input  kt_datepicker_8 w-200px">
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class="w-150px" for="aircraft_type_id">Aircraft Type</label>
                <div class="input-group ">
                    <select name="aircraft_type_id" class="input rounded w-200px">
                        <option selected disabled value="">Select Aircraft Type</option>
                        <?php if(isset($aircraft_types) && count($aircraft_types) > 0): ?>
                            <?php $__currentLoopData = $aircraft_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aircraft_type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($aircraft_type->id); ?>"><?php echo e($aircraft_type->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </select>
                </div>


            </div>
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-150px" form="aircraft_id">Aircraft</label>
                <div class="input-group">
                    <select name="aircraft_id" class="input rounded w-200px">
                        <option selected disabled value="">Select Aircraft</option>
                        <?php if(isset($aircrafts) && count($aircrafts) > 0): ?>
                            <?php $__currentLoopData = $aircrafts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aircraft): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($aircraft->id); ?>"><?php echo e($aircraft->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4 ps-3">
                <button class="submitButton">Create</button>
            </div>
        </div>
    </form>
    <?php $__env->startPush('scripts'); ?>
        <script type="text/javascript">
            $(document).ready(function() {
                $("#toggleInput").hide();

                $("#toggleInputButton").click(function() {
                    $("#toggleInput").slideToggle(500);
                });
            });
            $(".kt_datepicker_8").flatpickr({
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-schedule\create_flight_schedule.blade.php ENDPATH**/ ?>