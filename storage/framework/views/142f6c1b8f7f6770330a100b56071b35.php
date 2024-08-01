<div class="row">
    <input type="hidden" name="id" value="<?php echo e($airport->id); ?>" id="id">
    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="name">Name</label>
        <div class="input-group">
            <input  type="text" name="name" id="name" autocomplete="off" class="input rounded" value="<?php echo e($airport?->name); ?>">
        </div>
    </div>
    
    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="iata_code">IATA</label>
        <div class="input-group">
            <input  type="text" name="iata_code" id="iata_code" autocomplete="off" class="input rounded" value="<?php echo e($airport?->iata_code); ?>">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="icao_code">ICAO</label>
        <div class="input-group">
            <input  type="text" name="icao_code" id="icao_code" autocomplete="off" class="input rounded" value="<?php echo e($airport?->icao_code); ?>">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="local_code">LID</label>
        <div class="input-group">
            <input  type="text" name="local_code" id="local_code" autocomplete="off" class="input rounded" value="<?php echo e($airport?->local_code); ?>">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="elevation_ft">Elevation</label>
        <div class="input-group">
            <input  type="text" name="elevation_ft" id="elevation_ft" autocomplete="off" class="input rounded" value="<?php echo e($airport?->elevation_ft); ?>">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="country_id">Country</label>
        <div class="input-group">
            <select class="input rounded  h-25px" data-control="select2" data-close-on-select="false" data-placeholder="Select Country" data-allow-clear="true" id="country_id" name="country_id">
                <option value=""></option>
                <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php 
                        $selected = "";
                        if($country->id == $airport->country_id){
                            $selected = "selected";
                        }
                    ?>
                    <option <?php echo e($selected); ?> value="<?php echo e($country->id); ?>"><?php echo e($country->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="city">City</label>
        <div class="input-group">
            <input  type="text" name="city" id="city" autocomplete="off" class="input rounded" value="<?php echo e($airport?->city); ?>">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="latitude">Latitude</label>
        <div class="input-group">
            <input  type="text" name="latitude" id="latitude" autocomplete="off" class="input rounded" value="<?php echo e($airport?->latitude); ?>">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="longitude">Longitude</label>
        <div class="input-group">
            <input  type="text" name="longitude" id="longitude" autocomplete="off" class="input rounded" value="<?php echo e($airport?->longitude); ?>">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="timezone_id">Time-zone</label>
        <div class="input-group">
            <select class="input rounded  h-25px" data-control="select2" data-close-on-select="false" data-placeholder="Select Time-zone" data-allow-clear="true" id="timezone_id" name="timezone_id">
                <option value=""></option>
                <?php $__currentLoopData = $timezones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $timezone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php 
                        $selected = "";
                        if($timezone->id == $airport->timezone_id){
                            $selected = "selected";
                        }
                    ?>
                    <option <?php echo e($selected); ?> value="<?php echo e($timezone->id); ?>"><?php echo e($timezone->timezone); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>

    <?php
    $airportTerminals = \App\Models\AirportTerminal::where('airport_id',$airport->id)->get();
    $w = "w-175px";
    if (isset($airportTerminals) &&  count($airportTerminals) > 0) {
        $w = "w-183px";
        foreach ($airportTerminals as $key => $airportTerminal) {
            $terminal_name = ltrim($airportTerminal->terminal_name,'T-');
    ?>
    <div class="row newAirports2" style="margin:0px;padding: 0px;">
        <div class="col-sm-12 d-flex mt-5">
            <label class="<?php echo e($w); ?> t-lable" for="old_terminals">Terminal</label>
            <div class="input-group">
                
                <input type="text" id="old_terminals" name="old_terminals[<?php echo e($airportTerminal->id); ?>]" autocomplete="off" class="input rounded terminals2" value="<?php echo e($terminal_name); ?>">
            </div>

            <button type="button" class="close rounded-circle deleteBtn removeTerminal2" style="margin-left: 5px;width: 25px !important;height: 25px;display: flex;justify-content: center!important;align-items: center!important;"><span class="fs-3 pt-0" aria-hidden="true">×</span>
        </div>
    </div>
    <?php }
    } ?>

    <div class="row newAirports2" style="margin:0px;padding: 0px;">
        <div class="col-sm-12 d-flex mt-5">

            <label class="<?php echo e($w); ?> t-lable">Terminal:</label>
            <div class="input-group">
                <input type="text" name="terminals[]" autocomplete="off" class="input rounded terminals2" value="">
            </div>
            <button type="button" class="close rounded-circle deleteBtn removeTerminal2" style="margin-left: 5px;width: 25px !important;height: 25px;display: flex;justify-content: center!important;align-items: center!important;display: none;"><span class="fs-3 pt-0" aria-hidden="true">×</span>
            </button>
        </div>
    </div>

    <div class="d-flex justify-content-end mt-2">
        <a href="javascript:void(0)" class="btn btn-primary rounded fs-7 py-1 px-2 addMoreTerminal2" style="width: 72px;">Add More</a>
    </div>
    
    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="handling_airport">Handling Airport</label>
        <div class="input-group">
            <input  type="checkbox" name="handling_airport" id="handling_airport" autocomplete="off" class="input rounded" value="1" <?php echo e($airport->handling_airport ? 'checked' : ''); ?> style="width:24px;">
        </div>
    </div>
    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="operated">Operated</label>
        <div class="input-group">
            <input  type="checkbox" name="operated" id="operated" autocomplete="off" class="input rounded" value="1" <?php echo e($airport->operated ? 'checked' : ''); ?> style="width:24px;">
        </div>
    </div>


    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="flight_watch">Flight Watch</label>
        <div class="input-group">
            <input  type="checkbox" name="flight_watch" id="flight_watch" autocomplete="off" class="input rounded" value="1" <?php echo e($airport->flight_watch ? 'checked' : ''); ?> style="width:24px;">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="email_hub">Email Hub</label>
        <div class="input-group">
            <input  type="checkbox" name="email_hub" id="email_hub" autocomplete="off" class="input rounded" value="1" <?php echo e($airport->email_hub ? 'checked' : ''); ?> style="width:24px;">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="stop_emails">Stop Email Forwarding</label>
        <div class="input-group">
            <input  type="checkbox" name="stop_emails" id="stop_emails" autocomplete="off" class="input rounded" value="1" <?php echo e($airport->stop_emails ? 'checked' : ''); ?> style="width:24px;">
        </div>
    </div>
    
    
</div><?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airport\partials\edit_airport_form.blade.php ENDPATH**/ ?>