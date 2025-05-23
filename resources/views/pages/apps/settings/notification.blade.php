<ul class="nav nav-tabs nav-line-tabs ps-5" role="tablist">
    {{-- @can('Leave Notification') --}}
    <li class="nav-item-inner" role="presentation">
        <a role="tab" aria-selected="true" href="#LeaveTab" data-bs-toggle="tab"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
            tabindex="-1"> Leave
            <span class="underline"></span>
        </a>
    </li>
    {{-- @endCan --}}
    {{-- @can('Library Notification') --}}
    <li class="nav-item-inner ms-3" role="presentation">
        <a role="tab" aria-selected="false" href="#libraryTab" data-bs-toggle="tab" id="airline_info"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
            Library
            <span class="underline"></span>
        </a>
    </li>
    {{-- @endCan --}}
    {{-- @can('License Notification') --}}
    <li class="nav-item-inner ms-3" role="presentation">
        <a role="tab" aria-selected="false" href="#licenseTab" data-bs-toggle="tab" id="airline_service"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
            License
            <span class="underline"></span>
        </a>
    </li>
    {{-- @endCan --}}
    {{-- @can('Flights Notification') --}}
    <li class="nav-item-inner ms-3" role="presentation">
        <a role="tab" aria-selected="false" href="#flightsTab" data-bs-toggle="tab" id="airline_handling_airports"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
            Flights
            <span class="underline"></span>
        </a>
    </li>
    {{-- @endCan --}}
</ul>
<div class="tab-content mb-2">
    <div class="tab-pane fade show active" id="LeaveTab" role="tabpanel">
        @include('pages.apps.settings.partials.LeavePage')
    </div>
    <div class="tab-pane fade" id="libraryTab" role="tabpanel">
        @include('pages.apps.settings.partials.libraryPage')
    </div>
    <div class="tab-pane fade" id="licenseTab" role="tabpanel">
        @include('pages.apps.settings.partials.licensePage')
    </div>
    <div class="tab-pane fade" id="flightsTab" role="tabpanel">
        @include('pages.apps.settings.partials.flightsPage')
    </div>
</div>
