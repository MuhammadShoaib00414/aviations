@php
    $aircraft_aircraft_gate = "";

    if(!empty($item->aircraftType?->icao)) {
        $aircraft_aircraft_gate .= "| "."{$item->aircraftType?->icao}";
    }

    if(!empty($item->aircraft?->name)) {
        $aircraft_aircraft_gate .= ' | '.$item->aircraft?->name;
    }

    $flight_delays = "";
    if (isset($item->flightDelays) && count($item->flightDelays) > 0) {
        if (count($item->flightDelays) > 1) {
            foreach ($item->flightDelays as $key => $delay) {
                if ($key == 0) {
                    $flight_delays .= $delay->delay_type;
                }
                $flight_delays .= '/'.$delay->delay_code;
            }
        } else {
            foreach ($item->flightDelays as $key => $delay) {
                $flight_delays .= $delay->delay_type.$delay->delay_code.'/'.$delay->delay_date.' | ';
            }
        }
    }

    $flight_delays = trim($flight_delays,' | ');
@endphp

@php
    $outbound = "";
    $outbound_html = "";
    $inbound = "";
    $inbound_html = "";

    if(in_array($item['departure_airport_id'],$h_airports)){
        $outbound = 1;
        $delayTime = "";
        $std = formatTimestamps($item->std)['day_time'];
        $atd = formatTimestamps($item->atd)['day_time'];
        $etd = formatTimestamps($item->etd)['day_time'];

        $outbound_html .= '<div class="text-dark w-28px align-items">
                    <div class="badge lightBlueBtn">STD</div>
                </div>
                <div class="ps-2 text-dark fs-7 w-80px fw-semibold">'.$std.'
                </div>';

        $obo_title = "";
        $obo_time = "";
        $obo_color = "lightBlueBtn";
        if(isset($atd) and !empty($atd) and $atd != '--'){
            $obo_title  =   "ATD";
            $obo_time   =   $atd;
            $stdC = \Carbon\Carbon::createFromTimeString(formatTimestamps($item->std)['time']);
            $atdC = \Carbon\Carbon::createFromTimeString(formatTimestamps($item->atd)['time']);
            // $oboDiffInMinutes = $stdC->diffInMinutes($atdC);
            if($atdC->greaterThan($stdC)){
                $obo_color = "redBtn";
                $delayTime = $stdC->diff($atdC)->format('%H:%I');
            } else {
                $obo_color = "greenBtn";
            }
        } elseif(isset($etd) and !empty($etd) and $etd != '--') {
            $obo_title  =   "ETD";
            $obo_time   =   $etd;
            $obo_color = "yellowBtn";
        } else {
            $obo_title  =   "ETD";
            $obo_time   =   $std;
        }

        $outbound_html .= '<div class="text-dark w-28px align-items">
            <div class="badge '.$obo_color.'">'.$obo_title.'</div>
        </div>
        <div class="ps-2 text-dark fs-7 w-80px fw-semibold">'.$obo_time.'</div>';

        $outbound_html .= '<div class="text-danger fw-semibold fs-7  align-items w-80px" style="margin-left:0.5rem">'.$flight_delays.'</div>';

        if(!empty($delayTime)){
            $outbound_html .= '<div class="text-danger fw-semibold fs-7  align-items" style="margin-left:0.5rem !important;width: 36px;">'.$delayTime.'</div>';
        }
    } elseif(in_array($item['arrival_airport_id'],$h_airports)){
        $inbound = 1;
        $delay          =   "";
        $delay_color    =   "";

        $sta = formatTimestamps($item->sta)['day_time'];
        $ata = formatTimestamps($item->ata)['day_time'];
        $eta = formatTimestamps($item->etd)['day_time'];

        $inbound_html .= '<div class="text-dark w-28px align-items">
                    <div class="badge lightBlueBtn">STA</div>
                </div>
                <div class="ps-2 text-dark fs-7 w-80px fw-semibold">'.$sta.'</div>';

        $ibo_title = "";
        $ibo_time = "";
        $ibo_color = "lightBlueBtn";
        if(isset($ata) and !empty($ata) and $ata != '--') {
            $ibo_title  =   "ATA";
            $ibo_time   =   $ata;

            $staC = \Carbon\Carbon::createFromTimeString(formatTimestamps($item->sta)['time']);
            $ataC = \Carbon\Carbon::createFromTimeString(formatTimestamps($item->ata)['time']);
            $delay = $staC->diff($ataC)->format('%H:%I');
            // $delay = $staC->diffInMinutes($ataC);
            // $delay = $delay->format('%H:%I');
            if ($ataC->greaterThan($staC)) {
                $delay_color = "text-danger";
                $delay = 'LIB - '.$delay;
                $ibo_color = "redBtn";
            } else {
                $delay = 'EIB - '.$delay;
                $delay_color = "text-success";
                $ibo_color = "greenBtn";
            }
        } elseif(isset($eta) and !empty($eta) and $eta != '--') {
            $ibo_title  =   "ETA";
            $ibo_time   =   $eta;

            $staC = \Carbon\Carbon::createFromTimeString(formatTimestamps($item->sta)['time']);
            $etaC = \Carbon\Carbon::createFromTimeString(formatTimestamps($item->eta)['time']);
            $delay = $staC->diff($etaC)->format('%H:%I');
            // $delay = $staC->diffInMinutes($etaC);
            // $delay = sprintf('%02d', abs($delay));
            if ($etaC->greaterThan($staC)) {
                $delay_color = "text-danger";
                $delay = 'LIB - '.$delay;
            } else {
                $delay = 'EIB - '.$delay;
                $delay_color = "text-success";
            }
            $ibo_color = "yellowBtn";
        } else {
            $ibo_title  =   "ETA";
            $ibo_time   =   $sta;
        }

        $inbound_html .= '<div class="text-dark w-28px align-items">
            <div class="badge '.$ibo_color.'">'.$ibo_title.'</div>
        </div>
        <div class="ps-2 text-dark fs-7 w-80px fw-semibold">'.$ibo_time.'</div>';

        if(!empty($delay)){
            $inbound_html .= '<div class="delaycode '.$delay_color.' fw-semibold fs-7 ps-4" style="padding-left:0.5rem !important">'.$delay.'</div>';
        }
    }
