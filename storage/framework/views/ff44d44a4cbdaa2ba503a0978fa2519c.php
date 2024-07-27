<?php if (isset($component)) { $__componentOriginal86430db191f6f4f46abd289f817d608b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal86430db191f6f4f46abd289f817d608b = $attributes; } ?>
<?php $component = App\View\Components\BlankLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('blank-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\BlankLayout::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php $__env->startSection('title'); ?>
        Choose Panel
    <?php $__env->stopSection(); ?>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <section class="d-flex flex-center gap-8 flex-wrap ">
                    <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                        <div class="card-body">
                            <a href="<?php echo e(url('dashboard')); ?>">
                                <img src="<?php echo e(image('panels/home_final.png')); ?>" class="img-fluid h-80px" alt="">
                            </a>
                        </div>
                        <div class="">
                            <a href="<?php echo e(url('dashboard')); ?>">
                                <h3>Home</h3>
                            </a>
                        </div>
                    </div>
                    <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                        <div class="card-body">
                            <a href="<?php echo e(route('dashboard')); ?>">
                                <img src="<?php echo e(image('panels/hr_final.png')); ?>" class="img-fluid rounded h-80px"
                                    alt="">
                            </a>
                        </div>
                        <div class="">
                            <a href="<?php echo e(route('dashboard')); ?>">
                                <h3>HR</h3>
                            </a>
                        </div>
                    </div>
                    <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                        <div class="card-body">
                            <a href="<?php echo e(route('flight.comms')); ?>">
                                <img src="<?php echo e(image('panels/flight_comm_final.png')); ?>" class="img-fluid rounded h-80px"
                                    alt="">
                            </a>
                        </div>
                        <div class="">
                            <a href="<?php echo e(route('flight.comms')); ?>">
                                <h3>Flight Comm</h3>
                            </a>
                        </div>
                    </div>
                    <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                        <div class="card-body">
                            <a href="<?php echo e(route('dashboard')); ?>">
                                <img src="<?php echo e(image('panels/flight_tracker_final.png')); ?>"
                                    class="img-fluid rounded h-80px" alt="">
                            </a>
                        </div>
                        <div class="">
                            <a href="<?php echo e(route('dashboard')); ?>">
                                <h3>Flight Tracker</h3>
                            </a>
                        </div>
                    </div>
                    <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                        <div class="card-body">
                            <a href="<?php echo e(route('flight-watch')); ?>">
                                <img src="<?php echo e(image('panels/flight_watch_final.png')); ?>"
                                    class="img-fluid rounded h-80px" alt="">
                            </a>
                        </div>
                        <div class="">
                            <a href="<?php echo e(route('flight-watch')); ?>">
                                <h3>Flight Watch</h3>
                            </a>
                        </div>
                    </div>
                    <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                        <div class="card-body">
                            <a href="<?php echo e(route('dashboard')); ?>">
                                <img src="<?php echo e(image('panels/staff_watch_final.png')); ?>" class="img-fluid rounded h-80px"
                                    alt="">
                            </a>
                        </div>
                        <div class="">
                            <a href="<?php echo e(route('dashboard')); ?>">
                                <h3>Staff Watch</h3>
                            </a>
                        </div>
                    </div>
                    <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                        <div class="card-body">
                            <a href="<?php echo e(route('dashboard')); ?>">
                                <img src="<?php echo e(image('panels/my_duties_final.png')); ?>" class="img-fluid rounded h-80px" alt="">
                            </a>
                        </div>
                        <div class="">
                            <a href="<?php echo e(route('dashboard')); ?>">
                                <h3>My Duties</h3>
                            </a>
                        </div>
                    </div>
                    <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                        <div class="card-body">
                            <a href="<?php echo e(route('dashboard')); ?>">
                                <img src="<?php echo e(image('panels/airlines_final.png')); ?>" class="img-fluid rounded h-80px" alt="">
                            </a>
                        </div>
                        <div class="">
                            <a href="<?php echo e(route('dashboard')); ?>">
                                <h3>Airlines</h3>
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal86430db191f6f4f46abd289f817d608b)): ?>
<?php $attributes = $__attributesOriginal86430db191f6f4f46abd289f817d608b; ?>
<?php unset($__attributesOriginal86430db191f6f4f46abd289f817d608b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal86430db191f6f4f46abd289f817d608b)): ?>
<?php $component = $__componentOriginal86430db191f6f4f46abd289f817d608b; ?>
<?php unset($__componentOriginal86430db191f6f4f46abd289f817d608b); ?>
<?php endif; ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\dashboards\choose_panel.blade.php ENDPATH**/ ?>