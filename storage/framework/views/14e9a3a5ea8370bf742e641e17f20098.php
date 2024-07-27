<?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>


<?php if($sub['sender_id']==Auth::user()->id ): ?>

<div class="answer right float-end">
    <div class="avatar h-30px w-30px">
        <img src="https://bootdey.com/img/Content/avatar/avatar2.png"
            class="rounded-circle" alt="User name">
        <div class="status offline"></div>
    </div>
    <?php if(isset($sub['message']) AND empty($sub['file_name'])): ?>
    <div class="text text-dark ">
        <div class="name text-end"><?php echo e($sub['user_name']); ?>

        </div>
        <?php echo e($sub['message']); ?>

        <div class="time text-end"><?php echo e($sub['created_at']['date']); ?>  <?php echo e($sub['created_at']['time']); ?></div>
    </div>
    <?php endif; ?>

        <?php if(isset($sub['file_name'])): ?>

        <div class="text text-dark ">
            <div class="name text-end"><?php echo e($sub['user_name']); ?>

            </div>
            <div class="name text-end">Type : <?php echo e($sub['type']); ?>

            </div>
            <?php

            $fileName = $sub['file_name'];
            $fileNameParts = explode('.', $fileName);

            $ext = end($fileNameParts);
            ?>
            <?php if($ext == 'JPG' || $ext == 'jpg'  || $ext == 'jpeg'   || $ext == 'JPEG' || $ext == 'PNG' || $ext == 'png'): ?>
            <img src="storage/attachment/image.jpg" style="height: 50px">
            <?php elseif($ext == 'pdf'): ?>
            <img src="storage/attachment/pdf.png" style="height: 50px">
            <?php elseif($ext == 'csv'): ?>
            <img src="storage/attachment/csv.png" style="height: 50px">
            <?php endif; ?>

            <?php if(isset($sub['message'])): ?>
            <p><?php echo e($sub['message']); ?></p>
            <?php endif; ?>
            <div class="time text-end"><?php echo e($sub['created_at']['date']); ?>  <?php echo e($sub['created_at']['time']); ?></div>
        </div>

        <?php endif; ?>

        <?php if(isset($sub['other'])): ?>
        <div class="text text-dark ">
            <div class="name text-end">
                <?php echo $sub['other']; ?>

            </div>
        </div>
        <?php endif; ?>

</div>
<?php else: ?>
<div>
    <div class="answer left text-start float-start">
        <div class="avatar h-30px w-30px">
            <img src="https://bootdey.com/img/Content/avatar/avatar1.png"
                class="rounded-circle" alt="User name">
            <div class="status online"></div>
        </div>
        <?php if(isset($sub['message'])): ?>
        <div class="text text-dark">
            <div class="name"><?php echo e($sub['user_name']); ?></div>
            <?php echo e($sub['message']); ?>

            <div class="time"><?php echo e($sub['created_at']['date']); ?>  <?php echo e($sub['created_at']['time']); ?></div>
        </div>
        <?php endif; ?>

        <?php if(isset($sub['file_name'])): ?>

        <div class="text text-dark">
            <div class="name"><?php echo e($sub['user_name']); ?></div>
            <div class="name">Type : <?php echo e($sub['type']); ?></div>
            <?php echo e($sub['file_name']); ?>

            <div class="time"><?php echo e($sub['created_at']['date']); ?>  <?php echo e($sub['created_at']['time']); ?></div>
        </div>

        <?php endif; ?>

        <?php if(isset($sub['other'])): ?>

        <div class="text text-dark">
            <div class="name">
                <?php echo $sub['other']; ?>

            </div>
        </div>

        <?php endif; ?>

    </div>
</div>
<?php endif; ?>


<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-comms_21_07_2024\chat-body.blade.php ENDPATH**/ ?>