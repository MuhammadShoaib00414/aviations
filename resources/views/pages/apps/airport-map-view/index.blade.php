<x-fullscreen-layout>
    @php
    $country = App\Models\ClientConfiguration::first()->value('country_code');
    @endphp
    @section('title')
        Map View -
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
            @media (min-width: 992px) {

                .modal-lg,
                .modal-xl {
                    --bs-modal-width: 1700px !important;
                }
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

            .-last_updated_date_class {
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

            .timeline-desc.mt-1.w-370px.redLine::before {

                content: "";

                position: absolute;

                width: 7px;

                min-height: 48.75px;

                background-color: #eb2226;

                border: 0.2px solid #ebecee;

                top: 0px;

                left: 0px;

            }



            .timeline-desc.mt-1.cancelled.redLine::before {

                content: "";

                position: absolute;

                width: 7px;

                min-height: 67px;

                background-color: #eb2226;

                border: 1px solid #ebecee;

                top: 0px;

                left: 0px;

            }



            .timeline-desc.mt-1.w-370px.greenLine::before {

                content: "";

                position: absolute;

                width: 7px;

                min-height: 48.75px;

                background-color: rgb(12, 175, 85) !important;

                border: 0.2px solid #ebecee;

                top: 0px;

                left: 0px;

            }



            .timeline-desc.mt-1.cancelled.greenLine::before {

                content: "";

                position: absolute;

                width: 7px;

                min-height: 67px;

                background-color: rgb(12, 175, 85) !important;

                border: 1px solid #ebecee;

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

            .ps-2.text-dark.fs-xxl-8.fs-9.w-75px.fw-semibold.time-position.mt-1 {
                width: 62px !important;
            }

            .text-danger.fw-semibold.fs-xxl-8.fs-9.align-items {
                font-size: 0.75rem !important;
                margin-right: -0.75rem !important
            }

            .text-success.fw-semibold.fs-xxl-8.fs-9.align-items {
                font-size: 0.75rem !important;
                margin-right: -0.75rem !important
            }
              .text-danger.fw-semibold.fs-xxl-8.fs-9.align-items.ms-2 {
                font-size: 0.75rem !important;
                margin-right: 0px !important
            }
              .text-success.fw-semibold.fs-xxl-8.fs-9.align-items.ms-2 {
                font-size: 0.75rem !important;
                margin-right: 0px !important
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
               .text-red {
                color: #d80202 !important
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
                    @php
                        $airports = collect($airports);
                        $currentUrl = config('app.url');
                        
                        if ($currentUrl === 'https://asg.avsysdev.com') {
                            $airports = $airports->where('iata_code', 'GND');
                        }
                    @endphp

                    @if ($currentUrl !== 'https://asg.avsysdev.com')
                        <a href="javascript:void(0)"
                            class="airport-link text-light {{ !request()->has('airport_id') ? 'fw-bold text-primary' : '' }}"
                            data-airport-id="all">ALL</a>
                        @if (count($airports) > 0)
                            |
                        @endif
                    @endif
                    
                    @foreach ($airports as $airport)
                        <a href="javascript:void(0)"
                            class="airport-link text-light {{ request()->airport_id == $airport->id ? 'fw-bold text-primary' : '' }}"
                            data-airport-id="{{ $airport->id }}">{{ $airport->iata_code }}</a>
                        @if (!$loop->last)
                            |
                        @endif
                    @endforeach

                    @if ($currentUrl === 'https://asg.avsysdev.com')
                    <a href="javascript:void(0)"
                        class="airport-link text-light {{ request()->airport_id == 'TGPY' ? 'fw-bold text-primary' : '' }}"
                        data-airport-id="TGPY">| TGPY</a>
                   
                @endif

                </div>
                <p class="mb-1">Last updated {{ $lastUpdatedTime }} </p>
                <div
                    class="midHead text-light d-flex justify-content-between w-100 align-items-center position-relative">
                    <!-- Centered Date/Time Block -->
                    <div class="position-absolute start-50 translate-middle-x w-475px text-center">
                        <span
                            class="text-white">{{ !empty(\Request::get('date')) ? \Request::get('date') : date('l, d-M-Y') }}</span>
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
                            placeholder="Search flight number, airline code...">
                    </form>
                </div>
            </div>
            <div class="map position-relative w-100">
                <div style="position: relative; padding-bottom:75%; height: 0; overflow: hidden;">
                    <div id="map" style="position: absolute; top: 0; left: 0; width: 100%; height: 90%; border: 0;">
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
        <script
            src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>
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
                        render: function (data, type, row) {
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
                                airlineCodes.forEach(function (element) {
                                    // Get text content
                                    let content = element.textContent || element.innerText || '';
                                    // Also check alt attribute for airline codes
                                    let alt = element.getAttribute('alt') || '';
                                    flightInfo += ' ' + content + ' ' + alt;
                                });

                                // Get any additional flight data from spans and divs
                                let additionalInfo = div.querySelectorAll('span, div');
                                additionalInfo.forEach(function (element) {
                                    let content = element.textContent || element.innerText || '';
                                    flightInfo += ' ' + content;
                                });

                                // Extract airline codes from image filenames
                                let images = div.querySelectorAll('img');
                                images.forEach(function (img) {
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
                    drawCallback: function (settings) {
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
                        render: function (data, type, row) {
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
                                airlineCodes.forEach(function (element) {
                                    // Get text content
                                    let content = element.textContent || element.innerText || '';
                                    // Also check alt attribute for airline codes
                                    let alt = element.getAttribute('alt') || '';
                                    flightInfo += ' ' + content + ' ' + alt;
                                });

                                // Get any additional flight data from spans and divs
                                let additionalInfo = div.querySelectorAll('span, div');
                                additionalInfo.forEach(function (element) {
                                    let content = element.textContent || element.innerText || '';
                                    flightInfo += ' ' + content;
                                });

                                // Extract airline codes from image filenames
                                let images = div.querySelectorAll('img');
                                images.forEach(function (img) {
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
                    drawCallback: function (settings) {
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
                    drawCallback: function (settings) {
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

                $('#searchAllFlight').on('keyup', function () {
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
                    drawCallback: function (settings) {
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

                $('#searchCancelledFlight').on('keyup', function () {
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

            $(document).ready(function () {
                const $searchContainer = $('.flightSearchContainer');
                const $searchIcon = $('.searchFlight');
                const $searchInput = $('#searchAllFlights');

                // Toggle visibility on icon click
                $searchIcon.on('click', function (e) {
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
                            $(document).one('click.closeSearch', function (event) {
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
                $searchContainer.on('click', function (e) {
                    e.stopPropagation();
                });

                // Handle search input
                $searchInput.on('keyup', function () {
                    const searchValue = $(this).val();

                    // Apply search to all tables
                    if (depFlightsTable) depFlightsTable.search(searchValue).draw();
                    if (arrFlightsTable) arrFlightsTable.search(searchValue).draw();
                    if (allFlightsTable) allFlightsTable.search(searchValue).draw();
                    if (cancelledFlightsTable) cancelledFlightsTable.search(searchValue).draw();
                });

                // ESC closes search
                $(document).on('keydown', function (e) {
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
                $(document).on('click', '.airport-link', function (e) {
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

                    loadFlightsInterval = setInterval(function () {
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
                loadFlightsInterval = setInterval(function () {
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
                    success: function (data) {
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
                    success: function (response) {
                        $('.flightcommdetailget').empty();
                        $('.flightcommdetailget').html(response);

                        if (loadChatsInterval) {
                            clearInterval(loadChatsInterval);
                        }

                        firstLoad = 0;
                        get_chat(flight_id);
                        seenMessage(flight_id);
                        // get_attach(flight_id);
                        loadChatsInterval = setInterval(function () {
                            get_chat(flight_id);
                        }, 5000000);

                    },
                    error: function () {
                        alert('An error occurred while fetching flight details.');
                    },
                });
            }
        </script>
    @endpush
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            var latlong = @json($latlong);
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
            var mapConfig = latlong || {
                lat: 51.1657,
                lng: 10.4515,
                zoom: 6
            };

            // Store initial zoom level and set minimum zoom limit
            var initialZoom = mapConfig.zoom;
            var minZoom = Math.max(1, initialZoom - 4); // 4 steps down from initial zoom
            var maxZoom = 18; // Maximum zoom level

            // Initialize map with dynamic coordinates and zoom restrictions
            var map = L.map('map', {
                attributionControl: false, // We'll add our own attribution control
                minZoom: minZoom, // Set minimum zoom for all zoom methods
                maxZoom: maxZoom  // Set maximum zoom for all zoom methods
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
            osMapTitle.onAdd = function (map) {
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

            customZoomControl.onAdd = function (map) {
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

                // Function to update button states
                function updateZoomButtons() {
                    var currentZoom = map.getZoom();
                    var zoomInBtn = document.getElementById('zoom-in-btn');
                    var zoomOutBtn = document.getElementById('zoom-out-btn');

                    if (zoomInBtn && zoomOutBtn) {
                        // Disable zoom in if at max zoom
                        if (currentZoom >= maxZoom) {
                            zoomInBtn.disabled = true;
                            zoomInBtn.style.opacity = '0.5';
                            zoomInBtn.style.cursor = 'not-allowed';
                        } else {
                            zoomInBtn.disabled = false;
                            zoomInBtn.style.opacity = '1';
                            zoomInBtn.style.cursor = 'pointer';
                        }

                        // Disable zoom out if at minimum zoom (4 steps from initial)
                        if (currentZoom <= minZoom) {
                            zoomOutBtn.disabled = true;
                            zoomOutBtn.style.opacity = '0.5';
                            zoomOutBtn.style.cursor = 'not-allowed';
                        } else {
                            zoomOutBtn.disabled = false;
                            zoomOutBtn.style.opacity = '1';
                            zoomOutBtn.style.cursor = 'pointer';
                        }
                    }
                }

                // Add click handlers
                setTimeout(function () {
                    var zoomInBtn = document.getElementById('zoom-in-btn');
                    var zoomOutBtn = document.getElementById('zoom-out-btn');

                    if (zoomInBtn) {
                        zoomInBtn.addEventListener('click', function (e) {
                            e.preventDefault();
                            e.stopPropagation();
                            if (!this.disabled && map.getZoom() < maxZoom) {
                                map.setZoom(map.getZoom() + 1);
                            }
                        });
                    }

                    if (zoomOutBtn) {
                        zoomOutBtn.addEventListener('click', function (e) {
                            e.preventDefault();
                            e.stopPropagation();
                            if (!this.disabled && map.getZoom() > minZoom) {
                                map.setZoom(map.getZoom() - 1);
                            }
                        });
                    }

                    // Initial button state update
                    updateZoomButtons();

                    // Update button states on zoom changes
                    map.on('zoomend', updateZoomButtons);
                }, 100);

                return div;
            };

            customZoomControl.addTo(map);

            // Remove problematic zoom event listener that could interfere with zoom operations
            // Zoom limits are already enforced by the map's minZoom and maxZoom options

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
                const MIN_SPACING = 15;

                // Calculate minimum distance based on zoom level to prevent overlap
                const currentZoom = map.getZoom();
                const zoomFactor = Math.max(0.5, Math.min(3, currentZoom / 8)); // Better zoom scaling
                const MIN_DISTANCE = Math.max(0, 0 * zoomFactor); // Dynamic minimum distance from aircraft center

                // Calculate exact tail position based on aircraft rotation
                const tailAngle = ((aircraftRotation + 180) % 360) * (Math.PI / 180);
                const tailDistance = MIN_DISTANCE;

                // Primary tail position (directly behind aircraft)
                const primaryTailOffset = {
                    x: Math.cos(tailAngle) * tailDistance,
                    y: Math.sin(tailAngle) * tailDistance
                };

                const primaryTailPoint = {
                    x: markerPoint.x + primaryTailOffset.x,
                    y: markerPoint.y + primaryTailOffset.y
                };

                const primaryTailRect = {
                    left: primaryTailPoint.x - BADGE_WIDTH / 2 - MIN_SPACING,
                    top: primaryTailPoint.y - BADGE_HEIGHT / 2 - MIN_SPACING,
                    right: primaryTailPoint.x + BADGE_WIDTH / 2 + MIN_SPACING,
                    bottom: primaryTailPoint.y + BADGE_HEIGHT / 2 + MIN_SPACING
                };

                // Check if primary tail position is within map bounds
                const mapSize = map.getSize();
                const isWithinBounds = primaryTailRect.left >= 0 && primaryTailRect.top >= 0 &&
                    primaryTailRect.right <= mapSize.x && primaryTailRect.bottom <= mapSize.y;

                // Check for collisions with existing badges at primary position
                let primaryCollides = false;
                if (isWithinBounds) {
                    for (let existingBadge of existingBadges) {
                        if (rectanglesOverlap(primaryTailRect, existingBadge.rect)) {
                            primaryCollides = true;
                            break;
                        }
                    }
                }

                // If primary position is clear, use it
                if (isWithinBounds && !primaryCollides) {
                    return {
                        anchor: [60 - primaryTailOffset.x, 15 - primaryTailOffset.y],
                        className: 'badge-tail',
                        rect: primaryTailRect,
                        strategy: 'primary-tail'
                    };
                }

                // Generate alternative tail positions with slight offsets
                const alternativePositions = [];

                for (let angleOffset = -45; angleOffset <= 45; angleOffset += 15) {
                    for (let distanceMultiplier = 1.2; distanceMultiplier <= 2.0; distanceMultiplier += 0.3) {
                        const adjustedAngle = tailAngle + (angleOffset * Math.PI / 180);
                        const adjustedDistance = tailDistance * distanceMultiplier;

                        const offset = {
                            x: Math.cos(adjustedAngle) * adjustedDistance,
                            y: Math.sin(adjustedAngle) * adjustedDistance
                        };

                        const testPoint = {
                            x: markerPoint.x + offset.x,
                            y: markerPoint.y + offset.y
                        };

                        const testRect = {
                            left: testPoint.x - BADGE_WIDTH / 2 - MIN_SPACING,
                            top: testPoint.y - BADGE_HEIGHT / 2 - MIN_SPACING,
                            right: testPoint.x + BADGE_WIDTH / 2 + MIN_SPACING,
                            bottom: testPoint.y + BADGE_HEIGHT / 2 + MIN_SPACING
                        };

                        alternativePositions.push({
                            anchor: [60 - offset.x, 15 - offset.y],
                            offset: offset,
                            rect: testRect,
                            distance: adjustedDistance,
                            angleOffset: angleOffset
                        });
                    }
                }

                // Test alternative positions
                for (let position of alternativePositions) {
                    // Check bounds
                    if (position.rect.left < 0 || position.rect.top < 0 ||
                        position.rect.right > mapSize.x || position.rect.bottom > mapSize.y) {
                        continue;
                    }

                    // Check collisions
                    let collides = false;
                    for (let existingBadge of existingBadges) {
                        if (rectanglesOverlap(position.rect, existingBadge.rect)) {
                            collides = true;
                            break;
                        }
                    }

                    if (!collides) {
                        return {
                            anchor: position.anchor,
                            className: 'badge-tail',
                            rect: position.rect,
                            strategy: 'alternative-tail'
                        };
                    }
                }

                // Final fallback - force position at tail with increased distance
                const fallbackDistance = MIN_DISTANCE * 2.5 + (existingBadges.length * 20);
                const fallbackOffset = {
                    x: Math.cos(tailAngle) * fallbackDistance,
                    y: Math.sin(tailAngle) * fallbackDistance
                };

                const fallbackRect = {
                    left: markerPoint.x + fallbackOffset.x - BADGE_WIDTH / 2 - MIN_SPACING,
                    top: markerPoint.y + fallbackOffset.y - BADGE_HEIGHT / 2 - MIN_SPACING,
                    right: markerPoint.x + fallbackOffset.x + BADGE_WIDTH / 2 + MIN_SPACING,
                    bottom: markerPoint.y + fallbackOffset.y + BADGE_HEIGHT / 2 + MIN_SPACING
                };

                return {
                    anchor: [60 - fallbackOffset.x, 15 - fallbackOffset.y],
                    className: 'badge-tail',
                    rect: fallbackRect,
                    strategy: 'fallback-tail'
                };
            }

            // Create aircraft icon function
            function createAircraftIcon(rotation = 0) {
                return L.icon({
                    iconUrl: '/aircraft.png',
                    iconSize: [20, 20],
                    iconAnchor: [14, 14],
                    className: 'aircraft-icon'
                });
            }

            // Create airport icon function
            function createAirportIcon(isHandlingAirport = false) {
                const iconSize = isHandlingAirport ? [20, 20] : [16, 16];
                const iconAnchor = isHandlingAirport ? [10, 10] : [8, 8];
                const className = isHandlingAirport ? 'airport-icon handling-airport' :
                    'airport-icon regular-airport';

                return L.divIcon({
                    html: isHandlingAirport ?
                        '<div class="airport-marker handling"><span>✈</span></div>' :
                        '<div class="airport-marker regular"><span> <img src="/airport-icon-1.png" style="width: 25px;" alt="airport"></span></div>',
                    iconSize: iconSize,
                    iconAnchor: iconAnchor,
                    className: className
                });
            }

            // Aircraft icon colors (keeping original logic)
            var purpleIcon = createAircraftIcon();
            var blueIcon = createAircraftIcon();
            var cyanIcon = createAircraftIcon();

            // Flight data - use existing data if available
            var flightData = JSON.parse('{!! addslashes(json_encode($loginLocations)) !!}');

            // Airport data for displaying all airports
            var allAirportsData = JSON.parse('{!! addslashes(json_encode($allAirports)) !!}');

            var markers = {};
            var airportMarkers = {};
            var trajectoryLines = {}; // Track trajectory lines for each flight
            var existingBadges = []; // Track badge positions for collision detection

            function createMarkerWithLabel(point, iconColor, index) {
                console.log('point createMarkerWithLabel', point);
                console.log('point createMarkerWithLabel', point.tooltip_html_2);

                // Determine aircraft position and rotation
                let aircraftLat, aircraftLon, rotation = 0;
                let rotationSource = 'none';

                // If flight trajectory exists, use the last waypoint for aircraft position
                if (point.flight_trajectory && point.flight_trajectory.aircraft_position) {
                    aircraftLat = point.flight_trajectory.aircraft_position.lat;
                    aircraftLon = point.flight_trajectory.aircraft_position.lon;

                    // For single waypoint flights, use default direction logic
                    console.log('point.flight_trajectory.aircraft_rotation', point.flight_trajectory.aircraft_rotation);
                    if (point.flight_trajectory.waypoints && point.flight_trajectory.waypoints.aircraft_rotation === 234) {
                        rotation = 0; // Will be calculated using default logic below
                        rotationSource = 'single waypoint - default logic';
                    } else {
                        rotation = point.flight_trajectory.aircraft_rotation || 0;
                        rotationSource = 'waypoint bearing';
                    }
                    console.log(`Using aircraft position from last waypoint: ${aircraftLat}, ${aircraftLon}, rotation: ${rotation}°`);
                } else {
                    // Fallback to flight position
                    aircraftLat = point.flight_position.lat;
                    aircraftLon = point.flight_position.lon;

                    // Calculate rotation towards destination using schd_to
                    if (point.flight_position?.schd_to && point.airport_coordinates) {
                        const destAirportCode = point.flight_position.schd_to;
                        const destAirport = point.airport_coordinates[destAirportCode];

                        if (destAirport) {
                            rotation = calculateBearing(
                                aircraftLat,
                                aircraftLon,
                                destAirport.lat,
                                destAirport.lng
                            );
                            rotationSource = `destination ${destAirportCode}`;
                            console.log(`Aircraft ${point.flight_position.flight_id || index} rotating towards ${destAirportCode}: ${rotation}°`);
                        }
                    }

                    // Fallback: use flight heading if available
                    if (rotation === 0 && point.flight_position?.heading) {
                        rotation = parseFloat(point.flight_position.heading);
                        rotationSource = 'flight heading';
                    }

                    // Another fallback: use track if available
                    if (rotation === 0 && point.flight_position?.track) {
                        rotation = parseFloat(point.flight_position.track);
                        rotationSource = 'flight track';
                    }
                }

                // Apply default direction logic for single waypoint flights if rotation is still 0
                if (rotation === 0 && point.flight_trajectory && point.flight_trajectory.waypoints && point.flight_trajectory.waypoints.length === 1) {
                    // Calculate rotation towards destination using schd_to
                    if (point.flight_position?.schd_to && point.airport_coordinates) {
                        const destAirportCode = point.flight_position.schd_to;
                        const destAirport = point.airport_coordinates[destAirportCode];

                        if (destAirport) {
                            rotation = calculateBearing(
                                aircraftLat,
                                aircraftLon,
                                destAirport.lat,
                                destAirport.lng
                            );
                            rotationSource = `single waypoint - destination ${destAirportCode}`;
                        }
                    }

                    // Fallback: use flight heading if available
                    if (rotation === 0 && point.flight_position?.heading) {
                        rotation = parseFloat(point.flight_position.heading);
                        rotationSource = 'single waypoint - flight heading';
                    }

                    // Another fallback: use track if available
                    if (rotation === 0 && point.flight_position?.track) {
                        rotation = parseFloat(point.flight_position.track);
                        rotationSource = 'single waypoint - flight track';
                    }
                }

                // Store rotation source for debugging
                if (point.flight_position) {
                    point.flight_position.rotationSource = rotationSource;
                }

                // CRITICAL: Create aircraft marker with IMMUTABLE position
                const aircraftIcon = createAircraftIcon();
                const FIXED_POSITION = L.latLng(aircraftLat, aircraftLon);
                
                const marker = L.marker(FIXED_POSITION, {
                    icon: aircraftIcon,
                    rotationAngle: rotation,
                    rotationOrigin: 'center center',
                    zIndexOffset: 2000,
                    // PREVENT any position modifications during zoom
                    draggable: false,
                    keyboard: false,
                    title: '' // Remove title to prevent tooltip issues
                });

                // Override setLatLng to prevent accidental position changes during zoom
                const originalSetLatLng = marker.setLatLng.bind(marker);
                marker._originalPosition = FIXED_POSITION;
                marker.setLatLng = function(latlng) {
                    // Only allow position changes if it's intentional (from updateAircraftPositions)
                    if (arguments.callee.caller && arguments.callee.caller.name === 'updateAircraftPositions') {
                        return originalSetLatLng(latlng);
                    }
                    console.warn('Prevented unauthorized aircraft position change during zoom operation');
                    return this;
                };

                // Create badge label with SEPARATE positioning logic
                const label = L.marker(FIXED_POSITION, {
                    icon: L.divIcon({
                        className: 'flight-label badge-tail',
                        html: point.tooltip_html_2,
                        iconSize: [120, 25],
                        iconAnchor: [60, 15] // Default anchor, will be updated later
                    }),
                    zIndexOffset: 100,
                    interactive: false // Badges should not be interactive
                });

                // Override label setLatLng to always follow aircraft
                const originalLabelSetLatLng = label.setLatLng.bind(label);
                label.setLatLng = function(latlng) {
                    // Label should always use aircraft position
                    const aircraftPos = marker.getLatLng();
                    return originalLabelSetLatLng(aircraftPos);
                };

                console.log('rotation update', rotation);
                // Set rotation using leaflet-rotatedmarker
                marker.setRotationAngle(rotation);

                // Ensure proper styling after creation
                setTimeout(() => {
                    const iconElement = marker.getElement();
                    if (iconElement) {
                        iconElement.style.zIndex = '2001';
                        iconElement.style.position = 'relative';
                        // Prevent any transforms that could affect positioning
                        iconElement.style.willChange = 'transform';
                        console.log(`Applied rotation ${rotation}° to aircraft`);
                    }

                    const labelElement = label.getElement();
                    if (labelElement) {
                        labelElement.style.zIndex = '100';
                        labelElement.style.position = 'relative';
                        labelElement.style.pointerEvents = 'none';
                    }
                }, 100);

                // Store initial badge position (will be updated later)
                existingBadges.push({
                    rect: { left: 0, top: 0, right: 120, bottom: 25 }, // Placeholder
                    marker: marker,
                    label: label,
                    rotation: rotation
                });

                // Create layer group - aircraft first to ensure it renders on top
                const group = L.layerGroup([marker, label]);

                // Add popup to marker only
                const tooltipContent = $(point.content).attr('title');
                marker.bindPopup(tooltipContent || point.content, {
                    maxWidth: 300,
                    autoPan: true,
                    className: 'custom-popup'
                });

                marker.on('mouseover', function (e) {
                    this.openPopup();
                    if (this.getElement()) {
                        this.getElement().style.zIndex = '2002';
                    }
                });

                marker.on('mouseout', function (e) {
                    this.closePopup();
                    if (this.getElement()) {
                        this.getElement().style.zIndex = '2001';
                    }
                });

                return group;
            }

            // Add aircraft markers with labels and trajectory lines to map
            flightData.forEach(function (point, index) {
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

                    // Create flight roadmap if waypoints exist
                    if (point.flight_trajectory && point.flight_trajectory.waypoints && point.flight_trajectory.waypoints.length >= 1) {
                        const trajectory = point.flight_trajectory;
                        const flightId = point.flight_position?.flight_id || `flight_${index}`;

                        // Create flight roadmap connecting all waypoints
                        if (trajectory.waypoints.length >= 2) {
                            const waypointCoords = trajectory.waypoints.map(waypoint => [waypoint.lat, waypoint.lon]);

                            const trajectoryLine = L.polyline(waypointCoords, {
                                color: 'gray',
                                weight: 1,
                                // opacity: 0.8,
                                interactive: false // Don't interfere with map interactions
                            });

                            trajectoryLine.addTo(map);

                            // Store trajectory line reference
                            trajectoryLines[flightId] = trajectoryLine;
                        } else if (trajectory.waypoints.length === 1) {
                            // For single waypoint, draw a short, light line
                            const singleWaypoint = trajectory.waypoints[0];
                            const shortLineDistance = 0.01; // Small distance for the short line
                            // console.log('rotation new', rotation);

                            // Use a default rotation value since rotation might not be calculated yet
                            const safeRotation = typeof rotation !== 'undefined' ? rotation : 0;

                            // Create a short line in the direction of aircraft rotation or default direction
                            const lineEndLat = singleWaypoint.lat + (shortLineDistance * Math.cos(safeRotation * Math.PI / 180));
                            const lineEndLon = singleWaypoint.lon + (shortLineDistance * Math.sin(safeRotation * Math.PI / 180));

                            const shortLine = L.polyline([
                                [singleWaypoint.lat, singleWaypoint.lon],
                                [lineEndLat, lineEndLon]
                            ], {
                                color: '#0077b6',
                                weight: 1,
                                opacity: 0.4, // Light opacity for single waypoint
                                interactive: false
                            });

                            shortLine.addTo(map);

                            // Store trajectory line reference
                            trajectoryLines[flightId] = shortLine;
                        }

                        // Add waypoint markers (except the last one where aircraft will be)
                        trajectory.waypoints.forEach((waypoint, wpIndex) => {
                            if (wpIndex < trajectory.waypoints.length - 1) { // Skip last waypoint
                                let markerColor, markerTooltip;

                                if (wpIndex === 0) {
                                    markerColor = '#28a745'; // Green for start
                                    markerTooltip = 'Start Position';
                                } else {
                                    markerColor = '#ffc107'; // Yellow for intermediate waypoints
                                    markerTooltip = `Waypoint ${wpIndex + 1}`;
                                }

                                const waypointMarker = L.circleMarker([waypoint.lat, waypoint.lon], {
                                    radius: 4,
                                    fillColor: markerColor,
                                    color: '#ffffff',
                                    weight: 2,
                                    opacity: 1,
                                    fillOpacity: 0.9,
                                    interactive: false
                                });

                                waypointMarker.addTo(map);

                                // Add tooltip
                                waypointMarker.bindTooltip(markerTooltip, {
                                    permanent: false,
                                    direction: 'top',
                                    className: 'trajectory-tooltip'
                                });

                                // Store waypoint marker
                                trajectoryLines[flightId + '_waypoint_' + wpIndex] = waypointMarker;
                            }
                        });
                    }

                    const markerGroup = createMarkerWithLabel(point, iconColor, index);
                    markerGroup.addTo(map);

                    // Use index as unique identifier since flight_id might not be available
                    const markerId = point.flight_position?.flight_id || `marker_${index}`;
                    markers[markerId] = markerGroup;
                }
            });

            // Function to create airport markers
            function createAirportMarker(airport) {
                const isHandlingAirport = airport.handling_airport == 1;
                const airportIcon = createAirportIcon(isHandlingAirport);

                const marker = L.marker([airport.latitude, airport.longitude], {
                    icon: airportIcon,
                    zIndexOffset: isHandlingAirport ? 500 : 200
                });

                // Create popup content
                const popupContent = `
                    <div class="airport-popup">
                        <h6 class="mb-2 fs-8">${airport.name}</h6>
                        <div class="airport-details">
                            <div class="mt-n2 fs-9"><p class="d-inline-block w-80px my-0">${airport.iata_code || 'N/A'} </p> | <p class="d-inline-block w-80px my-0">${airport.icao_code || 'N/A'}</p></div>
                            <div class="mt-n1 fs-9"><p class="d-inline-block w-80px my-0">${airport.city || 'N/A'} </p> |  <p class="d-inline-block w-80px my-0">${airport.country || 'N/A'}</p></div>
                            ${isHandlingAirport ? '<div class="handling-badge mt-0 fs-9">Handling Airport</div>' : ''}
                        </div>
                    </div>
                `;

                marker.bindPopup(popupContent, {
                    maxWidth: 250,
                    className: 'airport-popup-container'
                });

                // Show popup on hover for better UX
                marker.on('mouseover', function () {
                    this.openPopup();
                });

                marker.on('mouseout', function () {
                    setTimeout(() => {
                        this.closePopup();
                    }, 2000); // Keep popup open for 2 seconds
                });

                // Open airport map in new tab on click
                marker.on('click', function () {
                    const icaoCode = airport.icao_code;
                    if (icaoCode) {
                        // Open the airport map route in a new tab
                        const mapUrl = `{{ url('airport/map', '') }}/${icaoCode}`;
                        window.open(mapUrl, '_blank');
                    } else {
                        console.warn('No ICAO code available for airport:', airport.name);
                    }
                });



                return marker;
            }

            // Add all airports to map with layer control
            const airportLayers = {
                all: L.layerGroup(),
                handling: L.layerGroup(),
                regular: L.layerGroup()
            };

            // Add airports to respective layers
            allAirportsData.forEach(function (airport) {
                const marker = createAirportMarker(airport);
                const isHandlingAirport = airport.handling_airport == 1;

                // Add to appropriate layers
                airportLayers.all.addLayer(marker);
                if (isHandlingAirport) {
                    airportLayers.handling.addLayer(marker);
                } else {
                    airportLayers.regular.addLayer(marker);
                }

                // Store reference
                airportMarkers[airport.id] = marker;
            });

            // Add only handling airports by default
            airportLayers.handling.addTo(map);

            // Store original aircraft positions to prevent drift during zoom operations
            const originalAircraftPositions = {};
            
            // Record original positions for drift protection
            flightData.forEach(function (point, index) {
                const markerId = point.flight_position?.flight_id || `marker_${index}`;
                if (point.flight_position?.lat && point.flight_position?.lon) {
                    originalAircraftPositions[markerId] = {
                        lat: point.flight_trajectory?.aircraft_position?.lat || point.flight_position.lat,
                        lng: point.flight_trajectory?.aircraft_position?.lon || point.flight_position.lon
                    };
                }
            });

            // Function to protect aircraft positions from drift
            function protectAircraftPositions() {
                Object.keys(originalAircraftPositions).forEach(markerId => {
                    if (markers[markerId]) {
                        const markerGroup = markers[markerId];
                        const layers = markerGroup.getLayers();
                        if (layers.length >= 2) {
                            const marker = layers[0]; // Aircraft marker (first in group)
                            const label = layers[1]; // Badge label (second in group)
                            const expectedPosition = originalAircraftPositions[markerId];
                            const currentPosition = marker.getLatLng();
                            
                            // Check for position drift and correct it
                            if (Math.abs(currentPosition.lat - expectedPosition.lat) > 0.000001 || 
                                Math.abs(currentPosition.lng - expectedPosition.lng) > 0.000001) {
                                console.log(`Protecting aircraft ${markerId} from position drift - resetting to original position`);
                                
                                // Force reset to original position using direct Leaflet method
                                const originalSetLatLng = L.Marker.prototype.setLatLng.bind(marker);
                                const correctPosition = L.latLng(expectedPosition.lat, expectedPosition.lng);
                                originalSetLatLng(correctPosition);
                                
                                // Update stored position
                                if (marker._originalPosition) {
                                    marker._originalPosition = correctPosition;
                                }
                                
                                // Label will follow automatically due to override
                                label.setLatLng(correctPosition);
                            }
                        }
                    }
                });
            }

            // Initial badge positioning after map is fully loaded - aircraft positions are already set correctly
            setTimeout(() => {
                repositionAllBadges();
                
                // Set up periodic position protection (every 2 seconds)
                setInterval(protectAircraftPositions, 2000);
            }, 500);

            // Add layer control for airports
            const overlayMaps = {
                "Handling Airports": airportLayers.handling,
                "All Airports": airportLayers.all,
                // "Regular Airports": airportLayers.regular
            };


            L.control.layers(null, overlayMaps, {
                position: 'topright',
                collapsed: false
            }).addTo(map);

            map.on('overlayadd', function (e) {
                if (e.name === "All Airports") {
                    map.setView([mapConfig.lat, mapConfig.lng], 6);
                }
            });


            // Debounce function to prevent too many rapid updates - ONLY for badge repositioning
            let repositionTimeout;

            function debouncedBadgeReposition() {
                clearTimeout(repositionTimeout);
                repositionTimeout = setTimeout(() => {
                    // Only reposition badges after zoom/pan is completely finished
                    repositionAllBadges();
                }, 200); // Increased delay to ensure zoom operations are complete
            }

            // Only reposition badges AFTER zoom/pan operations are complete - aircraft stay fixed
            map.on('zoomend moveend', debouncedBadgeReposition);

            // Function to update aircraft positions - ONLY called when new flight data arrives
            function updateAircraftPositions() {
                console.log('Updating aircraft positions with new flight data...'); // Debug log
                
                flightData.forEach(function (point, index) {
                    const markerId = point.flight_position?.flight_id || `marker_${index}`;
                    if (point.flight_position?.lat && point.flight_position?.lon && markers[markerId]) {
                        const markerGroup = markers[markerId];
                        const layers = markerGroup.getLayers();

                        if (layers.length >= 2) {
                            const marker = layers[0]; // Aircraft marker (now first in group)
                            const label = layers[1]; // Badge label (now second in group)

                            // Determine current aircraft position from data (not recalculated)
                            let aircraftLat, aircraftLon;
                            
                            if (point.flight_trajectory && point.flight_trajectory.aircraft_position) {
                                aircraftLat = point.flight_trajectory.aircraft_position.lat;
                                aircraftLon = point.flight_trajectory.aircraft_position.lon;
                            } else {
                                aircraftLat = point.flight_position.lat;
                                aircraftLon = point.flight_position.lon;
                            }

                            // Get current marker position
                            const currentLatLng = marker.getLatLng();
                            const newLatLng = L.latLng(aircraftLat, aircraftLon);
                            
                            // Only update if position actually changed based on new data
                            if (!currentLatLng || 
                                Math.abs(currentLatLng.lat - newLatLng.lat) > 0.000001 || 
                                Math.abs(currentLatLng.lng - newLatLng.lng) > 0.000001) {
                                
                                console.log(`Moving aircraft ${markerId} from ${currentLatLng ? currentLatLng.lat + ',' + currentLatLng.lng : 'null'} to ${newLatLng.lat},${newLatLng.lng}`);
                                
                                // Use the original setLatLng method to bypass protection
                                if (marker._originalPosition) {
                                    marker._originalPosition = newLatLng;
                                }
                                
                                // Update aircraft position (bypasses protection)
                                const originalSetLatLng = L.Marker.prototype.setLatLng.bind(marker);
                                originalSetLatLng(newLatLng);
                                
                                // Update label position (will follow aircraft automatically)
                                label.setLatLng(newLatLng);
                                
                                // Update stored position for drift protection
                                if (originalAircraftPositions[markerId]) {
                                    originalAircraftPositions[markerId] = {
                                        lat: aircraftLat,
                                        lng: aircraftLon
                                    };
                                }
                            }

                            // Maintain rotation without changing position
                            let currentRotation = 0;
                            if (marker.options && marker.options.rotationAngle) {
                                currentRotation = marker.options.rotationAngle;
                            } else if (marker._rotationAngle !== undefined) {
                                currentRotation = marker._rotationAngle;
                            }

                            if (currentRotation) {
                                marker.setRotationAngle(currentRotation);
                            }
                        }
                    }
                });
            }

            // Function to reposition all badges without overlaps - NEVER moves aircraft
            function repositionAllBadges() {
                // Skip badge repositioning if map is currently zooming or in unstable state
                if (map._zoom !== map.getZoom()) {
                    console.log('Skipping badge reposition - map is in transition');
                    return;
                }

                existingBadges = []; // Clear existing positions
                const badgeData = []; // Store data for sorting by priority

                // First pass: collect all badge data
                flightData.forEach(function (point, index) {
                    const markerId = point.flight_position?.flight_id || `marker_${index}`;
                    if (point.flight_position?.lat && point.flight_position?.lon && markers[markerId]) {
                        const markerGroup = markers[markerId];
                        const layers = markerGroup.getLayers();

                        if (layers.length >= 2) {
                            const marker = layers[0]; // Aircraft marker (first in group)
                            const label = layers[1]; // Badge label (second in group)

                            // CRITICAL: Verify aircraft is at correct coordinates before badge positioning
                            const expectedLatLng = L.latLng(
                                point.flight_trajectory?.aircraft_position?.lat || point.flight_position.lat,
                                point.flight_trajectory?.aircraft_position?.lon || point.flight_position.lon
                            );
                            
                            const currentLatLng = marker.getLatLng();
                            
                            // If aircraft position has drifted, fix it immediately using protection bypass
                            if (Math.abs(currentLatLng.lat - expectedLatLng.lat) > 0.000001 || 
                                Math.abs(currentLatLng.lng - expectedLatLng.lng) > 0.000001) {
                                console.log(`Correcting aircraft ${markerId} position drift: ${currentLatLng.lat},${currentLatLng.lng} -> ${expectedLatLng.lat},${expectedLatLng.lng}`);
                                
                                // Bypass protection for drift correction
                                const originalSetLatLng = L.Marker.prototype.setLatLng.bind(marker);
                                originalSetLatLng(expectedLatLng);
                                
                                // Update stored position
                                if (marker._originalPosition) {
                                    marker._originalPosition = expectedLatLng;
                                }
                                
                                // Label will follow automatically due to override
                                label.setLatLng(expectedLatLng);
                            }

                            // Get the current rotation from the marker (leaflet-rotatedmarker)
                            let currentRotation = 0;

                            // Try to get rotation from leaflet-rotatedmarker
                            if (marker.options && marker.options.rotationAngle) {
                                currentRotation = marker.options.rotationAngle;
                            } else if (marker._rotationAngle !== undefined) {
                                currentRotation = marker._rotationAngle;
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

                // Second pass: position badges in priority order - ONLY update badge anchor positions
                badgeData.forEach(function (data) {
                    // Find new position for this badge relative to current aircraft position
                    const badgePosition = findBestBadgePosition(data.marker, existingBadges, map, data.currentRotation);

                    // CRITICAL: NEVER call setLatLng on label - only update the icon anchor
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

                    // Maintain styling without moving positions
                    setTimeout(() => {
                        const iconElement = data.marker.getElement();
                        if (iconElement) {
                            iconElement.style.zIndex = '2001';
                            iconElement.style.position = 'relative';
                            iconElement.style.willChange = 'transform';
                        }

                        const labelElement = data.label.getElement();
                        if (labelElement) {
                            labelElement.style.zIndex = '100';
                            labelElement.style.position = 'relative';
                            labelElement.style.pointerEvents = 'none';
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
                    z-index: 10000 !important;
                    position: relative !important;
                    pointer-events: none;
                    display: flex;
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 6px;
                }
                .flight-label .fs-8,
                .flight-label .last_updated_date_class {
                    background: rgba(0, 0, 0, 0.35) !important;
                    color: #003593 !important;
                    border-radius: 4px;
                    font-size: 11px;
                    white-space: nowrap;
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.3);
                    text-align: center;
                    pointer-events: none;
                    min-width: 80px;
                    position: relative;
                    font-weight: bolder;
                    line-height: 1.2;
                    z-index: 100 !important;
                    display: inline-block;
                    transition: all 0.3s ease;
                    backdrop-filter: blur(1px);
                    // margin-left: 13px;
                    // top: 36px;
                    overflow: visible;
                }

                /* Tail from top-left, with simulated solid color matching rgba(0,0,0,0.35) */
                .flight-label .fs-8::before,
                .flight-label .last_updated_date_class::before {
                    content: '';
                    position: absolute;
                    top: -7px;
                    left: -3px;
                    width: 0;
                    height: 0;
                    border-left: 11px solid transparent;
                    border-bottom: 9px solid #939393; /* Approx. solid version of rgba(0,0,0,0.35) */
                    transform: rotate(61deg);
                    z-index: 99;
                    pointer-events: none;
                }

                    .leaflet-top .leaflet-control {
                    margin-top: 35px !important;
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

              

                /* Event handling */
                .flight-label, 
                .flight-label * {
                    pointer-events: none !important;
                    user-select: none;
                }

                /* Aircraft icon styling - CRITICAL for zoom stability */
                .aircraft-icon {
                    pointer-events: auto !important;
                    cursor: pointer;
                    transform-origin: center center !important;
                    transition: none !important; /* Remove transitions that can cause position drift */
                    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
                    position: absolute !important; /* Ensure absolute positioning */
                    will-change: auto !important; /* Prevent GPU acceleration issues */
                }

                /* Prevent aircraft position shifts during zoom */
                .leaflet-marker-pane .aircraft-icon,
                .leaflet-marker-pane .leaflet-marker-icon {
                    backface-visibility: hidden;
                    transform-style: preserve-3d;
                    image-rendering: -webkit-optimize-contrast;
                    image-rendering: crisp-edges;

                }
.leaflet-container a.leaflet-popup-close-button{
display:none !important
}
                /* Zoom controls */
                .custom-zoom-control {
                    position: absolute;
                    bottom: 20px;
                    right: 0px;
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

                /* Airport marker styling */
                .airport-marker {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    border-radius: 50%;
                    border: 2px solid white;
                    font-weight: bold;
                    text-align: center;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.3);
                    transition: all 0.2s ease;
                }

                .airport-marker.handling {
                    background: #0077b6;
                    color: white;
                    width: 20px;
                    height: 20px;
                    font-size: 12px;
                }

                .airport-marker.regular {
                    background: #48cae4;
                    color: white;
                    width: 16px;
                    height: 16px;
                    font-size: 10px;
                }

                .airport-marker:hover {
                    transform: scale(1.2);
                    box-shadow: 0 3px 6px rgba(0,0,0,0.4);
                }

                /* Airport popup styling */
                .airport-popup-container .leaflet-popup-content-wrapper {
                    border-radius: 8px;
                    padding: 0;
                }
                    .leaflet-popup-content{
                    margin: 8px 0px !important;
                    }

                .airport-popup {
                    padding:5px 12px;
                    min-width: 200px;
                }

                .airport-popup h6 {
                    color: #0077b6;
                    margin-bottom: 8px;
                    font-weight: 600;
                }

                .airport-details div {
                    padding: 2px 0;
                    font-size: 13px;
                }

                .handling-badge {
                    background: #0077b6;
                    color: white;
                    padding: 4px 8px;
                    border-radius: 4px;
                    font-size: 11px;
                    margin-top: 8px;
                    text-align: center;
                    font-weight: 600;
                }

                /* Layer control styling */
                .leaflet-control-layers {
                    background: rgba(255, 255, 255, 0.95);
                    border-radius: 8px;
                    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
                }

                .leaflet-control-layers-expanded {
                    padding: 10px;
                }

                .leaflet-control-layers label {
                    font-size: 13px;
                    margin-bottom: 5px;
                    font-weight: 500;
                }

                /* Ensure airports stay below aircraft */
                .airport-icon {
                    z-index: 300 !important;
                }

                .handling-airport {
                    z-index: 500 !important;
                }

                .regular-airport {
                    z-index: 200 !important;
                }

                /* Trajectory line styling */
                .trajectory-tooltip {
                    background: rgba(40, 167, 69, 0.9) !important;
                    color: white !important;
                    border: none !important;
                    border-radius: 4px !important;
                    font-size: 11px !important;
                    font-weight: 500 !important;
                    padding: 4px 8px !important;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.2) !important;
                }

                .trajectory-tooltip::before {
                    border-top-color: rgba(40, 167, 69, 0.9) !important;
                }

                /* Trajectory line z-index (below aircraft but above map) */
                .leaflet-overlay-pane svg {
                    z-index: 50 !important;
                }
            `;
            document.head.appendChild(style);



            fetch('https://raw.githubusercontent.com/johan/world.geo.json/master/countries/DEU.geo.json')
                .then(response => response.json())
                .then(geojson => {
                    L.geoJSON(geojson, {
                        style: {
                            color: "#0077b6",  //blue
                            weight: 1.5,
                            opacity: 0.4,
                            fill: false
                        }
                    }).addTo(map);
                });

            // Handle airport link clicks
            document.querySelectorAll('.airport-link').forEach(function (link) {
                link.addEventListener('click', function (e) {
                    e.preventDefault();

                    const airportId = this.getAttribute('data-airport-id');

                    // Update active state
                    document.querySelectorAll('.airport-link').forEach(function (l) {
                        l.classList.remove('fw-bold', 'text-primary');
                        l.classList.add('text-light');
                    });

                    this.classList.remove('text-light');
                    this.classList.add('fw-bold', 'text-primary');

                    // Reload page with airport filter
                    const url = new URL(window.location);
                    if (airportId === 'all') {
                        url.searchParams.delete('airport_id');
                    } else {
                        url.searchParams.set('airport_id', airportId);
                    }

                    window.location.href = url.toString();
                });
            });

        });
    </script>

</x-fullscreen-layout>