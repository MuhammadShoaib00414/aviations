<x-fullscreen-layout>
    @section('title')
        Flight Watch
    @endsection
    @section('breadcrumbs')
        {{ Breadcrumbs::render('flight-watch') }}
    @endsection

    @push('styles')
        <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
    @endpush

    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 mb-md-5 mb-xl-12 clearfix">
            <div class="card">
                <div class="card-body">
                    @include('partials/widgets/custom/flight_watch_timeline')
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>
    <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
    <script>
        document.addEventListener('mouseover', function (event) {
            let tooltipTriggerEl = event.target.closest('[data-bs-toggle="tooltip"]');
            if (tooltipTriggerEl) {
                if (!bootstrap.Tooltip.getInstance(tooltipTriggerEl)) {
                    new bootstrap.Tooltip(tooltipTriggerEl);
                }
            }
        });
    </script>
    @endpush
</x-fullscreen-layout>
