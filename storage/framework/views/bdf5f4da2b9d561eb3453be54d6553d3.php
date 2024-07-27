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
                                        <div class="timeline-items">
                                            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <a href="javascript:void(0);" onClick="hit_me(<?php echo e($item['flight_id']); ?>)" id="<?php echo e($item['flight_id']); ?>">
                                                <?php
                                                    $outbound = "";
                                                    $outbound_html = "";
                                                    $inbound = "";
                                                    $inbound_html = "";

                                                    if(in_array($item['departure_airport_id'],$h_airports)){
                                                        $outbound = 1;
                                                        $delayTime = "";
                                                        $outbound_html .= '<div class="text-dark w-28px align-items">
                                                                    <div class="badge lightBlueBtn">STD</div>
                                                                </div>
                                                                <div class="ps-2 text-dark fs-7 w-80px fw-semibold">'.$item['std']['day_time'].'
                                                                </div>';

                                                        $obo_title = "";
                                                        $obo_time = "";
                                                        $obo_color = "lightBlueBtn";
                                                        if(isset($item['atd']['day_time']) and !empty($item['atd']['day_time']) and $item['atd']['day_time'] != '--'){
                                                            $obo_title  =   "ATD";
                                                            $obo_time   =   $item['atd']['day_time'];
                                                            $stdC = \Carbon\Carbon::createFromTimeString($item['std']['time']);
                                                            $atdC = \Carbon\Carbon::createFromTimeString($item['atd']['time']);
                                                            // $oboDiffInMinutes = $stdC->diffInMinutes($atdC);
                                                            if($atdC->greaterThan($stdC)){
                                                                $obo_color = "redBtn";
                                                                $delayTime = $stdC->diff($atdC)->format('%H:%I');
                                                            } else {
                                                                $obo_color = "greenBtn";
                                                            }
                                                        } elseif(isset($item['etd']['day_time']) and !empty($item['etd']['day_time']) and $item['etd']['day_time'] != '--') {
                                                            $obo_title  =   "ETD";
                                                            $obo_time   =   $item['etd']['day_time'];
                                                            $obo_color = "yellowBtn";
                                                        } else {
                                                            $obo_title  =   "ETD";
                                                            $obo_time   =   $item['std']['day_time'];
                                                        }

                                                        $outbound_html .= '<div class="text-dark w-28px align-items">
                                                            <div class="badge '.$obo_color.'">'.$obo_title.'</div>
                                                        </div>
                                                        <div class="ps-2 text-dark fs-7 w-80px fw-semibold">'.$obo_time.'</div>';

                                                        $outbound_html .= '<div class="text-danger fw-semibold fs-7  align-items w-80px" style="margin-left:0.5rem">'.$item['flight_delays'].'</div>';

                                                        if(!empty($delayTime)){
                                                            $outbound_html .= '<div class="text-danger fw-semibold fs-7  align-items" style="margin-left:0.5rem !important;width: 36px;">'.$delayTime.'</div>';
                                                        }
                                                    } elseif(in_array($item['arrival_airport_id'],$h_airports)){
                                                        $inbound = 1;
                                                        $delay          =   "";
                                                        $delay_color    =   "";

                                                        $inbound_html .= '<div class="text-dark w-28px align-items">
                                                                    <div class="badge lightBlueBtn">STA</div>
                                                                </div>
                                                                <div class="ps-2 text-dark fs-7 w-80px fw-semibold">'.$item['sta']['day_time'].'</div>';

                                                        $ibo_title = "";
                                                        $ibo_time = "";
                                                        $ibo_color = "lightBlueBtn";
                                                        if(isset($item['ata']['day_time']) and !empty($item['ata']['day_time']) and $item['ata']['day_time'] != '--') {
                                                            $ibo_title  =   "ATA";
                                                            $ibo_time   =   $item['ata']['day_time'];

                                                            $staC = \Carbon\Carbon::createFromTimeString($item['sta']['time']);
                                                            $ataC = \Carbon\Carbon::createFromTimeString($item['ata']['time']);
                                                            $delay = $staC->diff($ataC)->format('%H:%I');
                                                            // $delay = $staC->diffInMinutes($ataC);
                                                            // $delay = $delay->format('%H:%I');
                                                            if ($ataC->greaterThan($staC)) {
                                                                $delay_color = "text-danger";
                                                                $delay = 'LIB - '.$delay;
                                                                $ibo_color = "redBtn";
                                                            } else {
                                                                $delay = 'EIB - '.$delay;
                                                                $delay_color = "text-success";
                                                                $ibo_color = "greenBtn";
                                                            }
                                                        } elseif(isset($item['eta']['day_time']) and !empty($item['eta']['day_time']) and $item['eta']['day_time'] != '--') {
                                                            $ibo_title  =   "ETA";
                                                            $ibo_time   =   $item['eta']['day_time'];

                                                            $staC = \Carbon\Carbon::createFromTimeString($item['sta']['time']);
                                                            $etaC = \Carbon\Carbon::createFromTimeString($item['eta']['time']);
                                                            $delay = $staC->diff($etaC)->format('%H:%I');
                                                            // $delay = $staC->diffInMinutes($etaC);
                                                            // $delay = sprintf('%02d', abs($delay));
                                                            if ($etaC->greaterThan($staC)) {
                                                                $delay_color = "text-danger";
                                                                $delay = 'LIB - '.$delay;
                                                            } else {
                                                                $delay = 'EIB - '.$delay;
                                                                $delay_color = "text-success";
                                                            }
                                                            $ibo_color = "yellowBtn";
                                                        } else {
                                                            $ibo_title  =   "ETA";
                                                            $ibo_time   =   $item['sta']['day_time'];
                                                        }

                                                        $inbound_html .= '<div class="text-dark w-28px align-items">
                                                            <div class="badge '.$ibo_color.'">'.$ibo_title.'</div>
                                                        </div>
                                                        <div class="ps-2 text-dark fs-7 w-80px fw-semibold">'.$ibo_time.'</div>';

                                                        if(!empty($delay)){
                                                            $inbound_html .= '<div class="delaycode '.$delay_color.' fw-semibold fs-7 ps-4" style="padding-left:0.5rem !important">'.$delay.'</div>';
                                                        }
                                                    }
                                                ?>

                                                <div class="timeline-item  <?php echo e(($item['messages_count'] > 0)?"leftPanelItem":""); ?> min-h-45px pb-1">
                                                    
                                                    

                                                    <div class="departureIcon ps-3 pe-2 d-flex justify-content-center align-items-center h-45px">
                                                        <?php if($outbound): ?>
                                                            <img class="mh-25px mw-30px" src="<?php echo e(asset('assets/images/icon/outbound.png')); ?>">
                                                        <?php else: ?>
                                                            <img class="mh-25px mw-30px" src="<?php echo e(asset('assets/images/icon/inbound.png')); ?>">
                                                        <?php endif; ?>
                                                    </div>
                                                    
                                                    <div class="timeline-desc timeline-desc-light-primary mt-1 w-350px">
                                                        <div class="m-0  d-flex">
                                                            <div class="w-70px">
                                                                <img src="<?php echo e(asset('storage/airline_img/' . $item['airline_picture'])); ?>"
                                                                    class="w-65px mh-30px">
                                                            </div>
                                                            <div class="two fs-7 text-dark fw-bold ps-1 w-65px inline-flex">
                                                                <?php echo e($item['flight_info']); ?></div>
                                                            <div class="two fs-7 text-dark fw-bold ps-1 w-85px inline-flex">|
                                                                <?php echo e($item['departure_code']); ?> -
                                                                <?php echo e($item['arrival_code']); ?> </div>
                                                            <div class="one fs-8  text-dark ps-1 inline-flex">
                                                                <?php echo e($item['aircraft_aircraft_gate']); ?></div>
                                                        </div>

                                                        <div class="m-0 d-flex">
                                                            <?php echo $outbound_html; ?>

                                                            <?php echo $inbound_html; ?>

                                                        </div>
                                                    </div>

                                                    <div class="notificationBadge d-flex justify-content-center align-items-center h-50px">
                                                        <?php if($item['chats_count'] > 0): ?>
                                                        <div class="badge badge-success  fs-9 rounded-4">
                                                           <?php echo e($item['chats_count']); ?></div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </a>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <h6 align="center" style="padding-top:10px">Total Flights :
                                                <?php echo e($total_count); ?></h6>
                                        </div>
                                    </div>
                                </div><?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-comms_21_07_2024\flightcomm_flight_filter.blade.php ENDPATH**/ ?>