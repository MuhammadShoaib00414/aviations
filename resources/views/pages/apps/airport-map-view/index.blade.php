<x-fullscreen-layout>

    @section('title')
        Map View
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    <!-- <link rel="stylesheet" href="{{ asset('assets/js/custom/timeline/timeline.css') }}"> -->
    <!-- <link rel="stylesheet" href="{{ asset('assets/js/custom/timeline/timeline-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/js/custom/contextmenu/jquery.contextMenu.min.css') }}"> -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>


    @push('styles')
        <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <style>
            .last_updated_date_class {
                display: inline-block;
                padding: 4px 2px 2px 2px;
                border-radius: 0px;
                /* background: linear-gradient(#003f00, #007107); */
                /* border-color: #000; */
                border-width: 2px;
                color: white;
                font-weight: bold;
                font-family: Arial, sans-serif;
                /* border: 1px solid black; */
                text-align: center;
                min-width: 100px;
                /* box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3); */
                background: gray;
                border-radius: 3px;
                position: absolute;
                right: -45px;
            }

            .last_updated_date_class span.fixd_style {
                color: white !important;
            }
     .last_updated_date_class .last_updated_date {
                display: none !important;
            }   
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



            /* Extra large devices (large desktops and monitors, 1441px and up) */
            @media only screen and (min-width: 1441px) {
                .leftSide {
                    width: 30% !important;
                }

                .rightSide {
                    width: 70% !important;
                }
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
                width: 250px;
            }

            .flightSearchContainer input {
                border: 1px solid #e4e6ef;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                font-size: 13px;
            }

            .flightSearchContainer input:focus {
                outline: none;
                border-color: #0077b6;
                box-shadow: 0 0 10px rgba(0, 119, 182, 0.2);
            }

            .searchFlight {
                cursor: pointer;
                transition: transform 0.2s ease;
            }

            .searchFlight:hover {
                transform: scale(1.1);
            }

            /* Highlight search matches in the table */
            .highlight {
                background-color: #fff3cd;
                padding: 2px;
                border-radius: 2px;
            }
                        .w-65px.mh-21px {
                width: 50px !important;
            }

            .m-0.d-flex .w-70px {
                width: 55px !important;
            }

            .two.fs-xxl-7.fs-8.text-dark.fw-bold.ps-1.w-65px.inline-flex {
                padding-left: 1.25rem !important;
                font-size: 0.8rem !important;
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

            .one.fs-xxl-8.fs-9.text-dark.ps-1.inline-flex {
                font-size: 0.75rem !important;
            }

            .favorite-icon {
                top: 2px !important;
                right: 4px !important
            }

            .fweight500 {
                font-weight: 500;
            }
             .flight-badges-container {
                position: absolute;
                bottom: 0;
                left: 0;
                width: 100%;
                background: rgba(255, 255, 255, 0.9);
                padding: 10px;
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                max-height: 100px;
                overflow-y: auto;
                z-index: 1000;
            }

            .flight-badge {
                padding: 5px 10px;
                background: #fff;
                border: 1px solid #ddd;
                border-radius: 4px;
                font-size: 12px;
                cursor: pointer;
                display: flex;
                align-items: center;
                gap: 5px;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            }

            .flight-badge:hover {
                background: #f8f9fa;
            }

            .flight-badge.active {
                border-color: #0077b6;
                background: #e6f3f8;
            }

            .flight-badge img {
                width: 16px;
                height: 16px;
            }
             .time-position {
                position: relative !important;
                height: 18px !important;
            }

            .time-span-position {
                position: absolute;
                bottom: 0px;
                top: 2px;
                font-size: 0.75rem !important;
                margin-top: 1px;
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
                <p class="mb-1">Last updated {{ $lastUpdatedTime }} </p>
                <div
                    class="midHead text-light d-flex justify-content-between w-100 align-items-center position-relative">
                    <!-- Centered Date/Time Block -->
                    <div class="position-absolute start-50 translate-middle-x w-475px text-center">
                        <span
                            class="text-white">{{ !empty(\Request::get('date')) ? \Request::get('date') : date('l, d-M-Y') }}</span>
                        <!-- <span class="px-2 timeNow" id="timeNow"></span> -->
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
                            placeholder="Search flight number, airline code...">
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
        <!-- <script src="https://unpkg.com/leaflet-rotatedmarker/leaflet.rotatedMarker.js"></script> -->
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
                    columnDefs: [{
                        targets: 0,
                        type: 'strip-html',
                        render: function(data, type, row) {
                            if (type === 'filter') {
                                // Create a temporary div to parse HTML
                                let div = document.createElement('div');
                                div.innerHTML = data;

                                // Extract all text content
                                let text = div.textContent || div.innerText || '';

                                // Extract specific flight-related information
                                let flightInfo = '';

                                // Get airline codes and flight numbers - expanded selector
                                let airlineCodes = div.querySelectorAll(
                                    '.fs-8, .fw-bold, img[alt], .text-dark');
                                airlineCodes.forEach(function(element) {
                                    // Get text content
                                    let content = element.textContent || element.innerText || '';
                                    // Also check alt attribute for airline codes
                                    let alt = element.getAttribute('alt') || '';
                                    flightInfo += ' ' + content + ' ' + alt;
                                });

                                // Get any additional flight data from spans and divs
                                let additionalInfo = div.querySelectorAll('span, div');
                                additionalInfo.forEach(function(element) {
                                    let content = element.textContent || element.innerText || '';
                                    flightInfo += ' ' + content;
                                });

                                // Extract airline codes from image filenames
                                let images = div.querySelectorAll('img');
                                images.forEach(function(img) {
                                    let src = img.getAttribute('src') || '';
                                    // Extract airline code from src if present
                                    let matches = src.match(/airline[_-]([A-Z]{2})/i);
                                    if (matches && matches[1]) {
                                        flightInfo += ' ' + matches[1];
                                    }
                                });

                                // Combine all information and clean it up
                                let searchText = (text + ' ' + flightInfo)
                                    .replace(/\s+/g, ' ') // Replace multiple spaces with single space
                                    .trim()
                                    .toUpperCase(); // Convert to uppercase for case-insensitive search

                                return searchText;
                            }
                            return data;
                        }
                    }],
                    paging: false,
                    info: false,
                    searching: true,
                    order: [],
                    search: {
                        smart: true,
                        regex: false,
                        caseInsensitive: true
                    },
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
                    columnDefs: [{
                        targets: 0,
                        type: 'strip-html',
                        render: function(data, type, row) {
                            if (type === 'filter') {
                                // Create a temporary div to parse HTML
                                let div = document.createElement('div');
                                div.innerHTML = data;

                                // Extract all text content
                                let text = div.textContent || div.innerText || '';

                                // Extract specific flight-related information
                                let flightInfo = '';

                                // Get airline codes and flight numbers - expanded selector
                                let airlineCodes = div.querySelectorAll(
                                    '.fs-8, .fw-bold, img[alt], .text-dark');
                                airlineCodes.forEach(function(element) {
                                    // Get text content
                                    let content = element.textContent || element.innerText || '';
                                    // Also check alt attribute for airline codes
                                    let alt = element.getAttribute('alt') || '';
                                    flightInfo += ' ' + content + ' ' + alt;
                                });

                                // Get any additional flight data from spans and divs
                                let additionalInfo = div.querySelectorAll('span, div');
                                additionalInfo.forEach(function(element) {
                                    let content = element.textContent || element.innerText || '';
                                    flightInfo += ' ' + content;
                                });

                                // Extract airline codes from image filenames
                                let images = div.querySelectorAll('img');
                                images.forEach(function(img) {
                                    let src = img.getAttribute('src') || '';
                                    // Extract airline code from src if present
                                    let matches = src.match(/airline[_-]([A-Z]{2})/i);
                                    if (matches && matches[1]) {
                                        flightInfo += ' ' + matches[1];
                                    }
                                });

                                // Combine all information and clean it up
                                let searchText = (text + ' ' + flightInfo)
                                    .replace(/\s+/g, ' ') // Replace multiple spaces with single space
                                    .trim()
                                    .toUpperCase(); // Convert to uppercase for case-insensitive search

                                return searchText;
                            }
                            return data;
                        }
                    }],
                    paging: false,
                    info: false,
                    searching: true,
                    order: [],
                    search: {
                        smart: true,
                        regex: false,
                        caseInsensitive: true
                    },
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
                    columnDefs: [{
                        targets: 0, // timeline_item column
                        type: 'strip-html',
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
                    columnDefs: [{
                        targets: 0, // timeline_item column
                        type: 'strip-html',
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
                const $searchInput = $('#searchAllFlights');

                // Toggle visibility on icon click
                $searchIcon.on('click', function(e) {
                    e.stopPropagation();

                    const isVisible = !$searchContainer.hasClass('d-none');

                    if (isVisible) {
                        $searchContainer.addClass('d-none');
                        // Clear search when closing
                        $searchInput.val('');
                        // Reset all tables
                        if (depFlightsTable) depFlightsTable.search('').draw();
                        if (arrFlightsTable) arrFlightsTable.search('').draw();
                        if (allFlightsTable) allFlightsTable.search('').draw();
                        if (cancelledFlightsTable) cancelledFlightsTable.search('').draw();
                    } else {
                        $searchContainer.removeClass('d-none');
                        // Focus the search input
                        $searchInput.focus();

                        // Use setTimeout to let this click finish before listening to outside clicks
                        setTimeout(() => {
                            $(document).one('click.closeSearch', function(event) {
                                if (!$(event.target).closest(
                                        '.flightSearchContainer, .searchFlight').length) {
                                    $searchContainer.addClass('d-none');
                                    // Clear search when closing
                                    $searchInput.val('');
                                    // Reset all tables
                                    if (depFlightsTable) depFlightsTable.search('').draw();
                                    if (arrFlightsTable) arrFlightsTable.search('').draw();
                                    if (allFlightsTable) allFlightsTable.search('').draw();
                                    if (cancelledFlightsTable) cancelledFlightsTable.search('')
                                        .draw();
                                }
                            });
                        }, 0);
                    }
                });

                // Prevent click inside input from closing
                $searchContainer.on('click', function(e) {
                    e.stopPropagation();
                });

                // Handle search input
                $searchInput.on('keyup', function() {
                    const searchValue = $(this).val();

                    // Apply search to all tables
                    if (depFlightsTable) depFlightsTable.search(searchValue).draw();
                    if (arrFlightsTable) arrFlightsTable.search(searchValue).draw();
                    if (allFlightsTable) allFlightsTable.search(searchValue).draw();
                    if (cancelledFlightsTable) cancelledFlightsTable.search(searchValue).draw();
                });

                // ESC closes search
                $(document).on('keydown', function(e) {
                    if (e.key === 'Escape') {
                        $searchContainer.addClass('d-none');
                        // Clear search when closing
                        $searchInput.val('');
                        // Reset all tables
                        if (depFlightsTable) depFlightsTable.search('').draw();
                        if (arrFlightsTable) arrFlightsTable.search('').draw();
                        if (allFlightsTable) allFlightsTable.search('').draw();
                        if (cancelledFlightsTable) cancelledFlightsTable.search('').draw();
                    }
                });

                anyChange();

                // Update search functionality to handle both tables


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
                var date = "{{ !empty(\Request::get('date')) ? \Request::get('date') : date('d-M-Y') }}";
                // alert(date);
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

            var countryName = "{{ $country_name }}";
            // var countryName = "Frankfurt";

            // console.log(countryName);
            // Country and city coordinates mapping
            var locationCoordinates = {
                // Cities
                'Frankfurt': {
                    lat: 50.1109,
                    lng: 8.6821,
                    zoom: 9
                },
                'Munich': {
                    lat: 48.1351,
                    lng: 11.5820,
                    zoom: 9
                },
                'Berlin': {
                    lat: 52.5200,
                    lng: 13.4050,
                    zoom: 9
                },
                'Hamburg': {
                    lat: 53.5511,
                    lng: 9.9937,
                    zoom: 9
                },
                // Countries
                'Germany': {
                    lat: 51.1657,
                    lng: 10.4515,
                    zoom: 6
                },
                'France': {
                    lat: 46.2276,
                    lng: 2.2137,
                    zoom: 6
                },
                'Italy': {
                    lat: 41.8719,
                    lng: 12.5674,
                    zoom: 6
                },
                'Spain': {
                    lat: 40.4637,
                    lng: -3.7492,
                    zoom: 6
                },
                'United Kingdom': {
                    lat: 55.3781,
                    lng: -3.4360,
                    zoom: 5
                },
                'Netherlands': {
                    lat: 52.1326,
                    lng: 5.2913,
                    zoom: 7
                },
                'Belgium': {
                    lat: 50.8503,
                    lng: 4.3517,
                    zoom: 7
                },
                'Switzerland': {
                    lat: 46.8182,
                    lng: 8.2275,
                    zoom: 7
                },
                'Austria': {
                    lat: 47.5162,
                    lng: 14.5501,
                    zoom: 7
                },
                'Poland': {
                    lat: 51.9194,
                    lng: 19.1451,
                    zoom: 6
                },
                'Czech Republic': {
                    lat: 49.8175,
                    lng: 15.4730,
                    zoom: 7
                },
                'Portugal': {
                    lat: 39.3999,
                    lng: -8.2245,
                    zoom: 6
                }
            };

            // Get coordinates for the selected location, default to Germany if not found
            var mapConfig = locationCoordinates[countryName] || {
                lat: 51.1657,
                lng: 10.4515,
                zoom: 6
            };

            // Initialize map with dynamic coordinates
            var map = L.map('map', {
                attributionControl: false // We'll add our own attribution control
            }).setView([mapConfig.lat, mapConfig.lng], mapConfig.zoom);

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
            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://carto.com/attributions">CARTO</a> | &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // Add zoom controls
            // Remove default zoom controls
            map.removeControl(map.zoomControl);

            // Add custom zoom control
            var customZoomControl = L.control({
                position: 'bottomright'
            });

            customZoomControl.onAdd = function(map) {
                var div = L.DomUtil.create('div', 'custom-zoom-control');
                div.innerHTML = `
                    <div class="zoom-button" title="Zoom In">
                        <button class="zoom-btn" id="zoom-in-btn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                        </button>
                    </div>
                    <div class="zoom-button" title="Zoom Out">
                        <button class="zoom-btn" id="zoom-out-btn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                        </button>
                    </div>
                `;

                // Add click handlers
                setTimeout(function() {
                    document.getElementById('zoom-in-btn').addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        map.setZoom(map.getZoom() + 1);
                    });

                    document.getElementById('zoom-out-btn').addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        map.setZoom(map.getZoom() - 1);
                    });
                }, 100);

                return div;
            };

            customZoomControl.addTo(map);

            // Calculate bearing between two points (for aircraft rotation)
            function calculateBearing(lat1, lng1, lat2, lng2) {
                const toRadians = (degrees) => degrees * (Math.PI / 180);
                const toDegrees = (radians) => radians * (180 / Math.PI);

                const deltaLng = toRadians(lng2 - lng1);
                const lat1Rad = toRadians(lat1);
                const lat2Rad = toRadians(lat2);

                const y = Math.sin(deltaLng) * Math.cos(lat2Rad);
                const x = Math.cos(lat1Rad) * Math.sin(lat2Rad) - Math.sin(lat1Rad) * Math.cos(lat2Rad) * Math.cos(
                    deltaLng);

                let bearing = toDegrees(Math.atan2(y, x));
                return (bearing + 360) % 360; // Normalize to 0-360 degrees
            }

            // Check if two rectangles overlap
            function rectanglesOverlap(rect1, rect2) {
                return !(rect1.right < rect2.left ||
                    rect2.right < rect1.left ||
                    rect1.bottom < rect2.top ||
                    rect2.bottom < rect1.top);
            }

            // Calculate position near aircraft tail based on rotation
            function calculateTailPosition(rotation, distance = 60) {
                // Convert rotation to radians and adjust for tail position (180 degrees from nose)
                const tailAngle = ((rotation + 180) % 360) * (Math.PI / 180);

                // Calculate offset with precise distance for tail alignment
                return {
                    x: Math.cos(tailAngle) * distance,
                    y: Math.sin(tailAngle) * distance
                };
            }

            // Find best position for badge to avoid collisions
            function findBestBadgePosition(marker, existingBadges, map, aircraftRotation = 0) {
                const markerPoint = map.latLngToContainerPoint(marker.getLatLng());
                const BADGE_WIDTH = 120;
                const BADGE_HEIGHT = 25;
                const MIN_SPACING = 20; // Increased spacing
                const BASE_DISTANCE = 80; // Increased base distance
                const MAX_ATTEMPTS = 24; // More position attempts

                // Define multiple position strategies
                const strategies = [
                    // Strategy 1: Tail-based positioning with rotation
                    {
                        name: 'tail',
                        generatePositions: function() {
                            const positions = [];
                            const tailAngle = ((aircraftRotation + 180) % 360) * (Math.PI / 180);

                            // Multiple distances from aircraft
                            for (let distance = BASE_DISTANCE; distance <= BASE_DISTANCE * 2; distance +=
                                20) {
                                // Multiple angles around the tail
                                for (let angleOffset = -60; angleOffset <= 60; angleOffset += 15) {
                                    const angle = tailAngle + (angleOffset * Math.PI / 180);
                                    const offset = {
                                        x: Math.cos(angle) * distance,
                                        y: Math.sin(angle) * distance
                                    };

                                    positions.push({
                                        anchor: [60 - offset.x, 15 - offset.y],
                                        offset: offset,
                                        distance: distance,
                                        angle: angleOffset
                                    });
                                }
                            }
                            return positions;
                        }
                    },

                    // Strategy 2: Cardinal directions
                    {
                        name: 'cardinal',
                        generatePositions: function() {
                            const positions = [];
                            const directions = [{
                                    x: 0,
                                    y: -1,
                                    name: 'top'
                                }, // Top
                                {
                                    x: 1,
                                    y: 0,
                                    name: 'right'
                                }, // Right
                                {
                                    x: 0,
                                    y: 1,
                                    name: 'bottom'
                                }, // Bottom
                                {
                                    x: -1,
                                    y: 0,
                                    name: 'left'
                                } // Left
                            ];

                            for (let distance = BASE_DISTANCE; distance <= BASE_DISTANCE * 2; distance +=
                                30) {
                                directions.forEach(dir => {
                                    const offset = {
                                        x: dir.x * distance,
                                        y: dir.y * distance
                                    };

                                    positions.push({
                                        anchor: [60 - offset.x, 15 - offset.y],
                                        offset: offset,
                                        distance: distance,
                                        direction: dir.name
                                    });
                                });
                            }
                            return positions;
                        }
                    },

                    // Strategy 3: Spiral positioning
                    {
                        name: 'spiral',
                        generatePositions: function() {
                            const positions = [];
                            let angle = 0;
                            let distance = BASE_DISTANCE;

                            for (let i = 0; i < 16; i++) {
                                const radians = angle * Math.PI / 180;
                                const offset = {
                                    x: Math.cos(radians) * distance,
                                    y: Math.sin(radians) * distance
                                };

                                positions.push({
                                    anchor: [60 - offset.x, 15 - offset.y],
                                    offset: offset,
                                    distance: distance,
                                    angle: angle
                                });

                                angle += 22.5; // 16 positions around circle
                                if (i % 8 === 7) distance += 25; // Increase distance every 8 positions
                            }
                            return positions;
                        }
                    }
                ];

                // Test all position strategies
                for (let strategy of strategies) {
                    const positions = strategy.generatePositions();

                    for (let position of positions) {
                        const testPoint = {
                            x: markerPoint.x + position.offset.x,
                            y: markerPoint.y + position.offset.y
                        };

                        const testRect = {
                            left: testPoint.x - BADGE_WIDTH / 2 - MIN_SPACING,
                            top: testPoint.y - BADGE_HEIGHT / 2 - MIN_SPACING,
                            right: testPoint.x + BADGE_WIDTH / 2 + MIN_SPACING,
                            bottom: testPoint.y + BADGE_HEIGHT / 2 + MIN_SPACING
                        };

                        // Check if position is within map bounds
                        const mapSize = map.getSize();
                        if (testRect.left < 0 || testRect.top < 0 ||
                            testRect.right > mapSize.x || testRect.bottom > mapSize.y) {
                            continue; // Skip positions outside map
                        }

                        // Check for collisions with existing badges
                        let collides = false;
                        for (let existingBadge of existingBadges) {
                            if (rectanglesOverlap(testRect, existingBadge.rect)) {
                                collides = true;
                                break;
                            }
                        }

                        if (!collides) {
                            return {
                                anchor: position.anchor,
                                className: 'badge-tail',
                                rect: testRect,
                                strategy: strategy.name,
                                position: position
                            };
                        }
                    }
                }

                // Ultimate fallback - force position above aircraft with dynamic spacing
                const fallbackDistance = BASE_DISTANCE + (existingBadges.length * 40);
                const fallbackRect = {
                    left: markerPoint.x - BADGE_WIDTH / 2 - MIN_SPACING,
                    top: markerPoint.y - fallbackDistance - BADGE_HEIGHT - MIN_SPACING,
                    right: markerPoint.x + BADGE_WIDTH / 2 + MIN_SPACING,
                    bottom: markerPoint.y - fallbackDistance + MIN_SPACING
                };

                return {
                    anchor: [60, 15 + fallbackDistance],
                    className: 'badge-tail',
                    rect: fallbackRect,
                    strategy: 'fallback'
                };
            }

            // Create aircraft icon function
            function createAircraftIcon(rotation = 0) {
                return L.icon({
                    iconUrl: '/aircraft.png',
                    iconSize: [28, 28],
                    iconAnchor: [14, 14],
                    className: `aircraft-icon aircraft-rotation-${Math.round(rotation)}`
                });
            }

            // Aircraft icon colors (keeping original logic)
            var purpleIcon = createAircraftIcon();
            var blueIcon = createAircraftIcon();
            var cyanIcon = createAircraftIcon();

            // Flight data - use existing data if available
            var flightData = JSON.parse('{!! addslashes(json_encode($loginLocations)) !!}');
            var markers = {};
            var existingBadges = []; // Track badge positions for collision detection

            function createMarkerWithLabel(point, iconColor, index) {
                console.log('point createMarkerWithLabel', point.tooltip_html_2);

                // Calculate aircraft rotation towards destination using schd_to
                let rotation = 0;
                if (point.flight_position?.schd_to && point.airport_coordinates) {
                    const destAirportCode = point.flight_position.schd_to;
                    const destAirport = point.airport_coordinates[destAirportCode];
                    if (destAirport) {
                        rotation = calculateBearing(
                            point.flight_position.lat,
                            point.flight_position.lon,
                            destAirport.lat,
                            destAirport.lng
                        );
                        console.log(`Aircraft rotating towards ${destAirportCode}: ${rotation}°`);
                    } else {
                        console.log(`Destination airport ${destAirportCode} not found in coordinates`);
                    }
                } else {
                    console.log('Missing schd_to or airport_coordinates data');
                }

                // Create marker with calculated rotation and higher z-index
                const aircraftIcon = createAircraftIcon(rotation);
                const marker = L.marker([point.flight_position.lat, point.flight_position.lon], {
                    icon: aircraftIcon,
                    zIndexOffset: 2000 // Much higher z-index to ensure aircraft is always on top
                });

                // Find best position for badge to avoid collisions (pass rotation for tail calculation)
                const badgePosition = findBestBadgePosition(marker, existingBadges, map, rotation);

                // Create label using L.divIcon with calculated position and lower z-index
                const label = L.marker([point.flight_position.lat, point.flight_position.lon], {
                    icon: L.divIcon({
                        className: `flight-label ${badgePosition.className}`,
                        html: point.tooltip_html_2,
                        iconSize: [120, 25],
                        iconAnchor: badgePosition.anchor
                    }),
                    zIndexOffset: 100 // Much lower z-index than aircraft
                });

                // Apply rotation and z-index via CSS after marker is added to map
                setTimeout(() => {
                    const iconElement = marker.getElement();
                    if (iconElement) {
                        iconElement.style.transform += ` rotate(${rotation}deg)`;
                        iconElement.style.zIndex = '2001'; // Ensure aircraft stays on top
                        iconElement.style.position = 'relative';
                    }

                    // Ensure label has lower z-index
                    const labelElement = label.getElement();
                    if (labelElement) {
                        labelElement.style.zIndex = '100';
                        labelElement.style.position = 'relative';
                    }
                }, 100);

                // Store badge position for future collision detection
                existingBadges.push({
                    rect: badgePosition.rect,
                    marker: marker,
                    label: label,
                    rotation: rotation
                });

                // Create a layer group with marker added after label to ensure proper layering
                const group = L.layerGroup([label, marker]); // Label first, marker second for proper z-index

                // Add popup to marker
                const tooltipContent = $(point.content).attr('title');
                marker.bindPopup(tooltipContent || point.content, {
                    maxWidth: 300,
                    autoPan: true,
                    className: 'custom-popup'
                });

                marker.on('mouseover', function(e) {
                    this.openPopup();
                    // Ensure aircraft stays on top during hover
                    if (this.getElement()) {
                        this.getElement().style.zIndex = '2002';
                    }
                });

                marker.on('mouseout', function(e) {
                    this.closePopup();
                    // Restore normal z-index
                    if (this.getElement()) {
                        this.getElement().style.zIndex = '2001';
                    }
                });

                return group;
            }

            // Add markers with labels to map
            flightData.forEach(function(point, index) {
                if (point.flight_position?.lat && point.flight_position?.lon) {
                    let iconColor;
                    switch (index % 3) {
                        case 0:
                            iconColor = 'purple';
                            break;
                        case 1:
                            iconColor = 'blue';
                            break;
                        default:
                            iconColor = 'cyan';
                    }

                    const markerGroup = createMarkerWithLabel(point, iconColor, index);
                    markerGroup.addTo(map);

                    // Use index as unique identifier since flight_id might not be available
                    const markerId = point.flight_position?.flight_id || `marker_${index}`;
                    markers[markerId] = markerGroup;
                }
            });

            // Debounce function to prevent too many rapid updates
            let repositionTimeout;

            function debouncedReposition() {
                clearTimeout(repositionTimeout);
                repositionTimeout = setTimeout(() => {
                    repositionAllBadges();
                }, 150);
            }

            // Update badge positions when map is zoomed or panned
            map.on('zoomend moveend', debouncedReposition);

            // Also reposition on zoom start to provide immediate feedback
            map.on('zoomstart', function() {
                clearTimeout(repositionTimeout);
                setTimeout(() => {
                    repositionAllBadges();
                }, 50);
            });

            // Function to reposition all badges without overlaps
            function repositionAllBadges() {
                existingBadges = []; // Clear existing positions
                const badgeData = []; // Store data for sorting by priority

                // First pass: collect all badge data
                flightData.forEach(function(point, index) {
                    const markerId = point.flight_position?.flight_id || `marker_${index}`;
                    if (point.flight_position?.lat && point.flight_position?.lon && markers[markerId]) {
                        const markerGroup = markers[markerId];
                        const layers = markerGroup.getLayers();

                        if (layers.length >= 2) {
                            const label = layers[0]; // Badge label (first in group)
                            const marker = layers[1]; // Aircraft marker (second in group)

                            // Get the current rotation from the marker's element
                            const iconElement = marker.getElement();
                            let currentRotation = 0;
                            if (iconElement) {
                                const transform = iconElement.style.transform;
                                const rotateMatch = transform.match(/rotate\(([-\d.]+)deg\)/);
                                if (rotateMatch) {
                                    currentRotation = parseFloat(rotateMatch[1]);
                                }
                            }

                            // Recalculate rotation only if destination data exists and rotation is not already set
                            if (!currentRotation && point.flight_position?.schd_to && point
                                .airport_coordinates) {
                                const destAirportCode = point.flight_position.schd_to;
                                const destAirport = point.airport_coordinates[destAirportCode];
                                if (destAirport) {
                                    currentRotation = calculateBearing(
                                        point.flight_position.lat,
                                        point.flight_position.lon,
                                        destAirport.lat,
                                        destAirport.lng
                                    );
                                }
                            }

                            // Calculate priority based on screen position (top-left has highest priority)
                            const markerPoint = map.latLngToContainerPoint(marker.getLatLng());
                            const priority = markerPoint.x + markerPoint.y;

                            badgeData.push({
                                point: point,
                                index: index,
                                markerId: markerId,
                                label: label,
                                marker: marker,
                                currentRotation: currentRotation,
                                priority: priority
                            });
                        }
                    }
                });

                // Sort by priority (top-left gets positioned first)
                badgeData.sort((a, b) => a.priority - b.priority);

                // Second pass: position badges in priority order
                badgeData.forEach(function(data) {
                    // Find new position for this badge
                    const badgePosition = findBestBadgePosition(data.marker, existingBadges, map, data
                        .currentRotation);

                    // Update label position
                    data.label.setIcon(L.divIcon({
                        className: `flight-label ${badgePosition.className}`,
                        html: data.point.tooltip_html_2,
                        iconSize: [120, 25],
                        iconAnchor: badgePosition.anchor
                    }));

                    // Track this badge position immediately
                    existingBadges.push({
                        rect: badgePosition.rect,
                        marker: data.marker,
                        label: data.label,
                        rotation: data.currentRotation,
                        strategy: badgePosition.strategy
                    });

                    // Preserve rotation and ensure proper z-index after repositioning
                    setTimeout(() => {
                        const iconElement = data.marker.getElement();
                        if (iconElement) {
                            // Remove any existing rotation first
                            let baseTransform = iconElement.style.transform.replace(
                                /rotate\([^)]*\)/, '').trim();
                            // Add the rotation back
                            iconElement.style.transform =
                                `${baseTransform} rotate(${data.currentRotation}deg)`;
                            iconElement.style.zIndex = '2001';
                            iconElement.style.position = 'relative';
                        }

                        const labelElement = data.label.getElement();
                        if (labelElement) {
                            labelElement.style.zIndex = '100';
                            labelElement.style.position = 'relative';
                        }
                    }, 10);
                });
            }

            var style = document.createElement('style');
            style.textContent = `
                /* Aircraft positioning */
              

                /* Badge styling */
                .flight-label {
                    background: transparent;
                    border: none;
                    z-index: 100 !important;
                    position: relative !important;
                    pointer-events: none;
                    display: flex;
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 6px;
                }

                .flight-label .fs-8,
                .flight-label .last_updated_date_class {
                    background: rgba(50, 50, 50, 0.95) !important;
                    color: white !important;
                    padding: 6px 10px;
                    border-radius: 4px;
                    font-size: 11px;
                    white-space: nowrap;
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    box-shadow: 0 3px 8px rgba(0,0,0,0.3);
                    text-align: left;
                    pointer-events: none;
                    min-width: 80px;
                    position: relative;
                    font-weight: bold;
                    line-height: 1.2;
                    z-index: 100 !important;
                    margin-left: 20px;
                    display: inline-block;
                    transition: all 0.3s ease;
                    backdrop-filter: blur(2px);
                }

                /* Tail connection line */
                .badge-tail .fs-8::before,
                .badge-tail .last_updated_date_class::before {
                    content: '';
                    position: absolute;
                    top: 50%;
                    left: -20px;
                    width: 20px;
                    height: 2px;
                    background: rgba(50, 50, 50, 0.95);
                    transform: translateY(-50%);
                }

                /* Arrow indicator */
                .badge-tail .fs-8::after,
                .badge-tail .last_updated_date_class::after {
                    content: '';
                    position: absolute;
                    top: 50%;
                    left: -8px;
                    transform: translateY(-50%);
                    width: 0;
                    height: 0;
                    border-top: 6px solid transparent;
                    border-bottom: 6px solid transparent;
                    border-right: 8px solid rgba(50, 50, 50, 0.95);
                }

                /* Sequential badge spacing */
                .flight-label > div:not(:first-child) {
                    margin-top: 4px;
                }

                /* Z-index handling */
                .leaflet-marker-pane {
                    position: relative;
                    z-index: 1;
                }

                .leaflet-map-pane .leaflet-marker-pane .aircraft-icon {
                    z-index: 2001 !important;
                   position: relative !important;
                    top: 19px;
                    left: 9px;
                }

                /* Event handling */
                .flight-label, 
                .flight-label * {
                    pointer-events: none !important;
                    user-select: none;
                }

                /* Aircraft icon styling */
                .aircraft-icon {
                    pointer-events: auto !important;
                    cursor: pointer;
                    transform-origin: center center;
                    transition: transform 0.3s ease;
                    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
                }

                /* Zoom controls */
                .custom-zoom-control {
                    position: absolute;
                    bottom: 20px;
                    right: 20px;
                    background: white;
                    border-radius: 8px;
                    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
                    padding: 4px;
                    z-index: 1000;
                }

                .zoom-button {
                    width: 36px;
                    height: 36px;
                    background: white;
                    border: none;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    cursor: pointer;
                    transition: background-color 0.2s;
                }

                .zoom-button:first-child {
                    border-bottom: 1px solid #eee;
                }

                .zoom-button:hover {
                    background-color: #f8f9fa;
                }

                .zoom-btn {
                    border: none;
                    background: none;
                    color: #495057;
                    width: 100%;
                    height: 100%;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    padding: 0;
                }

                .zoom-btn:focus {
                    outline: none;
                }
            `;
            document.head.appendChild(style);
        });
    </script>

</x-fullscreen-layout>
