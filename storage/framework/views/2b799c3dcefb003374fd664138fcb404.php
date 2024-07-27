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
        Turnaround Watch
    <?php $__env->stopSection(); ?>
    <?php $__env->startSection('breadcrumbs'); ?>
        
    <?php $__env->stopSection(); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 mb-md-5 mb-xl-12 clearfix">
            <div class="card">
                <div class="card-body">
                    <?php echo $__env->make('partials/widgets/custom/turnaround_watch_details', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
            </div>
        </div>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\partials\widgets\custom\turnaround_watch.blade.php ENDPATH**/ ?>