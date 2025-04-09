<x-default-layout>
    @section('title')
        Dashboard
    @endsection
    @section('breadcrumbs')
        {{ Breadcrumbs::render('dashboard') }}
    @endsection
    <style>
        #kt_app_toolbar.app-toolbar.py-4{
            padding-left: 1.75rem;
        }
    </style>
    <script>
        const sections = @json($sections);
    </script>
    <div id="flash-message-container">
        {!! Flasher::render() !!} <!-- Initial message rendering if available -->
    </div>
    <!--begin::Row-->
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    {{--
    <link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <script src="assets/plugins/global/plugins.bundle.js"></script> --}}
    <div class="card-toolbar justify-content-end d-flex px-8 pb-6">
        <input class="border-0 bg-light fs-8 cursor-pointer" placeholder="Pick date rage" id="kt_daterangepicker_4"/>

        <i class="ki-duotone ki-calendar-8 fs-1 me-0"><span class="path1"></span><span
                class="path2"></span><span class="path3"></span><span class="path4"></span><span
                class="path5"></span><span class="path6"></span></i>

    </div>
    <div class="row g-5 g-xl-3 pb-10 ps-5">



        <!--begin::Col-->
        <div class="col-xl-4 mb-md-2 mb-xl-4" id="safety_security">
            <!--begin::Table widget 14-->
            <div class="card h-md-100">
                <!--begin::Header-->
                <div class="card-header border-0 pt-0 px-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-gray-900">Safety & Security</span>

                        {{-- <span class="text-muted mt-1 fw-semibold fs-7">Total 424,567 deliveries</span> --}}
                    </h3>

                    <!--begin::Toolbar-->
                    {{-- <div class="card-toolbar">
                        <a href="#" class="btn btn-sm btn-light">Report Cecnter</a>
                    </div> --}}
                    <!--end::Toolbar-->
                </div>
                <!--end::Header-->

                <!--begin::Body-->
                <div class="card-body px-5 py-1">
                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Section-->
                        <a href="#" class="text-dark fw-semibold fs-6 me-2">Aircraft and airport employees are
                            trained
                            on security and safety issues, as well as crisis handling procedures.</a>
                        <!--end::Section-->

                        <!--begin::Action-->
                        <button type="button"
                                class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                            <i class="ki-duotone ki-exit-right-corner fs-2"><span class="path1"></span><span
                                    class="path2"></span></i></button>
                        <!--end::Action-->
                    </div>
                    <!--end::Item-->

                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->

                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Section-->
                        <a href="#" class="text-dark fw-semibold fs-6 me-2">Aircrafts are equipped with emergency
                            exit
                            way and procedures for passengers.</a>
                        <!--end::Section-->

                        <!--begin::Action-->
                        <button type="button"
                                class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                            <i class="ki-duotone ki-exit-right-corner fs-2"><span class="path1"></span><span
                                    class="path2"></span></i></button>
                        <!--end::Action-->
                    </div>
                    <!--end::Item-->

                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->

                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Section-->
                        <a href="#" class="text-dark fw-semibold fs-6 me-2">Non-passengers need to obtain a gate
                            pass
                            and face security checking to enter the secure area of the airport.</a>
                        <!--end::Section-->

                        <!--begin::Action-->
                        <button type="button"
                                class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                            <i class="ki-duotone ki-exit-right-corner fs-2"><span class="path1"></span><span
                                    class="path2"></span></i></button>
                        <!--end::Action-->
                    </div>
                    <!--end::Item-->
                </div>
                <!--end: Card Body-->
            </div>
            <!--end::Table widget 14-->
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-xl-4 mb-md-2 mb-xl-4" id="read_sign">
            <!--begin::Card widget 17-->
            <div class="card card-flush  h-md-100">
                <!--begin::Header-->
                <div class="card-header pt-5 px-5">
                    <!--begin::Title-->
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-gray-900">Read & Sign</span>
                        <span class="text-gray-500 mt-1 fw-semibold fs-6">{{ $read_and_sign_count }} Docs Pending</span>
                    </h3>
                    {{--                    <div class="card-toolbar bg-light d-flex px-1">--}}
                    {{--                        <input class="border-0 bg-light fs-8" placeholder="Pick date rage" id="kt_daterangepicker_4" />--}}

                    {{--                        <i class="ki-duotone ki-calendar-8 fs-1 me-0"><span class="path1"></span><span--}}
                    {{--                                class="path2"></span><span class="path3"></span><span class="path4"></span><span--}}
                    {{--                                class="path5"></span><span class="path6"></span></i>--}}

                    {{--                    </div>--}}
                    <!--end::Toolbar-->
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body py-0 px-4 max-height-scrool" id="readAndSignContainer">

                </div>

                <!--end::Body-->
            </div>
            <!--end::Card widget 17-->
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-xl-4 mb-md-2 mb-xl-4" id="license_approval">
            <!--begin::Chart widget 24-->
            <div class="card card-flush h-md-100">
                <!--begin::Header-->
                <div class="card-header pb-0 pt-0 px-5">
                    <!--begin::Title-->
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">License / Approval</span>
                    </h3>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-0 pb-0 max-height-scrool px-5">
                    <!--begin::Header-->
                    <div class="d-flex justify-content-between align-item-center">
                        <!--begin::Section-->
                        <a class="text-center text-dark fw-bold fs-6 me-2 w-200px">Title</a>
                        {{-- <a class="text-center text-dark fw-bold fs-6 me-2 w-100px">DOI</a> --}}
                        <a class="text-center text-dark fw-bold fs-6 me-2 w-100px">DEX</a>
                        <!--end::Section-->
                    </div>
                    <!--end::Header-->

                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->
                    @if ($licenceAproval && $licenceAproval->isNotEmpty())
                        @foreach ($licenceAproval as $license)
                            <!--begin::Item-->
                            <div class="d-flex justify-content-between align-item-center">
                                <a class="text-dark fw-bold fs-7 me-2 w-200px text-wrap">{{ $license->license->name }}</a>
                                {{-- <a
                                    class="text-dark fw-bold fs-8 me-2 w-100px text-nowrap">{{ \Carbon\Carbon::parse($license->doi)->format('d M, Y') }}</a> --}}
                                <a
                                    class="text-dark fw-bold fs-7 me-2 w-100px text-nowrap ps-4">{{ \Carbon\Carbon::parse($license->dex)->format('d M, Y') }}</a>
                            </div>
                            <!--end::Item-->

                            <!--begin::Separator-->
                            <div class="separator separator-dashed my-3"></div>
                            <!--end::Separator-->
                        @endforeach
                    @else
                        <!-- Display message if no records are available -->
                        <div class="d-flex justify-content-center">
                            <span class="text-dark fw-bold fs-6">No records available</span>
                        </div>
                    @endif
                </div>

                <!--end::Body-->
            </div>
            <!--end::Chart widget 24-->
        </div>
        <!--end::Col-->
    </div>
    <!--end::Row-->
    <!--begin::Row-->
    <div class="row g-5 g-xl-3 ">
        <!--begin::Col-->
        <div class="col-xl-8 mb-md-2 mb-xl-4" id="otpByStation">
            <!--begin::Chart widget 36-->
            @include('pages.dashboards.partials.otp_by_station')
            <!--end::Chart widget -->
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4" id="attendence">
            <!--begin::List widget 26-->
            <div class="card card-flush h-lg-100 h-100">
                <!--begin::Header-->
                <div class="card-header px-5 align-items-center">
                    <!--begin::Title-->
                    <h3 class="card-title text-gray-800 fw-bold">Attendence</h3>

                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-0 px-3 max-height-scrool">
                    <table class="table p-2 border-0">
                        <thead>
                            <th class="fw-bold text-center px-2 pt-0">
                                Date
                            </th>
                        <th class="fw-bold text-center px-2 pt-0">
                            IN
                        </th>
                        <th class="fw-bold text-center px-2 pt-0">
                            OUT
                        </th>
                        <th class="fw-bold text-center px-2 pt-0">
                            Total
                        </th>
                        </thead>
                        <tbody>
                        @if ($attendances && $attendances->isNotEmpty())
                            <!-- Loop through attendance records -->
                            @foreach ($attendances as $attendance)

                                @php
                                    // Extract time from datetime (HH:MM format)
                                    $timeIn = \Carbon\Carbon::parse($attendance->time_in)->format('H:i');
                                    $timeOut = $attendance->time_out ? \Carbon\Carbon::parse($attendance->time_out)->format('H:i') : '--';

                                    // Calculate the total time worked
                                    if ($attendance->time_out) {
                                        $timeInCarbon = \Carbon\Carbon::parse($attendance->time_in);
                                        $timeOutCarbon = \Carbon\Carbon::parse($attendance->time_out);
                                        $diffInMinutes = $timeOutCarbon->diffInMinutes($timeInCarbon);

                                        $hours = floor($diffInMinutes / 60);
                                        $minutes = $diffInMinutes % 60;
                                        $totalTime = sprintf('%02d:%02d', $hours, $minutes); // Format as HH:MM
                                    } else {
                                        $totalTime = '--'; // Display "--" if no checkout
                                    }
                                @endphp
                                <tr>
                                    <td class="px-2 border-top border-dark border-opacity-25 text-center">
                                        {{ $attendance->date }}
                                    </td>
                                    <td class="px-2 border-top border-dark border-opacity-25 text-center">
                                        {{ $timeIn }}
                                    </td>
                                    <td class="px-2 border-top border-dark border-opacity-25 text-center">
                                        {{ $timeOut }}
                                    </td>
                                    <td class="px-2 border-top border-dark border-opacity-25 text-center">
                                        {{ $totalTime }}
                                    </td>
                                </tr>
                                {{-- <tr>
                                    <td>

                                        <div class="separator separator-dashed my-3"></div>
                                    </td>
                                </tr> --}}
                            @endforeach
                        @else
                            <!-- Display message if no records are available -->
                            <div class="d-flex justify-content-center">
                                <span class="text-dark fw-bold fs-6">No records available</span>
                            </div>
                        @endif
                        </tbody>
                    </table>
                </div>

                <!--end::Body-->
            </div>
            <!--end::LIst widget 26-->
        </div>
        <!--end::Col-->

    </div>
    <!--end::Row-->
    <!--begin::Row-->
    <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4" id="otpByAirline">
        <!--begin::Col-->
{{--        @include('pages.dashboards.partials.otp_by_airline')--}}
        <!--end::Col-->


    </div>
    <div class="col-xl-8 mb-md-2 mb-xl-4" id="total_searched_flights">
        <!--begin::Card widget 17-->
        <div class="card card-flush h-md-100 mb-5 mb-xl-10">
            <!--begin::Header-->
            <div class="card-header px-5 pt-0">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bold text-gray-900">Total Searched Flights</span>
                    <span class="text-gray-500 mt-1 fw-semibold fs-6">2736 Flights</span>
                </h3>
            </div>
            <!--end::Header-->
            <!--begin::Body-->
            <div class="card-body pt-0 px-3">

                <!-- Nav tabs -->
                <ul class="nav d-flex justify-content-between mb-3 mx-1">
                    <!--begin::Item-->
                    <li class="nav-item mb-3 h-40px w-sm-100px w-lg-150px w-xxl-200px">
                        <!--begin::Link-->
                        <a class="nav-link btn flex-center  btn-color-gray-600 rounded-2 p-1 active"
                           data-bs-toggle="tab" id="fltDelayTab1" href="#fltDelayTab" role="tab"
                           aria-selected="true">
                            <h3 class=" card-title align-items-start text-center flex-column fs-6">
                                <span class="card-label fw-bold text-dark">322/2736</span><br>
                                <span class="text-dark mt-1 fw-semibold fs-8">Flights Delay</span>
                            </h3>
                        </a>
                        <!--end::Link-->
                    </li>
                    <!--end::Item-->
                    <!--begin::Item-->
                    <li class="nav-item mb-3 h-40px w-sm-100px w-lg-150px w-xxl-200px">
                        <!--begin::Link-->
                        <a class="nav-link btn flex-center  btn-color-gray-600 rounded-2 p-1" data-bs-toggle="tab"
                           id="fltAvgDelayTab1" href="#fltAvgDelayTab" role="tab" tabindex="-1"
                           aria-selected="false">
                            <h3 class=" card-title align-items-start text-center flex-column fs-6">
                                <span class="card-label fw-bold text-dark">23 min</span><br>
                                <span class="text-dark mt-1 fw-semibold fs-8">Average Delay Time</span>
                            </h3>
                        </a>
                        <!--end::Link-->
                    </li>
                    <!--end::Item-->
                    <!--begin::Item-->
                    <li class="nav-item mb-3 h-40px w-sm-100px w-lg-150px w-xxl-200px">
                        <!--begin::Link-->
                        <a class="nav-link btn flex-center text-center btn-color-gray-600 rounded-2 p-1"
                           data-bs-toggle="tab" id="fltScheduleTab1" role="tab" href="#fltScheduleTab"
                           aria-selected="false" tabindex="-1">
                            <h3 class=" card-title align-items-start flex-column fs-6">
                                <span class="card-label fw-bold text-dark">82.8%</span><br>
                                <span class="text-dark mt-1 fw-semibold fs-8">On Schedule %</span>
                            </h3>
                        </a>
                        <!--end::Link-->
                    </li>
                    <!--end::Item-->
                </ul>
                <!-- Tab panes -->
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="fltDelayTab">
                        <div class="row align-items-center mx-0 w-100">
                            <!--begin::Col-->
                            <div class="col-6 px-0">
                                <!--begin::Labels-->
                                <div class="d-flex flex-column content-justify-center">
                                    <!--begin::Label-->
                                    <div class="d-flex fs-6 fw-semibold align-items-center">
                                        <!--begin::Bullet-->
                                        <div class="bullet bg-green me-3"
                                             style="border-radius: 3px;width: 12px;height: 12px"></div>
                                        <!--end::Bullet-->

                                        <!--begin::Label-->
                                        <div class="fs-5 fw-bold text-gray-600 me-5">On-Time:</div>
                                        <!--end::Label-->

                                        <!--begin::Stats-->
                                        <div class="ms-auto fw-bolder text-gray-700 text-end">72.56%</div>
                                        <!--end::Stats-->
                                    </div>
                                    <!--end::Label-->

                                    <!--begin::Label-->
                                    <div class="d-flex fs-6 fw-semibold align-items-center my-4">
                                        <!--begin::Bullet-->
                                        <div class="bullet bg-blue me-3"
                                             style="border-radius: 3px;width: 12px;height: 12px"></div>
                                        <!--end::Bullet-->

                                        <!--begin::Label-->
                                        <div class="fs-5 fw-bold text-gray-600 me-5">Controllable Delays:</div>
                                        <!--end::Label-->

                                        <!--begin::Stats-->
                                        <div class="ms-auto fw-bolder text-gray-700 text-end">29.34%</div>
                                        <!--end::Stats-->
                                    </div>
                                    <!--end::Label-->

                                    <!--begin::Label-->
                                    <div class="d-flex fs-6 fw-semibold align-items-center">
                                        <!--begin::Bullet-->
                                        <div class="bullet me-3"
                                             style="border-radius: 3px;background-color: #E4E6EF;width: 12px;height: 12px">
                                        </div>
                                        <!--end::Bullet-->

                                        <!--begin::Label-->
                                        <div class="fs-5 fw-bold text-gray-600 me-5">Uncontrollable Delays:</div>
                                        <!--end::Label-->

                                        <!--begin::Stats-->
                                        <div class="ms-auto fw-bolder text-gray-700 text-end">17.83%</div>
                                        <!--end::Stats-->
                                    </div>
                                    <!--end::Label-->
                                </div>
                                <!--end::Labels-->
                            </div>
                            <!--end::Col-->

                            <!--begin::Col-->
                            <div class="col-6 d-flex justify-content-end ps-0 pe-10">
                                <!--begin::Chart-->
                                <div id="kt_card_widget_19_chart" class="min-h-auto h-150px w-150px"
                                     data-kt-size="150" data-kt-line="25">
                                </div>
                                <!--end::Chart-->
                            </div>
                            <!--end::Col-->
                        </div>

                    </div>
                    <div class="tab-pane fade" id="fltAvgDelayTab">.,,,,.</div>
                    <div class="tab-pane fade" id="fltScheduleTab">......................</div>
                </div>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Card widget 17-->
    </div>
    <div class="row g-5 g-xl-3">

        <!--begin::Col-->
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4 " id="current_affairs">
            <!--begin::Chart Widget 35-->
            <div class="card card-flush  h-md-100 ">
                <!--begin::Header-->
                <div class="card-header px-6 pt-0">
                    <!--begin::Title-->
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark me-0">Current Affairs</span>
                        {{-- <span class="text-gray-400 mt-1 fw-semibold fs-6">Total : 2756 Flights</span> --}}
                    </h3>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body px-6 py-1 max-height-scrool">
                    <span class=" fw-semibold text-dark me-0 fs-7">Updated : Dec 22, 2023</span><br>
                    <span class="card-label fw-bold text-dark me-0 fs-5 my-10">Boeing delivers first Dreamliner to
                        China
                        since 2019: flight data</span>
                    <p>A 787-9 for Juneyao Airlines, a privately owned Chinese carrier, took off from Everett Paine
                        Field in Washington state at 11:24 a.m. Pacific Time and headed toward Shanghai, data from
                        Flightradar 24 showed.
                    </p>
                </div>
                <!--end::Body-->
            </div>
            <!--end::Chart Widget 35-->
        </div>
        <!--end::Col-->
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4" id="today_announcement">
            <div class="card card-flush  h-md-100">
                <!--begin::Header-->
                <div class="card-header flex-nowrap pt-0 px-5">
                    <!--begin::Title-->
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold fs-4 text-gray-800">Today's Announcement</span>
                        {{-- <span class="mt-1 fw-semibold fs-7" style="color: ">0.12,045 USD for 1 DOGE</span> --}}
                    </h3>
                    <!--end::Title-->
                </div>
                <!--end::Header-->

                <!--begin::Body-->
                <div class="card-body pt-0 max-height-scrool px-5">
                    <!--end::Separator-->
                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <a class="text-dark fw-bold fs-6 w-30px">1.</a>
                        {{-- <a class="text-dark fw-bold fs-6 me-2 w-100px">01 JAN, 2024</a> --}}
                        <div class="d-flex flex-column">
                            <div class="d-flex">
                                <a class="text-dark fw-bold fs-5 me-2 ">Title </a>
                                <span class="text-gray-600 fw-semibold w-100 mt-1 pe-3 text-end">06:30
                                </span>
                            </div>
                            <a class="text-dark fw-semibold fs-6 me-2 w-250px">Lorem, ipsum dolor sit amet consect
                                adipisicing elit.
                            </a>
                        </div>
                    </div>
                    <!--end::Item-->
                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->
                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <a class="text-dark fw-bold fs-6  w-30px">2.</a>
                        <div class="d-flex flex-column">
                            <div class="d-flex">
                                <a class="text-dark fw-bold fs-5 me-2 ">Title </a>
                                <span class="text-gray-600 fw-semibold w-100 mt-1 pe-3 text-end">06:30
                                </span>
                            </div>
                            <a class="text-dark fw-semibold fs-6 me-2 w-250px">Lorem, ipsum dolor sit amet consect
                                adipisicing elit.
                            </a>
                        </div>

                    </div>
                    <!--end::Item-->
                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->
                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <a class="text-dark fw-bold fs-6  w-30px">3.</a>
                        <div class="d-flex flex-column">
                            <div class="d-flex">
                                <a class="text-dark fw-bold fs-5 me-2 ">Title </a>
                                <span class="text-gray-600 fw-semibold w-100 mt-1 pe-3 text-end">06:30
                                </span>
                            </div>
                            <a class="text-dark fw-semibold fs-6 me-2 w-250px">Lorem, ipsum dolor sit amet consect
                                adipisicing elit.
                            </a>
                        </div>
                    </div>
                    <!--end::Item-->
                    <!--begin::Separator-->

                    <!--end::Item-->
                </div>
                <!--end::Body-->
            </div>

        </div>
        <!--begin::Col-->
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4 " id="quick_links">
            <!--begin::Chart Widget 35-->
            <div class="card card-flush  h-md-100 ">
                <!--begin::Header-->
                <div class="card-header px-5 pt-0">
                    <!--begin::Title-->
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark me-0">Quick Links</span>
                        {{-- <span class="text-gray-400 mt-1 fw-semibold fs-6">Total : 2756 Flights</span> --}}
                    </h3>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
                <div class="card-body px-5 py-1 max-height-scrool">
                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Section-->
                        <a href="#" class="text-primary fw-semibold fs-6 me-2">Access Emails</a>
                        <!--end::Section-->

                        <!--begin::Action-->
                        <button type="button"
                                class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                            <i class="ki-duotone ki-exit-right-corner fs-2"><span class="path1"></span><span
                                    class="path2"></span></i></button>
                        <!--end::Action-->
                    </div>
                    <!--end::Item-->

                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->

                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Section-->
                        <a href="#" class="text-primary fw-semibold fs-6 me-2">Instagram Followers</a>
                        <!--end::Section-->

                        <!--begin::Action-->
                        <button type="button"
                                class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                            <i class="ki-duotone ki-exit-right-corner fs-2"><span class="path1"></span><span
                                    class="path2"></span></i></button>
                        <!--end::Action-->
                    </div>
                    <!--end::Item-->

                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->

                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Section-->
                        <a href="#" class="text-primary fw-semibold fs-6 me-2">Google Ads CPC</a>
                        <!--end::Section-->

                        <!--begin::Action-->
                        <button type="button"
                                class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                            <i class="ki-duotone ki-exit-right-corner fs-2"><span class="path1"></span><span
                                    class="path2"></span></i></button>
                        <!--end::Action-->
                    </div>
                    <!--end::Item-->


                </div>
            </div>
            <!--end::Chart Widget 35-->
        </div>
        <!--end::Col-->

    </div>
    <!--end::Row-->
    <div class="row g-5 g-xl-3 ">
        <!--begin::Col-->
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4" id="today_tasks">
            <!--begin::Card widget 17-->
            <div class="card card-flush  h-md-100">
                <!--begin::Header-->
                <div class="card-header px-5 pt-0">
                    <!--begin::Title-->
                    <div class="card-title d-flex flex-column">
                        <!--begin::Info-->
                        <div class="d-flex align-items-center">
                            <!--begin::Currency-->
                            <span class="fs-4 fw-semibold text-gray-400 me-1 align-self-start"></span>
                            <!--end::Currency-->
                            <!--begin::Amount-->
                            <span class="card-label fw-bold text-dark me-0">Today Tasks</span>
                            <!--end::Amount-->
                            <!--begin::Badge-->

                            <!--end::Badge-->
                        </div>
                        <!--end::Info-->
                        <!--begin::Subtitle-->
                        <!--end::Subtitle-->
                    </div>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-0 px-5 max-height-scrool">
                    <!--begin::Item-->
                    <div class="d-flex justify-content-between align-item-center">
                        <!--begin::Section-->
                        <a class="text-dark fw-bold fs-6 me-2">No.</a>
                        <a class="text-dark fw-bold fs-6 me-2">Subject</a>
                        {{-- <a class="text-dark fw-bold fs-6 me-2">Info</a> --}}
                        <a class="text-dark fw-bold fs-6 me-2">Detail</a>
                        <!--end::Section-->
                    </div>
                    <!--end::Item-->
                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->
                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <a class="text-dark fw-bold fs-6 me-2 w-30px">1.</a>
                        <div class="d-flex flex-column">
                            <a class="text-dark fw-bold fs-6 me-2 w-200px">Loading and unloading bags</a>
                            <span class="text-gray-600 fw-semibold w-150px mt-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                     fill="currentColor" class="bi bi-calendar-plus-fill me-3" viewBox="0 0 16 16">
                                    <path
                                        d="M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v1h16V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4zM16 14V5H0v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2M8.5 8.5V10H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V11H6a.5.5 0 0 1 0-1h1.5V8.5a.5.5 0 0 1 1 0"/>
                                </svg>27 DEC 2023
                            </span>
                        </div>
                        <a class="btn btn-sm bg-success px-2 py-2">View</a>
                    </div>
                    <!--end::Item-->
                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>

                    <!--end::Separator-->
                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <a class="text-dark fw-bold fs-6 me-2 w-30px">2.</a>
                        <div class="d-flex flex-column">
                            <a class="text-dark fw-bold fs-6 me-2 w-200px">Directing passengers through security</a>
                            <span class="text-gray-600 fw-semibold w-150px mt-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                     fill="currentColor" class="bi bi-calendar-plus-fill me-3" viewBox="0 0 16 16">
                                    <path
                                        d="M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v1h16V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4zM16 14V5H0v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2M8.5 8.5V10H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V11H6a.5.5 0 0 1 0-1h1.5V8.5a.5.5 0 0 1 1 0"/>
                                </svg>27 DEC 2023
                            </span>
                        </div>
                        <a class="btn btn-sm bg-success px-2 py-2">View</a>

                    </div>
                    <!--end::Item-->
                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->
                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <a class="text-dark fw-bold fs-6 me-2 w-30px">3.</a>
                        <div class="d-flex flex-column">
                            <a class="text-dark fw-bold fs-6 me-2 w-200px">Directing passengers to departure gates</a>
                            <span class="text-gray-600 fw-semibold w-150px mt-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                     fill="currentColor" class="bi bi-calendar-plus-fill me-3" viewBox="0 0 16 16">
                                    <path
                                        d="M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v1h16V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4zM16 14V5H0v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2M8.5 8.5V10H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V11H6a.5.5 0 0 1 0-1h1.5V8.5a.5.5 0 0 1 1 0"/>
                                </svg>27 DEC 2023
                            </span>
                        </div>
                        {{-- <a class="text-dark fw-bold fs-6 me-2 w-80px">Wednesday</a> --}}
                        <a class="btn btn-sm bg-success px-2 py-2">View</a>
                    </div>
                    <!--end::Item-->
                    <div class="separator separator-dashed my-3"></div>

                    <div class="d-flex flex-stack">
                        <a class="text-dark fw-bold fs-6 me-2 w-30px">1.</a>
                        <div class="d-flex flex-column">
                            <a class="text-dark fw-bold fs-6 me-2 w-200px">Loading and unloading bags</a>
                            <span class="text-gray-600 fw-semibold w-150px mt-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                     fill="currentColor" class="bi bi-calendar-plus-fill me-3" viewBox="0 0 16 16">
                                    <path
                                        d="M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v1h16V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4zM16 14V5H0v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2M8.5 8.5V10H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V11H6a.5.5 0 0 1 0-1h1.5V8.5a.5.5 0 0 1 1 0"/>
                                </svg>27 DEC 2023
                            </span>
                        </div>
                        <a class="btn btn-sm bg-success px-2 py-2">View</a>
                    </div>
                    <!--end::Item-->
                    <!--begin::Separator-->
                    <!--begin::Separator-->

                    <!--end::Item-->
                </div>
                <!--end::Body-->
            </div>
            <!--end::Card widget 17-->
            <!--begin::Col-->
        </div>
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4" id="my_leaves">
            <!--begin::List widget 26-->
            <div class="card card-flush  h-lg-100">
                <!--begin::Header-->
                <div class="card-header px-5 align-items-center">
                    <!--begin::Title-->
                    <h3 class="card-title text-gray-800 fw-bold">My Leaves</h3>
                    <button data-url="" data-title="{{ __('Apply for Leave') }}" class="submitButton"
                            data-size="lg" data-bs-toggle="modal" data-bs-target="#applyLeave"
                            data-bs-toggle="tooltip" data-bs-original-title="{{ __('Apply for Leave') }}"
                            style="width: 10rem">
                        Apply For Leave
                    </button>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-0 px-3 max-height-scrool">
                    <div class="d-flex justify-content-around align-item-center">
                        <!--begin::Section-->
                        <a class="text-dark text-center w-75px fw-bold fs-6 me-2">Leave Type</a>
                        <a class="text-dark text-center w-80px fw-bold fs-6 me-2">Entitlement (Days)</a>
                        <a class="text-dark text-center w-75px fw-bold fs-6 me-2">Used (Days)</a>
                        <a class="text-dark text-center w-75px fw-bold fs-6 me-2">Balance (Days)</a>
                        <!--end::Section-->
                    </div>

                    @if ($leaves && $leaves->isNotEmpty())
                        <div class="separator separator-dashed my-3"></div>
                        @foreach ($leaves as $leave)
                            <!--begin::Item-->
                            <div class="d-flex flex-stack">
                                <a href="#"
                                   class="text-dark text-center w-75px fw-semibold fs-6 me-2"> {{ $leave->leaveType?->title ?? ' ' }}</a>
                                <a href="#"
                                   class="text-dark text-center w-80px fw-semibold fs-6 me-2">{{ $leave->leaveType->days  ?? ''}}</a>
                                <a href="#" class="text-dark text-center w-75px fw-semibold fs-6 me-2">
                                    @if ($leave->status == 'Approved')
                                        <td>{{ $leave->total_leave_days }}</td>
                                    @else
                                        <td>0</td>
                                    @endif
                                </a>
                                <a href="#" class="text-dark text-center w-75px fw-semibold fs-6 me-2">
                                    @if ($leave->status == 'Approved')
                                        {{ $leave->leaveType->days - $leave->total_leave_days }}
                                    @else
                                        {{ $leave->leaveType->days ?? 0 }}
                                    @endif
                                </a>

                            </div>
                            <!--end::Item-->

                            <!--begin::Separator-->
                            <div class="separator separator-dashed my-3"></div>
                            <!--end::Separator-->
                        @endforeach
                    @else
                        <!-- Display message if no records are available -->
                        <div class="d-flex justify-content-center">
                            <span class="text-dark fw-bold fs-6">No records available</span>
                        </div>
                    @endif

                    <!--end::Item-->
                </div>
                <!--end::Body-->
            </div>
            <!--end::LIst widget 26-->
        </div>
        <!--begin::Col-->
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4" id="calender">
            <!--begin::Table widget 14-->
            <div class="card card-flush  h-md-100">
                <!--begin::Header-->
                <div class="card-header border-0 pt-0 px-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-gray-900">Calender</span>

                        {{-- <span class="text-muted mt-1 fw-semibold fs-7">Total 424,567 deliveries</span> --}}
                    </h3>

                    <!--begin::Toolbar-->
                    {{-- <div class="card-toolbar">
                        <a href="#" class="btn btn-sm btn-light">Report Cecnter</a>
                    </div> --}}
                    <!--end::Toolbar-->
                </div>
                <!--end::Header-->

                <!--begin::Body-->
                <div class="card-body pt-0 px-0 pb-0 max-height-scrool">
                    <!--begin::Nav-->
                    <ul class="nav nav-stretch nav-pills nav-pills-custom nav-pills-active-custom d-flex justify-content-between mb-8 px-5"
                        role="tablist">
                        <!--begin::Nav item-->
                        <li class="nav-item p-0 ms-0 h-45px" role="presentation">
                            <!--begin::Date-->
                            <a class="nav-link btn d-flex flex-column flex-center rounded-pill min-w-45px py-4 px-3  "
                               data-bs-toggle="tab" href="#kt_timeline_widget_3_tab_content_1" aria-selected="false"
                               tabindex="-1" role="tab">
                                <span class="fs-7 fw-bold text-dark">Tu</span>
                                <span class="fs-6 fw-bold text-dark">23</span>
                            </a>
                            <!--end::Date-->
                        </li>
                        <!--end::Nav item-->
                        <!--begin::Nav item-->
                        <li class="nav-item p-0 ms-0 h-45px" role="presentation">
                            <!--begin::Date-->
                            <a class="nav-link btn d-flex flex-column flex-center rounded-pill min-w-45px py-4 px-3  "
                               data-bs-toggle="tab" href="#kt_timeline_widget_3_tab_content_4" aria-selected="false"
                               tabindex="-1" role="tab">
                                <span class="fs-7 fw-bold text-dark">Tu</span>
                                <span class="fs-6 fw-bold text-dark">23</span>
                            </a>
                            <!--end::Date-->
                        </li>
                        <!--end::Nav item-->
                        <!--begin::Nav item-->
                        <li class="nav-item p-0 ms-0 h-45px" role="presentation">
                            <!--begin::Date-->
                            <a class="nav-link btn d-flex flex-column flex-center rounded-pill min-w-45px py-4 px-3  active"
                               data-bs-toggle="tab" href="#kt_timeline_widget_3_tab_content_3" aria-selected="true"
                               role="tab">
                                <span class="fs-7 fw-bold text-dark">Su</span>
                                <span class="fs-6 fw-bold text-dark">22</span>
                            </a>
                            <!--end::Date-->
                        </li>
                        <!--end::Nav item-->
                        <!--begin::Nav item-->
                        <li class="nav-item p-0 ms-0 h-45px" role="presentation">
                            <!--begin::Date-->
                            <a class="nav-link btn d-flex flex-column flex-center rounded-pill min-w-45px py-4 px-3  "
                               data-bs-toggle="tab" href="#kt_timeline_widget_3_tab_content_4" aria-selected="false"
                               tabindex="-1" role="tab">
                                <span class="fs-7 fw-bold text-dark">Tu</span>
                                <span class="fs-6 fw-bold text-dark">23</span>
                            </a>
                            <!--end::Date-->
                        </li>
                        <!--end::Nav item-->
                        <!--begin::Nav item-->
                        <li class="nav-item p-0 ms-0 h-45px" role="presentation">
                            <!--begin::Date-->
                            <a class="nav-link btn d-flex flex-column flex-center rounded-pill min-w-45px py-4 px-3  "
                               data-bs-toggle="tab" href="#kt_timeline_widget_3_tab_content_5" aria-selected="false"
                               tabindex="-1" role="tab">
                                <span class="fs-7 fw-bold text-dark">Tu</span>
                                <span class="fs-6 fw-bold text-dark">24</span>
                            </a>
                            <!--end::Date-->
                        </li>
                        <!--end::Nav item-->
                    </ul>
                    <!--end::Nav-->

                    <!--begin::Tab Content (ishlamayabdi)-->
                    <div class="tab-content mb-2 px-9">
                        <!--begin::Tap pane-->
                        <div class="tab-pane fade " id="kt_timeline_widget_3_tab_content_1" role="tabpanel">

                            <!--begin::Wrapper-->
                            <div class="d-flex align-items-center mb-6">
                                <!--begin::Bullet-->
                                <span data-kt-element="bullet"
                                      class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-success"></span>
                                <!--end::Bullet-->

                                <!--begin::Info-->
                                <div class="flex-grow-1 me-5">
                                    <!--begin::Time-->
                                    <div class="text-gray-800 fw-semibold fs-2">
                                        10:20 - 11:00
                                        <span class="text-gray-500 fw-semibold fs-7">
                                            AM </span>
                                    </div>
                                    <!--end::Time-->

                                    <!--begin::Description-->
                                    <div class="text-gray-700 fw-semibold fs-6">
                                        9 Degree Project Estimation Meeting
                                    </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-2" data-bs-toggle="modal"
                                   data-bs-target="#kt_modal_create_project">View</a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->

                            <!--begin::Wrapper-->
                            <div class="d-flex align-items-center mb-6">
                                <!--begin::Bullet-->
                                <span data-kt-element="bullet"
                                      class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-warning"></span>
                                <!--end::Bullet-->

                                <!--begin::Info-->
                                <div class="flex-grow-1 me-5">
                                    <!--begin::Time-->
                                    <div class="text-gray-800 fw-semibold fs-2">
                                        12:00 - 13:40
                                        <span class="text-gray-500 fw-semibold fs-7">
                                            AM </span>
                                    </div>
                                    <!--end::Time-->

                                    <!--begin::Description-->
                                    <div class="text-gray-700 fw-semibold fs-6">
                                        Dashboard UI/UX Design Review
                                    </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-2" data-bs-toggle="modal"
                                   data-bs-target="#kt_modal_create_project">View</a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->

                            <!--begin::Wrapper-->
                            <div class="d-flex align-items-center mb-6">
                                <!--begin::Bullet-->
                                <span data-kt-element="bullet"
                                      class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-info"></span>
                                <!--end::Bullet-->

                                <!--begin::Info-->
                                <div class="flex-grow-1 me-5">
                                    <!--begin::Time-->
                                    <div class="text-gray-800 fw-semibold fs-4">
                                        16:30 - 17:00
                                        <span class="text-gray-500 fw-semibold fs-8">
                                            PM </span>
                                    </div>
                                    <!--end::Time-->

                                    <!--begin::Description-->
                                    <div class="text-gray-700 fw-semibold fs-6">
                                        Marketing Campaign Discussion
                                    </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-2" data-bs-toggle="modal"
                                   data-bs-target="#kt_modal_create_project">View</a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Tap pane-->
                        <!--begin::Tap pane-->
                        <div class="tab-pane fade " id="kt_timeline_widget_3_tab_content_2" role="tabpanel">

                            <!--begin::Wrapper-->
                            <div class="d-flex align-items-center mb-6">
                                <!--begin::Bullet-->
                                <span data-kt-element="bullet"
                                      class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-warning"></span>
                                <!--end::Bullet-->

                                <!--begin::Info-->
                                <div class="flex-grow-1 me-5">
                                    <!--begin::Time-->
                                    <div class="text-gray-800 fw-semibold fs-4">
                                        16:30 - 17:00
                                        <span class="text-gray-500 fw-semibold fs-8">
                                            PM </span>
                                    </div>
                                    <!--end::Time-->

                                    <!--begin::Description-->
                                    <div class="text-gray-700 fw-semibold fs-6">
                                        Marketing Campaign Discussion
                                    </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-2" data-bs-toggle="modal"
                                   data-bs-target="#kt_modal_create_project">View</a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->

                            <!--begin::Wrapper-->
                            <div class="d-flex align-items-center mb-6">
                                <!--begin::Bullet-->
                                <span data-kt-element="bullet"
                                      class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-info"></span>
                                <!--end::Bullet-->

                                <!--begin::Info-->
                                <div class="flex-grow-1 me-5">
                                    <!--begin::Time-->
                                    <div class="text-gray-800 fw-semibold fs-4">
                                        12:00 - 13:40
                                        <span class="text-gray-500 fw-semibold fs-8">
                                            AM </span>
                                    </div>
                                    <!--end::Time-->

                                    <!--begin::Description-->
                                    <div class="text-gray-700 fw-semibold fs-6">
                                        9 Degree Project Estimation Meeting
                                    </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-2" data-bs-toggle="modal"
                                   data-bs-target="#kt_modal_create_project">View</a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->

                            <!--begin::Wrapper-->
                            <div class="d-flex align-items-center mb-6">
                                <!--begin::Bullet-->
                                <span data-kt-element="bullet"
                                      class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-success"></span>
                                <!--end::Bullet-->

                                <!--begin::Info-->
                                <div class="flex-grow-1 me-5">
                                    <!--begin::Time-->
                                    <div class="text-gray-800 fw-semibold fs-4">
                                        10:20 - 11:00
                                        <span class="text-gray-500 fw-semibold fs-8">
                                            AM </span>
                                    </div>
                                    <!--end::Time-->

                                    <!--begin::Description-->
                                    <div class="text-gray-700 fw-semibold fs-6">
                                        9 Degree Project Estimation Meeting
                                    </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-2" data-bs-toggle="modal"
                                   data-bs-target="#kt_modal_create_project">View</a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Tap pane-->
                        <!--begin::Tap pane-->
                        <div class="tab-pane fade show active" id="kt_timeline_widget_3_tab_content_3"
                             role="tabpanel">

                            <!--begin::Wrapper-->
                            <div class="d-flex align-items-center mb-6">
                                <!--begin::Bullet-->
                                <span data-kt-element="bullet"
                                      class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-primary"></span>
                                <!--end::Bullet-->

                                <!--begin::Info-->
                                <div class="flex-grow-1 me-5">
                                    <!--begin::Time-->
                                    <div class="text-gray-800 fw-semibold fs-4">
                                        10:20 - 11:00
                                        <span class="text-gray-500 fw-semibold fs-8">
                                            AM </span>
                                    </div>
                                    <!--end::Time-->

                                    <!--begin::Description-->
                                    <div class="text-gray-700 fw-semibold fs-6">
                                        9 Degree Project Estimation Meeting
                                    </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-2" data-bs-toggle="modal"
                                   data-bs-target="#kt_modal_create_project">View</a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->

                            <!--begin::Wrapper-->
                            <div class="d-flex align-items-center mb-6">
                                <!--begin::Bullet-->
                                <span data-kt-element="bullet"
                                      class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-warning"></span>
                                <!--end::Bullet-->

                                <!--begin::Info-->
                                <div class="flex-grow-1 me-5">
                                    <!--begin::Time-->
                                    <div class="text-gray-800 fw-semibold fs-4">
                                        12:00 - 13:40
                                        <span class="text-gray-500 fw-semibold fs-8">
                                            AM </span>
                                    </div>
                                    <!--end::Time-->

                                    <!--begin::Description-->
                                    <div class="text-gray-700 fw-semibold fs-6">
                                        Marketing Campaign Discussion
                                    </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-2" data-bs-toggle="modal"
                                   data-bs-target="#kt_modal_create_project">View</a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->

                            <!--begin::Wrapper-->
                            <div class="d-flex align-items-center mb-6">
                                <!--begin::Bullet-->
                                <span data-kt-element="bullet"
                                      class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-info"></span>
                                <!--end::Bullet-->

                                <!--begin::Info-->
                                <div class="flex-grow-1 me-5">
                                    <!--begin::Time-->
                                    <div class="text-gray-800 fw-semibold fs-4">
                                        16:30 - 17:00
                                        <span class="text-gray-500 fw-semibold fs-8">
                                            PM </span>
                                    </div>
                                    <!--end::Time-->

                                    <!--begin::Description-->
                                    <div class="text-gray-700 fw-semibold fs-6">
                                        Marketing Campaign Discussion
                                    </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-2" data-bs-toggle="modal"
                                   data-bs-target="#kt_modal_create_project">View</a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Tap pane-->
                        <!--begin::Tap pane-->
                        <div class="tab-pane fade " id="kt_timeline_widget_3_tab_content_4" role="tabpanel">

                            <!--begin::Wrapper-->
                            <div class="d-flex align-items-center mb-6">
                                <!--begin::Bullet-->
                                <span data-kt-element="bullet"
                                      class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-info"></span>
                                <!--end::Bullet-->

                                <!--begin::Info-->
                                <div class="flex-grow-1 me-5">
                                    <!--begin::Time-->
                                    <div class="text-gray-800 fw-semibold fs-4">
                                        10:20 - 11:00
                                        <span class="text-gray-500 fw-semibold fs-8">
                                            AM </span>
                                    </div>
                                    <!--end::Time-->

                                    <!--begin::Description-->
                                    <div class="text-gray-700 fw-semibold fs-6">
                                        9 Degree Project Estimation Meeting
                                    </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-2" data-bs-toggle="modal"
                                   data-bs-target="#kt_modal_create_project">View</a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->

                            <!--begin::Wrapper-->
                            <div class="d-flex align-items-center mb-6">
                                <!--begin::Bullet-->
                                <span data-kt-element="bullet"
                                      class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-warning"></span>
                                <!--end::Bullet-->

                                <!--begin::Info-->
                                <div class="flex-grow-1 me-5">
                                    <!--begin::Time-->
                                    <div class="text-gray-800 fw-semibold fs-4">
                                        16:30 - 17:00
                                        <span class="text-gray-500 fw-semibold fs-8">
                                            PM </span>
                                    </div>
                                    <!--end::Time-->

                                    <!--begin::Description-->
                                    <div class="text-gray-700 fw-semibold fs-6">
                                        Dashboard UI/UX Design Review
                                    </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-2" data-bs-toggle="modal"
                                   data-bs-target="#kt_modal_create_project">View</a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->

                            <!--begin::Wrapper-->
                            <div class="d-flex align-items-center mb-6">
                                <!--begin::Bullet-->
                                <span data-kt-element="bullet"
                                      class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-success"></span>
                                <!--end::Bullet-->

                                <!--begin::Info-->
                                <div class="flex-grow-1 me-5">
                                    <!--begin::Time-->
                                    <div class="text-gray-800 fw-semibold fs-4">
                                        12:00 - 13:40
                                        <span class="text-gray-500 fw-semibold fs-8">
                                            AM </span>
                                    </div>
                                    <!--end::Time-->

                                    <!--begin::Description-->
                                    <div class="text-gray-700 fw-semibold fs-6">
                                        Marketing Campaign Discussion
                                    </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-2" data-bs-toggle="modal"
                                   data-bs-target="#kt_modal_create_project">View</a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Tap pane-->
                        <!--begin::Tap pane-->
                        <div class="tab-pane fade " id="kt_timeline_widget_3_tab_content_5" role="tabpanel">

                            <!--begin::Wrapper-->
                            <div class="d-flex align-items-center mb-6">
                                <!--begin::Bullet-->
                                <span data-kt-element="bullet"
                                      class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-danger"></span>
                                <!--end::Bullet-->

                                <!--begin::Info-->
                                <div class="flex-grow-1 me-5">
                                    <!--begin::Time-->
                                    <div class="text-gray-800 fw-semibold fs-4">
                                        12:00 - 13:40
                                        <span class="text-gray-500 fw-semibold fs-8">
                                            AM </span>
                                    </div>
                                    <!--end::Time-->

                                    <!--begin::Description-->
                                    <div class="text-gray-700 fw-semibold fs-6">
                                        9 Dashboard UI/UX Design Review
                                    </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-2" data-bs-toggle="modal"
                                   data-bs-target="#kt_modal_create_project">View</a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->

                            <!--begin::Wrapper-->
                            <div class="d-flex align-items-center mb-6">
                                <!--begin::Bullet-->
                                <span data-kt-element="bullet"
                                      class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-warning"></span>
                                <!--end::Bullet-->

                                <!--begin::Info-->
                                <div class="flex-grow-1 me-5">
                                    <!--begin::Time-->
                                    <div class="text-gray-800 fw-semibold fs-4">
                                        10:20 - 11:00
                                        <span class="text-gray-500 fw-semibold fs-8">
                                            AM </span>
                                    </div>
                                    <!--end::Time-->

                                    <!--begin::Description-->
                                    <div class="text-gray-700 fw-semibold fs-6">
                                        9 Degree Project Estimation Meeting
                                    </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-2" data-bs-toggle="modal"
                                   data-bs-target="#kt_modal_create_project">View</a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->

                            <!--begin::Wrapper-->
                            <div class="d-flex align-items-center mb-6">
                                <!--begin::Bullet-->
                                <span data-kt-element="bullet"
                                      class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-info"></span>
                                <!--end::Bullet-->

                                <!--begin::Info-->
                                <div class="flex-grow-1 me-5">
                                    <!--begin::Time-->
                                    <div class="text-gray-800 fw-semibold fs-4">
                                        16:30 - 17:00
                                        <span class="text-gray-500 fw-semibold fs-8">
                                            PM </span>
                                    </div>
                                    <!--end::Time-->

                                    <!--begin::Description-->
                                    <div class="text-gray-700 fw-semibold fs-6">
                                        Marketing Campaign Discussion
                                    </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-2" data-bs-toggle="modal"
                                   data-bs-target="#kt_modal_create_project">View</a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Tap pane-->

                    </div>
                    <!--end::Tab Content-->

                    <!--begin::Action-->
                    <div class="float-end d-none">
                        <a href="#" class="btn btn-sm btn-light me-2" data-bs-toggle="modal"
                           data-bs-target="#kt_modal_create_project">Add Lesson</a>

                        <a href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                           data-bs-target="#kt_modal_create_app">Call Sick for Today</a>
                    </div>
                    <!--end::Action-->
                </div>
                <!--end: Card Body-->
            </div>
            <!--end::Table widget 14-->
        </div>
        <!--end::Col-->
    </div>
    <!--end::Col-->
    <div class="row g-5 g-xl-3 ">
        <!--begin::Col-->

        <!--begin::Col-->

        <!--end::Col-->
        <div class="modal fade" id="applyLeave" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
{{--                {{ Form::open(['url' => 'hr/leave-management', 'method' => 'post', 'enctype' => 'multipart/form-data']) }}--}}
{{--                <div class="modal-content bg-light">--}}
{{--                    <div class="modal-header darkbluebg text-white px-2 py-0">--}}
{{--                        <h5 class="modal-title fs-6 text-white fw-ligh">--}}
{{--                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"--}}
{{--                                 height="35px">--}}
{{--                            Apply for Leave--}}
{{--                        </h5>--}}
{{--                        <button type="button" class="close w-30px rounded-circle  mt-1 deleteBtn"--}}
{{--                                data-bs-dismiss="modal"><span class="fs-3 pt-0" aria-hidden="true">×</span>--}}
{{--                        </button>--}}
{{--                    </div>--}}
{{--                    <div class="modal-body py-2">--}}
{{--                        <div class="row">--}}
{{--                            <div class="col-lg-6 col-sm-6">--}}
{{--                                <input type="hidden" name="employee_id" value="{{ $employee->id }}">--}}
{{--                                <input type="hidden" name="designation_id"--}}
{{--                                       value="{{ $userDetail->designation_id }}">--}}
{{--                                <div class="form-group">--}}
{{--                                    {{ Form::label('leave_type_id', __('Leave Type*'), ['class' => 'col-form-label pb-0']) }}--}}
{{--                                    <select name="leave_type_id" id="leave_type_id"--}}
{{--                                            class="input rounded h-25px select">--}}
{{--                                        <option value="">{{ __('Select Leave Type') }}</option>--}}
{{--                                        @foreach ($leavetypes as $leave)--}}
{{--                                            <option value="{{ $leave->id }}">{{ $leave->title }} (<p--}}
{{--                                                    class="float-right pr-5">--}}
{{--                                                    {{ $leave->days }}--}}
{{--                                                </p>)--}}
{{--                                            </option>--}}
{{--                                        @endforeach--}}
{{--                                    </select>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="col-lg-6 col-sm-6">--}}
{{--                                <div class="form-group mb-0">--}}
{{--                                    {{ Form::label('profile', __('Attach Document'), ['class' => 'col-form-label pb-0']) }}--}}
{{--                                    <input type="file" class="input rounded h-25px" id="profile"--}}
{{--                                           name="profile"/>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="row" id="modal-body-1">--}}
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group">--}}
{{--                                    {{ Form::label('start_dates', __('Start Date'), ['class' => 'col-form-label pb-0']) }}--}}
{{--                                    {{ Form::text('start_dates', null, ['class' => 'input rounded h-25px d_week datetimepicker-input current_date', 'autocomplete' => 'off', 'id' => 'start_dates']) }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group">--}}
{{--                                    {{ Form::label('end_dates', __('End Date'), ['class' => 'col-form-label pb-0']) }}--}}
{{--                                    {{ Form::text('end_dates', null, ['class' => 'input rounded h-25px d_week datetimepicker-input current_date', 'autocomplete' => 'off', 'id' => 'end_dates']) }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="row" id="modal-body-2">--}}
{{--                            <div class="col-md-12">--}}
{{--                                <div class="form-group">--}}
{{--                                    {{ Form::label('total_days_show', __('Total Days'), ['class' => 'col-form-label pb-0']) }}--}}
{{--                                    <input type="text" id="total_days_show" class="input rounded h-25px"--}}
{{--                                           readonly>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="col-md-12">--}}
{{--                                <div class="form-group">--}}
{{--                                    {{ Form::label('Leave Reason', __('Leave Reason'), ['class' => 'col-form-label pb-0']) }}--}}
{{--                                    <textarea name="leave_reason" class="input rounded" cols="30" rows="3"></textarea>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="modal-footer">--}}
{{--                        <button type="button" class="submitButton submitButton-red"--}}
{{--                                data-bs-dismiss="modal">{{ __('Close') }}</button>--}}
{{--                        <input type="submit" value="{{ __('Create') }}"--}}
{{--                               class="submitButton submitButton-green">--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                {{ Form::close() }}--}}

                {{ Form::open(['url' => 'hr/leave-management', 'method' => 'post', 'enctype' => 'multipart/form-data']) }}
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-ligh">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Apply for Leave
                        </h5>
                        <button type="button" class="close w-30px rounded-circle  mt-1 deleteBtn"
                                data-bs-dismiss="modal"> <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-lg-6 col-sm-6">
                                <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                                <input type="hidden" name="designation_id" value="{{ $userDetail->designation_id }}">
                                <div class="form-group">
                                    {{ Form::label('leave_type_id', __('Leave Type*'), ['class' => 'col-form-label pb-0']) }}
                                    <select name="leave_type_id" id="leave_type_id" class="input rounded h-25px select">
                                        <option value="">{{ __('Select Leave Type') }}</option>
                                        @foreach ($leavetypes as $leave)
                                            <option value="{{ $leave->id }}">{{ $leave->title }} (<p
                                                    class="float-right pr-5">
                                                    {{ $leave->days }}</p>)</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="form-group mb-0">
                                    {{ Form::label('profile', __('Attach Document'), ['class' => 'col-form-label pb-0']) }}
                                    <input type="file" class="input rounded h-25px" id="profile" name="profile" />
                                </div>
                            </div>
                        </div>
                        <div class="row" id="modal-body-1">
                            <div class="col-md-6">
                                <div class="form-group">
                                    {{ Form::label('start_dates', __('Start Date'), ['class' => 'col-form-label pb-0']) }}
                                    {{ Form::text('start_dates', null, ['class' => 'input rounded h-25px d_week datetimepicker-input current_date', 'autocomplete' => 'off', 'id' => 'start_dates']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {{ Form::label('end_dates', __('End Date'), ['class' => 'col-form-label pb-0']) }}
                                    {{ Form::text('end_dates', null, ['class' => 'input rounded h-25px d_week datetimepicker-input current_date', 'autocomplete' => 'off', 'id' => 'end_dates']) }}
                                </div>
                            </div>
                        </div>
                        <div class="row" id="modal-body-2">
                            <div class="col-md-12">
                                <div class="form-group">
                                    {{ Form::label('total_days_show', __('Total Days'), ['class' => 'col-form-label pb-0']) }}
                                    <input type="text" id="total_days_show" class="input rounded h-25px" readonly>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    {{ Form::label('Leave Reason', __('Leave Reason'), ['class' => 'col-form-label pb-0']) }}
                                    <textarea name="leave_reason" class="input rounded" cols="30" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="{{ __('Apply') }}" class="submitButton submitButton-green">
                    </div>
                </div>
                {{ Form::close() }}
            </div>
        </div>
        <!--begin::Col-->
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4" id="upcoming_holidays">
            <!--begin::Chart widget 24-->
            <div class="card card-flush h-lg-100">
                <!--begin::Header-->
                <div class="card-header px-5 pb-0 pt-0">
                    <!--begin::Title-->
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">Upcoming Holidays</span>
                    </h3>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body px-5 pt-0">
                    <!--begin::Header-->
                    <div class="d-flex justify-content-around align-item-center">
                        <!--begin::Section-->
                        <a class="text-dark fw-bold fs-6 me-2">Title</a>
                        <a class="text-dark fw-bold fs-6 me-2">Date</a>
                        <a class="text-dark fw-bold fs-6 me-2">Day</a>
                        <!--end::Section-->
                    </div>
                    <!--end::Header-->

                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->
                    @if ($publicHolidays && $publicHolidays->isNotEmpty())
                        @foreach ($publicHolidays as $holiday)
                            <!--begin::Item-->
                            <div class="d-flex flex-stack">
                                <a class="text-dark fw-bold fs-6 me-2 w-85px">{{ $holiday->name }}</a>
                                <a
                                    class="text-dark fw-bold fs-6 me-2 w-100px">{{ \Carbon\Carbon::parse($holiday->date)->format('d M, Y') }}</a>
                                <a
                                    class="text-dark fw-bold fs-6 me-2 w-80px">{{ \Carbon\Carbon::parse($holiday->date)->format('l') }}</a>
                            </div>
                            <!--end::Item-->

                            <!--begin::Separator-->
                            <div class="separator separator-dashed my-3"></div>
                            <!--end::Separator-->
                        @endforeach
                    @else
                        <!-- Display message if no records are available -->
                        <div class="d-flex justify-content-center">
                            <span class="text-dark fw-bold fs-6">No records available</span>
                        </div>
                    @endif
                </div>

                <!--end::Body-->
            </div>
            <!--end::Chart widget 24-->
        </div>
        <!--end::Col-->

        {{--card id ko search kr lena nechy id ha wahan change kr lena        --}}
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4" id="OTP">
            <!--begin::Chart widget 24-->
            @include('pages.dashboards.partials.otp')
            <!--end::Chart widget 24-->
        </div>
    </div>


        {{-- Time In  Model--}}
        <div class="modal fade" id="timeInModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <form id="timeInForm">
                        @csrf
                        <div class="modal-header darkbluebg text-white px-2 py-0">
                            <h5 class="modal-title fs-6 text-white fw-bold">
                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                                Clock In
                            </h5>

                            <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                            </button>
                        </div>

                        <div class="modal-body py-2">
                            <div class="row">
                                <input type="hidden" name="time_in" id="time_in"  value="{{ date('H:i') }}">
                                <div class="col-sm-12 my-5">
                                    <p class="text-start">You are not clocked in!</p>
                                    <p class="text-start">Please clock in now.</p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer py-2">
                            <button type="button" id="submitTimeIn" class="submitButton operatorBtn h-30px submitButton-green d-flex justify-content-between align-items-center w-90px">
                                Clock In <i class="fa-clock fa-regular"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- Time Out Model --}}



    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.min.js"
            integrity="sha512-mh+AjlD3nxImTUGisMpHXW03gE6F4WdQyvuFRkjecwuWLwD2yCijw4tKA3NsEFpA1C3neiKhGXPSIGSfCYPMlQ=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>


        // cb(start, end);
        // Initialize the date range picker
        function cb(start, end) {
            $("#kt_daterangepicker_4").html(start.format("MMMM D, YYYY") + " - " + end.format("MMMM D, YYYY"));
            fetchReadAndSignRecords(start.format("YYYY-MM-DD"), end.format("YYYY-MM-DD"));
            fetchOTPByStation(start.format("YYYY-MM-DD"), end.format("YYYY-MM-DD"));
            fetchOTPByAirline(start.format("YYYY-MM-DD"), end.format("YYYY-MM-DD"));
            fetchOTP(start.format("YYYY-MM-DD"), end.format("YYYY-MM-DD"));
        }

        let start = moment().subtract(6, "days");
        let end = moment();

        $("#kt_daterangepicker_4").daterangepicker({
            startDate: start,
            endDate: end,
            ranges: {
                "Today": [moment(), moment()],
                "Yesterday": [moment().subtract(1, "days"), moment().subtract(1, "days")],
                "Last 7 Days": [moment().subtract(6, "days"), moment()],
                "Last 30 Days": [moment().subtract(29, "days"), moment()],
                "This Month": [moment().startOf("month"), moment().endOf("month")],
                "Last Month": [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf(
                    "month")]
            }
        }, cb);

        cb(start, end);

        // AJAX function to fetch filtered records
        function fetchReadAndSignRecords(startDate, endDate) {
            $.ajax({
                url: '/fetch-read-and-sign-records',
                method: 'GET',
                data: {
                    start_date: startDate,
                    end_date: endDate
                },
                success: function (response) {
                    $("#readAndSignContainer").html(response); // Replace the card body with new records
                },
                error: function () {
                    alert("Failed to fetch records. Please try again.");
                }
            });
        }

        function fetchOTPByStation(startDate, endDate) {
            $.ajax({
                url: '/otp-by-station',
                method: 'GET',
                data: {
                    start_date: startDate,
                    end_date: endDate
                },
                success: function (response) {
                    $("#totalFlightsByStation").text('Total : '+response.flight_count+' Flights')

                    loadStationGraph('kt_charts_widget_38chart','On-Time', '--bs-green',response.onTimeData);
                    loadStationGraph('kt_charts_widget_38chart_2','Within 30 min', '--bs-orange',response.within30MinData);
                    loadStationGraph('kt_charts_widget_38chart_1','Within 15 min', '--bs-blue',response.within15MinData);
                    loadStationGraph('kt_charts_widget_38chart_3','Above 1 hr','--bs-pink',response.above60MinData);
                    // $("#otpByStation").html(response);
                    // jQuery('#otpByStation').html(response);
                },
                error: function () {
                    alert("Failed to fetch records. Please try again.");
                }
            });
        }

        // Fetch On Time Performance

        function fetchOTP(startDate, endDate) {
            $.ajax({
                url: '/otp-graph',
                method: 'GET',
                data: {
                    start_date: startDate,
                    end_date: endDate
                },
                success: function (response) {
                    $("#totalFlightsByOTP").text('Total : '+response.flight_count+' Flights')

                    // Load the graph with response data
                    loadOTPGraph([
                        response.onTimeSum,
                        response.within15MinSum,
                        response.within30MinSum,
                        response.above60MinSum
                    ]);
                },
                error: function () {
                    alert("Failed to fetch records. Please try again.");
                }
            });
        }


        var stationCharts = {};

        function loadStationGraph(id,name,color,data)
        {
            var airportLabels = @json($airportLabels);

            if (stationCharts[id]) {
                stationCharts[id].destroy();
            }
            var element = document.getElementById(id);

            if (!element) {
                return;
            }

            var height = parseInt(KTUtil.css(element, 'height'));
            var labelColor = KTUtil.getCssVariableValue('--bs-gray-900');
            var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');

            var options = {
                series: [{
                    name: name,
                    data: data
                }],
                chart: {
                    fontFamily: 'inherit',
                    type: 'bar',
                    height: height,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: ['28%'],
                        borderRadius: 0,
                        dataLabels: {
                            position: "top" // top, center, bottom
                        },
                        startingShape: 'flat'
                    },
                },
                legend: {
                    show: false
                },
                dataLabels: {
                    enabled: true,
                    offsetY: -28,
                    style: {
                        fontSize: '11px',
                        colors: [labelColor]
                    },
                    formatter: function(val) {
                        return val;// + "H";
                    }
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: airportLabels,
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false
                    },
                    labels: {
                        style: {
                            colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                            fontSize: '11px'
                        }
                    },
                    crosshairs: {
                        fill: {
                            gradient: {
                                opacityFrom: 0,
                                opacityTo: 0
                            }
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                            fontSize: '11px'
                        },
                        formatter: function(val) {
                            return val;
                        }
                    }
                },
                fill: {
                    opacity: 1
                },
                states: {
                    normal: {
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    },
                    hover: {
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    },
                    active: {
                        allowMultipleDataPointsSelection: false,
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    }
                },
                tooltip: {
                    style: {
                        fontSize: '12px'
                    },
                    y: {
                        formatter: function (val) {
                            return  + val
                        }
                    }
                },
                colors: [KTUtil.getCssVariableValue(color), KTUtil.getCssVariableValue('--bs-success-light')],
                grid: {
                    borderColor: borderColor,
                    strokeDashArray: 5,
                    yaxis: {
                        lines: {
                            show: true
                        }
                    }
                }
            };


            stationCharts[id] = new ApexCharts(element, options);
            // chart.self = new ApexCharts(element, options);

            // Set timeout to properly get the parent elements width
            setTimeout(function() {
                stationCharts[id].render();
            }, 100);
        }


        function loadOTPGraph(data) {
            var chartElement = document.getElementById("kt_charts_widget_603");
            if (!chartElement) return;

            // Destroy existing chart instance to avoid overlap
            if (chartElement.chartInstance) {
                chartElement.chartInstance.destroy();
            }

            var labelColor = KTUtil.getCssVariableValue('--bs-gray-800');
            var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');

            var options = {
                series: [{
                    name: 'Flights',
                    data: data || [0, 0, 0, 0] // Default data if none is passed
                }],
                chart: {
                    fontFamily: 'inherit',
                    type: 'bar',
                    height: 350,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 0,
                        vertical: true,
                        distributed: true, // Unique color per bar
                        barHeight: 20,
                        dataLabels: {
                            position: 'bottom' // Consistent with KTChartsWidget6
                        }
                    }
                },
                legend: {
                    show: false
                },
                colors: ['#50CD89', '#3E97FF', '#FFC700', '#F1416C'], // Same color scheme
                xaxis: {
                    categories: ["On-Time", "Within 15 min", "Within 30 min", "Above 1 hr"],
                    labels: {
                        style: {
                            colors: [labelColor, labelColor, labelColor, labelColor],
                            fontSize: '10px',
                            fontWeight: '600',
                            align: 'left'
                        }
                    },
                    axisBorder: {
                        show: false
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: labelColor,
                            fontSize: '11px',
                            fontWeight: '600'
                        },
                        offsetY: 2,
                        align: 'left'
                    }
                },
                grid: {
                    borderColor: borderColor,
                    xaxis: {
                        lines: {
                            show: true
                        }
                    },
                    yaxis: {
                        lines: {
                            show: false
                        }
                    },
                    strokeDashArray: 4
                },
                tooltip: {
                    style: {
                        fontSize: '12px'
                    },
                    y: {
                        formatter: function (val) {
                            return val + ' Flights';
                        }
                    }
                }
            };

            var chart = new ApexCharts(chartElement, options);
            chart.render();

            // Save chart instance for destruction on update
            chartElement.chartInstance = chart;
        }


        function fetchOTPByAirline(startDate, endDate) {
            $.ajax({
                url: '/otp-by-airline',
                    method: 'GET',
                   data: {
                    start_date: startDate,
                     end_date: endDate
                },
                 success: function (response) {

                    jQuery('#otpByAirline').html(response);
               },
                 error: function () {
                    alert("Failed to fetch records. Please try again.");
                }
             });
        }
    </script>

    <script>

        document.addEventListener("DOMContentLoaded", function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        const $fileInput = $('.file-input');
        const $droparea = $('.file-drop-area');
        const $delete = $('.item-delete');

        $fileInput.on('dragenter focus click', function () {
            $droparea.addClass('is-active');
        });

        $fileInput.on('dragleave blur drop', function () {
            $droparea.removeClass('is-active');
        });

        $fileInput.on('change', function () {
            let filesCount = $(this)[0].files.length;
            let $textContainer = $(this).prev();

            if (filesCount === 1) {
                let fileName = $(this).val().split('\\').pop();
                $textContainer.text(fileName);
                $('.item-delete').css('display', 'inline-block');
            } else if (filesCount === 0) {
                $textContainer.text('or drop files here');
                $('.item-delete').css('display', 'none');
            } else {
                $textContainer.text(filesCount + ' files selected');
                $('.item-delete').css('display', 'inline-block');
            }
        });

        $delete.on('click', function () {
            $('.file-input').val(null);
            $('.file-msg').text('or drop files here');
            $('.item-delete').css('display', 'none');
        });

        $(document).ready(function() {
            const sectionToId = {
                'Safety & Security': 'safety_security',
                'Read & Sign': 'read_sign',
                'License / Approval': 'license_approval',
                'OTP By Station': 'otpByStation',
                'Attendance': 'attendence',
                'OTP By Airline - Departure': 'otpByAirline',
                'Total Searched Flights': 'total_searched_flights',
                'Current Affairs': 'current_affairs',
                'Quick Links': 'quick_links',
                'Today Tasks': 'today_tasks',
                "Today Announcement": 'today_announcement',
                'My Leaves': 'my_leaves',
                'Calender': 'calender',
                'Upcoming Holidays': 'upcoming_holidays',
                'On-Time Performance (OTP)':'OTP',


            };

            const $container = $('#safety_security').parent();
            const $row = $('<div>').addClass('row');

            const sortedSections = sections
                .filter(section => section.status === "1" || section.status === true)
                .sort((a, b) => {
                    const posA = parseInt(a.position) || 999;
                    const posB = parseInt(b.position) || 999;
                    return posA - posB;
                });

            sections.forEach(section => {
                const divId = sectionToId[section.title];
                if (divId) {
                    if (section.status !== "1" && section.status !== true) {
                        $(`#${divId}`).hide();
                    }
                }
            });

            sortedSections.forEach(section => {
                const divId = sectionToId[section.title];
                if (divId) {
                    const $div = $(`#${divId}`);
                    if ($div.length) {
                        $div.detach().appendTo($row);
                    }
                }
            });

            $container.empty().append($row);
        });
    </script>



</x-default-layout>

<script>
    $(document).ready(function () {

        $.ajax({
            url: "{{ route('hr.timein.check') }}",
            type: "GET",
            success: function (response) {
                // if (!response.time_in_exists) {
                //     $('#timeInModal').modal('show'); // Show modal only if Time In does NOT exist
                // }

                if (response.status === 'no_record') {
                    $('#timeInModal').modal('show'); // Show modal for time in
                } else if (response.status === 'time_out') {
                    $('#timeInModal').modal('show'); // Show modal for time out
                }
            },
            error: function (xhr) {
                console.error("Error checking Time In:", xhr.responseText);
            }
        });



        $("#submitTimeIn").click(function (e) {
            e.preventDefault();

            let timeIn = $("#time_in").val();
            let button = $(this);


            if (timeIn) {
                button.prop("disabled", true).text("Processing..");

                $.ajax({
                    url: "{{ route('hr.timein.store') }}", // Laravel route
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        time_in: timeIn
                    },
                    success: function (response) {
                        if (response.success) {
                            $('#flash-message-container').html(response.flasher);
                            $('#timeInModal').modal('hide'); // Close the modal
                            location.reload(); // Reload the page
                        }else{
                            $('#flash-message-container').html(response.flasher);
                            $('#timeInModal').modal('hide');
                            button.prop("disabled", false).text("Time In");
                        }
                    },
                    error: function (xhr) {
                        alert("Error: " + xhr.responseJSON.message);
                        button.prop("disabled", false).text("Time In");
                    }
                });
            } else {
                alert("Please enter Time In.");
            }
        });
    });
</script>

<script>
    $(document).ready(function() {


        // Trigger change for employee_id
        setTimeout(() => {
            var employee_id = $('#employee_id').val();
            if (employee_id) {
                $('#employee_id').trigger('change');
            }
        }, 100);

        // Set current date for datepickers
        var now = new Date();
        var month = (now.getMonth() + 1);
        var day = now.getDate();
        if (month < 10) month = "0" + month;
        if (day < 10) day = "0" + day;
        var today = now.getFullYear() + '-' + month + '-' + day;
        $('.current_date').val(today);

        // Initialize datetimepicker
        $('.datetimepicker-input').datetimepicker({
            format: 'Y-m-d', // Format adjusted for the datetimepicker library
            timepicker:false,
            onSelectDate: function(current_date) {
                if ($(this).attr('id') === "start_dates") {
                    $("#end_dates").datetimepicker("option", "minDate", current_date);
                    calculateTotalDays();
                } else if ($(this).attr('id') === "end_dates") {
                    calculateTotalDays();
                }
            }
        });

        $('#start_dates').val(today); // Set start date to today's date

        // Calculate total days function
        function calculateTotalDays() {
            var startDate = $('#start_dates').val();
            var endDate = $('#end_dates').val();

            if (startDate && endDate) {
                var start = new Date(startDate);
                var end = new Date(endDate);

                if (!isNaN(start) && !isNaN(end) && end >= start) {
                    var timeDiff = end - start;
                    var daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1; // Include end date
                    $('#total_days_show').val(daysDiff);
                } else {
                    $('#total_days_show').val(''); // Reset if invalid dates
                }
            } else {
                $('#total_days_show').val(''); // Reset if dates are not filled
            }
        }

        // Trigger total days calculation when dates change
        $('#start_dates, #end_dates').on('change', calculateTotalDays);
    });
</script>
<style>
    .max-height-scrool {
        height: 325px !important;
        overflow: auto;
    }
</style>
