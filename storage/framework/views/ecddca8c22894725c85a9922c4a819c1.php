<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px" data-kt-menu="true">
    <div class="menu-item px-3">
        <div class="menu-content d-flex align-items-center px-3">
            <div class="symbol symbol-50px me-5">
                <?php if(Auth::user()->profile_photo_url): ?>
                    <img alt="Logo" src="<?php echo e(Auth::user()->profile_photo_url); ?>"/>
                <?php else: ?>
                    <div class="symbol-label fs-3 <?php echo e(app(\App\Actions\GetThemeType::class)->handle('bg-primary text-white', Auth::user()->name)); ?>">
                        <?php echo e(substr(Auth::user()->name, 0, 1)); ?>

                    </div>
                <?php endif; ?>
            </div>
            <div class="d-flex flex-column">
                <div class="fw-bold d-flex align-items-center fs-5"><?php echo e(Auth::user()->name); ?></div>
                <a href="#" class="fw-semibold text-muted text-hover-primary fs-7"><?php echo e(Auth::user()->email); ?></a>
                <span class="badge badge-light-success fw-bold fs-8 text-uppercase px-2 py-1"><?php echo e(Auth::user()->roles->pluck('name')[0] ?? 'N/A'); ?></span>
            </div>
        </div>
    </div>
    <div class="separator my-2"></div>
    <div class="menu-item px-5">

        <?php
            $employee = \DB::table('hrm_employees')->where('user_id',\Auth::user()->id)->first()
        ?>



        <a href="<?php echo e(route('hr.staff.edit', \Illuminate\Support\Facades\Crypt::encrypt($employee->id))); ?>" class="menu-link px-5">My Profile</a>
    </div>
    <div class="menu-item px-5" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="left-start" data-kt-menu-offset="-15px, 0">
        <a href="#" class="menu-link px-5">
			<span class="menu-title position-relative">Mode
			<span class="ms-5 position-absolute translate-middle-y top-50 end-0"><?php echo getIcon('night-day', 'theme-light-show fs-2'); ?> <?php echo getIcon('moon', 'theme-dark-show fs-2'); ?></span></span>
		</a>
		<?php echo $__env->make('partials/theme-mode/__menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
	</div>
    <div class="menu-item px-5 my-1">
        <a href="#" class="menu-link px-5">Account Settings</a>
    </div>
    <div class="menu-item px-5">
        <a class="button-ajax menu-link px-5" href="#" data-action="<?php echo e(route('logout')); ?>" data-method="post" data-csrf="<?php echo e(csrf_token()); ?>" data-reload="true">
            Sign Out
        </a>
    </div>
</div>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\partials\menus\_user-account-menu.blade.php ENDPATH**/ ?>