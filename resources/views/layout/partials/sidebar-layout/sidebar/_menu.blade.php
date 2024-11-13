<!--begin::sidebar menu-->
<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
    <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper overflow-auto my-5" data-kt-scroll="true"
         data-kt-scroll-activate="true" data-kt-scroll-height="auto"
         data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
         data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
        <div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6" id="#kt_app_sidebar_menu"
             data-kt-menu="true" data-kt-menu-expand="false">
            <div class="menu-item pt-1 {{ request()->routeIs('dashboard') ? 'here show' : '' }}">
                <a class="menu-link border-bottom border-light rounded-0 {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                   href="{{ route('dashboard') }}">
                    <span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
                    <span class="menu-title">Dashboard</span>
                </a>
            </div>
            <div class="menu-item pt-1 pt-5">
                <div class="menu-content border-bottom border-light">
                    <span class="menu-heading fw-bold text-uppercase fs-7 text-light">Modules</span>
                </div>
            </div>
            {{--<div data-kt-menu-trigger="click"
                class="menu-item pt-1 menu-accordion {{ request()->routeIs('user-management.*') ? 'here show' : '' }}">
                <span class="menu-link border border-light pe-2 rounded-0">
                    <span class="menu-icon">{!! getIcon('abstract-28', 'fs-2') !!}</span>
                    <span class="menu-title">User Management</span>
                    <span class="menu-arrow"></span>
                </span>
                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('user-management.users.*') ? 'active' : '' }}"
                            href="{{ route('user-management.users.index') }}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Users</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('user-management.roles.*') ? 'active' : '' }}"
                            href="{{ route('user-management.roles.index') }}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Roles</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('user-management.permissions.*') ? 'active' : '' }}"
                            href="{{ route('user-management.permissions.index') }}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Permissions</span>
                        </a>
                    </div>
                </div>
            </div>--}}

            <div data-kt-menu-trigger="click"
                 class="menu-item pt-1 menu-accordion pe-1 {{ request()->routeIs('admin.*') ? 'here show' : '' }}">
                <span class="menu-link border border-light pe-2 rounded-0">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa-pencil-square"></i>
                    </span>
                    <span class="menu-title">Admin</span>
                    <span class="menu-arrow"></span>
                </span>
                <div class="menu-sub menu-sub-accordion">
                    @php
                        $module = \App\Models\Module::where('name','Airline')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                            $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">
                        <a target="_blank"
                           class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('admin.airlines.index') ? 'active' : '' }}"
                           href="{{ route('admin.airlines.index') }}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Airlines</span>
                        </a>
                    </div>
                    @php
                        }
                    @endphp
                    {{--
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{ url('/aircraft') }}"
                            target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Aircraft</span>
                        </a>
                    </div>
                    --}}

                    <div class="menu-item  pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Master Aircraft Type')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp

                        <a class="menu-link border border-light pe-2 rounded-0"
                           href="{{ route('admin.master-aircraft-type.index') }}" target="_blank">
                            <span class="menu-bullet  ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Master Aircraft Type</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>


                    <div class="menu-item  pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Aircraft Type')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0"
                           href="{{ route('admin.aircraft-type.index') }}" target="_blank">
                                <span class="menu-bullet  ms-8">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                            <span class="menu-title">Aircraft Type</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>


                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Aircraft Registrations')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0"
                           href="{{route('admin.Aircraft_reg_index') }}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Aircraft Registration</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>


                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Airports')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('admin.airports.index') ? 'active' : '' }}"
                           href="{{ route('admin.airports.index') }}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Airports</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>

                    <div>
                        @php
                        $module = \App\Models\Module::where('name','Delay Codes')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                            $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                        <div class="menu-item pt-1">
                            <a class="menu-link border border-light pe-2 rounded-0" href="{{url('Delay-codes')}}"
                               target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Delay Codes</span>
                            </a>
                        </div>
                        <div class="menu-item pt-1">
                            <a class="menu-link border border-light pe-2 rounded-0"
                               href="{{url('admin/upload-delay-codes')}}" target="_blank">
                            <span class="menu-bullet ms-8">
								<span class="bullet bullet-dot"></span>
							</span>
                                <span class="menu-title">Upload Delay Codes</span>
                            </a>
                        </div>
                        @php
                            }
                        @endphp
                    </div>

                        <div data-kt-menu-trigger="click" class="menu-item pt-1 menu-accordion">
                        <span class="menu-link border border-light pe-2 rounded-0">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Email Notifications</span>
                            <span class="menu-arrow"></span>
                        </span>
                            <div class="menu-sub menu-sub-accordion menu-active-bg" kt-hidden-height="209"
                                 style="display: none; overflow: hidden;">
                                @can('Delay Diversion')
                                    <div class="menu-item pt-1">
                                        <a class="menu-link border border-light pe-2 rounded-0"
                                           href="{{ route('admin.emailNotificationGroups.index') }}" target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                            <span class="menu-title">Delay Diversion</span>
                                        </a>
                                    </div>
                                @endCan
                                @can('FHR')
                                    <div class="menu-item pt-1">
                                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('FHR')}}"
                                           target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                            <span class="menu-title">FHR</span>
                                        </a>
                                    </div>
                                @endCan
                                @can('License Approval')
                                    <div class="menu-item pt-1">
                                        <a class="menu-link border border-light pe-2 rounded-0"
                                           href="{{url('License-approval')}}" target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                            <span class="menu-title">License Approval</span>
                                        </a>
                                    </div>
                                @endCan
                            </div>
                        </div>

                    @can('Flight Type')
                        <div class="menu-item pt-1">
                            <a class="menu-link border border-light pe-2 rounded-0"
                               href="{{ route('admin.flight-type.index') }}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Flight Type</span>
                            </a>
                        </div>
                    @endCan
                    @can('Flight Numbers')
                        <div class="menu-item pt-1">
                            <a class="menu-link border border-light pe-2 rounded-0"
                               href="{{ route('admin.admin-flight-number.index') }}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Flight Numbers</span>
                            </a>
                        </div>
                    @endCan
                    @can('Flights')
                        <div class="menu-item pt-1">
                            <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('flights.index') }}"
                               target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Flights</span>
                            </a>
                        </div>
                    @endCan
                    @can('Library')
                        <div class="menu-item pt-1">
                            <a class="menu-link border border-light pe-2 rounded-0" href="{{ url('/Library') }}"
                               target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Library</span>
                            </a>
                        </div>
                    @endCan
                    @can('License Approval')
                        <div class="menu-item pt-1">
                            <a class="menu-link border border-light pe-2 rounded-0"
                               href="{{route('admin.licence-approval.index')}}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Licenses/Approvals</span>
                            </a>
                        </div>
                    @endCan
                    @can('Modules')
                        <div class="menu-item pt-1">
                            <a class="menu-link border border-light pe-2 rounded-0" href="{{url('modules')}}"
                               target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Modules</span>
                            </a>
                        </div>
                    @endCan
                    @can('Telephone Directory')
                        {{-- <div class="menu-item pt-1">
                            <a class="menu-link border border-light pe-2 rounded-0" href="{{url('/public-holiday')}}"
                                target="_blank">
                                <span class="menu-bullet ms-8">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Public Holiday</span>
                            </a>
                        </div> --}}
                        <div class="menu-item pt-1">
                            <a class="menu-link border border-light pe-2 rounded-0"
                               href="{{url('Telephone-Directory')}}"
                               target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Telephone Directory</span>
                            </a>
                        </div>
                    @endCan

                    {{-- <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('user-management/users')}}"
                            target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Users Admin</span>
                        </a>
                    </div> --}}


                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('User-Modules')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">User Modules</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('roles')}}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Roles & Permissions</span>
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
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('billingreport')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Billing Report</span>
                        </a>
                    </div>
                </div>
            </div>
            <div data-kt-menu-trigger="click"
                 class="menu-item pt-1 menu-accordion pe-1 {{ request()->routeIs('hr.*') ? 'here show' : '' }}">

                <span class="menu-link border border-light pe-2 rounded-0">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa-sitemap"></i>
                    </span>
                    <span class="menu-title">HR</span>
                    <span class="menu-arrow"></span>
                </span>
                <div class="menu-sub menu-sub-accordion">
                    @can('Add new staff')
                        <div class="menu-item pt-1">
                            <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                               href="{{ route('hr.staff.create') }}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Add New Staff</span>
                            </a>
                        </div>
                    @endCan
                    @can('Leave Management')
                        <div class="menu-item pt-1">

                            <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                               href="{{ url('/hr/leave-management') }}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Leave Management</span>
                            </a>
                        </div>
                    @endCan
                    @can('Payroll hours report')
                        <div class="menu-item pt-1">
                            <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                               href="{{url('payroll-hours')}}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Payroll Hours Report</span>
                            </a>
                        </div>
                    @endCan
                    @can('Staff List')
                        <div class="menu-item pt-1">

                            <a target="_blank"
                               class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('hr.staff.index') ? 'active' : '' }}"
                               href="{{ route('hr.staff.index') }}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Staff List</span>
                            </a>
                        </div>
                    @endCan
                    @can('Staff Reports')
                        <div class="menu-item pt-1">
                            <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                               href="{{route('hr.staff-reports')}}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Staff Reports</span>
                            </a>
                        </div>
                    @endCan
                    @can('Staff Roster')
                        <div class="menu-item pt-1">
                            <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                               href="{{ url('staff-roster') }}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Staff Roster</span>
                            </a>
                        </div>
                    @endCan
                    @can('Staff Watch')
                        <div class="menu-item pt-1">
                            <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                               href="{{url('/staff-watch')}}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Staff Watch</span>
                            </a>
                        </div>
                    @endCan
                    @can('Staff Watch')
                        <div class="menu-item pt-1">
                            <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                               href="{{url('Staff-Turnover')}}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Staff Turnover</span>
                            </a>
                        </div>
                    @endCan
                    @can('Staff Watch')
                        <div class="menu-item pt-1">
                            <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                               href="{{ url('/hr/upload-staff') }}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Upload Staff List</span>
                            </a>
                        </div>
                    @endCan
                    @can('Department')
                        <div class="menu-item pt-1">
                            <a class="menu-link border border-light pe-2 rounded-0"
                               href="{{route('admin.departments.index')}}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Departments</span>
                            </a>
                        </div>
                    @endCan
                    @can('Organisation')
                        <div class="menu-item pt-1">
                            <a class="menu-link border border-light pe-2 rounded-0"
                               href="{{url('department-organisation')}}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">Organisation</span>
                            </a>
                        </div>
                    @endCan
                    @can('My duties')
                        <div class="menu-item pt-1">
                            <a class="menu-link border border-light pe-2 rounded-0" href="{{url('/hr/my-duties')}}"
                               target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                <span class="menu-title">My duties</span>
                            </a>
                        </div>
                    @endCan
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
                        <a class="menu-link border border-light pe-2 rounded-0" href="#" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Aircraft Utilization</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('flight.comms') }}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flight Comms</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{route('occ.flightSchedule')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flight Schedule</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0"
                           href="{{route('occ.uploadFlightSchedule')}}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flight Schedule Upload</span>
                        </a>
                    </div>

                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0"
                           href="{{route('admin.flight-tracker.index')}}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flight Tracker</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('flight-watch') }}"
                           target="_blank">
                            <span class="menu-icon  ms-6 me-0 {{ request()->routeIs('flight-watch') ? 'active' : '' }}">
                                <span class="bullet bullet-dot "></span>
                            </span>
                            <span class="menu-title">Flight Watch</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('turnaround-watch') }}"
                           target="_blank">
                            <span class="menu-icon  ms-6 me-0">
                                <span class="bullet bullet-dot "></span>
                            </span>
                            <span class="menu-title">Turnaround Watch</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('Monthly-Statics')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Monthly Statistics</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="#" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Operation Flight List</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('OPS-report')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">OPS Report</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('Pax-report')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">PAX Report</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('Pax-detailed-report')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">PAX-Detailed Report</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('Pax-transfer-report')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">PAX-Transfer Report</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('PTS-report')}}"
                           target="_blank">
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
                        <div class="menu-sub menu-sub-accordion menu-active-bg" kt-hidden-height="209"
                             style="display: none; overflow: hidden;">
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0" href="{{url('By-station')}}"
                                   target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">By Station</span>
                                </a>
                            </div>
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0"
                                   href="{{url('punctuality-network')}}" target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Network</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('Scm-report')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">SCM Report</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('Uld-report')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">ULD Report</span>
                        </a>
                    </div>
                </div>
            </div>


            {{-- <div class="menu-item pt-1 pe-1 pt-5">
                <div class="menu-content border-bottom border-light">
                    <span class="menu-heading fw-bold text-uppercase fs-7">HRM System Setup</span>
                </div>
            </div>
            <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('hr.location.index') }}"
                    target="_blank">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-envelope"></i>
                    </span>
                    <span class="menu-title">HRM Setting</span>
                </a>
            </div> --}}
            <div class="menu-item pt-1 pe-1 pt-5">
                <div class="menu-content border-bottom border-light">
                    <span class="menu-heading fw-bold text-uppercase fs-7">Quick Links</span>
                </div>
            </div>
            <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('flight.comms') }}"
                   target="_blank">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-envelope"></i>
                    </span>
                    <span class="menu-title">Flight Comms</span>
                </a>
            </div>
            <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0" href="{{route('admin.flight-tracker.index')}}"
                   target="_blank">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-globe"></i>
                    </span>
                    <span class="menu-title">Flight Tracker</span>
                </a>
            </div>
            <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('flight-watch') }}"
                   target="_blank">
                    <span class="menu-icon  {{ request()->routeIs('flight-watch') ? 'active' : '' }}">
                        <i class="fa fa-lg fa-fw fa fa-plane"></i>
                    </span>
                    <span class="menu-title">Flight Watch</span>
                </a>
            </div>
            <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('turnaround-watch') }}"
                   target="_blank">
                    <span class="menu-icon ">
                        <i class="fa fa-lg fa-fw fa fa-plane-arrival"></i>
                    </span>
                    <span class="menu-title">Turnaround Watch</span>
                </a>
            </div>
            <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0" href="{{url('/staff-watch')}}" target="_blank">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-user-check"></i>
                    </span>
                    <span class="menu-title">Staff Watch</span>
                </a>
            </div>
            <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0" href="{{url('/hr/my-duties')}}" target="_blank">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-tasks"></i>
                    </span>
                    <span class="menu-title">My Duties</span>
                </a>
            </div>
        </div>
    </div>
</div>
