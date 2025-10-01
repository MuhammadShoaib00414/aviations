<x-fullscreen-layout>
    @php
        $country = App\Models\ClientConfiguration::first()->value('country_code');
    @endphp
    @section('title')
        Map View - Flight Position

    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="{{ asset('css/airport-map-view.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

    <!-- Simplified Loading CSS -->

    @push('styles')
        <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
    @endpush



    <input class="form-control py-0 px-1 h-30px dateFilter" id="input_date" name="go_to_date"
        value="{{ !empty(\Request::get('date')) ? \Request::get('date') : date('d-M-Y') }}"
        style="margin:0px;text-align: center;font-size: 14px;display: none;" type="text">
    <div class="row">
        <div class="col-lg-3 col-sm-6 px-0 transition-all" id="arrivals-section">
            <div class="acheduleDiv position-relative">

                <button class="collapse-btn position-fixed justify-content-end pe-2" id="arrivals-toggle"
                    title="Collapse/Expand Arrivals Panel"
                    style="left: -15px; top: 50%; transform: translateY(-50%);border: none; cursor: pointer; z-index: 20;">
                    <i class="fas fa-chevron-left pe-1" id="arrivals-icon"></i>
                </button>
                <div
                    class="d-flex justify-content-center flex-column align-items-center darkbluebgs text-light h-100px collapsible-content">
                    <div class="mt-5 text-white">
                        ARRIVALS
                    </div>
                    <div class="selected-airport mt-6 text-white">
                        ALL
                    </div>
                </div>

                <div class="tab-pane bg-color-white w-100 arrivalFlightTab collapsible-content flight-section-content ps-2"
                    id="ArrivalsFlightTab">
                    <div class="card-body p-1 text-white flight-content" id="kt_chat_contacts_body">
                        <div class="scroll-y me-n1 h-200px h-lg-auto mh-500px pe-1" data-kt-scroll="true"
                            data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                            data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_toolbar, #kt_app_toolbar, #kt_footer, #kt_app_footer, #kt_chat_contacts_header"
                            data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_contacts_body"
                            data-kt-scroll-offset="5px">
                            <div class="card card-flush ms-1" id="checking">

                                <div class="card-body p-0 pt-0">
                                    <div class="timeline timeline-5 cursor-pointer">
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
        <div class="col-lg-6 col-sm-6 px-lg-0 transition-all" id="map-section">
            <div
                class="mainHead darkbluebgs text-center p-3 text-light h-100px d-flex justify-content-center flex-column align-items-center">
                <div class="text-center mb-2 fs-3 text-white">
                    @php
                        $airports = collect($airports);
                        $currentUrl = config('app.url');

                        if ($currentUrl === 'https://asg.avsysdev.com') {
                            $airports = $airports->where('iata_code', 'GND');
                        }
                    @endphp

                    @if ($currentUrl !== 'https://asg.avsysdev.com')
                        <a href="javascript:void(0)"
                            class="airport-link text-white {{ !request()->has('airport_id') ? 'fw-bold text-white' : '' }}"
                            data-airport-id="all">ALL</a>
                        @if (count($airports) > 0)
                            |
                        @endif
                    @endif

                    @foreach ($airports as $airport)
                        <a href="javascript:void(0)"
                            class="airport-link text-white {{ request()->airport_id == $airport->id ? 'fw-bold text-white' : '' }}"
                            data-airport-id="{{ $airport->id }}">{{ $airport->iata_code }}</a>
                        @if (!$loop->last)
                            |
                        @endif
                    @endforeach

                    @if ($currentUrl === 'https://asg.avsysdev.com')
                        <a href="javascript:void(0)"
                            class="airport-link text-white {{ request()->airport_id == 'TGPY' ? 'fw-bold text-white' : '' }}"
                            data-airport-id="TGPY">| TGPY</a>
                    @endif
                    <div class="current-date-display">
                        @php
                            $currentDate = \Carbon\Carbon::now();
                        @endphp
                        <h4 class="mb-0">{{ $currentDate->format('l, d-M-Y') }} <span class="timeNow inline-flex w-80px"
                                id="timeNow"></span></h4>
                    </div>
                </div>
                <!-- <p class="mb-1">Last updated </p> -->
                <div
                    class="midHead text-white d-flex justify-content-between w-100 align-items-center position-relative">
                    <!-- Left Side - Date Navigation -->
                    <div class="d-flex align-items-center gap-3 mx-auto">
                        <!-- Date Navigation -->
                        <div class="d-flex align-items-center gap-1 me-n20">
                            @php
                                $selectedDate = \Carbon\Carbon::now();

                                $today = \Carbon\Carbon::now();

                                $dates = [];
                                for ($i = -3; $i <= 3; $i++) {
                                    $date = clone $today;
                                    $dates[] = $date->addDays($i);
                                }
                            @endphp

                            @foreach ($dates as $date)
                                @php
                                    // Get and parse the URL date in "d-M-Y" format (e.g., 16-Jul-2025)
                                    $urlDate = request('date');
                                    $activeDate = $urlDate
                                        ? \Carbon\Carbon::createFromFormat('d-M-Y', $urlDate)->format('Y-m-d')
                                        : now()->format('Y-m-d');
                                @endphp

                                <div class="date-nav-button {{ $activeDate === $date->format('Y-m-d') ? 'current-date-today' : '' }}"
                                    data-date="{{ $date->format('d-M-Y') }}" title="{{ $date->format('l, d M Y') }}">
                                    <div class="calendar-box">
                                        <div class="date-number">{{ $date->format('d M y') }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Hidden Date Picker Input -->
                        <input type="text" id="datePicker" class="d-none" />
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            // Initialize date picker
                            const datePicker = document.getElementById('datePicker');

                            // Add click event listeners to all date navigation buttons
                            document.querySelectorAll('.date-nav-button').forEach(button => {
                                button.addEventListener('click', function () {
                                    const date = this.dataset.date;
                                    navigateToDate(date);
                                });
                            });

                            // Initialize date picker with jQuery datetimepicker
                            if (datePicker) {
                                $(datePicker).datetimepicker({
                                    format: 'd-M-Y',
                                    timepicker: false,
                                    dayOfWeekStart: 1,
                                    scrollMonth: false,
                                    scrollTime: false,
                                    scrollInput: false,
                                    closeOnDateSelect: true,
                                    onSelectDate: function (ct) {
                                        const formattedDate = moment(ct).format('DD-MMM-YYYY');
                                        navigateToDate(formattedDate);
                                    }
                                });
                            }

                            function navigateToDate(date) {
                                // Update URL without page reload
                                let currentUrl = window.location.href;
                                let url = new URL(currentUrl);
                                const flight_id = url.searchParams.get('flight_id');

                                // Build new URL with required parameters
                                url.search = '';
                                url.searchParams.set('date', date);
                                if (flight_id) {
                                    url.searchParams.set('flight_id', flight_id);
                                }

                                // Update URL in browser without reload
                                window.history.pushState({}, '', url.toString());

                                // Load map data for the new date
                                loadMapDataForDate(date).then(() => {});
                            }
                        });
                    </script>

                    <!-- Center - Time -->
                    <div class="position-absolute start-50 translate-middle-x">

                    </div>

                    <!-- Right Side - Flight Navigation and Search -->
                    <div class="d-flex align-items-center gap-2">
                        <div class="flight-navigation d-none">
                            <button class="btn btn-sm btn-icon btn-light-primary" id="prevFlight"
                                title="Previous Flight">
                                <i class="fas fa-angle-left"></i>
                            </button>
                            <button class="btn btn-sm btn-icon btn-light-primary" id="nextFlight" title="Next Flight">
                                <i class="fas fa-angle-right"></i>
                            </button>
                        </div>
                        <div class="ms-auto d-flex align-items-center gap-2">
                            <!-- <button class="btn btn-sm btn-icon btn-light-primary me-2" id="reset-button" title="Undo View">
                                <i class="fas fa-undo"></i>
                            </button> -->
                            <label class="me-2 text-white">Search</label>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6 h-20px searchFlight cursor-pointer">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <script>
                    // Date navigation functionality
                    document.addEventListener('DOMContentLoaded', function () {
                        // Initialize date picker
                        const datePicker = document.getElementById('datePicker');
                        const datePickerContainer = document.getElementById('datePickerContainer');
                        const prevDateBtn = document.getElementById('prevDate');
                        const nextDateBtn = document.getElementById('nextDate');
                        const prevFlightBtn = document.getElementById('prevFlight');
                        const nextFlightBtn = document.getElementById('nextFlight');
                        const flightNavigation = document.querySelector('.flight-navigation');

                        // Initialize date picker with jQuery datetimepicker
                        if (datePicker) {
                            $(datePicker).datetimepicker({
                                format: 'd-M-Y',
                                timepicker: false,
                                dayOfWeekStart: 1,
                                scrollMonth: false,
                                scrollTime: false,
                                scrollInput: false,
                                closeOnDateSelect: true,
                                onSelectDate: function (ct) {
                                    const formattedDate = moment(ct).format('DD-MMM-YYYY');
                                    const displayDate = moment(ct).format('dddd, DD-MMM-YYYY');
                                    dateDisplay.textContent = displayDate;
                                    navigateToDate(formattedDate);
                                }
                            });
                        }

                        // Show date picker on container click
                        if (datePickerContainer) {
                            datePickerContainer.addEventListener('click', function () {
                                datePicker.classList.remove('d-none');
                                $(datePicker).datetimepicker('show');
                            });
                        }

                        // Previous date button
                        if (prevDateBtn) {
                            prevDateBtn.addEventListener('click', function () {
                                const currentDate = datePicker.value;
                                const prevDate = moment(currentDate, 'DD-MMM-YYYY');
                                const formattedDate = prevDate.subtract(1, 'days').format('DD-MMM-YYYY');
                                const displayDate = prevDate.format('dddd, DD-MMM-YYYY');
                                dateDisplay.textContent = displayDate;
                                navigateToDate(formattedDate);
                            });
                        }

                        // Next date button
                        if (nextDateBtn) {
                            nextDateBtn.addEventListener('click', function () {
                                const currentDate = datePicker.value;
                                const nextDate = moment(currentDate, 'DD-MMM-YYYY');
                                const formattedDate = nextDate.add(1, 'days').format('DD-MMM-YYYY');
                                const displayDate = nextDate.format('dddd, DD-MMM-YYYY');
                                dateDisplay.textContent = displayDate;
                                navigateToDate(formattedDate);
                            });
                        }

                        function navigateToDate(date) {
                            // Update URL without page reload
                            let currentUrl = window.location.href;
                            let url = new URL(currentUrl);
                            const flight_id = url.searchParams.get('flight_id');

                            // Build new URL with required parameters
                            url.search = '';
                            url.searchParams.set('date', date);
                            if (flight_id) {
                                url.searchParams.set('flight_id', flight_id);
                            }

                            // Update URL in browser without reload
                            window.history.pushState({}, '', url.toString());

                            // Load map data for the new date
                            loadMapDataForDate(date).then(() => {});
                        }
                    });
                </script>

                <div class="flightSearchContainer d-none">
                    <form class="w-100 position-relative py-3 px-2" autocomplete="off">
                        <input type="text" class="py-2 w-100 px-2 rounded" id="searchAllFlights" name="search"
                            placeholder="Search flight number, airline code...">
                    </form>
                </div>
            </div>
            <div class="map position-relative w-100">
                <div style="position: relative; padding-bottom:67%; height: 0; overflow: hidden;">
                    <div id="map" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;">
                    </div>
                </div>
            </div>

        </div>
        <div class="col-lg-3 col-sm-6 px-0 transition-all" id="departures-section">
            <div class="">
                <div class="scheduleDiv position-relative">

                    <button class="collapse-btn position-fixed justify-content-start ps-2" id="departures-toggle"
                        title="Collapse/Expand Departures Panel"
                        style="right: -15px; top: 50%; transform: translateY(-50%);border: none; cursor: pointer; z-index: 20;">
                        <i class="fas fa-chevron-right ps-1" id="departures-icon"></i>
                    </button>
                    <div
                        class="d-flex justify-content-center flex-column align-items-center darkbluebgs text-light h-100px collapsible-content">
                        <div class="mt-5 text-white">
                            DEPARTURES
                        </div>
                        <div class="selected-airport mt-6 text-white">
                            ALL
                        </div>
                    </div>

                    <div class="tab-pane active bg-color-white w-100 departureFlightTab collapsible-content flight-section-content pe-3"
                        id="DeparturesFlightTab">
                        <div class="card-body p-1 flight-content" id="kt_chat_contacts_body">
                            <div class="scroll-y me-n1 h-200px h-lg-auto mh-500px pe-1"
                                style="max-height: 291px; direction: rtl; overflow-y: auto;" data-kt-scroll="true"
                                data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                                data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_toolbar, #kt_app_toolbar, #kt_footer, #kt_app_footer, #kt_chat_contacts_header"
                                data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_contacts_body"
                                data-kt-scroll-offset="5px">
                                <div class="card card-flush ms-1" id="checking" style="direction: ltr;">

                                    <div class="card-body p-0 pt-0">
                                        <div class="timeline timeline-5 cursor-pointer">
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
            // Global variables for map functionality
            // const todayDate = moment().format('DD-MMM-YYYY');
            // const urlNew = new URL(window.location);

            // urlNew.searchParams.set('date', todayDate);
            // window.history.pushState({}, '', urlNew.toString());

            var map;
            var markersForMap = {};
            var airportMarkers = {};
            var trajectoryLinesForMap = {};
            var trajectoryVisibilityForMap = {};
            var allTrajectoryLines = []; // Array to store all trajectory lines
            var currentlySelectedFlightId = null; // Track the currently selected flight for toggle functionality
            var flightData = [];
            var originallyVisibleMarkers = new Set();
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
            var loadMapDataInterval; // New interval for map data

            //DEPARTURE
            function initializeDeparureDataTable(data) {
                $('#departures-loading-spinner').removeClass('show');

                depTotalRecords = data.length;
                depFlightsTable = $('#allDeparturesFlightTable').DataTable({
                    data: data,
                    columns: [{
                        data: 'timeline_item',
                        name: 'timeline_item',
                        orderable: false,
                        searchable: true
                    }, {
                        data: '_match',   // helper column
                        visible: false,   // hidden
                        defaultContent: 0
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

                                // Debug: Log the raw HTML and text for EC flights
                                if (text.includes('EC')) {
                                    // console.log('Raw HTML for EC flight:', data);
                                    // console.log('Extracted text for EC flight:', text);
                                }

                                // Extract specific flight-related information
                                let flightInfo = '';

                                // Get airline codes and flight numbers - expanded selector
                                let airlineCodes = div.querySelectorAll(
                                    '.fs-8, .fs-xxl-7, .fw-bold, img[alt], .text-dark, [class*="fs-"]');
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

                                // Also get all text content from the entire div to ensure we don't miss anything
                                let allText = div.textContent || div.innerText || '';
                                flightInfo += ' ' + allText;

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

                                // Remove duplicate text that might have been added multiple times
                                let words = searchText.split(' ');
                                let uniqueWords = [...new Set(words)];
                                searchText = uniqueWords.join(' ');

                                // Debug logging to help troubleshoot search issues
                                if (searchText.includes('EC')) {
                                    // console.log('EC flight found in search text:', searchText);
                                    // console.log('Original HTML data:', data);
                                }

                                // Ensure we return a clean searchable text
                                return searchText || '';
                            }
                            return data;
                        }
                    }],
                    paging: false,
                    info: false,
                    searching: true,
                    order: [],
                    search: {
                        smart: false,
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
                $('#arrivals-loading-spinner').removeClass('show');

                arrTotalRecords = data.length;
                arrFlightsTable = $('#allArrivalsFlightTable').DataTable({
                    data: data,
                    columns: [{
                        data: 'timeline_item',
                        name: 'timeline_item',
                        orderable: false,
                        searchable: true
                    }, {
                        data: '_match',   // helper column
                        visible: false,   // hidden
                        defaultContent: 0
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

                                // Debug: Log the raw HTML and text for EC flights
                                if (text.includes('EC')) {
                                    // console.log('Raw HTML for EC flight:', data);
                                    // console.log('Extracted text for EC flight:', text);
                                }

                                // Extract specific flight-related information
                                let flightInfo = '';

                                // Get airline codes and flight numbers - expanded selector
                                let airlineCodes = div.querySelectorAll(
                                    '.fs-8, .fs-xxl-7, .fw-bold, img[alt], .text-dark, [class*="fs-"]');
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

                                // Also get all text content from the entire div to ensure we don't miss anything
                                let allText = div.textContent || div.innerText || '';
                                flightInfo += ' ' + allText;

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

                                // Remove duplicate text that might have been added multiple times
                                let words = searchText.split(' ');
                                let uniqueWords = [...new Set(words)];
                                searchText = uniqueWords.join(' ');

                                // Debug logging to help troubleshoot search issues
                                if (searchText.includes('EC')) {
                                    // console.log('EC flight found in search text:', searchText);
                                    // console.log('Original HTML data:', data);
                                }

                                // Ensure we return a clean searchable text
                                return searchText || '';
                            }
                            return data;
                        }
                    }],
                    paging: false,
                    info: false,
                    searching: true,
                    order: [],
                    search: {
                        smart: false,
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
                    data: data,
                    columns: [{
                        data: 'timeline_item',
                        name: 'timeline_item',
                        orderable: false,
                        searchable: true
                    }, {
                        data: '_match',   // helper column
                        visible: false,   // hidden
                        defaultContent: 0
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
                    data: data,
                    columns: [{
                        data: 'timeline_item',
                        name: 'timeline_item',
                        orderable: false,
                        searchable: true
                    }, {
                        data: '_match',   // helper column
                        visible: false,   // hidden
                        defaultContent: 0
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

            // Collapsible sections functionality
            function initializeCollapsibleSections() {
                let arrivalsCollapsed = false;
                let departuresCollapsed = false;

                function updateMapWidth() {
                    const mapSection = $('#map-section');

                    // Remove all expansion classes first
                    mapSection.removeClass('expanded-map-one expanded-map-both');

                    if (arrivalsCollapsed && departuresCollapsed) {
                        // Both panels collapsed - map takes almost full width
                        mapSection.addClass('expanded-map-both');
                    } else if (arrivalsCollapsed || departuresCollapsed) {
                        // One panel collapsed - map expands to fill that space
                        mapSection.addClass('expanded-map-one');
                    }
                    // If neither collapsed, map returns to normal width (no class needed)
                }

                $('#arrivals-toggle').on('click', function () {
                    const arrivalsSection = $('#arrivals-section');
                    const arrivalsIcon = $('#arrivals-icon');

                    arrivalsCollapsed = !arrivalsCollapsed;

                    if (arrivalsCollapsed) {
                        arrivalsSection.addClass('collapsed');
                        arrivalsIcon.removeClass('fa-chevron-left').addClass('fa-chevron-right');
                        $('#departures-toggle').hide(); // Hide departures-toggle
                    } else {
                        arrivalsSection.removeClass('collapsed');
                        arrivalsIcon.removeClass('fa-chevron-right').addClass('fa-chevron-left');
                        $('#departures-toggle').show(); // Show departures-toggle
                    }

                    updateMapWidth();

                    setTimeout(() => {
                        if (typeof map !== 'undefined') {
                            map.invalidateSize();
                        }
                    }, 350);
                });

                $('#departures-toggle').on('click', function () {
                    const departuresSection = $('#departures-section');
                    const departuresIcon = $('#departures-icon');

                    departuresCollapsed = !departuresCollapsed;

                    if (departuresCollapsed) {
                        departuresSection.addClass('collapsed');
                        departuresIcon.removeClass('fa-chevron-right').addClass('fa-chevron-left');
                        $('#arrivals-toggle').hide(); // Hide arrivals-toggle
                    } else {
                        departuresSection.removeClass('collapsed');
                        departuresIcon.removeClass('fa-chevron-left').addClass('fa-chevron-right');
                        $('#arrivals-toggle').show(); // Show arrivals-toggle
                    }

                    updateMapWidth();

                    setTimeout(() => {
                        if (typeof map !== 'undefined') {
                            map.invalidateSize();
                        }
                    }, 350);
                });


                // Handle ESC key to expand all sections
                $(document).on('keydown', function (e) {
                    if (e.key === 'Escape' && (arrivalsCollapsed || departuresCollapsed)) {
                        if (arrivalsCollapsed) {
                            $('#arrivals-toggle').trigger('click');
                        }
                        if (departuresCollapsed) {
                            $('#departures-toggle').trigger('click');
                        }
                    }
                });
            }

            function updateDataTable(data) {
                depTotalRecords = data.departure_flights.length;
                depFlightsTable.clear();
                depFlightsTable.rows.add(data.departure_flights);
                var searchValue = $("#searchAllFlights").val();

                // Apply Flight Comms search pattern if there's a search value
                if (searchValue) {
                    let val = searchValue.toLowerCase().trim();
                    let words = val.split(/\s+/).filter(w => w.length > 0);

                    depFlightsTable.rows().every(function () {
                        let rowData = this.data();
                        let cellText = (rowData.timeline_item || '').toLowerCase();
                        let isMatch = words.length === 0 || words.every(word => {
                            let regex = new RegExp("\\b" + word + "\\b", "i");
                            return regex.test(cellText);
                        });
                        rowData._match = isMatch ? 1 : 0;
                        this.data(rowData);
                    });
                    depFlightsTable.column(1).search("1").draw();
                } else {
                    depFlightsTable.column(1).search('').draw();
                }

                arrTotalRecords = data.arrival_flights.length;
                arrFlightsTable.clear();
                arrFlightsTable.rows.add(data.arrival_flights);

                if (searchValue) {
                    let val = searchValue.toLowerCase().trim();
                    let words = val.split(/\s+/).filter(w => w.length > 0);

                    arrFlightsTable.rows().every(function () {
                        let rowData = this.data();
                        let cellText = (rowData.timeline_item || '').toLowerCase();
                        let isMatch = words.length === 0 || words.every(word => {
                            let regex = new RegExp("\\b" + word + "\\b", "i");
                            return regex.test(cellText);
                        });
                        rowData._match = isMatch ? 1 : 0;
                        this.data(rowData);
                    });
                    arrFlightsTable.column(1).search("1").draw();
                } else {
                    arrFlightsTable.column(1).search('').draw();
                }

                allTotalRecords = data.all_flights.length;
                allFlightsTable.clear();
                allFlightsTable.rows.add(data.all_flights);

                if (searchValue) {
                    let val = searchValue.toLowerCase().trim();
                    let words = val.split(/\s+/).filter(w => w.length > 0);

                    allFlightsTable.rows().every(function () {
                        let rowData = this.data();
                        let cellText = (rowData.timeline_item || '').toLowerCase();
                        let isMatch = words.length === 0 || words.every(word => {
                            let regex = new RegExp("\\b" + word + "\\b", "i");
                            return regex.test(cellText);
                        });
                        rowData._match = isMatch ? 1 : 0;
                        this.data(rowData);
                    });
                    allFlightsTable.column(1).search("1").draw();
                } else {
                    allFlightsTable.column(1).search('').draw();
                }

                cancelledTotalRecords = data.cancelled_flights.length;
                cancelledFlightsTable.clear();
                cancelledFlightsTable.rows.add(data.cancelled_flights);

                if (searchValue) {
                    let val = searchValue.toLowerCase().trim();
                    let words = val.split(/\s+/).filter(w => w.length > 0);

                    cancelledFlightsTable.rows().every(function () {
                        let rowData = this.data();
                        let cellText = (rowData.timeline_item || '').toLowerCase();
                        let isMatch = words.length === 0 || words.every(word => {
                            let regex = new RegExp("\\b" + word + "\\b", "i");
                            return regex.test(cellText);
                        });
                        rowData._match = isMatch ? 1 : 0;
                        this.data(rowData);
                    });
                    cancelledFlightsTable.column(1).search("1").draw();
                } else {
                    cancelledFlightsTable.column(1).search('').draw();
                }
            }

            $(document).ready(function () {
                if (window.location.href.includes('airport_id')) {
                    var airportId = getQueryParam('airport_id');
                    var airportName = $('.airport-link[data-airport-id="' + airportId + '"]').text();
                    $('.selected-airport').text(airportName);
                }

                // Initialize collapsible sections
                initializeCollapsibleSections();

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
                        if (depFlightsTable) {
                            depFlightsTable.column(1).search('').draw();
                        }
                        if (arrFlightsTable) {
                            arrFlightsTable.column(1).search('').draw();
                        }
                        if (allFlightsTable) {
                            allFlightsTable.column(1).search('').draw();
                        }
                        if (cancelledFlightsTable) {
                            cancelledFlightsTable.column(1).search('').draw();
                        }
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

                // Flight Comms search pattern - efficient word-based matching
                $searchInput.on('input', function () {
                    let val = $(this).val().toLowerCase().trim();

                    // Split input into words by space
                    let words = val.split(/\s+/).filter(w => w.length > 0);

                    // Apply search to all tables using Flight Comms pattern
                    if (depFlightsTable) {
                        depFlightsTable.rows().every(function () {
                            let rowData = this.data();
                            let cellText = (rowData.timeline_item || '').toLowerCase();

                            // Check if ALL words exist as whole words
                            let isMatch = words.length === 0 || words.every(word => {
                                let regex = new RegExp("\\b" + word + "\\b", "i");
                                return regex.test(cellText);
                            });

                            rowData._match = isMatch ? 1 : 0;
                            this.data(rowData);
                        });

                        depFlightsTable.column(1).search("1").draw();
                    }

                    if (arrFlightsTable) {
                        arrFlightsTable.rows().every(function () {
                            let rowData = this.data();
                            let cellText = (rowData.timeline_item || '').toLowerCase();

                            let isMatch = words.length === 0 || words.every(word => {
                                let regex = new RegExp("\\b" + word + "\\b", "i");
                                return regex.test(cellText);
                            });

                            rowData._match = isMatch ? 1 : 0;
                            this.data(rowData);
                        });

                        arrFlightsTable.column(1).search("1").draw();
                    }

                    if (allFlightsTable) {
                        allFlightsTable.rows().every(function () {
                            let rowData = this.data();
                            let cellText = (rowData.timeline_item || '').toLowerCase();

                            let isMatch = words.length === 0 || words.every(word => {
                                let regex = new RegExp("\\b" + word + "\\b", "i");
                                return regex.test(cellText);
                            });

                            rowData._match = isMatch ? 1 : 0;
                            this.data(rowData);
                        });

                        allFlightsTable.column(1).search("1").draw();
                    }

                    if (cancelledFlightsTable) {
                        cancelledFlightsTable.rows().every(function () {
                            let rowData = this.data();
                            let cellText = (rowData.timeline_item || '').toLowerCase();

                            let isMatch = words.length === 0 || words.every(word => {
                                let regex = new RegExp("\\b" + word + "\\b", "i");
                                return regex.test(cellText);
                            });

                            rowData._match = isMatch ? 1 : 0;
                            this.data(rowData);
                        });

                        cancelledFlightsTable.column(1).search("1").draw();
                    }
                });

                // ESC closes search
                $(document).on('keydown', function (e) {
                    if (e.key === 'Escape') {
                        $searchContainer.addClass('d-none');
                        // Clear search when closing
                        $searchInput.val('');
                        // Reset all tables
                        if (depFlightsTable) {
                            depFlightsTable.column(1).search('').draw();
                        }
                        if (arrFlightsTable) {
                            arrFlightsTable.column(1).search('').draw();
                        }
                        if (allFlightsTable) {
                            allFlightsTable.column(1).search('').draw();
                        }
                        if (cancelledFlightsTable) {
                            cancelledFlightsTable.column(1).search('').draw();
                        }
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

                    // Show loader for airport switching
                   // $('#loader').show();

                    // Reload flights with the selected airport
                    if (loadFlightsInterval) {
                        clearInterval(loadFlightsInterval);
                        loadFlights(true).then(() => {});
                    } else {
                        loadFlights().then(() => {});
                    }

                    loadFlightsInterval = setInterval(function () {
                        loadFlights(true).then(() => {});
                    }, 600000);

                    loadMapData().then(() => {});
                });

                // Reset button functionality
                $(document).on('click', '#reset-button', function () {
                    let currentUrl = window.location.href;
                    let url = new URL(currentUrl);

                    url.searchParams.delete('date');
                    url.searchParams.delete('flight_id');

                    window.location.href = url.toString();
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
                // url.searchParams.delete('date');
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
                    loadFlights(true).then(() => {

                        });
                } else {
                   loadFlights().then(() => {});
                }
                loadFlightsInterval = setInterval(function () {
                    loadFlights(true).then(() => {});
                }, 600000); 

                // Set up map data refresh interval
                if (loadMapDataInterval) {
                    clearInterval(loadMapDataInterval);
                }
                loadMapDataInterval = setInterval(function () {
                     loadMapData().then(() => {});
                }, 300000); // 30 seconds
            }

            async function loadFlights(updateOnly = false) {

                if (!updateOnly) {
                    // Show minimal loading indicators
                    $('#arrivals-loading-spinner').addClass('show');
                    $('#departures-loading-spinner').addClass('show');
                    $('.flight-content').addClass('loading');
                }

                // var date = "{{ !empty(\Request::get('date')) ? \Request::get('date') : date('d-M-Y') }}";
                var date = getQueryParam('date') || "{{ date('d-M-Y') }}";
                var flight_id = getQueryParam('flight_id');
                var airport_id = getQueryParam('airport_id');

                // If no airport_id is set, default to FRA (2738)
                if (!airport_id) {
                    airport_id = '2738';
                }
                   //  $('#loader').show();

                $.ajax({
                    url: "{{ route('flight.comms.flightCommsDataNewflightposition') }}",
                    method: 'GET',
                    data: {
                        date: date,
                        flight_id: flight_id,
                        airport_id: airport_id
                    },
                    success: function (data) {
                        $('.flight-content').removeClass('loading');

                        if (updateOnly && depFlightsTable) {
                            updateDataTable(data);
                        } else {
                            // Initialize tables - they will handle hiding loaders
                            initializeDeparureDataTable(data.departure_flights);
                            initializeArrivalDataTable(data.arrival_flights);
                            initializeAllDataTable(data.all_flights);
                            initializeCencelledDataTable(data.cancelled_flights);
                        }
                        if (data.newMessageAlert > 0) {
                            var beepRec = new Audio("{{ asset('assets/media/receive_message.mp3') }}");
                            beepRec.play();
                        }


                       //   hideLoader();
                    },
                    error: function () {
                        // Hide loaders on error
                        $('#arrivals-loading-spinner').removeClass('show');
                        $('#departures-loading-spinner').removeClass('show');
                        $('.flight-content').removeClass('loading');
                        hideLoader();
                    }
                });
            }

            // Function to load map data for a specific date via AJAX
            async function loadMapDataForDate(date) {
                var airport_id = getQueryParam('airport_id');

                // If no airport_id is set, default to FRA (2738)
                if (!airport_id) {
                    airport_id = 'all';
                }

                // Show loading indicator for map
                const loader = $('#loader');
                loader.show();
                 // Clear existing map data completely
                 clearMapData();

                // Check if the date is today
                var today = moment().format('DD-MMM-YYYY');
                var isToday = date === today;

                // Choose the appropriate URL based on date
                var mapDataUrl = isToday ? "{{ url('current-map-data') }}" : "{{ url('map-data') }}";

                $.ajax({
                    url: mapDataUrl,
                    method: 'GET',
                    data: {
                        date: date,
                        airport_id: airport_id
                    },
                    success: function (response) {
                        if (response.success && response.data) {
                            // Update flight data
                            flightData = response.data;
                            addAircraftMarkersToMap().then(() => {
                                console.log("Another task running...1");
                                updateAircraftPositions();
                               hideLoader();
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error loading map data for date:', error);
                        // Always hide loader even on error
                        loader.hide();
                    },
                    complete: function() {
                        // Additional safety check to ensure loader is hidden
                        loader.hide();
                    }
                });

                // For current date, also load map-data for flight details on click
                if (isToday) {
                    $.ajax({
                        url: "{{ url('map-data') }}",
                        method: 'GET',
                        data: {
                            date: date,
                            airport_id: airport_id
                        },
                        success: function (response) {
                            if (response.success && response.data) {
                                // Store this data for flight details on click
                                window.detailFlightData = response.data;
                                
                                // Create a lookup map for quick access to flight details by flight_id
                                window.flightDetailsLookup = {};
                                response.data.forEach(function(flight) {
                                    if (flight.flight_position && flight.flight_position.flight_id) {
                                        window.flightDetailsLookup[flight.flight_position.flight_id] = flight;
                                    }
                                });
                                
                                console.log("Flight detail data loaded for current date");
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('Error loading flight detail data:', error);
                        }
                    });
                } else {
                    // For previous dates, use the same data for both map and details
                    window.detailFlightData = flightData;
                    window.flightDetailsLookup = {};
                    if (flightData) {
                        flightData.forEach(function(flight) {
                            if (flight.flight_position && flight.flight_position.flight_id) {
                                window.flightDetailsLookup[flight.flight_position.flight_id] = flight;
                            }
                        });
                    }
                }

                loadFlights(true).then(() => {});
            }

            // Function to load map data via AJAX
            async function loadMapData() {
                var date = "{{ !empty(\Request::get('date')) ? \Request::get('date') : date('d-M-Y') }}";
                var airport_id = getQueryParam('airport_id');

                // If no airport_id is set, default to FRA (2738)
                if (!airport_id) {
                    airport_id = 'all';
                }
                showLoader();
                 // Clear existing map data completely
                clearMapData();

                // Check if the date is today
                var today = moment().format('DD-MMM-YYYY');
                var isToday = date === today;

                // Choose the appropriate URL based on date
                var mapDataUrl = isToday ? "{{ url('current-map-data') }}" : "{{ url('map-data') }}";

                $.ajax({
                    url: mapDataUrl,
                    method: 'GET',
                    data: {
                        date: date,
                        airport_id: airport_id
                    },
                    success: function (response) {
                        if (response.success && response.data) {
                            // Update flight data
                            flightData = response.data;
                            // Add aircraft markers and trajectories to map
                            addAircraftMarkersToMap().then(() => {
                                console.log("Another task running...2");
                                updateAircraftPositions();
                                 $('#loader').hide();
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error loading map data:', error);
                        firstLoad = 1;
                        hideLoader();
                    }
                });

                // For current date, also load map-data for flight details on click
                if (isToday) {
                    $.ajax({
                        url: "{{ url('map-data') }}",
                        method: 'GET',
                        data: {
                            date: date,
                            airport_id: airport_id
                        },
                        success: function (response) {
                            if (response.success && response.data) {
                                // Store this data for flight details on click
                                window.detailFlightData = response.data;
                                
                                // Create a lookup map for quick access to flight details by flight_id
                                window.flightDetailsLookup = {};
                                response.data.forEach(function(flight) {
                                    if (flight.flight_position && flight.flight_position.flight_id) {
                                        window.flightDetailsLookup[flight.flight_position.flight_id] = flight;
                                    }
                                });
                                
                                console.log("Flight detail data loaded for current date");
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('Error loading flight detail data:', error);
                        }
                    });
                } else {
                    // For previous dates, use the same data for both map and details
                    window.detailFlightData = flightData;
                    window.flightDetailsLookup = {};
                    if (flightData) {
                        flightData.forEach(function(flight) {
                            if (flight.flight_position && flight.flight_position.flight_id) {
                                window.flightDetailsLookup[flight.flight_position.flight_id] = flight;
                            }
                        });
                    }
                }
            }

            // Function to clear existing map data
            function clearMapData() {
                // Remove all trajectory lines and waypoint markers from both systems
                allTrajectoryLines.forEach(t => {
                    if (t.line && map.hasLayer(t.line)) {
                        map.removeLayer(t.line);
                    }
                });

                // Also remove from trajectoryLinesForMap system
                Object.keys(trajectoryLinesForMap).forEach(key => {
                    const line = trajectoryLinesForMap[key];
                    if (line && map.hasLayer(line)) {
                        map.removeLayer(line);
                    }
                });

                // Remove all aircraft markers
                Object.keys(markersForMap).forEach(id => {
                    const group = markersForMap[id];
                    if (map.hasLayer(group)) {
                        map.removeLayer(group);
                    }
                });

                // Remove all waypoint markers
                Object.keys(trajectoryLinesForMap).forEach(key => {
                    if (key.includes('_waypoint_')) {
                        const waypointMarker = trajectoryLinesForMap[key];
                        if (map.hasLayer(waypointMarker)) {
                            map.removeLayer(waypointMarker);
                        }
                    }
                });

                // Clear all arrays and objects
                allTrajectoryLines = [];
                markersForMap = {};
                trajectoryLinesForMap = {};
                trajectoryVisibilityForMap = {};
                
                // Reset currently selected flight
                currentlySelectedFlightId = null;
                originallyVisibleMarkers.clear();

            }

            // Function to update existing aircraft positions when new data arrives
            function updateAircraftPositions() {

                flightData.forEach(function (point, index) {
                    const flightId = point.flight_position?.flight_id || `flight_${index}`;
                    if (point.flight_position?.lat && point.flight_position?.lon && markersForMap[flightId]) {
                        const markerGroup = markersForMap[flightId];
                        const layers = markerGroup.getLayers();

                        if (layers.length >= 2) {
                            const marker = layers[0]; // Aircraft marker
                            const label = layers[1]; // Badge label

                            // Determine new aircraft position
                            let aircraftLat, aircraftLon;
                            if (point.flight_trajectory && point.flight_trajectory.aircraft_position) {
                                aircraftLat = point.flight_trajectory.aircraft_position.lat;
                                aircraftLon = point.flight_trajectory.aircraft_position.lon;
                            } else {
                                aircraftLat = point.flight_position.lat;
                                aircraftLon = point.flight_position.lon;
                            }

                            // Update positions normally
                            const newLatLng = L.latLng(aircraftLat, aircraftLon);
                            marker.setLatLng(newLatLng);
                            label.setLatLng(newLatLng);

                            // Maintain rotation
                            const currentRotation = marker.options?.rotationAngle || marker
                                ._rotationAngle || 0;
                            if (currentRotation) {
                                marker.setRotationAngle(currentRotation);
                            }

                            // Update badge content but maintain stable positioning
                            // Use stored stable anchor to prevent shifting during zoom/pan
                            const stableAnchor = markerGroup._stableBadgeAnchor || [60, 15];
                            label.setIcon(L.divIcon({
                                className: 'flight-label',
                                html: point.tooltip_html_2,
                                iconSize: [120, 25],
                                iconAnchor: stableAnchor // Use stored stable anchor
                            }));
                        }
                    }
                });
            }

            // Function to add aircraft markers and trajectories to map
            async function addAircraftMarkersToMap() {
                // Check if we have flight data
                if (!flightData || flightData.length === 0) {
                    return;
                }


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

                        const flightId = point.flight_position.flight_id;
                        const flightName = point.flight_position.flight;


                        // Create flight roadmap if waypoints exist
                        if (point.flight_trajectory && point.flight_trajectory.waypoints && point
                            .flight_trajectory.waypoints.length >= 1) {
                            const trajectory = point.flight_trajectory;

                            // Create flight roadmap connecting all waypoints
                            if (trajectory.waypoints.length >= 2) {
                                const waypointCoords = trajectory.waypoints.map(waypoint => [waypoint.lat,
                                waypoint.lon
                                ]);

                                const trajectoryLine = L.polyline(waypointCoords, {
                                    color: 'gray',
                                    weight: 0.5,
                                    interactive: false
                                });

                                // Initially hide the trajectory line
                                trajectoryLine.addTo(map);
                                map.removeLayer(trajectoryLine);
                                trajectoryLinesForMap[flightId] = trajectoryLine;
                                trajectoryVisibilityForMap[flightId] = false;

                                // Store trajectory info in array
                                allTrajectoryLines.push({
                                    flightId: flightId,
                                    line: trajectoryLine,
                                    waypoints: trajectory.waypoints,
                                    type: 'multi'
                                });

                            } else if (trajectory.waypoints.length === 1) {
                                // For single waypoint, draw a short, light line
                                const singleWaypoint = trajectory.waypoints[0];
                                const shortLineDistance = 0.01;

                                // Get rotation for line direction
                                const aircraftRotation = point.flight_trajectory?.aircraft_rotation || 0;
                                const lineEndLat = singleWaypoint.lat + (shortLineDistance * Math.cos(
                                    aircraftRotation * Math.PI / 180));
                                const lineEndLon = singleWaypoint.lon + (shortLineDistance * Math.sin(
                                    aircraftRotation * Math.PI / 180));

                                const shortLine = L.polyline([
                                    [singleWaypoint.lat, singleWaypoint.lon],
                                    [lineEndLat, lineEndLon]
                                ], {
                                    color: '#0077b6',
                                    weight: 0.5,
                                    opacity: 0.4,
                                    interactive: false
                                });

                                // Initially hide the trajectory line
                                shortLine.addTo(map);
                                map.removeLayer(shortLine);
                                trajectoryLinesForMap[flightId] = shortLine;
                                trajectoryVisibilityForMap[flightId] = false;

                                // Store trajectory info in array
                                allTrajectoryLines.push({
                                    flightId: flightId,
                                    line: shortLine,
                                    waypoints: trajectory.waypoints,
                                    type: 'single'
                                });
                            }

                            // Add waypoint markers
                            trajectory.waypoints.forEach((waypoint, wpIndex) => {
                                if (wpIndex < trajectory.waypoints.length - 1) {
                                    let markerColor, markerTooltip, markerWeight;

                                    if (wpIndex === 0) {
                                        markerColor = '#28a745';
                                        markerWeight = 2;
                                        markerTooltip =
                                            ` ${waypoint.flight ? waypoint.flight : ''} - Start Point<br/>
                                                LAT ${waypoint.lat ? (Math.round(waypoint.lat * 10) / 10).toFixed(1) : 'N/A'} LNG ${waypoint.lon ? (Math.round(waypoint.lon * 10) / 10).toFixed(1) : 'N/A'}
                                                ${waypoint.flight_level ? '<br/>FL: ' + waypoint.flight_level : ''}
                                                ${waypoint.altitude ? '<br/>Alt: ' + waypoint.altitude + ' ft' : ''}
                                                ${waypoint.last_updated_date ? '<div style="text-align: right; font-size: 0.85em; color: #fff;">Updated ' + waypoint.last_updated_date + '</div>' : ''}`;
                                    } else {
                                        markerColor = '#ffc107';
                                        markerWeight = 0.25;
                                        markerTooltip =
                                            ` ${waypoint.flight ? waypoint.flight : ''} - Waypoint ${wpIndex + 1}<br/>
                                                LAT ${waypoint.lat ? (Math.round(waypoint.lat * 10) / 10).toFixed(1) : 'N/A'} LNG ${waypoint.lon ? (Math.round(waypoint.lon * 10) / 10).toFixed(1) : 'N/A'}
                                                    ${waypoint.flight_level ? '<br/>FL: ' + waypoint.flight_level : ''}
                                                ${waypoint.altitude ? '<br/>Alt: ' + waypoint.altitude + ' ft' : ''}
                                                ${waypoint.last_updated_date ? '<div style="text-align: right; font-size: 0.85em; color: #fff;">Updated ' + waypoint.last_updated_date + '</div>' : ''}`;
                                    }

                                    const waypointMarker = L.circleMarker([waypoint.lat, waypoint
                                        .lon
                                    ], {
                                        radius: 3,
                                        fillColor: markerColor,
                                        color: '#ffffff',
                                        weight: markerWeight,
                                        opacity: 1,
                                        fillOpacity: 0.9,
                                        interactive: true
                                    });

                                    waypointMarker.addTo(map);
                                    map.removeLayer(waypointMarker);
                                    waypointMarker.bindTooltip(markerTooltip, {
                                        permanent: false,
                                        direction: 'top',
                                        className: wpIndex === 0 ?
                                            'trajectory-tooltip start-position-tooltip' :
                                            'trajectory-tooltip waypoint-tooltip'
                                    });

                                    trajectoryLinesForMap[flightId + '_waypoint_' + wpIndex] =
                                        waypointMarker;

                                    // Store waypoint marker in array
                                    allTrajectoryLines.push({
                                        flightId: flightId,
                                        line: waypointMarker,
                                        waypoint: waypoint,
                                        type: 'waypoint',
                                        index: wpIndex
                                    });
                                }
                            });
                        }

                        const markerGroup = createMarkerWithLabel(point, iconColor, index);
                        const forDateParam = new URLSearchParams(window.location.search);
                        let dateParam = forDateParam.get('date');

                        if (!dateParam) {
                            dateParam = moment.utc().format('DD-MMM-YYYY');
                        }

                        const today = moment.utc().format('DD-MMM-YYYY');
                        const todayDate = moment.utc().format('YYYY-MM-DD HH:mm:ss');
                        const parsedDate = moment.utc(dateParam, 'DD-MMM-YYYY', true);

                        // console.log('dateParam', dateParam);
                        // console.log('today', today);
                        // console.log('todayDate', todayDate);
                        // console.log('parsedDate', parsedDate);

                        // if (parsedDate.isValid()) {
                        //     const formattedDate = parsedDate.format('DD-MMM-YYYY');

                        //     // console.log('formattedDate', formattedDate);

                        //     if (formattedDate === today && point.flight_departure_time <= todayDate && point
                        //         .flight_arrival_time >= todayDate) {
                        //         // console.log('adding to map');
                        //         markerGroup.addTo(map);
                        //     } else {
                        //         // markerGroup.addTo(map);
                        //         // console.log('not adding to map');
                        //     }

                        // } else {
                        //     console.error('Invalid or unrecognized date format:', dateParam);
                        // }
                        if (parsedDate.isValid()) {
                            const formattedDate = parsedDate.format('DD-MMM-YYYY');

                            if (formattedDate === today &&
                                point.flight_departure_time <= todayDate &&
                                point.flight_arrival_time >= todayDate) {

                                // Convert times to moment objects for accurate comparison
                                const depTime = moment(point.flight_departure_time);
                                const arrTime = moment(point.flight_arrival_time);
                                const currentTime = moment(todayDate);

                                // Calculate flight duration in minutes
                                const flightDuration = arrTime.diff(depTime, 'minutes');
                                const fiveHoursInMinutes = 5 * 60; // 5 hours in minutes

                                // Calculate tracking windows based on flight duration
                                const twoHours = 2 * 60; // 2 hours in minutes
                                const stopTrackingTime = moment(depTime).add(2, 'hours');
                                const resumeTrackingTime = moment(arrTime).subtract(2, 'hours');

                                // Calculate minutes for logging
                                const minsFromDep = currentTime.diff(depTime, 'minutes');
                                const minsToArr = arrTime.diff(currentTime, 'minutes');
                                console.log(`Flight ID: ${flightId || 'N/A'}`);
                                console.log(`Flight Name: ${flightName || 'N/A'}`);
                                console.log(`Flight Duration: ${flightDuration} minutes (${Math.round(flightDuration/60)} hours)`);
                                console.log(`Minutes since departure: ${minsFromDep}, Minutes until arrival: ${minsToArr}`);
                                console.log(`Current time: ${currentTime.format('HH:mm')}`);

                                if (flightDuration > fiveHoursInMinutes) {
                                    // Long flight (>5h): show during first 2h after departure OR last 2h before arrival
                                    console.log(`Long flight detected (>5h)`);
                                    console.log(`Stop tracking at: ${stopTrackingTime.format('HH:mm')}`);
                                    console.log(`Resume tracking at: ${resumeTrackingTime.format('HH:mm')}`);

                                    if (
                                        (currentTime.isSameOrAfter(depTime) && currentTime.isBefore(stopTrackingTime)) ||
                                        (currentTime.isSameOrAfter(resumeTrackingTime) && currentTime.isSameOrBefore(arrTime))
                                    ) {
                                        console.log('→ Showing flight: Within 2h window of departure/arrival');
                                        markerGroup.addTo(map);
                                    } else {
                                        console.log('→ Not showing flight: Outside 2h window of departure/arrival');
                                    }
                                } else {
                                    // Short flight (≤5h): show throughout the entire flight
                                    console.log('Short flight detected (≤5h)');
                                    if (currentTime.isSameOrAfter(depTime) && currentTime.isSameOrBefore(arrTime)) {
                                        console.log('→ Showing flight: Within flight duration window');
                                        markerGroup.addTo(map);
                                    } else {
                                        console.log('→ Not showing flight: Outside flight duration window');
                                    }
                                }

                            } else {

                                console.log("Not within today's departure/arrival window → Not adding to map.");
                            }

                        } else {
                            console.error('Invalid or unrecognized date format:', dateParam);
                        }




                        if (flightId) {
                            markersForMap[flightId] = markerGroup;
                        }
                    }
                });
            }

            async function loadCurrentMapData() {
                var date = "{{ !empty(\Request::get('date')) ? \Request::get('date') : date('d-M-Y') }}";
                var airport_id = getQueryParam('airport_id');

                // If no airport_id is set, default to FRA (2738)
                if (!airport_id) {
                    airport_id = 'all';
                }
                showLoader();
                // Clear existing map data completely
                clearMapData();

                $.ajax({
                    url: "{{ url('current-map-data') }}",
                    method: 'GET',
                    data: {
                        date: date,
                        airport_id: airport_id
                    },
                    success: function (response) {
                        if (response.success && response.data) {
                            // Update flight data 
                            currentFlightData = response.data;
                            // Add aircraft markers and trajectories to map
                            currentaddAircraftMarkersToMap().then(() => {
                                console.log("Another task running...3");
                                updateAircraftPositions();
                                $('#loader').hide();
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error loading current map data:', error);
                        firstLoad = 1;
                        hideLoader();
                    }
                });
            }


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

            function createMarkerWithLabel(point, iconColor, index) {

                // Determine aircraft position and rotation
                let aircraftLat, aircraftLon, rotation = 0;
                let rotationSource = 'none';

                // If flight trajectory exists, use the last waypoint for aircraft position
                if (point.flight_trajectory && point.flight_trajectory.aircraft_position) {
                    aircraftLat = point.flight_trajectory.aircraft_position.lat;
                    aircraftLon = point.flight_trajectory.aircraft_position.lon;

                    // For single waypoint flights, use default direction logic

                    if (point.flight_trajectory.waypoints && point.flight_trajectory.waypoints.aircraft_rotation ===
                        234) {
                        rotation = 0; // Will be calculated using default logic below
                        rotationSource = 'single waypoint - default logic';
                    } else {
                        rotation = point.flight_trajectory.aircraft_rotation || 0;
                        rotationSource = 'waypoint bearing';
                    }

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
                if (rotation === 0 && point.flight_trajectory && point.flight_trajectory.waypoints && point
                    .flight_trajectory.waypoints.length === 1) {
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
                if (point.flight_position.ac_type.startsWith('AT') || point.flight_position.ac_type.startsWith(
                    'at')) {
                    image = '/ATR720.png';
                } else {
                    image = '/aircraft.png';
                }

                // Create aircraft marker with stable positioning
                const aircraftIcon = createAircraftIcon(image);
                const aircraftPosition = L.latLng(aircraftLat, aircraftLon);

                const marker = L.marker(aircraftPosition, {
                    icon: aircraftIcon,
                    rotationAngle: rotation,
                    rotationOrigin: 'center center',
                    zIndexOffset: 2000,
                    draggable: false,
                    keyboard: false,
                    title: ''
                });

                // Set rotation using leaflet-rotatedmarker
                marker.setRotationAngle(rotation);

                // Calculate stable badge anchor position (only once during creation)
                const stableBadgeAnchor = calculateBadgePosition(rotation, index);

                // Create badge label positioned relative to aircraft
                const label = L.marker(aircraftPosition, {
                    icon: L.divIcon({
                        className: 'flight-label',
                        html: point.tooltip_html_2,
                        iconSize: [120, 25],
                        iconAnchor: stableBadgeAnchor // Use stable anchor position
                    }),
                    zIndexOffset: 100,
                    interactive: false,
                    keyboard: false // Prevent keyboard interactions
                });

                // Create layer group
                const group = L.layerGroup([marker, label]);

                // Store marker data for badge positioning
                group._aircraftMarker = marker;
                group._badgeLabel = label;
                group._rotation = rotation;
                group._index = index;
                group._stableBadgeAnchor = stableBadgeAnchor; // Store stable anchor for reuse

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

                // Add click handler to toggle trajectory visibility
                marker.on('click', function (e) {
                    // Determine flight ID for this marker
                    let flightId = point.flight_position?.flight_id || `flight_${index}`;

                    // Debug: Check if we have flight details for this flight
                    console.log('Flight clicked:', flightId);
                    if (window.flightDetailsLookup && window.flightDetailsLookup[flightId]) {
                        console.log('Flight details found:', window.flightDetailsLookup[flightId]);
                    } else {
                        console.log('No flight details found for flight:', flightId);
                        console.log('Available flight details:', Object.keys(window.flightDetailsLookup || {}));
                    }

                    // Toggle trajectory visibility for the clicked aircraft
                    if (trajectoryVisibilityForMap[flightId] !== undefined) {
                        if (trajectoryVisibilityForMap[flightId]) {
                            // Hide trajectory and waypoints
                            if (trajectoryLinesForMap[flightId]) {
                                map.removeLayer(trajectoryLinesForMap[flightId]);
                            }
                            // Hide all waypoint markers for this flight
                            Object.keys(trajectoryLinesForMap).forEach(key => {
                                if (key.startsWith(flightId + '_waypoint_')) {
                                    map.removeLayer(trajectoryLinesForMap[key]);
                                }
                            });
                            trajectoryVisibilityForMap[flightId] = false;
                        } else {
                            // Hide all other trajectories first
                            Object.keys(trajectoryLinesForMap).forEach(key => {
                                if (key !== flightId && !key.includes('_waypoint_')) {
                                    if (trajectoryLinesForMap[key]) {
                                        map.removeLayer(trajectoryLinesForMap[key]);
                                        trajectoryVisibilityForMap[key] = false;
                                    }
                                }
                            });

                            // Show trajectory and waypoints for clicked aircraft
                            if (trajectoryLinesForMap[flightId]) {
                                map.addLayer(trajectoryLinesForMap[flightId]);
                            }
                            // Show all waypoint markers for this flight
                            Object.keys(trajectoryLinesForMap).forEach(key => {
                                if (key.startsWith(flightId + '_waypoint_')) {
                                    map.addLayer(trajectoryLinesForMap[key]);
                                }
                            });
                            trajectoryVisibilityForMap[flightId] = true;
                        }
                    }
                    hit_me(flightId);

                    // Prevent event bubbling
                    e.originalEvent.stopPropagation();
                });

                return group;
            }

            function createAircraftIcon(image) {
                return L.icon({
                    iconUrl: image,
                    iconSize: [20, 20],
                    iconAnchor: [14, 14],
                    className: 'aircraft-icon'
                });
            }

            function calculateBadgePosition(aircraftRotation, index) {
                // Position badge directly at the tail of aircraft (180 degrees from nose)
                const tailAngle = aircraftRotation + 180;

                // FIXED consistent distance for all aircraft - no random spacing
                const fixedDistance = 42; // Consistent 42px distance from aircraft center

                // Convert tail angle to radians
                const tailAngleRad = (tailAngle * Math.PI) / 180;

                // Calculate precise offset from aircraft center
                const offsetX = Math.cos(tailAngleRad) * fixedDistance;
                const offsetY = Math.sin(tailAngleRad) * fixedDistance;

                // Return anchor point for badge positioning
                // Using 60,15 as reference point for 120x25 badge size
                return [60 - offsetX, 15 - offsetY];
            }

            // Function to create airport markers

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
                onSelectDate: function (ct) {
                    const formattedDate = moment(ct).format('DD-MMM-YYYY');
                    navigateToDate(formattedDate);
                }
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

            // ... existing code ...

            // Function to handle flight clicks from timeline items (called by onclick handlers)
            function openModal(flight_id) {
                console.log('openModal called for flight:', flight_id);
                hit_me(flight_id);
            }
            
            // Make openModal available globally for onclick handlers
            window.openModal = openModal;

            function hit_me(flight_id) {
                // Toggle off if same flight is clicked again
                console.log('dd',currentlySelectedFlightId, flight_id);
                if (currentlySelectedFlightId === flight_id) {
                    // Clear URL parameter
                    const url = new URL(window.location.href);
                    url.searchParams.delete('flight_id');
                    window.history.replaceState(null, null, url);

                    currentlySelectedFlightId = null;

                    // Hide the currently selected flight marker
                    const currentGroup = markersForMap[flight_id];
                    if (currentGroup && map.hasLayer(currentGroup)) {
                        map.removeLayer(currentGroup);
                    }

                    // Show all originally visible aircraft markers again
                    originallyVisibleMarkers.forEach(id => {
                        if (id !== flight_id) { // Don't add the current flight again
                            const group = markersForMap[id];
                            if (group && !map.hasLayer(group)) {
                                group.addTo(map);
                            }
                        }
                    });

                    // Remove all timeline highlights
                    document.querySelectorAll('.timeline-item').forEach(item => {
                        item.classList.remove('leftPanelItemActive');
                    });

                    allTrajectoryLines.forEach(t => {
                        if (t.line && map.hasLayer(t.line)) {
                            map.removeLayer(t.line);
                        }
                    });

                    return;
                }

                // Set new selected flight
                currentlySelectedFlightId = flight_id;

                // Store which markers are currently visible before hiding them
                originallyVisibleMarkers.clear();
                Object.keys(markersForMap).forEach(id => {
                    if (map.hasLayer(markersForMap[id])) {
                        originallyVisibleMarkers.add(id);
                    }
                });

                // Hide all other aircraft markers first
                Object.keys(markersForMap).forEach(id => {
                    if (id !== flight_id) {
                        const group = markersForMap[id];
                        if (map.hasLayer(group)) {
                            map.removeLayer(group);
                        }
                    }
                });

                // Remove from allTrajectoryLines array
                allTrajectoryLines.forEach(t => {
                    if (t.line && map.hasLayer(t.line)) {
                        map.removeLayer(t.line);
                    }
                });

                // Also remove from trajectoryLinesForMap system
                Object.keys(trajectoryLinesForMap).forEach(key => {
                    const line = trajectoryLinesForMap[key];
                    if (line && map.hasLayer(line)) {
                        map.removeLayer(line);
                    }
                });

                // Remove all timeline highlights
                document.querySelectorAll('.timeline-item').forEach(item => {
                    item.classList.remove('leftPanelItemActive');
                });

                // Highlight selected timeline item
                const selectedItem = document.getElementById(flight_id);
                if (selectedItem) {
                    const timelineItem = selectedItem.querySelector('.timeline-item');
                    if (timelineItem) {
                        timelineItem.classList.add('leftPanelItemActive');
                    }
                }

                // Update URL with new flight ID
                const url = new URL(window.location.href);
                url.searchParams.set('flight_id', flight_id);
                window.history.replaceState(null, null, url);

                // Show selected flight's marker and trajectory
                let markerGroup = markersForMap[flight_id];
                
                // If flight is not in current markers (e.g., arrivals/departures not currently in air),
                // try to create marker from detailed flight data
                if (!markerGroup && window.flightDetailsLookup && window.flightDetailsLookup[flight_id]) {
                    console.log('Creating marker for flight from detailed data:', flight_id);
                    const flightDetail = window.flightDetailsLookup[flight_id];
                    
                    // Create marker from detailed flight data
                    if (flightDetail.flight_position?.lat && flightDetail.flight_position?.lon) {
                        const tempMarkerGroup = createMarkerWithLabel(flightDetail, 'blue', 0);
                        markersForMap[flight_id] = tempMarkerGroup;
                        markerGroup = tempMarkerGroup;
                        
                        // Also create trajectory if available
                        if (flightDetail.flight_trajectory && flightDetail.flight_trajectory.waypoints && flightDetail.flight_trajectory.waypoints.length >= 1) {
                            const trajectory = flightDetail.flight_trajectory;
                            
                            if (trajectory.waypoints.length >= 2) {
                                const waypointCoords = trajectory.waypoints.map(waypoint => [waypoint.lat, waypoint.lon]);
                                const trajectoryLine = L.polyline(waypointCoords, {
                                    color: 'gray',
                                    weight: 0.5,
                                    interactive: false
                                });
                                
                                trajectoryLine.addTo(map);
                                map.removeLayer(trajectoryLine);
                                trajectoryLinesForMap[flight_id] = trajectoryLine;
                                trajectoryVisibilityForMap[flight_id] = false;
                                
                                allTrajectoryLines.push({
                                    flightId: flight_id,
                                    line: trajectoryLine,
                                    waypoints: trajectory.waypoints,
                                    type: 'multi'
                                });
                            }
                            
                            // Add waypoint markers
                            trajectory.waypoints.forEach((waypoint, wpIndex) => {
                                if (wpIndex < trajectory.waypoints.length - 1) {
                                    let markerColor, markerTooltip, markerWeight;
                                    
                                    if (wpIndex === 0) {
                                        markerColor = '#28a745';
                                        markerWeight = 2;
                                        markerTooltip = ` ${waypoint.flight ? waypoint.flight : ''} - Start Point<br/>
                                            LAT ${waypoint.lat ? (Math.round(waypoint.lat * 10) / 10).toFixed(1) : 'N/A'} LNG ${waypoint.lon ? (Math.round(waypoint.lon * 10) / 10).toFixed(1) : 'N/A'}
                                            ${waypoint.flight_level ? '<br/>FL: ' + waypoint.flight_level : ''}
                                            ${waypoint.altitude ? '<br/>Alt: ' + waypoint.altitude + ' ft' : ''}
                                            ${waypoint.last_updated_date ? '<div style="text-align: right; font-size: 0.85em; color: #fff;">Updated ' + waypoint.last_updated_date + '</div>' : ''}`;
                                    } else {
                                        markerColor = '#ffc107';
                                        markerWeight = 0.25;
                                        markerTooltip = ` ${waypoint.flight ? waypoint.flight : ''} - Waypoint ${wpIndex + 1}<br/>
                                            LAT ${waypoint.lat ? (Math.round(waypoint.lat * 10) / 10).toFixed(1) : 'N/A'} LNG ${waypoint.lon ? (Math.round(waypoint.lon * 10) / 10).toFixed(1) : 'N/A'}
                                            ${waypoint.flight_level ? '<br/>FL: ' + waypoint.flight_level : ''}
                                            ${waypoint.altitude ? '<br/>Alt: ' + waypoint.altitude + ' ft' : ''}
                                            ${waypoint.last_updated_date ? '<div style="text-align: right; font-size: 0.85em; color: #fff;">Updated ' + waypoint.last_updated_date + '</div>' : ''}`;
                                    }
                                    
                                    const waypointMarker = L.circleMarker([waypoint.lat, waypoint.lon], {
                                        radius: 3,
                                        fillColor: markerColor,
                                        color: '#ffffff',
                                        weight: markerWeight,
                                        opacity: 1,
                                        fillOpacity: 0.9,
                                        interactive: true
                                    });
                                    
                                    waypointMarker.addTo(map);
                                    map.removeLayer(waypointMarker);
                                    waypointMarker.bindTooltip(markerTooltip, {
                                        permanent: false,
                                        direction: 'top',
                                        className: wpIndex === 0 ? 'trajectory-tooltip start-position-tooltip' : 'trajectory-tooltip waypoint-tooltip'
                                    });
                                    
                                    trajectoryLinesForMap[flight_id + '_waypoint_' + wpIndex] = waypointMarker;
                                    
                                    allTrajectoryLines.push({
                                        flightId: flight_id,
                                        line: waypointMarker,
                                        waypoint: waypoint,
                                        type: 'waypoint',
                                        index: wpIndex
                                    });
                                }
                            });
                        }
                    }
                }
                
                if (markerGroup) {
                    markerGroup.addTo(map);

                    const aircraftMarker = markerGroup.getLayers()[0];

                    // Restore zoom
                    let savedMapState;
                    try {
                        const savedState = localStorage.getItem('mapViewState');
                        if (savedState) {
                            savedMapState = JSON.parse(savedState);
                        }
                    } catch (e) {
                        console.warn('Error loading saved map state:', e);
                    }

                    const zoomLevel = savedMapState?.zoom || 8;

                    map.setView(aircraftMarker.getLatLng(), Math.max(map.getZoom(), zoomLevel), {
                        animate: true,
                        duration: 1
                    });

                    // Show selected flight's trajectory (both trajectory lines and waypoint markers)
                    const flightTrajectories = allTrajectoryLines.filter(t => t.flightId === flight_id);
                    flightTrajectories.forEach(t => {
                        if (t.line) {
                            map.addLayer(t.line);
                        }
                    });

                    // Also show from trajectoryLinesForMap system
                    if (trajectoryLinesForMap[flight_id]) {
                        map.addLayer(trajectoryLinesForMap[flight_id]);
                    }

                    // Show waypoint markers for this flight
                    Object.keys(trajectoryLinesForMap).forEach(key => {
                        if (key.startsWith(flight_id + '_waypoint_')) {
                            map.addLayer(trajectoryLinesForMap[key]);
                        }
                    });
                } else {
                    console.warn('Flight not found in markers or detailed data:', flight_id);
                }
            }

            // Test function to debug trajectory removal
            window.testTrajectoryRemoval = function (flightId) {

                // Try to remove all trajectories
                allTrajectoryLines.forEach(t => {
                    if (t.line && map.hasLayer(t.line)) {
                        map.removeLayer(t.line);
                    }
                });

                // Also try trajectoryLinesForMap
                Object.keys(trajectoryLinesForMap).forEach(key => {
                    const line = trajectoryLinesForMap[key];
                    if (line && map.hasLayer(line)) {
                        map.removeLayer(line);
                    }
                });
            };
        </script>
    @endpush
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            var latlong = @json($latlong);
            var code = @json($code);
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

            // Use the server-provided latlong as the default configuration
            var defaultMapConfig = latlong;

            // Check for saved map state in localStorage
            function getSavedMapState() {
                try {
                    const savedState = localStorage.getItem('mapViewState');
                    if (savedState) {
                        const parsedState = JSON.parse(savedState);
                        // Validate the saved state
                        if (parsedState.lat && parsedState.lng && parsedState.zoom) {
                            return parsedState;
                        }
                    }
                } catch (e) {
                    console.warn('Error loading saved map state:', e);
                }
                return null;
            }

            // Save current map state to localStorage
            function saveMapState(lat, lng, zoom) {
                try {
                    const mapState = {
                        lat: lat,
                        lng: lng,
                        zoom: zoom,
                        timestamp: Date.now()
                    };
                    localStorage.setItem('mapViewState', JSON.stringify(mapState));
                } catch (e) {
                    console.warn('Error saving map state:', e);
                }
            }

            // Use saved state if available, otherwise use default config
            var savedState = getSavedMapState();
            var mapConfig = savedState || defaultMapConfig;

            // Store initial zoom level and set minimum zoom limit
            var initialZoom = defaultMapConfig.zoom; // Use default for zoom limits, not saved state
            var minZoom = Math.max(1, initialZoom - 4); // 4 steps down from initial zoom
            var maxZoom = 18; // Maximum zoom level

            // Initialize map with dynamic coordinates and zoom restrictions
            map = L.map('map', {
                attributionControl: false, // We'll add our own attribution control
                minZoom: minZoom, // Set minimum zoom for all zoom methods
                maxZoom: maxZoom // Set maximum zoom for all zoom methods
            });

            map.setView([mapConfig.lat, mapConfig.lng], mapConfig.zoom);

            // Add event listeners to save map state when user moves or zooms
            var saveStateTimeout;

            function scheduleStateSave() {
                // Debounce the save operation to avoid excessive localStorage writes
                clearTimeout(saveStateTimeout);
                saveStateTimeout = setTimeout(function () {
                    var center = map.getCenter();
                    var zoom = map.getZoom();
                    saveMapState(center.lat, center.lng, zoom);
                }, 500); // Save state 500ms after user stops moving/zooming
            }

            // Listen for map view changes
            map.on('moveend', scheduleStateSave);
            map.on('zoomend', scheduleStateSave);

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
                    <div class="zoom-button" title="Toggle Fullscreen">
                        <button class="zoom-btn" id="fullscreen-btn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="fullscreen-icon">
                                <path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"></path>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="exit-fullscreen-icon" style="display: none;">
                                <path d="M8 3v3a2 2 0 0 1-2 2H3m18 0h-3a2 2 0 0 1-2-2V3m0 18v-3a2 2 0 0 1 2-2h3M3 16h3a2 2 0 0 1 2 2v3"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="zoom-button" title="Reset Map View">
                        <button class="zoom-btn" id="reset-map-btn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="23 4 23 10 17 10"></polyline>
                                <polyline points="1 20 1 14 7 14"></polyline>
                                <path d="m3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                            </svg>
                        </button>
                    </div>
                `;

                // Add click handlers after creating the elements
                setTimeout(() => {
                    const fullscreenBtn = div.querySelector('#fullscreen-btn');
                    const fullscreenIcon = fullscreenBtn.querySelector('.fullscreen-icon');
                    const exitFullscreenIcon = fullscreenBtn.querySelector('.exit-fullscreen-icon');
                    const mapContainer = document.querySelector('.map');

                    fullscreenBtn.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();

                        if (!mapContainer.classList.contains('fullscreen')) {
                            // Enter fullscreen
                            mapContainer.classList.add('fullscreen');
                            fullscreenIcon.style.display = 'none';
                            exitFullscreenIcon.style.display = 'block';
                            map.invalidateSize();
                        } else {
                            // Exit fullscreen
                            mapContainer.classList.remove('fullscreen');
                            fullscreenIcon.style.display = 'block';
                            exitFullscreenIcon.style.display = 'none';
                            map.invalidateSize();
                        }
                    });

                    // Handle ESC key to exit fullscreen
                    document.addEventListener('keydown', function (e) {
                        if (e.key === 'Escape' && mapContainer.classList.contains(
                            'fullscreen')) {
                            mapContainer.classList.remove('fullscreen');
                            fullscreenIcon.style.display = 'block';
                            exitFullscreenIcon.style.display = 'none';
                            map.invalidateSize();
                        }
                    });
                }, 100);

                // Add click handlers for zoom buttons
                setTimeout(() => {
                    var zoomInBtn = div.querySelector('#zoom-in-btn');
                    var zoomOutBtn = div.querySelector('#zoom-out-btn');
                    var resetMapBtn = div.querySelector('#reset-map-btn');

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

                    if (resetMapBtn) {
                        resetMapBtn.addEventListener('click', function (e) {
                            e.preventDefault();
                            e.stopPropagation();

                            // Clear saved map state from localStorage
                            try {
                                localStorage.removeItem('mapViewState');
                            } catch (error) {
                                console.warn('Error clearing map view state:', error);
                            }

                            // Reload the page to completely reset everything
                            window.location.reload();
                        });
                    }
                }, 100);

                return div;
            };

            customZoomControl.addTo(map);

            // Remove problematic zoom event listener that could interfere with zoom operations
            // Zoom limits are already enforced by the map's minZoom and maxZoom options

            // Helper function for rotation calculations
            function calculateTailPosition(rotation, distance = 60) {
                // Convert rotation to radians and adjust for tail position (180 degrees from nose)
                const tailAngle = ((rotation + 180) % 360) * (Math.PI / 180);

                // Calculate offset with precise distance for tail alignment
                return {
                    x: Math.cos(tailAngle) * distance,
                    y: Math.sin(tailAngle) * distance
                };
            }

            // Position badge at the tail of aircraft image with consistent fixed distance
            function calculateBadgePosition(aircraftRotation, index) {
                // Position badge directly at the tail of aircraft (180 degrees from nose)
                const tailAngle = aircraftRotation + 180;

                // FIXED consistent distance for all aircraft - no random spacing
                const fixedDistance = 42; // Consistent 42px distance from aircraft center

                // Convert tail angle to radians
                const tailAngleRad = (tailAngle * Math.PI) / 180;

                // Calculate precise offset from aircraft center
                const offsetX = Math.cos(tailAngleRad) * fixedDistance;
                const offsetY = Math.sin(tailAngleRad) * fixedDistance;

                // Return anchor point for badge positioning
                // Using 60,15 as reference point for 120x25 badge size
                return [60 - offsetX, 15 - offsetY];
            }

            // Create aircraft icon function
            function createAircraftIcon(image) {
                return L.icon({
                    iconUrl: image,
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
                        '<div class="airport-markers"><span> <img src="/airport-icon-1.png" style="width: 25px;" alt="airport"></span></div>',
                    iconSize: iconSize,
                    iconAnchor: iconAnchor,
                    className: className
                });
            }

            // Aircraft icon colors (keeping original logic)
            // var purpleIcon = createAircraftIcon();
            // var blueIcon = createAircraftIcon();
            // var cyanIcon = createAircraftIcon();

            // Flight data - initialize as empty array, will be populated via AJAX
            var flightData = [];

            // Airport data for displaying all airports
            var allAirportsData = JSON.parse('{!! addslashes(json_encode($allAirports)) !!}');
            console.log('Online Airports Data:', allAirportsData);
            console.log('Total Online Airports Count:', allAirportsData.length);


            var airportMarkers = {};
            var trajectoryLinesForMap = {}; // Track trajectory lines for each flight
            var trajectoryVisibilityForMap = {}; // Track visibility state of trajectory lines for each flight

            function createMarkerWithLabel(point, iconColor, index) {

                // Determine aircraft position and rotation
                let aircraftLat, aircraftLon, rotation = 0;
                let rotationSource = 'none';

                // If flight trajectory exists, use the last waypoint for aircraft position
                if (point.flight_trajectory && point.flight_trajectory.aircraft_position) {
                    aircraftLat = point.flight_trajectory.aircraft_position.lat;
                    aircraftLon = point.flight_trajectory.aircraft_position.lon;

                    // For single waypoint flights, use default direction logic

                    if (point.flight_trajectory.waypoints && point.flight_trajectory.waypoints.aircraft_rotation ===
                        234) {
                        rotation = 0; // Will be calculated using default logic below
                        rotationSource = 'single waypoint - default logic';
                    } else {
                        rotation = point.flight_trajectory.aircraft_rotation || 0;
                        rotationSource = 'waypoint bearing';
                    }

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
                if (rotation === 0 && point.flight_trajectory && point.flight_trajectory.waypoints && point
                    .flight_trajectory.waypoints.length === 1) {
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
                if (point.flight_position.ac_type.startsWith('AT') || point.flight_position.ac_type.startsWith(
                    'at')) {
                    image = '/ATR720.png';
                } else {
                    image = '/aircraft.png';
                }

                // Create aircraft marker with stable positioning
                const aircraftIcon = createAircraftIcon(image);
                const aircraftPosition = L.latLng(aircraftLat, aircraftLon);

                const marker = L.marker(aircraftPosition, {
                    icon: aircraftIcon,
                    rotationAngle: rotation,
                    rotationOrigin: 'center center',
                    zIndexOffset: 2000,
                    draggable: false,
                    keyboard: false,
                    title: ''
                });

                // Set rotation using leaflet-rotatedmarker
                marker.setRotationAngle(rotation);

                // Calculate stable badge anchor position (only once during creation)
                const stableBadgeAnchor = calculateBadgePosition(rotation, index);

                // Create badge label positioned relative to aircraft
                const label = L.marker(aircraftPosition, {
                    icon: L.divIcon({
                        className: 'flight-label',
                        html: point.tooltip_html_2,
                        iconSize: [120, 25],
                        iconAnchor: stableBadgeAnchor // Use stable anchor position
                    }),
                    zIndexOffset: 100,
                    interactive: false,
                    keyboard: false // Prevent keyboard interactions
                });

                // Create layer group
                const group = L.layerGroup([marker, label]);

                // Store marker data for badge positioning
                group._aircraftMarker = marker;
                group._badgeLabel = label;
                group._rotation = rotation;
                group._index = index;
                group._stableBadgeAnchor = stableBadgeAnchor; // Store stable anchor for reuse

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

            // Simple initialization
            // Map is ready for use

            // Load initial map data after map is fully initialized

             loadMapData().then(() => {});
            // Add layer control for airports
            const overlayMaps = {
                "Handling Airports": airportLayers.handling,
                "Online Airports": airportLayers.all,
                // "Regular Airports": airportLayers.regular
            };


            L.control.layers(null, overlayMaps, {
                position: 'topright',
                collapsed: false
            }).addTo(map);

            map.on('overlayadd', function (e) {
                if (e.name === "Online Airports") {
                    map.setView([mapConfig.lat, mapConfig.lng], 6);
                }
            });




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
                    transform-origin: center center !important;
                    transform-style: preserve-3d;
                }
                .flight-label .fs-8,
                .flight-label .last_updated_date_class {
                    background: rgba(0, 0, 0, 0.20) !important;
                    color: #003593 !important;
                    border-radius: 4px;
                    font-size: 11px;
                    white-space: nowrap;
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.3);
                    text-align: center;
                    pointer-events: none;
                    min-width: 52px;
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
                    // content: '';
                    // position: absolute;
                    // top: -7px;
                    // left: -3px;
                    // width: 0;
                    // height: 0;
                    // border-left: 11px solid transparent;
                    // border-bottom: 9px solid #c2c2c2; /* Approx. solid version of rgba(0,0,0,0.35) */
                    // transform: rotate(61deg);
                    // z-index: 99;
                    // pointer-events: none;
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

                /* Aircraft icon styling - stable positioning during zoom */
                .aircraft-icon {
                    pointer-events: auto !important;
                    cursor: pointer;
                    transform-origin: center center !important;
                    transition: none !important;
                    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
                    image-rendering: -webkit-optimize-contrast;
                    image-rendering: crisp-edges;
                    width: 20px !important;
                    height: 20px !important;
                }

                /* Ensure stable positioning during zoom operations */
                .leaflet-marker-pane .aircraft-icon,
                .leaflet-marker-pane .leaflet-marker-icon {
                    backface-visibility: hidden;
                    transform-style: preserve-3d;
                    position: absolute !important;
                }

                /* Ensure aircraft markers maintain consistent positioning */
                .leaflet-marker-icon.aircraft-icon {
                    margin-left: -10px !important;
                    margin-top: -10px !important;
                    z-index:11000 !important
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

                .zoom-button:not(:last-child) {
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
                    background: transparent !important;
                    border:none !important;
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
                    background: linear-gradient(145deg, rgba(128, 128, 128, 0.95), rgba(96, 96, 96, 0.95)) !important;
                    color: white !important;
                    border: 1px solid rgba(255, 255, 255, 0.2) !important;
                    border-radius: 6px !important;
                    font-size: 10px !important;
                    font-weight: 500 !important;
                    padding: 6px 8px !important;
                    box-shadow: 0 3px 10px rgba(0,0,0,0.4), inset 0 1px 0 rgba(255,255,255,0.3) !important;
                    min-width: 120px !important;
                    line-height: 1.3 !important;
                    backdrop-filter: blur(2px) !important;
                }

                .trajectory-tooltip::before {
                    border-top-color: rgba(112, 112, 112, 0.95) !important;
                }

                /* Waypoint tooltip content styling */
                .leaflet-tooltip-content {
                    white-space: nowrap !important;
                }

                /* Yellow waypoint specific styling */
                .leaflet-tooltip.trajectory-tooltip {
                    background: linear-gradient(145deg, rgba(128, 128, 128, 0.95), rgba(96, 96, 96, 0.95)) !important;
                    color: white !important;
                    font-weight: 600 !important;
                }

                .leaflet-tooltip.trajectory-tooltip::before {
                    border-top-color: rgba(112, 112, 112, 0.95) !important;
                }

                /* Trajectory line z-index (below aircraft but above map) */
                .leaflet-overlay-pane svg {
                    z-index: 50 !important;
                }

                /* Existing styles... */

                /* Fullscreen styles */
                .map.fullscreen {
                    position: fixed !important;
                    top: 0 !important;
                    left: 0 !important;
                    width: 100vw !important;
                    height: 100vh !important;
                    z-index: 9999 !important;
                    background: white;
                }

                .map.fullscreen #map {
                    height: 100vh !important;
                }

                .fullscreen-icon,
                .exit-fullscreen-icon {
                    transition: transform 0.2s ease;
                }

                .zoom-button:hover .fullscreen-icon,
                .zoom-button:hover .exit-fullscreen-icon {
                    transform: scale(1.1);
                }

                /* Ensure the map container adjusts in fullscreen */
                .map.fullscreen > div {
                    padding-bottom: 0 !important;
                    height: 100vh !important;
                }

                /* Adjust controls in fullscreen mode */
                                .map.fullscreen .custom-zoom-control {
                    bottom: 40px;
                    right: 20px;
                }

                /* Existing styles... */
            `;
            document.head.appendChild(style);


            if (code == 'DE') {
                fetch('https://raw.githubusercontent.com/johan/world.geo.json/master/countries/DEU.geo.json')
                    .then(response => response.json())
                    .then(geojson => {
                        L.geoJSON(geojson, {
                            style: {
                                color: "#0077b6", //blue
                                weight: 1.5,
                                opacity: 0.4,
                                fill: false
                            }
                        }).addTo(map);
                    });
            }
            // Airport link clicks are handled by the jQuery handler above (lines 987-1026)
            // This duplicate handler has been removed to prevent conflicts

            // Add fullscreen toggle functionality
            document.addEventListener('DOMContentLoaded', function () {
                const mapContainer = document.querySelector('.map');
                const fullscreenBtn = document.getElementById('fullscreen-btn');
                const fullscreenIcon = fullscreenBtn.querySelector('.fullscreen-icon');
                const exitFullscreenIcon = fullscreenBtn.querySelector('.exit-fullscreen-icon');

                fullscreenBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();

                    if (!mapContainer.classList.contains('fullscreen')) {
                        // Enter fullscreen
                        mapContainer.classList.add('fullscreen');
                        fullscreenIcon.style.display = 'none';
                        exitFullscreenIcon.style.display = 'block';
                        map.invalidateSize();
                    } else {
                        // Exit fullscreen
                        mapContainer.classList.remove('fullscreen');
                        fullscreenIcon.style.display = 'block';
                        exitFullscreenIcon.style.display = 'none';
                        map.invalidateSize();
                    }
                });

                // Handle ESC key to exit fullscreen
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && mapContainer.classList.contains('fullscreen')) {
                        mapContainer.classList.remove('fullscreen');
                        fullscreenIcon.style.display = 'block';
                        exitFullscreenIcon.style.display = 'none';
                        map.invalidateSize();
                    }
                });
            });

        });
    </script>

    <script>
        // Ensure map resets only when the page is closed, not on refresh
        window.addEventListener('beforeunload', function (e) {
            // Use the Navigation API to distinguish between reload and close
            let navEntries = performance.getEntriesByType && performance.getEntriesByType('navigation');
            let navType = navEntries && navEntries.length > 0 ? navEntries[0].type : (performance.navigation ?
                performance.navigation.type : null);
            // navType can be 'reload', 'navigate', 'back_forward', or 1 (reload), 0 (navigate), 2 (back_forward)
            // Only clear if NOT a reload
            if (navType === 'reload' || navType === 1) {
                // Do nothing on reload
                return;
            }
            // For all other types (navigate away, close tab/window), clear the map state
            try {
                localStorage.removeItem('mapViewState');
            } catch (err) {
                // Ignore errors
            }
        });

        // Clean up intervals when page is unloaded
        window.addEventListener('beforeunload', function (e) {
            if (loadMapDataInterval) {
                clearInterval(loadMapDataInterval);
            }
            if (loadFlightsInterval) {
                clearInterval(loadFlightsInterval);
            }
        });
    </script>


    <div id="loader">
        <div class="stLoader"></div>
    </div>

    <script>
        // Loader will be hidden after all initial data loads
        function hideLoader() {
            var loader = document.getElementById('loader');
            if (loader) {
                loader.style.display = 'none';
            }
        }
        function showLoader() {
            var loader = document.getElementById('loader');
            if (loader) {
                loader.style.display = 'flex'; // or 'flex' depending on your CSS
            }
        }
    </script>

</x-fullscreen-layout>
