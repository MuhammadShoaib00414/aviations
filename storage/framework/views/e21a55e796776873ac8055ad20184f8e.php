

<?php $__env->startSection('content'); ?>
    <div style="background-color: #294763;">
        <div class="container position-relative z-index-1 d-flex justify-content-center flex-center text-center align-items-center" style="min-height: 100vh;">
            <?php echo e($slot); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\ams_fr\resources\views\layout\_blank.blade.php ENDPATH**/ ?>