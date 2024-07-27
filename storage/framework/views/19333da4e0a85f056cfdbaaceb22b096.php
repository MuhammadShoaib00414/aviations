<input type="hidden" name="import_flight_schedule_id" value="<?php echo e($import_flight_schedule_detail->import_flight_schedule_id); ?>">
<input type="hidden" name="import_flight_schedule_detail_id" value="<?php echo e($import_flight_schedule_detail->id); ?>">
<link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">
<div class="row">
    <div class="col">
        <div class="mb-3">
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="field2" class="form-label">New Values</label>
        </div>
    </div>
    <div class="col">
        <div class="mb-3">
            <label for="field3" class="form-label">Previous Values</label>
        </div>
    </div>
</div>

<div class="row">
    <div class="col">
        <div class="mb-3" style="text-align: right;">
            <label for="from_date" class="form-label">Effective Date</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <input type="date" class="form-control" id="from_date" value="<?php echo e($import_flight_schedule_detail->from_date); ?>" name="from_date">
        </div>
    </div>
    <div class="col">
        <div class="mb-3">
            <input type="text" class="form-control" value="<?php echo e($import_flight_schedule_detail->from_date); ?>"  disabled>
        </div>
    </div>
</div>

<div class="row">
    <div class="col">
        <div class="mb-3" style="text-align: right;">
            <label for="to_date" class="form-label">Discontinue Date</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <input type="date" class="form-control" id="to_date" value="<?php echo e($import_flight_schedule_detail->to_date); ?>" name="to_date">
        </div>
    </div>
    <div class="col">
        <div class="mb-3">
            <input type="text" class="form-control" value="<?php echo e($import_flight_schedule_detail->to_date); ?>"  disabled>
        </div>
    </div>
</div>

<div class="row">
    <div class="col">
        <div class="mb-3" style="text-align: right;">
            <label for="schedule_days" class="form-label">Frequency </label>
        </div>
    </div>
    <div class="col-md-6">
        <?php
            $schedule_days_arry  =   explode(',', $import_flight_schedule_detail->schedule_days);
        ?>
        <div class="mb-3">
            <select name="schedule_days[]" required class="form-select w-200px" data-control="select2" data-close-on-select="false" data-placeholder="Select Frequency" data-allow-clear="true" multiple>
                <?php for($i=1;$i <= 7;$i++): ?>
                    <option <?php echo e(in_array($i, $schedule_days_arry)?'selected':''); ?> value="<?php echo e($i); ?>"><?php echo e($i); ?></option>
                <?php endfor; ?>
            </select>
        </div>
    </div>
    <div class="col">
        <div class="mb-3">
            <input type="text" class="form-control" value="<?php echo e($import_flight_schedule_detail->schedule_days); ?>"  disabled>
        </div>
    </div>
</div>

<div class="row">
    <div class="col">
        <div class="mb-3" style="text-align: right;">
            <label for="departure_time"  class="form-label">Departure Time</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <input type="time" required="" name="departure_time" autocomplete="off" class="input rounded flatpickr-input  kt_datepicker_8 w-200px" value="<?php echo e($import_flight_schedule_detail->departure_time); ?>">
        </div>
    </div>
    <div class="col">
        <div class="mb-3">
            <input type="time" class="form-control" value="<?php echo e($import_flight_schedule_detail->departure_time); ?>"  disabled>
        </div>
    </div>
</div>

<div class="row">
    <div class="col">
        <div class="mb-3" style="text-align: right;">
            <label for="arrival_time" class="form-label">Arrival Time</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <input type="time" required="" name="arrival_time" autocomplete="off" class="input rounded flatpickr-input  kt_datepicker_8 w-200px" value="<?php echo e($import_flight_schedule_detail->arrival_time); ?>">
        </div>
    </div>
    <div class="col">
        <div class="mb-3">
            <input type="time" class="form-control" value="<?php echo e($import_flight_schedule_detail->arrival_time); ?>"  disabled>
        </div>
    </div>
</div>

<?php $__currentLoopData = getGlobalAssets(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php echo sprintf('<script src="%s"></script>', asset($path)); ?>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__currentLoopData = getVendors('js'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php echo sprintf('<script src="%s"></script>', asset($path)); ?>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__currentLoopData = getCustomJs(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php echo sprintf('<script src="%s"></script>', asset($path)); ?>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-schedule\partials\edit_single_flight.blade.php ENDPATH**/ ?>