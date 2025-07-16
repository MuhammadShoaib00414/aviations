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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />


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
                padding-left: 1rem !important;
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
                margin-left: -6px !important;
                padding-left: 0px !important;
            }

            .favorite-icon {
                top: -1px !important;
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
            .map.fullscreen>div {
                padding-bottom: 0 !important;
                height: 100vh !important;
            }

            /* Adjust controls in fullscreen mode */
            .map.fullscreen .custom-zoom-control {
                bottom: 40px;
                right: 20px;
            }

            /* Existing styles... */

            /* Collapsible sections styles */
            .transition-all {
                transition: all 0.3s ease-in-out;
            }

            .collapsed {
                flex: 0 0 1px !important;
                width: 1px !important;
                min-width: 1px !important;
                max-width: 1px !important;
                overflow: visible !important;
            }

            /* Map expansion classes */
            .expanded-map-one {
                flex: 0 0 calc(50% + 30.7% - 40px) !important;
                width: calc(50% + 30% - 40px) !important;
            }

            .expanded-map-both {
                flex: 0 0 calc(100% - 80px) !important;
                width: calc(100% - 80px) !important;
            }

            .collapsed .collapsible-content {
                display: none !important;
            }

            .collapsed .collapse-btn {
                position: fixed !important;
                top: 50% !important;
                transform: translateY(-50%) !important;
                z-index: 1000 !important;
                width: 35px !important;
                height: 35px !important;
                background-color: transparent !important
            }

            .collapsed .darkbluebgs {
                display: none;
            }

            .collapse-btn {
                transition: all 0.3s ease;
                width: 35px;
                height: 35px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                background-color: transparent !important
            }

            .collapse-btn:hover {
                background-color: transparent !important
            }

            .collapse-btn:focus {
                outline: none;
            }

            .collapse-btn i {
                transition: transform 0.3s ease;
                font-size: 2.2rem !important;
                color: #3b557c !important
            }

            /* Responsive adjustments */
            @media (max-width: 991px) {
                .collapsed {
                    display: none !important;
                }

                .expanded-map-one,
                .expanded-map-both {
                    width: 100% !important;
                    flex: 0 0 100% !important;
                }
            }

            /* Ensure map resizes properly */
            .map {
                transition: all 0.3s ease-in-out;
            }

            .current-date-today {
                background: rgba(255, 255, 255, 0.3) !important;
                border: 1px solid rgba(255, 255, 255, 0.4);
            }

            .timeline-item.leftPanelItemActive {
                background: rgba(2, 91, 255, 0.15) !important;
                border: 1px solid rgba(2, 91, 255, 0.4);
            }

            .loading-spinner-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                /* background: rgba(255,255,255,0.7); */
                z-index: 10000;
            }

            .loading-spinner {
                display: flex;
                align-items: center;
                justify-content: center;
                height: 60px;
                width: 60px;
            }
        </style>
    @endpush

    <input class="form-control py-0 px-1 h-30px dateFilter" id="input_date" name="go_to_date"
        value="{{ !empty(\Request::get('date')) ? \Request::get('date') : date('d-M-Y') }}"
        style="margin:0px;text-align: center;font-size: 14px;display: none;" type="text">
    <div class="row">
        <div class="col-lg-3 col-sm-6 px-0 transition-all" id="arrivals-section">
            <div class="acheduleDiv position-relative">

                <button class="collapse-btn position-fixed justify-content-end pe-2" id="arrivals-toggle"
                    title="Collapse/Expand Arrivals Panel"
                    style="left: -12px; top: 50%; transform: translateY(-50%);border: none; cursor: pointer; z-index: 10;">
                    <i class="fas fa-chevron-left" id="arrivals-icon"></i>
                </button>
                <div
                    class="d-flex justify-content-center flex-column align-items-center darkbluebgs text-light h-100px collapsible-content">
                    <div class="mt-5">
                        ARRIVALS
                    </div>
                    <div class="selected-airport mt-6">
                        ALL
                    </div>
                </div>

                <div class="tab-pane bg-color-white w-100 arrivalFlightTab collapsible-content h-800px"
                    id="ArrivalsFlightTab">

                    <!-- Spinner overlay -->
                    <div class="loading-spinner-overlay" id="arrivals-loading-spinner">
                        <div class="loading-spinner">
                            <svg width="48" height="48" viewBox="0 0 48 48" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="24" cy="24" r="20" stroke="#0077b6" stroke-width="4" opacity="0.2" />
                                <path d="M44 24c0-11.046-8.954-20-20-20" stroke="#0077b6" stroke-width="4"
                                    stroke-linecap="round">
                                    <animateTransform attributeName="transform" type="rotate" from="0 24 24"
                                        to="360 24 24" dur="1s" repeatCount="indefinite" />
                                </path>
                            </svg>
                        </div>
                    </div>
                    <!-- Collapse/Expand Icon for Arrivals -->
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
        <div class="col-lg-6 col-sm-6 px-lg-0 transition-all" id="map-section">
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
                    <div class="current-date-display">
                        @php
                            $currentDate = !empty(Request::get('date')) ?
                                \Carbon\Carbon::createFromFormat('d-M-Y', Request::get('date')) :
                                \Carbon\Carbon::now();
                        @endphp
                        <h4 class="mb-0">{{ $currentDate->format('l, d-M-Y') }} <span class="timeNow inline-flex w-80px"
                                id="timeNow"></span></h4>
                    </div>
                </div>
                <!-- <p class="mb-1">Last updated {{ $lastUpdatedTime }} </p> -->
                <div
                    class="midHead text-light d-flex justify-content-between w-100 align-items-center position-relative">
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

                            @foreach($dates as $date)
                                <div class="date-nav-button {{ $selectedDate->format('Y-m-d') === $date->format('Y-m-d') ? 'current-date-today' : '' }}"
                                    data-date="{{ $date->format('d-M-Y') }}" title="{{ $date->format('l, d M Y') }}">
                                    <div class="calendar-box">
                                        <div class="date-number">{{ $date->format('d M y') }} </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Hidden Date Picker Input -->
                        <input type="text" id="datePicker" class="d-none" />
                    </div>

                    <style>
                        .date-nav-button {
                            cursor: pointer;
                            padding: 3px;
                            border-radius: 8px;
                            background: rgba(255, 255, 255, 0.1);
                            transition: all 0.3s ease;
                            min-width: 75px;
                        }

                        .date-nav-button:hover {
                            background: rgba(255, 255, 255, 0.2);
                        }

                        .date-nav-button.current-date {
                            background: rgba(255, 255, 255, 0.3);
                            border: 1px solid rgba(255, 255, 255, 0.4);
                        }

                        .calendar-box {
                            text-align: center;
                            color: white;
                        }

                        .date-number {
                            font-size: 12px;
                            font-weight: 500;
                            white-space: nowrap;
                        }

                        .date-label {
                            font-size: 10px;
                            color: #6ee7b7;
                            margin-bottom: 2px;
                        }

                        .current-date-display {
                            background: rgba(255, 255, 255, 0.1);
                            padding: 8px 20px;
                            border-radius: 8px;
                            text-align: center;
                        }

                        .current-date-display h4 {
                            color: white;
                            font-size: 11px;
                            font-weight: 500;
                        }
                    </style>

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
                                let currentUrl = window.location.href;
                                let url = new URL(currentUrl);
                                const flight_id = url.searchParams.get('flight_id');

                                // Build new URL with required parameters
                                url.search = '';
                                url.searchParams.set('date', date);
                                if (flight_id) {
                                    url.searchParams.set('flight_id', flight_id);
                                }

                                window.location.href = url.toString();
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
                            <label class="me-2">Search</label>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6 h-20px searchFlight cursor-pointer">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <style>
                    .btn-light-primary {
                        color: #ffffff;
                        background-color: rgba(255, 255, 255, 0.1);
                        border: 1px solid rgba(255, 255, 255, 0.2);
                    }

                    .btn-light-primary:hover {
                        background-color: rgba(255, 255, 255, 0.2);
                        color: #ffffff;
                    }

                    #datePickerContainer {
                        padding: 0.25rem 0.5rem;
                        border-radius: 0.475rem;
                        transition: all 0.2s ease;
                    }

                    #datePickerContainer:hover {
                        background-color: rgba(255, 255, 255, 0.1);
                    }

                    .flight-navigation.d-none {
                        display: none !important;
                    }

                    .gap-2 {
                        gap: 0.5rem !important;
                    }
                </style>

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
                            let currentUrl = window.location.href;
                            let url = new URL(currentUrl);
                            const flight_id = url.searchParams.get('flight_id');

                            // Build new URL with required parameters
                            url.search = '';
                            url.searchParams.set('date', date);
                            if (flight_id) {
                                url.searchParams.set('flight_id', flight_id);
                            }

                            window.location.href = url.toString();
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
                <div style="position: relative; padding-bottom:75%; height: 0; overflow: hidden;">
                    <div id="map" style="position: absolute; top: 0; left: 0; width: 100%; height: 90%; border: 0;">
                    </div>
                </div>
            </div>

        </div>
        <div class="col-lg-3 col-sm-6 px-0 transition-all" id="departures-section">
            <div class="">
                <div class="scheduleDiv position-relative">

                    <button class="collapse-btn position-fixed justify-content-start ps-2" id="departures-toggle"
                        title="Collapse/Expand Departures Panel"
                        style="right: -12px; top: 50%; transform: translateY(-50%);border: none; cursor: pointer; z-index: 10;">
                        <i class="fas fa-chevron-right" id="departures-icon"></i>
                    </button>
                    <div
                        class="d-flex justify-content-center flex-column align-items-center darkbluebgs text-light h-100px collapsible-content">
                        <div class="mt-5">
                            DEPARTURES
                        </div>
                        <div class="selected-airport mt-6">
                            ALL
                        </div>
                    </div>

                    <div class="tab-pane active bg-color-white w-100 departureFlightTab collapsible-content h-800px"
                        id="DeparturesFlightTab">
                        <!-- Spinner overlay -->
                        <div class="loading-spinner-overlay" id="departures-loading-spinner">
                            <div class="loading-spinner">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="24" cy="24" r="20" stroke="#0077b6" stroke-width="4" opacity="0.2" />
                                    <path d="M44 24c0-11.046-8.954-20-20-20" stroke="#0077b6" stroke-width="4"
                                        stroke-linecap="round">
                                        <animateTransform attributeName="transform" type="rotate" from="0 24 24"
                                            to="360 24 24" dur="1s" repeatCount="indefinite" />
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <!-- Collapse/Expand Icon for Departures -->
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
            var flightData = JSON.parse('{!! addslashes(json_encode($loginLocations)) !!}');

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
                // Hide spinner when data is loaded
                $('#departures-loading-spinner').hide();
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
                // Hide spinner when data is loaded
                $('#arrivals-loading-spinner').hide();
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
                    loadFlights(true);
                } else {
                    loadFlights();
                }
                loadFlightsInterval = setInterval(function () {
                    loadFlights(true);
                }, 5000000);
            }

            function loadFlights(updateOnly = false) {
                // Show both spinners before loading
                $('#arrivals-loading-spinner').show();
                $('#departures-loading-spinner').show();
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
                        // Hide spinners after data is loaded
                        $('#arrivals-loading-spinner').hide();
                        $('#departures-loading-spinner').hide();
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

                // Remove active class from all timeline items
                document.querySelectorAll('.timeline-item').forEach(item => {
                    item.classList.remove('leftPanelItemActive');
                });

                // Add active class to the selected timeline item
                const selectedItem = document.getElementById(flight_id);
                if (selectedItem) {
                    const timelineItem = selectedItem.querySelector('.timeline-item');
                    if (timelineItem) {
                        timelineItem.classList.add('leftPanelItemActive');
                    }
                }

                // Update URL with flight_id
                let currentUrl = window.location.href;
                let url = new URL(currentUrl);
                url.searchParams.set('flight_id', flight_id);
                window.history.replaceState(null, null, url);
                console.log(markersForMap, flight_id);

                // Find the marker for this flight
                if (markersForMap[flight_id]) {
                    // Get the aircraft marker (first layer in the group)
                    const markerGroup = markersForMap[flight_id];

                    Object.keys(markersForMap).forEach(id => {
                        const group = markersForMap[id];
                        if (map.hasLayer(group)) {
                            map.removeLayer(group);
                        }
                    });

                    // Add the selected flight marker
                    markerGroup.addTo(map);

                    const aircraftMarker = markerGroup.getLayers()[0];

                    // Get saved map state from localStorage
                    let savedMapState;
                    try {
                        const savedState = localStorage.getItem('mapViewState');
                        if (savedState) {
                            savedMapState = JSON.parse(savedState);
                        }
                    } catch (e) {
                        console.warn('Error loading saved map state:', e);
                    }

                    // Use saved zoom level or default to 8
                    const zoomLevel = savedMapState?.zoom || 8;

                    // Center map on aircraft with animation
                    map.setView(aircraftMarker.getLatLng(), Math.max(map.getZoom(), zoomLevel), {
                        animate: true,
                        duration: 1
                    });

                    // Show trajectory for this flight
                    const flightTrajectories = allTrajectoryLines.filter(t => t.flightId === flight_id);

                    // First hide all trajectories
                    allTrajectoryLines.forEach(t => {
                        if (t.line && map.hasLayer(t.line)) {
                            map.removeLayer(t.line);
                        }
                    });

                    // Then show trajectories for selected flight
                    flightTrajectories.forEach(t => {
                        if (t.line) {
                            map.addLayer(t.line);
                        }
                    });
                }
            }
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
                        '<div class="airport-marker regular"><span> <img src="/airport-icon-1.png" style="width: 25px;" alt="airport"></span></div>',
                    iconSize: iconSize,
                    iconAnchor: iconAnchor,
                    className: className
                });
            }

            // Aircraft icon colors (keeping original logic)
            // var purpleIcon = createAircraftIcon();
            // var blueIcon = createAircraftIcon();
            // var cyanIcon = createAircraftIcon();

            // Flight data - use existing data if available
            var flightData = JSON.parse('{!! addslashes(json_encode($loginLocations)) !!}');

            // Airport data for displaying all airports
            var allAirportsData = JSON.parse('{!! addslashes(json_encode($allAirports)) !!}');

            var markers = {};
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
                    image = '/ATR72.png';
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
                            hit_me(flightId);
                        }
                    }

                    // Prevent event bubbling
                    e.originalEvent.stopPropagation();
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

                    const flightId = point.flight_position.flight_id;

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
                                    markerTooltip = ` ${waypoint.flight ? waypoint.flight : ''} - Start Point<br/>
                                        LAT ${waypoint.lat ? (Math.round(waypoint.lat * 10) / 10).toFixed(1) : 'N/A'} LNG ${waypoint.lon ? (Math.round(waypoint.lon * 10) / 10).toFixed(1) : 'N/A'}
                                        ${waypoint.flight_level ? '<br/>FL: ' + waypoint.flight_level : ''}
                                        ${waypoint.altitude ? '<br/>Alt: ' + waypoint.altitude + ' ft' : ''}
                                        ${waypoint.created_at ? '<div style="text-align: right; font-size: 0.85em; color: #fff;">Updated ' + waypoint.created_at + '</div>' : ''}`;
                                } else {
                                    markerColor = '#ffc107';
                                    markerWeight = 0.25;
                                    markerTooltip = ` ${waypoint.flight ? waypoint.flight : ''} - Waypoint ${wpIndex + 1}<br/>
                                        LAT ${waypoint.lat ? (Math.round(waypoint.lat * 10) / 10).toFixed(1) : 'N/A'} LNG ${waypoint.lon ? (Math.round(waypoint.lon * 10) / 10).toFixed(1) : 'N/A'}
                                            ${waypoint.flight_level ? '<br/>FL: ' + waypoint.flight_level : ''}
                                        ${waypoint.altitude ? '<br/>Alt: ' + waypoint.altitude + ' ft' : ''}
                                        ${waypoint.created_at ? '<div style="text-align: right; font-size: 0.85em; color: #fff;">Updated ' + waypoint.created_at + '</div>' : ''}`;
                                }

                                const waypointMarker = L.circleMarker([waypoint.lat, waypoint
                                    .lon], {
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

                                trajectoryLinesForMap[flightId + '_waypoint_' + wpIndex] = waypointMarker;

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

                    if (parsedDate.isValid()) {
                        const formattedDate = parsedDate.format('DD-MMM-YYYY');

                        const markerGroup = createMarkerWithLabel(point, iconColor, index);

                        if (formattedDate === today && point.flight_departure_time <= todayDate && point.flight_arrival_time >= todayDate) {
                            markerGroup.addTo(map);
                        }

                    } else {
                        console.error('Invalid or unrecognized date format:', dateParam);
                    }

                    if (flightId) {
                        markersForMap[flightId] = markerGroup;
                    }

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

            // Simple initialization - no complex position protection needed
            setTimeout(() => {
                // console.log('Map initialized with aircraft markers');
            }, 500);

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


            // Simplified update function for aircraft positions when new data arrives
            function updateAircraftPositions() {
                // console.log('Updating aircraft positions with new flight data...');

                flightData.forEach(function (point, index) {
                    const markerId = point.flight_position?.flight_id || `marker_${index}`;
                    if (point.flight_position?.lat && point.flight_position?.lon && markers[markerId]) {
                        const markerGroup = markers[markerId];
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
                    background: rgba(0, 0, 0, 0.35) !important;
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

                    var airportName = $(link).text();
                    $('.selected-airport').text(airportName);

                    window.location.href = url.toString();
                });
            });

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

</x-fullscreen-layout>