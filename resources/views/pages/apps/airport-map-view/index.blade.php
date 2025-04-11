<x-fullscreen-layout>

    @section('title')
        Map View
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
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
    </style>
    <div class="row">
        <div class="col-lg-3 col-sm-6">
            <div class="topHead p-2">
                <div class="d-flex align-items-center fs-3">
                    <img src="{{ asset('storage/turnIcon/arrPicc.png') }}" height="30px" class="pe-3"> ARRIVALS
                </div>
            </div>
            <div class="midHead text-light BlueBg p-2 ps-18">
                SATURDAY, APRIL 12 2025
            </div>
            <div class="scrollingDiv scroll-y me-n3 h-lg-auto">
                <div class="acheduleDiv">
                    <div class="grayHead darkbluebg text-light p-2 ps-18">
                        SCHEDULED
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                BA 901
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    14:40
                                    <div class="badge greenBtn h-15px">LIVE</div>
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STA</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">14:17</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    FRA
                                </div>
                                <div class="aircraft">
                                    G-LCAH (E190)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                A3 101
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    09:20
                                    <div class="badge greenBtn h-15px">LIVE</div>
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STA</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">08:55</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    HAM
                                </div>
                                <div class="aircraft">
                                    SX-DVO (A20N)
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                AC 847
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    11:35
                                    <div class="badge greenBtn h-15px">LIVE</div>
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STA</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">11:20</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    MUC
                                </div>
                                <div class="aircraft">
                                    C-FIVW (A330)
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                MS 786
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    15:10
                                    <div class="badge greenBtn h-15px">LIVE</div>
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STA</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">14:45</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    STR
                                </div>
                                <div class="aircraft">
                                    SU-GEZ (B738)
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                EY 207
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    18:25
                                    <div class="badge greenBtn h-15px">LIVE</div>
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STA</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">18:00</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    DUS
                                </div>
                                <div class="aircraft">
                                    A6-BLV (B789)
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                BA 903
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    07:45
                                    <div class="deleteBtn rounded h-10px w-10px"></div>
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STA</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">07:30</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    FRA
                                </div>
                                <div class="aircraft">
                                    G-LCYP (E190)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                BA 903
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    07:45
                                    <div class="deleteBtn rounded h-10px w-10px"></div>
                                    <div class="badge greenBtn h-15px">LIVE</div>
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STA</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">07:30</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    FRA
                                </div>
                                <div class="aircraft">
                                    G-LCYP (E190)
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="arrivalgDiv">
                    <div class="grayHead darkbluebg text-light p-2 ps-18">
                        ARRIVED
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                A3 215
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    10:15
                                    <div class="badge greenBtn h-15px">LIVE</div>
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STA</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">09:55</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    MUC
                                </div>
                                <div class="aircraft">
                                    SX-DVO (A20N)
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                MS 721
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    13:30
                                    <div class="greenBtn rounded h-10px w-10px"></div>
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STA</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">13:00</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    HAM
                                </div>
                                <div class="aircraft">
                                    SU-GEL (B738)
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                AC 872
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    17:50
                                    <div class="greenBtn rounded h-10px w-10px"></div>
                                    <div class="badge greenBtn h-15px">LIVE</div>
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STA</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">17:30</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    STR
                                </div>
                                <div class="aircraft">
                                    C-FIVW (A330)
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                AI 143
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    21:10
                                    <div class="badge greenBtn h-15px">LIVE</div>
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STA</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">20:40</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    DUS
                                </div>
                                <div class="aircraft">
                                    VT-ANU (B788)
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                BA 903
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    07:45
                                    <div class="greenBtn rounded h-10px w-10px"></div>
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STA</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">07:30</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    FRA
                                </div>
                                <div class="aircraft">
                                    G-LCYP (E190)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                BA 903
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    07:45
                                    <div class="greenBtn rounded h-10px w-10px"></div>
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STA</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">07:30</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    FRA
                                </div>
                                <div class="aircraft">
                                    G-LCYP (E190)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                BA 903
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    07:45
                                    <div class="greenBtn rounded h-10px w-10px"></div>
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STA</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">07:30</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    FRA
                                </div>
                                <div class="aircraft">
                                    G-LCYP (E190)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                BA 903
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    07:45
                                    <div class="greenBtn rounded h-10px w-10px"></div>
                                    <div class="badge greenBtn h-15px">LIVE</div>
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STA</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">07:30</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    FRA
                                </div>
                                <div class="aircraft">
                                    G-LCYP (E190)
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-lg-6 col-sm-6 px-lg-0">
            <div class="mainHead darkbluebg text-center p-4 text-light">
                <h2 class="text-light">
                    Germany - Frankfurt am Main International Airport - FRA | EDDF
                </h2>
                <p>weather updated 22m ago - more info</p>
                <div class="row align-items-center">
                    <div class="col-lg-3 px-0"><i class="bi bi-droplet"></i> 4.4℃
                        <div class="speed">
                            <i class="bi bi-speedometer2"></i> QNH 1009
                        </div>
                    </div>
                    <div class="col-lg-2 px-0">15 kts <i class="bi bi-compass"></i> 330°</div>
                    <div class="col-lg-3 px-0"><i class="bi bi-clouds"></i> 20.6℃<p>Cloud Base: 25000 ft</p></div>
                    <div class="col-lg-4 px-0">Visibility: 10 mi
                        <p>Allowed Flight Category: VFR</p>
                    </div>
                </div>
            </div>
            <div class="map position-relative w-100">
                <div style="position: relative; padding-bottom:87%; height: 0; overflow: hidden;">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m21!1m12!1m3!1d7236.292220024666!2d67.09531519999997!3d24.927092000000005!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m6!3e6!4m3!3m2!1d24.9420714!2d67.1715925!4m0!5e0!3m2!1sen!2s!4v1744364605865!5m2!1sen!2s"
                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="topHead p-2">
                <div class="d-flex align-items-center fs-3">
                    <img src="{{ asset('storage/turnIcon/depPic.png') }}" height="30px" class="pe-3"> DEPARTURES
                </div>
            </div>
            <div class="midHead text-light BlueBg p-2 ps-18">
                SATURDAY, APRIL 12 2025
            </div>
            <div class="scrollingDiv scroll-y me-n3 h-lg-auto">
                <div class="scheduleDiv">
                    <div class="grayHead darkbluebg text-light p-2 ps-18">
                        SCHEDULED
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                BA 901
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    14:40
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">14:17</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    FRA
                                </div>
                                <div class="aircraft">
                                    G-LCAH (E190)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                A3 101
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    09:20
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">08:55</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    HAM
                                </div>
                                <div class="aircraft">
                                    SX-DVO (A20N)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                AC 847
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    11:35
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">11:20</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    MUC
                                </div>
                                <div class="aircraft">
                                    C-FIVW (A330)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                MS 786
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    15:10
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">14:45</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    STR
                                </div>
                                <div class="aircraft">
                                    SU-GEZ (B738)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                EY 207
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    18:25
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">18:00</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    DUS
                                </div>
                                <div class="aircraft">
                                    A6-BLV (B789)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                TK 1583
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    12:10
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold">
                                        <span class="time-span-position">11:50</span>
                                    </div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    IST
                                </div>
                                <div class="aircraft">
                                    TC-JYM (A321)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                LH 430
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    16:05
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold">
                                        <span class="time-span-position">15:45</span>
                                    </div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    ORD
                                </div>
                                <div class="aircraft">
                                    D-AIMN (A388)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                QR 023
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    19:15
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold">
                                        <span class="time-span-position">18:55</span>
                                    </div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    DOH
                                </div>
                                <div class="aircraft">
                                    A7-ALM (A350)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                AF 151
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    22:40
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold">
                                        <span class="time-span-position">22:10</span>
                                    </div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    CDG
                                </div>
                                <div class="aircraft">
                                    F-GSQK (B77W)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                A3 101
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    09:20
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">08:55</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    HAM
                                </div>
                                <div class="aircraft">
                                    SX-DVO (A20N)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                AC 847
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    11:35
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">11:20</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    MUC
                                </div>
                                <div class="aircraft">
                                    C-FIVW (A330)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                MS 786
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    15:10
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">14:45</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    STR
                                </div>
                                <div class="aircraft">
                                    SU-GEZ (B738)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                EY 207
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    18:25
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold"><span
                                            class="time-span-position">18:00</span></div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    DUS
                                </div>
                                <div class="aircraft">
                                    A6-BLV (B789)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                TK 1583
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    12:10
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold">
                                        <span class="time-span-position">11:50</span>
                                    </div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    IST
                                </div>
                                <div class="aircraft">
                                    TC-JYM (A321)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                LH 430
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    16:05
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold">
                                        <span class="time-span-position">15:45</span>
                                    </div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    ORD
                                </div>
                                <div class="aircraft">
                                    D-AIMN (A388)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                QR 023
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    19:15
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold">
                                        <span class="time-span-position">18:55</span>
                                    </div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    DOH
                                </div>
                                <div class="aircraft">
                                    A7-ALM (A350)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flightContainer border border-dark border-opacity-25">
                        <div class="d-flex align-items-center p-1 ps-16">
                            <div class="fltInfo ps-2 fw-bold w-60px">
                                AF 151
                            </div>
                            <div class="time ms-5 w-90px align-items-center">
                                <div
                                    class="d-flex justify-content-between text-dark fs-7 fs-xxl-6 fw-semibold align-items-center">
                                    22:40
                                </div>
                                <div class="m-0 d-flex justify-content-between align-items-center">
                                    <div class="text-dark w-28px align-items">
                                        <div class="badge lightBlueBtn">STD</div>
                                    </div>
                                    <div class="ps-5 text-dark fs-7 fs-xxl-6 fw-semibold">
                                        <span class="time-span-position">22:10</span>
                                    </div>
                                </div>
                            </div>
                            <div class="airportInfo ps-5">
                                <div class="text-dark fs-7 fs-xxl-6 fw-semibold">
                                    CDG
                                </div>
                                <div class="aircraft">
                                    F-GSQK (B77W)
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-fullscreen-layout>
