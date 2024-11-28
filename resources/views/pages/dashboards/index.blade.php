<x-default-layout>
    @section('title')
    Dashboard
    @endsection
    @section('breadcrumbs')
    {{ Breadcrumbs::render('dashboard') }}
    @endsection
    <!--begin::Row-->
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    {{--
    <link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <script src="assets/plugins/global/plugins.bundle.js"></script> --}}
    <div class="row g-5 g-xl-3 ">

        <!--begin::Col-->
        <div class="col-xl-4 mb-md-2 mb-xl-4">
            <!--begin::Table widget 14-->
            <div class="card h-md-100">
                <!--begin::Header-->
                <div class="card-header border-0 pt-0">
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
                        <a href="#" class="text-dark fw-semibold fs-6 me-2">Aircraft and airport employees are trained
                            on security and safety issues, as well as crisis handling procedures.</a>
                        <!--end::Section-->

                        <!--begin::Action-->
                        <button type="button"
                            class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                            <i class="ki-duotone ki-exit-right-corner fs-2"><span class="path1"></span><span
                                    class="path2"></span></i> </button>
                        <!--end::Action-->
                    </div>
                    <!--end::Item-->

                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->

                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Section-->
                        <a href="#" class="text-dark fw-semibold fs-6 me-2">Aircrafts are equipped with emergency exit
                            way and procedures for passengers.</a>
                        <!--end::Section-->

                        <!--begin::Action-->
                        <button type="button"
                            class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                            <i class="ki-duotone ki-exit-right-corner fs-2"><span class="path1"></span><span
                                    class="path2"></span></i> </button>
                        <!--end::Action-->
                    </div>
                    <!--end::Item-->

                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->

                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Section-->
                        <a href="#" class="text-dark fw-semibold fs-6 me-2">Non-passengers need to obtain a gate pass
                            and face security checking to enter the secure area of the airport.</a>
                        <!--end::Section-->

                        <!--begin::Action-->
                        <button type="button"
                            class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                            <i class="ki-duotone ki-exit-right-corner fs-2"><span class="path1"></span><span
                                    class="path2"></span></i> </button>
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
        <div class="col-xl-4 mb-md-2 mb-xl-4">
            <!--begin::Card widget 17-->
            <div class="card card-flush max-height-scrool h-md-100 mb-5 mb-xl-10 max-height-scrool">
                <!--begin::Header-->
                <div class="card-header pt-5">
                    <!--begin::Title-->
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-gray-900">Read & Sign</span>
                        <span class="text-gray-500 mt-1 fw-semibold fs-6">{{$read_and_sign_count}} Docs Pending</span>
                    </h3>
                    <div class="card-toolbar bg-light d-flex px-1">
                        <input class="border-0 bg-light fs-8" placeholder="Pick date rage" id="kt_daterangepicker_4" />

                        <i class="ki-duotone ki-calendar-8 fs-1 ms-2 me-0"><span class="path1"></span><span
                                class="path2"></span><span class="path3"></span><span class="path4"></span><span
                                class="path5"></span><span class="path6"></span></i>

                    </div>
                    <!--end::Toolbar-->
                </div>
                <!--end::Header-->

                <!--begin::Body-->
                <div class="card-body pt-0 pb-0 d-none" style="display:none">
                    <!--begin::Item-->
                    @if($read_and_sign->isEmpty())
                        <p class="text-center">Data Not Available</p>
                    @else
                        @foreach ($read_and_sign as $item)

                            @if($item->library)
                                <div class="d-flex flex-stack">
                                    <!--begin::Section-->


                                    <!-- <img src="{{ asset($item->library->document ?  $item->library->document : 'storage/attachment/no-images.jpg') }}"
                                                                            height="50px" width="50px"> -->
                                    <a href="{{ $item->library->document ? asset($item->library->document) : '#' }}"
                                        class="text-dark fw-semibold fs-6 me-2" {{ $item->library->document ? 'download' : '' }}>
                                        <img src="{{ asset('storage/attachment/no-images.jpg') }}" height="50px" width="50px">
                                    </a>

                                    <a href="{{ $item->library->document ? asset($item->library->document) : '#' }}"
                                        class="text-dark fw-semibold fs-6 me-2" {{ $item->library->document ? 'download' : '' }}>
                                        {{ $item->library->name ?? 'Document' }}
                                    </a>
                                    <!--end::Section-->
                                    <!--begin::Action-->
                                    <a class="text-dark fw-semibold fs-6 me-2">
                                        {{ $item->library->type ?? 'Type' }}
                                    </a>
                                    <!--begin::Action-->
                                    @if($item->library && $item->library->document)
                                        <a href="{{ asset($item->library->document) }}" target="_blank"
                                            class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                                            <i class="ki-duotone ki-exit-right-corner fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                        </a>
                                    @else
                                        <button type="button"
                                            class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end"
                                            disabled>
                                            <i class="ki-duotone ki-exit-right-corner fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                        </button>
                                    @endif

                                    <!--end::Action-->
                                    <!--end::Action-->
                                </div>

                                <div class="separator separator-dashed my-3"></div>

                            @endif
                        @endforeach
                    @endif


                </div>
                <div class="card-body pt-0 pb-0" id="readAndSignContainersss">
                    @if($read_and_sign->isEmpty())
                        <p class="text-center">Data Not Available</p>
                    @else
                        @foreach ($read_and_sign as $item)
                            @if($item->library)
                                <div class="d-flex flex-stack">
                                    <a href="{{ $item->library->document ? asset($item->library->document) : '#' }}"
                                        class="text-dark fw-semibold fs-6 me-2" {{ $item->library->document ? 'download' : '' }}>
                                        <img src="{{ asset('storage/attachment/no-images.jpg') }}" height="50px" width="50px">
                                    </a>
                                    <a href="{{ $item->library->document ? asset($item->library->document) : '#' }}"
                                        class="text-dark fw-semibold fs-6 me-2" {{ $item->library->document ? 'download' : '' }}>
                                        {{ $item->library->name ?? 'Document' }}
                                    </a>
                                    <a class="text-dark fw-semibold fs-6 me-2">
                                        {{ $item->library->type ?? 'Type' }}
                                    </a>
                                    @if($item->library && $item->library->document)
                                        <a href="{{ asset($item->library->document) }}" target="_blank"
                                            class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                                            <i class="ki-duotone ki-exit-right-corner fs-2"><span class="path1"></span><span
                                                    class="path2"></span></i>
                                        </a>
                                    @else
                                        <button type="button"
                                            class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end"
                                            disabled>
                                            <i class="ki-duotone ki-exit-right-corner fs-2"><span class="path1"></span><span
                                                    class="path2"></span></i>
                                        </button>
                                    @endif
                                </div>
                                <div class="separator separator-dashed my-3"></div>
                            @endif
                        @endforeach
                    @endif
                </div>


                <!--end::Body-->
            </div>
            <!--end::Card widget 17-->
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-xl-4 mb-md-2 mb-xl-4">
            <!--begin::Chart widget 24-->
            <div class="card card-flush max-height-scrool overflow-hidden h-md-100">
                <!--begin::Header-->
                <div class="card-header pb-0 pt-0">
                    <!--begin::Title-->
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">Licence / Approval</span>
                    </h3>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-0 pb-0">
                    <!--begin::Header-->
                    <div class="d-flex justify-content-around align-item-center">
                        <!--begin::Section-->
                        <a class="text-dark fw-bold fs-6 me-2">Title</a>
                        <a class="text-dark fw-bold fs-6 me-2">DOI</a>
                        <a class="text-dark fw-bold fs-6 me-2">DEX</a>
                        <!--end::Section-->
                    </div>
                    <!--end::Header-->

                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->
                    @if($licenceAproval && $licenceAproval->isNotEmpty())
                        @foreach ($licenceAproval as $license)
                            <!--begin::Item-->
                            <div class="d-flex flex-stack">
                                <a class="text-dark fw-bold fs-6 me-2 w-200px">{{ $license->license->name}}</a>
                                <a
                                    class="text-dark fw-bold fs-6 me-2 w-100px">{{ \Carbon\Carbon::parse($license->doi)->format('d M, Y') }}</a>
                                <a
                                    class="text-dark fw-bold fs-6 me-2 w-100px">{{ \Carbon\Carbon::parse($license->dex)->format('d M, Y') }}</a>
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
        <div class="col-xl-4 mb-md-2 mb-xl-4">
            <!--begin::Chart widget 36-->
            <div class="card card-flush max-height-scrool">
                <!--begin::Header-->
                <div class="card-header pt-0">
                    <!--begin::Title-->
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark me-0">OTP By Station</span>
                        <span class="text-gray-400 mt-1 fw-semibold fs-6">Total : 2756 Flights</span>
                    </h3>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
                <!--begin::Card body-->
                <div class="card-body d-flex  p-0">

                    <div class="row">
                        <div class="col px-0">
                            <h4 class="ps-12">On-Time</h4>
                            <div id="kt_charts_widget_38_chart" class="h-150px w-200px">
                            </div>

                        </div>
                        <div class="col px-0">
                            <h4 class="ps-12">Within 30 min</h4>
                            <div id="kt_charts_widget_38_chart_2" class="h-150px w-200px">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col px-0">
                            <h4 class="ps-12">Within 10 min</h4>
                            <div id="kt_charts_widget_38_chart_1" class="h-150px w-200px">
                            </div>

                        </div>
                        <div class="col px-0">
                            <h4 class="ps-12">Above 1 hr</h4>
                            <div id="kt_charts_widget_38_chart_3" class="h-150px w-200px">
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Card body-->
            </div>
            <!--end::Chart widget -->
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-xl-8 mb-md-2 mb-xl-4">
            <!--begin::Card widget 17-->
            <div class="card card-flush max-height-scrool h-md-100 mb-5 mb-xl-10 max-height-scrool">
                <!--begin::Header-->
                <div class="card-header pt-0">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-gray-900">Total Searched Flights</span>
                        <span class="text-gray-500 mt-1 fw-semibold fs-6">2736 Flights</span>
                    </h3>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-0">

                    <!-- Nav tabs -->
                    <ul class="nav d-flex justify-content-between mb-3 mx-1">
                        <!--begin::Item-->
                        <li class="nav-item mb-3 h-40px w-sm-100px w-lg-200px">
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
                        <li class="nav-item mb-3 h-40px w-sm-100px w-lg-200px">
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
                        <li class="nav-item mb-3 h-40px w-sm-100px w-lg-200px">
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
        <!--end::Col-->

    </div>
    <!--end::Row-->
    <!--begin::Row-->
    <div class="row g-5 g-xl-3 ">
        <!--begin::Col-->
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4 ">
            <!--begin::Chart Widget 35-->
            <div class="card card-flush max-height-scrool h-md-100 ">
                <!--begin::Header-->
                <div class="card-header pt-0">
                    <!--begin::Title-->
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark me-0">OTP By Airline - Arrival</span>
                        <span class="text-gray-400 mt-1 fw-semibold fs-6">Total : 2756 Flights</span>
                    </h3>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body px-5 pt-1 mb-3 arilinePunctualityCol mh-275px overflow-auto">

                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Wrapper-->
                        <div class="d-flex flex-column align-items-center me-3">
                            <!--begin::Logo-->
                            <img class="ops-airline-logo w-80px" src="{{ asset('storage/airline_img/12.png') }}">
                            <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                186 Flights
                            </span>
                            <!--end::Logo-->
                        </div>
                        <!--end::Wrapper-->

                        <!--begin::Statistics-->
                        <div class="progressBars w-100">
                            <div class="d-flex align-items-center w-100 justify-content-end float-end">
                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    On-Time
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-success">
                                        <div class="progress-bar bg-green" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 10 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-bg-warning">
                                        <div class="progress-bar bg-blue" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 30 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-orange">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: 65%;background-color:rgb(255, 145, 0)" aria-valuenow="65"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Above 1 hr
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-danger">
                                        <div class="progress-bar bg-pink" role="progressbar" style="width: 87%"
                                            aria-valuenow="87" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    87
                                </span>
                                <!--end::Value-->
                            </div>

                        </div>
                        <!--end::Statistics-->
                    </div>
                    <!--end::Item-->

                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->


                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Wrapper-->
                        <div class="d-flex flex-column align-items-center me-3">
                            <!--begin::Logo-->
                            <img class="ops-airline-logo w-80px" src="{{ asset('storage/airline_img/MS.png') }}">
                            <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                186 Flights
                            </span>
                            <!--end::Logo-->
                        </div>
                        <!--end::Wrapper-->

                        <!--begin::Statistics-->
                        <div class="progressBars w-100">
                            <div class="d-flex align-items-center w-100 justify-content-end float-end">
                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    On-Time
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-success">
                                        <div class="progress-bar bg-green" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 10 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-bg-warning">
                                        <div class="progress-bar bg-blue" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 30 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-orange">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: 65%;background-color:rgb(255, 145, 0)" aria-valuenow="65"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Above 1 hr
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-danger">
                                        <div class="progress-bar bg-pink" role="progressbar" style="width: 87%"
                                            aria-valuenow="87" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    87
                                </span>
                                <!--end::Value-->
                            </div>

                        </div>
                        <!--end::Statistics-->
                    </div>
                    <!--end::Item-->

                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->


                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Wrapper-->
                        <div class="d-flex flex-column align-items-center me-3">
                            <!--begin::Logo-->
                            <img class="ops-airline-logo w-80px" src="{{ asset('storage/airline_img/SK.png') }}">
                            <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                186 Flights
                            </span>
                            <!--end::Logo-->
                        </div>
                        <!--end::Wrapper-->

                        <!--begin::Statistics-->
                        <div class="progressBars w-100">
                            <div class="d-flex align-items-center w-100 justify-content-end float-end">
                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    On-Time
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-success">
                                        <div class="progress-bar bg-green" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 10 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-bg-warning">
                                        <div class="progress-bar bg-blue" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 30 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-orange">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: 65%;background-color:rgb(255, 145, 0)" aria-valuenow="65"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Above 1 hr
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-danger">
                                        <div class="progress-bar bg-pink" role="progressbar" style="width: 87%"
                                            aria-valuenow="87" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    87
                                </span>
                                <!--end::Value-->
                            </div>

                        </div>
                        <!--end::Statistics-->
                    </div>
                    <!--end::Item-->
                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->


                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Wrapper-->
                        <div class="d-flex flex-column align-items-center me-3">
                            <!--begin::Logo-->
                            <img class="ops-airline-logo w-80px" src="{{ asset('storage/airline_img/QTR.png') }}">
                            <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                186 Flights
                            </span>
                            <!--end::Logo-->
                        </div>
                        <!--end::Wrapper-->

                        <!--begin::Statistics-->
                        <div class="progressBars w-100">
                            <div class="d-flex align-items-center w-100 justify-content-end float-end">
                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    On-Time
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-success">
                                        <div class="progress-bar bg-green" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 10 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-bg-warning">
                                        <div class="progress-bar bg-blue" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 30 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-orange">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: 65%;background-color:rgb(255, 145, 0)" aria-valuenow="65"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Above 1 hr
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-danger">
                                        <div class="progress-bar bg-pink" role="progressbar" style="width: 87%"
                                            aria-valuenow="87" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    87
                                </span>
                                <!--end::Value-->
                            </div>

                        </div>
                        <!--end::Statistics-->
                    </div>
                    <!--end::Item-->

                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->


                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Wrapper-->
                        <div class="d-flex flex-column align-items-center me-3">
                            <!--begin::Logo-->
                            <img class="ops-airline-logo w-80px" src="{{ asset('storage/airline_img/MSR.png') }}">
                            <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                186 Flights
                            </span>
                            <!--end::Logo-->
                        </div>
                        <!--end::Wrapper-->

                        <!--begin::Statistics-->
                        <div class="progressBars w-100">
                            <div class="d-flex align-items-center w-100 justify-content-end float-end">
                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    On-Time
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-success">
                                        <div class="progress-bar bg-green" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 10 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-bg-warning">
                                        <div class="progress-bar bg-blue" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 30 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-orange">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: 65%;background-color:rgb(255, 145, 0)" aria-valuenow="65"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Above 1 hr
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-danger">
                                        <div class="progress-bar bg-pink" role="progressbar" style="width: 87%"
                                            aria-valuenow="87" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    87
                                </span>
                                <!--end::Value-->
                            </div>

                        </div>
                        <!--end::Statistics-->
                    </div>
                    <!--end::Item-->
                </div>
                <!--end::Body-->
            </div>
            <!--end::Chart Widget 35-->
        </div>
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4 ">
            <!--begin::Chart Widget 35-->
            <div class="card card-flush max-height-scrool h-md-100 ">
                <!--begin::Header-->
                <div class="card-header pt-0">
                    <!--begin::Title-->
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark me-0">OTP By Airline - Departure</span>
                        <span class="text-gray-400 mt-1 fw-semibold fs-6">Total : 2756 Flights</span>
                    </h3>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body px-5 pt-1 mb-3 arilinePunctualityCol mh-275px overflow-auto">

                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Wrapper-->
                        <div class="d-flex flex-column align-items-center me-3">
                            <!--begin::Logo-->
                            <img class="ops-airline-logo w-80px" src="{{ asset('storage/airline_img/12.png') }}">
                            <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                186 Flights
                            </span>
                            <!--end::Logo-->
                        </div>
                        <!--end::Wrapper-->

                        <!--begin::Statistics-->
                        <div class="progressBars w-100">
                            <div class="d-flex align-items-center w-100 justify-content-end float-end">
                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    On-Time
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-success">
                                        <div class="progress-bar bg-green" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 10 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-bg-warning">
                                        <div class="progress-bar bg-blue" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 30 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-orange">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: 65%;background-color:rgb(255, 145, 0)" aria-valuenow="65"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Above 1 hr
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-danger">
                                        <div class="progress-bar bg-pink" role="progressbar" style="width: 87%"
                                            aria-valuenow="87" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    87
                                </span>
                                <!--end::Value-->
                            </div>

                        </div>
                        <!--end::Statistics-->
                    </div>
                    <!--end::Item-->

                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->


                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Wrapper-->
                        <div class="d-flex flex-column align-items-center me-3">
                            <!--begin::Logo-->
                            <img class="ops-airline-logo w-80px" src="{{ asset('storage/airline_img/MS.png') }}">
                            <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                186 Flights
                            </span>
                            <!--end::Logo-->
                        </div>
                        <!--end::Wrapper-->

                        <!--begin::Statistics-->
                        <div class="progressBars w-100">
                            <div class="d-flex align-items-center w-100 justify-content-end float-end">
                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    On-Time
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-success">
                                        <div class="progress-bar bg-green" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 10 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-bg-warning">
                                        <div class="progress-bar bg-blue" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 30 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-orange">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: 65%;background-color:rgb(255, 145, 0)" aria-valuenow="65"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Above 1 hr
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-danger">
                                        <div class="progress-bar bg-pink" role="progressbar" style="width: 87%"
                                            aria-valuenow="87" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    87
                                </span>
                                <!--end::Value-->
                            </div>

                        </div>
                        <!--end::Statistics-->
                    </div>
                    <!--end::Item-->

                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->


                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Wrapper-->
                        <div class="d-flex flex-column align-items-center me-3">
                            <!--begin::Logo-->
                            <img class="ops-airline-logo w-80px" src="{{ asset('storage/airline_img/SK.png') }}">
                            <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                186 Flights
                            </span>
                            <!--end::Logo-->
                        </div>
                        <!--end::Wrapper-->

                        <!--begin::Statistics-->
                        <div class="progressBars w-100">
                            <div class="d-flex align-items-center w-100 justify-content-end float-end">
                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    On-Time
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-success">
                                        <div class="progress-bar bg-green" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 10 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-bg-warning">
                                        <div class="progress-bar bg-blue" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 30 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-orange">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: 65%;background-color:rgb(255, 145, 0)" aria-valuenow="65"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Above 1 hr
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-danger">
                                        <div class="progress-bar bg-pink" role="progressbar" style="width: 87%"
                                            aria-valuenow="87" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    87
                                </span>
                                <!--end::Value-->
                            </div>

                        </div>
                        <!--end::Statistics-->
                    </div>
                    <!--end::Item-->
                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->


                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Wrapper-->
                        <div class="d-flex flex-column align-items-center me-3">
                            <!--begin::Logo-->
                            <img class="ops-airline-logo w-80px" src="{{ asset('storage/airline_img/QTR.png') }}">
                            <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                186 Flights
                            </span>
                            <!--end::Logo-->
                        </div>
                        <!--end::Wrapper-->

                        <!--begin::Statistics-->
                        <div class="progressBars w-100">
                            <div class="d-flex align-items-center w-100 justify-content-end float-end">
                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    On-Time
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-success">
                                        <div class="progress-bar bg-green" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 10 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-bg-warning">
                                        <div class="progress-bar bg-blue" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 30 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-orange">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: 65%;background-color:rgb(255, 145, 0)" aria-valuenow="65"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Above 1 hr
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-danger">
                                        <div class="progress-bar bg-pink" role="progressbar" style="width: 87%"
                                            aria-valuenow="87" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    87
                                </span>
                                <!--end::Value-->
                            </div>

                        </div>
                        <!--end::Statistics-->
                    </div>
                    <!--end::Item-->

                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->


                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Wrapper-->
                        <div class="d-flex flex-column align-items-center me-3">
                            <!--begin::Logo-->
                            <img class="ops-airline-logo w-80px" src="{{ asset('storage/airline_img/MSR.png') }}">
                            <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                186 Flights
                            </span>
                            <!--end::Logo-->
                        </div>
                        <!--end::Wrapper-->

                        <!--begin::Statistics-->
                        <div class="progressBars w-100">
                            <div class="d-flex align-items-center w-100 justify-content-end float-end">
                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    On-Time
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-success">
                                        <div class="progress-bar bg-green" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 10 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-bg-warning">
                                        <div class="progress-bar bg-blue" role="progressbar" style="width: 65%"
                                            aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Within 30 min
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-orange">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: 65%;background-color:rgb(255, 145, 0)" aria-valuenow="65"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    65
                                </span>
                                <!--end::Value-->
                            </div>
                            <div class="d-flex align-items-center w-100 float-end justify-content-end">
                                <!--begin::Progress-->
                                <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                    Above 1 hr
                                </span>
                                <div class="w-75px">
                                    <div class="progress h-6px w-100 me-3 bg-light-danger">
                                        <div class="progress-bar bg-pink" role="progressbar" style="width: 87%"
                                            aria-valuenow="87" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->

                                <!--begin::Value-->
                                <span class="text-gray-500 fw-semibold ms-3">
                                    87
                                </span>
                                <!--end::Value-->
                            </div>

                        </div>
                        <!--end::Statistics-->
                    </div>
                    <!--end::Item-->
                </div>
                <!--end::Body-->
            </div>
            <!--end::Chart Widget 35-->
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4 ">
            <!--begin::Chart Widget 35-->
            <div class="card card-flush max-height-scrool h-md-100 ">
                <!--begin::Header-->
                <div class="card-header pt-0">
                    <!--begin::Title-->
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark me-0">Current Affairs</span>
                        {{-- <span class="text-gray-400 mt-1 fw-semibold fs-6">Total : 2756 Flights</span> --}}
                    </h3>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body px-10 py-1">
                    <span class=" fw-semibold text-dark me-0 fs-7">Updated : Dec 22, 2023</span><br>
                    <span class="card-label fw-bold text-dark me-0 fs-5 my-10">Boeing delivers first Dreamliner to China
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
        <!--begin::Col-->
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4 ">
            <!--begin::Chart Widget 35-->
            <div class="card card-flush max-height-scrool h-md-100 ">
                <!--begin::Header-->
                <div class="card-header pt-0">
                    <!--begin::Title-->
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark me-0">Quick Links</span>
                        {{-- <span class="text-gray-400 mt-1 fw-semibold fs-6">Total : 2756 Flights</span> --}}
                    </h3>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
                <div class="card-body px-5 py-1">
                    <!--begin::Item-->
                    <div class="d-flex flex-stack">
                        <!--begin::Section-->
                        <a href="#" class="text-primary fw-semibold fs-6 me-2">Access Emails</a>
                        <!--end::Section-->

                        <!--begin::Action-->
                        <button type="button"
                            class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                            <i class="ki-duotone ki-exit-right-corner fs-2"><span class="path1"></span><span
                                    class="path2"></span></i> </button>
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
                                    class="path2"></span></i> </button>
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
                                    class="path2"></span></i> </button>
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
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4">
            <!--begin::Card widget 17-->
            <div class="card card-flush max-height-scrool h-md-100">
                <!--begin::Header-->
                <div class="card-header pt-0">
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
                <div class="card-body pt-0">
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
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-calendar-plus-fill me-3" viewBox="0 0 16 16">
                                    <path
                                        d="M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v1h16V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4zM16 14V5H0v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2M8.5 8.5V10H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V11H6a.5.5 0 0 1 0-1h1.5V8.5a.5.5 0 0 1 1 0" />
                                </svg>27 DEC 2023
                            </span>
                        </div>
                        <a class="btn btn-sm bg-success px-2 py-1">View</a>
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
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-calendar-plus-fill me-3" viewBox="0 0 16 16">
                                    <path
                                        d="M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v1h16V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4zM16 14V5H0v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2M8.5 8.5V10H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V11H6a.5.5 0 0 1 0-1h1.5V8.5a.5.5 0 0 1 1 0" />
                                </svg>27 DEC 2023
                            </span>
                        </div>
                        <a class="btn btn-sm bg-success px-2 py-1">View</a>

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
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-calendar-plus-fill me-3" viewBox="0 0 16 16">
                                    <path
                                        d="M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v1h16V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4zM16 14V5H0v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2M8.5 8.5V10H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V11H6a.5.5 0 0 1 0-1h1.5V8.5a.5.5 0 0 1 1 0" />
                                </svg>27 DEC 2023
                            </span>
                        </div>
                        {{-- <a class="text-dark fw-bold fs-6 me-2 w-80px">Wednesday</a> --}}
                        <a class="btn btn-sm bg-success px-2 py-1">View</a>
                    </div>
                    <!--end::Item-->
                    <!--begin::Separator-->

                    <!--end::Item-->
                </div>
                <!--end::Body-->
            </div>
            <!--end::Card widget 17-->
            <!--begin::Col-->
        </div>
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4">
            <div class="card card-flush max-height-scrool h-md-100" style="background-color: #ebeff0">
                <!--begin::Header-->
                <div class="card-header flex-nowrap pt-0">
                    <!--begin::Title-->
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold fs-4 text-gray-800">Today's Announcement</span>
                        {{-- <span class="mt-1 fw-semibold fs-7" style="color: ">0.12,045 USD for 1 DOGE</span> --}}
                    </h3>
                    <!--end::Title-->
                </div>
                <!--end::Header-->

                <!--begin::Body-->
                <div class="card-body pt-0">
                    <!--begin::Item-->
                    <div class="d-flex justify-content-between align-item-center">
                        <!--begin::Section-->
                        <a class="text-dark fw-bold fs-6 me-2">No.</a>
                        {{-- <a class="text-dark fw-bold fs-6 me-2">Subject</a> --}}
                        <a class="text-dark fw-bold fs-6 me-2">Message</a>
                        <a class="text-dark fw-bold fs-6 me-2">Detail</a>
                        <!--end::Section-->
                    </div>
                    <!--end::Item-->
                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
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
                        <a class="btn btn-sm bg-success px-2 py-1">View</a>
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
                        <a class="btn btn-sm bg-success px-2 py-1">View</a>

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
                        <a class="btn btn-sm bg-success px-2 py-1">View</a>
                    </div>
                    <!--end::Item-->
                    <!--begin::Separator-->

                    <!--end::Item-->
                </div>
                <!--end::Body-->
            </div>

        </div>
        <!--begin::Col-->
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4">
            <!--begin::Table widget 14-->
            <div class="card card-flush max-height-scrool h-md-100">
                <!--begin::Header-->
                <div class="card-header border-0 pt-0">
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
                <div class="card-body pt-0 px-0 pb-0">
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
                                        9 Degree Project Estimation Meeting </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-1" data-bs-toggle="modal"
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
                                        Dashboard UI/UX Design Review </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-1" data-bs-toggle="modal"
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
                                        Marketing Campaign Discussion </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-1" data-bs-toggle="modal"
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
                                        Marketing Campaign Discussion </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-1" data-bs-toggle="modal"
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
                                        9 Degree Project Estimation Meeting </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-1" data-bs-toggle="modal"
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
                                        9 Degree Project Estimation Meeting </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-1" data-bs-toggle="modal"
                                    data-bs-target="#kt_modal_create_project">View</a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Tap pane-->
                        <!--begin::Tap pane-->
                        <div class="tab-pane fade show active" id="kt_timeline_widget_3_tab_content_3" role="tabpanel">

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
                                        9 Degree Project Estimation Meeting </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-1" data-bs-toggle="modal"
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
                                        Marketing Campaign Discussion </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-1" data-bs-toggle="modal"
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
                                        Marketing Campaign Discussion </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-1" data-bs-toggle="modal"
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
                                        9 Degree Project Estimation Meeting </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-1" data-bs-toggle="modal"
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
                                        Dashboard UI/UX Design Review </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-1" data-bs-toggle="modal"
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
                                        Marketing Campaign Discussion </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-1" data-bs-toggle="modal"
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
                                        9 Dashboard UI/UX Design Review </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-1" data-bs-toggle="modal"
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
                                        9 Degree Project Estimation Meeting </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-1" data-bs-toggle="modal"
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
                                        Marketing Campaign Discussion </div>
                                    <!--end::Description-->

                                </div>
                                <!--end::Info-->

                                <!--begin::Action-->
                                <a href="#" class="btn btn-sm btn-success px-2 py-1" data-bs-toggle="modal"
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
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4">
            <!--begin::List widget 26-->
            <div class="card card-flush max-height-scrool h-lg-100">
                <!--begin::Header-->
                <div class="card-header pt-0">
                    <!--begin::Title-->
                    <h3 class="card-title text-gray-800 fw-bold">Attendence</h3>

                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-0">
                    <!--begin::Item-->
                    <div class="d-flex justify-content-between align-items-center">
                        <!--begin::Section-->
                        <a class="text-dark fw-bold fs-6 me-2">CKIN</a>
                        <a class="text-dark fw-bold fs-6 me-2">CKOUT</a>
                        <a class="text-dark fw-bold fs-6 me-2">Total</a>
                        <a class="text-dark fw-bold fs-6 me-2">Date</a>
                        <!--end::Section-->
                    </div>
                    <!--end::Item-->
                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--end::Separator-->

                    <!-- Check if there are any attendances -->
                    @if($attendances && $attendances->isNotEmpty())
                                    <!-- Loop through attendance records -->
                                    @foreach ($attendances as $attendance)
                                                    @php
                                                        // Extract time from datetime (HH:MM format)
                                                        $timeIn = \Carbon\Carbon::parse($attendance->time_in)->format('H:i');
                                                        $timeOut = \Carbon\Carbon::parse($attendance->time_out)->format('H:i');

                                                        // Calculate the time difference in hours and minutes
                                                        $timeInCarbon = \Carbon\Carbon::parse($attendance->time_in);
                                                        $timeOutCarbon = \Carbon\Carbon::parse($attendance->time_out);
                                                        $diffInMinutes = $timeOutCarbon->diffInMinutes($timeInCarbon);

                                                        $hours = floor($diffInMinutes / 60);
                                                        $minutes = $diffInMinutes % 60;
                                                        $totalTime = sprintf('%02d:%02d', $hours, $minutes); // Format as HH:MM
                                                    @endphp
                                                    <div class="d-flex flex-stack">
                                                        <a class="text-dark fw-bold fs-6 me-2 d-flex justify-content-end"> {{$timeIn}}</a>
                                                        <a class="text-dark fw-bold fs-6 me-2 d-flex justify-content-end"> {{$timeOut}}</a>
                                                        <a class="text-dark fw-bold fs-6 me-2 w-70px pe-2 d-flex justify-content-end">{{$totalTime}}</a>
                                                        <a
                                                            class="text-dark fw-bold fs-6 me-2 w-70px pe-2 d-flex justify-content-end">{{$attendance->date}}</a>
                                                    </div>
                                                    <div class="separator separator-dashed my-3"></div>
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
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4">
            <!--begin::List widget 26-->
            <div class="card card-flush max-height-scrool h-lg-100">
                <!--begin::Header-->
                <div class="card-header pt-0">
                    <!--begin::Title-->
                    <h3 class="card-title text-gray-800 fw-bold">My Leaves</h3>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-0">

                    @if($leaves && $leaves->isNotEmpty())
                        <div class="separator separator-dashed my-3"></div>
                        @foreach ($leaves as $leave)
                            <!--begin::Item-->
                            <div class="d-flex flex-stack">
                                <a href="#" class="text-dark text-center fw-semibold fs-6 me-2">Unpaid Leaves<br>03</a>
                                <a href="#"
                                    class="text-dark text-center fw-semibold fs-6 me-2">{{$leave->leaveType->title}}<br>{{$leave->leaveType->days}}</a>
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

                    <div class="d-flex justify-content-center align-item-center">
                        <!--begin::Section-->

                        <button data-url="" data-title="{{ __('Apply for Leave') }}" class="submitButton" data-size="lg"
                            data-bs-toggle="modal" data-bs-target="#applyLeave" data-bs-toggle="tooltip"
                            data-bs-original-title="{{ __('Apply for Leave') }}" style="width: 10rem">
                            Apply For Leave
                        </button>
                        <!--end::Section-->
                    </div>
                    <!--end::Item-->
                </div>
                <!--end::Body-->
            </div>
            <!--end::LIst widget 26-->
        </div>
        <!--end::Col-->
        <div class="modal fade" id="applyLeave" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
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
                                                    {{ $leave->days }}
                                                </p>)</option>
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
                        <button type="button" class="submitButton submitButton-red"
                            data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <input type="submit" value="{{ __('Create') }}" class="submitButton submitButton-green">
                    </div>
                </div>
                {{ Form::close() }}
            </div>
        </div>
        <!--begin::Col-->
        <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4">
            <!--begin::Chart widget 24-->
            <div class="card card-flush max-height-scrool h-lg-100">
                <!--begin::Header-->
                <div class="card-header pb-0 pt-0">
                    <!--begin::Title-->
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">Upcoming Holidays</span>
                    </h3>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-0">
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
                    @if($publicHolidays && $publicHolidays->isNotEmpty())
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

    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.min.js"
        integrity="sha512-mh+AjlD3nxImTUGisMpHXW03gE6F4WdQyvuFRkjecwuWLwD2yCijw4tKA3NsEFpA1C3neiKhGXPSIGSfCYPMlQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>


        // var start = moment().subtract(18, "days");
        // var end = moment();

        // function cb(start, end) {
        //     $("#kt_daterangepicker_4").html(start.format("MMMM D, YYYY") + " - " + end.format("MMMM D, YYYY"));
        // }

        // $("#kt_daterangepicker_4").daterangepicker({
        //     startDate: start,
        //     endDate: end,
        //     ranges: {
        //         "Today": [moment(), moment()],
        //         "Yesterday": [moment().subtract(1, "days"), moment().subtract(1, "days")],
        //         "Last 7 Days": [moment().subtract(6, "days"), moment()],
        //         "Last 30 Days": [moment().subtract(29, "days"), moment()],
        //         "This Month": [moment().startOf("month"), moment().endOf("month")],
        //         "Last Month": [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf(
        //             "month")]
        //     }
        // }, cb);

        // cb(start, end);
        // Initialize the date range picker
        function cb(start, end) {
            $("#kt_daterangepicker_4").html(start.format("MMMM D, YYYY") + " - " + end.format("MMMM D, YYYY"));
            fetchReadAndSignRecords(start.format("YYYY-MM-DD"), end.format("YYYY-MM-DD"));
        }

        let start = moment().subtract(29, "days");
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
                "Last Month": [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")]
            }
        }, cb);

        cb(start, end);

        // AJAX function to fetch filtered records
        function fetchReadAndSignRecords(startDate, endDate) {
            $.ajax({
                url: '/fetch-read-and-sign-records',
                method: 'GET',
                data: { start_date: startDate, end_date: endDate },
                success: function (response) {
                    $("#readAndSignContainer").html(response); // Replace the card body with new records
                },
                error: function () {
                    alert("Failed to fetch records. Please try again.");
                }
            });
        }

    </script>

    <script>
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
    </script>
</x-default-layout>
<style>
    .max-height-scrool {
        height: 368px !important;
        overflow: auto;
    }
</style>