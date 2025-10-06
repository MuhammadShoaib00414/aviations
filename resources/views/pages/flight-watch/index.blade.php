<x-fullscreen-layout>
    @section('title')
        Flight Watch
    @endsection
    @section('breadcrumbs')
        {{ Breadcrumbs::render('flight-watch') }}
    @endsection
    @push('styles')
    <link rel="stylesheet" href="{{ asset('assets/js/custom/staff-timeline/timeline.css') }}">

    <style>
    ul#select2-p_inbound_flight_id_main-results .select2-results__option--selected,ul#select2-p_outbound_flight_id-results .select2-results__option--selected,ul#select2-up_inbound_flight_id_main-results .select2-results__option--selected,ul#select2-up_outbound_flight_id-results .select2-results__option--selected{background:#90ee90}#all_flights1_filter,#arrival_all_filter,#departure_all_filter,#flightMessages_filter,#loader,.buttons-copy,.buttons-csv,.buttons-excel,.buttons-pdf,ul#select2-p_inbound_flight_id_main-results .select2-results__option--selected:after,ul#select2-p_outbound_flight_id-results .select2-results__option--selected:after,ul#select2-up_inbound_flight_id_main-results .select2-results__option--selected:after,ul#select2-up_outbound_flight_id-results .select2-results__option--selected:after{display:none}.ldm-body,.pnl-body{background-color:#fff9cf;min-height:100px;font-size:.8rem}#input_date{width:135px}.timeline-event.timeline-event-range.ui-widget.ui-state-default{min-width:auto!important}.timeline-event.timeline-event-range{border-radius:5px!important}.form-select{--bs-form-select-bg-img:none!important}.select2-container--bootstrap5 .select2-dropdown .select2-results__option{padding:.25rem .5rem!important}.select2-container--bootstrap5 .select2-selection__clear{right:.5rem!important}.select2-container--bootstrap5 .select2-dropdown .select2-results__option.select2-results__option--selected:after{right:.75rem!important}.user-label{font-size:.8rem!important;line-height:2px}.greenBtn,.lightBlueBtn,.redBtn,.yellowBtn{color:var(--bs-primary-inverse)!important;padding:2px 4px!important;border-radius:.2rem;font-size:.65rem!important}@media (min-width:992px){.w-lg-140px{width:138px}}.showAddFlightFields{display:flex!important}div#mergeFlightPopupModal .fade:not(.show){display:none!important;opacity:0}.cross-background::before{content:'';position:absolute;top:0;left:0;width:100%;height:100%;background-image:url('data:image/svg+xml,%3Csvg width="100%25" height="100%25" xmlns="http://www.w3.org/2000/svg"%3E%3Cline x1="0" y1="0" x2="100%25" y2="100%25" stroke="red" stroke-width="2" /%3E%3Cline x1="0" y1="100%25" x2="100%25" y2="0" stroke="red" stroke-width="2" /%3E%3C/svg%3E');pointer-events:none}.mh-21px{max-height:21px!important}.lightBlueBtn{background:#075aaa!important}.redBtn{background:#eb2226!important}.greenBtn{background:#0caf55!important}.yellowBtn{background:#f0a00b!important}.custom-spinner,.dataTables_wrapper .dataTables_scrollHead{background-color:#fff}.dataTables_wrapper .dataTables_scrollHeadInner{width:100%!important}.dataTables_scrollBody thead{visibility:collapse}.fade,.tab-pane{transition:none!important}.text-white{color:#ffff!important}.dtfh-floatingparenthead{top:0!important}#tabgeneral td,.airlineDetailsTable td,.tableStandard td{padding:3px 11px!important}#flightMessagesTab_1 tr{height:35px!important}.row_fixed.fixed{position:fixed!important;top:0!important;left:160px!important;z-index:100!important}.flight_number_box_left,.flight_number_box_right{width:30%!important;display:flex;place-items:center}.airline-option span,.airport-option span,.custom-spinner,.custom-spinner-dark{display:inline-block}.flight_number_box_left{justify-content:flex-start}.flight_number_box_right{justify-content:flex-end}.flight_number_box_center{width:40%!important}.airline-option,.airport-option{font-size:11px;font-weight:400 !important}.airline-option span.airline-option-iata{width:20px}.airline-option span.airline-option-icao{width:27px}span.airport-option-iata{width:26px}#timeline_range{color:#1b5088}#timeline_range option{color:#000}.custom-spinner{width:5px;height:5px;border-radius:50%;margin-bottom:1px}.custom-spinner-dark{width:0;height:0;border-left:6px solid transparent;border-right:6px solid transparent;border-bottom:8px solid #075aaa;margin-right:2px;position:relative;margin-top:-1px}.flight_number_box_center{display:flex;flex-direction:column;align-items:center;justify-content:space-between;height:100%}.flight_info_top{color:#fff;font-size:9px;font-weight:700}.flight_info_bottom{font-size:8px;font-weight:400}#loader{text-align:center;position:fixed;z-index:100000;height:100vh;width:100%;top:0;left:0}.stLoader{width:85px;padding:17px;aspect-ratio:1;border-radius:50%;background:#3378b9;--_m:conic-gradient(#0000 10%, #000),linear-gradient(#000 0 0) content-box;-webkit-mask:var(--_m);mask:var(--_m);-webkit-mask-composite:source-out;mask-composite:subtract;animation:1s linear infinite l3;margin:auto;position:relative;top:50%}@keyframes l3{to{transform:rotate(1turn)}}

    </style>

    <style>
