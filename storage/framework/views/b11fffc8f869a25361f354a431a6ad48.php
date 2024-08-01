<?php $__currentLoopData = $chat_flight; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php if(isset($item->attachment)): ?>
    <div class="col upperPic h-100px w-100px">


        <h4>Type : <?php echo e($item->type); ?></h4>
        <?php

        $fileName = $item->file_name;
        $fileNameParts = explode('.', $fileName);

        $ext = end($fileNameParts);
        ?>
        <a href=<?php echo e(asset('storage/attachment').'/'.$item->attachment); ?> download>
            <?php if($ext == 'JPG' || $ext == 'jpg'  || $ext == 'jpeg'   || $ext == 'JPEG' || $ext == 'PNG' || $ext == 'png'): ?>
            <img src="storage/attachment/image.jpg" style="height: 50px">
            <?php elseif($ext == 'pdf'): ?>
            <img src="storage/attachment/pdf.png" style="height: 50px">
            <?php elseif($ext == 'csv'): ?>
            <img src="storage/attachment/csv.png" style="height: 50px">
            <?php endif; ?>
        </a>
    </div>
<?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-comms_21_07_2024\pic.blade.php ENDPATH**/ ?>