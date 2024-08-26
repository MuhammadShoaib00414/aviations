<!--begin::sidebar menu-->
<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
	<div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper overflow-auto my-5" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
		<div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
            <div class="menu-item pt-1 <?php echo e(request()->routeIs('dashboard') ? 'here show' : ''); ?>">
                <a class="menu-link border-bottom border-light rounded-0 <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                    <span class="menu-icon"><?php echo getIcon('element-11', 'fs-2'); ?></span>
                    <span class="menu-title">Dashboard</span>
                </a>
            </div>
			<div class="menu-item pt-1 pt-5">
				<div class="menu-content border-bottom border-light">
					<span class="menu-heading fw-bold text-uppercase fs-7 text-light">Modules</span>
				</div>
			</div>
			

            <div data-kt-menu-trigger="click" class="menu-item pt-1 menu-accordion pe-1 <?php echo e(request()->routeIs('admin.*') ? 'here show' : ''); ?>">
                <span class="menu-link border border-light pe-2 rounded-0">
					<span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa-pencil-square"></i>
                    </span>
					<span class="menu-title">Admin</span>
					<span class="menu-arrow"></span>
				</span>
                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item pt-1">
                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0 <?php echo e(request()->routeIs('admin.airlines.index') ? 'active' : ''); ?>" href="<?php echo e(route('admin.airlines.index')); ?>">
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Airlines</span>
                        </a>
                    </div>
                    

                    <div class="menu-item  pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(route('admin.master-aircraft-type.index')); ?>" target="_blank">
                            <span class="menu-bullet  ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Master Aircraft Type</span>
                        </a>
                    </div>

                    <div class="menu-item  pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(route('admin.aircraft-type.index')); ?>" target="_blank">
                            <span class="menu-bullet  ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Aircraft Type</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(route('admin.Aircraft_reg_index')); ?>" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Aircraft Registration</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 <?php echo e(request()->routeIs('admin.airports.index') ? 'active' : ''); ?>" href="<?php echo e(route('admin.airports.index')); ?>" target="_blank">
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Airports</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('Delay-codes')); ?>" target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Delay Codes</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(route('admin.departments.index')); ?>" target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Departments</span>
                        </a>
                    </div>
                    <div data-kt-menu-trigger="click" class="menu-item pt-1 menu-accordion">
                        <span class="menu-link border border-light pe-2 rounded-0">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Email Notifications</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <div class="menu-sub menu-sub-accordion menu-active-bg" kt-hidden-height="209" style="display: none; overflow: hidden;">
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(route('admin.emailNotificationGroups.index')); ?>" target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Delay Diversion</span>
                                </a>
                            </div>
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('FHR')); ?>" target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">FHR</span>
                                </a>
                            </div>
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('License-approval')); ?>" target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">License Approval</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('/Flight-Number')); ?>" target="_blank" >
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flight Numbers</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(route('flights.index')); ?>" target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Flights</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('/Library')); ?>" target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Library</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(route('admin.licence-approval.index')); ?>" target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Licenses/Approvals</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('Modules')); ?>" target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Modules</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="#"  target="_blank">
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">My Duty</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('Organisation')); ?>" target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Organisation</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('/public-holiday')); ?>" target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Public Holiday</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('Telephone-Directory')); ?>" target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Telephone Directory</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('user-management/users')); ?>" target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Users Admin</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('User-Modules')); ?>"  target="_blank">
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">User Modules</span>
                        </a>
                    </div>
                </div>
            </div>
            <div data-kt-menu-trigger="click" class="menu-item pt-1 menu-accordion pe-1">
                <span class="menu-link border border-light pe-2 rounded-0">
					<span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa-folder"></i>
                    </span>
					<span class="menu-title">Finance</span>
					<span class="menu-arrow"></span>
				</span>
                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('billingreport')); ?>"  target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Billing Report</span>
                        </a>
                    </div>
                </div>
            </div>
            <div data-kt-menu-trigger="click" class="menu-item pt-1 menu-accordion pe-1 <?php echo e(request()->routeIs('hr.*') ? 'here show' : ''); ?>">

                <span class="menu-link border border-light pe-2 rounded-0">
					<span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa-sitemap"></i>
                    </span>
					<span class="menu-title">HR</span>
					<span class="menu-arrow"></span>
				</span>
                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item pt-1">
                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(route('hr.staff.create')); ?>">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Add New Staff</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">

                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('/hr/leave-management')); ?>">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Leave Management</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0" href="#" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Payroll Hours Report</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">

                            <a target="_blank" class="menu-link border border-light pe-2 rounded-0 <?php echo e(request()->routeIs('hr.staff.index') ? 'active' : ''); ?>" href="<?php echo e(route('hr.staff.index')); ?>">
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Staff List</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0" href="#" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Staff Reports</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('staff-roster')); ?>" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Staff Roster</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0" href="#" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Staff Watch</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a target="blank" class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('Staff-Turnover')); ?>" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Staff Turnover</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a target="blank" class="menu-link border border-light pe-2 rounded-0" href="#" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Upload Staff List</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="#" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">My duties</span>
                        </a>
                    </div>
                </div>
            </div>
            <div data-kt-menu-trigger="click" class="menu-item pt-1 menu-accordion pe-1">
                <span class="menu-link border border-light pe-2 rounded-0">
					<span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa-file-text"></i>
                    </span>
					<span class="menu-title">OCC</span>
					<span class="menu-arrow"></span>
				</span>
                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="#"  target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Aircraft Utilization</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(route('flight.comms')); ?>"  target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flight Comms</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(route('occ.flightSchedule')); ?>"  target="_blank" >
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flight Schedule</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(route('occ.uploadFlightSchedule')); ?>"  target="_blank" >
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flight Schedule Upload</span>
                        </a>
                    </div>

                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('Flight-Tracker')); ?>"  target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Flight Tracker</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0"  href="<?php echo e(route('flight-watch')); ?>" target="_blank">
                            <span class="menu-icon  ms-6 me-0 <?php echo e(request()->routeIs('flight-watch') ? 'active' : ''); ?>">
								<span class="bullet bullet-dot "></span>
							</span>
                            <span class="menu-title">Flight Watch</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0"  href="<?php echo e(route('turnaround-watch')); ?>" target="_blank">
                            <span class="menu-icon  ms-6 me-0">
								<span class="bullet bullet-dot "></span>
							</span>
                            <span class="menu-title">Turnaround Watch</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('Monthly-Statics')); ?>"  target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Monthly Statistics</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="#"  target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Operation Flight List</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('OPS-report')); ?>"  target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">OPS Report</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('Pax-report')); ?>"  target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">PAX Report</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('Pax-detailed-report')); ?>"  target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">PAX-Detailed Report</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('Pax-transfer-report')); ?>"  target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">PAX-Transfer Report</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('PTS-report')); ?>"  target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">PTS Report</span>
                        </a>
                    </div>

                    <div data-kt-menu-trigger="click" class="menu-item pt-1 menu-accordion">
                        <span class="menu-link border border-light pe-2 rounded-0">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">OTP</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <div class="menu-sub menu-sub-accordion menu-active-bg" kt-hidden-height="209" style="display: none; overflow: hidden;">
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('By-station')); ?>"  target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">By Station</span>
                                </a>
                            </div>
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('punctuality-network')); ?>"  target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Network</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('Scm-report')); ?>"  target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">SCM Report</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('Uld-report')); ?>"  target="_blank" >
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">ULD Report</span>
                        </a>
                    </div>
                </div>
            </div>



            <div class="menu-item pt-1 pe-1 pt-5">
                <div class="menu-content border-bottom border-light">
                    <span class="menu-heading fw-bold text-uppercase fs-7">HRM System Setup</span>
                </div>
            </div>
            <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(route('hr.location.index')); ?>" target="_blank">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-envelope"></i>
                    </span>
                    <span class="menu-title">HRM Setting</span>
                </a>
            </div>
            <div class="menu-item pt-1 pe-1 pt-5">
                <div class="menu-content border-bottom border-light">
                    <span class="menu-heading fw-bold text-uppercase fs-7">Quick Links</span>
                </div>
            </div>
            <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(route('flight.comms')); ?>" target="_blank">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-envelope"></i>
                    </span>
                    <span class="menu-title">Flight Comms</span>
                </a>
            </div>
            <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0" href="<?php echo e(url('Flight-Tracker')); ?>" target="_blank">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-globe"></i>
                    </span>
                    <span class="menu-title">Flight Tracker</span>
                </a>
            </div>
            <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0"  href="<?php echo e(route('flight-watch')); ?>" target="_blank">
                    <span class="menu-icon  <?php echo e(request()->routeIs('flight-watch') ? 'active' : ''); ?>">
                        <i class="fa fa-lg fa-fw fa fa-plane"></i>
                    </span>
                    <span class="menu-title">Flight Watch</span>
                </a>
            </div>
            <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0"  href="<?php echo e(route('turnaround-watch')); ?>" target="_blank">
                    <span class="menu-icon ">
                        <i class="fa fa-lg fa-fw fa fa-plane-arrival"></i>
                    </span>
                    <span class="menu-title">Turnaround Watch</span>
                </a>
            </div>
            <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0" href="#"  target="_blank">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-user-check"></i>
                    </span>
                    <span class="menu-title">Staff Watch</span>
                </a>
            </div>
            <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0" href="#"  target="_blank">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-tasks"></i>
                    </span>
                    <span class="menu-title">My Duties</span>
                </a>
            </div>
        </div>
	</div>
</div>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\layout\partials\sidebar-layout\sidebar\_menu.blade.php ENDPATH**/ ?>