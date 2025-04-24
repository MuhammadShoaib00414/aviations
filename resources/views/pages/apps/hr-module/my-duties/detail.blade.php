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

            .card {
                height: 140px;
                border-radius: 20px;
                transition: 0.5s ease-out;
                overflow: visible;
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
                border-color: #219ebc;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .card:hover .card-button {
                transform: translate(-50%, 50%);
                opacity: 1;
            }

            .w-337px {
                width: 337px;
            }

            .GTMP:hover .card-button {
                background: #6e823d;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .GDOC:hover .card-button {
                background: #a1644b;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .ACCS:hover .card-button {
                background: #2466a1;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .SPVR:hover .card-button {
                background: #000080b3;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .CKIN:hover .card-button {
                background: #369eac;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .GATE:hover .card-button {
                background: #1f456e;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .TKTG:hover .card-button {
                background: #6b2222;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .TRC:hover .card-button {
                background: #8f5e04d1;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .QHOST:hover .card-button {
                background: #d47a04;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .TRC2:hover .card-button {
                background: #8f5e0494;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .WOUT:hover .card-button {
                background: #ee0045;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .LOFO:hover .card-button {
                background: #8f8c2b;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .SECS:hover .card-button {
                background: #035503 !important;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .DOCC:hover .card-button {
                background: #c20960;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .ASVC:hover .card-button {
                background: #740000;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .MAAS:hover .card-button {
                background: #c852c8;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .ADMN:hover .card-button {
                background: #0047ab;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .AUX:hover .card-button {
                background: #5c1da0;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .SECG:hover .card-button {
                background: #435b61;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .CSD:hover .card-button {
                background: #008376;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .FDOC:hover .card-button {
                background: rgb(0, 187, 255);
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .LDCL:hover .card-button {
                background: #cd6d00;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .OCC:hover .card-button {
                background: mediumblue;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .GHBG:hover .card-button {
                background: orangered;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .TURN:hover .card-button {
                background: #d300b4;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .GTMP:hover {
                border-color: #6e823d;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .GDOC:hover {
                border-color: #a1644b;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .ACCS:hover {
                border-color: #2466a1;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .SPVR:hover {
                border-color: #000080b3;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .CKIN:hover {
                border-color: #369eac;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .GATE:hover {
                border-color: #1f456e;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .TKTG:hover {
                border-color: #6b2222;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .TRC:hover {
                border-color: #8f5e04d1;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .QHOST:hover {
                border-color: #d47a04;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .TRC2:hover {
                border-color: #8f5e0494;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .WOUT:hover {
                border-color: #ee0045;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .LOFO:hover {
                border-color: #8f8c2b;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .SECS:hover {
                border-color: #035503 !important;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .DOCC:hover {
                border-color: #c20960;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .ASVC:hover {
                border-color: #740000;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .MAAS:hover {
                border-color: #c852c8;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .ADMN:hover {
                border-color: #0047ab;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .AUX:hover {
                border-color: #5c1da0;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .SECG:hover {
                border-color: #435b61;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .CSD:hover {
                border-color: #008376;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .FDOC:hover {
                border-color: rgb(0, 187, 255);
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .LDCL:hover {
                border-color: #cd6d00;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .OCC:hover {
                border-color: mediumblue;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .GHBG:hover {
                border-color: orangered;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .TURN:hover {
                border-color: #d300b4;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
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
                    Last 7 Days</button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 "
                    data-bs-toggle="tab" id="report_tab" href="#Last15Days" aria-selected="false" role="tab"
                    tabindex="-1">
                    Last 15 Days
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active tableStandard" id="TodayData" role="tabpanel"
            aria-labelledby="flightsTab-tab">
            <div class="row mb-5">
                <div class="d-flex justify-content-between">
                    <h3 class="mt-5 ms-2">2025-04-24 ( <span
                            class="label-warning-PlnStaff rounded fs-3 text-light p-1">Planned
                            Time 3hrs</span><span class="label-warning-ActStaff rounded fs-3 text-light p-1 ms-3">Actual
                            Time
                            3hrs 10mins</span> )</h3>
                    <h3 class="mt-5 ms-2"><span class="label-warning-PlnStaff rounded fs-3 text-light p-1">Start time
                            03:00
                        </span><span class="label-warning-ActStaff rounded fs-3 text-light p-1 ms-3">End Time
                            06:00</span></h3>

                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 text-light CKIN text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">CKIN</p>
                            <p class="mb-2  text-nowrap text-center">BA 905</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 13:40 - 16:50
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 text-light GATE text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">GATE</p>
                            <p class="mb-2  text-nowrap text-center">BA 905</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 17:00 - 18:10
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 officeDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Office Duty</p>
                            <p class="mb-2  text-nowrap text-center">Iberia</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 19:00 - 19:50
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 markedDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Technical Duty</p>
                            <p class="mb-2  text-nowrap text-center">Iberia</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 20:12 - 21:30
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> 20:12 - 21:30
                            </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0">Marked</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 officeDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Office Duty</p>
                            <p class="mb-2  text-nowrap text-center">Iberia</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 21:40 - 22:10
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 markedDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">SPVR</p>
                            <p class="mb-2  text-nowrap text-center">BA 905</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 22:15 - 23:00
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> 22:15 - 23:00
                            </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0">Marked</button>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-sm-12 d-flex">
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
            </div>
        </div>
        <div class="tab-pane fade tableStandard" id="Last7Days" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mb-5">
                <h3 class="mt-5 ms-2">2025-04-24 ( <span
                        class="label-warning-PlnStaff rounded fs-3 text-light p-1">PLN
                        Time 4hrs</span><span class="label-warning-ActStaff rounded fs-3 text-light p-1 ms-3">ACT Time
                        4hrs 06mins</span> )</h3>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 GATE">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">GATE</p>
                            <p class="mb-2  text-nowrap text-center">AI122</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 06:45 - 08:11
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 CKIN text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">CKIN</p>
                            <p class="mb-2  text-nowrap text-center">AI122</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 10:00 - 11:01
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> 10:00 - 11:01
                            </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 LOFO text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">LOFO</p>
                            <p class="mb-2  text-nowrap text-center">AI122</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 19:00 - 20:30
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 markedDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Support</p>
                            <p class="mb-2  text-nowrap text-center">Air India</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 20:00 - 21:07
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0">Marked</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 officeDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Coordination</p>
                            <p class="mb-2  text-nowrap text-center">Air India</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 20:15 - 21:13
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 officeDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Technical Duty</p>
                            <p class="mb-2  text-nowrap text-center">Air India</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 20:30 - 21:28
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row mb-5">
                <h3 class="mt-5 ms-2">2025-04-23 ( <span
                        class="label-warning-PlnStaff rounded fs-3 text-light p-1">PLN
                        Time 6hrs 20mins</span><span
                        class="label-warning-ActStaff rounded fs-3 text-light p-1 ms-3">ACT Time 5hrs</span> )</h3>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 markedDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">GATE</p>
                            <p class="mb-2  text-nowrap text-center">BA128</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 07:45 - 08:59
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> 07:45 - 08:59
                            </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0">Marked</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 markedDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Debrief</p>
                            <p class="mb-2  text-nowrap text-center">British Airways</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 09:45 - 10:41
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> 09:45 - 10:41
                            </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0">Marked</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 LOFO text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">LOFO</p>
                            <p class="mb-2  text-nowrap text-center">BA128</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 12:15 - 13:43
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 markedDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Briefing</p>
                            <p class="mb-2  text-nowrap text-center">British Airways</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 14:00 - 14:54
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> 14:00 - 14:54
                            </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0">Marked</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 officeDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Coordination</p>
                            <p class="mb-2  text-nowrap text-center">British Airways</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 15:45 - 16:32
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 markedDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Briefing</p>
                            <p class="mb-2  text-nowrap text-center">British Airways</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 18:45 - 19:47
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> 18:45 - 19:47
                            </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0">Marked</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 CKIN text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">CKIN</p>
                            <p class="mb-2  text-nowrap text-center">BA844</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 21:30 - 22:18
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row mb-5">
                <h3 class="mt-5 ms-2">2025-04-22</h3>
                <div class="col-lg-12 col-sm-2 my-5">
                    <div class="card position-relative p-5 Leave h-25px">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3 mb-0">Leave</p>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row mb-5">
                <h3 class="mt-5 ms-2">2025-04-21 ( <span
                        class="label-warning-PlnStaff rounded fs-3 text-light p-1">PLN
                        Time 5hrs</span><span class="label-warning-ActStaff rounded fs-3 text-light p-1 ms-3">ACT Time
                        5hrs</span> )</h3>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 officeDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Coordination</p>
                            <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 08:15 - 09:25
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 markedDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Briefing</p>
                            <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 08:30 - 09:55
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> 08:30 - 09:55
                            </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0">Marked</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 LOFO text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">LOFO</p>
                            <p class="mb-2  text-nowrap text-center">MS307</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 11:15 - 12:36
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 officeDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Coordination</p>
                            <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 12:15 - 13:05
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 GATE text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">GATE</p>
                            <p class="mb-2  text-nowrap text-center">MS356</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 15:00 - 15:46
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 markedDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Briefing</p>
                            <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 21:00 - 21:49
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> 21:00 - 21:49
                            </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0">Marked</button>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row mb-5">
                <h3 class="mt-5 ms-2">2025-04-20</h3>
                <div class="col-lg-12 col-sm-2 my-5">
                    <div class="card position-relative p-5 dayOff h-25px">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3 mb-0">Day Off</p>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row mb-5">
                <h3 class="mt-5 ms-2">2025-04-19 ( <span
                        class="label-warning-PlnStaff rounded fs-3 text-light p-1">PLN
                        Time 7hrs</span><span class="label-warning-ActStaff rounded fs-3 text-light p-1 ms-3">ACT Time
                        7hrs 15mins</span> )</h3>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 officeDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Technical Duty</p>
                            <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 06:15 - 07:35
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 TRC text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">TRC</p>
                            <p class="mb-2  text-nowrap text-center">MS220</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 13:00 - 14:04
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 SPVR text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">SPVR</p>
                            <p class="mb-2  text-nowrap text-center">MS340</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 14:00 - 15:17
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 ADMN text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">ADMN</p>
                            <p class="mb-2  text-nowrap text-center">MS149</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 16:45 - 17:42
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 CKIN text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">CKIN</p>
                            <p class="mb-2  text-nowrap text-center">MS777</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 18:00 - 19:24
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 officeDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Technical Duty</p>
                            <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 18:15 - 19:21
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 officeDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Coordination</p>
                            <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 19:00 - 19:46
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 markedDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Debrief</p>
                            <p class="mb-2  text-nowrap text-center">EgyptAir</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 20:00 - 21:09
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> 20:00 - 21:09
                            </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0">Marked</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 LOFO text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">LOFO</p>
                            <p class="mb-2  text-nowrap text-center">MS993</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 20:15 - 21:16
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row mb-5">
                <h3 class="mt-5 ms-2">2025-04-18 ( <span
                        class="label-warning-PlnStaff rounded fs-3 text-light p-1">PLN
                        Time 3hrs</span><span class="label-warning-ActStaff rounded fs-3 text-light p-1 ms-3">ACT Time
                        3hrs 10mins</span> )</h3>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 TRC text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">TRC</p>
                            <p class="mb-2  text-nowrap text-center">VY275</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 06:15 - 07:21
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 GATE text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">GATE</p>
                            <p class="mb-2  text-nowrap text-center">VY555</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 08:45 - 09:58
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 markedDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Briefing</p>
                            <p class="mb-2  text-nowrap text-center">Vueling</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 10:15 - 11:08
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> 10:15 - 11:08
                            </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0">Marked</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 ADMN text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">ADMN</p>
                            <p class="mb-2  text-nowrap text-center">VY463</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 16:15 - 17:34
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 officeDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Coordination</p>
                            <p class="mb-2  text-nowrap text-center">Vueling</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 16:45 - 17:37
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 officeDuties">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">Technical Duty</p>
                            <p class="mb-2  text-nowrap text-center">Vueling</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 22:00 - 23:06
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-5">
                    <div class="card position-relative p-2 SPVR text-light">
                        <div class="card-details h-100 d-grid">
                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-3">SPVR</p>
                            <p class="mb-2  text-nowrap text-center">VY737</p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-PlnStaff rounded text-light p-1">PLN Time</span> 22:30 - 23:44
                            </p>
                            <p class="mb-2  text-nowrap text-center"><span
                                    class="label-warning-ActStaff rounded text-light p-1">ACT Time</span> </p>
                        </div>
                        <button
                            class="card-button rounded-3 text-nowrap px-lg-1 px-xxl-3 fs-3 py-1 position-absolute border-0"
                            data-bs-toggle="modal" data-bs-target="#inputTime">Mark
                            Duty</button>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-sm-12 d-flex">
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
            </div>
        </div>
        <div class="tab-pane fade tableStandard" id="Last15Days" role="tabpanel" aria-labelledby="flightsTab-tab">
        </div>
        <div class="modal fade" id="inputTime" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light" style="width: 90%">
                    <div class="modal-header darkbluebg text-white px-2 py-2">
                        <h5 class="modal-title fs-6 text-white fw-bold d-flex align-items-center">

                            <div class="text-dark text-center rounded w-75px fs-8 ms-2 infoData h-20px editBtn"
                                style="background-color:#ffdd00 !important;padding-top:0.12rem">
                                CKIN
                            </div>
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>

                    <form id="myDuty">
                        <meta name="csrf-token" content="{{ csrf_token() }}">
                        <div class="modal-body py-2 ps-2 pe-0">
                            <input type="hidden" name="" id="" value="">
                            <input type="hidden" name="" id="" value="">


                            <div class="row mt-3">
                                <div class="col-sm-12">
                                    <div class="row w-100 mt-2">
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
                                        <div class="col d-flex pe-0 justify-content-end"><label
                                                class="w-125px d-flex justify-content-center"><span
                                                    class="label-warning-ActStaff rounded text-light p-1 h-25px">ACT
                                                    Time</span></label>
                                        </div>
                                    </div>
                                    <div class="row w-100 mt-2">
                                        <div class="col d-flex pe-0">
                                            <label class="w-100px">Start Time</label>

                                            <div class="input-group w-125px">
                                                <input type="text" class="input rounded" readonly
                                                    value="2025-04-24 08:00:00">
                                            </div>
                                        </div>
                                        <div class="col-2 ps-5">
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

                                        <div class="col d-flex pe-0 justify-content-end">
                                            <div class="input-group w-125px">
                                                <input type="text" autocomplete="off"
                                                    class="input rounded w-125px datetimepicker-input" value=""
                                                    disabled>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                {{-- <div class="w-150px">
                               <label class="serviceHeading"></label>
                           </div> --}}
                                <div class="col-sm-12">
                                    <div class="row w-100 mt-2">
                                        <div class="col d-flex pe-0">
                                            <label class="w-100px">Release Time</label>
                                            <div class="input-group w-125px">
                                                <input type="text" name="planned_end" class="input rounded"
                                                    value="2025-04-24 08:00:00" readonly>
                                            </div>
                                        </div>
                                        <div class="col-2 ps-5">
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
                                        <div class="col d-flex pe-0 justify-content-end">
                                            <div class="input-group w-125px">
                                                <input type="text" autocomplete="off"
                                                    class="input rounded w-125px datetimepicker-input" value=""
                                                    disabled>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="w-150px">
                                    <label class="serviceHeading">Break Time</label>
                                </div>
                                <div class="col-sm-12">
                                    <div class="row w-100 mt-2">
                                        <div class="col d-flex pe-0">
                                            <label class="w-100px">From</label>
                                            <div class="input-group w-125px">
                                                <input type="text" class="input rounded datetimepicker-input"
                                                    autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-2 ps-5 text-center">
                                            To
                                        </div>
                                        <div class="col d-flex pe-0 justify-content-end">
                                            <div class="input-group w-125px">
                                                <input type="text" autocomplete="off"
                                                    class="input rounded w-125px datetimepicker-input" value="">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="row mt-5">
                                <div class="col-sm-12 d-flex">
                                    <label class="w-95px">Remarks</label>
                                    <div class="input-group w-337px ps-1">
                                        <input type="text" autocomplete="off" class="input rounded w-337px"
                                            value="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer pt-0 px-2">
                            <button class="submitButton submitButton-green w-100px">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @push('script')
        <script></script>
    @endpush
</x-default-layout>
