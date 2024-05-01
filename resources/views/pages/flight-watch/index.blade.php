<x-fullscreen-layout>
    @section('title')
        Flight Watch
    @endsection
    
    @section('breadcrumbs')
        {{ Breadcrumbs::render('flight-watch') }}
    @endsection
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 mb-md-5 mb-xl-12 clearfix">
            <div class="card">
                <div class="card-body">
                    @include('partials/widgets/custom/flight_watch_timeline')
                </div>
            </div>
        </div>
    </div>
</x-fullscreen-layout>
