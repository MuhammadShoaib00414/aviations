<x-fullscreen-layout>
    @section('title')
        Flight Watch
    @endsection
    @section('breadcrumbs')
        {{ Breadcrumbs::render('flight-watch') }}
    @endsection
    @push('styles')
    <link rel="stylesheet" href="{{ asset('assets/js/custom/staff-timeline/timeline.css') }}">

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedheader/3.3.2/css/fixedHeader.dataTables.min.css">
    <style>
    .ldm-body {background-color: #FFF9CF;min-height: 100px;font-size: 0.8rem;}.pnl-body {background-color: #FFF9CF;min-height: 100px;font-size: 0.8rem;}#input_date {width: 135px;}#flightMessages_filter {display: none;}.buttons-csv {display: none;}.buttons-excel {display: none;}.buttons-pdf {display: none;}.buttons-copy {display: none;}#departure_all_filter {display: none;}#arrival_all_filter {display: none;}#all_flights1_filter {display: none;}.timeline-event.timeline-event-range.ui-widget.ui-state-default {min-width: auto !important;}.timeline-event.timeline-event-range {border-radius: 5px !important;}.form-select {--bs-form-select-bg-img: none !important;}.select2-container--bootstrap5 .select2-dropdown .select2-results__option {padding: 0.25rem 0.5rem !important;}.select2-container--bootstrap5 .select2-selection__clear {right: 0.5rem !important;}.select2-container--bootstrap5 .select2-dropdown .select2-results__option.select2-results__option--selected:after {right: 0.75rem !important;}.user-label {font-size: 0.8rem !important;line-height: 2px;}@media (min-width: 992px) {.w-lg-140px {width: 138px;}}
    .showAddFlightFields{display:flex !important;}
    div#mergeFlightPopupModal .fade:not(.show) {display: none!important;opacity: 0;}
    ul#select2-p_outbound_flight_id-results .select2-results__option--selected:after {display:none;}
    ul#select2-p_outbound_flight_id-results .select2-results__option--selected {background: lightgreen;}
    ul#select2-p_inbound_flight_id_main-results .select2-results__option--selected:after {display:none;}
    ul#select2-p_inbound_flight_id_main-results .select2-results__option--selected {background: lightgreen;}
    ul#select2-up_outbound_flight_id-results .select2-results__option--selected:after {display:none;}
    ul#select2-up_outbound_flight_id-results .select2-results__option--selected {background: lightgreen;}
    ul#select2-up_inbound_flight_id_main-results .select2-results__option--selected:after {display:none;}
    ul#select2-up_inbound_flight_id_main-results .select2-results__option--selected {background: lightgreen;}
    .cross-background::before {content: '';position: absolute;top: 0;left: 0;width: 100%;height: 100%;background-image: url('data:image/svg+xml,%3Csvg width="100%25" height="100%25" xmlns="http://www.w3.org/2000/svg"%3E%3Cline x1="0" y1="0" x2="100%25" y2="100%25" stroke="red" stroke-width="2" /%3E%3Cline x1="0" y1="100%25" x2="100%25" y2="0" stroke="red" stroke-width="2" /%3E%3C/svg%3E');pointer-events: none;}
    .mh-21px {max-height:21px!important;}
    .lightBlueBtn {background:#075aaa!important;color: var(--bs-primary-inverse) !important;padding: 2px 4px 2px 4px !important;border-radius: 0.2rem;font-size:0.65rem!important;}
    .redBtn {background:#eb2226!important;color: var(--bs-primary-inverse) !important;padding: 2px 4px 2px 4px !important;border-radius: 0.2rem;font-size:0.65rem!important;}
    .greenBtn {background:rgb(12, 175, 85)!important;color: var(--bs-primary-inverse) !important;padding: 2px 4px 2px 4px !important;border-radius: 0.2rem;font-size:0.65rem!important;}
    .yellowBtn {background:rgb(240, 160, 11)!important;color: var(--bs-primary-inverse) !important;padding: 2px 4px 2px 4px !important;border-radius: 0.2rem;font-size:0.65rem!important;}
    .dataTables_wrapper .dataTables_scrollHeadInner {width: 100% !important;}
    .dataTables_wrapper .dataTables_scrollHead {background-color: #fff;}
    .dataTables_scrollBody thead {visibility: collapse;}
    .tab-pane {transition: none !important;}
    .fade {transition: none !important;}
    .text-white{color: #ffff !important}
    .dtfh-floatingparenthead {top: 0px !important;}
    .tableStandard td, #tabgeneral td, .airlineDetailsTable td{padding: 3px 11px !important;}
    #flightMessagesTab_1 tr{height: 35px !important;}
    .row_fixed.fixed {position: fixed !important;top: 0 !important;left: 160px !important;z-index: 100 !important;}

    .flight_number_box_right,.flight_number_box_left{width:30%!important;display: flex;place-items: center;}
    .flight_number_box_left {
        justify-content: flex-start; /* Align text to the left */
    }
    .flight_number_box_right {
        justify-content: flex-end; /* Align text to the right */
    }

    .flight_number_box_center{width:40%!important}
    .airline-option, .airport-option {font-size: 11px;}
    .airline-option span, .airport-option span {display: inline-block;}
    .airline-option span.airline-option-iata {width: 20px;}
    .airline-option span.airline-option-icao {width: 27px;}
    span.airport-option-iata {width: 26px;}
    /* Change styles of the select when an option is selected */
    #timeline_range {
       color:#1b5088
    }
    #timeline_range option{
       color: black
    }

    .custom-spinner {
        width: 5px;
        height: 5px;
        background-color: white; /* Change color as needed */
        border-radius: 50%; /* Makes it a circle */
        display: inline-block;
        margin-bottom: 1px;
    }

    .custom-spinner-dark {
        width: 0;
        height: 0;
        border-left: 6px solid transparent;
        border-right: 6px solid transparent;
        border-bottom: 8px solid #075aaa;
        display: inline-block;
        margin-right: 2px;
        position: relative;
        margin-top: -1px;
    }

    .flight_number_box_center {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between; /* Space evenly between top and bottom */
        height: 100%;
    }
    .flight_info_top {
        color: #fff;
        font-size: 9px;
        font-weight: 700;
    }
    .flight_info_bottom {
        font-size: 8px;
        font-weight: 400;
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

    </style>
    @endpush
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 mb-md-5 mb-xl-12 clearfix">
            <div class="card">
                <div class="card-body">
                    <div id="loader">
                        <div class="stLoader"></div>
                    </div>
                    @include('partials/widgets/custom/flight_watch_timeline')
                </div>
            </div>
        </div>
    </div>

    <!--  Remove Flight Modal Begin -->
    <div class="modal fade" id="removeFlightModalMain" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog modal-lg w-lg-600px  " role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Remove Flight
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form action="javascript:void(0)" id="remove_flight_form_main" method="POST">
                    <div class="modal-body py-4 px-3" id="removeFlightModalMainBody">

                    </div>
                    <div class="modal-footer py-1 px-0">
                        <div class=" d-flex">
                            <button type="submit" id="removeFlight" class="submitButton submitButton-red">Remove</button>
                        </div>
                    </div>
                </form>
                {{-- <div class="modal-body py-4">
                    <div class="row">
                        <input type="hidden" value="" id="remove_flight_id_main" name="remove_flight_id">
                        <input type="hidden" value="" id="datetime_main" name="datetime_main">
                        <div class="col-sm-12  mt-4">
                            <h6 class="removeCancelHeadingMain"></h6>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-lg-225px">Reason For Removal (optional)</label>
                            <div class="input-group ms-6">
                                <textarea cols="50" rows="2" type="text"
                                    class="input rounded border border-dark fs-8 border-opacity-50" value="" name="removal_reason"
                                    id="removal_reason_main" placeholder="Reason for Removal"></textarea>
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
                </div> --}}
            </div>
        </div>
    </div>
    <!--  Remove Flight Modal End -->

    <!-- Cancel Flight modal Begin -->
    <div class="modal fade" id="cancelFlightModalMain" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog modal-lg" role="document" style="width: 45%;">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="heading">Cancel</span>
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <form action="javascript:void(0)" id="cancel_flight_form_main" method="POST">
                    <div class="modal-body py-4 px-4" id="cancelFlightModalMainBody">

                    </div>
                    <div class="modal-footer py-1 px-2">
                        <div class=" d-flex">
                            <button type="submit" id="cancelFlight" class="submitButton submitButton-red" >Confirm</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Cancel Flight modal End -->

    <!-- Add new flight modal Begin -->
    <div class="modal fade" id="addNewFlightModalMain" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="heading">Add New Flight</span>
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <div class="modal-body py-4 addNewFlightFormBody" id="addNewFlightFormBody">

                </div>

            </div>
        </div>
    </div>
    <!-- Add new flight modal End -->

    <!-- Edit new flight modal Begin -->
    <div class="modal fade" id="editFlightPopupFormModal" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="heading">Edit Flight</span>
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <div class="modal-body py-4 editFlightPopupFormBody" id="editFlightPopupFormBody">

                </div>

            </div>
        </div>
    </div>
    <!-- Edit new flight modal End -->

    <!-- Merge flight modal Begin -->
    <div class="modal fade" id="mergeFlightPopupModal" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="heading">Merge Flight </span>
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="mergeFlightPopupForm">
                    <input type="hidden" name="user_email" value="{{auth()->user()->email}}">

                    <div class="modal-body py-4 mergeFlightPopupBody" id="mergeFlightPopupBody">

                    </div>
                </form>

            </div>
        </div>
    </div>
    <!-- Merge flight modal End -->

    <!-- Copy flight modal Begin -->
    <div class="modal fade" id="copyFlightPopupModal" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="heading">Copy Flight Message</span>
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <div class="modal-body py-4 ">
                    <form accept-charset="UTF-8" class="form-horizontal" id="copyFlightPopupForm">
                        @csrf
                        <div class="form-group">
                            <div class="col-md-12">
                                <label class="control-label">Input Flight No.<span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            {{-- CRF --}}
                            <div class="col-md-12">
                                <textarea class="form-control input rounded" rows="10" placeholder="BA1234" required="required" name="message" id="copy_message_main"></textarea>
                            </div>
                        </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                    <label class="w-175px fw-semibold table-heading-conf mb-0" for="received_datetime_main">Date<span class="text-danger" >*</span></label>

                                    <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 cancellation_received_at " value="" name="received_datetime_main" id="received_datetime_main" type="text" />

                                    <div class="text-danger" id="error_received_datetime_main"></div>
                            </div>
                        </div>
                        <div class="col-md-6" style="text-align: right;">
                            <div class="form-group" style="margin-top: 10px;">
                                <button type="submit" class="btn btn-sm btn-primary" id="copy_flight_msg_btn">
                                    <span class="indicator-label">Copy</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <!-- Copy flight modal End -->

    <!-- Paired Flight modal Begin -->
    <div class="modal fade" id="pairedFlightPopupModal" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="heading">Pair Flight </span>
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>


                <div class="modal-body py-4 px-4" id="pairedFlightPopupBody">

                </div>

            </div>
        </div>
    </div>
    <!-- Paired Flight modal End -->

    @push('scripts')
    <script type="text/javascript" src="https://cdn.datatables.net/fixedheader/3.3.2/js/dataTables.fixedHeader.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <script>
        function extractFlightID(inputString) {
            const regex = /flight-(\d+)/;
            const match = inputString.match(regex);
            return match ? match[1] : null;
        }
        $(document).ready(function(){


        $(".modal .modal-content").draggable({
            handle: ".modal-header"
        });

        // Reset modal position when it is opened
        $('.modal').on('show.bs.modal', function () {
            $(this).find('.modal-content').css({
                top: '',
                left: ''
            });
        });
    });
        $(function() {

            //Paired Flight Begin
            $(document).on('submit','#pairedFlightPopupForm',function(e){
                e.preventDefault();
                $(".pairedFlightSubmitBtn").attr('disabled', true);
                $(".pairedFlightSubmitBtn").text('Please wait...');

                var form_fields = $(this).serializeArray();
                var airline_id = $("#p_airline_id_main").val()??'';
                var flight_id = $("#p_flight_id_main").val()??'';
                var flight_datetime = $("#p_flight_datetime_main").val()??'';

                var inbound_flight_id = $("#p_inbound_flight_id_main").val()??'';
                var outbound_flight_id = $("#p_outbound_flight_id").val()??'';

                let flag = true;
                if(airline_id == "") {
                    $("#error_p_airline_id_main").text("Airline is required.");
                    flag = false;
                } else {
                    $("#error_p_airline_id_main").text("");
                }

                if(inbound_flight_id == ""){
                    $("#error_inbound_flight_id").text("Inbound Flight No is required.");
                    flag = false;
                } else {
                    $("#error_inbound_flight_id").text("");
                }

                if(outbound_flight_id == ""){
                    $("#error_outbound_flight_id").text("Outbound Flight No is required.");
                    flag = false;
                } else {
                    $("#error_outbound_flight_id").text("");
                }

                if(flight_datetime == "") {
                    $("#error_p_flight_datetime_main").text("Date is required.");
                    flag = false;
                } else {
                    $("#error_p_flight_datetime_main").text("");
                }

                if (flag) {
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('flight-watch.pairedFlightSubmit') }}",
                        data: form_fields,
                        success: function(data) {
                            if (data.status == false) {
                                if (data.error_code == "error_exception") {
                                    if (typeof renderFlasher === 'function') {
                                        renderFlasher('error', 'Error', data.message);
                                    } else {
                                        toastr.error("", data.message, "");
                                    }
                                } else {
                                    $("#error_" + data.error_code).html(data.message);
                                }
                            } else {
                                $("#pairedFlightPopupModal").modal('hide');
                                $("#pairedFlightPopupForm")[0].reset();
                                customMethod(flight_datetime)
                                // my_method(flight_datetime)
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('success', 'Success',data.message);
                                } else {
                                    toastr.success("", data.message, "");
                                }
                                $(".pairedFlightSubmitBtn").removeAttr('disabled');
                                $(".pairedFlightSubmitBtn").text('Submit');
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr
                                .responseJSON.message : "Failed to paired flights.";
                            if (typeof renderFlasher === 'function') {
                                renderFlasher('error', 'Error', errorMessage);
                            } else {
                                toastr.error("", errorMessage, "");
                            }
                            $(".pairedFlightSubmitBtn").removeAttr('disabled');
                            $(".pairedFlightSubmitBtn").text('Submit');
                        }
                    });
                }
            });

            $(document).on('submit','#unPairedFlightPopupForm',function(e){
                e.preventDefault();
                $(".unPairedFlightSubmitBtn").attr('disabled', true);
                $(".unPairedFlightSubmitBtn").text('Please wait...');

                var form_fields = $(this).serializeArray();
                var airline_id = $("#up_airline_id_main").val()??'';
                var flight_id = $("#up_flight_id_main").val()??'';
                var flight_datetime = $("#up_flight_datetime_main").val()??'';

                var inbound_flight_id = $("#up_inbound_flight_id_main").val()??'';
                var outbound_flight_id = $("#up_inbound_flight_id_main").val()??'';

                let flag = true;
                if(airline_id == "") {
                    $("#error_up_airline_id_main").text("Airline is required.");
                    flag = false;
                } else {
                    $("#error_up_airline_id_main").text("");
                }

                if(inbound_flight_id == ""){
                    $("#error_up_inbound_flight_id_main").text("Inbound Flight No is required.");
                    flag = false;
                } else {
                    $("#error_up_inbound_flight_id_main").text("");
                }

                if(outbound_flight_id == ""){
                    $("#error_up_outbound_flight_id").text("Outbound Flight No is required.");
                    flag = false;
                } else {
                    $("#error_up_outbound_flight_id").text("");
                }

                if(flight_datetime == "") {
                    $("#error_up_flight_datetime_main").text("Date is required.");
                    flag = false;
                } else {
                    $("#error_up_flight_datetime_main").text("");
                }

                if (flag) {
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('flight-watch.unPairedFlightSubmit') }}",
                        data: form_fields,
                        success: function(data) {
                            if (data.status == false) {
                                if (data.error_code == "error_exception") {
                                    if (typeof renderFlasher === 'function') {
                                        renderFlasher('error', 'Error', data.message);
                                    } else {
                                        toastr.error("", data.message, "");
                                    }
                                } else {
                                    $("#error_" + data.error_code).html(data.message);
                                }
                            } else {
                                $("#pairedFlightPopupModal").modal('hide');
                                $("#pairedFlightPopupForm")[0].reset();
                                customMethod(flight_datetime)
                                // my_method(flight_datetime)
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('success', 'Success', data.message);
                                } else {
                                    toastr.success("", data.message, "");
                                }
                            }
                            $(".unPairedFlightSubmitBtn").removeAttr('disabled');
                            $(".unPairedFlightSubmitBtn").text('Submit');
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr
                                .responseJSON.message : "Failed to un-paired flights.";
                            if (typeof renderFlasher === 'function') {
                                renderFlasher('error', 'Error', errorMessage);
                            } else {
                                toastr.error("", errorMessage, "");
                            }
                            $(".unPairedFlightSubmitBtn").removeAttr('disabled');
                            $(".unPairedFlightSubmitBtn").text('Submit');
                        }
                    });
                }

            });

            //Paired Flight End

            //Merge Flights Begin
            $(document).on('click','#mergeFlightBtn',function(){
                var flightid = $('#flight_id').val() ?? '';
                $.ajax({
                    url: "{{url('api/flight-watch/merge-flight-popup-form')}}",
                    method: 'POST',
                    data: {
                        'flight_id': flightid
                    },
                    success: function(data) {
                        if(data != 0){
                            $("#mergeFlightPopupBody").html(data);
                            $("#mergeFlightPopupModal").modal('show');

                            $('#mergeFlightPopupForm [data-control="select2"]').select2({ dropdownParent: "#mergeFlightPopupModal" });

                            $('.dmyDatepicker').datetimepicker({
                                format:'d-M-Y',
                                timepicker:false
                            });
                            initDateTimePicker();

                            var merge_flight_id = $("#m_merge_flight_id_main").val()??'';
                            mergeFlightMessages(merge_flight_id);
                        } else {
                            if (typeof renderFlasher === 'function') {
                                renderFlasher('error', 'Failed', "No flight found.");
                            } else {
                                toastr.error("", "No flight found.", "");
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed to load Merge flight form ";
                        if (typeof renderFlasher === 'function') {
                            renderFlasher('error', 'Error', errorMessage);
                        } else {
                            toastr.error("", errorMessage, "");
                        }
                    }
                });
            });

            $(document).on('submit','#mergeFlightPopupForm',function(e){
                e.preventDefault();
                $(".mergeFlightSubmitBtn").attr('disabled', true);
                $(".mergeFlightSubmitBtn").text('Please wait...');

                var form_fields = $(this).serializeArray();
                var airline_id = $("#m_airline_id_main").val()??'';
                var flight_id = $("#m_airline_id_main").val()??'';
                var flight_number_id = $("#m_flight_number_id_main").val()??'';

                var flight_datetime = $("#m_flight_datetime_main").val()??'';
                var merge_flight_id = $("#merge_flight_id").val()??'';

                let flag = true;
                if(airline_id == "") {
                    $("#error_m_airline_id_main").text("Airline is required.");
                    flag = false;
                } else {
                    $("#error_m_airline_id_main").text("");
                }

                if(flight_number_id == ""){
                    $("#error_m_flight_number_id_main").text("Flight no is required.");
                    flag = false;
                } else {
                    $("#error_m_flight_number_id_main").text("");
                }

                if(flight_datetime == "") {
                    $("#error_m_flight_datetime_main").text("Date is required.");
                    flag = false;
                } else {
                    $("#error_m_flight_datetime_main").text("");
                }


                if (flag) {
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('flight-watch.mergeFlightSubmit') }}",
                        data: form_fields,
                        success: function(data) {
                            if (data.status == false) {
                                if (data.error_code == "error_exception") {
                                    if (typeof renderFlasher === 'function') {
                                        renderFlasher('error', 'Error', data.message);
                                    } else {
                                        toastr.error("", data.message, "");
                                    }
                                } else {
                                    $("#error_" + data.error_code).html(data.message);
                                }
                            } else {
                                $("#mergeFlightPopupModal").modal('hide');
                                $("#mergeFlightPopupForm")[0].reset();
                                customMethod(flight_datetime)
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('success', 'Success', data.message);
                                } else {
                                    toastr.success("", data.message, "");
                                }
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr
                                .responseJSON.message : "Failed to merge flights.";
                            if (typeof renderFlasher === 'function') {
                                renderFlasher('error', 'Error', errorMessage);
                            } else {
                                toastr.error("", errorMessage, "");
                            }
                        }
                    });
                }
                $(".mergeFlightSubmitBtn").removeAttr('disabled');
                $(".mergeFlightSubmitBtn").text('Submit');
            });

            $(document).on('change','.compyMsg',function(){
                let checkedValues = [];
                $('input.compyMsg:checked').each(function() {
                    checkedValues.push($(this).val());
                });

                $.ajax({
                    url: "{{route('flight-watch.mergeFlightCheckedMessages')}}",
                    method: 'GET',
                    data: {
                        'selected_msgs': checkedValues
                    },
                    success: function(response) {
                        $("#messagesBody").empty();
                        $("#messagesBody").html(response);
                        $(".cancellation_received_at").datetimepicker({
                            format:'Y-m-d H:i:s',
                            step:5,
                        });
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed";
                        if (typeof renderFlasher === 'function') {
                            renderFlasher('error', 'Error', errorMessage);
                        } else {
                            toastr.error("", errorMessage, "");
                        }
                    }
                });
            });
            $(document).on('change','#m_merge_flight_id_main',function(){
                var merge_flight_id = $(this).val()??'';
                mergeFlightMessages(merge_flight_id);

            });

            function mergeFlightMessages(merge_flight_id){
                if(merge_flight_id != ""){
                    var flight_id   =   $("#m_flight_id_main").val()??'';
                    var flight_number_id   =   $("#m_flight_number_id_main").val()??'';

                    $.ajax({
                        url: "{{route('flight-watch.mergeFlightMessages')}}",
                        method: 'GET',
                        data: {
                            'merge_flight_id': merge_flight_id,
                            'flight_id': flight_id,
                            'flight_number_id': flight_number_id,
                        },
                        success: function(response) {
                            $("#messagesTabsBody").empty();
                            $("#messagesTabsBody").html(response);
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed";
                            if (typeof renderFlasher === 'function') {
                                renderFlasher('error', 'Error', errorMessage);
                            } else {
                                toastr.error("", errorMessage, "");
                            }
                        }
                    });
                }
            }
            //Merge Flights End

            //Copy Message Begin
            /*$(document).on('click','.compyMsg',function(){
                var message_id = $(this).attr('data-id');
                var flight_id = $(this).attr('flight-id');
                $.ajax({
                    type: 'GET',
                    url: "{{-- route('flight-watch.flightMessageDetail') --}}",
                    data: {
                        message_id: message_id,
                        flight_id: flight_id
                    },
                    success: function(response) {
                        $("#received_datetime_main").val(response.message.received_datetime);
                        $("#copy_message_main").val(response.message.message);
                        $('#kt_modal_scrollable_2').modal('hide');
                        $("#copyFlightPopupModal").modal('show');
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                            xhr
                            .responseJSON.message : "Failed to update Flight No ";
                        toastr.error("", errorMessage, "");
                    }
                });
            });

            $(document).on('submit','#copyFlightPopupForm',function(e){
                e.preventDefault();

                $('#copy_flight_msg_btn').attr('disabled', true);
                $('#copy_flight_msg_btn').html('Wait...');
                var flag = true;

                var message = $("#copy_message_main").val()??'';
                var received_datetime = $("#received_datetime_main").val()??'';
                if(message == ""){
                    flag = false;
                    toastr.error("", "Please provide Message!", "");
                } else if(received_datetime == ""){
                    flag = false;
                    toastr.error("", "Please provide Received Datetime!", "");
                }

                if (flag) {
                    $.ajax({
                        type: 'POST',
                        url: "{{-- route('copy_manual_entry') --}}",
                        data: {
                            message: message,
                            received_datetime: received_datetime,
                            user_email: "{{ auth()->user()->email }}"
                        },
                        success: function(data) {
                            console.log(data);
                            // toastr.success("", "Manual  Entry Added !", "");
                            // var startDate = timeline.start;
                            // var day = startDate.getDate();
                            // var month = startDate.toLocaleString('default', {
                            //     month: 'short'
                            // });
                            // var year = startDate.getFullYear().toString().substr(-2);
                            // var selected_date = day + ' ' + month + ' ' + year;
                            // customMethod(selected_date)
                            // my_method(selected_date);
                            // $("#addNewFlightModalMain").modal('hide');
                        }
                    });
                }
                $("#copy_flight_msg_btn").removeAttr('disabled');
                $("#copy_flight_msg_btn").html('Copy');
            });*/
            //Copy Message End

            $(".cancellation_received_at").datetimepicker({
                format:'Y-m-d H:i',
                step:5,
            });

            $('.dmyDatepicker').datetimepicker({
                format:'d-M-Y',
                timepicker:false
            });

            $(document).on('click','.datetimepicker-view',function(){
                var sl = $(this);
                sl.css('display', 'none');
                sl.addClass("active");
                sl.parent().find('.datetimepicker-input').attr('type', 'text');
                sl.parent().find('.datetimepicker-input').addClass("active");
                sl.closest('.input-group').find('.datetimepicker-input').datetimepicker("show");
            });

            function initDateTimePicker() {
                $(".datetimepicker-input").datetimepicker({
                    format:'Y-m-d H:i',
                    step: 5,
                    closeOnDateSelect: true,
                    onChangeDateTime: function(ct, $i) {
                        var formattedDate = moment(ct).format("DD H:mm");
                        if (formattedDate !== "Invalid date") {
                            $(this).parent().find('.datetimepicker-view.active').focus().html(formattedDate).blur();
                        }
                        $(this).parent().find('.datetimepicker-view.active').css({'display':'flex','align-items':'center'});
                        $(this).parent().find('.datetimepicker-view.active').removeClass('active');
                        $(this).parent().find('.datetimepicker-input.active').attr('type', 'hidden');
                    }
                });
            }
            initDateTimePicker();

            function formatDateToUTC(date) {
                const monthNames = ["JAN", "FEB", "MAR", "APR", "MAY", "JUN", "JUL", "AUG", "SEP", "OCT", "NOV", "DEC"];
                let utcDate = new Date(date);
                let day = String(utcDate.getUTCDate()).padStart(2, '0');
                let month = monthNames[utcDate.getUTCMonth()];
                let year = utcDate.getUTCFullYear();

                return `${day}${month}${year}`;
            }

            $('.datetime').datetimepicker({
                format: 'DD HH:mm',
                locale: 'en',
                sideBySide: true,
                icons: {
                    up: 'fas fa-chevron-up',
                    down: 'fas fa-chevron-down',
                    previous: 'fas fa-chevron-left',
                    next: 'fas fa-chevron-right'
                }
            })

            document.addEventListener('mouseover', function(event) {
                let tooltipTriggerEl = event.target.closest('[data-bs-toggle="tooltip"]');
                if (tooltipTriggerEl) {
                    document.querySelectorAll('.tooltip.show').forEach(function(tooltipEl) {
                        let tooltipInstance = bootstrap.Tooltip.getInstance(tooltipEl);
                        if (tooltipInstance) {
                            tooltipInstance.hide();
                        }
                    });
                    let tooltipInstance = bootstrap.Tooltip.getInstance(tooltipTriggerEl);
                    if (!tooltipInstance) {
                        tooltipInstance = new bootstrap.Tooltip(tooltipTriggerEl);
                    }
                    tooltipInstance.show();

                    // Set a timeout to hide the tooltip after 30 seconds (30000 milliseconds)
                    setTimeout(function() {
                        if (tooltipInstance) {
                            tooltipInstance.hide();
                        }
                    }, 15000);
                }
            });

            document.addEventListener('mouseout', function(event) {
                let tooltipTriggerEl = event.target.closest('[data-bs-toggle="tooltip"]');
                if (tooltipTriggerEl) {
                    let tooltipInstance = bootstrap.Tooltip.getInstance(tooltipTriggerEl);
                    if (tooltipInstance) {
                        tooltipInstance.hide();
                    }
                }
            });

            $.contextMenu({
                selector: '.context-menu-one',
                callback: function(key, opt, e) {
                    if(key === "remove"){
                        let flightid = extractFlightID(opt.$trigger[0].id);
                        $.ajax({
                            url: "{{url('api/flight-watch/remove-flight-popup-form')}}",
                            method: 'GET',
                            data: {
                                'user_id': "{{auth()->user()->id}}",
                                'flight_id': flightid
                            },
                            success: function(data) {
                                // var heading = "";

                                // var departure_airport =  (data.departure_airport)?data.departure_airport.iata_code:'';
                                // var arrival_airport =  (data.arrival_airport)?data.arrival_airport.iata_code:'';

                                // var aircraftReg = (data.aircraft != "" && data.aircraft.name == 'null')?data.aircraft.name+' ':' ';
                                // var aircraftType = (data.aircraftType != "" && data.aircraftType.icao != "null")?data.aircraftType.icao+' ':'';

                                // heading += (data.flight)?data.flight.flight_info+' ':'';
                                // // heading += (data.airline)?data.airline.name+' | ':'';
                                // heading += departure_airport+'-'+arrival_airport+' ';
                                // heading += formatDateToUTC(data.scheduled_departure_date_format)+' ';
                                // heading += (aircraftReg != "" && data.aircraft.name == 'null')?aircraftReg:aircraftType;
                                // // heading += (data.aircraftType != "" && data.aircraftType.icao != "null")?data.aircraftType.icao+' | ':'';

                                // $("#remove_flight_id_main").val(flightid);
                                // $("#datetime_main").val(data.scheduled_departure_date_format);
                                // $(".removeCancelHeadingMain").html(heading);
                                $("#removeFlightModalMainBody").html(data);

                                $("#removeFlightModalMain").modal("show");

                                $('#remove_flight_form_main [data-control="select2"]').select2({ dropdownParent: "#removeFlightModalMain" });

                                $('.dmyDatepicker').datetimepicker({
                                    format:'d-M-Y',
                                    timepicker:false
                                });

                            },
                            error: function(xhr, status, error) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed to add Flight No ";
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('error', 'Error', errorMessage);
                                } else {
                                    toastr.error("", errorMessage, "");
                                }
                            }
                        });
                    } else if(key === "cancel") {
                        let flightid = extractFlightID(opt.$trigger[0].id);
                        $.ajax({
                            url: "{{url('api/flight-watch/cancel-flight-popup-form')}}",
                            method: 'GET',
                            data: {
                                'user_id': "{{auth()->user()->id}}",
                                'flight_id': flightid
                            },
                            success: function(data) {
                                // // var heading = "";

                                // // var departure_airport =  (data.departure_airport)?data.departure_airport.iata_code:'--';
                                // // var arrival_airport =  (data.arrival_airport)?data.arrival_airport.iata_code:'--';

                                // // heading += (data.airline)?data.airline.name+' | ':'';
                                // // heading += (data.flight)?data.flight.flight_info+' | ':'';
                                // // heading += departure_airport+' <img src="/assets/media/1.png" class="w-20px mx-3"/> '+arrival_airport+' | ';
                                // // heading += (data.aircraft != "" && data.aircraft.name == 'null')?data.aircraft.name+' | ':'';
                                // // heading += (data.aircraftType != "" && data.aircraftType.icao != "null")?data.aircraftType.icao+' | ':'';
                                // // heading += data.scheduled_departure_date_format;

                                // $("#c_flight_id").val(flightid);
                                // $("#c_datetime_main").val(data.scheduled_departure_date_format);
                                $("#cancelFlightModalMainBody").html(data);
                                $("#cancelFlightModalMain").modal("show");

                                $('#cancel_flight_form_main [data-control="select2"]').select2({ dropdownParent: "#cancelFlightModalMain" });
                                $(".cancellation_received_at").datetimepicker({
                                    format:'Y-m-d H:i:s',
                                    step:5,
                                });

                                $('.dmyDatepicker').datetimepicker({
                                    format:'d-M-Y',
                                    timepicker:false
                                });

                            },
                            error: function(xhr, status, error) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed to add Flight No ";
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('error', 'Error', errorMessage);
                                } else {
                                    toastr.error("", errorMessage, "");
                                }
                            }
                        });

                    } else if(key === "new"){
                        let flightid = extractFlightID(opt.$trigger[0].id);
                        $.ajax({
                            url: "{{url('api/flight-watch/add-new-form-popup')}}",
                            method: 'GET',
                            data: {
                                'flight_id': flightid
                            },
                            success: function(data) {
                                $("#addNewFlightFormBody").html(data);
                                $("#addNewFlightModalMain").modal('show');

                                $('#manualCreatedFormMain [data-control="select2"]').select2({ dropdownParent: "#addNewFlightModalMain" });

                                $('.dmyDatepicker').datetimepicker({
                                    format:'d-M-Y',
                                    timepicker:false
                                });
                                initDateTimePicker();
                            },
                            error: function(xhr, status, error) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed to add Flight No ";
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('error', 'Error', errorMessage);
                                } else {
                                    toastr.error("", errorMessage, "");
                                }
                            }
                        });
                    } else if(key === "edit") {
                        let flightid = extractFlightID(opt.$trigger[0].id);
                        $.ajax({
                            url: "{{url('api/flight-watch/edit-flight-popup-form')}}",
                            method: 'POST',
                            data: {
                                'flight_id': flightid
                            },
                            success: function(data) {
                                if(data != 0){
                                    $("#editFlightPopupFormBody").html(data);
                                    $("#editFlightPopupFormModal").modal('show');

                                    $('#editFlightPopupForm [data-control="select2"]').select2({ dropdownParent: "#editFlightPopupFormModal" });

                                    $('.dmyDatepicker').datetimepicker({
                                        format:'d-M-Y',
                                        timepicker:false
                                    });
                                    initDateTimePicker();
                                } else {
                                    if (typeof renderFlasher === 'function') {
                                        renderFlasher('error', 'Failed', "No flight found.");
                                    } else {
                                        toastr.error("", "No flight found.", "");
                                    }
                                }
                            },
                            error: function(xhr, status, error) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed to add Flight No ";
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('error', 'Error', errorMessage);
                                } else {
                                    toastr.error("", errorMessage, "");
                                }
                            }
                        });
                    } else if(key === "merge") {
                        let flightid = extractFlightID(opt.$trigger[0].id);
                        $.ajax({
                            url: "{{url('api/flight-watch/merge-flight-popup-form')}}",
                            method: 'POST',
                            data: {
                                'flight_id': flightid
                            },
                            success: function(data) {
                                if(data != 0){
                                    $("#mergeFlightPopupBody").html(data);
                                    $("#mergeFlightPopupModal").modal('show');

                                    $('#mergeFlightPopupForm [data-control="select2"]').select2({ dropdownParent: "#mergeFlightPopupModal" });

                                    $('.dmyDatepicker').datetimepicker({
                                        format:'d-M-Y',
                                        timepicker:false
                                    });
                                    initDateTimePicker();

                                    var merge_flight_id = $("#m_merge_flight_id_main").val()??'';
                                    mergeFlightMessages(merge_flight_id);
                                } else {
                                    if (typeof renderFlasher === 'function') {
                                        renderFlasher('error', 'Failed', "No flight found.");
                                    } else {
                                        toastr.error("", "No flight found.", "");
                                    }
                                }
                            },
                            error: function(xhr, status, error) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed to load Merge flight form ";
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('error', 'Error', errorMessage);
                                } else {
                                    toastr.error("", errorMessage, "");
                                }
                            }
                        });
                    } else if(key == "paired") {
                        let flightid = extractFlightID(opt.$trigger[0].id);
                        $.ajax({
                            url: "{{route('flight-watch.pairedFlightPopup')}}",
                            method: 'GET',
                            data: {
                                'user_id': "{{auth()->user()->id}}",
                                'flight_id': flightid
                            },
                            success: function(data) {
                                if(data != 0){
                                    $("#pairedFlightPopupBody").html(data);
                                    $("#pairedFlightPopupModal").modal('show');

                                    $('#pairedFlightPopupForm [data-control="select2"]').select2({ dropdownParent: "#pairedFlightPopupModal" });

                                    $('#unPairedFlightPopupForm [data-control="select2"]').select2({ dropdownParent: "#pairedFlightPopupModal" });

                                    $('.dmyDatepicker').datetimepicker({
                                        format:'d-M-Y',
                                        timepicker:false
                                    });
                                } else {
                                    if (typeof renderFlasher === 'function') {
                                        renderFlasher('error', 'Failed', "No flight found.");
                                    } else {
                                        toastr.error("", "No flight found.", "");
                                    }
                                }
                            },
                            error: function(xhr, status, error) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed to load Merge flight form ";
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('error', 'Error', errorMessage);
                                } else {
                                    toastr.error("", errorMessage, "");
                                }
                            }
                        });
                    }
                    if(key === "details"){
                        flightInfo(flightid);
                    }
                },
                items: {
                    "new": {name: "Add New Flight", icon: "add"},
                    "sep1": "---------",
                    "cancel": {name: "Cancel Flight", icon: "quit"},
                    "remove": {name: "Remove Flight", icon: "delete"},
                    "edit": {name: "Edit Flight", icon: "edit"},
                    "sep2": "---------",
                    "merge": {name: "Merge Flights", icon: "paste"},
                    "paired": {name: "Pair/Un-Pair Flights", icon: "copy"}
                }
            });

            $('.context-menu-one').on('click', function(e){
                console.log('clicked', this);
            })


            //Remove Flight Begin
            $(document).on('click',"#removeFlightBtn",function(){
                var flightid = $('#flight_id').val() ?? '';
                $.ajax({
                    url: "{{url('api/flight-watch/remove-flight-popup-form')}}",
                    method: 'GET',
                    data: {
                        'user_id': "{{auth()->user()->id}}",
                        'flight_id': flightid
                    },
                    success: function(data) {
                        $("#removeFlightModalMainBody").html(data);

                        $("#removeFlightModalMain").modal("show");

                        $('#remove_flight_form_main [data-control="select2"]').select2({ dropdownParent: "#removeFlightModalMain" });

                        $('.dmyDatepicker').datetimepicker({
                            format:'d-M-Y',
                            timepicker:false
                        });

                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed to add Flight No ";
                        if (typeof renderFlasher === 'function') {
                            renderFlasher('error', 'Error', errorMessage);
                        } else {
                            toastr.error("", errorMessage, "");
                        }
                    }
                });
            })

            $(document).on('change', '#remove_both, #r_ib_flight_checked_main, #r_ob_flight_checked_main', function() {
                var remove_both = $('#remove_both').prop('checked');
                var ib_flight_checked = $('#r_ib_flight_checked_main').prop('checked');
                var ob_flight_checked = $('#r_ob_flight_checked_main').prop('checked');

                if (this.id === 'remove_both') {
                    // When remove_both is checked/unchecked, update both r_ib_flight_checked_main and r_ob_flight_checked_main
                    $('#r_ib_flight_checked_main').prop('checked', remove_both);
                    $('#r_ob_flight_checked_main').prop('checked', remove_both);
                } else {
                    // When r_ib_flight_checked_main or r_ob_flight_checked_main is checked/unchecked, update remove_both accordingly
                    if (!ib_flight_checked || !ob_flight_checked) {
                        $('#remove_both').prop('checked', false);
                    } else if (ib_flight_checked && ob_flight_checked) {
                        $('#remove_both').prop('checked', true);
                    }
                }
            });

            $('#remove_flight_form_main').on('submit', function() {
                var removal_reason = $('#removal_reason_main').val() ?? '';
                var flight_id = $('#r_flight_id').val() ?? '';
                var updated_by_id = $("#r_updated_by_id").val()??'';

                var date = $('#r_flight_datetime_main').val();
                var airline_id = $('#r_airline_id_main').val() ?? '';
                var inbound_flight_id = $('#r_inbound_flight_id_main').val() ?? '';
                var outbound_flight_id = $('#r_outbound_flight_id').val() ?? '';
                var remove_both = $('#remove_both').prop('checked') ? 1 : '';
                var ib_flight_checked = $('#r_ib_flight_checked_main').prop('checked') ? 1 : '';
                var ob_flight_checked = $('#r_ob_flight_checked_main').prop('checked') ? 1 : '';
                $.ajax({
                    url: "{{ route('flight-watch.removeFlightPopupFormSubmit') }}",
                    method: 'POST',
                    data: {
                        'flight_id': flight_id,
                        'removal_reason': removal_reason,
                        'flight_datetime': date,
                        'inbound_flight_id': inbound_flight_id,
                        'outbound_flight_id': outbound_flight_id,
                        'remove_both': remove_both,
                        'ib_flight_checked': ib_flight_checked,
                        'ob_flight_checked': ob_flight_checked,
                        'updated_by_id': updated_by_id
                    },
                    success: function(data) {
                        if (data.status == false) {
                            if (data.error_code == "error_exception") {
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('error', 'Error', data.message);
                                } else {
                                    toastr.error("", data.message, "");
                                }
                            } else {
                                $("#error_note_1").text(data.message);
                            }
                        } else {
                            $("#removeFlightModalMain").modal("hide");
                            $("#remove_flight_form_main")[0].reset();

                            jQuery('.flighInfoHtmlContent').empty();
                            jQuery('.flighInfoHtmlContent2').show();

                            customMethod(date)
                            if (typeof renderFlasher === 'function') {
                                renderFlasher('success', 'Success', data.message);
                            } else {
                                toastr.success("Success", data.message, MESSAGE_SUCCESS);
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed to remove Flight ";
                        if (typeof renderFlasher === 'function') {
                            renderFlasher('error', 'Error', errorMessage);
                        } else {
                            toastr.error("Error", errorMessage, MESSAGE_ERROR);
                        }
                    }
                });
            });
            /*$('#removeFlightBtnMain').on('click', function() {
                var removal_reason = $('#removal_reason_main').val() ?? '';
                var flight_id = $('#remove_flight_id_main').val() ?? '';
                var date = $('#datetime_main').val();
                $.ajax({
                    url: "{{ route('flight-watch.remove_flight') }}",
                    method: 'POST',
                    data: {
                        'flight_id': flight_id,
                        'removal_reason': removal_reason,
                        'updated_by_id': "{{\Auth::user()->id??0}}"
                    },
                    success: function(data) {
                        if (data.status == false) {
                            if (data.error_code == "error_exception") {
                                toastr.error("Error", data.message, MESSAGE_ERROR);
                            } else {
                                $("#error_note_1").text(data.message);
                            }
                        } else {
                            $("#removeFlightModalMain").modal("hide");
                            $("#removal_reason_main").val("");
                            customMethod(date)
                            my_method(date)
                            toastr.success("Success", data.message, MESSAGE_SUCCESS);
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                            xhr
                            .responseJSON.message : "Failed to add Flight No ";
                        toastr.error("Error", errorMessage, MESSAGE_ERROR);
                    }
                });
            });*/
            //Remove Flight End

            //Cancel Flight Begin
            $(document).on("click","#cancelFlightBtn",function(){
                var flightid = $('#flight_id').val() ?? '';
                $.ajax({
                    url: "{{url('api/flight-watch/cancel-flight-popup-form')}}",
                    method: 'GET',
                    data: {
                        'user_id': "{{auth()->user()->id}}",
                        'flight_id': flightid
                    },
                    success: function(data) {
                        $("#cancelFlightModalMainBody").html(data);
                        $("#cancelFlightModalMain").modal("show");

                        $('#cancel_flight_form_main [data-control="select2"]').select2({ dropdownParent: "#cancelFlightModalMain" });
                        $(".cancellation_received_at").datetimepicker({
                            format:'Y-m-d H:i:s',
                            step:5,
                        });

                        $('.dmyDatepicker').datetimepicker({
                            format:'d-M-Y',
                            timepicker:false
                        });

                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed to add Flight No ";
                        if (typeof renderFlasher === 'function') {
                            renderFlasher('error', 'Error', errorMessage);
                        } else {
                            toastr.error("", errorMessage, "");
                        }
                    }
                });
            });

            $(document).on('change', '#cancel_both, #ib_flight_checked_main, #ob_flight_checked_main', function() {
                var cancel_both = $('#cancel_both').prop('checked');
                var ib_flight_checked = $('#ib_flight_checked_main').prop('checked');
                var ob_flight_checked = $('#ob_flight_checked_main').prop('checked');

                if (this.id === 'cancel_both') {
                    // When cancel_both is checked/unchecked, update both ib_flight_checked_main and ob_flight_checked_main
                    $('#ib_flight_checked_main').prop('checked', cancel_both);
                    $('#ob_flight_checked_main').prop('checked', cancel_both);
                } else {
                    // When ib_flight_checked_main or ob_flight_checked_main is checked/unchecked, update cancel_both accordingly
                    if (!ib_flight_checked || !ob_flight_checked) {
                        $('#cancel_both').prop('checked', false);
                    } else if (ib_flight_checked && ob_flight_checked) {
                        $('#cancel_both').prop('checked', true);
                    }
                }
            });

            $(document).on('submit','#cancel_flight_form_main', function() {
                var cancellation_reason = $('#cancellation_reason_main').val() ?? '';
                var cancellation_received_at = $('#cancellation_received_at_main').val() ?? '';
                var sod_completed = $('#sod_completed_main').prop('checked') ? 1 : '';
                var flight_id = $('#c_flight_id').val() ?? '';
                var updated_by_id = $("#c_updated_by_id").val()??'';

                var date = $('#c_flight_datetime_main').val();
                var airline_id = $('#c_airline_id_main').val() ?? '';
                var inbound_flight_id = $('#c_inbound_flight_id_main').val() ?? '';
                var outbound_flight_id = $('#c_outbound_flight_id').val() ?? '';
                var cancel_both = $('#cancel_both').prop('checked') ? 1 : '';
                var ib_flight_checked = $('#ib_flight_checked_main').prop('checked') ? 1 : '';
                var ob_flight_checked = $('#ob_flight_checked_main').prop('checked') ? 1 : '';
                $.ajax({
                    url: "{{ route('flight-watch.cancelFlightPopupFormSubmit') }}",
                    method: 'POST',
                    data: {
                        'flight_id': flight_id,
                        'cancellation_reason': cancellation_reason,
                        'cancellation_received_at': cancellation_received_at,
                        'sod_completed': sod_completed,
                        'flight_datetime': date,
                        'inbound_flight_id': inbound_flight_id,
                        'outbound_flight_id': outbound_flight_id,
                        'cancel_both': cancel_both,
                        'ib_flight_checked': ib_flight_checked,
                        'ob_flight_checked': ob_flight_checked,
                        'updated_by_id': updated_by_id
                    },
                    success: function(data) {
                        if (data.status == false) {
                            if (data.error_code == "error_exception") {
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('error', 'Error', data.message);
                                } else {
                                    toastr.error("", data.message, "");
                                }
                            } else {
                                $("#error_note_1").text(data.message);
                            }
                        } else {
                            $("#cancelFlightModalMain").modal("hide");
                            $("#cancel_flight_form_main")[0].reset();

                            jQuery('.flighInfoHtmlContent').empty();
                            jQuery('.flighInfoHtmlContent2').show();
                            $('.flighInfoHtmlContent2 select[data-control="select2"]').select2();

                            customMethod(date)
                            if (typeof renderFlasher === 'function') {
                                renderFlasher('success', 'Success', data.message);
                            } else {
                                toastr.success("", data.message, MESSAGE_SUCCESS);
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed to cancel Flight ";
                        if (typeof renderFlasher === 'function') {
                            renderFlasher('error', 'Error', errorMessage);
                        } else {
                            toastr.error("Error", errorMessage, MESSAGE_ERROR);
                        }
                    }
                });
            });
            //Cancel Flight End

            $(document).on('click', '#auto_create_entry_main', function(e) {
                e.preventDefault();
                $(this).attr('disabled', true);
                $(this).html('Adding...');
                let message = $("#message_main").val();

                if (message) {
                    // message = "CRF\n"+message;
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('manual_entry') }}",
                        data: {
                            message: message,
                            user_email: "{{ auth()->user()->email }}"
                        },
                        success: function(data) {
                            if (typeof renderFlasher === 'function') {
                                renderFlasher('success', 'Success', "Manual  Entry Added !");
                            } else {
                                toastr.success("", "Manual  Entry Added !", "");
                            }
                            var selected_date = $(".dateFilter").val();
                            // var startDate = timeline.start;
                            // var day = startDate.getDate();
                            // var month = startDate.toLocaleString('default', {
                            //     month: 'short'
                            // });
                            // var year = startDate.getFullYear().toString().substr(-2);
                            // var selected_date = day + ' ' + month + ' ' + year;
                            customMethod(selected_date)
                            // my_method(selected_date);
                            $("#addNewFlightModalMain").modal('hide');
                        }
                    });
                } else {
                    if (typeof renderFlasher === 'function') {
                        renderFlasher('error', 'Failed', "Please provide Message!");
                    } else {
                        toastr.error("", "Please provide Message!", "");
                    }
                }
                $(this).removeAttr('disabled');
                $(this).html('Submit');
            });

            $(document).on('submit','#manualCreatedFormMain',function(e){
                e.preventDefault();
                $(".manualCreatedMainSubmitBtn").attr('disabled', true);
                $(".manualCreatedMainSubmitBtn").text('Please wait...');
                var form_fields = $(this).serializeArray();
                var airline_id = $("#airline_id_main").val()??'';

                var flight_number_id = $("#flight_number_id_main").val()??'';

                var flight_number = $("#flight_number_main").val()??'';
                var departure_airport_id = $("#departure_airport_id_main").val()??'';
                var arrival_airport_id = $("#arrival_airport_id_main").val()??'';

                var flight_datetime = $("#flight_datetime_main").val();
                var aircraft_type_id = $("#aircraft_type_id_main").val();
                var std = $("#std_main").val();
                var sta = $("#sta_main").val();

                let flag = true;
                if(airline_id == "") {
                    $("#error_airline_id_main").text("Airline is required.");
                    flag = false;
                } else {
                    $("#error_airline_id_main").text("");
                }

                // $.each(form_fields, function(index, field) {
                //     var f_name = field.name;
                //     var f_value = field.value;
                //     if ($("#" + f_name).hasClass('required') && f_value == '') {
                //         flag = false;
                //         $("#error_" + f_name).html(f_name + " is required.");
                //     } else {
                //         $("#error_" + f_name).html("");
                //     }
                // });

                if(flight_number_id == ""){
                    if(flight_number == ""){
                        $("#error_flight_number_id_main").text("Flight no is required.");
                        flag = false;
                    }
                } else {
                    $("#error_flight_number_id_main").text("");
                }

                if(flight_datetime == "") {
                    $("#error_flight_datetime_main").text("Date is required.");
                    flag = false;
                } else {
                    $("#error_flight_datetime_main").text("");
                }

                if(std == "") {
                    $("#error_std_main").text("STD is required.");
                    flag = false;
                } else {
                    $("#error_std_main").text("");
                }

                if(sta == "") {
                    $("#error_sta_main").text("STA is required.");
                    flag = false;
                } else {
                    $("#error_sta_main").text("");
                }

                if (flag) {
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('flight-watch.addFlightFromPopup') }}",
                        data: form_fields,
                        success: function(data) {
                            if (data.status == false) {
                                if (data.error_code == "error_exception") {
                                    if (typeof renderFlasher === 'function') {
                                        renderFlasher('error', 'Failed', data.message);
                                    } else {
                                        toastr.error("", data.message, "");
                                    }
                                } else {
                                    $("#error_" + data.error_code).html(data.message);
                                }
                            } else {
                                $("#addNewFlightModalMain").modal('hide');
                                $("#manualCreatedFormMain")[0].reset();
                                customMethod(flight_datetime)
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('success', 'Success', data.message);
                                } else {
                                    toastr.success("", data.message, "");
                                }
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr
                                .responseJSON.message : "Failed to add Flight No ";
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('error', 'Failed', errorMessage);
                                } else {
                                    toastr.error("", errorMessage, "");
                                }
                        }
                    });
                }
                $(".manualCreatedMainSubmitBtn").removeAttr('disabled');
                $(".manualCreatedMainSubmitBtn").text('Submit');
            });

            $(document).on('click','#showAddFlightFieldsBtn',function(){
                $('.addFlightNumberFields').toggleClass('showAddFlightFields');
            });

            $(document).on('change','#flight_number_id_main,#flight_datetime_main',function(){

                var flight_number_id = $("#flight_number_id_main").val()??'';

                var flight_number = $("#flight_number_main").val()??'';
                var departure_airport_id = $("#departure_airport_id_main").val()??'';
                var arrival_airport_id = $("#arrival_airport_id_main").val()??'';

                var flight_datetime = $("#flight_datetime_main").val();
                if(flight_number_id != "" && flight_datetime != ""){
                    $(".manualCreatedMainSubmitBtn").attr('disabled', true);
                    $(".manualCreatedMainSubmitBtn").text('Please wait...');
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('flight-watch.flightExist') }}",
                        data: {
                            flight_number_id: flight_number_id,
                            flight_datetime: flight_datetime
                        },
                        success: function(response) {
                            if(response != 0){
                                $(".manualCreatedMainSubmitBtn").text('Stop');
                                $(".manualCreatedMainSubmitBtn").attr('disabled', true);
                                $("#flightAlreadyExistMain").text(response)
                            } else {
                                $("#flightAlreadyExistMain").text("");
                                $(".manualCreatedMainSubmitBtn").removeAttr('disabled');
                                $(".manualCreatedMainSubmitBtn").text('Submit');
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr
                                .responseJSON.message : "Failed to add Flight No ";
                            if (typeof renderFlasher === 'function') {
                                renderFlasher('error', 'Error', errorMessage);
                            } else {
                                toastr.error("Error", errorMessage, MESSAGE_ERROR);
                            }
                        }
                    });
                }
            });

            $(document).on('change','#e_flight_number_id_main,#e_flight_datetime_main',function(){

                var flight_number_id = $("#e_flight_number_id_main").val()??'';
                var flight_id = $("#e_flight_id_main").val()??'';
                // var flight_number = $("#flight_number_main").val()??'';
                // var departure_airport_id = $("#departure_airport_id_main").val()??'';
                // var arrival_airport_id = $("#arrival_airport_id_main").val()??'';

                var flight_datetime = $("#e_flight_datetime_main").val();
                if(flight_number_id != "" && flight_datetime != ""){
                    $(".editFlightPopupFormBtn").attr('disabled', true);
                    $(".editFlightPopupFormBtn").text('Please wait...');
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('flight-watch.flightExist') }}",
                        data: {
                            flight_id: flight_id,
                            flight_number_id: flight_number_id,
                            flight_datetime: flight_datetime
                        },
                        success: function(response) {
                            if(response != 0){
                                $(".editFlightPopupFormBtn").text('Stop');
                                $(".editFlightPopupFormBtn").attr('disabled', true);
                                $("#editFlightAlreadyExistMain").text(response)
                            } else {
                                $("#editFlightAlreadyExistMain").text("");
                                $(".editFlightPopupFormBtn").removeAttr('disabled');
                                $(".editFlightPopupFormBtn").text('Submit');
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr
                                .responseJSON.message : "Failed to update Flight No ";
                            if (typeof renderFlasher === 'function') {
                                renderFlasher('error', 'Error', errorMessage);
                            } else {
                                toastr.error("Error", errorMessage, MESSAGE_ERROR);
                            }
                        }
                    });
                }
            });

            $(document).on('submit','#editFlightPopupForm',function(e){
                e.preventDefault();
                $(".editFlightPopupFormBtn").attr('disabled', true);
                $(".editFlightPopupFormBtn").text('Please wait...');

                var form_fields = $(this).serializeArray();
                var airline_id = $("#e_airline_id_main").val()??'';
                var flight_number_id = $("#e_flight_number_id_main").val()??'';

                // var flight_number = $("#flight_number_main").val()??'';
                // var departure_airport_id = $("#departure_airport_id_main").val()??'';
                // var arrival_airport_id = $("#arrival_airport_id_main").val()??'';

                var flight_datetime = $("#e_flight_datetime_main").val()??'';
                var aircraft_type_id = $("#e_aircraft_type_id_main").val()??'';
                var std = $("#e_std_main").val()??'';
                var sta = $("#e_sta_main").val()??'';

                let flag = true;
                if(airline_id == "") {
                    $("#error_e_airline_id_main").text("Airline is required.");
                    flag = false;
                } else {
                    $("#error_e_airline_id_main").text("");
                }

                if(flight_number_id == ""){
                    // if(flight_number == ""){
                    // }
                    $("#error_e_flight_number_id_main").text("Flight no is required.");
                    flag = false;
                } else {
                    $("#error_e_flight_number_id_main").text("");
                }

                if(flight_datetime == "") {
                    $("#error_e_flight_datetime_main").text("Date is required.");
                    flag = false;
                } else {
                    $("#error_e_flight_datetime_main").text("");
                }

                if(std == "") {
                    $("#error_e_std_main").text("STD is required.");
                    flag = false;
                } else {
                    $("#error_e_std_main").text("");
                }

                if(sta == "") {
                    $("#error_e_sta_main").text("STA is required.");
                    flag = false;
                } else {
                    $("#error_e_sta_main").text("");
                }

                if (flag) {
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('flight-watch.updateFlightPopupForm') }}",
                        data: form_fields,
                        success: function(data) {
                            if (data.status == false) {
                                if (data.error_code == "error_exception") {
                                    if (typeof renderFlasher === 'function') {
                                        renderFlasher('error', 'Failed', data.message);
                                    } else {
                                        toastr.error("", data.message, "");
                                    }
                                } else {
                                    $("#error_" + data.error_code).html(data.message);
                                }
                            } else {
                                $("#editFlightPopupFormModal").modal('hide');
                                $("#editFlightPopupForm")[0].reset();
                                customMethod(flight_datetime)
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('success', 'Success', data.message);
                                } else {
                                    toastr.success("", data.message, "");
                                }
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr
                                .responseJSON.message : "Failed to add Flight No ";
                            if (typeof renderFlasher === 'function') {
                                renderFlasher('error', 'Failed', errorMessage);
                            } else {
                                toastr.error("", errorMessage, "");
                            }
                        }
                    });
                }
                $(".manualCreatedMainSubmitBtn").removeAttr('disabled');
                $(".manualCreatedMainSubmitBtn").text('Submit');
            });

            $(document).on('change','#airline_id_main,#e_airline_id_main',function(){
                var airline_id = $(this).val();
                $.ajax({
                    url: "{{route('flight-watch.airlineFilterChange')}}",
                    method: 'GET',
                    data: {
                        'airline_id': airline_id
                    },
                    success: function(response) {
                        var flight_number = $('#flight_number_id_main');
                        flight_number.empty();
                        flight_number.append(response.flight_number_options);

                        var e_flight_number = $('#e_flight_number_id_main');
                        e_flight_number.empty();
                        e_flight_number.append(response.flight_number_options);

                        var aircraft_type = $('#aircraft_type_id_main');
                        aircraft_type.empty();
                        aircraft_type.append(response.aircraft_type_options);

                        var e_aircraft_type = $('#e_aircraft_type_id_main');
                        e_aircraft_type.empty();
                        e_aircraft_type.append(response.aircraft_type_options);


                        var aircraft_reg = $('#aircraft_id_main');
                        aircraft_reg.empty();
                        aircraft_reg.append(response.aircraft_reg_options);

                        var e_aircraft_reg = $('#e_aircraft_id_main');
                        e_aircraft_reg.empty();
                        e_aircraft_reg.append(response.aircraft_reg_options);

                        // $('#manualCreatedFormMain [data-control="select2"]').select2({ dropdownParent: "#addNewFlightModalMain" });

                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed";
                        toastr.error("", errorMessage, "");
                    }
                });
            });


        });
    </script>
    @endpush
</x-fullscreen-layout>
