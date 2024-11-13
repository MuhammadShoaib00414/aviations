<link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
<div class="d-flex align-items-start">
    <div aria-label="Breadcrumb" class="steps rounded">
        <ul class="d-flex mb-0 list-style-none ps-0">
            <li><a href="#">HR</a></li>
            <li><a href="/departments" aria-current="page">Department</a></li>

            @if (Request::is('leave-hierarchy*'))
                <li><a href="{{ url('leave-hierarchy') }}">Leave Hierarchy</a></li>
            @endif
            @if (Request::is('department-organisation*'))
                <li><a href="{{ url('department-organisation') }}">Organisation</a></li>
            @endif
            @if (Request::is('department-positions*'))
                <li><a href="{{ url('department-positions') }}"> Positions</a></li>
            @endif
            @if (Request::is('leave-type*'))
                <li><a href="{{ url('leave-type') }}"> Leave Type</a></li>
            @endif
            @if (Request::is('public-holiday*'))
                <li><a href="{{ url('public-holiday') }}"> Public holiday</a></li>
            @endif
            @if (Request::is('Shifts*'))
                <li><a href="{{ url('Shifts') }}"> Shifts</a></li>
            @endif
            @if (Request::is('Device-registration*'))
                <li><a href="{{ url('Device-registration') }}" class="w-175px"> Device Registration</a></li>
            @endif

        </ul>
    </div>
</div>
<div class="navigation mt-1">
<ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
        @can('Department View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0
                {{ Request::is('departments') ? 'active' : '' }}"
                   href="{{ url('departments') }}">
                    Department
                </a>
            </li>
        @endcan
        @can('Organization View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                   href="{{ url('department-organisation') }}">
                    Organization
                </a>
            </li>
        @endcan
        @can('Positions View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                   href="{{ url('department-positions') }}">
                    Positions
                </a>
            </li>
        @endcan
        @can('Leave Hierarchy View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                   href="{{ url('leave-hierarchy') }}">
                    Leave Hierarchy
                </a>
            </li>
        @endcan
        @can('Leave Type View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                   href="{{ url('leave-type') }}">
                    Leave Type
                </a>
            </li>
        @endcan
        @can('Departments Public Holiday View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                   href="{{ url('public-holiday') }}">
                    Public Holiday
                </a>
            </li>
        @endcan
        @can('Departments Shifts View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                   href="{{ url('Shifts') }}">
                    Shifts
                </a>
            </li>
        @endcan
            @can('Device Registration')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                   href="{{ url('Device-registration') }}">
                    Device Registration
                </a>
            </li>
            @endcan
        </ul>
</div>
