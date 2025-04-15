<div class=" h-md-100" id="otp_by_airline">
    <div class="card card-flush h-md-100 mb-5 mb-xl-10 ">
        <!--begin::Header-->
        <div class="card-header px-lg-5 pt-0">
            <h3 class="card-title align-items-start flex-column">
                <div class="card-label fw-bold text-dark me-0">OTP By Airline - <div
                        class="d-inline-block text-start text-nowrap ToggleCell cursor-pointer"> <span
                            class="ToggleText">Departure</span>
                        <select class="form-control ToggleDropdown d-none">
                            <option value="Arrival">Arrival</option>
                            <option value="Departure">Departure</option>
                        </select>
                    </div>
                </div>
            </h3>
            <p class="text-muted fw-semibold mt-1">
                {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
            </p>
        </div>
        <div class="tab-content mt-2">
            <div class="tab-pane fade" id="arrival-pane">

                <span class="text-gray-400 mt-1 fw-semibold fs-6">Total :
                    {{ array_sum(array_column($arrivalAirlineData, 'total_flights')) }} Flights</span>
                <div class="card-body px-xxl-54 px-lg-0 max-height-scrool pb-3">
{{--                    <p>Arrival content here...</p>--}}

                    @foreach ($arrivalAirlineData as $airlineId => $data)
                        @php
                            $airline = \App\Models\Admin\Airline::find($airlineId);
                        @endphp
                        <div class="d-flex flex-stack">
                            <div class="d-flex flex-column align-items-center me-0">
                                <img class="ops-airline-logo w-80px"
                                     src="{{ !empty($airline->picture) ? asset('storage/airline_img/' . $airline->picture) : asset('storage/airline_img/no_logo.png') }}">
                                <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                    {{ $data['total_flights'] }} Flights
                                </span>
                            </div>

                            <div class="progressBars" style="width: 70%">
                                @foreach (['on_time' => 'bg-green', 'within_15_min' => 'bg-blue', 'within_30_min' => 'bg-orange', 'above_60_min' => 'bg-pink'] as $key => $color)
                                    @php
                                        $percentage =
                                            $data['total_flights'] > 0
                                                ? round(($data[$key] / $data['total_flights']) * 100, 2)
                                                : 0;
                                    @endphp
                                    <div class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                            {{ ucfirst(str_replace('_', ' ', $key)) }}
                                        </span>
                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                            <div class="text-gray-500 fw-semibold text-center fs-9">{{ $percentage }}%
                                            </div>
                                            <div class="progress h-6px w-100 me-3">
                                                <div class="progress-bar {{ $color }}" role="progressbar"
                                                     style="width: {{ $percentage }}%"
                                                     aria-valuenow="{{ $data[$key] }}" aria-valuemin="0"
                                                     aria-valuemax="100">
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

            </div>
            <div class="tab-pane fade show active" id="departure-pane">

                <span class="text-gray-400 mt-1 fw-semibold fs-6">Total :
                    {{ array_sum(array_column($departureAirlineData, 'total_flights')) }} Flights</span>
                <div class="card-body px-xxl-54 px-lg-0 max-height-scrool pb-3">

                    @foreach ($departureAirlineData as $airlineId => $data)
                        @php
                            $airline = \App\Models\Admin\Airline::find($airlineId);
                        @endphp
                        <div class="d-flex flex-stack">
                            <div class="d-flex flex-column align-items-center me-0">
                                <img class="ops-airline-logo w-80px"
                                    src="{{ !empty($airline->picture) ? asset('storage/airline_img/' . $airline->picture) : asset('storage/airline_img/no_logo.png') }}">
                                <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                    {{ $data['total_flights'] }} Flights
                                </span>
                            </div>

                            <div class="progressBars" style="width: 70%">
                                @foreach (['on_time' => 'bg-green', 'within_15_min' => 'bg-blue', 'within_30_min' => 'bg-orange', 'above_60_min' => 'bg-pink'] as $key => $color)
                                    @php
                                        $percentage =
                                            $data['total_flights'] > 0
                                                ? round(($data[$key] / $data['total_flights']) * 100, 2)
                                                : 0;
                                    @endphp
                                    <div class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                            {{ ucfirst(str_replace('_', ' ', $key)) }}
                                        </span>
                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                            <div class="text-gray-500 fw-semibold text-center fs-9">{{ $percentage }}%
                                            </div>
                                            <div class="progress h-6px w-100 me-3">
                                                <div class="progress-bar {{ $color }}" role="progressbar"
                                                    style="width: {{ $percentage }}%"
                                                    aria-valuenow="{{ $data[$key] }}" aria-valuemin="0"
                                                    aria-valuemax="100">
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
            </div>
        </div>

        <!--end::Body-->
    </div>
    <!--end::Chart Widget 35-->
</div>
