<x-default-layout>
    {{-- Include Styles --}}
    @include('pages.apps.aircraft-cargo.partials._styles')

    <div class="card-body p-4">
        {{-- Main Navigation Tabs --}}
        <ul class="nav nav-tabs nav-line-tabs" role="tablist">
            <li class="nav-item-inner me-3" role="presentation">
                <a role="tab" aria-selected="true" href="#homeTab" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-3 text-dark rounded border-0 active"
                    tabindex="-1"> Home
                </a>
            </li>
            <li class="nav-item-inner me-3" role="presentation">
                <a role="tab" aria-selected="false" href="#LIR" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-3 text-dark rounded border-0"
                    tabindex="-1"> LIR
                </a>
            </li>
        </ul>

        {{-- Tab Content --}}
        <div class="tab-content mt-4">
            {{-- Home Tab: Seat Map --}}
            @include('pages.apps.aircraft-cargo.partials._home_tab')

            {{-- LIR Tab: Cargo Visualization --}}
            <div class="tab-pane fade" id="LIR" role="tabpanel" aria-labelledby="flightsTab-tab">
                {{-- Flight Selector --}}
                @include('pages.apps.aircraft-cargo.partials._flight_selector')

                {{-- Weight Summary & Cargo Legend --}}
                @include('pages.apps.aircraft-cargo.partials._weight_summary')

                {{-- Message Tabs (List, CPM, LDM, UCM) --}}
                @include('pages.apps.aircraft-cargo.partials._message_tabs')
            </div>
        </div>
    </div>

    {{-- Cabin Details Modal --}}
    @include('pages.apps.aircraft-cargo.partials._cabin_details_modal')

    {{-- Scripts --}}
    @include('pages.apps.aircraft-cargo.partials._scripts')
</x-default-layout>
