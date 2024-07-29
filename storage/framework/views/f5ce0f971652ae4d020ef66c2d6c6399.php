<div class="app-navbar flex-shrink-0">
    <div class="app-navbar-item ms-1 ms-md-3">
        <div class="btn btn-icon btn-custom btn-icon-muted btn-active-light btn-active-color-primary w-30px h-30px w-md-40px h-md-40px" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent"
             data-kt-menu-placement="bottom-end"><?php echo getIcon('element-11', 'fs-2 fs-md-1'); ?></div>
        <?php echo $__env->make('partials/menus/_my-apps-menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <div class="app-navbar-item ms-1 ms-md-3">
        <?php echo $__env->make('partials/theme-mode/_main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <div class="app-navbar-item ms-1 ms-md-3" id="kt_header_user_menu_toggle">
        <div class="d-none d-md-flex flex-column align-items-end justify-content-center me-2 me-md-4">
            <span class="text-white opacity-75 fs-8 fw-semibold lh-1 mb-1"><?php echo e(Auth::user()->name); ?></span>
            <span class="text-white fs-8 fw-bold lh-1"><?php echo e(Auth::user()->roles->pluck('name')[0] ?? 'N/A'); ?></span>
        </div>
        <div class="cursor-pointer symbol symbol-30px symbol-md-40px" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
            <?php if(Auth::user()->profile_photo_url): ?>
                <img src="<?php echo e(\Auth::user()->profile_photo_url); ?>" alt="user"/>
            <?php else: ?>
                <div class="symbol-label fs-3 <?php echo e(app(\App\Actions\GetThemeType::class)->handle('bg-light-? text-?', Auth::user()->name)); ?>">
                    <?php echo e(substr(Auth::user()->name, 0, 1)); ?>

                </div>
            <?php endif; ?>
        </div>
        <?php echo $__env->make('partials/menus/_user-account-menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <div class="app-navbar-item d-lg-none ms-2 me-n3" title="Show header menu">
        <div class="btn btn-icon btn-active-color-primary w-30px h-30px w-md-35px h-md-35px" id="kt_app_header_menu_toggle"><?php echo getIcon('text-align-left', 'fs-2 fs-md-1'); ?></div>
    </div>
</div>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\layout\partials\header-layout\header\_navbar.blade.php ENDPATH**/ ?>