<?php if($airportTerminals->isNotEmpty()): ?>
    <table class="terminalsTable">
        <?php
        $airlineHandlingAirport = "";
        if(isset($airline->airlineHandlingAirports)){
            $airlineHandlingAirport = $airline->airlineHandlingAirports->where('airport_id',$h_airport->id)->first();
        }
        ?>
        <?php $__currentLoopData = $airportTerminals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $airportTerminal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $isChecked = "";
                if(isset($airlineHandlingAirport->airlineAirportTerminals)){
                    $terminals = $airlineHandlingAirport->airlineAirportTerminals;
                    $airportAssigned = $terminals->contains('airport_terminal_id', $airportTerminal->id);

                    $isChecked = $airportAssigned ? 'checked' : '';
                }

            ?>
            <?php if($k == 0): ?>
                </tr>
            <?php endif; ?>
                    <?php if($isChecked != ""): ?>
                <td>
                    <div class="form-check d-flex align-items-center">
                        <label class="form-check-label" style="font-size: 14px; margin-bottom: 0px;" for="terminal_<?php echo e($airline->id.$airportTerminal->airport_id.$airportTerminal->id); ?>">
                            <?php echo e($airportTerminal->terminal_name); ?>

                        </label>
                        
                    <?php endif; ?>
                    </div>
                	
				</td>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tr>
    </table>
<?php else: ?>
    -
<?php endif; ?><?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airport\partials\airport_terminals_checkboxes.blade.php ENDPATH**/ ?>