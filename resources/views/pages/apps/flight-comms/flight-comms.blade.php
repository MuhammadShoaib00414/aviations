<x-fullscreen-layout>

    @section('title')
        Flight Comms
    @endsection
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
        }
        .chat-body .answer {
            position: relative;
/*            min-width: 315px;*/
/*            max-width: 600px;*/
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
            padding: 0.5rem 0.25rem ;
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
        .scroll-y.me-n5.h-200px.h-lg-auto.mh-500px{
            /*            flex-grow: 1;*/
            /*  overflow-y: auto;*/
              max-height: 73vh!important;
        }
        /**************ADD FORM ***************/
        .timeline.timeline-5 .timeline-items .timeline-item {
            position: relative;
        }
        .chat-datetime{
            font-size:10px!important;
        }
        .message-text {
            font-size:12px!important;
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
            width:370xp!important;
        }
        .timeline-desc.mt-1.w-370px.defaultLine::before{
            content: "";
            position: absolute;
            width: 7px;
            min-height: 48px;
            background-color: #ffffff;
            border:1px solid #ebecee;
            top: 0px;
            left: 0px;
        }

        .timeline-desc.mt-1.cancelled.defaultLine::before{
            content: "";
            position: absolute;
            width: 7px;
            min-height: 67px;
            background-color: #ffffff;
            border:1px solid #ebecee;
            top: 0px;
            left: 0px;
        }

        .timeline-desc.mt-1.w-370px.lightGrayLine::before{
            content: "";
            position: absolute;
            width: 7px;
            min-height: 48px;
            background-color: #959595;
            border:1px solid #ebecee;
            top: 0px;
            left: 0px;
        }

        .timeline-desc.mt-1.cancelled.lightGrayLine::before{
            content: "";
            position: absolute;
            width: 7px;
            min-height: 67px;
            background-color: #959595;
            border:1px solid #ebecee;
            top: 0px;
            left: 0px;
        }

        .timeline-desc.mt-1.w-370px.redLine::before{
            content: "";
            position: absolute;
            width: 7px;
            min-height: 48px;
            background-color: #eb2226;
            border:1px solid #ebecee;
            top: 0px;
            left: 0px;
        }

        .timeline-desc.mt-1.cancelled.redLine::before{
            content: "";
            position: absolute;
            width: 7px;
            min-height: 67px;
            background-color: #eb2226;
            border:1px solid #ebecee;
            top: 0px;
            left: 0px;
        }

        .timeline-desc.mt-1.w-370px.greenLine::before{
            content: "";
            position: absolute;
            width: 7px;
            min-height: 48px;
            background-color: rgb(12, 175, 85)!important;
            border:1px solid #ebecee;
            top: 0px;
            left: 0px;
        }

        .timeline-desc.mt-1.cancelled.greenLine::before{
            content: "";
            position: absolute;
            width: 7px;
            min-height: 67px;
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

            .flightCommsLowerTab .nav-item {
                margin-bottom: 0;
            }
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
            }

            .chat-body .answer {
                position: relative;
                /*            min-width: 315px;*/
                /*            max-width: 600px;*/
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
                background: #ffe5ca;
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
                border-right-color: #ffe5ca;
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
                background: #c7eafd;
                border-radius: 8px 0px 8px 8px;
                /*max-width: 500px;
                min-width: 315px;*/
                text-align: left !important
            }

            .chat-body .answer.right .text:before {
                right: -9px;
                top: 0;
                border-left-color: #c7eafd;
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
            .w-350px {
                width: 370xp !important;
            }

            .timeline-desc.mt-1.w-370px.defaultLine::before {
                content: "";
                position: absolute;
                width: 7px;
                min-height: 48px;
                background-color: #ffffff;
                border: 1px solid #ebecee;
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
                min-height: 48px;
                background-color: #959595;
                border: 1px solid #ebecee;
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
                min-height: 48px;
                background-color: #eb2226;
                border: 1px solid #ebecee;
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
                min-height: 48px;
                background-color: rgb(12, 175, 85) !important;
                border: 1px solid #ebecee;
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
                padding-left: 4px;
                border-right: none;
            }

            .numInput.flatpickr-hour,
            .numInput.flatpickr-minute {
                border: 0px !important
            }

            .flatpickr-time {
                position: absolute;
                top: -21px;
                left: 22px;
                background-color: rgb(255, 255, 179)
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
                border-bottom: 1px solid slategrey;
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
            text-align:center;
            padding-top:10px;
            position: -webkit-sticky;
            position: sticky !important;
            bottom: 0;
            z-index: 10;
            background: white;
            margin-bottom: 0px;
            margin-top: 0px;
        }
        .tab-content{
            overflow :unset;
        }
        .w-72px{
            width:72px !important;
        }
        #allArrivalsFlightTable tr,
        #allDeparturesFlightTable tr,
        #allFlightTable tr,
        #cancelledFlightTable tr{
            background-color: transparent !important
        }
        #allArrivalsFlightTable th,
        #allDeparturesFlightTable th,
        #allFlightTable th,
        #cancelledFlightTable th{
            background-color: transparent !important
        }

        table.table.chat-table {
            margin-bottom: 0px;
        }
        table.table.chat-table thead {
            height:0px!important;
            border-bottom: 1px solid slategrey;
        }
        table.table.chat-table th {
            padding-right: 12px;
            padding-left: 12px;
            font-weight: 500;
            font-size: 12px;
        }
        table.table.chat-table td {
            padding-left: 12px;
            padding-right: 12px;
            font-size: 12px;
            padding-top: 0;
            padding-bottom: 0;
            font-weight:300!important;
        }
            table.table.chat-table td {
                padding-left: 12px;
                padding-right: 12px;
                font-size: 12px;
                padding-top: 0;
                padding-bottom: 0;
            }
        </style>
    @endpush
    <div class="container-fluid">
        <div class="row pt-5">
            <div class="flex-column  mb-10 mb-lg-1 pe-1 leftSide">
                <div class="card card-flush leftSideSticky">
                    <div class="card-header p-2 pt-4" id="kt_chat_contacts_header">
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
                        <div class="w-100 position-relative nav nav-tabs" style="border-bottom:none;">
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
                        </div>

                    </div>
                    <div class="tab-content">
                        <!-- All Flights Begin -->
                        <div class="tab-pane bg-color-white w-100 allFlightTab" id="AllFlightTab">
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

                                        <div class="header-container fw-bold">
                                            <span class="text-danger headerDate"></span>
                                            <span class="px-2 timeNow" id="timeNow"></span>
                                        </div>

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

                        <!-- Arrival Flights Begin -->
                        <div class="tab-pane bg-color-white w-100 arrivalFlightTab" id="ArrivalsFlightTab">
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


                                        <div class="header-container fw-bold">
                                            <span class="text-danger headerDate"></span>
                                            <span class="px-2 timeNow" id="timeNow"></span>
                                        </div>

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


                                        <div class="header-container fw-bold">
                                            <span class="text-danger headerDate"></span>
                                            <span class="px-2 timeNow" id="timeNow"></span>
                                        </div>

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

                                        <div class="header-container fw-bold">
                                            <span class="text-danger headerDate"></span>
                                            <span class="px-2 timeNow" id="timeNow"></span>
                                        </div>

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
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>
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
                columns: [
                    { data: 'timeline_item', name: 'timeline_item', orderable: false, searchable: true }
                ],
                paging: false,
                info: false,
                searching: true,
                order: [],
                drawCallback: function(settings) {
                    var api = this.api();
                    var info = api.page.info();
                    var filteredRecords = api.rows({ filter: 'applied' }).data().length;
                    var displayMessage = filteredRecords == depTotalRecords
                        ? `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights`
                        : `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights (Filtered from ${depTotalRecords} total Flights)`;
                    $('#dep-total-flights').text(displayMessage);
                }
            });

            $('#dep-total-flights').text(`Showing 1 to ${data.length} of ${data.length} Flights`);

            $('#searchDeparturesFlight').on('keyup', function() {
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
                columns: [
                    { data: 'timeline_item', name: 'timeline_item', orderable: false, searchable: true }
                ],
                paging: false,
                info: false,
                searching: true,
                order: [],
                drawCallback: function(settings) {
                    var api = this.api();
                    var info = api.page.info();
                    var filteredRecords = api.rows({ filter: 'applied' }).data().length;
                    var displayMessage = filteredRecords == arrTotalRecords
                        ? `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights`
                        : `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights (Filtered from ${arrTotalRecords} total Flights)`;
                    $('#arr-total-flights').text(displayMessage);
                }
            });

            $('#arr-total-flights').text(`Showing 1 to ${data.length} of ${data.length} Flights`);

            $('#searchArrivalsFlight').on('keyup', function() {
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
                columns: [
                    { data: 'timeline_item', name: 'timeline_item', orderable: false, searchable: true }
                ],
                paging: false,
                info: false,
                searching: true,
                order: [],
                drawCallback: function(settings) {
                    var api = this.api();
                    var info = api.page.info();
                    var filteredRecords = api.rows({ filter: 'applied' }).data().length;
                    var displayMessage = filteredRecords == allTotalRecords
                        ? `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights`
                        : `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights (Filtered from ${allTotalRecords} total Flights)`;
                    $('#all-total-flights').text(displayMessage);
                }
            });

            $('#all-total-flights').text(`Showing 1 to ${data.length} of ${data.length} Flights`);

            $('#searchAllFlight').on('keyup', function() {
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
                columns: [
                    { data: 'timeline_item', name: 'timeline_item', orderable: false, searchable: true }
                ],
                paging: false,
                info: false,
                searching: true,
                order: [],
                drawCallback: function(settings) {
                    var api = this.api();
                    var info = api.page.info();
                    var filteredRecords = api.rows({ filter: 'applied' }).data().length;
                    var displayMessage = filteredRecords == cancelledTotalRecords
                        ? `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights`
                        : `Showing ${info.start + 1} to ${info.end} of ${filteredRecords} Flights (Filtered from ${cancelledTotalRecords} total Flights)`;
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

            $(".dateSubmitButton").off('click').on("click",function(){
                $('#searchAllFlight').val("");
                $('#searchArrivalsFlight').val("");
                $('#searchDeparturesFlight').val("");
                $('#searchCancelledFlight').val("");
                removeFlightFromUrl()
                anyChange();
            });

            $("#refresh").off('click').on("click",function(){
                $('#searchAllFlight').val("");
                $('#searchArrivalsFlight').val("");
                $('#searchDeparturesFlight').val("");
                $('#searchCancelledFlight').val("");
                anyChange();
            });

            $("#today_flights").off('click').on("click",function(){
                $('#searchAllFlight').val("");
                $('#searchArrivalsFlight').val("");
                $('#searchDeparturesFlight').val("");
                $('#searchCancelledFlight').val("");
                var date = $("#input_date").val();
                var currentDate = moment().utc();
                var todayDate = moment(currentDate).format("DD-MMM-YYYY");
                if(todayDate != date){
                    removeFlightFromUrl();
                }
                $('.dateFilter').val(todayDate);
                anyChange();
            });

            $(document).off('click').on("click",".nav-tabs a[role='tab']",function(){
                let tab = getQueryParam('tab');
                if(tab != null){
                    var id = $(this).attr('id');
                    let trimmedid = id.replace('_flights', '');
                    let currentUrl = window.location.href;
                    let url = new URL(currentUrl);
                    url.searchParams.set('tab', trimmedid);
                    window.history.replaceState(null, null, url);
                }

            });

        });

        function anyChange(flight_id = null){
            let currentUrl = window.location.href;
            let url = new URL(currentUrl);
            var date = $("#input_date").val();
            let formattedDate = moment.utc(date, "DD-MMM-YYYY").format("dddd, D MMMM YYYY");

            var now = new Date();
            var nowUTC = now.getUTCFullYear() + '-' + ('0' + (now.getUTCMonth() + 1)).slice(-2) + '-' + ('0' + now.getUTCDate()).slice(-2);
            let formattedDateForNow = moment.utc(date, "DD-MMM-YYYY").format("YYYY-MM-DD");
            if(formattedDateForNow != nowUTC){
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
            }, 5000);
        }

        function loadFlights(updateOnly = false) {
            var date = $("#input_date").val();
            var flight_id  = getQueryParam('flight_id');

            $.ajax({
                url: "{{ route('flight.comms.flightCommsDataNew') }}",
                method: 'GET',
                data: {
                    date: date,
                    flight_id: flight_id,
                },
                success: function(data) {
                    if (updateOnly && depFlightsTable) {
                        updateDataTable(data);
                    } else {
                        initializeDeparureDataTable(data.departure_flights);
                        initializeArrivalDataTable(data.arrival_flights);
                        initializeAllDataTable(data.all_flights);
                        initializeCencelledDataTable(data.cancelled_flights);
                    }
                });

                $('#dep-total-flights').text(`Showing 1 to ${data.length} of ${data.length} Flights`);

                $('#searchDeparturesFlight').on('keyup', function() {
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

                $('#searchArrivalsFlight').on('keyup', function() {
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

                $('#searchAllFlight').on('keyup', function() {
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

            });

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
                }, 20000);
            }

            function loadFlights(updateOnly = false) {
                var date = $("#input_date").val();
                var flight_id = getQueryParam('flight_id');

                $.ajax({
                    url: "{{ route('flight.comms.flightCommsDataNew') }}",
                    method: 'GET',
                    data: {
                        date: date,
                        flight_id: flight_id,
                    },
                    success: function(data) {
                        if (updateOnly && depFlightsTable) {
                            updateDataTable(data);
                        } else {
                            initializeDeparureDataTable(data.departure_flights);
                            initializeArrivalDataTable(data.arrival_flights);
                            initializeAllDataTable(data.all_flights);
                            initializeCencelledDataTable(data.cancelled_flights);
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
                data: { flight_id: flight_id },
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
                    seenMessage(flight_id);
                    get_attach(flight_id);
                    loadChatsInterval = setInterval(function() {
                        get_chat(flight_id);
                    }, 5000);
                    
                    /*let r = get_chat(flight_id);
                    if(r == "get_chat"){
                        seenMessage(flight_id);
                        get_attach(flight_id);
                        loadChatsInterval = setInterval(function() {
                            get_chat(flight_id);
                        }, 5000);
                    }*/
                },
                error: function() {
                    alert('An error occurred while fetching flight details.');
                },
            });
        }

    </script>
    @endpush
</x-fullscreen-layout>
