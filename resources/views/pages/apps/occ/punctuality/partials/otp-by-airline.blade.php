<div class="row mb-5">
    <div class="col-12 px-8">
        <div class=" h-md-100" id="otp_by_airline">
            <div class="card card-flush h-md-100 mb-5 mb-xl-10 ">
                <div class="card-header px-5 pt-5">
                    <div class="d-flex justify-content-between w-100 align-items-center">
                        <h3 class="card-title card-label fw-bold text-dark fs-xxl-4 fs-lg-6">OTP By Airline</h3>
                        <p class="text-muted fw-semibold mb-0 fs-7">
                            {{-- {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }} --}}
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
                            <li class="nav-item-inner ms-xxl-2 me-2 ms-lg-0 w-75px" role="presentation">
                                <a role="tab" aria-selected="true" href="#arrival-pane" data-bs-toggle="tab"
                                    class="" tabindex="-1"><button type="button"
                                        class="rounded p-1 h-30px border-0 btn-flex fw-bold w-85px text-center justify-content-center btn-smms-2 fs-7 bg-gray-300 filterBtn text-dark">Arrivals
                                    </button>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="departure-pane">
                        <span class="text-gray-400 mt-1 fw-semibold fs-6 ps-5">Total :
                            {{ array_sum(array_column($departureAirlineData, 'total_flights')) }} Flights</span>
                        <hr class="my-2">
                        <div class="card-body px-xxl-5 px-lg-3 pt-1 max-height-scrool pb-3">



                            @foreach ($departureAirlineData as $airlineId => $data)
                                @php
                                    $airline = \App\Models\Admin\Airline::find($airlineId);
                                @endphp
                                <div class="d-flex align-items-center justify-content-around">

                                    <div>
                                        <img class="ops-airline-logo w-125px"
                                            src="{{ !empty($airline->picture) ? asset('storage/airline_img/' . $airline->picture) : asset('storage/airline_img/no_logo.png') }}">
                                        <p class="py-2 text-nowrap text-gray-600 fw-semibold text-center fs-8 w-125px mb-0">
                                            <span class="">
                                                {{ !empty($airline->iata) ? $airline->iata : '' }} |
                                                {{ !empty($airline->icao) ? $airline->icao : '' }}
                                            </span>

                                        </p>
                                    </div>

                                    <span class="py-2 fw-bold text-nowrap text-primary text-center fs-6 me-5">
                                        <span class="">
                                            {{ $data['total_flights'] }} Flights
                                        </span>

                                    </span>



                                    <div class="mt-8">
                                        @foreach (['on_time' => 'bg-green', 'within_15_min' => 'bg-blue', 'within_30_min' => 'thirtyMinutes', 'within_60_min' => 'sixtyMinutes', 'above_60_min' => 'bg-pink'] as $key => $color)
                                            @php
                                                $percentage =
                                                    $data['total_flights'] > 0
                                                        ? round(($data[$key] / $data['total_flights']) * 100, 2)
                                                        : 0;
                                            @endphp
                                            <div class="d-flex align-items-center w-100 justify-content-between mt-2">
                                                <span class="text-gray-500 fw-semibold pe-3 w-150px">
                                                    {{ ucfirst(str_replace('_', ' ', $key)) }}
                                                </span>
                                                <div>
                                                    <div
                                                        class="d-flex justify-content-between align-items-center w-200px">
                                                        <div class="w-xxl-150px w-lg-125px w-xl-125px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                {{ $percentage }}%
                                                            </div>
                                                            <div class="progress h-10px w-100 me-3">
                                                                <div class="progress-bar {{ $color }}"
                                                                    role="progressbar"
                                                                    style="width: {{ $percentage }}%"
                                                                    aria-valuenow="{{ $data[$key] }}"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                {{ $data[$key] }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    {{-- Consolidated Section --}}
                                    <div class="ps-">
                                        <p class="text-center my-2 fw-bold">Consolidated</p>
                                        @php
                                            $consolidatedData = [
                                                'On Time' => $data['on_time'],
                                                'Within 15 min' => $data['on_time'] + $data['within_15_min'],
                                                'Within 30 min' =>
                                                    $data['on_time'] + $data['within_15_min'] + $data['within_30_min'],
                                                'Within 60 min' =>
                                                    $data['on_time'] +
                                                    $data['within_15_min'] +
                                                    $data['within_30_min'] +
                                                    $data['within_60_min'],
                                            ];

                                            $consolidatedColors = [
                                                'On Time' => 'bg-green',
                                                'Within 15 min' => 'bg-blue',
                                                'Within 30 min' => 'thirtyMinutes',
                                                'Within 60 min' => 'sixtyMinutes',
                                            ];

                                            $totalFlights = $data['total_flights'] ?? 0;
                                            $totalCount =
                                                $data['on_time'] +
                                                $data['within_15_min'] +
                                                $data['within_30_min'] +
                                                $data['within_60_min'] +
                                                $data['above_60_min'];
                                        @endphp

                                        @foreach ($consolidatedData as $label => $consolidatedValue)
                                            @php
                                                $consolidatedPercentage =
                                                    $totalFlights > 0
                                                        ? round(($consolidatedValue / $totalFlights) * 100, 2)
                                                        : 0;
                                                $color = $consolidatedColors[$label];
                                            @endphp

                                            <div class="d-flex align-items-center w-100 justify-content-center mt-2">
                                                <div>
                                                    <div
                                                        class="d-flex justify-content-between align-items-center w-200px">
                                                        <div class="w-xxl-150px w-lg-125px w-xl-125px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                {{ $consolidatedPercentage }}%
                                                            </div>
                                                            <div class="progress h-10px w-100 me-3">
                                                                <div class="progress-bar {{ $color }}"
                                                                    role="progressbar"
                                                                    style="width: {{ $consolidatedPercentage }}%"
                                                                    aria-valuenow="{{ $consolidatedValue }}"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                {{ $consolidatedValue }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach

                                        {{-- Total row (no percentage bar) --}}
                                        <div
                                            class="d-flex align-items-center w-100 justify-content-center mt-3 border-top pt-2">
                                            <div class="d-flex justify-content-between align-items-center w-200px">
                                                <div
                                                    class="text-gray-700 fw-bold text-center w-xxl-150px w-lg-125px w-xl-125px">
                                                    Total
                                                </div>
                                                <div class="w-35px">
                                                    <span class="text-dark fw-bold ms-3">
                                                        {{ $totalCount }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="separator separator-dashed my-3"></div>
                            @endforeach
                        </div>
                    </div>


                    {{-- Arrival Data  --}}
                    <div class="tab-pane fade" id="arrival-pane">
                        <span class="text-gray-400 mt-1 fw-semibold fs-6 ps-5">Total :
                            {{ array_sum(array_column($arrivalAirlineData, 'total_flights')) }} Flights</span>
                        <hr class="my-2">
                        <div class="card-body px-xxl-5 px-lg-3 pt-1 max-height-scrool pb-3">
                            @foreach ($arrivalAirlineData as $airlineId => $data)
                                @php
                                    $airline = \App\Models\Admin\Airline::find($airlineId);
                                @endphp
                                <div class="d-flex align-items-center justify-content-around">

                                    <div>
                                        <img class="ops-airline-logo w-125px"
                                            src="{{ !empty($airline->picture) ? asset('storage/airline_img/' . $airline->picture) : asset('storage/airline_img/no_logo.png') }}">
                                        <span class="py-2 fw-bold text-nowrap text-primary text-center fs-6 me-5">
                                            <span class="">
                                                {{ !empty($airline->iata) ? $airline->iata : '' }} |
                                                {{ !empty($airline->icao) ? $airline->icao : '' }}
                                            </span>

                                        </span>
                                    </div>

                                    <span class="py-2 fw-bold text-nowrap text-primary text-center fs-6 me-5">
                                        <span class="">
                                            {{ $data['total_flights'] }} Flights
                                        </span>

                                    </span>



                                    <div class="mt-8">
                                        @foreach (['on_time' => 'bg-green', 'within_15_min' => 'bg-blue', 'within_30_min' => 'thirtyMinutes', 'within_60_min' => 'sixtyMinutes', 'above_60_min' => 'bg-pink'] as $key => $color)
                                            @php
                                                $percentage =
                                                    $data['total_flights'] > 0
                                                        ? round(($data[$key] / $data['total_flights']) * 100, 2)
                                                        : 0;
                                            @endphp
                                            <div class="d-flex align-items-center w-100 justify-content-between mt-2">
                                                <span class="text-gray-500 fw-semibold pe-3 w-150px">
                                                    {{ ucfirst(str_replace('_', ' ', $key)) }}
                                                </span>
                                                <div>
                                                    <div
                                                        class="d-flex justify-content-between align-items-center w-200px">
                                                        <div class="w-xxl-150px w-lg-125px w-xl-125px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                {{ $percentage }}%
                                                            </div>
                                                            <div class="progress h-10px w-100 me-3">
                                                                <div class="progress-bar {{ $color }}"
                                                                    role="progressbar"
                                                                    style="width: {{ $percentage }}%"
                                                                    aria-valuenow="{{ $data[$key] }}"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                {{ $data[$key] }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    {{-- Consolidated Section --}}
                                    <div class="ps-">
                                        <p class="text-center my-2 fw-bold">Consolidated</p>
                                        @php
                                            $consolidatedData = [
                                                'On Time' => $data['on_time'],
                                                'Within 15 min' => $data['on_time'] + $data['within_15_min'],
                                                'Within 30 min' =>
                                                    $data['on_time'] + $data['within_15_min'] + $data['within_30_min'],
                                                'Within 60 min' =>
                                                    $data['on_time'] +
                                                    $data['within_15_min'] +
                                                    $data['within_30_min'] +
                                                    $data['within_60_min'],
                                            ];

                                            $consolidatedColors = [
                                                'On Time' => 'bg-green',
                                                'Within 15 min' => 'bg-blue',
                                                'Within 30 min' => 'thirtyMinutes',
                                                'Within 60 min' => 'sixtyMinutes',
                                            ];

                                            $totalFlights = $data['total_flights'] ?? 0;
                                            $totalCount =
                                                $data['on_time'] +
                                                $data['within_15_min'] +
                                                $data['within_30_min'] +
                                                $data['within_60_min'] +
                                                $data['above_60_min'];
                                        @endphp

                                        @foreach ($consolidatedData as $label => $consolidatedValue)
                                            @php
                                                $consolidatedPercentage =
                                                    $totalFlights > 0
                                                        ? round(($consolidatedValue / $totalFlights) * 100, 2)
                                                        : 0;
                                                $color = $consolidatedColors[$label];
                                            @endphp

                                            <div class="d-flex align-items-center w-100 justify-content-center mt-2">
                                                <div>
                                                    <div
                                                        class="d-flex justify-content-between align-items-center w-200px">
                                                        <div class="w-xxl-150px w-lg-125px w-xl-125px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                {{ $consolidatedPercentage }}%
                                                            </div>
                                                            <div class="progress h-10px w-100 me-3">
                                                                <div class="progress-bar {{ $color }}"
                                                                    role="progressbar"
                                                                    style="width: {{ $consolidatedPercentage }}%"
                                                                    aria-valuenow="{{ $consolidatedValue }}"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                {{ $consolidatedValue }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach

                                        {{-- Total row (no percentage bar) --}}
                                        <div
                                            class="d-flex align-items-center w-100 justify-content-center mt-3 border-top pt-2">
                                            <div class="d-flex justify-content-between align-items-center w-200px">
                                                <div
                                                    class="text-gray-700 fw-bold text-center w-xxl-150px w-lg-125px w-xl-125px">
                                                    Total
                                                </div>
                                                <div class="w-35px">
                                                    <span class="text-dark fw-bold ms-3">
                                                        {{ $totalCount }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="separator separator-dashed my-3"></div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
