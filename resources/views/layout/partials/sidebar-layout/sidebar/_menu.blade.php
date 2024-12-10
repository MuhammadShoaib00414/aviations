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


            @php
                            $module = \App\Models\Module::where('name','Admin')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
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
                        @php
                            $module = \App\Models\Module::where('name','Email Notifications')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <span class="menu-link border border-light pe-2 rounded-0">
                                <span class="menu-bullet ms-8">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Email Notifications</span>
                                <span class="menu-arrow"></span>
                            </span>
                        <div class="menu-sub menu-sub-accordion innerMenu menu-active-bg" kt-hidden-height="209"
                             style="display: none; overflow: hidden;">

                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0"
                                   href="{{ route('admin.emailNotificationGroups.index') }}" target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Delay Diversion</span>
                                </a>
                            </div>


                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0" href="{{url('FHR')}}"
                                   target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">FHR</span>
                                </a>
                            </div>


                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0"
                                   href="{{url('License-approval')}}" target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">License Approval</span>
                                </a>
                            </div>

                        </div>

                        @php
                            }
                        @endphp
                    </div>


                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Flight Type')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0"
                           href="{{ route('admin.flight-type.index') }}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flight Type</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>


                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Flight Numbers')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0"
                           href="{{ route('admin.admin-flight-number.index') }}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flight Numbers</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>


                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Flights')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('flights.index') }}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flights</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>


