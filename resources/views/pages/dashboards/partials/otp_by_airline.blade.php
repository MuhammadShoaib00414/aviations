<div class=" h-md-100" id="otp_by_airline">
    <div class="card card-flush h-md-100 mb-5 mb-xl-10 ">
        <div class="card-header px-5 pt-2">
            <div class="d-flex justify-content-between w-100 align-items-center">
                <h3 class="card-title card-label fw-bold text-dark fs-xxl-4 fs-lg-6">OTP By Airline</h3>
                <p class="text-muted fw-semibold mb-0 fs-7">
                    {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
                </p>
            </div>
            <div class="card-label fw-bold text-dark me-0 d-flex align-items-center justify-content-end w-100">
                <ul class="nav nav-tabs nav-line-tabs border-0" role="tablist">
                    <li class="nav-item-inner" role="presentation">
                        <a role="tab" aria-selected="false" href="#departure-pane" data-bs-toggle="tab"
                            class="active" tabindex="-1"> <button type="button"
                                class="rounded p-1 h-30px border-0 btn-flex w-85px ps-2 fw-bold btn-sm ms-2 fs-7 bg-gray-300 filterBtn text-dark justify-content-center">Departures
                            </button>
                        </a>
                    </li>
                    <li class="nav-item-inner mx-2 w-75px" role="presentation">
                        <a role="tab" aria-selected="true" href="#arrival-pane" data-bs-toggle="tab" class=""
                            tabindex="-1"><button type="button"
                                class="rounded p-1 h-30px border-0 btn-flex fw-bold w-85px text-center justify-content-center btn-smms-2 fs-7 bg-gray-300 filterBtn text-dark">Arrivals
                            </button>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="departure-pane">
                <div class="d-flex justify-content-end px-5">
                    <p class="h-15px mb-0 w-85px fw-bold ms-2 fs-7 text-gray-400 text-center">
                        {{ array_sum(array_column($departureAirlineData, 'total_flights')) }} Flights
                    </p>
                    <p class="h-15px mb-0 fw-bold w-75px text-center mx-2 fs-7 text-gray-400">
                    </p>
                </div>
                <hr class="my-1">
                <div class="card-body px-xxl-5 px-lg-3 pt-1 max-height-scrool pb-3">

                    @foreach ($departureAirlineData as $airlineId => $data)
                        @php
                            $airline = \App\Models\Admin\Airline::find($airlineId);
                        @endphp
                        <div class="d-flex flex-stack">
                            <div class="d-flex flex-column align-items-center me-0">
                                <img class="ops-airline-logo w-80px"
                                    src="{{ !empty($airline->picture) ? asset('storage/airline_img/' . $airline->picture) : asset('storage/airline_img/no_logo.png') }}">
                                <span class="text-gray-600 fw-semibold w-80px mt-2 text-center fs-8">
                                    {{ !empty($airline->iata) ? $airline->iata : '' }} |
                                    {{ !empty($airline->icao) ? $airline->icao : '' }}
                                </span>
                                <span class="text-gray-600 fw-semibold w-80px mt-2 text-center fs-8">
                                    {{ $data['total_flights'] }} Flights
                                </span>
                            </div>

                            <div class="progressBars" style="width: 70%">
                                @foreach (['on_time' => 'bg-green', 'within_15_min' => 'bg-blue', 'within_30_min' => 'thirtyMinutes', 'within_60_min' => 'sixtyMinutes', 'above_60_min' => 'bg-pink'] as $key => $color)
                                    @php
                                        $percentage =
                                            $data['total_flights'] > 0
                                                ? round(($data[$key] / $data['total_flights']) * 100, 2)
                                                : 0;
                                    @endphp
                                    <div class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                        <span class="text-gray-500 fw-semibold pe-3 w-115px">
                                            {{ ucfirst(str_replace('_', ' ', $key)) }}
                                        </span>
                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                {{ $percentage }}%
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
            <div class="tab-pane fade" id="arrival-pane">
                 <div class="d-flex justify-content-end px-5">
                    <p class="h-15px mb-0 w-85px fw-bold ms-2 fs-7 text-gray-400 text-center">
                    </p>
                    <p class="h-15px mb-0 fw-bold w-75px text-end mx-2 fs-7 text-gray-400">
                        {{ array_sum(array_column($arrivalAirlineData, 'total_flights')) }} Flights
                    </p>
                </div>
                <hr class="my-1">
                <div class="card-body px-xxl-5 px-lg-3 pt-1 max-height-scrool pb-3">
                    @foreach ($arrivalAirlineData as $airlineId => $data)
                        @php
                            $airline = \App\Models\Admin\Airline::find($airlineId);
                        @endphp
                        <div class="d-flex flex-stack">
                            <div class="d-flex flex-column align-items-center me-0">
                                <img class="ops-airline-logo w-80px"
                                    src="{{ !empty($airline->picture) ? asset('storage/airline_img/' . $airline->picture) : asset('storage/airline_img/no_logo.png') }}">
                                <span class="text-gray-600 fw-semibold w-80px mt-2 text-center fs-8">
                                    {{ !empty($airline->iata) ? $airline->iata : '' }} |
                                    {{ !empty($airline->icao) ? $airline->icao : '' }}
                                </span>
                                <span class="text-gray-600 fw-semibold w-80px mt-2 text-center fs-8">
                                    {{ $data['total_flights'] }} Flights
                                </span>
                            </div>
                            <div class="progressBars" style="width: 70%">
                                @foreach (['on_time' => 'bg-green', 'within_15_min' => 'bg-blue', 'within_30_min' => 'bg-orange', 'within_60_min' => 'bg-yellow', 'above_60_min' => 'bg-pink'] as $key => $color)
                                    @php
                                        $percentage =
                                            $data['total_flights'] > 0
                                                ? round(($data[$key] / $data['total_flights']) * 100, 2)
                                                : 0;
                                    @endphp
                                    <div class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                        <span class="text-gray-500 fw-semibold pe-3 w-115px">
                                            {{ ucfirst(str_replace('_', ' ', $key)) }}
                                        </span>
                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                {{ $percentage }}%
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
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
