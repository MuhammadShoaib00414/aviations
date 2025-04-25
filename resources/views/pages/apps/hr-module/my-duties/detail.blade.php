<x-default-layout>
    @section('title')
        My Duties
    @endsection
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/js/custom/staff-timeline/timeline.css') }}">
        <style>
            .officeDuties {
                background: #8ecae6;
                border: 2px solid #219ebc;
            }

            .transition-arrow {
                transition: transform 0.3s ease;
            }

            .arrow-default {
                transform: rotate(0deg);
                /* ↓ down */
            }

            .arrow-rotated {
                transform: rotate(90deg);
                /* ← left */
                stroke: red
            }

            .grid-container {
                display: grid;
                grid-template-columns: repeat(5, 1fr);
                /* Default: <1100px */
                gap: 5px;
            }

            @media (min-width: 1400px) {
                .grid-container {
                    grid-template-columns: repeat(7, 1fr);
                    /* ≥1100px */
                }
            }

            .highlight-box {
                background: #e2e2f7;
                border-radius: 5px;
                transition: background 0.3s ease;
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

            .markedDuties {
                background: rgb(136, 234, 136);
                border: 2px solid green;
            }

            .Leave {
                background: rgb(231 127 127);
                border: 2px solid red;
            }

            .dayOff {
                background: rgb(240, 166, 64);
                border: 2px solid rgb(255, 149, 0);
            }

            .w-140px {
                width: 140px;
            }

            .card {
                height: 120px;
                border-radius: 20px;
                transition: 0.5s ease-out;
                overflow: visible;
                border: 2px solid transparent !important
            }

            .card-details {
                place-content: center;
            }

            .card-button {
                transform: translate(-50%, 125%);
                width: 60%;
                color: #fff;
                left: 50%;
                bottom: 0;
                opacity: 0;
                transition: 0.3s ease-out;
            }

            .officeDuties .card-button {
                background-color: #219ebc;
            }

            .markedDuties .card-button {
                background-color: green;
                transform: translate(-50%, 50%);
                opacity: 1;
            }

            .officeDuties:hover {
                border-color: #219ebc !important;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .card:hover .card-button {
                transform: translate(-50%, 50%);
                opacity: 1;
            }

            .GTMP:hover .card-button {
                background: #e37400;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .GDOC:hover .card-button {
                background: #1e9ab2;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .ACCS:hover .card-button {
                background: #ff9e00;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .SPVR:hover .card-button {
                background: #ffbb00;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .CKIN:hover .card-button {
                background: #f2545b;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .GATE:hover .card-button {
                background: #00bfa5;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .TKTG:hover .card-button {
                background: #00bcd4;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .TRC:hover .card-button {
                background: #3282b8;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .QHOST:hover .card-button {
                background: #2962ff;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .TRC2:hover .card-button {
                background: #2ab7ca;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .WOUT:hover .card-button {
                background: #1e3a8a;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .LOFO:hover .card-button {
                background: #4b0082;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .SECS:hover .card-button {
                background: #ff9800 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .DOCC:hover .card-button {
                background: #004d40;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .ASVC:hover .card-button {
                background: #ff3d00;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .MAAS:hover .card-button {
                background: #0047ab;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .ADMN:hover .card-button {
                background: #ff5722;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .AUX:hover .card-button {
                background: #cddc39;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .SECG:hover .card-button {
                background: #f44336;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .CSD:hover .card-button {
                background: #a0522d;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .FDOC:hover .card-button {
                background: #673ab7;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .LDCL:hover .card-button {
                background: #0d47a1;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .OCC:hover .card-button {
                background: #8e24aa;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .GHBG:hover .card-button {
                background: #00695c;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .GTMP:hover {
                border-color: #e37400 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .GDOC:hover {
                border-color: #1e9ab2 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .ACCS:hover {
                border-color: #ff9e00 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .SPVR:hover {
                border-color: #ffbb00 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .CKIN:hover {
                border-color: #f2545b !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .GATE:hover {
                border-color: #00bfa5 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .TKTG:hover {
                border-color: #00bcd4 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .TRC:hover {
                border-color: #3282b8 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .QHOST:hover {
                border-color: #2962ff !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .TRC2:hover {
                border-color: #2ab7ca !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .WOUT:hover {
                border-color: #1e3a8a !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .LOFO:hover {
                border-color: #4b0082 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .SECS:hover {
                border-color: #ff9800 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .DOCC:hover {
                border-color: #004d40 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .ASVC:hover {
                border-color: #ff3d00 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .MAAS:hover {
                border-color: #0047ab !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .ADMN:hover {
                border-color: #ff5722 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .AUX:hover {
                border-color: #cddc39 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .SECG:hover {
                border-color: #f44336 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .CSD:hover {
                border-color: #a0522d !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .FDOC:hover {
                border-color: #673ab7 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .LDCL:hover {
                border-color: #0d47a1 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .OCC:hover {
                border-color: #8e24aa !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .GHBG:hover {
                border-color: #00695c !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }
        </style>
    @endpush
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">My Duties</a></li>
            </ul>
        </div>
    </div>
    <div class="navigation my-1 ">
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 active "
                    data-bs-toggle="tab" href="#TodayData" aria-selected="true" role="tab" tabindex="-1">
                    Today</button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 "
                    data-bs-toggle="tab" id="service_sla" href="#Last7Days" aria-selected="false" role="tab"
                    tabindex="-1">
                    Last 4 weeks</button>
            </li>
            {{-- <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 "
                    data-bs-toggle="tab" id="report_tab" href="#Last15Days" aria-selected="false" role="tab"
                    tabindex="-1">
                    Last 15 Days
                </button>
            </li> --}}
        </ul>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active tableStandard" id="TodayData" role="tabpanel"
            aria-labelledby="flightsTab-tab">
            <div class="row mb-5">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mt-5 ms-2 mt-5 ms-2 fs-xxl-6 fs-lg-7">2025-04-24 Thursday</h5>
                    <div class="mt-5 ms-2"><span class="label-warning-PlnStaff rounded fs-6 text-light p-1">Start
                            time
                            03:00
                        </span><span class="label-warning-ActStaff rounded fs-6 text-light p-1 ms-3">End Time
                            06:00</span></div>
                </div>
                <div class="col-lg-2 col-sm-6 my-5">
                    <div class="card position-relative p-0 text-light CKIN text-light">
                        <div class="card-details h-100 d-grid mt-n1">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">CKIN</p>
                                <p class="mb-0 text-title text-nowrap">T-1</p>
                            </div>
                            <p class="mb-2  text-nowrap text-center">BA 905</p>
                            <p class="mb-2 fs-8 text-nowrap"><span
                                    class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                    Time</span>
                                13:40 - 16:50
                            </p>
                            <p class="mb-2 fs-8 text-nowrap"><span
                                    class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                    Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6 my-5">
                    <div class="card position-relative p-0 text-light GATE text-light">
                        <div class="card-details h-100 d-grid mt-n1">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                <p class="mb-0 text-title text-nowrap">T-1</p>
                            </div>
                            <p class="mb-2  text-nowrap text-center">BA 905</p>
                            <p class="mb-2 fs-8 text-nowrap"><span
                                    class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                    Time</span>
                                17:00 - 18:10
                            </p>
                            <p class="mb-2 fs-8 text-nowrap"><span
                                    class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                    Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6 my-5">
                    <div class="card position-relative p-0 officeDuties">
                        <div class="card-details h-100 d-grid mt-n1">
                            <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Office Duty</p>
                            <p class="mb-2  text-nowrap text-center">British Airways</p>
                            <p class="mb-2 fs-8 text-nowrap"><span
                                    class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                    Time</span>
                                19:00 - 19:50
                            </p>
                            <p class="mb-2 fs-8 text-nowrap"><span
                                    class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                    Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6 my-5">
                    <div class="card position-relative p-0 markedDuties">
                        <div class="card-details h-100 d-grid mt-n1">
                            <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Technical Duty</p>
                            <p class="mb-2  text-nowrap text-center">British Airways</p>
                            <p class="mb-2 fs-8 text-nowrap"><span
                                    class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                    Time</span>
                                20:12 - 21:30
                            </p>
                            <p class="mb-2 fs-8 text-nowrap"><span
                                    class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                    Time</span> 20:12 - 21:30
                            </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6 my-5">
                    <div class="card position-relative p-0 ASVC text-light">
                        <div class="card-details h-100 d-grid mt-n1">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">ASVC</p>
                                <p class="mb-0 text-title text-nowrap">T-1</p>
                            </div>
                            <p class="mb-2  text-nowrap text-center">British Airways</p>
                            <p class="mb-2 fs-8 text-nowrap"><span
                                    class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                    Time</span>
                                21:40 - 22:10
                            </p>
                            <p class="mb-2 fs-8 text-nowrap"><span
                                    class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                    Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6 my-5">
                    <div class="card position-relative p-0 markedDuties">
                        <div class="card-details h-100 d-grid mt-n1">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">SPVR</p>
                                <p class="mb-0 text-title text-nowrap">T-1</p>
                            </div>
                            <p class="mb-2  text-nowrap text-center">BA 905</p>
                            <p class="mb-2 fs-8 text-nowrap"><span
                                    class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                    Time</span>
                                22:15 - 23:00
                            </p>
                            <p class="mb-2 fs-8 text-nowrap"><span
                                    class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                    Time</span> 22:15 - 23:00
                            </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-sm-12 d-flex flex-wrap">
                    <span
                        class="w-150px officeDuties h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Office
                        Duties</span>
                    <span
                        class="w-150px markedDuties h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Marked
                        Duties</span>
                    <span
                        class="w-150px Leave h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Leave</span>
                    <span
                        class="w-150px dayOff h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Day
                        Off</span>
                </div>
                <div class="col-sm-12 d-flex flex-wrap">
                    <span
                        class="color_item flight_color w-65px ADMN h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">ADMN</span>
                    <span
                        class="color_item flight_color w-65px CKIN h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">CKIN</span>
                    <span
                        class="color_item flight_color w-65px GATE h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">GATE</span>
                    <span
                        class="color_item flight_color w-65px TRC h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">TRC</span>
                    <span
                        class="color_item flight_color w-65px LOFO h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">LOFO</span>
                    <span
                        class="color_item flight_color w-65px SPVR h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">SPVR</span>
                    <span
                        class="color_item flight_color w-65px SECS h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">SECS</span>
                    <span
                        class="color_item flight_color w-65px TKTG h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">TKTG</span>
                    <span
                        class="color_item flight_color w-65px TURN h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">TURN</span>
                    <span
                        class="color_item flight_color w-65px LDCL h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">LDCL</span>
                    <span
                        class="color_item flight_color w-65px DOCC h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">DOCC</span>
                    <span
                        class="color_item flight_color w-65px AUX h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">AUX</span>
                    <span
                        class="color_item flight_color w-65px MAAS h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">MAAS</span>
                    <span
                        class="color_item flight_color w-65px SECG h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">SECG</span>
                    <span
                        class="color_item flight_color w-65px CSD h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">CSD</span>
                    <span
                        class="color_item flight_color w-65px FDOC h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">FDOC</span>
                    <span
                        class="color_item flight_color w-65px OCC h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">OCC</span>
                    <span
                        class="color_item flight_color w-65px ASVC h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">ASVC</span>
                    <span
                        class="color_item flight_color w-65px WOUT h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">WOUT</span>
                    <span
                        class="color_item flight_color w-65px QHOST h-25px text-center text-white fs-7 me-0 rounded mt-2 d-flex justify-content-center align-items-center"
                        style="background-color: #3558be">OTHER</span>
                </div>
            </div>
        </div>
        <div class="tab-pane fade tableStandard" id="Last7Days" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="week">
                <h4 class="ms-2 mb-0 mt-5">Week 14</h4>
                <div class="grid-container">


                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-21 Monday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    08:15
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    21:49</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster3" aria-expanded="false"
                                aria-controls="collapse_roster3">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            04.09hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-22 Tuesday</h5>
                        <div class="row mb-5">
                            <div class="col-lg-12 col-sm-2">
                                <div class="card position-relative p-5 Leave h-25px">
                                    <div class="card-details h-100 d-grid">
                                        <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3 mb-0 mt-3">
                                            Leave
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-23 Wednesday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    07:45
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    22:18</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster2" aria-expanded="false"
                                aria-controls="collapse_roster2">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            05.33hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-24 Thursday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    03:00
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2 mb-2">End
                                    Time
                                    06:00</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster" aria-expanded="false"
                                aria-controls="collapse_roster">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            30hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-25 Friday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    06:15
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    23:44</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster5" aria-expanded="false"
                                aria-controls="collapse_roster5">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            06.59hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-26 Saturday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    16:15
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    21:16</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster4" aria-expanded="false"
                                aria-controls="collapse_roster4">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            07.31hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-27 Sunday</h5>
                        <div class="row mb-5">
                            <div class="col-lg-12 col-sm-2">
                                <div class="card position-relative p-5 dayOff h-25px">
                                    <div class="card-details h-100 d-grid">
                                        <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3 mb-0 mt-3">
                                            Day
                                            Off
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                 
                  
                </div>
                <div class="row mb-5 collapse" id="collapse_roster">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 GATE text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">AI122</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    06:45 - 08:11
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 CKIN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">CKIN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">AI122</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    10:00 - 11:01
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 10:00 - 11:01
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">AI122</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    19:00 - 20:30
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Support</p>
                                <p class="mb-2  text-nowrap text-center">Air India</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    20:00 - 21:07
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">Air India</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    20:15 - 21:13
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Technical Duty</p>
                                <p class="mb-2  text-nowrap text-center">Air India</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    20:30 - 21:28
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster2">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">BA128</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    07:45 - 08:59
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 07:45 - 08:59
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Debrief</p>
                                <p class="mb-2  text-nowrap text-center">British Airways</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    09:45 - 10:41
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 09:45 - 10:41
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">BA128</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    12:15 - 13:43
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 TKTG text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">TKTG</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">BA128</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    14:00 - 14:54
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 14:00 - 14:54
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">British Airways</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    15:45 - 16:32
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">British Airways</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    18:45 - 19:47
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 18:45 - 19:47
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 CKIN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">CKIN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">BA844</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    21:30 - 22:18
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster3">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:15 - 09:25
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:30 - 09:55
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 08:30 - 09:55
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS307</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    11:15 - 12:36
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    12:15 - 13:05
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 GATE text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS356</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    15:00 - 15:46
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    21:00 - 21:49
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 21:00 - 21:49
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster4">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 SECS text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">SECS</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS220</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    06:15 - 07:35
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 TRC text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">TRC</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS220</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    13:00 - 14:04
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 SPVR text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">SPVR</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS340</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    14:00 - 15:17
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 ADMN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">ADMN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS149</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    16:45 - 17:42
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 CKIN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">CKIN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS777</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    18:00 - 19:24
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Technical Duty</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    18:15 - 19:21
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    19:00 - 19:46
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Debrief</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    20:00 - 21:09
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 20:00 - 21:09
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS993</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    20:15 - 21:16
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster5">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 TRC text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">TRC</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">VY275</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    06:15 - 07:21
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 GATE text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">VY555</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:45 - 09:58
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">Vueling</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    10:15 - 11:08
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 10:15 - 11:08
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 ADMN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">ADMN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">VY463</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    16:15 - 17:34
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">Vueling</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    16:45 - 17:37
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 ASVC text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">ASVC</p>
                                <p class="mb-2  text-nowrap text-center">VY737</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    22:00 - 23:06
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 SPVR text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">SPVR</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">VY737</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    22:30 - 23:44
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                </div>
                <hr>
            </div>
            <div class="week">
                <h4 class="ms-2 mb-0 mt-5">Week 13</h4>
                <div class="grid-container">


                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-14 Monday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    08:15
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    21:49</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster9" aria-expanded="false"
                                aria-controls="collapse_roster9">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            04.09hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-15 Tuesday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    06:15
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    23:44</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster12" aria-expanded="false"
                                aria-controls="collapse_roster12">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                        class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                        Hours
                        04.09hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-16 Wednesday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    07:45
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    22:18</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster8" aria-expanded="false"
                                aria-controls="collapse_roster8">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            05.33hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-17 Thursday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    03:00
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2 mb-2">End
                                    Time
                                    06:00</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster7" aria-expanded="false"
                                aria-controls="collapse_roster7">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            30hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-18 Friday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    06:15
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    23:44</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster11" aria-expanded="false"
                                aria-controls="collapse_roster11">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            06.59hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-19 Saturday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    16:15
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    21:16</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster10" aria-expanded="false"
                                aria-controls="collapse_roster10">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            07.31hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-20 Sunday</h5>
                        <div class="row mb-5">
                            <div class="col-lg-12 col-sm-2">
                                <div class="card position-relative p-5 dayOff h-25px">
                                    <div class="card-details h-100 d-grid">
                                        <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3 mb-0 mt-3">
                                            Day
                                            Off
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
                <div class="row mb-5 collapse" id="collapse_roster7">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 GATE text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">AI122</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    06:45 - 08:11
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 CKIN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">CKIN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">AI122</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    10:00 - 11:01
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 10:00 - 11:01
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">AI122</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    19:00 - 20:30
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Support</p>
                                <p class="mb-2  text-nowrap text-center">Air India</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    20:00 - 21:07
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">Air India</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    20:15 - 21:13
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Technical Duty</p>
                                <p class="mb-2  text-nowrap text-center">Air India</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    20:30 - 21:28
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster8">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">BA128</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    07:45 - 08:59
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 07:45 - 08:59
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Debrief</p>
                                <p class="mb-2  text-nowrap text-center">British Airways</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    09:45 - 10:41
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 09:45 - 10:41
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">BA128</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    12:15 - 13:43
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 TKTG text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">TKTG</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">BA128</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    14:00 - 14:54
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 14:00 - 14:54
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">British Airways</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    15:45 - 16:32
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">British Airways</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    18:45 - 19:47
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 18:45 - 19:47
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 CKIN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">CKIN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">BA844</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    21:30 - 22:18
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster9">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:15 - 09:25
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:30 - 09:55
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 08:30 - 09:55
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS307</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    11:15 - 12:36
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    12:15 - 13:05
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 GATE text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS356</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    15:00 - 15:46
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    21:00 - 21:49
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 21:00 - 21:49
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster10">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 SECS text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">SECS</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS220</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    06:15 - 07:35
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 TRC text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">TRC</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS220</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    13:00 - 14:04
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 SPVR text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">SPVR</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS340</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    14:00 - 15:17
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 ADMN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">ADMN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS149</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    16:45 - 17:42
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 CKIN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">CKIN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS777</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    18:00 - 19:24
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Technical Duty</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    18:15 - 19:21
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    19:00 - 19:46
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Debrief</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    20:00 - 21:09
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 20:00 - 21:09
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS993</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    20:15 - 21:16
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster11">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 TRC text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">TRC</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">VY275</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    06:15 - 07:21
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 GATE text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">VY555</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:45 - 09:58
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">Vueling</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    10:15 - 11:08
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 10:15 - 11:08
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 ADMN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">ADMN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">VY463</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    16:15 - 17:34
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">Vueling</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    16:45 - 17:37
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 ASVC text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">ASVC</p>
                                <p class="mb-2  text-nowrap text-center">VY737</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    22:00 - 23:06
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 SPVR text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">SPVR</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">VY737</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    22:30 - 23:44
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster12">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:15 - 09:25
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:30 - 09:55
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 08:30 - 09:55
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS307</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    11:15 - 12:36
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    12:15 - 13:05
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 GATE text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS356</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    15:00 - 15:46
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    21:00 - 21:49
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 21:00 - 21:49
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                </div>
                <hr>
            </div>
            <div class="week">
                <h4 class="ms-2 mb-0 mt-5">Week 12</h4>
                <div class="grid-container">


                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-07 Monday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    08:15
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    21:49</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster13" aria-expanded="false"
                                aria-controls="collapse_roster13">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            04.09hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-08 Tuesday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    06:15
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    23:44</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster14" aria-expanded="false"
                                aria-controls="collapse_roster14">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                        class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                        Hours
                        04.09hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-09 Wednesday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    07:45
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    22:18</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster18" aria-expanded="false"
                                aria-controls="collapse_roster18">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            05.33hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-10 Thursday</h5>
                        <div class="col-lg-12 col-sm-2">
                            <div class="card position-relative p-5 Leave h-25px">
                                <div class="card-details h-100 d-grid">
                                    <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3 mb-0 mt-3">
                                        Leave
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-11 Friday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    06:15
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    23:44</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster16" aria-expanded="false"
                                aria-controls="collapse_roster16">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            06.59hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-12 Saturday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    16:15
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    21:16</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster17" aria-expanded="false"
                                aria-controls="collapse_roster17">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            07.31hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-20 Sunday</h5>
                        <div class="row mb-5">
                            <div class="col-lg-12 col-sm-2">
                                <div class="card position-relative p-5 dayOff h-25px">
                                    <div class="card-details h-100 d-grid">
                                        <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3 mb-0 mt-3">
                                            Day
                                            Off
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster18">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">BA128</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    07:45 - 08:59
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 07:45 - 08:59
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Debrief</p>
                                <p class="mb-2  text-nowrap text-center">British Airways</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    09:45 - 10:41
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 09:45 - 10:41
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">BA128</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    12:15 - 13:43
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 TKTG text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">TKTG</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">BA128</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    14:00 - 14:54
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 14:00 - 14:54
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">British Airways</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    15:45 - 16:32
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">British Airways</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    18:45 - 19:47
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 18:45 - 19:47
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 CKIN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">CKIN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">BA844</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    21:30 - 22:18
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster13">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:15 - 09:25
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:30 - 09:55
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 08:30 - 09:55
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS307</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    11:15 - 12:36
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    12:15 - 13:05
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 GATE text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS356</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    15:00 - 15:46
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    21:00 - 21:49
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 21:00 - 21:49
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster17">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 SECS text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">SECS</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS220</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    06:15 - 07:35
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 TRC text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">TRC</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS220</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    13:00 - 14:04
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 SPVR text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">SPVR</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS340</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    14:00 - 15:17
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 ADMN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">ADMN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS149</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    16:45 - 17:42
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 CKIN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">CKIN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS777</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    18:00 - 19:24
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Technical Duty</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    18:15 - 19:21
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    19:00 - 19:46
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Debrief</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    20:00 - 21:09
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 20:00 - 21:09
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS993</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    20:15 - 21:16
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster16">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 TRC text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">TRC</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">VY275</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    06:15 - 07:21
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 GATE text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">VY555</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:45 - 09:58
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">Vueling</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    10:15 - 11:08
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 10:15 - 11:08
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 ADMN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">ADMN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">VY463</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    16:15 - 17:34
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">Vueling</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    16:45 - 17:37
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 ASVC text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">ASVC</p>
                                <p class="mb-2  text-nowrap text-center">VY737</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    22:00 - 23:06
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 SPVR text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">SPVR</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">VY737</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    22:30 - 23:44
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster14">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:15 - 09:25
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:30 - 09:55
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 08:30 - 09:55
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS307</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    11:15 - 12:36
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    12:15 - 13:05
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 GATE text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS356</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    15:00 - 15:46
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    21:00 - 21:49
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 21:00 - 21:49
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                </div>
                <hr>
            </div>

            <div class="week">
                <h4 class="ms-2 mb-0 mt-5">Week 11</h4>
                <div class="grid-container">


                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-03-31 Monday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    08:15
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    21:49</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster15" aria-expanded="false"
                                aria-controls="collapse_roster15">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            04.09hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-01 Tuesday</h5>
                        <div class="col-lg-12 col-sm-2">
                            <div class="card position-relative p-5 Leave h-25px">
                                <div class="card-details h-100 d-grid">
                                    <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3 mb-0 mt-3">
                                        Leave
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-02 Wednesday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    07:45
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    22:18</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster20" aria-expanded="false"
                                aria-controls="collapse_roster20">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            05.33hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-03 Thursday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    06:15
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    23:44</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster19" aria-expanded="false"
                                aria-controls="collapse_roster19">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                        class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                        Hours
                        04.09hr</span>
                     
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-04 Friday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    06:15
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    23:44</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster21" aria-expanded="false"
                                aria-controls="collapse_roster21">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            06.59hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-12 Saturday</h5>
                        <div class="mt-2 ms-2 d-flex justify-content-between align-items-center">
                            <div>
                                <span
                                    class="label-warning-PlnStaff rounded fs-8 text-light p-1 d-block w-125px mb-2">Start
                                    Time
                                    16:15
                                </span><span
                                    class="label-warning-ActStaff rounded fs-8 text-light p-1 d-inline-block w-125px mb-2">End
                                    Time
                                    21:16</span>
                            </div><button class="collapse-toggle-btn border-0 bg-transparent ms-1"
                                data-bs-toggle="collapse" data-bs-target="#collapse_roster22" aria-expanded="false"
                                aria-controls="collapse_roster22">
                                <svg id="collapseIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="collapse-icon h-25px transition-arrow arrow-default">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </button>
                        </div>
                        <span
                            class="label-warning-slaStaff rounded fs-8 text-light p-1 d-inline-block ms-2 w-125px">Total
                            Hours
                            07.31hr</span>
                    </div>
                    <div class="dateBox mt-5 p-1">
                        <h5 class="ms-2 fs-xxl-6 fs-lg-7">2025-04-20 Sunday</h5>
                        <div class="row mb-5">
                            <div class="col-lg-12 col-sm-2">
                                <div class="card position-relative p-5 dayOff h-25px">
                                    <div class="card-details h-100 d-grid">
                                        <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3 mb-0 mt-3">
                                            Day
                                            Off
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster20">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">BA128</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    07:45 - 08:59
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 07:45 - 08:59
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Debrief</p>
                                <p class="mb-2  text-nowrap text-center">British Airways</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    09:45 - 10:41
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 09:45 - 10:41
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">BA128</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    12:15 - 13:43
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 TKTG text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">TKTG</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">BA128</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    14:00 - 14:54
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 14:00 - 14:54
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">British Airways</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    15:45 - 16:32
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">British Airways</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    18:45 - 19:47
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 18:45 - 19:47
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 CKIN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">CKIN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">BA844</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    21:30 - 22:18
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster15">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:15 - 09:25
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:30 - 09:55
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 08:30 - 09:55
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS307</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    11:15 - 12:36
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    12:15 - 13:05
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 GATE text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS356</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    15:00 - 15:46
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    21:00 - 21:49
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 21:00 - 21:49
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster22">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 SECS text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">SECS</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS220</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    06:15 - 07:35
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 TRC text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">TRC</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS220</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    13:00 - 14:04
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 SPVR text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">SPVR</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS340</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    14:00 - 15:17
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 ADMN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">ADMN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS149</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    16:45 - 17:42
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 CKIN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">CKIN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS777</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    18:00 - 19:24
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Technical Duty</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    18:15 - 19:21
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    19:00 - 19:46
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Debrief</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    20:00 - 21:09
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 20:00 - 21:09
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS993</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    20:15 - 21:16
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster21">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 TRC text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">TRC</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">VY275</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    06:15 - 07:21
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 GATE text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">VY555</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:45 - 09:58
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">Vueling</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    10:15 - 11:08
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 10:15 - 11:08
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 ADMN text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">ADMN</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">VY463</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    16:15 - 17:34
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">Vueling</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    16:45 - 17:37
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 ASVC text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">ASVC</p>
                                <p class="mb-2  text-nowrap text-center">VY737</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    22:00 - 23:06
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 SPVR text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> D </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">SPVR</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">VY737</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    22:30 - 23:44
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 collapse" id="collapse_roster19">
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:15 - 09:25
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    08:30 - 09:55
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 08:30 - 09:55
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 LOFO text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">LOFO</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS307</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    11:15 - 12:36
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 officeDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Coordination</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    12:15 - 13:05
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 GATE text-light">
                            <div class="card-details h-100 d-grid mt-n1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="IconCircle bg-white h-20px w-20px pt-0"> A </span>
                                    <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">GATE</p>
                                    <p class="mb-0 text-title text-nowrap">T-1</p>
                                </div>
                                <p class="mb-2  text-nowrap text-center">MS356</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    15:00 - 15:46
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0"
                                data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                                Duty</button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 my-5">
                        <div class="card position-relative p-0 markedDuties">
                            <div class="card-details h-100 d-grid mt-n1">
                                <p class="mb-0 text-title text-nowrap text-center fw-bold fs-4">Briefing</p>
                                <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-PlnStaff rounded text-light p-1 fs-8 me-2">Planned
                                        Time</span>
                                    21:00 - 21:49
                                </p>
                                <p class="mb-2 fs-8 text-nowrap"><span
                                        class="label-warning-ActStaff rounded text-light py-1 px-2 fs-8 me-3">Actual
                                        Time</span> 21:00 - 21:49
                                </p>
                            </div>
                            <button
                                class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-5 position-absolute border-0">Marked</button>
                        </div>
                    </div>
                </div>
                <hr>
            </div>
            <div class="row">
                <div class="col-sm-12 d-flex flex-wrap">
                    <span
                        class="w-150px officeDuties h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Office
                        Duties</span>
                    <span
                        class="w-150px markedDuties h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Marked
                        Duties</span>
                    <span
                        class="w-150px Leave h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Leave</span>
                    <span
                        class="w-150px dayOff h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Day
                        Off</span>
                </div>
                <div class="col-sm-12 d-flex flex-wrap">
                    <span
                        class="color_item flight_color w-65px ADMN h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">ADMN</span>
                    <span
                        class="color_item flight_color w-65px CKIN h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">CKIN</span>
                    <span
                        class="color_item flight_color w-65px GATE h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">GATE</span>
                    <span
                        class="color_item flight_color w-65px TRC h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">TRC</span>
                    <span
                        class="color_item flight_color w-65px LOFO h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">LOFO</span>
                    <span
                        class="color_item flight_color w-65px SPVR h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">SPVR</span>
                    <span
                        class="color_item flight_color w-65px SECS h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">SECS</span>
                    <span
                        class="color_item flight_color w-65px TKTG h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">TKTG</span>
                    <span
                        class="color_item flight_color w-65px TURN h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">TURN</span>
                    <span
                        class="color_item flight_color w-65px LDCL h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">LDCL</span>
                    <span
                        class="color_item flight_color w-65px DOCC h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">DOCC</span>
                    <span
                        class="color_item flight_color w-65px AUX h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">AUX</span>
                    <span
                        class="color_item flight_color w-65px MAAS h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">MAAS</span>
                    <span
                        class="color_item flight_color w-65px SECG h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">SECG</span>
                    <span
                        class="color_item flight_color w-65px CSD h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">CSD</span>
                    <span
                        class="color_item flight_color w-65px FDOC h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">FDOC</span>
                    <span
                        class="color_item flight_color w-65px OCC h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">OCC</span>
                    <span
                        class="color_item flight_color w-65px ASVC h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">ASVC</span>
                    <span
                        class="color_item flight_color w-65px WOUT h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center">WOUT</span>
                    <span
                        class="color_item flight_color w-65px QHOST h-25px text-center text-white fs-7 me-0 rounded mt-2 d-flex justify-content-center align-items-center"
                        style="background-color: #3558be">OTHER</span>
                </div>
            </div>
        </div>
        <div class="tab-pane fade tableStandard" id="Last15Days" role="tabpanel"
            aria-labelledby="flightsTab-tab">
        </div>
        <div class="modal fade" id="inputTime" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light" style="width:%">
                    <div class="modal-header darkbluebg text-white px-2 py-2">
                        <h5 class="modal-title fs-6 text-white fw-bold d-flex align-items-center">

                            <div class="text-dark text-center rounded w-75px fs-8 ms-2 infoData h-20px editBtn"
                                style="background-color:#ffdd00 !important;padding-top:0.12rem">
                                CKIN
                            </div>
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>

                    <form id="myDuty">
                        <meta name="csrf-token" content="{{ csrf_token() }}">
                        <div class="modal-body py-2">
                            <input type="hidden" name="" id="" value="">
                            <input type="hidden" name="" id="" value="">
                            <div class="row mt-3">
                                <div class="col d-flex pe-0">
                                    <label class="w-100px"></label>

                                    <div class="input-group w-125px text-center">
                                        <label class="w-125px d-flex justify-content-center"><span
                                                class="label-warning-PlnStaff rounded text-light p-1 h-25px">PLN
                                                Time</span></label>
                                    </div>
                                </div>
                                <div class="col-2 ps-5">
                                </div>
                                <div class="col d-flex justify-content-end"><label
                                        class="w-125px d-flex justify-content-center"><span
                                            class="label-warning-ActStaff rounded text-light p-1 h-25px">ACT
                                            Time</span></label>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col d-flex pe-0">
                                    <label class="w-100px">Start Time</label>

                                    <div class="input-group w-125px">
                                        <input type="text" class="input rounded" readonly
                                            value="2025-04-24 08:00:00">
                                    </div>
                                </div>
                                <div class="col-2 ps-9">
                                    <button type="button" class="blueBtn rounded px-2" id="arrow-start">
                                        {{-- <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="size-6 h-25px">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                                    </svg> --}}
                                        Copy
                                    </button>
                                </div>

                                <div class="col d-flex justify-content-end">
                                    <div class="input-group w-125px">
                                        <input type="text" autocomplete="off"
                                            class="input rounded w-125px datetimepicker-input" value=""
                                            disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col d-flex pe-0">
                                    <label class="w-100px">Release Time</label>
                                    <div class="input-group w-125px">
                                        <input type="text" name="planned_end" class="input rounded"
                                            value="2025-04-24 08:00:00" readonly>
                                    </div>
                                </div>
                                <div class="col-2 ps-9">
                                    <button type="button" class="blueBtn rounded px-2" id="arrow-end">
                                        {{-- <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                            class="size-6 h-25px">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                                        </svg> --}}
                                        Copy
                                    </button>
                                </div>
                                <div class="col d-flex justify-content-end">
                                    <div class="input-group w-125px">
                                        <input type="text" autocomplete="off"
                                            class="input rounded w-125px datetimepicker-input" value=""
                                            disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="w-150px">
                                <label class="serviceHeading">Break Time</label>
                            </div>
                            <div class="row mt-3">
                                <div class="col d-flex pe-0">
                                    <label class="w-100px">From</label>
                                    <div class="input-group w-125px">
                                        <input type="text" class="input rounded datetimepicker-input"
                                            autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-2 ps-9 text-center">
                                    To
                                </div>
                                <div class="col d-flex justify-content-end">
                                    <div class="input-group w-125px">
                                        <input type="text" autocomplete="off"
                                            class="input rounded w-125px datetimepicker-input" value="">
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-5">
                                <div class="col-sm-12 d-flex">
                                    <label class="w-125px">Remarks</label>
                                    <div class="input-group ps-1">
                                        <input type="text" autocomplete="off" class="input rounded"
                                            value="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer pt-3">
                            <button class="submitButton submitButton-green w-100px">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggles = document.querySelectorAll('.collapse-toggle-btn');

            toggles.forEach(toggle => {
                const targetSelector = toggle.getAttribute('data-bs-target');
                const collapseEl = document.querySelector(targetSelector);
                const icon = toggle.querySelector('.collapse-icon');
                const dateBox = toggle.closest('.dateBox');

                if (collapseEl && icon && dateBox) {
                    collapseEl.addEventListener('shown.bs.collapse', () => {
                        icon.classList.remove('arrow-default');
                        icon.classList.add('arrow-rotated');
                        dateBox.classList.add('highlight-box');
                    });

                    collapseEl.addEventListener('hidden.bs.collapse', () => {
                        icon.classList.remove('arrow-rotated');
                        icon.classList.add('arrow-default');
                        dateBox.classList.remove('highlight-box');
                    });
                }
            });
        });
    </script>


</x-default-layout>
