<div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4 ">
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
        <div class="card-body px-5 pt-1 mb-3 arilinePunctualityCol mh-275px overflow-auto">


            @foreach ($arrivalAirlineData as $airlineId => $data)
                @php
                 $airline = \App\Models\Admin\Airline::find($airlineId);
                @endphp
                <div class="d-flex flex-stack">
                    <div class="d-flex flex-column align-items-center me-3">
                        <img class="ops-airline-logo w-80px"
                             src="{{ asset('storage/airline_img/' .$airline->picture) }}">
                        <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                            {{ $data['total_flights'] }} Flights
                        </span>
                    </div>


                    <div class="progressBars w-100">
                        @foreach (['on_time' => 'bg-green', 'within_15_min' => 'bg-blue', 'within_30_min' => 'bg-orange', 'above_60_min' => 'bg-pink'] as $key => $color)
                            <div class="d-flex align-items-center w-100 justify-content-end float-end">
                            <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                {{ ucfirst(str_replace('_', ' ', $key)) }}
                            </span>
                                <div class="w-75px">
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
</div>
<div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4 ">

    <div class="card card-flush max-height-scrool h-md-100 ">
        <!--begin::Header-->
        <div class="card-header pt-0">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label fw-bold text-dark me-0">OTP By Airline - Departure</span>
                <span class="text-gray-400 mt-1 fw-semibold fs-6">Total : {{ array_sum(array_column($departureAirlineData, 'total_flights')) }} Flights</span>
            </h3>
        </div>

        <div class="card-body px-5 pt-1 mb-3 arilinePunctualityCol mh-275px overflow-auto">

            @foreach ($departureAirlineData as $airlineId => $data)
                @php
                    $airline = \App\Models\Admin\Airline::find($airlineId);
                @endphp
                <div class="d-flex flex-stack">
                    <div class="d-flex flex-column align-items-center me-3">
                        <img class="ops-airline-logo w-80px"
                             src="{{ asset('storage/airline_img/' .$airline->picture) }}">
                        <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                            {{ $data['total_flights'] }} Flights
                        </span>
                    </div>


                    <div class="progressBars w-100">
                        @foreach (['on_time' => 'bg-green', 'within_15_min' => 'bg-blue', 'within_30_min' => 'bg-orange', 'above_60_min' => 'bg-pink'] as $key => $color)
                            <div class="d-flex align-items-center w-100 justify-content-end float-end">
                            <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                {{ ucfirst(str_replace('_', ' ', $key)) }}
                            </span>
                                <div class="w-75px">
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
        <!--end::Body-->
    </div>
    <!--end::Chart Widget 35-->
</div>
