<x-fullscreen-layout>

    @section('title')
        Flight Comms
    @endsection
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
        <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <style>
            .diversionBox,
            div.diversionBox {
                background: #279029;
                /* For Firefox 3.6 to 15 */
                /* For Opera 11.1 to 12.0 */
                /* For Safari 5.1 to 6.0 */
                /* For browsers that do not support gradients */
                background: linear-gradient(#72db72, #279029);
                /* Standard syntax */
                border-color: #000 !important;
                border-width: 1px !important;
                /*border-radius: 4px !important;*/
                box-shadow: 1px 1px 1px rgba(0, 0, 0, 0.5);
                height: 100%;
                padding: 3px;
            }

            .unassigned,
            div.timeline-frame div.unassigned {
                background: #79d579;
                border-width: 0 !important;
                padding: 0 !important;
                padding-left: 8px !important;
            }

            .table tr.day_off>td,
            .table tr.reported_sick>td {
                background-color: #ffe3e3 !important;
            }

            .day_off,
            div.timeline-frame div.day_off {
                background: rgb(240, 166, 64);
                border-width: 0 !important;
                padding: 0 !important;
                padding-left: 8px !important;
            }

            .reported_sick,
            div.timeline-frame div.reported_sick {
                background: #ffe6cf;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .leave,
            div.timeline-frame div.leave {
                background: #ff0000;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .GTMP,
            div.timeline-frame div.GTMP {
                background: #6e823d;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .GDOC,
            div.timeline-frame div.GDOC {
                background: #a1644b;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .ACCS,
            div.timeline-frame div.ACCS {
                background: #2466a1;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .SPVR,
            div.timeline-frame div.SPVR {
                background: #000080b3;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .CKIN,
            div.timeline-frame div.CKIN {
                background: #369eac;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .QH-CKI,
            div.timeline-frame div.QH-CKI {
                background: #975e95;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .QH-GATE,
            div.timeline-frame div.QH-GATE {
                background: #964b4b;
                border-width: 0 !important;
                padding: 0 !important;
            }

            /*Trainees*/
            .CKIN-T,
            .GATE-T,
            .LOFO-T,
            .TKTG-T,
            .TRC-T,
            div.timeline-frame div.CKIN-T,
            div.timeline-frame div.GATE-T,
            div.timeline-frame div.LOFO-T,
            div.timeline-frame div.TKTG-T,
            div.timeline-frame div.TRC-T {
                background: #ce6db6;
                border-width: 0 !important;
                padding: 0 !important;
            }

            /*******/
            .GATE,
            .GATE2,
            .GATE3,
            div.timeline-frame div.GATE,
            div.timeline-frame div.GATE2,
            div.timeline-frame div.GATE3 {
                background: #1f456e;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .TKTG,
            div.timeline-frame div.TKTG {
                background: #6b2222;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .TRC,
            div.timeline-frame div.TRC {
                background: #8f5e04d1;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .QHOST,
            div.timeline-frame div.QHOST {
                background: #d47a04;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .TRC2,
            div.timeline-frame div.TRC2 {
                background: #8f5e0494;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .WOUT,
            div.timeline-frame div.WOUT {
                background: #8ba3fd;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .LOFO,
            div.timeline-frame div.LOFO {
                background: #8f8c2b;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .SECS,
            div.timeline-frame div.SECS {
                background: #035503 !important;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .DOCC,
            div.timeline-frame div.DOCC {
                background: #c20960;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .ASVC,
            div.timeline-frame div.ASVC {
                background: #740000;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .MAAS,
            div.timeline-frame div.MAAS {
                background: #c852c8;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .ADMN,
            div.timeline-frame div.ADMN {
                background: #0047ab;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .AUX,
            div.timeline-frame div.AUX {
                background: #5c1da0;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .SECG,
            div.timeline-frame div.SECG {
                background: #435b61;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .CSD,
            div.timeline-frame div.CSD {
                background: #008376;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .FDOC,
            div.timeline-frame div.FDOC {
                background: rgb(0, 187, 255);
                border-width: 0 !important;
                padding: 0 !important;
            }

            .LDCL,
            div.timeline-frame div.LDCL {
                background: #cd6d00;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .OCC,
            div.timeline-frame div.OCC {
                background: mediumblue;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .GHBG,
            div.timeline-frame div.GHBG {
                background: orangered;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .TURN,
            div.timeline-frame div.TURN {
                background: #d300b4;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .day_off,
            div.timeline-frame div.day_off {
                background: rgb(240, 166, 64);
                border-width: 0 !important;
                padding: 0 !important;
            }

            .reported_sick,
            div.timeline-frame div.reported_sick {
                background: #ffe6cf;
                border-width: 0 !important;
                padding: 0 !important;
            }

            .leave,
            div.timeline-frame div.leave {
                background: #656565;
                border-width: 0 !important;
                padding: 0 !important;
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

            .w-87px {
                width: 87px;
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
                font-size: 8px;
            }

            .redBtn {
                background: #eb2226 !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 8px;
            }

            .redBtn2 {
                background: #eb2226 !important;
                color: var(--bs-primary-inverse) !important;
                padding: 0px 4px 0px 4px !important;
                border-radius: 0.2rem;
                width: 107px;
                margin-top: 2px;
                font-size: 8px;
            }

            .greenBtn {
                background: rgb(12, 175, 85) !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 8px;
            }

            .yellowBtn {
                background: rgb(240, 160, 11) !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 8px;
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

            .delete-chat-btn {
                opacity: 0;
                transition: all 0.3s ease;
                border: none !important;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            }

            .answer:hover .delete-chat-btn {
                opacity: 1;
            }

            .delete-chat-btn:hover {
                background-color: #dc3545 !important;
                transform: scale(1.2);
                box-shadow: 0 3px 6px rgba(0, 0, 0, 0.3);
            }

            .answer {
                position: relative;
                margin-bottom: 10px;
            }

            .cross-background::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-image: url('data:image/svg+xml,%3Csvg width="100%25" height="100%25" xmlns="http://www.w3.org/2000/svg"%3E%3Cline x1="0" y1="0" x2="100%25" y2="100%25" stroke="red" stroke-width="2" /%3E%3Cline x1="0" y1="100%25" x2="100%25" y2="0" stroke="red" stroke-width="2" /%3E%3C/svg%3E');
                pointer-events: none
            }
        </style>
    @endpush
    <audio id="sendMessageBeepSound" src=""></audio>
    <div class="container-fluid">
        <div class="row justify-content-between align-items-center mt-3 ps-2">
            <div class="col-lg-2 col-sm-6"> @php
                $logo = \App\Models\ClientConfiguration::first();
            @endphp
                <a href="{{ route('dashboard') }}" class="d-flex">
                    <img src="{{ $logo && $logo->logo_path && file_exists(public_path($logo->logo_path)) ? asset($logo->logo_path) : asset('images/default-logo.png') }}"
                        class="mh-70px mw-150px">
                </a>
            </div>

            {{-- <div class="col-lg-2 col-sm-6">
                <div class="d-flex justify-content-end">
                    @php
                        $logo = \App\Models\ClientConfiguration::first();
                    @endphp
                    <img src="{{ $logo && $logo->logo_path && file_exists(public_path($logo->logo_path)) ? asset($logo->logo_path) : asset('images/default-logo.png') }}"
                    class="mh-70px mw-150px">
                </div>
            </div> --}}
        </div>
        <div class="row pt-5">
            <div class="flex-column  mb-10 mb-lg-1 pe-1 leftSide">
                <div class="card card-flush leftSideSticky">
                    <div class="card-header p-2 pt-4 pb-0" id="kt_chat_contacts_header">
                        <div class="m-demo__preview m-demo__preview--btn">
                            <div class="input-group input-group-sm mb-3 flightCommsDateContainer">

                                <span class="input-group-text rounded-start darkBlueBtn h-30px border border-dark">
                                    <button id="btn_prev_date" class="btn fw-bold p-0" type="button">
                                        {!! getSvgIcon('duotune/arrows/arr022.svg', 'svg-icon svg-icon-light') !!}
                                    </button>
                                </span>

                                <input class="form-control py-0 px-1 h-30px dateFilter" id="input_date"
                                    name="go_to_date"
                                    value="{{ !empty(\Request::get('date')) ? \Request::get('date') : date('d-M-Y') }}"
                                    style="margin:0px;text-align: center;font-size: 14px;" type="text">

                                <span class="input-group-text rounded-end darkBlueBtn h-30px  border border-dark">
                                    <button id="btn_next_date" class="btn fw-bold p-0" type="button">
                                        {!! getSvgIcon('duotune/arrows/arr023.svg', 'svg-icon svg-icon-light') !!}
                                    </button>
                                </span>

                                <div class="m-demo__preview m-demo__preview--btn ">
                                    <button type="button"
                                        class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 w-65px darkBlueBtnHover dateSubmitButton">Submit</button>

                                    <button type="button" id="today_flights"
                                        class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 deleteBtn btn-active-danger btn-active-color-white filterBtn">Today</button>

                                    <button type="button" id="refresh"
                                        class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 editBtn btn-active-warning btn-active-color-white">Refresh</button>
                                </div>
                            </div>
                        </div>
                        <div class="w-100 position-relative nav nav-tabs justify-content-between"
                            style="border-bottom:none;">
                            <a role="tab" id="all_flights" aria-selected="false" href="#AllFlightTab"
                                data-bs-toggle="tab">
                                <button type="button"
                                    class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 fs-9  bg-gray-300 filterBtn text-dark"
                                    style="margin-left: 0px!important;">All</button>
                            </a>

                            <a role="tab" id="arrival_flights" aria-selected="false" href="#ArrivalsFlightTab"
                                data-bs-toggle="tab">
                                <button type="button"
                                    class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 fs-9  bg-gray-300 filterBtn text-dark">Arrivals</button>
                            </a>

                            <a role="tab" id="departure_flights" aria-selected="false" href="#DeparturesFlightTab"
                                data-bs-toggle="tab" class="active">
                                <button type="button"
                                    class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 fs-9  bg-gray-300 filterBtn text-dark">Departures</button>
                            </a>

                            <a role="tab" id="cancelled_flights" aria-selected="false" href="#CancelledFlightTab"
                                data-bs-toggle="tab">
                                <button type="button"
                                    class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 fs-9  bg-gray-300 filterBtn text-dark">Cancelled</button>
                            </a>


                            <a href="{{ route('flight-watch') }}" target="_blank">
                                <button type="button"
                                    class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 fs-9  leftPanelPinkBtn btn-active-color-white text-dark">Flight
                                    Watch</button>
                            </a>
                            <a role="tab" id="My_flights" aria-selected="false" href="#MyFlightTab"
                                class="d-block w-100 " data-bs-toggle="tab">
                                <button type="button"
                                    class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom w-100 mt-2 fs-8 text-center d-flex justify-content-center oceanBg filterBtn text-ligt">My
                                    Flights</button>
                            </a>

                        </div>

                    </div>
                    <div class="tab-content">
                        <!-- All Flights Begin -->
                        <div class="tab-pane bg-color-white w-100 allFlightTab" id="AllFlightTab">
                            <div class="header-container fw-bold mb-0">
                                <span class="text-danger headerDate"></span>
                                <span class="px-2 timeNow fs-6" id="timeNow"></span>
                            </div>
                            <form class="w-100 position-relative py-3 px-2" autocomplete="off">
                                <input type="text" class="py-2 w-100 px-2 rounded" id="searchAllFlight"
                                    name="search" value="" placeholder="Search">
                            </form>
                            <div class="card-body p-1 " id="kt_chat_contacts_body">
                                <div class="scroll-y me-n5 h-200px h-lg-auto mh-500px pe-1" data-kt-scroll="true"
                                    data-kt-scroll-activate="{default: false, lg: true}"
                                    data-kt-scroll-max-height="auto"
                                    data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_toolbar, #kt_app_toolbar, #kt_footer, #kt_app_footer, #kt_chat_contacts_header"
                                    data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_contacts_body"
                                    data-kt-scroll-offset="5px">
                                    <div class="card card-flush ms-1 me-2" id="checking">


                                        <div class="card-body p-0 pt-0">
                                            <div class="timeline timeline-5">
                                                <div class="timeline-items">
                                                    <table id="allFlightTable"></table>
                                                    <p class="total-flights-heading" id="all-total-flights"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- All Flights End -->

                        <!-- My Flights Begin -->
                        <div class="tab-pane bg-color-white w-100 myFlightTab" id="MyFlightTab">
                            <div class="header-container fw-bold mb-0">
                                <span class="text-danger headerDate"></span>
                                <span class="px-2 timeNow fs-6" id="timeNow"></span>
                            </div>
                            <form class="w-100 position-relative py-3 px-2" autocomplete="off">
                                <input type="text" class="py-2 w-100 px-2 rounded" id="searchMYFlight"
                                    name="search" value="" placeholder="Search">
                            </form>
                            <div class="card-body p-1 " id="kt_chat_contacts_body">
                                <div class="scroll-y me-n5 h-200px h-lg-auto mh-500px pe-1" data-kt-scroll="true"
                                    data-kt-scroll-activate="{default: false, lg: true}"
                                    data-kt-scroll-max-height="auto"
                                    data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_toolbar, #kt_app_toolbar, #kt_footer, #kt_app_footer, #kt_chat_contacts_header"
                                    data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_contacts_body"
                                    data-kt-scroll-offset="5px">
                                    <div class="card card-flush ms-1 me-2" id="checking">


                                        <div class="card-body p-0 pt-0">
                                            <div class="timeline timeline-5">
                                                <div class="timeline-items">
                                                    <table id="myFlightTable"></table>
                                                    <p class="total-flights-heading" id="my-total-flights"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- My Flights End -->

                        <!-- Arrival Flights Begin -->
                        <div class="tab-pane bg-color-white w-100 arrivalFlightTab" id="ArrivalsFlightTab">
                            <div class="header-container fw-bold mb-0">
                                <span class="text-danger headerDate"></span>
                                <span class="px-2 timeNow fs-6" id="timeNow"></span>
                            </div>
                            <form class="w-100 position-relative py-3 px-2" autocomplete="off">
                                <input type="text" class="py-2 w-100 px-2 rounded" id="searchArrivalsFlight"
                                    name="search" value="" placeholder="Search">
                            </form>
                            <div class="card-body p-1 " id="kt_chat_contacts_body">
                                <div class="scroll-y me-n5 h-200px h-lg-auto mh-500px pe-1" data-kt-scroll="true"
                                    data-kt-scroll-activate="{default: false, lg: true}"
                                    data-kt-scroll-max-height="auto"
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
                        <!-- Arrival Flights End -->

                        <!-- Departure Flights Begin -->
                        <div class="tab-pane active bg-color-white w-100 departureFlightTab" id="DeparturesFlightTab">
                            <div class="header-container fw-bold mb-0">
                                <span class="text-danger headerDate"></span>
                                <span class="px-2 timeNow fs-6" id="timeNow"></span>
                            </div>
                            <form class="w-100 position-relative py-3 px-2" autocomplete="off">
                                <input type="text" class="py-2 w-100 px-2 rounded" id="searchDeparturesFlight"
                                    name="search" value="" placeholder="Search">
                            </form>
                            <div class="card-body p-1 " id="kt_chat_contacts_body">
                                <div class="scroll-y me-n5 h-200px h-lg-auto mh-500px pe-1" data-kt-scroll="true"
                                    data-kt-scroll-activate="{default: false, lg: true}"
                                    data-kt-scroll-max-height="auto"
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
                        <!-- Departure Flights End -->

                        <!-- Cancelled Flights Begin -->
                        <div class="tab-pane bg-color-white w-100 cancelledFlightTab" id="CancelledFlightTab">
                            <div class="header-container fw-bold mb-0">
                                <span class="text-danger headerDate"></span>
                                <span class="px-2 timeNow fs-6" id="timeNow"></span>
                            </div>
                            <form class="w-100 position-relative py-3 px-2" autocomplete="off">
                                <input type="text" class="py-2 w-100 px-2 rounded" id="searchCancelledFlight"
                                    name="search" value="" placeholder="Search">
                            </form>
                            <div class="card-body p-1 " id="kt_chat_contacts_body">
                                <div class="scroll-y me-n5 h-200px h-lg-auto mh-500px pe-1" data-kt-scroll="true"
                                    data-kt-scroll-activate="{default: false, lg: true}"
                                    data-kt-scroll-max-height="auto"
                                    data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_toolbar, #kt_app_toolbar, #kt_footer, #kt_app_footer, #kt_chat_contacts_header"
                                    data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_contacts_body"
                                    data-kt-scroll-offset="5px">
                                    <div class="card card-flush ms-1 me-2" id="checking">


                                        <div class="card-body p-0 pt-0">
                                            <div class="timeline timeline-5">
                                                <div class="timeline-items">
                                                    <table id="cancelledFlightTable"></table>
                                                    <p class="total-flights-heading" id="cancelled-total-flights"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Cancelled Flights End -->
                    </div>
                </div>
            </div>

            <div class="flightcommdetailget rightSide">
                @include('pages/apps/flight-comms/defualt_chat_body')
            </div>
            <div id="defualt_chat_body" style="display: none;">
                {!! view('pages.apps.flight-comms.defualt_chat_body') !!}
            </div>
        </div>
    </div>

    @push('scripts')
        <script type="module">
            import {
                initializeApp
            } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";

            import {
                getAuth,
                onAuthStateChanged,
                signInWithCustomToken
            } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";

            import {
                getFirestore,
                collectionGroup,
                collection,
                addDoc,
                query,
                limit,
                orderBy,
                onSnapshot,
                updateDoc,
                arrayUnion,
                getDocs,
                doc,
                writeBatch,
                where
            } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore.js";

            const firebaseConfig = {
                apiKey: "{{ config('firebase.api_key') }}",
                authDomain: "{{ config('firebase.auth_domain') }}",
                projectId: "{{ config('firebase.project_id') }}",
                storageBucket: "{{ config('firebase.storage_bucket') }}",
                messagingSenderId: "{{ config('firebase.messaging_sender_id') }}",
                appId: "{{ config('firebase.app_id') }}"
            };
            const app = initializeApp(firebaseConfig);
            const db = getFirestore(app);
            const auth = getAuth(app);

            // ✅ Expose everything globally
            window.getFirestore = getFirestore;
            window.db = db;
            window.auth = auth;
            window.collection = collection;
            window.query = query;
            window.orderBy = orderBy;
            window.onSnapshot = onSnapshot;
            window.addDoc = addDoc;
            window.doc = doc;
            window.updateDoc = updateDoc;
            window.arrayUnion = arrayUnion;
            window.limit = limit;
            window.collectionGroup = collectionGroup;
            window.getDocs = getDocs;
            window.writeBatch = writeBatch;
            window.where = where;
            window.signInWithCustomToken = signInWithCustomToken;
            window.onAuthStateChanged = onAuthStateChanged;

            onAuthStateChanged(auth, async (user) => {
                if (!user) {
                    try {
                        const res = await fetch("/firebase-token", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({})
                        });

                        const data = await res.json();

                        await signInWithCustomToken(auth, data.firebase_token);
                        console.log("Signed in with Firebase");
                    } catch (error) {
                        console.error("Firebase sign-in failed", error);
                    }
                } else {
                    console.log("Already signed in to Firebase");
                }
            });

            //when new message begin
            let initialLoadDone = false;
            const db1 = getFirestore();
            const q = query(
                collectionGroup(db1, "messages"),
                orderBy("created_at", "desc"),
                limit(1)
            );
            onSnapshot(q, (snapshot) => {
                if (!initialLoadDone) {
                    initialLoadDone = true;
                    return;
                }
                snapshot.docChanges().forEach(change => {
                    if (change.type === "added") {
                        const newMessage = change.doc.data();
                        const path = change.doc.ref.path; // e.g., chats/1234/messages/msgid
                        const flightId = path.split("/")[1];
                        onNewMessageReceived(newMessage, flightId);
                    }
                });
            });

            async function onNewMessageReceived(message, flightId) {
                let count = await getUnreadCount(flightId);
                if (count > 0) {
                    let counter_html = `
                        <div class="badge badge-success" style="font-size: 0.65rem; padding: 2px 4px; border-radius: 12px;">
                            ${count}
                        </div>`;
                    $(".msg-count-" + flightId).html(counter_html);
                }
            }

            async function getUnreadCount(flight_id) {
                const chatRef = window.collection(db, 'chats', String(flight_id), 'messages');
                const q = query(chatRef); // Optional: Add filters if needed

                const snapshot = await getDocs(q);
                let unreadCount = 0;

                snapshot.forEach(docSnap => {
                    const data = docSnap.data();
                    if (!data.read_by?.includes(userId)) {
                        unreadCount++;
                    }
                });

                return unreadCount;
            }
            //when new message end
        </script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>
        <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>


        <script>
            const userId = "{{ auth()->id() }}";
            const userName = "{{ auth()->user()->name }}";

            @php
                $allUsers = \Illuminate\Support\Facades\Cache::remember('allUsers', 3600, function () {
                    return \App\Models\User::with('airport:id,iata_code,icao_code')->select('id', 'name', 'avatar', 'airport_id')->get();
                });
            @endphp

            window.allUsers = @json($allUsers);
            var firstLoad = 0;

            // var depFlightsTable = $('#departure_all').DataTable();
            var depFlightsTable;
            var arrFlightsTable;
            var allFlightsTable;
            var my_flightsFlightsTable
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
                        },
                        {
                            data: '_match', // helper column
                            visible: false, // hidden
                            defaultContent: 0 // agar data me na ho to 0 assign ho jaye
                        }
                    ],
                    paging: false,
                    info: false,
                    searching: true,
                    order: [],
                    drawCallback: function(settings) {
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


                // Custom filter box
                $('#searchDeparturesFlight').on('input', function() {
                    let val = $(this).val().toLowerCase().trim();

                    // split input into words by space
                    let words = val.split(/\s+/).filter(w => w.length > 0);

                    depFlightsTable.rows().every(function() {
                        let rowData = this.data();
                        let cellText = (rowData.timeline_item || '').toLowerCase();

                        // check if ALL words exist as whole words
                        let isMatch = words.length === 0 || words.every(word => {
                            let regex = new RegExp("\\b" + word + "\\b", "i");
                            return regex.test(cellText);
                        });

                        rowData._match = isMatch ? 1 : 0;
                        this.data(rowData);
                    });


                    depFlightsTable
                        .column(1)
                        .search("1")
                        .draw();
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
                        },
                        {
                            data: '_match', // helper column
                            visible: false, // hidden
                            defaultContent: 0
                        }
                    ],
                    paging: false,
                    info: false,
                    searching: true,
                    order: [],
                    drawCallback: function(settings) {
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

                // custom search + reorder
                $('#searchArrivalsFlight').on('input', function() {
                    let val = $(this).val().toLowerCase().trim();

                    // split input into words by space
                    let words = val.split(/\s+/).filter(w => w.length > 0);

                    arrFlightsTable.rows().every(function() {
                        let rowData = this.data();
                        let cellText = (rowData.timeline_item || '').toLowerCase();

                        // check if ALL words exist as whole words
                        let isMatch = words.length === 0 || words.every(word => {
                            let regex = new RegExp("\\b" + word + "\\b", "i");
                            return regex.test(cellText);
                        });

                        rowData._match = isMatch ? 1 : 0;
                        this.data(rowData);
                    });


                    arrFlightsTable
                        .column(1)
                        .search("1")
                        .draw();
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
                        },
                        {
                            data: '_match', // helper column
                            visible: false, // hidden
                            defaultContent: 0
                        }
                    ],
                    paging: false,
                    info: false,
                    searching: true,
                    order: [],
                    drawCallback: function(settings) {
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

                // custom search
                $('#searchAllFlight').on('input', function() {
                    let val = $(this).val().toLowerCase().trim();

                    // split input into words by space
                    let words = val.split(/\s+/).filter(w => w.length > 0);

                    allFlightsTable.rows().every(function() {
                        let rowData = this.data();
                        let cellText = (rowData.timeline_item || '').toLowerCase();

                        // check if ALL words exist as whole words
                        let isMatch = words.length === 0 || words.every(word => {
                            let regex = new RegExp("\\b" + word + "\\b", "i");
                            return regex.test(cellText);
                        });

                        rowData._match = isMatch ? 1 : 0;
                        this.data(rowData);
                    });


                    allFlightsTable
                        .column(1)
                        .search("1")
                        .draw();
                });

            }

            //ALL

            // MY FLIGHTS Tab
            let my_flightsTotalRecords = 0;

            // Initialize DataTable
            function initializeMyDataTable(data) {
                my_flightsTotalRecords = data.length;

                my_flightsFlightsTable = $('#myFlightTable').DataTable({
                    processing: true,
                    data: data,
                    columns: [{
                            data: 'timeline_item',
                            name: 'timeline_item',
                            orderable: false,
                            searchable: true
                        },
                        {
                            data: '_match', // helper column
                            visible: false, // hidden
                            defaultContent: 0
                        }
                    ],
                    paging: false,
                    info: false,
                    searching: true,
                    order: [],
                    drawCallback: function(settings) {
                        const api = this.api();
                        const filteredRecords = api.rows({
                            filter: 'applied'
                        }).data().length;
                        const displayMessage = filteredRecords == my_flightsTotalRecords ?
                            `Showing ${filteredRecords} Flights` :
                            `Showing ${filteredRecords} Flights (Filtered from ${my_flightsTotalRecords} total Flights)`;
                        $('#my-total-flights').text(displayMessage);
                    }
                });

                $('#my-total-flights').text(`Showing ${data.length} Flights`);

                // custom search
                $('#searchMYFlight').on('input', function() {
                    let val = $(this).val().toLowerCase().trim();

                    // split input into words by space
                    let words = val.split(/\s+/).filter(w => w.length > 0);

                    my_flightsFlightsTable.rows().every(function() {
                        let rowData = this.data();
                        let cellText = (rowData.timeline_item || '').toLowerCase();

                        // check if ALL words exist as whole words
                        let isMatch = words.length === 0 || words.every(word => {
                            let regex = new RegExp("\\b" + word + "\\b", "i");
                            return regex.test(cellText);
                        });

                        rowData._match = isMatch ? 1 : 0;
                        this.data(rowData);
                    });


                    my_flightsFlightsTable
                        .column(1)
                        .search("1")
                        .draw();
                });

            }


            // Load or Reload DataTable
            function loadOrReloadMyFlights() {
                const urlParams = new URLSearchParams(window.location.search);
                const date = urlParams.get('date');

                $.ajax({
                    url: '/get-fav-flight',
                    type: 'GET',
                    data: {
                        from_date: date,
                        to_date: date,
                    },
                    success: function(response) {
                        if ($.fn.DataTable.isDataTable('#myFlightTable')) {
                            my_flightsFlightsTable.clear().rows.add(response.data).draw();
                            my_flightsTotalRecords = response.data.length;
                        } else {
                            initializeMyDataTable(response.data);
                        }
                    },
                    error: function(xhr) {
                        console.error("Error fetching My Flights:", xhr);
                    }
                });
            }

            // Load on tab click
            $(document).on('shown.bs.tab', 'a#My_flights', function(e) {
                loadOrReloadMyFlights();
            });

            //End MY FLIGHTS Tab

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
                    drawCallback: function(settings) {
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

                $('#searchCancelledFlight').on('keyup', function() {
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

                my_flightsTotalRecords = data.my_flights.length;
                my_flightsFlightsTable.clear();
                my_flightsFlightsTable.rows.add(data.my_flights);
                var searchMYFlight = $("#searchMYFlight").val();
                my_flightsFlightsTable.search(searchMYFlight).draw();


                cancelledTotalRecords = data.cancelled_flights.length;
                cancelledFlightsTable.clear();
                cancelledFlightsTable.rows.add(data.cancelled_flights);
                var searchCancelledFlight = $("#searchCancelledFlight").val();
                cancelledFlightsTable.search(searchCancelledFlight).draw();
            }

            $(document).ready(function() {
                anyChange();

                $('#btn_prev_date').off('click').on('click', function() {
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

                $('#btn_next_date').off('click').on('click', function() {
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

                $(".dateSubmitButton").off('click').on("click", function() {
                    $('#searchAllFlight').val("");
                    $('#searchArrivalsFlight').val("");
                    $('#searchDeparturesFlight').val("");
                    $('#searchCancelledFlight').val("");
                    removeFlightFromUrl()
                    anyChange();
                });

                $("#refresh").off('click').on("click", function() {
                    $('#searchAllFlight').val("");
                    $('#searchArrivalsFlight').val("");
                    $('#searchDeparturesFlight').val("");
                    $('#searchCancelledFlight').val("");
                    anyChange();
                });

                $("#today_flights").off('click').on("click", function() {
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

                $(document).off('click').on("click", ".nav-tabs a[role='tab']", function() {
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



                $(document).on('click', '.chatSaveChangesTop', function() {
                    // Get current active tab ID
                    var clickTab = $('#flightCommsTabs .nav-link.active').attr('href');
                    // alert(clickTab);

                    switch (clickTab) {
                        case '#chkin':
                            check_in_save();
                            break;
                        case '#ssr':
                            ssr_save();
                            break;
                        case '#arr':
                            arr_save();
                            break;
                        case '#pts':
                            pts_save();
                            break;
                        case '#dsr':
                            dsr_save();
                            break;
                        case '#fhr':
                            fhr_save();
                            break;
                        case '#staff':
                            staff_save();
                            break;
                        case '#occ':
                            occ_save();
                            break;
                        default:
                            trc_save();
                            break;
                    }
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
                loadFlightsInterval = setInterval(function() {
                    loadFlights(true);
                }, 60000000);
            }

            async function loadFlights(updateOnly = false) {
                var date = $("#input_date").val();
                var flight_id = getQueryParam('flight_id');

                $.ajax({
                    url: "{{ route('flight.comms.flightCommsDataNew') }}",
                    method: 'GET',
                    data: {
                        date: date,
                        flight_id: flight_id,
                    },
                    success: async function(data) {
                        if (updateOnly && depFlightsTable) {
                            updateDataTable(data);
                        } else {
                            initializeDeparureDataTable(data.departure_flights);
                            initializeArrivalDataTable(data.arrival_flights);
                            initializeAllDataTable(data.all_flights);
                            initializeMyDataTable(data.my_flights);
                            initializeCencelledDataTable(data.cancelled_flights);
                        }

                        const flightIds = data.all_flights.map(f => String(f.flight_id));
                        const unreadMap = await fetchUnreadCountsOptimized2(userId, flightIds);
                        data.all_flights.forEach(flight => {
                            const flightId = String(flight.flight_id);
                            const count = unreadMap[flightId] || 0;
                            const totalCount = unreadMap[flight.flight_id + "_total"] || 0;
                            if (totalCount > 0) {
                                $(".timeline-item" + flight.flight_id).addClass("leftPanelItem");
                            }
                            if (count > 0) {
                                const counter_html = `
                              <div class="badge badge-success" style="font-size: 0.65rem; padding: 2px 4px; border-radius: 12px;">
                                ${count}
                              </div>`;
                                $(".msg-count-" + flightId).html(counter_html);
                            } else {
                                $(".msg-count-" + flightId).html("");
                            }
                        });

                    }
                });
            }

            // ✅ ALTERNATIVE: More optimized approach using array-contains
            async function fetchUnreadCountsOptimized2(userId, flightIds = []) {
                const db = window.db;
                const unreadCountMap = {};

                const promises = flightIds.map(async (flightId) => {
                    const messagesRef = window.collection(db, "chats", String(flightId), "messages");

                    try {
                        // ✅ First get messages that user has NOT read (more efficient)
                        const unreadQuery = window.query(
                            messagesRef,
                            window.where("read_by", "not-in", [
                                [userId]
                            ]), // Proper syntax for not-in
                            window.orderBy("created_at", "desc"),
                            window.limit(30)
                        );

                        const unreadSnapshot = await window.getDocs(unreadQuery);
                        let unreadCount = 0;

                        // Additional client-side filtering for safety
                        unreadSnapshot.forEach(docSnap => {
                            const data = docSnap.data();
                            const read_by = data.read_by || [];

                            // Only count if user is sender AND not in read_by
                            if (data.sender_id !== userId && !read_by.includes(userId)) {
                                unreadCount++;
                            }
                        });

                        if (unreadCount > 0) {
                            unreadCountMap[flightId] = unreadCount;
                        }

                        // Check if any messages exist
                        const anyMessageQuery = window.query(
                            messagesRef,
                            window.limit(1)
                        );
                        const anySnapshot = await window.getDocs(anyMessageQuery);
                        unreadCountMap[flightId + "_total"] = anySnapshot.empty ? 0 : 1;

                    } catch (error) {
                        console.log(`Error fetching unread for ${flightId}:`, error);

                        // Fallback to client-side filtering
                        const allQuery = window.query(
                            messagesRef,
                            window.orderBy("created_at", "desc"),
                            window.limit(30)
                        );

                        const allSnapshot = await window.getDocs(allQuery);
                        let unreadCount = 0;
                        let hasMessages = false;

                        allSnapshot.forEach(docSnap => {
                            const data = docSnap.data();
                            hasMessages = true;
                            const read_by = data.read_by || [];

                            if (data.sender_id !== userId && !read_by.includes(userId)) {
                                unreadCount++;
                            }
                        });

                        if (unreadCount > 0) {
                            unreadCountMap[flightId] = unreadCount;
                        }
                        unreadCountMap[flightId + "_total"] = hasMessages ? 1 : 0;
                    }
                });

                await Promise.all(promises);
                return unreadCountMap;
            }
            {{-- async function fetchUnreadCounts(userId, flightIds = []) {
                const db = window.db;

                const unreadCountMap = {};

                const promises = flightIds.map(async (flightId) => {
                    const messagesRef = window.collection(db, "chats", String(flightId), "messages");

                    // Only fetch latest X messages to limit reads — optimize as needed
                    const q = window.query(messagesRef, window.orderBy("created_at", "desc"));
                    const snapshot = await window.getDocs(q);

                    let unreadCount = 0;
                    let totalCount = 0;

                    snapshot.forEach(docSnap => {
                        const data = docSnap.data();
                        totalCount++;
                        const read_by = data.read_by || [];
                        if (!read_by.includes(userId)) {
                            unreadCount++;
                        }
                    });

                    unreadCountMap[flightId+"_total"] = totalCount;
                    if (unreadCount > 0) {
                        unreadCountMap[flightId] = unreadCount;
                    }
                });

                await Promise.all(promises);
                return unreadCountMap;
            } --}}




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
                $(".timeline-item" + flight_id).addClass("leftPanelItemActive");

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
                    success: function(response) {
                        $('.flightcommdetailget').empty();
                        $('.flightcommdetailget').html(response);

                        if (loadChatsInterval) {
                            clearInterval(loadChatsInterval);
                        }

                        firstLoad = 0;
                        get_chat(flight_id);

                    },
                    error: function() {
                        alert('An error occurred while fetching flight details.');
                    },
                });
            }

            function getUserById(id) {
                return window.allUsers.find(user => user.id == id);
            }
        </script>
    @endpush
</x-fullscreen-layout>
