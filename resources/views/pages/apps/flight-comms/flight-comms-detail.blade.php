@php
    $time_label = '';
    $date_time = '';
    $time_label_color = 'lightBlueBtn';

    if (in_array($flight_details['departure_airport_id'], $h_airports)) {
        $std =
            (isset($flight_details['flight']['std']['day_time']) and
            !empty($flight_details['flight']['std']['day_time']) and
            $flight_details['flight']['std']['day_time'] != '--')
                ? $flight_details['flight']['std']['day_time']
                : '';

        $etd =
            (isset($flight_details['flight']['etd']['day_time']) and
            !empty($flight_details['flight']['etd']['day_time']) and
            $flight_details['flight']['etd']['day_time'] != '--')
                ? $flight_details['flight']['etd']['day_time']
                : '';

        $atd =
            (isset($flight_details['flight']['atd']['day_time']) and
            !empty($flight_details['flight']['atd']['day_time']) and
            $flight_details['flight']['atd']['day_time'] != '--')
                ? $flight_details['flight']['atd']['day_time']
                : '';

        if (isset($atd) and !empty($atd)) {
            $time_label = 'ATD';
            $date_time = $atd;
            if (isset($std) and !empty($std) && $std != '--') {
                $stdC = \Carbon\Carbon::createFromTimeString($flight_details['flight']['std']['time']);
                $atdC = \Carbon\Carbon::createFromTimeString($flight_details['flight']['atd']['time']);
                if ($atdC->greaterThan($stdC)) {
                    $time_label_color = 'redBtn';
                    $delayTime = $stdC->diff($atdC)->format('%H:%I');
                    $delay_color = 'text-danger';
                } elseif ($atdC->lessThan($stdC)) {
                    $delay_color = 'text-success';
                    $time_label_color = 'greenBtn';
                    $delayTime = $stdC->diff($atdC)->format('%H:%I');
                } else {
                    $time_label_color = 'greenBtn';
                }
            }
        } elseif (isset($etd) and !empty($etd) and $etd != '--') {
            $time_label = 'ETD';
            $date_time = $etd;
            $time_label_color = 'yellowBtn';
        } elseif (isset($std) and !empty($std) && $std != '--') {
            $time_label = 'STD';
            $date_time = $std;
        }
    } elseif (in_array($flight_details['arrival_airport_id'], $h_airports)) {
        $sta =
            (isset($flight_details['flight']['sta']['day_time']) and
            !empty($flight_details['flight']['sta']['day_time']) and
            $flight_details['flight']['sta']['day_time'] != '--')
                ? $flight_details['flight']['sta']['day_time']
                : '';

        $eta =
            (isset($flight_details['flight']['eta']['day_time']) and
            !empty($flight_details['flight']['eta']['day_time']) and
            $flight_details['flight']['eta']['day_time'] != '--')
                ? $flight_details['flight']['eta']['day_time']
                : '';

        $ata =
            (isset($flight_details['flight']['ata']['day_time']) and
            !empty($flight_details['flight']['ata']['day_time']) and
            $flight_details['flight']['ata']['day_time'] != '--')
                ? $flight_details['flight']['ata']['day_time']
                : '';

        if (isset($ata) && !empty($ata)) {
            $time_label = 'ATA';
            $date_time = $ata;
            if (isset($sta) && !empty($sta) && $sta != '--') {
                $staC = \Carbon\Carbon::createFromTimeString($flight_details['flight']['sta']['time']);
                $ataC = \Carbon\Carbon::createFromTimeString($flight_details['flight']['ata']['time']);
                $delay = $staC->diff($ataC)->format('%H:%I');
                if ($ataC->greaterThan($staC)) {
                    $delay = 'LIB - ' . $delay;

                    $time_label_color = 'redBtn';
                    $delay_color = 'text-danger';
                } else {
                    if ($delay != '00:00') {
                        $delay = 'EIB - ' . $delay;
                        $delay_color = 'text-success';
                    } else {
                        $delay = '';
                    }
                    $time_label_color = 'greenBtn';
                }
            }
        } elseif (isset($eta) && !empty($eta)) {
            $time_label = 'ETA';
            $date_time = $eta;
            $time_label_color = 'yellowBtn';
            if (isset($sta) && !empty($sta) && $sta != '--') {
                $staC = \Carbon\Carbon::createFromTimeString($flight_details['flight']['sta']['time']);
                $etaC = \Carbon\Carbon::createFromTimeString($flight_details['flight']['eta']['time']);
                $delay = $staC->diff($etaC)->format('%H:%I');
                if ($etaC->greaterThan($staC)) {
                    $delay_color = 'text-danger';
                    $delay = 'LIB - ' . $delay;
                } else {
                    if ($delay != '00:00') {
                        $delay = 'EIB - ' . $delay;
                        $delay_color = 'text-success';
                    } else {
                        $delay = '';
                    }
                }
            }
        } elseif (isset($sta) && !empty($sta) && $sta != '--') {
            $time_label = 'ETA';
            $date_time = $sta;
        }
    }
