<?php if (isset($component)) { $__componentOriginala6488acc797ee40bc55ed6344dee8ea1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala6488acc797ee40bc55ed6344dee8ea1 = $attributes; } ?>
<?php $component = App\View\Components\AuthLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('auth-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\AuthLayout::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php $__env->startSection('title'); ?>
        Login
    <?php $__env->stopSection(); ?>
    <form class="form w-100" novalidate="novalidate" id="kt_sign_in_form" data-kt-redirect-url="<?php echo e(url('/choose-panel')); ?>" action="<?php echo e(route('login')); ?>">
    <?php echo csrf_field(); ?>
    <div class="row">
        <div class="col-12 text-center">
            <img src="<?php echo e(image('logo/logo_client.png')); ?>" class="img-fluid mb-10 w-150px">
        </div>
    </div>
    <div class="card">
        <div class="card-header text-center" style="--bs-bg-rgb-color: var(--bs-gray-200-rgb);background-color: var(--bs-gray-200);">
            <div class="col-12 my-auto">
                <p  class="text-muted mt-3 mb-0 lead">
                    <span id="current-day" class="text-capitalize"></span>, <span id="current-date" class="text-capitalize"></span>
                </p>
                <h1 id="current-time" class="display-4 text-muted"></h1>
            </div>
        </div>
            <div class="card-body">
                <div class="text-center mb-11">
                    <h1 class="text-dark fw-bolder mb-3">Sign In</h1>
                   
                    <div class="text-gray-500 fw-semibold fs-6">Your Aviation Campaign</div>
                </div>
                <div class="fv-row mb-8">
                    <input type="text" placeholder="Email" name="email" autocomplete="off" class="form-control bg-transparent" value=""/>
                </div>
                <div class="fv-row mb-3">
                    <input type="password" placeholder="Password" name="password" autocomplete="off" class="form-control bg-transparent" value=""/>
                </div>
                <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">
                    <div></div>
                    <a href="<?php echo e(route('password.request')); ?>" class="link-primary">Forgot Password ?</a>
                </div>
                <div class="d-grid mb-10">
                    <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                        <?php echo $__env->make('partials/general/_button-indicator', ['label' => 'Sign In'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </button>
                </div>
        </div>
    </div>
    
</form>
<script>
    (function() {
        'use strict';
        var timezone        = 'UTC';
        var current_time    = document.getElementById('current-time');
        var current_date    = document.getElementById('current-date');
        var current_day     = document.getElementById('current-day');
        var setTime = function() {
            var time = new Date();
            var options = { timeZone: timezone, hour12: false };
            current_time.innerHTML = time.toLocaleTimeString('en-US', options);
            current_date.innerHTML = time.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            }) + ' (UTC)';
            current_day.innerHTML = time.toLocaleDateString('en-US', { weekday: 'short' });
        }
        setTime();
        setInterval(setTime, 1000);
    })();
</script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala6488acc797ee40bc55ed6344dee8ea1)): ?>
<?php $attributes = $__attributesOriginala6488acc797ee40bc55ed6344dee8ea1; ?>
<?php unset($__attributesOriginala6488acc797ee40bc55ed6344dee8ea1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala6488acc797ee40bc55ed6344dee8ea1)): ?>
<?php $component = $__componentOriginala6488acc797ee40bc55ed6344dee8ea1; ?>
<?php unset($__componentOriginala6488acc797ee40bc55ed6344dee8ea1); ?>
<?php endif; ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\auth\login.blade.php ENDPATH**/ ?>