<div class="card sticky-top" style="top:30px">
    <div class="list-group list-group-flush" id="useradd-sidenav">

        @can('Manage Branch')
            <a href="{{ route('hr.location.index') }}"
                class="list-group-item list-group-item-action border-0 {{ request()->is('location*') ? 'active' : '' }}">{{ __('Location') }}
                <div class="float-end"><i class="ti ti-chevron-right"></i></div>
            </a>
        @endcan

        @can('Manage Branch')
            <a href="{{ route('hr.companies.index') }}"
                class="list-group-item list-group-item-action border-0 {{ request()->is('companies*') ? 'active' : '' }}">{{ __('Company') }}
                <div class="float-end"><i class="ti ti-chevron-right"></i></div>
            </a>
        @endcan

        @can('Manage Department')
            <a href="{{ route('hr.department.index') }}"
                class="list-group-item list-group-item-action border-0 {{ request()->is('department*') ? 'active' : '' }}">{{ __('Department') }}
                <div class="float-end"><i class="ti ti-chevron-right"></i></div>
            </a>
        @endcan

        @can('Manage Designation')
            <a href="{{ route('hr.designation.index') }}"
                class="list-group-item list-group-item-action border-0 {{ request()->is('designation*') ? 'active' : '' }}">{{ __('Designation') }}
                <div class="float-end"><i class="ti ti-chevron-right"></i></div>
            </a>
        @endcan

        @can('Manage Branch')
            <a href="{{ route('hr.working-hours.index') }}"
                class="list-group-item list-group-item-action border-0 {{ request()->is('working-hours*') ? 'active' : '' }}">{{ __('Working Hours') }}
                <div class="float-end"><i class="ti ti-chevron-right"></i></div>
            </a>
        @endcan

        @can('Manage Leave Type')
        <a href="{{ route('hr.leavetype.index') }}"
            class="list-group-item list-group-item-action border-0 {{ Request::route()->getName() == 'leavetype.index' ? 'active' : '' }}">{{ __('Leave Type') }}
            <div class="float-end"><i class="ti ti-chevron-right"></i></div>
        </a>
        @endcan

    </div>
</div>
