<x-fullscreen-layout>
    @section('title')
        Staff Planning
    @endsection
    @push('styles')
        <style>
            .ldm-body {
                background-color: #FFF9CF;
                min-height: 100px;
                font-size: 0.8rem;
            }

            .pnl-body {
                background-color: #FFF9CF;
                min-height: 100px;
                font-size: 0.8rem;
            }

            #input_date {
                width: 135px;
            }

            #flightMessages_filter {
                display: none;
            }

            .buttons-csv {
                display: none;
            }

            .buttons-excel {
                display: none;
            }

            .buttons-pdf {
                display: none;
            }

            .buttons-copy {
                display: none;
            }

            #departure_all_filter {
                display: none;
            }

            #arrival_all_filter {
                display: none;
            }

            #all_flights1_filter {
                display: none;
            }

            .timeline-event.timeline-event-range.ui-widget.ui-state-default {
                min-width: 38px !important;
                font-family: sans-serif;
            }

            .timeline-event.timeline-event-range {
                border-radius: 5px !important;
            }

            .form-select {
                --bs-form-select-bg-img: none !important;
            }

            .select2-container--bootstrap5 .select2-dropdown .select2-results__option {
                padding: 0.25rem 0.5rem !important;
            }

            .select2-container--bootstrap5 .select2-selection__clear {
                right: 0.5rem !important;
            }

            .select2-container--bootstrap5 .select2-dropdown .select2-results__option.select2-results__option--selected:after {
                right: 0.75rem !important;
            }

            .user-label {
                font-size: 0.8rem !important;
                line-height: 2px;
            }

            @media (min-width: 992px) {
                .w-lg-140px {
                    width: 138px;
                }
            }

            .showAddFlightFields {
                display: flex !important;
            }

            table.dataTable tbody td.td-alignment {
                text-align: center;
                vertical-align: middle;
                padding: 0;
            }

            .td-flt-no {
                width: 35px;
                margin: 0 auto;
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
            }

            .td-ac_registration {
                width: 85px;
                margin: 0 auto;
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
            }

            .td-adep {
                width: 25px;
                margin: 0 auto;
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
            }

            .td-STD {
                width: 45px;
                margin: 0 auto;
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
            }

            .td-dep_time {
                width: 75px;
                margin: 0 auto;
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
            }

            .td-gate {
                width: 25px;
                margin: 0 auto;
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
            }

            .td-pax_string {
                width: 80px;
                margin: 0 auto;
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
            }

            .td-pax_total {
                width: 55px;
                margin: 0 auto;
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
            }

            .td-flight_delays {
                width: 60px;
                margin: 0 auto;
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
            }

            .td-delayTime {
                width: 30px;
                margin: 0 auto;
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
            }

            .td-ades {
                width: 25px;
                margin: 0 auto;
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
            }

            .td-arr_time {
                width: 75px;
                margin: 0 auto;
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
            }

            div#mergeFlightPopupModal .fade:not(.show) {
                display: none !important;
                opacity: 0;
            }

            ul#select2-p_outbound_flight_id-results .select2-results__option--selected:after {
                display: none;
            }

            ul#select2-p_outbound_flight_id-results .select2-results__option--selected {
                background: lightgreen;
            }

            ul#select2-p_inbound_flight_id_main-results .select2-results__option--selected:after {
                display: none;
            }

            ul#select2-p_inbound_flight_id_main-results .select2-results__option--selected {
                background: lightgreen;
            }

            ul#select2-up_outbound_flight_id-results .select2-results__option--selected:after {
                display: none;
            }

            ul#select2-up_outbound_flight_id-results .select2-results__option--selected {
                background: lightgreen;
            }

            ul#select2-up_inbound_flight_id_main-results .select2-results__option--selected:after {
                display: none;
            }

            ul#select2-up_inbound_flight_id_main-results .select2-results__option--selected {
                background: lightgreen;
            }

            .cross-background::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-image: url('data:image/svg+xml,%3Csvg width="100%25" height="100%25" xmlns="http://www.w3.org/2000/svg"%3E%3Cline x1="0" y1="0" x2="100%25" y2="100%25" stroke="red" stroke-width="2" /%3E%3Cline x1="0" y1="100%25" x2="100%25" y2="0" stroke="red" stroke-width="2" /%3E%3C/svg%3E');
                pointer-events: none;
            }

            .mh-21px {
                max-height: 21px !important;
            }

            .lightBlueBtn {
                background: #075aaa !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 0.65rem !important;
            }

            .redBtn {
                background: #eb2226 !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 0.65rem !important;
            }

            .greenBtn {
                background: rgb(12, 175, 85) !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                font-size: 0.65rem !important;
            }

            .yellowBtn {
                background: rgb(240, 160, 11) !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 0.65rem !important;
            }

            .dataTables_wrapper .dataTables_scrollHeadInner {
                width: 100% !important;
            }

            .dataTables_wrapper .dataTables_scrollHead {
                background-color: #fff;
            }

            .dataTables_scrollBody thead {
                visibility: collapse;
            }

            .tab-pane {
                transition: none !important;
            }

            .fade {
                transition: none !important;
            }

            .text-white {
                color: #ffff !important
            }

            /*span.select2-dropdown.select2-dropdown--below {width: 160px !important;}*/
            .airline-option,
            .airport-option {
                font-size: 11px;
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

            .modal-dialog {
                min-width: 700px;
            }

            .w-110px {
                width: 110px;
            }

            .w-130px {
                width: 130px;
            }

            .modal-dialog-centered {
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .width-i {
                width: inherit;
            }

            .select2-container--bootstrap5 .select2-selection--multiple:not(.form-select-sm):not(.form-select-lg) .select2-search__field {
                height: 11px !important;
            }

            .h-15 {
                height: 15px !important;
            }

            .display-n {
                display: none !important;
            }

            .IconCircle {
                border: 1px solid white;
                border-radius: 50%;
                display: flex;
                justify-content: center;
                align-items: center;
                width: 14px;
                height: 13px;
                padding-top: 2px;
            }

            .current-date2 {
                background-color: #016064d6 !important;
                border-radius: 5px !important;
                border: 1px solid #016064d6 !important;
            }

            .current-date2 a {
                color: #fff !important;
            }

            .oceanBg {
                background: #016064d6 !important
            }

            #loader {
                text-align: center;
                position: fixed;
                z-index: 100000;
                height: 100vh;
                width: 100%;
                top: 0px;
                left: 0;
                display: none;
            }

            .w-190 {
                width: 190px;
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

            .w-95 {
                width: 95%;
            }

            .Width60 .modal-dialog {
                min-width: 500px !important;
            }

            .Width900 .modal-dialog {
                min-width: 900px !important;
            }

            .blueShade2 {
                background-color: #0089c0
            }

            .blueShade3 {
                background-color: #006790
            }

            .blueShade4 {
                background-color: #02435f
            }

            .bg-none {
                background: none !important;
                border: none !important;
            }

            .flightStandard.dep:hover {
                background-color: #f0f0f01a;
                border: 1px solid #57575700;
                cursor: pointer;
            }

            .bg-info-block:hover {
                background-color: #d0e9ff !important;
                border-color: #3399ff !important;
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
                    @include('pages.staff-sequence.timeline')
                </div>
            </div>
        </div>
    </div>

    @can('Staff Watch Create')
        <!-- Add new flight modal Begin -->

        <div class="modal fade viewModal" id="viewModal" data-bs-backdrop="false" data-bs-keyboard="true" aria-modal="true">
            <div class=" modal-dialog" id="dialog" role="document">
                <div class="modal-content bg-light modal-dialog-centered">
                    <div class="modal-header width-i darkbluebg text-white py-0 px-2">
                        <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            <span id="heading"></span>
                        </h5>

                        <button type="button"
                            class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>

                    <div class="modal-body py-4 viewModalBody" id="viewModalBody" style="width: 100%">

                    </div>

                </div>
            </div>
        </div>

        <div class="modal fade viewStaffModalMain" id="viewStaffModalMain" data-bs-backdrop="false" data-bs-keyboard="true"
            aria-modal="true">
            <div class=" modal-dialog" role="document">
                <div class="modal-content bg-light modal-dialog-centered">
                    <div class="modal-header width-i darkbluebg text-white py-0 px-2">
                        <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            <span id="heading">Service Level Agreement</span>
                        </h5>

                        <button type="button"
                            class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>

                    <div class="modal-body py-4 viewStafffFormBody" id="viewStafffFormBody" style="width: 100%">

                    </div>

                </div>
            </div>
        </div>
    @endcan
    <!-- Add new flight modal End -->
    @push('scripts')
        <script>
            function extractFlightID(inputString) {
                const regex = /flight-(\d+)/;
                const match = inputString.match(regex);
                return match ? match[1] : null;
            }

            $formSubmitted = false;
            $(function() {
                $('.dmyDatepicker').datetimepicker({
                    format: 'd-M-Y',
                    timepicker: false
                });
                $(document).on('click', '.datetimepicker-view', function() {
                    var sl = $(this);
                    sl.css('display', 'none');
                    sl.addClass("active");
                    sl.parent().find('.datetimepicker-input').attr('type', 'text');
                    sl.parent().find('.datetimepicker-input').addClass("active");
                    sl.closest('.input-group').find('.datetimepicker-input').datetimepicker("show");
                });

                function initDateTimePicker() {
                    $(".datetimepicker-input").datetimepicker({
                        format: 'Y-m-d H:i',
                        step: 5,
                        closeOnDateSelect: true,
                        onChangeDateTime: function(ct, $i) {
                            var formattedDate = moment(ct).format("DD H:mm");
                            if (formattedDate !== "Invalid date") {
                                $(this).parent().find('.datetimepicker-view.active').focus().html(
                                    formattedDate).blur();
                            }
                            $(this).parent().find('.datetimepicker-view.active').css({
                                'display': 'flex',
                                'align-items': 'center'
                            });
                            $(this).parent().find('.datetimepicker-view.active').removeClass('active');
                            $(this).parent().find('.datetimepicker-input.active').attr('type', 'hidden');
                        }
                    });
                }

                initDateTimePicker();

                function formatDateToUTC(date) {
                    const monthNames = ["JAN", "FEB", "MAR", "APR", "MAY", "JUN", "JUL", "AUG", "SEP", "OCT", "NOV",
                        "DEC"
                    ];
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

            })

            document.addEventListener('DOMContentLoaded', function() {
                // Function to copy time
                function copyTime(sourceClass, targetClass, _this) {
                    var sourceElement = _this.closest('.sla-info').querySelector(`#${sourceClass}`);
                    var targetElement = _this.closest('.sla-info').querySelector(`#${targetClass}`);
                    if (sourceElement && targetElement) {
                        var sourceValue = sourceElement.value;
                        if (sourceValue) {
                            targetElement.value = sourceValue;
                            console.log(`${targetClass} value set to: ${sourceValue}`);
                        } else {
                            console.log(`${sourceClass} is empty, nothing to copy`);
                        }
                    } else {
                        console.log(`Source or target element not found`);
                    }
                }

                // Event delegation for cloning and newly added elements
                document.addEventListener('click', function(e) {
                    if (e.target.classList.contains('copy_sla_start_time')) {
                        // Copy SLA Start Time to PLN Start Time
                        copyTime('start_time_sla', 'start_time_pln', e.target);
                    }

                    if (e.target.classList.contains('copy_sla_release_time')) {
                        // Copy SLA Release Time to PLN Release Time
                        copyTime('release_time_sla', 'release_time_pln', e.target);
                    }

                    if (e.target.classList.contains('copy_act_start_time')) {
                        // Copy PLN Start Time to ACT Start Time
                        copyTime('start_time_pln', 'start_time_act', e.target);
                    }

                    if (e.target.classList.contains('copy_act_release_time')) {
                        // Copy PLN Release Time to ACT Release Time
                        copyTime('release_time_pln', 'release_time_act', e.target);
                    }
                });
            });


            $.contextMenu({
                selector: '.context-menu-one',
                build: function($triggerElement, e) {
                    const isBreak = $triggerElement.attr('data-is_break') === "1";
                    const isEvent = $triggerElement.attr('data-is_event') == "1";
                    const isTerminal = $triggerElement.attr('data-is_terminal') === "1";
                    const isTraining = $triggerElement.attr('data-is_training') === "1";
                    const isDuplicate = $triggerElement.attr('data-is_duplicate') === "1";
                    const shift_type = $triggerElement.attr('data-shift_type') === "1";

                    let items;
                    if (shift_type) {
                        // Only show Remove Duty when shift_type is 1
                        items = {
                            "remove": {
                                name: "Remove Duty",
                                icon: "delete"
                            }
                            // "Change Shift": {
                            //     name: "Change Shift",
                            //     icon: "exchange"
                            // }
                        };
                    } else {
                        items = {
                            ...(!isBreak && !isTerminal ? {
                                "view": {
                                    name: "View All SLA",
                                    icon: "paste"
                                }
                            } : {}),
                            ...(!isTraining && !isBreak && !isTerminal ? {
                                "duplicate": {
                                    name: "Add New SLA",
                                    icon: "add"
                                },
                            } : {}),

                            ...(!isTraining && !isBreak && !isTerminal ? {
                                "training": {
                                    name: "Add Training SLA",
                                    icon: "add"
                                },
                            } : {}),
                            ...(isDuplicate || isTraining ? {
                                "remove-sla" : {
                                    name: "Remove SLA",
                                    icon: "delete",
                                }
                            } : {}),
                            ...(isBreak ? {
                                "remove_break": {
                                    name: "Remove Break",
                                    icon: "delete"
                                }
                            } : {
                                ...(!isTerminal ? {
                                    "break": {
                                        name: "Add Break",
                                        icon: "add"
                                    }
                                } : {})
                            }),

                            ...(isTerminal ? {
                                "remove_terminal": {
                                    name: "Remove Terminal",
                                    icon: "delete"
                                }
                            } : {
                                ...(!isBreak ? {
                                    "terminal": {
                                        name: "Add Terminal Gap",
                                        icon: "add"
                                    }
                                } : {})
                            }),

                            ...(!isBreak && !isTerminal ? {
                                "swap": {
                                    name: "Swap Row",
                                    icon: "add"
                                }
                            } : {}),
                            ...(!isBreak && !isTerminal ? {
                                "add": {
                                    name: "Add New",
                                    icon: "paste"
                                }
                            } : {}),
                            ...(!isBreak && !isTerminal ? {
                                "cut": {
                                    name: "Cut",
                                    icon: "copy"
                                }
                            } : {}),
                            ...(!isBreak && !isTerminal ? {
                                "clear": {
                                    name: "Clear",
                                    icon: "copy"
                                }
                            } : {}),
                            ...(!isBreak && !isTerminal ? {
                                "paste": {
                                    name: "Paste",
                                    icon: "copy"
                                }
                            } : {})
                        }
                    };

                    if (isEvent) {
                        return;
                    }


                    return {
                        callback: function(key, opt, e) {

                            let dataEleme = opt.$trigger
                            let employeeId = opt.$trigger.attr('data-employee_id');
                            let sequencesId = opt.$trigger.attr('data-staff_sequences');
                            let airline_id = opt.$trigger.attr('data-airline_id');
                            let isBreak = $(this).attr('data-is_break');
                            let isLineService = opt.$trigger.attr('associate') === "item-line";
                            // let isLineService = $(dataEleme).attr('associate') === "item-line";
                            // console.log(isBreak);
                            if (key === "view") {
                                let airline_id = $(this).attr('data-airline_id');
                                let airport_id = $('#airport').find(":selected").val();

                                if (airline_id) {
                                    $('#loader').show();
                                    let airport_id = $('#airport').find(":selected").val()
                                    let airport_name = $('#airport').find(":selected").text();
                                    $.ajax({
                                        url: "{{ url('api/staff-watch/view-flight-details') }}",
                                        method: 'GET',
                                        data: {
                                            'airline_id': airline_id,
                                            'airport_id': airport_id,
                                            'airport_name': airport_name
                                        },
                                        success: function(data) {
                                            $("#viewStaffModalMain").addClass('Width60');
                                            $("#viewStaffModalMain").removeClass('Width900');
                                            $("#viewStafffFormBody").html(data);
                                            $("#viewStaffModalMain").modal('show');
                                            $('#loader').hide();
                                        },
                                        error: function(xhr, status, error) {
                                            $('#loader').hide();
                                            var errorMessage = xhr.responseJSON && xhr.responseJSON
                                                .message ? xhr.responseJSON.message :
                                                "Failed to add Flight No ";
                                            renderFlasher(
                                                'error',
                                                'Error',
                                                errorMessage
                                            );
                                            // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                        }
                                    });
                                }
                            }

                            if (key === "duplicate") {
                                let staff_sequence_id = $(this).attr('data-staff_sequences');
                                let date = $('.dateFilter').val().split(' - ')[0];
                                let rowId = $(this).attr('id');
                                let airport_id = $('#airport').find(":selected").val();

                                if (staff_sequence_id) {
                                    $('#loader').show();


                                    $.ajax({
                                        url: "{{ url('api/add-duplicate-sla') }}",
                                        method: 'POST',
                                        data: {
                                            'staff_sequence_id': staff_sequence_id,
                                            'after_row': rowId,
                                            'date': date,
                                            'airport_id': airport_id,
                                            'isNew': 1,
                                        },
                                        success: function(data) {
                                            $('#loader').hide();
                                            resetSequenceClipboard();
                                            if (data.status == true) {
                                                renderFlasher(
                                                    'success',
                                                    'Success',
                                                    data.message
                                                );
                                            } else {
                                                renderFlasher(
                                                    'error',
                                                    'Error',
                                                    data.message
                                                );
                                            }


                                        },
                                        error: function(xhr, status, error) {
                                            $('#loader').hide();
                                            var errorMessage = xhr.responseJSON && xhr.responseJSON
                                                .message ? xhr.responseJSON.message :
                                                "Failed to add Flight No ";
                                            renderFlasher(
                                                'error',
                                                'Error',
                                                errorMessage
                                            );
                                            // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                        }
                                    });
                                }
                            }
                            if (key === "training") {
                                let staff_sequence_id = $(this).attr('data-staff_sequences');
                                if (staff_sequence_id) {
                                    $('#loader').show();
                                    let airport_id = $('#airport').find(":selected").val()

                                    $.ajax({
                                        url: "{{ url('api/add-duplicate-sla') }}",
                                        method: 'POST',
                                        data: {
                                            'staff_sequence_id': staff_sequence_id,
                                            'is_training': 1,
                                        },
                                        success: function(data) {
                                            $('#loader').hide();
                                            resetSequenceClipboard();
                                            if (data.status == true) {
                                                renderFlasher(
                                                    'success',
                                                    'Success',
                                                    data.message

                                                );
                                            } else {
                                                renderFlasher(
                                                    'error',
                                                    'Error',
                                                    data.message
                                                );
                                            }


                                        },
                                        error: function(xhr, status, error) {
                                            $('#loader').hide();
                                            var errorMessage = xhr.responseJSON && xhr.responseJSON
                                                .message ? xhr.responseJSON.message :
                                                "Failed to add Flight No ";
                                            renderFlasher(
                                                'error',
                                                'Error',
                                                errorMessage
                                            );
                                            // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                        }
                                    });
                                }
                            }

                            if (key === "remove-sla") {
                                let staff_sequence_id = $(this).attr('data-staff_sequences');
                                let date = $('.dateFilter').val().split(' - ')[0];
                                let airport_id = $('#airport').find(":selected").val();
                                if (staff_sequence_id) {
                                    $('#loader').show();

                                    $.ajax({
                                        url: "{{ url('api/remove-sla') }}",
                                        method: 'POST',
                                        data: {
                                            'staff_sequence_id': staff_sequence_id,
                                            'date': date,
                                            'airport_id': airport_id,
                                        },
                                        success: function(data) {
                                            $('#loader').hide();
                                            resetSequenceClipboard();
                                            if (data.status == true) {
                                                renderFlasher(
                                                    'success',
                                                    'Success',
                                                    data.message

                                                );
                                            } else {
                                                renderFlasher(
                                                    'error',
                                                    'Error',
                                                    data.message
                                                );
                                            }


                                        },
                                        error: function(xhr, status, error) {
                                            $('#loader').hide();
                                            var errorMessage = xhr.responseJSON && xhr.responseJSON
                                                .message ? xhr.responseJSON.message :
                                                "Failed to add Flight No ";
                                            renderFlasher(
                                                'error',
                                                'Error',
                                                errorMessage
                                            );
                                            // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                        }
                                    });
                                }
                            }

                            if (key === "cut") {

                                if (isLineService) {
                                    isLineServiceBox = true;
                                } else {
                                    isLineServiceBox = false;
                                }

                                isSidebarItem = false;
                                selectedIds.push(sequencesId);
                                $(dataEleme).addClass("copied");
                                console.log("options", opt.$trigger, selectedIds)
                            }


                            if (key === "clear") {
                                let newArr = selectedIds.filter(item => item !== sequencesId);
                                selectedIds = newArr;
                                $(dataEleme).removeClass("copied");
                            }


                            if (key === "paste") {
                                $('#loader').hide();

                                let payload = {
                                    employee_id: employeeId,
                                    sequences_ids: selectedIds
                                }

                                $.ajax({
                                    type: "POST",
                                    url: "{{ url('api/sequence-service-multi-assign') }}",
                                    data: payload,
                                    success: function(response) {
                                        if (response.success) {
                                            // toastr.success("Success", `${response.message}`,
                                            //     'Success');
                                            renderFlasher(
                                                'success', // Type (success/error/warning/info)
                                                'Success', // Title
                                                `${response.message}` // Message
                                            );
                                        } else {
                                            renderFlasher(
                                                'error',
                                                'Error',
                                                `${response.message}`
                                            );
                                            // toastr.error(`${response.message}`);
                                        }
                                        resetSequenceClipboard();
                                        $('#loader').hide();
                                    },
                                    error: function(error) {
                                        console.error("Error:", error);
                                        resetSequenceClipboard();
                                        $('#loader').hide();
                                    }
                                });
                            }

                            if (key === "swap") {
                                let staff_sequences_id = $(this).attr('data-staff_sequences');
                                let row = $(this).attr('id');
                                let date = $('.dateFilter').val().split(' - ')[0];
                                let airport_id = $('#airport').find(":selected").val();
                                let airport_name = $('#airport').find(":selected").text();
                                $.ajax({
                                    url: "{{ url('api/staff-sequence/swap-row') }}",
                                    method: 'GET',
                                    data: {
                                        'staff_sequences_id': staff_sequences_id,
                                        'row': row,
                                        'date': date,
                                        'airport_id': airport_id,
                                    },
                                    success: function(data) {
                                        $("#viewModal").addClass('Width60');
                                        $("#viewModalBody").html(data);
                                        $('select[data-control="select2"]').each(function() {
                                            $(this).select2({
                                                dropdownParent: $('.viewModal'),
                                                closeOnSelect: $(this).data(
                                                    'close-on-select') === true,
                                                placeholder: $(this).data(
                                                    'placeholder'),
                                                allowClear: $(this).data(
                                                    'allow-clear') === true
                                            });
                                        });
                                        $("#viewModal").modal('show');
                                        $('#loader').hide();
                                    },
                                    error: function(xhr, status, error) {
                                        $('#loader').hide();
                                        var errorMessage = xhr.responseJSON && xhr.responseJSON
                                            .message ? xhr.responseJSON.message :
                                            "Failed to add Flight No ";
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            errorMessage
                                        );
                                        // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                    }
                                });
                            }

                            if (key === "terminal") {
                                let staff_sequences_id = $(this).attr('data-staff_sequences');
                                let row = $(this).attr('id');
                                let date = $('.dateFilter').val().split(' - ')[0];
                                let airport_id = $('#airport').find(":selected").val();
                                let airport_name = $('#airport').find(":selected").text();
                                $('#loader').show();


                                $.ajax({
                                    url: "{{ url('api/staff-sequence/add-terminal') }}",
                                    method: 'GET',
                                    data: {
                                        'staff_sequences_id': staff_sequences_id,
                                        'row': row,
                                        'date': date,
                                        'airport_id': airport_id,
                                    },
                                    success: function(data) {
                                        resetSequenceClipboard();
                                        $('#loader').hide();
                                        if (data.success == true) {
                                            renderFlasher(
                                                'success',
                                                'Success',
                                                data.message
                                            );
                                        } else {
                                            renderFlasher(
                                                'error',
                                                'Error',
                                                data.message
                                            );
                                        }
                                    },
                                    error: function(xhr, status, error) {
                                        $('#loader').hide();
                                        var errorMessage = xhr.responseJSON && xhr.responseJSON
                                            .message ? xhr.responseJSON.message :
                                            "Failed to add Flight No ";
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            errorMessage
                                        );
                                        // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                    }
                                });
                            }

                            if (key === "break") {
                                let staff_sequences_id = $(this).attr('data-staff_sequences');
                                let row = $(this).attr('id');
                                let date = $('.dateFilter').val().split(' - ')[0];
                                let airport_id = $('#airport').find(":selected").val();
                                let airport_name = $('#airport').find(":selected").text();
                                $('#loader').show();


                                $.ajax({
                                    url: "{{ url('api/staff-sequence/add-break') }}",
                                    method: 'GET',
                                    data: {
                                        'staff_sequences_id': staff_sequences_id,
                                        'row': row,
                                        'date': date,
                                        'airport_id': airport_id,
                                    },
                                    success: function(data) {
                                        resetSequenceClipboard();
                                        $('#loader').hide();
                                        renderFlasher(
                                            'success',
                                            'Success',
                                            data.message
                                        );
                                    },
                                    error: function(xhr, status, error) {
                                        $('#loader').hide();
                                        var errorMessage = xhr.responseJSON && xhr.responseJSON
                                            .message ? xhr.responseJSON.message :
                                            "Failed to add Flight No ";
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            errorMessage
                                        );
                                        // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                    }
                                });
                            }

                            if (key === "remove_break") {
                                let staff_sequences_id = $(this).attr('data-staff_sequences');
                                let row = $(this).attr('id');
                                let date = $('.dateFilter').val().split(' - ')[0];
                                let airport_id = $('#airport').find(":selected").val();
                                let airport_name = $('#airport').find(":selected").text();
                                $('#loader').show();


                                $.ajax({
                                    url: "{{ url('api/staff-sequence/remove-break') }}",
                                    method: 'GET',
                                    data: {
                                        'staff_sequences_id': staff_sequences_id,
                                        'row': row,
                                        'date': date,
                                        'airport_id': airport_id,
                                    },
                                    success: function(data) {
                                        resetSequenceClipboard();
                                        $('#loader').hide();
                                        renderFlasher(
                                            'success',
                                            'Success',
                                            data.message
                                        );
                                    },
                                    error: function(xhr, status, error) {
                                        $('#loader').hide();
                                        var errorMessage = xhr.responseJSON && xhr.responseJSON
                                            .message ? xhr.responseJSON.message :
                                            "Failed to add Flight No ";
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            errorMessage
                                        );
                                        // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                    }
                                });
                            }

                            if (key === "remove_terminal") {
                                let staff_sequences_id = $(this).attr('data-staff_sequences');
                                let row = $(this).attr('id');
                                let date = $('.dateFilter').val().split(' - ')[0];
                                let airport_id = $('#airport').find(":selected").val();
                                let airport_name = $('#airport').find(":selected").text();
                                $('#loader').show();


                                $.ajax({
                                    url: "{{ url('api/staff-sequence/remove-break') }}",
                                    method: 'GET',
                                    data: {
                                        'staff_sequences_id': staff_sequences_id,
                                        'row': row,
                                        'date': date,
                                        'airport_id': airport_id,
                                    },
                                    success: function(data) {
                                        resetSequenceClipboard();
                                        $('#loader').hide();
                                        renderFlasher(
                                            'success',
                                            'Success',
                                            data.message
                                        );
                                    },
                                    error: function(xhr, status, error) {
                                        $('#loader').hide();
                                        var errorMessage = xhr.responseJSON && xhr.responseJSON
                                            .message ? xhr.responseJSON.message :
                                            "Failed to add Flight No ";
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            errorMessage
                                        );
                                        // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                    }
                                });
                            }

                            if (key === "add") {
                                let staff_sequences_id = $(this).attr('data-staff_sequences');
                                let row = $(this).attr('id');
                                let date = $('.dateFilter').val().split(' - ')[0];
                                let airport_id = $('#airport').find(":selected").val();
                                let airport_name = $('#airport').find(":selected").text();
                                $.ajax({
                                    url: "{{ url('api/staff-sequence/add-row') }}",
                                    method: 'GET',
                                    data: {
                                        'staff_sequences_id': staff_sequences_id,
                                        'row': row,
                                        'date': date,
                                        'airport_id': airport_id,
                                    },
                                    success: function(data) {
                                        $("#viewModal").addClass('Width60');
                                        $("#viewModalBody").html(data);
                                        $("#heading").text("Add row");
                                        $('select[data-control="select2"]').each(function() {
                                            $(this).select2({
                                                dropdownParent: $('.viewModal'),
                                                closeOnSelect: $(this).data(
                                                    'close-on-select') === true,
                                                placeholder: $(this).data(
                                                    'placeholder'),
                                                allowClear: $(this).data(
                                                    'allow-clear') === true
                                            });
                                        });
                                        $("#viewModal").modal('show');
                                        $('#loader').hide();
                                    },
                                    error: function(xhr, status, error) {
                                        $('#loader').hide();
                                        var errorMessage = xhr.responseJSON && xhr.responseJSON
                                            .message ? xhr.responseJSON.message :
                                            "Failed to add Flight No ";
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            errorMessage
                                        );
                                        // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                    }
                                });
                            }
                        },
                        items: items
                    };
                }
            });

            $('.context-menu-one').on('click', function(e) {
                console.log('clicked', this);
            })

            $.contextMenu({
                selector: '.context-menu-two',
                callback: function(key, opt, e) {

                    let dataEleme = opt.$trigger;
                    let dataId = opt.$trigger.attr('data-id');
                    let alredyCopied = $(dataEleme).hasClass("copied");

                    if (key === "cut") {
                        isSidebarItem = true;
                        selectedIds.push(dataId);
                        $(".color-green").removeClass("copied");
                        $(dataEleme).addClass("copied");

                        selectedPayload = extractSidebarData(dataEleme[0]);
                        console.log("Cut: element ID:", dataId, selectedIds, selectedPayload, dataEleme[0]);
                    }

                    if (key === "clear") {
                        let newArr = selectedIds.filter(item => item !== dataId);
                        selectedIds = newArr;
                        $(dataEleme).removeClass("copied");
                        console.log("Clear: element ID:", dataId, selectedIds);
                    }

                    if (key === "paste") {
                        console.log("API called with IDs:", selectedIds);
                        $('#loader').hide();
                        if (isSidebarItem === false || isLineServiceBox === true) {
                            isLineItem = false;
                        }


                        if (isLineServiceBox) {

                            let fromItemPayLoad = {
                                isLineItem: isLineItem,
                                isSidebarItem: isSidebarItem,
                                line_id: dataId,
                                sequences_ids: selectedIds,
                            }

                            let pastePayload = {
                                airport_id: $("#airport").val(),
                                department_id: $("#group_id").val(),
                                date: $(".dateFilter").val().split(' - ')[0],
                                ...fromItemPayLoad,
                                test: "box-to-line"
                            };

                            $.ajax({
                                url: "{{ url('api/sequence-service-multi-assign-line') }}",
                                method: 'POST',
                                data: pastePayload,
                                success: function(response) {
                                    if (response.success) {
                                        // toastr.success("Success", `${response.message}`, 'Success');
                                        renderFlasher(
                                            'success', // Type (success/error/warning/info)
                                            'Success', // Title
                                            `${response.message}` // Message
                                        );
                                    } else {
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            `${response.message}`
                                        );
                                        // toastr.error(`${response.message}`);
                                    }
                                    activeElementSidebar = null;
                                    MOVED_CAN_CALL_API_SIDEBAR = false;
                                    resetSequenceClipboard();
                                    $('#loader').hide();
                                },
                                error: function(xhr) {
                                    console.log("err", xhr);
                                    renderFlasher(
                                        'error',
                                        'Error',
                                        `${xhr.responseJSON.message}`
                                    );
                                    // toastr.error(`${xhr.responseJSON.message}`);
                                    resetSequenceClipboard();
                                    $('#loader').hide();
                                }
                            });

                            return
                            // do nothing
                        }



                        if (isLineItem === true || isSidebarItem === true) {

                            let fromItemPayLoad = {
                                isLineItem: isLineItem,
                                isSidebarItem: isSidebarItem,
                                employee_id: selectedIds[(selectedIds.length - 1)],
                                line_id: dataId
                            }

                            let payload = {
                                airport_id: $("#airport").val(),
                                department_id: $("#group_id").val(),
                                date: $(".dateFilter").val().split(' - ')[0],
                                ...fromItemPayLoad,
                                test: "member-to-line (sidebar only)"
                            };

                            $.ajax({
                                type: "POST",
                                url: "{{ url('api/assign-employeeLineDrag') }}",
                                data: payload,
                                success: function(response) {
                                    if (response.success) {
                                        // toastr.success("Success", `${response.message}`, 'Success');
                                        renderFlasher(
                                            'success', // Type (success/error/warning/info)
                                            'Success', // Title
                                            `${response.message}` // Message
                                        );
                                    } else {
                                        renderFlasher(
                                            'error', // Type (success/error/warning/info)
                                            'Error', // Title
                                            `${response.message}` // Message
                                        );
                                        // toastr.error(`${response.message}`);
                                    }
                                    resetSequenceClipboard();
                                    $('#loader').hide();
                                },
                                error: function(error) {
                                    console.error("Error:", error);
                                    resetSequenceClipboard();
                                    $('#loader').hide();
                                }
                            });

                        } else {
                            // cut from services box and paste on sidebar
                            let fromItemPayLoad = {
                                isLineItem: isLineItem,
                                isSidebarItem: isSidebarItem,
                                isLineServiceBox: isLineServiceBox,
                                employee_id: dataId,
                                sequences_ids: selectedIds,
                            }

                            let pastePayload = {
                                airport_id: $("#airport").val(),
                                department_id: $("#group_id").val(),
                                date: $(".dateFilter").val().split(' - ')[0],
                                ...fromItemPayLoad,
                                test: "line-to-member 1"
                            };

                            $.ajax({
                                url: "{{ url('api/sequence-service-multi-assign') }}",
                                method: 'POST',
                                data: pastePayload,
                                success: function(response) {
                                    if (response.success) {
                                        // toastr.success("Success", `${response.message}`, 'Success');
                                        renderFlasher(
                                            'success', // Type (success/error/warning/info)
                                            'Success', // Title
                                            `${response.message}` // Message
                                        );
                                    } else {
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            `${response.message}`
                                        );
                                        // toastr.error(`${response.message}`);
                                    }
                                    activeElementSidebar = null;
                                    MOVED_CAN_CALL_API_SIDEBAR = false;
                                    resetSequenceClipboard();
                                    $('#loader').hide();
                                },
                                error: function(xhr) {
                                    console.log("err", xhr);
                                    renderFlasher(
                                        'error',
                                        'Error',
                                        `${xhr.responseJSON.message}`
                                    );
                                    // toastr.error(`${xhr.responseJSON.message}`);
                                    resetSequenceClipboard();
                                    $('#loader').hide();
                                }
                            });

                        }

                    }

                    // if (key === "delete") {
                    //     let row = $(this).attr('data-id');
                    //     let date = $('.dateFilter').val();
                    //     let airport_id = $('#airport').find(":selected").val();
                    //     $.ajax({
                    //         url: "{{ url('api/staff-sequence/delete-row') }}",
                    //         method: 'GET',
                    //         data: {
                    //             'row': row,
                    //             'date': date,
                    //             'airport_id': airport_id,
                    //         },
                    //         success: function(data) {
                    //             if (data.success) {
                    //                 var inputDate = $(".dateFilter").val();
                    //                 var airlines = '';
                    //                 var airport = jQuery('#airport').val();
                    //                 customMethod(inputDate, airlines, airport);
                    //                 $('#loader').hide();
                    //                 renderFlasher(
                    //                     'success',
                    //                     'Success',
                    //                     "Row Delete successfully."
                    //                 );
                    //                 // toastr.success("Success", "Row Delete successfully.", 'Success');
                    //                 resetSequenceClipboard();
                    //             } else {
                    //                 renderFlasher(
                    //                     'error',
                    //                     'Error',
                    //                     "Not Allowed To Delete."
                    //                 );
                    //                 // toastr.error("Error", "Not Allowed To Delete.", 'Error');
                    //                 resetSequenceClipboard();

                    //             }
                    //         },
                    //         error: function(xhr, status, error) {
                    //             $('#loader').hide();
                    //             var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                    //                 .responseJSON.message : "Failed to add Flight No ";
                    //             renderFlasher(
                    //                 'error',
                    //                 'Error',
                    //                 errorMessage
                    //             );
                    //             // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                    //             resetSequenceClipboard();
                    //         }
                    //     });
                    // }
                },
                items: {
                    // "delete": {
                    //     name: "Delete Row",
                    //     icon: "add"
                    // },
                    "cut": {
                        name: "Cut",
                        icon: "paste"
                    },
                    "clear": {
                        name: "Clear",
                        icon: "paste"
                    },
                    "paste": {
                        name: "Paste",
                        icon: "paste"
                    }
                }
            });

            $('.context-menu-two').on('click', function(e) {
                console.log('clicked', this);
            })


            $.contextMenu({
                selector: '.context-menu-three',
                build: function($triggerElement, e) {
                    const isBreak = $triggerElement.attr('data-is_break') === "1";
                    const isEvent = $triggerElement.attr('data-is_event') == "1";
                    const isTerminal = $triggerElement.attr('data-is_terminal') === "1";
                    let isTraining = $triggerElement.attr('data-is_training') === "1";
                    const shift_type = $triggerElement.attr('data-shift_type') === "1";
                    const leave = $triggerElement.attr('data-leave') === "OFF DAY";
                    const isAssigned = $triggerElement.attr('data-is_assigned') == "true";
                    let items;
                    if (shift_type) {
                        // Only show Remove Duty when shift_type is 1
                        items = {
                            "remove": {
                                name: "Remove Duty",
                                icon: "delete"
                            },
                            "Change_Shift": {
                                name: "Change Shift",
                                icon: "edit"
                            }
                        };
                    } else {
                        // Show all as before
                        items = {
                            ...(!isBreak && !isTerminal && isAssigned ? {"view": {
                                name: "View All SLA",
                                icon: "paste"
                            }} : {}),

                            ...(!isTraining && !isBreak && !isTerminal && isAssigned ? {
                                "duplicate": {
                                    name: "Add New SLA",
                                    icon: "add"
                                },
                            } : {}),
                            ...(!leave && !isAssigned ? {
                                "day-off": {
                                    name: "Assign Day Off",
                                    icon: "add"
                                },
                            } : {}),
                            ...(leave ? {
                                "day-off": {
                                    name: "Remove Day Off",
                                    icon: "delete"
                                },
                            } : {}),
                            ...(isBreak ? {
                                "remove_break": {
                                    name: "Remove Break",
                                    icon: "delete"
                                }
                            } : {}),
                            ...(isTerminal ? {
                                "remove_terminal": {
                                    name: "Remove Terminal",
                                    icon: "delete"
                                }
                            } : {}),
                            ...(isAssigned && !isBreak && !isTerminal ? {"remove": {
                                name: "Remove Duty",
                                icon: "delete"
                            },} : {}),
                            ...(!isBreak && !isTerminal ? {
                                "assign-line": {
                                    name: "Assign Line",
                                    icon: "add"
                                }
                            } : {}),
                            ...(!isBreak && !isTerminal ? {
                                "sla-detail": {
                                    name: "Details",
                                    icon: "add"
                                }
                            } : {}),
                            ...(!isBreak && !isTerminal ? {
                                "cut": {
                                    name: "Cut",
                                    icon: "copy"
                                }
                            } : {}),
                            ...(!isBreak && !isTerminal ? {
                                "clear": {
                                    name: "Clear",
                                    icon: "copy"
                                }
                            } : {}),
                            ...(!isBreak && !isTerminal ? {
                                "paste": {
                                    name: "Paste",
                                    icon: "copy"
                                }
                            } : {})
                        }
                    }

                    if (isEvent) {
                        return;
                    }

                    return {
                        callback: function(key, opt, e) {

                            let dataEleme = opt.$trigger
                            let employeeId = opt.$trigger.attr('data-employee_id');
                            let sequencesId = opt.$trigger.attr('data-staff_sequences');


                            let isServiceBox = opt.$trigger.attr('associate') === "item-line";
                            if (isServiceBox) {
                                isLineServiceBox = true;
                            } else {
                                isLineServiceBox = false;
                            }

                            if (key === "cut") {

                                isSidebarItem = false;

                                selectedIds.push(sequencesId);
                                $(dataEleme).addClass("copied");
                                console.log("options", opt.$trigger, selectedIds)
                            }

                            if (key === "clear") {
                                let newArr = selectedIds.filter(item => item !== sequencesId);
                                selectedIds = newArr;
                                $(dataEleme).removeClass("copied");
                            }


                            if (key === "paste") {
                                $('#loader').hide();

                                let payload = {
                                    employee_id: employeeId,
                                    sequences_ids: selectedIds
                                }

                                $.ajax({
                                    type: "POST",
                                    url: "{{ url('api/sequence-service-multi-assign') }}",
                                    data: payload,
                                    success: function(response) {
                                        if (response.success) {
                                            // toastr.success("Success", `${response.message}`, 'Success');
                                            renderFlasher(
                                                'success', // Type (success/error/warning/info)
                                                'Success', // Title
                                                `${response.message}` // Message
                                            );
                                        } else {
                                            renderFlasher(
                                                'error',
                                                'Error',
                                                `${response.message}`
                                            );
                                            // toastr.error(`${response.message}`);
                                        }
                                        resetSequenceClipboard();
                                        $('#loader').hide();
                                    },
                                    error: function(error) {
                                        console.error("Error:", error);
                                        resetSequenceClipboard();
                                        $('#loader').hide();
                                    }
                                });

                            }


                            if (key === "assign-line") {
                                $("#viewModal").modal('show');
                                $('#loader').show()
                                let staff_sequences_id = $(this).attr('data-staff_sequences');
                                let row = $(this).attr('id');
                                let employee_id = $(this).attr('data-employee_id');
                                let add_line = $(this).attr('data-add_line');
                                let date = $('.dateFilter').val().split(' - ')[0];
                                let airport_id = $('#airport').find(":selected").val();
                                let airport_name = $('#airport').find(":selected").text();
                                $.ajax({
                                    url: "{{ url('api/staff-sequence/change-row') }}",
                                    method: 'GET',
                                    data: {
                                        'staff_sequences_id': staff_sequences_id,
                                        'row': row,
                                        'employee_id': employee_id,
                                        'date': date,
                                        'airport_id': airport_id,
                                        'add_line': add_line,
                                    },
                                    success: function(data) {
                                        $("#viewModal").addClass('Width60');
                                        $("#viewModalBody").html(data);
                                        $('select[data-control="select2"]').each(function() {
                                            $(this).select2({
                                                dropdownParent: $('.viewModal'),
                                                closeOnSelect: $(this).data(
                                                    'close-on-select') === true,
                                                placeholder: $(this).data(
                                                    'placeholder'),
                                                allowClear: $(this).data(
                                                        'allow-clear') ===
                                                    true
                                            });
                                        });
                                        $("#viewModal").modal('show');
                                        $('#loader').hide();
                                    },
                                    error: function(xhr, status, error) {
                                        $('#loader').hide();
                                        var errorMessage = xhr.responseJSON && xhr.responseJSON
                                            .message ?
                                            xhr
                                            .responseJSON.message : "Failed to add Flight No ";
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            errorMessage
                                        );
                                        // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                    }
                                });
                            }
                            if (key === "Change_Shift") {
                                 $("#viewModal").modal('show');
                                 $('#loader').show();

                                 let staff_sequences_id = $(this).attr('data-staff_sequences');
                                 let employee_id = $(this).attr('data-employee_id');
                                 let date = $('.dateFilter').val().split(' - ')[0];
                                 let airport_id = $('#airport').find(":selected").val();
     
                                 $.ajax({
                                     url: "{{ url('api/staff-sequence/change-shift') }}",
                                     method: 'GET',
                                     data: {
                                         staff_sequences_id: staff_sequences_id,
                                          employee_id: employee_id,
                                         date: date,
                                         airport_id: airport_id,
                                     },
                                     success: function(data) {
                                         $("#viewModal").addClass('Width60');
                                         $("#viewModalBody").html(data);
                                         $('select[data-control="select2"]').each(function() {
                                             $(this).select2({
                                                 dropdownParent: $('#viewModal'),
                                                 placeholder: $(this).data('placeholder'),
                                                 allowClear: true
                                             });
                                         });
                                         $('#loader').hide();
                                     },
                                     error: function(xhr) {
                                         $('#loader').hide();
                                         renderFlasher('error', 'Error', 'Failed to load Change Shift modal.');
                                     }
                            });
                            }

                            if (key === "sla-detail") {
                                $("#viewModal").modal('show');
                                $('#loader').show()
                                // let staff_sequences_id = $(this).attr('data-staff_sequences');
                                // let row = $(this).attr('id');
                                let employee_id = $(this).attr('data-employee_id');
                                // let add_line = $(this).attr('data-add_line');
                                // let date = $('.dateFilter').val();
                                // let airport_id = $('#airport').find(":selected").val();
                                // let airport_name = $('#airport').find(":selected").text();
                                $.ajax({
                                    url: "{{ url('api/staff-sequence/sla-details') }}",
                                    method: 'GET',
                                    data: {
                                        // 'staff_sequences_id': staff_sequences_id,
                                        // 'row': row,
                                        'employee_id': employee_id,
                                        // 'date': date,
                                        // 'airport_id': airport_id,
                                        // 'add_line': add_line,
                                    },
                                    success: function(data) {
                                        $("#dialog").addClass('modal-xl');

                                        $("#viewModalBody").html(data);
                                        // $('select[data-control="select2"]').each(function () {
                                        //     $(this).select2({
                                        //         dropdownParent: $('.viewModal'),
                                        //         closeOnSelect: $(this).data('close-on-select') === true,
                                        //         placeholder: $(this).data('placeholder'),
                                        //         allowClear: $(this).data('allow-clear') === true
                                        //     });
                                        // });
                                        $("#viewModal").modal('show');
                                        $('#loader').hide();
                                    },
                                    error: function(xhr, status, error) {
                                        $('#loader').hide();
                                        var errorMessage = xhr.responseJSON && xhr.responseJSON
                                            .message ?
                                            xhr
                                            .responseJSON.message : "Failed to add Flight No ";
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            errorMessage
                                        );
                                        // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                    }
                                });
                            }
                            if (key === "view") {
                                let airline_id = $(this).attr('data-airline_id');
                                let airport_id = $('#airport').find(":selected").val();

                                if (airline_id) {
                                    $('#loader').show();
                                    let airport_id = $('#airport').find(":selected").val()
                                    let airport_name = $('#airport').find(":selected").text();
                                    $.ajax({
                                        url: "{{ url('api/staff-watch/view-flight-details') }}",
                                        method: 'GET',
                                        data: {
                                            'airline_id': airline_id,
                                            'airport_id': airport_id,
                                            'airport_name': airport_name
                                        },
                                        success: function(data) {
                                            $("#viewStaffModalMain").addClass('Width60');
                                            $("#viewStaffModalMain").removeClass('Width900');
                                            $("#viewStafffFormBody").html(data);
                                            $("#viewStaffModalMain").modal('show');
                                            $('#loader').hide();
                                        },
                                        error: function(xhr, status, error) {
                                            $('#loader').hide();
                                            var errorMessage = xhr.responseJSON && xhr.responseJSON
                                                .message ? xhr.responseJSON.message :
                                                "Failed to add Flight No ";
                                            renderFlasher(
                                                'error',
                                                'Error',
                                                errorMessage
                                            );
                                            // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                        }
                                    });
                                }
                            }
                            if (key === "duplicate") {
                                let staff_sequence_id = $(this).attr('data-staff_sequences');
                                let date = $('.dateFilter').val().split(' - ')[0];
                                let rowId = $(this).attr('id');
                                let airport_id = $('#airport').find(":selected").val();

                                if (staff_sequence_id) {
                                    $('#loader').show();
                                    let airport_id = $('#airport').find(":selected").val()

                                    $.ajax({
                                        url: "{{ url('api/add-duplicate-sla') }}",
                                        method: 'POST',
                                        data: {
                                            'staff_sequence_id': staff_sequence_id,
                                            'after_row': rowId,
                                            'date': date,
                                            'airport_id': airport_id,
                                            'isNew': 1,

                                        },
                                        success: function(data) {
                                            $('#loader').hide();
                                            resetSequenceClipboard();
                                            if (data.status == true) {
                                                renderFlasher(
                                                    'success',
                                                    'Success',
                                                    data.message
                                                );
                                            } else {
                                                renderFlasher(
                                                    'error',
                                                    'Error',
                                                    data.message
                                                );
                                            }


                                        },
                                        error: function(xhr, status, error) {
                                            $('#loader').hide();
                                            var errorMessage = xhr.responseJSON && xhr.responseJSON
                                                .message ? xhr.responseJSON.message :
                                                "Failed to add Flight No ";
                                            renderFlasher(
                                                'error',
                                                'Error',
                                                errorMessage
                                            );
                                            // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                        }
                                    });
                                }
                            }
                            if (key === "training") {
                                let staff_sequence_id = $(this).attr('data-staff_sequences');
                                if (staff_sequence_id) {
                                    $('#loader').show();
                                    let airport_id = $('#airport').find(":selected").val()

                                    $.ajax({
                                        url: "{{ url('api/add-duplicate-sla') }}",
                                        method: 'POST',
                                        data: {
                                            'staff_sequence_id': staff_sequence_id,
                                            'is_training': 1,
                                        },
                                        success: function(data) {
                                            $('#loader').hide();
                                            resetSequenceClipboard();
                                            if (data.status == true) {
                                                renderFlasher(
                                                    'success',
                                                    'Success',
                                                    data.message

                                                );
                                            } else {
                                                renderFlasher(
                                                    'error',
                                                    'Error',
                                                    data.message
                                                );
                                            }


                                        },
                                        error: function(xhr, status, error) {
                                            $('#loader').hide();
                                            var errorMessage = xhr.responseJSON && xhr.responseJSON
                                                .message ? xhr.responseJSON.message :
                                                "Failed to add Flight No ";
                                            renderFlasher(
                                                'error',
                                                'Error',
                                                errorMessage
                                            );
                                            // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                        }
                                    });
                                }
                            }
                            if (key === "remove") {
                                // $("#viewModal").modal('show');
                                $('#loader').show()
                                // console.log('5645');
                                let staff_sequences_id = $(this).attr('data-staff_sequences');
                                let row = $(this).attr('id');
                                let employee_id = $(this).attr('data-employee_id');
                                // let add_line = $(this).attr('data-add_line');
                                let date = $('.dateFilter').val().split(' - ')[0];
                                let airport_id = $('#airport').find(":selected").val();
                                let airport_name = $('#airport').find(":selected").text();
                                $.ajax({
                                    url: "{{ url('api/remove-staffRemoveSla') }}",
                                    method: 'POST',
                                    data: {
                                        'staff_sequences_id': staff_sequences_id,
                                        'row': row,
                                        'employee_id': employee_id,
                                        'date': date,
                                        'airport_id': airport_id,
                                    },
                                    success: function(data) {
                                        $('#loader').hide();
                                        var inputDate = $(".dateFilter").val();
                                        var airlines = jQuery('#airline').val();
                                        var airport = jQuery('#airport').val();
                                        customMethod(inputDate, airlines, airport);
                                        renderFlasher(
                                            'success', // Type (success/error/warning/info)
                                            'Staff Planning', // Title
                                            'staff unassigned from Service' // Message
                                        );
                                    },
                                    error: function(xhr, status, error) {
                                        $('#loader').hide();
                                        var errorMessage = xhr.responseJSON && xhr.responseJSON
                                            .message ?
                                            xhr
                                            .responseJSON.message : "Failed to add Flight No ";
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            errorMessage
                                        );
                                        // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                    }
                                });
                            }
                            
                            if (key === "remove_break") {
                                let staff_sequences_id = $(this).attr('data-staff_sequences');
                                let row = $(this).attr('id');
                                let date = $('.dateFilter').val().split(' - ')[0];
                                let airport_id = $('#airport').find(":selected").val();
                                let airport_name = $('#airport').find(":selected").text();
                                $('#loader').show();

                                $.ajax({
                                    url: "{{ url('api/staff-sequence/remove-break') }}",
                                    method: 'GET',
                                    data: {
                                        'staff_sequences_id': staff_sequences_id,
                                        'row': row,
                                        'date': date,
                                        'airport_id': airport_id,
                                    },
                                    success: function(data) {
                                        resetSequenceClipboard();
                                        $('#loader').hide();
                                         renderFlasher(
                                            'success',
                                            'Success',
                                            data.message
                                        );
                                    },
                                    error: function(xhr, status, error) {
                                        $('#loader').hide();
                                        var errorMessage = xhr.responseJSON && xhr.responseJSON
                                            .message ? xhr.responseJSON.message :
                                            "Failed to add Flight No ";
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            errorMessage
                                        );
                                        // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                    }
                                });
                            }

                            if (key === "remove_terminal") {
                                let staff_sequences_id = $(this).attr('data-staff_sequences');
                                let row = $(this).attr('id');
                                let date = $('.dateFilter').val().split(' - ')[0];
                                let airport_id = $('#airport').find(":selected").val();
                                let airport_name = $('#airport').find(":selected").text();
                                $('#loader').show();

                                $.ajax({
                                    url: "{{ url('api/staff-sequence/remove-break') }}",
                                    method: 'GET',
                                    data: {
                                        'staff_sequences_id': staff_sequences_id,
                                        'row': row,
                                        'date': date,
                                        'airport_id': airport_id,
                                    },
                                    success: function(data) {
                                        resetSequenceClipboard();
                                        $('#loader').hide();
                                        renderFlasher(
                                            'success',
                                            'Success',
                                            data.message
                                        );
                                    },
                                    error: function(xhr, status, error) {
                                        $('#loader').hide();
                                        var errorMessage = xhr.responseJSON && xhr.responseJSON
                                            .message ? xhr.responseJSON.message :
                                            "Failed to add Flight No ";
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            errorMessage
                                        );
                                        // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                                    }
                                });
                            }
                            if (key === "day-off" && !leave) {
                                $('#loader').show();
                                let employee_id = $(this).attr('data-employee_id');
                                let date = $('.dateFilter').val().split(' - ')[0];
                                let airport_id = $('#airport').find(":selected").val();

                                $.ajax({
                                    url: "{{ url('api/employee-day-off') }}",
                                    method: 'POST',
                                    data: {
                                        'employee_id': employee_id,
                                        'date': date,
                                        'airport_id': airport_id,
                                        'action' : 'assign'
                                    },
                                    success: function(data) {
                                        $('#loader').hide();
                                        // Refresh and show success
                                        var inputDate = $(".dateFilter").val();
                                        var airlines = jQuery('#airline').val();
                                        var airport = jQuery('#airport').val();
                                        customMethod(inputDate, airlines, airport);

                                        renderFlasher('success', 'Day Off',
                                            'Day off assigned successfully');
                                    },
                                    error: function(xhr, status, error) {
                                        $('#loader').hide();
                                        var errorMessage = xhr.responseJSON?.message ||
                                            "Failed to assign day off";
                                        renderFlasher('error', 'Error', errorMessage);
                                    }
                                });
                            }

                            // For removing day off
                            if (key === "day-off" && leave) {
                                $('#loader').show();
                                let employee_id = $(this).attr('data-employee_id');
                                let date = $('.dateFilter').val().split(' - ')[0];
                                let airport_id = $('#airport').find(":selected").val();

                                $.ajax({
                                    url: "{{ url('api/employee-day-off') }}",
                                    method: 'POST',
                                    data: {
                                        'employee_id': employee_id,
                                        'date': date,
                                        'airport_id': airport_id,
                                        'action' : 'remove'

                                    },
                                    success: function(data) {
                                        $('#loader').hide();
                                        // Refresh and show success
                                        var inputDate = $(".dateFilter").val();
                                        var airlines = jQuery('#airline').val();
                                        var airport = jQuery('#airport').val();
                                        customMethod(inputDate, airlines, airport);

                                        renderFlasher('success', 'Day Off',
                                            'Day off removed successfully');
                                    },
                                    error: function(xhr, status, error) {
                                        $('#loader').hide();
                                        var errorMessage = xhr.responseJSON?.message ||
                                            "Failed to remove day off";
                                        renderFlasher('error', 'Error', errorMessage);
                                    }
                                });
                            }
                        },
                        items: items
                    }

                }




            });

            $('.context-menu-three').on('click', function(e) {
                console.log('clicked', this);
            })


            $(window).on('load', function() {
                setTimeout(function() {
                    if (staff_timelineAirport) {
                        $('#airport').val(staff_timelineAirport).trigger('change');
                    }
                }, 2000);
            });
        </script>
    @endpush
</x-fullscreen-layout>
