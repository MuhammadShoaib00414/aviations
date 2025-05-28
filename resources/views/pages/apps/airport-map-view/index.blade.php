<x-fullscreen-layout>

    @section('title')
        Map View
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <style>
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
    </style>

    <style>
        .topHead {
            background-color: #90cdff59
        }

        @media (min-width: 992px) {
            .app-container {
                padding-left: 10px !important;
                padding-right: 10px !important;
            }
        }

        .badge {
            padding: 2px 4px 2px 4px !important;
            border-radius: 0.2rem !important;
            font-size: 0.65rem !important;
        }

        .scrollingDiv {
            max-height: 90vh
        }

        .darkbluebgs {
            background: #0077b6 !important
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    @push('styles')
        <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />

        <style>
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

            /*.timeline.timeline-5 .timeline-items .timeline-item .timeline-desc::before {
                                                                        content: "";
                                                                        position: absolute;
                                                                        width: 6px;
                                                                        min-height: 46px;
                                                                        background-color: #0040ff;
                                                                        top: 0px;
                                                                        left: 0px;
                                                                    }*/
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

            a.active .filterBtn {
                background-color: #3378b9 !important;
                color: white !important;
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

            .search-control {
                margin-top: 10px;
            }
            .custom-zoom-control {
                margin-top: 10px;
            }
            .zoom-button {
                background: white;
                border-radius: 4px;
                box-shadow: 0 1px 5px rgba(0,0,0,0.4);
                width: 30px;
                height: 30px;
                text-align: center;
                line-height: 30px;
            }
            .zoom-btn {
                background: none;
                border: none;
                font-size: 18px;
                font-weight: bold;
                cursor: pointer;
                padding: 0;
                width: 100%;
                height: 100%;
                outline: none;
            }
            .zoom-btn:hover {
                background-color: #f4f4f4;
            }
        </style>
    @endpush
    <input class="form-control py-0 px-1 h-30px dateFilter" id="input_date" name="go_to_date"
        value="{{ !empty(\Request::get('date')) ? \Request::get('date') : date('d-M-Y') }}"
        style="margin:0px;text-align: center;font-size: 14px;display: none;" type="text">
    <div class="row">
        <div class="col-lg-3 col-sm-6">

            <div class="topHead p-2">
                <div class="d-flex align-items-center fs-3">
                    <img src="{{ asset('storage/turnIcon/arrPicc.png') }}" height="30px" class="pe-3">
                    <div class="text-center mt-2">
                        <a href="javascript:void(0)"
                            class="airport-link text-black {{ !request()->has('airport_id') || request()->airport_id == 2738 ? 'fw-bold text-primary' : '' }}"
                            data-airport-id="2738">ALL</a>
                        @if(count($airports) > 0) | @endif
                        @foreach($airports as $airport)
                            <a href="javascript:void(0)"
                                class="airport-link text-black {{ request()->airport_id == $airport->id ? 'fw-bold text-primary' : '' }}"
                                data-airport-id="{{ $airport->id }}">{{ $airport->iata_code }}</a>
                            @if(!$loop->last) | @endif
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="midHead text-light BlueBg p-2 ps-18">
                <span class="text-white headerDate"></span>
                <span class="px-2 timeNow" id="timeNow"></span>
            </div>
            <div class="scrollingDiv scroll-y me-n3 h-lg-auto">
                <div class="acheduleDiv">
                    <div class="ps-4 grayHead darkbluebgs text-light ">
                        <div class="p-2 ps-14">
                            ARRIVALS
                        </div>
                    </div>

                    <div class="tab-pane bg-color-white w-100 arrivalFlightTab" id="ArrivalsFlightTab">
                        <form class="w-100 position-relative py-3 px-2" autocomplete="off">
                            <input type="text" class="py-2 w-100 px-2 rounded" id="searchArrivalsFlight" name="search"
                                value="" placeholder="Search">
                        </form>
                        <div class="card-body p-1 " id="kt_chat_contacts_body">
                            <div class="scroll-y me-n5 h-200px h-lg-auto mh-500px pe-1" data-kt-scroll="true"
                                data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                                data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_toolbar, #kt_app_toolbar, #kt_footer, #kt_app_footer, #kt_chat_contacts_header"
                                data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_contacts_body"
                                data-kt-scroll-offset="5px">
                                <div class="card card-flush ms-1 me-2" id="checking">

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
        </div>
        <div class="col-lg-6 col-sm-6 px-lg-0">
            <div class="mainHead darkbluebgs text-center p-4 text-light">
                <h2 class="text-light">
                    {{ $airports->first()->name }} - {{ $airports->first()->iata_code }} | {{ $airports->first()->icao_code }}
                  
                </h2>
                <p>weather updated 22m ago - more info</p>
                <div class="row align-items-center">
                    <div class="col-lg-4 px-0 mt-n3"><i class="bi bi-droplet"></i> 4.4℃
                        <div class="speed">
                            <i class="bi bi-speedometer2"></i> QNH 1009
                        </div>
                    </div>
                    {{-- <div class="col-lg-2 px-0">15 kts <i class="bi bi-compass"></i> 330°</div> --}}
                    <div class="col-lg-4 px-0"><i class="bi bi-clouds"></i> 20.6℃<p>Cloud Base: 25000 ft</p>
                    </div>
                    <div class="col-lg-4 px-0">Visibility: 10 mi
                        <p>Allowed Flight Category: VFR</p>
                    </div>
                </div>

            </div>
            <div class="map position-relative w-100">
                <div style="position: relative; padding-bottom:87%; height: 0; overflow: hidden;">
                    <div id="map" style="position: absolute; top: 0; left: 0; width: 100%; height: 90%; border: 0;">
                    </div>
                  
                </div>
            </div>

        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="topHead p-2">
                <div class="d-flex align-items-center fs-3">
                    <img src="{{ asset('storage/turnIcon/depPic.png') }}" height="30px" class="pe-3">
                    <div class="text-center mt-2">
                        <a href="javascript:void(0)"
                            class="airport-link text-black {{ !request()->has('airport_id') || request()->airport_id == 2738 ? 'fw-bold text-primary' : '' }}"
                            data-airport-id="2738">ALL</a>
                        @foreach($airports as $airport)
                            <a href="javascript:void(0)"
                                class="airport-link text-black {{ request()->airport_id == $airport->id ? 'fw-bold text-primary' : '' }}"
                                data-airport-id="{{ $airport->id }}">{{ $airport->iata_code }}</a>
                            @if(!$loop->last) | @endif
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="midHead text-light BlueBg p-2 ps-18">
                <!-- SATURDAY, APRIL 12 2025 -->

                <!-- <div class="header-container fw-bold"> -->
                <span class="text-white headerDate"></span>
                <span class="px-2 timeNow" id="timeNow"></span>
                <!-- </div> -->
            </div>
            <div class="scrollingDiv scroll-y me-n3 h-lg-auto">
                <div class="scheduleDiv">
                    <div class="ps-4 grayHead darkbluebgs text-light ">
                        <div class="p-2 ps-14">
                            DEPARTURES
                        </div>
                    </div>
                    <div class="tab-pane active bg-color-white w-100 departureFlightTab" id="DeparturesFlightTab">
                        <form class="w-100 position-relative py-3 px-2" autocomplete="off">
                            <input type="text" class="py-2 w-100 px-2 rounded" id="searchDeparturesFlight" name="search"
                                value="" placeholder="Search">
                        </form>
                        <div class="card-body p-1 " id="kt_chat_contacts_body">
                            <div class="scroll-y me-n5 h-200px h-lg-auto mh-500px pe-1" data-kt-scroll="true"
                                data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                                data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_toolbar, #kt_app_toolbar, #kt_footer, #kt_app_footer, #kt_chat_contacts_header"
                                data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_contacts_body"
                                data-kt-scroll-offset="5px">
                                <div class="card card-flush ms-1 me-2" id="checking">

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
                        var displayMessage = filteredRecords == depTotalRecords ?
                            `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights` :
                            `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights (Filtered from ${depTotalRecords} total Flights)`;
                        $('#dep-total-flights').text(displayMessage);
                    }
                });

                $('#dep-total-flights').text(`Showing 1 to ${data.length} of ${data.length} Flights`);

                $('#searchDeparturesFlight').on('keyup', function () {
                    depFlightsTable.search($(this).val()).draw();
                });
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
                        var displayMessage = filteredRecords == arrTotalRecords ?
                            `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights` :
                            `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights (Filtered from ${arrTotalRecords} total Flights)`;
                        $('#arr-total-flights').text(displayMessage);
                    }
                });

                $('#arr-total-flights').text(`Showing 1 to ${data.length} of ${data.length} Flights`);

                $('#searchArrivalsFlight').on('keyup', function () {
                    arrFlightsTable.search($(this).val()).draw();
                });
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
                var searchDeparturesFlight = $("#searchDeparturesFlight").val();
                depFlightsTable.search(searchDeparturesFlight).draw();

                arrTotalRecords = data.arrival_flights.length;
                arrFlightsTable.clear();
                arrFlightsTable.rows.add(data.arrival_flights);
                var searchArrivalsFlight = $("#searchArrivalsFlight").val();
                arrFlightsTable.search(searchArrivalsFlight).draw();

                allTotalRecords = data.all_flights.length;
                allFlightsTable.clear();
                allFlightsTable.rows.add(data.all_flights);
                var searchAllFlight = $("#searchAllFlight").val();
                allFlightsTable.search(searchAllFlight).draw();

                cancelledTotalRecords = data.cancelled_flights.length;
                cancelledFlightsTable.clear();
                cancelledFlightsTable.rows.add(data.cancelled_flights);
                var searchCancelledFlight = $("#searchCancelledFlight").val();
                cancelledFlightsTable.search(searchCancelledFlight).draw();
            }

            $(document).ready(function () {
                anyChange();

                // Set default airport ID to 2738 (FRA) if no airport_id in URL
                let urlAirportId = getQueryParam('airport_id');
                if (!urlAirportId) {
                    let currentUrl = window.location.href;
                    let url = new URL(currentUrl);
                    url.searchParams.set('airport_id', '2738');
                    window.history.replaceState(null, null, url);

                    // Mark FRA as active
                    $('.airport-link').removeClass('fw-bold text-primary');
                    $('.airport-link[data-airport-id="2738"]').addClass('fw-bold text-primary');
                }

                $('#btn_prev_date').off('click').on('click', function () {
                    $('#searchAllFlight').val("");
                    $('#searchArrivalsFlight').val("");
                    $('#searchDeparturesFlight').val("");
                    $('#searchCancelledFlight').val("");
                    var currentDate = new Date($('.dateFilter').val());
                    currentDate.setDate(currentDate.getDate() - 1);
                    var formattedDate = moment(currentDate).format("DD-MMM-YYYY");
                    $('.dateFilter').val(formattedDate);
                    removeFlightFromUrl()
                    anyChange();
                });

                $('#btn_next_date').off('click').on('click', function () {
                    $('#searchAllFlight').val("");
                    $('#searchArrivalsFlight').val("");
                    $('#searchDeparturesFlight').val("");
                    $('#searchCancelledFlight').val("");
                    var currentDate = new Date($('.dateFilter').val());
                    currentDate.setDate(currentDate.getDate() + 1);
                    var formattedDate = moment(currentDate).format("DD-MMM-YYYY");
                    $('.dateFilter').val(formattedDate);
                    removeFlightFromUrl()
                    anyChange();
                });

                $(".dateSubmitButton").off('click').on("click", function () {
                    $('#searchAllFlight').val("");
                    $('#searchArrivalsFlight').val("");
                    $('#searchDeparturesFlight').val("");
                    $('#searchCancelledFlight').val("");
                    removeFlightFromUrl()
                    anyChange();
                });

                $("#refresh").off('click').on("click", function () {
                    $('#searchAllFlight').val("");
                    $('#searchArrivalsFlight').val("");
                    $('#searchDeparturesFlight').val("");
                    $('#searchCancelledFlight').val("");
                    anyChange();
                });

                $("#today_flights").off('click').on("click", function () {
                    $('#searchAllFlight').val("");
                    $('#searchArrivalsFlight').val("");
                    $('#searchDeparturesFlight').val("");
                    $('#searchCancelledFlight').val("");
                    var date = $("#input_date").val();
                    var currentDate = moment().utc();
                    var todayDate = moment(currentDate).format("DD-MMM-YYYY");
                    if (todayDate != date) {
                        removeFlightFromUrl();
                    }
                    $('.dateFilter').val(todayDate);
                    anyChange();
                });

                $(document).off('click').on("click", ".nav-tabs a[role='tab']", function () {
                    let tab = getQueryParam('tab');
                    if (tab != null) {
                        var id = $(this).attr('id');
                        let trimmedid = id.replace('_flights', '');
                        let currentUrl = window.location.href;
                        let url = new URL(currentUrl);
                        url.searchParams.set('tab', trimmedid);
                        window.history.replaceState(null, null, url);
                    }
                });

                $(document).on('click', '.flightwatchTab', function () {
                    var clickTab = $(this).attr('href');
                    switch (clickTab) {
                        case '#chkin':
                            $('#chatSaveChangesTop').attr('onclick', 'check_in_save()');
                            break;
                        case '#ssr':
                            $('#chatSaveChangesTop').attr('onclick', 'ssr_save()');
                            break;
                        case '#arr':
                            $('#chatSaveChangesTop').attr('onclick', 'arr_save()');
                            break;
                        case '#pts':
                            $('#chatSaveChangesTop').attr('onclick', 'pts_save()');
                            break;
                        case '#dsr':
                            $('#chatSaveChangesTop').attr('onclick', 'dsr_save()');
                            break;
                        case '#fhr':
                            $('#chatSaveChangesTop').attr('onclick', 'fhr_save()');
                            break;
                        case '#staff':
                            $('#chatSaveChangesTop').attr('onclick', '#');
                            break;
                        case '#occ':
                            $('#chatSaveChangesTop').attr('onclick', 'occ_save()');
                            break;
                        default:
                            $('#chatSaveChangesTop').attr('onclick', 'trc_save()');
                            break;
                    }
                });

                // Airport link click handler - moved inside document.ready
                $(document).on('click', '.airport-link', function (e) {
                    e.preventDefault();

                    let airportId = $(this).data('airport-id');

                    // Update URL with the selected airport ID
                    let currentUrl = window.location.href;
                    let url = new URL(currentUrl);
                    url.searchParams.set('airport_id', airportId);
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
                    }, 5000);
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
                var date = $("#input_date").val();
                let formattedDate = moment.utc(date, "DD-MMM-YYYY").format("dddd, D MMMM YYYY");

                var now = new Date();
                var nowUTC = now.getUTCFullYear() + '-' + ('0' + (now.getUTCMonth() + 1)).slice(-2) + '-' + ('0' + now
                    .getUTCDate()).slice(-2);
                let formattedDateForNow = moment.utc(date, "DD-MMM-YYYY").format("YYYY-MM-DD");
                if (formattedDateForNow != nowUTC) {
                    $(".timeNow").hide();
                } else {
                    $(".timeNow").show();
                }

                $(".headerDate").text(formattedDate)
                url.searchParams.set('date', date);

                window.history.replaceState(null, null, url);

                if (loadFlightsInterval) {
                    clearInterval(loadFlightsInterval);
                    loadFlights(true);
                } else {
                    loadFlights();
                }
                loadFlightsInterval = setInterval(function () {
                    loadFlights(true);
                }, 5000);
            }

            function loadFlights(updateOnly = false) {
                var date = $("#input_date").val();
                var flight_id = getQueryParam('flight_id');
                var airport_id = getQueryParam('airport_id');
                console.log('airport_id',airport_id);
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
                        }, 5000);

                    },
                    error: function () {
                        alert('An error occurred while fetching flight details.');
                    },
                });
            }

        </script>
    @endpush
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Center coordinates for Germany (Berlin)
            var centerLat = 51.351;
            var centerLng = 10.454;
            
            // Initialize map centered on Germany
            var map = L.map('map', {
                attributionControl: false // We'll add our own attribution control
            }).setView([centerLat, centerLng], 6);
            
            // Add OSMap branding and attribution
            var attribution = L.control.attribution({position: 'bottomright'});
            attribution.addTo(map);
            attribution.setPrefix('');
            attribution.addAttribution('<a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>');
            
            // Add OSMap title in top right
            var osMapTitle = L.control({position: 'topright'});
            osMapTitle.onAdd = function(map) {
                var div = L.DomUtil.create('div', 'osmap-title');
                div.innerHTML = '<span style="font-size: 18px; font-weight: 500; color: #0077b6;">osMap</span>';
                return div;
            };
            // osMapTitle.addTo(map);
            
            // Use OpenStreetMap with light styling (English is default for OSM tiles)
            // L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            //     maxZoom: 19,
            //     attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            // }).addTo(map);


             L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://carto.com/attributions">CARTO</a> | &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            // Add zoom controls
            // Remove default zoom controls
            map.removeControl(map.zoomControl);
            
            // Add custom single zoom control
            var customZoomControl = L.control({position: 'topleft'});
            customZoomControl.onAdd = function(map) {
                var div = L.DomUtil.create('div', 'custom-zoom-control');
                div.innerHTML = `
                    <div class="zoom-button" title="Zoom In">
                        <button class="zoom-btn" id="zoom-in-btn">+</button>
                    </div>
                    <div class="zoom-button" title="Zoom Out">
                        <button class="zoom-btn" id="zoom-out-btn">-</button>
                    </div>
                `;
                setTimeout(function() {
                    document.getElementById('zoom-in-btn').addEventListener('click', function() {
                        map.setZoom(map.getZoom() + 1);
                    });
                    document.getElementById('zoom-out-btn').addEventListener('click', function() {
                        map.setZoom(map.getZoom() - 1);
                    });
                }, 100);
                return div;
            };
            customZoomControl.addTo(map);
            
            // Create aircraft icon function
            function createAircraftIcon(color) {
                return L.divIcon({
                    html: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="${color}">
                          <path d="M12,2C12,2 9,6 9,8.5C9,10 9,11.5 9,11.5L3,15V17L9,16L9,21L7,22V24L12,23L17,24V22L15,21L15,16L21,17V15L15,11.5C15,11.5 15,10 15,8.5C15,6 12,2 12,2Z" />
                        </svg>`,
                    className: 'aircraft-icon',
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                });
            }
            
            // Aircraft icon colors
            var purpleIcon = createAircraftIcon('#a64dff');
            var blueIcon = createAircraftIcon('#4d79ff');
            var cyanIcon = createAircraftIcon('#43d1f0');
            
            // Flight data - use existing data if available
            var flightData = JSON.parse('{!! addslashes(json_encode($loginLocations)) !!}');
            
            // Add aircraft markers to the map
            flightData.forEach(function(point, index) {
                if (point.lat && point.lon) {  // Changed from point.long to point.lon
                    // Alternate between different colored icons
                    var icon;
                    switch (index % 3) {
                        case 0: icon = purpleIcon; break;
                        case 1: icon = blueIcon; break;
                        default: icon = cyanIcon;
                    }
                    
                    // Create aircraft marker with rotation
                    var marker = L.marker([point.lat, point.lon], {  // Changed from point.long to point.lon
                        icon: icon,
                        rotationAngle: Math.floor(Math.random() * 360) // Random rotation for demo
                    }).addTo(map);

                    // Format timestamp
                    var timestamp = point.last_updated_date ? moment(point.last_updated_date).utc().format('YYYY-MM-DD HH:mm:ss [UTC]') : 'N/A';

                    // Popup content with new field names
                    var popupContent = `
                        <div style="background: #fff; color: #111; padding: 10px; border-radius: 6px; min-width: 150px; font-size: 13px; border: 1px solid #ccc; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                            <div><b>Flight:</b> ${point.flight || point.flight_info || 'N/A'}</div>
                            <div><b>Callsign:</b> ${point.callsign || 'N/A'}</div>
                            <div><b>Registration:</b> ${point.reg || 'N/A'}</div>
                            <div><b>Aircraft Type:</b> ${point.ac_type || 'N/A'}</div>
                            <div><b>Route:</b> ${point.route || `${point.schd_from || ''} → ${point.schd_to || ''}` || 'N/A'}</div>
                            <div><b>Operator:</b> ${point.operator || 'N/A'}</div>
                            <div><b>Position:</b> ${point.lat}°, ${point.lon}°</div>
                            <div><b>Last Updated:</b> ${timestamp}</div>
                        </div>
                    `;
                    var popup = L.popup({
                        closeButton: false,
                        autoClose: false,
                        className: 'aircraft-popup'
                    }).setContent(popupContent);
                    // Show popup on hover
                    marker.on('mouseover', function(e) {
                        this.bindPopup(popup).openPopup();
                    });
                    // Hide popup on mouseout
                    marker.on('mouseout', function(e) {
                        this.closePopup();
                    });
                }
            });
            // Add CSS for aircraft icons and popups
            var style = document.createElement('style');
            style.textContent = `
                .aircraft-icon {
                    background: transparent;
                    border: none;
                }
                .aircraft-popup .leaflet-popup-content-wrapper {
                    padding: 0;
                    background: transparent;
                    box-shadow: none;
                    border: none;
                }
                .aircraft-popup .leaflet-popup-tip-container {
                    display: none;
                }
                .aircraft-popup .leaflet-popup-content {
                    margin: 0;
                }
                .osmap-title {
                    background: white;
                    padding: 4px 8px;
                    border-radius: 4px;
                    margin: 10px;
                    box-shadow: 0 1px 5px rgba(0,0,0,0.4);
                }
                .search-control {
                    margin-top: 10px;
                }
                .custom-zoom-control {
                    margin-top: 10px;
                }
                .zoom-button {
                    background: white;
                    border-radius: 4px;
                    box-shadow: 0 1px 5px rgba(0,0,0,0.4);
                    width: 30px;
                    height: 30px;
                    text-align: center;
                    line-height: 30px;
                     position: relative;
                      margin: 10px;
                }
                .zoom-btn {
                    background: none;
                    border: none;
                    font-size: 18px;
                    font-weight: bold;
                    cursor: pointer;
                    padding: 0;
                    width: 100%;
                    height: 100%;
                    outline: none;
                }
                    
                .zoom-btn:hover {
                    background-color: #f4f4f4;
                }
            `;
            document.head.appendChild(style);
        });
    </script>

</x-fullscreen-layout>