<div class="tab-pane" id="flightMessagesTab">
    <ul class="nav nav-tabs nav-line-tabs" role="tablist">
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link bg-transparent subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
                role="tab" aria-selected="false" href="#pairFlightTabMain" data-bs-toggle="tab"
                tabindex="-1">
                Pair Flight
                <span class="underline"></span>
            </a>
        </li>

        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link bg-transparent subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative "
                role="tab" aria-selected="true" href="#unPairFlightTabMain" data-bs-toggle="tab"
                tabindex="-1"> Un-Pair Flight
                <span class="underline"></span>
            </a>
        </li>
    </ul>

    <div class="tab-content mt-5">
        <!-- Pair Flight Begin -->
        <div class="tab-pane fade show active bg-color-white editable_div" id="pairFlightTabMain">
            <div class="row">
                <div class="col-md-12 px-5">
                    <form id="pairedFlightPopupForm">
                        <div class=" w-100 m-0 pt-0">
                            <input type="hidden" name="created_by_id" value="<?php echo e($user_id); ?>">
                            <input type="hidden" name="flight_id" id="p_flight_id_main" value="<?php echo e($flight->id); ?>">
                            <div class="row mb-2">
                                <div class="col-lg-3 col-sm-6 ">
                                    <label class=" fw-semibold table-heading-conf mb-0" for="p_airline_id_main">Airline / Operator<span class="text-danger">*</span></label>

                                    <select  class="form-select fs-8 h-25px input rounded pe-0" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="p_airline_id_main" name="airline_id">
                                        <?php if(!empty($airline)): ?>
                                            <option  value="<?php echo e($airline->id); ?>" ><span class="w-30px"> <?php echo e($airline->icao); ?></span> |<span class="w-30px"> <?php echo e(empty($airline->iata) ? ' ' : $airline->iata); ?></span> | <?php echo e($airline->name); ?></option>
                                        <?php endif; ?>
                                    </select>
                                    <div class="text-danger" id="error_p_airline_id_main"></div>
                                </div>

                                <div class="col-lg-2 col-sm-6">
                                    <label class=" fw-semibold table-heading-conf mb-0" for="p_flight_datetime_main">Date<span class="text-danger" >*</span></label>
                                    <?php
                                        $flight_datetime = \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y');
                                    ?>
                                    <input autocomplete="off" readonly class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker " value="<?php echo e($flight_datetime); ?>" name="datetime_main" id="p_flight_datetime_main" type="text" />

                                    <div class="text-danger" id="error_p_flight_datetime_main"></div>
                                </div>

                                <div class="col-lg-4 col-sm-6 w-225px">
                                    <label class="fw-semibold table-heading-conf mb-0" for="p_inbound_flight_id_main">Inbound Flight No.<span class="text-danger" >*</span></label>

                                    <div class="d-flex">
                                        <select  class="form-select fs-8 h-25px input rounded pe-0" data-control="select2" data-close-on-select="true" data-placeholder="Select"  id="p_inbound_flight_id_main" name="inbound_flight_id">
                                            <option value="">Select</option>
                                            <?php $__currentLoopData = $inbound_flights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inbound_flight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $airport_detail = "";
                                                    $flight_info = "";
                                                    $selected = "";
                                                    $date = "";
                                                    $timings_arr = '';
                                                    if(!empty($inbound_flight->flightNumber)){
                                                        if(!empty($inbound_pairing_flight) && ($inbound_pairing_flight == $inbound_flight->id)){
                                                            $selected = "selected";
                                                        }
                                                        $airport_detail = $inbound_flight->flightNumber->departureAirport?->iata_code ?? null;
                                                        $airport_detail .= ' - ' . $inbound_flight->flightNumber->arrivalAirport?->iata_code ?? null;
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
                                                    }
                                                ?>
                                                <option <?php echo e($selected); ?> value="<?php echo e($inbound_flight->id); ?>"><?php echo e($flight_info . ' ' . $airport_detail); ?> - <?php echo e($date); ?> - <?php echo e($timings_arr); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                    <div class="text-danger" id="error_inbound_flight_id"></div>
                                </div>

                                <div class="col-lg-3 col-sm-6 w-225px">
                                    <label class=" fw-semibold table-heading-conf mb-0" for="p_outbound_flight_id">Outbound Flight No<span class="text-danger" >*</span></label>

                                    <div class="d-flex">
                                        <select class="form-select fs-8 h-25px input rounded pe-0" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="p_outbound_flight_id" name="outbound_flight_id">
                                            <option value="">Select</option>
                                            <?php $__currentLoopData = $outbound_flights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $outbound_flight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $airport_detail = "";
                                                    $flight_info = "";
                                                    $selected = "";
                                                    $date = "";
                                                    if(!empty($outbound_flight->flightNumber)){
                                                        if(!empty($outbound_pairing_flight) && ($outbound_pairing_flight == $outbound_flight->id)){
                                                            $selected = "selected";
                                                        }
                                                        $airport_detail = $outbound_flight->flightNumber->departureAirport?->iata_code ?? null;
                                                        $airport_detail .= ' - ' . $outbound_flight->flightNumber->arrivalAirport?->iata_code ?? null;
                                                        $flight_info = substr($outbound_flight->flight_info, 2);

                                                        $date = \Carbon\Carbon::parse($outbound_flight->flight_datetime)->format('dM');
                                                    }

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
                                    <div class="text-danger" id="error_outbound_flight_id"></div>
                                </div>

                            </div>


                            <div class="col-md-12"  style="text-align: right;">
                                <button type="submit" class="submitButton pairedFlightSubmitBtn">
                                    <span class="indicator-label ">Submit</span>
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Pair Flight End -->

        <!-- Un Pair Flight Begin -->
        <div class="tab-pane fade show  bg-color-white editable_div w-100" id="unPairFlightTabMain">
            <div class="row">
                <div class="col-md-12 px-5">
                    <form id="unPairedFlightPopupForm">
                        <div class=" w-100 m-0 pt-0">
                            <input type="hidden" name="created_by_id" value="<?php echo e($user_id); ?>">
                            <input type="hidden" name="flight_id" id="up_flight_id_main" value="<?php echo e($flight->id); ?>">
                            <div class="row mb-2">
                                <div class="col-lg-3 col-sm-6 ">
                                    <label class=" fw-semibold table-heading-conf mb-0" for="up_airline_id_main">Airline / Operator<span class="text-danger">*</span></label>

                                    <select  class="form-select fs-8 h-25px input rounded pe-0" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="up_airline_id_main" name="airline_id">
                                        <?php if(!empty($airline)): ?>
                                            <option  value="<?php echo e($airline->id); ?>" ><span class="w-30px"> <?php echo e($airline->icao); ?></span> |<span class="w-30px"> <?php echo e(empty($airline->iata) ? ' ' : $airline->iata); ?></span> | <?php echo e($airline->name); ?></option>
                                        <?php endif; ?>
                                    </select>
                                    <div class="text-danger" id="error_up_airline_id_main"></div>
                                </div>

                                <div class="col-lg-2 col-sm-6">
                                    <label class=" fw-semibold table-heading-conf mb-0" for="up_flight_datetime_main">Date<span class="text-danger" >*</span></label>
                                    <?php
                                        $flight_datetime = \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y');
                                    ?>
                                    <input autocomplete="off" readonly class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker " value="<?php echo e($flight_datetime); ?>" name="datetime_main" id="up_flight_datetime_main" type="text" />

                                    <div class="text-danger" id="error_up_flight_datetime_main"></div>
                                </div>

                                <div class="col-lg-4 col-sm-6 w-225px">
                                    <label class="fw-semibold table-heading-conf mb-0" for="up_inbound_flight_id_main">Inbound Flight No.<span class="text-danger" >*</span></label>

                                    <div class="d-flex">
                                        <select  class="form-select fs-8 h-25px input rounded pe-0" data-control="select2" data-close-on-select="true" data-placeholder="Select"  id="up_inbound_flight_id_main" name="inbound_flight_id">
                                            <option value="">Select</option>
                                            <?php $__currentLoopData = $inbound_flights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inbound_flight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $airport_detail = "";
                                                    $flight_info = "";
                                                    $selected = "";
                                                    $date = "";
                                                    $timings_arr = '';
                                                    if(!empty($inbound_flight->flightNumber)){
                                                        if(!empty($inbound_pairing_flight) && ($inbound_pairing_flight == $inbound_flight->id)){
                                                            $selected = "selected";
                                                        }
                                                        $airport_detail = $inbound_flight->flightNumber->departureAirport?->iata_code ?? null;
                                                        $airport_detail .= ' - ' . $inbound_flight->flightNumber->arrivalAirport?->iata_code ?? null;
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
                                                    }
                                                ?>
                                                <option <?php echo e($selected); ?> value="<?php echo e($inbound_flight->id); ?>"><?php echo e($flight_info . ' ' . $airport_detail); ?> - <?php echo e($date); ?> - <?php echo e($timings_arr); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                    <div class="text-danger" id="error_up_inbound_flight_id_main"></div>
                                </div>

                                <div class="col-lg-3 col-sm-6 w-225px">
                                    <label class=" fw-semibold table-heading-conf mb-0" for="up_outbound_flight_id">Outbound Flight No<span class="text-danger" >*</span></label>

                                    <div class="d-flex">
                                        <select class="form-select fs-8 h-25px input rounded pe-0" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="up_outbound_flight_id" name="outbound_flight_id">
                                            <option value="">Select</option>
                                            <?php $__currentLoopData = $outbound_flights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $outbound_flight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $airport_detail = "";
                                                    $flight_info = "";
                                                    $selected = "";
                                                    $date = "";
                                                    if(!empty($outbound_flight->flightNumber)){
                                                        if(!empty($outbound_pairing_flight) && ($outbound_pairing_flight == $outbound_flight->id)){
                                                            $selected = "selected";
                                                        }
                                                        $airport_detail = $outbound_flight->flightNumber->departureAirport?->iata_code ?? null;
                                                        $airport_detail .= ' - ' . $outbound_flight->flightNumber->arrivalAirport?->iata_code ?? null;
                                                        $flight_info = substr($outbound_flight->flight_info, 2);

                                                        $date = \Carbon\Carbon::parse($outbound_flight->flight_datetime)->format('dM');
                                                    }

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
                                    <div class="text-danger" id="error_up_outbound_flight_id"></div>
                                </div>

                            </div>


                            <div class="col-md-12"  style="text-align: right;">
                                <button type="submit" class="submitButton unPairedFlightSubmitBtn">
                                    <span class="indicator-label ">Submit</span>
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Un Pair Flight End -->

    </div>
</div>



<?php /**PATH D:\laragon\www\ams_fr\resources\views\partials\modals\paired_flight_form_popup.blade.php ENDPATH**/ ?>