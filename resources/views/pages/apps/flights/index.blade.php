<x-default-layout>
    @section('title')
        Flights
    @endsection
        <div id="flash-message-container">
            {!! Flasher::render() !!}
            <!-- Initial message rendering if available -->
        </div>

    @push('styles')
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <style>
            label {
                display: inline-block;
                max-width: 100%;
                margin-bottom: 5px;
                margin-top: 0.15rem;
                font-weight: 500;
            }

            .input:focus~label,
            input:valid~label,
            select:valid~label,
            textarea:valid~label {
                display: inline-block !important;
                max-width: 100% !important;
                font-weight: 500 !important;
                color: black;
                transform: translateY(0%) scale(0.8);
            }

            .mt-1-3 {
                margin-top: 0.35rem
            }

            .card {
                --bs-card-box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, .1);
            }

            .airline-option span,
            .airport-option span {
                display: inline-block;
            }

            .airline-option span.airline-option-iata {
                width: 20px;
            }

            .airline-option span.airline-option-icao {
                width: 27px;
            }

            span.airport-option-icao {
                width: 35px;
            }
        </style>
    @endpush
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Flights</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <form action="javascript:void(0)" id="searchForm">
            <div class="card-body py-3 px-5">
                <div class="row justify-content-center">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col mx-4 mt-4 ">
                        <label class="mb-0 w-60px ms-2" for="airline_id">Airline</label>
                        <div class="input-group">
                            <select name="airline_id" multiple id="airline_id" class="multiselect">
                                @if (isset($airlines) && count($airlines) > 0)
                                    @foreach ($airlines as $airline)
                                        <option value="{{ $airline->id }}"><span>{{ $airline->icao }}</span> |
                                            <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> |
                                            {{ $airline->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                            {{--
                            <select autocomplete="off" class="input rounded" data-close-on-select="false" data-placeholder="" data-allow-clear="true" id="airline_id" multiple="multiple">
                                @foreach ($airlines as $airline)
                                    <option value="{{ $airline->id }}" class="airline-option" data-icao="{{ $airline->icao }}" data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}">
                                        <span>{{ $airline->icao }}</span> | <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> | {{ $airline->name }}
                                    </option>
                                @endforeach
                            </select>
                            --}}
                        </div>
                    </div>

                    <div class="col mx-4 mt-4  ">
                        <label class="mb-0 w-60px ms-2" for="airport_id">Airport</label>
                        <div class="input-group">
                            <select autocomplete="off" class="input rounded" data-close-on-select="false"
                                data-placeholder="" data-allow-clear="true" id="airport_id" multiple="multiple">
                                @foreach ($airports as $airport)
                                    <option value="{{ $airport->id }}" class="airport-option"
                                        data-icao="{{ $airport->icao_code ?? 'X' }}"
                                        data-iata="{{ $airport->iata_code ?? 'X' }}">
                                        <span>{{ $airport->icao_code ?? 'X' }}</span> |
                                        <span>{{ $airport->iata_code ?? 'X' }}</span>
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col mx-4 mt-4  ">
                        <div>
                            <label class=" fs-7 ms-2 mb-0 mt-1" for="from_date">From</label>
                        </div>
                        <div class="input-group">
                            <input type="text" name="from_date" placeholder="YYYY-MM-DD" id="from_date"
                                autocomplete="off" class="input rounded h-25px" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="col mx-4 mt-4  ">
                        <div>
                            <label class=" fs-7 ms-2 mb-0 mt-1" id="to_date">To</label>
                            <div class="input-group">
                                <input type="text" name="to_date" id="to_date" placeholder="YYYY-MM-DD"
                                    autocomplete="off" class="input rounded h-25px" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                    </div>
                    <div class="col mx-4 mt-4  ">

                    </div>
                </div>
            </div>
            <div class="card-footer p-3">
                <div class="d-flex justify-content-end pe-3">
                    <button type="submit" class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4 resetSearchForm" fdprocessedid="fqx5rw">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit" class="submitButton h-30px d-flex justify-content-between align-items-center w-95px" fdprocessedid="69pauh">
                        Generate<svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-22px h-22px" viewBox="0 0 512.000000 512.000000" fill="white" stroke="white" preserveAspectRatio="xMidYMid meet">

                            <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)" fill="#ffff">
                                <path d="M3140 4953 c-58 -22 -109 -95 -110 -155 0 -15 18 -62 40 -104 39 -73
                                        40 -76 18 -72 -235 51 -365 68 -528 68 -798 0 -1536 -454 -1898 -1168 -309
                                        -607 -308 -1318 1 -1926 33 -66 76 -136 94 -157 74 -82 201 -66 255 31 30 55
                                        20 119 -35 215 -223 393 -284 880 -168 1332 166 645 702 1163 1351 1307 207
                                        45 395 57 588 35 105 -11 282 -46 295 -58 4 -4 -34 -27 -84 -51 -116 -55 -144
                                        -89 -144 -171 0 -65 18 -98 76 -137 61 -42 100 -31 399 112 146 70 277 139
                                        293 154 34 32 52 88 43 135 -7 37 -283 526 -319 566 -39 42 -117 63 -167 44z">
                                </path>
                                <path d="M4197 3726 c-109 -39 -136 -138 -71 -256 132 -244 206 -472 233 -722
                                        49 -451 -83 -919 -362 -1288 -60 -78 -210 -233 -292 -300 -425 -348 -986 -484
                                        -1525 -369 -52 12 -98 24 -103 28 -4 4 33 26 83 50 116 55 145 89 145 172 0
                                        96 -58 154 -153 154 -52 -1 -80 -12 -322 -129 -146 -70 -277 -139 -293 -154
                                        -34 -32 -52 -88 -43 -135 7 -37 283 -526 319 -566 48 -52 122 -64 188 -31 46
                                        24 75 66 85 123 5 35 1 51 -34 119 -23 43 -37 78 -32 78 4 0 46 -9 92 -20 112
                                        -27 320 -50 444 -50 1017 0 1894 720 2093 1719 76 377 41 792 -95 1158 -43
                                        115 -145 321 -181 364 -47 55 -115 77 -176 55z"></path>
                                <path d="M2485 3576 c-58 -26 -82 -66 -144 -235 -68 -186 -101 -246 -184 -337
                                        -90 -99 -179 -152 -373 -223 -176 -65 -215 -89 -240 -148 -18 -41 -18 -105 0
                                        -146 25 -60 64 -84 235 -146 202 -74 254 -104 356 -206 102 -102 132 -154 206
                                        -356 38 -104 69 -173 86 -191 74 -77 194 -78 265 -1 18 18 49 86 87 192 74
                                        202 104 254 206 356 102 102 154 132 356 206 171 62 210 86 235 146 18 41 18
                                        105 0 146 -25 60 -64 84 -235 146 -202 74 -254 104 -356 206 -102 102 -132
                                        154 -206 356 -62 171 -86 210 -146 235 -41 18 -109 17 -148 0z m105 -602 c75
                                        -142 273 -336 403 -395 34 -15 34 -23 0 -38 -130 -59 -328 -253 -403 -395 -14
                                        -25 -27 -46 -30 -46 -3 0 -16 21 -30 46 -75 142 -273 336 -403 395 -34 15 -34
                                        23 0 38 130 59 328 253 403 395 14 25 27 46 30 46 3 0 16 -21 30 -46z"></path>
                            </g>
                        </svg>
                    </button>
                </div>
            </div>
        </form>
    </div>


    <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
         @can('Live')
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="true" href="#liveFlights" id="liveFlightsTab" data-bs-toggle="tab"
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active"
                tabindex="-1">
                Live
            </a>
        </li>
        @endcan
        @can('Cancelled')
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#cancelFlights" id="cancelFlightsTab" data-bs-toggle="tab"
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                tabindex="-1">
                Cancelled
            </a>
        </li>
        @endcan
        @can('Removed')
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#removeFlights" id="removeFlightsTab" data-bs-toggle="tab"
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                tabindex="-1">
                Removed
            </a>
        </li>
        @endcan
        @can('Manually Created')
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                role="tab" aria-selected="false" id="manualCreatedFlightsTab" href="#manualCreatedFlights"
                data-bs-toggle="tab" tabindex="-1">
                Manually Created
            </a>
        </li>
        @endcan
        @can('Auto Created')
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                id="autoCreatedFlightsTab" role="tab" aria-selected="false" href="#autoCreatedFlights"
                data-bs-toggle="tab" tabindex="-1">
                Auto Created
            </a>
        </li>
        @endcan
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade active show" id="liveFlights" role="tabpanel" aria-labelledby="flightsTab-tab">
            @include('pages.apps.flights.partials.live_flights')
        </div>

        <div class="tab-pane fade " id="cancelFlights" role="tabpanel" aria-labelledby="flightsTab-tab">
            @include('pages.apps.flights.partials.cancelled_flights')
        </div>

        <div class="tab-pane fade " id="removeFlights" role="tabpanel" aria-labelledby="flightsTab-tab">
            @include('pages.apps.flights.partials.remove_flights')
        </div>

        <div class="tab-pane fade " id="manualCreatedFlights" role="tabpanel" aria-labelledby="flightsTab-tab">
            @include('pages.apps.flights.partials.manual_created_flights')
        </div>

        <div class="tab-pane fade " id="autoCreatedFlights" role="tabpanel" aria-labelledby="flightsTab-tab">
            @include('pages.apps.flights.partials.auto_created_flights')
        </div>
    </div>

    <!-- Cancel Flight modal -->
    <div class="modal fade" id="cancelFlightModal" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="heading">Cancel</span>
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <form action="javascript:void(0)" id="cancel_flight_form" method="POST">
                    <div class="modal-body py-4">
                        <div class="row w-100 d-flex m-0 pt-0" id="cancel_flight_div">
                            <input type="hidden" name="flight_id" id="c_flight_id">
                            <input type="hidden" name="flight_datetime" id="c_flight_datetime">
                            <input type="hidden" name="cancel_from" id="cancel_from">
                            <div class="col-md-12 mb-2">
                                <label class="w-175px fw-semibold table-heading-conf mb-0">Reason For Cancellation<span
                                        class="text-danger">*</span></label>
                                <input type="text"
                                    class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                                    value="" name="cancellation_reason" id="cancellation_reason"
                                    placeholder="Reason for Cancellation" required>
                            </div>

                            <div class="col-md-12 mb-2">
                                <label class="w-175px fw-semibold table-heading-conf mb-0">Cancellation Received
                                    At<span class="text-danger">*</span></label>
                                <input type="text"
                                    class="input rounded h-30px border border-dark fs-8 border-opacity-50 cancellation_received_at"
                                    value="" name="cancellation_received_at" id="cancellation_received_at"
                                    placeholder="YYYY-MM-DD H:i" autocomplete="off" required>
                            </div>

                            <div class="col-md-12 ">
                                <div class="d-flex">
                                    <input type="checkbox" name="sod_completed" id="sod_completed">
                                    <h6 class="pb-1 w-175px fw-semibold table-heading-conf ms-2 mt-3">
                                        <label for="sod_completed">SOD Completed</label>
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-1">
                        <div class=" d-flex mt-4">
                            <button type="button" aria-hidden="true" class="submitButton"
                            data-bs-dismiss="modal" aria-label="Close">Close</button>
                            <button type="submit" class="submitButton submitButton-red">Confirm</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <!-- Cancel Flight modal -->

    <!-- Cancel Multiple Flight modal -->
    <div class="modal fade" id="cancelMultipleFlightModal" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="cm_heading">Cancel Flights</span>
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <form action="javascript:void(0)" id="cancel_multiple_flight_form" method="POST">
                    <div class="modal-body py-4">
                        <div class="row w-100 d-flex m-0 pt-0">
                            <input type="hidden" name="flight_ids" id="cm_flight_ids">
                            <input type="hidden" name="action_from" id="cm_action_from">
                            <div class="col-md-12 mb-2">
                                <label class="w-175px fw-semibold table-heading-conf mb-0">Reason For
                                    Cancellation</label>
                                <input type="text"
                                    class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                                    value="" name="cancellation_reason" id="cm_cancellation_reason"
                                    placeholder="Reason for Cancellation">
                            </div>

                            <div class="col-md-12 mb-2">
                                <label class="w-175px fw-semibold table-heading-conf mb-0">Cancellation Received
                                    At</label>
                                <input type="text"
                                    class="input rounded h-30px border border-dark fs-8 border-opacity-50 cancellation_received_at"
                                    value="" name="cancellation_received_at" id="cm_cancellation_received_at"
                                    placeholder="YYYY-MM-DD H:i" autocomplete="off">
                            </div>

                            <div class="col-md-12 ">
                                <div class="d-flex">
                                    <input type="checkbox" name="sod_completed" id="cm_sod_completed">
                                    <h6 class="pb-1 w-175px fw-semibold table-heading-conf ms-2 mt-3">
                                        <label for="cm_sod_completed">SOD Completed</label>
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-1">
                        <div class=" d-flex mt-4">
                            <button type="button" aria-hidden="true" class="submitButton"
                            data-bs-dismiss="modal" aria-label="Close">Close</button>
                            <button type="submit" class="submitButton submitButton-red">Confirm</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <!-- Cancel Multiple Flight modal -->

    <!-- Remove Flight modal -->
    <div class="modal fade" id="removeFlightModal" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="remove_heading">Cancel</span>
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <form action="javascript:void(0)" id="remove_flight_form" method="POST">
                    <div class="modal-body py-4">
                        <div class="row w-100 d-flex m-0 pt-0" id="cancel_flight_div">
                            <input type="hidden" name="flight_id" id="r_flight_id">
                            <input type="hidden" name="flight_datetime" id="r_flight_datetime">
                            <input type="hidden" name="remove_from" id="remove_from">
                            <div class="col-md-12 mb-2">
                                <label class="w-175px fw-semibold table-heading-conf mb-0">Reason For Removal</label>
                                <input type="text"
                                    class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                                    value="" name="removal_reason" id="removal_reason"
                                    placeholder="Reason For Removal">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-1">
                        <div class=" d-flex mt-4">
                            <button type="button" aria-hidden="true" class="submitButton"
                            data-bs-dismiss="modal" aria-label="Close">Close</button>
                            <button type="submit" class="submitButton submitButton-red">Confirm</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <!-- Remove Flight modal -->

    <!-- Remove Multiple Flight modal -->
    <div class="modal fade" id="removeMultipleFlightModal" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="cm_heading">Remove Flights</span>
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <form action="javascript:void(0)" id="remove_multiple_flight_form" method="POST">
                    <div class="modal-body py-4">
                        <div class="row w-100 d-flex m-0 pt-0">
                            <input type="hidden" name="flight_ids" id="rm_flight_ids">
                            <input type="hidden" name="action_from" id="rm_action_from">

                            <div class="col-md-12 mb-2">
                                <label class="w-175px fw-semibold table-heading-conf mb-0">Reason For Removal</label>
                                <input type="text"
                                    class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                                    value="" name="removal_reason" id="rm_removal_reason"
                                    placeholder="Reason For Removal">
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer py-1">
                        <div class=" d-flex mt-4">
                            <button type="button" aria-hidden="true" class="submitButton"
                            data-bs-dismiss="modal" aria-label="Close">Close</button>
                            <button type="submit" class="submitButton submitButton-red">Confirm</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <!-- Remove Multiple Flight modal -->

    <!-- Restore Flight modal -->
    <div class="modal fade" id="restoreFlightModal" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="restore_heading">Restore</span>
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <form action="javascript:void(0)" id="restore_flight_form" method="POST">
                    <div class="modal-body py-4">
                        <div class="row w-100 d-flex m-0 pt-0" id="cancel_flight_div">
                            <input type="hidden" name="flight_id" id="r_flight_id">
                            <input type="hidden" name="flight_datetime" id="r_flight_datetime">
                            <input type="hidden" name="restore_from" id="restore_from">
                            <div class="col-md-12">
                                <h3>Are you sure you want to restore flight?</h3>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-1">
                        <div class=" d-flex mt-4">
                            <button type="button" aria-hidden="true" class="submitButton"
                            data-bs-dismiss="modal" aria-label="Close">Close</button>
                            <button type="submit" class="submitButton submitButton-red">Confirm</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <!-- Restore Flight modal -->

    <!-- Restore Multiple Flight modal -->
    <div class="modal fade" id="restoreMultipleFlightModal" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="restore_heading">Restore Flights</span>
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <form action="javascript:void(0)" id="restore_multiple_flight_form" method="POST">
                    <div class="modal-body py-4">
                        <div class="row w-100 d-flex m-0 pt-0" id="cancel_flight_div">
                            <input type="hidden" name="flight_ids" id="restore_m_flight_ids">
                            <input type="hidden" name="restore_from" id="restore_m_action_from">
                            <div class="col-md-12">
                                <h3>Are you sure you want to restore flights?</h3>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-1">
                        <div class=" d-flex mt-4">
                            <button type="button" aria-hidden="true" class="submitButton"
                            data-bs-dismiss="modal" aria-label="Close">Close</button>
                            <button type="submit" class="submitButton submitButton-red">Confirm</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <!-- Restore Multiple Flight modal -->

    <!-- Edit Flight modal -->
    <div class="modal fade" id="editFlightModal" role="dialog" aria-labelledby="toddlersLabel" aria-modal="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="edit_heading">Edit Flight</span>
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <form action="javascript:void(0)" id="edit_flight_form" method="POST">
                    <div class="modal-body py-4">
                        <div class="row w-100 d-flex m-0 pt-0">
                            <input type="hidden" name="flight_id" id="edit_flight_id">
                            <input type="hidden" name="action_from" id="eidt_action_from">
                            @csrf
                        </div>
                        <div id="editReponseBody"></div>
                    </div>
                    <div class="modal-footer py-1">
                        <div class=" d-flex mt-4">
                            <button type="submit" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save Changes<i class="fa-save fa-solid"></i></button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <!-- Edit Flight modal -->

    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            jQuery(document).ready(function() {
                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });
                /*$('#airline_id').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true,
                    onLoad: function(element) {
                        var multiselectContainer = $('#airline_id').next('.ms-options-wrap').find('input[type="checkbox"]');

                        $(element).find('option').each(function(index, item) {
                            if ($(item).val() == 2) {
                                multiselectContainer.filter('[value="'+$(item).val()+'"]').prop('disabled', true);
                            }
                        });
                    }
                });*/

                // 'use strict';

                jQuery('#from_date, #to_date').datetimepicker({
                    format: 'Y-m-d',
                    timepicker: false
                });

                $(".cancellation_received_at").datetimepicker({
                    format: 'Y-m-d H:i',
                    step: 5,
                });

                function initDateTimePicker() {
                    $(".datetimepicker-input").datetimepicker({
                        format: 'Y-m-d H:i',
                        step: 5,
                        closeOnDateSelect: true,
                    });
                }
                // $('#airline_id').select2({
                //     dropdownAutoWidth : true,
                //     templateResult: formatAirlineOption,
                //     templateSelection: formatAirlineOption
                // });

                // function formatAirlineOption(option) {
                //     if (!option.id) {
                //         return option.text;
                //     }
                //     var $option = $(
                //         '<div class="airline-option">' +
                //         '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
                //         '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') + '</span> | ' +
                //         option.text.split('|')[2].trim() +
                //         '</div>'
                //     );
                //     return $option;
                // }

                $('#airport_id').select2({
                    dropdownAutoWidth: true,
                    templateResult: formatAirportOption,
                    templateSelection: formatAirportOption
                });

                function formatAirportOption(option) {
                    if (!option.id) {
                        return option.text;
                    }
                    var $option = $(
                        '<div class="airport-option">' +
                        '<span class="airport-option-icao">' + option.element.dataset.icao + '</span> | ' +
                        '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') + '</span>' +
                        '</div>'
                    );
                    return $option;
                }

                $(document).ready(function() {
                    $('.selectAllCheckbox').change(function() {
                        var flight_for = $(this).attr('flight-for');
                        $('.' + flight_for + '-select-checkbox').prop('checked', $(this).prop(
                            'checked'));
                    });

                    $(document).on('change', '.select-checkbox', function() {
                        var flight_for = $(this).attr('flight-for');

                        if ($('.' + flight_for + '-select-checkbox:checked').length === $('.' +
                                flight_for + '-select-checkbox').length) {
                            $("." + flight_for + "-selectAllCheckbox").prop('checked', true);
                        } else {
                            $("." + flight_for + "-selectAllCheckbox").prop('checked', false);
                        }
                    });
                });

                //Edit Flight Begin
                $(document).on('click', '.editFlight', function() {
                    var flight_id = $(this).attr('data-id');
                    var edit_from = $(this).attr('edit-from');
                    var flight_info = $(this).attr('flight-info');
                    $("#edit_heading").text('Edit Flight (' + flight_info + ')')
                    $("#edit_flight_id").val(flight_id);
                    $("#eidt_action_from").val(edit_from);

                    $.ajax({
                        url: "{{ route('flights.editFlight') }}",
                        method: 'GET',
                        data: {
                            'flight_id': flight_id,
                        },
                        success: function(data) {
                            $("#editReponseBody").empty();
                            $("#editReponseBody").html(data);
                            $('[data-control="select2"]').select2({
                                dropdownParent: "#edit_flight_form"
                            })
                            initDateTimePicker();
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                .responseJSON.message : "Failed to remove flight";
                            toastr.error("Error", errorMessage, '');
                        }
                    });

                    $('#editFlightModal').modal('show');

                });

                $("#edit_flight_form").submit(function(e) {
                    e.preventDefault();
                    var form_fields = $(this).serializeArray();
                    var manualFlightNoValue = $('#manualFlightNo').is(':checked') ? '1' : '';
                    form_fields.push({
                        name: 'manualFlightNo',
                        value: manualFlightNoValue
                    });

                    var action_from = $("#eidt_action_from").val() ?? "";
                    $.ajax({
                        url: "{{ route('flights.updateFlight') }}",
                        method: 'POST',
                        data: form_fields,
                        success: function(data) {
                            if (data.status == false) {
                                toastr.error("Error", data.message, '');
                            } else {
                                $("#editFlightModal").modal('hide');
                                $("#edit_flight_form")[0].reset();
                                toastr.success("Success", data.message, '');
                                if (action_from == "Live") {
                                    loadLiveFlights();
                                } else if (action_from == "Cancel") {
                                    loadCancelFlights();
                                } else if (action_from == "AutoCreated") {
                                    loadAutoCreatedlights();
                                }
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                .responseJSON.message : "Failed to remove flight";
                            toastr.error("Error", errorMessage, '');
                        }
                    });
                });

                $(document).on('click', '#manualFlightNo', function() {
                    $("#toggleInput").slideToggle(500);
                });
                //Edit Flight End

                //Cancel Multiple Flight Begin
                $(document).on('click', '.cancelFlightMultiple', function() {
                    var action_from = $(this).attr("action-from");
                    var checkedIds = []; // Array to store checked checkbox IDs
                    $('.select-checkbox:checked').each(function() {
                        checkedIds.push($(this)
                            .val()); // Push the value (ID) of checked checkboxes into the array
                    });

                    if (checkedIds.length > 0) {
                        $('#cancelMultipleFlightModal').modal("show");
                        $("#cm_action_from").val(action_from);
                        $("#cm_flight_ids").val(checkedIds);

                    } else {
                        toastr.error("Error", "Please checked the checkbox first", '');
                    }
                });

                $("#cancel_multiple_flight_form").submit(function(e) {
                    e.preventDefault();

                    var cancellation_reason = $('#cm_cancellation_reason').val() ?? '';
                    var cancellation_received_at = $('#cm_cancellation_received_at').val() ?? '';
                    var sod_completed = $('#cm_sod_completed').prop('checked') ? 1 : '';;
                    var flight_ids = $('#cm_flight_ids').val() ?? '';
                    var action_from = $("#cm_action_from").val() ?? "";

                    $.ajax({
                        url: "{{ route('flight-watch.cancel_multiple_flights') }}",
                        method: 'POST',
                        data: {
                            'flight_ids': flight_ids,
                            'cancellation_reason': cancellation_reason,
                            'cancellation_received_at': cancellation_received_at,
                            'sod_completed': sod_completed,
                            'updated_by_id': "{{ \Auth::user()->id }}"
                        },
                        success: function (response) {
                            if (response.success)
                            {
                                $("#cancelMultipleFlightModal").modal('hide');
                                $('#flash-message-container').html(response.flasher);
                                $("#cancel_multiple_flight_form")[0].reset();
                                $("." + action_from + "-selectAllCheckbox").prop('checked', false);
                                if (action_from == "Live") {
                                    loadLiveFlights();
                                } else if (action_from == "Cancel") {
                                    loadCancelFlights();
                                } else if (action_from == "AutoCreated") {
                                    loadAutoCreatedlights();
                                } else if (action_from == "Remove") {
                                    loadRemoveFlights();
                                }
                            }
                        },
                        // success: function(data) {
                        //     if (data.status == false) {
                        //         toastr.error("Error", data.message, '');
                        //     } else {
                        //         $("#cancelMultipleFlightModal").modal('hide');
                        //         toastr.success("Success", data.message, '');
                        //         $("#cancel_multiple_flight_form")[0].reset();
                        //         $("." + action_from + "-selectAllCheckbox").prop('checked', false);
                        //         if (action_from == "Live") {
                        //             loadLiveFlights();
                        //         } else if (action_from == "Cancel") {
                        //             loadCancelFlights();
                        //         } else if (action_from == "AutoCreated") {
                        //             loadAutoCreatedlights();
                        //         } else if (action_from == "Remove") {
                        //             loadRemoveFlights();
                        //         }
                        //     }
                        // },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                .responseJSON.message : "Failed to remove flight";
                            toastr.error("Error", errorMessage, '');
                        }
                    });
                });
                //Cancel Multiple Flight End

                //Remove Multiple Flights Begin
                $(document).on('click', '.removeFlightMultiple', function() {
                    var action_from = $(this).attr("action-from");
                    var checkedIds = []; // Array to store checked checkbox IDs
                    $('.select-checkbox:checked').each(function() {
                        checkedIds.push($(this).val());
                    });

                    if (checkedIds.length > 0) {
                        $('#removeMultipleFlightModal').modal("show");
                        $("#rm_action_from").val(action_from);
                        $("#rm_flight_ids").val(checkedIds);

                    } else {
                        toastr.error("Error", "Please checked the checkbox first", '');
                    }
                });

                $("#remove_multiple_flight_form").submit(function(e) {
                    e.preventDefault();

                    var removal_reason = $('#rm_removal_reason').val() ?? '';
                    var flight_ids = $('#rm_flight_ids').val() ?? '';
                    var action_from = $("#rm_action_from").val() ?? "";

                    $.ajax({
                        url: "{{ route('flight-watch.remove_multiple_flights') }}",
                        method: 'POST',
                        data: {
                            'flight_ids': flight_ids,
                            'removal_reason': removal_reason,
                            'updated_by_id': "{{ \Auth::user()->id }}"
                        },
                        success: function(data) {
                            if (data.status == false) {
                                toastr.error("Error", data.message, '');
                            } else {
                                $("#removeMultipleFlightModal").modal('hide');
                                $("#remove_multiple_flight_form")[0].reset();
                                toastr.success("Success", data.message, '');
                                $("." + action_from + "-selectAllCheckbox").prop('checked', false);
                                if (action_from == "Live") {
                                    loadLiveFlights();
                                } else if (action_from == "Cancel") {
                                    loadCancelFlights();
                                } else if (action_from == "AutoCreated") {
                                    loadAutoCreatedlights();
                                } else if (action_from == "Remove") {
                                    loadRemoveFlights();
                                }
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                .responseJSON.message : "Failed to remove flight";
                            toastr.error("Error", errorMessage, '');
                        }
                    });
                });
                //Remove Multiple Flights Begin

                //Restore Multiple Flights Begin
                $(document).on('click', '.restoreFlightMultiple', function() {
                    var action_from = $(this).attr("action-from");
                    var checkedIds = []; // Array to store checked checkbox IDs
                    $('.' + action_from + '-select-checkbox:checked').each(function() {
                        checkedIds.push($(this)
                            .val()); // Push the value (ID) of checked checkboxes into the array
                    });

                    if (checkedIds.length > 0) {
                        $('#restoreMultipleFlightModal').modal("show");
                        $("#restore_m_action_from").val(action_from);
                        $("#restore_m_flight_ids").val(checkedIds);

                    } else {
                        toastr.error("Error", "Please checked the checkbox first", '');
                    }
                });

                $("#restore_multiple_flight_form").submit(function(e) {
                    e.preventDefault();
                    var flight_ids = $('#restore_m_flight_ids').val() ?? '';
                    var action_from = $("#restore_m_action_from").val() ?? "";

                    $.ajax({
                        url: "{{ route('flight-watch.restore_multiple_flights') }}",
                        method: 'POST',
                        data: {
                            'flight_ids': flight_ids,
                            'updated_by_id': "{{ \Auth::user()->id }}"
                        },
                        success: function(data) {
                            if (data.status == false) {
                                toastr.error("Error", data.message, '');
                            } else {
                                $("#restoreMultipleFlightModal").modal('hide');
                                $("#restore_multiple_flight_form")[0].reset();
                                toastr.success("Success", data.message, '');
                                $("." + action_from + "-selectAllCheckbox").prop('checked', false);
                                if (action_from == "Live") {
                                    loadLiveFlights();
                                } else if (action_from == "Cancel") {
                                    loadCancelFlights();
                                } else if (action_from == "AutoCreated") {
                                    loadAutoCreatedlights();
                                } else if (action_from == "Remove") {
                                    loadRemoveFlights();
                                }
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                .responseJSON.message : "Failed to remove flight";
                            toastr.error("Error", errorMessage, '');
                        }
                    });
                });
                //Restore Multiple Flights End

                //Restore Flight Begin
                $(document).on('click', '.restoreFlight', function() {
                    var flight_id = $(this).attr('data-id');
                    var flight_datetime = $(this).attr('data-date');
                    var restore_from = $(this).attr('restore-from');
                    var flight_info = $(this).attr('flight-info');
                    $("#restore_heading").text('Restore Flight (' + flight_info + ')')
                    $("#r_flight_id").val(flight_id);
                    $("#r_flight_datetime").val(flight_datetime);
                    $("#restore_from").val(restore_from);
                    $('#restoreFlightModal').modal('show');
                });

                $("#restore_flight_form").submit(function(e) {
                    e.preventDefault();
                    var flight_id = $('#r_flight_id').val() ?? '';
                    var flight_datetime = $('#r_flight_datetime').val() ?? '';
                    var restore_from = $("#restore_from").val() ?? "";

                    $.ajax({
                        url: "{{ route('flight-watch.restore_flight') }}",
                        method: 'POST',
                        data: {
                            'flight_datetime': flight_datetime,
                            'flight_id': flight_id,
                            'updated_by_id': "{{ \Auth::user()->id }}"
                        },
                        success: function(data) {
                            if (data.status == false) {
                                toastr.error("Error", data.message, '');
                            } else {
                                $("#restoreFlightModal").modal('hide');
                                $("#restore_flight_form")[0].reset();
                                toastr.success("Success", data.message, '');
                                if (restore_from == "Live") {
                                    loadLiveFlights();
                                } else if (restore_from == "Cancel") {
                                    loadCancelFlights();
                                } else if (restore_from == "Remove") {
                                    loadRemoveFlights();
                                } else if (restore_from == "AutoCreated") {
                                    loadAutoCreatedlights();
                                }
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                .responseJSON.message : "Failed to remove flight";
                            toastr.error("Error", errorMessage, '');
                        }
                    });
                });
                //Restore Flight End

                //Remove Flight Begin
                $(document).on('click', '.removeFlight', function() {
                    var flight_id = $(this).attr('data-id');
                    var flight_datetime = $(this).attr('data-date');
                    var remove_from = $(this).attr('remove-from');
                    var flight_info = $(this).attr('flight-info');
                    $("#remove_heading").text('Remove Flight (' + flight_info + ')')
                    $("#r_flight_id").val(flight_id);
                    $("#r_flight_datetime").val(flight_datetime);
                    $("#remove_from").val(remove_from);
                    $('#removeFlightModal').modal('show');
                    if (remove_from == "Live") {
                        $("#removal_reason").closest('.col-md-12').find('.text-danger').show();
                        // $("#removal_reason").attr('required', 'required');
                    } else {
                        $("#removal_reason").closest('.col-md-12').find('.text-danger').hide();
                        $("#removal_reason").removeAttr('required');
                    }
                });

                $("#remove_flight_form").submit(function(e) {
                    e.preventDefault();
                    var removal_reason = $('#removal_reason').val() ?? '';
                    var flight_id = $('#r_flight_id').val() ?? '';
                    var flight_datetime = $('#r_flight_datetime').val() ?? '';
                    var remove_from = $("#remove_from").val() ?? "";

                    $.ajax({
                        url: "{{ route('flight-watch.remove_flight') }}",
                        method: 'POST',
                        data: {
                            'flight_datetime': flight_datetime,
                            'flight_id': flight_id,
                            'removal_reason': removal_reason,
                            'updated_by_id': "{{ \Auth::user()->id }}"
                        },
                        success: function(data) {
                            if (data.status == false) {
                                toastr.error("Error", data.message, '');
                                // if (data.error_code == "error_exception") {
                                // } else {
                                //     $("#error_note_1").text(data.message);
                                // }
                            } else {
                                $("#removeFlightModal").modal('hide');
                                $("#remove_flight_form")[0].reset();
                                toastr.success("Success", data.message, '');
                                if (remove_from == "Live") {
                                    loadLiveFlights();
                                } else if (remove_from == "Cancel") {
                                    loadCancelFlights();
                                } else if (remove_from == "AutoCreated") {
                                    loadAutoCreatedlights();
                                }
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                .responseJSON.message : "Failed to remove flight";
                            toastr.error("Error", errorMessage, '');
                        }
                    });

                });
                //Remove Flight End

                //Cancel Flight Begin
                $(document).on('click', '.cancelFlight', function() {
                    var flight_id = $(this).attr('data-id');
                    var flight_datetime = $(this).attr('data-date');
                    var cancel_from = $(this).attr('cancel-from');
                    var flight_info = $(this).attr('flight-info');
                    $("#heading").text('Cancel Flight (' + flight_info + ')')
                    $("#c_flight_id").val(flight_id);
                    $("#c_flight_datetime").val(flight_datetime);
                    $("#cancel_from").val(cancel_from);
                    $('#cancelFlightModal').modal('show');
                    if (cancel_from == "Live") {
                        $("#cancellation_reason").closest('.col-md-12').find('.text-danger').show();
                        $("#cancellation_reason").attr('required', 'required');

                        $("#cancellation_received_at").closest('.col-md-12').find('.text-danger').show();
                        $("#cancellation_received_at").attr('required', 'required');
                    } else {
                        $("#cancellation_reason").closest('.col-md-12').find('.text-danger').hide();
                        $("#cancellation_reason").removeAttr('required');

                        $("#cancellation_received_at").closest('.col-md-12').find('.text-danger').hide();
                        $("#cancellation_received_at").removeAttr('required');
                    }
                });

                $("#cancel_flight_form").submit(function(e) {
                    e.preventDefault();
                    // var form_fields =   $(this).serializeArray();
                    // console.log(form_fields);

                    var cancellation_reason = $('#cancellation_reason').val() ?? '';
                    var cancellation_received_at = $('#cancellation_received_at').val() ?? '';
                    var sod_completed = $('#sod_completed').prop('checked') ? 1 : '';;
                    var flight_id = $('#c_flight_id').val() ?? '';
                    var flight_datetime = $('#c_flight_datetime').val() ?? '';
                    var cancel_from = $("#cancel_from").val() ?? "";

                    $.ajax({
                        url: "{{ route('flight-watch.cancel_flight') }}",
                        method: 'POST',
                        data: {
                            'flight_datetime': flight_datetime,
                            'flight_id': flight_id,
                            'cancellation_reason': cancellation_reason,
                            'cancellation_received_at': cancellation_received_at,
                            'sod_completed': sod_completed,
                            'updated_by_id': "{{ \Auth::user()->id }}"
                        },
                        success: function(data) {
                            if (data.status == false) {
                                toastr.error("Error", data.message, '');
                                // if (data.error_code == "error_exception") {
                                // } else {
                                //     $("#error_note_1").text(data.message);
                                // }
                            } else {
                                $("#cancelFlightModal").modal('hide');
                                $("#cancel_flight_form")[0].reset();
                                toastr.success("", data.message, '');
                                if (cancel_from == "Live") {
                                    loadLiveFlights();
                                } else if (cancel_from == "Remove") {
                                    loadRemoveFlights();
                                } else if (cancel_from == "AutoCreated") {
                                    loadAutoCreatedlights();
                                }
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                .responseJSON.message : "Failed to cancel flight";
                            toastr.error("Error", errorMessage, '');
                        }
                    });

                });
                //Cancel Flight End

            });
        </script>
    @endpush
</x-default-layout>
