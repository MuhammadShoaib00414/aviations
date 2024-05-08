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
                                        @foreach ($data as $item)
                                            <a href="javascript:void(0);" onClick="hit_me({{ $item['flight_id'] }})" id="{{ $item['flight_id'] }}">
                                                <div class="timeline-item ms-0 p-0 mt-1 leftPanelItem min-h-50px pb-1 leftPanelItemActive">
                                                    <div class="departureIcon ps-3 pe-2 d-flex justify-content-center align-items-center  h-50px">
                                                        <img class="mh-25px mw-30px"
                                                            src="https://dhs.avbis.aero/assets/img/icons/others/departure32.png">
                                                    </div>
                                                    <div class="timeline-desc timeline-desc-light-primary mt-1 w-350px">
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
                                                            @if (isset($item['atd']['day_time']) and !empty($item['atd']['day_time']) and $item['atd']['day_time'] != '--')
                                                                <div class="text-dark w-25px align-items">
                                                                    <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">ATD</div>
                                                                </div>
                                                                <div class="ps-2 text-dark fs-7 w-80px fw-semibold">
                                                                    {{ $item['atd']['day_time'] }}
                                                                </div>
                                                            @elseif(isset($item['std']['day_time']) and !empty($item['std']['day_time']) and $item['std']['day_time'] != '--')
                                                                <div class="text-dark w-25px align-items">
                                                                    <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">STD</div>
                                                                </div>
                                                                <div class="ps-2 text-dark fs-7 w-80px fw-semibold">
                                                                    {{ $item['std']['day_time'] }}
                                                                </div>
                                                            @elseif(isset($item['etd']['day_time']) and !empty($item['etd']['day_time']) and $item['etd']['day_time'] != '--')
                                                                <div class="text-dark w-25px align-items">
                                                                    <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">ETD</div>
                                                                </div>
                                                                <div class="ps-2 text-dark fs-7 w-80px fw-semibold">
                                                                    {{ $item['etd']['day_time'] }}
                                                                </div>
                                                            @elseif(isset($item['ptd']['day_time']) and !empty($item['ptd']['day_time']) and $item['ptd']['day_time'] != '--')
                                                                <div class="text-dark w-25px align-items">
                                                                    <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">PTD</div>
                                                                </div>
                                                                <div class="ps-2 text-dark fs-7 w-80px fw-semibold">
                                                                    {{ $item['ptd']['day_time'] }}
                                                                </div>
                                                            @endif


                                                            @if (isset($item['ata']['day_time']) and !empty($item['ata']['day_time']) and $item['ata']['day_time'] != '--')
                                                                <div class="text-dark w-25px align-items">
                                                                    <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">ATA</div>
                                                                </div>
                                                                <div class="ps-2 text-dark fs-7 w-95px fw-semibold">
                                                                    {{ $item['ata']['day_time'] }}
                                                                </div>
                                                            @elseif(isset($item['sta']['day_time']) and !empty($item['sta']['day_time']) and $item['sta']['day_time'] != '--')
                                                                <div class="text-dark w-25px align-items">
                                                                    <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">STA</div>
                                                                </div>
                                                                <div class="ps-2 text-dark fs-7 w-95px fw-semibold">
                                                                    {{ $item['sta']['day_time'] }}
                                                                </div>
                                                            @elseif(isset($item['eta']['day_time']) and !empty($item['eta']['day_time']) and $item['eta']['day_time'] != '--')
                                                                <div class="text-dark w-25px align-items">
                                                                    <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">ETA</div>
                                                                </div>
                                                                <div class="ps-2 text-dark fs-7 w-95px fw-semibold">
                                                                    {{ $item['eta']['day_time'] }}
                                                                </div>
                                                            @elseif(isset($item['pta']['day_time']) and !empty($item['pta']['day_time']) and $item['pta']['day_time'] != '--')
                                                                <div class="text-dark w-25px align-items">
                                                                    <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">PTA</div>
                                                                </div>

                                                                <div class="ps-2 text-dark fs-7 w-95px fw-semibold">
                                                                    {{ $item['pta']['time'] }}
                                                                </div>
                                                            @endif
                                                            <div class="delaycode text-danger fw-semibold fs-7">
                                                                {{$item['flight_delays']}}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="notificationBadge d-flex justify-content-center align-items-center h-50px">
                                                        <div class="badge badge-success  fs-9 rounded-4">
                                                           {{$item['messages_count']}}</div>
                                                    </div>
                                                </div>
                                            </a>
                                        @endforeach
                                            <h6 align="center" style="padding-top:10px">Total Flights :
                                                {{ $total_count }}</h6>
                                        </div>
                                    </div>
                                </div>