{{--                    <div class="menu-item pt-1">--}}
{{--                        @php--}}
{{--                            $module = \App\Models\Module::where('name','Library')->with(['childModules.permission'])->first();--}}
{{--                            $user = auth()->user();--}}
{{--                            $hasPermission = $user->hasPermissionTo($module->name) ||--}}
{{--                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));--}}
{{--                            if($hasPermission){--}}
{{--                        @endphp--}}
{{--                        <a class="menu-link border border-light pe-2 rounded-0" href="{{ url('/Library') }}"--}}
{{--                           target="_blank">--}}
{{--                            <span class="menu-bullet ms-8">--}}
{{--                                <span class="bullet bullet-dot"></span>--}}
{{--                            </span>--}}
{{--                            <span class="menu-title">Library</span>--}}
{{--                        </a>--}}
{{--                        @php--}}
{{--                            }--}}
{{--                        @endphp--}}
{{--                    </div>--}}

                    <div data-kt-menu-trigger="click" class="menu-item pt-1 menu-accordion">
                        @php
                            $module = \App\Models\Module::where('name','Library')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp

                        @if($hasPermission)
                            <span class="menu-link border border-light pe-2 rounded-0">
                                <span class="menu-bullet ms-8">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Library</span>
                                <span class="menu-arrow"></span>
                            </span>



                            <div class="menu-sub menu-sub-accordion innerMenu menu-active-bg" kt-hidden-height="209"
                                 style="display: none; overflow: hidden;">

                                <div class="menu-item pt-1">
                                    <a class="menu-link border border-light pe-2 rounded-0"
                                       href="{{ url('/Library') }}" target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                        <span class="menu-title">Setting</span>
                                    </a>
                                </div>

                                <div class="menu-item pt-1">
                                    <a class="menu-link border border-light pe-2 rounded-0"
                                       href="{{ url('/open-library') }}" target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                        <span class="menu-title">View</span>
                                    </a>
                                </div>
                             </div>
                        @endif
                        @php
                            }
                        @endphp
                    </div>


                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','License Approval')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0"
                           href="{{route('admin.licence-approval.index')}}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Licenses/Approvals</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>

                    @can('Device Registration')
                    <div class="menu-item pt-1">
                        <a  class="menu-link border border-light pe-2 rounded-0"
                           href="{{ url('Device-registration') }}" target="_blank">
                           <span class="menu-bullet ms-8">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">Device Registration</span>
                        </a>
                    </div>
                    @endcan
                    
                    <div class="menu-item pt-1">
                        <a  class="menu-link border border-light pe-2 rounded-0"
                           href="{{ url('/Admin-Assets') }}" target="_blank">
                           <span class="menu-bullet ms-8">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">Assets</span>
                        </a>
                    </div>

                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Modules')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('modules')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Modules</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>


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
                        @php
                            $module = \App\Models\Module::where('name','Telephone Directory')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0"
                           href="{{url('Telephone-Directory')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Telephone Directory</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>


                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{ url('/users-admin') }}"
                        target="_blank">
                        <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                        <span class="menu-title">Users Admin</span>
                        </a>
                    </div>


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
            @php
                            }
                        @endphp

            @php
                            $module = \App\Models\Module::where('name','Finance')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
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

            @php
                            }
                        @endphp



                        @php
                            $module = \App\Models\Module::where('name','HR')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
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


                        @php
                            $module = \App\Models\Module::where('name','Add New Staff')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <div class="menu-item pt-1">
                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                           href="{{ route('hr.staff.create') }}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Add New Staff</span>
                        </a>
                        </div>
                        @php
                            }
                        @endphp




                        @php
                            $module = \App\Models\Module::where('name','Leave Management')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <div class="menu-item pt-1">
                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                           href="{{ url('/hr/leave-management') }}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Leave Management</span>
                        </a>
                        </div>
                        @php
                            }
                        @endphp




                        @php
                            $module = \App\Models\Module::where('name','Payroll Hours Report')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <div class="menu-item pt-1">
                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                           href="{{url('payroll-hours')}}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Payroll Hours Report</span>
                        </a>
                        </div>
                        @php
                            }
                        @endphp




                        @php
                            $module = \App\Models\Module::where('name','Staff List')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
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
                        @php
                            }
                        @endphp



                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Staff Reports')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                           href="{{route('hr.staff-reports')}}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Staff Reports</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>


                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Staff Roster')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                           href="{{ url('staff-roster') }}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Staff Roster</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>


                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Staff Watch')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                           href="{{url('/staff-watch')}}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Staff Watch</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>


                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Staff Turnover')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                           href="{{url('Staff-Turnover')}}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Staff Turnover</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>


                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Upload Staff List')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                           href="{{ url('/hr/upload-staff') }}">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Upload Staff List</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>


                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Departments')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0"
                           href="{{route('admin.departments.index')}}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Settings</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>


                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Organisation')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0"
                           href="{{url('department-organisation')}}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Organisation</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0"
                           href="{{url('leave-type')}}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Leave Type</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0"
                           href="{{url('public-holiday')}}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Public Holiday</span>
                        </a>
                    </div>


                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','My Duties')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('/hr/my-duties')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">My duties</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>

                </div>
            </div>

            
            @php
                            }
                        @endphp

            @php
                            $module = \App\Models\Module::where('name','OCC')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp

            <div data-kt-menu-trigger="click" class="menu-item pt-1 menu-accordion pe-1">
                <span class="menu-link border border-light pe-2 rounded-0">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa-file-text"></i>
                    </span>
                    <span class="menu-title">OCC</span>
                    <span class="menu-arrow"></span>
                </span>
                <div class="menu-sub menu-sub-accordion">
                    {{--                    <div class="menu-item pt-1">--}}
                    {{--                        <a class="menu-link border border-light pe-2 rounded-0" href="#" target="_blank">--}}
                    {{--                            <span class="menu-bullet ms-8">--}}
                    {{--                                <span class="bullet bullet-dot"></span>--}}
                    {{--                            </span>--}}
                    {{--                            <span class="menu-title">Aircraft Utilization</span>--}}
                    {{--                        </a>--}}
                    {{--                    </div>--}}

                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Flight Comms')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('flight.comms') }}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flight Comms</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>

                    <div>
                        @php
                            $module = \App\Models\Module::where('name','Flight Schedule')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <div class="menu-item pt-1">
                            <a class="menu-link border border-light pe-2 rounded-0"
                               href="{{route('occ.flightSchedule')}}"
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
                        @php
                            }
                        @endphp
                    </div>

                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Flight Tracker')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0"
                           href="{{route('admin.flight-tracker.index')}}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Flight Tracker</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>
                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Flight Watch')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('flight-watch') }}"
                           target="_blank">
                            <span class="menu-icon  ms-6 me-0 {{ request()->routeIs('flight-watch') ? 'active' : '' }}">
                                <span class="bullet bullet-dot "></span>
                            </span>
                            <span class="menu-title">Flight Watch</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>

                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Turnaround Watch')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('turnaround-watch') }}"
                           target="_blank">
                            <span class="menu-icon  ms-6 me-0">
                                <span class="bullet bullet-dot "></span>
                            </span>
                            <span class="menu-title">Turnaround Watch</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>

                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Monthly Statics')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('Monthly-Statics')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Monthly Statistics</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>
                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Monthly Statics')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0" href="#" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Operation Flight List</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>
                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Ops Report')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('OPS-report')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">OPS Report</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>
                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Pax Report')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('Pax-report')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">PAX Report</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>
                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Pax Detailed Report')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('Pax-detailed-report')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">PAX-Detailed Report</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>

                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Pax Transfer Report')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('Pax-transfer-report')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">PAX-Transfer Report</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>
                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Pts Report')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('PTS-report')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">PTS Report</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>

                    <div data-kt-menu-trigger="click" class="menu-item pt-1 menu-accordion">
                        @php
                            $module = \App\Models\Module::where('name','Otp')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <span class="menu-link border border-light pe-2 rounded-0">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">OTP</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <div class="menu-sub menu-sub-accordion innerMenu menu-active-bg" kt-hidden-height="209"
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
                                   href="{{url('otpnetwork')}}" target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Network</span>
                                </a>
                            </div>
                        </div>
                        @php
                            }
                        @endphp
                    </div>
                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Scm Report')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('Scm-report')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">SCM Report</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>

                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Uld Reports')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('Uld-report')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">ULD Report</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>
                </div>
            </div>
            @php
                            }
                        @endphp

                        @php
                            $module = \App\Models\Module::where('name','OCC')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
         
            <div data-kt-menu-trigger="click" class="menu-item pt-1 menu-accordion pe-1">
                <span class="menu-link border border-light pe-2 rounded-0">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa-folder"></i>
                    </span>
                    <span class="menu-title">Operations</span>
                    <span class="menu-arrow"></span>
                </span>

                <div class="menu-sub menu-sub-accordion">
                    <div data-kt-menu-trigger="click" class="menu-item pt-1 menu-accordion">
                        <span class="menu-link border border-light pe-2 rounded-0">
                                <span class="menu-bullet ms-8">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">IR-OPS</span>
                                <span class="menu-arrow"></span>
                            </span>
                        <div class="menu-sub menu-sub-accordion innerMenu menu-active-bg" kt-hidden-height="209"
                             style="display: none; overflow: hidden;">

                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0"
                                   href="" target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Delayed Flights Handling</span>
                                </a>
                            </div>


                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0" href=" "
                                   target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Cancelled Flights Handling</span>
                                </a>
                            </div>


                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0"
                                   href="" target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Disruption</span>
                                </a>
                            </div>

                        </div>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">GSE Watch</span>
                        </a>
                    </div>
                </div>
            </div>
            @php
                            }
                        @endphp

            <div data-kt-menu-trigger="click" class="menu-item pt-1 menu-accordion pe-1">
                <span class="menu-link border border-light pe-2 rounded-0">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa-solid fa-shield-halved"></i>
                        {{-- <i class="fa fa-lg fa-fw fa-assistive-listening-systems"></i> --}}
                    </span>
                    <span class="menu-title">System Security</span>
                    <span class="menu-arrow"></span>
                </span>
                <div class="menu-sub menu-sub-accordion">
                    <div data-kt-menu-trigger="click" class="menu-item pt-1 menu-accordion">
                        <span class="menu-link border border-light pe-2 rounded-0">
                                <span class="menu-bullet ms-8">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">SYSTEM CONTROL</span>
                                <span class="menu-arrow"></span>
                            </span>
                        <div class="menu-sub menu-sub-accordion innerMenu menu-active-bg" kt-hidden-height="209"
                             style="display: none; overflow: hidden;">

                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0"
                                   href="" target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">System Access</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0" href="{{url('')}}"
                           target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Security Monitoring</span>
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
                @php
                    $module = \App\Models\Module::where('name','Flight Comms')->with(['childModules.permission'])->first();
                    $user = auth()->user();
                    $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                    if($hasPermission){
                @endphp
                <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('flight.comms') }}"
                   target="_blank">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-envelope"></i>
                    </span>
                    <span class="menu-title">Flight Comms</span>
                </a>
                @php
                    }
                @endphp
            </div>
            <div class="menu-item pt-1 pe-1">
                @php
                    $module = \App\Models\Module::where('name','Flight Tracker')->with(['childModules.permission'])->first();
                    $user = auth()->user();
                    $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                    if($hasPermission){
                @endphp
                <a class="menu-link border border-light pe-2 rounded-0" href="{{route('admin.flight-tracker.index')}}"
                   target="_blank">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-globe"></i>
                    </span>
                    <span class="menu-title">Flight Tracker</span>
                </a>
                @php
                    }
                @endphp
            </div>

            <div class="menu-item pt-1 pe-1">
                @php
                    $module = \App\Models\Module::where('name','Flight Watch')->with(['childModules.permission'])->first();
                    $user = auth()->user();
                    $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                    if($hasPermission){
                @endphp
                <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('flight-watch') }}"
                   target="_blank">
                    <span class="menu-icon  {{ request()->routeIs('flight-watch') ? 'active' : '' }}">
                        <i class="fa fa-lg fa-fw fa fa-plane"></i>
                    </span>
                    <span class="menu-title">Flight Watch</span>
                </a>
                @php
                    }
                @endphp
            </div>
            <div class="menu-item pt-1 pe-1">
                @php
                    $module = \App\Models\Module::where('name','Turnaround Watch')->with(['childModules.permission'])->first();
                    $user = auth()->user();
                    $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                    if($hasPermission){
                @endphp
                <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('turnaround-watch') }}"
                   target="_blank">
                    <span class="menu-icon ">
                        <i class="fa fa-lg fa-fw fa fa-plane-arrival"></i>
                    </span>
                    <span class="menu-title">Turnaround Watch</span>
                </a>
                @php
                    }
                @endphp
            </div>
            <div class="menu-item pt-1 pe-1">
                @php
                    $module = \App\Models\Module::where('name','Staff Watch')->with(['childModules.permission'])->first();
                    $user = auth()->user();
                    $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                    if($hasPermission){
                @endphp
                <a class="menu-link border border-light pe-2 rounded-0" href="{{url('/staff-watch')}}" target="_blank">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-user-check"></i>
                    </span>
                    <span class="menu-title">Staff Watch</span>
                </a>
                @php
                    }
                @endphp
            </div>

                @php
                    $module = \App\Models\Module::where('name','My Duties')->with(['childModules.permission'])->first();
                    $user = auth()->user();
                    $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                    if($hasPermission){
                @endphp
                <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0" href="{{url('/hr/my-duties')}}" target="_blank">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa fa-tasks"></i>
                    </span>
                    <span class="menu-title">My Duties</span>
                </a>
                </div>
                @php
                    }
                @endphp

        </div>
    </div>
</div>
