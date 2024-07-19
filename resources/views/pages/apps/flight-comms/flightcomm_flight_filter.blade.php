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
                <div class="timeline-item ms-0 p-0 mt-1 {{($item['messages_count'] > 0)?"leftPanelItem":""}} {{ ($item['flight_id'] == $flight_id)?'leftPanelItemActive':''}} min-h-50px pb-1">
                    <div class="departureIcon ps-3 pe-2 d-flex justify-content-center align-items-center h-50px">
                        <img class="mh-25px mw-30px"
                            src="https://dhs.avbis.aero/assets/img/icons/others/departure32.png">
                    </div>
                    <div class="timeline-desc timeline-desc-light-primary mt-1 w-350px">
                        <div class="m-0  d-flex">
                            <div class="w-70px">
                                <img src="{{ asset('storage/airline_img/' . $item['airline_picture']) }}"
                                    class="w-65px mh-30px">
                            </div>
                            <div class="two fs-7 text-dark fw-bold ps-1 w-65px">
                                {{ $item['flight_info'] }}</div>
                            <div class="two fs-7 text-dark fw-bold ps-1 w-85px">|
                                {{ $item['departure_code'] }} -
                                {{ $item['arrival_code'] }} </div>
                            <div class="one fs-8  text-dark ps-1">
                                {{ $item['aircraft_aircraft_gate'] }}</div>
                        </div>

                        <div class="one m-0 d-flex mt-1">
                            @if(in_array($item['departure_airport_id'],$h_airports))
                                <div class="text-dark w-25px align-items">
                                    <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">STD</div>
                                </div>
                                <div class="ps-2 text-dark fs-7 w-80px fw-semibold">
                                    {{ $item['std']['day_time'] }}
                                </div>
                                @php
                                    $obo_title = "";
                                    $obo_time = "";
                                @endphp
                                @if(isset($item['atd']['day_time']) and !empty($item['atd']['day_time']) and $item['atd']['day_time'] != '--')
                                    @php
                                        $obo_title  =   "ATD";
                                        $obo_time   =   $item['atd']['day_time'];
                                    @endphp
                                @elseif(isset($item['etd']['day_time']) and !empty($item['etd']['day_time']) and $item['etd']['day_time'] != '--')
                                    @php
                                        $obo_title  =   "ETD";
                                        $obo_time   =   $item['etd']['day_time'];
                                    @endphp
                                @else
                                    @php
                                        $obo_title  =   "ETD";
                                        $obo_time   =   $item['std']['day_time'];
                                    @endphp
                                @endif
                                
                                <div class="text-dark w-25px align-items">
                                    <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">{{$obo_title}}</div>
                                </div>
                                <div class="ps-2 text-dark fs-7 w-80px fw-semibold">
                                    {{ $obo_time }}
                                </div>
                            @elseif(in_array($item['arrival_airport_id'],$h_airports))
                                <div class="text-dark w-25px align-items">
                                    <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">STA</div>
                                </div>
                                <div class="ps-2 text-dark fs-7 w-80px fw-semibold">
                                    {{ $item['sta']['day_time'] }}
                                </div>

                                @php
                                    $ibo_title = "";
                                    $ibo_time = "";
                                @endphp
                                @if(isset($item['ata']['day_time']) and !empty($item['ata']['day_time']) and $item['ata']['day_time'] != '--')
                                    @php
                                        $ibo_title  =   "ATA";
                                        $ibo_time   =   $item['ata']['day_time'];
                                    @endphp
                                @elseif(isset($item['eta']['day_time']) and !empty($item['eta']['day_time']) and $item['eta']['day_time'] != '--')
                                    @php
                                        $ibo_title  =   "ETA";
                                        $ibo_time   =   $item['eta']['day_time'];
                                    @endphp
                                @else
                                    @php
                                        $ibo_title  =   "ETA";
                                        $ibo_time   =   $item['sta']['day_time'];
                                    @endphp
                                @endif

                                <div class="text-dark w-25px align-items">
                                    <div class="badge badge-primary fs-9 blueBadge darkBlueBtn">{{$ibo_title}}</div>
                                </div>
                                <div class="ps-2 text-dark fs-7 w-80px fw-semibold">
                                    {{ $ibo_time }}
                                </div>
                            @endif
                            <div class="delaycode text-danger fw-semibold fs-7 ps-4">
                                {{$item['flight_delays']}}
                            </div>
                        </div>
                    </div>
                    <div class="notificationBadge d-flex justify-content-center align-items-center h-50px">
                        @if($item['chats_count'] > 0)
                        <div class="badge badge-success  fs-9 rounded-4">
                           {{$item['chats_count']}}</div>
                        @endif
                    </div>
                </div>
            </a>
        @endforeach
            <h6 align="center" style="padding-top:10px">Total Flights :
                {{ $total_count }}</h6>
        </div>
    </div>
</div>
