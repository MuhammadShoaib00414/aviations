<div class="card-header min-h-20px justify-content-start p-0">
    <p class="p-2 text-dark fw-bold mb-0">
        Flight Details
    </p>
    <p class=" text-danger fw-bold ms-5 mt-2">
        {{ $today }}
    </p>
</div>
<div class="card-body p-0 pt-0">
    <div class="timeline timeline-5">
        <div class="timeline-items">
            @if (!empty($data))
                @foreach ($data as $item)
                    <a href="#" onClick="hit_me({{ $item['flight_id'] }})" id="{{ $item['flight_id'] }}">
                        <div class="timeline-item ms-0 p-0 mt-1 leftPanelItem min-h-50px pb-1">
                            <div class="departureIcon ps-3 pe-2 d-flex justify-content-center align-items-center h-50px">
                                <img class="mh-25px mw-30px"
                                    src="https://dhs.avbis.aero/assets/img/icons/others/departure32.png">
                            </div>
                            <div class="timeline-desc timeline-desc-light-primary mt-1 w-325px">
                                <div class="m-0  d-flex">
                                    <div class="w-70px">
                                        <img src="{{ asset('storage/airline_img/' . $item['airline_picture']) }}"
                                            class="w-65px mh-30px">
                                    </div>
                                    <div class="two fs-7 mt-2 text-dark fw-bold ps-1 w-65px">
                                        {{ $item['flight_info'] }}</div>
                                    <div class="two fs-7 mt-2 text-dark fw-bold ps-1 w-85px">|
                                        {{ $item['departure_code'] }} -
                                        {{ $item['arrival_code'] }} </div>
                                    <div class="one fs-8  mt-2 text-dark ps-1">
                                        {{ $item['aircraft_aircraft_gate'] }}</div>
                                </div>

                                <div class="one m-0 d-flex mt-1">
                                    @if (isset($item['atd']['time']) and !empty($item['atd']['time']) and $item['atd']['time'] != '--')
                                        <div class="text-dark w-40px">
                                            <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">
                                                ATD</div>
                                        </div>
                                        <div class="ps-2 text-dark fs-7 w-65px fw-semibold">27
                                            {{ $item['atd']['time'] }}
                                        </div>
                                    @elseif(isset($item['std']['time']) and !empty($item['std']['time']) and $item['std']['time'] != '--')
                                        <div class="text-dark w-40px">
                                            <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">
                                                STD</div>
                                        </div>
                                        <div class="ps-2 text-dark fs-7 w-65px fw-semibold">27 {{ $item['std']['time'] }}
                                        </div>
                                    @elseif(isset($item['etd']['time']) and !empty($item['etd']['time']) and $item['etd']['time'] != '--')
                                        <div class="text-dark w-40px">
                                            <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">
                                                ETD</div>
                                        </div>
                                        <div class="ps-2 text-dark fs-7 w-65px fw-semibold">27 {{ $item['etd']['time'] }}
                                        </div>
                                    @elseif(isset($item['ptd']['time']) and !empty($item['ptd']['time']) and $item['ptd']['time'] != '--')
                                        <div class="text-dark w-40px">
                                            <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">
                                                PTD</div>
                                        </div>
                                        <div class="ps-2 text-dark fs-7 w-65px fw-semibold">27 {{ $item['ptd']['time'] }}
                                        </div>
                                    @endif


                                    @if (isset($item['ata']['time']) and !empty($item['ata']['time']) and $item['ata']['time'] != '--')
                                        <div class="text-dark w-40px">
                                            <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">
                                                ATA</div>
                                        </div>

                                        <div class="ps-2 text-dark fs-7 w-80px fw-semibold">27 {{ $item['ata']['time'] }}
                                        </div>
                                    @elseif(isset($item['sta']['time']) and !empty($item['sta']['time']) and $item['sta']['time'] != '--')
                                    <div class="text-dark w-40px">
                                        <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">
                                            STA</div>
                                    </div>
                                        <div class="ps-2 text-dark fs-7 w-80px fw-semibold">27 {{ $item['sta']['time'] }}
                                        </div>
                                    @elseif(isset($item['eta']['time']) and !empty($item['eta']['time']) and $item['eta']['time'] != '--')
                                        <div class="text-dark w-40px">
                                            <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">
                                                ETA</div>
                                        </div>
                                        <div class="ps-2 text-dark fs-7 w-80px fw-semibold">27 {{ $item['eta']['time'] }}
                                        </div>
                                    @elseif(isset($item['pta']['time']) and !empty($item['pta']['time']) and $item['pta']['time'] != '--')
                                        <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">
                                            PTA</div>
                                        <div class="ps-2 text-dark fs-7 w-80px fw-semibold">27 {{ $item['pta']['time'] }}
                                        </div>
                                    @endif
                                    <div class="delaycode text-danger fw-semibold fs-7">
                                        DL 93/34/87
                                    </div>
                                </div>
                            </div>
                            <div class="notificationBadge d-flex justify-content-center align-items-center h-50px">
                                <div class="badge badge-success blueBadge fs-9 rounded-4">
                                   85</div>
                            </div>
                        </div>
                    </a>
                @endforeach
                <h6 align="center" style="padding-top:10px">Total Flights : {{ $total_count }}</h6>
            @else
                <h3 align="center">No Flight Found</h3>
            @endif
        </div>
    </div>
