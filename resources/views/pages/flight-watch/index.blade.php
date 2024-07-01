<x-fullscreen-layout>
    @section('title')
        Flight Watch
    @endsection
    @section('breadcrumbs')
        {{ Breadcrumbs::render('flight-watch') }}
    @endsection
    <style>
        .ldm-body {background-color: #FFF9CF;min-height: 100px;font-size: 0.8rem;}.pnl-body {background-color: #FFF9CF;min-height: 100px;font-size: 0.8rem;}#input_date {width: 135px;}#flightMessages_filter {display: none;}.buttons-csv {display: none;}.buttons-excel {display: none;}.buttons-pdf {display: none;}.buttons-copy {display: none;}#departure_all_filter {display: none;}#arrival_all_filter {display: none;}#all_flights1_filter {display: none;}.timeline-event.timeline-event-range.ui-widget.ui-state-default {min-width: 80px !important;}.timeline-event.timeline-event-range {border-radius: 5px !important;}.form-select {--bs-form-select-bg-img: none !important;}.select2-container--bootstrap5 .select2-dropdown .select2-results__option {padding: 0.45rem 0.5rem !important;}.select2-container--bootstrap5 .select2-selection__clear {right: 0.5rem !important;}.select2-container--bootstrap5 .select2-dropdown .select2-results__option.select2-results__option--selected:after {right: 0.75rem !important;}.user-label {font-size: 0.8rem !important;line-height: 2px;}@media (min-width: 992px) {.w-lg-140px {width: 138px;}}
    </style>
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 mb-md-5 mb-xl-12 clearfix">
            <div class="card">
                <div class="card-body">
                    @include('partials/widgets/custom/flight_watch_timeline')
                </div>
            </div>
        </div>
    </div>

    <!--  Remove Flight Modal Begin -->
    <div class="modal fade" id="removeFlightModalMain" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Remove Flight
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-4">
                    <div class="row">
                        <input type="hidden" value="" id="addAircraftType_airline_id" name="airline_id">

                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-lg-225px">Reason For Removal (optional)</label>
                            <div class="input-group ms-6">
                                <textarea cols="50" rows="4" type="text"
                                    class="input rounded border border-dark fs-8 border-opacity-50" value="" name="removal_reason"
                                    id="removal_reason" placeholder="Reason for Removal"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer py-1">
                    <div class=" d-flex">
                        <button type="submit" id="removeFlightBtnMain"
                            class="submitButton lh-lg text-center">Remove</button>
                        <button type="button" aria-hidden="true" class="submitButton submitButton-red"
                            data-bs-dismiss="modal" aria-label="Close">Back</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--  Remove Flight Modal End -->
    @push('scripts')
    <script>
        function extractFlightID(inputString) {
            const regex = /flight-(\d+)/;
            const match = inputString.match(regex);
            return match ? match[1] : null;
        }
        $(function() {
            document.addEventListener('mouseover', function (event) {
                let tooltipTriggerEl = event.target.closest('[data-bs-toggle="tooltip"]');
                if (tooltipTriggerEl) {
                    document.querySelectorAll('.tooltip.show').forEach(function(tooltipEl) {
                        let tooltipInstance = bootstrap.Tooltip.getInstance(tooltipEl);
                        if (tooltipInstance) {
                            tooltipInstance.hide();
                        }
                    });
                    if (!bootstrap.Tooltip.getInstance(tooltipTriggerEl)) {
                        new bootstrap.Tooltip(tooltipTriggerEl);
                    }
                }
            });
            $.contextMenu({
                selector: '.context-menu-one',
                callback: function(key, opt, e) {
                    console.log(key,opt.$trigger[0].id);
                    if(key === "remove"){
                        let flightid = extractFlightID(opt.$trigger[0].id);
                        $("#removeFlightModalMain").modal("show");
                    }
                    if(key === "details"){
                        flightInfo(flightid);
                    }
                },
                items: {
                    "new": {name: "New Flight", icon: "add"},
                    "sep1": "---------",
                    "cancel": {name: "Cancel Flight", icon: "quit"},
                    "remove": {name: "Remove Flight", icon: "delete"},
                    "sep2": "---------",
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
