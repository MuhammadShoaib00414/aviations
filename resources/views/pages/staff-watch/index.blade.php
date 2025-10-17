<x-fullscreen-layout>
    @section('title')
        Staff Watch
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
                border: 1px solid white !important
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

            .select2-results__option {
                font-size: 12px
            }

            .select2-container .select2-selection--single .select2-selection__rendered {
                margin-top: 2px !important;
                padding-left: 3px !important;
            }

            .ms-options-wrap {
                display: flex;
                justify-content: center
            }

            #tabreports .select2-container--bootstrap5 .select2-selection__clear {
                right: 1rem !important;
            }

            .airline-option span {
                display: inline-block;
            }

            .airline-option span.airline-option-iata {
                width: 20px;
            }

            .airline-option span.airline-option-icao {
                width: 27px;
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
                margin-top: 0px !important;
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

            .RT,
            div.timeline-frame div.RT {
                background: #e8c900 !important;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .Break,
            div.timeline-frame div.Break {
                background: #b52950 !important;
                border-width: 0 !important;
                padding: 0 !important;
            }
            .OFFICEDUTY,
            div.timeline-frame div.OFFICEDUTY {
                background: #70b700 !important;
                border-width: 0 !important;
                padding: 0px 8px !important;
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
                    @include('pages.staff-watch.timeline')
                </div>
            </div>
        </div>
    </div>

    @can('Staff Watch Create')
        <!-- Add new flight modal Begin -->
        <div class="modal fade addNewStaffModalMain" id="addNewStaffModalMain" rdata-bs-backdrop="false" data-bs-keyboard="true" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light modal-dialog-centered">
                    <div class="modal-header width-i darkbluebg text-white py-0 px-2">
                        <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            <span id="heading">Assign/edit Staff</span>
                        </h5>

                        <button type="button"
                            class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>

                    <div class="modal-body py-4 addNewStaffFormBody" id="addNewStaffFormBody" style="width: 100%">

                    </div>

                </div>
            </div>
        </div>

        <div class="modal fade viewStaffModalMain" id="viewStaffModalMain" data-bs-backdrop="false" data-bs-keyboard="true"
            aria-hidden="true">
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
            var selectedStaffIds = []
            var isStaffEmployeeBox = false;

            function resetStaffClipboard() {
                console.log("resetStaffClipboard")
            }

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

                $.contextMenu({
                    selector: '.context-menu-one',
                    callback: function(key, opt, e) {

                        let dataEleme = opt.$trigger

                        let alredyCopied = $(dataEleme).hasClass("copied");

                        if (key === "cut") {
                            let dataId = {
                                airport_id: $('#airport').val(),
                                date: $(".dateFilter").val(),
                                employee_id: opt.$trigger.attr('data-employee_id'),
                                service_id: opt.$trigger.attr('data-service_id'),
                                sla_id: opt.$trigger.attr('data-sla_id'),
                                airline_id: opt.$trigger.attr('data-airline_id'),
                                department_id: opt.$trigger.attr('data-department_id'),
                                departuretime: opt.$trigger.attr('data-departuretime'),
                                arrivaltime: opt.$trigger.attr('data-arrivaltime'),
                                flight_id: opt.$trigger.attr('data-flight_id'),
                                type: opt.$trigger.attr('data-type'),
                            };

                            isStaffEmployeeBox = true;
                            selectedStaffIds.push(dataId);
                            $(".color-green").removeClass("copied");
                            $(dataEleme).addClass("copied");

                            console.log("Cut: element ID:", dataId, selectedStaffIds);
                        }



                        if (key === "clear") {
                            let newArr = selectedStaffIds.filter(item => item !== dataId);
                            selectedStaffIds = newArr;
                            $(dataEleme).removeClass("copied");
                            console.log("Clear: element ID:", dataId, selectedStaffIds);
                        }

                        if (key === "paste") {
                            console.log("API called with IDs:", selectedStaffIds);
                            $('#loader').hide();

                            if (isStaffEmployeeBox) {

                                let fromItemPayLoad = {
                                    isStaffEmployeeBox: isStaffEmployeeBox,
                                    staff_ids: selectedStaffIds || [],
                                }

                                let pastePayload = {
                                    ...fromItemPayLoad,
                                    test: "staff: box-to-box"
                                };

                                $.ajax({
                                    url: "{{ url('api/staff-service-box-to-box') }}",
                                    method: 'POST',
                                    data: pastePayload,
                                    success: function(response) {
                                        if (response.success) {
                                            renderFlasher(
                                                'success',
                                                'Success',
                                                `${response.message}`
                                            );
                                            // toastr.success("Success", `${response.message}`, 'Success');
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
                                        resetStaffClipboard();
                                        $('#loader').hide();
                                    },
                                    error: function(xhr) {
                                        console.log("err", xhr)
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            `${xhr.responseJSON.message}`
                                        );
                                        // toastr.error(`${xhr.responseJSON.message}`);
                                        resetStaffClipboard();
                                        $('#loader').hide();
                                    }
                                });

                                return
                                // do nothing
                            }

                        }


                        if (key === "new") {
                            let airline_id = $(this).attr('data-airline_id');
                            let idString = $(this).attr('id'); // Get the id of the clicked element
                            let parts = idString.split('-');
                            let prefix = parts[0];
                            if (prefix == 'flight') {
                                $('#loader').show();
                                let flight_id = extractFlightID(opt.$trigger[0].id)
                                let date = $('.dateFilter').val()
                                let airport_id = $('#airport').find(":selected").val()
                                let airport_name = $('#airport').find(":selected").text();
                                $.ajax({
                                    url: "{{ url('api/staff-watch/add-new-form-popup') }}",
                                    method: 'GET',
                                    data: {
                                        'flight_id': flight_id,
                                        'airport_id': airport_id,
                                        'airport_name': airport_name,
                                        'airline_id': airline_id,
                                        'date': date
                                    },
                                    success: function(data) {
                                        // Handle success
                                        $('#loader').hide();
                                        $("#addNewStaffFormBody").html(data);
                                        $("#addNewStaffModalMain").modal('show');
                                        $('select[data-control="select2"]').each(function() {
                                            $(this).select2({
                                                dropdownParent: $(
                                                    '.addNewStaffModalMain'
                                                ),
                                                closeOnSelect: $(this).data(
                                                        'close-on-select') ===
                                                    true,
                                                placeholder: $(this).data(
                                                    'placeholder'),
                                                allowClear: $(this).data(
                                                    'allow-clear') === true
                                            });
                                        });
                                        $('.dmyDatepicker').datetimepicker({
                                            format: 'd-M-Y',
                                            timepicker: false
                                        });
                                        initDateTimePicker();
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
                        if (key === "view") {
                            let idString = $(this).attr('id');
                            let parts = idString.split('-');
                            let prefix = parts[0];
                            if (prefix == 'flight') {
                                let airline_id = $(this).attr('data-airline_id');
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
                    },
                    items: {
                        "view": {
                            name: "View SLAs",
                            icon: "paste"
                        },
                        "new": {
                            name: "Assign Staff",
                            icon: "add"
                        },
                        "cut": {
                            name: "Cut",
                            icon: "add"
                        },
                        "clear": {
                            name: "Clear",
                            icon: "add"
                        },
                        "paste": {
                            name: "Paste",
                            icon: "add"
                        }
                    }
                });

                $('.context-menu-one').on('click', function(e) {
                    console.log('clicked', this);
                })
                $.contextMenu({
                    selector: '.context-menu-two',
                    build($triggerElement, e){
                        const leave = $triggerElement.attr('data-leave') === "OFF DAY";

                        let items = {
                            "new": {
                                name: "Assign flight",
                                icon: "add"
                            },
                            ...(!leave ? {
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
                            "paste": {
                                name: "Paste",
                                icon: "add"
                            },
                        }

                        return {
                            callback: function(key, opt, e) {
                                console.log("clicked key", key);
                                let dataElem = opt.$trigger
                                let childElem = opt.$trigger

                                let dataId = opt.$trigger.attr('data-id');
                                let alredyCopied = $(dataElem).hasClass("copied");

                                if (key === "paste") {
                                    $('#loader').hide();

                                    let isEmployee = childElem?.attr('data-item') == "employee";

                                    console.log("Paste action ids", selectedStaffIds, dataElem, isEmployee);


                                    if (isEmployee) {
                                        let fromItemPayLoad = {
                                            selectedStaffIds: selectedStaffIds,
                                            date: $('.dateFilter').val(),
                                            flight_id: childElem?.attr('data-id'),
                                            airline_id: childElem?.attr('data-airline_id'),
                                            airport_name: childElem?.attr('data-uname')
                                        }

                                        let pastePayload = {
                                            ...fromItemPayLoad,
                                            test: "staff: box-to-box"
                                        };

                                        $.ajax({
                                            url: "{{ url('api/staff-box-to-box') }}",
                                            method: 'POST',
                                            data: pastePayload,
                                            success: function(response) {
                                                if (response.success) {
                                                    console.log("done");
                                                    renderFlasher(
                                                        'success',
                                                        'Success',
                                                        `${response.message}`
                                                    );
                                                    // toastr.success("Success", `${response.message}`,
                                                    //     'Success');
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
                                                resetStaffClipboard();
                                                $('#loader').hide();
                                            },
                                            error: function(xhr) {
                                                console.log("err", xhr)
                                                renderFlasher(
                                                    'error',
                                                    'Error',
                                                    `${xhr.responseJSON.message}`
                                                );
                                                // toastr.error(`${xhr.responseJSON.message}`);
                                                resetStaffClipboard();
                                                $('#loader').hide();
                                            }
                                        });

                                    } else {
                                        console.log("is not employee item")
                                    }

                                }
                                if (key === "new") {
                                    let idString = $(this).attr('id'); // Get the id of the clicked element
                                    let parts = idString.split('-');
                                    let prefix = parts[0];
                                    if (prefix == 'employee') {
                                        $('#loader').show()
                                        let name = $(this).attr('data-name');
                                        let department_id = $(this).attr('data-department_id');
                                        let date = $('.dateFilter').val()
                                        let airport_id = $('#airport').find(":selected").val()
                                        let airport_name = $('#airport').find(":selected").text();
                                        let employee_name = name;
                                        let employee_id = parts[1];
                                        $.ajax({
                                            url: "{{ url('api/staff-watch/add-new-employe-form-popup') }}",
                                            method: 'GET',
                                            data: {
                                                'employee_id': employee_id,
                                                'employee_name': employee_name,
                                                'department_id': department_id,
                                                'date': date,
                                                'airport_id': airport_id,
                                                'airport_name': airport_name
                                            },
                                            success: function(data) {
                                                $('#loader').hide();
                                                $("#addNewStaffFormBody").html(data);
                                                $("#addNewStaffModalMain").modal('show');
                                                $('select[data-control="select2"]').each(function() {
                                                    $(this).select2({
                                                        dropdownParent: $(
                                                            '.addNewStaffModalMain'
                                                        ),
                                                        closeOnSelect: $(this).data(
                                                                'close-on-select') ===
                                                            true,
                                                        placeholder: $(this).data(
                                                            'placeholder'),
                                                        allowClear: $(this).data(
                                                            'allow-clear') === true
                                                    });
                                                });
                                                $('.dmyDatepicker').datetimepicker({
                                                    format: 'd-M-Y',
                                                    timepicker: false
                                                });
                                                initDateTimePicker();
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
                                if (key === "day-off" && !leave) {
                                    let idString = $(this).attr('id'); // Get the id of the clicked element
                                    let parts = idString.split('-');
                                    let prefix = parts[0];
                                    let employee_id = parts[1];
                                    if(prefix == 'employee'){
                                        $('#loader').show();
                                        let date = $('.dateFilter').val()
                                        let airport_id = $('#airport').find(":selected").val()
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
                                    
                                }

                                // For removing day off
                                if (key === "day-off" && leave) {
                                    let idString = $(this).attr('id'); // Get the id of the clicked element
                                    let parts = idString.split('-');
                                    let prefix = parts[0];
                                    let employee_id = parts[1];
                                    if(prefix == 'employee'){
                                        $('#loader').show();
                                        let date = $('.dateFilter').val()
                                        let airport_id = $('#airport').find(":selected").val()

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
                                    
                                }
                            },
                            items: items,
                        }
                        
                    },
                });

                $('.context-menu-two').on('click', function(e) {
                    console.log('clicked', this);
                })
$.contextMenu({
    selector: '.context-menu-three',
    build: function ($triggerElement, e) {
            const isBreak = $triggerElement.attr('data-is_break') === "1";
            const reporting_type = $triggerElement.attr('data-reporting_type') === "1";
            const is_travel = $triggerElement.attr('data-is_travel') === "1";
            const is_shift_duty = $triggerElement.attr('data-is_shift_duty') == "1";
            const items = {
                        ...(!isBreak && !is_shift_duty ? {
                            "view": {
                                name: "View All SLA",
                                icon: "paste"
                            },
                        } : {}),

                        ...(!isBreak && !is_shift_duty ? {
                            "new": {
                                name: "Edit Duty",
                                icon: "add"
                            },
                        } : {}),
                        ...(is_shift_duty ? {
                            "change_shift": {
                                name: "Change Shift",
                                icon: "edit"
                            },
                        } : {}),

                        ...(!isBreak ? {
                            "remove": {
                                name: "Remove Duty",
                                icon: "delete"
                            },
                        } : {}),
                        ...(isBreak ? {
                            "remove": {
                                name: "Remove Break",
                                icon: "delete"
                            },
                        } : {}),
                        // "remove": {
                        //     name: "Remove Duty",
                        //     icon: "delete"
                        // },
                    };
        if (reporting_type) {
            return false;
        }
        if (is_travel) {
            return false;
        }

        return {
            callback: function (key, opt, e) {
                if (key === "new") {
                    let idString = $(this).attr('id');
                    let parts = idString.split('-');
                    let prefix = parts[0];

                    if (prefix == 'employee') {
                        $('#loader').show();
                        let name = $(this).attr('data-name');
                        let department_id = $(this).attr('data-department_id');
                        let date = $('.dateFilter').val();
                        let airport_id = $('#airport').find(":selected").val();
                        let airport_name = $('#airport').find(":selected").text();
                        let employee_name = name;
                        let employee_id = parts[1];

                        $.ajax({
                            url: "{{ url('api/staff-watch/add-new-employe-form-popup') }}",
                            method: 'GET',
                            data: {
                                'employee_id': employee_id,
                                'employee_name': employee_name,
                                'department_id': department_id,
                                'date': date,
                                'airport_id': airport_id,
                                'airport_name': airport_name
                            },
                            success: function (data) {
                                $('#loader').hide();
                                $("#addNewStaffFormBody").html(data);
                                $("#addNewStaffModalMain").modal('show');
                                $('select[data-control="select2"]').each(function () {
                                    $(this).select2({
                                        dropdownParent: $('.addNewStaffModalMain'),
                                        closeOnSelect: $(this).data('close-on-select') === true,
                                        placeholder: $(this).data('placeholder'),
                                        allowClear: $(this).data('allow-clear') === true
                                    });
                                });
                                $('.dmyDatepicker').datetimepicker({
                                    format: 'd-M-Y',
                                    timepicker: false
                                });
                                initDateTimePicker();
                            },
                            error: function (xhr) {
                                $('#loader').hide();
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message
                                    ? xhr.responseJSON.message
                                    : "Failed to add Flight No ";
                                renderFlasher('error', 'Error', errorMessage);
                            }
                        });
                    }
                }

                if (key === "remove") {
                    var id = $(this).data('roster_service_client_id');
                    $('#loader').show();
                    $.ajax({
                        url: '{{ route('admin.removeEmployeeService') }}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            id: id
                        },
                        success: function () {
                            $('#loader').hide();
                            var inputDate = $(".dateFilter").val();
                            var airlines = jQuery('#airline').val();
                            var airport = jQuery('#airport').val();
                            customMethod(inputDate, airlines, airport);
                            renderFlasher('success', 'Staff Watch', 'staff unassigned from Service');
                        },
                        error: function (xhr) {
                            $('#loader').hide();
                            if (xhr.status === 422) {
                                let errors = JSON.parse(xhr.responseText).errors;
                                let errorMessage = '';
                                for (let key in errors) {
                                    errorMessage += errors[key].join('<br>');
                                }
                                $('#reportResult').html('<div class="alert alert-danger">' + errorMessage + '</div>');
                            } else {
                                alert('An error occurred. Please try again.');
                            }
                        }
                    });
                }

                if (key === "view") {
                    let airline_id = $(this).attr('data-airline_id');
                    if (airline_id) {
                        $('#loader').show();
                        let airport_id = $('#airport').find(":selected").val();
                        let airport_name = $('#airport').find(":selected").text();
                        $.ajax({
                            url: "{{ url('api/staff-watch/view-flight-details') }}",
                            method: 'GET',
                            data: {
                                'airline_id': airline_id,
                                'airport_id': airport_id,
                                'airport_name': airport_name
                            },
                            success: function (data) {
                                $("#viewStaffModalMain").addClass('Width60');
                                $("#viewStaffModalMain").removeClass('Width900');
                                $("#viewStafffFormBody").html(data);
                                $("#viewStaffModalMain").modal('show');
                                $('#loader').hide();
                            },
                            error: function (xhr) {
                                $('#loader').hide();
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message
                                    ? xhr.responseJSON.message
                                    : "Failed to add Flight No ";
                                renderFlasher('error', 'Error', errorMessage);
                            }
                        });
                    }
                }
                if (key === "change_shift") {
                    
                    $('#loader').show();
                    let idString = $(this).attr('id');
                    let parts = idString.split('-');
                    let prefix = parts[0];

                    let roster_service_client_id = $(this).data('roster_service_client_id');
                    let employee_id = parts[1];
                    let date = $('.dateFilter').val();
                    let airport_id = $('#airport').find(":selected").val();
     
                    $.ajax({
                        url: "{{ url('api/staff-watch/change-shift') }}",
                        method: 'GET',
                        data: {
                            roster_service_client_id: roster_service_client_id,
                            employee_id: employee_id,
                            date: date,
                            airport_id: airport_id,
                        },
                        success: function(data) {
                            $("#viewStaffModalMain").addClass('Width60');
                            $("#viewStaffModalMain").removeClass('Width900');
                            $("#viewStafffFormBody").html(data);
                            $("#viewStaffModalMain").modal('show');
                            $('select[data-control="select2"]').each(function() {
                                $(this).select2({
                                  dropdownParent: $('#viewStaffModalMain'),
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
            },
            items: items
        };
    }
});
                // $.contextMenu({
                //     selector: '.context-menu-three',

                //     callback: function(key, opt, e) {
                //         if (key === "new") {
                //             let idString = $(this).attr('id'); // Get the id of the clicked element
                //             let parts = idString.split('-');
                //             let prefix = parts[0];
                //             if (prefix == 'employee') {
                //                 $('#loader').show()
                //                 let name = $(this).attr('data-name');
                //                 let department_id = $(this).attr('data-department_id');
                //                 let date = $('.dateFilter').val()
                //                 let airport_id = $('#airport').find(":selected").val()
                //                 let airport_name = $('#airport').find(":selected").text();
                //                 let employee_name = name;
                //                 let employee_id = parts[1];
                //                 $.ajax({
                //                     url: "{{ url('api/staff-watch/add-new-employe-form-popup') }}",
                //                     method: 'GET',
                //                     data: {
                //                         'employee_id': employee_id,
                //                         'employee_name': employee_name,
                //                         'department_id': department_id,
                //                         'date': date,
                //                         'airport_id': airport_id,
                //                         'airport_name': airport_name
                //                     },
                //                     success: function(data) {
                //                         $('#loader').hide();
                //                         $("#addNewStaffFormBody").html(data);
                //                         $("#addNewStaffModalMain").modal('show');
                //                         $('select[data-control="select2"]').each(function() {
                //                             $(this).select2({
                //                                 dropdownParent: $(
                //                                     '.addNewStaffModalMain'
                //                                 ),
                //                                 closeOnSelect: $(this).data(
                //                                         'close-on-select') ===
                //                                     true,
                //                                 placeholder: $(this).data(
                //                                     'placeholder'),
                //                                 allowClear: $(this).data(
                //                                     'allow-clear') === true
                //                             });
                //                         });
                //                         $('.dmyDatepicker').datetimepicker({
                //                             format: 'd-M-Y',
                //                             timepicker: false
                //                         });
                //                         initDateTimePicker();
                //                     },
                //                     error: function(xhr, status, error) {
                //                         $('#loader').hide();
                //                         var errorMessage = xhr.responseJSON && xhr.responseJSON
                //                             .message ? xhr.responseJSON.message :
                //                             "Failed to add Flight No ";
                //                         renderFlasher(
                //                             'error',
                //                             'Error',
                //                             errorMessage
                //                         );
                //                         // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                //                     }
                //                 });
                //             }
                //         }
                //         if (key === "remove") {
                //             $(this).attr('id');
                //             var id = $(this).data('roster_service_client_id');
                //             $('#loader').show()
                //             $.ajax({
                //                 url: '{{ route('admin.removeEmployeeService') }}',
                //                 type: 'POST',
                //                 data: {
                //                     _token: '{{ csrf_token() }}',
                //                     id: id
                //                 },
                //                 success: function(response) {
                //                     $('#loader').hide();
                //                     var inputDate = $(".dateFilter").val();
                //                     var airlines = jQuery('#airline').val();
                //                     var airport = jQuery('#airport').val();
                //                     customMethod(inputDate, airlines, airport);
                //                     renderFlasher(
                //                         'success', // Type (success/error/warning/info)
                //                         'Staff Watch', // Title
                //                         'staff unassigned from Service' // Message
                //                     );
                //                 },
                //                 error: function(xhr) {
                //                     $('#loader').hide();
                //                     // Handle error
                //                     if (xhr.status === 422) {
                //                         let errors = JSON.parse(xhr.responseText).errors;
                //                         let errorMessage = '';
                //                         for (let key in errors) {
                //                             errorMessage += errors[key].join('<br>');
                //                         }
                //                         $('#reportResult').html(
                //                             '<div class="alert alert-danger">' +
                //                             errorMessage + '</div>');
                //                     } else {
                //                         console.log(xhr.responseText);
                //                         alert('An error occurred. Please try again.');
                //                     }
                //                 }
                //             });
                //             $('#loader').hide();
                //         }
                //         if (key === "view") {
                //             let airline_id = $(this).attr('data-airline_id');
                //             if (airline_id) {
                //                 $('#loader').show();
                //                 let airport_id = $('#airport').find(":selected").val()
                //                 let airport_name = $('#airport').find(":selected").text();
                //                 $.ajax({
                //                     url: "{{ url('api/staff-watch/view-flight-details') }}",
                //                     method: 'GET',
                //                     data: {
                //                         'airline_id': airline_id,
                //                         'airport_id': airport_id,
                //                         'airport_name': airport_name
                //                     },
                //                     success: function(data) {
                //                         $("#viewStaffModalMain").addClass('Width60');
                //                         $("#viewStaffModalMain").removeClass('Width900');
                //                         $("#viewStafffFormBody").html(data);
                //                         $("#viewStaffModalMain").modal('show');
                //                         $('#loader').hide();
                //                     },
                //                     error: function(xhr, status, error) {
                //                         $('#loader').hide();
                //                         var errorMessage = xhr.responseJSON && xhr.responseJSON
                //                             .message ? xhr.responseJSON.message :
                //                             "Failed to add Flight No ";
                //                         renderFlasher(
                //                             'error',
                //                             'Error',
                //                             errorMessage
                //                         );
                //                         // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                //                     }
                //                 });
                //             }
                //         }
                //     },
                //     items: {
                //         "view": {
                //             name: "View All SLA",
                //             icon: "paste"
                //         },
                //         "new": {
                //             name: "Edit Duty",
                //             icon: "add"
                //         },
                //         "remove": {
                //             name: "Remove Duty",
                //             icon: "delete"
                //         }
                //     }

                // });

                $('.context-menu-three').on('click', function(e) {
                    console.log('clicked', this);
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
