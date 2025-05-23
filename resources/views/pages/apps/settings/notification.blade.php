<ul class="nav nav-tabs nav-line-tabs ps-5" role="tablist">
    @can('Airline Operator')
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="true" href="#LeaveTab" data-bs-toggle="tab"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
                tabindex="-1"> Airline/Operators
                <span class="underline"></span>
            </a>
        </li>
    @endCan
    @can('Airline Info')
        <li class="nav-item-inner ms-3" role="presentation">
            <a role="tab" aria-selected="false" href="#libraryTab" data-bs-toggle="tab" id="airline_info"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">Airline
                Info
                <span class="underline"></span>
            </a>
        </li>
    @endCan
    @can('Airline Service')
        <li class="nav-item-inner ms-3" role="presentation">
            <a role="tab" aria-selected="false" href="#licenseTab" data-bs-toggle="tab" id="airline_service"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
                Airline Services
                <span class="underline"></span>
            </a>
        </li>
    @endCan
    @can('Airline Handling Airport')
        <li class="nav-item-inner ms-3" role="presentation">
            <a role="tab" aria-selected="false" href="#flightsTab" data-bs-toggle="tab" id="airline_handling_airports"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
                Airline Handling Airports
                <span class="underline"></span>
            </a>
        </li>
    @endCan
</ul>
<div class="tab-content mb-2">
    <div class="tab-pane fade show active" id="LeaveTab" role="tabpanel">
       @include('pages.apps.settings.partials.airline.LeavePage')
    </div>
    <div class="tab-pane fade" id="libraryTab" role="tabpanel">
       @include('pages.apps.settings.partials.airline.libraryPage')
    </div>
    <div class="tab-pane fade" id="licenseTab" role="tabpanel">
       @include('pages.apps.settings.partials.airline.licensePage')
    </div>
    <div class="tab-pane fade" id="flightsTab" role="tabpanel">
       @include('pages.apps.settings.partials.airline.flightsPage')
    </div>
</div>