@endphp

<a href="javascript:void(0);" onClick="hit_me({{ $item->id }})" id="{{ $item->id }}">
    <div class="timeline-item {{ $item->messages_count > 0 ? 'leftPanelItem' : '' }} min-h-45px pb-1">
       
        <div class="departureIcon ps-3 pe-2 d-flex justify-content-center align-items-center h-45px">
            @if($outbound)
                <img class="mh-25px mw-30px" src="{{ asset('assets/images/icon/outbound.png') }}">
            @else
                <img class="mh-25px mw-30px" src="{{ asset('assets/images/icon/inbound.png') }}">
            @endif
        </div>
 

        <div class="timeline-desc timeline-desc-light-primary mt-1 w-350px">
            <div class="m-0 d-flex">
                <div class="w-70px">
                    <img src="{{ asset('storage/airline_img/' . $item->airline->picture) }}" class="w-65px mh-21px">
                </div>
                <div class="two fs-7 text-dark fw-bold ps-1 w-65px inline-flex">{{ $item->flight_info }}</div>
                <div class="two fs-7 text-dark fw-bold ps-1 w-85px inline-flex">| {{ $item->departureAirport->iata_code ?? '' }} - {{ $item->arrivalAirport->iata_code ?? '' }} </div>
                <div class="one fs-8 text-dark ps-1 inline-flex">{{ $aircraft_aircraft_gate }}</div>
            </div>
            
            <div class="m-0 d-flex">
                {!! $outbound_html !!}
            
                {!! $inbound_html !!}
            
            </div>
        </div>

        <div class="notificationBadge d-flex justify-content-center align-items-center h-50px">
            @if($item->chats_count > 0)
            <div class="badge badge-success fs-9 rounded-4">{{ $item->chats_count }}</div>
            @endif
        </div>
    </div>
</a>
