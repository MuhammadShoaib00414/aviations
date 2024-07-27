<div class="row align-items-center mt-4">
    <div class="d-flex col align-items-center">
        <label class="w-lg-90px w-sm-150px me-3">A/C Type</label>
        <div class="input-group">
        	<select class="input rounded h-25px w-150px" data-control="select2" data-close-on-select="false" data-placeholder="Select A/C Type" data-allow-clear="true" id="aircraft_type_id" name="aircraft_type_id" >
                <option selected disabled>Select A/C Type</option>
                
                <?php $__currentLoopData = $aircraft_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aircraft_type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option <?php echo e(($flight->aircraft_type_id == $aircraft_type->id)?'selected':''); ?> value="<?php echo e($aircraft_type->id); ?>">
                        <?php echo e($aircraft_type->icao); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>
    
    <div class="d-flex col align-items-center">
        <label class="w-lg-90px w-sm-150px me-3">A/C REG</label>
        <div class="input-group">
            <select class="input rounded h-25px w-150px" data-control="select2" data-close-on-select="false" data-placeholder="Select A/C REG" data-allow-clear="true" id="aircraft_id" name="aircraft_id" >
                <option selected disabled>Select A/C REG</option>
                <?php $__currentLoopData = $aircrafts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aircraft): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option <?php echo e(($flight->aircraft_id == $aircraft->id)?'selected':''); ?> value="<?php echo e($aircraft->id); ?>">
                        <?php echo e($aircraft->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>

    <div class="d-flex col align-items-center">
        <label class="w-150px me-3">Flight Number</label>
        <div class="input-group">
            <select class="input rounded h-25px w-150px" data-control="select2" data-close-on-select="false" data-placeholder="Select Flight Number" data-allow-clear="true" id="master_id" name="master_id" >
                <?php $__currentLoopData = $flight_numbers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flight_number): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $airport_detail 	= 	$flight_number->departureAirport?->iata_code ?? null;
                        $airport_detail 	.= 	' - '.$flight_number->arrivalAirport?->iata_code ?? null;
                       
                    ?>
                    <option <?php echo e(($flight->master_id == $flight_number->id)?'selected':''); ?> value="<?php echo e($flight_number->id); ?>"><?php echo e($flight_number->flight_info.' '.$airport_detail); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>
    <div class="d-flex col align-items-center">
        <label class="w-175px me-3">Manual Flt No</label>
        <div class="input-group">
            <input  type="checkbox" name="manualFlightNo" id="manualFlightNo" autocomplete="off" class="input rounded h-20px" value="">
        </div>
    </div>
    <div class="col displayNone"></div>
</div>

<div id="toggleInput" style="display:none;">
    <div class="row justify-content-end">
        
        <div class="col-md-3 d-flex mt-4 ">
            <label class=" w-250px text-danger">New Flight Number</label>
            <div class="input-group">
                <input  type="text" name="new_flight_number" id="new_flight_number" autocomplete="off" class="input rounded h-25px w-125px" value="">
            </div>
        </div>
        
        <div class="d-flex col-lg-2 col-sm-6 align-items-center ms-4">
            <label class="w-lg-90px w-sm-150px me-4">From</label>
            <div class="input-group">
                <input  type="text" name="departure_airport" id="departure_airport" autocomplete="off" class="input rounded h-25px w-125px" value="">
            </div>
        </div>

        <div class="d-flex col-lg-2 col-sm-6 align-items-center ms-5 me-lg-14 me-md-0">
            <label class="w-lg-90px w-sm-150px me-4">To</label>
            <div class="input-group">
                <input  type="text" name="arrival_airport" id="arrival_airport" autocomplete="off" class="input rounded h-25px w-125px" value="">
            </div>
        </div>
        <div class="col-1"></div>
    </div>
</div>

