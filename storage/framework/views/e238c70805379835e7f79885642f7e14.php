<input type="hidden" value="<?php echo e($flight->id); ?>" id="c_flight_id" name="flight_id">
<input type="hidden" id="c_updated_by_id" name="updated_by_id" value="<?php echo e($user_id); ?>">

<div class="row mb-2">
    <div class="col ">
        <label class="fw-semibold table-heading-conf mb-0" for="c_airline_id_main">Airline / Operator<span class="text-danger">*</span></label>

        <select disabled class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="c_airline_id_main" name="airline_id">
            <?php if(!empty($airline)): ?>
                <option  value="<?php echo e($airline->id); ?>" ><span class="w-30px"> <?php echo e($airline->icao); ?></span> |<span class="w-30px"> <?php echo e(empty($airline->iata) ? ' ' : $airline->iata); ?></span> | <?php echo e($airline->name); ?></option>
            <?php endif; ?>
        </select>
        <div class="text-danger" id="error_c_airline_id_main"></div>
    </div>

    <div class="col">
        <label class=" fw-semibold table-heading-conf mb-0" for="c_flight_datetime_main">Date<span class="text-danger" >*</span></label>
        <?php 
            $flight_datetime = \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y');
        ?>
        <input autocomplete="off" disabled class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker " value="<?php echo e($flight_datetime); ?>" name="datetime_main" id="c_flight_datetime_main" type="text" />

        <div class="text-danger" id="error_c_flight_datetime_main"></div>
    </div>

    <div class="col">
        <label class="fw-semibold table-heading-conf mb-0" for="c_inbound_flight_id_main">Inbound Flight No.<span class="text-danger" >*</span></label>

        <div class="d-flex">
            <select  class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select"  id="c_inbound_flight_id_main" name="inbound_flight_id">
                <option value="">Select</option>
                <?php $__currentLoopData = $inbound_flights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inbound_flight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $airport_detail = "";
                        $flight_info = "";
                        $selected = "";
                        $date = "";
                        $timings_arr = '';
                        // if(!empty($inbound_flight->flightNumber)){ 
                            if(!empty($inbound_pairing_flight) && ($inbound_pairing_flight == $inbound_flight->id)){
                                $selected = "selected";
                            }
                            $airport_detail = $inbound_flight->departureAirport?->iata_code ?? null;
                            $airport_detail .= '-' . $inbound_flight->arrivalAirport?->iata_code ?? null;
                            $flight_info = substr($inbound_flight->flight_info, 2);

                            $date = \Carbon\Carbon::parse($inbound_flight->flight_datetime)->format('dM');

                            if(isset($inbound_flight->ata) and !empty($inbound_flight->ata) and $inbound_flight->ata != "--") {
                                $timings_arr = 'ATA ' . formatTimestamps($inbound_flight->ata)['time'];
                            }elseif(isset($inbound_flight->eta) and !empty($inbound_flight->eta) and $inbound_flight->eta != "--") {
                                $timings_arr = 'ETA ' . formatTimestamps($inbound_flight->eta)['time'];
                            }elseif(isset($inbound_flight->pta) and !empty($inbound_flight->pta) and $inbound_flight->pta != "--") {
                                $timings_arr = 'PTA ' . formatTimestamps($inbound_flight->pta)['time'];
                            }elseif(isset($inbound_flight->sta) and !empty($inbound_flight->sta) and $inbound_flight->sta != "--") {
                                $timings_arr = 'STA ' . formatTimestamps($inbound_flight->sta)['time'];
                            }
                        // }
                    ?>
                    <option <?php echo e($selected); ?> value="<?php echo e($inbound_flight->id); ?>"><?php echo e($flight_info . ' ' . $airport_detail); ?> - <?php echo e($date); ?> - <?php echo e($timings_arr); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="text-danger" id="error_c_inbound_flight_id"></div>
    </div>

    <div class="col">
        <label class=" fw-semibold table-heading-conf mb-0" for="c_outbound_flight_id">Outbound Flight No<span class="text-danger" >*</span></label>

        <div class="d-flex">
            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="c_outbound_flight_id" name="outbound_flight_id">
                <option value="">Select</option>
                <?php $__currentLoopData = $outbound_flights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $outbound_flight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $airport_detail = "";
                        $flight_info = "";
                        $selected = "";
                        $date = "";
                        // if(!empty($outbound_flight->flightNumber)){ 
                            if(!empty($outbound_pairing_flight) && ($outbound_pairing_flight == $outbound_flight->id)){
                                $selected = "selected";
                            }
                            $airport_detail = $outbound_flight->departureAirport?->iata_code ?? null;
                            $airport_detail .= '-' . $outbound_flight->arrivalAirport?->iata_code ?? null;
                            $flight_info = substr($outbound_flight->flight_info, 2);

                            $date = \Carbon\Carbon::parse($outbound_flight->flight_datetime)->format('dM');
                        // }

                        $timings_dep = '';
                        if(isset($outbound_flight->atd) and !empty($outbound_flight->atd) and $outbound_flight->atd != "--") {
                            $timings_dep = 'ATD ' . formatTimestamps($outbound_flight->atd)['time'];
                        }elseif(isset($outbound_flight->etd) and !empty($outbound_flight->etd) and $outbound_flight->etd != "--") {
                            $timings_dep = 'ETD ' . formatTimestamps($outbound_flight->etd)['time'];
                        }elseif(isset($outbound_flight->ptd) and !empty($outbound_flight->ptd) and $outbound_flight->ptd != "--") {
                            $timings_dep = 'PTD ' . formatTimestamps($outbound_flight->ptd)['time'];
                        }elseif(isset($outbound_flight->std) and !empty($outbound_flight->std) and $outbound_flight->std != "--") {
                            $timings_dep = 'STD ' . formatTimestamps($outbound_flight->std)['time'];
                        }
                    ?>
                    <option <?php echo e($selected); ?> value="<?php echo e($outbound_flight->id); ?>"><?php echo e($flight_info . ' ' . $airport_detail); ?> - <?php echo e($date); ?> - <?php echo $timings_dep; ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="text-danger" id="error_c_outbound_flight_id"></div>
    </div>
    
</div>

<div class="row mb-2">

    <div class="col">
        <label class="fw-semibold table-heading-conf mb-0">Reason For Cancellation<span class="text-danger">*</span></label>
        <textarea class="input rounded h-30px border border-dark fs-8 border-opacity-50" name="cancellation_reason" id="cancellation_reason_main"
            placeholder="Reason for Cancellation" required></textarea>
    </div>

    <div class="col">
        <label class="fw-semibold table-heading-conf mb-0">Cancellation Received At<span class="text-danger">*</span></label>
        <input type="text" name="cancellation_received_at_main" id="cancellation_received_at_main"
            class="input rounded h-30px border border-dark fs-8 border-opacity-50 cancellation_received_at" value="" autocomplete="off" required>
    </div>

    <div class="col">
        <label class=" fw-semibold table-heading-conf mb-0" for="sod_completed_main">SOD Completed</label>
        <div class="d-flex">
            <input type="checkbox" id="sod_completed_main" name="sod_completed" value="1">
        </div>
    </div>

    <div class="col">
        <label class=" fw-semibold table-heading-conf mb-0" for="cancel_both">Cancel Both</label>
        <div class="d-flex">
            <input type="checkbox" id="cancel_both" name="cancel_both">
        </div>
    </div>
</div><?php /**PATH D:\laragon\www\ams_fr\resources\views/partials/modals/cancel_flight_form.blade.php ENDPATH**/ ?>