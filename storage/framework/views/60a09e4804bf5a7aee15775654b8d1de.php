<?php if (isset($component)) { $__componentOriginal65ede9bdbeee833532a85ff2d98ee9d3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal65ede9bdbeee833532a85ff2d98ee9d3 = $attributes; } ?>
<?php $component = App\View\Components\FullscreenLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('fullscreen-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\FullscreenLayout::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

    <?php $__env->startSection('title'); ?>
        Flight Comms
    <?php $__env->stopSection(); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">
    
    
    <link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <script src="assets/plugins/global/plugins.bundle.js"></script>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    
    
    
    <style>
        .flightCommsLowerTab {
            /* background-color: #f8f9fa; */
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
            /* margin: 5px; */
            padding: 2px 6px 2px 6px;
            transition: background-color 0.3s, color 0.3s;
        }

        .flightCommsLowerTab .nav-link.active,
        .flightCommsLowerTab .nav-link:hover {
            /* background-color: #007bff; */
            color: #fff;
            /* border-color: #007bff; */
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

        .submitButton {
            --color: #fff;
            font-family: inherit;
            display: inline-block;
            width: 9em;
            height: 2.6em;
            background-color: green;
            line-height: 0.5em;
            margin: 5px;
            position: relative;
            overflow: hidden;
            border: 2px solid green;
            transition: color .5s;
            z-index: 1;
            font-size: 12px;
            border-radius: 6px;
            font-weight: 500;
            color: var(--color);
        }

        .submitButton:before {
            content: "";
            position: absolute;
            z-index: -1;
            background: var(--color);
            height: 150px;
            width: 200px;
            border-radius: 50%;
        }

        .submitButton:hover {
            color: green;
            border: 2px solid green;

        }

        .darkBlueBtnHover:hover {
            color: #032e66 !important;
            border: 2px solid #032e66 !important;

        }

        .submitButton:before {
            top: 100%;
            left: 100%;
            transition: all .7s;
        }

        .submitButton:hover:before {
            top: -30px;
            left: -30px;
        }

        .submitButton:active:before {
            background: #ffff;
            transition: background 0s;
        }

        .button {
            position: relative;
            display: inline-block;
            padding: 0;
            background: none;
            border: none;
            outline: none;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .button:hover {
            transform: rotate(180deg);
        }

        .blueIcon {
            stroke: #032e66 !important;
            /* Darker green stroke on hover */
        }

        .button:hover .blueIcon {
            fill: #ffff !important;
            /* Green fill on hover */
            stroke: #032e66 !important;
            /* Darker green stroke on hover */
        }

        .button:active .blueIcon {
            fill: #032e66 !important;
            /* Even darker green fill on click */
            stroke: #c8d9f0 !important;
            /* Lighter green stroke on click */
        }

        .icon {
            width: 23px;
            height: 23px;
            stroke-width: 1.5;
            fill: none;
            stroke: #008000;
            /* Darker green stroke on hover */
            transition: fill 0.3s ease, stroke 0.3s ease;
        }

        .button:hover .icon {
            fill: #ffff;
            /* Green fill on hover */
            stroke: #008000;
            /* Darker green stroke on hover */
        }

        .button:active .icon {
            fill: #006400;
            /* Even darker green fill on click */
            stroke: #c8e6c9;
            /* Lighter green stroke on click */
        }

        .iconMinus {
            width: 25px;
            height: 25px;
            stroke-width: 1.5;
            fill: none;
            stroke: #c91508;
            /* Darker green stroke on hover */
            transition: fill 0.3s ease, stroke 0.3s ease;
        }

        .button:hover .iconMinus {
            fill: #ffff;
            /* Green fill on hover */
            stroke: #c91508;
            /* Darker green stroke on hover */
        }

        .button:active .iconMinus {
            fill: #c91508;
            /* Even darker green fill on click */
            stroke: #f7d1cf;
            /* Lighter green stroke on click */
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
            line-height: 22px;
            color: #1469f2 !important
        }

        .chat-body .answer.left .avatar .status {
            right: 4px;
        }

        .chat-body .answer .avatar .status {
            bottom: 0;
        }

        .chat-body .answer.left .text {
            background: #ebebeb;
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
    border-right-color: #ebebeb;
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
            line-height: 17px;
            position: relative;
            padding-bottom: 1px;
            margin-top: 4px
        }

        .card .card-body {
            padding: 0.5rem 0.25rem !important;
        }

        /*RIGHT*/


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
            background: #e9f2ff;
    border-radius: 8px 0px 8px 8px;
    max-width: 500px;
    min-width: 350px;
    text-align: left !important
        }

        .chat-body .answer.right .text:before {
            right: -9px;
    top: 0;
    border-left-color: #e9f2ff;
    border-left-width: 10px;
}

        .chat-body .answer.right .time {
            padding-right: 12px;
            color: #ffff;
        }


        /* Chat body for appending */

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

        .timeline.timeline-5 .timeline-items .timeline-item .timeline-desc::before {
            content: "";
            position: absolute;
            width: 4px;
            min-height: 55px;
            background-color: #0040ff;
            top: 0px;
            left: 0px;
        }

        .timeline.timeline-5 .timeline-items .timeline-item .timeline-desc.timeline-desc-light-primary::before {
            background-color: #ff0000;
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

        .flightCommsLowerTab a {
            background: #d5d5d5;
            padding: 6px 14px 6px 14px;
            border-top: 3px solid transparent !important;
        }

        .flightCommsLowerTab a:hover {
            color: black;
            background: #d5d5d5;
            border-top: 3px solid black !important;
        }

        .flightCommsLowerTab .active {
            border-top: 3px solid black !important;
            background-color: #d5d5d5 !important;
        }

        #dsr input {
            width: 64%;
        }

        #dsr select {
            width: 64%;
        }

        #loading-fleetwatch-data {
            font-size: 11px;
            color: rgb(95, 95, 95);
            margin-left: 20px;
            display: none;
        }

        .leftPanelPinkBtn {
            background-color: #f7a7b5 !important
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

        .leftPanelItem {
            background: #ecebf3;
            min-height: 49px;
        }

        .departureIcon {
            padding: 10px 7px 10px 13px;
        }

        .descLogo {
            width: 15%;
        }

        .blueBadge {
            padding: 4px 4px 2px 4px !important;
        }

        .leftPanelItem2 {
            background: #f5f5f5 !important;
        }

        .leftPanelItem3 {
            background: #f7deff;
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

    </style>
    <div class="container-fluid">
        <div class="row pt-5">
            <div class="flex-column col-lg-4 col-sm-6 mb-10 mb-lg-1 pe-1">
                <div class="card card-flush">
                    <div class="card-header p-2 pt-4 mx-1" id="kt_chat_contacts_header">
                        <div class="m-demo__preview m-demo__preview--btn">
                            <div class="input-group input-group-sm mb-3 flightCommsDateContainer">
                                <span class="input-group-text darkBlueBtn h-35px mt-1">
                                    <button id="btn_prev_date" class="btn fw-bold p-0">
                                        <span class="svg-icon svg-icon-primary"><svg class="text-white" width="24"
                                                height="24" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M17.6 4L9.6 12L17.6 20H13.6L6.3 12.7C5.9 12.3 5.9 11.7 6.3 11.3L13.6 4H17.6Z"
                                                    fill="currentColor"></path>
                                            </svg>
                                        </span>
                                    </button>
                                </span>
                                <input class="form-control py-0 px-1 h-35px mt-1" placeholder="Date"  id="input_date"
                                    name="go_to_date" type="date" value="<?php echo e(date('Y-m-d')); ?>">
                                <span class="input-group-text rounded-end darkBlueBtn h-35px mt-1">
                                    <button id="btn_next_date" class="btn fw-bold p-0 rounded-end">
                                        <span class="svg-icon svg-icon-primary rounded-end"><svg class="text-white"
                                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M6 4L14 12L6 20H10L17.3 12.7C17.7 12.3 17.7 11.7 17.3 11.3L10 4H6Z"
                                                    fill="currentColor"></path>
                                            </svg>
                                        </span>
                                    </button>
                                </span>
                                <div class="m-demo__preview m-demo__preview--btn ">
                                    <button type="button"
                                        class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 w-65px darkBlueBtnHover submitButton" onClick="search_flight()">Submit</button>
                                    <button type="button" onClick="all_flight()"
                                        class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 deleteBtn">Today</button>
                                    <button type="button" onClick="window.location.reload();"
                                        class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 editBtn">Refresh</button>
                                </div>
                            </div>
                        </div>
                        <div class="m-demo__preview m-demo__preview--btn mb-3 text-dark">
                            <button type="button" onClick="arrival_flight()"
                                class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 fs-9  bg-gray-500">Arrivals</button>
                            <button type="button" id="departure_flight" onClick="departure_flight()"
                                class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 fs-9  bg-gray-500">Departures</button>
                            <button type="button" onClick="all_flight()"
                                class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 fs-9  bg-gray-500">All</button>
                            <button type="button"
                                class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 fs-9  bg-gray-500">Cancelled</button>
                        </div>
                        <form class="w-100 position-relative" autocomplete="off">
                            <i
                                class="ki-duotone ki-magnifier fs-3 text-gray-500 position-absolute top-50 ms-5 translate-middle-y"><span
                                    class="path1"></span><span class="path2"></span></i>

                            <input type="text" class="py-2 w-100 px-13 rounded" name="search" value=""
                                placeholder="Filter">
                        </form>
                    </div>
                    <div class="card-body p-1 pt-5" id="kt_chat_contacts_body">
                        <div class="scroll-y me-n5 pe-5 h-200px h-lg-auto mh-650px" data-kt-scroll="true"
                            data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                            data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_toolbar, #kt_app_toolbar, #kt_footer, #kt_app_footer, #kt_chat_contacts_header"
                            data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_contacts_body"
                            data-kt-scroll-offset="5px">
                            <div class="card card-flush mx-1" id="checking">
                                <div class="card-header min-h-20px justify-content-start p-0">
                                    <p class="p-2 text-dark fw-bold mb-0">
                                        Flight Details
                                    </p>
                                    <p class=" text-danger fw-bold ms-5 mt-2">
                                        <?php echo e($today); ?>

                                    </p>
                                </div>
                                <div class="card-body p-0 pt-0">
                                    <div class="timeline timeline-5">
                                        <div class="timeline-items" >
                                            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <a href="#" onClick="hit_me(<?php echo e($item['flight_id']); ?>)"
                                                    id="<?php echo e($item['flight_id']); ?>">
                                                    <div class="timeline-item ms-0 p-0 mt-1 leftPanelItem pb-1">
                                                        <div class="departureIcon float-start">
                                                            <img class="mh-25px mw-30px"
                                                                src="https://dhs.avbis.aero/assets/img/icons/others/departure32.png">
                                                        </div>
                                                        <div class="timeline-desc timeline-desc-light-primary mt-1 ">
                                                            <div class="m-0  d-flex">
                                                                <div class="w-70px">
                                                                    <img src="<?php echo e(asset('storage/airline_img/' . $item['airline_picture'])); ?>"
                                                                        class="w-65px">
                                                                </div>
                                                                <div class="two fs-7 mt-2 text-dark fw-bold ps-1 w-70px">
                                                                    <?php echo e($item['flight_info']); ?></div>
                                                                <div class="two fs-7 mt-2 text-dark fw-bold ps-1 w-85px">|
                                                                    <?php echo e($item['departure_code']); ?> -
                                                                    <?php echo e($item['arrival_code']); ?> </div>
                                                                <div class="one fs-8  mt-2 text-dark ps-1">
                                                                    <?php echo e($item['aircraft_aircraft_gate']); ?></div>
                                                            </div>

                                                            <div class="one m-0 d-flex mt-2">
                                                                <?php if(isset($item['atd']['time']) and !empty($item['atd']['time']) and $item['atd']['time'] != '--'): ?>
                                                                    <div class="ps-2 text-dark w-40px">
                                                                        <div
                                                                            class="badge badge-primary rounded-1 fs-9 blueBadge darkBlueBtn">
                                                                            ATD</div>
                                                                    </div>
                                                                    <div class="ps-2 text-dark fs-7 w-100px fw-semibold">
                                                                        <?php echo e($item['atd']['time']); ?>

                                                                    </div>
                                                                <?php elseif(isset($item['std']['time']) and !empty($item['std']['time']) and $item['std']['time'] != '--'): ?>
                                                                    <div class="ps-2 text-dark w-40px">
                                                                        <div
                                                                            class="badge badge-primary rounded-1 fs-9 blueBadge darkBlueBtn">
                                                                            STD</div>
                                                                    </div>
                                                                    <div class="ps-2 text-dark fs-7 w-100px fw-semibold"><?php echo e($item['std']['time']); ?>

                                                                    </div>
                                                                <?php elseif(isset($item['etd']['time']) and !empty($item['etd']['time']) and $item['etd']['time'] != '--'): ?>
                                                                    <div class="ps-2 text-dark w-40px">
                                                                        <div
                                                                            class="badge badge-primary rounded-1 fs-9 blueBadge darkBlueBtn">
                                                                            ETD</div>
                                                                    </div>
                                                                    <div class="ps-2 text-dark fs-7 w-100px fw-semibold"><?php echo e($item['etd']['time']); ?>

                                                                    </div>
                                                                <?php elseif(isset($item['ptd']['time']) and !empty($item['ptd']['time']) and $item['ptd']['time'] != '--'): ?>
                                                                    <div class="ps-2 text-dark w-40px">
                                                                        <div
                                                                            class="badge badge-primary rounded-1 fs-9 blueBadge darkBlueBtn">
                                                                            PTD</div>
                                                                    </div>
                                                                    <div class="ps-2 text-dark fs-7 w-100px fw-semibold"><?php echo e($item['ptd']['time']); ?>

                                                                    </div>
                                                                <?php endif; ?>


                                                                <?php if(isset($item['ata']['time']) and !empty($item['ata']['time']) and $item['ata']['time'] != '--'): ?>
                                                                <div class="ps-2 text-dark w-40px">
                                                                    <div
                                                                        class="badge badge-primary rounded-1 fs-9 blueBadge darkBlueBtn">
                                                                        ATA</div>
                                                                </div>

                                                                <div class="ps-2 text-dark fs-7 w-100px fw-semibold"><?php echo e($item['ata']['time']); ?></div>
                                                                <?php elseif(isset($item['sta']['time']) and !empty($item['sta']['time']) and $item['sta']['time'] != '--'): ?>
                                                                    <div
                                                                        class="badge badge-primary rounded-1 fs-9 blueBadge darkBlueBtn">
                                                                        STA</div>
                                                                    <div class="ps-2 text-dark fs-7 w-100px fw-semibold"><?php echo e($item['sta']['time']); ?></div>
                                                                <?php elseif(isset($item['eta']['time']) and !empty($item['eta']['time']) and $item['eta']['time'] != '--'): ?>
                                                                <div class="ps-2 text-dark w-40px">
                                                                    <div
                                                                    class="badge badge-primary rounded-1 fs-9 blueBadge darkBlueBtn">
                                                                    ETA</div>
                                                                </div>
                                                                    <div class="ps-2 text-dark fs-7 w-100px fw-semibold"><?php echo e($item['eta']['time']); ?></div>
                                                                <?php elseif(isset($item['pta']['time']) and !empty($item['pta']['time']) and $item['pta']['time'] != '--'): ?>
                                                                    <div
                                                                        class="badge badge-primary rounded-1 fs-9 blueBadge darkBlueBtn">
                                                                        PTA</div>
                                                                    <div class="ps-2 text-dark fs-7 w-100px fw-semibold"><?php echo e($item['pta']['time']); ?></div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <h6 align="center" style="padding-top:10px">Total Flights :  <?php echo e($total_count); ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flightcommdetailget col-lg-8 col-sm-6 ">
            </div>
        </div>
    </div>
    


    <script></script>
    <script>
    $(document).ready(function(){

/*  $('button.add-to-program-popover').click(function() {
   if (!$('.movement-program-select').hasClass("select2-hidden-accessible")) {
     $('.movement-program-select').select2({
       width: "100%",
       dropdownParent: $('.popover-content')
     });
   }
 }); */



        // closepop = function(){
        //     $('[data-toggle="popover"]').popover('hide');
        // }

        // var pop = $('[data-toggle="popover"]').popover({
        // html:true,
        // content: function(){
        // return  "<p></p>"
        // }});

        $('#btn_prev_date').on('click', function() {

                var currentDate = new Date($('#input_date').val());
                currentDate.setDate(currentDate.getDate() - 1);
                prevdate = formatDate(currentDate)
                $('#input_date').val(prevdate);
            });

        $('#btn_next_date').on('click', function() {
            var currentDate = new Date($('#input_date').val());
            currentDate.setDate(currentDate.getDate() + 1);
            nextdate = formatDate(currentDate)
            $('#input_date').val(nextdate);
        })

    });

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


        function hit_me(flight_id){
            // alert(flight_id);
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
                    setInterval(get_chat, 2000);
                    get_attach(flight_id);
                    get_chat();


                },
                error: function() {
                    alert('An error occurred while fetching flight details.');
                },
            });
        }

        function departure_flight(){
            jQuery('#checking').html('');
            $.ajax({
                type: 'GET',
                url: '/flight-comms/departure',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    jQuery('#checking').html(response);
                },
                error: function () {
                    alert('An error occurred while fetching flight details.');
                },
            });
        }

        function arrival_flight(){
            jQuery('#checking').html('');
            $.ajax({
                type: 'GET',
                url: '/flight-comms/arrival',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    jQuery('#checking').html(response);
                },
                error: function () {
                    alert('An error occurred while fetching flight details.');
                },
            });
        }


        function all_flight(){
            jQuery('#checking').html('');
            $.ajax({
                type: 'GET',
                url: '/flight-comms/all',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    jQuery('#checking').html(response);
                },
                error: function () {
                    alert('An error occurred while fetching flight details.');
                },
            });
        }

        function search_flight(){
            jQuery('#checking').html('');
            var date = document.getElementById('input_date').value;
            $.ajax({
                type: 'GET',
                url: '/flight-comms/search_flight',
                data: { date: date},
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    jQuery('#checking').html(response);
                },
                error: function () {
                    alert('An error occurred while fetching flight details.');
                },
            });
        }




        // function check_in_save(){
        //     var flight_id = document.getElementById('flight_id').value;
        //     var gate = document.getElementById('gate').value;
        //     var pos = document.getElementById('pos').value;
        //     var ckin_desk_no = document.getElementById('ckin_desk_no').value;
        //     var ckin_secured = document.getElementById('ckin_secured').value;
        //     var ckin_desk_used = document.getElementById('ckin_desk_used').value;
        //     var secured_gate = document.getElementById('secured_gate').value;
        //     var ckin_opened = document.getElementById('ckin_opened').value;
        //     var ckin_closed = document.getElementById('ckin_closed').value;
        //     var bdg_gate_opened = document.getElementById('bdg_gate_opened').value;
        //     var bdg_gate_started = document.getElementById('bdg_gate_started').value;
        //     var bdg_gate_completed = document.getElementById('bdg_gate_completed').value;
        //     var ckin_staff = document.getElementById('ckin_staff').value;
        //     var spvr = document.getElementById('spvr').value;
        //     var flight_special = document.getElementById('flight_special').value;
        //     var flight_booking_status = document.getElementById('flight_booking_status').value;
        //     var flight_schedule_info = document.getElementById('flight_schedule_info').value;
        //     var flight_docs_check = document.getElementById('flight_docs_check').value;
        //     var flight_ramp = document.getElementById('flight_ramp').value;
        //     var flight_other = document.getElementById('flight_other').value;
        //     $.ajax({
        //         type: 'POST',
        //         url: 'api/flight-comm/check_in_save',
        //         data: { flight_id: flight_id,
        //             gate: gate,
        //             pos: pos,
        //             ckin_desk_no: ckin_desk_no,
        //             ckin_secured: ckin_secured,
        //             ckin_desk_used: ckin_desk_used,
        //             secured_gate: secured_gate,
        //             ckin_opened: ckin_opened,
        //             ckin_closed: ckin_closed,
        //             bdg_gate_opened: bdg_gate_opened,
        //             bdg_gate_started: bdg_gate_started,
        //             bdg_gate_completed: bdg_gate_completed,
        //             ckin_staff: ckin_staff,
        //             spvr: spvr,
        //             spvr_remarks: spvr_remarks,
        //             flight_other: flight_other,
        //             flight_ramp: flight_ramp,
        //             flight_docs_check: flight_docs_check,
        //             flight_schedule_info: flight_schedule_info,
        //             flight_booking_status: flight_booking_status,
        //             flight_special: flight_special
        //         },
        //         headers: {
        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //         },
        //         success: function (response) {
        //             console.log(response);
        //         },
        //         error: function () {
        //             alert('error occured .');
        //         },
        //     });
        // }
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal65ede9bdbeee833532a85ff2d98ee9d3)): ?>
<?php $attributes = $__attributesOriginal65ede9bdbeee833532a85ff2d98ee9d3; ?>
<?php unset($__attributesOriginal65ede9bdbeee833532a85ff2d98ee9d3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal65ede9bdbeee833532a85ff2d98ee9d3)): ?>
<?php $component = $__componentOriginal65ede9bdbeee833532a85ff2d98ee9d3; ?>
<?php unset($__componentOriginal65ede9bdbeee833532a85ff2d98ee9d3); ?>
<?php endif; ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-comms_b\flight-comms.blade.php ENDPATH**/ ?>