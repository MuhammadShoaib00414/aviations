<?php if (isset($component)) { $__componentOriginal65ede9bdbeee833532a85ff2d98ee9d3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal65ede9bdbeee833532a85ff2d98ee9d3 = $attributes; } ?>
<?php $component = App\View\Components\FullscreenLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('fullscreen-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\FullscreenLayout::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php $__env->startSection('title'); ?>
        ACDM Parse
    <?php $__env->stopSection(); ?>

    <div class="row g-5 g-xl-10 mb-5 mb-xl-10 my-6">
        <h3>ACDM Parse</h3>
        <form method="post" action="" class="mt-2">
            <?php echo method_field('get'); ?>
            <div class="col-12">
                <textarea name="msg" class="form-control my-6 h-300px"><?php echo e(request()->get('msg')); ?></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-sm btn-primary">Submit</button>
            </div>
        </form>
        <?php
            if(isset($_POST['msg']) and !empty($_POST['msg'])) {
                $message = trim($_POST['msg']);
                $parsedMessage  = (new App\libraries\ACDMMessageParser($message))->parse();
                echo "<pre>";
                    var_export($parsedMessage);
                    echo "<hr>";
                    var_export(\App\Models\Admin\IMAPMsgs::getMsgType($message));
                echo "</pre>";
            }
        ?>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal65ede9bdbeee833532a85ff2d98ee9d3)): ?>
<?php $attributes = $__attributesOriginal65ede9bdbeee833532a85ff2d98ee9d3; ?>
<?php unset($__attributesOriginal65ede9bdbeee833532a85ff2d98ee9d3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal65ede9bdbeee833532a85ff2d98ee9d3)): ?>
<?php $component = $__componentOriginal65ede9bdbeee833532a85ff2d98ee9d3; ?>
<?php unset($__componentOriginal65ede9bdbeee833532a85ff2d98ee9d3); ?>
<?php endif; ?>

<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\custom\acdm_parse.blade.php ENDPATH**/ ?>