<x-default-layout>
    @section('title')
        Airports
    @endsection
    @section('breadcrumbs')
        {{ Breadcrumbs::render('airports') }}
    @endsection
    <div class="card">
        <div class="card-body">
            <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x fs-6">
                <li class="nav-item">
                    <a class="nav-link active btn btn-active-light btn-active-color-dark fw-bold" data-bs-toggle="tab" href="#kt_tab_handling_airports">Handling Airports</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-active-light btn-active-color-dark fw-bold" data-bs-toggle="tab" id="stafflocations" href="#kt_tab_staff_locations">Staff Locations</a>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="kt_tab_handling_airports" role="tabpanel">
                    @include('pages.apps.airport.partials.handling_airports')
                </div>
                <div class="tab-pane fade" id="kt_tab_staff_locations" role="tabpanel">
                    @include('pages.apps.airport.partials.staff_locations')
                </div>
            </div>
        </div>
    </div>
</x-default-layout>