/* .modal-content.popupHtmlContent {height: 500px;} */
    .w-26px { width: 26px;}
    #kt_tab_pane_22 .y-row{text-align: left !important}
    #kt_modal_scrollable_2 img.header-airline-logo {width: 7%;border: 1px solid #00000047;border-radius: 5px;}
    #kt_modal_scrollable_2 fieldset {display: none;}
    #kt_modal_scrollable_2 fieldset.show {display: block;}
    #kt_modal_scrollable_2 select:focus,
    #kt_modal_scrollable_2 input:focus {-moz-box-shadow: none !important;-webkit-box-shadow: none !important;box-shadow: none !important;border: 1px solid #2196F3 !important;outline-width: 0 !important;font-weight: 400;}
    #kt_modal_scrollable_2 button:focus {-moz-box-shadow: none !important;-webkit-box-shadow: none !important;box-shadow: none !important;outline-width: 0;}
    #kt_modal_scrollable_2 .tabs {margin: 0px 10px 6px 2px;cursor: pointer;background: #efefef6b;}
    #kt_modal_scrollable_2 .tabs:hover,
    #kt_modal_scrollable_2 .tabs.active {border-bottom: 1px solid #2196F3;}
    #kt_modal_scrollable_2 a:hover {text-decoration: none;color: #1565C0;}
    #kt_modal_scrollable_2 .box {margin-bottom: 10px;border-radius: 5px;padding: 10px;}
    #kt_modal_scrollable_2 .modal-backdrop {background-color: #64B5F6;}
    #kt_modal_scrollable_2 .line {background-color: #CFD8DC;height: 1px;width: 100%;}
    @media screen and (max-width: 768px) {
        #kt_modal_scrollable_2 .tabs h6 {font-size: 12px;}
    }
    #kt_modal_scrollable_2 .flight_color {display: inline-block;width: 20px;height: 20px;line-height: 20px;box-shadow: none !important;}
    #kt_modal_scrollable_2 div.timeline-frame div.available,
    #kt_modal_scrollable_2 .available {background: #3a3a3a;background: -webkit-linear-gradient(#3a3a3a, #949494);background: -o-linear-gradient(#3a3a3a, #949494);background: -moz-linear-gradient(#3a3a3a, #949494);background: linear-gradient(#3a3a3a, #949494);border-color: #000;border-width: 2px;box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);}
    #kt_modal_scrollable_2 div.timeline-frame div.on_time,
    #kt_modal_scrollable_2 .on_time {background: #003f00;background: -webkit-linear-gradient(#003f00, #007107);background: -o-linear-gradient(#003f00, #007107);background: -moz-linear-gradient(#003f00, #007107);background: linear-gradient(#003f00, #007107);border-color: #000;border-width: 2px;box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);}
    #kt_modal_scrollable_2 div.timeline-frame div.delayed,
    #kt_modal_scrollable_2 .delayed {background: #BC2423;background: -webkit-linear-gradient(#690007, #BC2423);background: -o-linear-gradient(#690007, #BC2423);background: -moz-linear-gradient(#690007, #BC2423);background: linear-gradient(#690007, #BC2423);border-color: #000;border-width: 2px;box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);}
    #kt_modal_scrollable_2 div.timeline-frame div.diversion,
    #kt_modal_scrollable_2 .diversion {background: #1fb4e0;background: -webkit-linear-gradient(#1fb4e0, #006a8a);background: -o-linear-gradient(#1fb4e0, #006a8a);background: -moz-linear-gradient(#1fb4e0, #006a8a);background: linear-gradient(#1fb4e0, #006a8a);border-color: #000 !important;border-width: 2px !important;box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);}
    #kt_modal_scrollable_2 div.timeline-frame div.created_by_email,
    #kt_modal_scrollable_2 .created_by_email {background: #0014ff;background: -webkit-linear-gradient(#0014ff, #005fd4);background: -o-linear-gradient(#0014ff, #005fd4);background: -moz-linear-gradient(#0014ff, #005fd4);background: linear-gradient(#0014ff, #005fd4);border-color: #000;border-width: 2px;box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);}
    #kt_modal_scrollable_2 div.timeline-frame div.edited_by_email,
    #kt_modal_scrollable_2 .edited_by_email {background: #563901;background: -webkit-linear-gradient(#563901, #9e8200);background: -o-linear-gradient(#563901, #9e8200);background: -moz-linear-gradient(#563901, #9e8200);background: linear-gradient(#563901, #9e8200);border-color: #000;border-width: 2px;box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);}
    #kt_modal_scrollable_2 div.timeline-frame div.edited,
    #kt_modal_scrollable_2 .edited {background: #c852c8;background: -webkit-linear-gradient(#81007f, #c852c8);background: -o-linear-gradient(#81007f, #c852c8);background: -moz-linear-gradient(#81007f, #c852c8);background: linear-gradient(#81007f, #c852c8);border-color: #000;border-width: 2px;box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);}
    #kt_modal_scrollable_2 div.timeline-frame div.manually_created,
    #kt_modal_scrollable_2 .manually_created {background: #ff6500;background: -webkit-linear-gradient(#e25d00, #ff6500);background: -o-linear-gradient(#e25d00, #ff6500);background: -moz-linear-gradient(#e25d00, #ff6500);background: linear-gradient(#e25d00, #ff6500);border-color: #000;border-width: 2px;box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);}
    #kt_modal_scrollable_2 div.timeline-frame div.et_delayed,
    #kt_modal_scrollable_2 .et_delayed {background: #934a00;background: -webkit-linear-gradient(#934a00, #b75d00);background: -o-linear-gradient(#934a00, #b75d00);background: -moz-linear-gradient(#934a00, #b75d00);background: linear-gradient(#934a00, #b75d00);border-color: #000;border-width: 2px;box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);}
    #kt_modal_scrollable_2 .modal {--bs-modal-width: 75%;}
    #kt_modal_scrollable_2 th.inbound,
    #kt_modal_scrollable_2 tr.inbound,
    #kt_modal_scrollable_2 span.inbound {background-color: #4494d2 !important;color: #ffffff;}
    #kt_modal_scrollable_2 .color-item {width: 10px;height: 10px;display: inline-block;}
    #kt_modal_scrollable_2 th.outbound,
    #kt_modal_scrollable_2 tr.outbound,
    #kt_modal_scrollable_2 span.outbound {background-color: #d38b9b !important;color: #ffffff;}
    #kt_modal_scrollable_2 th.outbound-inbound,
    #kt_modal_scrollable_2 tr.outbound-inbound,
    #kt_modal_scrollable_2 span.outbound-inbound {background-image: -webkit-linear-gradient(top, #D38B9B 0%, #4494D2 100%) !important;background-image: -o-linear-gradient(top, #D38B9B 0%, #4494D2 100%) !important;background-image: -webkit-gradient(linear, left top, left bottom, from(#D38B9B), to(#4494D2)) !important;background-image: linear-gradient(to bottom, #D38B9B 0%, #4494D2 100%) !important;background-repeat: repeat-x;color: #ffffff;}
    #kt_modal_scrollable_2 tr.inf,
    #kt_modal_scrollable_2 td.inf,
    #kt_modal_scrollable_2 th.inf,
    #kt_modal_scrollable_2 span.inf {background-color: #bb6800 !important;color: #fff !important;}
    #kt_modal_scrollable_2 .has-message {background-color: #00ff2d;color: #000;}
    #kt_modal_scrollable_2 table.pax-modal>tbody>tr>td {border-bottom: 1px solid #ffffff;padding-left: 5px;padding-right: 5px;margin: 0;vertical-align: baseline;background-color: #3380ff;color: #fff;height: 19px;}
    #kt_modal_scrollable_2 table.pax-modal {margin: 0;padding: 0;border-right: 1px solid #ffffff;vertical-align: baseline;width: 100%;}
    #kt_modal_scrollable_2 table.pax-modal>tbody>tr>td.data {background-color: #cdedff;color: #ff4b00 !important;}
    #kt_modal_scrollable_2 .fade:not(.show) {opacity: 0;display: none;}
    #kt_modal_scrollable_2 .table-striped>tbody>tr:nth-of-type(odd) {background-color: #f9f9f9;}
    #kt_modal_scrollable_2 span.label.font-sm.label-primary {color: #fff;background-color: #004dcc !important;border-color: #004dcc !important;}
    #kt_modal_scrollable_2 span.label.label-warning {color: #fff;background-color: #e27d00 !important;border-color: #e27d00 !important;}
    #kt_modal_scrollable_2 span.label.label-success {color: #fff;background-color: #0c9a1b !important;border-color: #0c9a1b !important;}
    #kt_modal_scrollable_2 .label {display: inline;padding: 0em 0.6em;font-size: 75%;font-weight: 700;line-height: 1;color: #fff;text-align: center;white-space: nowrap;vertical-align: baseline;border-radius: 0.25em;}
    #kt_modal_scrollable_2 .table-bordered,
    #kt_modal_scrollable_2 .table-bordered>tbody>tr>td,
    #kt_modal_scrollable_2 .table-bordered>tbody>tr>th,
    #kt_modal_scrollable_2 .table-bordered>tfoot>tr>td,
    #kt_modal_scrollable_2 .table-bordered>tfoot>tr>th,
    #kt_modal_scrollable_2 .table-bordered>thead>tr>td,
    #kt_modal_scrollable_2 .table-bordered>thead>tr>th {border: 1px solid #ddd;}
    #kt_modal_scrollable_2 .fc-border-separate thead tr,
    #kt_modal_scrollable_2 .table thead tr {background-color: #eee;background-image: -webkit-gradient(linear, 0 0, 0 100%, from(#f2f2f2), to(#fafafa));background-image: -webkit-linear-gradient(top, #f2f2f2 0, #fafafa 100%);background-image: -moz-linear-gradient(top, #f2f2f2 0, #fafafa 100%);background-image: -ms-linear-gradient(top, #f2f2f2 0, #fafafa 100%);background-image: -o-linear-gradient(top, #f2f2f2 0, #fafafa 100%);background-image: -linear-gradient(top, #f2f2f2 0, #fafafa 100%);font-size: 12px;}
    #kt_modal_scrollable_2 table.table>tbody>tr.sla-header>td {background-color: #dbffdc;}
    #kt_modal_scrollable_2 span.label.label-primary {color: #fff;background-color: #004dcc !important;border-color: #004dcc !important;}
    #kt_modal_scrollable_2 .margin-left-10 {margin-left: 10px !important;}
    #sodTable tr {
        background-color: white !important
    }
    #sodTable td {
        padding: 1px 11px !important;
    }
    #departure_all_wrapper .dt-buttons.btn-group.flex-wrap,
    #arrival_all_wrapper .dt-buttons.btn-group.flex-wrap,
    #all_flights1_wrapper .dt-buttons.btn-group.flex-wrap,
    #flightMessages_wrapper .dt-buttons.btn-group.flex-wrap {
        display: none;
    }
    .groupIataCode{display:inline-block; width:30px; text-align:left;color:#d93c3c;}
    .groupIcaoCode{display:inline-block; width:42px; text-align:left;color:#2e8b57;}
    .groupCodeSeparator{display:inline-block; width:5px; text-align:center;color:#2e8b57;}
    .select2-container .select2-selection--single .select2-selection__rendered {
    font-size: 11px !important;}
    .modal-dialog.modal-width-1000.modal-lg{max-width: 1000px !important;;margin:auto;margin-top:25px;}
    .w-72px{width: 72px;}
    .timezone-sb{width:80px;}

    #flightDataApiResponsesModal .modal-dialog {
      max-width: 800px; /* tum already use kar rahe ho */
      margin: 1.75rem auto;
    }

    #flightDataApiResponsesModal .modal-body {
      max-height: 75vh;   /* Limit modal height */
      overflow-y: auto;   /* Enable scroll inside modal */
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
    <div class="modal fade" id="addNewFlightModalMain" data-bs-backdrop="false" data-bs-keyboard="true" style="z-index: 9999;">
        <div class="modal-dialog modal-width-1000 modal-lg mobileModal" role="document">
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
    
    <script>
        var currentAjaxRequests = [];
        function clearAjaxRequests() {
            if ($.fn.DataTable.isDataTable('#all_flights1')) {
                $('#all_flights1').DataTable().destroy();
            }
            if ($.fn.DataTable.isDataTable('#departure_all')) {
                $('#departure_all').DataTable().destroy();
            }
            if ($.fn.DataTable.isDataTable('#arrival_all')) {
                $('#arrival_all').DataTable().destroy();
            }

            currentAjaxRequests.forEach(req => req.abort());
            currentAjaxRequests = []; // Reset the array
        }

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

        $(document).ready(function(){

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

            function initTimePicker(){
                jQuery('.timePickerOnly').datetimepicker({
                    datepicker:false,
                    format:'H:i'
                });
            }

            initTimePicker();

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
                        $.when(
                            $.ajax({
                                url: "{{ url('/api/flight-watch/add-new-form-popup') }}",
                                method: "GET",
                                data: { flight_id: flightid }
                            }),

                            $.ajax({
                                url: "{{ url('/api/flight-watch/add-new-flight-selectors') }}",
                                method: "GET",
                                data: { flight_id: flightid }
                            })

                        ).done(function(formResponse, selectors) {
                            // formResponse[0] = pehli API ka response
                            // airlineAirportResponse[0] = dusri API ka response

                            // Set form
                            $("#addNewFlightFormBody").html(formResponse[0]);
                            $("#addNewFlightModalMain").modal("show");

                            // Initialize Select2
                            $('#manualCreatedFormMain [data-control="select2"]').select2({ dropdownParent: "#addNewFlightModalMain" });
                            $('#manualScheduleFormMain [data-control="select2"]').select2({ dropdownParent: "#addNewFlightModalMain" });

                            // Datepicker
                            $(".dmyDatepicker").datetimepicker({
                                format: "d-M-Y",
                                timepicker: false
                            });
                            initDateTimePicker();
                            initTimePicker();

                            let airline_id = selectors[0].airline_id;
                            
                            //Airlines
                                var mc_airline_id = $("#airline_id_main");
                                mc_airline_id.empty();

                                var airline_id_ms = $("#airline_id_ms");
                                airline_id_ms.empty();

                                $.each(selectors[0].airlines, function(index, airline) {
                                    var airlineOptionText = airline.icao + " | " + (airline.iata ? airline.iata : " ") + " | " + airline.name;

                                    mc_airline_id.append(
                                        $("<option>", {
                                            value: airline.id,
                                            text: airlineOptionText
                                        })
                                    );

                                    airline_id_ms.append(
                                        $("<option>", {
                                            value: airline.id,
                                            text: airlineOptionText
                                        })
                                    );
                                });

                                if (typeof airline_id !== "undefined" && airline_id !== "") {
                                    mc_airline_id.val(airline_id).trigger("change");
                                    airline_id_ms.val(airline_id).trigger("change");
                                }
                            //Airlines

                            //Airports 
                                var mc_departure_airport_id_main = $("#departure_airport_id_main");
                                mc_departure_airport_id_main.empty();
                                mc_departure_airport_id_main.append(
                                    $("<option>", { value: "", text: "Select" })
                                );

                                var departure_airport_id_ms = $("#departure_airport_id_ms");
                                departure_airport_id_ms.empty();
                                departure_airport_id_ms.append(
                                    $("<option>", { value: "", text: "Select" })
                                );

                                $.each(selectors[0].airports, function(index, airport) {
                                    var optionText = airport.icao_code + " " + airport.iata_code;

                                    mc_departure_airport_id_main.append(
                                        $("<option>", { value: airport.id, text: optionText })
                                    );

                                    departure_airport_id_ms.append(
                                        $("<option>", { value: airport.id, text: optionText })
                                    ); 
                                });

                                var mc_arrival_airport_id_main = $("#arrival_airport_id_main");
                                mc_arrival_airport_id_main.empty();
                                mc_arrival_airport_id_main.append(
                                    $("<option>", { value: "", text: "Select" })
                                );

                                var arrival_airport_id_ms = $("#arrival_airport_id_ms");
                                arrival_airport_id_ms.empty();
                                arrival_airport_id_ms.append(
                                    $("<option>", { value: "", text: "Select" })
                                );


                                $.each(selectors[0].airports, function(index, airport) {
                                    var optionText = airport.icao_code + " " + airport.iata_code;

                                    mc_arrival_airport_id_main.append(
                                        $("<option>", { value: airport.id, text: optionText })
                                    );

                                    arrival_airport_id_ms.append(
                                        $("<option>", { value: airport.id, text: optionText })
                                    );
                                });
                            //Airports 

                            //Flight Type
                                var svc_type_main = $("#svc_type_main");
                                svc_type_main.empty();
                                svc_type_main.append(
                                    $("<option>", { value: "", text: "Select" })
                                );

                                var svc_type_ms = $("#svc_type_ms");
                                svc_type_ms.empty();
                                svc_type_ms.append(
                                    $("<option>", { value: "", text: "Select" })
                                );

                                $.each(selectors[0].flight_types, function(index, flight_type) {
                                    svc_type_main.append(
                                        $("<option>", { value: flight_type.id, text: flight_type.code })
                                    );

                                    svc_type_ms.append(
                                        $("<option>", { value: flight_type.id, text: flight_type.code })
                                    );
                                });
                            //Flight Type

                        }).fail(function(xhr) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed to load data";
                            if (typeof renderFlasher === "function") {
                                renderFlasher("error", "Error", errorMessage);
                            } else {
                                toastr.error("", errorMessage, "");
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

            {{-- $(document).on('click','.context-menu-one', function(e){
                console.log('clicked', this);
            }) --}}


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
                            $("#removeFlightModalMainBody").html("");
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
                            $("#cancelFlightModalMainBody").html("");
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

            $(document).on("submit","#modalAutoScheduleForm",function(e){
                e.preventDefault();
                $("#auto_schedule_submit_btn").attr('disabled', true);
                $("#auto_schedule_submit_btn").text('Wait...');
                var auto_schedule = $("#auto_schedule_field").val();
                var timezone_as = $("#timezone_as").val();
                if(auto_schedule){
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('flight-watch.autoSchedule') }}",
                        data: {
                            auto_schedule: auto_schedule,
                            timezone_as: timezone_as,
                        },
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
                                $("#modalAutoScheduleForm")[0].reset();
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('success', 'Success', data.message);
                                } else {
                                    toastr.success("", data.message, "");
                                }
                            }
                            $("#auto_schedule_submit_btn").removeAttr("disabled");
                            $("#auto_schedule_submit_btn").text('Submit');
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
                            $("#auto_schedule_submit_btn").removeAttr("disabled");
                            $("#auto_schedule_submit_btn").text('Submit');
                        }
                    });
                } else {
                    if (typeof renderFlasher === 'function') {
                        renderFlasher('error', 'Failed', "Please provide flights!");
                    } else {
                        toastr.error("", "Please provide flights!", "");
                    }
                    $("#auto_schedule_submit_btn").removeAttr("disabled");
                    $("#auto_schedule_submit_btn").text('Submit');
                }
            });



            $(document).on('submit','#manualCreatedFormMain',function(e){
                e.preventDefault();
                

                let flag = true;
                
                let airline = $(this).find('select[name="airline_id_main"]').val();
                if (!airline){
                    renderFlasher('error', 'Failed', "Airline ir required.");
                    flag = false;
                    return false;
                } 

                let flightNo = $(this).find('select[name="flight_number_id_main"]').val();
                let timezone = $(this).find('select[name="timezone_mc"]').val();

                // flight number / airport check
                if (!flightNo) {
                    let newFlightNo = $(this).find('input[name="flight_number_main"]').val();
                    let depAir   = $(this).find('select[name="departure_airport_id_main"]').val();
                    let arrAir   = $(this).find('select[name="arrival_airport_id_main"]').val();
                    
                    if (!newFlightNo || !depAir || !arrAir) {
                        renderFlasher('error', 'Failed', "Either Flight Number OR New Flight Number, Departure & Arrival Airports are required.");
                        flag = false;

                        return false;
                    }
                }

                $(".mc-multiple-rows").each(function(rowIndex) {
                    let rowNum = rowIndex + 1; // row number (1-based)
                    
                    let errorMsg = "";

                    let flight_datetime = $(this).find('input[name="flight_datetime_main[]"]').val();
                    let std  = $(this).find('input[name="std_main[]"]').val();
                    let sta  = $(this).find('input[name="sta_main[]"]').val();


                    if (!flight_datetime)  errorMsg += "Date, ";
                    if (!std)   errorMsg += "STD, ";
                    if (!sta)   errorMsg += "STA, ";
                    
                    if(errorMsg != ""){
                        renderFlasher('error', 'Failed', "Rwo# "+rowNum+" "+errorMsg+" is required.");
                        flag = false;
                        return false;
                    }
                });

                if (flag) {
                    $(".manualCreatedMainSubmitBtn").attr('disabled', true);
                    $(".manualCreatedMainSubmitBtn").text('Please wait...');

                    var form_fields = $(this).serializeArray();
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
                                var selected_date = $(".dateFilter").val();
                                customMethod(selected_date)
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('success', 'Success', data.message);
                                } else {
                                    toastr.success("", data.message, "");
                                }
                            }

                            $(".manualCreatedMainSubmitBtn").removeAttr('disabled');
                            $(".manualCreatedMainSubmitBtn").text('Submit');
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

                            $(".manualCreatedMainSubmitBtn").removeAttr('disabled');
                            $(".manualCreatedMainSubmitBtn").text('Submit');
                        }
                    });
                }
                {{-- var form_fields = $(this).serializeArray();
                var airline_id = $("#airline_id_main").val()??'';

                var flight_number_id = $("#flight_number_id_main").val()??'';

                var flight_number = $("#flight_number_main").val()??'';
                var departure_airport_id = $("#departure_airport_id_main").val()??'';
                var arrival_airport_id = $("#arrival_airport_id_main").val()??'';

                //var flight_datetime = $("#flight_datetime_main").val();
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

                if(flight_number_id == ""){
                    if(flight_number == ""){
                        $("#error_flight_number_id_main").text("Flight no is required.");
                        flag = false;
                    }
                } else {
                    $("#error_flight_number_id_main").text("");
                }

                let flight_datetime = $("input[name='flight_datetime_main[]']").map(function(){ 
                    return $(this).val();
                }).get();

                if(flight_datetime.length === 0 || flight_datetime.some(v => v === "")) {
                    $("#error_flight_datetime_main").text("At least one Date is required.");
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
                                //customMethod(flight_datetime)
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
                } --}}
                
            });

            //Manual flight date multiple
            {{-- $(document).on("click", "#addMoreManualFCDate", function(e) {
                e.preventDefault();

                let newInput = `
                    <div class="d-flex mt-2">
                        <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker"
                               value="" name="flight_datetime_main[]" type="text" />
                        <a href="javascript:void(0);" style="width:25px;padding-left:2px;" class="removeManualFCDate button bg-transparent border-0 ms-1">
                            ❌
                        </a>
                    </div>`;
                
                $("#flight_datetime_main").closest(".d-flex").parent().append(newInput);

                $('.dmyDatepicker').datetimepicker({
                    format:'d-M-Y',
                    timepicker:false
                });
            });

            $(document).on("click",".removeManualFCDate",function(e){
                e.preventDefault();
                $(this).closest(".d-flex").remove();
            }); --}}

            $(document).on('click','#showAddFlightFieldsBtn',function(){
                $('.addFlightNumberFields').toggleClass('showAddFlightFields');
            });

            $(document).on('click','#showAddFlightFieldsBtn1',function(){
                $('.addFlightNumberFields1').toggleClass('showAddFlightFields');
            });

            $(document).on('change','.flight_datetime_main',function(){
                let self = $(this);

                var flight_number_id = $("#flight_number_id_main").val()??'';

                var flight_number = $("#flight_number_main").val()??'';
                var departure_airport_id = $("#departure_airport_id_main").val()??'';
                var arrival_airport_id = $("#arrival_airport_id_main").val()??'';

                var flight_datetime = self.val();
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
                            if(response != ""){
                                self.closest(".mc-multiple-rows").find('input[name="mc_flight_id[]"]').val(response.id)

                                self.closest(".mc-multiple-rows").find('input[name="std_main[]"]').val(response.scheduled_departure_time)
                                self.closest(".mc-multiple-rows").find('input[name="sta_main[]"]').val(response.scheduled_arrival_time)
                                
                                if(response.aircraft_type_id > 0){
                                    self.closest(".mc-multiple-rows")
                                        .find('select[name="aircraft_type_id_main[]"]')
                                        .val(response.aircraft_type_id)
                                        .trigger("change");
                                }

                                if(response.aircraft_id > 0){
                                    self.closest(".mc-multiple-rows")
                                        .find('select[name="aircraft_id_main[]"]')
                                        .val(response.aircraft_id)
                                        .trigger("change");
                                }

                                if(response.flight_type_id > 0){
                                    self.closest(".mc-multiple-rows")
                                        .find('select[name="svc_type_main[]"]')
                                        .val(response.flight_type_id)
                                        .trigger("change");
                                }
                            } else {
                                self.closest(".mc-multiple-rows").find('input[name="mc_flight_id[]"]').val("")

                                self.closest(".mc-multiple-rows").find('input[name="std_main[]"]').val("")
                                self.closest(".mc-multiple-rows").find('input[name="sta_main[]"]').val("")
                                
                                self.closest(".mc-multiple-rows")
                                    .find('select[name="aircraft_type_id_main[]"]')
                                    .val("")
                                    .trigger("change");

                                self.closest(".mc-multiple-rows")
                                    .find('select[name="aircraft_id_main[]"]')
                                    .val("")
                                    .trigger("change");
                            }
                            
                            $(".manualCreatedMainSubmitBtn").removeAttr('disabled');
                            $(".manualCreatedMainSubmitBtn").text('Submit');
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

            $(document).on('select2:select', '.period', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);

                if (selectedValue === "select-all") {
                    $select.find('option')
                        .not(':selected')
                        .not('[value="select-all"]')
                        .prop('selected', true);

                    $select.trigger('change');
                    $select.select2("close");
                }
            });

            $(document).on('change', ".period", function () {
                const $select = $(this);
                setPeriodLable($select)
            });

            function setPeriodLable(selector){

                const $select = selector;
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.val()?.length || 0;

                if (selectedOptions > 0) {
                    let selectedIds = $select.find('option:selected')
                        .map(function () {
                            if ($(this).val() !== "select-all") {
                                return $(this).text();
                            }
                        })
                        .get();

                    let customChoice = `
                        <li class="select2-selection__choice" style="padding:0px!important;background:none" title="${selectedIds.join(',')}">${selectedIds.join(',')}
                        </li>
                    `;

                    $select.next('.select2').find('ul.select2-selection__rendered').html(customChoice);
                } else {
                    // agar kuch select na ho to default empty dikhaye
                    $select.next('.select2').find('ul.select2-selection__rendered').html('');
                }
            };


            $(document).on('change','#airline_id_ms',function(){
                var airline_id = $(this).val();
                $.ajax({
                    url: "{{route('flight-watch.airlineFilterChange')}}",
                    method: 'GET',
                    data: {
                        'airline_id': airline_id
                    },
                    success: function(response) {
                        var flight_number = $('#flight_number_id_ms');
                        flight_number.empty();
                        flight_number.append(response.flight_number_options);

                        var aircraft_type = $('#aircraft_type_id_ms');
                        aircraft_type.empty();
                        aircraft_type.append(response.aircraft_type_options);

                        var aircraft_reg = $('#aircraft_id_ms');
                        aircraft_reg.empty();
                        aircraft_reg.append(response.aircraft_reg_options);
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed";
                        toastr.error("", errorMessage, "");
                    }
                });
            });


            function renumberPeriods() {
              // Sirf visible rows ko count karo (templates skip)
              $('.multiple-rows:visible').each(function (idx) {
                const $period = $(this).find('select.period').first();

                // id dupes avoid
                $period.removeAttr('id');

                // sequential 0,1,2...
                $period.attr({
                  name: `period[${idx}][]`,
                  id: `period_${idx}`
                });

                // matching label bhi update (agar for pehle se period_* tha)
                $(this).find('label[for]').filter(function () {
                  const f = $(this).attr('for') || '';
                  return f.startsWith('period_') || f === 'period';
                }).attr('for', `period_${idx}`);
              });
            }

            //Manual Create Begin
            $(document).on("click", "#addMoreMC", function () {
                let parentDiv = $(this).closest('.mc-multiple-rows');

                parentDiv.find('[data-control="select2"]').select2('destroy');

                let parentDivClone = parentDiv.clone();
                parentDivClone.find(".table-heading-conf").remove();
                parentDivClone.find('input').val('');
                parentDivClone.find('select').val('');
                parentDivClone.find('[id]').removeAttr('id');

                let newInput = `
                    <div class="d-flex mt-2">
                        <a href="javascript:void(0);" style="width:25px;padding-left:2px;" class="removeMoreMC button bg-transparent border-0 ms-1">
                            ❌
                        </a>
                    </div>`;
                parentDivClone.find(".addMoreMC").replaceWith(newInput);

                parentDiv.after(parentDivClone);



                parentDiv.find('[data-control="select2"]').select2({
                    dropdownParent: $("#addNewFlightModalMain")
                });

                parentDivClone.find('[data-control="select2"]').select2({
                    dropdownParent: $("#addNewFlightModalMain")
                });

                parentDivClone.find(".dmyDatepicker").datetimepicker({
                    format: "d-M-Y",
                    timepicker: false
                });

                initTimePicker();
            });

            $(document).on("click",".removeMoreMC",function(){
                $(this).closest('.mc-multiple-rows').remove();
            });
            //Manual Create End

            $(document).on("click", "#addMoreMS", function () {
                let parentDiv = $(this).closest('.multiple-rows');

                parentDiv.find('[data-control="select2"]').select2('destroy');

                let parentDivClone = parentDiv.clone();
                parentDivClone.find(".table-heading-conf").remove();
                parentDivClone.find('input').val('');
                parentDivClone.find('select').val('');
                parentDivClone.find('[id]').removeAttr('id');

                let newInput = `
                    <div class="d-flex mt-2">
                        <a href="javascript:void(0);" style="width:25px;padding-left:2px;" class="removeMoreMS button bg-transparent border-0 ms-1">
                            ❌
                        </a>
                    </div>`;
                parentDivClone.find(".addMoreMS").replaceWith(newInput);

                parentDiv.after(parentDivClone);



                parentDiv.find('[data-control="select2"]').select2({
                    dropdownParent: $("#addNewFlightModalMain")
                });

                parentDivClone.find('[data-control="select2"]').select2({
                    dropdownParent: $("#addNewFlightModalMain")
                });

                parentDivClone.find(".dmyDatepicker").datetimepicker({
                    format: "d-M-Y",
                    timepicker: false
                });

                let firstPeriodRow = $('.multiple-rows').first().find(".period");
                setPeriodLable(firstPeriodRow);
                renumberPeriods();
                

                initTimePicker();
            });

            $(document).on("click",".removeMoreMS",function(){
                $(this).closest('.multiple-rows').remove();
                renumberPeriods();
            });

            $(document).on("submit", "#manualScheduleFormMain", function(e) {
                e.preventDefault();

                let flag = true;
                
                let airline = $(this).find('select[name="airline_id_ms"]').val();
                if (!airline){
                    renderFlasher('error', 'Failed', "Airline ir required.");
                    flag = false;
                    return false;
                } 

                let flightNo = $(this).find('select[name="flight_number_id_ms"]').val();
                let timezone = $(this).find('select[name="timezone_ms"]').val();

                // flight number / airport check
                if (!flightNo) {
                    let newFlightNo = $(this).find('input[name="flight_number_ms"]').val();
                    let depAir   = $(this).find('select[name="departure_airport_id_ms"]').val();
                    let arrAir   = $(this).find('select[name="arrival_airport_id_ms"]').val();
                    
                    if (!newFlightNo || !depAir || !arrAir) {
                        renderFlasher('error', 'Failed', "Either Flight Number OR New Flight Number, Departure & Arrival Airports are required.");
                        flag = false;

                        return false;
                    }
                }
                
                $(".multiple-rows").each(function(rowIndex) {
                    let rowNum = rowIndex + 1; // row number (1-based)
                    
                    let errorMsg = "";

                    let from = $(this).find('input[name="from_ms[]"]').val();
                    let to   = $(this).find('input[name="to_ms[]"]').val();
                    let std  = $(this).find('input[name="std_ms[]"]').val();
                    let sta  = $(this).find('input[name="sta_ms[]"]').val();

                    if (!from)  errorMsg += "Start Date, ";
                    if (!to)    errorMsg += "End Date, ";
                    
                    let period = $(this).find('select.period').val();
                    if (!period || period.length === 0) {
                        errorMsg += "Days, ";
                    }

                    if (!std)   errorMsg += "STD, ";
                    if (!sta)   errorMsg += "STA, ";
                    
                    if(errorMsg != ""){
                        "Row " + rowNum + ": Either Flight Number OR both Departure & Arrival Airports are required"
                        renderFlasher('error', 'Failed', "Schedule# "+rowNum+" "+errorMsg+" is required.");
                        flag = false;
                        return false;
                    }
                });

                if(flag){
                    $(".manualScheduleSubmitBtn").attr('disabled', true);
                    $(".manualScheduleSubmitBtn").text('Please wait...');
                    let formData = $(this).serializeArray();
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('flight-watch.manualScheduleSubmit') }}",
                        data: formData,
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
                                $("#manualScheduleFormMain")[0].reset();
                                if (typeof renderFlasher === 'function') {
                                    renderFlasher('success', 'Success', data.message);
                                } else {
                                    toastr.success("", data.message, "");
                                }
                                $("#addNewFlightModalMain").modal('hide');
                                var selected_date = $(".dateFilter").val();
                                customMethod(selected_date)
                            }
                            $(".manualScheduleSubmitBtn").removeAttr('disabled');
                            $(".manualScheduleSubmitBtn").text('Submit');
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
                            $(".manualScheduleSubmitBtn").removeAttr('disabled');
                            $(".manualScheduleSubmitBtn").text('Submit');
                        }
                    });
                }
            });

        });
    </script>
    @endpush
</x-fullscreen-layout>
