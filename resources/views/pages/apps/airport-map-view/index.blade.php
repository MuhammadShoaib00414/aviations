<x-fullscreen-layout>

    @section('title')
        Map View
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>


    @push('styles')
        <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <style>
            #map {
                height: 500px;
            }

            .legend {
                background: white;
                padding: 10px;
                line-height: 1.5;
                border-radius: 5px;
                box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
                font-size: 14px;
            }

            .legend i {
                width: 18px;
                height: 18px;
                float: left;
                margin-right: 8px;
                opacity: 0.8;
            }

            .topHead {
                background-color: #90cdff59
            }

            @media (min-width: 992px) {
                .app-container {
                    padding-left: 10px !important;
                    padding-right: 10px !important;
                }

                .col-lg-6 {
                    flex: 0 0 auto;
                    width: 58% !important;
                }

                .col-lg-3 {
                    flex: 0 0 auto;
                    width: 21% !important;
                }
            }

            .timeline-desc {
                margin-left: 0.75rem !important
            }

            .scrollingDiv {
                max-height: 90vh
            }

            .darkbluebgs {
                background: #0077b6 !important
            }

            .scroll-y.me-n1.pe-5.h-300px.h-lg-auto {
                max-height: 244px !important;
            }

            .scroll-y.me-n1.h-200px.h-lg-auto.mh-500px {
                /*            flex-grow: 1;*/
                /*  overflow-y: auto;*/
                max-height: 73vh !important;
            }


            .timeline-desc.mt-1.w-370px.defaultLine::before {
                content: "";
                position: absolute;
                width: 7px;
                min-height: 48.75px;
                background-color: #ffffff;
                border: 0.2px solid #ebecee;
                top: 0px;
                left: 0px;
            }

            .timeline.timeline-5 .timeline-items .timeline-item:last-child {
                border-bottom: 1px solid lightgray;
            }

            .timeline.timeline-5 .timeline-items .timeline-item:last-child {
                border-left-color: transparent;
                padding-bottom: 0;
            }

            .input-group-sm>.input-group-text {
                border-radius: 0.425rem;
                font-size: .95rem;
                padding: 0.15rem 0.55rem;
            }


            .departureBody {
                background-color: #dcf0ce;
            }

            .arrivalBody {
                background-color: #d2e3f7;
            }


            .w-28px {
                width: 29px !important;
            }

            .min-h-45px {
                height: 48px !important;
            }

            .h-45px {
                height: 48px !important;
            }

            table,
            td {
                border: none !important;
                border-right: none !important;
            }

            table#flights-container {
                width: 100% !important;
            }

            table#flights-container thead {
                display: none !important;
            }

            .mh-21px {
                max-height: 21px !important;
            }

            .sticky {
                position: -webkit-sticky;
                position: sticky;
                top: 0;
                z-index: 10;
                background-color: white !important;
            }

            .card.card-flush>.card-header {
                border-bottom: 0 !important;
                position: -webkit-sticky;
                position: sticky;
                top: 0;
                z-index: 10;
                background: white;
            }

            .mh-500px {
                max-height: 500px !important;
            }

            table#allArrivalsFlightTable thead {
                display: none !important;
            }

            table#allArrivalsFlightTable.dataTable {
                margin-top: 0px !important;
            }

            table#allFlightTable thead {
                display: none !important;
            }

            table#allFlightTable.dataTable {
                margin-top: 0px !important;
            }

            table#allDeparturesFlightTable thead {
                display: none !important;
            }

            table#allDeparturesFlightTable.dataTable {
                margin-top: 0px !important;
            }

            #allArrivalsFlightTable tr {
                background: white !important
            }

            #allDeparturesFlightTable tr {
                background: white !important
            }

            .timeline-items td {
                padding: 0px !important;
            }

            .search-control {
                margin-top: 10px;
            }

            .custom-zoom-control {
                margin-top: 10px;
            }

            .departureIcon {
                display: none !important
            }

            .flightSearchContainer {
                position: absolute;
                z-index: 99;
                right: 20.5%;
                top: 90px;
            }

            .badge.h-15px.greenBtn {
                background: rgb(12, 175, 85) !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                height: 12.5px !important;
                font-size: 0.65rem !important;
            }

            .lightBlueBtn {
                height: 12.5px !important;
            }

            .badge.h-15px.yellowBtn {
                background: rgb(216, 169, 0) !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                height: 12.5px !important;
                font-size: 0.65rem !important;
            }

            .badge.h-15px.redBtn {
                background: rgb(216, 0, 0) !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                height: 12.5px !important;
                font-size: 0.65rem !important;
            }

            .dataTables_wrapper .table-responsive {
                overflow-x: clip !important;
                -webkit-overflow-scrolling: touch;
            }

            .w-65px.mh-21px {
                width: 50px !important;
            }

            .m-0.d-flex .w-70px {
                width: 55px !important;
            }

            .two.fs-xxl-7.fs-8.text-dark.fw-bold.ps-1.w-65px.inline-flex {
                width: 50px !important;
                font-size: 0.8rem !important;
            }

            .time-span-position {
                font-size: 0.75rem !important;
                margin-top: 5px;
            }

            .two.fs-xxl-7.fs-8.text-dark.fw-bold.ps-1.w-80px.inline-flex {
                font-size: 0.8rem !important;
                width: 70px !important;
            }

            .fw-semibold.fs-7.fs-xxl-6.align-items {

                font-size: 0.8rem !important;
            }

            .ps-2.text-dark.fs-7.fs-xxl-6.w-75px.fw-semibold.time-position {
                width: 60px !important;
            }

            .text-dark.align-items:where(:not(:has(*))) {
                width: 90px !important;
            }
            .one.fs-xxl-8.fs-9.text-dark.ps-1.inline-flex{
                font-size: 0.75rem !important;
            }
            .favorite-icon{
                top: 1px !important
            }
        </style>
    @endpush
    <input class="form-control py-0 px-1 h-30px dateFilter" id="input_date" name="go_to_date"
        value="{{ !empty(\Request::get('date')) ? \Request::get('date') : date('d-M-Y') }}"
        style="margin:0px;text-align: center;font-size: 14px;display: none;" type="text">
    <div class="row">
        <div class="col-lg-3 col-sm-6 px-0">
            <div class="acheduleDiv">
                <div
                    class="d-flex justify-content-center flex-column align-items-center darkbluebgs text-light h-100px">
                    <div class="mt-5">
                        ARRIVALS
                    </div>
                    <div class="selected-airport mt-6">
                        ALL
                    </div>
                </div>

                <div class="tab-pane bg-color-white w-100 arrivalFlightTab" id="ArrivalsFlightTab">


                    <div class="card-body p-1 " id="kt_chat_contacts_body">
                        <div class="scroll-y me-n1 h-200px h-lg-auto mh-500px pe-1" data-kt-scroll="true"
                            data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                            data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_toolbar, #kt_app_toolbar, #kt_footer, #kt_app_footer, #kt_chat_contacts_header"
                            data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_contacts_body"
                            data-kt-scroll-offset="5px">
                            <div class="card card-flush ms-1" id="checking">

                                <div class="card-body p-0 pt-0">
                                    <div class="timeline timeline-5">
                                        <div class="timeline-items">
                                            <table id="allArrivalsFlightTable"></table>
                                            <p class="total-flights-heading" id="arr-total-flights"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-sm-6 px-lg-0">
            <div
                class="mainHead darkbluebgs text-center p-3 text-light h-100px d-flex justify-content-center flex-column align-items-center">
                <div class="text-center mb-2 fs-3">
                    <a href="javascript:void(0)"
                        class="airport-link text-light {{ !request()->has('airport_id') ? 'fw-bold text-primary' : '' }}"
                        data-airport-id="all">ALL</a>
                    @if (count($airports) > 0)
                        |
                    @endif
                    @foreach ($airports as $airport)
                        <a href="javascript:void(0)"
                            class="airport-link text-light {{ request()->airport_id == $airport->id ? 'fw-bold text-primary' : '' }}"
                            data-airport-id="{{ $airport->id }}">{{ $airport->iata_code }}</a>
                        @if (!$loop->last)
                            |
                        @endif
                    @endforeach
                </div>
                {{-- <h2 class="text-light">
                    {{ $airports->first()->name }} - {{ $airports->first()->iata_code }} |
                    {{ $airports->first()->icao_code }}

                </h2> --}}
                <p class="mb-1">Last updated 22m ago </p>
                {{-- <div class="row align-items-center">
                    <div class="col-lg-4 px-0 mt-n3"><i class="bi bi-droplet"></i> 4.4℃
                        <div class="speed">
                            <i class="bi bi-speedometer2"></i> QNH 1009
                        </div>
                    </div>
                    <div class="col-lg-2 px-0">15 kts <i class="bi bi-compass"></i> 330°</div>
                    <div class="col-lg-4 px-0"><i class="bi bi-clouds"></i> 20.6℃<p>Cloud Base: 25000 ft</p>
                    </div>
                    <div class="col-lg-4 px-0">Visibility: 10 mi
                        <p>Allowed Flight Category: VFR</p>
                    </div>
                </div> --}}
                <div
                    class="midHead text-light d-flex justify-content-between w-100 align-items-center position-relative">
                    <!-- Centered Date/Time Block -->
                    <div class="position-absolute start-50 translate-middle-x w-475px text-center">
                        <span class="text-white headerDate"></span>
                        <span class="px-2 timeNow" id="timeNow"></span>
                    </div>

                    <!-- Right Corner Search Block -->
                    <div class="ms-auto d-flex w-150px justify-content-end pe-15 mt-1">
                        <label class="me-2">Search</label>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6 h-20px searchFlight cursor-pointer">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                </div>

                <div class="flightSearchContainer d-none">
                    <form class="w-100 position-relative py-3 px-2" autocomplete="off">
                        <input type="text" class="py-2 w-100 px-2 rounded" id="searchAllFlights" name="search"
                            placeholder="Search">
                    </form>
                </div>
            </div>
            <div class="map position-relative w-100">
                <div style="position: relative; padding-bottom:75%; height: 0; overflow: hidden;">
                    <div id="map"
                        style="position: absolute; top: 0; left: 0; width: 100%; height: 90%; border: 0;">
                    </div>

                </div>
            </div>

        </div>
        <div class="col-lg-3 col-sm-6 px-0">
            <div class="">
                <div class="scheduleDiv">
                    <div
                        class="d-flex justify-content-center flex-column align-items-center darkbluebgs text-light h-100px">
                        <div class="mt-5">
                            DEPARTURES
                        </div>
                        <div class="selected-airport mt-6">
                            ALL
                        </div>
                    </div>
                    <div class="tab-pane active bg-color-white w-100 departureFlightTab" id="DeparturesFlightTab">
                        <div class="card-body p-1 " id="kt_chat_contacts_body">
                            <div class="scroll-y me-n1 h-200px h-lg-auto mh-500px pe-1" data-kt-scroll="true"
                                data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                                data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_toolbar, #kt_app_toolbar, #kt_footer, #kt_app_footer, #kt_chat_contacts_header"
                                data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_contacts_body"
                                data-kt-scroll-offset="5px">
                                <div class="card card-flush ms-1" id="checking">

                                    <div class="card-body p-0 pt-0">
                                        <div class="timeline timeline-5">
                                            <div class="timeline-items">
                                                <table id="allDeparturesFlightTable"></table>
                                                <p class="total-flights-heading" id="dep-total-flights"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
        <script src="https://unpkg.com/leaflet-rotatedmarker/leaflet.rotatedMarker.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>
        <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>

        <script>
            var firstLoad = 0;

            // var depFlightsTable = $('#departure_all').DataTable();
            var depFlightsTable;
            var arrFlightsTable;
            var allFlightsTable;
            var cancelledFlightsTable;

            var depTotalRecords = 0;
            var arrTotalRecords = 0;
            var allTotalRecords = 0;
            var cancelledTotalRecords = 0;

            var loadChatsInterval;
            var loadFlightsInterval;

            //DEPARTURE
            function initializeDeparureDataTable(data) {
                depTotalRecords = data.length;
                depFlightsTable = $('#allDeparturesFlightTable').DataTable({
                    processing: true,
                    data: data,
                    columns: [{
                        data: 'timeline_item',
                        name: 'timeline_item',
                        orderable: false,
                        searchable: true
                    }],
                    paging: false,
                    info: false,
                    searching: true,
                    order: [],
                    drawCallback: function(settings) {
                        var api = this.api();
                        var info = api.page.info();
                        var filteredRecords = api.rows({
                            filter: 'applied'
                        }).data().length;
                        var displayMessage = filteredRecords == depTotalRecords ?
                            `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights` :
                            `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights (Filtered from ${depTotalRecords} total Flights)`;
                        $('#dep-total-flights').text(displayMessage);
                    }
                });

                $('#dep-total-flights').text(`Showing 1 to ${data.length} of ${data.length} Flights`);

                $('#searchDeparturesFlight').on('keyup', function() {
                    depFlightsTable.search($(this).val()).draw();
                });
            }
            //DEPARTURE

            //ARRIVAL
            function initializeArrivalDataTable(data) {
                arrTotalRecords = data.length;
                arrFlightsTable = $('#allArrivalsFlightTable').DataTable({
                    processing: true,
                    data: data,
                    columns: [{
                        data: 'timeline_item',
                        name: 'timeline_item',
                        orderable: false,
                        searchable: true
                    }],
                    paging: false,
                    info: false,
                    searching: true,
                    order: [],
                    drawCallback: function(settings) {
                        var api = this.api();
                        var info = api.page.info();
                        var filteredRecords = api.rows({
                            filter: 'applied'
                        }).data().length;
                        var displayMessage = filteredRecords == arrTotalRecords ?
                            `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights` :
                            `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights (Filtered from ${arrTotalRecords} total Flights)`;
                        $('#arr-total-flights').text(displayMessage);
                    }
                });

                $('#arr-total-flights').text(`Showing 1 to ${data.length} of ${data.length} Flights`);

                $('#searchArrivalsFlight').on('keyup', function() {
                    arrFlightsTable.search($(this).val()).draw();
                });
            }
            //ARRIVAL

            //ALL
            function initializeAllDataTable(data) {
                allTotalRecords = data.length;
                allFlightsTable = $('#allFlightTable').DataTable({
                    processing: true,
                    data: data,
                    columns: [{
                        data: 'timeline_item',
                        name: 'timeline_item',
                        orderable: false,
                        searchable: true
                    }],
                    paging: false,
                    info: false,
                    searching: true,
                    order: [],
                    drawCallback: function(settings) {
                        var api = this.api();
                        var info = api.page.info();
                        var filteredRecords = api.rows({
                            filter: 'applied'
                        }).data().length;
                        var displayMessage = filteredRecords == allTotalRecords ?
                            `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights` :
                            `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights (Filtered from ${allTotalRecords} total Flights)`;
                        $('#all-total-flights').text(displayMessage);
                    }
                });

                $('#all-total-flights').text(`Showing 1 to ${data.length} of ${data.length} Flights`);

                $('#searchAllFlight').on('keyup', function() {
                    allFlightsTable.search($(this).val()).draw();
                });
            }
            //ALL

            //CANCELLED
            function initializeCencelledDataTable(data) {
                cancelledTotalRecords = data.length;
                cancelledFlightsTable = $('#cancelledFlightTable').DataTable({
                    processing: true,
                    data: data,
                    columns: [{
                        data: 'timeline_item',
                        name: 'timeline_item',
                        orderable: false,
                        searchable: true
                    }],
                    paging: false,
                    info: false,
                    searching: true,
                    order: [],
                    drawCallback: function(settings) {
                        var api = this.api();
                        var info = api.page.info();
                        var filteredRecords = api.rows({
                            filter: 'applied'
                        }).data().length;
                        var displayMessage = filteredRecords == cancelledTotalRecords ?
                            `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights` :
                            `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights (Filtered from ${cancelledTotalRecords} total Flights)`;
                        $('#cancelled-total-flights').text(displayMessage);
                    }
                });

                $('#cancelled-total-flights').text(`Showing 1 to ${data.length} of ${data.length} Flights`);

                $('#searchCancelledFlight').on('keyup', function() {
                    cancelledFlightsTable.search($(this).val()).draw();
                });
            }
            //CANCELLED

            function updateDataTable(data) {
                depTotalRecords = data.departure_flights.length;
                depFlightsTable.clear();
                depFlightsTable.rows.add(data.departure_flights);
                var searchValue = $("#searchAllFlights").val();
                depFlightsTable.search(searchValue).draw();

                arrTotalRecords = data.arrival_flights.length;
                arrFlightsTable.clear();
                arrFlightsTable.rows.add(data.arrival_flights);
                arrFlightsTable.search(searchValue).draw();

                allTotalRecords = data.all_flights.length;
                allFlightsTable.clear();
                allFlightsTable.rows.add(data.all_flights);
                allFlightsTable.search(searchValue).draw();

                cancelledTotalRecords = data.cancelled_flights.length;
                cancelledFlightsTable.clear();
                cancelledFlightsTable.rows.add(data.cancelled_flights);
                cancelledFlightsTable.search(searchValue).draw();
            }

            $(document).ready(function() {
                const $searchContainer = $('.flightSearchContainer');
                const $searchIcon = $('.searchFlight');

                // Toggle visibility on icon click
                $searchIcon.on('click', function(e) {
                    e.stopPropagation();

                    const isVisible = !$searchContainer.hasClass('d-none');

                    if (isVisible) {
                        $searchContainer.addClass('d-none');
                    } else {
                        $searchContainer.removeClass('d-none');

                        // Use setTimeout to let this click finish before listening to outside clicks
                        setTimeout(() => {
                            $(document).one('click.closeSearch', function(event) {
                                if (!$(event.target).closest(
                                        '.flightSearchContainer, .searchFlight').length) {
                                    $searchContainer.addClass('d-none');
                                }
                            });
                        }, 0);
                    }
                });

                // Prevent click inside input from closing
                $searchContainer.on('click', function(e) {
                    e.stopPropagation();
                });

                // ESC closes search
                $(document).on('keydown', function(e) {
                    if (e.key === 'Escape') {
                        $searchContainer.addClass('d-none');
                    }
                });

                anyChange();

                // Update search functionality to handle both tables
                $('#searchAllFlights').on('keyup', function() {
                    var searchValue = $(this).val();
                    depFlightsTable.search(searchValue).draw();
                    arrFlightsTable.search(searchValue).draw();
                });

                $('#btn_prev_date').off('click').on('click', function() {
                    $('#searchAllFlight').val("");
                    $('#searchArrivalsFlight').val("");
                    $('#searchDeparturesFlight').val("");
                    $('#searchCancelledFlight').val("");
                    var currentDate = new Date($('.dateFilter').val());
                    currentDate.setDate(currentDate.getDate() - 1);
                    var formattedDate = moment(currentDate).format("DD-MMM-YYYY");
                    $('.dateFilter').val(formattedDate);
                    removeFlightFromUrl()
                    anyChange();
                });

                $('#btn_next_date').off('click').on('click', function() {
                    $('#searchAllFlight').val("");
                    $('#searchArrivalsFlight').val("");
                    $('#searchDeparturesFlight').val("");
                    $('#searchCancelledFlight').val("");
                    var currentDate = new Date($('.dateFilter').val());
                    currentDate.setDate(currentDate.getDate() + 1);
                    var formattedDate = moment(currentDate).format("DD-MMM-YYYY");
                    $('.dateFilter').val(formattedDate);
                    removeFlightFromUrl()
                    anyChange();
                });

                $(".dateSubmitButton").off('click').on("click", function() {
                    $('#searchAllFlight').val("");
                    $('#searchArrivalsFlight').val("");
                    $('#searchDeparturesFlight').val("");
                    $('#searchCancelledFlight').val("");
                    removeFlightFromUrl()
                    anyChange();
                });

                $("#refresh").off('click').on("click", function() {
                    $('#searchAllFlight').val("");
                    $('#searchArrivalsFlight').val("");
                    $('#searchDeparturesFlight').val("");
                    $('#searchCancelledFlight').val("");
                    anyChange();
                });

                $("#today_flights").off('click').on("click", function() {
                    $('#searchAllFlight').val("");
                    $('#searchArrivalsFlight').val("");
                    $('#searchDeparturesFlight').val("");
                    $('#searchCancelledFlight').val("");
                    var date = $("#input_date").val();
                    var currentDate = moment().utc();
                    var todayDate = moment(currentDate).format("DD-MMM-YYYY");
                    if (todayDate != date) {
                        removeFlightFromUrl();
                    }
                    $('.dateFilter').val(todayDate);
                    anyChange();
                });

                $(document).off('click').on("click", ".nav-tabs a[role='tab']", function() {
                    let tab = getQueryParam('tab');
                    if (tab != null) {
                        var id = $(this).attr('id');
                        let trimmedid = id.replace('_flights', '');
                        let currentUrl = window.location.href;
                        let url = new URL(currentUrl);
                        url.searchParams.set('tab', trimmedid);
                        window.history.replaceState(null, null, url);
                    }
                });

                $(document).on('click', '.flightwatchTab', function() {
                    var clickTab = $(this).attr('href');
                    switch (clickTab) {
                        case '#chkin':
                            $('#chatSaveChangesTop').attr('onclick', 'check_in_save()');
                            break;
                        case '#ssr':
                            $('#chatSaveChangesTop').attr('onclick', 'ssr_save()');
                            break;
                        case '#arr':
                            $('#chatSaveChangesTop').attr('onclick', 'arr_save()');
                            break;
                        case '#pts':
                            $('#chatSaveChangesTop').attr('onclick', 'pts_save()');
                            break;
                        case '#dsr':
                            $('#chatSaveChangesTop').attr('onclick', 'dsr_save()');
                            break;
                        case '#fhr':
                            $('#chatSaveChangesTop').attr('onclick', 'fhr_save()');
                            break;
                        case '#staff':
                            $('#chatSaveChangesTop').attr('onclick', '#');
                            break;
                        case '#occ':
                            $('#chatSaveChangesTop').attr('onclick', 'occ_save()');
                            break;
                        default:
                            $('#chatSaveChangesTop').attr('onclick', 'trc_save()');
                            break;
                    }
                });

                // Modify the airport link click handler
                $(document).on('click', '.airport-link', function(e) {
                    e.preventDefault();

                    let airportId = $(this).data('airport-id');
                    let airportText = airportId === 'all' ? 'ALL' : $(this).text();

                    // Update the airport display in both sections
                    $('.selected-airport').text(airportText);

                    // Update URL with the selected airport ID
                    let currentUrl = window.location.href;
                    let url = new URL(currentUrl);

                    if (airportId === 'all') {
                        url.searchParams.delete('airport_id');
                        airportId = '2738'; // Set for data loading only
                    } else {
                        url.searchParams.set('airport_id', airportId);
                    }
                    window.history.replaceState(null, null, url);

                    // Mark the clicked airport as active
                    $('.airport-link').removeClass('fw-bold text-primary');
                    $(this).addClass('fw-bold text-primary');

                    // Reload flights with the selected airport
                    if (loadFlightsInterval) {
                        clearInterval(loadFlightsInterval);
                        loadFlights(true);
                    } else {
                        loadFlights();
                    }

                    loadFlightsInterval = setInterval(function() {
                        loadFlights(true);
                    }, 5000000);
                });

            });

            function playSendMessageBeep() {
                var beep = new Audio("{{ asset('assets//media/send_message.mp3') }}");
                beep.play();

                // let aud = "{{ asset('assets//media/send_message.mp3') }}";
                // $("#sendMessageBeepSound").attr('src',aud);
                // var beep = $('#sendMessageBeepSound')[0]; // Get the audio element
                // beep.currentTime = 0; // Reset the sound to the beginning
                // beep.play(); // Play the beep sound
            }

            function toggleTabButton() {
                if ($(".chat_body").hasClass('h-480px')) {
                    $(".chat_body").removeClass('h-480px');
                    $(".chat_body").addClass('h-100px');
                } else {
                    $(".chat_body").removeClass('h-100px');
                    $(".chat_body").addClass('h-480px');
                }

                $("#toggleTab").toggle();
            }

            function anyChange(flight_id = null) {
                let currentUrl = window.location.href;
                let url = new URL(currentUrl);

                // Remove date parameter from URL if exists
                url.searchParams.delete('date');
                window.history.replaceState(null, null, url);

                // Always use current date
                var now = new Date();
                var currentDate = moment(now).format("DD-MMM-YYYY");
                $('.dateFilter').val(currentDate);

                let formattedDate = moment.utc(currentDate, "DD-MMM-YYYY").format("dddd, D MMMM YYYY");
                $(".headerDate").text(formattedDate);

                var nowUTC = now.getUTCFullYear() + '-' + ('0' + (now.getUTCMonth() + 1)).slice(-2) + '-' + ('0' + now
                    .getUTCDate()).slice(-2);
                let formattedDateForNow = moment.utc(currentDate, "DD-MMM-YYYY").format("YYYY-MM-DD");

                if (formattedDateForNow != nowUTC) {
                    $(".timeNow").hide();
                } else {
                    $(".timeNow").show();
                }

                if (loadFlightsInterval) {
                    clearInterval(loadFlightsInterval);
                    loadFlights(true);
                } else {
                    loadFlights();
                }
                loadFlightsInterval = setInterval(function() {
                    loadFlights(true);
                }, 5000000);
            }

            function loadFlights(updateOnly = false) {
                var date = $("#input_date").val();
                var flight_id = getQueryParam('flight_id');
                var airport_id = getQueryParam('airport_id');

                // If no airport_id is set, default to FRA (2738)
                if (!airport_id) {
                    airport_id = '2738';
                }

                $.ajax({
                    url: "{{ route('flight.comms.flightCommsDataNewflightposition') }}",
                    method: 'GET',
                    data: {
                        date: date,
                        flight_id: flight_id,
                        airport_id: airport_id
                    },
                    success: function(data) {
                        if (updateOnly && depFlightsTable) {
                            updateDataTable(data);
                        } else {
                            initializeDeparureDataTable(data.departure_flights);
                            initializeArrivalDataTable(data.arrival_flights);
                            initializeAllDataTable(data.all_flights);
                            initializeCencelledDataTable(data.cancelled_flights);
                        }
                        if (data.newMessageAlert > 0) {
                            var beepRec = new Audio("{{ asset('assets/media/receive_message.mp3') }}");
                            beepRec.play();
                        }
                    }
                });
            }

            function removeFlightFromUrl() {
                let currentUrl = window.location.href;
                let url = new URL(currentUrl);
                url.searchParams.delete('flight_id');
                window.history.replaceState(null, null, url);
                $('.flightcommdetailget').empty();
                $('.flightcommdetailget').html($("#defualt_chat_body").html());
                if (loadChatsInterval) {
                    clearInterval(loadChatsInterval);
                }
            }

            function getQueryParam(param) {
                let urlParams = new URLSearchParams(window.location.search);
                return urlParams.get(param);
            }

            let flightID = getQueryParam('flight_id');
            if (flightID) {
                hit_me(flightID);
            }

            let tab = getQueryParam('tab');
            if (tab != null) {
                $('a[role="tab"].active').removeClass('active');
                $('.tab-pane.active').removeClass('active');
                $('a#' + tab + "_flights").addClass('active');
                $('.tab-pane.' + tab + "FlightTab").addClass('active');
                // url.searchParams.set('tab', tab);
                // var id = $('a[role="tab"].active').attr('id');
                // console.log(id);
                // alert(id);
            }

            $('.dateFilter').datetimepicker({
                format: 'd-M-Y',
                timepicker: false,
            });

            //Today UTC Time
            function initializeTime() {
                updateTime();
                window.setInterval(updateTime, 1000);
            }
            initializeTime();

            function updateTime() {
                var timeNow = $('.timeNow'),
                    now;
                if (timeNow.length > 0) {
                    //   time.innerText = new Date().toUTCString();
                    now = new Date().toUTCString();
                    now = now.split(' ')[4];
                    timeNow.text(now + " UTC");
                }
            }
            //Today UTC Time

            function hit_me(flight_id) {
                $(".timeline-item").removeClass("leftPanelItemActive");
                $("#" + flight_id).find('.timeline-item').addClass("leftPanelItemActive");

                let currentUrl = window.location.href;
                let url = new URL(currentUrl);
                url.searchParams.set('flight_id', flight_id);
                window.history.replaceState(null, null, url);

                $.ajax({
                    type: 'POST',
                    url: '/flight-comm/get-flight',
                    data: {
                        flight_id: flight_id
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $('.flightcommdetailget').empty();
                        $('.flightcommdetailget').html(response);

                        if (loadChatsInterval) {
                            clearInterval(loadChatsInterval);
                        }

                        firstLoad = 0;
                        get_chat(flight_id);
                        seenMessage(flight_id);
                        // get_attach(flight_id);
                        loadChatsInterval = setInterval(function() {
                            get_chat(flight_id);
                        }, 5000000);

                    },
                    error: function() {
                        alert('An error occurred while fetching flight details.');
                    },
                });
            }
        </script>
    @endpush
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Center coordinates for Germany (Berlin)
            var centerLat = 48.5; // Adjusted south to show more of Southern Europe
            var centerLng = 8.5; // Adjusted to center between France and Germany

            // Initialize map centered on Germany
            var map = L.map('map', {
                attributionControl: false // We'll add our own attribution control
            }).setView([centerLat, centerLng], 4); // Reduced zoom level to show more of Europe

            // Add OSMap branding and attribution
            var attribution = L.control.attribution({
                position: 'bottomright'
            });
            attribution.addTo(map);
            attribution.setPrefix('');
            attribution.addAttribution('<a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>');

            // Add OSMap title in top right
            var osMapTitle = L.control({
                position: 'topright'
            });
            osMapTitle.onAdd = function(map) {
                var div = L.DomUtil.create('div', 'osmap-title');
                div.innerHTML = '<span style="font-size: 18px; font-weight: 500; color: #0077b6;">osMap</span>';
                return div;
            };
            // osMapTitle.addTo(map);

            // Use OpenStreetMap with light styling (English is default for OSM tiles)
            // L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            //     maxZoom: 19,
            //     attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            // }).addTo(map);


            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://carto.com/attributions">CARTO</a> | &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // Add zoom controls
            // Remove default zoom controls
            map.removeControl(map.zoomControl);

            // Add custom single zoom control
            var customZoomControl = L.control({
                position: 'bottomright'
            });
            customZoomControl.onAdd = function(map) {
                var div = L.DomUtil.create('div', 'custom-zoom-control');
                div.innerHTML = `
                    <div class="zoom-button" title="Zoom In">
                        <button class="zoom-btn" id="zoom-in-btn">+</button>
                    </div>
                    <div class="zoom-button" title="Zoom Out">
                        <button class="zoom-btn" id="zoom-out-btn">-</button>
                    </div>
                `;
                setTimeout(function() {
                    document.getElementById('zoom-in-btn').addEventListener('click', function() {
                        map.setZoom(map.getZoom() + 1);
                    });
                    document.getElementById('zoom-out-btn').addEventListener('click', function() {
                        map.setZoom(map.getZoom() - 1);
                    });
                }, 100);
                return div;
            };
            customZoomControl.addTo(map);

            // Create aircraft icon function
            function createAircraftIcon() {
                return L.icon({
                    iconUrl: '/aircraft.png', // Assuming this is in the public directory
                    iconSize: [28, 28], // Adjust size as needed
                    iconAnchor: [14, 14], // Center anchor
                    className: 'aircraft-icon'
                });
            }
            // transform: translate3d(692px, -57px, 0px) rotate(20deg);
            // Aircraft icon colors
            var purpleIcon = createAircraftIcon('#FEBE10');
            var blueIcon = createAircraftIcon('#FEBE10');
            var cyanIcon = createAircraftIcon('#FEBE10');

            // Flight data - use existing data if available
            var flightData = JSON.parse('{!! addslashes(json_encode($loginLocations)) !!}');

            function formatDayHourMinute(timestamp) {
                if (!timestamp) return '--';
                const date = new Date(timestamp);
                if (isNaN(date)) return '--';

                const day = String(date.getDate()).padStart(2, '0'); // "29"
                const hours = String(date.getHours()).padStart(2, '0'); // "08"
                const minutes = String(date.getMinutes()).padStart(2, '0'); // "25"

                return `${day} ${hours}:${minutes}`;
            }

            // Add aircraft markers to the map
            flightData.forEach(function(point, index) {
                console.log(point);
                var std = formatDayHourMinute(point.std);
                var sta = formatDayHourMinute(point.sta);

                if (point.lat && point.lon) { // Changed from point.long to point.lon
                    // Alternate between different colored icons
                    var icon;
                    switch (index % 3) {
                        case 0:
                            icon = purpleIcon;
                            break;
                        case 1:
                            icon = blueIcon;
                            break;
                        default:
                            icon = cyanIcon;
                    }

                    // Create aircraft marker with rotation
                    // var marker = L.marker([point.lat, point.lon], { // Changed from point.long to point.lon
                    //     icon: icon,
                    //     rotationAngle: Math.floor(Math.random() * 360) // Random rotation for demo
                    // }).addTo(map);

                    var marker = L.marker([point.lat, point.lon], {
                        icon: icon,
                        rotationAngle: Math.floor(Math.random() * 360), // Degrees
                        rotationOrigin: 'center center' // Optional, defaults to 'bottom center'
                    }).addTo(map);


                    // Format timestamp
                    var timestamp = point.last_updated_date;
                    var popupContent = `
                        <div class="fs-8 pt-0" style="background: #fff; color: #111; padding: 15px; border-radius: 6px; min-width: 150px; font-size: 13px; border: 1px solid #ccc; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                            <img src="storage/airline_img/${point.picture}" class="w-60px mb-2" style="margin-top: 10px;" alt="" />
                            <br>
                            <div class="w-150px ms-2"> ${point.flight_info} |  ${point.call_sign}</div>
                            <div class="w-150px ms-2">
                            ${point.schd_from || ''} 
                            <img src="http://ams.test/assets/media/1.png" class="w-20px mx-3" alt="" />
                            ${point.schd_to || ''}
                            </div>
                            ${point.name ?? ''}${point.name ? ' | ' : ''}${point.icao ?? ''}
                            <br>
                            STD <span style="color: black; font-size: 10px">${std}</span> |
                            <span class="text-danger">STA <span style="color: black; font-size: 10px">${sta}</span></span>
                            <br>
                             <div style="color: black; font-size: 10px; margin-top: 10px;">Last Updated: ${timestamp}</div>
                        </div>`;

                    var popup = L.popup({
                        closeButton: false,
                        autoClose: false,
                        className: 'aircraft-popup'
                    }).setContent(popupContent);
                    // Show popup on hover
                    marker.on('mouseover', function(e) {
                        this.bindPopup(popup).openPopup();
                    });
                    // Hide popup on mouseout
                    marker.on('mouseout', function(e) {
                        this.closePopup();
                    });
                }
            });
            // Add CSS for aircraft icons and popups
            var style = document.createElement('style');
            style.textContent = `
                .aircraft-icon {
                    background: transparent;
                    border: none;
                }
                .aircraft-popup .leaflet-popup-content-wrapper {
                    padding: 0;
                    background: transparent;
                    box-shadow: none;
                    border: none;
                }
                .aircraft-popup .leaflet-popup-tip-container {
                    display: none;
                }
                .aircraft-popup .leaflet-popup-content {
                    margin: 0;
                }
                .osmap-title {
                    background: white;
                    padding: 4px 8px;
                    border-radius: 4px;
                    margin: 10px;
                    box-shadow: 0 1px 5px rgba(0,0,0,0.4);
                }
                .search-control {
                    margin-top: 10px;
                }
                .custom-zoom-control {
                    margin-top: 10px;
                }
                .zoom-button {
                    background: white;
                    border-radius: 20px;
                    box-shadow: 0 1px 5px rgba(0,0,0,0.4);
                    width: 30px;
                    height: 30px;
                    text-align: center;
                    line-height: 15px;
                     position: relative;
                      margin: 10px;
                }
                .zoom-btn {
                    background: none;
                    border: none;
                    font-size: 28px;
                    padding: 0;
                    width: 100%;
                    height: 100%;
                    outline: none;
                }

                .zoom-btn:hover {
                    background-color: #f4f4f4;
                    border-radius: 20px;
                }
                 button#zoom-in-btn.zoom-btn {
                        font-family: Inter !important;
                    }
                 button#zoom-out-btn.zoom-btn {
                        font-family: monospace !important;
                    }
            `;
            document.head.appendChild(style);
        });
    </script>

</x-fullscreen-layout>
