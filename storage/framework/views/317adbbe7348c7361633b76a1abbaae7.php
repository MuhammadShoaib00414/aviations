<div class="app-header-menu app-header-mobile-drawer align-items-stretch" data-kt-drawer="true" data-kt-drawer-name="app-header-menu" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="end" data-kt-drawer-toggle="#kt_app_header_menu_toggle" data-kt-swapper="true" data-kt-swapper-mode="{default: 'append', lg: 'prepend'}" data-kt-swapper-parent="{default: '#kt_app_body', lg: '#kt_app_header_wrapper'}">
	<div class="menu menu-rounded menu-column menu-lg-row my-5 my-lg-0 align-items-stretch fw-semibold px-2 px-lg-0" id="kt_app_header_menu" data-kt-menu="true">
        <div class="menu-item here menu-here-bg me-0 me-lg-2">
            <a class="menu-link" href="<?php echo e(route('dashboard')); ?>">
                <span class="menu-title">Dashboard</span>
            </a>
        </div>
		<div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start" class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
			<span class="menu-link">
				<span class="menu-title">Admin</span>
				<span class="menu-arrow d-lg-none"></span>
			</span>
			<div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-200px">
				<div class="menu-item">
					<a class="menu-link" href="#" >
						<span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
						<span class="menu-title">Aircraft Registration</span>
					</a>
				</div>
				<div class="menu-item">
                    <a class="menu-link" href="#" >
						<span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
						<span class="menu-title">Aircraft Types</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="#" >
						<span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
						<span class="menu-title">Airline Library</span>
					</a>
				</div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Airlines</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Airports</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Delay Codes</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Departments</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Email Notifications</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Flight Numbers</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Flights</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Library</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Licenses/Approvals</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Modules</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">My Duty</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Organisation</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Public Holiday</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="<?php echo e(url('user-management/users')); ?>" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Users Admin</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">User Modules</span>
                    </a>
                </div>
			</div>
		</div>
        <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start" class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
			<span class="menu-link">
				<span class="menu-title">Finance</span>
				<span class="menu-arrow d-lg-none"></span>
			</span>
            <div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-200px">
                <div class="menu-item">
                    <a class="menu-link" href="#"  title="Check out over 200 in-house components, plugins and ready for use solutions" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss="click" data-bs-placement="right">
                        <span class="menu-icon"><?php echo getIcon('rocket', 'fs-2'); ?></span>
                        <span class="menu-title">Components</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#"  title="Check out the complete documentation" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss="click" data-bs-placement="right">
                        <span class="menu-icon"><?php echo getIcon('abstract-26', 'fs-2'); ?></span>
                        <span class="menu-title">Documentation</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Changelog v8.2.0</span>
                    </a>
                </div>
            </div>
        </div>
        <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start" class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
			<span class="menu-link">
				<span class="menu-title">HR</span>
				<span class="menu-arrow d-lg-none"></span>
			</span>
            <div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-200px">
                <div class="menu-item">
                    <a class="menu-link" href="#"  title="Check out over 200 in-house components, plugins and ready for use solutions" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss="click" data-bs-placement="right">
                        <span class="menu-icon"><?php echo getIcon('rocket', 'fs-2'); ?></span>
                        <span class="menu-title">Components</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#"  title="Check out the complete documentation" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss="click" data-bs-placement="right">
                        <span class="menu-icon"><?php echo getIcon('abstract-26', 'fs-2'); ?></span>
                        <span class="menu-title">Documentation</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Changelog v8.2.0</span>
                    </a>
                </div>
            </div>
        </div>
        <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start" class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
			<span class="menu-link">
				<span class="menu-title">Operations</span>
				<span class="menu-arrow d-lg-none"></span>
			</span>
            <div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-200px">
                <div class="menu-item">
                    <a class="menu-link" href="#"  title="Check out over 200 in-house components, plugins and ready for use solutions" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss="click" data-bs-placement="right">
                        <span class="menu-icon"><?php echo getIcon('rocket', 'fs-2'); ?></span>
                        <span class="menu-title">Components</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#"  title="Check out the complete documentation" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss="click" data-bs-placement="right">
                        <span class="menu-icon"><?php echo getIcon('abstract-26', 'fs-2'); ?></span>
                        <span class="menu-title">Documentation</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Changelog v8.2.0</span>
                    </a>
                </div>
            </div>
        </div>
        <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start" class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
			<span class="menu-link">
				<span class="menu-title">Staff Watch</span>
				<span class="menu-arrow d-lg-none"></span>
			</span>
            <div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-200px">
                <div class="menu-item">
                    <a class="menu-link" href="#"  title="Check out over 200 in-house components, plugins and ready for use solutions" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss="click" data-bs-placement="right">
                        <span class="menu-icon"><?php echo getIcon('rocket', 'fs-2'); ?></span>
                        <span class="menu-title">Components</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#"  title="Check out the complete documentation" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss="click" data-bs-placement="right">
                        <span class="menu-icon"><?php echo getIcon('abstract-26', 'fs-2'); ?></span>
                        <span class="menu-title">Documentation</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Changelog v8.2.0</span>
                    </a>
                </div>
            </div>
        </div>
        <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start" class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
			<span class="menu-link">
				<span class="menu-title">Flights</span>
				<span class="menu-arrow d-lg-none"></span>
			</span>
            <div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-200px">
                <div class="menu-item">
                    <a class="menu-link" href="#"  title="Check out over 200 in-house components, plugins and ready for use solutions" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss="click" data-bs-placement="right">
                        <span class="menu-icon"><?php echo getIcon('rocket', 'fs-2'); ?></span>
                        <span class="menu-title">Flight Comms</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#"  title="Check out the complete documentation" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss="click" data-bs-placement="right">
                        <span class="menu-icon"><?php echo getIcon('abstract-26', 'fs-2'); ?></span>
                        <span class="menu-title">Flight Tracker</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link" href="#" >
                        <span class="menu-icon"><?php echo getIcon('code', 'fs-2'); ?></span>
                        <span class="menu-title">Flight Watch</span>
                    </a>
                </div>
            </div>
        </div>
	</div>
</div>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\layout\partials\header-layout\header\_menu\_menu.blade.php ENDPATH**/ ?>