<x-fullscreen-layout>
    @section('title')
        Staff Watch
    @endsection

    @push('styles')
        <style>
            .ldm-body {background-color: #FFF9CF;min-height: 100px;font-size: 0.8rem;}.pnl-body {background-color: #FFF9CF;min-height: 100px;font-size: 0.8rem;}#input_date {width: 135px;}#flightMessages_filter {display: none;}.buttons-csv {display: none;}.buttons-excel {display: none;}.buttons-pdf {display: none;}.buttons-copy {display: none;}#departure_all_filter {display: none;}#arrival_all_filter {display: none;}#all_flights1_filter {display: none;}.timeline-event.timeline-event-range.ui-widget.ui-state-default {min-width: 80px !important;}.timeline-event.timeline-event-range {border-radius: 5px !important;}.form-select {--bs-form-select-bg-img: none !important;}.select2-container--bootstrap5 .select2-dropdown .select2-results__option {padding: 0.25rem 0.5rem !important;}.select2-container--bootstrap5 .select2-selection__clear {right: 0.5rem !important;}.select2-container--bootstrap5 .select2-dropdown .select2-results__option.select2-results__option--selected:after {right: 0.75rem !important;}.user-label {font-size: 0.8rem !important;line-height: 2px;}@media (min-width: 992px) {.w-lg-140px {width: 138px;}}
            .showAddFlightFields{display:flex !important;}
            table.dataTable tbody td.td-alignment{
                text-align: center;       /* Center content horizontally */
                vertical-align: middle;   /* Center content vertically */
                padding: 0;
            }
            .td-flt-no{
                width: 35px;
                margin: 0 auto;
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
            }
            .td-ac_registration{
                width: 85px;
                margin: 0 auto;
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
            }
            .td-adep{
                width: 25px;
                margin: 0 auto;
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
            }
            .td-STD{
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

            .td-ades{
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
                display: none!important;
                opacity: 0;
            }

            ul#select2-p_outbound_flight_id-results .select2-results__option--selected:after {
                display:none;
            }
            ul#select2-p_outbound_flight_id-results .select2-results__option--selected {
                background: lightgreen;
            }

            ul#select2-p_inbound_flight_id_main-results .select2-results__option--selected:after {
                display:none;
            }
            ul#select2-p_inbound_flight_id_main-results .select2-results__option--selected {
                background: lightgreen;
            }

            ul#select2-up_outbound_flight_id-results .select2-results__option--selected:after {
                display:none;
            }
            ul#select2-up_outbound_flight_id-results .select2-results__option--selected {
                background: lightgreen;
            }

            ul#select2-up_inbound_flight_id_main-results .select2-results__option--selected:after {
                display:none;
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
                max-height:21px!important;
            }
            .lightBlueBtn {
                background:#075aaa!important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size:0.65rem!important;
            }
            .redBtn {
                background:#eb2226!important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size:0.65rem!important;
            }
            .greenBtn {
                background:rgb(12, 175, 85)!important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size:0.65rem!important;
            }
            .yellowBtn {
                background:rgb(240, 160, 11)!important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size:0.65rem!important;
            }

            .dataTables_wrapper .dataTables_scrollHeadInner {
                width: 100% !important; /* Ensures the header width matches the table */
            }

            .dataTables_wrapper .dataTables_scrollHead {
                background-color: #fff; /* Ensure the header has a background color */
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
            .text-white{
                color: #ffff !important
            }
        </style>
    @endpush
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 mb-md-5 mb-xl-12 clearfix">
            <div class="card">
                <div class="card-body">
                    @include('pages.staff-watch.timeline')
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $formSubmitted = false;
            $(function() {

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

            });
        </script>
    @endpush
</x-fullscreen-layout>
