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
            @php
                $module = \App\Models\Module::where('name','Admin')->with(['childModules.permission'])->first();
                $user = auth()->user();
                $hasPermission = $user->hasPermissionTo($module->name) ||
                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                if($hasPermission){
            @endphp
            @php
                $isActive = (
                    request()->routeIs('admin.*') ||
                    request()->routeIs('openTicket') ||
                    request()->routeIs('suggestions')||
                    request()->routeIs('comments') ||
                    request()->is('Logs') ||
                    request()->routeIs('admin-list')
                ) && !request()->routeIs('admin.flight-tracker.flightTrackerHistory') &&  !request()->routeIs('admin.department-postion-sep') &&!request()->is('Delay-codes') &&!request()->routeIs('admin.flight-type.index')
                &&!request()->is('trainings-and-other-duties') &&!request()->is('roster-load-and-publish') &&!request()->routeIs('admin.licence-approval.index') &&!request()->routeIs('admin.admin-flight-number.index') &&!request()->is('admin/upload-delay-codes') &&!request()->routeIs('admin.license-approval-log') &&!request()->is('Safety*');
            @endphp
            <div data-kt-menu-trigger="click"
                 class="menu-item pt-1 menu-accordion pe-1 {{ $isActive ? 'here show' : '' }}">
            <span class="menu-link border border-light pe-2 rounded-0">
                <span class="menu-icon">
                    <i class="fa fa-lg fa-fw fa-pencil-square"></i>
                </span>
                <span class="menu-title">Admin</span>
                <span class="menu-arrow"></span>
            </span>
                <div class="menu-sub menu-sub-accordion">
                    @php
                        $module = \App\Models\Module::where('name','Airlines')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">
                        <a target="_blank"
                           class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('admin.airlines.index') || request()->routeIs('admin.airline-list.index') || request()->routeIs('admin.airline-settings.edit') ? 'active' : '' }}"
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
                     @php
                        $module = \App\Models\Module::where('name','Flight Position')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item  pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('admin.flight-position') ? 'active' : '' }}"
                           href="{{ url('flight-position') }}" target="_blank">
                        <span class="menu-bullet  ms-8">
                            <span class="bullet bullet-dot"></span>
                        </span>
                            <span class="menu-title">Flight Position</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp
                    @php
                        $module = \App\Models\Module::where('name','Aircraft Type')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item  pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('admin.aircraft-type.index') ? 'active' : '' }}"
                           href="{{ route('admin.aircraft-type.index') }}" target="_blank">
                    <span class="menu-bullet  ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                            <span class="menu-title">Aircraft Type</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Aircraft Registrations')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs(['admin.Aircraft_reg_index', 'admin.aircraftShowFlight']) ? 'active' : '' }}"
                           href="{{route('admin.Aircraft_reg_index') }}" target="_blank">
                    <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                            <span class="menu-title">Aircraft Registration</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Airports')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('admin.airports.index') ? 'active' : '' }}"
                           href="{{ route('admin.airports.index') }}" target="_blank">
                    <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                            <span class="menu-title">Airports</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp
                    @php
                        $module = \App\Models\Module::where('name', 'Admin Error Inbox')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if ($hasPermission) {
                    @endphp
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('comments') ? 'active' : '' }}"
                           href="{{ route('comments') }}" target="_blank">
                     <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                     </span>
                            <span class="menu-title">Admin Error Inbox</span>
                        </a>
                    </div>

                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Error Reporting')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('openTicket') ? 'active' : '' }}"
                           href="{{ route('openTicket') }}" target="_blank">
                     <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                     </span>
                            <span class="menu-title">Errors</span>
                        </a>
                    </div>
                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Suggestion Reporting')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('suggestions') ? 'active' : '' }}"
                           href="{{ route('suggestions') }}" target="_blank">
                     <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                     </span>
                            <span class="menu-title">Suggestions</span>
                        </a>
                    </div>
                    @php
                        }
                    @endphp


                    <div>


                        @php
                            $module = \App\Models\Module::where('name','Device Registration')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                            $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <div class="menu-item pt-1">
                            <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('Device-registration') ? 'active' : '' }}"
                               href="{{ url('Device-registration') }}" target="_blank">
                    <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                                <span class="menu-title">Device Registration</span>
                            </a>
                        </div>
                        @php
                            }
                        @endphp


                    </div>

                    @php
                        $module = \App\Models\Module::where('name','Email Notifications')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));


                        $isActiveParent = request()->routeIs('admin.emailNotificationGroups.index') ||
                                          request()->is('FHR') ||
                                          request()->is('license-approval');
                    @endphp
                    @if ($hasPermission)
                        <div data-kt-menu-trigger="click"
                             class="menu-item pt-1 menu-accordion {{ $isActiveParent ? 'here show' : '' }}">

                    <span class="menu-link border border-light pe-2 rounded-0">
                        <span class="menu-bullet ms-8">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">Email Notifications</span>
                        <span class="menu-arrow"></span>
                    </span>

                            <div class="menu-sub menu-sub-accordion innerMenu menu-active-bg"
                                 kt-hidden-height="209"
                                 style="{{ $isActiveParent ? 'display: block;' : 'display: none;' }}">

                                @php
                                    $module = \App\Models\Module::where('name','Delay Diversion')->with(['childModules.permission'])->first();
                                    $user = auth()->user();
                                    $hasPermission = $user->hasPermissionTo($module->name) ||
                                    $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                    if($hasPermission){
                                @endphp
                                    <!-- Delay Diversion -->
                                <div class="menu-item pt-1">
                                    <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('admin.emailNotificationGroups.index') ? 'active' : '' }}"
                                       href="{{ route('admin.emailNotificationGroups.index') }}" target="_blank">
                                <span class="menu-bullet ms-8">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                        <span class="menu-title">Delay Diversion</span>
                                    </a>
                                </div>
                                @php
                                    }
                                @endphp

                                @php
                                    $module = \App\Models\Module::where('name','FHR')->with(['childModules.permission'])->first();

                                    $user = auth()->user();
                                    $hasPermission = $user->hasPermissionTo($module->name) ||
                                    $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                    if($hasPermission){
                                @endphp
                                    <!-- FHR -->
                                <div class="menu-item pt-1">
                                    <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('FHR') ? 'active' : '' }}"
                                       href="{{ url('FHR') }}" target="_blank">
                                <span class="menu-bullet ms-8">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                        <span class="menu-title">FHR</span>
                                    </a>
                                </div>
                                @php
                                    }
                                @endphp

                                @php
                                    $module = \App\Models\Module::where('name','Licenses & Approvals')->with(['childModules.permission'])->first();
                                    $user = auth()->user();
                                    $hasPermission = $user->hasPermissionTo($module->name) ||
                                    $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                    if($hasPermission){
                                @endphp

                                    <!-- License Approval -->
                                <div class="menu-item pt-1">
                                    <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('license-approval') ? 'active' : '' }}"
                                       href="{{ url('license-approval') }}" target="_blank">
                                <span class="menu-bullet ms-8">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                        <span class="menu-title">Licenses & Approvals</span>
                                    </a>
                                </div>

                                @php
                                    }
                                @endphp

                            </div>
                        </div>
                    @endif




                    @php
                        $module = \App\Models\Module::where('name','General Announcement')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('admin.announcement.index') ? 'active' : '' }}"
                           href="{{ url('announcement') }}" target="_blank">
                     <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                     </span>
                            <span class="menu-title">General Announcement</span>
                        </a>
                    </div>
                    @php
                        }
                    @endphp
                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','Library')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                            $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('admin.library.index_main') || request()->routeIs('admin.readAndSign.index') || request()->routeIs('admin.viewStaff.index') || request()->routeIs('admin.fold-structure-get') || request()->routeIs('admin.show_library')  ? 'active' : '' }}"
                           href="{{ url('/open-library') }}"
                           target="_blank">
             <span class="menu-bullet ms-8">
             <span class="bullet bullet-dot"></span>
             </span>
                            <span class="menu-title">Library</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>

                    @php
                        $module = \App\Models\Module::where('name','Logs')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('Logs') ? 'active' : '' }}"
                           href="{{ url('/Logs') }}" target="_blank">
                    <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                            <span class="menu-title">Logs</span>
                        </a>
                    </div>
                    @php
                        }
                    @endphp
                    @php
                        $module = \App\Models\Module::where('name','Master Aircraft Type')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item  pt-1">


                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('admin.master-aircraft-type.index') ? 'active' : '' }}"
                           href="{{ route('admin.master-aircraft-type.index') }}" target="_blank">
                    <span class="menu-bullet  ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                            <span class="menu-title">Master Aircraft Type</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp
                    @php
                        $module = \App\Models\Module::where('name','Modules')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('modules') ? 'active' : ''}}"
                           href="{{url('modules')}}"
                           target="_blank">
                    <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                            <span class="menu-title">Modules</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp
                    @php
                        $module = \App\Models\Module::where('name','Roles & Permissions')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('roles*') ? 'active' : '' }}"
                           href="{{url('roles')}}" target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Roles & Permissions</span>
                        </a>
                    </div>
                    @php
                        }
                    @endphp
                    @php
                        $module = \App\Models\Module::where('name','Setting')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('settings*') ? 'active' : '' }}"
                           href="{{url('settings')}}" target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Setting</span>
                        </a>
                    </div>
                    @php
                        }
                    @endphp
                    @php
                        $module = \App\Models\Module::where('name','Telephone Directory')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('telephone/directory') ? 'active' : ''}}"
                           href="{{url('telephone/directory')}}"
                           target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Telephone Directory</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp
                    @php
                        $module = \App\Models\Module::where('name','User Admin')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('users-admin') ? 'active' : ''}}"
                           href="{{ url('/users-admin') }}"
                           target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Users Admin</span>
                        </a>
                    </div>
                    @php
                        }
                    @endphp
                </div>
            </div>
            @php
                }
            @endphp

            @php
                $module = \App\Models\Module::where('name', 'Finance')->with(['childModules.permission'])->first();
                $user = auth()->user();
                $hasPermission = $user->hasPermissionTo($module->name) ||
                    $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));

                $isActiveFinanceParent = request()->is('Billing-Report') || request()->is('Billing-Report-2') || request()->routeIs('assets');
                $isActiveBillingReports = request()->is('Billing-Report') || request()->is('Billing-Report-2') ;
            @endphp

            @if ($hasPermission)
                <div data-kt-menu-trigger="click"
                     class="menu-item pt-1 menu-accordion pe-1 {{ $isActiveFinanceParent ? 'here show' : '' }}">
        <span class="menu-link border border-light pe-2 rounded-0">
            <span class="menu-icon">
                <i class="fa fa-lg fa-fw fa-folder"></i>
            </span>
            <span class="menu-title">Finance</span>
            <span class="menu-arrow"></span>
        </span>
                    <div class="menu-sub menu-sub-accordion"
                         style="{{ $isActiveFinanceParent ? 'display: block;' : 'display: none;' }}">

                        <!-- Billing Reports Section -->
                        <div data-kt-menu-trigger="click"
                             class="menu-item pt-1 menu-accordion {{ $isActiveBillingReports ? 'here show' : '' }}">
                <span class="menu-link border border-light pe-2 rounded-0">
                    <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                    <span class="menu-title">Billing Reports</span>
                    <span class="menu-arrow"></span>
                </span>
                            <div class="menu-sub menu-sub-accordion innerMenu menu-active-bg"
                                 style="{{ $isActiveBillingReports ? 'display: block;' : 'display: none;' }}">

                                <!-- View 1 -->
                                <div class="menu-item pt-1">
                                    <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('Billing-Report') ? 'active' : '' }}"
                                       href="{{ url('Billing-Report') }}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                        <span class="menu-title">View 1</span>
                                    </a>
                                </div>

                                <!-- View 2 -->
                                <div class="menu-item pt-1">
                                    <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('Billing-Report-2') ? 'active' : '' }}"
                                       href="{{ url('Billing-Report-2') }}" target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                        <span class="menu-title">View 2</span>
                                    </a>
                                </div>

                            </div>
                        </div>
                        @php
                            $module = \App\Models\Module::where('name', 'Assets')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo('Assets');
                            if ($hasPermission) {
                        @endphp
                        <div class="menu-item pt-1">
                            <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('assets') ? 'active' : '' }}"
                               href="{{ route('assets') }}" target="_blank">
                     <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                     </span>
                                <span class="menu-title">Assets</span>
                            </a>
                        </div>
                        @php
                            }
                        @endphp
                    </div>
                </div>
            @endif


            @php
                $module = \App\Models\Module::where('name','HR')->with(['childModules.permission'])->first();
                $user = auth()->user();
                $hasPermission = $user->hasPermissionTo($module->name) ||
                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                if($hasPermission){
            @endphp
            @php
                $isHrActive = (
                    request()->routeIs('hr.*') ||
                    request()->is('payroll-hours/report') ||
                    request()->is('Leave-Log') ||
                    request()->is('trainings-and-other-duties') ||
                    request()->is('roster-load-and-publish') ||
                    request()->routeIs('admin.department-postion-sep') ||
                    request()->routeIs('employee.hierarchy')
                );
            @endphp
            <div data-kt-menu-trigger="click"
                 class="menu-item pt-1 menu-accordion pe-1 {{ $isHrActive ? 'here show' : '' }}">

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
                        <a target="_blank"
                           class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('hr.staff.create') ? 'active' : '' }}"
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
                        <a target="_blank"
                           class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('hr.leave-management.index') || request()->routeIs('hr.leave.request') ? 'active' : ''}}"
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
                        $module = \App\Models\Module::where('name','Leave Report')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">
                        <a target="_blank"
                           class="menu-link border border-light pe-2 rounded-0 {{ request()->is('Leave-Log') ? 'active' : ''}}"
                           href="{{ url('/Leave-Log') }}">
            <span class="menu-bullet ms-8">
                <span class="bullet bullet-dot"></span>
            </span>
                            <span class="menu-title">Leave Report</span>
                        </a>
                    </div>
                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Bidding Leave Report')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">
                        <a target="_blank"
                           class="menu-link border border-light pe-2 rounded-0 {{ request()->is('Bidding-Leave-Report') ? 'active' : ''}}"
                           href="{{ url('/Bidding-Leave-Report') }}">
            <span class="menu-bullet ms-8">
                <span class="bullet bullet-dot"></span>
            </span>
                            <span class="menu-title">Bidding Leave Report</span>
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
                        <a target="_blank"
                           class="menu-link border border-light pe-2 rounded-0 {{ request()->is('payroll-hours/report') ? 'active' : '' }}"
                           href="{{ url('/payroll-hours/report') }}">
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


                    @php
                        $module = \App\Models\Module::where('name','Staff Reports')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a target="_blank"
                           class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('hr.staff-reports') ? 'active' : '' }}"
                           href="{{route('hr.staff-reports')}}">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Staff Reports</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp
                    @php
                        $module = \App\Models\Module::where('name','SLA Report')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a target="_blank"
                           class="menu-link border border-light pe-2 rounded-0 {{ request()->is('SLA-Report') ? 'active' : '' }}"
                           href="{{url('SLA-Report')}}">
            <span class="menu-bullet ms-8">
                <span class="bullet bullet-dot"></span>
            </span>
                            <span class="menu-title">SLA Report</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp
                    @php
                        $module = \App\Models\Module::where('name','Staff Roster')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                           href="{{ url('staff-roster') }}">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Staff Roster</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Trainigs And Office Dutie')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a target="_blank"
                           class="menu-link border border-light pe-2 rounded-0 {{ request()->is('trainings-and-other-duties') ? 'active' : '' }}"
                           href="{{ url('trainings-and-other-duties') }}">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Trainings and Other Duties</span>
                        </a>

                    </div>

                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Load And Publish')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a target="_blank"
                           class="menu-link border border-light pe-2 rounded-0 {{ request()->is('roster-load-and-publish') ? 'active' : '' }}"
                           href="{{ url('roster-load-and-publish') }}">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Roster Load and Published </span>
                        </a>

                    </div>

                    @php
                        }
                    @endphp
                    @php
                        $module = \App\Models\Module::where('name','Roster Report')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a target="_blank"
                           class="menu-link border border-light pe-2 rounded-0 {{ request()->is('Roster-Report') ? 'active' : '' }}"
                           href="{{url('Roster-Report')}}">
                    <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                            <span class="menu-title">Roster Report</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp
                    @php
                        $module = \App\Models\Module::where('name','Attendance')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('hr-attendance-report') ? 'active' : '' }}"
                           href="{{ url('hr-attendance-report') }}" target="_blank">
                    <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                            <span class="menu-title">Attendance</span>
                        </a>
                    </div>
                    @php
                        }
                    @endphp


                    @php
                        $module = \App\Models\Module::where('name','Staff Watch')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a target="_blank" class="menu-link border border-light pe-2 rounded-0"
                           href="{{url('/staff-watch')}}">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Staff Watch</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Staff Turnover')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a target="_blank"
                           class="menu-link border border-light pe-2 rounded-0 {{ request()->is('Staff-Turnover') ? 'active' : ''}}"
                           href="{{url('Staff-Turnover')}}">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Staff Turnover</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Upload Staff List')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a target="_blank"
                           class="menu-link border border-light pe-2 rounded-0 {{ request()->is('hr/upload-staff') ? 'active' : ''}}"
                           href="{{ url('/hr/upload-staff') }}">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Upload Staff List</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','HR Settings')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('hr.departments.index') || request()->routeIs('hr.department-positions.index') || request()->routeIs('hr.leave-hierarchy.index') || request()->routeIs('hr.shift.index') || request()->routeIs('admin.department-postion-sep') || request()->routeIs('hr.leave.settings') || request()->routeIs('hr.attendance.settings') || request()->routeIs('hr.gender.settings.index') || request()->routeIs('hr.roster.settings.index') ? 'active' : '' }}"
                           href="{{route('hr.departments.index')}}" target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Settings</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Organisation')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('employee.hierarchy') ? 'active' : '' }}"
                           href="{{url('organisation-hierarchy')}}" target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Organisation</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Leave Type')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0 {{request()->is('leave-type') ? 'active' : '' }}"
                           href="{{url('leave-type')}}" target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Leave Type</span>
                        </a>
                    </div>
                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Public Holiday')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('public-holiday') ? 'active' : '' }}"
                           href="{{url('public-holiday')}}" target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Public Holiday</span>
                        </a>
                    </div>
                    @php
                        }
                    @endphp




                    @php
                        $module = \App\Models\Module::where('name','My Duties')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0  {{ request()->is('My-duties') ? 'active' : ''}}"
                           href="{{url('/My-duties')}}"
                           target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">My duties</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','My Duties Report')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('hr/my-duties') ? 'active' : ''}}"
                           href="{{url('/hr/my-duties')}}"
                           target="_blank">
    <span class="menu-bullet ms-8">
        <span class="bullet bullet-dot"></span>
    </span>
                            <span class="menu-title">My duties Report</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp
                </div>
            </div>


            @php
                }
            @endphp



            @php
                $module = \App\Models\Module::where('name','Operations')->with(['childModules.permission'])->first();
                $user = auth()->user();
                $hasPermission = $user->hasPermissionTo($module->name) ||
                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                if($hasPermission){
                    $isOccParent = request()->routeIs('admin.flight-tracker.flightTrackerHistory') ||
                                     request()->is('occ.*') ||
                                     request()->routeIs('occ.*') ||
                                      request()->is('Otp.*') ||
                                    request()->routeIs('Otp.*') ||
                                     request()->routeIs('Irops.*') ||
                                     request()->routeIs('flights.index') ||
                                     request()->routeIs('admin.license-approval-log') ||
                                     request()->routeIs('admin.licence-approval.index') ||
                                     request()->routeIs('Operations.under-construction3') ||
                                     request()->is('GSE-List') ||
                                     request()->routeIs('admin.flight-type.index') ||
                                     request()->routeIs('admin.admin-flight-number.index') ||
                                     request()->is('admin/upload-delay-codes') ||
                                     request()->is('Delay-codes') ||
                                    request()->is('Otp.*');
            @endphp

            <div data-kt-menu-trigger="click"
                 class="menu-item pt-1 menu-accordion pe-1 {{ $isOccParent ? 'here show' : '' }}">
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
                             style="display: {{ request()->routeIs('Irops.*') ? 'block' : 'none' }};">
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('Irops.under-construction4') ? 'active' : ''}}"
                                   href="{{url('/under-construction4')}}" target="_blank">
                        <span class="menu-bullet ms-8">
                            <span class="bullet bullet-dot"></span>
                        </span>
                                    <span class="menu-title">Delayed Flights Handling</span>
                                </a>
                            </div>
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('Irops.under-construction1') ? 'active' : ''}}"
                                   href="{{url('/under-construction1')}}"
                                   target="_blank">
                        <span class="menu-bullet ms-8">
                            <span class="bullet bullet-dot"></span>
                        </span>
                                    <span class="menu-title">Cancelled Flights Handling</span>
                                </a>
                            </div>
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('Irops.under-construction2') ? 'active' : ''}}"
                                   href="{{url('/under-construction2')}}" target="_blank">
                        <span class="menu-bullet ms-8">
                            <span class="bullet bullet-dot"></span>
                        </span>
                                    <span class="menu-title">Disruption</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    @php
                        $module = \App\Models\Module::where('name','Flight Comms')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('flight.comms') }}"
                           target="_blank">
        <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                            <span class="menu-title">Flight Comms</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp

                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','License Approval')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                            $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('admin.licence-approval.index') ? 'active' : '' }}"
                           href="{{route('admin.licence-approval.index')}}" target="_blank">
                    <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                            <span class="menu-title">Licenses & Approvals</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>
                    <div class="menu-item pt-1">
                        @php
                            $module = \App\Models\Module::where('name','License Approval Log')->with(['childModules.permission'])->first();
                            $user = auth()->user();
                            $hasPermission = $user->hasPermissionTo($module->name) ||
                            $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                            if($hasPermission){
                        @endphp
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('admin.license-approval-log') ? 'active' : '' }}"
                           href="{{ url('/License-Approval-Log') }}" target="_blank">
                    <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                            <span class="menu-title">Licenses & Approvals Log</span>
                        </a>
                        @php
                            }
                        @endphp
                    </div>

                    @php
                        $module = \App\Models\Module::where('name','Monthly Statics')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('occ.monthlystatics') ? 'active' : '' }}"
                           href="{{url('Monthly-Statics')}}"
                           target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Monthly Statistics</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Operation Flight List')->with(['childModules.permission'])->first();
                        if(!empty($module)) {
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0" href="#" target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">Operation Flight List</span>
                        </a>

                    </div>
                    @php
                        }}
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Ops Report')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('occ.opsreport') ? 'active' : '' }}"
                           href="{{url('OPS-report')}}"
                           target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">OPS Report</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Pax Report')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('occ.pax-report') ? 'active' : '' }}"
                           href="{{url('Pax-report')}}"
                           target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">PAX Report</span>

                        </a>
                    </div>
                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Pax Detailed Report')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('occ.pax-detailed-report') ? 'active' : '' }}"
                           href="{{url('Pax-detailed-report')}}"
                           target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">PAX-Detailed Report</span>
                        </a>

                    </div>
                    @php
                        }
                    @endphp

                    @php
                        $module = \App\Models\Module::where('name','Pax Transfer Report')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('occ.pax-transfer-report') ? 'active' : '' }}"
                           href="{{url('Pax-transfer-report')}}"
                           target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">PAX-Transfer Report</span>
                        </a>
                    </div>
                    @php
                        }
                    @endphp
                    @php
                        $module = \App\Models\Module::where('name','Pts Report')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">

                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('occ.PTS-report') ? 'active' : '' }}"
                           href="{{url('/occ/pts-report')}}"
                           target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                            <span class="menu-title">PTS Report</span>
                        </a>
                    </div>
                    @php
                        }
                    @endphp
                    {{-- GSE Submenu --}}
                    <div data-kt-menu-trigger="click"
                         class="menu-item pt-1 menu-accordion {{request()->routeIs('Operations.under-construction3') || request()->is('GSE-List') ? 'here show' : '' }}">
            <span class="menu-link border border-light pe-2 rounded-0">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title"> Ground Support Equipment</span>
                <span class="menu-arrow"></span>
            </span>
                        <div class="menu-sub menu-sub-accordion innerMenu menu-active-bg"
                             style="display: {{request()->routeIs('Operations.under-construction3') || request()->is('GSE-List')  ? 'block' : 'none' }};">

                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('Operations.under-construction3') ? 'active' : ''}}"
                                   href="{{url('/under-construction3')}}"
                                   target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                                    <span class="menu-title">GSE Watch</span>
                                </a>
                            </div>

                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('GSE-List') ? 'active' : ''}}"
                                   href="{{url('/GSE-List')}}"
                                   target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                                    <span class="menu-title">GSE List</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- OCC --}}


                    @php
                        $module = \App\Models\Module::where('name','OCC')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                         $isOccActiveParent = request()->routeIs('admin.flight-tracker.flightTrackerHistory') ||
                                                      request()->is('occ.*') ||
                                                      request()->routeIs('occ.*') ||
                                                    request()->is('Otp.*') ||
                                                      request()->routeIs('admin.flight-type.index') ||
                                                      request()->routeIs('admin.admin-flight-number.index') ||
                                                      request()->routeIs('flights.index') ||
                                                      request()->is('Delay-codes') ||
                                                      request()->is('admin/upload-delay-codes');
                    @endphp
                    <div data-kt-menu-trigger="click"
                         class="menu-item pt-1 menu-accordion {{ $isOccActiveParent ? 'here show' : '' }}">
       <span class="menu-link border border-light pe-2 rounded-0">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">OCC</span>
                <span class="menu-arrow"></span>
         </span>

                        <div class="menu-sub menu-sub-accordion innerMenu menu-active-bg"
                             style="display: {{$isOccActiveParent ? 'block' : 'none' }};">

                            @php
                                $module = \App\Models\Module::where('name','Flight Schedule')->with(['childModules.permission'])->first();
                                $user = auth()->user();
                                $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                if($hasPermission){
                            @endphp
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('occ.flightSchedule') ? 'active' : '' }}"
                                   href="{{route('occ.flightSchedule')}}"
                                   target="_blank">
                    <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                                    <span class="menu-title">Flight Schedule</span>
                                </a>
                            </div>
                            @php
                                }
                            @endphp

                            @php
                                $module = \App\Models\Module::where('name','Delay Codes')->with(['childModules.permission'])->first();
                                $user = auth()->user();
                                $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                if($hasPermission){
                            @endphp
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('Delay-codes') ? 'active' : '' }}"
                                // <a
                                    class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('comments') ? 'active' : '' }}"
                                    href="{{url('Delay-codes')}}"
                                    target="_blank">
                        <span class="menu-bullet ms-8">
                            <span class="bullet bullet-dot"></span>
                        </span>
                                    <span class="menu-title">Delay Codes</span>
                                </a>
                            </div>
                            @php
                                }
                            @endphp
                            @php
                                $module = \App\Models\Module::where('name','Upload Delay Codes')->with(['childModules.permission'])->first();
                                $user = auth()->user();
                                $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                if($hasPermission){
                            @endphp
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('admin/upload-delay-codes') ? 'active' : '' }}"
                                   href="{{url('/admin/upload-delay-codes')}}"
                                   target="_blank">
                        <span class="menu-bullet ms-8">
                            <span class="bullet bullet-dot"></span>
                        </span>
                                    <span class="menu-title">Upload Delay Codes</span>
                                </a>
                            </div>
                            @php
                                }
                            @endphp
                            @php
                                $module = \App\Models\Module::where('name','Flight Type')->with(['childModules.permission'])->first();
                                $user = auth()->user();
                                $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                if($hasPermission){
                            @endphp
                            <div class="menu-item pt-1">

                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('admin.flight-type.index') ? 'active' : '' }}"
                                   href="{{ route('admin.flight-type.index') }}" target="_blank">
                    <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                                    <span class="menu-title">Flight Type</span>
                                </a>

                            </div>
                            @php
                                }
                            @endphp

                            @php
                                $module = \App\Models\Module::where('name','Flight Numbers')->with(['childModules.permission'])->first();
                                $user = auth()->user();
                                $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                if($hasPermission){
                            @endphp
                            <div class="menu-item pt-1">

                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('admin.admin-flight-number.index') ? 'active' : '' }}"
                                   href="{{ route('admin.admin-flight-number.index') }}" target="_blank">
                    <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                                    <span class="menu-title">Flight Numbers</span>
                                </a>
                            </div>
                            @php
                                }
                            @endphp
                            @php
                                $module = \App\Models\Module::where('name','Flight')->with(['childModules.permission'])->first();
                                $user = auth()->user();
                                $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                if($hasPermission){
                            @endphp
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('flights.index') ? 'active' : '' }}"
                                   href="{{ route('flights.index') }}"
                                   target="_blank">
                    <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                    </span>
                                    <span class="menu-title">Flights</span>
                                </a>
                            </div>
                            @php
                                }
                            @endphp
                            @php
                                $module = \App\Models\Module::where('name','Upload Schedule')->with(['childModules.permission'])->first();
                                $user = auth()->user();
                                $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                if($hasPermission){
                            @endphp

                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('occ.uploadFlightSchedule') ? 'active' : '' }}"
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

                            @php
                                $module = \App\Models\Module::where('name','Flight Tracker')->with(['childModules.permission'])->first();
                                $user = auth()->user();
                                $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                if($hasPermission){
                            @endphp
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('occ.flight-tracker.index', 'admin.flight-tracker.flightTrackerHistory') ? 'active' : '' }}"
                                   href="{{route('occ.flight-tracker.index')}}" target="_blank">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                                    <span class="menu-title">Flight Tracker</span>
                                </a>
                            </div>
                            @php
                                }
                            @endphp
                            @php
                                $module = \App\Models\Module::where('name','Flight Watch')->with(['childModules.permission'])->first();
                                $user = auth()->user();
                                $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                if($hasPermission){
                            @endphp
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('flight-watch') ? 'active' : '' }}"
                                   href="{{ route('flight-watch') }}"
                                   target="_blank">
                <span class="menu-icon  ms-6 me-0 {{ request()->routeIs('flight-watch') ? 'active' : '' }}">
                    <span class="bullet bullet-dot "></span>
                </span>
                                    <span class="menu-title">Flight Watch</span>
                                </a>
                            </div>
                            @php
                                }
                            @endphp

                            @php
                                $module = \App\Models\Module::where('name','Turnaround Watch')->with(['childModules.permission'])->first();
                                $user = auth()->user();
                                $hasPermission = $user->hasPermissionTo($module->name) ||
                                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                if($hasPermission){
                            @endphp
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('turnaround-watch') ? 'active' : '' }}"
                                   href="{{ route('turnaround-watch') }}"
                                   target="_blank">
                <span class="menu-icon  ms-6 me-0">
                    <span class="bullet bullet-dot "></span>
                </span>
                                    <span class="menu-title">Turnaround Watch</span>
                                </a>
                            </div>
                            @php
                                }
                            @endphp

                        </div>
                    </div>

                    @php
                        }
                    @endphp

                    {{-- OTP Submenu --}}
                    @php
                        $module = \App\Models\Module::where('name','Otp')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                            $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                $isActiveParent =   request()->routeIs('Otp.by-station') ||
                                                      request()->is('otp-network-report');
                        if ($hasPermission) {
                    @endphp
                    <div data-kt-menu-trigger="click"
                         class="menu-item pt-1 menu-accordion {{ $isActiveParent ? 'here show' : '' }}">
            <span class="menu-link border border-light pe-2 rounded-0">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">On Time Performance (OTP)</span>
                <span class="menu-arrow"></span>
            </span>
                        <div class="menu-sub menu-sub-accordion innerMenu menu-active-bg"
                             style="display: {{ $isActiveParent ? 'block' : 'none' }};">

                            {{-- By Station --}}
                            @php
                                $module = \App\Models\Module::where('name','By Station')->with(['childModules.permission'])->first();
                                $user = auth()->user();
                                $hasPermission = $user->hasPermissionTo($module->name) ||
                                    $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                if ($hasPermission) {
                            @endphp
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('Otp.by-station') ? 'active' : '' }}"
                                   href="{{ url('by-station-report') }}" target="_blank">
                        <span class="menu-bullet ms-8">
                            <span class="bullet bullet-dot"></span>
                        </span>
                                    <span class="menu-title">OTP Report</span>
                                </a>
                            </div>
                            @php
                                }
                            @endphp

                            @php
                                $module = \App\Models\Module::where('name','Networks')->with(['childModules.permission'])->first();

                                $user = auth()->user();
                                $hasPermission = $user->hasPermissionTo($module->name) ||
                                    $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                if ($hasPermission) {
                            @endphp
                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('otp-network-report') ? 'active' : ''}}"
                                   href="{{ url('otp-network-report') }}" target="_blank">
                        <span class="menu-bullet ms-8">
                            <span class="bullet bullet-dot"></span>
                        </span>
                                    <span class="menu-title">OTP Analysis</span>
                                </a>
                            </div>
                            @php
                                }
                            @endphp
                        </div>
                    </div>
                    @php
                        }
                    @endphp
                    @php
                        $isActiveParent =   request()->routeIs('occ.Scm-report') ||
                                              request()->routeIs('occ.Uld-report');
                    @endphp
                    <div data-kt-menu-trigger="click" class="menu-item pt-1 menu-accordion">
            <span class="menu-link border border-light pe-2 rounded-0">
                <span class="menu-bullet ms-8">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">ULD Management</span>
                <span class="menu-arrow"></span>
            </span>
                        <div class="menu-sub menu-sub-accordion innerMenu menu-active-bg" kt-hidden-height="209"
                             style="display: {{ $isActiveParent ? 'block' : 'none' }};">

                            <div class="menu-item pt-1">
                                @php
                                    $module = \App\Models\Module::where('name','Scm Report')->with(['childModules.permission'])->first();
                                    $user = auth()->user();
                                    $hasPermission = $user->hasPermissionTo($module->name) ||
                                    $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                                    if($hasPermission){
                                @endphp
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('occ.Scm-report') ? 'active' : '' }}"
                                   href="{{url('Scm-report')}}"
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
                                <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('occ.Uld-report') ? 'active' : '' }}"
                                   href="{{url('Uld-report')}}"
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


                </div>
            </div>
            @php
                }
            @endphp



            {{-- @php
            $module = \App\Models\Module::where('name','System Security')->with(['childModules.permission'])->first();
            $user = auth()->user();
            $hasPermission = $user->hasPermissionTo($module->name) ||
            $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
            if($hasPermission){
            @endphp
            <div data-kt-menu-trigger="click" class="menu-item pt-1 menu-accordion pe-1 {{request()->routeIs('Security.*') || request()->routeIs('System-Control.*') || request()->routeIs('settings.*') ? 'here show' : '' }}">
                <span class="menu-link border border-light pe-2 rounded-0">
                    <span class="menu-icon">
                        <i class="fa fa-lg fa-fw fa-solid fa-shield-halved"></i>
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
                           style="display: {{ request()->routeIs('System-Control.*') ? 'block' : 'none' }};">

                            <div class="menu-item pt-1">
                                <a class="menu-link border border-light pe-2 rounded-0  {{ request()->routeIs('System-Control.under-construction6') ? 'active' : ''}}"
                                    href="{{url('/under-construction6')}}" target="_blank">
                                    <span class="menu-bullet ms-8">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">System Access</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('settings.security-dashboard.index') ? 'active' : ''}}"
                         href="{{route('settings.security-dashboard.index')}}"
                            target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Security Dashboard</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('settings.live-traffic') ? 'active' : ''}}"
                        href="{{url('live-traffic')}}"
                            target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Live Traffic</span>
                        </a>
                    </div>
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->routeIs('settings.login-history') ? 'active' : ''}}"
                         href="{{url('login-history')}}"
                            target="_blank">
                            <span class="menu-bullet ms-8">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Login History</span>
                        </a>
                    </div>
                </div>
            </div>

            @php
            }
            @endphp --}}
            @php
                        $module = \App\Models\Module::where('name','Safety & Security')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
            <div data-kt-menu-trigger="click"
                 class="menu-item pt-1 menu-accordion pe-1 {{request()->is('Safety*') ? 'here show' : '' }}">
    <span class="menu-link border border-light pe-2 rounded-0">
        <span class="menu-icon">
            <i class="fa fa-lg fa-fw fa-solid fa-shield-halved"></i>
        </span>
        <span class="menu-title">Safety & Security</span>
        <span class="menu-arrow"></span>
    </span>
                <div class="menu-sub menu-sub-accordion">
                    @php
                        $module = \App\Models\Module::where('name','Safety Security')->with(['childModules.permission'])->first();
                        $user = auth()->user();
                        $hasPermission = $user->hasPermissionTo($module->name) ||
                        $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                        if($hasPermission){
                    @endphp
                    <div class="menu-item pt-1">
                        <a class="menu-link border border-light pe-2 rounded-0 {{ request()->is('Safety*') ? 'active' : '' }}"
                           href="{{ url('Safety') }}" target="_blank">
                     <span class="menu-bullet ms-8">
                        <span class="bullet bullet-dot"></span>
                     </span>
                            <span class="menu-title">Safety & Security</span>
                        </a>
                    </div>
                    @php
                        }
                    @endphp
                </div>
            </div>
             @php
                        }
                    @endphp
            @canany(['Flight Comms', 'Flight Tracker', 'Flight Watch', 'Turnaround Watch', 'Staff Watch', 'My Duties','Staff Planning'])
                <div class="menu-item pt-1 pe-1 pt-5">
                    <div class="menu-content border-bottom border-light">
                        <span class="menu-heading fw-bold text-uppercase fs-7">Quick Links</span>
                    </div>
                </div>
            @endcanany


            @php
                $module = \App\Models\Module::where('name','Flight Comms')->with(['childModules.permission'])->first();
                $user = auth()->user();
                $hasPermission = $user->hasPermissionTo($module->name) ||
                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                if($hasPermission){
            @endphp
            <div class="menu-item pt-1 pe-1">

                <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('flight.comms') }}"
                   target="_blank">
        <span class="menu-icon">
            <i class="fa fa-lg fa-fw fa fa-envelope"></i>
        </span>
                    <span class="menu-title">Flight Comms</span>
                </a>

            </div>
            @php
                }
            @endphp

            @php
                $module = \App\Models\Module::where('name','Flight Tracker')->with(['childModules.permission'])->first();
                $user = auth()->user();
                $hasPermission = $user->hasPermissionTo($module->name) ||
                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                if($hasPermission){
            @endphp
            <div class="menu-item pt-1 pe-1">

                <a class="menu-link border border-light pe-2 rounded-0" href="{{route('occ.flight-tracker.index')}}"
                   target="_blank">
        <span class="menu-icon">
            <i class="fa fa-lg fa-fw fa fa-globe"></i>
        </span>
                    <span class="menu-title">Flight Tracker</span>
                </a>
            </div>
            @php
                }
            @endphp

            @php
                $module = \App\Models\Module::where('name','Flight Watch')->with(['childModules.permission'])->first();
                $user = auth()->user();
                $hasPermission = $user->hasPermissionTo($module->name) ||
                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                if($hasPermission){
            @endphp
            <div class="menu-item pt-1 pe-1">

                <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('flight-watch') }}"
                   target="_blank">
        <span class="menu-icon  {{ request()->routeIs('flight-watch') ? 'active' : '' }}">
            <i class="fa fa-lg fa-fw fa fa-plane"></i>
        </span>
                    <span class="menu-title">Flight Watch</span>
                </a>

            </div>
            @php
                }
            @endphp

            @php
                $module = \App\Models\Module::where('name','Turnaround Watch')->with(['childModules.permission'])->first();
                $user = auth()->user();
                $hasPermission = $user->hasPermissionTo($module->name) ||
                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                if($hasPermission){
            @endphp
            <div class="menu-item pt-1 pe-1">

                <a class="menu-link border border-light pe-2 rounded-0" href="{{ route('turnaround-watch') }}"
                   target="_blank">
        <span class="menu-icon ">
            <i class="fa fa-lg fa-fw fa fa-plane-arrival"></i>
        </span>
                    <span class="menu-title">Turnaround Watch</span>
                </a>

            </div>
            @php
                }
            @endphp

            @php
                $module = \App\Models\Module::where('name','Staff Watch')->with(['childModules.permission'])->first();
                $user = auth()->user();
                $hasPermission = $user->hasPermissionTo($module->name) ||
                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                if($hasPermission){
            @endphp
            <div class="menu-item pt-1 pe-1">

                <a class="menu-link border border-light pe-2 rounded-0" href="{{url('/staff-watch')}}" target="_blank">
        <span class="menu-icon">
            <i class="fa fa-lg fa-fw fa fa-user-check"></i>
        </span>
                    <span class="menu-title">Staff Watch</span>
                </a>

            </div>
            @php
                }
            @endphp

            @php
                $module = \App\Models\Module::where('name','Staff Planning')->with(['childModules.permission'])->first();
                $user = auth()->user();
                $hasPermission = $user->hasPermissionTo($module->name) ||
                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                if($hasPermission){
            @endphp
            <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0" href="{{url('/staff-planning')}}"
                   target="_blank">
        <span class="menu-icon">
            <i class="fa fa-lg fa-fw fa fa-user-check"></i>
        </span>
                    <span class="menu-title">Staff-Planning</span>
                </a>
            </div>
            @php
                }
            @endphp
            @php
                $module = \App\Models\Module::where('name','My Duties')->with(['childModules.permission'])->first();
                $user = auth()->user();
                $hasPermission = $user->hasPermissionTo($module->name) ||
                $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
                if($hasPermission){
            @endphp
            <div class="menu-item pt-1 pe-1">
                <a class="menu-link border border-light pe-2 rounded-0" href="{{url('/My-duties')}}" target="_blank">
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
