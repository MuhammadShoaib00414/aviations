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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.contextMenu.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.contextMenu.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.ui.position.js"></script>

    <script>
        document.addEventListener('mouseover', function (event) {
            let tooltipTriggerEl = event.target.closest('[data-bs-toggle="tooltip"]');
            if (tooltipTriggerEl) {
                // Hide all active tooltips
                document.querySelectorAll('.tooltip.show').forEach(function(tooltipEl) {
                    let tooltipInstance = bootstrap.Tooltip.getInstance(tooltipEl);
                    if (tooltipInstance) {
                        tooltipInstance.hide();
                    }
                });

                // Show the new tooltip
                if (!bootstrap.Tooltip.getInstance(tooltipTriggerEl)) {
                    new bootstrap.Tooltip(tooltipTriggerEl);
                }
            }
        });

        $(function() {
            $.contextMenu({
                selector: '.context-menu-one',
                callback: function(key, options) {
                    var m = "clicked: " + key;
                    window.console && console.log(m) || alert(m);
                },
                items: {
                    "cancel": {name: "Cancel Flight", icon: "edit"},
                    "remove": {name: "Remove Flight", icon: "cut"},
                    "sep1": "---------",
                    "merge": {name: "Merge Flights", icon: "paste"}
                }
            });

            $('.context-menu-one').on('click', function(e){
                console.log('clicked', this);
            })
        });
    </script>
    @endpush
</x-fullscreen-layout>
