<x-fullscreen-layout>

    @section('title')
        Flight Comms
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <script src="assets/plugins/global/plugins.bundle.js"></script>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    @push('styles')
    <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">

    <style>
        .flightCommsLowerTab {
            border-radius: 8px;
            padding: 10px;
        }
        .flightCommsLowerTab .nav-item {
            margin-bottom: 0;
        }
        .flightCommsLowerTab .nav-link {
            color: #495057;
            border: 1px solid #ced4da;
            border-radius: 6px;
            padding: 2px 6px 2px 6px;
            transition: background-color 0.3s, color 0.3s;
        }
        .flightCommsLowerTab .nav-link.active,
        .flightCommsLowerTab .nav-link:hover {
            color: #fff;
        }
        .tab-content {
            overflow: hidden;
        }
        .tab-pane {
            animation: slideIn 0.5s ease-in-out;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        .scroller {
            max-height: 500px;
            overflow-y: scroll
        }
        .darkBlueBtnHover {
            background-color: #032e66 !important;
            border: 2px solid #032e66 !important;
        }
        /*****************CHAT BODY *******************/
        .chat-body .answer.left {
            padding: 0 0 10px 50px;
        }
        .chat-body .answer {
            position: relative;
            max-width: 600px;
            overflow: hidden;
            clear: both;
        }
        .chat-body .answer.left .avatar {
            left: 0;
        }
        .chat .avatar {
            position: absolute;
        }
        .chat .avatar img {
            display: block;
            height: 100%;
        }
        .chat-body .answer .name {
            font-size: 13px;
            line-height: 13px;
            color: #1469f2 !important;
        }
        .chat-body .answer.left .avatar .status {
            right: 4px;
        }
        .chat-body .answer .avatar .status {
            bottom: 0;
        }
        .chat-body .answer.left .text {
            background: #ffe6cb;
            border-radius: 0px 8px 8px 8px;
            min-width: 400px;
            text-align: left !important
        }
        .chat-body .answer .text {
            padding: 2px 10px;
            font-size: 14px;
            line-height: 20px;
            position: relative;
        }
        .chat-body .answer.left .text:before {
            left: -11px;
            top: 0;
            border-right-color: #ffe6cb;
            border-right-width: 13px;
        }
        .chat-body .answer .text:before {
            content: '';
            display: block;
            position: absolute;
            border: 0px solid transparent;
            border-bottom-width: 16px;
        }
        .chat-body .answer.left .time {
            color: #1469f2 !important
        }
        .chat-body .answer .time {
            line-height: 14px;
            position: relative;
            padding-bottom: 1px;
            margin-top: 4px;
            font-size: 12px
        }
        .card .card-body {
            padding: 0.5rem 0.25rem !important;
        }
        .chat-body .answer.right {
            padding: 0 50px 10px 0;
        }
        .chat-body .answer.right .name,
        .chat-body .answer.right .time {
            color: #0808af !important
        }
        .chat-body .answer.right .avatar {
            right: 0;
        }
        .chat-body .answer.right .avatar .status {
            left: 4px;
        }
        .chat-body .answer.right .text {
            background: #c6ebfd;
            border-radius: 8px 0px 8px 8px;
            max-width: 500px;
            min-width: 315px;
            text-align: left !important
        }
        .chat-body .answer.right .text:before {
            right: -9px;
            top: 0;
            border-left-color: #c6ebfd;
            border-left-width: 10px;
        }
        .chat-body .answer.right .time {
            padding-right: 12px;
            color: #ffff;
        }
        .appendme .answer {
            position: relative;
            max-width: 600px;
            overflow: hidden;
            clear: both;
        }
        .appendme .answer.left .avatar {
            left: 0;
        }
        .appendme .answer .avatar {
            bottom: 36px;
        }
        .card .appendme {
            padding: 0.5rem 0.25rem !important;
        }
        .appendme .answer.right {
            padding: 0 58px 10px 0;
        }
        .appendme .answer.right .name,
        .appendme .answer.right .time {
            color: navy !important
        }
        .appendme .answer.right .avatar {
            right: 0;
        }
        .appendme .answer.right .avatar .status {
            left: 4px;
        }
        .appendme .answer.right .text {
            background: #e9f2ff;
            border-radius: 8px 8px 0 8px;
        }
        .appendme .answer.right .text:before {
            right: -30px;
            border-left-color: #e9f2ff;
            border-left-width: 12px;
        }
        .appendme .answer.right .time {
            padding-right: 12px;
            color: #ffff;
        }
        /* End Appending */

        .scroll-y.me-n5.pe-5.h-300px.h-lg-auto {
            max-height: 244px !important;
        }
        /**************ADD FORM ***************/
        .timeline.timeline-5 .timeline-items .timeline-item {
            position: relative;
        }
        /*.timeline.timeline-5 .timeline-items .timeline-item .timeline-desc::before {
            content: "";
            position: absolute;
            width: 6px;
            min-height: 46px;
            background-color: #0040ff;
            top: 0px;
            left: 0px;
        }*/

        .timeline-desc.mt-1.w-350px.defaultLine::before{
            content: "";
            position: absolute;
            width: 7px;
            min-height: 48px;
            background-color: #ffffff;
            border:1px solid #ebecee;
            top: 0px;
            left: 0px;
        }

        .timeline-desc.mt-1.w-350px.lightGrayLine::before{
            content: "";
            position: absolute;
            width: 7px;
            min-height: 48px;
            background-color: #959595;
            border:1px solid #ebecee;
            top: 0px;
            left: 0px;
        }

        .timeline-desc.mt-1.w-350px.redLine::before{
            content: "";
            position: absolute;
            width: 7px;
            min-height: 48px;
            background-color: #eb2226;
            border:1px solid #ebecee;
            top: 0px;
            left: 0px;
        }

        .timeline-desc.mt-1.w-350px.greenLine::before{
            content: "";
            position: absolute;
            width: 7px;
            min-height: 48px;
            background-color: rgb(12, 175, 85)!important;
            border:1px solid #ebecee;
            top: 0px;
            left: 0px;
        }


        .timeline.timeline-5 .timeline-items .timeline-item .timeline-desc.timeline-desc-light-primary::before {
            background-color: #ff0000;
        }
        .timeline.timeline-5 .timeline-items .timeline-item:last-child{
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
        button.btn.m-btn--pill.m-btn--air.btn-flex.fw-bold.btn-sm.m-btn.m-btn--custom {
            padding: 5px 10px 5px 10px !important;
        }
        /* ------------------------------------------------------------------I Start */
        #arr .form-group input {
            width: 58%
        }
        #loading-fleetwatch-data {
            font-size: 11px;
            color: rgb(95, 95, 95);
            margin-left: 20px;
            display: none;
        }
        .leftPanelPinkBtn {
            background-color: #f28d9e !important
        }
        .default-label-staff {
            font-size: 10px !important;
            color: white;
            padding: 1px 3px 1px 3px;
            border-radius: 2px;
        }
        .label-warning-slaStaff {
            background-color: #FF680B !important;
        }
        .label-warning-PlnStaff {
            background-color: #00ab21 !important;
        }
        .label-warning-ActStaff {
            background-color: #007bff !important;
        }
        #pts .y-row {
            font-size: 0.8rem;
            width: 100%;
            text-align: left !important;
            padding-left: 4px;
            border-right: none;
        }
        #pts input.input-field {
            border: none;
            background: #faf8ee;
            width: 100%;
            height: 16px;
            text-align: center !important;
            font-size: 0.83rem;
        }
        #pts select.input-field {
            font-size: 0.8rem;
        }
        .ptsLongCol {
            width: 219px !important;
        }
        .shortInput {
            width: 8% !important;
        }
        .clockDiv {
            background-color: aliceblue;
            width: 100%;
            height: 33px;
        }
        .upperTrc input.input-field {
            width: 77%;
        }
        .upperTrc input.input-field::placeholder {
            padding-left: 5px
        }
        .upperTrc .smallInput {
            width: 51% !important;
        }
        .specialCol {
            background-color: #D5FFBE
        }
        .upperCkin input.input-field {
            margin-bottom: 5px;
            font-size: 0.95rem;
        }
        .upperCkin input.input-field::placeholder {
            font-size: 0.95rem;
        }
        #trc input::placeholder {
            color: black
        }
        .timeline-item.min-h-45px.pb-1:hover {
            background: #ecebf3 !important;
        }
        .leftPanelItem:active {
            background: pink;
        }
        .leftPanelItem {
            background: #ffffac;
        }
        .leftPanelItemActive {
            background: pink;
        }
        .descLogo {
            width: 15%;
        }
        .blueBadge {
            padding: 4px 4px 2px 4px !important;
            border-radius: 0.2rem
        }
        .width100 {
            width: 100% !important;
            font-size: 1rem
        }
        .rightPanelAirlineNo {
            color: #032E66;
        }
        .typemsg {
            border: 1px solid #c0dbfe !important;
            width: 65% !important;
        }
        .width69 {
            width: 69% !important
        }
        .width55 {
            width: 55% !important
        }
        .width88 {
            width: 87.7% !important
        }
        .width76 {
            width: 76% !important
        }
        .tabLowerTrc1 {
            border: 1px solid #032e66 !important
        }
        .tabLowerTrc2 {
            padding: 40px !important !important;
            display: inline-table !important;
        }
        .tabLowerTrc4 input::placeholder {
            color: black !important;
        }
        .tabLowerTrc4trc input::placeholder {
            color: black !important;
        }
        .departureBody {
            background-color: #dcf0ce;
        }
        .arrivalBody {
            background-color: #d2e3f7;
        }
        .square1 {
            background-color: #dcf0ce;
        }
        .square2 {
            background-color: #d2e3f7;
        }
        .popupYellowBodyFlightComm {
            background-color: #FFF9CF;
        }
        .greysmallFeild {
            background: #edeff5;
            height: 20px;
        }
        .checkinUpperField {
            width: 55.5%;
        }
        .checkinUpperFieldsmall {
            width: 40% !important;
        }
        .flatpickr-calendar {
            width: 70px !important;
            font-size: 0.9rem !important
        }
        .flatpickr-am-pm {
            display: none
        }
        .flatpickr-time {
            widows: 65px;
            line-height: 22px !important
        }
        .flatpickr-time input.flatpickr-hour,
        .flatpickr-time input.flatpickr-minute {
            height: 20px !important;
        }
        .flatpickr-time .numInputWrapper {
            height: 20px !important;
        }
        @media (max-width:786px) {
            .ckinTable td {
                font-size: 0.8rem !important
            }
            #arr input {
                width: 100% !important
            }
            .upperTrc input.input-field {
                width: 100%;
            }
            .upperTrc .smallInput {
                width: 100% !important;
            }
            #kt_tab_pane_1 .greysmallFeild {
                width: 15px !important;
            }
            .bookedPaxckinTable {
                margin-top: 100px
            }
            .checkDiv {
                display: block !important
            }
        }
        .bntActive {
            background-color: #3378b9 !important;
            color: white!important;
        }
        .align-items {
            align-items:center !important;
        }
        .badge-success {
            background-color: #44e110 !important;
        }

        .lightBlueBtn {
            background:#075aaa!important;
            color: var(--bs-primary-inverse) !important;
            padding: 2px 4px 2px 4px !important;
            border-radius: 0.2rem;
            font-size:10px;
        }

        .redBtn {
            background:#eb2226!important;
            color: var(--bs-primary-inverse) !important;
            padding: 2px 4px 2px 4px !important;
            border-radius: 0.2rem;
            font-size:10px;
        }
        .redBtn2 {
            background:#eb2226!important;
            color: var(--bs-primary-inverse) !important;
            padding: 0px 4px 0px 4px !important;
            border-radius: 0.2rem;
            font-size:10px;
        }

        .greenBtn {
            background:rgb(12, 175, 85)!important;
            color: var(--bs-primary-inverse) !important;
            padding: 2px 4px 2px 4px !important;
            border-radius: 0.2rem;
            font-size:10px;
        }

        .yellowBtn {
            background:rgb(240, 160, 11)!important;
            color: var(--bs-primary-inverse) !important;
            padding: 2px 4px 2px 4px !important;
            border-radius: 0.2rem;
            font-size:10px;
        }

        .inline-flex {
            display: inline-flex!important;
            align-items: center!important;
        }

        .w-28px{
            width:29px !important;
        }

        .min-h-45px {
            height: 48px !important;
        }

        .h-45px {
            height: 48px !important;
        }

        /* Extra small devices (phones, 600px and down) */
        @media only screen and (max-width: 600px) {
          .leftSide, .rightSide {
            width:100%!important;
          }
        }

        /* Small devices (portrait tablets and large phones, 600px to 768px) */
        @media only screen and (min-width: 601px) and (max-width: 768px) {
          .leftSide, .rightSide {
            width:100%!important;
          }
        }

        /* Medium devices (landscape tablets and small laptops, 769px to 1024px) */
        @media only screen and (min-width: 769px) and (max-width: 1024px) {
          .leftSide{
            width:30%!important;
          }
          .rightSide {
            width:70%!important;
          }
        }

        /* Large devices (laptops/desktops, 1025px and up) */
        @media only screen and (min-width: 1025px) and (max-width: 1440px) {
          .leftSide{
            width:30%!important;
          }
          .rightSide {
            width:70%!important;
          }
        }

        /* Extra large devices (large desktops and monitors, 1441px and up) */
        @media only screen and (min-width: 1441px) {
          .leftSide{
            width:30%!important;
          }
          .rightSide {
            width:70%!important;
          }
        }

        table, td {
            border: none!important;
            border-right: none!important;
        }
        table#flights-container {
            width:100%!important;
        }
        table#flights-container thead {
            display: none !important;
        }
        .mh-21px {
            max-height:21px!important;
        }

        .deleteBtn:disabled {
            background-color: red;
            color: white;
            border: none;
        }
        .editBtn:disabled {
            background-color: rgb(240, 160, 11);
            color: white;
            border: none;
        }
        .bg-gray-300:disabled {
            --bs-bg-rgb-color: var(--bs-gray-300-rgb);
            background-color: var(--bs-gray-300);
        }
        .darkBlueBtnHover:disabled{
            background-color: #032e66 !important;
            border: 2px solid #032e66 !important;
        }
        table#flights-container td {
            padding: 0px;
        }
        .time-position {
            position: relative!important;
            height: 18px!important;
        }

        .time-span-position {
            position: absolute;
            bottom: 0px;
            top:2px;
        }

        /* Additional styling */
        /*.scroll-y {
            overflow-y: auto;
        }*/

        /* Make card-header sticky */
        /*.card-header {
            position: -webkit-sticky;
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: white!important;
        }*/
        .card.card-flush > .card-header {
            border-bottom: 0 !important;
            position: -webkit-sticky;
            position: sticky;
            top: 0;
            z-index: 10;
            background: white;
        }

        .mh-500px {
            max-height:500px!important;
        }

        .w-350px{
            width:340px!important;
        }
    </style>

    @endpush
    <div class="container-fluid">
        <div class="row pt-5">
            <div class="flex-column  mb-10 mb-lg-1 pe-1 leftSide">
                <div class="card card-flush">
                    <div class="card-header p-2 pt-4 mx-1" id="kt_chat_contacts_header">
                        <div class="m-demo__preview m-demo__preview--btn">
                            <div class="input-group input-group-sm mb-3 flightCommsDateContainer">

                                <span class="input-group-text rounded-start darkBlueBtn h-35px border border-dark">
                                    <button id="btn_prev_date" class="btn fw-bold p-0" type="button">
                                        {!! getSvgIcon('duotune/arrows/arr022.svg', 'svg-icon svg-icon-light') !!}
                                    </button>
                                </span>

                                <input class="form-control py-0 px-1 h-35px  dateFilter" id="input_date"
                                    name="go_to_date" value="{{!empty(\Request::get('date'))?\Request::get('date'):date('d-M-Y')}}" style="margin:0px;text-align: center;" type="text">

                                <span class="input-group-text rounded-end darkBlueBtn h-35px  border border-dark">
                                    <button id="btn_next_date" class="btn fw-bold p-0" type="button">
                                        {!! getSvgIcon('duotune/arrows/arr023.svg', 'svg-icon svg-icon-light') !!}
                                    </button>
                                </span>

                                <div class="m-demo__preview m-demo__preview--btn ">
                                    <button type="button" class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 w-65px darkBlueBtnHover dateSubmitButton">Submit</button>

                                    <button type="button" id="today_flights" class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 deleteBtn btn-active-danger btn-active-color-white filterBtn">Today</button>

                                    <button type="button" id="refresh" class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 editBtn btn-active-warning btn-active-color-white">Refresh</button>
                                </div>
                            </div>
                        </div>
                        <div class="m-demo__preview m-demo__preview--btn mb-3 text-dark">
                            <button type="button" id="all_flights" class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 fs-9  bg-gray-300  text-dark  filterBtn" style="margin-left: 0px!important;">All</button>

                            <button type="button" id="arrival_flights" class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 fs-9  bg-gray-300  text-dark filterBtn">Arrivals</button>

                            <button type="button" id="departure_flights" class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 fs-9  bg-gray-300 bntActive text-dark filterBtn">Departures</button>

                            <button type="button" id="cancelled_flight" class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 fs-9  bg-gray-300  text-dark filterBtn">Cancelled</button>

                            <a href="{{route('flight-watch')}}" target="_blank">
                            <button type="button" class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 fs-9  leftPanelPinkBtn btn-active-color-white text-dark">Flight
                                Watch</button>
                            </a>
                        </div>

                        <form class="w-100 position-relative" autocomplete="off">
                            <i class="ki-solid ki-magnifier fs-3 text-gray-500 position-absolute top-50 ms-5 translate-middle-y"><span
                                    class="path1"></span><span class="path2"></span></i>

                            <input type="text" class="py-2 w-100 px-13 rounded" id="search_flight" name="search" value="" placeholder="Filter">
                        </form>

                        <div class="header-container fw-bold" style="height: 20px; margin-top: 10px; font-size: 14px; margin-bottom: 0px; position: relative; display: flex; align-items: center; justify-content: center;width: 100%;">
                            <span style="position: absolute; left: 5px;">Flight Details</span>
                            <span class="text-danger" id="headerDate">Wednesday, 24 July 2024</span>
                        </div>

                        {{-- <div class=" min-h-20px justify-content-center p-0" style="height: 20px;margin-top: 10px;font-size: 14px;margin-bottom: 0px;position: relative;">
                            <p class="fw-bold text-center">
                                <span style="position: absolute;left: 5px;">Flight Details</span> <span class="text-danger" id="headerDate">{{ $today }}</span>
                            </p>
                        </div> --}}
                    </div>
                    <div class="card-body p-1 pt-5" id="kt_chat_contacts_body">
                        <div class="scroll-y me-n5 h-200px h-lg-auto mh-500px" data-kt-scroll="true"
                            data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                            data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_toolbar, #kt_app_toolbar, #kt_footer, #kt_app_footer, #kt_chat_contacts_header"
                            data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_contacts_body"
                            data-kt-scroll-offset="5px">
                            <div class="card card-flush mx-1" id="checking">
                               {{--
                                <div class="card-header min-h-20px justify-content-center p-0" style="height: 20px;margin-top: 8px;font-size: 14px;margin-bottom: 4px;">
                                    <p class="fw-bold text-center">
                                        <span style="position: absolute;left: 5px;">Flight Details</span> <span class="text-danger" id="headerDate">{{ $today }}</span>
                                    </p>
                                </div>
                               --}}

                                <div class="card-body p-0 pt-0">
                                    <div class="timeline timeline-5">
                                        <div class="timeline-items">
                                            <table id="flights-container"></table>
                                            <p align="center" style="padding-top:10px;position: -webkit-sticky;position: sticky !important;bottom: 0;z-index: 10;background: white;height: 31px;"><span id="total-flights"></span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flightcommdetailget rightSide">
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>
    <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>

    <script>
            var loadFlightsInterval;
            function loadFlights(){
                $(".filterBtn, #refresh, .dateSubmitButton, #btn_prev_date,#btn_next_date").attr('disabled', true);
                $('#total-flights').text("");
                var date = $("#input_date").val();
                var tab = $(".filterBtn.bntActive").attr("id") || "";
                var flight_id = "{{\Request::get('flight_id')}}";
                if ($.fn.DataTable.isDataTable('#flights-container')) {
                    $('#flights-container').DataTable().destroy(); //clear(). Clear and destroy the existing DataTable
                    // $('#flights-container tbody').empty(); // Clear the table body only
                }

                $.ajax({
                    url: "{{ route('flight.comms.flightCommsData') }}",
                    method: 'GET',
                    data: {
                        date: date,
                        tab: tab,
                        flight_id: flight_id,
                    },
                    success: function(data) {
                        var totalRecords = data.data.length;

                        var dataTableRecords = $('#flights-container').DataTable({
                            processing: true,
                            data: data.data,
                            columns: [
                                { data: 'timeline_item', name: 'timeline_item', orderable: false, searchable: true }
                            ],
                            paging: false,
                            info: false,
                            searching: true, // Enable searching
                            order: [],
                            drawCallback: function(settings) {
                                // Update the total flights counter with the number of filtered rows
                                var api = this.api();
                                var info = api.page.info();
                                var filteredRecords = api.rows({ filter: 'applied' }).data().length;
                                if(filteredRecords == totalRecords){
                                    var displayMessage = `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights`;
                                } else {
                                    var displayMessage = `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights (Filtered from ${totalRecords} total Flights)`;
                                }
                                $('#total-flights').text(displayMessage);
                            }
                        });

                        // Initial count of total flights
                        $('#total-flights').text(`Showing 1 to ${totalRecords} of ${totalRecords} Flights`);

                        // Search functionality
                        $('#search_flight').on('keyup', function() {
                            dataTableRecords.search($(this).val()).draw();
                        });

                        var searchVal =  $("#search_flight").val();
                        if(searchVal != ""){
                            dataTableRecords.search(searchVal).draw();
                        }

                        $(".filterBtn, #refresh, .dateSubmitButton, #btn_prev_date,#btn_next_date").attr('disabled', false);
                        // Clear existing interval before setting a new one
                        if (loadFlightsInterval) {
                            clearInterval(loadFlightsInterval);
                        }

                        // Set a new interval to reload flights
                        loadFlightsInterval = setInterval(loadFlights, 30000);
                    }
                });
            }
            loadFlights();

            function anyChange(flight_id = null){
                let currentUrl = window.location.href;
                let url = new URL(currentUrl);
                var date = $("#input_date").val();
                let formattedDate = moment.utc(date, "DD-MMM-YYYY").format("dddd, D MMMM YYYY");
                $("#headerDate").text(formattedDate)
                url.searchParams.set('date', date);
                if(flight_id != null){
                    url.searchParams.set('flight_id', flight_id);
                }
                window.history.replaceState(null, null, url);
            }
            anyChange();

            $('.dateFilter').datetimepicker({
                format:'d-M-Y',
                // value: new Date(),
                timepicker:false,
                // onChangeDateTime: function(ct, $i) {
                //     listFlights();
                //     // var formattedDate = moment(ct).format("DMMMYY H:mm").toUpperCase();
                //     // if (formattedDate != "Invalid date") {
                //     //     $(this).parent().find('.datetimepicker-view.active').focus().html(formattedDate).blur();
                //     // }
                //     // $(this).parent().find('.datetimepicker-view.active').css({'display':'flex','align-items':'center'});
                //     // $(this).parent().find('.datetimepicker-view.active').removeClass('active');
                //     // $(this).parent().find('.datetimepicker-input.active').attr('type', 'hidden');
                // }
            });

            $('#btn_prev_date').on('click', function() {
                var currentDate = new Date($('.dateFilter').val());
                currentDate.setDate(currentDate.getDate() - 1);
                formatedDate = formatDate(currentDate)
                $('.dateFilter').val(moment(formatedDate).format("DD-MMM-YYYY"));
                loadFlights();
                anyChange();
            });

            $('#btn_next_date').on('click', function() {
                var currentDate = new Date($('.dateFilter').val());
                currentDate.setDate(currentDate.getDate() + 1);
                formatedDate = formatDate(currentDate)
                $('.dateFilter').val(moment(formatedDate).format("DD-MMM-YYYY"));
                loadFlights();
                anyChange();
            });

            $(document).on("click",'.dateSubmitButton',function(){
                loadFlights();
                anyChange();
            });

            $(document).on("click","#refresh",function(){
                // var currentDate = new Date();
                // var currentDate = moment().utc();
                // $('.dateFilter').val(moment(currentDate).format("DD-MMM-YYYY"));
                $('#search_flight').val("");
                // $("#departure_flights").addClass("bntActive");
                loadFlights();
                anyChange();
            });

            $(document).on("click",".filterBtn",function(){
                var id = "";
                if ($(".filterBtn").hasClass("bntActive")) {
                    id = $(".bntActive").attr('id');
                    $(".filterBtn").removeClass("bntActive");
                }
                if ($(this).attr('id') == "today_flights") {
                    // var currentDate = new Date();
                    var currentDate = moment().utc();
                    $('.dateFilter').val(moment(currentDate).format("DD-MMM-YYYY"));
                    $("#"+id).addClass("bntActive");
                } else {
                    $(this).addClass("bntActive");
                }
                loadFlights();
                anyChange();
            });



        function getQueryParam(param) {
            let urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(param);
        }

        let flightID = getQueryParam('flight_id');
        if (flightID) {
            hit_me(flightID);
        }


        function formatDate(currentDate) {
            var year = currentDate.getFullYear();
            var month = ('0' + (currentDate.getMonth() + 1)).slice(-2);
            var day = ('0' + currentDate.getDate()).slice(-2);
            return formattedDate = year + '-' + month + '-' + day;
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function listFlights(flight_id = ""){
            if ($(".filterBtn").hasClass("bntActive")) {
                var tab = $(".filterBtn.bntActive").attr("id");
            }
            var filterDAte  =   $('.dateFilter').val();
            var search      =   $('#search_flight').val().trim()??"";

            var c_flight_id =   flight_id??"";
            var c_flight_id =   $("#c_flight_id").val()??"";

            $.ajax({
                url: "{{route('flight.comms.flightCommsFilter')}}",
                method: 'GET',
                data: {
                    'date': filterDAte,
                    'tab': tab,
                    'search':search,
                    'flight_id':c_flight_id
                },
                success: function(response) {
                    jQuery('#checking').empty();
                    jQuery('#checking').html(response);
                },
                error: function(xhr, status, error) {
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                        .responseJSON.message : "Failed to remove flight";
                    toastr.error("Error", errorMessage, '');
                }
            });
        }

        var loadChatsInterval;
        function hit_me(flight_id) {
            if ($(".timeline-item").hasClass("leftPanelItemActive")) {
                $(".timeline-item").removeClass("leftPanelItemActive");
            }
            anyChange(flight_id);
            $("#"+flight_id).find('.timeline-item').addClass("leftPanelItemActive ");
            $.ajax({
                type: 'POST',
                url: '/flight-comm/get-flight',
                data: {
                    flight_id: flight_id
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    jQuery('.flightcommdetailget').html(response);
                    // setInterval(get_chat, 2000);
                    get_attach(flight_id);
                    get_chat(flight_id);
                    // listFlights(flight_id);
                    // setTimeout(function() {
                    // }, 2000);

                    if (loadChatsInterval) {
                        clearInterval(loadChatsInterval);
                    }

                    // Set a new interval to reload flights
                    loadChatsInterval = setInterval(get_chat, 10000);
                },
                error: function() {
                    alert('An error occurred while fetching flight details.');
                },
            });
        }

    </script>
    @endpush
</x-fullscreen-layout>
