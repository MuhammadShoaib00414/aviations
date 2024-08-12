{{-- <div class="row">
    <div class="col-lg-3 mt-2 col-sm-6 d-flex pe-0">
        <div class="deleteBtn w-25px h-25px d-flex align-items-center justify-content-center rounded me-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg"
                viewBox="0 0 16 16">
                <path
                    d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
            </svg>
        </div>
        1. /DEP/IB-8713(FRA-MAD) Feb-12 05:30
    </div>
    <div class="col-lg-3 mt-2 col-sm-6 d-flex ">
        <div
            class="label-warning-PlnStaff text-white rounded w-100px h-25px fs-7 d-flex justify-content-center align-items-center text-center ">
            CKIN-T - 1</div>
        <div class="input-group w-175px ms-3 ">
            <select autocomplete="off" class="input rounded h-25px">
                <option>SELECT</option>
            </select>
        </div>
    </div>
    <div class="col-lg-3 mt-2 col-sm-6 d-flex ">
        <div
            class="label-warning-PlnStaff text-white rounded w-100px h-25px fs-7 d-flex justify-content-center align-items-center text-center ">
            CKIN - 2</div>
        <div class="input-group w-175px ms-3 ">
            <select autocomplete="off" class="input rounded h-25px">
                <option>SELECT</option>
                <option>1</option>
                <option>2</option>
            </select>
        </div>
    </div>

</div> --}}
<div class="row">
    @if (isset($departureCombinedData))
        @php
            $currentDate = null;
        @endphp
        @foreach ($departureCombinedData as $flight)
            @php
                $isDeparture = $flight->services->contains('departure_service', 1);
                $flightDate = \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y');
                $airline = \App\Models\HRM\Airline::where('id', $flight->airline_id)->first();
            @endphp
            @if ($currentDate !== $flightDate)
                @if ($currentDate !== null)
                    <hr>
                @endif
                <h3>{{ $flightDate }}</h3>
                @php
                    $currentDate = $flightDate;
                @endphp
            @endif
            @if ($flight->departure_airport_id == $airportName->id)
                {{-- <h1>Depature Flights</h1> --}}
                <div class="row">
                    <div class="col-lg-3 mt-2 col-sm-6 d-flex pe-0">
                        <div
                            class="deleteBtn w-25px h-25px d-flex align-items-center justify-content-center rounded me-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-x-lg" viewBox="0 0 16 16">
                                <path
                                    d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                            </svg>
                        </div>
                        {{ $loop->iteration }}. /DEP/{{ $airline->icao }} ({{ $airportName->iata_code }})
                        {{ \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y H:i') }}
                    </div>
                    <br>

                    @if ($flight->services->isNotEmpty())
                        @foreach ($flight->services as $service)
                            @if ($service->departure_service == 1)
                                <div class="col-lg-3 mt-2 col-sm-6 d-flex">
                                    <div
                                        class="label-warning-PlnStaff text-white rounded w-100px h-25px fs-7 d-flex justify-content-center align-items-center text-center">
                                        {{ $service->service_abbr }}
                                    </div>
                                    <div class="input-group w-175px ms-3">
                                        <select autocomplete="off" class="input rounded h-25px">
                                            <option>SELECT</option>
                                            @foreach ($employees as $employee)
                                                <option value="{{ $employee->id }}">{{ $employee->name }} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endif

                </div>
            @endif
            @if ($flight->arrival_airport_id == $airportName->id)
                {{-- <h1>Depature Flights</h1> --}}
                <div class="row">
                    <div class="col-lg-3 mt-2 col-sm-6 d-flex pe-0">
                        <div
                            class="deleteBtn w-25px h-25px d-flex align-items-center justify-content-center rounded me-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-x-lg" viewBox="0 0 16 16">
                                <path
                                    d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                            </svg>
                        </div>
                        {{ $loop->iteration }}. /ARR/{{ $airline->icao }} ({{ $airportName->iata_code }})
                        {{ \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y H:i') }}
                    </div>
                    <br>
                    @if ($flight->services->isNotEmpty())
                        @foreach ($flight->services as $service)
                            @if ($service->arrival_service == 1)
                                <div class="col-lg-3 mt-2 col-sm-6 d-flex">
                                    <div
                                        class="label-warning-PlnStaff text-white rounded w-100px h-25px fs-7 d-flex justify-content-center align-items-center text-center">
                                        {{ $service->service_abbr }}
                                    </div>
                                    <div class="input-group w-175px ms-3">
                                        <select autocomplete="off" class="input rounded h-25px">
                                            <option>SELECT</option>
                                            @foreach ($employees as $employee)
                                                <option value="{{ $employee->id }}">{{ $employee->name }} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endif

                </div>
            @endif
            @php
                $flights_number = \DB::table('flight_numbers')
                    ->where('paired_id', $airportName->id)
                    ->first();
            @endphp
            @if ($flight->arrival_airport_id == $flights_number->paired_id)
                <div class="row">
                    <div class="col-lg-3 mt-2 col-sm-6 d-flex pe-0">
                        <div
                            class="deleteBtn w-25px h-25px d-flex align-items-center justify-content-center rounded me-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-x-lg" viewBox="0 0 16 16">
                                <path
                                    d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                            </svg>
                        </div>
                        {{ $loop->iteration }}. /TA/{{ $airline->icao }} ({{ $airportName->iata_code }})
                        {{ \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y H:i') }}
                    </div>
                    <br>
                    @if ($flight->services->isNotEmpty())
                        @foreach ($flight->services as $service)
                            @if ($service->turnaround_service == 1)
                                <div class="col-lg-3 mt-2 col-sm-6 d-flex">
                                    <div
                                        class="label-warning-PlnStaff text-white rounded w-100px h-25px fs-7 d-flex justify-content-center align-items-center text-center">
                                        {{ $service->service_abbr }}
                                    </div>
                                    <div class="input-group w-175px ms-3">
                                        <select autocomplete="off" class="input rounded h-25px">
                                            <option>SELECT</option>
                                            @foreach ($employees as $employee)
                                                <option value="{{ $employee->id }}">{{ $employee->name }} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endif

                </div>
            @endif
        @endforeach
    @endif

</div>


<style>
    hr {
        margin-top: 18px !important;
    }
</style>
