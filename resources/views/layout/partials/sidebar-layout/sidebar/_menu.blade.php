<!--begin::sidebar menu-->
<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
	<div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
		<div class="menu menu-column menu-rounded menu-sub-indention px-3 fw-semibold fs-6" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
            <div class="menu-item {{ request()->routeIs('dashboard') ? 'here show' : '' }}">
                <a class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
                    <span class="menu-title">Dashboard</span>
                </a>
            </div>
			<div class="menu-item pt-5">
				<div class="menu-content">
					<span class="menu-heading fw-bold text-uppercase fs-7">Modules</span>
				</div>
			</div>
			{{--<div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ request()->routeIs('user-management.*') ? 'here show' : '' }}">
				<span class="menu-link">
					<span class="menu-icon">{!! getIcon('abstract-28', 'fs-2') !!}</span>
					<span class="menu-title">User Management</span>
					<span class="menu-arrow"></span>
				</span>
				<div class="menu-sub menu-sub-accordion">
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('user-management.users.*') ? 'active' : '' }}" href="{{ route('user-management.users.index') }}">
							<span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">Users</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('user-management.roles.*') ? 'active' : '' }}" href="{{ route('user-management.roles.index') }}">
							<span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">Roles</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('user-management.permissions.*') ? 'active' : '' }}" href="{{ route('user-management.permissions.index') }}">
							<span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">Permissions</span>
						</a>
					</div>
				</div>
			</div>--}}

            <div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ request()->routeIs('admin.*') ? 'here show' : '' }}">
                <span class="menu-link">
					<span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa-pencil-square"></i>
                    </span>
					<span class="menu-title">Admin</span>
					<span class="menu-arrow"></span>
				</span>
                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('admin.airlines.index') ? 'active' : '' }}" href="{{ route('admin.airlines.index') }}">
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Airlines</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="{{ url('/aircraft') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Aircraft</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="{{ url('/aircraft-type') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Aircraft Type</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="{{ url('/aircraft_registration') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Aircraft Registration</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('admin.airports.index') ? 'active' : '' }}" href="{{ route('admin.airports.index') }}">
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Airports</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Airline Library</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Delay Codes</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Departments</span>
                        </a>
                    </div>
                    <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                        <span class="menu-link">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Email Notifications</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <div class="menu-sub menu-sub-accordion menu-active-bg" kt-hidden-height="209" style="display: none; overflow: hidden;">
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('admin.emailNotificationGroups.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Delay Diversion</span>
                                </a>
                            </div>
                            <div class="menu-item">
                                <a class="menu-link" href="{{url('License-approval')}}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">License Approval</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="{{ url('/Flight-Number') }}" >
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flight Numbers</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="{{ route('flights.index') }}" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Flights</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="{{ url('/Library') }}" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Library</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="{{url('Licence-Approval')}}" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Licenses/Approvals</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Modules</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">My Duty</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Organisation</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="{{url('publicholiday')}}" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Public Holiday</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="{{url('user-management/users')}}" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Users Admin</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">User Modules</span>
                        </a>
                    </div>
                </div>
            </div>
            <div data-kt-menu-trigger="click" class="menu-item menu-accordion ">
                <span class="menu-link">
					<span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa-folder"></i>
                    </span>
					<span class="menu-title">Finance</span>
					<span class="menu-arrow"></span>
				</span>
                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item">
                        <a class="menu-link" href="{{url('billingreport')}}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Billing Report</span>
                        </a>
                    </div>
                </div>
            </div>
            <div data-kt-menu-trigger="click" class="menu-item menu-accordion ">
                <span class="menu-link">
					<span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa-sitemap"></i>
                    </span>
					<span class="menu-title">HR</span>
					<span class="menu-arrow"></span>
				</span>
                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item">
                        <a class="menu-link" href="#">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Add New Staff</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Leave Management</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Payroll Hours Report</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Staff List</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Staff Reports</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Staff Roster</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Staff Watch</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Upload Staff List</span>
                        </a>
                    </div>
                </div>
            </div>
            <div data-kt-menu-trigger="click" class="menu-item menu-accordion ">
                <span class="menu-link">
					<span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa-file-text"></i>
                    </span>
					<span class="menu-title">OCC</span>
					<span class="menu-arrow"></span>
				</span>
                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item">
                        <a class="menu-link" href="#">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Aircraft Utilization</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flight Comms</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="{{route('occ.flightSchedule')}}" >
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flight Schedule</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="{{route('occ.uploadFlightSchedule')}}" >
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flight Schedule Upload</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Flight Tracker</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Flight Watch</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Monthly Statistics</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">Operation Flight List</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">OPS Report</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">PAX Report</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">PAX-Detailed Report</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">PAX-Transfer Report</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="#" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">PTS Report</span>
                        </a>
                    </div>

                    <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                        <span class="menu-link">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Punctuality</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <div class="menu-sub menu-sub-accordion menu-active-bg" kt-hidden-height="209" style="display: none; overflow: hidden;">
                            <div class="menu-item">
                                <a class="menu-link" href="#">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">By Station</span>
                                </a>
                            </div>
                            <div class="menu-item">
                                <a class="menu-link" href="{{url('punctuality-network')}}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Network</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="{{url('Scm-report')}}" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">SCM Report</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link" href="{{url('Uld-report')}}" >
                            <span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                            <span class="menu-title">ULD Report</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="menu-item">
                <a class="menu-link" href="#">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-tasks"></i>
                    </span>
                    <span class="menu-title">My Duties</span>
                </a>
            </div>
            <div class="menu-item">
                <a class="menu-link" href="#">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-user-check"></i>
                    </span>
                    <span class="menu-title">Staff Watch</span>
                </a>
            </div>
            <div class="menu-item pt-5">
                <div class="menu-content">
                    <span class="menu-heading fw-bold text-uppercase fs-7">Flight Links</span>
                </div>
            </div>
            <div class="menu-item">
                <a class="menu-link" href="{{ route('flight.comms') }}">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-envelope"></i>
                    </span>
                    <span class="menu-title">Flight Comms</span>
                </a>
            </div>
            <div class="menu-item">
                <a class="menu-link" href="#">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-globe"></i>
                    </span>
                    <span class="menu-title">Flight Tracker</span>
                </a>
            </div>
            <div class="menu-item">
                <a class="menu-link"  href="{{ route('flight-watch') }}" target="_blank">
                    <span class="menu-icon  {{ request()->routeIs('flight-watch') ? 'active' : '' }}">
                        <i class="fa fa-lg fa-fw fa fa-plane"></i>
                    </span>
                    <span class="menu-title">Flight Watch</span>
                </a>
            </div>
            <div class="menu-item">
                <a class="menu-link"  href="{{ route('turnaround-watch') }}" target="_blank">
                    <span class="menu-icon ">
                        <i class="fa fa-lg fa-fw fa fa-plane-arrival"></i>
                    </span>
                    <span class="menu-title">Turnaround Watch</span>
                </a>
            </div>
        </div>
	</div>
</div>
