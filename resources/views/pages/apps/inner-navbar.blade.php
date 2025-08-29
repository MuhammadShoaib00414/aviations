<link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
<div class="d-flex align-items-start">
    <div aria-label="Breadcrumb" class="steps rounded">
        <ul class="d-flex mb-0 list-style-none ps-0">
            <li><a href="#">HR</a></li>
            <li><a href="/departments" aria-current="page">Settings</a></li>

            @if (Request::is('leave-hierarchy*'))
                <li><a href="{{ url('leave-hierarchy') }}" class="w-200px">Leave Hierarchy</a></li>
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
            @if (Request::is('Leave-Setting*'))
                <li><a href="{{ url('Leave-Setting') }}"> Leave Setting</a></li>
            @endif
            @if (Request::is('Attendance-Setting*'))
                <li><a href="{{ url('Attendance-Setting') }}" class="w-225px"> Attendance Setting</a></li>
            @endif
            @if (Request::is('Gender-Setting*'))
                <li><a href="{{ url('Gender-Setting') }}" class="w-200px"> Gender Setting</a></li>
            @endif
            @if (Request::is('Roster-Setting*'))
                <li><a href="{{ url('Roster-Setting') }}" class="w-200px"> Roster Setting</a></li>
            @endif
            {{-- @if (Request::is('Device-registration*'))
                <li><a href="{{ url('Device-registration') }}" class="w-175px"> Device Registration</a></li>
            @endif --}}

        </ul>
    </div>
</div>
<div class="navigation mt-1">
    <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
        @can('Department View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab me-3 text-dark rounded border-0
                {{ Request::is('departments') ? 'active' : '' }}"
                    href="{{ url('departments') }}">
                    Department
                </a>
            </li>
        @endcan
        @can('Departments Organization View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab me-3 text-dark rounded border-0 {{ Request::is('organisation-hierarchy') ? 'active' : '' }}"
                    href="{{ url('organisation-hierarchy') }}">
                    Organization
                </a>
            </li>
        @endcan
        @can('Positions View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab me-3 text-dark rounded border-0 {{ Request::is('department-positions') ? 'active' : '' }}"
                    href="{{ url('department-positions') }}">
                    Positions
                </a>
            </li>
        @endcan
        @can('Leave Hierarchy View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab me-3 text-dark rounded border-0 {{ Request::is('leave-hierarchy') ? 'active' : '' }}"
                    href="{{ url('leave-hierarchy') }}">
                    Leave Hierarchy
                </a>
            </li>
        @endcan
        @can('Leave Type View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab me-3 text-dark rounded border-0 {{ Request::is('leave-type') ? 'active' : '' }}"
                    href="{{ url('leave-type') }}">
                    Leave Type
                </a>
            </li>
        @endcan
        @can('Public Holiday View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab me-3 text-dark rounded border-0 {{ Request::is('public-holiday') ? 'active' : '' }}"
                    href="{{ url('public-holiday') }}">
                    Public Holiday
                </a>
            </li>
        @endcan
        @can('Shifts View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab me-3 text-dark rounded border-0 {{ Request::is('Shifts') ? 'active' : '' }}"
                    href="{{ url('Shifts') }}">
                    Shifts
                </a>
            </li>
        @endcan
        @can('Leave Setting View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab me-3 text-dark rounded border-0
              {{ Request::is('Leave-Setting') ? 'active' : '' }}"
                    href="{{ url('Leave-Setting') }}">
                    Leave Setting
                </a>
            </li>
        @endcan
        @can('Attendance Setting View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab me-3 text-dark rounded border-0
              {{ Request::is('Attendance-Setting') ? 'active' : '' }}"
                    href="{{ url('Attendance-Setting') }}">
                    Attendance Setting
                </a>
            </li>
        @endcan
        @can('Gender Setting View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab me-3 text-dark rounded border-0
              {{ Request::is('Gender-Setting') ? 'active' : '' }}"
                    href="{{ url('Gender-Setting') }}">
                    Gender Setting
                </a>
            </li>
        @endcan
        {{-- @can('Roster Setting View') --}}
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab me-3 text-dark rounded border-0
              {{ Request::is('Roster-Setting') ? 'active' : '' }}"
                    href="{{ url('Roster-Setting') }}">
                    Roster Setting
                </a>
            </li>
        {{-- @endcan --}}
    </ul>
</div>