<div class="row mt-4 mb-4 align-items-center mt-4">
    <div class="d-flex col-lg-3 col-sm-6 align-items-center">
        <label class="w-lg-50px w-sm-150px" for="std">STD</label>
        <div class="input-group">
                      
            <input  type="text" name="std" id="std" placeholder="YYYY-MM-DD HH:MM"  autocomplete="off" class="input rounded w-150px h-25px datetimepicker-input" value="<?php echo e($flight->std?formatTimestamps($flight->std)['date_time']:''); ?>">
        </div>
    </div>

   
    
    <div class="d-flex col-lg-3 col-sm-6 align-items-center">
        <label class="w-lg-50px w-sm-150px" for="etd">ETD</label>
        <div class="input-group">
            <input  type="text" name="etd" id="etd" placeholder="YYYY-MM-DD HH:MM"  autocomplete="off" class="input rounded w-150px h-25px datetimepicker-input" value="<?php echo e($flight->etd?formatTimestamps($flight->etd)['date_time']:''); ?>">
        </div>
    </div>

    <div class="d-flex col-lg-3 col-sm-6 align-items-center">
        <label class="w-lg-50px w-sm-150px" for="atd">ATD</label>
        <div class="input-group">
            <input  type="text" name="atd" id="atd" placeholder="YYYY-MM-DD HH:MM"  autocomplete="off" class="input rounded w-150px h-25px datetimepicker-input" value="<?php echo e($flight->atd?formatTimestamps($flight->atd)['date_time']:''); ?>">
        </div>
    </div>
    
    <div class="d-flex col-lg-3 col-sm-6 align-items-center">
        <label class="w-lg-50px w-sm-150px" for="abn">ABN</label>
        <div class="input-group">
            <input  type="text" name="abn" id="abn" placeholder="YYYY-MM-DD HH:MM"  autocomplete="off" class="input rounded w-150px h-25px datetimepicker-input" value="<?php echo e($flight->abn?formatTimestamps($flight->abn)['date_time']:''); ?>">
        </div>
    </div>
</div>

<div class="row align-items-center mt-4">
    <div class="d-flex col-lg-3 col-sm-6 align-items-center">
        <label class="w-lg-50px w-sm-150px" for="sta">STA</label>
        <div class="input-group">
            <input  type="text" name="sta" id="sta" placeholder="YYYY-MM-DD HH:MM"  autocomplete="off" class="input rounded w-150px h-25px datetimepicker-input" value="<?php echo e($flight->sta?formatTimestamps($flight->sta)['date_time']:''); ?>">
        </div>
    </div>

    <div class="d-flex col-lg-3 col-sm-6 align-items-center ">
        <label class="w-lg-50px w-sm-150px" for="eta">ETA</label>
        <div class="input-group">
            <input  type="text" name="eta" id="eta" placeholder="YYYY-MM-DD HH:MM"  autocomplete="off" class="input rounded w-150px h-25px datetimepicker-input" value="<?php echo e($flight->eta?formatTimestamps($flight->eta)['date_time']:''); ?>">
        </div>
    </div>

    <div class="d-flex col-lg-3 col-sm-6 align-items-center ">
        <label class="w-lg-50px w-sm-150px" for="tdn">TDN</label>
        <div class="input-group">
            <input  type="text" name="tdn" id="tdn" placeholder="YYYY-MM-DD HH:MM"  autocomplete="off" class="input rounded w-150px h-25px datetimepicker-input" value="<?php echo e($flight->tdn?formatTimestamps($flight->tdn)['date_time']:''); ?>">
        </div>
    </div>

    <div class="d-flex col-lg-3 col-sm-6 align-items-center ">
        <label class="w-lg-50px w-sm-150px" for="ata">ATA</label>
        <div class="input-group">
            <input  type="text" name="ata" id="ata" placeholder="YYYY-MM-DD HH:MM"  autocomplete="off" class="input rounded w-150px h-25px datetimepicker-input" value="<?php echo e($flight->ata?formatTimestamps($flight->ata)['date_time']:''); ?>">
        </div>
    </div>
</div>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flights\partials\edit_flight.blade.php ENDPATH**/ ?>