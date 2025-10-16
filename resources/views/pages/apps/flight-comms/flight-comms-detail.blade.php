@php
    $time_label = '';
    $date_time = '';
    $time_label_color = 'lightBlueBtn';
    $std_show = '';
    $sta_show = '';

    // ==== Departure Section ====
    if (in_array($flight_details['departure_airport_id'], $h_airports)) {
        $std =
            !empty($flight_details['flight']['std']['day_time']) && $flight_details['flight']['std']['day_time'] != '--'
                ? $flight_details['flight']['std']['day_time']
                : '';

        $etd =
            !empty($flight_details['flight']['etd']['day_time']) && $flight_details['flight']['etd']['day_time'] != '--'
                ? $flight_details['flight']['etd']['day_time']
                : '';

        $atd =
            !empty($flight_details['flight']['atd']['day_time']) && $flight_details['flight']['atd']['day_time'] != '--'
                ? $flight_details['flight']['atd']['day_time']
                : '';

        $std_show = $std; // 👈 STD always show for departure


        if (!empty($atd)) {
            $time_label = 'ATD';
            $date_time = $atd;
            if (!empty($std) && $std != '--') {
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
        } elseif (!empty($etd)) {
            $time_label = 'ETD';
            $date_time = $etd;
            $time_label_color = 'yellowBtn';
        } elseif (!empty($std)) {
            $time_label = 'STA';
            $date_time = \Carbon\Carbon::createFromTimeString($flight_details['flight']['sta']['time'])->format(
                'd H:i',
            );
        }
    }

    // ==== Arrival Section ====
    elseif (in_array($flight_details['arrival_airport_id'], $h_airports)) {
        $sta =
            !empty($flight_details['flight']['sta']['day_time']) && $flight_details['flight']['sta']['day_time'] != '--'
                ? $flight_details['flight']['sta']['day_time']
                : '';

        $eta =
            !empty($flight_details['flight']['eta']['day_time']) && $flight_details['flight']['eta']['day_time'] != '--'
                ? $flight_details['flight']['eta']['day_time']
                : '';

        $ata =
            !empty($flight_details['flight']['ata']['day_time']) && $flight_details['flight']['ata']['day_time'] != '--'
                ? $flight_details['flight']['ata']['day_time']
                : '';

        $sta_show = $sta; // 👈 STA always show for arrival

        if (!empty($ata)) {
            $time_label = 'ATA';
            $date_time = $ata;
            if (!empty($sta) && $sta != '--') {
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
        } elseif (!empty($eta)) {
            $time_label = 'ETA';
            $date_time = $eta;
            $time_label_color = 'yellowBtn';
        } elseif (!empty($sta)) {
            $time_label = 'STD';
            $date_time = \Carbon\Carbon::createFromTimeString($flight_details['flight']['std']['time']);
        }
    }
@endphp

<div class="card" id="kt_chat_messenger">
    @php
        $flight = \App\Models\Admin\Flight::where('id', $flight_details['flight']['id'])->select('status')->first();
        $status = $flight->status ?? '';

    @endphp
    <div class="card-header p-2 pb-0" id="kt_chat_messenger_header">
        <div class="row w-100 inline-flex">
            <input type="hidden" id="flight_airport_id" value="{{ $flight_airport }}">
            <input type="hidden" id="airportIataIcao" value="{{ $airportIataIcao }}">
            <input type="hidden" id="flight_airline_id" value="{{ $flight_airline_id }}">



            <div class="col-lg-8 ps-5">
                <div class="d-flex">
                    <div class="w-100 mt-1">
                        @php
                            $gate = $flight_details['flight']['gate'] ?? null;
                            $pos = $flight_details['flight']['pos'] ?? null;
                        @endphp
                        <a class="rightPanelAirlineNo fweight500 fs-3 w-175px d-inline-flex me-1" target="_blank"
                            href="#">{{ $flight_details['flight']['flight_info'] }} |
                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}</a>
                        <span style="color:#11769e !important"
                            class="w-125px d-inline-flex me-1 fw-bold fs-6">{!! $flight_details['flight_comm_aircraft'] !!}</span>
                        <span style="color:#11769e !important" class="w-150px d-inline-flex me-1 fw-bold">
                            @if ($gate)
                                GATE: {{ $gate }}
                            @endif

                            @if ($gate && $pos)
                                &nbsp;|&nbsp;
                            @endif

                            @if ($pos)
                                POS: {{ $pos }}
                            @endif
                        </span>

                    </div>
                    <div class="d-flex w-25">
                        @if ($status == 'Cancelled')
                            <span class="badge badge-danger fs-6 mb-2">FLIGHT CANCELLED</span>
                        @endif
                    </div>
                </div>
                <div class="text-dark inline-flex mt-2">

                    @if (!empty($std_show))
                        <div class="badge h-20px lightBlueBtn" style="font-size:12px!important">
                            STD
                        </div>

                        <span class="ms-3 w-65px d-inline-flex"> {{ $std_show }}</span>
                    @endif

                    {{-- ==== Arrival STA Badge ==== --}}
                    @if (!empty($sta_show))
                        <div class="badge h-20px lightBlueBtn" style="font-size:12px!important">
                            STA
                        </div>
                        <span class="ms-3 w-65px d-inline-flex"> {{ $sta_show }}</span>
                    @endif

                    {{-- ==== Main Badge (ATD/ETD/ATA/ETA) ==== --}}
                    @if (!empty($time_label))
                        <div class="badge h-20px ms-1 {{ $time_label_color }}" style="font-size:12px!important">
                            {{ $time_label }}
                        </div>
                    @endif
                    <span class="ms-3 w-65px d-inline-flex"> {{ $date_time }}</span>
                    {{-- <span style="margin-left: 10px;color:#11769e !important">{!! $flight_details['flight_comms_second_row'] !!}</span> --}}

                        {{-- ==== TSAT / TOBT / CTOT ==== --}}
                        @if (!empty($flight_details['flight']['tsat']) || !empty($flight_details['flight']['tobt']) || !empty($flight_details['flight']['ctot']))
                            <span class="ms-3" style="color:#079bd6 !important; font-weight:600">
                                @if (!empty($flight_details['flight']['tsat']))
                                    TSAT {{ $flight_details['flight']['tsat'] }}
                                @endif

                                @if (!empty($flight_details['flight']['tobt']))
                                    @if (!empty($flight_details['flight']['tsat'])) | @endif
                                    TOBT {{ $flight_details['flight']['tobt'] }}
                                @endif

                                @if (!empty($flight_details['flight']['ctot']))
                                    @if (!empty($flight_details['flight']['tsat']) || !empty($flight_details['flight']['tobt'])) | @endif
                                    CTOT {{ $flight_details['flight']['ctot'] }}
                                @endif
                            </span>
                        @endif
                </div>
            </div>
            <div class="col">
                <div class="d-flex justify-content-between align-items-center">
                    <span style="color:#11769e !important"
                        class="ps-5 d-inline-flex gap-1 h-20px mt-1">{!! $flight_details['flight_com_capacity'] !!}</span>
                    @if (!empty($inbound_pairing_flight))
                        <a href="{{ url('/flight-comms-data?date=' . \Carbon\Carbon::parse($inbound_pairing_flight->scheduled_departure_time)->format('d-M-Y') . '&flight_id=' . $inbound_pairing_flight->flight_id . '&tab=arrival') }}"
                            class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 text-light deleteBtn mt-2  btn-active-danger btn-active-color-white">I/B
                            FLT
                            {{ $inbound_pairing_flight->flight_info }}</a>
                    @elseif(!empty($outbound_pairing_flight))
                        <a href="{{ url('/flight-comms-data?date=' . \Carbon\Carbon::parse($outbound_pairing_flight->scheduled_departure_time)->format('d-M-Y') . '&flight_id=' . $outbound_pairing_flight->flight_id . '&tab=departure') }}"
                            class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 text-light deleteBtn mt-2  btn-active-danger btn-active-color-white">O/B
                            FLT
                            {{ $outbound_pairing_flight->flight_info }}</a>
                    @endif
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span style="color:#11769e !important"
                        class="ps-5 d-inline-flex gap-1 h-20px mt-1">{!! $flight_details['flight_comms_actual_pax'] !!}</span>
                    <div class="h-30px"></div>
                </div>
            </div>
        </div>

        <ul class="nav nav-tabs nav-line-tabs mt-4 fs-6 d-block w-100" role="tablist">
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link active " data-bs-toggle="tab" href="#kt_tab_pane_0" aria-selected="true"
                    role="tab">Chat</a>
            </li>
            @can('TRC View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" id="upperTRC" href="#kt_tab_pane_1" aria-selected="false"
                        role="tab" tabindex="-1">TRC</a>
                </li>
            @endcan

            @can('CHECK IN View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" id="upperCKIN" href="#kt_tab_pane_2" aria-selected="false"
                        role="tab" tabindex="-1">CKIN</a>
                </li>
            @endcan

            @can('ARR View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" id="upperARR" href="#kt_tab_pane_3" aria-selected="false"
                        role="tab" tabindex="-1">ARR</a>
                </li>
            @endcan

            @can('PIC View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" id="loadFlightCommsPic" href="#kt_tab_pane_4"
                        aria-selected="false" role="tab" tabindex="-1">PIC</a>
                </li>
            @endcan

            @can('MVT View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'MVT') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_5" aria-selected="false" role="tab"
                        tabindex="-1">MVT</a>
                </li>
            @endcan

            @can('LDM View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'LDM') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_6" aria-selected="false" tabindex="-1"
                        role="tab">LDM</a>
                </li>
            @endcan

            @can('LIR View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'LIR') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_7" aria-selected="false" tabindex="-1"
                        role="tab">LIR</a>
                </li>
            @endcan


            @can('LDS View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'LDS') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_8" aria-selected="false" tabindex="-1"
                        role="tab">LDS</a>
                </li>
            @endcan

            @can('NOTOC View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'NOCTOC') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_9" aria-selected="false" tabindex="-1"
                        role="tab">NOTOC</a>
                </li>
            @endcan

            @can('CPM View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'CPM') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_10" aria-selected="false"
                        role="tab" tabindex="-1">CPM</a>
                </li>
            @endcan

            @can('PAL/CAL View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, ['PAL', 'CAL']) !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_11" aria-selected="false"
                        tabindex="-1" role="tab">PAL/CAL</a>
                </li>
            @endcan

            @can('PSM View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'PSM') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_12" aria-selected="false"
                        tabindex="-1" role="tab">PSM</a>
                </li>
            @endcan

            @can('PTM View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'PTM') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_13" aria-selected="false"
                        tabindex="-1" role="tab">PTM</a>
                </li>
            @endcan

            @can('SOD View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'SOD') !!}>
                    <a class="nav-link" data-bs-toggle="tab" id="loadFlightCommsSOD" href="#kt_tab_pane_14"
                        aria-selected="false" tabindex="-1" role="tab">SOD</a>
                </li>
            @endcan


        </ul>

        <button class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-1 text-light deleteBtn my-2 d-block btn-active-danger btn-active-color-white"
                data-bs-toggle="modal"
                data-bs-target="#limitationModel">
            A/C Limitations - OPDEF
        </button>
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
                        <div class="content container-fluid bootstrap snippets bootdey w-100 p-0 min-w-100 min-h-100">
                            <div class="row row-broken">

                                <div class="col-sm-12 col-xs-12 chat" tabindex="5001">
                                    <div class=" decor-default">
                                        <div class="chat-body" id="chat-body">


                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer pt-4c pb-0 px-2" id="kt_chat_messenger_footer">
                <div class="d-flex justify-content-around align-items-center">

                    <div class="d-flex align-items-center">
                        <button class="w-125px submitButton submitButton-info" onclick="toggleTabButton()"
                            type="button" data-kt-element="send">Update Info</button>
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
                    <button class="submitButton sendMsgBtn ms-4 px-2" onclick="chat()">Send</button>
                </div>
            </div>
            {{-- Bottom Tab --}}

            <div id="toggleTab" style="display:none;" style="height:280px;">
                <div
                    class="row d-flex align-items-center px-0 flightCommsLowerTab text-dark fw-bold border-0 m-2 my-0 rounded pb-0">
                    <div class="col-lg-10 col-md-12 col-sm-6 px-0">
                        <div class="d-flex align-items-center mt-2">
                            <ul class="nav nav-tabs nav-line-tabs mt-0" role="tablist" id="flightCommsTabs">
                                @can('TRC View')
                                    <li class="nav-item-inner" role="presentation">
                                        <a role="tab" aria-selected="false" href="#trc" data-bs-toggle="tab"
                                            class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 saveFlightCommsButton lightwatchTab ms-2 text-dark rounded border-0 active"
                                            tabindex="-1">TRC</a>
                                    </li>
                                @endcan

                                @can('CHECK IN View')
                                    <li class="nav-item-inner" role="presentation">
                                        <a role="tab" aria-selected="false" href="#chkin" data-bs-toggle="tab"
                                            class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 saveFlightCommsButton lightwatchTab ms-2 text-dark rounded border-0"
                                            tabindex="-1">CHECK
                                            IN</a>
                                    </li>
                                @endcan

                                @can('SSR View')
                                    <li class="nav-item-inner" role="presentation">
                                        <a role="tab" aria-selected="false" href="#ssr" data-bs-toggle="tab"
                                            class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 saveFlightCommsButton lightwatchTab ms-2 text-dark rounded border-0"
                                            tabindex="-1">SSR</a>
                                    </li>
                                @endcan

                                @can('ARR View')
                                    <li class="nav-item-inner" role="presentation">
                                        <a role="tab" aria-selected="true" href="#arr" data-bs-toggle="tab"
                                            class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 saveFlightCommsButton lightwatchTab ms-2 text-dark rounded border-0"
                                            tabindex="-1">ARR</a>
                                    </li>
                                @endcan

                                @can('PTS View')
                                    <li class="nav-item-inner" role="presentation">
                                        <a role="tab" aria-selected="false" href="#pts" data-bs-toggle="tab"
                                            id="ptsTab"
                                            class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 saveFlightCommsButton lightwatchTab ms-2 text-dark rounded border-0"
                                            tabindex="-1">PTS</a>
                                    </li>
                                @endcan

                                @can('DSR View')
                                    <li class="nav-item-inner" role="presentation">
                                        <a role="tab" aria-selected="false" href="#dsr" data-bs-toggle="tab"
                                            class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 saveFlightCommsButton lightwatchTab ms-2 text-dark rounded border-0"
                                            tabindex="-1">DSR</a>
                                    </li>
                                @endcan

                                @can('Flight Comms FHR View')
                                    <li class="nav-item-inner" role="presentation">
                                        <a role="tab" aria-selected="false" href="#fhr" data-bs-toggle="tab"
                                            class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 saveFlightCommsButton lightwatchTab ms-2 text-dark rounded border-0"
                                            id="fhrTab" tabindex="-1">FHR</a>
                                    </li>
                                @endcan

                                @can('Flight Comms STAFF View')
                                    <li class="nav-item-inner" role="presentation">
                                        <a role="tab" aria-selected="false" href="#staff" data-bs-toggle="tab"
                                            class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 saveFlightCommsButton lightwatchTab ms-2 text-dark rounded border-0"
                                            tabindex="-1" id="staffTab">STAFF</a>
                                    </li>
                                @endcan

                                @can('Flight Comms OCC View')
                                    <li class="nav-item-inner" role="presentation">
                                        <a role="tab" aria-selected="false" href="#occ" data-bs-toggle="tab"
                                            class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 saveFlightCommsButton lightwatchTab ms-2 text-dark rounded border-0"
                                            tabindex="-1">OCC</a>
                                    </li>
                                @endcan

                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 pe-0">
                        <div class="d-flex  float-end">
                            <button
                                class="submitButton chatSaveChangesTop saveChangesBtn submitButton-green w-100px ">Save
                                Changes
                            </button>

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


                    @can('TRC View')
                        {{-- TRC Begin --}}
                        @include('pages.apps.flight-comms.partials.trc_bottom')
                        {{-- TRC End --}}
                    @endcan


                    @can('CHECK IN View')
                        {{-- Check In Botton  start --}}
                        @include('pages.apps.flight-comms.partials.check_in_bottom')
                        {{-- Check In Botton  end  --}}
                    @endcan

                    @can('SSR View')
                        {{-- SSR Begin --}}
                        @include('pages.apps.flight-comms.partials.srs_bottom')
                        {{-- SSR Begin --}}
                    @endcan




                    @can('ARR View')
                        {{-- Arr Begin --}}
                        @include('pages.apps.flight-comms.partials.arr_bottom')
                        {{-- End Begin --}}
                    @endcan

                    @can('PTS View')
                        {{-- PTS Start --}}
                        <div class="tab-pane fade bg-color-white editable_div" id="pts" role="tabpanel">
                            <div id="ptsForm"></div>
                        </div>
                        {{--                    @include('pages.apps.flight-comms.partials.pts_bottom') --}}
                        {{-- PTS End --}}
                    @endcan

                    @can('DSR View')
                        {{-- DSR Begin --}}
                        @include('pages.apps.flight-comms.partials.dsr_bottom')
                        {{-- DSR Eend --}}
                    @endcan




                    @can('Flight Comms FHR View')
                        {{-- FHR Begin --}}
                        <div class="tab-pane fade bg-color-white editable_div" id="fhr" role="tabpanel">
                            <div id="fhrForm"></div>
                        </div>
                        {{--
                    @include('pages.apps.flight-comms.partials.fhr_bottom')
                    --}}
                        {{-- FHR End --}}
                    @endcan

                    @can('STAFF View')
                        {{-- STAFF Begin --}}
                        {{--                    @include('pages.apps.flight-comms.partials.staff_bottom') --}}
                        {{-- STAFF End --}}
                    @endcan


                    @can('Flight Comms OCC View')
                        {{-- OCC Begin --}}
                        @include('pages.apps.flight-comms.partials.occ_bottom')
                        {{-- OCC End --}}
                    @endcan

                </div>

            </div>
        </div>

        <div class="upperTrc tab-pane px-2" id="kt_tab_pane_1">
            <div id="trcForm"></div>
        </div>

        <div class="upperCkin tab-pane px-2 pb-5" id="kt_tab_pane_2">
            <div id="ckinForm"></div>
        </div>

        <div class="upperLdm tab-pane p-2" id="kt_tab_pane_3">
            <div id="arrupperForm"></div>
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

            </div>
        </div>
        <div class="upperLdm tab-pane scroller" id="kt_tab_pane_7">
            <div class="min-h-100px fs-8 m-3 mb-2">
                @forelse($flight_messages->where('message_type','LIR') as $message)
                    <div class="popupYellowBody ldm-body p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 lir-body p-3 mb-2">No LIR data available</div>
                @endforelse
            </div>
        </div>
        <div class="upperLdm tab-pane scroller" id="kt_tab_pane_8">
            <div class="min-h-100px fs-8 m-3 mb-2">
                @forelse($flight_messages->where('message_type','LDS') as $message)
                    <div class="popupYellowBody ldm-body p-3 mb-2">
                        <pre class="bg-transparent fs-8">{!! $message['message'] !!}</pre>
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 lds-body p-3 mb-2">No LDS data available</div>
                @endforelse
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
            <div class="min-h-100px fs-8 m-3 mb-2">
                @forelse($flight_messages->where('message_type','CPM') as $message)
                    <div class="popupYellowBody ldm-body p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 cpm-body p-3 mb-2">No CPM data available</div>
                @endforelse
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

            </div>
        </div>
        <div class="upperLdm tab-pane" id="kt_tab_pane_14">
            <div id="sodForm"></div>
        </div>


    </div>

    <div class="modal fade" id="attchmentModal" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light w-75">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Attachment
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">

                    <input type="hidden" id="attach_flight_id" value="{{ $flight_details['flight']['id'] }}">

                    <select id="type" name="type" class="input rounded py-2">
                        <option selected disabled>Select Type</option>
                        <option value="Cargo">CARGO</option>
                        <option value="Ckin">CKIN</option>
                        <option value="Docs">DOCS</option>
                        <option value="Fpln">FPLN</option>
                        <option value="Fuel">FUEL</option>
                        <option value="Gate">GATE</option>
                        <option value="Lds">LDS</option>
                        <option value="Lir">LIR</option>
                        <option value="Mics">MICS</option>
                        <option value="Notoc">NOTOC</option>
                        <option value="Ramp">RAMP</option>
                    </select>
                    <input id="file" name="file" type="file" class="input rounded mt-7" />
                    <div class="input-group mt-7">
                        <textarea class="input rounded " id="message_attach"> </textarea>
                        <label class="user-label">Message</label>
                    </div>
                </div>
                <div class="modal-footer py-4">
                    <button class="submitButton  w-80px submitButton-green attachSendBtn"
                        onclick="attach_send()">Attach</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="cateringModal" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Catering
                    </h5>

                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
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
                                                <td class="border-0 d-none"></td>
                                            @endif

                                            @if ($flight_details['flight']['capacity_j'] != null)
                                                <td class="border-0">J</td>
                                            @elseif($flight_details['flight']['capacity_c'] != null)
                                                <td class="border-0">C</td>
                                            @else
                                                <td class="border-0 d-none"></td>
                                            @endif

                                            @if ($flight_details['flight']['capacity_s'] != null)
                                                <td class="border-0">S</td>
                                            @elseif($flight_details['flight']['capacity_w'] != null)
                                                <td class="border-0">W</td>
                                            @else
                                                <td class="border-0 d-none"></td>
                                            @endif

                                            @if ($flight_details['flight']['capacity_m'] != null)
                                                <td class="border-0">M</td>
                                            @elseif($flight_details['flight']['capacity_y'] != null)
                                                <td class="border-0">Y</td>
                                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                                <td class="border-0">Y</td>
                                            @else
                                                <td class="border-0 d-none"></td>
                                            @endif

                                            <td class="border-0 fw-bold">Total</td>
                                            <td class="border-0">INF</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $catering_row1_total = 0;
                                        @endphp
                                        <tr>
                                            <td class="fs-9 text-dark text-nowrap border-0">
                                                STD MEAL
                                            </td>
                                            @if ($flight_details['flight']['capacity_f'] != null)
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="std-input f-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['catering']['std_meal_f'] }}"
                                                        id="std_meal_f">

                                                    @php
                                                        $catering_row1_total += is_numeric(
                                                            $flight_details['flight']['catering']['std_meal_f'],
                                                        )
                                                            ? $flight_details['flight']['catering']['std_meal_f']
                                                            : 0;
                                                    @endphp

                                                </td>
                                            @else
                                                <td class="border-0 d-none"></td>
                                            @endif


                                            @if ($flight_details['flight']['capacity_j'] != null)
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="std-input c-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['catering']['std_meal_c'] }}"
                                                        id="std_meal_c">
                                                    @php
                                                        $catering_row1_total += is_numeric(
                                                            $flight_details['flight']['catering']['std_meal_c'],
                                                        )
                                                            ? $flight_details['flight']['catering']['std_meal_c']
                                                            : 0;
                                                    @endphp

                                                </td>
                                            @elseif($flight_details['flight']['capacity_c'] != null)
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="std-input c-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['catering']['std_meal_c'] }}"
                                                        id="std_meal_c">
                                                    @php
                                                        $catering_row1_total += is_numeric(
                                                            $flight_details['flight']['catering']['std_meal_c'],
                                                        )
                                                            ? $flight_details['flight']['catering']['std_meal_c']
                                                            : 0;
                                                    @endphp

                                                </td>
                                            @else
                                                <td class="border-0 d-none"></td>
                                            @endif


                                            @if ($flight_details['flight']['capacity_s'] != null)
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="std-input w-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['catering']['std_meal_w'] }}"
                                                        id="std_meal_w">

                                                    @php
                                                        $catering_row1_total += is_numeric(
                                                            $flight_details['flight']['catering']['std_meal_w'],
                                                        )
                                                            ? $flight_details['flight']['catering']['std_meal_w']
                                                            : 0;
                                                    @endphp

                                                </td>
                                            @elseif($flight_details['flight']['capacity_w'] != null)
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="std-input w-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['catering']['std_meal_w'] }}"
                                                        id="std_meal_w">

                                                    @php
                                                        $catering_row1_total += is_numeric(
                                                            $flight_details['flight']['catering']['std_meal_w'],
                                                        )
                                                            ? $flight_details['flight']['catering']['std_meal_w']
                                                            : 0;
                                                    @endphp

                                                </td>
                                            @else
                                                <td class="border-0 d-none"></td>
                                            @endif

                                            @if ($flight_details['flight']['capacity_m'] != null)
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="std-input y-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['catering']['std_meal_y'] }}"
                                                        id="std_meal_y">

                                                    @php
                                                        $catering_row1_total += is_numeric(
                                                            $flight_details['flight']['catering']['std_meal_y'],
                                                        )
                                                            ? $flight_details['flight']['catering']['std_meal_y']
                                                            : 0;
                                                    @endphp

                                                </td>
                                            @elseif($flight_details['flight']['capacity_y'] != null)
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="std-input y-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['catering']['std_meal_y'] }}"
                                                        id="std_meal_y">

                                                    @php
                                                        $catering_row1_total += is_numeric(
                                                            $flight_details['flight']['catering']['std_meal_y'],
                                                        )
                                                            ? $flight_details['flight']['catering']['std_meal_y']
                                                            : 0;
                                                    @endphp

                                                </td>
                                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="std-input y-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['catering']['std_meal_y'] }}"
                                                        id="std_meal_y">

                                                    @php
                                                        $catering_row1_total += is_numeric(
                                                            $flight_details['flight']['catering']['std_meal_y'],
                                                        )
                                                            ? $flight_details['flight']['catering']['std_meal_y']
                                                            : 0;
                                                    @endphp

                                                </td>
                                            @else
                                                <td class="border-0 d-none"></td>
                                            @endif

                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $catering_row1_total == 0 ? '-' : $catering_row1_total }}"
                                                    id="std_total" disabled>
                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="inf-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['catering']['std_meal_inf'] }}"
                                                    id="std_meal_inf">

                                            </td>
                                        </tr>

                                        <tr>
                                            @php
                                                $catering_row2_total = 0;
                                            @endphp
                                            <td class="fs-9 text-dark text-nowrap border-0">
                                                SPCL MEAL
                                            </td>
                                            @if ($flight_details['flight']['capacity_f'] != null)
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="spcl-input f-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['catering']['spcl_meal_f'] }}"
                                                        id="spcl_meal_f">

                                                    @php
                                                        $catering_row2_total += is_numeric(
                                                            $flight_details['flight']['catering']['spcl_meal_f'],
                                                        )
                                                            ? $flight_details['flight']['catering']['spcl_meal_f']
                                                            : 0;
                                                    @endphp

                                                </td>
                                            @else
                                                <td class="border-0 d-none"></td>
                                            @endif
                                            @if ($flight_details['flight']['capacity_j'] != null)
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="spcl-input c-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['catering']['spcl_meal_c'] }}"
                                                        id="spcl_meal_c">
                                                    @php
                                                        $catering_row2_total += is_numeric(
                                                            $flight_details['flight']['catering']['spcl_meal_c'],
                                                        )
                                                            ? $flight_details['flight']['catering']['spcl_meal_c']
                                                            : 0;
                                                    @endphp

                                                </td>
                                            @elseif($flight_details['flight']['capacity_c'] != null)
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="spcl-input c-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['catering']['spcl_meal_c'] }}"
                                                        id="spcl_meal_c">
                                                    @php
                                                        $catering_row2_total += is_numeric(
                                                            $flight_details['flight']['catering']['spcl_meal_c'],
                                                        )
                                                            ? $flight_details['flight']['catering']['spcl_meal_c']
                                                            : 0;
                                                    @endphp

                                                </td>
                                            @else
                                                <td class="border-0 d-none"></td>
                                            @endif
                                            @if ($flight_details['flight']['capacity_s'] != null)
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="spcl-input w-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['catering']['spcl_meal_w'] }}"
                                                        id="spcl_meal_w">
                                                    @php
                                                        $catering_row2_total += is_numeric(
                                                            $flight_details['flight']['catering']['spcl_meal_w'],
                                                        )
                                                            ? $flight_details['flight']['catering']['spcl_meal_w']
                                                            : 0;
                                                    @endphp

                                                </td>
                                            @elseif($flight_details['flight']['capacity_w'] != null)
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="spcl-input w-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['catering']['spcl_meal_w'] }}"
                                                        id="spcl_meal_w">
                                                    @php
                                                        $catering_row2_total += is_numeric(
                                                            $flight_details['flight']['catering']['spcl_meal_w'],
                                                        )
                                                            ? $flight_details['flight']['catering']['spcl_meal_w']
                                                            : 0;
                                                    @endphp

                                                </td>
                                            @else
                                                <td class="border-0 d-none"></td>
                                            @endif
                                            @if ($flight_details['flight']['capacity_m'] != null)
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="spcl-input y-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['catering']['spcl_meal_y'] }}"
                                                        id="spcl_meal_y">
                                                    @php
                                                        $catering_row2_total += is_numeric(
                                                            $flight_details['flight']['catering']['spcl_meal_y'],
                                                        )
                                                            ? $flight_details['flight']['catering']['spcl_meal_y']
                                                            : 0;
                                                    @endphp

                                                </td>
                                            @elseif($flight_details['flight']['capacity_y'] != null)
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="spcl-input y-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['catering']['spcl_meal_y'] }}"
                                                        id="spcl_meal_y">
                                                    @php
                                                        $catering_row2_total += is_numeric(
                                                            $flight_details['flight']['catering']['spcl_meal_y'],
                                                        )
                                                            ? $flight_details['flight']['catering']['spcl_meal_y']
                                                            : 0;
                                                    @endphp

                                                </td>
                                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="spcl-input y-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['catering']['spcl_meal_y'] }}"
                                                        id="spcl_meal_y">
                                                    @php
                                                        $catering_row2_total += is_numeric(
                                                            $flight_details['flight']['catering']['spcl_meal_y'],
                                                        )
                                                            ? $flight_details['flight']['catering']['spcl_meal_y']
                                                            : 0;
                                                    @endphp

                                                </td>
                                            @else
                                                <td class="border-0 d-none"></td>
                                            @endif
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $catering_row2_total == 0 ? '-' : $catering_row2_total }}"
                                                    id="spcl_total" disabled>

                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="inf-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['catering']['spcl_meal_inf'] }}"
                                                    id="spcl_meal_inf">

                                            </td>
                                        </tr>

                                        <tr>
                                            @php
                                                $catering_total = 0;
                                            @endphp
                                            <td class="fs-9 text-dark border-0">Total</td>
                                            @if ($flight_details['flight']['capacity_f'] != null)
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        $std_meal_f = is_numeric(
                                                            $flight_details['flight']['catering']['std_meal_f'],
                                                        )
                                                            ? $flight_details['flight']['catering']['std_meal_f']
                                                            : 0;
                                                        $spcl_meal_f = is_numeric(
                                                            $flight_details['flight']['catering']['spcl_meal_f'],
                                                        )
                                                            ? $flight_details['flight']['catering']['spcl_meal_f']
                                                            : 0;
                                                        $total_value = $std_meal_f + $spcl_meal_f;
                                                        $catering_total += $total_value;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        id="f_total"
                                                        class="cat-total border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}" disabled>
                                                </td>
                                            @else
                                                <td class="border-0 d-none"></td>
                                            @endif


                                            @if ($flight_details['flight']['capacity_j'] != null)
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        $std_meal_c = is_numeric(
                                                            $flight_details['flight']['catering']['std_meal_c'],
                                                        )
                                                            ? $flight_details['flight']['catering']['std_meal_c']
                                                            : 0;
                                                        $spcl_meal_c = is_numeric(
                                                            $flight_details['flight']['catering']['spcl_meal_c'],
                                                        )
                                                            ? $flight_details['flight']['catering']['spcl_meal_c']
                                                            : 0;
                                                        $total_value = $std_meal_c + $spcl_meal_c;
                                                        $catering_total += $total_value;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        id="c_total"
                                                        class="cat-total border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}" disabled>
                                                </td>
                                            @elseif($flight_details['flight']['capacity_c'] != null)
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        $std_meal_c = is_numeric(
                                                            $flight_details['flight']['catering']['std_meal_c'],
                                                        )
                                                            ? $flight_details['flight']['catering']['std_meal_c']
                                                            : 0;
                                                        $spcl_meal_c = is_numeric(
                                                            $flight_details['flight']['catering']['spcl_meal_c'],
                                                        )
                                                            ? $flight_details['flight']['catering']['spcl_meal_c']
                                                            : 0;
                                                        $total_value = $std_meal_c + $spcl_meal_c;
                                                        $catering_total += $total_value;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        id="c_total"
                                                        class="cat-total border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}" disabled>
                                                </td>
                                            @else
                                                <td class="border-0 d-none"></td>
                                            @endif


                                            @if ($flight_details['flight']['capacity_s'] != null)
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        $std_meal_w = is_numeric(
                                                            $flight_details['flight']['catering']['std_meal_w'],
                                                        )
                                                            ? $flight_details['flight']['catering']['std_meal_w']
                                                            : 0;
                                                        $spcl_meal_w = is_numeric(
                                                            $flight_details['flight']['catering']['spcl_meal_w'],
                                                        )
                                                            ? $flight_details['flight']['catering']['spcl_meal_w']
                                                            : 0;
                                                        $total_value = $std_meal_w + $spcl_meal_w;
                                                        $catering_total += $total_value;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        id="w_total"
                                                        class="cat-total border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}" disabled>
                                                </td>
                                            @elseif($flight_details['flight']['capacity_w'] != null)
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        $std_meal_w = is_numeric(
                                                            $flight_details['flight']['catering']['std_meal_w'],
                                                        )
                                                            ? $flight_details['flight']['catering']['std_meal_w']
                                                            : 0;
                                                        $spcl_meal_w = is_numeric(
                                                            $flight_details['flight']['catering']['spcl_meal_w'],
                                                        )
                                                            ? $flight_details['flight']['catering']['spcl_meal_w']
                                                            : 0;
                                                        $total_value = $std_meal_w + $spcl_meal_w;
                                                        $catering_total += $total_value;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        id="w_total"
                                                        class="cat-total border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}" disabled>
                                                </td>
                                            @else
                                                <td class="border-0 d-none"></td>
                                            @endif

                                            @if ($flight_details['flight']['capacity_m'] != null)
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        $std_meal_y = is_numeric(
                                                            $flight_details['flight']['catering']['std_meal_y'],
                                                        )
                                                            ? $flight_details['flight']['catering']['std_meal_y']
                                                            : 0;
                                                        $spcl_meal_y = is_numeric(
                                                            $flight_details['flight']['catering']['spcl_meal_y'],
                                                        )
                                                            ? $flight_details['flight']['catering']['spcl_meal_y']
                                                            : 0;
                                                        $total_value = $std_meal_y + $spcl_meal_y;
                                                        $catering_total += $total_value;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        id="y_total"
                                                        class="cat-total border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}" disabled>
                                                </td>
                                            @elseif($flight_details['flight']['capacity_y'] != null)
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        $std_meal_y = is_numeric(
                                                            $flight_details['flight']['catering']['std_meal_y'],
                                                        )
                                                            ? $flight_details['flight']['catering']['std_meal_y']
                                                            : 0;
                                                        $spcl_meal_y = is_numeric(
                                                            $flight_details['flight']['catering']['spcl_meal_y'],
                                                        )
                                                            ? $flight_details['flight']['catering']['spcl_meal_y']
                                                            : 0;
                                                        $total_value = $std_meal_y + $spcl_meal_y;
                                                        $catering_total += $total_value;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        id="y_total"
                                                        class="cat-total border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}" disabled>
                                                </td>
                                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        $std_meal_y = is_numeric(
                                                            $flight_details['flight']['catering']['std_meal_y'],
                                                        )
                                                            ? $flight_details['flight']['catering']['std_meal_y']
                                                            : 0;
                                                        $spcl_meal_y = is_numeric(
                                                            $flight_details['flight']['catering']['spcl_meal_y'],
                                                        )
                                                            ? $flight_details['flight']['catering']['spcl_meal_y']
                                                            : 0;
                                                        $total_value = $std_meal_y + $spcl_meal_y;
                                                        $catering_total += $total_value;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        id="y_total"
                                                        class="cat-total border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}" disabled>
                                                </td>
                                            @else
                                                <td class="border-0 d-none"></td>
                                            @endif

                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    id="total_catering"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                    value="{{ $catering_total == 0 ? '-' : $catering_total }}"
                                                    disabled>
                                            </td>
                                            <td class="border-0 text-center">
                                                @php
                                                    $inf_total = 0;
                                                    $std_meal_inf = is_numeric(
                                                        $flight_details['flight']['catering']['std_meal_inf'],
                                                    )
                                                        ? $flight_details['flight']['catering']['std_meal_inf']
                                                        : 0;
                                                    $spcl_meal_inf = is_numeric(
                                                        $flight_details['flight']['catering']['spcl_meal_inf'],
                                                    )
                                                        ? $flight_details['flight']['catering']['spcl_meal_inf']
                                                        : 0;
                                                    $inf_total = $std_meal_inf + $spcl_meal_inf;
                                                @endphp

                                                <input type="text" name="text" autocomplete="off"
                                                    id="inf_total"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                    value="{{ $inf_total == 0 ? '-' : $inf_total }}" disabled>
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
                        <button type="button" class="submitButton catering-update">Update</button>
                        <button type="button" aria-hidden="true" class="submitButton submitButton-red"
                            data-bs-dismiss="modal" aria-label="Close">Back</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="viewAttachmentModal" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Attachment
                    </h5>

                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <div class="modal-body py-4 viewAttachmentBody">
                </div>
            </div>
        </div>
    </div>

    {{-- Show image pop up     --}}
    <div class="modal fade" id="viewImageModal" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Attachment
                    </h5>

                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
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

    {{-- Aircraft Limitation Model--}}
    <div class="modal fade" id="limitationModel" role="dialog" >
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <form id="aclimitForm">
                    @csrf
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            A/C Limitations - OPDEF
                        </h5>
                        <button type="button"
                                class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                                data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 mt-4 mb-3">
                                <label class="w-175px">A/C Limitations</label>
                                <div class="input-group">
                                    <textarea name="message" id="message" rows="4" class="form-control rounded"
                                              placeholder="Type your message here..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-4">
                        <button type="submit"
                                class="submitButton operatorBtn h-30px submitButton-green d-flex justify-content-between align-items-center">
                            Save <i class="fa-save fa-solid ms-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade addNewStaffModalMain" id="addNewStaffModalMain" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light modal-dialog-centered">
                <div class="modal-header w-100 darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="heading">Assign/edit Staff</span>
                    </h5>

                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <select id="airport" style="display: none;">
                    <option value="{{ $flight_airport }}" selected></option>
                </select>

                <input type="hidden" id="sendChat" value="1">

                <div class="modal-body py-4 addNewStaffFormBody" id="addNewStaffFormBody" style="width: 100%">




                </div>


            </div>
        </div>
    </div>

</div>
<script src="https://cdn.sheetjs.com/xlsx-latest/package/dist/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.4.2/mammoth.browser.min.js"></script>

<script>
     $(document).on('show.bs.modal', '.modal', function() {
                var scrollTop = $(window).scrollTop();
                $(this).css('top', scrollTop + 50 + 'px');
            });
            $(document).on('hidden.bs.modal', function() {
                if ($('.modal.show').length > 0) {
                    $('body').addClass('modal-open');
                }
            });
            $(document).ready(function() {
                $(".modal .modal-content").draggable({
                    handle: ".modal-header"
                });

                // Reset modal position when it is opened
                $('.modal').on('show.bs.modal', function() {
                    $(this).find('.modal-content').css({
                        top: '',
                        left: ''
                    });
                });
            });
    var flight_id;
    $(document).ready(function() {
        flight_id = document.getElementById('c_flight_id').value;
        ckin_web = document.getElementById('ckin_web').value;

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

    // Send chat message
    async function chat() {
        var chat_message = document.getElementById('chat_message');
        var flight_id = document.getElementById('c_flight_id').value;

        const message = chat_message.value.trim();
        if (message === '') return;

        const db = window.db;
        const chatRef = collection(db, 'chats', String(flight_id), 'messages');
        await addDoc(chatRef, {
            message: message,
            sender_id: userId,
            message_type: 'simple',
            created_at: new Date(),
            read_by: [userId]
        });

        chat_message.value = '';

    }


    // Save Aircarft Limitation

    $('#aclimitForm').on('submit', function (e) {
        e.preventDefault();

        let form = $(this);
        let flight_id = $('#c_flight_id').val();
        let message = $('#message').val().trim();

        if (message === '') {
            return;
        }

        $.ajax({
            url: 'limitations/store',
            type: "POST",
            data: form.serialize() + '&flight_id=' + flight_id,
            beforeSend: function() {
                $('.operatorBtn').prop('disabled', true).text('Saving...');
            },
            success: function (response) {
                if (response.success) {
                    $('#limitationModel').modal('hide');
                    form[0].reset();

                    (async () => {
                        try {
                            const db = window.db;
                            const chatRef = collection(db, 'chats', String(flight_id), 'messages');

                            await addDoc(chatRef, {
                                message: message,
                                sender_id: userId,       // make sure userId is set globally
                                message_type: 'limitation',
                                created_at: new Date(),
                                read_by: [userId]
                            });

                            // playSendMessageBeep(); // Firebase save successful
                        } catch (error) {
                            console.error("Firebase Error:", error);
                            alert("Firebase save failed.");
                        }
                    })();


                } else {
                    toastr.error(response.message || 'Failed to save.');
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                toastr.error('Something went wrong while saving.');
            },
            complete: function() {
                $('.operatorBtn').prop('disabled', false).html('Save <i class="fa-save fa-solid ms-2"></i>');
            }
        });
    });

    // Save TRC data

    var trcFieldsArray = [];
    $(document).ready(function() {

        $(document).on("change",
            "#aircraft_type_id_trc,#tsat,#tobt,#ctot, #uplifted,#altn, #before_arrival, #before_departure, #after_departure, #aircraft_id_trc, #gate_trc, #stand_trc, #baggage_belt_trc, #trc_name, #trc_mobile, #trc_remarks, #crew, #pantry, #dow, #doi_trc, #mtow, #rtow, #eet, #block, #taxi,#tof_fuel,#trip, #captain",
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

        const db = window.db;
        const chatRef = collection(db, 'chats', String(flight_id), 'messages');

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

                $('.saveChangesBtn').prop('disabled', false).text('Save Changes');

                if (response.success === false) {
                    return;
                }

                trcFieldsArray.push({
                    name: 'aircraft_type_icao',
                    value: response.aircraft_type_icao ?? ''
                }, {
                    name: 'aircraft_icao',
                    value: response.aircraft_icao ?? ''
                });


                (async () => {
                    try {
                        await addDoc(chatRef, {

                            message: trcFieldsArray,
                            message_type: 'trc',
                            sender_id: userId,
                            created_at: new Date(),
                            read_by: [userId]
                        });

                        toggleTabButton();
                        trcFieldsArray = [];

                        // playSendMessageBeep(); // Firebase save successful
                    } catch (error) {
                        console.error("Firebase Error:", error);
                        alert("Firebase save failed.");
                    }
                })();

            },
            error: function() {
                alert('Error occurred.');
            },
        });
    }

    // End TRC data

    // Save Check-in data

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

        $(document).on("change", "#gate_spvr", function() {
            const gateStaffArray = Array.from(this.selectedOptions);
            const gate_spvr = gateStaffArray.map(option => ({
                id: option.value,
                name: option.text
            }));

            const existingIndex = checkInFieldsArray.findIndex(field => field.name === 'gate_spvr');

            if (existingIndex !== -1) {
                checkInFieldsArray[existingIndex].value = JSON.stringify(gate_spvr);
            } else {
                checkInFieldsArray.push({
                    name: 'gate_spvr',
                    value: JSON.stringify(gate_spvr)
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

        $(document).on('click', '.catering-update', function() {
            $('#cateringModal').find('input').each(function() {
                const fieldName = $(this).attr('id'); // Use 'id' as field name
                const fieldValue = $(this).val() ||
                    ""; // Get the value or set to an empty string

                // Add the field to the array
                checkInFieldsArray.push({
                    name: fieldName,
                    value: fieldValue
                });
            });

            $('#cateringModal').modal('hide');
        });

        $(document).on("change",
            "#aircraft_type_id_ckin, #aircraft_id_ckin, #cfg_capacity_a_ci, #pax_type_jmp, #baggage_ckin_pcs, #baggage_ckin_wt, #baggage_gate_pcs, #baggage_gate_wt,  #cfg_capacity_c_ci, #cfg_capacity_j_ci, #cfg_capacity_w_ci, #cfg_capacity_s_ci, #cfg_capacity_y_ci, #cfg_capacity_m_ci, #aircraft_config_a, #aircraft_config_c, #aircraft_config_w, #aircraft_config_y1,#aircraft_config_y2, #gate_c_in, #stand_ci, #baggage_belt_ci, #ckin_secured, #secured_gate, #ckin_desk_no, #ckin_desk_used, #ckin_opened, #ckin_closed, #bdg_gate_opened, #bdg_gate_started, #bdg_gate_completed, #bdg_gate_closed, #spvr_remarks, #pax_a_booked, #pax_c_booked, #pax_w_booked, #pax_y_booked, #pax_inf_booked, #pax_a_actual, #pax_c_actual, #pax_w_actual, #pax_y_actual, #pax_inf_actual, #pax_jmp_actual, #pax_adults_actual, #pax_f_actual, #pax_ch_actual, #pax_inf_actual_pax, #oa, #ob, #oc, #od, #oe, #cargo_pcs, #cargo, #baggage_pcs, #baggage, #mail_pcs, #mail, #eic_pcs, #eic, #transit_pcs, #transit,#flight_special,#flight_booking_status,#flight_schedule_info,#flight_docs_check,#flight_ramp,#flight_other, #pax_m_actual",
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
            value: flight_id,
        }, {
            name: 'ckin_web',
            value: ckin_web,
        });

        const db = window.db;
        const chatRef = collection(db, 'chats', String(flight_id), 'messages');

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

                $('.saveChangesBtn').prop('disabled', false).text('Save Changes');

                if (response.success === false) {
                    return;
                }

                checkInFieldsArray.push({
                        name: 'aircraft_type_icao',
                        value: response.aircraft_type_icao ?? ''
                    }, {
                        name: 'aircraft_icao',
                        value: response.aircraft_icao ?? ''
                    }, {
                        name: 'capacity_f',
                        value: response.capacity_f
                    }, {
                        name: 'capacity_j',
                        value: response.capacity_j
                    }, {
                        name: 'capacity_c',
                        value: response.capacity_c
                    }, {
                        name: 'capacity_s',
                        value: response.capacity_s
                    }, {
                        name: 'capacity_w',
                        value: response.capacity_w
                    }, {
                        name: 'capacity_m',
                        value: response.capacity_m
                    }, {
                        name: 'capacity_y',
                        value: response.capacity_y
                    }, {
                        name: 'dep_iata',
                        value: response.dep_iata
                    }, {
                        name: 'arr_iata',
                        value: response.arr_iata
                    }, {
                        name: 'ckin_staff_names',
                        value: response.ckin_staff_names
                    }, {
                        name: 'gate_staff_names',
                        value: response.gate_staff_names
                    }, {
                        name: 'gate_spvr_staff_names',
                        value: response.gate_spvr_staff_names
                    }, {
                        name: 'spvr_names',
                        value: response.spvr_names
                    }


                );

                // console.log(checkInFieldsArray);

                (async () => {
                    try {
                        await addDoc(chatRef, {

                            message: checkInFieldsArray,
                            message_type: 'ckin',
                            sender_id: userId,
                            created_at: new Date(),
                            read_by: [userId]
                        });

                        toggleTabButton();
                        checkInFieldsArray = [];

                        // playSendMessageBeep(); // Firebase save successful
                    } catch (error) {
                        console.error("Firebase Error:", error);
                        alert("Firebase save failed.");
                    }
                })();

            },
            error: function() {
                alert('error occured .');
            },
        });
    }


    // Save SSR data
    function ssr_save() {
        var flight_id = document.getElementById('c_flight_id').value;

        var ssrData = {};
        $('.ssr_field input').each(function() {
            var fieldId = $(this).attr('id');
            var fieldValue = $(this).val();
            ssrData[fieldId] = fieldValue;
        });

        const db = window.db;
        const chatRef = collection(db, 'chats', String(flight_id), 'messages');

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

                if (response.success === false) {
                    return;
                }

                (async () => {
                    try {
                        await addDoc(chatRef, {

                            message: ssrData,
                            message_type: 'ssr',
                            sender_id: userId,
                            created_at: new Date(),
                            read_by: [userId]
                        });

                        toggleTabButton();
                        // playSendMessageBeep(); // Firebase save successful
                    } catch (error) {
                        console.error("Firebase Error:", error);
                        alert("Firebase save failed.");
                    }
                })();

                // playSendMessageBeep();

            },
            error: function() {
                alert('error occured .');
            },
        });
    }

    // Save ARR data
    function arr_save() {
        var flight_id = document.getElementById('c_flight_id').value;
        var lofo = document.getElementById('lofo').value;
        var lofo_remarks = document.getElementById('lofo_remarks').value;
        var start_time = document.getElementById('start_time').value;
        var end_time = document.getElementById('end_time').value;
        var mhb_ahl = document.getElementById('mhb_ahl').value;
        var ohd = document.getElementById('ohd').value;
        var dpr = document.getElementById('dpr').value;

        const db = window.db;
        const chatRef = collection(db, 'chats', String(flight_id), 'messages');

        var hasData = lofo || lofo_remarks || start_time || end_time || mhb_ahl || ohd || dpr;

        if (!hasData) {
            return;
        }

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

                (async () => {
                    try {
                        await addDoc(chatRef, {

                            message: {
                                lofo: lofo,
                                lofo_remarks: lofo_remarks,
                                start_time: start_time,
                                end_time: end_time,
                                mhb_ahl: mhb_ahl,
                                ohd: ohd,
                                dpr: dpr
                            },
                            message_type: 'arr',
                            sender_id: userId,
                            created_at: new Date(),
                            read_by: [userId]
                        });

                        toggleTabButton();
                        // playSendMessageBeep(); // Firebase save successful
                    } catch (error) {
                        console.error("Firebase Error:", error);
                        alert("Firebase save failed.");
                    }
                })();

            },
            error: function() {
                alert('error occured .');
            },
        });
    }

    // Save PTS Data in Firebase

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

        const db = window.db;
        const chatRef = collection(db, 'chats', String(flight_id), 'messages');

        // 🔁 Convert array to object for Firebase
        let ptsData = {};
        ptsFieldsArray.forEach(item => {
            if (item.name !== 'flight_id') {
                ptsData[item.name] = item.value;
            }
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

                $('.saveChangesBtn').prop('disabled', false).text('Save Changes');

                if (response.success === false) {
                    return;
                }
                console.log(ptsData);

                (async () => {
                    try {
                        await addDoc(chatRef, {

                            message: ptsData,
                            message_type: 'pts',
                            sender_id: userId,
                            created_at: new Date(),
                            read_by: [userId]
                        });

                        toggleTabButton();
                        ptsFieldsArray = [];
                        // playSendMessageBeep(); // Firebase save successful
                    } catch (error) {
                        console.error("Firebase Error:", error);
                        alert("Firebase save failed.");
                    }
                })();

            },
            error: function() {
                alert('Error occurred.');
            },
        });
    }

    // Save DSR data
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

        var hasData = flight_no || doi || date || pax_name || currency || amount || pnr || fop || service_type;

        if (!hasData) {
            return;
        }

        const db = window.db;
        const chatRef = collection(db, 'chats', String(flight_id), 'messages');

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
                const flightInfo = response.flight_info;

                (async () => {
                    try {
                        await addDoc(chatRef, {

                            message: {
                                flight_no: flightInfo,
                                doi: doi,
                                date: date,
                                pax_name: pax_name,
                                currency: currency,
                                amount: amount,
                                pnr: pnr,
                                fop: fop,
                                service_type: service_type
                            },
                            message_type: 'dsr',
                            sender_id: userId,
                            created_at: new Date(),
                            read_by: [userId]
                        });

                        toggleTabButton();
                        // playSendMessageBeep(); // Firebase save successful
                    } catch (error) {
                        console.error("Firebase Error:", error);
                        alert("Firebase save failed.");
                    }
                })();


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

    // Save FHR Data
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

        const db = window.db;
        const chatRef = collection(db, 'chats', String(flight_id), 'messages');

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

                if (response.success === false) {
                    return;
                }


                let fhrMessageData = {};
                fhrFormFieldArray.forEach(item => {
                    fhrMessageData[item.name] = item.value;
                });

                (async () => {
                    try {
                        await addDoc(chatRef, {

                            message: fhrMessageData,
                            message_type: 'fhr',
                            sender_id: userId,
                            created_at: new Date(),
                            read_by: [userId]
                        });

                        toggleTabButton();

                        // playSendMessageBeep(); // Firebase save successful
                    } catch (error) {
                        console.error("Firebase Error:", error);
                        alert("Firebase save failed.");
                    }
                })();

            },
            error: function() {
                alert('error occured .');
            },
        });
    }

    // Staff Save Button

    $(document).on('click', '#saveReportButton', function() {
        event.preventDefault();
        var services = $('input[name="employee_id[]"]').map(function() {
            return {
                service_id: $(this).data('service_id'),
                departure_service: $(this).data('departure_service'),
                arrival_service: $(this).data('arrival_service'),
                turnaround_service: $(this).data('turnaround_service'),
                employee_id: $(this).val(),
                department_id: $(this).data('department_id')
            };
        }).get();

        var serviceTimes = [];
        var totalElements = $('input[name="start_time_sla[]"]').length;
        for (var i = 0; i < totalElements; i++) {
            var startTimeSla = $('input[name="start_time_sla[]"]').eq(i).val();
            var startTimeAct = $('input[name="start_time_act[]"]').eq(i).val();
            var startTimePln = $('input[name="start_time_pln[]"]').eq(i).val();
            var releaseTimeSla = $('input[name="release_time_sla[]"]').eq(i).val();
            var releaseTimePln = $('input[name="release_time_pln[]"]').eq(i).val();
            var releaseTimeAct = $('input[name="release_time_act[]"]').eq(i).val();

            serviceTimes.push({
                startTimeSla: startTimeSla,
                startTimeAct: startTimeAct,
                startTimePln: startTimePln,
                releaseTimeSla: releaseTimeSla,
                releaseTimePln: releaseTimePln,
                releaseTimeAct: releaseTimeAct,
            });
        }
        $('#loader').show()
        $.ajax({
            url: '{{ route('flight_comm_staff_save') }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                _token: '{{ csrf_token() }}',
                airport_id: $('#airport').find(":selected").val(),
                date: $('.dateFilter').val(),
                airline_id: $('.airline_id').val(),
                flight_id: $('.flight_id').val(),
                flight_scheduled_arrival_time: $('.flight_scheduled_arrival_time').val(),
                flight_scheduled_departure_time: $('.flight_scheduled_departure_time')
                    .val(),
                services: services,
                serviceTimes: serviceTimes,
                sendChat: $('#sendChat').val(),

            },
            success: function(response) {
                toggleTabButton();
                saveStaffDataToFirebase(response, flight_id);

                $("#addNewStaffModalMain").modal('hide');
                var inputDate = $(".dateFilter").val();
                var airlines = jQuery('#airline').val();
                var airport = jQuery('#airport').val();
                customMethod(inputDate, airlines, airport);

            },
            error: function(xhr) {
                $('#loader').hide();
                // Handle error
                if (xhr.status === 422) {
                    let errors = JSON.parse(xhr.responseText).errors;
                    let errorMessage = '';
                    for (let key in errors) {
                        errorMessage += errors[key].join('<br>');
                    }
                    $('#reportResult').html('<div class="alert alert-danger">' +
                        errorMessage + '</div>');
                } else {
                    console.log(xhr.responseText);
                    alert('An error occurred. Please try again.');
                }
            }
        });
    });

    function saveStaffDataToFirebase(servicesData, flight_id) {
        const db = window.db;
        const chatRef = collection(db, 'chats', String(flight_id), 'messages');



        (async () => {
            try {
                await addDoc(chatRef, {
                    message: {
                        servicesData
                    },
                    message_type: 'staff',
                    sender_id: userId,
                    created_at: new Date(),
                    read_by: [userId]

                });

            } catch (error) {
                console.error("Firebase Error:", error);
                alert("Firebase save failed.");
            }
        })();
    }

    // Save OCC Data

    function occ_save() {

        var flight_id = document.getElementById('c_flight_id').value;
        var occ_web = document.getElementById('occ_web').value;
        var from = document.getElementById('occ_from').value;
        var to = document.getElementById('occ_to').value;
        var airline_id = document.getElementById('occ_airline_id').value;

        var flightNoSelect = document.getElementById('occ_flight_no_id');
        var selectedflightNo = Array.from(flightNoSelect.selectedOptions).map(option => option.value);

        var airportSelect = document.getElementById('occ_airport_id');
        var selectedAirports = Array.from(airportSelect.selectedOptions).map(option => option.value);

        var type_departure_arrival = document.getElementById('occ_type').value;

        var broadcast_message = document.getElementById('broadcast_message').value;

        const message = broadcast_message.trim();

        const db = window.db;
        const chatRef = collection(db, 'chats', String(flight_id), 'messages');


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
                web: occ_web
            },



            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                $('.saveChangesBtn').prop('disabled', true).text('Wait...');
            },
            success: function(response) {
                // document.getElementById('occ_date').value ='';

                $('.saveChangesBtn').prop('disabled', false).text('Save Changes');

                if (response.status) {

                    (async () => {
                        try {
                            await addDoc(chatRef, {

                                message: message,
                                message_type: 'occ',
                                sender_id: userId,
                                created_at: new Date(),
                                read_by: [userId]
                            });

                        } catch (error) {
                            console.error("Firebase Error:", error);
                            alert("Firebase save failed.");
                        }
                    })();


                    const flight_ids = response.flight_ids;


                    // 🧨 Now fire Firebase save loop for each flight_id
                    saveOccToFirebase(flight_ids, message);

                    toggleTabButton();

                    document.getElementById('occ_from').value = '';
                    document.getElementById('occ_to').value = '';
                    $('#occ_airline_id').val('').trigger('change');
                    $('#occ_flight_no_id').multiselect('reset');
                    $('#occ_airport_id').val('').trigger('change');
                    $('#occ_type').val('').trigger('change');
                    document.getElementById('broadcast_message').value = '';


                } else {
                    alert('No matching flights found.');
                }


            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                alert('An error occurred while saving.');
            },
        });
    }

    function saveOccToFirebase(flight_ids, message) {
        const occData = {
            message: message
        };

        flight_ids.forEach(async (flight_id) => {
            const db = window.db
            const chatRef = collection(db, 'chats', String(flight_id), 'messages');
            try {
                await addDoc(chatRef, {
                    message: message,
                    message_type: 'occ',
                    sender_id: userId,
                    created_at: new Date(),
                    read_by: [userId],
                    occ_data: occData
                });
            } catch (err) {
                console.error('Firebase error for flight:', flight_id, err);
            }
        });
    }

    // Configure toastr
    // toastr.options = {
    //     "closeButton": true,
    //     "debug": false,
    //     "newestOnTop": true,
    //     "progressBar": true,
    //     "positionClass": "toast-top-right",
    //     "preventDuplicates": false,
    //     "onclick": null,
    //     "showDuration": "300",
    //     "hideDuration": "1000",
    //     "timeOut": "5000",
    //     "extendedTimeOut": "1000",
    //     "showEasing": "swing",
    //     "hideEasing": "linear",
    //     "showMethod": "fadeIn",
    //     "hideMethod": "fadeOut"
    // };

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

        const db = window.db;
        const chatRef = collection(db, 'chats', String(flight_id), 'messages');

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

                if (response.success && response.message) {
                    toastr.success(response.message);
                }

                (async () => {
                    try {
                        await addDoc(chatRef, {

                            message: {
                                type: response.type,
                                file_path: response.file_path,
                                file_extension: response.file_extension,
                                message_attach: response.message_attach
                            },
                            message_type: 'attachment',
                            sender_id: userId,
                            created_at: new Date(),
                            read_by: [userId]
                        });

                        toggleTabButton();
                        // playSendMessageBeep(); // Firebase save successful
                    } catch (error) {
                        console.error("Firebase Error:", error);
                        alert("Firebase save failed.");
                    }
                })();
                // if (loadChatsInterval) {
                //     clearInterval(loadChatsInterval);
                // }
                // firstLoad = 0;
                // get_chat(flight_id);
                // playSendMessageBeep();
                // // toggleTabButton();
                // seenMessage(flight_id);
                // loadChatsInterval = setInterval(function() {
                //     get_chat(flight_id);
                // }, 5000);
            },
            error: function(xhr) {
                $('.attachSendBtn').prop('disabled', false).text('Attach');
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    toastr.error(xhr.responseJSON.message);
                } else {
                    toastr.error('An error occurred while sending chat.');
                }
            },
        });
    }



    // let markedChats = new Set();
    window.markedChats = window.markedChats || new Set();
    var readThrottleTimeout = null;

    async function get_chat(flight_id = "") {
        if (flight_id === "") {
            flight_id = $('#c_flight_id').val();
        }

        const db = window.db;
        const chatRef = collection(db, 'chats', String(flight_id), 'messages');
        const q = query(chatRef, orderBy('created_at'));
        const chatBox = document.getElementById("chat-body");

        onSnapshot(q, (snapshot) => {
            chatBox.innerHTML = '';
            let lastSenderId = null;

            snapshot.forEach(doc => {
                const msg = doc.data();
                const msg_id = doc.id;

                let html = '';
                switch (msg.message_type) {
                    case "simple":
                        html = simpleMessageView(msg, lastSenderId, msg_id, flight_id);
                        break;
                    case "limitation":
                        html = limitationMessageView(msg, lastSenderId, msg_id, flight_id);
                        break;
                    case "attachment":
                        html = attachmentMessageView(msg, lastSenderId);
                        break;
                    case "trc":
                        html = trcMessageView(msg, lastSenderId, msg_id, flight_id);
                        break;
                    case "ckin":
                        html = ckinMessageView(msg, lastSenderId);
                        break;
                    case "ssr":
                        html = ssrMessageView(msg, lastSenderId);
                        break;
                    case "arr":
                        html = arrMessageView(msg, lastSenderId);
                        break;
                    case "pts":
                        html = ptsMessageView(msg, lastSenderId);
                        break;
                    case "dsr":
                        html = dsrMessageView(msg, lastSenderId);
                        break;
                    case "fhr":
                        html = fhrMessageView(msg, lastSenderId);
                        break;
                    case "staff":
                        html = staffMessageView(msg, lastSenderId);
                        break;
                    case "occ":
                        html = occMessageView(msg, lastSenderId);
                        break;
                }

                chatBox.innerHTML += html;
                lastSenderId = msg.sender_id;
            });

            scrollToBottom();

            // ✅ Debounce the read marking to avoid spam writes
            clearTimeout(readThrottleTimeout);
            readThrottleTimeout = setTimeout(() => {
                markMessagesAsRead(String(flight_id), userId);
            }, 1200);
        });
    }

    async function markMessagesAsRead(flight_id, user_id) {
        if (markedChats.has(flight_id)) return;
        markedChats.add(flight_id);

        const db = window.db;
        const chatRef = collection(db, 'chats', flight_id, 'messages');
        const q = query(chatRef, orderBy("created_at", "desc"), limit(20));
        const snapshot = await getDocs(q);
        const batch = writeBatch(db);

        let updates = 0;

        snapshot.forEach((docSnap) => {
            const data = docSnap.data();
            const msgRef = doc(db, 'chats', flight_id, 'messages', docSnap.id);

            if (
                data.sender_id !== user_id &&
                Array.isArray(data.read_by) &&
                !data.read_by.includes(user_id)
            ) {
                batch.update(msgRef, {
                    read_by: arrayUnion(user_id)
                });
                updates++;
            }
        });

        if (updates > 0) {
            await batch.commit();
            console.log(`[Firestore] ✅ ${updates} messages marked as read.`);
        } else {
            console.log(`[Firestore] 💤 No unread messages found. Skipping write.`);
        }

        $(".msg-count-" + flight_id).html("");
    }


    // Simple Message view load From Firebase
    function simpleMessageView(msg, lastSenderId, msg_id, flight_id) {

        var html = "";

        var date = new Date(msg.created_at.seconds * 1000);
        var options = {
            day: '2-digit',
            month: 'short',
            year: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        };

        const sender = getUserById(msg.sender_id);



        var initials = sender.name
            .split(' ')
            .map(word => word.charAt(0).toUpperCase())
            .join('');

        var profile = initials;
        if (sender.avatar != null) {
            profile = `<img src="/uploads/avatar/${sender.avatar}" class="rounded-circle" alt="${sender.name}">`;
        }

        var formattedTime = new Intl.DateTimeFormat('en-GB', options).format(date).replace(',', '');

        // ✅ Only show name/airport if different from last message sender
        let nameHtml = '';
        if (lastSenderId !== msg.sender_id) {
            nameHtml =
                `<div class="name ${msg.sender_id == userId ? 'text-end' : 'text-start'}" style="border-bottom:1px solid #93BAF9 !important;padding-top: 3px;padding-bottom:3px ;font-size: 11px!important;">${sender.name} - ${sender.airport?.iata_code}</div>`;
        }

        let deleteBtn = '';
        const userType = "{{ auth()->user()->type }}";


        if (msg.sender_id == userId && msg_id) {
            // 🔁 Deleted message check
            const isDeleted = msg.is_deleted;
            const deletedByMe = msg.deleted_by === userId;

            let messageContent = '';
            if (isDeleted) {
                messageContent = '<em>You deleted this message</em>';
            } else {
                messageContent = msg.message; // Show actual content
            }

            deleteBtn = !isDeleted ? `<button class="btn btn-danger btn-sm delete-chat-btn position-absolute"
                             data-id="${msg_id}" data-flight="${flight_id}"
                             style="bottom: 5px; left: 5px; z-index: 10; padding: 3px 5px; font-size: 10px; border-radius: 50%; width: 20px; height: 20px;"
                             title="Delete Message">
                             <i class="fas fa-trash" style="font-size: 8px;"></i>
                        </button>` : '';

            html = `<div class="answer right float-end">
                        <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle"
                             style="background-color: #E6F6FE; color: #071437;border: 1px solid #93BAF9; font-weight: bold;">
                             ${profile} ${deleteBtn}
                        </div>
                        <div class="chat-message text text-dark">
                            ${nameHtml}
                            <div class="message-text p-1 rounded">${messageContent}</div>
                            <div class="text-end chat-datetime">${formattedTime}</div>
                        </div>
                    </div>`;

        } else {
            // 🛡️ Super admin sees all deleted messages
            let messageContent = '';

            if (msg.is_deleted) {
                if (userType === "super admin") {
                    messageContent = `<em>(Deleted)</em> ${msg.message}`;
                } else {
                    messageContent = '<em>This message was deleted</em>';
                }
            } else {
                messageContent = msg.message;
            }

            html = `<div class="answer left text-start float-start">
                        <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle"
                             style="background-color: #FFF4E8; color: #071437;border: 1px solid #bcbaae; font-weight: bold;">
                             ${profile}
                        </div>
                        <div class="chat-message text text-dark">
                            ${nameHtml}
                            <div class="message-text p-1 rounded">${messageContent}</div>
                            <div class="text-end chat-datetime">${formattedTime}</div>
                        </div>
                    </div>`;
        }

        return html;
    }


    $(document).on('click', '.delete-chat-btn', async function() {
        const messageId = $(this).data('id');
        const flightId = $(this).data('flight');


        const confirmDelete = confirm('Are you sure you want to delete this message?');
        if (!confirmDelete) return;

        try {
            const db = window.db;
            const messageRef = doc(db, 'chats', String(flightId), 'messages', String(messageId));

            await updateDoc(messageRef, {
                is_deleted: true,
                deleted_by: userId, // Make sure this is globally available
                deleted_at: new Date()
            });

            // Refresh chat
            if (typeof get_chat === 'function') {
                get_chat(flightId);
            }

        } catch (err) {
            alert('Failed to delete message');
        }
    });


    // Aircarft Limitation Message View
    function limitationMessageView(msg, lastSenderId, msg_id, flight_id) {

        var html = "";

        var date = new Date(msg.created_at.seconds * 1000);
        var options = {
            day: '2-digit',
            month: 'short',
            year: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        };

        const sender = getUserById(msg.sender_id);



        var initials = sender.name
            .split(' ')
            .map(word => word.charAt(0).toUpperCase())
            .join('');

        var profile = initials;
        if (sender.avatar != null) {
            profile = `<img src="/uploads/avatar/${sender.avatar}" class="rounded-circle" alt="${sender.name}">`;
        }

        var formattedTime = new Intl.DateTimeFormat('en-GB', options).format(date).replace(',', '');

        // ✅ Only show name/airport if different from last message sender
        let nameHtml = '';
        if (lastSenderId !== msg.sender_id) {
            nameHtml =
                `<div class="name ${msg.sender_id == userId ? 'text-end' : 'text-start'}" style="border-bottom:1px solid #93BAF9 !important;padding-top: 3px;padding-bottom:3px ;font-size: 11px!important;">${sender.name} - ${sender.airport?.iata_code}</div>`;
        }

        let deleteBtn = '';
        const userType = "{{ auth()->user()->type }}";


        if (msg.sender_id == userId && msg_id) {
            // 🔁 Deleted message check
            const isDeleted = msg.is_deleted;
            const deletedByMe = msg.deleted_by === userId;

            let messageContent = '';
            if (isDeleted) {
                messageContent = '<em>You deleted this message</em>';
            } else {
                messageContent = msg.message; // Show actual content
            }

            deleteBtn = !isDeleted ? `<button class="btn btn-danger btn-sm delete-chat-btn position-absolute"
                             data-id="${msg_id}" data-flight="${flight_id}"
                             style="bottom: 5px; left: 5px; z-index: 10; padding: 3px 5px; font-size: 10px; border-radius: 50%; width: 20px; height: 20px;"
                             title="Delete Message">
                             <i class="fas fa-trash" style="font-size: 8px;"></i>
                        </button>` : '';

            html = `<div class="answer right float-end">
                        <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle"
                             style="background-color: #E6F6FE; color: #071437;border: 1px solid #93BAF9; font-weight: bold;">
                             ${profile} ${deleteBtn}
                        </div>
                        <div class="chat-message text text-dark">
                          <span class="messageFromRight fw-bold">Aircraft Limitation</span>
                            ${nameHtml}
                            <div class="message-text p-1 rounded">${messageContent}</div>
                            <div class="text-end chat-datetime">${formattedTime}</div>
                        </div>
                    </div>`;

        } else {
            // 🛡️ Super admin sees all deleted messages
            let messageContent = '';

            if (msg.is_deleted) {
                if (userType === "super admin") {
                    messageContent = `<em>(Deleted)</em> ${msg.message}`;
                } else {
                    messageContent = '<em>This message was deleted</em>';
                }
            } else {
                messageContent = msg.message;
            }

            html = `<div class="answer left text-start float-start">
                        <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle"
                             style="background-color: #FFF4E8; color: #071437;border: 1px solid #bcbaae; font-weight: bold;">
                             ${profile}
                        </div>
                        <div class="chat-message text text-dark">
                            ${nameHtml}
                            <div class="message-text p-1 rounded">${messageContent}</div>
                            <div class="text-end chat-datetime">${formattedTime}</div>
                        </div>
                    </div>`;
        }

        return html;
    }




    // Attahment View

    function attachmentMessageView(msg, lastSenderId) {
        var html = "";

        var date = new Date(msg.created_at.seconds * 1000);
        var options = {
            day: '2-digit',
            month: 'short',
            year: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        };

        const sender = getUserById(msg.sender_id);

        var initials = sender.name
            .split(' ')
            .map(word => word.charAt(0).toUpperCase())
            .join('');

        var profile = initials;
        if (sender.avatar != null) {
            profile = `<img src="/uploads/avatar/${sender.avatar}" class="rounded-circle" alt="${sender.name}">`;
        }

        var formattedTime = new Intl.DateTimeFormat('en-GB', options).format(date).replace(',', '');

        // ✅ Only show name/airport if different from last message sender
        let nameHtml = '';
        if (lastSenderId !== msg.sender_id) {
            nameHtml =
                `<div class="name ${msg.sender_id == userId ? 'text-end' : 'text-start'}" style="border-bottom:1px solid #93BAF9 !important;padding-top: 3px;padding-bottom:3px ;font-size: 11px!important;">${sender.name} - ${sender.airport?.iata_code}</div>`;
        }

        // Get file extension
        const fileExtension = msg.message.file_extension.toLowerCase();
        let attachmentHtml = '';

        // Create image-box HTML based on file extension
        if (['jpg', 'jpeg', 'png'].includes(fileExtension)) {
            // Image files - show actual image
            attachmentHtml = `
            <div class="image-box">
                <a href="javascript:void(0);" file-path="${msg.message.file_path}" class="viewAttachmentBtn">
                    <img src="${msg.message.file_path}" alt="${msg.message.type}" class="image-content">
                </a>
                <div class="image-caption">${msg.message.type}</div>
            </div>`;
        } else if (fileExtension === 'pdf') {
            // PDF files
            attachmentHtml = `
            <div class="image-box">
                <a href="javascript:void(0);" file-path="${msg.message.file_path}" class="viewAttachmentBtn">
                    <img src="/assets/media/logo/icon/pdf.png" class="image-content">
                </a>
                <div class="image-caption">${msg.message.type}</div>
            </div>`;
        } else if (fileExtension === 'csv') {
            // CSV files - direct link
            attachmentHtml = `
            <div class="image-box">
                <a href="${msg.message.file_path}" target="_blank">
                    <img src="/assets/media/logo/icon/csv.png" class="image-content">
                </a>
                <div class="image-caption">${msg.message.type}</div>
            </div>`;
        } else if (fileExtension === 'xlsx') {
            // Excel files
            attachmentHtml = `
            <div class="image-box">
                <a href="javascript:void(0);" file-path="${msg.message.file_path}" class="viewAttachmentBtn">
                    <img src="/assets/media/logo/icon/excel.png" class="image-content">
                </a>
                <div class="image-caption">${msg.message.type}</div>
            </div>`;
        } else if (['doc', 'docx'].includes(fileExtension)) {
            // Word documents
            attachmentHtml = `
            <div class="image-box">
                <a href="javascript:void(0);" file-path="${msg.message.file_path}" class="viewAttachmentBtn">
                    <img src="/assets/media/logo/icon/doc.png" class="image-content">
                </a>
                <div class="image-caption">${msg.message.type}</div>
            </div>`;
        } else if (fileExtension === 'txt') {
            // Text files
            attachmentHtml = `
            <div class="image-box">
                <a href="javascript:void(0);" file-path="${msg.message.file_path}" class="viewAttachmentBtn">
                    <img src="/assets/media/logo/icon/text.png" class="image-content">
                </a>
                <div class="image-caption">${msg.message.type}</div>
            </div>`;
        } else {
            // Default for other file types
            attachmentHtml = `
            <div class="image-box">
                <a href="${msg.message.file_path}" target="_blank">
                    <img src="/assets/media/logo/icon/file.png" class="image-content">
                </a>
                <div class="image-caption">${msg.message.type}</div>
            </div>`;
        }

        if (msg.sender_id == userId) {
            html = `<div class="answer right float-end">
            <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle" style="background-color: #E6F6FE; color: #071437;border: 1px solid #93BAF9; font-weight: bold;">${profile}</div>
            <div class="chat-message text text-dark">
                ${nameHtml}
                <div class="message-text p-1 rounded">
                    ${attachmentHtml}
                     ${msg.message.message_attach ? `<div class="attachment-caption">${msg.message.message_attach}</div>` : ''}
                </div>
                <div class="text-end chat-datetime">${formattedTime}</div>
            </div>
        </div>`;
        } else {
            html = `<div class="answer left text-start float-start">
            <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle" style="background-color: #FFF4E8; color: #071437;border: 1px solid #bcbaae; font-weight: bold;">${profile}</div>
            <div class="chat-message text text-dark">
                ${nameHtml}
                <div class="message-text p-1 rounded">
                    ${attachmentHtml}
                    ${msg.message.message_attach ? `<div class="attachment-caption">${msg.message.message_attach}</div>` : ''}
                </div>
                <div class="text-end chat-datetime">${formattedTime}</div>
            </div>
        </div>`;
        }

        return html;
    }



    // TRC Message View load From Firebase

    function trcMessageView(msg, lastSenderId, msg_id, flight_id) {
        let html = '';

        let date = new Date();
        if (msg.created_at?.seconds) {
            date = new Date(msg.created_at.seconds * 1000);
        } else if (msg.created_at) {
            date = new Date(msg.created_at);
        }

        const formattedTime = new Intl.DateTimeFormat('en-GB', {
            day: '2-digit',
            month: 'short',
            year: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        }).format(date).replace(',', '');

        const sender = getUserById(msg.sender_id);
        const initials = sender.name.split(' ').map(w => w.charAt(0).toUpperCase()).join('');
        const profile = sender.avatar ?
            `<img src="/uploads/avatar/${sender.avatar}" class="rounded-circle" alt="${sender.name}">` :
            initials;

        const nameHtml = lastSenderId !== msg.sender_id ?
            `<div class="name ${msg.sender_id == userId ? 'text-end' : 'text-start'}" style="border-bottom:1px solid #FFD699; padding:3px 0; font-size: 11px;">${sender.name} - ${sender.airport?.iata_code}</div>` :
            '';

        const messageArray = Array.isArray(msg.message) ? msg.message : [];
        let messageData = {};
        messageArray.forEach(field => {
            if (field?.name && field.value !== undefined && field.value !== null && field.value !== '') {
                messageData[field.name.toLowerCase()] = String(field.value).trim();
            }
        });

        // Group 1: Aircraft Info
        const group1Data = {
            aircraft_type_id: messageData.aircraft_type_icao || '',
            aircraft_id: messageData.aircraft_icao || '',
            gate_trc: messageData.gate_trc || '',
            stand: messageData.stand || '',
            baggage_belt_trc: messageData.baggage_belt_trc || ''
        };

        let group_1 = '';
        if (Object.values(group1Data).some(val => val !== '')) {
            group_1 += `
                <table class="table chat-table">
                    <thead>
                        <tr>
                            <td>AIRCRAFT TYPE</td>
                            <td>AIRCRAFT REGN</td>
                            <td>GATE</td>
                            <td>STAND</td>
                            <td>BAGGAGE BELT</td>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>${group1Data.aircraft_type_id}</td>
                            <td>${group1Data.aircraft_id}</td>
                            <td>${group1Data.gate_trc}</td>
                            <td>${group1Data.stand}</td>
                            <td>${group1Data.baggage_belt_trc}</td>
                        </tr>
                    </tbody>
                </table>`;
        }

        // Group 2: Contact Info
        const group2Data = {
            name: messageData.name || '',
            mobile: messageData.mobile || '',
            remarks: messageData.remarks || ''
        };

        let group_2 = '';
        if (Object.values(group2Data).some(val => val !== '')) {
            group_2 += `
        <table class="table chat-table">
            <tbody>
                <tr>
                    <td>Name</td>
                    <td>${group2Data.name}</td>
                    <td>Mobile</td>
                    <td>${group2Data.mobile}</td>
                </tr>
                <tr>
                    <td>Remarks</td>
                    <td colspan="3">${group2Data.remarks}</td>
                </tr>
            </tbody>
        </table>`;
        }

        // Group 3: A/C Data
        const group3Data = {
            crew: messageData.crew || '',
            pantry: messageData.pantry || '',
            captain: messageData.captain || '',
            dow: messageData.dow || '',
            doi_trc: messageData.doi_trc || '',
            mtow: messageData.mtow || '',
            rtow: messageData.rtow || ''
        };

        let group_3 = '';
        if (Object.values(group3Data).some(val => val !== '')) {
            group_3 += `
        <table class="table chat-table">
            <thead>
                <tr>
                    <th colspan="8">A/C Data</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>CREW</td>
                    <td>${group3Data.crew}</td>
                    <td>PANTRY</td>
                    <td>${group3Data.pantry}</td>
                    <td>CAPTAIN</td>
                    <td colspan="3">${group3Data.captain}</td>
                </tr>
                <tr>
                    <td>DOW</td>
                    <td>${group3Data.dow}</td>
                    <td>DOI</td>
                    <td>${group3Data.doi_trc}</td>
                    <td>MTOW</td>
                    <td>${group3Data.mtow}</td>
                    <td>RTOW</td>
                    <td>${group3Data.rtow}</td>
                </tr>
            </tbody>
        </table>`;
        }

        const group4Data = {
            before_arrival: messageData.before_arrival || '',
            before_departure: messageData.before_departure || '',
            after_departure: messageData.after_departure || ''
        };

        let group_4 = '';
        if (Object.values(group4Data).some(val => val !== '')) {
            group_4 += `
        <table class="table chat-table">
            <thead>
                <tr>
                    <th colspan="8">F.O.D.</th>
                </tr>
            </thead>
            <tbody>`;

            if (group4Data.before_arrival) {
                group_4 += `
            <tr>
                <td>Before Arrival</td>
                <th>${group4Data.before_arrival}</th>
            </tr>`;
            }

            if (group4Data.before_departure) {
                group_4 += `
            <tr>
                <td>Before Departure</td>
                <th>${group4Data.before_departure}</th>
            </tr>`;
            }

            if (group4Data.after_departure) {
                group_4 += `
            <tr>
                <td>After Departure</td>
                <th>${group4Data.after_departure}</th>
            </tr>`;
            }

            group_4 += `</tbody></table>`;
        }

        // Group 5: Fuel Data
        const fuelData = {
            taxi: messageData.taxi || '',
            block: messageData.block || '',
            trip: messageData.trip || '',
            eet: messageData.eet || '',
            tof_fuel: messageData.tof_fuel || '',
            uplifted: messageData.uplifted || '',
            altn: messageData.altn || ''
        };

        let group_5 = '';
        const hasFuelData = Object.values(fuelData).some(val => val !== '');

        if (hasFuelData) {
            group_5 += `
            <table class="table chat-table">
                <thead>
                    <tr>
                        <th colspan="8">Fuel Data</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>TAXI</td>
                        <td>${fuelData.taxi}</td>
                        <td>BLOCK FUEL</td>
                        <td>${fuelData.block}</td>
                        <td>TRIP</td>
                        <td>${fuelData.trip}</td>
                        <td>E.E.T.</td>
                        <td>${fuelData.eet}</td>
                    </tr>
                    <tr>
                        <td>TOF</td>
                        <td>${fuelData.tof_fuel}</td>
                        <td>UPLIFTED</td>
                        <td>${fuelData.uplifted}</td>
                        <td>ALTN</td>
                        <td>${fuelData.altn}</td>
                    </tr>
                </tbody>
            </table>`;
        }

        // Group 6 MVT Data

        const group6Data = {
            tsat: messageData.tsat || '',
            tobt: messageData.tobt || '',
            ctot: messageData.ctot || ''
        };


        let group_6 = '';
        if (Object.values(group6Data).some(val => val !== '')) {
            group_6 += `
        <table class="table chat-table">

            <tbody>`;

            if (group6Data.tsat) {
                group_6 += `
            <tr>
                <td>TSAT</td>
                <th>${group6Data.tsat}</th>
            </tr>`;
            }

            if (group6Data.tobt) {
                group_6 += `
            <tr>
                <td>TOBT</td>
                <th>${group6Data.tobt}</th>
            </tr>`;
            }

            if (group6Data.ctot) {
                group_6 += `
            <tr>
                <td>CTOT</td>
                <th>${group6Data.ctot}</th>
            </tr>`;
            }

            group_6 += `</tbody></table>`;
        }



        const tablesHtml = group_1 + group_2 + group_3 + group_4 + group_5 + group_6;

        // if (msg.sender_id == userId) {
        //     html = `
        //         <div class="answer ${msg.sender_id == userId ? 'right float-end' : 'left float-start'}">
        //             <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle"
        //                 style="background-color: ${msg.sender_id == userId ? '#E6F6FE' : '#FFF4E8'}; color: #071437; border: 1px solid #FFD699; font-weight: bold;">
        //                 ${profile}
        //             </div>
        //             <div class="chat-message text text-dark w-100">
        //                 <span class="messageFromRight">TRC</span>
        //                 ${nameHtml}
        //                 ${tablesHtml}
        //                 <div class="text-end chat-datetime">${formattedTime}</div>
        //             </div>
        //         </div>`;
        // } else {
        //     html = `
        //         <div class="answer ${msg.sender_id == userId ? 'right float-end' : 'left float-start'}">
        //             <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle"
        //                 style="background-color: ${msg.sender_id == userId ? '#E6F6FE' : '#FFF4E8'}; color: #071437; border: 1px solid #FFD699; font-weight: bold;">
        //                 ${profile}
        //             </div>
        //             <div class="chat-message text text-dark w-100">
        //                 <span class="messageFromRight">TRC</span>
        //                 ${nameHtml}
        //                 ${tablesHtml}
        //                 <div class="text-end chat-datetime">${formattedTime}</div>
        //             </div>
        //         </div>`;
        // }

        let deleteBtn = '';
        const userType = "{{ auth()->user()->type }}";


        if (msg.sender_id == userId && msg_id) {
            // 🔁 Deleted message check
            const isDeleted = msg.is_deleted;
            const deletedByMe = msg.deleted_by === userId;

            let messageContent = '';
            if (isDeleted) {
                messageContent = '<em>You deleted this message</em>';
            } else {
                messageContent = tablesHtml; // Show actual content
            }

            deleteBtn = !isDeleted ? `<button class="btn btn-danger btn-sm delete-chat-btn position-absolute"
                             data-id="${msg_id}" data-flight="${flight_id}"
                             style="bottom: 5px; left: 5px; z-index: 10; padding: 3px 5px; font-size: 10px; border-radius: 50%; width: 20px; height: 20px;"
                             title="Delete Message">
                             <i class="fas fa-trash" style="font-size: 8px;"></i>
                        </button>` : '';

            html = `<div class="answer right float-end">
                        <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle"
                             style="background-color: #E6F6FE; color: #071437;border: 1px solid #93BAF9; font-weight: bold;">
                             ${profile} ${deleteBtn}
                        </div>
                        <div class="chat-message text text-dark">
                            ${nameHtml}
                            <div class="message-text p-1 rounded">${messageContent}</div>
                            <div class="text-end chat-datetime">${formattedTime}</div>
                        </div>
                    </div>`;

        } else {
            // 🛡️ Super admin sees all deleted messages
            let messageContent = '';

            if (msg.is_deleted) {
                if (userType === "super admin") {
                    messageContent = `<em>(Deleted)</em> ${msg.message}`;
                } else {
                    messageContent = '<em>This message was deleted</em>';
                }
            } else {
                messageContent = tablesHtml;
            }

            html = `<div class="answer left text-start float-start">
                        <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle"
                             style="background-color: #FFF4E8; color: #071437;border: 1px solid #bcbaae; font-weight: bold;">
                             ${profile}
                        </div>
                        <div class="chat-message text text-dark">
                            ${nameHtml}
                            <div class="message-text p-1 rounded">${messageContent}</div>
                            <div class="text-end chat-datetime">${formattedTime}</div>
                        </div>
                    </div>`;
        }




        return html;
    }

    // Checkin Message View load From Firebase

    function ckinMessageView(msg, lastSenderId) {
        let html = '';

        let date = new Date();
        if (msg.created_at?.seconds) {
            date = new Date(msg.created_at.seconds * 1000);
        } else if (msg.created_at) {
            date = new Date(msg.created_at);
        }

        const formattedTime = new Intl.DateTimeFormat('en-GB', {
            day: '2-digit',
            month: 'short',
            year: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        }).format(date).replace(',', '');

        const sender = getUserById(msg.sender_id);
        const initials = sender.name.split(' ').map(w => w.charAt(0).toUpperCase()).join('');
        const profile = sender.avatar ?
            `<img src="/uploads/avatar/${sender.avatar}" class="rounded-circle" alt="${sender.name}">` :
            initials;

        const nameHtml = lastSenderId !== msg.sender_id ?
            `<div class="name ${msg.sender_id == userId ? 'text-end' : 'text-start'}" style="border-bottom:1px solid #FFD699; padding:3px 0; font-size: 11px;">${sender.name} - ${sender.airport?.iata_code}</div>` :
            '';

        const messageArray = Array.isArray(msg.message) ? msg.message : [];
        let messageData = {};
        messageArray.forEach(field => {
            if (field?.name && field.value !== undefined && field.value !== null && field.value !== '') {
                messageData[field.name.toLowerCase()] = String(field.value).trim();
            }
        });

        // Group 1: Aircraft Info
        const groupFirstData = {
            aircraft_type_icao: messageData.aircraft_type_icao || '',
            gate_trc: messageData.gate || '',
            stand: messageData.stand_ci || '',
            baggage_belt_trc: messageData.baggage_belt_ci || '',
            aircraft_icao: messageData.aircraft_icao || '',
            capacity_f: messageData.cfg_capacity_a || '',
            capacity_j: messageData.cfg_capacity_j || '',
            capacity_c: messageData.cfg_capacity_c || '',
            capacity_s: messageData.cfg_capacity_s || '',
            capacity_w: messageData.cfg_capacity_w || '',
            capacity_y: messageData.cfg_capacity_y || '',
            capacity_m: messageData.cfg_capacity_m || ''
        };

        let group_first = '';
        if (Object.values(groupFirstData).some(val => val !== '')) {
            group_first += `
            <table class="table chat-table ">
                <thead>
                    <tr>
                    <td>A/C</td>
                    <td>TYPE</td>
                    <td>GATE</td>
                    <td>STAND</td>
                    <td>BAGGAGE BELT</td>

                    </tr>
                </thead>
                <tbody>
                    <tr>

                    <td>${groupFirstData.aircraft_icao}</td>
                    <td>${groupFirstData.aircraft_type_icao}</td>
                    <td>${groupFirstData.gate_trc}</td>
                    <td>${groupFirstData.stand}</td>
                    <td>${groupFirstData.baggage_belt_trc}</td>


                    </tr>
                    <tr>
                        <td></td>
                        ${groupFirstData.capacity_f ? '<td>F</td>' : ''}
                        ${groupFirstData.capacity_j ? '<td>J</td>' : (groupFirstData.capacity_c ? '<td>C</td>' : '')}
                        ${groupFirstData.capacity_s ? '<td>S</td>' : (groupFirstData.capacity_w ? '<td>W</td>' : '')}
                        ${groupFirstData.capacity_m ? '<td>M</td>' : (groupFirstData.capacity_y ? '<td>Y</td>' : '')}
                    </tr>
                    <tr>
                        <td>CFG</td>
                        ${groupFirstData.capacity_f ? `<td>${groupFirstData.capacity_f}</td>` : ''}
                        ${groupFirstData.capacity_j ? `<td>${groupFirstData.capacity_j}</td>` :
                        (groupFirstData.capacity_c ? `<td>${groupFirstData.capacity_c}</td>` : '')}
                        ${groupFirstData.capacity_s ? `<td>${groupFirstData.capacity_s}</td>` :
                        (groupFirstData.capacity_w ? `<td>${groupFirstData.capacity_w}</td>` : '')}
                        ${groupFirstData.capacity_m ? `<td>${groupFirstData.capacity_m}</td>` :
                        (groupFirstData.capacity_y ? `<td>${groupFirstData.capacity_y}</td>` : '')}
                    </tr>
                </tbody>
            </table>`;
        }

        // Group 2: PAX Info

        const paxData = {
            pax_a_booked: messageData.pax_a_booked || '',
            pax_c_booked: messageData.pax_c_booked || '',
            pax_w_booked: messageData.pax_w_booked || '',
            pax_y_booked: messageData.pax_y_booked || '',
            pax_inf_booked: messageData.pax_inf_booked || '',
            dep_iata: messageData.dep_iata || '',
            arr_iata: messageData.arr_iata || '',
            capacity_f: messageData.capacity_f || '',
            capacity_j: messageData.capacity_j || '',
            capacity_c: messageData.capacity_c || '',
            capacity_s: messageData.capacity_s || '',
            capacity_w: messageData.capacity_w || '',
            capacity_m: messageData.capacity_m || '',
            capacity_y: messageData.capacity_y || '',

        };

        let second_group = '';
        if (paxData.pax_a_booked || paxData.pax_c_booked || paxData.pax_w_booked ||
            paxData.pax_y_booked || paxData.pax_inf_booked) {
            second_group += `
            <table class="table chat-table inline-table me-4" style="width:47%">
                <thead>
                    <tr>
                        <th colspan="7">Booked Pax</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th></th>`;

            if (paxData.capacity_f) second_group += '<td>F</td>';
            if (paxData.capacity_j) second_group += '<td>J</td>';
            else if (paxData.capacity_c) second_group += '<td>C</td>';

            if (paxData.capacity_s) second_group += '<td>S</td>';
            else if (paxData.capacity_w) second_group += '<td>W</td>';

            if (paxData.capacity_m) second_group += '<td>M</td>';
            else if (paxData.capacity_y || paxData.flag_mvt_ldm) second_group += '<td>Y</td>';

            second_group += '<td>Total</td><td>INF</td></tr>';

            second_group += `<tr>
                <td class="text-nowrap">${paxData.dep_iata}-${paxData.arr_iata}</td>`;

            if (paxData.capacity_f) second_group += `<td>${paxData.pax_a_booked}</td>`;
            if (paxData.capacity_j || paxData.capacity_c) second_group += `<td>${paxData.pax_c_booked}</td>`;
            if (paxData.capacity_s || paxData.capacity_w) second_group += `<td>${paxData.pax_w_booked}</td>`;
            if (paxData.capacity_m || paxData.capacity_y || paxData.flag_mvt_ldm) second_group +=
                `<td>${paxData.pax_y_booked}</td>`;

            const total =
                (parseInt(paxData.pax_a_booked) || 0) +
                (parseInt(paxData.pax_c_booked) || 0) +
                (parseInt(paxData.pax_w_booked) || 0) +
                (parseInt(paxData.pax_y_booked) || 0);

            second_group += `<td>${total}</td><td>${paxData.pax_inf_booked}</td></tr>
                </tbody>
            </table>`;
        }

        const actualPaxData = {
            pax_a_actual: messageData.pax_a_actual || '',
            pax_c_actual: messageData.pax_c_actual || '',
            pax_w_actual: messageData.pax_w_actual || '',
            pax_y_actual: messageData.pax_y_actual || '',
            pax_inf_actual: messageData.pax_inf_actual || '',
            pax_jmp_actual: messageData.pax_jmp_actual || '',
            dep_iata: messageData.dep_iata || '',
            arr_iata: messageData.arr_iata || '',
            capacity_f: messageData.capacity_f || '',
            capacity_j: messageData.capacity_j || '',
            capacity_c: messageData.capacity_c || '',
            capacity_s: messageData.capacity_s || '',
            capacity_w: messageData.capacity_w || '',
            capacity_m: messageData.capacity_m || '',
            capacity_y: messageData.capacity_y || '',
        };

        let group_3 = '';
        if (
            actualPaxData.pax_a_actual || actualPaxData.pax_c_actual ||
            actualPaxData.pax_w_actual || actualPaxData.pax_y_actual ||
            actualPaxData.pax_inf_actual || actualPaxData.pax_jmp_actual
        ) {
            group_3 += `
                <table class="table chat-table inline-table" style="width:47%">
                    <thead>
                        <tr><th colspan="8">Actual Pax</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th></th>`;

            if (actualPaxData.capacity_f) group_3 += '<td>F</td>';
            if (actualPaxData.capacity_j) group_3 += '<td>J</td>';
            else if (actualPaxData.capacity_c) group_3 += '<td>C</td>';

            if (actualPaxData.capacity_s) group_3 += '<td>S</td>';
            else if (actualPaxData.capacity_w) group_3 += '<td>W</td>';

            if (actualPaxData.capacity_m) group_3 += '<td>M</td>';
            else if (actualPaxData.capacity_y || actualPaxData.flag_mvt_ldm) group_3 += '<td>Y</td>';

            group_3 += '<td>Total</td><td>INF</td><td>JMP</td></tr>';

            group_3 += `<tr>
                    <td class="text-nowrap">${actualPaxData.dep_iata}-${actualPaxData.arr_iata}</td>`;

            if (actualPaxData.capacity_f) group_3 += `<td>${actualPaxData.pax_a_actual}</td>`;
            if (actualPaxData.capacity_j || actualPaxData.capacity_c) group_3 +=
                `<td>${actualPaxData.pax_c_actual}</td>`;
            if (actualPaxData.capacity_s || actualPaxData.capacity_w) group_3 +=
                `<td>${actualPaxData.pax_w_actual}</td>`;
            if (actualPaxData.capacity_m || actualPaxData.capacity_y || actualPaxData.flag_mvt_ldm) group_3 +=
                `<td>${actualPaxData.pax_y_actual}</td>`;

            const paxTotal =
                (parseInt(actualPaxData.pax_a_actual) || 0) +
                (parseInt(actualPaxData.pax_c_actual) || 0) +
                (parseInt(actualPaxData.pax_w_actual) || 0) +
                (parseInt(actualPaxData.pax_y_actual) || 0);

            group_3 += `<td>${paxTotal}</td><td>${actualPaxData.pax_inf_actual}</td><td>${actualPaxData.pax_jmp_actual}</td>
                        </tr>
                    </tbody>
                </table>`;
        }

        const group4Data = {
            ckin_staff_names: messageData.ckin_staff_names || '',
            gate_staff_names: messageData.gate_staff_names || '',
            gate_spvr_staff_names: messageData.gate_spvr_staff_names || '',
            spvr_names: messageData.spvr_names || '',
            spvr_remarks: messageData.spvr_remarks || '',
        };

        let group_4 = '';
        if (
            group4Data.ckin_staff_names || group4Data.gate_staff_names ||
            group4Data.gate_spvr_staff_names || group4Data.spvr_names || group4Data.spvr_remarks
        ) {
            group_4 += '<table class="table chat-table"><tbody>';

            if (group4Data.ckin_staff_names) {
                group_4 += `<tr><td>CKIN:</td><td>${group4Data.ckin_staff_names}</td></tr>`;
            }

            if (group4Data.gate_staff_names) {
                group_4 += `<tr><td>GATE:</td><td>${group4Data.gate_staff_names}</td></tr>`;
            }

            if (group4Data.gate_spvr_staff_names) {
                group_4 += `<tr><td>GATE SPVR:</td><td>${group4Data.gate_spvr_staff_names}</td></tr>`;
            }

            if (group4Data.spvr_names) {
                group_4 += `<tr><td>SPVR:</td><td>${group4Data.spvr_names}</td></tr>`;
            }

            if (group4Data.spvr_remarks) {
                group_4 += `<tr><td>SPVR Remarks:</td><td>${group4Data.spvr_remarks}</td></tr>`;
            }

            group_4 += '</tbody></table>';
        }

        const group5Data = {
            ckin_secured: messageData.ckin_secured || '',
            secured_gate: messageData.secured_gate || '',
            ckin_desk_no: messageData.ckin_desk_no || '',
            ckin_desk_used: messageData.ckin_desk_used || '',
            ckin_opened: messageData.ckin_opened || '',
            ckin_closed: messageData.ckin_closed || '',
            bdg_gate_opened: messageData.bdg_gate_opened || '',
            bdg_gate_started: messageData.bdg_gate_started || '',
            bdg_gate_completed: messageData.bdg_gate_completed || '',
            bdg_gate_closed: messageData.bdg_gate_closed || '',
        };

        let group_5 = '';
        if (
            group5Data.ckin_secured || group5Data.secured_gate || group5Data.ckin_desk_no ||
            group5Data.ckin_desk_used || group5Data.ckin_opened || group5Data.ckin_closed ||
            group5Data.bdg_gate_opened || group5Data.bdg_gate_started || group5Data.bdg_gate_completed ||
            group5Data.bdg_gate_closed
        ) {
            group_5 += `<table class="table chat-table"><tbody>`;

            group_5 +=
                `<tr><td class="fs-9 w-200px">ALL MATERIAL SECURED AT CKIN:</td><td class="fs-9">${group5Data.ckin_secured}</td></tr>`;
            group_5 +=
                `<tr><td class="fs-9 w-200px">CKIN DESKS NO:</td><td class="fs-9">${group5Data.ckin_desk_no}</td></tr>`;
            group_5 +=
                `<tr><td class="fs-9 w-200px">CKIN OPENED:</td><td class="fs-9">${group5Data.ckin_opened}</td></tr>`;
            group_5 +=
                `<tr><td class="fs-9 w-200px">CKIN CLOSED:</td><td class="fs-9">${group5Data.ckin_closed}</td></tr>`;
            group_5 +=
                `<tr><td class="fs-9 w-200px">BDG GATE OPENED:</td><td class="fs-9">${group5Data.bdg_gate_opened}</td></tr>`;
            group_5 +=
                `<tr><td class="fs-9 w-200px">ALL MATERIAL SECURED AT GATE:</td><td class="fs-9">${group5Data.secured_gate}</td></tr>`;
            group_5 +=
                `<tr><td class="fs-9 w-200px">NO OF CKIN DESKS USED:</td><td class="fs-9">${group5Data.ckin_desk_used}</td></tr>`;
            group_5 +=
                `<tr><td class="fs-9 w-200px">BDG STARTED:</td><td class="fs-9">${group5Data.bdg_gate_started}</td></tr>`;
            group_5 +=
                `<tr><td class="fs-9 w-200px">BDG COMPLETED:</td><td class="fs-9">${group5Data.bdg_gate_completed}</td></tr>`;
            group_5 +=
                `<tr><td class="fs-9 w-200px">BDG GATE CLOSED:</td><td class="fs-9">${group5Data.bdg_gate_closed}</td></tr>`;

            group_5 += `</tbody></table>`;
        }


        const group6Data = {
            flight_special: messageData.flight_special || '',
            flight_booking_status: messageData.flight_booking_status || '',
            flight_schedule_info: messageData.flight_schedule_info || '',
            flight_docs_check: messageData.flight_docs_check || '',
            flight_ramp: messageData.flight_ramp || '',
            flight_other: messageData.flight_other || '',
        };

        let group_6 = '';

        if (
            group6Data.flight_special ||
            group6Data.flight_booking_status ||
            group6Data.flight_schedule_info ||
            group6Data.flight_docs_check ||
            group6Data.flight_ramp ||
            group6Data.flight_other
        ) {
            group_6 += `<table class="table chat-table">
        <thead>
            <tr><th>Flight Briefing</th></tr>
        </thead>
        <tbody>`;

            if (group6Data.flight_special) {
                group_6 += `
            <tr><td>SPECIALS:</td></tr>
            <tr><td><div class="border">${group6Data.flight_special}</div></td></tr>`;
            }

            if (group6Data.flight_booking_status) {
                group_6 += `
            <tr><td>BOOKING STATUS:</td></tr>
            <tr><td><div class="border">${group6Data.flight_booking_status}</div></td></tr>`;
            }

            if (group6Data.flight_schedule_info) {
                group_6 += `
            <tr><td>SCHEDULE INFO:</td></tr>
            <tr><td><div class="border">${group6Data.flight_schedule_info}</div></td></tr>`;
            }

            if (group6Data.flight_docs_check) {
                group_6 += `
            <tr><td>DOCS CHECK:</td></tr>
            <tr><td><div class="border">${group6Data.flight_docs_check}</div></td></tr>`;
            }

            if (group6Data.flight_ramp) {
                group_6 += `
            <tr><td>RAMP (SPECIAL):</td></tr>
            <tr><td><div class="border">${group6Data.flight_ramp}</div></td></tr>`;
            }

            if (group6Data.flight_other) {
                group_6 += `
            <tr><td>OTHERS:</td></tr>
            <tr><td><div class="border">${group6Data.flight_other}</div></td></tr>`;
            }

            group_6 += `</tbody></table>`;
        }


        const group7Data = {
            pax_adults_actual: messageData.pax_adults_actual || '',
            pax_m_actual: messageData.pax_m_actual || '',
            pax_f_actual: messageData.pax_f_actual || '',
            pax_ch_actual: messageData.pax_ch_actual || '',
            pax_inf_actual_pax: messageData.pax_inf_actual_pax || '',
            pax_type_jmp: messageData.pax_type_jmp || '',
        };

        let group_7 = '';

        if (
            group7Data.pax_adults_actual ||
            group7Data.pax_m_actual ||
            group7Data.pax_f_actual ||
            group7Data.pax_ch_actual ||
            group7Data.pax_type_jmp
        ) {
            const totalPax =
                parseFloat(group7Data.pax_adults_actual || 0) +
                parseFloat(group7Data.pax_m_actual || 0) +
                parseFloat(group7Data.pax_f_actual || 0) +
                parseFloat(group7Data.pax_ch_actual || 0);

            group_7 += `<table class="table chat-table me-3 inline-table mb-3" style="width:48%">
                            <thead>
                                <tr><th colspan="8">Pax Type</th></tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td>A</td>
                                    <td>M</td>
                                    <td>F</td>
                                    <td>C</td>
                                    <td>Total</td>
                                    <td>INF</td>
                                    <td>JMP</td>
                                </tr>
                                <tr>
                                    <td class="text-nowrap">${messageData.dep_iata || '-'}-${messageData.arr_iata || '-'}</td>
                                    <td>${group7Data.pax_adults_actual}</td>
                                    <td>${group7Data.pax_m_actual}</td>
                                    <td>${group7Data.pax_f_actual}</td>
                                    <td>${group7Data.pax_ch_actual}</td>
                                    <td>${totalPax}</td>
                                    <td>${group7Data.pax_inf_actual_pax}</td>
                                    <td>${group7Data.pax_type_jmp}</td>
                                </tr>
                            </tbody>
                        </table>`;
        }


        const group8Data = {
            oa: messageData.oa || '',
            ob: messageData.ob || '',
            oc: messageData.oc || '',
            od: messageData.od || '',
            oe: messageData.oe || '',
            dep_iata: messageData.dep_iata || '-',
            arr_iata: messageData.arr_iata || '-',
        };

        let group_8 = '';

        if (group8Data.oa || group8Data.ob || group8Data.oc || group8Data.od || group8Data.oe) {
            const totalZone =
                parseFloat(group8Data.oa || 0) +
                parseFloat(group8Data.ob || 0) +
                parseFloat(group8Data.oc || 0) +
                parseFloat(group8Data.od || 0) +
                parseFloat(group8Data.oe || 0);

            group_8 += `<table class="table chat-table inline-table me-3 mb-3" style="width:48%">
                            <thead>
                                <tr>
                                    <th colspan="7">Zone Seating</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-0"></td>
                                    <td class="ps-0">OA</td>
                                    <td class="ps-0">OB</td>
                                    <td class="ps-0">OC</td>
                                    <td class="ps-0">OD</td>
                                    <td class="ps-0">OE</td>
                                    <td class="ps-0">Total</td>
                                </tr>
                                <tr>
                                    <td class="ps-0 text-nowrap">${group8Data.dep_iata}-${group8Data.arr_iata}</td>
                                    <td class="ps-0">${group8Data.oa}</td>
                                    <td class="ps-0">${group8Data.ob}</td>
                                    <td class="ps-0">${group8Data.oc}</td>
                                    <td class="ps-0">${group8Data.od}</td>
                                    <td class="ps-0">${group8Data.oe}</td>
                                    <td class="ps-0">${totalZone}</td>
                                </tr>
                            </tbody>
                        </table>`;
        }

        const group9Data = {
            cargo: messageData.cargo || '',
            cargo_pcs: messageData.cargo_pcs || '',
            baggage: messageData.baggage || '',
            baggage_pcs: messageData.baggage_pcs || '',
            mail: messageData.mail || '',
            mail_pcs: messageData.mail_pcs || '',
            eic: messageData.eic || '',
            eic_pcs: messageData.eic_pcs || '',
            transit: messageData.transit || '',
            transit_pcs: messageData.transit_pcs || '',
            dep_iata: messageData.dep_iata || '-',
            arr_iata: messageData.arr_iata || '-',
        };

        let group_9 = '';

        if (
            group9Data.cargo || group9Data.cargo_pcs ||
            group9Data.baggage || group9Data.baggage_pcs ||
            group9Data.mail || group9Data.mail_pcs ||
            group9Data.eic || group9Data.eic_pcs ||
            group9Data.transit || group9Data.transit_pcs
        ) {
            // const total = (
            //     parseFloat(group9Data.cargo_pcs || 0) +
            //     parseFloat(group9Data.cargo || 0) +
            //     parseFloat(group9Data.baggage_pcs || 0) +
            //     parseFloat(group9Data.baggage || 0) +
            //     parseFloat(group9Data.mail_pcs || 0) +
            //     parseFloat(group9Data.mail || 0) +
            //     parseFloat(group9Data.eic_pcs || 0) +
            //     parseFloat(group9Data.eic || 0) +
            //     parseFloat(group9Data.transit_pcs || 0) +
            //     parseFloat(group9Data.transit || 0)
            // );
            //
            // const formattedTotal = Number(total).toLocaleString();

            const totalPcs = (
                (parseFloat(group9Data.cargo_pcs) || 0) +
                (parseFloat(group9Data.baggage_pcs) || 0) +
                (parseFloat(group9Data.mail_pcs) || 0) +
                (parseFloat(group9Data.eic_pcs) || 0) +
                (parseFloat(group9Data.transit_pcs) || 0)
            );
            const totalWt = (
                (parseFloat(group9Data.cargo) || 0) +
                (parseFloat(group9Data.baggage) || 0) +
                (parseFloat(group9Data.mail) || 0) +
                (parseFloat(group9Data.eic) || 0) +
                (parseFloat(group9Data.transit) || 0)
            );

            const formattedTotalPcs = Number(totalPcs).toLocaleString();
            const formattedTotalWt = Number(totalWt).toLocaleString();

            group_9 += `<table class="table chat-table mb-0">
                        <thead>
                            <tr>
                                <th>Payload</th>
                                <th colspan="2" class="text-center">CARGO</th>
                                <th colspan="2" class="text-center">BAG</th>
                                <th colspan="2" class="text-center">MAIL</th>
                                <th colspan="2" class="text-center">EIC</th>
                                <th colspan="2" class="text-center">TRANSIT</th>
                                <th colspan="2" class="text-center">TOTAL</th>

                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td></td>
                                <td>PCS</td>
                                <td>WT</td>
                                <td>PCS</td>
                                <td>WT</td>
                                <td>PCS</td>
                                <td>WT</td>
                                <td>PCS</td>
                                <td>WT</td>
                                <td>PCS</td>
                                <td>WT</td>
                                <td>PCS</td>
                                <td>WT</td>
                            </tr>
                            <tr>
                                <td class="text-nowrap">${group9Data.dep_iata}-${group9Data.arr_iata}</td>
                                <td>${group9Data.cargo_pcs}</td>
                                <td>${group9Data.cargo}</td>
                                <td>${group9Data.baggage_pcs}</td>
                                <td>${group9Data.baggage}</td>
                                <td>${group9Data.mail_pcs}</td>
                                <td>${group9Data.mail}</td>
                                <td>${group9Data.eic_pcs}</td>
                                <td>${group9Data.eic}</td>
                                <td>${group9Data.transit_pcs}</td>
                                <td>${group9Data.transit}</td>
                                <td>${formattedTotalPcs}</td>
                                <td>${formattedTotalWt}</td>
                            </tr>
                        </tbody>
                    </table>`;
        }


        const group10Data = {
            baggage_ckin_pcs: messageData.baggage_ckin_pcs || '',
            baggage_ckin_wt: messageData.baggage_ckin_wt || '',
            baggage_gate_pcs: messageData.baggage_gate_pcs || '',
            baggage_gate_wt: messageData.baggage_gate_wt || '',
        };

        let group_10 = '';

        if (
            group10Data.baggage_ckin_pcs || group10Data.baggage_ckin_wt ||
            group10Data.baggage_gate_pcs || group10Data.baggage_gate_wt
        ) {
            group_10 += `<table class="table chat-table inline-table w-25 me-3 mb-3">
                            <thead>
                                <tr>
                                    <th colspan="2" class="text-center text-nowrap">BAGGAGE AT CKIN</th>
                                    <th colspan="2" class="text-center text-nowrap">BAGGAGE AT GATE</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>PCS</td>
                                    <td>WT</td>
                                    <td>PCS</td>
                                    <td>WT</td>
                                </tr>
                                <tr>
                                    <td>${group10Data.baggage_ckin_pcs}</td>
                                    <td>${group10Data.baggage_ckin_wt}</td>
                                    <td>${group10Data.baggage_gate_pcs}</td>
                                    <td>${group10Data.baggage_gate_wt}</td>
                                </tr>
                            </tbody>
                        </table>`;
        }


        const group11Data = {
            std_meal_c: messageData.std_meal_c || '',
            std_meal_f: messageData.std_meal_f || '',
            std_meal_w: messageData.std_meal_w || '',
            std_meal_y: messageData.std_meal_y || '',
            std_meal_inf: messageData.std_meal_inf || '',

            spcl_meal_c: messageData.spcl_meal_c || '',
            spcl_meal_f: messageData.spcl_meal_f || '',
            spcl_meal_w: messageData.spcl_meal_w || '',
            spcl_meal_y: messageData.spcl_meal_y || '',
            spcl_meal_inf: messageData.spcl_meal_inf || '',

            capacity_f: messageData.capacity_f || null,
            capacity_j: messageData.capacity_j || null,
            capacity_c: messageData.capacity_c || null,
            capacity_s: messageData.capacity_s || null,
            capacity_w: messageData.capacity_w || null,
            capacity_m: messageData.capacity_m || null,
            capacity_y: messageData.capacity_y || null,
            flag_mvt_ldm: messageData.flag_mvt_ldm || null,
        };

        let group_11 = '';

        const hasStd = group11Data.std_meal_c || group11Data.std_meal_f || group11Data.std_meal_w || group11Data
            .std_meal_y || group11Data.std_meal_inf;
        const hasSpcl = group11Data.spcl_meal_c || group11Data.spcl_meal_f || group11Data.spcl_meal_w || group11Data
            .spcl_meal_y || group11Data.spcl_meal_inf;

        if (hasStd || hasSpcl) {
            group_11 += `<table class="table chat-table">
        <thead>
            <tr><th colspan="7">CATERING</th></tr>
        </thead>
        <tbody>
            <tr>
                <th></th>`;

            group_11 += `<td>${group11Data.capacity_f ? 'F' : ''}</td>`;
            group_11 += `<td>${group11Data.capacity_j ? 'J' : (group11Data.capacity_c ? 'C' : '')}</td>`;
            group_11 += `<td>${group11Data.capacity_s ? 'S' : (group11Data.capacity_w ? 'W' : '')}</td>`;
            group_11 +=
                `<td>${group11Data.capacity_m || group11Data.capacity_y || group11Data.flag_mvt_ldm == 1 ? 'Y' : ''}</td>`;
            group_11 += `<td>Total</td>`;
            group_11 += `<td>INF</td>
            </tr>`;

            // STD Meal Row
            const stdTotal = (
                parseFloat(group11Data.std_meal_c || 0) +
                parseFloat(group11Data.std_meal_f || 0) +
                parseFloat(group11Data.std_meal_w || 0) +
                parseFloat(group11Data.std_meal_y || 0)
            );

            group_11 += `<tr>
                <td>STD MEAL</td>
                <td>${group11Data.std_meal_f}</td>
                <td>${group11Data.std_meal_c}</td>
                <td>${group11Data.std_meal_w}</td>
                <td>${group11Data.std_meal_y}</td>
                <td>${stdTotal > 0 ? stdTotal : ''}</td>
                <td>${group11Data.std_meal_inf}</td>
            </tr>`;

            // SPCL Meal Row
            const spclTotal = (
                parseFloat(group11Data.spcl_meal_c || 0) +
                parseFloat(group11Data.spcl_meal_f || 0) +
                parseFloat(group11Data.spcl_meal_w || 0) +
                parseFloat(group11Data.spcl_meal_y || 0)
            );

            group_11 += `<tr>
                    <td>SPCL MEAL</td>
                    <td>${group11Data.spcl_meal_f}</td>
                    <td>${group11Data.spcl_meal_c}</td>
                    <td>${group11Data.spcl_meal_w}</td>
                    <td>${group11Data.spcl_meal_y}</td>
                    <td>${spclTotal > 0 ? spclTotal : ''}</td>
                    <td>${group11Data.spcl_meal_inf}</td>
                </tr>`;

            group_11 += `</tbody></table>`;
        }






        const tablesHtml = group_first + second_group + group_3 + group_4 + group_5 + group_6 + group_7 + group_8 +
            group_9 + group_10 + group_11;


        if (msg.sender_id == userId) {
            html = `
                <div class="answer ${msg.sender_id == userId ? 'right float-end' : 'left float-start'}">
                    <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle"
                        style="background-color: ${msg.sender_id == userId ? '#E6F6FE' : '#FFF4E8'}; color: #071437; border: 1px solid #FFD699; font-weight: bold;">
                        ${profile}
                    </div>
                    <div class="chat-message text text-dark w-100">
                        <span class="messageFromRight">CKIN</span>
                        ${nameHtml}
                        ${tablesHtml}
                        <div class="text-end chat-datetime">${formattedTime}</div>
                    </div>
                </div>`;
        } else {
            html = `
                <div class="answer ${msg.sender_id == userId ? 'right float-end' : 'left float-start'}">
                    <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle"
                        style="background-color: ${msg.sender_id == userId ? '#E6F6FE' : '#FFF4E8'}; color: #071437; border: 1px solid #FFD699; font-weight: bold;">
                        ${profile}
                    </div>
                    <div class="chat-message text text-dark w-100">
                        <span class="messageFromRight">CKIN</span>
                        ${nameHtml}
                        ${tablesHtml}
                        <div class="text-end chat-datetime">${formattedTime}</div>
                    </div>
                </div>`;
        }




        return html;
    }


    // SSR Message View load From Firebase
    function ssrMessageView(msg, lastSenderId) {
        var html = "";

        var date = new Date(msg.created_at.seconds * 1000);
        var options = {
            day: '2-digit',
            month: 'short',
            year: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        };

        const sender = getUserById(msg.sender_id);

        var initials = sender.name
            .split(' ')
            .map(word => word.charAt(0).toUpperCase())
            .join('');

        var profile = initials;
        if (sender.avatar != null) {
            profile = `<img src="/uploads/avatar/${sender.avatar}" class="rounded-circle" alt="${sender.name}">`;
        }

        var formattedTime = new Intl.DateTimeFormat('en-GB', options).format(date).replace(',', '');

        let nameHtml = '';
        if (lastSenderId !== msg.sender_id) {
            nameHtml =
                `<div class="name ${msg.sender_id == userId ? 'text-end' : 'text-start'}" style="border-bottom:1px solid #93BAF9 !important;padding-top: 3px;padding-bottom:3px ;font-size: 11px!important;">${sender.name} - ${sender.airport?.iata_code}</div>`;
        }

        const m = msg.message;

        // SSR Table Format: Name / Value
        let tableRows = '';
        for (let key in m) {
            tableRows +=
                `<tr><td style="text-transform: capitalize;">${key.replace(/_/g, ' ')}</td><td>${m[key]}</td></tr>`;
        }

        const ssrTable = `
    <div class="table-responsive">
        <table class="table chat-table m-0" style="font-size: 13px;">
            <thead>
                <tr>
                    <th>SSR Name</th>
                    <th>SSR Value</th>
                </tr>
            </thead>
            <tbody>
                ${tableRows}
            </tbody>
        </table>
    </div>`;

        if (msg.sender_id == userId) {
            html = `<div class="answer right float-end">
            <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle" style="background-color: #E6F6FE; color: #071437;border: 1px solid #93BAF9; font-weight: bold;">${profile}</div>
            <div class="chat-message text text-dark w-100">
                <span class="messageFromRight">SSR</span>
                ${nameHtml}
                ${ssrTable}
                <div class="text-end chat-datetime">${formattedTime}</div>
            </div>
        </div>`;
        } else {
            html = `<div class="answer left text-start float-start">
            <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle" style="background-color: #FFF4E8; color: #071437;border: 1px solid #bcbaae; font-weight: bold;">${profile}</div>
            <div class="chat-message text text-dark w-100">
                <span class="messageFromRight">SSR</span>
                ${nameHtml}
                ${ssrTable}
                <div class="text-end chat-datetime">${formattedTime}</div>
            </div>
        </div>`;
        }

        return html;
    }

    // Arr Message View load From Firebase
    function arrMessageView(msg, lastSenderId) {
        var html = "";

        var date = new Date(msg.created_at.seconds * 1000);
        var options = {
            day: '2-digit',
            month: 'short',
            year: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        };

        const sender = getUserById(msg.sender_id);

        var initials = sender.name
            .split(' ')
            .map(word => word.charAt(0).toUpperCase())
            .join('');

        var profile = initials;
        if (sender.avatar != null) {
            profile = `<img src="/uploads/avatar/${sender.avatar}" class="rounded-circle" alt="${sender.name}">`;
        }

        var formattedTime = new Intl.DateTimeFormat('en-GB', options).format(date).replace(',', '');

        let nameHtml = '';
        if (lastSenderId !== msg.sender_id) {
            nameHtml =
                `<div class="name ${msg.sender_id == userId ? 'text-end' : 'text-start'}" style="border-bottom:1px solid #93BAF9 !important;padding-top: 3px;padding-bottom:3px ;font-size: 11px!important;">${sender.name} - ${sender.airport?.iata_code}</div>`;
        }

        const m = msg.message;


        const lofoTable = `
        <div class="table-responsive">
            <table class="table chat-table m-0" style="font-size: 13px;">
                <thead class="">
                    <tr>
                        <th>Lofo Staff</th>
                        <th>Lofo Remarks</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>MHB AHL</th>
                        <th>OHD</th>
                        <th>DPR</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>${m.lofo}</td>
                        <td>${m.lofo_remarks}</td>
                        <td>${m.start_time}</td>
                        <td>${m.end_time}</td>
                        <td>${m.mhb_ahl}</td>
                        <td>${m.ohd}</td>
                        <td>${m.dpr}</td>
                    </tr>
                </tbody>
            </table>
        </div>`;

        if (msg.sender_id == userId) {
            html = `<div class="answer right float-end">
            <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle" style="background-color: #E6F6FE; color: #071437;border: 1px solid #93BAF9; font-weight: bold;">${profile}</div>
            <div class="chat-message text text-dark w-100">
                <span class="messageFromRight">ARR</span>
                ${nameHtml}
                ${lofoTable}
                <div class="text-end chat-datetime">${formattedTime}</div>
            </div>
        </div>`;
        } else {
            html = `<div class="answer left text-start float-start">
            <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle" style="background-color: #FFF4E8; color: #071437;border: 1px solid #bcbaae; font-weight: bold;">${profile}</div>
            <div class="chat-message text text-dark w-100">
                <span class="messageFromRight">ARR</span>
                ${nameHtml}
                ${lofoTable}
                <div class="text-end chat-datetime">${formattedTime}</div>
            </div>
        </div>`;
        }

        return html;
    }

    // PTS Message View load From Firebase
    function ptsMessageView(msg, lastSenderId) {
        let html = "";

        // Handle different timestamp formats
        let date;
        if (msg.created_at && msg.created_at.seconds) {
            date = new Date(msg.created_at.seconds * 1000);
        } else if (msg.created_at) {
            date = new Date(msg.created_at);
        } else {
            date = new Date();
        }

        const options = {
            day: '2-digit',
            month: 'short',
            year: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        };

        const sender = getUserById(msg.sender_id);
        const initials = sender.name.split(' ').map(w => w.charAt(0).toUpperCase()).join('');

        let profile = initials;
        if (sender.avatar != null) {
            profile = `<img src="/uploads/avatar/${sender.avatar}" class="rounded-circle" alt="${sender.name}">`;
        }

        const formattedTime = new Intl.DateTimeFormat('en-GB', options).format(date).replace(',', '');

        let nameHtml = '';
        if (lastSenderId !== msg.sender_id) {
            nameHtml =
                `<div class="name ${msg.sender_id == userId ? 'text-end' : 'text-start'}" style="border-bottom:1px solid #FFD699; padding-top: 3px; padding-bottom:3px; font-size: 11px!important;">${sender.name} - ${sender.airport?.iata_code}</div>`;
        }

        const m = msg.message || {}; // Just the request-saved data

        // ✅ Just render whatever is saved
        let rows = '';
        Object.entries(m).forEach(([key, value]) => {
            if (value !== '' && value !== null) {
                rows += `<tr><td>${key.replace(/_/g, ' ').toUpperCase()}</td><td>${value}</td></tr>`;
            }
        });

        const ptsTable = `
        <div class="table-responsive">
            <table class="table chat-table m-0" style="font-size: 13px;">

                <tbody>
                    ${rows}
                </tbody>
            </table>
        </div>`;

        if (msg.sender_id == userId) {
            html = `<div class="answer right float-end">
            <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle" style="background-color: #E6F6FE; color: #071437; border: 1px solid #FFD699; font-weight: bold;">${profile}</div>
            <div class="chat-message text text-dark w-100">
                <span class="messageFromRight">PTS</span>
                ${nameHtml}
                ${ptsTable}
                <div class="text-end chat-datetime">${formattedTime}</div>
            </div>
        </div>`;
        } else {
            html = `<div class="answer left text-start float-start">
            <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle" style="background-color: #FFF4E8; color: #071437; border: 1px solid #FFD699; font-weight: bold;">${profile}</div>
            <div class="chat-message text text-dark w-100">
                <span class="messageFromRight">PTS</span>
                ${nameHtml}
                ${ptsTable}
                <div class="text-end chat-datetime">${formattedTime}</div>
            </div>
        </div>`;
        }

        return html;
    }

    // DSR Message View load From Firebase
    function dsrMessageView(msg, lastSenderId) {
        var html = "";

        var date = new Date(msg.created_at.seconds * 1000);
        var options = {
            day: '2-digit',
            month: 'short',
            year: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        };

        const sender = getUserById(msg.sender_id);

        var initials = sender.name
            .split(' ')
            .map(word => word.charAt(0).toUpperCase())
            .join('');

        var profile = initials;
        if (sender.avatar != null) {
            profile = `<img src="/uploads/avatar/${sender.avatar}" class="rounded-circle" alt="${sender.name}">`;
        }

        var formattedTime = new Intl.DateTimeFormat('en-GB', options).format(date).replace(',', '');

        let nameHtml = '';
        if (lastSenderId !== msg.sender_id) {
            nameHtml =
                `<div class="name ${msg.sender_id == userId ? 'text-end' : 'text-start'}" style="border-bottom:1px solid #93BAF9 !important;padding-top: 3px;padding-bottom:3px ;font-size: 11px!important;">${sender.name} - ${sender.airport?.iata_code}</div>`;
        }

        const dsr = msg.message;

        const dsrTable = `
        <div class="table-responsive">
            <table class="table chat-table m-0" style="font-size: 13px;">
                <thead class="">
                    <tr>
                        <th>Flight No</th>
                        <th>Date of Issue</th>
                        <th>Date</th>
                        <th>Pax Name</th>
                        <th>Currency</th>
                        <th>Amount</th>
                        <th>PNR</th>
                        <th>FOP</th>
                        <th>Service</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>${dsr.flight_no || '-'}</td>
                        <td>${dsr.doi || '-'}</td>
                        <td>${dsr.date || '-'}</td>
                        <td>${dsr.pax_name || '-'}</td>
                        <td>${dsr.currency || '-'}</td>
                        <td>${dsr.amount || '-'}</td>
                        <td>${dsr.pnr || '-'}</td>
                        <td>${dsr.fop || '-'}</td>
                        <td>${dsr.service_type || '-'}</td>
                    </tr>
                </tbody>
            </table>
        </div>`;

        if (msg.sender_id == userId) {
            html = `<div class="answer right float-end">
            <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle" style="background-color: #E6F6FE; color: #071437;border: 1px solid #93BAF9; font-weight: bold;">${profile}</div>
            <div class="chat-message text text-dark w-100">
                 <span class="messageFromRight">DSR</span>
                ${nameHtml}
                ${dsrTable}
                <div class="text-end chat-datetime">${formattedTime}</div>
            </div>
        </div>`;
        } else {
            html = `<div class="answer left text-start float-start">
            <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle" style="background-color: #FFF4E8; color: #071437;border: 1px solid #bcbaae; font-weight: bold;">${profile}</div>
            <div class="chat-message text text-dark w-100">
                 <span class="messageFromRight">DSR</span>
                ${nameHtml}
                ${dsrTable}
                <div class="text-end chat-datetime">${formattedTime}</div>
            </div>
        </div>`;
        }

        return html;
    }


    // FHR Message View load From Firebase

    function fhrMessageView(msg, lastSenderId) {
        var html = "";

        // Handle created_at format
        let date;
        if (msg.created_at && msg.created_at.seconds) {
            date = new Date(msg.created_at.seconds * 1000);
        } else if (msg.created_at) {
            date = new Date(msg.created_at);
        } else {
            date = new Date();
        }

        const options = {
            day: '2-digit',
            month: 'short',
            year: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        };

        const sender = getUserById(msg.sender_id);
        const initials = sender.name
            .split(' ')
            .map(word => word.charAt(0).toUpperCase())
            .join('');

        var profile = initials;
        if (sender.avatar != null) {
            profile = `<img src="/uploads/avatar/${sender.avatar}" class="rounded-circle" alt="${sender.name}">`;
        }

        const formattedTime = new Intl.DateTimeFormat('en-GB', options).format(date).replace(',', '');

        let nameHtml = '';
        if (lastSenderId !== msg.sender_id) {
            nameHtml =
                `<div class="name ${msg.sender_id == userId ? 'text-end' : 'text-start'}" style="border-bottom:1px solid #FFD699; padding-top: 3px; padding-bottom:3px; font-size: 11px!important;">${sender.name} - ${sender.airport?.iata_code}</div>`;
        }

        const m = msg.message || {};

        let rows = '';
        for (const key in m) {
            if (m.hasOwnProperty(key) && m[key] !== '' && m[key] !== null) {
                rows += `
                <tr>
                            <td>${key.replace(/_/g, ' ').toUpperCase()}</td>
                </tr>
                <tr>
                    <td><div class="border">${m[key]}</div></td>
                </tr>`;

            }
        }

        const fhrTable = `
        <div class="table-responsive">
            <table class="table chat-table m-0" style="font-size: 13px;">

                <tbody>
                    ${rows}
                </tbody>
            </table>
        </div>`;

        if (msg.sender_id == userId) {
            html = `<div class="answer right float-end">
            <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle" style="background-color: #E6F6FE; color: #071437; border: 1px solid #FFD699; font-weight: bold;">${profile}</div>
            <div class="chat-message text text-dark w-100">
                <span class="messageFromRight">FHR</span>
                ${nameHtml}
                ${fhrTable}
                <div class="text-end chat-datetime">${formattedTime}</div>
            </div>
        </div>`;
        } else {
            html = `<div class="answer left text-start float-start">
            <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle" style="background-color: #FFF4E8; color: #071437; border: 1px solid #FFD699; font-weight: bold;">${profile}</div>
            <div class="chat-message text text-dark w-100">
                <span class="messageFromRight">FHR</span>
                ${nameHtml}
                ${fhrTable}
                <div class="text-end chat-datetime">${formattedTime}</div>
            </div>
        </div>`;
        }

        return html;
    }

    // Staff Message View load From Firebase
    function staffMessageView(msg, lastSenderId) {
        let html = '';

        // Format created_at timestamp
        let date;
        if (msg.created_at && msg.created_at.seconds) {
            date = new Date(msg.created_at.seconds * 1000);
        } else if (msg.created_at) {
            date = new Date(msg.created_at);
        } else {
            date = new Date();
        }

        const options = {
            day: '2-digit',
            month: 'short',
            year: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        };
        const formattedTime = new Intl.DateTimeFormat('en-GB', options).format(date).replace(',', '');

        // Get sender info
        const sender = getUserById(msg.sender_id);
        const initials = sender.name.split(' ').map(w => w.charAt(0).toUpperCase()).join('');
        const profile = sender.avatar ?
            `<img src="/uploads/avatar/${sender.avatar}" class="rounded-circle" alt="${sender.name}">` :
            initials;

        let nameHtml = '';
        if (lastSenderId !== msg.sender_id) {
            nameHtml =
                `<div class="name ${msg.sender_id == userId ? 'text-end' : 'text-start'}" style="border-bottom:1px solid #FFD699; padding-top: 3px; padding-bottom:3px; font-size: 11px!important;">${sender.name} - ${sender.airport?.iata_code}</div>`;
        }

        // Extract the services array safely
        const services = msg.message?.servicesData?.services ?? [];

        // Build rows
        let rows = '';
        services.forEach(service => {
            const serviceName = service.service || '';
            const employees = service.employeeNames || '';
            rows += `<tr><td>${serviceName}</td><td>${employees}</td></tr>`;
        });

        const staffTable = `
        <div class="table-responsive">
            <table class="table chat-table m-0" style="font-size: 13px;">
                <thead>
                    <tr>
                        <th>Service Name</th>
                        <th>Employee Name</th>
                    </tr>
                </thead>
                <tbody>
                    ${rows}
                </tbody>
            </table>
        </div>`;

        // Final chat HTML
        html = `
        <div class="answer ${msg.sender_id == userId ? 'right float-end' : 'left float-start'}">
            <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle"
                style="background-color: ${msg.sender_id == userId ? '#E6F6FE' : '#FFF4E8'}; color: #071437; border: 1px solid #FFD699; font-weight: bold;">
                ${profile}
            </div>
            <div class="chat-message text text-dark w-100">
                <span class="messageFromRight">STAFF</span>
                ${nameHtml}
                ${staffTable}
                <div class="text-end chat-datetime">${formattedTime}</div>
            </div>
        </div>`;

        return html;
    }


    // OCC Message View load From Firebase

    function occMessageView(msg, lastSenderId) {
        var html = "";

        // Format date
        let date;
        if (msg.created_at && msg.created_at.seconds) {
            date = new Date(msg.created_at.seconds * 1000);
        } else if (msg.created_at) {
            date = new Date(msg.created_at);
        } else {
            date = new Date();
        }

        const options = {
            day: '2-digit',
            month: 'short',
            year: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        };

        const sender = getUserById(msg.sender_id);
        const initials = sender.name
            .split(' ')
            .map(word => word.charAt(0).toUpperCase())
            .join('');

        var profile = initials;
        if (sender.avatar != null) {
            profile = `<img src="/uploads/avatar/${sender.avatar}" class="rounded-circle" alt="${sender.name}">`;
        }

        const formattedTime = new Intl.DateTimeFormat('en-GB', options).format(date).replace(',', '');

        let nameHtml = '';
        if (lastSenderId !== msg.sender_id) {
            nameHtml =
                `<div class="name ${msg.sender_id == userId ? 'text-end' : 'text-start'}" style="border-bottom:1px solid #FFD699; padding-top: 3px; padding-bottom:3px; font-size: 11px!important;">${sender.name} - ${sender.airport?.iata_code}</div>`;
        }

        const broadcastMessage = msg.message ?? '';

        const occTable = `
        <div class="table-responsive">
            <table class="table chat-table m-0" style="font-size: 13px;">
                <tbody>
                    <tr>
                        <th>${broadcastMessage}</th>
                    </tr>
                </tbody>
            </table>
        </div>`;

        if (msg.sender_id == userId) {
            html = `<div class="answer right float-end">
            <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle" style="background-color: #E6F6FE; color: #071437; border: 1px solid #FFD699; font-weight: bold;">${profile}</div>
            <div class="chat-message text text-dark w-100">
                <span class="messageFromRight">OCC</span>
                ${nameHtml}
                ${occTable}
                <div class="text-end chat-datetime">${formattedTime}</div>
            </div>
        </div>`;
        } else {
            html = `<div class="answer left text-start float-start">
            <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle" style="background-color: #FFF4E8; color: #071437; border: 1px solid #FFD699; font-weight: bold;">${profile}</div>
            <div class="chat-message text text-dark w-100">
                <span class="messageFromRight">OCC</span>
                ${nameHtml}
                ${occTable}
                <div class="text-end chat-datetime">${formattedTime}</div>
            </div>
        </div>`;
        }

        return html;
    }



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

        //Upper TRC Tab
        $(document).on('click', '#upperTRC', function(e) {
            e.preventDefault();
            var flight_id = getQueryParam('flight_id');
            let url = 'flight-comm/get_trc_form'; // Update this to your correct route.
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    flight_id: flight_id
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    jQuery('#trcForm').html(response);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching SOD data:', error);
                }
            });
        });

        //Upper CKIN Tab
        $(document).on('click', '#upperCKIN', function(e) {
            e.preventDefault();
            var flight_id = getQueryParam('flight_id');

            let url = 'flight-comm/get_ckin_form'; // Update this to your correct route.
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    flight_id: flight_id
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    jQuery('#ckinForm').html(response);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching SOD data:', error);
                }
            });
        })

        // Upper ARR Tab
        $(document).on('click', '#upperARR', function(e) {
            e.preventDefault();
            var flight_id = getQueryParam('flight_id');

            let url = 'flight-comm/get_arr_form'; // Update this to your correct route.
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    flight_id: flight_id
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    jQuery('#arrupperForm').html(response);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching SOD data:', error);
                }
            });
        })

        // SOD TAB DATA
        $(document).on('click', '#loadFlightCommsSOD', function(e) {
            e.preventDefault();
            var flight_id = getQueryParam('flight_id');
            var urlParams = new URLSearchParams(window.location.search);
            var date = urlParams.get('date');
            var airport_id = $('#flight_airport_id').val();


            let url = 'flight-comm/get_sod_form'; // Update this to your correct route.
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    flight_id: flight_id,
                    'airport_id': airport_id,
                    'date': date
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    jQuery('#sodForm').html(response);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching SOD data:', error);
                }
            });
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
            var urlParams = new URLSearchParams(window.location.search);
            var date = urlParams.get('date');
            var airport_id = $('#flight_airport_id').val();
            var airline_id = $('#flight_airline_id').val();
            var airport_name = $('#airportIataIcao').val();

            $.ajax({
                url: "{{ url('fligh-comm/add-staff_model') }}",
                method: 'GET',
                data: {
                    'flight_id': flight_id,
                    'airport_id': airport_id,
                    'airport_name': airport_name,
                    'airline_id': airline_id,
                    'date': date
                },
                success: function(data) {
                    // Handle success
                    $('#loader').hide();
                    $("#addNewStaffFormBody").html(data);
                    $("#addNewStaffModalMain").modal('show');
                    $('select[data-control="select2"]').each(function() {
                        $(this).select2({
                            dropdownParent: $('.addNewStaffModalMain'),
                            closeOnSelect: $(this).data(
                                'close-on-select') === true,
                            placeholder: $(this).data('placeholder'),
                            allowClear: $(this).data('allow-clear') === true
                        });
                    });
                    $('.dmyDatepicker').datetimepicker({
                        format: 'd-M-Y',
                        timepicker: false
                    });
                    initDateTimePicker();
                },
                error: function(xhr, status, error) {
                    $('#loader').hide();
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                        .responseJSON.message : "Failed to add Flight No ";
                    toastr.error("Error", errorMessage, MESSAGE_ERROR);
                }
            });


        });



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

        $(document).on('click', '.copy_act_start_time', function() {
            var sla_time = $('#start_time_sla').val();
            var inputField = $(this).closest('.row').find('#start_time_act');

            // Set the SLA time in the `start_time_act` input field
            if (sla_time) {
                inputField.val(sla_time); // Update the value
            }

        });

        $(document).on('click', '.copy_act_release_time', function() {
            var sla_time = $('#release_time_sla').val();
            var inputField = $(this).closest('.row').find('#release_time_act');

            // Set the SLA time in the `start_time_act` input field
            if (sla_time) {
                inputField.val(sla_time); // Update the value
            }

        });
    });


    // Display number Format
    function formatNumber(input) {
        let rawValue = input.value.replace(/,/g, '');
        input.value = rawValue.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }

    // Catering Total Calculation
    function calculateCateringTotal() {
        let stdtotal = 0;
        let spcltotal = 0;
        let ftotal = 0;
        let ctotal = 0;
        let wtotal = 0;
        let ytotal = 0;
        let inftotal = 0;
        let cateringtotal = 0;

        document.querySelectorAll('.std-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            stdtotal += value;
        });
        document.querySelectorAll('.spcl-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            spcltotal += value;
        });
        document.querySelectorAll('.f-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            ftotal += value;
        });
        document.querySelectorAll('.c-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            ctotal += value;
        });
        document.querySelectorAll('.w-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            wtotal += value;
        });
        document.querySelectorAll('.y-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            ytotal += value;
        });
        document.querySelectorAll('.inf-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            inftotal += value;
        });
        document.querySelectorAll('.cat-total').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            cateringtotal += value;
        });

        function updateElementValue(id, value) {
            let element = document.getElementById(id);
            if (element) {
                element.value = value;
            }
        }

        // Update the total field
        updateElementValue('std_total', stdtotal);
        updateElementValue('spcl_total', spcltotal);
        updateElementValue('f_total', ftotal);
        updateElementValue('c_total', ctotal);
        updateElementValue('w_total', wtotal);
        updateElementValue('y_total', ytotal);
        updateElementValue('inf_total', inftotal);
        updateElementValue('total_catering', cateringtotal);
    }

    // Add event listeners to all inputs to trigger total calculation on input change
    document.querySelectorAll('.std-input, .spcl-input, .f-input, .c-input, .w-input, .y-input, .inf-input')
        .forEach(input => input.addEventListener('input', calculateCateringTotal));
    // End Zone Seating Total Calculation


    document.addEventListener('DOMContentLoaded', function() {
        // Function to copy time
        function copyTime(sourceClass, targetClass, _this) {
            var sourceElement = _this.closest('.sla-info').querySelector(`#${sourceClass}`);
            var targetElement = _this.closest('.sla-info').querySelector(`#${targetClass}`);
            if (sourceElement && targetElement) {
                var sourceValue = sourceElement.value;
                if (sourceValue) {
                    targetElement.value = sourceValue;
                    console.log(`${targetClass} value set to: ${sourceValue}`);
                } else {
                    console.log(`${sourceClass} is empty, nothing to copy`);
                }
            } else {
                console.log(`Source or target element not found`);
            }
        }

        // Event delegation for cloning and newly added elements
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('copy_sla_start_time')) {
                // Copy SLA Start Time to PLN Start Time
                copyTime('start_time_sla', 'start_time_pln', e.target);
            }

            if (e.target.classList.contains('copy_sla_release_time')) {
                // Copy SLA Release Time to PLN Release Time
                copyTime('release_time_sla', 'release_time_pln', e.target);
            }

            if (e.target.classList.contains('copy_act_start_time')) {
                // Copy PLN Start Time to ACT Start Time
                copyTime('start_time_pln', 'start_time_act', e.target);
            }

            if (e.target.classList.contains('copy_act_release_time')) {
                // Copy PLN Release Time to ACT Release Time
                copyTime('release_time_pln', 'release_time_act', e.target);
            }
        });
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
