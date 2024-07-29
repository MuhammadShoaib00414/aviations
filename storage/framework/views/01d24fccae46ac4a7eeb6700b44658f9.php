<?php if($airportTerminals->isNotEmpty()): ?>
    <table class="terminalsTable">
        <?php $__currentLoopData = $airportTerminals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $airportTerminal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($k == 0): ?>
                </tr> <!-- Close the previous row -->
            <?php endif; ?>
            
                <td><?php echo e($airportTerminal->terminal_name); ?></td>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tr> <!-- Close the last row if necessary -->
    </table>
<?php else: ?>
    -
<?php endif; ?><?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airport\partials\airport_terminsal.blade.php ENDPATH**/ ?>