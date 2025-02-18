{{-- <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4 ">
    <!--begin::Chart Widget 35-->
    <div class="card card-flush max-height-scrool h-md-100 ">
        <!--begin::Header-->
        <div class="card-header pt-0">
            <!--begin::Title-->
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label fw-bold text-dark me-0">OTP By Airline - Arrival</span>
                <span class="text-gray-400 mt-1 fw-semibold fs-6">Total : {{ array_sum(array_column($arrivalAirlineData, 'total_flights')) }} Flights</span>
            </h3>
            <!--end::Title-->
        </div>
        <div class="card-body px-xxl-5 px-lg-0 t-1 mb-3 arilinePunctualityCol mh-275px overflow-auto">


            @foreach ($arrivalAirlineData as $airlineId => $data)
                @php
                 $airline = \App\Models\Admin\Airline::find($airlineId);
                @endphp
                <div class="d-flex flex-stack">
                    <div class="d-flex flex-column align-items-center me-0">
                        <img class="ops-airline-logo w-80px"
                             src="{{ asset('storage/airline_img/' .$airline->picture) }}">
                        <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                            {{ $data['total_flights'] }} Flights
                        </span>
                    </div>


                    <div class="progressBars w-100">
                        @foreach (['on_time' => 'bg-green', 'within_15_min' => 'bg-blue', 'within_30_min' => 'bg-orange', 'above_60_min' => 'bg-pink'] as $key => $color)
                            <div class="d-flex align-items-center w-100 float-end">
                            <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                {{ ucfirst(str_replace('_', ' ', $key)) }}
                            </span>
                                <div class="w-65px">
                                    <div class="progress h-6px w-100 me-3">
                                        <div class="progress-bar {{ $color }}" role="progressbar"
                                             style="width: {{ $data['total_flights'] > 0 ? ($data[$key] / $data['total_flights']) * 100 : 0 }}%"
                                             aria-valuenow="{{ $data[$key] }}" aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>
                                <span class="text-gray-500 fw-semibold ms-3">
                                {{ $data[$key] }}
                            </span>
                            </div>
                        @endforeach
                    </div>

                </div>

                <div class="separator separator-dashed my-3"></div>
                <!--end::Separator-->
            @endforeach

        </div>
    </div>
</div> --}}
<div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4 " id="otp_by_airline">

    <div class="card card-flush overflow-auto h-100 ">
        <!--begin::Header-->
        <div class="card-header pt-0">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label fw-bold text-dark me-0">OTP By Airline - Departure</span>
                <span class="text-gray-400 mt-1 fw-semibold fs-6">Total : {{ array_sum(array_column($departureAirlineData, 'total_flights')) }} Flights</span>
            </h3>
        </div>

        <div class="card-body px-xxl-5 px-lg-0 t-1 mb-3 arilinePunctualityCol mh-275px overflow-auto">

            @foreach ($departureAirlineData as $airlineId => $data)
                @php
                    $airline = \App\Models\Admin\Airline::find($airlineId);
                @endphp
                <div class="d-flex flex-stack">
                    <div class="d-flex flex-column align-items-center me-0">
                        <img class="ops-airline-logo w-80px"
                             src="{{ asset('storage/airline_img/' .$airline->picture) }}">
                        <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                            {{ $data['total_flights'] }} Flights
                        </span>
                    </div>


                    <div class="progressBars" style="width: 70%">
                        @foreach (['on_time' => 'bg-green', 'within_15_min' => 'bg-blue', 'within_30_min' => 'bg-orange', 'above_60_min' => 'bg-pink'] as $key => $color)
                            <div class="d-flex align-items-center w-100 float-end justify-content-between">
                            <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                {{ ucfirst(str_replace('_', ' ', $key)) }}
                            </span>
                                <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                    <div class="progress h-6px w-100 me-3">
                                        <div class="progress-bar {{ $color }}" role="progressbar"
                                             style="width: {{ $data['total_flights'] > 0 ? ($data[$key] / $data['total_flights']) * 100 : 0 }}%"
                                             aria-valuenow="{{ $data[$key] }}" aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>
                                <div class="w-35px">
                                    <span class="text-gray-500 fw-semibold ms-3">
                                    {{ $data[$key] }}
                                </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>

                <div class="separator separator-dashed my-3"></div>
                <!--end::Separator-->
            @endforeach






        </div>
        <!--end::Body-->
    </div>
    <!--end::Chart Widget 35-->
</div>
<div class="col-xl-8 mb-md-2 mb-xl-4" id="total_searched_flights">
    <!--begin::Card widget 17-->
    <div class="card card-flush h-md-100 mb-5 mb-xl-10">
        <!--begin::Header-->
        <div class="card-header pt-0">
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
