<div class="card card-flush h-md-100 mb-5 mb-xl-10">
    <!--begin::Header-->
    <div class="card-header px-5 pt-1">
        <h3 class="d-flex align-items-center justify-content-between my-0 w-100">
            <p class="card-label fw-bold text-gray-900 mb-0">Total Flights</p>
            <p class=" text-gray-600 mt-1 fw-semibold fs-7"> {{ $startDate->format('d M Y') }}
                - {{ $endDate->format('d M Y') }}</p>
        </h3>
        <div class="card-label fw-bold text-dark me-0 d-flex align-items-center justify-content-end w-100">
            <ul class="nav nav-tabs nav-line-tabs border-0" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="false" href="#departure-flightpane" data-bs-toggle="tab"
                        class="active" tabindex="-1">
                        <button type="button"
                            class="rounded p-1 h-30px border-0 btn-flex w-85px ps-2 fw-bold btn-sm ms-2 fs-7 bg-gray-300 filterBtn text-dark justify-content-center">
                            Departures
                        </button>
                    </a>
                </li>
                <li class="nav-item-inner me-2 ms-8 w-75px" role="presentation">
                    <a role="tab" aria-selected="true" href="#arrival-flightpane" data-bs-toggle="tab"
                        class="" tabindex="-1">
                        <button type="button"
                            class="rounded p-1 h-30px border-0 btn-flex fw-bold w-85px text-center justify-content-center btn-smms-2 fs-7 bg-gray-300 filterBtn text-dark">
                            Arrivals
                        </button>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="tab-content">
        <div class="tab-pane fade show active" id="departure-flightpane">
            <div class="d-flex justify-content-end px-5">
                <p class="h-15px mb-0 w-85px fw-bold me-6 fs-7 text-gray-600 text-center">
                    {{ $departureTotal }} Flights
                </p>
                <p class="h-15px mb-0 fw-bold w-75px text-center mx-2 fs-7 text-gray-600">
                </p>
            </div>
            <div class="card-body pt-0 px-3">
                <!-- Nav tabs -->
                <div class="separator separator-dashed my-1"></div>
                <ul class="nav d-flex justify-content-between mb-3">
                    <!--begin::Item-->
                    <li class="nav-item mb-3 h-40px w-sm-100px w-lg-150px w-xxl-200px">
                        <!--begin::Link-->
                        <a class="nav-link btn flex-center  btn-color-gray-600 rounded-2 p-1 active"
                            data-bs-toggle="tab" id="fltDelayTab1" href="#fltDelayTab" role="tab"
                            aria-selected="true">
                            <h3 class=" card-title align-items-start text-center flex-column fs-6">
                                <span
                                    class="card-label fs-xxl-4 fs-lg-6 text-dark">{{ $departureTotal }}/{{ $totalDepDelayedFlights }}</span><br>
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
                                <span class="card-label fs-xxl-4 fs-lg-6 text-dark">{{ $depAverageDelayMin }}
                                    min</span><br>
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
                                <span class="card-label fs-xxl-4 fs-lg-6 text-dark">{{ $onTimeDepAverage }}%</span><br>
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
                        <div class="row align-items-center mx-2 w-100">
                            <!--begin::Col-->
                            <div class="col-8 px-0">
                                <!--begin::Labels-->
                                <div class="d-flex flex-column content-justify-center">
                                    <!--begin::Label-->
                                    <div class="d-flex fs-6 fw-semibold align-items-center">
                                        <!--begin::Bullet-->
                                        <div class="bullet bg-green me-3"
                                            style="border-radius: 3px;width: 12px;height: 12px"></div>
                                        <!--end::Bullet-->

                                        <!--begin::Label-->
                                        <div class="fs-5 text-gray-600 me-5">On-Time:</div>
                                        <!--end::Label-->

                                        <!--begin::Stats-->
                                        <div class="ms-auto text-gray-700 text-end">{{ $onTimeDepAverage }}%</div>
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
                                        <div class="fs-5 text-gray-600 me-5">Controllable Delays:</div>
                                        <!--end::Label-->

                                        <!--begin::Stats-->
                                        <div class="ms-auto text-gray-700 text-end">
                                            {{ $controllableDepDelayPercentage }}%</div>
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
                                        <div class="fs-5 text-gray-600 me-5">Uncontrollable Delays:</div>
                                        <!--end::Label-->

                                        <!--begin::Stats-->
                                        <div class="ms-auto text-gray-700 text-end">
                                            {{ $uncontrollableDepDelayPercentage }}%</div>
                                        <!--end::Stats-->
                                    </div>
                                    <!--end::Label-->
                                </div>
                                <!--end::Labels-->
                            </div>
                            <!--end::Col-->

                            <!--begin::Col-->
                            <div class="col-4 d-flex justify-content-end ps-0 pe-10">
                                <!--begin::Chart-->
                                {{--                                <div id="kt_card_widget_19_chart" class="min-h-auto h-150px w-150px" --}}
                                {{--                                     data-kt-size="150" data-kt-line="25"> --}}
                                {{--                                </div> --}}
                                <canvas id="kt_card_widget_19000_chart" width="25" height="25"></canvas>
                                <!--end::Chart-->
                            </div>
                            <!--end::Col-->
                        </div>

                    </div>

                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="arrival-flightpane">
            <div class="d-flex justify-content-end px-5">
                <p class="h-15px mb-0 w-85px fw-bold ms-2 fs-7 text-gray-600 text-center">
                </p>
                <p class="h-15px mb-0 fw-bold w-75px text-end mx-2 fs-7 text-gray-600">
                    {{ $arrivalTotal }} Flights
                </p>
            </div>
            <div class="card-body pt-0 px-3">
                <!-- Nav tabs -->
                <div class="separator separator-dashed my-1 mx-5"></div>
                <ul class="nav d-flex justify-content-between mb-3 mx-2">
                    <!--begin::Item-->
                    <li class="nav-item mb-3 h-40px w-sm-100px w-lg-150px w-xxl-200px">
                        <!--begin::Link-->
                        <a class="nav-link btn flex-center  btn-color-gray-600 rounded-2 p-1 active"
                            data-bs-toggle="tab" id="fltDelayTab1" href="#fltDelayTab" role="tab"
                            aria-selected="true">
                            <h3 class=" card-title align-items-start text-center flex-column fs-6">
                                <span class="card-label fs-xxl-4 fs-lg-6 text-dark"> {{ $arrivalTotal }} /
                                    {{ $totalArrDelayedFlights }}</span><br>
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
                                <span class="card-label fs-xxl-4 fs-lg-6 text-dark">{{ $arrAverageDelayMin }}
                                    min</span><br>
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
                                <span
                                    class="card-label fs-xxl-4 fs-lg-6 text-dark">{{ $onTimeArrAverage }}%</span><br>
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
                        <div class="row align-items-center mx-2 w-100">
                            <!--begin::Col-->
                            <div class="col-8 px-0">
                                <!--begin::Labels-->
                                <div class="d-flex flex-column content-justify-center">
                                    <!--begin::Label-->
                                    <div class="d-flex fs-6 fw-semibold align-items-center">
                                        <!--begin::Bullet-->
                                        <div class="bullet bg-green me-3"
                                            style="border-radius: 3px;width: 12px;height: 12px"></div>
                                        <!--end::Bullet-->

                                        <!--begin::Label-->
                                        <div class="fs-5 text-gray-600 me-5">On-Time:</div>
                                        <!--end::Label-->

                                        <!--begin::Stats-->
                                        <div class="ms-auto text-gray-700 text-end">{{ $onTimeArrAverage }}%</div>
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
                                        <div class="fs-5 text-gray-600 me-5">Controllable Delays:</div>
                                        <!--end::Label-->

                                        <!--begin::Stats-->
                                        <div class="ms-auto text-gray-700 text-end">
                                            {{ $controllableArrDelayPercentage }}%</div>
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
                                        <div class="fs-5 text-gray-600 me-5">Uncontrollable Delays:</div>
                                        <!--end::Label-->

                                        <!--begin::Stats-->
                                        <div class="ms-auto text-gray-700 text-end">
                                            {{ $uncontrollableArrDelayPercentage }}%</div>
                                        <!--end::Stats-->
                                    </div>
                                    <!--end::Label-->
                                </div>
                                <!--end::Labels-->
                            </div>
                            <!--end::Col-->

                            <!--begin::Col-->
                            <div class="col-4 d-flex justify-content-end ps-0 pe-10">
                                <!--begin::Chart-->
                                {{--                                <div id="kt_card_widget_19_chart" class="min-h-auto h-150px w-150px" --}}
                                {{--                                     data-kt-size="150" data-kt-line="25"> --}}
                                {{--                                </div> --}}
                                <canvas id="kt_card_widget_19001_chart" width="10" height="10"></canvas>
                                <!--end::Chart-->
                            </div>
                            <!--end::Col-->
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>


    <!--end::Body-->
</div>
