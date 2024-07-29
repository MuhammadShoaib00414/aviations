<div class="card-header min-h-20px justify-content-start p-0">
    <p class="p-2 text-dark fw-bold mb-0">
        Flight Details
    </p>
    <p class=" text-danger fw-bold ms-5 mt-2">
        <?php echo e($today); ?>

    </p>
</div>
<div class="card-body p-0 pt-0">
    <div class="timeline timeline-5">
        <div class="timeline-items" >
            <?php if(!empty($data)): ?>
            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="#" onClick="hit_me(<?php echo e($item['flight_id']); ?>)"
                    id="<?php echo e($item['flight_id']); ?>">
                    <div class="timeline-item ms-0 p-0 mt-1 leftPanelItem pb-1">
                        <div class="departureIcon float-start">
                            <img class="mh-25px mw-30px"
                                src="https://dhs.avbis.aero/assets/img/icons/others/departure32.png">
                        </div>
                        <div class="timeline-desc timeline-desc-light-primary mt-1 ">
                            <div class="m-0  d-flex">
                                <div class="w-70px">
                                    <img src="<?php echo e(asset('storage/airline_img/' . $item['airline_picture'])); ?>"
                                        class="w-65px">
                                </div>
                                <div class="two fs-7 mt-2 text-dark fw-bold ps-1 w-70px">
                                    <?php echo e($item['flight_info']); ?></div>
                                <div class="two fs-7 mt-2 text-dark fw-bold ps-1 w-85px">|
                                    <?php echo e($item['departure_code']); ?> -
                                    <?php echo e($item['arrival_code']); ?> </div>
                                <div class="one fs-8  mt-2 text-dark ps-1">
                                    <?php echo e($item['aircraft_aircraft_gate']); ?></div>
                            </div>

                            <div class="one m-0 d-flex mt-2">
                                <?php if(isset($item['atd']['time']) and !empty($item['atd']['time']) and $item['atd']['time'] != '--'): ?>
                                    <div class="ps-2 text-dark w-40px">
                                        <div
                                            class="badge badge-primary rounded-1 fs-9 blueBadge darkBlueBtn">
                                            ATD</div>
                                    </div>
                                    <div class="ps-2 text-dark fs-7 w-100px fw-semibold">
                                        <?php echo e($item['atd']['time']); ?>

                                    </div>
                                <?php elseif(isset($item['std']['time']) and !empty($item['std']['time']) and $item['std']['time'] != '--'): ?>
                                    <div class="ps-2 text-dark w-40px">
                                        <div
                                            class="badge badge-primary rounded-1 fs-9 blueBadge darkBlueBtn">
                                            STD</div>
                                    </div>
                                    <div class="ps-2 text-dark fs-7 w-100px fw-semibold"><?php echo e($item['std']['time']); ?>

                                    </div>
                                <?php elseif(isset($item['etd']['time']) and !empty($item['etd']['time']) and $item['etd']['time'] != '--'): ?>
                                    <div class="ps-2 text-dark w-40px">
                                        <div
                                            class="badge badge-primary rounded-1 fs-9 blueBadge darkBlueBtn">
                                            ETD</div>
                                    </div>
                                    <div class="ps-2 text-dark fs-7 w-100px fw-semibold"><?php echo e($item['etd']['time']); ?>

                                    </div>
                                <?php elseif(isset($item['ptd']['time']) and !empty($item['ptd']['time']) and $item['ptd']['time'] != '--'): ?>
                                    <div class="ps-2 text-dark w-40px">
                                        <div
                                            class="badge badge-primary rounded-1 fs-9 blueBadge darkBlueBtn">
                                            PTD</div>
                                    </div>
                                    <div class="ps-2 text-dark fs-7 w-100px fw-semibold"><?php echo e($item['ptd']['time']); ?>

                                    </div>
                                <?php endif; ?>


                                <?php if(isset($item['ata']['time']) and !empty($item['ata']['time']) and $item['ata']['time'] != '--'): ?>
                                <div class="ps-2 text-dark w-40px">
                                    <div
                                        class="badge badge-primary rounded-1 fs-9 blueBadge darkBlueBtn">
                                        ATA</div>
                                </div>

                                <div class="ps-2 text-dark fs-7 w-100px fw-semibold"><?php echo e($item['ata']['time']); ?></div>
                                <?php elseif(isset($item['sta']['time']) and !empty($item['sta']['time']) and $item['sta']['time'] != '--'): ?>
                                    <div
                                        class="badge badge-primary rounded-1 fs-9 blueBadge darkBlueBtn">
                                        STA</div>
                                    <div class="ps-2 text-dark fs-7 w-100px fw-semibold"><?php echo e($item['sta']['time']); ?></div>
                                <?php elseif(isset($item['eta']['time']) and !empty($item['eta']['time']) and $item['eta']['time'] != '--'): ?>
                                <div class="ps-2 text-dark w-40px">
                                    <div
                                    class="badge badge-primary rounded-1 fs-9 blueBadge darkBlueBtn">
                                    ETA</div>
                                </div>
                                    <div class="ps-2 text-dark fs-7 w-100px fw-semibold"><?php echo e($item['eta']['time']); ?></div>
                                <?php elseif(isset($item['pta']['time']) and !empty($item['pta']['time']) and $item['pta']['time'] != '--'): ?>
                                    <div
                                        class="badge badge-primary rounded-1 fs-9 blueBadge darkBlueBtn">
                                        PTA</div>
                                    <div class="ps-2 text-dark fs-7 w-100px fw-semibold"><?php echo e($item['pta']['time']); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <h6 align="center" style="padding-top:10px">Total Flights :  <?php echo e($total_count); ?></h6>
            <?php else: ?>
                <h3 align="center">No Flight Found</h3>
            <?php endif; ?>
        </div>
    </div>
</div>


<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-comms_b\flightcomm_flight_filter.blade.php ENDPATH**/ ?>