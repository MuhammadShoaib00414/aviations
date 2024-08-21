<div class="row">
    <div class="col-md-12">
        <ul class="nav nav-tabs nav-line-tabs mb-0 fs-6 popupNav w-100 px-0 pt-1" id="popupNav_id" role="tablist">
            <li class="nav-item" role="presentation" <?php echo check_msg_available($flight_messages, 'PRL'); ?>>
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_1" aria-selected="false" role="tab" tabindex="-1" id="prl_tab">PRL</a>
            </li>
            <li class="nav-item" role="presentation" <?php echo check_msg_available($flight_messages, 'PNL'); ?>>
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_2" aria-selected="false" role="tab" tabindex="-1" id="pnl_tab">PNL</a>
            </li>
            <li class="nav-item" role="presentation" <?php echo check_msg_available($flight_messages, ['MVT', 'MVA']); ?>>
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_4" aria-selected="false" role="tab" tabindex="-1" id="mvt_tab">MVT</a>
            </li>
            <li class="nav-item" role="presentation" <?php echo check_msg_available($flight_messages, 'LDM'); ?>>
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_3" aria-selected="false" role="tab" tabindex="-1" id="ldm_tab">LDM</a>
            </li>
            <li class="nav-item" role="presentation" <?php echo check_msg_available($flight_messages, 'LIR'); ?>>
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_5" aria-selected="false" role="tab" tabindex="-1" id="lir_tab">LIR</a>
            </li>
            <li class="nav-item" role="presentation" <?php echo check_msg_available($flight_messages, 'LDS'); ?>>
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_6" aria-selected="false" tabindex="-1" role="tab" id="lds_tab">LDS</a>
            </li>
            <li class="nav-item" role="presentation" <?php echo check_msg_available($flight_messages, 'NOTOC'); ?>>
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_7" aria-selected="false" tabindex="-1" role="tab" id="notoc_tab">NOTOC</a>
            </li>
            <li class="nav-item" role="presentation" <?php echo check_msg_available($flight_messages, ['PAL', 'CAL']); ?>>
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_9" aria-selected="false" tabindex="-1" role="tab" id="pal_cal_tab">PAL CAL</a>
            </li>
            <li class="nav-item" role="presentation" <?php echo check_msg_available($flight_messages, 'CPM'); ?>>
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_8" aria-selected="false" tabindex="-1" role="tab" id="cpm_tab">CPM</a>
            </li>
            <li class="nav-item" role="presentation" <?php echo check_msg_available($flight_messages, 'PSM'); ?>>
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_10" aria-selected="false" role="tab" tabindex="-1" id="psm_tab">PSM</a>
            </li>
            <li class="nav-item" role="presentation" <?php echo check_msg_available($flight_messages, 'PTM'); ?>>
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_11" aria-selected="false" tabindex="-1" role="tab" id="ptm_tab">PTM</a>
            </li>
            <li class="nav-item" role="presentation" <?php echo check_msg_available($flight_messages, 'UCM'); ?>>
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_12" aria-selected="false" tabindex="-1" role="tab" id="ucm_tab">UCM</a>
            </li>
            <li class="nav-item" role="presentation" <?php echo check_msg_available($flight_messages, 'TPM'); ?>>
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_13" aria-selected="false" tabindex="-1" role="tab" id="tpm_tab">TPM</a>
            </li>
            <li class="nav-item" role="presentation" <?php echo check_msg_available($flight_messages, 'CREW'); ?>>
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_14" aria-selected="false" role="tab" tabindex="-1" id="crew_tab">CREW</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_17" aria-selected="false" role="tab" tabindex="-1" id="acdm_tab">ACDM</a>
            </li>
            <li class="nav-item" role="presentation" <?php echo check_msg_available($flight_messages, 'OTHS'); ?>>
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_15" aria-selected="false" tabindex="-1" role="tab" id="oths_tab">OTHS</a>
            </li>
            <li class="nav-item" role="presentation" <?php echo check_msg_available($flight_messages, 'SOD'); ?>>
                <a class="nav-link" data-bs-toggle="tab" href="#m_kt_tab_pane_16" aria-selected="false" role="tab" tabindex="-1" id="sod_tab">SOD</a>
            </li>
        </ul>
    
        
            <div class="tab-pane fade" id="m_kt_tab_pane_1" role="tabpanel">
                
                <?php $__empty_2 = true; $__currentLoopData = $flight_messages->where('message_type','PRL'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <div class="popupYellowBody mt-2 prl-body p-3 mb-2" style="position: relative;">
                        <label style="position: absolute; right: 10px;">
                            <input type="checkbox" class="compyMsg" value="<?php echo e($message['id']); ?>" name="copy_msg_ids[]">
                        </label>
                        <?php echo nl2br($message['message']); ?>

                        <hr>
                        Source: <?php echo e($message['source']); ?><br>
                        Received: <?php echo e($message['received_datetime']); ?><br>
                        Updated: <?php echo e(_format_date($message['updated_at'], 'Y-m-d H:i:s')); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <div class=" mt-2 prl-body p-3 mb-2">No PRL data available</div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade" id="m_kt_tab_pane_2" role="tabpanel">
                
                <?php $__empty_2 = true; $__currentLoopData = $flight_messages->where('message_type','PNL'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <div class="popupYellowBody mt-2  p-3 mb-2" style="position: relative;">
                        <label style="position: absolute; right: 10px;">
                            <input type="checkbox" class="compyMsg" value="<?php echo e($message['id']); ?>" name="copy_msg_ids[]">
                        </label>
                        <?php echo nl2br($message['message']); ?>

                        <hr>
                        Source: <?php echo e($message['source']); ?><br>
                        Received: <?php echo e($message['received_datetime']); ?><br>
                        Updated: <?php echo e(_format_date($message['updated_at'], 'Y-m-d H:i:s')); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <div class=" mt-2 p-3 mb-2" style="background: white">No PNL data available</div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade " id="m_kt_tab_pane_3" role="tabpanel">
                
                <?php $__empty_2 = true; $__currentLoopData = $flight_messages->where('message_type','LDM'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <div class="popupYellowBody mt-2 ldm-body p-3 mb-2" style="position: relative;">
                        <label style="position: absolute; right: 10px;">
                            <input type="checkbox" class="compyMsg" value="<?php echo e($message['id']); ?>" name="copy_msg_ids[]">
                        </label>
                        <?php echo nl2br(utf8_decode($message['message'])); ?>

                        <hr>
                        Source: <?php echo e($message['source']); ?><br>
                        Received: <?php echo e($message['received_datetime']); ?><br>
                        Updated: <?php echo e(_format_date($message['updated_at'], 'Y-m-d H:i:s')); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <div class=" mt-2 ldm-body p-3 mb-2">No LDM data available</div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade" id="m_kt_tab_pane_4" role="tabpanel">
                
                <div class="row mt-3">
                    <div class="col">
                        <div class="upperHead">
                            <div class="square1 mt-1"></div> &nbsp;- Departure
                        </div>
                        <div id="departure-msg">
                            <?php $__empty_2 = true; $__currentLoopData = $flight_messages->whereIn('message_type',['MVT','MVA'])->where('is_arrival',0); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mvt_message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <div class="departureBody p-3 mb-2" style="position: relative;">
                                   
                                    <label style="position: absolute; right: 10px;">
                                        <input type="checkbox" class="compyMsg" value="<?php echo e($mvt_message['id']); ?>" name="copy_msg_ids[]">
                                    </label>
                                    <?php echo nl2br($mvt_message['message']); ?>

                                    <hr>
                                    Source: <?php echo e($mvt_message['source']); ?><br>
                                    Received: <?php echo e($mvt_message['received_datetime']); ?><br>
                                    Updated: <?php echo e(_format_date($mvt_message['updated_at'], 'Y-m-d H:i:s')); ?>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col">
                        <div class="upperHead">
                            <div class="square2 mt-1"></div>&nbsp; - Arrival
                        </div>
                        <div id="arrival-msg">
                            <?php $__empty_2 = true; $__currentLoopData = $flight_messages->whereIn('message_type',['MVT','MVA'])->where('is_arrival',1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mvt_message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <div class="arrivalBody p-3 mb-2" style="position: relative;">
                                    <label style="position: absolute; right: 10px;">
                                        <input type="checkbox" class="compyMsg" value="<?php echo e($mvt_message['id']); ?>" name="copy_msg_ids[]">
                                    </label>
                                    <?php echo nl2br($mvt_message['message']); ?>

                                    <hr>
                                    Source: <?php echo e($mvt_message['source']); ?><br>
                                    Received: <?php echo e($mvt_message['received_datetime']); ?><br>
                                    Updated: <?php echo e(_format_date($mvt_message['updated_at'], 'Y-m-d H:i:s')); ?>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="m_kt_tab_pane_5" role="tabpanel">
                
                <?php $__empty_2 = true; $__currentLoopData = $flight_messages->where('message_type','LIR'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <div class="popupYellowBody mt-2 lir-body p-3 mb-2" style="position: relative;">
                        <label style="position: absolute; right: 10px;">
                            <input type="checkbox" class="compyMsg" value="<?php echo e($message['id']); ?>" name="copy_msg_ids[]">
                        </label>
                        <?php echo nl2br($message['message']); ?>

                        <hr>
                        Source: <?php echo e($message['source']); ?><br>
                        Received: <?php echo e($message['received_datetime']); ?><br>
                        Updated: <?php echo e(_format_date($message['updated_at'], 'Y-m-d H:i:s')); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <div class=" mt-2 lir-body p-3 mb-2">No LIR data available</div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade" id="m_kt_tab_pane_6" role="tabpanel">
                
                <?php $__empty_2 = true; $__currentLoopData = $flight_messages->where('message_type','LDS'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <div class="popupYellowBody mt-2 lds-body p-3 mb-2" style="position: relative;">
                        <label style="position: absolute; right: 10px;">
                            <input type="checkbox" class="compyMsg" value="<?php echo e($message['id']); ?>" name="copy_msg_ids[]">
                        </label>
                        <pre class="bg-transparent fs-8"><?php echo $message['message']; ?></pre>
                        <hr>
                        Source: <?php echo e($message['source']); ?><br>
                        Received: <?php echo e($message['received_datetime']); ?><br>
                        Updated: <?php echo e(_format_date($message['updated_at'], 'Y-m-d H:i:s')); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <div class=" mt-2 lds-body p-3 mb-2">No LDS data available</div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade" id="m_kt_tab_pane_7" role="tabpanel">
                
                <?php $__empty_2 = true; $__currentLoopData = $flight_messages->where('message_type','NOTOC'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <div class="popupYellowBody mt-2 notoc-body p-3 mb-2" style="position: relative;">
                        <label style="position: absolute; right: 10px;">
                            <input type="checkbox" class="compyMsg" value="<?php echo e($message['id']); ?>" name="copy_msg_ids[]">
                        </label>
                        <?php echo nl2br($message['message']); ?>

                        <hr>
                        Source: <?php echo e($message['source']); ?><br>
                        Received: <?php echo e($message['received_datetime']); ?><br>
                        Updated: <?php echo e(_format_date($message['updated_at'], 'Y-m-d H:i:s')); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <div class=" mt-2 notoc-body p-3 mb-2">No NOTOC data available</div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade" id="m_kt_tab_pane_8" role="tabpanel">
                
                <?php $__empty_2 = true; $__currentLoopData = $flight_messages->where('message_type','CPM'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <div class="popupYellowBody mt-2 cpm-body p-3 mb-2" style="position: relative;">
                        <label style="position: absolute; right: 10px;">
                            <input type="checkbox" class="compyMsg" value="<?php echo e($message['id']); ?>" name="copy_msg_ids[]">
                        </label>
                        <?php echo nl2br($message['message']); ?>

                        <hr>
                        Source: <?php echo e($message['source']); ?><br>
                        Received: <?php echo e($message['received_datetime']); ?><br>
                        Updated: <?php echo e(_format_date($message['updated_at'], 'Y-m-d H:i:s')); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <div class=" mt-2 cpm-body p-3 mb-2">No CPM data available</div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade" id="m_kt_tab_pane_9" role="tabpanel">
                
                <?php $__empty_2 = true; $__currentLoopData = $flight_messages->whereIn('message_type',['PAL','CAL']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <div class="arrivalBody p-3 mb-2" style="position: relative;">
                        <label style="position: absolute; right: 10px;">
                            <input type="checkbox" class="compyMsg" value="<?php echo e($message['id']); ?>" name="copy_msg_ids[]">
                        </label>
                        <?php echo nl2br($message['message']); ?>

                        <hr>
                        Source: <?php echo e($message['source']); ?><br>
                        Received: <?php echo e($message['received_datetime']); ?><br>
                        Updated: <?php echo e(_format_date($message['updated_at'], 'Y-m-d H:i:s')); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <div class=" mt-2 pal-body p-3 mb-2">No PAL/CAL data available</div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade" id="m_kt_tab_pane_10" role="tabpanel">
                
                <?php $__empty_2 = true; $__currentLoopData = $flight_messages->where('message_type','PSM'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <div class="arrivalBody p-3 mb-2" style="position: relative;">
                        <label style="position: absolute; right: 10px;">
                            <input type="checkbox" class="compyMsg" value="<?php echo e($message['id']); ?>" name="copy_msg_ids[]">
                        </label>
                        <?php echo nl2br($message['message']); ?>

                        <hr>
                        Source: <?php echo e($message['source']); ?><br>
                        Received: <?php echo e($message['received_datetime']); ?><br>
                        Updated: <?php echo e(_format_date($message['updated_at'], 'Y-m-d H:i:s')); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <div class=" mt-2 psm-body p-3 mb-2">No PSM data available</div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade" id="m_kt_tab_pane_11" role="tabpanel">
                
                <?php $__empty_2 = true; $__currentLoopData = $flight_messages->where('message_type','PTM'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <div class="arrivalBody p-3 mb-2" style="position: relative;">
                        <label style="position: absolute; right: 10px;">
                            <input type="checkbox" class="compyMsg" value="<?php echo e($message['id']); ?>" name="copy_msg_ids[]">
                        </label>
                        <?php echo nl2br($message['message']); ?>

                        <hr>
                        Source: <?php echo e($message['source']); ?><br>
                        Received: <?php echo e($message['received_datetime']); ?><br>
                        Updated: <?php echo e(_format_date($message['updated_at'], 'Y-m-d H:i:s')); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <div class=" mt-2 ptm-body p-3 mb-2">No PTM data available</div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade" id="m_kt_tab_pane_12" role="tabpanel">
                
                <?php $__empty_2 = true; $__currentLoopData = $flight_messages->where('message_type','UCM'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <div class="arrivalBody p-3 mb-2" style="position: relative;">
                        <label style="position: absolute; right: 10px;">
                            <input type="checkbox" class="compyMsg" value="<?php echo e($message['id']); ?>" name="copy_msg_ids[]">
                        </label>
                        <?php echo nl2br($message['message']); ?>

                        <hr>
                        Source: <?php echo e($message['source']); ?><br>
                        Received: <?php echo e($message['received_datetime']); ?><br>
                        Updated: <?php echo e(_format_date($message['updated_at'], 'Y-m-d H:i:s')); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <div class=" mt-2 ucm-body p-3 mb-2">No UCM data available</div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade" id="m_kt_tab_pane_13" role="tabpanel">
                
                <?php $__empty_2 = true; $__currentLoopData = $flight_messages->where('message_type','TPM'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <div class="arrivalBody p-3 mb-2" style="position: relative;">
                        <label style="position: absolute; right: 10px;">
                            <input type="checkbox" class="compyMsg" value="<?php echo e($message['id']); ?>" name="copy_msg_ids[]">
                        </label>
                        <?php echo nl2br($message['message']); ?>

                        <hr>
                        Source: <?php echo e($message['source']); ?><br>
                        Received: <?php echo e($message['received_datetime']); ?><br>
                        Updated: <?php echo e(_format_date($message['updated_at'], 'Y-m-d H:i:s')); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <div class=" mt-2 tpm-body p-3 mb-2">No TPM data available</div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade" id="m_kt_tab_pane_14" role="tabpanel">
                
                <?php $__empty_2 = true; $__currentLoopData = $flight_messages->where('message_type','CREW'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <div class="arrivalBody p-3 mb-2" style="position: relative;">
                        <label style="position: absolute; right: 10px;">
                            <input type="checkbox" class="compyMsg" value="<?php echo e($message['id']); ?>" name="copy_msg_ids[]">
                        </label>
                        <?php echo nl2br($message['message']); ?>

                        <hr>
                        Source: <?php echo e($message['source']); ?><br>
                        Received: <?php echo e($message['received_datetime']); ?><br>
                        Updated: <?php echo e(_format_date($message['updated_at'], 'Y-m-d H:i:s')); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <div class=" mt-2 crew-body p-3 mb-2">No CREW data available</div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade" id="m_kt_tab_pane_15" role="tabpanel">
                
                <?php $__empty_2 = true; $__currentLoopData = $flight_messages->where('message_type','OTHS'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <div class="arrivalBody p-3 mb-2" style="position: relative;">
                        <label style="position: absolute; right: 10px;">
                            <input type="checkbox" class="compyMsg" value="<?php echo e($message['id']); ?>" name="copy_msg_ids[]">
                        </label>
                        <?php echo nl2br($message['message']); ?>

                        <hr>
                        Source: <?php echo e($message['source']); ?><br>
                        Received: <?php echo e($message['received_datetime']); ?><br>
                        Updated: <?php echo e(_format_date($message['updated_at'], 'Y-m-d H:i:s')); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <div class=" mt-2 oths-body p-3 mb-2">No OTHS data available</div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade" id="m_kt_tab_pane_16" role="tabpanel">
                
                <?php $__empty_2 = true; $__currentLoopData = $flight_messages->where('message_type','SOD'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <div class="arrivalBody p-3 mb-2" style="position: relative;">
                        <label style="position: absolute; right: 10px;">
                            <input type="checkbox" class="compyMsg" value="<?php echo e($message['id']); ?>" name="copy_msg_ids[]">
                        </label>
                        <?php echo nl2br($message['message']); ?>

                        <hr>
                        Source: <?php echo e($message['source']); ?><br>
                        Received: <?php echo e($message['received_datetime']); ?><br>
                        Updated: <?php echo e(_format_date($message['updated_at'], 'Y-m-d H:i:s')); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <div class=" mt-2 sod-body p-3 mb-2">No SOD data available</div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade" id="m_kt_tab_pane_17" role="tabpanel">
                
                <?php $__empty_2 = true; $__currentLoopData = $flight_messages->where('message_type','ACDM'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <div class="arrivalBody p-3 mb-2" style="position: relative;">
                        <label style="position: absolute; right: 10px;">
                            <input type="checkbox" class="compyMsg" value="<?php echo e($message['id']); ?>" name="copy_msg_ids[]">
                        </label>
                        <?php echo nl2br($message['message']); ?>

                        <hr>
                        Source: <?php echo e($message['source']); ?><br>
                        Received: <?php echo e($message['received_datetime']); ?><br>
                        Updated: <?php echo e(_format_date($message['updated_at'], 'Y-m-d H:i:s')); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <div class=" mt-2 acdm-body p-3 mb-2">No ACDM data available</div>
                <?php endif; ?>
          
        </div>
    </div>
</div><?php /**PATH D:\laragon\www\ams_fr\resources\views\partials\modals\merge_flight_messages_tabs.blade.php ENDPATH**/ ?>