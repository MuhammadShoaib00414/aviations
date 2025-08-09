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
            .oceanBg {
                background: #016064d6 !important
            }

            #loader {
                text-align: center;
                background: rgb(0 0 0 / 31%);
                position: fixed;
                z-index: 100000;
                height: 100vh;
                width: 100%;
                top: 0px;
                backdrop-filter: blur(3px);
                left: 0;
                display: none;
            }

            .stLoader {
                width: 85px;
                padding: 17px;
                aspect-ratio: 1;
                border-radius: 50%;
                background: #3378b9;
                --_m: conic-gradient(#0000 10%, #000), linear-gradient(#000 0 0) content-box;
                -webkit-mask: var(--_m);
                mask: var(--_m);
                -webkit-mask-composite: source-out;
                mask-composite: subtract;
                animation: l3 1s infinite linear;
                margin: auto;
                position: relative;
                top: 50%;
            }

            @keyframes l3 {
                to {
                    transform: rotate(1turn)
                }
            }

            .oceanText {
                color: #016064d6 !important
            }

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

            div.dataTables_wrapper div.dataTables_length {
                padding-right: 1.25rem !important
            }
        </style>
    @endpush
    <div id="loader">
        <div class="stLoader"></div>
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Operations</a></li>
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
                    <div class="col me-1 mt-4 ">
                        <label class="mb-0 w-60px ms-2" for="airline_id">Airline</label>
                        <div class="input-group">
                            <select autocomplete="off" class="input rounded" name="airline_id"
                                data-close-on-select="false" data-placeholder="Select Options" data-allow-clear="true"
                                id="airline_id" multiple="multiple">
                                <option value="select-all" class="airline-option">select all</option>
                                @foreach ($airlines as $airline)
                                    <option value="{{ $airline->id }}" class="airline-option"
                                        data-icao="{{ $airline->icao }}"
                                        data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}">
                                        <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> |
                                        <span>{{ $airline->icao }}</span> | {{ $airline->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col mx-1 mt-4">
                        <label class="mb-0 w-60px ms-2" for="airport_id">Airport</label>
                        <div class="input-group">
                            <select autocomplete="off" class="input rounded" data-close-on-select="false"
                                data-placeholder="Select Airport" data-placeholder="" data-allow-clear="true"
                                id="airport_id" name="airport_id" multiple="multiple">
                                @foreach ($airports as $airport)
                                    <option value="{{ $airport->id }}" class="airport-option"
                                        data-icao="{{ $airport->icao_code ?? 'X' }}"
                                        data-iata="{{ $airport->iata_code ?? 'X' }}">
                                        <span>{{ $airport->iata_code ?? 'X' }}</span>
                                        <span>{{ $airport->icao_code ?? 'X' }}</span> |
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col mx-1 mt-4">
                        <label class="mb-0 w-60px ms-2">Type</label>
                        <div class="input-group">
                            <select class="input rounded h-25px type" id="type" name="type">
                                <option value="all">All</option>
                                <option value="departure_airport_id"> Departure </option>
                                <option value="arrival_airport_id"> Arrival </option>
                            </select>
                        </div>
                    </div>
                    {{-- <div class="col mx-1 mt-4">
                        <label class="mb-0 w-60px ms-2">OTP</label>
                        <div class="input-group">
                            <select class="input rounded h-25px type" id="otp" name="otp">
                                <option value="" selected>Select OTP</option>
                                <option value="on_time">On Time</option>
                                <option value="within_15">Within 15 mins</option>
                                <option value="within_30">Within 30 mins</option>
                                <option value="within_60">Within 60 mins</option>
                                <option value="above_60">Above 60 mins</option>
                                <option value="others">Others</option>
                            </select>
                        </div>
                    </div> --}}
                    <div class="col mx-1 mt-4">
                        <div>
                            <label class=" fs-7 ms-2 mb-0 mt-1" for="from_date">From</label>
                        </div>
                        <div class="input-group">
                            <input type="text" name="from_date" placeholder="YYYY-MM-DD" id="from_date"
                                autocomplete="off" class="input rounded h-25px" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="col mx-1 mt-4  ">
                        <div>
                            <label class=" fs-7 ms-2 mb-0 mt-1" for="to_date">To</label>
                            <div class="input-group">
                                <input type="text" name="to_date" id="to_date" placeholder="YYYY-MM-DD"
                                    autocomplete="off" class="input rounded h-25px" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                    </div>
                    <div class="col mx-1 mt-4  ">

                    </div>
                </div>
            </div>
            <div class="card-footer p-3">
                <div class="d-flex justify-content-end">
                    <button type="submit" id="reset"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4 resetSearchForm"
                        fdprocessedid="fqx5rw">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px"
                        fdprocessedid="69pauh">
                        Search
                        <i class="fa-search  fa-solid"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>


    <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
        @can('Live')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" href="#liveFlights" id="liveFlightsTab" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab text-dark rounded border-0 active"
                    tabindex="-1">
                    Live
                </a>
            </li>
        @endcan
        @can('Cancelled')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="false" href="#cancelFlights" id="cancelFlightsTab"
                    data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-3 text-dark rounded border-0"
                    tabindex="-1">
                    Cancelled
                </a>
            </li>
        @endcan
        @can('Removed')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="false" href="#removeFlights" id="removeFlightsTab"
                    data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-3 text-dark rounded border-0"
                    tabindex="-1">
                    Removed
                </a>
            </li>
        @endcan
        @can('Manually Created')
            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-3 text-dark rounded border-0"
                    role="tab" aria-selected="false" id="manualCreatedFlightsTab" href="#manualCreatedFlights"
                    data-bs-toggle="tab" tabindex="-1">
                    Manually Created
                </a>
            </li>
        @endcan
        @can('Auto Created')
            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-3 text-dark rounded border-0"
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

                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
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
                            <button type="button" aria-hidden="true" class="submitButton" data-bs-dismiss="modal"
                                aria-label="Close">Close</button>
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

                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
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
                            <button type="button" aria-hidden="true" class="submitButton" data-bs-dismiss="modal"
                                aria-label="Close">Close</button>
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

                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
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
                            <button type="button" aria-hidden="true" class="submitButton" data-bs-dismiss="modal"
                                aria-label="Close">Close</button>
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

                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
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
                            <button type="button" aria-hidden="true" class="submitButton" data-bs-dismiss="modal"
                                aria-label="Close">Close</button>
                            <button type="submit" id="revbtn"
                                class="submitButton submitButton-red">Confirm</button>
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

                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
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
                            <button type="button" aria-hidden="true" class="submitButton" data-bs-dismiss="modal"
                                aria-label="Close">Close</button>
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

                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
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
                            <button type="button" aria-hidden="true" class="submitButton" data-bs-dismiss="modal"
                                aria-label="Close">Close</button>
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

                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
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
                            <button type="submit"
                                class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save
                                Changes<i class="fa-save fa-solid"></i></button>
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
                $('#reset').on('click', function() {
                    $('#type').val('departure_airport_id');
                    $('#to_date').val('');
                    $('#from_date').val('');
                    $('#airport_id').val('').trigger('change');
                    $('#airline_id').val('').trigger('change');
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
                $('#airline_id').select2({

                    dropdownAutoWidth: true,
                    templateResult: formatAirlineOption,
                    templateSelection: formatAirlineOption,
                    //closeOnSelect: false // Allow multiple selections without closing the dropdown
                });

                function formatAirlineOption(option) {
                    if (!option.id) {
                        return option.text;
                    }
                    if (option.text === "select all") {
                        var $option = $('<div class="airline-option">Select All</div>');
                    } else {
                        var $option = $(
                            '<div class="airline-option">' +
                            '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') +
                            '</span> | ' +
                            '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
                            option.text.split('|')[2].trim() +
                            '</div>'
                        );
                    }
                    return $option;
                }

                $('#airline_id').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {
                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#airline_id').on('change', function() {
                    const $select = $(this);
                    const allOptions = $select.find('option:not([value="select-all"])');
                    const selectedOptions = $select.val()?.length || 0;
                    const allSelected = selectedOptions === allOptions.length;

                    if (allSelected) {
                        $select.find('option[value="select-all"]').prop('selected', true).text("select All");
                    } else {
                        $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                    }

                    if (selectedOptions > 0) {
                        $select.next('span.select2').find('ul').html(
                            `<li class="select2-selection__choice">${selectedOptions} selected</li>`);
                    }
                });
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
                        '<span class="airport-option-iata">' + option.element.dataset.iata + '</span> | ' +
                        '<span class="airport-option-icao">' + (option.element.dataset.icao || ' ') + '</span>' +
                        '</div>'
                    );
                    return $option;
                }

                $('#airport_id').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {
                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#airport_id').on('change', function() {
                    const $select = $(this);
                    const numSelected = $select.select2('data').length;
                    const allSelected = $select.find('option').not('[value="select-all"]').length ===
                        numSelected - 1;
                    $select.find('option[value="select-all"]').prop('selected', allSelected);
                    if (numSelected > 0) {
                        $select.next('span.select2').find('ul').html(function() {
                            return `<li class="select2-selection__choice">${numSelected} selected</li>`;
                        });
                    }
                });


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
                            renderFlasher(
                                'error', // Type (success/error/warning/info)
                                'Error', // Title
                                errorMessage // Message
                            );
                            // toastr.error("Error", errorMessage, '');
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
                                renderFlasher(
                                    'error', // Type (success/error/warning/info)
                                    'Error', // Title
                                    data.message // Message
                                );
                                // toastr.error("Error", data.message, '');
                            } else {
                                $('#flash-message-container').html(data.flasher);

                                $("#editFlightModal").modal('hide');
                                $("#edit_flight_form")[0].reset();
                                // toastr.success("Success", data.message, '');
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
                            renderFlasher(
                                'error', // Type (success/error/warning/info)
                                'Error', // Title
                                errorMessage // Message
                            );
                            // toastr.error("Error", errorMessage, '');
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
                        renderFlasher(
                            'error', // Type (success/error/warning/info)
                            'Validation Errors', // Title
                            'Please checked the checkbox first' // Message
                        );
                        // toastr.error("Error", "Please checked the checkbox first", '');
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
                        success: function(response) {
                            if (response.success) {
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
                            renderFlasher(
                                'error', // Type (success/error/warning/info)
                                'Error', // Title
                                errorMessage // Message
                            );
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
                        renderFlasher(
                            'error', // Type (success/error/warning/info)
                            'Error', // Title
                            'Please checked the checkbox first' // Message
                        );
                        // toastr.error("Error", "Please checked the checkbox first", '');
                    }
                });

                $("#remove_multiple_flight_form").submit(function(e) {
                    e.preventDefault();

                    var removal_reason = $('#rm_removal_reason').val() ?? '';
                    var flight_ids = $('#rm_flight_ids').val().split(','); // Convert string to array
                    var action_from = $("#rm_action_from").val() ?? "";

                    $('#revbtn').prop('disabled', true).text(
                        'Removing...');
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
                                renderFlasher(
                                    'error', // Type (success/error/warning/info)
                                    'Error', // Title
                                    data.message // Message
                                );
                                // toastr.error("Error", data.message, '');
                            } else {
                                $('#revbtn').prop('disabled', false).text(
                                    'Confirm');
                                $("#removeMultipleFlightModal").modal('hide');
                                $("#remove_multiple_flight_form")[0].reset();
                                $('#flash-message-container').html(data.flasher);

                                // toastr.success("Success", data.message, '');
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
                            renderFlasher(
                                'error', // Type (success/error/warning/info)
                                'Error', // Title
                                errorMessage // Message
                            );
                            // toastr.error("Error", errorMessage, '');
                            $('#revbtn').prop('disabled', false).text(
                                'Confirm');
                        }
                    });
                });
                //Remove Multiple Flights Begin

                //Restore Multiple Flights Begin
                $(document).on('click', '.restoreFlightMultiple', function() {
                    var action_from = $(this).attr("action-from");
                    var checkedIds = [];

                    $('.' + action_from + '-select-checkbox:checked').each(function() {
                        checkedIds.push($(this).val());
                    });

                    if (checkedIds.length > 0) {
                        var confirmRestore = confirm("Are you sure you want to restore " + checkedIds.length +
                            " flights?");
                        if (confirmRestore) {
                            restoreMultipleFlights(checkedIds, action_from);
                        }
                    } else {
                        renderFlasher(
                            'error', // Type (success/error/warning/info)
                            'Error', // Title
                            "Please select at least one flight first." // Message
                        );
                        // alert("Please select at least one flight first.");
                    }
                });

                function restoreMultipleFlights(flight_ids, action_from) {
                    $.ajax({
                        url: "{{ route('flight-watch.restore_multiple_flights') }}",
                        method: 'POST',
                        data: {
                            'flight_ids': flight_ids,
                            'updated_by_id': "{{ \Auth::user()->id }}"
                        },
                        success: function(data) {
                            if (data.status == false) {
                                renderFlasher(
                                    'error', // Type (success/error/warning/info)
                                    'Error', // Title
                                    data.message // Message
                                );
                                // alert("Error: " + data.message);
                            } else {
                                // alert("Success: " + data.message);
                                $('#flash-message-container').html(data.flasher);

                                $("." + action_from + "-selectAllCheckbox").prop('checked', false);

                                if (action_from == "Live") {
                                    loadLiveFlights();
                                } else if (action_from == "Cancel") {
                                    loadCancelFlights();
                                } else if (action_from == "AutoCreated") {
                                    loadAutoCreatedFlights();
                                } else if (action_from == "Remove") {
                                    loadRemoveFlights();
                                }
                            }
                        },
                        error: function() {
                            renderFlasher(
                                'error', // Type (success/error/warning/info)
                                'Error', // Title
                                "Failed to restore flights." // Message
                            );
                        }
                    });
                }

                // $(document).on('click', '.restoreFlightMultiple', function() {
                //     var action_from = $(this).attr("action-from");
                //     var checkedIds = []; // Array to store checked checkbox IDs
                //     $('.' + action_from + '-select-checkbox:checked').each(function() {
                //         checkedIds.push($(this)
                //             .val()); // Push the value (ID) of checked checkboxes into the array
                //     });

                //     if (checkedIds.length > 0) {
                //         $('#restoreMultipleFlightModal').modal("show");
                //         $("#restore_m_action_from").val(action_from);
                //         $("#restore_m_flight_ids").val(checkedIds);

                //     } else {
                //         toastr.error("Error", "Please checked the checkbox first", '');
                //     }
                // });

                // $("#restore_multiple_flight_form").submit(function(e) {
                //     e.preventDefault();
                //     var flight_ids = $('#restore_m_flight_ids').val() ?? '';
                //     var action_from = $("#restore_m_action_from").val() ?? "";

                //     $.ajax({
                //         url: "{{ route('flight-watch.restore_multiple_flights') }}",
                //         method: 'POST',
                //         data: {
                //             'flight_ids': flight_ids,
                //             'updated_by_id': "{{ \Auth::user()->id }}"
                //         },
                //         success: function(data) {
                //             if (data.status == false) {
                //                 toastr.error("Error", data.message, '');
                //             } else {
                //                 $("#restoreMultipleFlightModal").modal('hide');
                //                 $("#restore_multiple_flight_form")[0].reset();
                //                 toastr.success("Success", data.message, '');
                //                 $("." + action_from + "-selectAllCheckbox").prop('checked', false);
                //                 if (action_from == "Live") {
                //                     loadLiveFlights();
                //                 } else if (action_from == "Cancel") {
                //                     loadCancelFlights();
                //                 } else if (action_from == "AutoCreated") {
                //                     loadAutoCreatedlights();
                //                 } else if (action_from == "Remove") {
                //                     loadRemoveFlights();
                //                 }
                //             }
                //         },
                //         error: function(xhr, status, error) {
                //             var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                //                 .responseJSON.message : "Failed to remove flight";
                //             toastr.error("Error", errorMessage, '');
                //         }
                //     });
                // });
                //Restore Multiple Flights End

                //Restore Flight Begin
                $(document).on('click', '.restoreFlight', function() {
                    var flight_id = $(this).attr('data-id');
                    var flight_datetime = $(this).attr('data-date');
                    var restore_from = $(this).attr('restore-from');
                    var flight_info = $(this).attr('flight-info');

                    var confirmRestore = confirm("Are you sure you want to restore flight: " + flight_info +
                        "?");

                    if (confirmRestore) {
                        $.ajax({
                            url: "{{ route('flight-watch.restore_flight') }}",
                            method: 'POST',
                            data: {
                                'flight_datetime': flight_datetime,
                                'flight_id': flight_id,
                                'updated_by_id': "{{ \Auth::user()->id }}"
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#flash-message-container').html(response.flasher);

                                    // alert("Flight restored successfully!");
                                    if (restore_from == "Live") {
                                        loadLiveFlights();
                                    } else if (restore_from == "Cancel") {
                                        loadCancelFlights();
                                    } else if (restore_from == "Remove") {
                                        loadRemoveFlights();
                                    } else if (restore_from == "AutoCreated") {
                                        loadAutoCreatedlights();
                                    }
                                } else {
                                    renderFlasher(
                                        'error', // Type (success/error/warning/info)
                                        'Error', // Title
                                        "Failed to restore flight: " + response
                                        .message // Message
                                    );
                                    // alert("Failed to restore flight: " + response.message);
                                }
                            },
                            error: function(xhr, status, error) {
                                renderFlasher(
                                    'error', // Type (success/error/warning/info)
                                    'Error', // Title
                                    "Failed to restore flight." // Message
                                );
                            }
                        });
                    }
                });
                // $(document).on('click', '.restoreFlight', function() {
                //     var flight_id = $(this).attr('data-id');
                //     var flight_datetime = $(this).attr('data-date');
                //     var restore_from = $(this).attr('restore-from');
                //     var flight_info = $(this).attr('flight-info');
                //     $("#restore_heading").text('Restore Flight (' + flight_info + ')')
                //     $("#r_flight_id").val(flight_id);
                //     $("#r_flight_datetime").val(flight_datetime);
                //     $("#restore_from").val(restore_from);
                //     $('#restoreFlightModal').modal('show');
                // });

                // $("#restore_flight_form").submit(function(e) {
                //     e.preventDefault();
                //     var flight_id = $('#r_flight_id').val() ?? '';
                //     var flight_datetime = $('#r_flight_datetime').val() ?? '';
                //     var restore_from = $("#restore_from").val() ?? "";

                //     $.ajax({
                //         url: "{{ route('flight-watch.restore_flight') }}",
                //         method: 'POST',
                //         data: {
                //             'flight_datetime': flight_datetime,
                //             'flight_id': flight_id,
                //             'updated_by_id': "{{ \Auth::user()->id }}"
                //         },
                //         success: function(response) {
                //             if (response.success) {
                //                 $("#restoreFlightModal").modal('hide');
                //                 $("#restore_flight_form")[0].reset();
                //                 $('#flash-message-container').html(response.flasher);

                //                 if (restore_from == "Live") {
                //                     loadLiveFlights();
                //                 } else if (restore_from == "Cancel") {
                //                     loadCancelFlights();
                //                 } else if (restore_from == "Remove") {
                //                     loadRemoveFlights();
                //                 } else if (restore_from == "AutoCreated") {
                //                     loadAutoCreatedlights();
                //                 }
                //             } else {
                //                 $('#flash-message-container').html(response.flasher);
                //             }

                //         },
                //         error: function(xhr, status, error) {
                //             var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                //                 .responseJSON.message : "Failed to remove flight";
                //             $('#flash-message-container').html(response.flasher);
                //         }
                //     });
                // });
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
                        success: function(response) {
                            if (response.success) {
                                $("#removeFlightModal").modal('hide');
                                $("#remove_flight_form")[0].reset();
                                $('#flash-message-container').html(response.flasher);

                                if (remove_from == "Live") {
                                    loadLiveFlights();
                                } else if (remove_from == "Cancel") {
                                    loadCancelFlights();
                                } else if (remove_from == "AutoCreated") {
                                    loadAutoCreatedlights();
                                }
                            } else {
                                $('#flash-message-container').html(response.flasher);
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                .responseJSON.message : "Failed to remove flight";
                            renderFlasher(
                                'error', // Type (success/error/warning/info)
                                'Error', // Title
                                errorMessage // Message
                            );
                            // toastr.error("Error", errorMessage, '');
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
                        success: function(response) {
                            if (response.success) {
                                $("#cancelFlightModal").modal('hide');
                                $("#cancel_flight_form")[0].reset();
                                $('#flash-message-container').html(response.flasher);

                                if (cancel_from == "Live") {
                                    loadLiveFlights();
                                } else if (cancel_from == "Remove") {
                                    loadRemoveFlights();
                                } else if (cancel_from == "AutoCreated") {
                                    loadAutoCreatedlights();
                                }

                            } else {
                                $('#flash-message-container').html(response.flasher);
                            }



                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                .responseJSON.message : "Failed to cancel flight";
                            // toastr.error("Error", errorMessage, '');
                            $('#flash-message-container').html(response.flasher);
                        }
                    });

                });
                //Cancel Flight End

            });
        </script>
    @endpush
</x-default-layout>
