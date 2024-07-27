
<form id="editFlightPopupForm">
    <div class=" w-100 m-0 pt-0">
        <input type="hidden" name="flight_id" id="e_flight_id_main" value="<?php echo e($flight->id); ?>">
        <div class="row mb-2">
            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_airline_id_main">Airline / Operator<span class="text-danger">*</span></label>

                <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="e_airline_id_main" name="airline_id">
                    <option value="">Select</option>
                    <?php $__currentLoopData = $airlines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $airline): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $selected_airline = "";
                            if(!empty($flight) && $flight->airline_id == $airline->id){
                                $selected_airline = "selected";
                            }
                        ?>
                        <option <?php echo e($selected_airline); ?>  value="<?php echo e($airline->id); ?>" ><span class="w-30px"> <?php echo e($airline->icao); ?></span> |<span class="w-30px"> <?php echo e(empty($airline->iata) ? ' ' : $airline->iata); ?></span> | <?php echo e($airline->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <div class="text-danger" id="error_e_airline_id_main"></div>
            </div>

            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_flight_number_id_main">Flight No.<span class="text-danger" >*</span></label>

                <div class="d-flex">
                    <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="e_flight_number_id_main" name="flight_number_id">
                        <option value="">Select</option>
                        <?php $__currentLoopData = $flight_numbers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flight_number): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $airport_detail = $flight_number->departureAirport?->iata_code ?? null;
                                $airport_detail .= ' - ' . $flight_number->arrivalAirport?->iata_code ?? null;
                                $flight_info = substr($flight_number->flight_info, 2);
                            ?>
                            <option <?php echo e(($flight->master_id == $flight_number->id)?"selected":""); ?> value="<?php echo e($flight_number->id); ?>"><?php echo e($flight_info . ' ' . $airport_detail); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="text-danger" id="error_e_flight_number_id_main"></div>

            </div>

            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_flight_datetime_main">Date<span class="text-danger" >*</span></label>
                <?php 
                    $flight_datetime = \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y');
                ?>
                <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker " value="<?php echo e($flight_datetime); ?>" name="datetime_main" id="e_flight_datetime_main" type="text" />

                <div class="text-danger" id="error_e_flight_datetime_main"></div>
            </div>

            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_aircraft_type_id_main">A/C Type</label>

                <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="e_aircraft_type_id_main" name="aircraft_type_id">
                    <option value="">Select</option>
                    <?php $__currentLoopData = $aircraftTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aircraftType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option <?php echo e((!empty($flight->aircraft_type_id) && $flight->aircraft_type_id == $aircraftType->id)?"selected":""); ?> value="<?php echo e($aircraftType->id); ?>"><?php echo e($aircraftType->icao); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_aircraft_id_main">A/C REGN</label>

                <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="e_aircraft_id_main" name="aircraft_id">
                    <option value="">Select</option>
                    <?php $__currentLoopData = $aircrafts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aircraft): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option <?php echo e((!empty($flight->aircraft_id) && $flight->aircraft_id == $aircraft->id)?"selected":""); ?> value="<?php echo e($aircraft->id); ?>"><?php echo e($aircraft->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="svc_type_main">SVC Type</label>

                <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="svc_type_main" name="svc_type_main">
                    <option value="">Select</option>
                </select>
            </div>
        </div>

        <div class="row mb-2">
            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_std_main">SOBT | STD<span class="text-danger">*</span></label>
                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true"><?php echo e(formatTimestamps($flight->std)?formatTimestamps($flight->std)['day_time']:''); ?></div>
                    
                    <input  type="hidden" name="std" id="e_std_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="<?php echo e(!empty($flight->std)?$flight->std:''); ?>">

                    <div class="text-danger" id="error_e_std_main"></div>
                </div>
            </div>

            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_etd_main">EOBT | ETD</label>
                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true"><?php echo e(formatTimestamps($flight->etd)?formatTimestamps($flight->etd)['day_time']:''); ?></div>
                    
                    <input  type="hidden" name="etd" id="e_etd_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="<?php echo e(!empty($flight->etd)?$flight->etd:''); ?>">

                    <div class="text-danger" id="error_e_etd_main"></div>
                </div>
            </div>
            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_tobt_main">TOBT</label>
                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true"><?php echo e(formatTimestamps($flight->tobt)?formatTimestamps($flight->tobt)['day_time']:''); ?></div>
                    
                    <input  type="hidden" name="tobt" id="e_tobt_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="<?php echo e(!empty($flight->tobt)?$flight->tobt:''); ?>">

                    <div class="text-danger" id="error_e_tobt_main"></div>
                </div>
            </div>
            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_atd_main">AOBT | ATD</label>
                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true"><?php echo e(formatTimestamps($flight->atd)?formatTimestamps($flight->atd)['day_time']:''); ?></div>
                    
                    <input  type="hidden" name="atd" id="e_atd_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="<?php echo e(!empty($flight->atd)?$flight->atd:''); ?>">

                    <div class="text-danger" id="error_e_atd_main"></div>
                </div>
            </div>

            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_ctot_main">CTOT</label>
                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true"><?php echo e(formatTimestamps($flight->ctot)?formatTimestamps($flight->ctot)['day_time']:''); ?></div>
                    
                    <input  type="hidden" name="ctot" id="e_ctot_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="<?php echo e(!empty($flight->ctot)?$flight->ctot:''); ?>">

                    <div class="text-danger" id="error_e_ctot_main"></div>
                </div>
            </div>

            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_etot_main">ETOT</label>
                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true"><?php echo e(formatTimestamps($flight->etot)?formatTimestamps($flight->etot)['day_time']:''); ?></div>
                    
                    <input  type="hidden" name="etot" id="e_etot_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="<?php echo e(!empty($flight->etot)?$flight->etot:''); ?>">

                    <div class="text-danger" id="error_e_etot_main"></div>
                </div>
            </div>

            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_abn_main">ATOT | ABN</label>
                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true"><?php echo e(formatTimestamps($flight->abn)?formatTimestamps($flight->abn)['day_time']:''); ?></div>
                    
                    <input  type="hidden" name="abn" id="e_abn_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="<?php echo e(!empty($flight->abn)?$flight->abn:''); ?>">

                    <div class="text-danger" id="error_e_abn_main"></div>
                </div>
            </div>
        </div>
    

        <div class="row mb-2">
            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_sta_main">SIBT | STA<span class="text-danger">*</span></label>

                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true"><?php echo e(formatTimestamps($flight->sta)?formatTimestamps($flight->sta)['day_time']:''); ?></div>
                    
                    <input  type="hidden" name="sta" id="e_sta_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="<?php echo e(!empty($flight->sta)?$flight->sta:''); ?>">

                    <div class="text-danger" id="error_e_sta_main"></div>
                </div>
            </div>

            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_eta_main">ELDT | ETA</label>

                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true"><?php echo e(formatTimestamps($flight->eta)?formatTimestamps($flight->eta)['day_time']:''); ?></div>
                    
                    <input  type="hidden" name="eta" id="e_eta_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="<?php echo e(!empty($flight->eta)?$flight->eta:''); ?>">

                    <div class="text-danger" id="error_e_eta_main"></div>
                </div>
            </div>

            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_tdn_main">ALDT | TDN</label>

                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true"><?php echo e(formatTimestamps($flight->tdn)?formatTimestamps($flight->tdn)['day_time']:''); ?></div>
                    
                    <input  type="hidden" name="tdn" id="e_tdn_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="<?php echo e(!empty($flight->tdn)?$flight->tdn:''); ?>">

                    <div class="text-danger" id="error_e_tdn_main"></div>
                </div>
            </div>

            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_eibt_main">EIBT</label>

                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true"><?php echo e(formatTimestamps($flight->eibt)?formatTimestamps($flight->eibt)['day_time']:''); ?></div>
                    
                    <input  type="hidden" name="eibt" id="e_eibt_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="<?php echo e(!empty($flight->eibt)?$flight->eibt:''); ?>">

                    <div class="text-danger" id="error_e_eibt_main"></div>
                </div>
            </div>

            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="e_ata_main">AIBT | ATA</label>

                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true"><?php echo e(formatTimestamps($flight->ata)?formatTimestamps($flight->ata)['day_time']:''); ?></div>
                    
                    <input  type="hidden" name="ata" id="e_ata_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="<?php echo e(!empty($flight->ata)?$flight->ata:''); ?>">

                    <div class="text-danger" id="error_e_ata_main"></div>
                </div>
            </div>

            <div class="col">
                
            </div>

            <div class="col">
                
            </div>
            
        </div>

        <div class="col-md-12"  style="text-align: right;">
            <button type="submit" class="btn btn-sm btn-primary editFlightPopupFormBtn">
                <span class="indicator-label ">Update</span>
            </button>
        </div>

        <div class="col-md-12">
            <p class="text-danger" id="editFlightAlreadyExistMain"></p>
        </div>

    </div>
</form>
        <?php /**PATH D:\laragon\www\ams_fr\resources\views\partials\modals\edit_flight_form_popup.blade.php ENDPATH**/ ?>