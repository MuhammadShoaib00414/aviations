<x-default-layout>
    @section('title')
        Airports
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Airport</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active" data-bs-toggle="tab" href="#kt_tab_handling_airports" aria-selected="true" role="tab"
                tabindex="-1">Handling Airports</button>
        </li>
        
        <li class="nav-item-inner px-0" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 kt_tab_handling_airlines px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0" data-bs-toggle="tab" href="#kt_tab_handling_airlines" id="handlingAirlines" aria-selected="false" role="tab" tabindex="-1">Handling Airlines</button>
        </li>

        <li class="nav-item-inner px-0" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"data-bs-toggle="tab" href="#kt_tab_staff_locations" aria-selected="false" role="tab" tabindex="-1">Staff Locations</button>
        </li>

        <li class="nav-item-inner px-0" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0" data-bs-toggle="tab" href="#kt_tab_all_airports" id="allAirportTab" aria-selected="false" role="tab" tabindex="-1">All Airports</button>
        </li>
    </ul>

    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="kt_tab_handling_airports" role="tabpanel">
            @include('pages.apps.airport.partials.handling_airports')
        </div>

        <div class="tab-pane fade" id="kt_tab_handling_airlines" role="tabpanel">

            <div class="d-flex justify-content-end" >
                <div class="form-check form-switch d-flex align-items-center" style="position: absolute;top: 185px;">
                    <label class="form-check-label fw-medium" for="ahaSwitch" style="color: var(--bs-body-color); margin-right: 55px;">
                        Edit Airline Handling Airport
                    </label>
                    <input class="form-check-input" style="margin-bottom: 7px;" type="checkbox" role="switch" id="ahaSwitch">
                </div>
            </div>

            <div id="viewAHA">
                @include('pages.apps.airport.partials.handling_airlines')
            </div>
            <div id="editAHA" style="display: none;">
                @include('pages.apps.airport.partials.edit_handling_airlines')
            </div>
            {{-- 
            @include('pages.apps.airport.partials.handling_airlines')
            --}}
        </div>

        <div class="tab-pane fade" id="kt_tab_staff_locations" role="tabpanel">
            @include('pages.apps.airport.partials.staff_locations')
        </div>

        <div class="tab-pane fade" id="kt_tab_all_airports" role="tabpanel">
            @include('pages.apps.airport.partials.all_airports')
        </div>
    </div>

    @push('scripts')
<script>

    $(document).on('change','#ahaSwitch',function(){
        if($(this).is(':checked')) {
            edit_airline_handling_airports();
            $("#edit_airline_handling_airports").click();
            $("#viewAHA").css('display','none');
            $('#editAHA').css('display','block');
        } else {
            airline_handling_airports();
            $("#editAHA").css('display','none');
            $('#viewAHA').css('display','block');
        } 
    })
</script>
@endpush
</x-default-layout>
