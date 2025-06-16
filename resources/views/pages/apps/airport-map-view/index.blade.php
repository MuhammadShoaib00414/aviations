<x-fullscreen-layout>

    @section('title')
        Map View
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    <!-- <link rel="stylesheet" href="{{ asset('assets/js/custom/timeline/timeline.css') }}"> -->
    <!-- <link rel="stylesheet" href="{{ asset('assets/js/custom/timeline/timeline-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/js/custom/contextmenu/jquery.contextMenu.min.css') }}"> -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>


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

            .last_updated_date_class .last_updated_date {
                display: none !important;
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

            .dataTables_wrapper .table-responsive {
                overflow-x: clip !important;
                -webkit-overflow-scrolling: touch;
            }

            .w-65px.mh-21px {
                width: 50px !important;
            }

            .m-0.d-flex .w-70px {
                width: 55px !important;
            }

            .two.fs-xxl-7.fs-8.text-dark.fw-bold.ps-1.w-65px.inline-flex {
                padding-left: 1.25rem !important;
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
            }

            .favorite-icon {
                top: 2px !important;
                right: 4px !important
            }

            .fweight500 {
                font-weight: 500;
            }

            .gatePost {
                font-size: 1rem !important;
                color: #11769e !important;
                font-weight: 700;
                position: absolute;
                bottom: 60px;
            }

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

            /*.tab-pane {
                                                                                                            animation: slideIn 0.5s ease-in-out;
                                                                                                        }*/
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
                background-color: #2e4362 !important;
                background-color: #2e4362 !important;
                /*            border: 2px solid #032e66 !important;*/
            }

            /*****************CHAT BODY *******************/
            .chat-body .answer.left {
                padding: 0 0 10px 50px;
                max-width: 95% !important;
            }

            .chat-body .answer {
                position: relative;
                overflow: hidden;
                clear: both;
                max-width: 95% !important;
                min-width: 40% !important;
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

            .chat-body .answer.left .name {
                font-size: 13px;
                line-height: 13px;
                color: #c38045 !important;
            }

            .chat-body .answer.right .name {
                font-size: 13px;
                line-height: 13px;
                color: #cf9561 !important;

            }

            .chat-body .answer.left .avatar .status {
                right: 4px;
            }

            .chat-body .answer .avatar .status {
                bottom: 0;
            }

            .chat-body .answer.left .text {
                background: #FFF4E8;
                border-radius: 0px 8px 8px 8px;
                /*            min-width: 400px;*/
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
                border-right-color: #FFF4E8;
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
                padding: 0.5rem 0.25rem;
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
                background: #E6F6FE;
                border-radius: 8px 0px 8px 8px;
                /*max-width: 500px;
                                                                                                            min-width: 315px;*/
                text-align: left !important
            }

            .chat-body .answer.right .text:before {
                right: -9px;
                top: 0;
                border-left-color: #E6F6FE;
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

            .scroll-y.me-n5.h-200px.h-lg-auto.mh-500px {
                /*            flex-grow: 1;*/
                /*  overflow-y: auto;*/
                max-height: 73vh !important;
            }

            .scroll-y.chat_body.h-480px {
                height: 64vh !important;
            }

            /**************ADD FORM ***************/
            .timeline.timeline-5 .timeline-items .timeline-item {
                position: relative;
            }

            .chat-datetime {
                font-size: 10px !important;
            }

            .message-text {
                font-size: 12px !important;
            }

            .w-350px {
                width: 370xp !important;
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

            .timeline-desc.mt-1.cancelled.defaultLine::before {
                content: "";
                position: absolute;
                width: 7px;
                min-height: 67px;
                background-color: #ffffff;
                border: 1px solid #ebecee;
                top: 0px;
                left: 0px;
            }

            .timeline-desc.mt-1.w-370px.lightGrayLine::before {
                content: "";
                position: absolute;
                width: 7px;
                min-height: 48.75px;
                background-color: #959595;
                border: 0.2px solid #ebecee;
                top: 0px;
                left: 0px;
            }

            .timeline-desc.mt-1.cancelled.lightGrayLine::before {
                content: "";
                position: absolute;
                width: 7px;
                min-height: 67px;
                background-color: #959595;
                border: 1px solid #ebecee;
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


            .timeline.timeline-5 .timeline-items .timeline-item .timeline-desc.timeline-desc-light-primary::before {
                background-color: #ff0000;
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

            .numInput.flatpickr-hour,
            .numInput.flatpickr-minute {
                border: 0px !important
            }

            .flatpickr-time {
                position: absolute;
                top: -21px;
                left: 22px;
                background-color: rgb(255 255 218);
            }

            .ptsLongCol {
                width: 219px !important;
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

            /* .leftPanelItem:active {
                                            background: pink;
                                        } */

            .leftPanelItem {
                background: #ffffac;
            }

            .cancelled-cross {
                background: pink !important;
                cursor: not-allowed !important;
                border-color: #000;
                border-width: 2px;
                /* border-radius: 5px; */
                box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);
            }

            .cancelled-cross::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-image: url("data:image/svg+xml,%3Csvg%20width%3D%22100%25%22%20height%3D%22100%25%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cline%20x1%3D%220%22%20y1%3D%220%22%20x2%3D%22100%25%22%20y2%3D%22100%25%22%20stroke%3D%22red%22%20stroke-width%3D%222%22%20/%3E%3Cline%20x1%3D%220%22%20y1%3D%22100%25%22%20x2%3D%22100%25%22%20y2%3D%220%22%20stroke%3D%22red%22%20stroke-width%3D%222%22%20/%3E%3C/svg%3E");
                pointer-events: none;
                cursor: not-allowed !important;
            }


            .descLogo {
                width: 15%;
            }

            .blueBadge {
                padding: 4px 4px 2px 4px !important;
                border-radius: 0.2rem
            }

            .w-100 {
                width: 100% !important;
                font-size: 1rem
            }

            .rightPanelAirlineNo {
                color: #e82a2a;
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
                padding: 40px !important;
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
                background: #edeff5 !important;
                height: 20px;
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

            .align-items {
                align-items: center !important;
            }

            .badge-success {
                background-color: #44e110 !important;
            }

            .lightBlueBtn {
                background: #075aaa !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 10px;
            }

            .redBtn {
                background: #eb2226 !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 10px;
            }

            .redBtn2 {
                background: #eb2226 !important;
                color: var(--bs-primary-inverse) !important;
                padding: 0px 4px 0px 4px !important;
                border-radius: 0.2rem;
                width: 107px;
                margin-top: 2px;
                font-size: 10px;
            }

            .greenBtn {
                background: rgb(12, 175, 85) !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 10px;
            }

            .yellowBtn {
                background: rgb(240, 160, 11) !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 10px;
            }

            .inline-flex {
                display: inline-flex !important;
                align-items: center !important;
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

            .ps-2.text-dark.fs-xxl-8.fs-9.w-75px.fw-semibold.time-position.mt-1 {
                width: 60px !important;
            }

            .text-danger.fw-semibold.fs-xxl-8.fs-9 {
                font-size: 0.7rem !important;
            }

            .text-success.fw-semibold.fs-xxl-8.fs-9 {
                font-size: 0.7rem !important;
            }

            .text-danger.fw-semibold.fs-xxl-8.fs-9 span {
                bottom: 2px !important
            }

            .text-success.fw-semibold.fs-xxl-8.fs-9 span {
                bottom: 2px !important
            }

            /* Extra small devices (phones, 600px and down) */
            @media only screen and (max-width: 600px) {

                .leftSide,
                .rightSide {
                    width: 100% !important;
                }
            }

            /* Small devices (portrait tablets and large phones, 600px to 768px) */
            @media only screen and (min-width: 601px) and (max-width: 768px) {

                .leftSide,
                .rightSide {
                    width: 100% !important;
                }
            }

            /* Medium devices (landscape tablets and small laptops, 769px to 1024px) */
            @media only screen and (min-width: 769px) and (max-width: 1024px) {
                .leftSide {
                    width: 30% !important;
                }

                .rightSide {
                    width: 70% !important;
                }
            }

            /* Large devices (laptops/desktops, 1025px and up) */
            @media only screen and (min-width: 1025px) and (max-width: 1440px) {
                .leftSide {
                    width: 30% !important;
                }

                .rightSide {
                    width: 70% !important;
                }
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

            /*Message box styling*/
            .image-box {
                display: inline-block;
                /* Allows the box to adjust based on content */
                max-width: 100px;
                /* Set a maximum width for the image box */
                border: 1px solid #ccc;
                /* Border around the image box */
                border-radius: 8px;
                /* Rounded corners */
                overflow: hidden;
                /* Ensures content does not overflow */
                margin: 10px;
                /* Space around the image box */
                text-align: center;
                /* Center the caption text */
                background-color: #f8f9fa;
                /* Optional: background color */
            }

            .image-content {
                width: 100px;
                /* Makes the image responsive */
                height: 100px;
                /* Maintains aspect ratio */
            }

            .image-caption {
                padding: 3px;
                /* Space around the caption */
                font-size: 0.9em;
                /* Smaller font size for the caption */
                color: #333;
                /* Caption text color */
                text-transform: uppercase;
            }

            /*Message box styling*/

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

            .darkBlueBtnHover:disabled {
                background-color: #2e4362 !important;
                border: 2px solid #2e4362 !important;
                background-color: #2e4362 !important;
                border: 2px solid #2e4362 !important;
            }

            table#flights-container td {
                padding: 0px;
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

            /* Additional styling */
            /*.scroll-y {
                                                                                                            overflow-y: auto;
                                                                                                        }*/

            /* Make card-header sticky */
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

            .w-350px {
                width: 340px !important;
            }

            a .filterBtn:hover {
                background-color: var(--bs-gray-300);
            }

            .leftSideSticky {
                position: -webkit-sticky !important;
                position: sticky;
                top: 0;
                z-index: 10;
                background: white;
            }

            #kt_chat_messenger_header {
                position: -webkit-sticky !important;
                position: sticky;
                top: 0;
                z-index: 10;
                background: white;
            }

            /*.cfgHeading, .bkdHeading, .actHeading {
                                                                                                            font-weight:700!important;
                                                                                                            color: rgb(12, 175, 85)!important;
                                                                                                        }*/
            .flatpickr-calendar {
                width: 70px !important;
                font-size: 0.9rem !important;
            }

            .hasTime {
                width: 190px !important;
            }

            .tab-pane {
                transition: none !important;
            }

            .header-container {
                height: 20px;
                margin-top: 10px;
                font-size: 14px;
                margin-bottom: 10px;
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                width: 100%;
            }

            .total-flights-heading {
                text-align: center;
                padding-top: 10px;
                position: -webkit-sticky;
                position: sticky !important;
                bottom: 0;
                z-index: 10;
                background: white;
                margin-bottom: 0px;
                margin-top: 0px;
            }

            .tab-content {
                overflow: unset;
            }

            .w-72px {
                width: 72px !important;
            }

            #allArrivalsFlightTable tr,
            #allDeparturesFlightTable tr,
            #allFlightTable tr,
            #cancelledFlightTable tr {
                background-color: transparent !important
            }

            #allArrivalsFlightTable th,
            #allDeparturesFlightTable th,
            #allFlightTable th,
            #cancelledFlightTable th {
                background-color: transparent !important
            }

            table.table.chat-table {
                margin-bottom: 0px;
            }

            table.table.chat-table thead {
                height: 0px !important;
                border-bottom: 1px solid slategrey;
            }

            table.table.chat-table th {
                padding-top: 0px !important;
                padding-bottom: 0px !important;
                padding-right: 8px;
                padding-left: 8px;
                font-weight: 500;
                font-size: 11px;
            }

            table.table.chat-table td {
                padding-left: 8px;
                padding-right: 8px;
                font-size: 11px;
                padding-top: 0;
                padding-bottom: 0;
                font-weight: 300 !important;
            }

            .chat-table td .border {
                border: 1px solid black !important;
                padding: 5px !important;
                border-radius: 5px !important;
            }

            .chat-table tr.border {
                border-bottom: 1px solid #80808080 !important;
            }

            .messageFromRight {
                font-size: 9px;
                text-align: left;
                border: 1px solid #93BAF9;
                padding: 0px 4px;
                border-radius: 5px;
                height: 20px !important;
                margin-top: 3px;
                font-weight: bolder;
                display: inline-block;
            }

            .messageFromLeft {
                font-size: 9px;
                text-align: right;
                border: 1px solid #93BAF9;
                padding: 0px 4px;
                border-radius: 5px;
                height: 20px;
                margin-top: 3px;
                font-weight: bolder;
                display: inline-block;
                float: right;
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

            .timeline-items td {
                padding: 0px !important;
            }

            .img-thumbnail {
                cursor: pointer;
                /* Changes the cursor to a hand icon on hover */
            }

            .textWrap {
                white-space: nowrap;
                width: 98%;
                overflow: hidden;
                text-overflow: ellipsis;
                position: absolute;
            }

            #sodTable tr {
                background-color: white !important;
            }

            .numInputWrapper span:after {
                right: 1px !important;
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
        </style>
    @endpush

    <input class="form-control py-0 px-1 h-30px dateFilter" id="input_date" name="go_to_date"
        value="{{ !empty(\Request::get('date')) ? \Request::get('date') : date('d-M-Y') }}"
        style="margin:0px;text-align: center;font-size: 14px;display: none;" type="text">
    <div class="row">
        <div class="col-lg-3 col-sm-6 px-0">
            <div class="acheduleDiv">
                <div
                    class="d-flex justify-content-center flex-column align-items-center darkbluebgs text-light h-100px">
                    <div class="mt-5">
                        ARRIVALS
                    </div>
                    <div class="selected-airport mt-6">
                        ALL
                    </div>
                </div>

                <div class="tab-pane bg-color-white w-100 arrivalFlightTab" id="ArrivalsFlightTab">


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
        <div class="col-lg-6 col-sm-6 px-lg-0">
            <div
                class="mainHead darkbluebgs text-center p-3 text-light h-100px d-flex justify-content-center flex-column align-items-center">
                <div class="text-center mb-2 fs-3">
                    <a href="javascript:void(0)"
                        class="airport-link text-light {{ !request()->has('airport_id') ? 'fw-bold text-primary' : '' }}"
                        data-airport-id="all">ALL</a>
                    @if (count($airports) > 0)
                        |
                    @endif
                    @foreach ($airports as $airport)
                        <a href="javascript:void(0)"
                            class="airport-link text-light {{ request()->airport_id == $airport->id ? 'fw-bold text-primary' : '' }}"
                            data-airport-id="{{ $airport->id }}">{{ $airport->iata_code }}</a>
                        @if (!$loop->last)
                            |
                        @endif
                    @endforeach
                </div>
                <p class="mb-1">Last updated {{ $lastUpdatedTime }} </p>
                <div
                    class="midHead text-light d-flex justify-content-between w-100 align-items-center position-relative">
                    <!-- Centered Date/Time Block -->
                    <div class="position-absolute start-50 translate-middle-x w-475px text-center">
                        <span
                            class="text-white">{{ !empty(\Request::get('date')) ? \Request::get('date') : date('l, d-M-Y') }}</span>
                        <span class="px-2 timeNow" id="timeNow"></span>
                    </div>

                    <!-- Right Corner Search Block -->
                    <div class="ms-auto d-flex w-150px justify-content-end pe-15 mt-1">
                        <label class="me-2">Search</label>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6 h-20px searchFlight cursor-pointer">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                </div>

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
        <div class="col-lg-3 col-sm-6 px-0">
            <div class="">
                <div class="scheduleDiv">
                    <div
                        class="d-flex justify-content-center flex-column align-items-center darkbluebgs text-light h-100px">
                        <div class="mt-5">
                            DEPARTURES
                        </div>
                        <div class="selected-airport mt-6">
                            ALL
                        </div>
                    </div>

                    <div class="tab-pane active bg-color-white w-100 departureFlightTab" id="DeparturesFlightTab">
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

    <!-- Airport Map Modal -->
    <div class="modal fade" id="airportMapModal" tabindex="-1" aria-labelledby="airportMapModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="airportMapModalLabel">Airport Map</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0" style="height: 80vh;">
                    <!-- Loading indicator -->
                    <div id="airportMapLoading" class="d-flex justify-content-center align-items-center"
                        style="height: 100%; background-color: #f8f9fa;">
                        <div class="text-center">
                            <div class="spinner-border text-primary mb-3" role="status"
                                style="width: 3rem; height: 3rem;">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <div class="h5 text-muted">Loading Airport Map...</div>
                            <div class="text-muted">Please wait while we load the airport layout</div>
                        </div>
                    </div>
                    <!-- Iframe (initially hidden) -->
                    <iframe id="airportMapFrame" 
                            class="d-none w-100 h-100" 
                            style="border: none; height: 100%;"
                            sandbox="allow-scripts allow-same-origin allow-popups allow-forms"
                            allow="fullscreen"
                            referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <a id="openInNewTab" href="#" target="_blank" class="btn btn-primary">Open in New Tab</a>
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
                url.searchParams.delete('date');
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
                $(".timeline-item").removeClass("leftPanelItemActive");
                $("#" + flight_id).find('.timeline-item').addClass("leftPanelItemActive");

                let currentUrl = window.location.href;
                let url = new URL(currentUrl);
                url.searchParams.set('flight_id', flight_id);
                window.history.replaceState(null, null, url);

                $.ajax({
                    type: 'POST',
                    url: '/flight-comm/get-flight',
                    data: {
                        flight_id: flight_id
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        $('.flightcommdetailget').empty();
                        $('.flightcommdetailget').html(response);

                        if (loadChatsInterval) {
                            clearInterval(loadChatsInterval);
                        }

                        firstLoad = 0;
                        get_chat(flight_id);
                        seenMessage(flight_id);
                        // get_attach(flight_id);
                        loadChatsInterval = setInterval(function () {
                            get_chat(flight_id);
                        }, 5000000);

                    },
                    error: function () {
                        alert('An error occurred while fetching flight details.');
                    },
                });
            }
        </script>
    @endpush
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            var countryName = "{{ $country_name }}";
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

            // Get coordinates for the selected location, default to Germany if not found
            var mapConfig = locationCoordinates[countryName] || {
                lat: 51.1657,
                lng: 10.4515,
                zoom: 6
            };

            // Initialize map with dynamic coordinates
            var map = L.map('map', {
                attributionControl: false // We'll add our own attribution control
            }).setView([mapConfig.lat, mapConfig.lng], mapConfig.zoom);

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

            // Store initial zoom level and set minimum zoom limit
            var initialZoom = mapConfig.zoom;
            var minZoom = Math.max(1, initialZoom - 4); // 4 steps down from initial zoom
            var maxZoom = 18; // Maximum zoom level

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
                `;

                // Function to update button states
                function updateZoomButtons() {
                    var currentZoom = map.getZoom();
                    var zoomInBtn = document.getElementById('zoom-in-btn');
                    var zoomOutBtn = document.getElementById('zoom-out-btn');

                    if (zoomInBtn && zoomOutBtn) {
                        // Disable zoom in if at max zoom
                        if (currentZoom >= maxZoom) {
                            zoomInBtn.disabled = true;
                            zoomInBtn.style.opacity = '0.5';
                            zoomInBtn.style.cursor = 'not-allowed';
                        } else {
                            zoomInBtn.disabled = false;
                            zoomInBtn.style.opacity = '1';
                            zoomInBtn.style.cursor = 'pointer';
                        }

                        // Disable zoom out if at minimum zoom (4 steps from initial)
                        if (currentZoom <= minZoom) {
                            zoomOutBtn.disabled = true;
                            zoomOutBtn.style.opacity = '0.5';
                            zoomOutBtn.style.cursor = 'not-allowed';
                        } else {
                            zoomOutBtn.disabled = false;
                            zoomOutBtn.style.opacity = '1';
                            zoomOutBtn.style.cursor = 'pointer';
                        }
                    }
                }

                // Add click handlers
                setTimeout(function () {
                    var zoomInBtn = document.getElementById('zoom-in-btn');
                    var zoomOutBtn = document.getElementById('zoom-out-btn');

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

                    // Initial button state update
                    updateZoomButtons();

                    // Update button states on zoom changes
                    map.on('zoomend', updateZoomButtons);
                }, 100);

                return div;
            };

            customZoomControl.addTo(map);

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

            // Check if two rectangles overlap
            function rectanglesOverlap(rect1, rect2) {
                return !(rect1.right < rect2.left ||
                    rect2.right < rect1.left ||
                    rect1.bottom < rect2.top ||
                    rect2.bottom < rect1.top);
            }

            // Calculate position near aircraft tail based on rotation
            function calculateTailPosition(rotation, distance = 60) {
                // Convert rotation to radians and adjust for tail position (180 degrees from nose)
                const tailAngle = ((rotation + 180) % 360) * (Math.PI / 180);

                // Calculate offset with precise distance for tail alignment
                return {
                    x: Math.cos(tailAngle) * distance,
                    y: Math.sin(tailAngle) * distance
                };
            }

            // Find best position for badge to avoid collisions
            function findBestBadgePosition(marker, existingBadges, map, aircraftRotation = 0) {
                const markerPoint = map.latLngToContainerPoint(marker.getLatLng());
                const BADGE_WIDTH = 120;
                const BADGE_HEIGHT = 25;
                const MIN_SPACING = 20; // Increased spacing
                const BASE_DISTANCE = 80; // Increased base distance
                const MAX_ATTEMPTS = 24; // More position attempts

                // Define multiple position strategies
                const strategies = [
                    // Strategy 1: Tail-based positioning with rotation
                    {
                        name: 'tail',
                        generatePositions: function () {
                            const positions = [];
                            const tailAngle = ((aircraftRotation + 180) % 360) * (Math.PI / 180);

                            // Multiple distances from aircraft
                            for (let distance = BASE_DISTANCE; distance <= BASE_DISTANCE * 2; distance +=
                                20) {
                                // Multiple angles around the tail
                                for (let angleOffset = -60; angleOffset <= 60; angleOffset += 15) {
                                    const angle = tailAngle + (angleOffset * Math.PI / 180);
                                    const offset = {
                                        x: Math.cos(angle) * distance,
                                        y: Math.sin(angle) * distance
                                    };

                                    positions.push({
                                        anchor: [60 - offset.x, 15 - offset.y],
                                        offset: offset,
                                        distance: distance,
                                        angle: angleOffset
                                    });
                                }
                            }
                            return positions;
                        }
                    },

                    // Strategy 2: Cardinal directions
                    {
                        name: 'cardinal',
                        generatePositions: function () {
                            const positions = [];
                            const directions = [{
                                x: 0,
                                y: -1,
                                name: 'top'
                            }, // Top
                            {
                                x: 1,
                                y: 0,
                                name: 'right'
                            }, // Right
                            {
                                x: 0,
                                y: 1,
                                name: 'bottom'
                            }, // Bottom
                            {
                                x: -1,
                                y: 0,
                                name: 'left'
                            } // Left
                            ];

                            for (let distance = BASE_DISTANCE; distance <= BASE_DISTANCE * 2; distance +=
                                30) {
                                directions.forEach(dir => {
                                    const offset = {
                                        x: dir.x * distance,
                                        y: dir.y * distance
                                    };

                                    positions.push({
                                        anchor: [60 - offset.x, 15 - offset.y],
                                        offset: offset,
                                        distance: distance,
                                        direction: dir.name
                                    });
                                });
                            }
                            return positions;
                        }
                    },

                    // Strategy 3: Spiral positioning
                    {
                        name: 'spiral',
                        generatePositions: function () {
                            const positions = [];
                            let angle = 0;
                            let distance = BASE_DISTANCE;

                            for (let i = 0; i < 16; i++) {
                                const radians = angle * Math.PI / 180;
                                const offset = {
                                    x: Math.cos(radians) * distance,
                                    y: Math.sin(radians) * distance
                                };

                                positions.push({
                                    anchor: [60 - offset.x, 15 - offset.y],
                                    offset: offset,
                                    distance: distance,
                                    angle: angle
                                });

                                angle += 22.5; // 16 positions around circle
                                if (i % 8 === 7) distance += 25; // Increase distance every 8 positions
                            }
                            return positions;
                        }
                    }
                ];

                // Test all position strategies
                for (let strategy of strategies) {
                    const positions = strategy.generatePositions();

                    for (let position of positions) {
                        const testPoint = {
                            x: markerPoint.x + position.offset.x,
                            y: markerPoint.y + position.offset.y
                        };

                        const testRect = {
                            left: testPoint.x - BADGE_WIDTH / 2 - MIN_SPACING,
                            top: testPoint.y - BADGE_HEIGHT / 2 - MIN_SPACING,
                            right: testPoint.x + BADGE_WIDTH / 2 + MIN_SPACING,
                            bottom: testPoint.y + BADGE_HEIGHT / 2 + MIN_SPACING
                        };

                        // Check if position is within map bounds
                        const mapSize = map.getSize();
                        if (testRect.left < 0 || testRect.top < 0 ||
                            testRect.right > mapSize.x || testRect.bottom > mapSize.y) {
                            continue; // Skip positions outside map
                        }

                        // Check for collisions with existing badges
                        let collides = false;
                        for (let existingBadge of existingBadges) {
                            if (rectanglesOverlap(testRect, existingBadge.rect)) {
                                collides = true;
                                break;
                            }
                        }

                        if (!collides) {
                            return {
                                anchor: position.anchor,
                                className: 'badge-tail',
                                rect: testRect,
                                strategy: strategy.name,
                                position: position
                            };
                        }
                    }
                }

                // Ultimate fallback - force position above aircraft with dynamic spacing
                const fallbackDistance = BASE_DISTANCE + (existingBadges.length * 40);
                const fallbackRect = {
                    left: markerPoint.x - BADGE_WIDTH / 2 - MIN_SPACING,
                    top: markerPoint.y - fallbackDistance - BADGE_HEIGHT - MIN_SPACING,
                    right: markerPoint.x + BADGE_WIDTH / 2 + MIN_SPACING,
                    bottom: markerPoint.y - fallbackDistance + MIN_SPACING
                };

                return {
                    anchor: [60, 15 + fallbackDistance],
                    className: 'badge-tail',
                    rect: fallbackRect,
                    strategy: 'fallback'
                };
            }

            // Create aircraft icon function
            function createAircraftIcon(rotation = 0) {
                return L.icon({
                    iconUrl: '/aircraft.png',
                    iconSize: [28, 28],
                    iconAnchor: [14, 14],
                    className: 'aircraft-icon'
                });
            }

            // Create airport icon function
            function createAirportIcon(isHandlingAirport = false) {
                const iconSize = isHandlingAirport ? [20, 20] : [16, 16];
                const iconAnchor = isHandlingAirport ? [10, 10] : [8, 8];
                const className = isHandlingAirport ? 'airport-icon handling-airport' : 'airport-icon regular-airport';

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
            var purpleIcon = createAircraftIcon();
            var blueIcon = createAircraftIcon();
            var cyanIcon = createAircraftIcon();

            // Flight data - use existing data if available
            var flightData = JSON.parse('{!! addslashes(json_encode($loginLocations)) !!}');

            // Airport data for displaying all airports
            var allAirportsData = JSON.parse('{!! addslashes(json_encode($allAirports)) !!}');

            var markers = {};
            var airportMarkers = {};
            var existingBadges = []; // Track badge positions for collision detection

            function createMarkerWithLabel(point, iconColor, index) {
                console.log('point createMarkerWithLabel', point.tooltip_html_2);

                // Calculate aircraft rotation towards destination using schd_to
                let rotation = 0;
                let rotationSource = 'none';

                if (point.flight_position?.schd_to && point.airport_coordinates) { 
                    const destAirportCode = point.flight_position.schd_to;
                    const destAirport = point.airport_coordinates[destAirportCode];
                   
                    console.log('point.flight_position.lat', point.flight_position.lat);
                    console.log('point.flight_position.lon', point.flight_position.lon);
                    console.log('destAirport.lat', destAirport.lat);
                    console.log('destAirport.lng', destAirport.lng);
                    if (destAirport) {
                        rotation = calculateBearing(
                            point.flight_position.lat,
                            point.flight_position.lon,
                            destAirport.lat,
                            destAirport.lng
                        );
                        rotationSource = `destination ${destAirportCode}`;
                        console.log(`Aircraft ${point.flight_position.flight_id || index} rotating towards ${destAirportCode}: ${rotation}°`);
                    } else {
                        console.log(`Destination airport ${destAirportCode} not found in coordinates for flight ${point.flight_position.flight_id || index}`);
                    }
                } else {
                    console.log(`Missing schd_to or airport_coordinates data for flight ${point.flight_position.flight_id || index}`);
                }

                // Fallback: use flight heading if available
                if (rotation === 0 && point.flight_position?.heading) {
                    rotation = parseFloat(point.flight_position.heading);
                    rotationSource = 'flight heading';
                    console.log(`Using flight heading for aircraft ${point.flight_position.flight_id || index}: ${rotation}°`);
                }

                // Another fallback: use track if available
                if (rotation === 0 && point.flight_position?.track) {
                    rotation = parseFloat(point.flight_position.track);
                    rotationSource = 'flight track';
                    console.log(`Using flight track for aircraft ${point.flight_position.flight_id || index}: ${rotation}°`);
                }

                // Store rotation source for debugging
                if (point.flight_position) {
                    point.flight_position.rotationSource = rotationSource;
                }

                // Create marker with calculated rotation using leaflet-rotatedmarker
                const aircraftIcon = createAircraftIcon();
                const marker = L.marker([point.flight_position.lat, point.flight_position.lon], {
                    icon: aircraftIcon,
                    rotationAngle: rotation, // Use leaflet-rotatedmarker rotation
                    rotationOrigin: 'center center',
                    zIndexOffset: 2000 // Much higher z-index to ensure aircraft is always on top
                });

                // Find best position for badge to avoid collisions (pass rotation for tail calculation)
                const badgePosition = findBestBadgePosition(marker, existingBadges, map, rotation);

                // Create label using L.divIcon with calculated position and lower z-index
                const label = L.marker([point.flight_position.lat, point.flight_position.lon], {
                    icon: L.divIcon({
                        className: `flight-label ${badgePosition.className}`,
                        html: point.tooltip_html_2,
                        iconSize: [120, 25],
                        iconAnchor: badgePosition.anchor
                    }),
                    zIndexOffset: 100 // Much lower z-index than aircraft
                });

                // Set rotation using leaflet-rotatedmarker and apply z-index
                marker.setRotationAngle(rotation);

                setTimeout(() => {
                    const iconElement = marker.getElement();
                    if (iconElement) {
                        iconElement.style.zIndex = '2001'; // Ensure aircraft stays on top
                        iconElement.style.position = 'relative';
                        console.log(`Applied rotation ${rotation}° to aircraft using leaflet-rotatedmarker`);
                    }

                    // Ensure label has lower z-index
                    const labelElement = label.getElement();
                    if (labelElement) {
                        labelElement.style.zIndex = '100';
                        labelElement.style.position = 'relative';
                    }
                }, 100);

                // Store badge position for future collision detection
                existingBadges.push({
                    rect: badgePosition.rect,
                    marker: marker,
                    label: label,
                    rotation: rotation
                });

                // Create a layer group with marker added after label to ensure proper layering
                const group = L.layerGroup([label, marker]); // Label first, marker second for proper z-index

                // Add popup to marker
                const tooltipContent = $(point.content).attr('title');
                marker.bindPopup(tooltipContent || point.content, {
                    maxWidth: 300,
                    autoPan: true,
                    className: 'custom-popup'
                });

                marker.on('mouseover', function (e) {
                    this.openPopup();
                    // Ensure aircraft stays on top during hover
                    if (this.getElement()) {
                        this.getElement().style.zIndex = '2002';
                    }
                });

                marker.on('mouseout', function (e) {
                    this.closePopup();
                    // Restore normal z-index
                    if (this.getElement()) {
                        this.getElement().style.zIndex = '2001';
                    }
                });

                return group;
            }

            // Add aircraft markers with labels to map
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

                    const markerGroup = createMarkerWithLabel(point, iconColor, index);
                    markerGroup.addTo(map);

                    // Use index as unique identifier since flight_id might not be available
                    const markerId = point.flight_position?.flight_id || `marker_${index}`;
                    markers[markerId] = markerGroup;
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
                        <h6 class="mb-2">${airport.name}</h6>
                        <div class="airport-details">
                            <div><strong>IATA:</strong> ${airport.iata_code || 'N/A'}</div>
                            <div><strong>ICAO:</strong> ${airport.icao_code || 'N/A'}</div>
                            <div><strong>City:</strong> ${airport.city || 'N/A'}</div>
                            <div><strong>Country:</strong> ${airport.country || 'N/A'}</div>
                            ${isHandlingAirport ? '<div class="handling-badge">Handling Airport</div>' : ''}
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

                // Open modal with OpenAirportMap iframe on click
                marker.on('click', function () {
                    const icaoCode = airport.icao_code;
                    if (icaoCode) {
                        // Update modal title
                        document.getElementById('airportMapModalLabel').textContent = `${airport.name} (${icaoCode}) - Airport Map`;

                        // Show loading indicator and hide iframe
                        const loadingDiv = document.getElementById('airportMapLoading');
                        const iframe = document.getElementById('airportMapFrame');
                        const openInNewTabBtn = document.getElementById('openInNewTab');

                        // Reset modal state
                        loadingDiv.classList.remove('d-none');
                        iframe.classList.add('d-none');
                        iframe.src = ''; // Clear previous src

                        // URLs for API and map
                      
                        const apiUrl = `https://openairportmap.org/api/airport/${icaoCode}`;
                        const mapUrl = `https://openairportmap.org/${icaoCode}`;
                        const mapUrlWithCoords = `https://openairportmap.org/${icaoCode}#map=16.75/-3.583198/143.669081`;
                        openInNewTabBtn.href = mapUrlWithCoords;

                        // Show the modal using Bootstrap's modal API
                        const modal = new bootstrap.Modal(document.getElementById('airportMapModal'));
                        modal.show();

                        // First, call the API to validate airport data exists
                        fetch(apiUrl)
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                                }
                                return response.json();
                            })
                            .then(data => {
                                // Check if airport data exists (has elements)
                                if (!data.elements || data.elements.length === 0) {
                                    throw new Error('No airport data found');
                                }

                                console.log(`Airport ${icaoCode} validated - found ${data.elements.length} elements`);

                                // Update loading message to show API validation success
                                loadingDiv.innerHTML = `
                                    <div class="text-center">
                                        <div class="spinner-border text-success mb-3" role="status" style="width: 3rem; height: 3rem;">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <div class="h5 text-success">Airport Data Found!</div>
                                        <div class="text-muted">Loading airport map with ${data.elements.length} elements...</div>
                                    </div>
                                `;

                                                            // Load iframe after API validation
                            setTimeout(() => {
                                // Update loading message
                                loadingDiv.innerHTML = `
                                    <div class="text-center">
                                        <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <div class="h5 text-primary">Loading Interactive Map...</div>
                                        <div class="text-muted">Embedding OpenAirportMap for ${icaoCode}</div>
                                    </div>
                                `;
                                
                                // Try to load iframe
                                iframe.src = mapUrl;
                                
                                // Track if iframe loaded successfully
                                let iframeLoaded = false;
                                let iframeErrorOccurred = false;
                                
                                // Handle iframe load event
                                iframe.onload = function () {
                                    console.log('Iframe loaded successfully');
                                    iframeLoaded = true;
                                    
                                    // Additional check to see if content actually loaded
                                    setTimeout(() => {
                                        try {
                                            // Try to access iframe content (will fail due to CORS but that's expected)
                                            const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
                                            console.log('Iframe content accessible');
                                        } catch (e) {
                                            // This is expected due to CORS, but iframe should still show content
                                            console.log('Iframe CORS restriction (normal):', e.message);
                                        }
                                        
                                        if (!iframeErrorOccurred) {
                                            loadingDiv.classList.add('d-none');
                                            iframe.classList.remove('d-none');
                                        }
                                    }, 2000);
                                };
                                
                                // Handle iframe error event
                                iframe.onerror = function () {
                                    console.error('Iframe failed to load');
                                    iframeErrorOccurred = true;
                                    showIframeError(loadingDiv, mapUrlWithCoords, icaoCode);
                                };
                                
                                // Comprehensive fallback timeout
                                setTimeout(() => {
                                    if (!iframeLoaded && !iframeErrorOccurred) {
                                        console.warn('Iframe load timeout - likely blocked by X-Frame-Options');
                                        showIframeError(loadingDiv, mapUrlWithCoords, icaoCode, 'timeout');
                                    } else if (iframeLoaded && iframe.classList.contains('d-none')) {
                                        // Force show iframe if it loaded but didn't become visible
                                        loadingDiv.classList.add('d-none');
                                        iframe.classList.remove('d-none');
                                    }
                                }, 8000); // 8 second timeout
                                
                            }, 1000); // 1 second delay to show success message
                            })
                            .catch(error => {
                                console.error(`API call failed for ${icaoCode}:`, error);

                                // Determine error type and show appropriate message
                                let errorMessage = 'Unknown error occurred';
                                let errorDetails = '';

                                if (error.message.includes('HTTP 404')) {
                                    errorMessage = 'Airport Not Found';
                                    errorDetails = `Airport ${icaoCode} is not available in OpenAirportMap database`;
                                } else if (error.message.includes('No airport data found')) {
                                    errorMessage = 'No Airport Data';
                                    errorDetails = `Airport ${icaoCode} exists but has no map data available`;
                                } else if (error.message.includes('NetworkError') || error.message.includes('fetch')) {
                                    errorMessage = 'Connection Error';
                                    errorDetails = 'Unable to connect to OpenAirportMap. Please check your internet connection.';
                                } else {
                                    errorMessage = 'API Error';
                                    errorDetails = error.message;
                                }

                                showMapError(loadingDiv, mapUrl, 'api_error', errorMessage, errorDetails);
                            });

                    } else {
                        console.warn('No ICAO code available for airport:', airport.name);
                    }
                });

                // Helper function to show API error messages
                function showMapError(loadingDiv, mapUrl, errorType, title = 'Failed to Load Airport Map', details = 'Unable to load the airport layout') {
                    loadingDiv.innerHTML = `
                        <div class="text-center">
                            <div class="text-danger mb-3">
                                <i class="fas fa-exclamation-triangle fa-3x"></i>
                            </div>
                            <div class="h5 text-danger">${title}</div>
                            <div class="text-muted mb-3">${details}</div>
                            <div class="d-flex gap-2 justify-content-center">
                                <a href="${mapUrl}" target="_blank" class="btn btn-primary">
                                    <i class="fas fa-external-link-alt me-1"></i>Open in New Tab
                                </a>
                                <button type="button" class="btn btn-secondary" onclick="location.reload()">
                                    <i class="fas fa-refresh me-1"></i>Retry
                                </button>
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">Error Type: ${errorType}</small>
                            </div>
                        </div>
                    `;
                }

                // Helper function specifically for iframe embedding issues
                function showIframeError(loadingDiv, mapUrl, icaoCode, errorType = 'embedding') {
                    const errorMessages = {
                        'timeout': {
                            title: 'Map Embedding Blocked',
                            details: 'OpenAirportMap prevents embedding in iframes for security reasons.',
                            icon: 'fas fa-shield-alt fa-3x text-warning'
                        },
                        'embedding': {
                            title: 'Cannot Embed Map',
                            details: 'This airport map cannot be displayed within this page due to security restrictions.',
                            icon: 'fas fa-external-link-alt fa-3x text-info'
                        },
                        'iframe_error': {
                            title: 'Map Loading Failed',
                            details: 'Failed to load the embedded airport map.',
                            icon: 'fas fa-exclamation-triangle fa-3x text-danger'
                        }
                    };
                    
                    const error = errorMessages[errorType] || errorMessages['embedding'];
                    
                    loadingDiv.innerHTML = `
                        <div class="text-center">
                            <div class="mb-4">
                                <i class="${error.icon}"></i>
                            </div>
                            <div class="h4 mb-3">${error.title}</div>
                            <div class="text-muted mb-4">${error.details}</div>
                            
                            <div class="alert alert-info mb-4" role="alert">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Why this happens:</strong> Many mapping services block iframe embedding 
                                to prevent clickjacking attacks and ensure optimal performance.
                            </div>
                            
                            <div class="d-flex gap-2 justify-content-center flex-wrap">
                                <a href="${mapUrl}" target="_blank" class="btn btn-primary btn-lg">
                                    <i class="fas fa-external-link-alt me-2"></i>View ${icaoCode} Airport Map
                                </a>
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-1"></i>Close
                                </button>
                            </div>
                            
                            <div class="mt-3">
                                <small class="text-muted">
                                    The map will open in a new tab with full functionality
                                </small>
                            </div>
                        </div>
                    `;
                }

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

            // Add layer control for airports
            const overlayMaps = {
                "Handling Airports": airportLayers.handling,
                "All Airports": airportLayers.all,
                // "Regular Airports": airportLayers.regular
            };

            L.control.layers(null, overlayMaps, {
                position: 'topright',
                collapsed: false
            }).addTo(map);

            // Debounce function to prevent too many rapid updates
            let repositionTimeout;

            function debouncedReposition() {
                clearTimeout(repositionTimeout);
                repositionTimeout = setTimeout(() => {
                    repositionAllBadges();
                }, 150);
            }

            // Update badge positions when map is zoomed or panned
            map.on('zoomend moveend', debouncedReposition);

            // Also reposition on zoom start to provide immediate feedback
            map.on('zoomstart', function () {
                clearTimeout(repositionTimeout);
                setTimeout(() => {
                    repositionAllBadges();
                }, 50);
            });

            // Function to reposition all badges without overlaps
            function repositionAllBadges() {
                existingBadges = []; // Clear existing positions
                const badgeData = []; // Store data for sorting by priority

                // First pass: collect all badge data
                flightData.forEach(function (point, index) {
                    const markerId = point.flight_position?.flight_id || `marker_${index}`;
                    if (point.flight_position?.lat && point.flight_position?.lon && markers[markerId]) {
                        const markerGroup = markers[markerId];
                        const layers = markerGroup.getLayers();

                        if (layers.length >= 2) {
                            const label = layers[0]; // Badge label (first in group)
                            const marker = layers[1]; // Aircraft marker (second in group)

                            // Get the current rotation from the marker (leaflet-rotatedmarker)
                            let currentRotation = 0;

                            // Try to get rotation from leaflet-rotatedmarker
                            if (marker.options && marker.options.rotationAngle) {
                                currentRotation = marker.options.rotationAngle;
                            } else if (marker._rotationAngle !== undefined) {
                                currentRotation = marker._rotationAngle;
                            }

                            // Recalculate rotation only if destination data exists and rotation is not already set
                            if (!currentRotation && point.flight_position?.schd_to && point.airport_coordinates) {
                                const destAirportCode = point.flight_position.schd_to;
                                const destAirport = point.airport_coordinates[destAirportCode];
                                if (destAirport) {
                                    currentRotation = calculateBearing(
                                        point.flight_position.lat,
                                        point.flight_position.lon,
                                        destAirport.lat,
                                        destAirport.lng
                                    );

                                    // Update the marker rotation
                                    marker.setRotationAngle(currentRotation);
                                }
                            }

                            // Calculate priority based on screen position (top-left has highest priority)
                            const markerPoint = map.latLngToContainerPoint(marker.getLatLng());
                            const priority = markerPoint.x + markerPoint.y;

                            badgeData.push({
                                point: point,
                                index: index,
                                markerId: markerId,
                                label: label,
                                marker: marker,
                                currentRotation: currentRotation,
                                priority: priority
                            });
                        }
                    }
                });

                // Sort by priority (top-left gets positioned first)
                badgeData.sort((a, b) => a.priority - b.priority);

                // Second pass: position badges in priority order
                badgeData.forEach(function (data) {
                    // Find new position for this badge
                    const badgePosition = findBestBadgePosition(data.marker, existingBadges, map, data
                        .currentRotation);

                    // Update label position
                    data.label.setIcon(L.divIcon({
                        className: `flight-label ${badgePosition.className}`,
                        html: data.point.tooltip_html_2,
                        iconSize: [120, 25],
                        iconAnchor: badgePosition.anchor
                    }));

                    // Track this badge position immediately
                    existingBadges.push({
                        rect: badgePosition.rect,
                        marker: data.marker,
                        label: data.label,
                        rotation: data.currentRotation,
                        strategy: badgePosition.strategy
                    });

                    // Preserve rotation and ensure proper z-index after repositioning
                    setTimeout(() => {
                        // Ensure rotation is maintained using leaflet-rotatedmarker
                        if (data.currentRotation) {
                            data.marker.setRotationAngle(data.currentRotation);
                        }

                        const iconElement = data.marker.getElement();
                        if (iconElement) {
                            iconElement.style.zIndex = '2001';
                            iconElement.style.position = 'relative';
                        }

                        const labelElement = data.label.getElement();
                        if (labelElement) {
                            labelElement.style.zIndex = '100';
                            labelElement.style.position = 'relative';
                        }
                    }, 10);
                });
            }

            var style = document.createElement('style');
            style.textContent = `
                /* Aircraft positioning */
              

                /* Badge styling */
                .flight-label {
                    background: transparent;
                    border: none;
                    z-index: 100 !important;
                    position: relative !important;
                    pointer-events: none;
                    display: flex;
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 6px;
                }

                .flight-label .fs-8,
                .flight-label .last_updated_date_class {
                    background: rgba(50, 50, 50, 0.95) !important;
                    color: white !important;
                    padding: 0px 0px;
                    border-radius: 4px;
                    font-size: 11px;
                    white-space: nowrap;
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    box-shadow: 0 3px 8px rgba(0,0,0,0.3);
                    text-align: left;
                    pointer-events: none;
                    min-width: 80px;
                    position: relative;
                    font-weight: bold;
                    line-height: 1.2;
                    z-index: 100 !important;
                    margin-left: 20px;
                    display: inline-block;
                    transition: all 0.3s ease;
                    backdrop-filter: blur(2px);
                }

                /* Tail connection line */
                // .badge-tail .fs-8::before,
                // .badge-tail .last_updated_date_class::before {
                //     content: '';
                //     position: absolute;
                //     top: 50%;
                //     left: -20px;
                //     width: 20px;
                //     height: 2px;
                //     background: rgba(50, 50, 50, 0.95);
                //     transform: translateY(-50%);
                // }

                /* Arrow indicator */
                .badge-tail .fs-8::after,
                .badge-tail .last_updated_date_class::after {
                    content: '';
                    position: absolute;
                    top: 50%;
                    left: -8px;
                    transform: translateY(-50%);
                    width: 0;
                    height: 0;
                    border-top: 6px solid transparent;
                    border-bottom: 6px solid transparent;
                    border-right: 8px solid rgba(50, 50, 50, 0.95);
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

                .leaflet-map-pane .leaflet-marker-pane .aircraft-icon {
                    z-index: 2001 !important;
                   position: relative !important;
                    top: 19px;
                    left: 9px;
                }

                /* Event handling */
                .flight-label, 
                .flight-label * {
                    pointer-events: none !important;
                    user-select: none;
                }

                /* Aircraft icon styling */
                .aircraft-icon {
                    pointer-events: auto !important;
                    cursor: pointer;
                    transform-origin: center center;
                    transition: transform 0.3s ease;
                    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
                }

                /* Zoom controls */
                .custom-zoom-control {
                    position: absolute;
                    bottom: 20px;
                    right: 20px;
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

                .zoom-button:first-child {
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
                    background: #48cae4;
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

                .airport-popup {
                    padding: 12px;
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
            `;
            document.head.appendChild(style);

            // Handle modal cleanup when closed
            document.getElementById('airportMapModal').addEventListener('hidden.bs.modal', function () {
                const iframe = document.getElementById('airportMapFrame');
                const loadingDiv = document.getElementById('airportMapLoading');

                // Clear iframe src to stop loading
                iframe.src = '';

                // Reset modal state for next use
                iframe.classList.add('d-none');
                loadingDiv.classList.remove('d-none');

                // Reset loading content in case it was changed due to error
                loadingDiv.innerHTML = `
                    <div class="text-center">
                        <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <div class="h5 text-muted">Loading Airport Map...</div>
                        <div class="text-muted">Please wait while we load the airport layout</div>
                    </div>
                `;
            });

        });
    </script>

</x-fullscreen-layout>