@endphp
<div class="card" id="kt_chat_messenger">
    <div class="card-header p-2 pb-0" id="kt_chat_messenger_header">
        <div class="row w-100 inline-flex">
            <div class="col-lg-9 ps-5">
                <div>
                    <a class="rightPanelAirlineNo fweight500 fs-2 mt-3" target="_blank"
                        href="#">{{ $flight_details['flight']['flight_info'] }} |
                        {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}</a>
                    <a class="gatePost ps-3">GATE: {{ $flight_details['flight']['gate'] }} | POS:
                        {{ $flight_details['flight']['pos'] }}</a>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="d-flex justify-content-end mt-2">
                    @if (!empty($inbound_pairing_flight))
                        <a href="{{ url('/flight-comms?date=' . \Carbon\Carbon::parse($inbound_pairing_flight->scheduled_departure_time)->format('d-M-Y') . '&flight_id=' . $inbound_pairing_flight->flight_id . '&tab=arrival') }}"
                            class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 text-light deleteBtn   btn-active-danger btn-active-color-white">I/B
                            FLT
                            {{ $inbound_pairing_flight->flight_info }}</a>
                    @elseif(!empty($outbound_pairing_flight))
                        <a href="{{ url('/flight-comms?date=' . \Carbon\Carbon::parse($outbound_pairing_flight->scheduled_departure_time)->format('d-M-Y') . '&flight_id=' . $outbound_pairing_flight->flight_id . '&tab=departure') }}"
                            class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 text-light deleteBtn   btn-active-danger btn-active-color-white">O/B
                            FLT
                            {{ $outbound_pairing_flight->flight_info }}</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="row w-100">
            <div class="col-lg-12 ps-5">
                <div class="text-dark inline-flex -5fs">
                    <div class="badge {{ $time_label_color }}" style="font-size:12px!important">{{ $time_label }}
                    </div>
                    <span style="margin-left: 10px;"> {{ $date_time }}</span>
                    <span style="margin-left: 10px;color:#11769e !important">{!! $flight_details['flight_comms_second_row'] !!}</span>

                    {{-- &nbsp;|&nbsp;<span>{{$flight_details['aircraft']['name']}}</span>

                    @if ($flight_details['flight']['capacity_j'] == null)
                        &nbsp;|&nbsp;<span>C{{ $flight_details['flight']['capacity_c'] }}</span>
                    @else
                        &nbsp;|&nbsp;<span>C{{ $flight_details['flight']['capacity_j'] }}</span>
                    @endif

                    @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                        &nbsp;|&nbsp;<span>Y{{ $flight_details['flight']['capacity_y'] }}</span>
                    @else
                        @if ($flight_details['flight']['capacity_m'] == null)
                            &nbsp;|&nbsp;<span>Y{{ $flight_details['flight']['capacity_y'] }}</span>
                        @else
                            &nbsp;|&nbsp;<span>Y{{ $flight_details['flight']['capacity_m'] }}</span>
                        @endif
                    @endif
                    --}}
                </div>
            </div>
        </div>

        <ul class="nav nav-tabs nav-line-tabs mt-4 fs-6" role="tablist">
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link active " data-bs-toggle="tab" href="#kt_tab_pane_0" aria-selected="true"
                    role="tab">Chat</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_1" aria-selected="false" role="tab"
                    tabindex="-1">TRC</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_2" aria-selected="false" role="tab"
                    tabindex="-1">CKIN</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_3" aria-selected="false" role="tab"
                    tabindex="-1">ARR</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" id="loadFlightCommsPic" href="#kt_tab_pane_4"
                    aria-selected="false" role="tab" tabindex="-1">PIC</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'MVT') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_5" aria-selected="false" role="tab"
                    tabindex="-1">MVT</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'LDM') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_6" aria-selected="false" tabindex="-1"
                    role="tab">LDM</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'LIR') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_7" aria-selected="false" tabindex="-1"
                    role="tab">LIR</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'LDS') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_8" aria-selected="false" tabindex="-1"
                    role="tab">LDS</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'NOCTOC') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_9" aria-selected="false" tabindex="-1"
                    role="tab">NOTOC</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'CPM') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_10" aria-selected="false"
                    role="tab" tabindex="-1">CPM</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, ['PAL', 'CAL']) !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_11" aria-selected="false"
                    tabindex="-1" role="tab">PAL/CAL</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'PSM') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_12" aria-selected="false"
                    tabindex="-1" role="tab">PSM</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'PTM') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_13" aria-selected="false"
                    tabindex="-1" role="tab">PTM</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'SOD') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_14" aria-selected="false"
                    tabindex="-1" role="tab">SOD</a>
            </li>

        </ul>
    </div>
    <div class="tab-content">
        <div class="chat tab-pane active show" id="kt_tab_pane_0">
            <div class="card-body" id="kt_chat_messenger_body">
                <div class="scroll-y h-480px chat_body" data-kt-element="messages" data-kt-scroll="true"
                    data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                    data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_app_toolbar, #kt_toolbar, #kt_footer, #kt_app_footer, #kt_chat_messenger_header, #kt_chat_messenger_footer"
                    data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_messenger_body"
                    data-kt-scroll-offset="5px">

                    <div class="container">
                        <div class="content container-fluid bootstrap snippets bootdey">
                            <div class="row row-broken">

                                <div class="col-sm-12 col-xs-12 chat" tabindex="5001">
                                    <div class=" decor-default">
                                        <div class="chat-body" id="chat-body">

                                            {{-- @foreach ($chat_flight as $sub)
                                            @if ($sub->sender_id == '1')

                                            <div class="answer right float-end">
                                                <div class="avatar h-40px w-40px">
                                                    <img src="https://bootdey.com/img/Content/avatar/avatar2.png"
                                                        class="rounded-circle" alt="User name">
                                                    <div class="status offline"></div>
                                                </div>
                                                <div class="text text-dark ">
                                                    <div class="name text-end">Alexander Herthic - FRA
                                                    </div>
                                                    {{$sub->message}}
                                                    <div class="time text-end">07 NOV, 2023 22:00</div>
                                                </div>
                                            </div>
                                            @else
                                            <div>
                                                <div class="answer left text-start float-start">
                                                    <div class="avatar h-40px w-40px">
                                                        <img src="https://bootdey.com/img/Content/avatar/avatar1.png"
                                                            class="rounded-circle" alt="User name">
                                                        <div class="status online"></div>
                                                    </div>
                                                    <div class="text text-dark">
                                                        <div class="name">Alexander Herthic - HAM</div>
                                                        {{$sub->message}}
                                                        <div class="time">07 NOV, 2023 22:00</div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                            @endforeach --}}




                                        </div>

                                        {{-- <div class="appendme ">
                                            <div id="appendTemplate" style="display: none">
                                                <div class="answer right float-end ">
                                                    <div class="avatar h-40px w-40px">
                                                        <img src="https://bootdey.com/img/Content/avatar/avatar2.png"
                                                            class="rounded-circle" alt="User name">
                                                        <div class="status offline"></div>
                                                    </div>
                                                    <div class="text text-dark check">
                                                        <div class="name text-end">Alexander Herthic - FRA
                                                        </div>
                                                        <div id="chat_message_show"></div>
                                                        <div class="time text-end">07 NOV, 2023 22:00</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> --}}
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer pt-4c pb-0" id="kt_chat_messenger_footer">
                <div class="d-flex justify-content-around align-items-center">

                    <div class="d-flex align-items-center">
                        <button class="w-125px submitButton" onclick="toggleTabButton()" type="button"
                            data-kt-element="send">Update Info</button>
                        <button type="button" class="bg-transparent border-0 btn-icon btn-active-light-primary me-1"
                            data-bs-toggle="modal" data-bs-target="#attchmentModal">
                            <i
                                class="ki-duotone ki-paper-clip fs-3 clip BlueBg text-light rounded-circle p-2 fs-6"></i>
                        </button>
                    </div>
                    <input type="hidden" id="c_flight_id" name="flight_id"
                        value="{{ $flight_details['flight']['id'] }}">
                    <textarea class="input rounded mb-2 " rows="3" data-kt-element="input" placeholder="Type Your Message Here"
                        id="chat_message"></textarea>
                    <button class="submitButton sendMsgBtn w-80px px-2" onclick="chat()">Send</button>
                </div>
            </div>
            {{-- Bottom Tab --}}

            <div id="toggleTab" style="display:none;" class="scroll-y" style="height:280px;">
                <div
                    class="row d-flex align-items-center px-0 flightCommsLowerTab text-dark fw-bold border-0 m-2 my-0 rounded pb-0">
                    <div class="col-lg-10 col-md-12 col-sm-6 px-0">
                        <div class="d-flex align-items-center mt-2">
                            <ul class="nav nav-tabs nav-line-tabs mt-0" role="tablist">
                                <li class="nav-item-inner" role="presentation">
                                    <a role="tab" aria-selected="false" href="#trc" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active"
                                        tabindex="-1">TRC</a>
                                </li>
                                <li class="nav-item-inner" role="presentation">
                                    <a role="tab" aria-selected="false" href="#chkin" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                        tabindex="-1">CHECK
                                        IN</a>
                                </li>
                                <li class="nav-item-inner" role="presentation">
                                    <a role="tab" aria-selected="false" href="#ssr" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                        tabindex="-1">SSR</a>
                                </li>
                                <li class="nav-item-inner" role="presentation">
                                    <a role="tab" aria-selected="true" href="#arr" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                        tabindex="-1">ARR</a>
                                </li>
                                <li class="nav-item-inner" role="presentation">
                                    <a role="tab" aria-selected="false" href="#pts" data-bs-toggle="tab"
                                        id="ptsTab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                        tabindex="-1">PTS</a>
                                </li>
                                <li class="nav-item-inner" role="presentation">
                                    <a role="tab" aria-selected="false" href="#dsr" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                        tabindex="-1">DSR</a>
                                </li>
                                <li class="nav-item-inner" role="presentation">
                                    <a role="tab" aria-selected="false" href="#fhr" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                        id="fhrTab" tabindex="-1">FHR</a>
                                </li>
                                <li class="nav-item-inner" role="presentation">
                                    <a role="tab" aria-selected="false" href="#staff" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                        tabindex="-1" id="staffTab">STAFF</a>
                                </li>
                                <li class="nav-item-inner" role="presentation">
                                    <a role="tab" aria-selected="false" href="#occ" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                        tabindex="-1">OCC</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 pe-0">
                        <div class="d-flex  float-end">
                            <button id="chatSaveChangesTop" onclick="trc_save()"
                                class="submitButton saveChangesBtn saveChangesBtn submitButton-green w-100px">Save
                                Changes</button>
                        </div>
                    </div>
                </div>
                <div class="tab-content p-3 pt-2 scroll-y">
                    {{-- CODE FOR TOTAL ONBOARD --}}
                    @php
                        $total_value = 0;
                        $total_bags = 0;
                        if (
                            !empty($flight_details['flight']['sector_ldm']) &&
                            $flight_details['flight']['sector_ldm'] != '-'
                        ) {
                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                $total_value += is_numeric($item['pax_a_actual']) ? $item['pax_a_actual'] : 0;
                                $total_value += is_numeric($item['pax_c_actual']) ? $item['pax_c_actual'] : 0;
                                $total_value += is_numeric($item['pax_w_actual']) ? $item['pax_w_actual'] : 0;
                                $total_value += is_numeric($item['pax_y_actual']) ? $item['pax_y_actual'] : 0;
                                $total_bags += is_numeric($item['baggage_pcs']) ? $item['baggage_pcs'] : 0;
                            }
                        }
                        $total_value += is_numeric($flight_details['flight']['pax_a_actual'])
                            ? $flight_details['flight']['pax_a_actual']
                            : 0;
                        $total_value += is_numeric($flight_details['flight']['pax_c_actual'])
                            ? $flight_details['flight']['pax_c_actual']
                            : 0;
                        $total_value += is_numeric($flight_details['flight']['pax_w_actual'])
                            ? $flight_details['flight']['pax_w_actual']
                            : 0;
                        $total_value += is_numeric($flight_details['flight']['pax_y_actual'])
                            ? $flight_details['flight']['pax_y_actual']
                            : 0;
                        $total_bags += is_numeric($flight_details['flight']['baggage_pcs'])
                            ? $flight_details['flight']['baggage_pcs']
                            : 0;

                        $total_value_inf = 0;
                        if (
                            !empty($flight_details['flight']['sector_ldm']) &&
                            $flight_details['flight']['sector_ldm'] != '-'
                        ) {
                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                $total_value_inf += is_numeric($item['pax_inf_actual']) ? $item['pax_inf_actual'] : 0;
                            }
                        }
                        $total_value_inf += is_numeric($flight_details['flight']['pax_inf_actual'])
                            ? $flight_details['flight']['pax_inf_actual']
                            : 0;
                    @endphp
                    {{-- CODE FOR TOTAL ONBOARD --}}


                    {{-- TRC Begin --}}
                    @include('pages.apps.flight-comms.partials.trc_bottom')
                    {{-- TRC End --}}

                    {{-- Check In Botton  start --}}
                    @include('pages.apps.flight-comms.partials.check_in_bottom')
                    {{-- Check In Botton  end  --}}

                    {{-- SSR Begin --}}
                    @include('pages.apps.flight-comms.partials.srs_bottom')
                    {{-- SSR Begin --}}

                    {{-- Arr Begin --}}
                    @include('pages.apps.flight-comms.partials.arr_bottom')
                    {{-- End Begin --}}

                    {{-- PTS Start --}}
                    <div class="tab-pane fade bg-color-white editable_div" id="pts" role="tabpanel">
                        <div id="ptsForm"></div>
                    </div>
                    {{--                    @include('pages.apps.flight-comms.partials.pts_bottom') --}}
                    {{-- PTS End --}}

                    {{-- DSR Begin --}}
                    @include('pages.apps.flight-comms.partials.dsr_bottom')
                    {{-- DSR Eend --}}

                    {{-- FHR Begin --}}
                    <div class="tab-pane fade bg-color-white editable_div" id="fhr" role="tabpanel">
                        <div id="fhrForm"></div>
                    </div>
                    {{--
                    @include('pages.apps.flight-comms.partials.fhr_bottom')
                    --}}
                    {{-- FHR End --}}

                    {{-- STAFF Begin --}}
                    {{--                    @include('pages.apps.flight-comms.partials.staff_bottom') --}}
                    {{-- STAFF End --}}

                    {{-- OCC Begin --}}
                    @include('pages.apps.flight-comms.partials.occ_bottom')
                    {{-- OCC End --}}

                </div>

            </div>
        </div>

        <div class="upperTrc tab-pane px-2" id="kt_tab_pane_1">
            <div class="d-flex flex-stack m-3">
                <div class="w-100 align-items-center ms-2">
                    <div class="row">
                        <div class="col ps-0">
                            <label class="ps-2 fs-8">Flight No</label>
                            <div class="greysmallFeild fs-8 text-start border-0 ps-2 w-100 h-20px">
                                {{ $flight_details['flight']['flight_info'] }}
                            </div>
                        </div>
                        <div class="col">
                            <label class="ps-2 fs-8">Callsign</label>
                            <div class="greysmallFeild fs-8 text-start border-0 ps-2 w-100 h-20px"></div>
                        </div>
                        <div class="col">
                            <label class="ps-2 fs-8">Date</label>
                            <div class="greysmallFeild fs-8 text-start border-0 ps-2">
                                {{ $flight_details['scheduled_departure_date'] ?? '' }}</div>
                        </div>
                        <div class="col">
                            <label class="ps-2 fs-8">A/C Type</label>
                            <div class="greysmallFeild fs-8 text-start border-0 ps-2 w-100 h-20px">
                                {{ $flight_details['aircraft']['aircraftType']['icao'] }}
                            </div>
                        </div>
                        <div class="col">
                            <label class="ps-2 fs-8">A/C REGN</label>
                            <div class="greysmallFeild fs-8 text-start border-0 ps-2 w-100 h-20px">
                                {{ $flight_details['aircraft']['aircraftType']['iata'] }}
                            </div>
                        </div>

                        <div class="col">
                            <label class="ps-2 fs-8">Gate</label>
                            <div class="greysmallFeild fs-8 text-start border-0 ps-2">
                                {{ $flight_details['flight']['trcs']['gate_trc'] }}</div>
                        </div>
                        <div class="col">
                            <label class="ps-2 fs-8">Stand</label>
                            <div class="greysmallFeild fs-8 text-start border-0 ps-2">
                                {{ $flight_details['flight']['pos'] }}</div>
                        </div>
                        <div class="col">
                            <label class="ps-2 fs-8">Baggage Belt</label>
                            <div class="greysmallFeild fs-8 text-start border-0 ps-2"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 col-sm-6 mt-3">
                    <div class="tables-structure tabLowerTrc1 min-h-95px ms-2 my-0 me-0">
                        <div class="mt-n6 ps-2 bg-white w-75px"> TRC INFO</div>

                        <table class="tabLowerTrc2 float-start w-100 ps-5">

                            <tbody>
                                <tr class="h-lg-30px">
                                    <td class=" text-start border-0 fs-8 fw-bold ps-2 w-125px">
                                        TRC:</td>
                                    <td class="tabLowerTrc4trc">
                                        <div
                                            class="input-field tabLowerTrc5 fs-8 h-20px w-100 border-0  text-start ps-1 pt-0">
                                            {{ $flight_details['flight']['trcs']['name'] }}</div>
                                    </td>
                                    <td class=" text-start border-0 fs-8 fw-bold ps-2 w-125px">
                                        Mobile No:</td>
                                    <td class="tabLowerTrc4trc">
                                        <div
                                            class="input-field tabLowerTrc5 fs-8 h-20px w-100 border-0  text-start ps-1 pt-0">
                                            {{ $flight_details['flight']['trcs']['name'] }}</div>
                                    </td>
                                </tr>

                                <tr class="h-lg-25px">
                                    <td class=" text-start fs-8 fw-bold border-0 ps-2 w-125px align-top">
                                        TRC RMKS:</td>
                                    <td colspan="4" class="tabLowerTrc4trc">
                                        <div
                                            class="input-field tabLowerTrc5 w-100 fs-8 h-20px border-0 text-start ps-1 min-h-50px pt-0">
                                            {{ $flight_details['flight']['trcs']['remarks'] }}</div>
                                    </td>

                                </tr>
                                {{-- <tr>
                    </tr> --}}
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mt-3">
                    <div class="tables-structure tabLowerTrc1 min-h-95px ms-2 my-0 me-0">
                        <div class="mt-n6 ps-2 bg-white w-50px"> F.O.D</div>
                        <table class="tabLowerTrc2 float-start w-100 ps-5">

                            <tbody>
                                <tr>
                                    <td class="fs-8 text-dark ps-2 h-25px">Before Arrival:</td>
                                    <td class="border-0 text-center">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fs-8 text-dark ps-2 h-25px">Before Departure:</td>
                                    </td>
                                    <td class="border-0 text-center">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fs-8 text-dark ps-2 h-25px">After Departure:</td>
                                    </td>
                                    <td class="border-0 text-center">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            <div class="row">
                <div class="col-lg-8 col-sm-6 mt-3">

                    <div class="tables-structure tabLowerTrc1 min-h-100px ms-2 me-0">
                        <div class="mt-n6 ps-2 bg-white w-70px">A/C Data</div>
                        <table class="table mb-0">
                            <tbody>
                                <tr>
                                    <td class="fs-8 text-start ps-2">CREW:</td>
                                    <td
                                        class="fs-8 text-center w-60px border-bottom border-white border-4 greysmallFeild">
                                        {{ $flight_details['flight']['trcs']['crew'] }}
                                    </td>
                                    <td class="fs-8 text-start ps-2">PANTRY:</td>
                                    <td
                                        class="fs-8 text-center w-60px border-bottom border-white border-4 greysmallFeild">
                                        {{ $flight_details['flight']['trcs']['pantry'] }}
                                    </td>

                                    <td class="fs-8 text-start ps-2">UPLIFTED:</td>
                                    <td colspan="3"
                                        class="fs-8 text-center w-60px border-bottom border-white border-4 greysmallFeild">
                                        {{ $flight_details['flight']['trcs']['uplifted'] }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fs-8 text-start ps-2">DOW:</td>
                                    <td
                                        class="fs-8 text-center w-60px border-bottom border-white border-4 greysmallFeild">
                                        {{ $flight_details['flight']['trcs']['dow'] }}
                                    </td>
                                    <td class="fs-8 text-start ps-2">DOI:</td>
                                    <td
                                        class="fs-8 text-center w-60px border-bottom border-white border-4 greysmallFeild">
                                        {{ $flight_details['flight']['trcs']['doi_trc'] }}
                                    </td>
                                    <td class="fs-8 text-start ps-2">MTOW:</td>
                                    <td
                                        class="fs-8 text-center w-60px border-bottom border-white border-4 greysmallFeild">
                                        {{ $flight_details['flight']['trcs']['mtow'] }}
                                    </td>
                                    <td class="fs-8 text-start ps-2">RTOW:</td>
                                    <td
                                        class="fs-8 text-center w-60px border-bottom border-white border-4 greysmallFeild">
                                        {{ $flight_details['flight']['trcs']['rtow'] }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fs-8 text-start ps-2">Captain:</td>
                                    <td colspan="7" class="fs-8 border-top border-white border-4 greysmallFeild">
                                        {{ $flight_details['flight']['trcs']['captain'] }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="tables-structure tabLowerTrc1 min-h-70px ms-2 me-0 mt-3">
                        <div class="mt-n6 ps-2 bg-white w-70px">Fuel Data</div>
                        <table class="table mb-0">
                            <tbody>
                                <tr>
                                    <td style="width:16.66%" class="fs-8 text-start ps-2">TAXI+APU</td>
                                    <td style="width:16.66%"
                                        class="fs-8 text-center w-60px text-center w-60px border-bottom border-white border-4 greysmallFeild">
                                        {{ $flight_details['flight']['trcs']['taxi'] }}
                                    </td>
                                    <td style="width:16.66%" class="fs-8 text-start ps-2">BLOCK</td>
                                    <td style="width:16.66%"
                                        class="fs-8 text-center w-60px text-center w-60px border-bottom border-white border-4 greysmallFeild">
                                        {{ $flight_details['flight']['trcs']['block'] }}
                                    </td>
                                    <td style="width:16.66%" class="fs-8 text-start ps-2">TRIP</td>
                                    <td style="width:16.66%"
                                        class="fs-8 text-center w-60px text-center w-60px border-bottom border-white border-4 greysmallFeild">
                                        {{ $flight_details['flight']['trcs']['trip'] }}
                                    </td>

                                </tr>
                                <tr>

                                    <td style="width:16.66%" class="fs-8 text-start ps-2">TAKE OFF</td>
                                    <td style="width:16.66%"
                                        class="fs-8 text-center w-60px text-center w-60px border-bottom border-white border-4 greysmallFeild">
                                        {{ $flight_details['flight']['trcs']['take_off'] }}
                                    </td>
                                    <td style="width:16.66%" class="fs-8 text-start ps-2">ALTN</td>
                                    <td style="width:16.66%"
                                        class="fs-8 text-center w-60px text-center w-60px border-bottom border-white border-4 greysmallFeild">
                                        {{ $flight_details['flight']['trcs']['altn'] }}
                                    </td>
                                    <td style="width:16.66%" class="fs-8 text-start ps-2">EET</td>
                                    <td style="width:16.66%"
                                        class="fs-8 text-center w-60px text-center w-60px border-bottom border-white border-4 greysmallFeild">
                                        {{ $flight_details['flight']['trcs']['eet'] }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mt-3">
                    <div class="tables-structure tabLowerTrc1 min-h-70px ms-2 me-0">
                        <div class="mt-n6 ps-2 bg-white w-125px">TOTAL ONBOARD</div>
                        <table class="w-100 border-0">
                            <tbody>
                                <tr>
                                    <td class="text-danger fw-bold py-20 fs-2 border-0 w-100 px-5">
                                        123+4 INF + 1 J/S</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="upperCkin tab-pane px-2" id="kt_tab_pane_2">
            <div class="d-flex flex-stack m-3">
                <div class="w-100 align-items-center ms-2">
                    <div class="row">
                        <div class="col ps-0">
                            <label class="ps-2 fs-8">Flight No</label>
                            <div class="greysmallFeild fs-8 text-start border-0 ps-2 w-100 h-20px">
                                {{ $flight_details['flight']['flight_info'] }}
                            </div>
                        </div>
                        <div class="col">
                            <label class="ps-2 fs-8">Callsign</label>
                            <div class="greysmallFeild fs-8 text-start border-0 ps-2 w-100 h-20px"></div>
                        </div>
                        <div class="col">
                            <label class="ps-2 fs-8">Date</label>
                            <div class="greysmallFeild fs-8 text-start border-0 ps-2">
                                {{ $flight_details['scheduled_departure_date'] ?? '' }}</div>
                        </div>
                        <div class="col">
                            <label class="ps-2 fs-8">A/C Type</label>
                            <div class="greysmallFeild fs-8 text-start border-0 ps-2 w-100 h-20px">
                                {{ $flight_details['aircraft']['aircraftType']['icao'] }}
                            </div>
                        </div>
                        <div class="col">
                            <label class="ps-2 fs-8">A/C REGN</label>
                            <div class="greysmallFeild fs-8 text-start border-0 ps-2 w-100 h-20px">
                                {{ $flight_details['aircraft']['aircraftType']['iata'] }}
                            </div>
                        </div>

                        <div class="col">
                            <label class="ps-2 fs-8">Gate</label>
                            <div class="greysmallFeild fs-8 text-start border-0 ps-2">
                                {{ $flight_details['flight']['trcs']['gate_trc'] }}</div>
                        </div>
                        <div class="col">
                            <label class="ps-2 fs-8">Stand</label>
                            <div class="greysmallFeild fs-8 text-start border-0 ps-2">
                                {{ $flight_details['flight']['pos'] }}</div>
                        </div>
                        <div class="col">
                            <label class="ps-2 fs-8">Baggage Belt</label>
                            <div class="greysmallFeild fs-8 text-start border-0 ps-2"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-sm-6 mt-3">
                        <div class="tables-structure tabLowerTrc1 min-h-95px ms-2 my-0 me-0 ps-0">
                            <div class="mt-n6 ps-2 bg-white fs-7 w-75px">CKIN INFO</div>
                            <div class="row w-100 ms-1 mt-2">
                                {{-- <div class="col d-flex p-0">
                                    <label class="fs-8 fw-bold">CFG</label>
                                    <div class=" d-flex">
                                        <div class="fs-8 w-50px h-20px border-0 ms-1 ps-1">
                                            {{ $flight_details['flight']['capacity_f'] ?? '0' }}
                                        </div>
                                        <div class="fs-8 w-50px h-20px border-0 ms-1 ps-1">
                                            @if ($flight_details['flight']['capacity_j'] == null)
                                                {{ $flight_details['flight']['capacity_c'] ?? '-' }}
                                            @else
                                                {{ $flight_details['flight']['capacity_j'] ?? '-' }}
                                            @endif

                                        </div>
                                        <div class="fs-8 w-50px h-20px border-0 ms-1 ps-1">
                                            @if ($flight_details['flight']['capacity_s'] == null)
                                                {{ $flight_details['flight']['capacity_w'] ?? '-' }}
                                            @else
                                                {{ $flight_details['flight']['capacity_s'] ?? '-' }}
                                            @endif

                                        </div>
                                        <div class="fs-8 w-50px h-20px border-0 ms-1 ps-1">
                                            @if ($flight_details['flight']['capacity_y'] == null)
                                                {{ $flight_details['flight']['capacity_m'] ?? '-' }}
                                            @else
                                                {{ $flight_details['flight']['capacity_y'] ?? '-' }}
                                            @endif
                                        </div>
                                    </div>
                                </div> --}}
                                <div class="col-lg-6 col-sm-6 d-flex px-1 justify-content-between">
                                    <label class="fs-9 w-115px">CKIN DESK No.</label>
                                    <div class="input-field  border-bottom border-white border-4 greysmallFeild w-60px fs-8 h-20px border-0">
                                        {{ !empty($lastCkin) ? $lastCkin->desk_no : '' }}
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 d-flex px-1 justify-content-between">
                                    <label class="fs-9 w-150px">No OF CKIN DESK USED</label>
                                    <div class="input-field w-70px fs-8 border-bottom border-white border-4 greysmallFeild w-100pxsmall ps-3 h-20px">
                                        {{ !empty($lastCkin) ? $lastCkin->desk_used : '' }}
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 d-flex px-1 justify-content-between">
                                    <label class="fs-9 w-150px">ALL MATERIAL SECURED CKIN</label>
                                    <div class="input-field w-25px border-bottom border-white border-4 greysmallFeild fs-8 h-20px border-0">
                                        {{ !empty($lastCkin) ? $lastCkin->secured_at_ckin : '' }}
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 d-flex px-1 justify-content-between">
                                    <label class="fs-9 w-150px">ALL MATERIAL SECURED GATE</label>
                                    <div class="input-field w-25px border-bottom border-white border-4 greysmallFeild fs-8 h-20px border-0">
                                        {{ !empty($lastCkin) ? $lastCkin->secured_at_gate : '' }}
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 d-flex px-1 justify-content-between">
                                    <label class="fs-9 w-115px">CKIN OPENED &nbsp; &nbsp; </label>
                                    <div class="input-field border-bottom border-white border-4 greysmallFeild w-60px fs-8 h-20px border-0">
                                        {{ !empty($lastCkin) ? $lastCkin->ckin_opened : '' }}
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 d-flex px-1 justify-content-between">
                                    <label class="fs-9 w-115px">CKIN CLOSED</label>
                                    <div class="input-field border-bottom border-white border-4 greysmallFeild w-60px fs-8 h-20px border-0">
                                        {{ !empty($lastCkin) ? $lastCkin->ckin_closed : '' }}
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 d-flex px-1 justify-content-between">
                                    <label class="fs-9 w-115px">BDG GATE OPENED</label>
                                    <div class="input-field border-bottom border-white border-4 greysmallFeild w-60px fs-8 h-20px border-0">
                                        {{ !empty($lastCkin) ? $lastCkin->gate_opened : '' }}
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 d-flex px-1 justify-content-between">
                                    <label class="fs-9 w-115px">BDG STARTED</label>
                                    <div class="input-field border-bottom border-white border-4 greysmallFeild w-60px fs-8 h-20px border-0">
                                        {{ !empty($lastCkin) ? $lastCkin->bdg_started : '' }}
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 d-flex px-1 justify-content-between">
                                    <label class="fs-9 w-115px">BDG COMPLETED</label>
                                    <div class="input-field border-bottom border-white border-4 greysmallFeild w-60px fs-8 h-20px border-0">
                                        {{ !empty($lastCkin) ? $lastCkin->bdg_completed : '' }}
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 d-flex px-1 justify-content-between">
                                    <label class="fs-9 w-115px">BDG GATE CLOSED</label>
                                    <div class="input-field border-bottom border-white border-4 greysmallFeild w-60px fs-8 h-20px border-0">
                                        {{ !empty($lastCkin) ? $lastCkin->gate_opened : '' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 mt-3">
                        <div class="tables-structure tabLowerTrc1 min-h-125px ms-2 my-0 me-0">
                            <div class="mt-n6 ps-2 bg-white fs-7 w-85px">STAFF INFO</div>
                            <div class="row w-100 ms-1 mt-2">
                                <div class="col d-flex p-0">
                                    <label class="fs-9 w-100px fw-bold">CKIN STAFF</label>
                                    <div class="input-field width88 checkinUpperField fs-8 h-20px border-0 ps-4 ms-2">
                                        @php

                                            $selectedStaffIds = $lastCkin ? json_decode($lastCkin->ckin_staff, true) ?? [] : [];
                                            $selectedStaffNames = $staffs
                                                ->whereIn('id', $selectedStaffIds)
                                                ->pluck('name')
                                                ->toArray();
                                        @endphp
                                        {{ implode(', ', $selectedStaffNames) }}
                                    </div>
                                </div>
                            </div>
                            <div class="row w-100 ms-1 mt-2">
                                <div class="col d-flex p-0">
                                    <label class="fs-9 w-100px fw-bold">GATE STAFF</label>
                                    <div class="input-field width88 checkinUpperField fs-8 h-20px border-0 ps-3 ms-2">
                                        {{ !empty($lastCkin) ? $lastCkin->gate_staff : '' }}
                                    </div>
                                </div>
                            </div>
                            <div class="row w-100 ms-1 mt-2">
                                <div class="col d-flex p-0">
                                    <label class="fs-9 w-100px fw-bold w-75px">SPVR</label>
                                    <div class="input-field width88 me-1 checkinUpperField fs-8 h-20px border-0 ps-3 ms-2">
                                        {{ !empty($lastCkin) ? $lastCkin->spvr : '' }}
                                    </div>
                                </div>
                                <div class="col d-flex p-0">
                                    <label class="fs-9 w-100px fw-bold">SPVR RMKS</label>
                                    <div class="input-field width76 checkinUpperField fs-8 h-20px border-0 ps-3 ms-2">
                                        {{ !empty($lastCkin) ? $lastCkin->spvr_remark : '' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row w-100 ms-0 mt-3">
                    <div class="col-lg-4 col-sm-6 pe-2 ps-0 mt-3">
                        <div class="upperckinTable tables-structure tabLowerTrc1 min-h-65px ms-2 my-0 me-0 ps-0">
                            <div class="mt-n6 ps-2 bg-white fs-7 w-90px">BOOKED PAX</div>
                            <table class="ms-5">
                                <thead>
                                    <th class="text-center p-0">F</th>
                                    <th class="text-center p-0">C</th>
                                    <th class="text-center p-0">W</th>
                                    <th class="text-center p-0">Y</th>
                                    <th class="text-center p-0">INF</th>
                                </thead>
                                <tbody>
                                    <td class="ps-3">
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['pax_a_booked'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['pax_c_booked'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['pax_w_booked'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['pax_y_booked'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['pax_inf_booked'] ?? '-' }}
                                        </div>
                                    </td>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 pe-2 ps-0 mt-3">
                        <div class="upperckinTable tables-structure tabLowerTrc1 min-h-65px ms-2 my-0 me-0 ps-0">
                            <div class="mt-n6 ps-2 bg-white fs-7 w-90px">ACTUAL PAX</div>
                            <table class="ms-5">
                                <thead>
                                    <th class="text-center p-0">F</th>
                                    <th class="text-center p-0">C</th>
                                    <th class="text-center p-0">W</th>
                                    <th class="text-center p-0">Y</th>
                                    <th class="text-center p-0">INF</th>
                                </thead>
                                <tbody>
                                    <td class="ps-3">
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['pax_a_actual'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['pax_c_actual'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['pax_w_actual'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['pax_y_actual'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['pax_inf_actual'] ?? '-' }}
                                        </div>
                                    </td>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 pe-2 ps-0 mt-3 ">
                        <div class="upperckinTable tables-structure tabLowerTrc1 min-h-65px ms-2 my-0 me-0 ps-0">
                            <div class="mt-n6 ps-2 bg-white fs-7 w-75px">CATERING</div>
                            <table class="ms-5">
                                <thead>
                                    <th class="text-center p-0">F</th>
                                    <th class="text-center p-0">C</th>
                                    <th class="text-center p-0">W</th>
                                    <th class="text-center p-0">Y</th>
                                    <th class="text-center p-0">INF</th>
                                </thead>
                                <tbody>
                                    <td class="ps-3">
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            652
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            521
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            787
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            323
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            541
                                        </div>
                                    </td>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="row w-100 ms-0 mt-3">
                    <div class="col-lg-4 col-sm-6 pe-2 ps-0 mt-3">
                        <div class="upperckinTable tables-structure tabLowerTrc1 min-h-65px ms-2 my-0 me-0 ps-0">
                            <div class="mt-n6 ps-2 bg-white fs-7 w-70px">PAX TYPE</div>
                            <table class="ms-5">
                                <thead>
                                    <th class="text-center p-0">A</th>
                                    <th class="text-center p-0">M</th>
                                    <th class="text-center p-0">F</th>
                                    <th class="text-center p-0">C</th>
                                    <th class="text-center p-0">INF</th>
                                </thead>
                                <tbody>
                                    <td class="ps-3">
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['pax_adults_actual'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['pax_m_actual'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['pax_f_actual'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['pax_ch_actual'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['pax_inf_actual'] ?? '-' }}
                                        </div>
                                    </td>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 pe-2 ps-0 mt-3">
                        <div class="upperckinTable tables-structure tabLowerTrc1 min-h-65px ms-2 my-0 me-0 ps-0">
                            <div class="mt-n6 ps-2 bg-white fs-7 w-80px">SEAT AREA</div>
                            <table class="ms-5">
                                <thead>
                                    <th class="text-center p-0">OA</th>
                                    <th class="text-center p-0">OB</th>
                                    <th class="text-center p-0">OC</th>
                                    <th class="text-center p-0">OD</th>
                                    <th class="text-center p-0">OE</th>
                                </thead>
                                <tbody>
                                    <td class="ps-3">
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['zone_seating']['oa'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['zone_seating']['ob'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['zone_seating']['oc'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['zone_seating']['od'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            {{ $flight_details['flight']['zone_seating']['oe'] ?? '-' }}
                                        </div>
                                    </td>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 pe-2 ps-0 mt-3">
                        <div class="upperckinTable tables-structure tabLowerTrc1 min-h-65px ms-2 my-0 me-0 ps-0">
                            <div class="mt-n6 ps-2 bg-white fs-7 w-250px">
                                BAGGAGE AT CKIN &nbsp; &nbsp; BAGGAGE AT GATE
                            </div>
                            <div class="tables d-flex">
                                <table class="ms-5">
                                    <thead>
                                        <th class="text-center p-0">PCs</th>
                                        <th class="text-center p-0">WT</th>
                                    </thead>
                                    <tbody>
                                        <td class="ps-3">
                                            <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                                45
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                                236
                                            </div>
                                        </td>
                                    </tbody>
                                </table>
                                <table class=" ms-15">
                                    <thead>
                                        <th class="text-center p-0">PCs</th>
                                        <th class="text-center p-0">WT</th>
                                    </thead>
                                    <tbody>
                                        <td>
                                            <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                                78
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                                786
                                            </div>
                                        </td>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row w-100 ms-0 mt-3">
                    <div class="col-lg-8 col-sm-6 pe-2 ps-0 mt-3">
                        <div class="upperckinTable tables-structure tabLowerTrc1 min-h-65px ms-2 my-0 me-0 ps-0">
                            <div class="mt-n6 ps-2 bg-white fs-7 w-115px">
                                FLIGHT BRIEFING
                            </div>
                            <table class="w-100 border-0">
                                <tbody>
                                    <tr>
                                        <td class="p-2 border border-0">SPECIALS: &nbsp;&nbsp;&nbsp;
                                            {{ $flight_details['flight']['flight_special'] }} </td>
                                    </tr>
                                    <tr class="border border-0">
                                        <td class="p-2 border border-0">BOOKING STATUS: &nbsp;&nbsp;&nbsp;
                                            {{ $flight_details['flight']['flight_booking_status'] }}
                                        </td>
                                    </tr>
                                    <tr class="border border-0">
                                        <td class="p-2 border border-0">SCHEDULE INFO: &nbsp;&nbsp;&nbsp;
                                            {{ $flight_details['flight']['flight_schedule_info'] }} </td>
                                    </tr>
                                    <tr class="border border-0">
                                        <td class="p-2 border border-0">DOCS CHECK: &nbsp;&nbsp;&nbsp;
                                            {{ $flight_details['flight']['flight_docs_check'] }} </td>
                                    </tr>
                                    <tr class="border border-0">
                                        <td class="p-2 border border-0">RAMP (SPECIAL): &nbsp;&nbsp;&nbsp;
                                            {{ $flight_details['flight']['flight_ramp'] }}
                                        </td>
                                    </tr>
                                    <tr class="border border-0">
                                        <td class="p-2 border border-0">OTHERS: &nbsp;&nbsp;&nbsp;
                                            {{ $flight_details['flight']['flight_other'] }} </td>
                                    </tr>
                                    <tr class="border border-0">
                                        <td class="b-row pb-3 pt-0 border border-0">
                                            <button class="submitButton float-end me-2" data-bs-toggle="modal"
                                                type="button" data-bs-target="#kt_modal_scrollable_1">View
                                                More</button>
                                            <div class="modal fade" tabindex="-1" id="kt_modal_scrollable_1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header p-2">
                                                            <h5 class="modal-title ps-2">Flight
                                                                briefing</h5>
                                                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2"
                                                                data-bs-dismiss="modal">
                                                                <i class="ki-duotone ki-cross fs-2x"><span
                                                                        class="path1"></span><span
                                                                        class="path2"></span></i>
                                                            </div>
                                                        </div>

                                                        <div class="modal-body m-3 min-h-700px">
                                                            <h6>SPECIALS:</h6>
                                                            <p class="text-wrap fs-7"> ipsum dolor,
                                                                sit amet consectetur adipisicing elit.
                                                                Ea dolorem accusamus ad excepturi
                                                                explicabo voluptatum optio similique,
                                                                dolorum quos repudiandae? Ipsum maxime
                                                                provident nihil ipsa exercitationem
                                                                aspernatur quae, laborum culpa
                                                                recusandae maiores suscipit incidunt in
                                                                sit ex voluptatem enim, earum aperiam
                                                                reiciendis at. Assumenda iure modi quia
                                                                voluptatum voluptatem dolores unde
                                                                blanditiis perferendis cum atque nulla
                                                                eum mollitia, dolore vero, rem maxime,
                                                                numquam hic magnam? Debitis non fugit
                                                                eveniet excepturi culpa molestias
                                                                dolorem ipsum cum dolore rem minus
                                                                necessitatibus, distinctio maxime sed
                                                                est autem ea perspiciatis aliquam
                                                                numquam, voluptas aliquid rerum ex
                                                                corporis enim? Ipsa facere quia tempore,
                                                                mollitia libero harum sapiente odio
                                                                architecto repellendus incidunt,
                                                                perferendis sint, suscipit est
                                                                voluptates consectetur soluta aliquam
                                                                minus molestias magni temporibus
                                                                blanditiis vel. Maxime adipisci
                                                                repellendus vero fuga ipsa aliquam porro
                                                                cumque suscipit, nihil ducimus
                                                                consectetur aperiam optio officia sequi
                                                                animi et tempora unde perspiciatis
                                                                architecto hic alias at beatae ab cum.
                                                                Eaque consequuntur officiis quos id quo
                                                                tempora magni aliquid iure amet fuga
                                                                quod enim dolorum tempore, nihil, illo
                                                                fugit alias assumenda velit earum! At
                                                                quos eius dignissimos fuga, alias
                                                                blanditiis odio! Quibusdam magni sint
                                                                eos consequuntur minima ex illo pariatur
                                                                architecto odio veniam numquam facilis
                                                                mollitia, vitae illum. Vitae, maxime.
                                                                Quibusdam nesciunt modi hic similique
                                                                quaerat molestias libero magni, pariatur
                                                                consectetur nisi eos asperiores
                                                                accusamus iusto dolores assumenda.<br>
                                                            </p>
                                                            <h6>BOOKING STATUS:</h6>
                                                            <p class="text-wrap fs-7"> Velit, tempore
                                                                consequatur perferendis voluptates
                                                                tempora eveniet! Beatae, expedita facere
                                                                iure quo possimus fugiat doloremque et
                                                                ratione modi nihil sed reiciendis
                                                                sapiente labore itaque velit dolore
                                                                officiis ipsam optio commodi distinctio
                                                                necessitatibus magni? Nobis consectetur
                                                                facilis iusto aliquam qui explicabo
                                                                deleniti delectus expedita asperiores
                                                                vero? Pariatur itaque suscipit fuga
                                                                saepe quis incidunt quidem
                                                                reprehenderit. Repellendus debitis
                                                                ducimus accusamus ratione libero quas
                                                                impedit! Vero deleniti soluta, inventore
                                                                culpa omnis beatae libero dolorum veniam
                                                                adipisci voluptatum fugiat esse id
                                                                voluptates quaerat? Corrupti quos amet
                                                                corporis suscipit aut? Repellendus nam
                                                                animi, itaque quibusdam error
                                                                accusantium voluptate omnis ratione
                                                                magnam dolorum nemo maxime officiis
                                                                veniam temporibus provident! Officia
                                                                voluptate odio alias sapiente explicabo
                                                                expedita excepturi in, dolores aliquid
                                                                esse porro, provident culpa, sequi
                                                                eligendi. Laborum molestias sed omnis
                                                                id, atque molestiae in. Fuga, alias?
                                                                Perspiciatis animi saepe laborum harum
                                                                a, dolorem iste!<br></p>
                                                            <h6>SCHEDULE INFO:</h6>
                                                            <p class="text-wrap fs-7"> Nihil delectus
                                                                minima perspiciatis, debitis nostrum
                                                                aliquid. Ab libero est, porro excepturi
                                                                maiores voluptate aperiam similique
                                                                quibusdam molestiae, incidunt
                                                                perferendis veritatis nisi dignissimos
                                                                aliquam voluptatem. Facere corrupti
                                                                incidunt necessitatibus laborum quis
                                                                quidem numquam aliquid fuga optio!
                                                                Ducimus, adipisci eveniet? Eligendi
                                                                necessitatibus reprehenderit aliquid
                                                                beatae hic, officia eum tempore
                                                                veritatis. Esse, facilis soluta fugiat
                                                                voluptate libero totam architecto
                                                                pariatur illo dolorum ipsum nesciunt
                                                                recusandae doloremque rem necessitatibus
                                                                voluptatem nulla. Nulla commodi, eveniet
                                                                magnam expedita neque voluptate
                                                                recusandae id veritatis odio illum eius
                                                                corrupti tenetur veniam ratione non
                                                                error hic minima repellat doloremque
                                                                modi autem optio pariatur? Quos
                                                                consequuntur unde aut veniam consequatur
                                                                in hic optio? Similique, quod dolores
                                                                temporibus animi repudiandae accusamus
                                                                exercitationem expedita deserunt dolorem
                                                                beatae, est facilis facere consectetur
                                                                illo nostrum blanditiis! Maxime pariatur
                                                                sint id molestias aspernatur eos magnam
                                                                expedita fugiat quam placeat alias
                                                                consequuntur voluptas, unde excepturi
                                                                incidunt officia assumenda libero
                                                                quisquam impedit nemo quis facilis
                                                                molestiae! Dolorum, dicta non quasi
                                                                maiores laudantium magnam? Beatae
                                                                deserunt blanditiis corporis impedit?
                                                                Nobis excepturi eos autem, quaerat
                                                                beatae cum iure accusamus optio
                                                                perspiciatis, tenetur blanditiis
                                                                repudiandae earum suscipit maiores ut
                                                                magnam laboriosam at omnis distinctio.
                                                                Sapiente optio, et, iste consequatur
                                                                dolores necessitatibus aperiam facilis,
                                                                veritatis minima deleniti sunt beatae
                                                                tempore libero magni distinctio. Itaque
                                                                error molestiae natus minus eum
                                                                explicabo doloribus dicta quam magnam
                                                                quaerat, maxime ipsa dignissimos rem
                                                                odio, tempora eaque assumenda nihil?
                                                                <br>
                                                            </p>
                                                            <h6>DOCS CHECK:</h6>
                                                            <p class="text-wrap fs-7"> Id magnam, quia
                                                                doloribus in, deserunt dolor dolore
                                                                omnis cumque porro corporis optio,
                                                                quisquam perferendis. Quidem nobis
                                                                voluptates reprehenderit! Iusto vero
                                                                quibusdam natus! Dolorem voluptatibus,
                                                                optio voluptate maiores mollitia id non
                                                                impedit placeat velit quisquam
                                                                repellendus, rerum assumenda
                                                                perspiciatis. Minus tempora, in
                                                                reiciendis asperiores quasi consectetur
                                                                debitis assumenda at a provident
                                                                necessitatibus consequatur, nesciunt
                                                                accusamus. Natus voluptates nisi
                                                                deserunt architecto veniam enim
                                                                perferendis quae reiciendis doloremque
                                                                laborum, aut tempore aliquid rem autem
                                                                culpa maxime expedita cum aperiam ut
                                                                quam voluptatibus quidem. Fuga deserunt
                                                                iure eveniet, ipsam sit aut vitae
                                                                pariatur ducimus sint optio autem, omnis
                                                                corrupti ab! Dignissimos accusamus
                                                                animi, sit minus cumque iusto placeat
                                                                voluptatem, qui quidem optio excepturi
                                                                commodi ipsum at eum numquam suscipit
                                                                temporibus earum maxime libero, ex
                                                                architecto cum pariatur! Ratione nam
                                                                officia temporibus dolor, dicta
                                                                laboriosam. Reiciendis aliquid ipsum
                                                                aut, vitae quas voluptas similique
                                                                consequuntur incidunt beatae quae,
                                                                perspiciatis sequi porro, perferendis
                                                                eaque. In, exercitationem perferendis
                                                                dolor praesentium itaque asperiores
                                                                dicta illum libero sit, aperiam fugiat
                                                                officiis nostrum. Totam inventore omnis
                                                                quae! Eligendi, cupiditate repudiandae,
                                                                ratione atque unde libero ex adipisci
                                                                doloribus tenetur voluptatum, placeat
                                                                alias at temporibus!<br></p>
                                                            <h6>RAMP (SPECIAL):</h6>
                                                            <p class="text-wrap fs-7"> Totam alias
                                                                accusamus voluptatibus dolore facere
                                                                odio at pariatur, porro aliquid, libero
                                                                reprehenderit debitis voluptatum sed
                                                                necessitatibus. Quod quisquam iste
                                                                provident minima, eum consequuntur est,
                                                                ipsam, ullam beatae possimus eveniet.
                                                                Delectus soluta amet dicta veniam?
                                                                Consectetur laborum officiis numquam a.
                                                                Expedita possimus alias id maiores,
                                                                ipsum iure consequuntur inventore
                                                                aperiam tempora dignissimos cupiditate
                                                                sit molestiae soluta quis ipsam veniam
                                                                cum ratione unde optio, nesciunt iusto
                                                                illo repellendus voluptates earum?
                                                                Debitis laboriosam a earum vel sint aut
                                                                perspiciatis vitae. Veniam dolor
                                                                laudantium dolore placeat, nobis
                                                                repellendus sequi quo et nam esse cumque
                                                                totam ex sapiente ducimus ipsum qui
                                                                natus ullam minima deserunt vero?
                                                                Veritatis, delectus! Aut consectetur<br>
                                                            </p>
                                                            <h6>OTHERS:</h6>
                                                            <p class="text-wrap fs-7"> voluptatem qui
                                                                ab quae iure rem consequatur saepe
                                                                doloremque expedita harum quasi, a
                                                                tempore culpa ut sed, esse vitae soluta.
                                                                Veritatis aliquam suscipit earum
                                                                sapiente obcaecati quibusdam voluptatem
                                                                voluptatibus atque, officiis doloremque
                                                                fuga corrupti ratione eius facilis
                                                                assumenda labore doloribus sequi rerum?
                                                                Delectus natus vel provident non libero
                                                                quibusdam exercitationem corporis iste
                                                                optio soluta odio distinctio illum porro
                                                                fugiat ea commodi laborum sapiente
                                                                asperiores, alias cum nesciunt nihil.
                                                                Eius pariatur, sequi excepturi molestiae
                                                                consequatur nulla sunt, explicabo soluta
                                                                repellendus maiores expedita odio
                                                                asperiores, blanditiis natus? Veritatis,
                                                                non at! Quidem corporis perspiciatis
                                                                fuga omnis dicta exercitationem nostrum,
                                                                culpa molestias provident, reprehenderit
                                                                perferendis, ut suscipit sed nobis
                                                                impedit. Consectetur assumenda id soluta
                                                                vitae dolores aliquam, velit corrupti
                                                                dolorum doloribus omnis delectus quaerat
                                                                consequatur cumque nulla numquam magni
                                                                esse aperiam dolor nisi ullam repellat
                                                                nobis.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 pe-0 ps-0 mt-3">
                        <div class=" tables-structure tabLowerTrc1 min-h-65px ms-2 my-0 me-0 ps-0">
                            <div class="mt-n6 ps-2 bg-white fs-7 w-115px">
                                TOTAL ONBOARD
                            </div>
                            <table class="w-100 border-0">
                                <tbody>
                                    <tr>
                                        <td class="text-danger ps-5 fw-bold py-19 fs-2 border-0 w-100">
                                            123+4 INF + 1 J/S</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="upperLdm tab-pane p-2" id="kt_tab_pane_3">
            <div class="container tabLowerTrc1 px-2 rounded py-2 mt-5">
                <div class="row">
                    <div class="col-6">
                        <div class="form-group mb-5 d-flex">
                            <label class=" h-20px text-start ps-2 w-100px">LOFO
                                STAFF</label>
                            <div class="greysmallFeild  w-275px border-0 ps-2">
                                {{ isset($lastArr->lofo) ? $lastArr->lofo : '' }}</div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="form-group mb-5 d-flex">
                            <label class=" h-20px text-start ps-2 w-100px">LOFO
                                RMKS</label>
                            <div class="greysmallFeild  w-100 border-0 ps-2 ms-3">
                                {{ isset($lastArr->lofo_remarks) ? $lastArr->lofo_remarks : '' }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col d-flex">
                        <div class="form-group mb-2 d-flex">
                            <label class=" h-20px text-start ps-2 w-100px">START
                                TIME</label>
                            <div class="greysmallFeild  w-90px border-0 ps-2">
                                {{ isset($lastArr->start_time) ? $lastArr->start_time : '' }}</div>
                        </div>
                        <div class="form-group mb-2 d-flex ms-2">
                            <label class=" h-20px text-start ps-2 w-80px">END
                                TIME</label>
                            <div class="greysmallFeild  w-90px border-0 ps-2">
                                {{ isset($lastArr->end_time) ? $lastArr->end_time : '' }}</div>
                        </div>
                    </div>
                    <div class="col d-flex pe-1">
                        <div class="form-group mb-2 d-flex">
                            <label class=" h-20px text-start ps-2 w-75px ">MHB
                                AHL </label>
                            <div class="greysmallFeild  w-45px me-3 border-0 ps-2">
                                {{ isset($lastArr->mhb_ahl) ? $lastArr->mhb_ahl : '' }}</div>
                        </div>
                        <div class="form-group mb-2 d-flex">
                            <label class=" h-20px text-start ps-2 w-75px">OHD</label>
                            <div class="greysmallFeild  w-45px me-3 border-0 ps-2">
                                {{ isset($lastArr->ohd) ? $lastArr->ohd : '' }}</div>
                        </div>
                        <div class="form-group mb-2 d-flex">
                            <label class=" h-20px text-start ps-2 w-75px">DPR</label>
                            <div class="greysmallFeild  w-45px me-3 border-0 ps-2">
                                {{ isset($lastArr->dpr) ? $lastArr->dpr : '' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="upperLdm tab-pane" id="kt_tab_pane_4">
            <div class="container">
                <div class="row" id="append_here_attach">
                </div>
            </div>
        </div>

        <div class="upperMvt tab-pane m-3 scroller" id="kt_tab_pane_5">
            <div class="row w-100 mt-3">
                <div class="col ">
                    <div class="upperHead d-flex">
                        <div class="square1 mt-1 h-10px w-10px"></div> &nbsp;- Departure
                    </div>
                    <div id="departure-msg">
                        <div class="departureBody p-3 mb-2 fs-8 text-dark min-h-100px">
                            @forelse($flight_messages->whereIn('message_type',['MVT','MVA'])->where('is_arrival',0) as $mvt_message)
                                <div class="departureBody p-3 mb-2">
                                    {!! nl2br($mvt_message['message']) !!}
                                    <hr>
                                    Source: {{ $mvt_message['source'] }}<br>
                                    Received: {{ $mvt_message['received_datetime'] }}<br>
                                    Updated: {{ $mvt_message['received_datetime'] }}
                                </div>
                            @empty
                            @endforelse
                            {{-- MVT<br>
                            AY1482/09.OHLZL.MUC<br>
                            AD8932/8945 EA1151 HEL<br>
                            DL81/8882<br>
                            <br>
                            <br>
                            --b1_a61d13d5c12304c1488982eeebdcc3d7--<br>
                            Source: MUC Operations /MUC.Operations@swissportlosch.com/<br>
                            Received: 09-Nov-23 10:21:04 --}}
                        </div>
                    </div>
                </div>
                <div class="col ">
                    <div class="upperHead d-flex">
                        <div class="square2 mt-1 h-10px w-10px"></div>&nbsp; - Arrival
                    </div>
                    <div id="arrival-msg">
                        <div class="arrivalBody p-3 mb-2 fs-8 text-dark min-h-100px">
                            @forelse($flight_messages->whereIn('message_type',['MVT','MVA'])->where('is_arrival',1) as $mvt_message)
                                <div class="arrivalBody p-3 mb-2">
                                    {!! nl2br($mvt_message['message']) !!}
                                    <hr>
                                    Source: {{ $mvt_message['source'] }}<br>
                                    Received: {{ $mvt_message['received_datetime'] }}<br>
                                    Updated: {{ $mvt_message['received_datetime'] }}
                                </div>
                            @empty
                            @endforelse

                            {{-- MVT<br>
                            AY1482/09.OHLZL.MUC<br>
                            AD8932/8945 EA1151 HEL<br>
                            <br>
                            Source: MUC Operations /MUC.Operations@swissportlosch.com/<br>
                            Received: 09-Nov-23 10:21:04 --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="upperLdm tab-pane scroller" id="kt_tab_pane_6">
            <div class="popupYellowBodyFlightComm min-h-100px fs-8 m-3 p-3 mb-2">

                {{-- LDM --}}
                @forelse($flight_messages->where('message_type','LDM') as $message)
                    <div class="popupYellowBody ldm-body p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ $message['received_datetime'] }}
                    </div>
                @empty
                    <div class="popupYellowBody ldm-body p-3 mb-2">No LDM data available</div>
                @endforelse
                {{-- [message_type] => MVT<br>
                [flight_info] => PC993/08<br>
                [aircraft_registration] => TCCPE [destination] => SAW<br>
                [actual_departure] => e8e6<br>
                [actual_departure_seconds] => 46 [estimated_departure] => 0806<br>
                [estimated_departure_seconds] => 58 [estimated arrival] => 8809<br>
                [estimated_arrival_seconds] => 56<br>
                [final_destination] => FRA<br>
                [delay_code] => 87<br>
                [delay_cause_code] => 89<br>
                [delay_duration] => 8014<br>
                [delay_effect] => 8027<br>
                [number_of_passengers] => 171 --}}
            </div>
        </div>
        <div class="upperLdm tab-pane scroller" id="kt_tab_pane_7">
            <div class="popupYellowBodyFlightComm min-h-100px fs-8 m-3 p-3 mb-2">
                [message_type] => MVT<br>
                [flight_info] => PC993/08<br>
                [aircraft_registration] => TCCPE [destination] => SAW<br>
                [actual_departure] => e8e6<br>
                [actual_departure_seconds] => 46 [estimated_departure] => 0806<br>
                [estimated_departure_seconds] => 58 [estimated arrival] => 8809<br>
                [estimated_arrival_seconds] => 56<br>
                [final_destination] => FRA<br>
                [delay_code] => 87<br>
                [delay_cause_code] => 89<br>
                [delay_duration] => 8014<br>
                [delay_effect] => 8027<br>
                [number_of_passengers] => 171
            </div>
        </div>
        <div class="upperLdm tab-pane scroller" id="kt_tab_pane_8">
            <div class="popupYellowBodyFlightComm min-h-100px fs-8 m-3 p-3 mb-2">
                [message_type] => MVT<br>
                [flight_info] => PC993/08<br>
                [aircraft_registration] => TCCPE [destination] => SAW<br>
                [actual_departure] => e8e6<br>
                [actual_departure_seconds] => 46 [estimated_departure] => 0806<br>
                [estimated_departure_seconds] => 58 [estimated arrival] => 8809<br>
                [estimated_arrival_seconds] => 56<br>
                [final_destination] => FRA<br>
                [delay_code] => 87<br>
                [delay_cause_code] => 89<br>
                [delay_duration] => 8014<br>
                [delay_effect] => 8027<br>
                [number_of_passengers] => 171
            </div>
        </div>
        <div class="upperLdm tab-pane scroller" id="kt_tab_pane_9">
            <div class="popupYellowBodyFlightComm min-h-100px fs-8 m-3 p-3 mb-2">
                [message_type] => MVT<br>
                [flight_info] => PC993/08<br>
                [aircraft_registration] => TCCPE [destination] => SAW<br>
                [actual_departure] => e8e6<br>
                [actual_departure_seconds] => 46 [estimated_departure] => 0806<br>
                [estimated_departure_seconds] => 58 [estimated arrival] => 8809<br>
                [estimated_arrival_seconds] => 56<br>
                [final_destination] => FRA<br>
                [delay_code] => 87<br>
                [delay_cause_code] => 89<br>
                [delay_duration] => 8014<br>
                [delay_effect] => 8027<br>
                [number_of_passengers] => 171
            </div>
        </div>
        <div class="upperLdm tab-pane scroller" id="kt_tab_pane_10">
            <div class="popupYellowBodyFlightComm min-h-100px fs-8 m-3 p-3 mb-2">
                [message_type] => MVT<br>
                [flight_info] => PC993/08<br>
                [aircraft_registration] => TCCPE [destination] => SAW<br>
                [actual_departure] => e8e6<br>
                [actual_departure_seconds] => 46 [estimated_departure] => 0806<br>
                [estimated_departure_seconds] => 58 [estimated arrival] => 8809<br>
                [estimated_arrival_seconds] => 56<br>
                [final_destination] => FRA<br>
                [delay_code] => 87<br>
                [delay_cause_code] => 89<br>
                [delay_duration] => 8014<br>
                [delay_effect] => 8027<br>
                [number_of_passengers] => 171
            </div>
        </div>
        <div class="upperLdm tab-pane scroller" id="kt_tab_pane_11">
            <div class="popupYellowBodyFlightComm min-h-100px fs-8 m-3 p-3 mb-2">
                [message_type] => MVT<br>
                [flight_info] => PC993/08<br>
                [aircraft_registration] => TCCPE [destination] => SAW<br>
                [actual_departure] => e8e6<br>
                [actual_departure_seconds] => 46 [estimated_departure] => 0806<br>
                [estimated_departure_seconds] => 58 [estimated arrival] => 8809<br>
                [estimated_arrival_seconds] => 56<br>
                [final_destination] => FRA<br>
                [delay_code] => 87<br>
                [delay_cause_code] => 89<br>
                [delay_duration] => 8014<br>
                [delay_effect] => 8027<br>
                [number_of_passengers] => 171
            </div>
        </div>
        <div class="upperLdm tab-pane scroller" id="kt_tab_pane_12">
            <div class="popupYellowBodyFlightComm min-h-100px fs-8 m-3 p-3 mb-2">
                {{-- PSM --}}
                @forelse($flight_messages->where('message_type','PSM') as $message)
                    <div class=" p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ $message['received_datetime'] }}
                    </div>
                @empty
                    <div class="popupYellowBody psm-body p-3 mb-2">No PSM data available</div>
                @endforelse
                {{-- [message_type] => MVT<br>
                [flight_info] => PC993/08<br>
                [aircraft_registration] => TCCPE [destination] => SAW<br>
                [actual_departure] => e8e6<br>
                [actual_departure_seconds] => 46 [estimated_departure] => 0806<br>
                [estimated_departure_seconds] => 58 [estimated arrival] => 8809<br>
                [estimated_arrival_seconds] => 56<br>
                [final_destination] => FRA<br>
                [delay_code] => 87<br>
                [delay_cause_code] => 89<br>
                [delay_duration] => 8014<br>
                [delay_effect] => 8027<br>
                [number_of_passengers] => 171 --}}
            </div>
        </div>
        <div class="upperLdm tab-pane scroller" id="kt_tab_pane_13">
            <div class="popupYellowBodyFlightComm min-h-100px fs-8 m-3 p-3 mb-2">
                {{-- PTM --}}
                @forelse($flight_messages->where('message_type','PTM') as $message)
                    <div class=" p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ $message['received_datetime'] }}
                    </div>
                @empty
                    <div class="popupYellowBody ptm-body p-3 mb-2">No PTM data available</div>
                @endforelse
                {{-- [message_type] => MVT<br>
                [flight_info] => PC993/08<br>
                [aircraft_registration] => TCCPE [destination] => SAW<br>
                [actual_departure] => e8e6<br>
                [actual_departure_seconds] => 46 [estimated_departure] => 0806<br>
                [estimated_departure_seconds] => 58 [estimated arrival] => 8809<br>
                [estimated_arrival_seconds] => 56<br>
                [final_destination] => FRA<br>
                [delay_code] => 87<br>
                [delay_cause_code] => 89<br>
                [delay_duration] => 8014<br>
                [delay_effect] => 8027<br>
                [number_of_passengers] => 171 --}}
            </div>
        </div>
        <div class="upperLdm tab-pane" id="kt_tab_pane_14">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 staff-container p-0 mh-500px min-h-175px" data-type="">
                        <table class="table-responsive border-bottom" style="width: 10%;">
                            <tbody>
                                <tr>
                                    <th class="fw-bold text-center fs-6 text-dark p-2 bg-gray-200">SLA
                                    </th>

                                </tr>
                                <tr>
                                    <td class=" border-bottom even-row"><span
                                            class="label font-sm label-warning-ActStaff rounded p-1 text-light fw-normal fs-9   ">B-COOR</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class=" border-bottom even-row"><span
                                            class="label font-sm label-warning-ActStaff rounded p-1 text-light fw-normal fs-9">C-COOR</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class=" border-bottom odd-row">1</td>
                                </tr>
                                <tr>
                                    <td class=" border-bottom odd-row">2</td>
                                </tr>
                                <tr>
                                    <td class=" border-bottom even-row"><span
                                            class="label font-sm label-warning-ActStaff rounded p-1 text-light fw-normal fs-9">GATE</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class=" border-bottom odd-row">1</td>
                                </tr>
                                <tr>
                                    <td class=" border-bottom even-row"><span
                                            class="label font-sm label-warning-ActStaff rounded p-1 text-light fw-normal fs-9">TRC</span>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                        <table class="table-responsive border-bottom" style="width: 29%;margin-left: -5px">
                            <tbody>
                                <tr>
                                    <th class="fw-bold text-center fs-6 text-dark p-2 bg-gray-200">
                                        Staff</th>

                                </tr>
                                <tr>
                                    <td class=" border-bottom even-row">
                                        <span
                                            class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9">DEPARTURE</span>
                                        <span class="label fw-bold fs-9 text-dark ps-10">Required :
                                            1</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom even-row">
                                        <span
                                            class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9">DEPARTURE</span>
                                        <span class="label fw-bold fs-9 text-dark ps-10">Required :
                                            1</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class=" border-bottom odd-row">FRA - Jasmina Nikoloska</td>
                                </tr>
                                <tr>
                                    <td class=" border-bottom odd-row">FRA - Jasmina Nikoloska</td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom even-row">
                                        <span
                                            class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9">DEPARTURE</span>
                                        <span class="label fw-bold fs-9 text-dark ps-10">Required :
                                            1</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class=" border-bottom odd-row">FRA - Jasmina Nikoloska</td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom even-row">
                                        <span
                                            class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9">DEPARTURE</span>
                                        <span class="label fw-bold fs-9 text-dark ps-10">Required :
                                            1</span>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                        <table class="table-responsive border-bottom" style="width: 22%;margin-left: -5px">
                            <tbody>
                                <tr>
                                    <th class="fw-bold text-center fs-6 text-dark p-2 bg-gray-200">
                                        Start Time</th>

                                </tr>
                                <tr>
                                    <td class=" border-bottom even-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">Aug 28,
                                            06:30</span><span
                                            class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom even-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">Aug 28,
                                            06:30</span><span
                                            class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom odd-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">Aug 28,
                                            06:30</span><span
                                            class="label label-success pln bg-success rounded p-1 text-light fw-normal fs-9 ms-10 ">PLN</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom odd-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">Aug 28,
                                            06:30</span><span
                                            class="label label-success pln bg-success rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom even-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">Aug 28,
                                            06:30</span><span
                                            class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom odd-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">Aug 28,
                                            06:30</span><span
                                            class="label label-success pln bg-success rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom even-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">Aug 28,
                                            06:30</span><span
                                            class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <table class="table-responsive border-bottom" style="width: 22%;margin-left: -5px">
                            <tbody>
                                <tr>
                                    <th class="fw-bold text-center fs-6 text-dark p-2 bg-gray-200 ">
                                        Release Time</th>

                                </tr>
                                <tr>
                                    <td class=" border-bottom even-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">Aug 28,
                                            06:30</span><span
                                            class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom even-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">Aug 28,
                                            06:30</span><span
                                            class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom odd-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">Aug 28,
                                            06:30</span><span
                                            class="label label-success pln bg-success rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom odd-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">Aug 28,
                                            06:30</span><span
                                            class="label label-success pln bg-success rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom even-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">Aug 28,
                                            06:30</span><span
                                            class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom odd-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">Aug 28,
                                            06:30</span><span
                                            class="label label-success pln bg-success rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom even-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">Aug 28,
                                            06:30</span><span
                                            class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <table class="table-responsive border-bottom" style="width: 15.9%;margin-left: -5px">
                            <tbody>
                                <tr>
                                    <th class="fw-bold text-center fs-6 text-dark p-2 bg-gray-200">
                                        Duration</th>

                                </tr>
                                <tr>
                                    <td class=" border-bottom even-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">06:30</span><span
                                            class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom even-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">06:30</span><span
                                            class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom odd-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">06:30</span><span
                                            class="label label-success pln bg-success rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                    </td>
                                </tr>

                                <tr>

                                    <td class=" border-bottom odd-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">06:30</span><span
                                            class="label label-success pln bg-success rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom even-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">06:30</span><span
                                            class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom odd-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">06:30</span><span
                                            class="label label-success pln bg-success rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class=" border-bottom even-row">
                                        <span class="label fw-bold fs-9 text-dark ps-10">06:30</span><span
                                            class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="modal fade" id="attchmentModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered d-flex justify-content-center" role="document">
            <div class="modal-content bg-light w-75">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Attachment
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">

                    <input type="hidden" id="attach_flight_id" value="{{ $flight_details['flight']['id'] }}">

                    <select id="type" name="type" class="input rounded py-2">
                        <option selected disabled>select type</option>
                        <option value="Cargo">Cargo</option>
                        <option value="Ckin">CKIN</option>
                        <option value="Docs">DOCS</option>
                        <option value="Fpln">FPLN</option>
                        <option value="Fuel">FUEL</option>
                        <option value="Gate">GATE</option>
                        <option value="Lds">LDS</option>
                        <option value="Lir">LIR</option>
                        <option value="Mics">MICS</option>
                        <option value="Ramp">RAMP</option>
                    </select>
                    <input id="file" name="file" type="file" class="input rounded mt-4" />
                    <div class="input-group mt-4">
                        <textarea class="input rounded " id="message_attach"> </textarea>
                        <label class="user-label">Message</label>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button class="submitButton  w-80px submitButton-green attachSendBtn"
                        onclick="attach_send()">Attach</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="cateringModal" tabindex="-1" aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Catering
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-4">
                    <div class="row">
                        <div class="col">
                            <div class="table-responsive payloadTableMain">
                                <table class=" inline-table mt-4 w-100 border-0">
                                    <thead>
                                        <tr>
                                            <th colspan="7"
                                                class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                                                Catering</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                        </tr>
                                        <tr class="fs-8 fw-normal text-center">
                                            <td class="border-0"></td>
                                            @if ($flight_details['flight']['capacity_f'] != null)
                                                <td class="border-0">F</td>
                                            @else
                                                <td class="border-0"></td>
                                            @endif

                                            @if ($flight_details['flight']['capacity_j'] != null)
                                                <td class="border-0">J</td>
                                            @elseif($flight_details['flight']['capacity_c'] != null)
                                                <td class="border-0">C</td>
                                            @else
                                                <td class="border-0"></td>
                                            @endif

                                            @if ($flight_details['flight']['capacity_s'] != null)
                                                <td class="border-0">S</td>
                                            @elseif($flight_details['flight']['capacity_w'] != null)
                                                <td class="border-0">W</td>
                                            @else
                                                <td class="border-0"></td>
                                            @endif

                                            @if ($flight_details['flight']['capacity_m'] != null)
                                                <td class="border-0">M</td>
                                            @elseif($flight_details['flight']['capacity_y'] != null)
                                                <td class="border-0">Y</td>
                                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                                <td class="border-0">Y</td>
                                            @else
                                                <td class="border-0"></td>
                                            @endif

                                            <td class="border-0 fw-bold">Total</td>
                                            <td class="border-0">INF</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="h-30px">
                                            <td class="fs-9 text-dark text-nowrap border-0">
                                                STD MEAL
                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['catering']['std_meal_f'] }}"
                                                    id="std_meal_f">

                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['catering']['std_meal_c'] }}"
                                                    id="std_meal_c">

                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['catering']['std_meal_w'] }}"
                                                    id="std_meal_w">

                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['catering']['std_meal_y'] }}"
                                                    id="std_meal_y">

                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value=" " id=" ">

                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['catering']['std_meal_inf'] }}"
                                                    id="std_meal_inf">

                                            </td>
                                        </tr>

                                        <tr class="h-30px">
                                            <td class="fs-9 text-dark text-nowrap border-0">
                                                SPCL MEAL
                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['catering']['spcl_meal_f'] }}"
                                                    id="spcl_meal_f">

                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['catering']['spcl_meal_c'] }}"
                                                    id="spcl_meal_c">

                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['catering']['spcl_meal_w'] }}"
                                                    id="spcl_meal_w">

                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['catering']['spcl_meal_y'] }}"
                                                    id="spcl_meal_y">

                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['catering']['spcl_meal_inf'] }}"
                                                    id="spcl_meal_inf">

                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value=" " id=" ">

                                            </td>
                                        </tr>

                                        <tr class="h-30px">
                                            <td class="fs-9 text-dark border-0">Total</td>
                                            <td class="border-0 text-center">
                                                @php
                                                    $total_value = 0;
                                                    $std_meal_f = is_numeric(
                                                        $flight_details['flight']['catering']['std_meal_f'],
                                                    );
                                                    $spcl_meal_f = is_numeric(
                                                        $flight_details['flight']['catering']['spcl_meal_f'],
                                                    );
                                                    $total_value = $std_meal_f + $spcl_meal_f;
                                                @endphp
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                                            </td>
                                            <td class="border-0 text-center">
                                                @php
                                                    $total_value = 0;
                                                    $std_meal_f = is_numeric(
                                                        $flight_details['flight']['catering']['std_meal_f'],
                                                    );
                                                    $spcl_meal_f = is_numeric(
                                                        $flight_details['flight']['catering']['spcl_meal_f'],
                                                    );
                                                    $total_value = $std_meal_f + $spcl_meal_f;
                                                @endphp
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                                            </td>
                                            <td class="border-0 text-center">
                                                @php
                                                    $total_value = 0;
                                                    $std_meal_f = is_numeric(
                                                        $flight_details['flight']['catering']['std_meal_f'],
                                                    );
                                                    $spcl_meal_f = is_numeric(
                                                        $flight_details['flight']['catering']['spcl_meal_f'],
                                                    );
                                                    $total_value = $std_meal_f + $spcl_meal_f;
                                                @endphp
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                                            </td>
                                            <td class="border-0 text-center">
                                                @php
                                                    $total_value = 0;
                                                    $std_meal_f = is_numeric(
                                                        $flight_details['flight']['catering']['std_meal_f'],
                                                    );
                                                    $spcl_meal_f = is_numeric(
                                                        $flight_details['flight']['catering']['spcl_meal_f'],
                                                    );
                                                    $total_value = $std_meal_f + $spcl_meal_f;
                                                @endphp
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                                            </td>
                                            <td class="border-0 text-center">
                                                {{-- @php
                                            $total_value = 0;
                                            $std_meal_f = is_numeric($flight_details['flight']['catering']['std_meal_f']);
                                            $spcl_meal_f = is_numeric($flight_details['flight']['catering']['spcl_meal_f']);
                                            $total_value = $std_meal_f + $spcl_meal_f;
                                        @endphp --}}
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                                            </td>
                                            <td class="border-0 text-center">
                                                @php
                                                    $total_value = 0;
                                                    $std_meal_f = is_numeric(
                                                        $flight_details['flight']['catering']['std_meal_f'],
                                                    );
                                                    $spcl_meal_f = is_numeric(
                                                        $flight_details['flight']['catering']['spcl_meal_f'],
                                                    );
                                                    $total_value = $std_meal_f + $spcl_meal_f;
                                                @endphp
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-1">
                    <div class=" d-flex mt-4">
                        <button class="submitButton">Update</button>
                        <button type="button" aria-hidden="true" class="submitButton submitButton-red"
                            data-bs-dismiss="modal" aria-label="Close">Back</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="viewAttachmentModal">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Attachment
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <div class="modal-body py-4 viewAttachmentBody">
                    {{-- <object class="attachmentObject" data="" type="application/pdf" style="width: 100%; height: 550px;"></object> --}}
                </div>
            </div>
        </div>
    </div>

    {{-- Show image pop up     --}}
    <div class="modal fade" id="viewImageModal">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Attachment
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <div class="modal-body py-4">
                    <div class="popup-img-container">
                        <button id="prevImage" class="nav-btn">&#10094;</button>

                        <img id="popupImage" src="" alt="Popup Image" class="img-fluid">

                        <button id="nextImage" class="nav-btn">&#10095;</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Show Staff Pop up model --}}

    <div class="modal fade addNewStaffModalMain" id="addNewStaffModalMain" role="dialog"
        aria-labelledby="toddlersLabel" aria-modal="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light modal-dialog-centered">
                <div class="modal-header w-100 darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="heading">Assign/edit Staff</span>
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <div class="modal-body py-4 addNewStaffFormBody" id="addNewStaffFormBody" style="width: 100%">

                </div>


            </div>
        </div>
    </div>

</div>
<script src="https://cdn.sheetjs.com/xlsx-latest/package/dist/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.4.2/mammoth.browser.min.js"></script>

<script>
    var flight_id;
    $(document).ready(function() {
        flight_id = document.getElementById('c_flight_id').value;

        let currentIndex = -1;
        let images = [];

        // Open popup when an image is clicked
        $(document).on('click', '.img-thumbnail', function() {
            $('.img-thumbnail').each(function() {
                if ($(this).is('img')) {
                    images.push($(this).attr('src'));
                }
            });
            currentIndex = $('.img-thumbnail').index(this);; // Get the index of the clicked image
            $('#popupImage').attr('src', images[currentIndex]); // Set the image source in the popup
            $('#viewImageModal').modal('show'); // Show the modal
        });

        // Navigate to the previous image
        $('#prevImage').click(function() {
            if (currentIndex > 0) {
                currentIndex--; // Decrease index
                $('#popupImage').attr('src', images[currentIndex]); // Update the image
            }
        });

        // Navigate to the next image
        $('#nextImage').click(function() {
            if (currentIndex < images.length - 1) {
                currentIndex++; // Increase index
                $('#popupImage').attr('src', images[currentIndex]); // Update the image
            }
        });



    });


    $(document).on('click', '.viewAttachmentBtn', function() {
        const filePath = $(this).attr('file-path');
        const uniqueKey = new Date().getTime(); // Generate a unique timestamp

        const fileExtension = filePath.split('.').pop().toLowerCase();

        let content = '';

        if (['xls', 'xlsx'].includes(fileExtension)) {

            fetch(filePath)
                .then((response) => response.arrayBuffer())
                .then((arrayBuffer) => {
                    const workbook = XLSX.read(arrayBuffer, {
                        type: "array"
                    });
                    const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
                    const html = XLSX.utils.sheet_to_html(firstSheet);
                    $(".viewAttachmentBody").html(html);
                    $("#viewAttachmentModal").modal("show");
                })
                .catch(() => {
                    $(".viewAttachmentBody").html('<p>Error loading Excel file.</p>');
                });

            // googleViewerUrl = `https://docs.google.com/viewer?url=${encodeURIComponent(filePath)}&embedded=true`;
            // content = `<iframe src="${googleViewerUrl}" style="width: 100%; height: 550px;" frameborder="0"></iframe>`;
        }
        if (['doc', 'docx'].includes(fileExtension)) {
            if (fileExtension === 'docx') {
                fetch(filePath)
                    .then((response) => {
                        if (!response.ok) {
                            throw new Error("Failed to fetch document.");
                        }
                        return response.arrayBuffer();
                    })
                    .then((arrayBuffer) => {
                        mammoth.convertToHtml({
                                arrayBuffer: arrayBuffer
                            })
                            .then((result) => {
                                $(".viewAttachmentBody").html(
                                    `<div style="padding: 15px;">${result.value}</div>`);
                                $("#viewAttachmentModal").modal("show");
                            })
                            .catch(() => {
                                $(".viewAttachmentBody").html('<p>Error displaying the document.</p>');
                            });
                    })
                    .catch(() => {
                        $(".viewAttachmentBody").html('<p>Error loading the document.</p>');
                    });
            } else {
                const downloadLink =
                    `<a href="${filePath}" download class="btn btn-success ">Download File</a>`;
                content = `<p>Preview not available. Click below to download:</p>${downloadLink}`;
            }
        } else if (['jpg', 'jpeg', 'png', 'pdf', 'txt'].includes(fileExtension)) {
            content =
                `<object class="attachmentObject" data="${filePath}?v=${uniqueKey}" style="width: 100%; height: 550px;"></object>`;
        } else {
            const downloadLink =
                `<a href="${filePath}" download class="btn btn-success btn-sm">Download File</a>`;
            content = `<p>Preview not available. Click below to download:</p>${downloadLink}`;
        }

        $(".viewAttachmentBody").html(content);

        $("#viewAttachmentModal").modal("show");
    });

    function scrollToBottom() {
        var chatBox = $('.chat_body');
        chatBox.scrollTop(chatBox[0].scrollHeight);
    }

    function chat() {
        var chat_message = document.getElementById('chat_message').value;
        var flight_id = document.getElementById('c_flight_id').value;

        $.ajax({
            type: 'POST',
            url: 'flight-comm/chat_send',
            data: {
                chat_message: chat_message,
                flight_id: flight_id
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                $('.sendMsgBtn').prop('disabled', true).text('Wait...');
            },
            success: function(response) {
                document.getElementById('chat_message').value = '';

                if (loadChatsInterval) {
                    clearInterval(loadChatsInterval);
                }
                firstLoad = 0;
                get_chat(flight_id);
                $('.sendMsgBtn').prop('disabled', false).text('Send');
                playSendMessageBeep();
                seenMessage(flight_id);
                // get_attach(flight_id);
                loadChatsInterval = setInterval(function() {
                    get_chat(flight_id);
                }, 5000);

            },
            error: function() {
                alert('An error occurred while sending chat.');
            },
        });
    }

    function attach_send() {
        var flight_id = document.getElementById('attach_flight_id').value;
        var type = document.getElementById('type').value;
        var message_attach = document.getElementById('message_attach').value;
        var file_data = $('#file').prop('files')[0];
        var form_data = new FormData();
        form_data.append('file', file_data);
        form_data.append('type', type);
        form_data.append('message_attach', message_attach);
        form_data.append('flight_id', flight_id);

        $.ajax({
            type: 'POST',
            url: 'flight-comm/attach_send',
            contentType: 'multipart/form-data',
            data: form_data,
            contentType: false,
            cache: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                $('.attachSendBtn').prop('disabled', true).text('Wait...');
            },
            success: function(response) {
                $('#attchmentModal').modal('hide');

                $('.attachSendBtn').prop('disabled', false).text('Attach');
                if (loadChatsInterval) {
                    clearInterval(loadChatsInterval);
                }
                firstLoad = 0;
                get_chat(flight_id);
                playSendMessageBeep();
                // toggleTabButton();
                seenMessage(flight_id);
                loadChatsInterval = setInterval(function() {
                    get_chat(flight_id);
                }, 5000);
            },
            error: function() {
                alert('An error occurred while sending chat.');
            },
        });
    }



    function get_chat(flight_id = "") {
        if (flight_id == "") {
            flight_id = $('#c_flight_id').val();
        }

        $.ajax({
            type: 'GET',
            url: 'flight-comm/get_chat',
            data: {
                flight_id: flight_id
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                $('.chat-body').html(response);
                if (firstLoad == 0) {
                    setTimeout(function() {
                        scrollToBottom();
                    }, 50);
                    firstLoad = 1;
                }
            },
            error: function() {
                console.log("error in getting chat");
            },
        });

        return "get_chat";
    }

    function seenMessage(flight_id) {
        if (flight_id == "") {
            flight_id = $('#c_flight_id').val();
        }

        var msgCount = $("#msg-count-" + flight_id).text();
        if (msgCount && !isNaN(parseInt(msgCount)) && parseInt(msgCount) > 0) {
            $("#msg-count-" + flight_id).html("");
            // Mark chat as seen in the background
            $.ajax({
                type: 'POST',
                url: "{{ route('flight.comms.mark_chat_seen') }}",
                data: {
                    flight_id: flight_id
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log('Chat marked as seen');
                },
                error: function() {
                    console.log("error in marking chat as seen");
                },
            });
        }
    }

    // Save Check In

    var checkInFieldsArray = [];
    $(document).ready(function() {

        // checkInFieldsArray.push({ name: 'flight_id', value: flight_id });
        $(document).on("change", "#ckin_staff", function() {
            const ckinStaffArray = Array.from(this.selectedOptions);
            const ckinStaff = ckinStaffArray.map(option => ({
                id: option.value,
                name: option.text
            }));

            const existingIndex = checkInFieldsArray.findIndex(field => field.name === 'ckin_staff');

            if (existingIndex !== -1) {
                checkInFieldsArray[existingIndex].value = JSON.stringify(ckinStaff);
            } else {
                checkInFieldsArray.push({
                    name: 'ckin_staff',
                    value: JSON.stringify(ckinStaff)
                });
            }
        });

        $(document).on("change", "#gate_staff", function() {
            const gateStaffArray = Array.from(this.selectedOptions);
            const gate_staff = gateStaffArray.map(option => ({
                id: option.value,
                name: option.text
            }));

            const existingIndex = checkInFieldsArray.findIndex(field => field.name === 'gate_staff');

            if (existingIndex !== -1) {
                checkInFieldsArray[existingIndex].value = JSON.stringify(gate_staff);
            } else {
                checkInFieldsArray.push({
                    name: 'gate_staff',
                    value: JSON.stringify(gate_staff)
                });
            }
        });

        $(document).on("change", "#spvr", function() {
            const spvrArray = Array.from(this.selectedOptions);
            const spvr = spvrArray.map(option => ({
                id: option.value,
                name: option.text
            }));

            const existingIndex = checkInFieldsArray.findIndex(field => field.name === 'spvr');

            if (existingIndex !== -1) {
                checkInFieldsArray[existingIndex].value = JSON.stringify(spvr);
            } else {
                checkInFieldsArray.push({
                    name: 'spvr',
                    value: JSON.stringify(spvr)
                });
            }
        });

        $(document).on("change",
            "#cfg_capacity_a_ci, #cfg_capacity_c_ci, #cfg_capacity_j_ci, #cfg_capacity_w_ci, #cfg_capacity_s_ci, #cfg_capacity_y_ci, #cfg_capacity_m_ci, #aircraft_config_a, #aircraft_config_c, #aircraft_config_w, #aircraft_config_y1,#aircraft_config_y2, #gate_c_in, #stand_ci, #baggage_belt_ci, #ckin_secured, #secured_gate, #ckin_desk_no, #ckin_desk_used, #ckin_opened, #ckin_closed, #bdg_gate_opened, #bdg_gate_started, #bdg_gate_completed, #bdg_gate_closed, #spvr_remarks, #pax_a_booked, #pax_c_booked, #pax_w_booked, #pax_y_booked, #pax_inf_booked, #pax_a_actual, #pax_c_actual, #pax_w_actual, #pax_y_actual, #pax_inf_actual, #pax_jmp_actual, #pax_adults_actual, #pax_f_actual, #pax_ch_actual, #pax_inf_actual_pax, oa, #ob, #oc, #od, #oe, #cargo_pcs, #cargo, #baggage_pcs, #baggage, #mail_pcs, #mail, #eic_pcs, #eic, #transit_pcs, #transit,#flight_special,#flight_booking_status,#flight_schedule_info,#flight_docs_check,#flight_ramp,#flight_other, #pax_m_actual",
            function() {
                const fieldName = $(this).attr('name');
                const fieldValue = $(this).val() || "";

                const existingFieldIndex = checkInFieldsArray.findIndex(field => field.name === fieldName);

                if (existingFieldIndex > -1) {
                    checkInFieldsArray[existingFieldIndex].value = fieldValue;
                } else {
                    checkInFieldsArray.push({
                        name: fieldName,
                        value: fieldValue
                    });
                }
            });
    });


    function check_in_save() {
        checkInFieldsArray.push({
            name: 'flight_id',
            value: flight_id
        });


        $.ajax({
            type: 'POST',
            url: 'flight-comm/check_in_save',
            data: checkInFieldsArray,

            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                $('.saveChangesBtn').prop('disabled', true).text('Wait...');
            },
            success: function(response) {
                checkInFieldsArray = [];
                $('.saveChangesBtn').prop('disabled', false).text('Save Changes');
                if (loadChatsInterval) {
                    clearInterval(loadChatsInterval);
                }
                firstLoad = 0;
                get_chat(flight_id);
                playSendMessageBeep();
                toggleTabButton();
                seenMessage(flight_id);
                loadChatsInterval = setInterval(function() {
                    get_chat(flight_id);
                }, 5000);
            },
            error: function() {
                alert('error occured .');
            },
        });
    }


    function ssr_save() {
        var flight_id = document.getElementById('c_flight_id').value;

        var ssrData = {};
        $('.ssr_field input').each(function() {
            var fieldId = $(this).attr('id');
            var fieldValue = $(this).val();
            ssrData[fieldId] = fieldValue;
        });

        $.ajax({
            type: 'POST',
            url: 'flight-comm/ssr_save',
            data: {
                flight_id: flight_id,
                ssr_fields: ssrData,
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                $('.saveChangesBtn').prop('disabled', true).text('Wait...');
            },
            success: function(response) {
                $('.saveChangesBtn').prop('disabled', false).text('Save Changes');
                if (loadChatsInterval) {
                    clearInterval(loadChatsInterval);
                }
                firstLoad = 0;
                get_chat(flight_id);
                playSendMessageBeep();
                toggleTabButton();
                seenMessage(flight_id);
                loadChatsInterval = setInterval(function() {
                    get_chat(flight_id);
                }, 5000);
            },
            error: function() {
                alert('error occured .');
            },
        });
    }

    function arr_save() {
        var flight_id = document.getElementById('c_flight_id').value;
        var lofo = document.getElementById('lofo').value;
        var lofo_remarks = document.getElementById('lofo_remarks').value;
        var start_time = document.getElementById('start_time').value;
        var end_time = document.getElementById('end_time').value;
        var mhb_ahl = document.getElementById('mhb_ahl').value;
        var ohd = document.getElementById('ohd').value;
        var dpr = document.getElementById('dpr').value;

        $.ajax({
            type: 'POST',
            url: 'flight-comm/arr_save',
            data: {
                flight_id: flight_id,
                lofo: lofo,
                lofo_remarks: lofo_remarks,
                start_time: start_time,
                end_time: end_time,
                mhb_ahl: mhb_ahl,
                ohd: ohd,
                dpr: dpr,
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                $('.saveChangesBtn').prop('disabled', true).text('Wait...');
            },
            success: function(response) {
                $('.saveChangesBtn').prop('disabled', false).text('Save Changes');
                if (loadChatsInterval) {
                    clearInterval(loadChatsInterval);
                }
                firstLoad = 0;
                get_chat(flight_id);
                playSendMessageBeep();
                toggleTabButton();
                seenMessage(flight_id);
                loadChatsInterval = setInterval(function() {
                    get_chat(flight_id);
                }, 5000);
            },
            error: function() {
                alert('error occured .');
            },
        });
    }

    function dsr_save() {
        var flight_id = document.getElementById('c_flight_id').value;
        var flight_no = document.getElementById('flight_no').value;
        var doi = document.getElementById('doi').value;
        var date = document.getElementById('date').value;
        var pax_name = document.getElementById('pax_name').value;
        var currency = document.getElementById('currency').value;
        var amount = document.getElementById('amount').value;
        var pnr = document.getElementById('pnr').value;
        var fop = document.getElementById('fop').value;
        var service_type = document.getElementById('service_type').value;

        $.ajax({
            type: 'POST',
            url: 'flight-comm/dsr_save',
            data: {
                flight_id: flight_id,
                flight_no: flight_no,
                doi: doi,
                date: date,
                pax_name: pax_name,
                currency: currency,
                amount: amount,
                pnr: pnr,
                fop: fop,
                service_type: service_type,
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                $('.saveChangesBtn').prop('disabled', true).text('Wait...');
            },
            success: function(response) {
                $('.saveChangesBtn').prop('disabled', false).text('Save Changes');
                if (loadChatsInterval) {
                    clearInterval(loadChatsInterval);
                }
                firstLoad = 0;
                get_chat(flight_id);
                playSendMessageBeep();
                toggleTabButton();
                seenMessage(flight_id);
                loadChatsInterval = setInterval(function() {
                    get_chat(flight_id);
                }, 5000);

                // Clear all form fields

                $('#flight_no').val('').trigger('change');
                document.getElementById('doi').value = '';
                document.getElementById('date').value = '';
                document.getElementById('pax_name').value = '';
                $('#currency').val('').trigger('change');
                document.getElementById('amount').value = '';
                document.getElementById('pnr').value = '';
                $('#fop').val('').trigger('change');
                $('#service_type').val('').trigger('change');
            },
            error: function() {
                alert('error occured .');
            },
        });
    }

    function fhr_save() {
        var fhrFieldArray = [];
        var fhrFormFieldArray = [];

        // fhrFieldArray.push({ name: 'flight_id', value: flight_id });

        var fhrFormFieldArray = [];
        $('.fhr_fields').each(function() {
            var fieldName = $(this).attr('name');
            var fieldValue = $(this).val() ?? '';
            if (fieldValue != '') {
                fhrFormFieldArray.push({
                    name: fieldName,
                    value: fieldValue
                });
            }
        });
        fhrFieldArray = {
            'flight_id': flight_id,
            'records': fhrFormFieldArray
        }


        $.ajax({
            type: 'POST',
            url: 'flight-comm/fhr_save',
            data: fhrFieldArray,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                $('.saveChangesBtn').prop('disabled', true).text('Wait...');
            },
            success: function(response) {

                $('.saveChangesBtn').prop('disabled', false).text('Save Changes');
                if (loadChatsInterval) {
                    clearInterval(loadChatsInterval);
                }
                firstLoad = 0;
                get_chat(flight_id);
                playSendMessageBeep();
                toggleTabButton();
                seenMessage(flight_id);
                loadChatsInterval = setInterval(function() {
                    get_chat(flight_id);
                }, 5000);
            },
            error: function() {
                alert('error occured .');
            },
        });
    }

    function occ_save() {

        var flight_id = document.getElementById('c_flight_id').value;
        var from = document.getElementById('occ_from').value;
        var to = document.getElementById('occ_to').value;
        var airline_id = document.getElementById('occ_airline_id').value;

        var flightNoSelect = document.getElementById('occ_flight_no_id');
        var selectedflightNo = Array.from(flightNoSelect.selectedOptions).map(option => option.value);

        var airportSelect = document.getElementById('occ_airport_id');
        var selectedAirports = Array.from(airportSelect.selectedOptions).map(option => option.value);

        var type_departure_arrival = document.getElementById('occ_type').value;

        var broadcast_message = document.getElementById('broadcast_message').value;

        // AJAX Request
        $.ajax({
            type: 'POST',
            url: 'flight-comm/occ_save',
            data: {
                flight_id: flight_id,
                // date: date,
                from: from,
                to: to,
                airline: airline_id, // Corrected
                airport: selectedAirports, // Corrected
                type: type_departure_arrival,
                flight_no: selectedflightNo,
                broadcast_message: broadcast_message,
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                $('.saveChangesBtn').prop('disabled', true).text('Wait...');
            },
            success: function(response) {
                // document.getElementById('occ_date').value ='';
                document.getElementById('occ_from').value = '';
                document.getElementById('occ_to').value = '';
                $('#occ_airline_id').val('').trigger('change');
                $('#occ_flight_no_id').multiselect('reset');
                $('#occ_airport_id').multiselect('reset');
                $('#occ_type').val('').trigger('change');
                document.getElementById('broadcast_message').value = '';
                $('.saveChangesBtn').prop('disabled', false).text('Save Changes');
                if (loadChatsInterval) {
                    clearInterval(loadChatsInterval);
                }
                firstLoad = 0;
                get_chat(flight_id);
                playSendMessageBeep();
                toggleTabButton();
                seenMessage(flight_id);
                loadChatsInterval = setInterval(function() {
                    get_chat(flight_id);
                }, 5000);
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                alert('An error occurred while saving.');
            },
        });
    }



    var ptsFieldsArray = [];
    $(document).ready(function() {
        $(document).on("change",
            "#jetway_steps, #first_bag_baggage_belt, #last_bag_baggage_belt, #catering_start, #catering_end, #first_bag_offloaded, #last_bag_offloaded, #jetway_on, #back_steps_used, #first_pax_off,#final_walk_around, #last_pax_off, #clearners_off_board, #fueling_start, #fueling_completed, #gate_open, #crew_at_gate, #first_pax_on_board, #last_pax_on_board, #first_bag_loaded, #last_bag_loaded, #bag_search_started, #bag_search_finished, #loadsheet_on_board,#all_doors_closed,#jetway_steps_off, #tug_connected, #pilot_headset, #ready_to_go, #pushback, #cabin_bags_at_checkin, #cabin_bags_at_gate, #all_doors_and_panels_are_closed, #ckin_open, #ckin_closed, #accepted_pax, #boarding_start_time, #pre_boarding_started, #first_pax_boarding_at_gate, #last_pax_boarding_at_gate, #gate_bags_collects_by_loading_team, #mhb_ahl, #mhb_ohd, #mhb_dhr,#clearners_on_board",
            function() {

                const fieldName = $(this).attr('name');

                let fieldValue;
                if ($(this).is(':checkbox')) {
                    // If it's a checkbox, check if it is checked and set value to 1 or 0
                    fieldValue = $(this).is(':checked') ? 'Yes' : 'No';

                    // Check if the field already exists in the array
                    const existingFieldIndex = ptsFieldsArray.findIndex(field => field.name === fieldName);

                    if (existingFieldIndex > -1) {
                        ptsFieldsArray[existingFieldIndex].value = fieldValue;
                    } else {
                        ptsFieldsArray.push({
                            name: fieldName,
                            value: fieldValue
                        });
                    }
                } else {
                    // Handle other input fields
                    fieldValue = $(this).val();

                    const existingFieldIndex = ptsFieldsArray.findIndex(field => field.name === fieldName);

                    if (existingFieldIndex > -1) {
                        ptsFieldsArray[existingFieldIndex].value = fieldValue;
                    } else {
                        ptsFieldsArray.push({
                            name: fieldName,
                            value: fieldValue
                        });
                    }
                }

            });
    });

    function pts_save() {
        ptsFieldsArray.push({
            name: 'flight_id',
            value: flight_id
        });

        $.ajax({
            type: 'POST',
            url: 'flight-comm/pts_save',
            data: ptsFieldsArray,

            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                $('.saveChangesBtn').prop('disabled', true).text('Wait...');
            },
            success: function(response) {
                ptsFieldsArray = [];
                $('.saveChangesBtn').prop('disabled', false).text('Save Changes');
                if (loadChatsInterval) {
                    clearInterval(loadChatsInterval);
                }
                firstLoad = 0;
                get_chat(flight_id);
                playSendMessageBeep();
                toggleTabButton();
                seenMessage(flight_id);
                loadChatsInterval = setInterval(function() {
                    get_chat(flight_id);
                }, 5000);
            },
            error: function() {
                alert('Error occurred.');
            },
        });
    }

    // Staff Save Button


    function staff_save() {
        // var employeeSelect = document.getElementById('staff_employees');
        // var selectedEmployees = Array.from(employeeSelect.selectedOptions).map(option => option.value);

        var services = $('input[name="service_id[]"]').map(function() {
            if ($(this).is(':checked')) {
                var ischecked = 1;
            } else {
                var ischecked = 0;
            }
            return {
                roster_id: $(this).data('roster_id'),
                service_id: $(this).data('service_id'),
                airline_id: $(this).data('airline_id'),
                flight_id: $(this).data('flight_id'),
                ischecked: ischecked,
            };
        }).get();

        var serviceEmployees = {};
        $('input[name="service_id[]"]:checked').each(function() {
            var serviceId = $(this).data('service_id');
            var selectedEmployees = $(`.staff_${serviceId}`).val();
            serviceEmployees[serviceId] = selectedEmployees || [];
        });

        console.log(serviceEmployees);



        var serviceTimes = [];
        $('input[name="start_time_sla[]"]').each(function(index) {
            var employeeId = $(this).data('emp-id');

            // Push the data for this specific employee and their times
            serviceTimes.push({
                employee_id: employeeId,
                startTimeSla: $(this).val(),
                startTimePln: $('input[name="start_time_pln[]"]').eq(index).val(),
                startTimeAct: $('input[name="start_time_act[]"]').eq(index).val(),
                releaseTimeSla: $('input[name="release_time_sla[]"]').eq(index).val(),
                releaseTimePln: $('input[name="release_time_pln[]"]').eq(index).val(),
                releaseTimeAct: $('input[name="release_time_act[]"]').eq(index).val(),
            });
        });

        if (services != '') {
            $.ajax({
                type: 'POST',
                url: 'flight-comm/staff_save',
                data: {
                    flight_id: flight_id,
                    serviceEmployees: serviceEmployees,
                    services: services,
                    serviceTimes: serviceTimes,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    $('.saveChangesBtn').prop('disabled', true).text('Wait...');
                },
                success: function(response) {
                    $('.saveChangesBtn').prop('disabled', false).text('Save Changes');
                    $("#addNewStaffModalMain").modal('hide');


                    if (loadChatsInterval) {
                        clearInterval(loadChatsInterval);
                    }
                    firstLoad = 0;
                    get_chat(flight_id);
                    playSendMessageBeep();
                    toggleTabButton();
                    seenMessage(flight_id);
                    loadChatsInterval = setInterval(function() {
                        get_chat(flight_id);
                    }, 5000);


                },
                error: function() {
                    alert('Error occurred.');
                },
            });

        }


    }

    // Remove Staff
    function staff_remove(button) {
        const employeeId = $(button).data('id');

        // Confirm before removal
        if (!confirm("Are you sure you want to remove this employee from the roster?")) {
            return;
        }

        $.ajax({
            url: 'flight-comm/staff_remove',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: employeeId
            },
            success: function(response) {
                $("#addNewStaffModalMain").modal('hide');
                if (loadChatsInterval) {
                    clearInterval(loadChatsInterval);
                }
                firstLoad = 0;
                get_chat(flight_id);
                playSendMessageBeep();
                toggleTabButton();
                seenMessage(flight_id);
                // get_attach(flight_id);
                loadChatsInterval = setInterval(function() {
                    get_chat(flight_id);
                }, 5000);
            },
            error: function(xhr) {
                alert('An error occurred. Please try again.');

            }
        });

    }
    /*
    FOR TRC
    */
    var trcFieldsArray = [];
    $(document).ready(function() {

        $(document).on("change",
            "#aircraft_type_id_trc, #before_arrival, #before_departure, #after_departure, #aircraft_id_trc, #gate_trc, #stand_trc, #baggage_belt_trc, #trc_name, #trc_mobile, #trc_remarks, #crew, #pantry, #dow, #doi_trc, #mtow, #rtow, #eet, #block, #taxi,#tof_fuel,#trip, #captain",
            function() {
                const fieldName = $(this).attr('name');
                const fieldValue = $(this).val();

                const existingFieldIndex = trcFieldsArray.findIndex(field => field.name === fieldName);

                if (existingFieldIndex > -1) {
                    trcFieldsArray[existingFieldIndex].value = fieldValue;
                } else {
                    trcFieldsArray.push({
                        name: fieldName,
                        value: fieldValue
                    });
                }
            });
    });

    function trc_save() {
        trcFieldsArray.push({
            name: 'flight_id',
            value: flight_id
        });
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: 'POST',
            url: 'flight-comm/trc_save',
            data: trcFieldsArray,
            beforeSend: function() {
                $('.saveChangesBtn').prop('disabled', true).text('Wait...');
            },
            success: function(response) {
                trcFieldsArray = [];
                $('.saveChangesBtn').prop('disabled', false).text('Save Changes');
                if (response.status == 'success') {
                    if (loadChatsInterval) {
                        clearInterval(loadChatsInterval);
                    }
                    firstLoad = 0;
                    get_chat(flight_id);
                    playSendMessageBeep();
                    toggleTabButton();
                    seenMessage(flight_id);
                    // get_attach(flight_id);
                    loadChatsInterval = setInterval(function() {
                        get_chat(flight_id);
                    }, 5000);
                }
            },
            error: function() {
                alert('Error occurred.');
            },
        });
    }
    /*
    FOR TRC
    */

    $(".kt_datepicker_8").flatpickr({
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true,
    });

    function get_attach(flight_id) {
        $.ajax({
            type: 'GET',
            url: 'flight-comm/get_attach',
            data: {
                flight_id: flight_id
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                jQuery('#append_here_attach').html(response);
            },
            error: function() {
                console.log("error in getting attach");
            },
        });
    }

    $(document).ready(function() {
        $("#toggleTab").hide();

        function getCurrentUTCTime() {
            const now = new Date();
            const hours = now.getUTCHours();
            const minutes = now.getUTCMinutes();
            const formattedHours = hours.toString().padStart(2, '0');
            const formattedMinutes = minutes.toString().padStart(2, '0');
            return `${formattedHours}:${formattedMinutes}`;
            return now.toUTCString();
        }

        $(document).on('click', '.getTimeButton', function() {
            const utcTime = getCurrentUTCTime();
            let parentDiv = $(this).parent();
            parentDiv.find('.utcTimeInput').val(utcTime).change();
        });

        $(document).on('click', '#loadFlightCommsPic', function() {
            var flight_id = getQueryParam('flight_id');
            get_attach(flight_id);
        });

        $(document).on('click', '#fhrTab', function() {
            var flight_id = getQueryParam('flight_id');

            $.ajax({
                type: 'GET',
                url: 'flight-comm/get_fhr_form',
                data: {
                    flight_id: flight_id
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    jQuery('#fhrForm').html(response);
                },
                error: function() {
                    console.log("error in getting attach");
                },
            });
        });

        $(document).on('click', '#ptsTab', function() {
            var flight_id = getQueryParam('flight_id');

            $.ajax({
                type: 'GET',
                url: 'flight-comm/get_pts_form',
                data: {
                    flight_id: flight_id
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    jQuery('#ptsForm').html(response);
                    $(".kt_datepicker_8").flatpickr({
                        enableTime: true,
                        noCalendar: true,
                        dateFormat: "H:i",
                        time_24hr: true,
                    });


                },
                error: function() {
                    console.log("error in getting attach");
                },
            });
        });

        // Click On Staff Tab
        $(document).on('click', '#staffTab', function() {
            var flightId = getQueryParam('flight_id');

            $.ajax({
                type: 'GET',
                url: '/flight-comm/addStaffData', // Adjust the URL as necessary
                data: {
                    flight_id: flightId,

                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                success: function(response) {
                    $("#addNewStaffFormBody").html(response); // Populate the modal body
                    $("#addNewStaffModalMain").modal('show'); // Show the modal

                    initDateTimePicker();

                    $('.staff_employees').multiselect({
                        columns: 1,
                        texts: {
                            placeholder: 'Select',
                            search: 'Search'
                        },
                        width: '100%',
                        search: true, // Enable search
                        selectAll: true // Enable "Select All" option
                    });
                },
                error: function(xhr, status, error) {
                    alert("Failed to fetch staff data. Please try again.");
                }

            });

        });

        // Append Employee





        function initDateTimePicker() {
            $(".datetimepicker-input").datetimepicker({
                format: 'Y-m-d H:i',
                step: 5,
                closeOnDateSelect: true,
                onChangeDateTime: function(ct, $i) {
                    var formattedDate = moment(ct).format("DD H:mm");
                    if (formattedDate !== "Invalid date") {
                        $(this).parent().find('.datetimepicker-view.active').focus().html(
                            formattedDate).blur();
                    }
                    $(this).parent().find('.datetimepicker-view.active').css({
                        'display': 'flex',
                        'align-items': 'center'
                    });
                    $(this).parent().find('.datetimepicker-view.active').removeClass('active');
                    $(this).parent().find('.datetimepicker-input.active').attr('type', 'hidden');
                }
            });
        }




    });
</script>

<style>
    /* Popup Image Container */
    .popup-img-container {
        position: relative;
        text-align: center;
    }

    .nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: rgba(0, 0, 0, 0.5);
        color: white;
        font-size: 2rem;
        border: none;
        cursor: pointer;
        padding: 10px;
        z-index: 1;
    }

    #prevImage {
        left: 10px;
        /* Position the "Previous" button to the left */
    }

    #nextImage {
        right: 10px;
        /* Position the "Next" button to the right */
    }

    #popupImage {
        max-width: 100%;
        max-height: 70vh;
        object-fit: contain;
    }
</style>