</div>

{{--
@foreach ($data as $item)

<a href="#" onClick="hit_me({{ $item['flight_id'] }})" id="{{ $item['flight_id'] }}" >
    <div class="timeline-item ms-0 p-0 mt-1 leftPanelItem">
        <div class="departureIcon float-start">
            <img class="mh-25px mw-30px"
                src="https://dhs.avbis.aero/assets/img/icons/others/departure32.png">
        </div>
        <div class="timeline-desc timeline-desc-light-primary mt-1">
            <p class="m-0"><img
                    src="{{ asset('storage/airline_img/' . $item['airline_picture']) }}"
                    class="descLogo">
                <span class="two fs-5 ps-3">
                    {{ $item['flight_info'] }}</span>
                <span class="two fs-5 ps-3">|&nbsp;
                    {{ $item['departure_code'] }} -
                    {{ $item['arrival_code'] }} </span>
                <span
                    class="one fs-8 text-dark ps-3">{{ $item['aircraft_aircraft_gate'] }}</span>
            </p>

            <p class="one m-0">
                @if (isset($item['atd']['time']) and !empty($item['atd']['time']) and $item['atd']['time'] != '--')
                    <span class="ps-2">
                        <span
                            class="badge badge-primary fs-9 blueBadge darkBlueBtn">ATD</span>
                    </span>
                    <span class="px-2 fs-8">
                        {{ $item['atd']['time'] }}
                    </span>
                @elseif(isset($item['std']['time']) and !empty($item['std']['time']) and $item['std']['time'] != '--')
                    <span class="ps-2">
                        <span
                            class="badge badge-primary fs-9 blueBadge darkBlueBtn">STD</span>
                    </span>
                    <span
                        class="px-2 fs-8">{{ $item['std']['time'] }}</span>
                @elseif(isset($item['etd']['time']) and !empty($item['etd']['time']) and $item['etd']['time'] != '--')
                    <span class="ps-2">
                        <span
                            class="badge badge-primary fs-9 blueBadge darkBlueBtn">ETD</span>
                    </span>
                    <span
                        class="px-2 fs-8">{{ $item['etd']['time'] }}</span>
                @elseif(isset($item['ptd']['time']) and !empty($item['ptd']['time']) and $item['ptd']['time'] != '--')
                    <span class="ps-2">
                        <span
                            class="badge badge-primary fs-9 blueBadge darkBlueBtn">PTD</span>
                    </span>
                    <span
                        class="px-2 fs-8">{{ $item['ptd']['time'] }}</span>
                @endif


                @if (isset($item['ata']['time']) and !empty($item['ata']['time']) and $item['ata']['time'] != '--')
                    <span
                        class="badge badge-primary fs-9 blueBadge darkBlueBtn">ATA</span>
                    </span>
                    <span
                        class="px-2 fs-8">{{ $item['ata']['time'] }}</span>
                @elseif(isset($item['sta']['time']) and !empty($item['sta']['time']) and $item['sta']['time'] != '--')
                    <span
                        class="badge badge-primary fs-9 blueBadge darkBlueBtn">STA</span>
                    </span>
                    <span
                        class="px-2 fs-8">{{ $item['sta']['time'] }}</span>
                @elseif(isset($item['eta']['time']) and !empty($item['eta']['time']) and $item['eta']['time'] != '--')
                    <span
                        class="badge badge-primary fs-9 blueBadge darkBlueBtn">ETA</span>
                    </span>
                    <span
                        class="px-2 fs-8">{{ $item['eta']['time'] }}</span>
                @elseif(isset($item['pta']['time']) and !empty($item['pta']['time']) and $item['pta']['time'] != '--')
                    <span
                        class="badge badge-primary fs-9 blueBadge darkBlueBtn">PTA</span>
                    </span>
                    <span
                        class="px-2 fs-8">{{ $item['pta']['time'] }}</span>
                @endif
                <span class="fw-bolder text-danger fs-8">DL
                    93/00:15</span>
            </p>
        </div>
    </div>
</a>
@endforeach --}}
