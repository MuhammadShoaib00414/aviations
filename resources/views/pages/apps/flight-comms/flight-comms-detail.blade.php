<div class="card" id="kt_chat_messenger">
    <div class="card-header p-2 pb-0" id="kt_chat_messenger_header">
        <div class="row width100">
            <div class="col-lg-9">
                <div class="row">
                    <div class="col">

                        <a class="rightPanelAirlineNo fw-bolder fs-2 mt-3" target="_blank"
                            href="#">{{ $flight_details['flight']['flight_info'] }}</a>
                        <a class="rightPanelAirlineReg text-dark fs-4 ps-3">
                            {{ $flight_details['aircraft_aircraft_gate'] }}</a>
                    </div>
                    <div class="col mt-1">
                        <a class="rightPanelAirlineNo fw-bolder fs-4 mt-3 ps-4">GATE:</a>
                        <a>{{ $flight_details['flight']['gate'] }}</a>
                        <a class="rightPanelAirlineNo fw-bolder fs-4 mt-3 ps-4">POS:</a>
                        <a>{{ $flight_details['flight']['pos'] }}</a>
                    </div>
                </div>
            </div>

            <div class="col card-toolbar justify-content-end">
                <div class="d-flex">
                    <button type="button"
                        class="btn m-btn--pill m-btn--air btn-flex fw-bold btn-sm m-btn m-btn--custom ms-2 text-light deleteBtn   btn-active-danger btn-active-color-white">INBOUND
                        FLIGHT</button>
                </div>
            </div>
        </div>
        <ul class="nav nav-tabs nav-line-tabs mt-4 fs-6" role="tablist">
            <li class="nav-item px-1 mx-1 h-20px fs-8" role="presentation">
                <a class="nav-link active " data-bs-toggle="tab" href="#kt_tab_pane_0" aria-selected="true"
                    role="tab">Chat</a>
            </li>
            <li class="nav-item px-1 mx-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_1" aria-selected="false" role="tab"
                    tabindex="-1">TRC</a>
            </li>
            <li class="nav-item px-1 mx-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_2" aria-selected="false" role="tab"
                    tabindex="-1">CKIN</a>
            </li>
            <li class="nav-item px-1 mx-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_3" aria-selected="false" role="tab"
                    tabindex="-1">ARR</a>
            </li>
            <li class="nav-item px-1 mx-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_4" aria-selected="false" role="tab"
                    tabindex="-1">PIC</a>
            </li>
            <li class="nav-item px-1 mx-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'MVT') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_5" aria-selected="false" role="tab"
                    tabindex="-1">MVT</a>
            </li>
            <li class="nav-item px-1 mx-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'LDM') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_6" aria-selected="false" tabindex="-1"
                    role="tab">LDM</a>
            </li>
            <li class="nav-item px-1 mx-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'LIR') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_7" aria-selected="false" tabindex="-1"
                    role="tab">LIR</a>
            </li>
            <li class="nav-item px-1 mx-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'LDS') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_8" aria-selected="false" tabindex="-1"
                    role="tab">LDS</a>
            </li>
            <li class="nav-item px-1 mx-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'NOCTOC') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_9" aria-selected="false" tabindex="-1"
                    role="tab">NOTOC</a>
            </li>
            <li class="nav-item px-1 mx-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'CPM') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_10" aria-selected="false"
                    role="tab" tabindex="-1">CPM</a>
            </li>
            <li class="nav-item px-1 mx-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, ['PAL', 'CAL']) !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_11" aria-selected="false"
                    tabindex="-1" role="tab">PAL/CAL</a>
            </li>
            <li class="nav-item px-1 mx-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'PSM') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_12" aria-selected="false"
                    tabindex="-1" role="tab">PSM</a>
            </li>
            <li class="nav-item px-1 mx-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'PTM') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_13" aria-selected="false"
                    tabindex="-1" role="tab">PTM</a>
            </li>
            <li class="nav-item px-1 mx-1 h-20px fs-8" role="presentation" {!! check_msg_available($flight_messages, 'SOD') !!}>
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_14" aria-selected="false"
                    tabindex="-1" role="tab">SOD</a>
            </li>

        </ul>
    </div>
    <div class="tab-content">
        <div class="chat tab-pane active show" id="kt_tab_pane_0">
            <div class="card-body" id="kt_chat_messenger_body">
                <div class="scroll-y h-400px" data-kt-element="messages" data-kt-scroll="true"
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

                                        <div class="appendme ">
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
                                        </div>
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
                        <button class="w-125px submitButton"id="toggleTabButton" type="button"
                            data-kt-element="send">Update Info</button>
                        <button type="button" class="bg-transparent border-0 btn-icon btn-active-light-primary me-1"
                            data-bs-toggle="modal" data-bs-target="#attchmentModal">
                            <i
                                class="ki-duotone ki-paper-clip fs-3 clip bg-dark text-light rounded-circle p-2 fs-6"></i>
                        </button>
                    </div>
                    <input type="hidden" id="c_flight_id" value="{{ $flight_details['flight']['id'] }}">
                    <textarea class="input rounded mb-2 " rows="3" data-kt-element="input" placeholder="Type Your Message Here"
                        id="chat_message"></textarea>
                    <button class=" submitButton w-80px px-2" data-kt-element="send" onclick="chat()">Send</button>
                </div>
            </div>
            {{-- Bottom Tab --}}

            <div id="toggleTab">
                <div
                    class="row d-flex align-items-center px-0 flightCommsLowerTab text-dark fw-bold border-0 m-2 my-0 rounded pb-0">
                    <div class="col-lg-10 col-md-12 col-sm-6 px-0">
                        <div class="d-flex align-items-center mt-2">
                            <ul class="nav nav-tabs nav-line-tabs mt-0" role="tablist">
                                <li class="nav-item-inner ps-1" role="presentation">
                                    <a role="tab" aria-selected="false" href="#trc" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active"
                                        tabindex="-1">TRC</a>
                                </li>
                                <li class="nav-item-inner ps-1" role="presentation">
                                    <a role="tab" aria-selected="false" href="#chkin" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                        tabindex="-1">CHECK
                                        IN</a>
                                </li>
                                <li class="nav-item-inner ps-1" role="presentation">
                                    <a role="tab" aria-selected="false" href="#ssr" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                        tabindex="-1">SSR</a>
                                </li>
                                <li class="nav-item-inner ps-1" role="presentation">
                                    <a role="tab" aria-selected="true" href="#arr" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                        tabindex="-1">ARR</a>
                                </li>
                                <li class="nav-item-inner ps-1" role="presentation">
                                    <a role="tab" aria-selected="false" href="#pts" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                        tabindex="-1">PTS</a>
                                </li>
                                <li class="nav-item-inner ps-1" role="presentation">
                                    <a role="tab" aria-selected="false" href="#dsr" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                        tabindex="-1">DSR</a>
                                </li>
                                <li class="nav-item-inner ps-1" role="presentation">
                                    <a role="tab" aria-selected="false" href="#fhr" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                        tabindex="-1">FHR</a>
                                </li>
                                <li class="nav-item-inner ps-1" role="presentation">
                                    <a role="tab" aria-selected="false" href="#staff" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                        tabindex="-1">STAFF</a>
                                </li>
                                <li class="nav-item-inner ps-1" role="presentation">
                                    <a role="tab" aria-selected="false" href="#occ" data-bs-toggle="tab"
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                        tabindex="-1">OCC</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 pe-0">
                        <div class="d-flex  float-end">
                            <button class="submitButton w-100px">Save
                                Changes</button>
                        </div>
                    </div>
                </div>
                <div class="tab-content p-3 pt-0">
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
                    <div class="tab-pane fade bg-color-white editable_div active  show" id="trc"
                        role="tabpanel">
                        <div class="d-flex flex-stack">
                            <div class="d-flex align-items-center me-2">
                                <div class="row mt-1 px-1">
                                    <div class="col-lg-2 col-sm-6 px-2 ">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Flight No.
                                        </div>
                                        <div class="d-flex">
                                            <div class="input-group">
                                                <select class="input rounded h-25px fs-8 ps-0" data-control="select2"
                                                    data-close-on-select="false" data-placeholder="Select Flight No"
                                                    data-allow-clear="true" id="flight_number" name="flight_number">

                                                    @foreach ($flight_numbers as $flight)
                                                        @php
                                                            $airport_detail =
                                                                $flight->departureAirport?->iata_code ?? null;
                                                            $airport_detail .=
                                                                ' - ' . $flight->arrivalAirport?->iata_code ?? null;
                                                            // $flight_info = substr($flight->flight_info, 2);
                                                        @endphp

                                                        <option
                                                            {{ $flight_details['flight']['flight_info'] == $flight->id ? 'selected' : '' }}
                                                            value="{{ $flight->id }}">
                                                            {{ $flight_details['flight']['flight_info'] . ' ' . $airport_detail }}
                                                        </option>
                                                        {{--
                                                        <option @if ($flight_details['flight']['flight_number_id'] == $flight->id) selected @endif > {{substr($flight->flight_info, 2) }}
                                                            {{ $flight->departureAirport->iata_code ?? null }} - {{ $flight->arrivalAirport->iata_code ?? null }}
                                                        </option>
                                                        --}}
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Callsign
                                        </div>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded fs-8 h-25px"
                                                value="{{ $flight_details['flight']['call_sign'] }}">
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Date
                                        </div>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded fs-8 h-25px"
                                                value='{{ $flight_details['scheduled_departure_date'] ?? '' }}'>
                                        </div>
                                    </div>
                                    <div class="col px-2 ">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            A/C Type
                                        </div>
                                        <div class="d-flex">
                                            <div class="input-group">

                                                <select class="input rounded h-25px fs-8" data-control="select2"
                                                    data-close-on-select="false" data-placeholder="Select A/C Type"
                                                    data-allow-clear="true" id="aircraft_type_id">
                                                    <option disabled selected>Select A/C Type</option>

                                                    @foreach ($aircraftTypes as $aircraftType)
                                                        <option
                                                            {{ $aircraftType->id == $flight_details['aircraft_type_id'] ? 'selected' : '' }}
                                                            value="{{ $aircraftType->id }}">
                                                            {{ $aircraftType->icao }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            A/C REGN
                                        </div>
                                        <div class="d-flex">
                                            <div class="input-group">
                                                <select required="" type="text" name="text"
                                                    autocomplete="off" class="input rounded h-25px fs-8">
                                                    <option disabled selected>A/C REGN</option>

                                                    @foreach ($aircrafts as $aircraft)
                                                        <option
                                                            {{ $aircraft->id == $flight_details['aircraft_id'] ? 'selected' : '' }}
                                                            value="{{ $aircraft->id }}">
                                                            {{ $aircraft->name }}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Gate
                                        </div>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded fs-8 h-25px" id="gate_trc"
                                                value="{{ $flight_details['flight']['gate'] }}">
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Stand
                                        </div>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded fs-8 h-25px" id="pos_trc">
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Baggage Belt
                                        </div>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded fs-8 h-25px" id=" ">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-center">
                            <div class="col-lg-12 col-sm-6 ">
                                <div
                                    class="tables-structure d-flex justify-content-around tabLowerTrc1 min-h-100px py-3 mx-2">
                                    <table class=" tabLowerTrc2 float-start w-100">
                                        <tbody>
                                            <tr>
                                                <td class=" border border-0 w-100px">
                                                    TRC</td>
                                                <td class="tabLowerTrc4trc">
                                                    <div class="input-group pe-2">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="input rounded" id="name">
                                                        <label class="user-label">Name</label>
                                                    </div>
                                                </td>
                                                <td class="tabLowerTrc4trc">
                                                    <div class="input-group">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="input rounded" id=" ">
                                                        <label class="user-label">Moblie No</label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class=" border border-0 w-100px">
                                                    TRC RMKS</td>
                                                <td class="tabLowerTrc4trc" colspan="2">
                                                    <textarea type="text" name="text" autocomplete="off" class="input rounded" rows="2" id="remarks"></textarea>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                        <div class="row justify-content-between trcTableMain">
                            <div class="col-lg-6 col-sm-12">
                                <table class="inline-table ms-lg-1 w-100">
                                    <thead>
                                        <tr>
                                            <th colspan="10"
                                                class="table-heading-conf border-bottom py-0 border-dark fw-semibold">

                                                A/C & Fuel Data</th>
                                        </tr>
                                        <tr class="h-25px">
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>


                                        <tr>

                                            <td class="fs-9 text-dark">CREW</td>
                                            <td class="border-0 text-center">
                                                <input type="input" value="{{ $flight_details['flight']['crew'] }}"
                                                    name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    id="crew">
                                            </td>
                                            <td class="fs-9 text-dark">PANTRY</td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="{{ $trc->pantry ?? null }}" id="pantry">
                                            </td>
                                            <td class="fs-9 text-dark">DOW</td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="{{ $trc->dow ?? null }}" id="dow">
                                            </td>
                                            <td class="fs-9 text-dark">DOI</td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="{{ $trc->doi_trc ?? null }}" id="doi_trc">
                                            </td>


                                        </tr>

                                        <tr>
                                            <td class="fs-9 text-dark">MTOW</td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="{{ $trc->mtow ?? null }}" id="mtow">
                                            </td>
                                            <td class="fs-9 text-dark">RTOW</td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="{{ $trc->rtow ?? null }}" id="rtow">
                                            </td>
                                            <td class="fs-9 text-dark">E.E.T.</td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="{{ $trc->eet ?? null }}" id="eet">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fs-9 text-dark text-nowrap">BLOCK FUEL</td>
                                            <td class="text-center">
                                                @php
                                                    $taxi = isset($flight_details['flight']['trcs']['taxi'])
                                                        ? floatval($flight_details['flight']['trcs']['taxi'])
                                                        : '-';
                                                    $tof_fuel = isset($flight_details['flight']['trcs']['tof_fuel'])
                                                        ? floatval($flight_details['flight']['trcs']['tof_fuel'])
                                                        : '-';
                                                    if (is_numeric($taxi) && is_numeric($tof_fuel)) {
                                                        $block = $taxi + $tof_fuel;
                                                    } else {
                                                        $block = '-';
                                                    }
                                                @endphp
                                                <input type="text" disabled name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="{{ $block }}" id="block">
                                            </td>
                                            <td class="fs-9 text-dark text-nowrap ">TAXI </td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="{{ $trc->taxi ?? null }}" id="taxi">
                                            </td>
                                            <td class="fs-9 text-dark text-nowrap ">TOF </td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="{{ $trc->tof_fuel ?? null }}" id="tof_fuel">
                                            </td>
                                            <td class="fs-9 text-dark">TRIP</td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="{{ $trc->trip ?? null }}" id="trip">
                                            </td>

                                        </tr>
                                        <tr>
                                            <td class="fs-9 text-dark">CAPTAIN</td>
                                            <td class="border-0 text-center" colspan="7">
                                                <input type="input" value=" " name="text"
                                                    autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1  fs-8"
                                                    id=" ">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-lg-3 col-sm-12">
                                <div class="d-flex flex-column">
                                    <table class="">
                                        <thead>
                                            <tr>
                                                <th colspan="5"
                                                    class="table-heading-conf border-bottom border-dark fw-bold">
                                                    TOTAL ONBOARD
                                                </th>
                                            </tr>
                                            <tr>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @php
                                                $total_value = 0;
                                                $total_bags = 0;
                                                if (
                                                    !empty($flight_details['flight']['sector_ldm']) &&
                                                    $flight_details['flight']['sector_ldm'] != '-'
                                                ) {
                                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                        $total_value += is_numeric($item['pax_a_actual'])
                                                            ? $item['pax_a_actual']
                                                            : 0;
                                                        $total_value += is_numeric($item['pax_c_actual'])
                                                            ? $item['pax_c_actual']
                                                            : 0;
                                                        $total_value += is_numeric($item['pax_w_actual'])
                                                            ? $item['pax_w_actual']
                                                            : 0;
                                                        $total_value += is_numeric($item['pax_y_actual'])
                                                            ? $item['pax_y_actual']
                                                            : 0;
                                                        $total_bags += is_numeric($item['baggage_pcs'])
                                                            ? $item['baggage_pcs']
                                                            : 0;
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
                                                        $total_value_inf += is_numeric($item['pax_inf_actual'])
                                                            ? $item['pax_inf_actual']
                                                            : 0;
                                                    }
                                                }
                                                $total_value_inf += is_numeric(
                                                    $flight_details['flight']['pax_inf_actual'],
                                                )
                                                    ? $flight_details['flight']['pax_inf_actual']
                                                    : 0;
                                            @endphp
                                            <tr>
                                                <td class="d-flex pt-6 fs-2 fw-bolder text-danger ps-5">
                                                    @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                                        PAX &nbsp; &nbsp;:
                                                        {{ $flight_details['flight']['pax_mvt_total'] }} +
                                                        {{ $total_value_inf }} INF
                                                    @else
                                                        @if ($total_value == 0 and $total_value_inf == 0)
                                                        @else
                                                            PAX &nbsp; &nbsp;:
                                                            {{ $total_value }}
                                                            @if ($total_value_inf > 0)
                                                                + {{ $total_value_inf }} INF
                                                            @else
                                                                + 0 INF
                                                            @endif
                                                        @endif
                                                    @endif
                                                </td>
                                                <td class="d-flex pt-2 fs-2 fw-bolder text-danger ps-5">
                                                    @if ($total_bags != 0)
                                                        BAGS : {{ $total_bags }} PCs
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-stack mt-5">

                            <div class="d-flex align-items-center mx-2">



                                <div class="d-flex flex-stack">

                                    <div class="d-flex align-items-center me-2">


                                        <div class="row mt-3">

                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="input rounded" id="dest">
                                                    <label class="user-label">DEST</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <select type="text" name="text" autocomplete="off"
                                                        class="input rounded" id="pos_2">
                                                        <option>11</option>
                                                        <option>12</option>
                                                        <option>13</option>
                                                        <option>14</option>
                                                        <option>21</option>
                                                        <option>22</option>
                                                        <option>23</option>
                                                        <option>31</option>
                                                        <option>32</option>
                                                        <option>33</option>
                                                        <option>41</option>
                                                        <option>42</option>
                                                        <option>43</option>
                                                        <option>5</option>
                                                        <option>51</option>
                                                        <option>52</option>
                                                        <option>53</option>
                                                    </select>
                                                    <label class="user-label">POS</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <select type="text" name="text" autocomplete="off"
                                                        class="input rounded" id="lr">
                                                        <option>L</option>
                                                        <option>R</option>
                                                    </select>
                                                    <label class="user-label">L/R</label>
                                                </div>
                                            </div>
                                            <div class="col-2 px-1">
                                                <div class="input-group">
                                                    <select type="text" name="text" autocomplete="off"
                                                        class="input rounded" id="content">
                                                        <option>B</option>
                                                        <option>C</option>
                                                        <option>M</option>
                                                        <option>E</option>
                                                        <option>B/C</option>
                                                        <option>B/M</option>
                                                        <option>B/F</option>
                                                        <option>B/C/M</option>
                                                        <option>B/C/M/E</option>
                                                        <option>C/M</option>
                                                        <option>C/E</option>
                                                        <option>C/M/E</option>
                                                        <option>M/E</option>
                                                    </select>
                                                    <label class="user-label">CONTENT</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <select type="text" name="text" autocomplete="off"
                                                        class="input rounded" id="uld_id">
                                                        <option></option>
                                                    </select>
                                                    <label class="user-label">ULD ID</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="input rounded" id="owner">
                                                    <label class="user-label">OWNER</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="input rounded" id="pcs">
                                                    <label class="user-label">PCS</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="input rounded" id="wt">
                                                    <label class="user-label">WT</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <select type="text" name="text" autocomplete="off"
                                                        class="input rounded" id="vr">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                        <option>3</option>
                                                        <option>4</option>
                                                    </select>
                                                    <label class="user-label">VR</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="input rounded" id="noctoc">
                                                    <label class="user-label">NOTOC</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="input rounded" id="details">
                                                    <label class="user-label">DETAILS</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-4">
                            <button class="button border-0 bg-transparent ps-0">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                    <path
                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                        stroke-width="1.5"></path>
                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                </svg>
                            </button>
                            <button class="button border-0 bg-transparent">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </button>
                        </div>
                        <div class="d-flex flex-stack mb-8 mt-5">

                            <div class="d-flex">
                                <div class="row">
                                    <div class="col-md-5 pe-0">
                                        <label class="control-label w-125px">Remove
                                            Position:</label>
                                    </div>
                                    <div class="col-md-6 ps-0 d-flex">
                                        <input type="text" name="text" autocomplete="off"
                                            class="input rounded h-25px">
                                        <button class="button ms-1 border-0 bg-transparent">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="icon">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                        <button class="button border-0 bg-transparent">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="iconMinus">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-stack">
                            <div class="d-flex">
                                <button class="submitButton w-100px ms-0" onclick="trc_save()">Save Changes</button>
                            </div>
                        </div>
                    </div>
                    {{-- TRC End --}}

                    {{-- Arr Begin --}}
                    <div class="tab-pane fade bg-color-white editable_div m-1" id="arr" role="tabpanel">
                        <div class="row">
                            <div class="col">
                                <div class="input-group mb-4 mt-2">
                                    <input type="text" name="text" autocomplete="off" class="input rounded"
                                        id="lofo">
                                    <label class="user-label">LOFO</label>
                                </div>
                            </div>
                            <div class="col displayNoneCol">

                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="input-group mb-4">
                                    <textarea type="text" name="text" autocomplete="off" class="input rounded" rows="3" id="lofo_remarks"></textarea>
                                    <label class="user-label">LOFO RMKS</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4 col-sm-6 d-flex">
                                <label class="w-125px">START TIME</label>
                                <div class=" d-flex">
                                    <input type="text" name="text" autocomplete="off"
                                        class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-70px"
                                        id="start_time">
                                    <a
                                        class=" darkBlueBtn w-35px h-25px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 d-flex">
                                <label class="w-100px">END TIME</label>
                                <div class=" d-flex">
                                    <input type="text" name="text" autocomplete="off"
                                        class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-70px"
                                        id="end_time">
                                    <a
                                        class=" darkBlueBtn w-35px h-25px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            <div class="col pe-1">
                                <div class="input-group mb-4">
                                    <input type="text" name="text" autocomplete="off" class="input rounded"
                                        id="mhb_ahl">
                                    <label class="user-label">MHB AHL</label>
                                </div>
                            </div>
                            <div class="col pe-1">
                                <div class="input-group mb-4">
                                    <input type="text" name="text" autocomplete="off" class="input rounded"
                                        id="ohd">
                                    <label class="user-label">OHD</label>
                                </div>
                            </div>
                            <div class="col pe-1">
                                <div class="input-group mb-4">
                                    <input type="text" name="text" autocomplete="off" class="input rounded"
                                        id="dpr">
                                    <label class="user-label">DPR</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="d-flex flex-stack">
                                <div class="d-flex">
                                    <button class="submitButton w-100px" onclick="arr_save()">Save Changes</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- End Begin --}}

                    {{-- OCC Begin --}}
                    <div class="tab-pane fade bg-color-white editable_div" id="occ" role="tabpanel">
                        <div class="row mt-2">
                            <div class="col d-flex">
                                <label class="pe-3">DATE</label>
                                <div class="input-group mb-4">
                                    <input class="input rounded h-25px w-150px" type="date"
                                        value="{{ date('Y-m-d') }}" id="date">
                                </div>
                            </div>
                            <div class="col">
                                <div class="input-group mb-4">
                                    <select type="text" name="text" autocomplete="off"
                                    class="input rounded"  id="airline">
                                    <option value=" ">Select</option>
                                </select>
                                <label class="user-label">Select Airline</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="input-group mb-4">
                                    <select type="text" name="text" autocomplete="off"
                                        class="input rounded"  id="airport">
                                        <option value=" ">Select</option>
                                    </select>
                                    <label class="user-label">Select Airport</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="input-group mb-4">
                                    <select type="text" name="text" autocomplete="off" class="input rounded"
                                        id="type_departure_arrival">
                                        <option selected>DEPARTUE</option>
                                        <option>ARRIVAL</option>
                                        <option>ALL</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="input-group mb-4">
                                    <textarea type="text" name="text" autocomplete="off" class="input rounded" rows="5"
                                        id="broadcast_message"></textarea>
                                    <label class="user-label">Broadcast Message</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="d-flex  float-end">
                                <button class="submitButton w-100px" onclick="occ_save()">Save
                                    Changes</button>
                            </div>
                        </div>
                    </div>
                    {{-- OCC End --}}

                    {{-- DSR Begin --}}
                    <div class="tab-pane fade bg-color-white editable_div" id="dsr" role="tabpanel">
                        <div class="row mt-2">
                            <div class="col-lg-2 col-sm-6 px-2 ">
                                <div class="table-heading-conf fw-semibold ps-2">
                                    Flight No.
                                </div>
                                <div class="d-flex">
                                    <div class="input-group">
                                        <input class="rounded input h-25px fs-8">
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="row mt-1">
                            <div class="col-lg-4 col-sm-6 d-flex mt-2">
                                <label class="pe-5">DOI</label>
                                <div class="input-group ">
                                    <input class="input rounded h-25px" type="date"
                                        value="{{ date('Y-m-d') }}" id="doi">
                                </div>
                            </div>
                            <div class="col-2 displayNone">

                            </div>
                            <div class="col-lg-4 col-sm-6 d-flex mt-2">
                                <label class="pe-3">DATE</label>
                                <div class="input-group ">
                                    <input class="input rounded h-25px" type="date"
                                        value="{{ date('Y-m-d') }}" id="date">
                                </div>
                            </div>
                            <div class="col-10 mt-4">

                                <div class="input-group">
                                    <input type="text" name="text" autocomplete="off"
                                        class="input rounded w-100 mb-1" id="pax_name">
                                    <label class="user-label ">PAX NAME</label>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4 col-sm-6 mt-4">
                                <div class="row">
                                    <div class="col">
                                        <div class="input-group">
                                            <select type="text" name="text" autocomplete="off"
                                                class="input rounded w-100" id="currency">
                                                <option selected value="EURO">EURO</option>
                                                <option value="USD">USD</option>
                                                <option value="GBP">GBP</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="input-group">
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded  mb-1 w-100" id="amount">
                                            <label class="user-label ">AMOUNT</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-2 displayNone">

                            </div>
                            <div class="col-lg-4 col-sm-6 mt-4">

                                <div class="input-group">
                                    <input type="text" name="text" autocomplete="off"
                                        class="input rounded  mb-1" id="pnr">
                                    <label class="user-label ">PNR</label>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4 col-sm-6 mt-4">
                                <div class="input-group">
                                    <select type="text" name="text" autocomplete="off"
                                        class="input rounded"   id="fop">
                                        <option value="Cash">Cash</option>
                                        <option value="Credit Card">Credit Card</option>
                                        <option value="Invoive">Invoive</option>
                                    </select>
                                    <label class="user-label">FOP</label>
                                </div>
                            </div>
                            <div class="col-2 displayNone">

                            </div>
                            <div class="col-lg-4 col-sm-6 mt-4">
                                <div class="input-group">
                                    <select type="text" name="text" autocomplete="off"
                                        class="input rounded"   id="service_type">
                                        <option value="TKT/EMD - NEW">TKT/EMD - NEW</option>
                                        <option value="TKT/EMD - REISSUE">TKT/EMD - REISSUE</option>
                                        <option value="DATE CHANGE">DATE CHANGE</option>
                                        <option value="XSBG">XSBG</option>
                                        <option value="EXST">EXST</option>
                                    </select>
                                    <label class="user-label">SERVICE TYPE</label>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-stack">
                            <div class="d-flex mt-4">
                                <button class="submitButton w-100px" onclick="dsr_save()">Save Changes</button>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="tab-pane fade p-2 bg-color-white editable_div" id="dsr" role="tabpanel">
                            <div class="row">
                                <div class="col d-flex">
                                    <label>FLT NO</label>
                                    <div class="greysmallFeild w-175px ms-5"></div>
                                </div>

                            </div>
                            <div class="row mt-1">
                                <div class="col d-flex mt-2">
                                    <label class="pe-5">DOI</label>
                                    <div class="input-group ">
                                        <input class="input rounded h-25px w-200px" type="date"
                                            value="{{ date('Y-m-d') }}"  id="doi">
                                    </div>
                                </div>
                                <div class="col d-flex mt-2">
                                    <label class="pe-3">DATE</label>
                                    <div class="input-group ">
                                        <input class="input rounded h-25px w-200px" type="date"
                                            value="{{ date('Y-m-d') }}"  id="date">
                                    </div>
                                </div>
                                <div class="col-10 mt-2">

                                    <div class="input-group">
                                        <input required="" type="text" name="text" autocomplete="off"
                                            class="input rounded w-100 mb-1 me-1" id="pax_name">
                                        <label class="user-label ">PAX NAME</label>
                                    </div>

                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-sm-6 mt-2">
                                    <div class="row">
                                        <div class="col">
                                            <div class="input-group">
                                                <select required="" type="text" name="text"
                                                    autocomplete="off" class="input rounded w-100" id="currency">
                                                    <option selected disabled>CURRENCY</option>
                                                    <option value="EURO">EURO</option>
                                                    <option value="USD">USD</option>
                                                    <option value="GBP">GBP</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col px-5">
                                            <div class="input-group">
                                                <input required="" type="text" name="text"
                                                    autocomplete="off" class="input rounded  mb-1 w-100" id="amount">
                                                <label class="user-label ">AMOUNT</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 displayNone">

                                </div>
                                <div class="col mt-2">

                                    <div class="input-group">
                                        <input required="" type="text" name="text" autocomplete="off"
                                            class="input rounded  mb-1" id="pnr">
                                        <label class="user-label ">PNR</label>
                                    </div>

                                </div>
                            </div>
                            <div class="row">
                                <div class="col mt-2">
                                    <div class="input-group">
                                        <select required="" type="text" name="text" autocomplete="off"
                                            class="input rounded" id="fop">
                                            <option selected disabled value="FOP">FOP</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Credit Card">Credit Card</option>
                                            <option value="Invoive">Invoive</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col mt-2">
                                    <div class="input-group">
                                        <select required="" type="text" name="text" autocomplete="off"
                                            class="input rounded" id="service_type">
                                            <option selected disabled> SERVICE TYPE</option>
                                            <option value="TKT/EMD - NEW">TKT/EMD - NEW</option>
                                            <option value="TKT/EMD - REISSUE">TKT/EMD - REISSUE</option>
                                            <option value="DATE CHANGE">DATE CHANGE</option>
                                            <option value="XSBG">XSBG</option>
                                            <option value="EXST">EXST</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-stack">
                                <div class="d-flex mt-3">
                                    <button class="submitButton" onclick="dsr_save()">Save Changes</button>
                                </div>
                            </div>
                        </div> --}}
                    {{-- DSR End --}}

                    {{-- Check In Botton  start --}}
                    <div class="tab-pane fade bg-color-white editable_div " id="chkin" role="tabpanel">
                        <div class="d-flex flex-stack">
                            <div class="d-flex align-items-center me-2">
                                <div class="row mt-1 px-1">
                                    <div class="col-lg-2 col-sm-6 px-2 ">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Flight No.
                                        </div>
                                        <div class="d-flex">
                                            <div class="input-group">
                                                <select class="input rounded h-25px fs-8 ps-0" data-control="select2"
                                                    data-close-on-select="false" data-placeholder="Select Flight No"
                                                    data-allow-clear="true" id="flight_number" name="flight_number">

                                                    @foreach ($flight_numbers as $flight)
                                                        @php
                                                            $airport_detail =
                                                                $flight->departureAirport?->iata_code ?? null;
                                                            $airport_detail .=
                                                                ' - ' . $flight->arrivalAirport?->iata_code ?? null;
                                                            // $flight_info = substr($flight->flight_info, 2);
                                                        @endphp

                                                        <option
                                                            {{ $flight_details['flight']['flight_info'] == $flight->id ? 'selected' : '' }}
                                                            value="{{ $flight->id }}">
                                                            {{ $flight_details['flight']['flight_info'] . ' ' . $airport_detail }}
                                                        </option>
                                                        {{--
                                                        <option @if ($flight_details['flight']['flight_number_id'] == $flight->id) selected @endif > {{substr($flight->flight_info, 2) }}
                                                            {{ $flight->departureAirport->iata_code ?? null }} - {{ $flight->arrivalAirport->iata_code ?? null }}
                                                        </option>
                                                        --}}
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Callsign
                                        </div>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded fs-8 h-25px"
                                                value="{{ $flight_details['flight']['call_sign'] }}">
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Date
                                        </div>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded fs-8 h-25px"
                                                value='{{ $flight_details['scheduled_departure_date'] ?? '' }}'>
                                        </div>
                                    </div>
                                    <div class="col px-2 ">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            A/C Type
                                        </div>
                                        <div class="d-flex">
                                            <div class="input-group">

                                                <select class="input rounded h-25px fs-8" data-control="select2"
                                                    data-close-on-select="false" data-placeholder="Select A/C Type"
                                                    data-allow-clear="true" id="aircraft_type_id">
                                                    <option disabled selected>Select A/C Type</option>

                                                    @foreach ($aircraftTypes as $aircraftType)
                                                        <option
                                                            {{ $aircraftType->id == $flight_details['aircraft_type_id'] ? 'selected' : '' }}
                                                            value="{{ $aircraftType->id }}">
                                                            {{ $aircraftType->icao }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            A/C REGN
                                        </div>
                                        <div class="d-flex">
                                            <div class="input-group">
                                                <select required="" type="text" name="text"
                                                    autocomplete="off" class="input rounded h-25px fs-8">
                                                    <option disabled selected>A/C REGN</option>

                                                    @foreach ($aircrafts as $aircraft)
                                                        <option
                                                            {{ $aircraft->id == $flight_details['aircraft_id'] ? 'selected' : '' }}
                                                            value="{{ $aircraft->id }}">
                                                            {{ $aircraft->name }}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Gate
                                        </div>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded fs-8 h-25px" id="gate_trc"
                                                value="{{ $flight_details['flight']['gate'] }}">
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Stand
                                        </div>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded fs-8 h-25px" id="pos_trc">
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Baggage Belt
                                        </div>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded fs-8 h-25px" id=" ">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row justify-content-between mt-4">
                            <div class="col-lg-4 col-sm-12 px-lg-0 ms-lg-5">
                                <table class="inline-table border-0 w-100">
                                    <thead>
                                        <tr>
                                            <th colspan="1"
                                                class="table-heading-conf border-bottom py-0 border-dark fw-semibold ">
                                                A/C </th>
                                            <th class="fs-8 border-bottom py-0 border-dark fw-semibold text-nowrap">
                                            <th colspan="2"
                                                class="fs-8 border-bottom py-0 border-dark fw-semibold text-nowrap text-center">
                                                {{ $flight_details['aircraft']['name'] }}
                                            </th>

                                            </th>
                                            <th class="fs-8 border-bottom py-0 border-dark fw-semibold text-nowrap">

                                            </th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                        </tr>
                                        <tr>
                                            <th class="w-65px fw-semibold table-heading-conf">TYPE</th>
                                            <th colspan="1"
                                                class="fw-semibold table-heading-conf text-center text-nowrap px-3">
                                                @if ($flight_details['flight']['aircraft_type_id'] != null and $flight_details['flight']['aircraft_type_id'] != 0)
                                                    {{ $flight_details['aircraftType']['icao'] }}
                                                @else
                                                    {{ $flight_details['aircraft']['aircraftType']['icao'] }}
                                                @endif
                                            </th>
                                            <th colspan="2"
                                                class="fw-semibold table-heading-conf text-center px-4">
                                                @if ($flight_details['flight']['aircraft_type_id'] != null and $flight_details['flight']['aircraft_type_id'] != 0)
                                                    {{ $flight_details['aircraftType']['iata'] }}
                                                @else
                                                    {{ $flight_details['aircraft']['aircraftType']['iata'] }}
                                                @endif
                                            </th>
                                            <th colspan="1"
                                                class=" fw-semibold table-heading-conf text-center text-nowrap">
                                                {{ $flight_details['airline']['iata'] }}-@if ($flight_details['flight']['aircraft_type_id'] != null and $flight_details['flight']['aircraft_type_id'] != 0)
                                                    {{ $flight_details['aircraftType']['iata'] }}
                                                @else
                                                    {{ $flight_details['aircraft']['aircraftType']['iata'] }}
                                                @endif

                                            </th>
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

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class=" text-dark fs-8">CFG</td>

                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                    value="{{ $flight_details['flight']['capacity_f'] }}"
                                                    id="cfg_capacity_a">
                                            </td>

                                            @if ($flight_details['flight']['capacity_j'] == null)
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $flight_details['flight']['capacity_c'] }}"
                                                        id="cfg_capacity_c">
                                                </td>
                                            @else
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $flight_details['flight']['capacity_j'] }}"
                                                        id="cfg_capacity_j">
                                                </td>
                                            @endif

                                            @if ($flight_details['flight']['capacity_s'] == null)
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $flight_details['flight']['capacity_w'] }}"
                                                        id="cfg_capacity_w">
                                                </td>
                                            @else
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $flight_details['flight']['capacity_s'] }}"
                                                        id="cfg_capacity_s">
                                                </td>
                                            @endif


                                            @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $flight_details['flight']['capacity_y'] }}"
                                                        id="cfg_capacity_y">
                                                </td>
                                            @else
                                                @if ($flight_details['flight']['capacity_m'] == null)
                                                    <td class="border-0 text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                            value="{{ $flight_details['flight']['capacity_y'] }}"
                                                            id="cfg_capacity_y">
                                                    </td>
                                                @else
                                                    <td class="border-0 text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                            value="{{ $flight_details['flight']['capacity_m'] }}"
                                                            id="cfg_capacity_m">
                                                    </td>
                                                @endif
                                            @endif
                                        </tr>

                                    </tbody>
                                </table>

                            </div>
                            <div class="col-lg-4 col-sm-6 px-0">
                                <div class="mt-5">
                                    ALL MATERIAL SECURED AT CKIN<input class="form-check-input h-20px w-20px ms-2"
                                        type="checkbox" id="ckin_secured">
                                </div>
                                <div class="mt-7">
                                    ALL MATERIAL SECURED AT GATE <input class="form-check-input h-20px w-20px"
                                        type="checkbox" id="secured_gate">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 px-0">
                                <div class="input-group mt-5">
                                    <input type="text" name="text" class="input rounded mb-1 w-lg-150px"
                                        placeholder="Ctr" id="ckin_desk_no">
                                    <label class="user-label">CKIN DESKS NO.</label>
                                </div>
                                <div class="input-group mt-4">
                                    <input type="text" name="text" class="input rounded mb-1 w-lg-150px"
                                        placeholder="How many?" id="ckin_desk_used">
                                    <label class="user-label">NO OF CKIN DESKS USED</label>
                                </div>
                            </div>

                        </div>

                        <div class="row mt-3">
                            <div class="col ps-3 pe-0">
                                <table class="w-100">
                                    <tbody>
                                        <tr>
                                            <td class="w-100px fs-9">
                                                CKIN OPENED
                                            </td>
                                            <td>
                                                <div class=" d-flex">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-70px"
                                                        id="ckin_opened">
                                                    <a
                                                        class=" darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5"
                                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col px-0">
                                <table class="w-100">
                                    <tbody>
                                        <tr>
                                            <td class="w-125px fs-9">
                                                CKIN CLOSED
                                            </td>
                                            <td>
                                                <div class=" d-flex">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-70px"
                                                        id="ckin_closed">
                                                    <a
                                                        class=" darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5"
                                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col px-0">
                                <table class="w-100">
                                    <tbody>
                                        <tr>
                                            <td class="w-125px fs-9">
                                                BDG GATE OPENED
                                            </td>
                                            <td>
                                                <div class=" d-flex">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-70px"
                                                        id="bdg_gate_opened">
                                                    <a
                                                        class=" darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5"
                                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row ps-3">
                            <div class="col px-0">
                                <table class="w-100">
                                    <tbody>
                                        <tr>
                                            <td class="w-100px fs-9">
                                                BDG STARTED
                                            </td>
                                            <td>
                                                <div class=" d-flex">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-70px"
                                                        id="bdg_gate_started">
                                                    <a
                                                        class=" darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5"
                                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                            <div class="col px-0">
                                <table class="w-100">
                                    <tbody>
                                        <tr>
                                            <td class="w-125px fs-9">
                                                BDG COMPLETED
                                            </td>
                                            <td>
                                                <div class=" d-flex">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-70px"
                                                        id="bdg_gate_completed">
                                                    <a
                                                        class=" darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5"
                                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col px-0">
                                <table class="w-100">
                                    <tbody>
                                        <tr>
                                            <td class="w-125px fs-9">
                                                BDG GATE CLOSED
                                            </td>
                                            <td>
                                                <div class=" d-flex">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-70px"
                                                        id=" ">
                                                    <a
                                                        class=" darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5"
                                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col pe-0">
                                <table class="width100">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="input-group">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="input rounded mb-1" id="ckin_staff">
                                                    <label class="user-label">CKIN STAFF</label>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-12 pe-0">
                                <table class="width100">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="input-group">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="input rounded mb-1" id="gate_staff">
                                                    <label class="user-label">GATE STAFF</label>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-12 pe-0">
                                <table class="width100">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="input-group">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="input rounded mb-1" id="spvr_check">
                                                    <label class="user-label">SPVR</label>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-12 pe-0">
                                <table class="width100">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="input-group mb-2">
                                                    <textarea type="text" name="text" autocomplete="off" class="input rounded" rows="2"
                                                        id="spvr_remarks"></textarea>
                                                    <label class="user-label">SPVR RMKS</label>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row justify-content-between">
                            <div class="col-lg-5 col-sm-12">
                                <div class=" mt-2 mx-0 h-175px">
                                    <table class=" inline-table h-175px w-100">
                                        <thead>
                                            <tr>
                                                <th colspan="7"
                                                    class="table-heading-conf border-bottom py-0 border-dark fw-semibold ">
                                                    Booked Pax</th>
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
                                            <tr>
                                                <td class="fs-9 text-dark text-nowrap">
                                                    {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $flight_details['flight']['pax_a_booked'] }}"
                                                        id="pax_a_booked">
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $flight_details['flight']['pax_c_booked'] }}"
                                                        id="pax_c_booked">
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $flight_details['flight']['pax_w_booked'] }}"
                                                        id="pax_w_booked">
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $flight_details['flight']['pax_y_booked'] }}"
                                                        id="pax_y_booked">
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="" id="">
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        value="{{ $flight_details['flight']['pax_inf_booked'] }}"
                                                        id="pax_inf_booked">
                                                </td>
                                            </tr>

                                            <tr>
                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="fs-9 text-dark text-nowrap">
                                                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $item->arrivalAirport->iata_code }}
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center"></td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->pax_a_booked }}"
                                                                autocomplete="off"
                                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                                id="pax_a_booked_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="border-0 text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                            disabled value='-'>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->pax_c_booked }}"
                                                                autocomplete="off"
                                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                                id="pax_c_booked_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="border-0 text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                            disabled value='-'>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->pax_w_booked }}"
                                                                autocomplete="off"
                                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                                id="pax_w_booked_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="border-0 text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                            disabled value='-'>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->pax_y_booked }}"
                                                                autocomplete="off"
                                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                                id="pax_y_booked_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="border-0 text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                            disabled value='-'>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text" value=""
                                                                autocomplete="off"
                                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                                id="">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="border-0 text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                            disabled value='-'>
                                                    </td>
                                                @endif
                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->pax_inf_booked }}"
                                                                autocomplete="off"
                                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                                id="pax_inf_booked_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="border-0 text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                            disabled value='-'>
                                                    </td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td class="fs-9 text-dark text-nowrap">Total</td>
                                                @php
                                                    $total_value = 0;
                                                    if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                            $total_value += is_numeric($item['pax_a_booked'])
                                                                ? $item['pax_a_booked']
                                                                : 0;
                                                        }
                                                    }
                                                    $total_value += is_numeric(
                                                        $flight_details['flight']['pax_a_booked'],
                                                    )
                                                        ? $flight_details['flight']['pax_a_booked']
                                                        : 0;
                                                @endphp
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                                        autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0">
                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_c_booked'])
                                                                    ? $item['pax_c_booked']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_c_booked'],
                                                        )
                                                            ? $flight_details['flight']['pax_c_booked']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                                        autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_w_booked'])
                                                                    ? $item['pax_w_booked']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_w_booked'],
                                                        )
                                                            ? $flight_details['flight']['pax_w_booked']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_y_booked'])
                                                                    ? $item['pax_y_booked']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_y_booked'],
                                                        )
                                                            ? $flight_details['flight']['pax_y_booked']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    {{-- @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_inf_booked'])
                                                                    ? $item['pax_inf_booked']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric($flight_details['flight']['pax_inf_booked'])
                                                            ? $flight_details['flight']['pax_inf_booked']
                                                            : 0;
                                                    @endphp --}}
                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_inf_booked'])
                                                                    ? $item['pax_inf_booked']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_inf_booked'],
                                                        )
                                                            ? $flight_details['flight']['pax_inf_booked']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="fs-9 text-dark">Available</td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12">
                                <div class="table-responsive payloadTableMain">
                                    <table class=" inline-table w-100 h-175px mt-2">
                                        <thead>
                                            <tr>
                                                <th colspan="8"
                                                    class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                                                    Actual Pax
                                                </th>
                                            </tr>
                                            <tr>
                                                <th></th>
                                            </tr>
                                            <tr class="fs-8 fw-normal text-center">
                                                {{--
                                        <td class="border-0">F</td>
                                        @if ($flight_details['flight']['capacity_j'] == null)
                                        <td class="border-0">C</td>
                                        @else
                                        <td class="border-0">J</td>
                                        @endif

                                        @if ($flight_details['flight']['capacity_s'] == null)
                                            <td class="border-0">W</td>
                                        @else
                                            <td class="border-0">S</td>
                                        @endif
                                        @if ($flight_details['flight']['capacity_m'] == null)
                                            <td class="border-0">Y</td>
                                        @else
                                            <td class="border-0">M</td>
                                        @endif --}}
                                                <td class="border-0"></td>
                                                @if ($flight_details['flight']['capacity_f'] != null)
                                                    <td class="border-0">F</td>
                                                @else
                                                    <td class="border-0"> </td>
                                                @endif

                                                @if ($flight_details['flight']['capacity_j'] != null)
                                                    <td class="border-0">J</td>
                                                @elseif($flight_details['flight']['capacity_c'] != null)
                                                    <td class="border-0">C</td>
                                                @else
                                                    <td class="border-0"> </td>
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
                                                <td class="border-0">JMP</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="h-30px">
                                                <td class="fs-9 text-dark text-nowrap ">
                                                    {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text"
                                                        value="{{ $flight_details['flight']['pax_a_actual'] }}"
                                                        autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        id="pax_a_actual">
                                                </td>
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text"
                                                        value="{{ $flight_details['flight']['pax_c_actual'] }}"
                                                        autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        id="pax_c_actual">

                                                </td>
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text"
                                                        value="{{ $flight_details['flight']['pax_w_actual'] }}"
                                                        autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        id="pax_w_actual">

                                                </td>
                                                <td class="border-0 text-center">

                                                    @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                                        <input type="text" name="text"
                                                            value="{{ $flight_details['flight']['pax_mvt_total'] }}"
                                                            autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                                            id="pax_y_actual">
                                                    @else
                                                        <input type="text" name="text"
                                                            value="{{ $flight_details['flight']['pax_y_actual'] }}"
                                                            autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                                            id="pax_y_actual">
                                                    @endif

                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" value=""
                                                        autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0">
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text"
                                                        value="{{ $flight_details['flight']['pax_inf_actual'] }}"
                                                        autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                                        id="pax_inf_actual">

                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" value=""
                                                        autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0">
                                                </td>
                                            </tr>
                                            <tr class="h-30px">

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="fs-9 text-dark text-nowrap ">
                                                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $item->arrivalAirport->iata_code }}
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center"></td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->pax_a_actual }}"
                                                                autocomplete="off"
                                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                                id="pax_a_actual_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->pax_c_actual }}"
                                                                autocomplete="off"
                                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                                id="pax_c_actual_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->pax_w_actual }}"
                                                                autocomplete="off"
                                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                                id="pax_w_actual_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->pax_y_actual }}"
                                                                autocomplete="off"
                                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                                id="pax_y_actual_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="text-center">
                                                            <input type="text" name="text" value=""
                                                                autocomplete="off"
                                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->pax_inf_actual }}"
                                                                autocomplete="off"
                                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                                id="pax_inf_actual_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="text-center">
                                                            <input type="text" name="text" value=""
                                                                autocomplete="off"
                                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                            </tr>
                                            <tr class="h-30px">
                                                <td class="fs-9 text-dark text-nowrap">Total</td>
                                                @php
                                                    $total_value = 0;
                                                    if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                            $total_value += is_numeric($item['pax_a_actual'])
                                                                ? $item['pax_a_actual']
                                                                : 0;
                                                        }
                                                    }
                                                    $total_value += is_numeric(
                                                        $flight_details['flight']['pax_a_actual'],
                                                    )
                                                        ? $flight_details['flight']['pax_a_actual']
                                                        : 0;
                                                @endphp
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                                        autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0">
                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_c_actual'])
                                                                    ? $item['pax_c_actual']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_c_actual'],
                                                        )
                                                            ? $flight_details['flight']['pax_c_actual']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                                        autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_w_actual'])
                                                                    ? $item['pax_w_actual']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_w_actual'],
                                                        )
                                                            ? $flight_details['flight']['pax_w_actual']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_y_actual'])
                                                                    ? $item['pax_y_actual']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_y_actual'],
                                                        )
                                                            ? $flight_details['flight']['pax_y_actual']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        value=" "
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_inf_actual'])
                                                                    ? $item['pax_inf_actual']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_inf_actual'],
                                                        )
                                                            ? $flight_details['flight']['pax_inf_actual']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>

                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        value=" "
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                            </tr>
                                            <tr class="h-30px">
                                                <td class="fs-9 text-dark">Available</td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_a_actual'])
                                                                    ? $item['pax_a_actual']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_a_actual'],
                                                        )
                                                            ? $flight_details['flight']['pax_a_actual']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                        @php
                                                        $result = intval($flight_details['flight']['capacity_f']) - $total_value; @endphp
                                                        value="{{ $result == 0 ? '-' : $result }}">
                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_c_actual'])
                                                                    ? $item['pax_c_actual']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_c_actual'],
                                                        )
                                                            ? $flight_details['flight']['pax_c_actual']
                                                            : 0;
                                                    @endphp
                                                    @if ($flight_details['flight']['capacity_j'] == null)
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                            @php
                                                            $result = intval($flight_details['flight']['capacity_c']) - $total_value; @endphp
                                                            value="{{ $result == 0 ? '-' : $result }}">
                                                    @else
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                            @php
                                                            $result = intval($flight_details['flight']['capacity_j']) - $total_value; @endphp
                                                            value="{{ $result == 0 ? '-' : $result }}">
                                                    @endif

                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_w_actual'])
                                                                    ? $item['pax_w_actual']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_w_actual'],
                                                        )
                                                            ? $flight_details['flight']['pax_w_actual']
                                                            : 0;
                                                    @endphp
                                                    @if ($flight_details['flight']['capacity_s'] == null)
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                            @php
                                                            $result = intval($flight_details['flight']['capacity_w']) - $total_value; @endphp
                                                            value="{{ $result == 0 ? '-' : $result }}">
                                                    @else
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                            @php
                                                            $result = intval($flight_details['flight']['capacity_s']) - $total_value; @endphp
                                                            value="{{ $result == 0 ? '-' : $result }}">
                                                    @endif
                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_y_actual'])
                                                                    ? $item['pax_y_actual']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_y_actual'],
                                                        )
                                                            ? $flight_details['flight']['pax_y_actual']
                                                            : 0;
                                                    @endphp

                                                    @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                            value="{{ intval($flight_details['flight']['capacity_y']) - $total_value }}">
                                                    @elseif($flight_details['flight']['capacity_m'] == null)
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                            value="{{ intval($flight_details['flight']['capacity_y']) - $total_value }}">
                                                    @else
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                            value="{{ intval($flight_details['flight']['capacity_m']) - $total_value }}">
                                                    @endif
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        value=" "
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        value=" "
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" autocomplete="off"
                                                        value=" "
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                        <table class="mt-5 width100">
                            <thead>
                                <tr>
                                    <th colspan="5"
                                        class="table-heading-conf border-bottom border-dark d-flex justify-content-between">
                                        <div>
                                            Flight
                                            Briefing
                                        </div>
                                        <div>
                                            <label class="radio radio-square fw-semibold text-danger">
                                                <span class="fs-6 fw-bold ">Catering</span>
                                                <input type="checkbox" name="radios15_1"class="mt-1"
                                                    data-bs-toggle="modal" data-bs-target="#cateringModal" />
                                            </label>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr style="width: 40%;">
                                    <td class="px-3 pt-2 border border-0 d-flex">
                                        <div class="input-group mb-2">
                                            <textarea type="text" name="text" autocomplete="off" class="input rounded" id="flight_special"
                                                rows="2">{{ $flight_details['flight']['flight_special'] }}</textarea>
                                            <label class="user-label">SPECIALS</label>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="border border-0">
                                    <td class="px-3 pt-2 border border-0 d-flex">
                                        <div class="input-group mb-2">
                                            <textarea type="text" name="text" autocomplete="off" class="input rounded" id="flight_booking_status"
                                                rows="2">{{ $flight_details['flight']['flight_booking_status'] }}</textarea>
                                            <label class="user-label">BOOKING STATUS</label>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="border border-0">
                                    <td class="px-3 pt-2 border border-0 d-flex">
                                        <div class="input-group mb-2">
                                            <textarea type="text" name="text" autocomplete="off" class="input rounded" id="flight_schedule_info"
                                                rows="2">{{ $flight_details['flight']['flight_schedule_info'] }}</textarea>
                                            <label class="user-label">SCHEDULE INFO</label>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="border border-0">
                                    <td class="px-3 pt-2 border border-0 d-flex">
                                        <div class="input-group mb-2">
                                            <textarea type="text" name="text" autocomplete="off" class="input rounded" id="flight_docs_check"
                                                rows="2">{{ $flight_details['flight']['flight_docs_check'] }}</textarea>
                                            <label class="user-label">DOCS CHECK</label>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="border border-0">
                                    <td class="px-3 pt-2 border border-0 d-flex">
                                        <div class="input-group mb-2">
                                            <textarea type="text" name="text" autocomplete="off" class="input rounded" id="flight_ramp"
                                                rows="2">{{ $flight_details['flight']['flight_ramp'] }}</textarea>
                                            <label class="user-label">RAMP (SPECIAL)</label>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="border border-0">
                                    <td class="px-3 pt-2 pb-3 border border-0">
                                        <div class="input-group mb-2">
                                            <textarea type="text" name="text" autocomplete="off" class="input rounded" id="flight_other"
                                                rows="2">{{ $flight_details['flight']['flight_other'] }}</textarea>
                                            <label class="user-label">OTHERS</label>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="clearfix"></div>
                        <div class="d-flex">
                            <h1 class="text-danger bolder mt-5 w-75">CLOSE OUT</h1>
                            <div class="d-flex flex-column">
                                <table class="">
                                    <thead>
                                        <tr>
                                            <th colspan="5"
                                                class="table-heading-conf border-bottom border-dark fw-bold">
                                                TOTAL ONBOARD
                                            </th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @php
                                            $total_value = 0;
                                            $total_bags = 0;
                                            if (
                                                !empty($flight_details['flight']['sector_ldm']) &&
                                                $flight_details['flight']['sector_ldm'] != '-'
                                            ) {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_a_actual'])
                                                        ? $item['pax_a_actual']
                                                        : 0;
                                                    $total_value += is_numeric($item['pax_c_actual'])
                                                        ? $item['pax_c_actual']
                                                        : 0;
                                                    $total_value += is_numeric($item['pax_w_actual'])
                                                        ? $item['pax_w_actual']
                                                        : 0;
                                                    $total_value += is_numeric($item['pax_y_actual'])
                                                        ? $item['pax_y_actual']
                                                        : 0;
                                                    $total_bags += is_numeric($item['baggage_pcs'])
                                                        ? $item['baggage_pcs']
                                                        : 0;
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
                                                    $total_value_inf += is_numeric($item['pax_inf_actual'])
                                                        ? $item['pax_inf_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value_inf += is_numeric($flight_details['flight']['pax_inf_actual'])
                                                ? $flight_details['flight']['pax_inf_actual']
                                                : 0;
                                        @endphp
                                        <tr>
                                            <td class="d-flex pt-6 fs-2 fw-bolder text-danger ps-5">
                                                @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                                    PAX &nbsp; &nbsp;:
                                                    {{ $flight_details['flight']['pax_mvt_total'] }} +
                                                    {{ $total_value_inf }} INF
                                                @else
                                                    @if ($total_value == 0 and $total_value_inf == 0)
                                                    @else
                                                        PAX &nbsp; &nbsp;:
                                                        {{ $total_value }}
                                                        @if ($total_value_inf > 0)
                                                            + {{ $total_value_inf }} INF
                                                        @else
                                                            + 0 INF
                                                        @endif
                                                    @endif
                                                @endif
                                            </td>
                                            <td class="d-flex pt-2 fs-2 fw-bolder text-danger ps-5">
                                                @if ($total_bags != 0)
                                                    BAGS : {{ $total_bags }} PCs
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row justify-content-between">
                            <div class="col-lg-6 col-sm-12 ">
                                <div class="table-responsive payloadTableMain">
                                    <table class=" inline-table mt-4 w-100">
                                        <thead>
                                            <tr>
                                                <th colspan="8"
                                                    class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                                                    Pax Type</th>
                                            </tr>
                                            <tr>
                                                <th></th>
                                            </tr>
                                            <tr class="fs-8 fw-normal text-center">
                                                <td class="border-0"></td>
                                                <td class="border-0">A</td>
                                                <td class="border-0">M</td>
                                                <td class="border-0">F</td>
                                                <td class="border-0">C</td>
                                                <td class="border-0 fw-bold">Total</td>
                                                <td class="border-0">INF</td>
                                                <td class="border-0">JMP</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="h-30px">
                                                <td class="fs-9 text-dark text-nowrap ">
                                                    {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                                                </td>
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['pax_adults_actual'] }}"
                                                        id="pax_adults_actual">

                                                </td>
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['pax_m_actual'] }}"
                                                        id="pax_m_actual">

                                                </td>
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['pax_f_actual'] }}"
                                                        id="pax_f_actual">

                                                </td>
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['pax_ch_actual'] }}"
                                                        id="pax_ch_actual">

                                                </td>
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="">

                                                </td>
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="{{ $flight_details['flight']['pax_inf_actual'] }}"
                                                        id="pax_inf_actual_pax">

                                                </td>
                                                <td class="border-0 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        value="">

                                                </td>
                                            </tr>
                                            <tr class="h-30px">

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="fs-9 text-dark text-nowrap">
                                                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $item->arrivalAirport->iata_code }}
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center">

                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->pax_adults_actual }}"
                                                                autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                                id="pax_adults_actual_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->pax_m_actual }}"
                                                                autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                                id="pax_m_actual_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->pax_f_actual }}"
                                                                autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                                id="pax_f_actual_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->pax_ch_actual }}"
                                                                autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                                id="pax_ch_actual_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text" value=""
                                                                autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->pax_inf_actual }}"
                                                                autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                                id="pax_inf_actual_sector_pax">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="border-0 text-center">
                                                            <input type="text" name="text" value=""
                                                                autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                            </tr>
                                            <tr class="h-30px">
                                                <td class="fs-9 text-dark text-nowrap ">Total</td>
                                                @php
                                                    $total_value = 0;
                                                    if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                            $total_value += is_numeric($item['pax_adults_actual'])
                                                                ? $item['pax_adults_actual']
                                                                : 0;
                                                        }
                                                    }
                                                    $total_value += is_numeric(
                                                        $flight_details['flight']['pax_adults_actual'],
                                                    )
                                                        ? $flight_details['flight']['pax_adults_actual']
                                                        : 0;
                                                @endphp
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                                        autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0">
                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_m_actual'])
                                                                    ? $item['pax_m_actual']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_m_actual'],
                                                        )
                                                            ? $flight_details['flight']['pax_m_actual']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                                        autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_f_actual'])
                                                                    ? $item['pax_f_actual']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_f_actual'],
                                                        )
                                                            ? $flight_details['flight']['pax_f_actual']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_ch_actual'])
                                                                    ? $item['pax_ch_actual']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_ch_actual'],
                                                        )
                                                            ? $flight_details['flight']['pax_ch_actual']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_inf_actual'])
                                                                    ? $item['pax_inf_actual']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_inf_actual'],
                                                        )
                                                            ? $flight_details['flight']['pax_inf_actual']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        value=" "
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_inf_actual'])
                                                                    ? $item['pax_inf_actual']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_inf_actual'],
                                                        )
                                                            ? $flight_details['flight']['pax_inf_actual']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                                <td class="border-0 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['pax_inf_actual'])
                                                                    ? $item['pax_inf_actual']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['pax_inf_actual'],
                                                        )
                                                            ? $flight_details['flight']['pax_inf_actual']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        value=""
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-lg-5 col-sm-12">
                                <table class=" inline-table mt-4 w-100">
                                    <thead>
                                        <tr>
                                            <th colspan="7"
                                                class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                                                Zone
                                                Seating
                                            </th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                        </tr>
                                        <tr class="fs-8 fw-normal text-center">
                                            <td class="border-0"></td>
                                            <td class="border-0">OA</td>
                                            <td class="border-0">OB</td>
                                            <td class="border-0">OC</td>
                                            <td class="border-0">OD</td>
                                            <td class="border-0">OE</td>
                                            <td class="border-0">OF</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="h-30px">
                                            <td class="fs-9 text-dark text-nowrap">
                                                {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['zone_seating']['oa'] }}"
                                                    id="oa">

                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['zone_seating']['ob'] }}"
                                                    id="ob">

                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['zone_seating']['oc'] }}"
                                                    id="oc">

                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['zone_seating']['od'] }}"
                                                    id="od">

                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value="{{ $flight_details['flight']['zone_seating']['oe'] }}"
                                                    id="oe">

                                            </td>
                                            <td class="border-0 text-center">

                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                    value=" " id=" ">

                                            </td>
                                        </tr>
                                        <tr class="h-30px">

                                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                    <td class="fs-9 text-dark text-nowrap">
                                                        {{ $flight_details['departure_airport']['iata_code'] }}-{{ $item->arrivalAirport->iata_code }}
                                                    </td>
                                                @endforeach
                                            @else
                                                <td class="fs-9 text-dark text-nowrap text-center">

                                                </td>
                                            @endif

                                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                    <td class="border-0 text-center">
                                                        <input type="text" name="text"
                                                            value="{{ $item->oa }}" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                            id="oa_sector">
                                                    </td>
                                                @endforeach
                                            @else
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" value="-"
                                                        autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        disabled>
                                                </td>
                                            @endif


                                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                    <td class="border-0 text-center">
                                                        <input type="text" name="text"
                                                            value="{{ $item->ob }}" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                            id="ob_sector">
                                                    </td>
                                                @endforeach
                                            @else
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" value="-"
                                                        autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        disabled>
                                                </td>
                                            @endif


                                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                    <td class="border-0 text-center">
                                                        <input type="text" name="text"
                                                            value="{{ $item->oc }}" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                            id="oc_sector">
                                                    </td>
                                                @endforeach
                                            @else
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" value="-"
                                                        autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        disabled>
                                                </td>
                                            @endif


                                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                    <td class="border-0 text-center">
                                                        <input type="text" name="text"
                                                            value="{{ $item->od }}" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                            id="od_sector">
                                                    </td>
                                                @endforeach
                                            @else
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" value="-"
                                                        autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        disabled>
                                                </td>
                                            @endif


                                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                    <td class="border-0 text-center">
                                                        <input type="text" name="text"
                                                            value="{{ $item->oe }}" autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                            id="oe_sector">
                                                    </td>
                                                @endforeach
                                            @else
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" value="-"
                                                        autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        disabled>
                                                </td>
                                            @endif
                                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                    <td class="border-0 text-center">
                                                        <input type="text" name="text" value=" "
                                                            autocomplete="off"
                                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                            id=" ">
                                                    </td>
                                                @endforeach
                                            @else
                                                <td class="border-0 text-center">
                                                    <input type="text" name="text" value="-"
                                                        autocomplete="off"
                                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                        disabled>
                                                </td>
                                            @endif

                                        </tr>
                                        <tr class="h-30px">
                                            <td class="fs-9 text-dark">Total</td>
                                            <td class="border-0 text-center">
                                                @php
                                                    $total_value = 0;
                                                    if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                            $total_value += is_numeric($item['oa']) ? $item['oa'] : 0;
                                                        }
                                                    }
                                                    $total_value += is_numeric(
                                                        $flight_details['flight']['zone_seating']['oa'],
                                                    )
                                                        ? $flight_details['flight']['zone_seating']['oa']
                                                        : 0;
                                                @endphp
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                                            </td>
                                            <td class="border-0 text-center">
                                                @php
                                                    $total_value = 0;
                                                    if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                            $total_value += is_numeric($item['ob']) ? $item['ob'] : 0;
                                                        }
                                                    }
                                                    $total_value += is_numeric(
                                                        $flight_details['flight']['zone_seating']['ob'],
                                                    )
                                                        ? $flight_details['flight']['zone_seating']['ob']
                                                        : 0;
                                                @endphp
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                                            </td>
                                            <td class="border-0 text-center">
                                                @php
                                                    $total_value = 0;
                                                    if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                            $total_value += is_numeric($item['oc']) ? $item['oc'] : 0;
                                                        }
                                                    }
                                                    $total_value += is_numeric(
                                                        $flight_details['flight']['zone_seating']['oc'],
                                                    )
                                                        ? $flight_details['flight']['zone_seating']['oc']
                                                        : 0;
                                                @endphp
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                                            </td>
                                            <td class="border-0 text-center">
                                                @php
                                                    $total_value = 0;
                                                    if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                            $total_value += is_numeric($item['od']) ? $item['od'] : 0;
                                                        }
                                                    }
                                                    $total_value += is_numeric(
                                                        $flight_details['flight']['zone_seating']['od'],
                                                    )
                                                        ? $flight_details['flight']['zone_seating']['od']
                                                        : 0;
                                                @endphp
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                                            </td>
                                            <td class="border-0 text-center">
                                                @php
                                                    $total_value = 0;
                                                    if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                            $total_value += is_numeric($item['oe']) ? $item['oe'] : 0;
                                                        }
                                                    }
                                                    $total_value += is_numeric(
                                                        $flight_details['flight']['zone_seating']['oe'],
                                                    )
                                                        ? $flight_details['flight']['zone_seating']['oe']
                                                        : 0;
                                                @endphp
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                                            </td>
                                            <td class="border-0 text-center">
                                                {{-- @php
                                                $total_value = 0;
                                                if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                        $total_value += is_numeric($item[' ']) ? $item[' '] : 0;
                                                    }
                                                }
                                                $total_value += is_numeric($flight_details['flight']['zone_seating'][' '])
                                                    ? $flight_details['flight']['zone_seating'][' ']
                                                    : 0;
                                            @endphp --}}
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-lg-12 col-sm-12">
                                <div class="table-responsive payloadTableMain">
                                    <table class=" inline-table mt-4 w-100">
                                        <tr>
                                            <th></th>
                                        </tr>
                                        <thead>
                                            <tr>
                                                <th colspan="1"
                                                    class="table-heading-conf border-bottom py-0 border-dark fw-semibold ps-1">
                                                    Payload</th>
                                                <th colspan="2"
                                                    class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">
                                                    CARGO
                                                    </td>
                                                <th colspan="2"
                                                    class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">
                                                    BAG
                                                    </td>
                                                <th colspan="2"
                                                    class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">
                                                    MAIL
                                                    </td>
                                                <th colspan="2"
                                                    class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">
                                                    EIC
                                                    </td>
                                                <th colspan="2"
                                                    class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">
                                                    TRANSIT</td>
                                                <th colspan="1"
                                                    class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">
                                                    TOTAL
                                                    </td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="fw-normal">
                                                <td class="border-0"></td>
                                                <td class="text-center fs-8 border-0">PCS</td>
                                                <td class="text-center fs-8 border-0">WT</td>
                                                <td class="text-center fs-8 border-0 ps-5">PCS</td>
                                                <td class="text-center fs-8 border-0">WT</td>
                                                <td class="text-center fs-8 border-0 ps-5">PCS</td>
                                                <td class="text-center fs-8 border-0">WT</td>
                                                <td class="text-center fs-8 border-0 ps-5">PCS</td>
                                                <td class="text-center fs-8 border-0">WT</td>
                                                <td class="text-center fs-8 border-0 ps-5">PCS</td>
                                                <td class="text-center fs-8 border-0">WT</td>
                                                <td class="text-center fs-8 border-0"></td>
                                            </tr>
                                        <tbody>
                                            <tr class="h-30px">
                                                <td class="fs-9 text-dark text-nowrap border-">
                                                    {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                                                </td>

                                                <td class="text-center">

                                                    <input type="text" name="text"
                                                        value="{{ $flight_details['flight']['cargo_pcs'] }}"
                                                        autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                        id="cargo_pcs">

                                                </td>
                                                <td class="text-center">

                                                    <input type="text" name="text"
                                                        value="{{ $flight_details['flight']['cargo'] }}"
                                                        autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                        id="cargo">

                                                </td>
                                                <td class="ps-5 text-center">

                                                    <input type="text" name="text"
                                                        value="{{ $flight_details['flight']['baggage_pcs'] }}"
                                                        autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                        id="baggage_pcs">

                                                </td>
                                                <td class="text-center">

                                                    <input type="text" name="text"
                                                        value="{{ $flight_details['flight']['baggage'] }}"
                                                        autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                        id="baggage">

                                                </td>
                                                <td class="ps-5 text-center">

                                                    <input type="text" name="text"
                                                        value="{{ $flight_details['flight']['mail_pcs'] }}"
                                                        autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                        id="mail_pcs">

                                                </td>
                                                <td class="text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $flight_details['flight']['mail'] }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                        id="mail">

                                                <td class="ps-5 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $flight_details['flight']['eic_pcs'] }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                        id="eic_pcs">


                                                <td class="text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $flight_details['flight']['eic'] }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                        id="eic">

                                                <td class="ps-5 text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $flight_details['flight']['transit_pcs'] }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                        id="transit_pcs">


                                                <td class="text-center">

                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $flight_details['flight']['transit'] }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                        id="transit">

                                                <td class="ps-3">
                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $flight_details['flight']['cmp_total_wt'] }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8">
                                                </td>
                                            </tr>
                                            <tr class="h-30px">
                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="fs-9 text-dark text-nowrap">
                                                            {{ $item->arrivalAirport->iata_code }}-{{ $flight_details['departure_airport']['iata_code'] }}
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="fs-9 text-dark text-nowrap ">

                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->cargo_pcs }}" autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                                id="cargo_pcs_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->cargo }}" autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                                id="cargo_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="ps-5 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->baggage_pcs }}"
                                                                autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                                id="baggage_pcs_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="ps-5 text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif


                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->baggage }}" autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                                id="baggage_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="ps-5 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->mail_pcs }}" autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                                id="mail_pcs_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="ps-5 text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->mail }}" autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                                id="mail_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="ps-5 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->eic_pcs }}" autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                                id="eic_pcs_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="ps-5 text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->eic }}" autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                                id="eic_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="ps-5 text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->transit_pcs }}"
                                                                autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                                id="transit_pcs_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="ps-5 text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="text-center">
                                                            <input type="text" name="text"
                                                                value="{{ $item->transit }}" autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                                id="transit_sector">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="text-center">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif

                                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                        <td class="ps-3">
                                                            <input type="text" name="text"
                                                                value="{{ $item->total_dead_weight }}"
                                                                autocomplete="off"
                                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8">
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td class="ps-3">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                            value="-" disabled>
                                                    </td>
                                                @endif
                                            </tr>
                                            <tr class="h-30px">
                                                <td class="fs-9 text-dark">Total</td>


                                                <td class="text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if (
                                                            !empty($flight_details['flight']['sector_ldm']) &&
                                                            $flight_details['flight']['sector_ldm'] != '-'
                                                        ) {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['cargo_pcs'])
                                                                    ? $item['cargo_pcs']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['cargo_pcs'],
                                                        )
                                                            ? $flight_details['flight']['cargo_pcs']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                                        value="{{ $total_value }}">
                                                </td>

                                                <td class="text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if (
                                                            !empty($flight_details['flight']['sector_ldm']) &&
                                                            $flight_details['flight']['sector_ldm'] != '-'
                                                        ) {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['cargo'])
                                                                    ? $item['cargo']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric($flight_details['flight']['cargo'])
                                                            ? $flight_details['flight']['cargo']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                                        value="{{ $total_value }}">
                                                </td>

                                                <td class="ps-5 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if (
                                                            !empty($flight_details['flight']['sector_ldm']) &&
                                                            $flight_details['flight']['sector_ldm'] != '-'
                                                        ) {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['baggage_pcs'])
                                                                    ? $item['baggage_pcs']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['baggage_pcs'],
                                                        )
                                                            ? $flight_details['flight']['baggage_pcs']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                                        value="{{ $total_value }}">
                                                </td>

                                                <td class="text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if (
                                                            !empty($flight_details['flight']['sector_ldm']) &&
                                                            $flight_details['flight']['sector_ldm'] != '-'
                                                        ) {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['baggage'])
                                                                    ? $item['baggage']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric($flight_details['flight']['baggage'])
                                                            ? $flight_details['flight']['baggage']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                                        value="{{ $total_value }}">
                                                </td>

                                                <td class="ps-5 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if (
                                                            !empty($flight_details['flight']['sector_ldm']) &&
                                                            $flight_details['flight']['sector_ldm'] != '-'
                                                        ) {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['mail_pcs'])
                                                                    ? $item['mail_pcs']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['mail_pcs'],
                                                        )
                                                            ? $flight_details['flight']['mail_pcs']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                                        value="{{ $total_value }}">
                                                </td>

                                                <td class="text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if (
                                                            !empty($flight_details['flight']['sector_ldm']) &&
                                                            $flight_details['flight']['sector_ldm'] != '-'
                                                        ) {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['mail'])
                                                                    ? $item['mail']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric($flight_details['flight']['mail'])
                                                            ? $flight_details['flight']['mail']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                                        value="{{ $total_value }}">
                                                </td>


                                                <td class="ps-5 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if (
                                                            !empty($flight_details['flight']['sector_ldm']) &&
                                                            $flight_details['flight']['sector_ldm'] != '-'
                                                        ) {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['eic'])
                                                                    ? $item['eic']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric($flight_details['flight']['eic'])
                                                            ? $flight_details['flight']['eic']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                                        value="{{ $total_value }}">
                                                </td>

                                                <td class="text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if (
                                                            !empty($flight_details['flight']['sector_ldm']) &&
                                                            $flight_details['flight']['sector_ldm'] != '-'
                                                        ) {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['eic'])
                                                                    ? $item['eic']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric($flight_details['flight']['eic'])
                                                            ? $flight_details['flight']['eic']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                                        value="{{ $total_value }}">
                                                </td>

                                                <td class="ps-5 text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if (
                                                            !empty($flight_details['flight']['sector_ldm']) &&
                                                            $flight_details['flight']['sector_ldm'] != '-'
                                                        ) {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['transit'])
                                                                    ? $item['transit']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric($flight_details['flight']['transit'])
                                                            ? $flight_details['flight']['transit']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                                        value="{{ $total_value }}">
                                                </td>


                                                <td class="text-center">
                                                    @php
                                                        $total_value = 0;
                                                        if (
                                                            !empty($flight_details['flight']['sector_ldm']) &&
                                                            $flight_details['flight']['sector_ldm'] != '-'
                                                        ) {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['transit'])
                                                                    ? $item['transit']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric($flight_details['flight']['transit'])
                                                            ? $flight_details['flight']['transit']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                                        value="{{ $total_value }}">
                                                </td>
                                                <td class="ps-3">
                                                    @php
                                                        $total_value = 0;
                                                        if (
                                                            !empty($flight_details['flight']['sector_ldm']) &&
                                                            $flight_details['flight']['sector_ldm'] != '-'
                                                        ) {
                                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                                $total_value += is_numeric($item['total_dead_weight'])
                                                                    ? $item['total_dead_weight']
                                                                    : 0;
                                                            }
                                                        }
                                                        $total_value += is_numeric(
                                                            $flight_details['flight']['cmp_total_wt'],
                                                        )
                                                            ? $flight_details['flight']['cmp_total_wt']
                                                            : 0;
                                                    @endphp
                                                    <input type="text" name="text" autocomplete="off"
                                                        value="{{ $total_value }}"
                                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1">
                                                </td>

                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" value="{{ $flight_details['flight_id'] }}" id="flight_id">
                        <div class="d-flex mt-4">
                            <button class="submitButton w-100px" onclick="check_in_save()">Save
                                Changes</button>
                        </div>
                    </div>

                    {{-- <div class="tab-pane fade bg-color-white editable_div " id="chkin" role="tabpanel">
                            <div class="d-flex flex-stack">
                                <div class="d-flex align-items-center me-2">
                                    <div class="row ms-2">
                                        <div class="col-lg-1 col-sm-6 px-1 w-lg-75px">
                                            <div class="input-group">
                                                <input required="" type="text" name="text"
                                                    autocomplete="off" class="input rounded" value="{{ $flight_details['flight']['flight_info'] }}">
                                                <label class="user-label">Flight No</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-sm-6 px-1  w-lg-75px">
                                            <div class="input-group">
                                                <input required="" type="text" name="text"
                                                    autocomplete="off" class="input rounded" value="EI393">
                                                <label class="user-label">Callsign</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-sm-6 px-1">
                                            <div class="input-group">
                                                <input required="" type="text" name="text"
                                                    autocomplete="off" class="input rounded" value='{{$flight_details['scheduled_departure_date'] ?? ''}}'>
                                                <label class="user-label">Date</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6  col-lg-1  px-1">
                                            <div class="input-group">
                                                <input required="" type="text" name="text"
                                                    autocomplete="off" class="input rounded" value="{{ $flight_details['aircraft']['aircraftType']['icao'] }}">
                                                <label class="user-label">A/C Type</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6  col-lg-2 px-1">
                                            <div class="input-group">
                                                <select required="" type="text" name="text"
                                                    autocomplete="off" class="input rounded h-25px">
                                                    <option disabled selected>A/C REGN</option>
                                                    <option>ABC</option>
                                                    <option>DEF</option>
                                                    <option>GHI</option>
                                                    <option>JKL</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-sm-6 px-2">
                                            <div class="input-group d-flex">
                                                <input required="" type="text" name="text"
                                                    autocomplete="off" class="input rounded w-lg-55px">
                                                <label class="user-label">Gate</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-sm-6 px-2">
                                            <div class="input-group d-flex">
                                                <input required="" type="text" name="text"
                                                    autocomplete="off" class="input rounded w-lg-55px">
                                                <label class="user-label">POS</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tables-structure ckinTable px-0 min-h-150px border border-0">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                    </td>
                                                    <td class="tabLowerTrc4trc">
                                                        <div class="input-group">
                                                            <input type="text" name="text" autocomplete="off"
                                                                class="input rounded mb-1 w-lg-40px">
                                                            <label class="user-label">F</label>
                                                        </div>
                                                    </td>
                                                    <td class="tabLowerTrc4trc">
                                                        <div class="input-group">
                                                            <select type="text" name="text" autocomplete="off"
                                                                class="input rounded mb-1 w-lg-40px">
                                                                <option selected>C</option>
                                                                <option>J</option>
                                                            </select>
                                                        </div>
                                                    </td>
                                                    <td class="tabLowerTrc4trc">
                                                        <div class="input-group">
                                                            <input type="text" name="text" autocomplete="off"
                                                                class="input rounded mb-1 w-lg-40px">
                                                            <label class="user-label">W</label>
                                                        </div>
                                                    </td>
                                                    <td class="tabLowerTrc4trc">
                                                        <div class="input-group">
                                                            <input type="text" name="text" autocomplete="off"
                                                                class="input rounded mb-1 w-lg-40px">
                                                            <label class="user-label">Y</label>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class=" border border-0">
                                                        CFG</td>
                                                    <td class="tabLowerTrc4trc">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="input rounded mb-1 w-lg-40px">
                                                    </td>
                                                    <td class="tabLowerTrc4trc">
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="input rounded mb-1 w-lg-40px">
                                                    </td>
                                                    <td class="tabLowerTrc4trc">
                                                        <input type="text" name="text"
                                                            class="input rounded mb-1 w-lg-40px">
                                                    </td>
                                                    <td class="tabLowerTrc4trc">
                                                        <input type="text" name="text"
                                                            class="input rounded mb-1 w-lg-40px">
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col px-0">
                                        <table class="w-100">
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <div class="input-group">
                                                            <input type="text" name="text"
                                                                class="input rounded mb-1 w-lg-175px" id="ckin_desk_no">
                                                            <label class="user-label">CKIN DESKS NO.</label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        ALL MATERIAL SECURED AT CKIN<input
                                                            class="form-check-input h-20px w-20px ms-2" type="checkbox"
                                                            id="ckin_secured">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="input-group">
                                                            <input type="text" name="text"
                                                                class="input rounded mb-1 w-lg-175px"
                                                                id="ckin_desk_used">
                                                            <label class="user-label">NO OF CKIN DESKS USED</label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        ALL MATERIAL SECURED AT GATE <input
                                                            class="form-check-input h-20px w-20px" type="checkbox"
                                                            id="secured_gate">
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col ps-3 pe-0">
                                        <table class="w-100">
                                            <tbody>
                                                <tr>
                                                    <td class="w-100px fs-9">
                                                        CKIN OPENED
                                                    </td>
                                                    <td>
                                                        <div class=" d-flex">
                                                            <input type="text" name="text" autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-70px"
                                                                id="ckin_opened">
                                                            <a
                                                                class=" darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                    viewBox="0 0 24 24" stroke-width="1.5"
                                                                    stroke="currentColor" class="w-6 h-6 h-20px ">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                    </path>
                                                                </svg>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col px-0">
                                        <table class="w-100">
                                            <tbody>
                                                <tr>
                                                    <td class="w-125px fs-9">
                                                        CKIN CLOSED
                                                    </td>
                                                    <td>
                                                        <div class=" d-flex">
                                                            <input type="text" name="text" autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-70px"
                                                                id="ckin_closed">
                                                            <a
                                                                class=" darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                    viewBox="0 0 24 24" stroke-width="1.5"
                                                                    stroke="currentColor" class="w-6 h-6 h-20px ">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                    </path>
                                                                </svg>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col px-0">
                                        <table class="w-100">
                                            <tbody>
                                                <tr>
                                                    <td class="w-125px fs-9">
                                                        BDG GATE OPENED
                                                    </td>
                                                    <td>
                                                        <div class=" d-flex">
                                                            <input type="text" name="text" autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-70px"
                                                                id="bdg_gate_opened">
                                                            <a
                                                                class=" darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                    viewBox="0 0 24 24" stroke-width="1.5"
                                                                    stroke="currentColor" class="w-6 h-6 h-20px ">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                    </path>
                                                                </svg>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="row ps-3">
                                    <div class="col px-0">
                                        <table class="w-100">
                                            <tbody>
                                                <tr>
                                                    <td class="w-100px fs-9">
                                                        BDG STARTED
                                                    </td>
                                                    <td>
                                                        <div class=" d-flex">
                                                            <input type="text" name="text" autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-70px"
                                                                id="bdg_gate_started">
                                                            <a
                                                                class=" darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                    viewBox="0 0 24 24" stroke-width="1.5"
                                                                    stroke="currentColor" class="w-6 h-6 h-20px ">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                    </path>
                                                                </svg>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>

                                    </div>
                                    <div class="col-lg-8 col-sm-6 px-0">
                                        <table class="w-100">
                                            <tbody>
                                                <tr>
                                                    <td class="w-125px fs-9">
                                                        BDG COMPLETED
                                                    </td>
                                                    <td>
                                                        <div class=" d-flex">
                                                            <input type="text" name="text" autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-70px"
                                                                id="bdg_gate_completed">
                                                            <a
                                                                class=" darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                    viewBox="0 0 24 24" stroke-width="1.5"
                                                                    stroke="currentColor" class="w-6 h-6 h-20px ">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                    </path>
                                                                </svg>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col pe-0">
                                        <table class="width100">
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <div class="input-group">
                                                            <input type="text" name="text" autocomplete="off"
                                                                class="input rounded mb-1" id="ckin_staff">
                                                            <label class="user-label">CKIN STAFF</label>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-12 pe-0">
                                        <table class="width100">
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <div class="input-group">
                                                            <input type="text" name="text" autocomplete="off"
                                                                class="input rounded mb-1" id="gate_staff">
                                                            <label class="user-label">GATE STAFF</label>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-12 pe-0">
                                        <table class="width100">
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <div class="input-group">
                                                            <input type="text" name="text" autocomplete="off"
                                                                class="input rounded mb-1" id="spvr">
                                                            <label class="user-label">SPVR</label>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-12 pe-0">
                                        <table class="width100">
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <div class="input-group mb-2">
                                                            <textarea type="text" name="text" autocomplete="off" class="input rounded" rows="2"
                                                                id="spvr_remarks"></textarea>
                                                            <label class="user-label">SPVR RMKS</label>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <table class="bookedPaxckinTable" style="width: 31.5%;display:inline-table">
                                <thead>
                                    <tr>
                                        <th colspan="5" class="table-heading-conf border-bottom border-dark ">
                                            Booked Pax</th>
                                    </tr>
                                    <tr>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr class="fw-bold">
                                        <td class="h-30px"></td>
                                        <td class="text-center">F</td>
                                        <td class="text-center">C</td>
                                        <td class="text-center">W</td>
                                        <td class="text-center">Y</td>
                                        <td class="text-center">INF</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">GCM-NAS</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">GCM-LHR</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">Total</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">AVBL</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="ms-5" style="width: 31%; margin-top: 10px;display:inline-table">
                                <thead>
                                    <tr>
                                        <th colspan="5" class="table-heading-conf border-bottom border-dark">
                                            Actual Pax
                                        </th>
                                    </tr>
                                    <tr>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr class="fw-bold">
                                        <td class="h-30px"></td>
                                        <td class="text-center">F</td>
                                        <td class="text-center">C</td>
                                        <td class="text-center">W</td>
                                        <td class="text-center">Y</td>
                                        <td class="text-center">INF</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">GCM-NAS</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">GCM-LHR</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">Total</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">AVBL</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="ms-5" style="width: 32%;display:inline-table">
                                <thead>
                                    <tr>
                                        <th colspan="5" class="table-heading-conf border-bottom border-dark">
                                            Catering</th>
                                    </tr>
                                    <tr>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="fw-bold">
                                        <td class="h-30px"></td>
                                        <td class="text-center">F</td>
                                        <td class="text-center">C</td>
                                        <td class="text-center">W</td>
                                        <td class="text-center">Y</td>
                                        <td class="text-center">INF</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">STD-MEAL</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">SPCL-MEAL</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">Total</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="mt-5 width100">
                                <thead>
                                    <tr>
                                        <th colspan="5" class="table-heading-conf border-bottom border-dark">
                                            Flight
                                            Briefing
                                        </th>
                                    </tr>
                                    <tr>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="width: 40%;">
                                        <td class="px-3 pt-2 border border-0 d-flex">
                                            <div class="input-group mb-2">
                                                <textarea type="text" name="text" autocomplete="off" class="input rounded" id="flight_special"
                                                    rows="2">{{ $flight_details['flight']['flight_special'] }}</textarea>
                                                <label class="user-label">SPECIALS</label>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border border-0">
                                        <td class="px-3 pt-2 border border-0 d-flex">
                                            <div class="input-group mb-2">
                                                <textarea type="text" name="text" autocomplete="off" class="input rounded" id="flight_booking_status"
                                                    rows="2">{{ $flight_details['flight']['flight_booking_status'] }}</textarea>
                                                <label class="user-label">BOOKING STATUS</label>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border border-0">
                                        <td class="px-3 pt-2 border border-0 d-flex">
                                            <div class="input-group mb-2">
                                                <textarea type="text" name="text" autocomplete="off" class="input rounded" id="flight_schedule_info"
                                                    rows="2">{{ $flight_details['flight']['flight_schedule_info'] }}</textarea>
                                                <label class="user-label">SCHEDULE INFO</label>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border border-0">
                                        <td class="px-3 pt-2 border border-0 d-flex">
                                            <div class="input-group mb-2">
                                                <textarea type="text" name="text" autocomplete="off" class="input rounded" id="flight_docs_check"
                                                    rows="2">{{ $flight_details['flight']['flight_docs_check'] }}</textarea>
                                                <label class="user-label">DOCS CHECK</label>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border border-0">
                                        <td class="px-3 pt-2 border border-0 d-flex">
                                            <div class="input-group mb-2">
                                                <textarea type="text" name="text" autocomplete="off" class="input rounded" id="flight_ramp"
                                                    rows="2">{{ $flight_details['flight']['flight_ramp'] }}</textarea>
                                                <label class="user-label">RAMP (SPECIAL)</label>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border border-0">
                                        <td class="px-3 pt-2 pb-3 border border-0">
                                            <div class="input-group mb-2">
                                                <textarea type="text" name="text" autocomplete="off" class="input rounded" id="flight_other"
                                                    rows="2">{{ $flight_details['flight']['flight_other'] }}</textarea>
                                                <label class="user-label">OTHERS</label>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="float-end d-flex align-items-center mt-2 ps-3">
                                                <button class="button border-0 bg-transparent">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="icon">
                                                        <path
                                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                            stroke-width="1.5"></path>
                                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                                    </svg>
                                                </button>
                                                <button class="button border-0 bg-transparent">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="iconMinus">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                    </svg>
                                                </button>
                                            </div>
                                        <td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="clearfix"></div>
                            <div class="d-flex">
                                <h1 class="text-danger bolder mt-5 w-75">CLOSE OUT</h1>
                                <table class=" mb-5 mt-5 ms-1 float-end border-0">
                                    <thead>
                                        <tr>
                                            <th colspan="1" class="table-heading-conf border-bottom border-dark">
                                                TOTAL ONBOARD
                                            </th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-danger y-row fw-bold py-3 fs-2 border-0">
                                                123+4 INF + 1 J/S</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <table class="" style="width: 32%; display:inline-table">
                                <thead>
                                    <tr>
                                        <th colspan="5" class="table-heading-conf border-bottom border-dark">Pax
                                            Type</th>
                                    </tr>
                                    <tr>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr class="fw-bold">
                                        <td class="h-30px"></td>
                                        <td class="text-center">A</td>
                                        <td class="text-center">M</td>
                                        <td class="text-center">F</td>
                                        <td class="text-center">C</td>
                                        <td class="text-center">I</td>
                                        <td class="text-center">JMP</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">GCM-NAS</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">GCM-LHR</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">Total</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="ms-3" style="width: 32%;display:inline-table">
                                <thead>
                                    <tr>
                                        <th colspan="5" class="table-heading-conf border-bottom border-dark">Zone
                                            Seating
                                        </th>
                                    </tr>
                                    <tr>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr class="fw-bold">
                                        <td class="h-30px"></td>
                                        <td class="text-center">OA</td>
                                        <td class="text-center">OB</td>
                                        <td class="text-center">OC</td>
                                        <td class="text-center">OD</td>
                                        <td class="text-center">OE</td>
                                        <td class="text-center">OF</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">GCM-NAS</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">GCM-LHR</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">Total</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="ms-3 mt-0" style="width: 32%;display:inline-table">
                                <thead>
                                    <tr>
                                        <th colspan="5" class="table-heading-conf border-bottom border-dark">
                                            Baggage
                                        </th>
                                    </tr>
                                    <tr>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr class="fw-bold">
                                        <td class="h-30px"></td>
                                        <td class="text-center">PC</td>
                                        <td class="text-center">WT</td>
                                        <td class="text-center">PC</td>
                                        <td class="text-center">WT</td>
                                        <td class="text-center">PC</td>
                                        <td class="text-center">WT</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">GCM-NAS</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">GCM-LHR</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fs-7 text-dark">Total</td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                        <td>
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded mb-1 w-lg-30px fs-8">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <input type="hidden" value="{{ $flight_details['flight_id'] }}" id="flight_id">

                            <div class="d-flex  float-end">
                                <button class="submitButton" onclick="check_in_save()">Save
                                    Changes</button>
                            </div>
                        </div> --}}
                    {{-- Check In Botton  end  --}}

                    {{-- SSR Begin --}}
                    <div class="tab-pane fade bg-color-white editable_div " id="ssr" role="tabpanel">
                        <div class="d-flex flex-stack">
                            <div class="form-group w-100 mt-2">
                                <div class="input-group">
                                    <select type="text" name="text" autocomplete="off"
                                        class="input rounded w-lg-25" id="ssr_name">
                                        <option value="ABC">SSR</option>
                                        <option value="UMNR">UMNR</option>
                                        <option value="VIP">VIP</option>
                                        <option value="MAAS">MAAS</option>
                                    </select>
                                    {{-- <label class="user-label">SSR</label> --}}
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-4 ">
                            <div class="input-group">
                                <input type="text" name="text" autocomplete="off"
                                    class="input rounded w-lg-25" id="umnr">
                                <label class="user-label">UMNR</label>
                            </div>
                        </div>
                        <div class="form-group mt-4 ">
                            <div class="input-group">
                                <input type="text" name="text" autocomplete="off"
                                    class="input rounded w-lg-25" id="vip">
                                <label class="user-label">VIP</label>
                            </div>
                        </div>
                        <div class="form-group mt-4 ">
                            <div class="input-group">
                                <input type="text" name="text" autocomplete="off"
                                    class="input rounded w-lg-25" id="maas">
                                <label class="user-label">MAAS</label>
                            </div>
                        </div>
                        <div class="d-flex">
                            <button class="submitButton w-100px" onclick="ssr_save()">Save
                                Changes</button>
                        </div>
                    </div>
                    {{-- SSR Begin --}}

                    {{-- PTS Start --}}
                    {{-- <div class="tab-pane fade bg-color-white editable_div " id="pts" role="tabpanel">
                            <div class="timeRadioBtns d-flex justify-content-center mt-2">
                                <div class="form-check">
                                    <input class="form-check-input ms-1 w-15px h-15px" type="radio"
                                        name="flexRadioDefault" id="utc_or_local" checked value="utc"> &nbsp;
                                    <label class="form-check-label text-danger fw-bold" for="flexRadioDefault2">
                                        UTC TIME
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input ms-1 w-15px h-15px" type="radio"
                                        name="flexRadioDefault" id="utc_or_local" id="local"> &nbsp;
                                    <label class="form-check-label text-danger fw-bold" for="flexRadioDefault1">
                                        LOCAL TIME
                                    </label>
                                </div>
                            </div>
                            <div class="row ptsRow h-100-md mt-5">
                                <div class="col col-lg-4 col-md-12 col-sm-6">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md">JETWAY / STEPS</label>
                                        <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-30px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <input type="text" id="jetway_steps"
                                            class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                    </div>
                                </div>
                                <div class="col col-lg-4 col-md-12 col-sm-6">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md">JETWAY ON</label>
                                        <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-30px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <input type="text" id="jetway_on"
                                            class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                    </div>
                                </div>
                                <div class="col col-lg-4 col-md-12 col-sm-6">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md">BACK STEPS USED</label>
                                        <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-30px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <input type="text" id="back_steps_used"
                                            class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                    </div>
                                </div>
                            </div>
                            <div class="row ptsRow h-100-md">
                                <div class="col col-lg-4 col-md-12 col-sm-6">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md">FIRST PAX OFF</label>
                                        <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-30px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <input type="text" id="first_pax_off"
                                            class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                    </div>
                                </div>
                                <div class="col col-lg-4 col-md-12 col-sm-6">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md">LAST PAX OFF</label>
                                        <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-30px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <input type="text" id="last_pax_off"
                                            class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                    </div>
                                </div>
                                <div class="col col-lg-4 col-md-12 col-sm-6">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md">CLEANERS ON BOARD</label>
                                        <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-30px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <input type="text" id="clearners_on_board"
                                            class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                    </div>
                                </div>
                            </div>
                            <div class="row ptsRow h-100-md">
                                <div class="col col-lg-4 col-md-12 col-sm-6">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md">CLEANERS OFF</label>
                                        <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-30px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <input type="text" id="clearners_off_board"
                                            class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                    </div>
                                </div>
                                <div class="col col-lg-4 col-md-12 col-sm-6">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md">FUELLING START</label>
                                        <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-30px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <input type="text" id="fueling_start"
                                            class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                    </div>
                                </div>
                                <div class="col col-lg-4 col-md-12 col-sm-6">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md">FUELLING COMPLETED</label>
                                        <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-30px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <input type="text" id="fueling_completed"
                                            class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                    </div>
                                </div>
                            </div>
                            <div class="row ptsRow h-100-md">
                                <div class="col col-lg-4 col-md-12 col-sm-6">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md">GATE OPEN</label>
                                        <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-30px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <input type="text" id="gate_open"
                                            class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                    </div>
                                </div>
                                <div class="col col-lg-4 col-md-12 col-sm-6">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md">CREW AT GATE</label>
                                        <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-30px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <input type="text" id="crew_at_gate"
                                            class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                    </div>
                                </div>
                                <div class="col col-lg-4 col-md-12 col-sm-6">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md">BOARDING START TIME</label>
                                        <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-30px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <input type="text" id="boarding_start_time"
                                            class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                    </div>
                                </div>
                            </div>
                            <div class="row ptsRow h-100-md">
                                <div class="col col-lg-4 col-md-12 col-sm-6">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md">PRE-BOARDING STARTED</label>
                                        <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-30px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <input type="text" id="pre_boarding_started"
                                            class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                    </div>
                                </div>
                                <div class="modal-footer pt-0">
                                    <button class=" submitButton" data-kt-element="send"
                                        onclick="attach_send()"data-bs-dismiss="modal" aria-label="Close">Attach</button>
                                </div>
                                </form>
                            </div>
                        </div> --}}

                    <div class="tab-pane fade bg-color-white editable_div " id="pts" role="tabpanel">
                        <div class="timeRadioBtns d-flex justify-content-center mt-4">
                            <div class="form-check">
                                <input class="form-check-input ms-1 w-15px h-15px" type="radio"
                                    name="flexRadioDefault" id="utc_or_local" checked value="utc"> &nbsp;
                                <label class="form-check-label text-danger fw-bold" for="flexRadioDefault2">
                                    UTC TIME
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input ms-1 w-15px h-15px" type="radio"
                                    name="flexRadioDefault" id="utc_or_local" id="local"> &nbsp;
                                <label class="form-check-label text-danger fw-bold" for="flexRadioDefault1">
                                    LOCAL TIME
                                </label>
                            </div>
                        </div>
                        <div class="row ptsRow h-100-md mt-5">
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">JETWAY / STEPS</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="jetway_steps"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">JETWAY ON</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="jetway_on"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">BACK STEPS USED</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="back_steps_used"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                        </div>
                        <div class="row ptsRow h-100-md">
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">FIRST PAX OFF</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="first_pax_off"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">LAST PAX OFF</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="last_pax_off"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">CLEANERS ON BOARD</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="clearners_on_board"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                        </div>
                        <div class="row ptsRow h-100-md">
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">CLEANERS OFF</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="clearners_off_board"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">FUELLING START</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="fueling_start"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">FUELLING COMPLETED</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="fueling_completed"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                        </div>
                        <div class="row ptsRow h-100-md">
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">GATE OPEN</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="gate_open"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">CREW AT GATE</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="crew_at_gate"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">BOARDING START TIME</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="boarding_start_time"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                        </div>
                        <div class="row ptsRow h-100-md">
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">PRE-BOARDING STARTED</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="pre_boarding_started"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">1ST PAX BOARDED AT GATE</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="first_pax_boarding_at_gate"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">LAST PAX BOARDED AT GATE</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="last_pax_boarding_at_gate"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                        </div>
                        <div class="row ptsRow h-100-md">
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">1ST PAX ON BOARD</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="first_pax_on_board"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">LAST PAX ON BOARD</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="last_pax_on_board"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">ACCEPTED PAX</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="accepted_pax"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                        </div>
                        <div class="row ptsRow h-100-md">
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">1ST BAG LOADED</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="first_bag_loaded"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">LAST BAG LOADED</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="last_bag_loaded"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md ptsLongCol">GATE BAGS COLLECT BY LOADING
                                        TEAM</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="gate_bags_collects_by_loading_team"
                                        class="input-field shortInput kt_datepicker_8 utcTimeInput w-100-md">
                                </div>
                            </div>
                        </div>
                        <div class="row ptsRow h-100-md">
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">BAG SEARCH STARTED</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="bag_search_started"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">BAG SEARCH FINISHED</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="bag_search_finished"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">LOADSHEET ON BOARD</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="loadsheet_on_board"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                        </div>
                        <div class="row ptsRow h-100-md">
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">ALL DOORS CLOSED</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="all_doors_closed"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">JETWAY/STEPS OFF</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="jetway_steps_off"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">TUG CONNECTED</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="tug_connected"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                        </div>
                        <div class="row ptsRow h-100-md">
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">FINAL WALK AROUND</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="final_walk_around"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">PILOT HEADSET</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="pilot_headset"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">READY TO GO</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="ready_to_go"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                        </div>
                        <div class="row ptsRow h-100-md">
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">PUSHBACK</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="pushback"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">CABIN BAGS AT CHECK-IN</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="cabin_bags_at_checkin"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">CABIN BAGS AT GATE</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="cabin_bags_at_gate"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                        </div>
                        <div class="row ptsRow h-100-md">
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex checkDiv">
                                    <label class="y-row w-100-md ptsLongCol">ALL DOORS AND PANEL ARE
                                        CLOSED</label>
                                    <div class="form-check ps-0">
                                        <input class="form-check-input h-12px w-12px mb-1 ms-2 w-100-md"
                                            type="checkbox" value="" id="all_doors_and_panels_are_closed">
                                    </div>
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">CKIN OPEN</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="ckin_open"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                    <label class="y-row w-100-md">CKIN CLOSED</label>
                                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="ckin_closed_pts"
                                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                                </div>
                            </div>
                        </div>
                        <div class="row ptsRow h-100-md">
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group ">
                                    <label class="y-row w-100-md">MHB AHL</label>
                                    <input type="text" id="mhb_ahl_pts" class="input-field">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group ">
                                    <label class="y-row w-100-md">MHB OHD</label>
                                    <input type="text" id="mhb_ohd_pts" class="input-field">
                                </div>
                            </div>
                            <div class="col col-lg-4 col-md-12 col-sm-6">
                                <div class="form-group ">
                                    <label class="y-row w-100-md">MHB DHR</label>
                                    <input type="text" id="mhb_dhr_pts" class="input-field">
                                </div>
                            </div>
                        </div>
                        <div class="d-flex">
                            <button class="submitButton w-100px" onclick="pts_save()">Save
                                Changes</button>
                        </div>
                    </div>
                    {{-- PTS End --}}

                    {{-- FHR Begin --}}
                    <div class="tab-pane fade bg-color-white editable_div" id="fhr" role="tabpanel">
                        <div class="">
                            <div class="input-group my-4">
                                <textarea type="text" name="text" autocomplete="off" class="input rounded" rows="3"
                                    id="missed_artsg"></textarea>
                                <label class="user-label">MISSED ARTSG 5 EXPLANATION</label>
                            </div>
                        </div>
                        <div class="">
                            <div class="input-group mb-4">
                                <textarea type="text" name="text" autocomplete="off" class="input rounded" rows="3"
                                    id="delay_explanation"></textarea>
                                <label class="user-label">DELAY EXPLANATION</label>
                            </div>
                        </div>
                        <div class="">
                            <div class="input-group mb-4">
                                <textarea type="text" name="text" autocomplete="off" class="input rounded" rows="3"
                                    id="checkin_issue"></textarea>
                                <label class="user-label">CHECK-IN/TKTG ISSUES</label>
                            </div>
                        </div>
                        <div class="">
                            <div class="input-group mb-4">
                                <textarea type="text" name="text" autocomplete="off" class="input rounded" rows="3"
                                    id="ramp"></textarea>
                                <label class="user-label">RAMP/CREWDISRUPTIVE PAX ETC</label>
                            </div>
                        </div>
                        <div class="">
                            <div class="input-group mb-4">
                                <textarea type="text" name="text" autocomplete="off" class="input rounded" rows="3"
                                    id="safety"></textarea>
                                <label class="user-label">SAFETY/SECURITY/SYSTEM</label>
                            </div>
                        </div>
                        <div class="">
                            <div class="input-group mb-4">
                                <textarea type="text" name="text" autocomplete="off" class="input rounded" rows="3"
                                    id="other"></textarea>
                                <label class="user-label">OTHER</label>
                            </div>
                        </div>
                        <div class="">
                            <div class="input-group mb-4">
                                <textarea type="text" name="text" autocomplete="off" class="input rounded" rows="3"
                                    id="invol_denied_boarding"></textarea>
                                <label class="user-label">INVOL DENIED BOARDING</label>
                            </div>
                        </div>
                        {{-- <div class="">
                                <div class="input-group mb-2">
                                    <div class="d-flex w-100">
                                        <h4 class="pe-4 mt-4">1</h4>
                                        <textarea type="text" name="text" autocomplete="off" class="input rounded w-100" rows="2"></textarea>
                                        <button class="button ps-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div> --}}

                        <div class="d-flex">
                            <button class="submitButton w-100px" onclick="fhr_save()">Save
                                Changes</button>
                        </div>
                    </div>
                    {{-- FHR End --}}

                    {{-- STAFF Begin --}}
                    <div class="tab-pane fade bg-color-white editable_div" id="staff" role="tabpanel">
                        <div class="row mt-2">
                            <div class="col-md-12 flight-container border-bottom no-padding" data-num="1">
                                <div class="form-group m-0 col-sm-12 assigned-container no-padding gray-border-bottom no-margin"
                                    data-num="1">
                                    <div class="col-sm-12 no-padding sla-info">
                                        <div class="row justify-content-evenly">
                                            <div class="col-lg-3 col-sm-6 p-0">
                                                <div class="row">
                                                    <div class="col-3 px-0 py-2">
                                                        <span
                                                            class="label font-md assigned-service label-warning-ActStaff default-label-staff">B-COOR</span>
                                                        <span class="assigned-service-num"></span>
                                                    </div>

                                                    <p class="col-9 my-2 fw-bold">
                                                        <span
                                                            class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">DEPARTURE</span>
                                                        <span class="sla-staff-required">Required: 3</span>
                                                        <input class="assigned-sla-type" name="t_8"
                                                            type="hidden" value="a" />
                                                    </p>
                                                </div>
                                                <div class="row">
                                                    <div class="col-8 p-0">
                                                        <div class="input-group">
                                                            <select type="text" name="text"
                                                                autocomplete="off"
                                                                class="h-25px assigned-staff input rounded"
                                                                name="s_8[]">
                                                                <option>Select Staff</option>
                                                                <option value="1571">
                                                                    HAM - Banu Kurul
                                                                </option>
                                                                <option value="1764">
                                                                    HAM - Christopher Dulanto
                                                                    Gamarra
                                                                </option>
                                                                <option value="1560">
                                                                    HAM - Dajana Milosevic
                                                                </option>
                                                                <option value="1747">
                                                                    HAM - Daniela Sierak
                                                                </option>
                                                                <option value="1390">
                                                                    HAM - Diana Yanbei Mi
                                                                </option>
                                                                <option value="1787">
                                                                    HAM - Goldy Shikarpuri
                                                                </option>
                                                                <option value="1153">
                                                                    HAM - Homayon Behn
                                                                </option>
                                                                <option value="1521">
                                                                    HAM - Lucia B Koch
                                                                </option>
                                                                <option value="1519">
                                                                    HAM - Marc Schomaker Cabrera
                                                                </option>
                                                                <option value="578">
                                                                    HAM - Massiel Katinska Dulanto
                                                                    Gamarra
                                                                </option>
                                                                <option value="1653">
                                                                    HAM - Matty Barrow
                                                                </option>
                                                                <option value="1678">
                                                                    HAM - Milani Pawar
                                                                </option>
                                                                <option value="1497">
                                                                    HAM - Monica Di Francesco
                                                                </option>
                                                                <option value="1608">
                                                                    HAM - Monika Birnbacher
                                                                </option>
                                                                <option value="1558">
                                                                    HAM - Müslüm Calar
                                                                </option>
                                                                <option value="1645">
                                                                    HAM - Paulina Alejandra Urra
                                                                    Leyton
                                                                </option>
                                                                <option value="891">
                                                                    HAM - Ronni Alexis Montero
                                                                    Escalante
                                                                </option>
                                                                <option value="1529">
                                                                    HAM - Suzan Adrian
                                                                </option>
                                                                <option value="1707">
                                                                    HAM - Thu Huong Do
                                                                </option>
                                                                <option value="1761">
                                                                    HAM - Vania Assuncao Barreira
                                                                </option>
                                                            </select>

                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="staffBtns d-flex text-end">
                                                            <button class="button ms-1 border-0 bg-transparent">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    viewBox="0 0 24 24" class="icon">
                                                                    <path
                                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                                        stroke-width="1.5"></path>
                                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                                </svg>
                                                            </button>
                                                            <button class="button border-0 bg-transparent">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    viewBox="0 0 24 24" class="iconMinus">
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-7"></div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 p-0">
                                                <div class="row">
                                                    <div class="col pe-0 ps-5">
                                                        <p class="no-padding staffTime mt-2 h-6px">
                                                            Start Time
                                                            <span
                                                                class="label label-warning-slaStaff default-label-staff">SLA</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex mb-2">
                                                        <div class="input rounded h-25px">2024-03-31</div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col pe-0 ps-5">
                                                        <p class="no-padding staffTime mt-1 h-6px">
                                                            Start Time
                                                            <span
                                                                class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col pe-0 ps-5">
                                                        <p class="no-padding staffTime mt-3">
                                                            Start Time
                                                            <span
                                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 mt-2 d-flex">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 p-0">
                                                <div class="row">
                                                    <div class="col px-0">
                                                        <p class="no-padding staffTime mt-1 mb-2 h-6px">
                                                            Release Time
                                                            <span
                                                                class="label label-warning-slaStaff default-label-staff">SLA</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex mb-2">
                                                        <div class="input rounded h-25px">2024-03-31</div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col px-0">
                                                        <p class="no-padding staffTime mt-1 h-6px">
                                                            Release Time
                                                            <span
                                                                class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col px-0">
                                                        <p class="no-padding staffTime mt-3">
                                                            Release Time
                                                            <span
                                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex mt-2">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 flight-container border-bottom no-padding" data-num="1">
                                <div class="form-group m-0 col-sm-12 assigned-container no-padding gray-border-bottom no-margin"
                                    data-num="1">
                                    <div class="col-sm-12 no-padding sla-info">
                                        <div class="row justify-content-evenly">
                                            <div class="col-lg-3 col-sm-6 p-0">
                                                <div class="row">
                                                    <div class="col-3 px-0 py-2">
                                                        <span
                                                            class="label font-md assigned-service label-warning-ActStaff default-label-staff">C-COOR</span>
                                                        <span class="assigned-service-num"></span>
                                                    </div>

                                                    <p class="col-9 my-2 fw-bold">
                                                        <span
                                                            class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">DEPARTURE</span>
                                                        <span class="sla-staff-required">Required: 3</span>
                                                        <input class="assigned-sla-type" name="t_8"
                                                            type="hidden" value="a" />
                                                    </p>
                                                </div>
                                                <div class="row">
                                                    <div class="col-8 p-0">
                                                        <div class="input-group">
                                                            <select type="text" name="text"
                                                                autocomplete="off"
                                                                class="h-25px assigned-staff input rounded"
                                                                name="s_8[]">
                                                                <option>Select Staff</option>
                                                                <option value="1571">
                                                                    HAM - Banu Kurul
                                                                </option>
                                                                <option value="1764">
                                                                    HAM - Christopher Dulanto
                                                                    Gamarra
                                                                </option>
                                                                <option value="1560">
                                                                    HAM - Dajana Milosevic
                                                                </option>
                                                                <option value="1747">
                                                                    HAM - Daniela Sierak
                                                                </option>
                                                                <option value="1390">
                                                                    HAM - Diana Yanbei Mi
                                                                </option>
                                                                <option value="1787">
                                                                    HAM - Goldy Shikarpuri
                                                                </option>
                                                                <option value="1153">
                                                                    HAM - Homayon Behn
                                                                </option>
                                                                <option value="1521">
                                                                    HAM - Lucia B Koch
                                                                </option>
                                                                <option value="1519">
                                                                    HAM - Marc Schomaker Cabrera
                                                                </option>
                                                                <option value="578">
                                                                    HAM - Massiel Katinska Dulanto
                                                                    Gamarra
                                                                </option>
                                                                <option value="1653">
                                                                    HAM - Matty Barrow
                                                                </option>
                                                                <option value="1678">
                                                                    HAM - Milani Pawar
                                                                </option>
                                                                <option value="1497">
                                                                    HAM - Monica Di Francesco
                                                                </option>
                                                                <option value="1608">
                                                                    HAM - Monika Birnbacher
                                                                </option>
                                                                <option value="1558">
                                                                    HAM - Müslüm Calar
                                                                </option>
                                                                <option value="1645">
                                                                    HAM - Paulina Alejandra Urra
                                                                    Leyton
                                                                </option>
                                                                <option value="891">
                                                                    HAM - Ronni Alexis Montero
                                                                    Escalante
                                                                </option>
                                                                <option value="1529">
                                                                    HAM - Suzan Adrian
                                                                </option>
                                                                <option value="1707">
                                                                    HAM - Thu Huong Do
                                                                </option>
                                                                <option value="1761">
                                                                    HAM - Vania Assuncao Barreira
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="staffBtns d-flex text-end">
                                                            <button class="button ms-1 border-0 bg-transparent">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    viewBox="0 0 24 24" class="icon">
                                                                    <path
                                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                                        stroke-width="1.5"></path>
                                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                                </svg>
                                                            </button>
                                                            <button class="button border-0 bg-transparent">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    viewBox="0 0 24 24" class="iconMinus">
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-7"></div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 p-0">
                                                <div class="row">
                                                    <div class="col pe-0 ps-5">
                                                        <p class="no-padding staffTime mt-2 h-6px">
                                                            Start Time
                                                            <span
                                                                class="label label-warning-slaStaff default-label-staff">SLA</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex mb-2">
                                                        <div class="input rounded h-25px">2024-03-31</div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col pe-0 ps-5">
                                                        <p class="no-padding staffTime mt-1 h-6px">
                                                            Start Time
                                                            <span
                                                                class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col pe-0 ps-5">
                                                        <p class="no-padding staffTime mt-3">
                                                            Start Time
                                                            <span
                                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 mt-2 d-flex">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 p-0">
                                                <div class="row">
                                                    <div class="col px-0">
                                                        <p class="no-padding staffTime mt-1 mb-2 h-6px">
                                                            Release Time
                                                            <span
                                                                class="label label-warning-slaStaff default-label-staff">SLA</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex mb-2">
                                                        <div class="input rounded h-25px">2024-03-31</div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col px-0">
                                                        <p class="no-padding staffTime mt-1 h-6px">
                                                            Release Time
                                                            <span
                                                                class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col px-0">
                                                        <p class="no-padding staffTime mt-3">
                                                            Release Time
                                                            <span
                                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex mt-2">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 flight-container border-bottom no-padding" data-num="1">
                                <div class="form-group m-0 col-sm-12 assigned-container no-padding gray-border-bottom no-margin"
                                    data-num="1">
                                    <div class="col-sm-12 no-padding sla-info">
                                        <div class="row justify-content-evenly">
                                            <div class="col-lg-3 col-sm-6 p-0">
                                                <div class="row">
                                                    <div class="col-3 px-0 py-2">
                                                        <span
                                                            class="label font-md assigned-service label-warning-ActStaff default-label-staff">CKIN</span>
                                                        <span class="assigned-service-num"></span>
                                                    </div>

                                                    <p class="col-9 my-2 fw-bold">
                                                        <span
                                                            class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">DEPARTURE</span>
                                                        <span class="sla-staff-required">Required: 3</span>
                                                        <input class="assigned-sla-type" name="t_8"
                                                            type="hidden" value="a" />
                                                    </p>
                                                </div>
                                                <div class="row">
                                                    <div class="col-8 p-0">
                                                        <div class="input-group">
                                                            <select type="text" name="text"
                                                                autocomplete="off"
                                                                class="h-25px assigned-staff input rounded"
                                                                name="s_8[]">
                                                                <option>Select Staff</option>
                                                                <option value="1571">
                                                                    HAM - Banu Kurul
                                                                </option>
                                                                <option value="1764">
                                                                    HAM - Christopher Dulanto
                                                                    Gamarra
                                                                </option>
                                                                <option value="1560">
                                                                    HAM - Dajana Milosevic
                                                                </option>
                                                                <option value="1747">
                                                                    HAM - Daniela Sierak
                                                                </option>
                                                                <option value="1390">
                                                                    HAM - Diana Yanbei Mi
                                                                </option>
                                                                <option value="1787">
                                                                    HAM - Goldy Shikarpuri
                                                                </option>
                                                                <option value="1153">
                                                                    HAM - Homayon Behn
                                                                </option>
                                                                <option value="1521">
                                                                    HAM - Lucia B Koch
                                                                </option>
                                                                <option value="1519">
                                                                    HAM - Marc Schomaker Cabrera
                                                                </option>
                                                                <option value="578">
                                                                    HAM - Massiel Katinska Dulanto
                                                                    Gamarra
                                                                </option>
                                                                <option value="1653">
                                                                    HAM - Matty Barrow
                                                                </option>
                                                                <option value="1678">
                                                                    HAM - Milani Pawar
                                                                </option>
                                                                <option value="1497">
                                                                    HAM - Monica Di Francesco
                                                                </option>
                                                                <option value="1608">
                                                                    HAM - Monika Birnbacher
                                                                </option>
                                                                <option value="1558">
                                                                    HAM - Müslüm Calar
                                                                </option>
                                                                <option value="1645">
                                                                    HAM - Paulina Alejandra Urra
                                                                    Leyton
                                                                </option>
                                                                <option value="891">
                                                                    HAM - Ronni Alexis Montero
                                                                    Escalante
                                                                </option>
                                                                <option value="1529">
                                                                    HAM - Suzan Adrian
                                                                </option>
                                                                <option value="1707">
                                                                    HAM - Thu Huong Do
                                                                </option>
                                                                <option value="1761">
                                                                    HAM - Vania Assuncao Barreira
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="staffBtns d-flex text-end">
                                                            <button class="button ms-1 border-0 bg-transparent">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    viewBox="0 0 24 24" class="icon">
                                                                    <path
                                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                                        stroke-width="1.5"></path>
                                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                                </svg>
                                                            </button>
                                                            <button class="button border-0 bg-transparent">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    viewBox="0 0 24 24" class="iconMinus">
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-7"></div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 p-0">
                                                <div class="row">
                                                    <div class="col pe-0 ps-5">
                                                        <p class="no-padding staffTime mt-2 h-6px">
                                                            Start Time
                                                            <span
                                                                class="label label-warning-slaStaff default-label-staff">SLA</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex mb-2">
                                                        <div class="input rounded h-25px">2024-03-31</div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col pe-0 ps-5">
                                                        <p class="no-padding staffTime mt-1 h-6px">
                                                            Start Time
                                                            <span
                                                                class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col pe-0 ps-5">
                                                        <p class="no-padding staffTime mt-3">
                                                            Start Time
                                                            <span
                                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 mt-2 d-flex">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 p-0">
                                                <div class="row">
                                                    <div class="col px-0">
                                                        <p class="no-padding staffTime mt-1 mb-2 h-6px">
                                                            Release Time
                                                            <span
                                                                class="label label-warning-slaStaff default-label-staff">SLA</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex mb-2">
                                                        <div class="input rounded h-25px">2024-03-31</div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col px-0">
                                                        <p class="no-padding staffTime mt-1 h-6px">
                                                            Release Time
                                                            <span
                                                                class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col px-0">
                                                        <p class="no-padding staffTime mt-3">
                                                            Release Time
                                                            <span
                                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex mt-2">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 flight-container border-bottom no-padding" data-num="1">
                                <div class="form-group m-0 col-sm-12 assigned-container no-padding gray-border-bottom no-margin"
                                    data-num="1">
                                    <div class="col-sm-12 no-padding sla-info">
                                        <div class="row justify-content-evenly">
                                            <div class="col-lg-3 col-sm-6 p-0">
                                                <div class="row">
                                                    <div class="col-3 px-0 py-2">
                                                        <span
                                                            class="label font-md assigned-service label-warning-ActStaff default-label-staff">GATE</span>
                                                        <span class="assigned-service-num"></span>
                                                    </div>

                                                    <p class="col-9 my-2 fw-bold">
                                                        <span
                                                            class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">DEPARTURE</span>
                                                        <span class="sla-staff-required">Required: 3</span>
                                                        <input class="assigned-sla-type" name="t_8"
                                                            type="hidden" value="a" />
                                                    </p>
                                                </div>
                                                <div class="row">
                                                    <div class="col-8 p-0">
                                                        <div class="input-group">
                                                            <select type="text" name="text"
                                                                autocomplete="off"
                                                                class="h-25px assigned-staff input rounded"
                                                                name="s_8[]">
                                                                <option>Select Staff</option>
                                                                <option value="1571">
                                                                    HAM - Banu Kurul
                                                                </option>
                                                                <option value="1764">
                                                                    HAM - Christopher Dulanto
                                                                    Gamarra
                                                                </option>
                                                                <option value="1560">
                                                                    HAM - Dajana Milosevic
                                                                </option>
                                                                <option value="1747">
                                                                    HAM - Daniela Sierak
                                                                </option>
                                                                <option value="1390">
                                                                    HAM - Diana Yanbei Mi
                                                                </option>
                                                                <option value="1787">
                                                                    HAM - Goldy Shikarpuri
                                                                </option>
                                                                <option value="1153">
                                                                    HAM - Homayon Behn
                                                                </option>
                                                                <option value="1521">
                                                                    HAM - Lucia B Koch
                                                                </option>
                                                                <option value="1519">
                                                                    HAM - Marc Schomaker Cabrera
                                                                </option>
                                                                <option value="578">
                                                                    HAM - Massiel Katinska Dulanto
                                                                    Gamarra
                                                                </option>
                                                                <option value="1653">
                                                                    HAM - Matty Barrow
                                                                </option>
                                                                <option value="1678">
                                                                    HAM - Milani Pawar
                                                                </option>
                                                                <option value="1497">
                                                                    HAM - Monica Di Francesco
                                                                </option>
                                                                <option value="1608">
                                                                    HAM - Monika Birnbacher
                                                                </option>
                                                                <option value="1558">
                                                                    HAM - Müslüm Calar
                                                                </option>
                                                                <option value="1645">
                                                                    HAM - Paulina Alejandra Urra
                                                                    Leyton
                                                                </option>
                                                                <option value="891">
                                                                    HAM - Ronni Alexis Montero
                                                                    Escalante
                                                                </option>
                                                                <option value="1529">
                                                                    HAM - Suzan Adrian
                                                                </option>
                                                                <option value="1707">
                                                                    HAM - Thu Huong Do
                                                                </option>
                                                                <option value="1761">
                                                                    HAM - Vania Assuncao Barreira
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="staffBtns d-flex text-end">
                                                            <button class="button ms-1 border-0 bg-transparent">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    viewBox="0 0 24 24" class="icon">
                                                                    <path
                                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                                        stroke-width="1.5"></path>
                                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                                </svg>
                                                            </button>
                                                            <button class="button border-0 bg-transparent">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    viewBox="0 0 24 24" class="iconMinus">
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-7"></div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 p-0">
                                                <div class="row">
                                                    <div class="col pe-0 ps-5">
                                                        <p class="no-padding staffTime mt-2 h-6px">
                                                            Start Time
                                                            <span
                                                                class="label label-warning-slaStaff default-label-staff">SLA</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex mb-2">
                                                        <div class="input rounded h-25px">2024-03-31</div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col pe-0 ps-5">
                                                        <p class="no-padding staffTime mt-1 h-6px">
                                                            Start Time
                                                            <span
                                                                class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col pe-0 ps-5">
                                                        <p class="no-padding staffTime mt-3">
                                                            Start Time
                                                            <span
                                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 mt-2 d-flex">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 p-0">
                                                <div class="row">
                                                    <div class="col px-0">
                                                        <p class="no-padding staffTime mt-1 mb-2 h-6px">
                                                            Release Time
                                                            <span
                                                                class="label label-warning-slaStaff default-label-staff">SLA</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex mb-2">
                                                        <div class="input rounded h-25px">2024-03-31</div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col px-0">
                                                        <p class="no-padding staffTime mt-1 h-6px">
                                                            Release Time
                                                            <span
                                                                class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col px-0">
                                                        <p class="no-padding staffTime mt-3">
                                                            Release Time
                                                            <span
                                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex mt-2">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 flight-container border-bottom no-padding" data-num="1">
                                <div class="form-group m-0 col-sm-12 assigned-container no-padding gray-border-bottom no-margin"
                                    data-num="1">
                                    <div class="col-sm-12 no-padding sla-info">
                                        <div class="row justify-content-evenly">
                                            <div class="col-lg-3 col-sm-6 p-0">
                                                <div class="row">
                                                    <div class="col-3 px-0 py-2">
                                                        <span
                                                            class="label font-md assigned-service label-warning-ActStaff default-label-staff">TRC</span>
                                                        <span class="assigned-service-num"></span>
                                                    </div>

                                                    <p class="col-9 my-2 fw-bold">
                                                        <span
                                                            class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">DEPARTURE</span>
                                                        <span class="sla-staff-required">Required: 3</span>
                                                        <input class="assigned-sla-type" name="t_8"
                                                            type="hidden" value="a" />
                                                    </p>
                                                </div>
                                                <div class="row">
                                                    <div class="col-8 p-0">
                                                        <div class="input-group">
                                                            <select type="text" name="text"
                                                                autocomplete="off"
                                                                class="h-25px assigned-staff input rounded"
                                                                name="s_8[]">
                                                                <option>Select Staff</option>
                                                                <option value="1571">
                                                                    HAM - Banu Kurul
                                                                </option>
                                                                <option value="1764">
                                                                    HAM - Christopher Dulanto
                                                                    Gamarra
                                                                </option>
                                                                <option value="1560">
                                                                    HAM - Dajana Milosevic
                                                                </option>
                                                                <option value="1747">
                                                                    HAM - Daniela Sierak
                                                                </option>
                                                                <option value="1390">
                                                                    HAM - Diana Yanbei Mi
                                                                </option>
                                                                <option value="1787">
                                                                    HAM - Goldy Shikarpuri
                                                                </option>
                                                                <option value="1153">
                                                                    HAM - Homayon Behn
                                                                </option>
                                                                <option value="1521">
                                                                    HAM - Lucia B Koch
                                                                </option>
                                                                <option value="1519">
                                                                    HAM - Marc Schomaker Cabrera
                                                                </option>
                                                                <option value="578">
                                                                    HAM - Massiel Katinska Dulanto
                                                                    Gamarra
                                                                </option>
                                                                <option value="1653">
                                                                    HAM - Matty Barrow
                                                                </option>
                                                                <option value="1678">
                                                                    HAM - Milani Pawar
                                                                </option>
                                                                <option value="1497">
                                                                    HAM - Monica Di Francesco
                                                                </option>
                                                                <option value="1608">
                                                                    HAM - Monika Birnbacher
                                                                </option>
                                                                <option value="1558">
                                                                    HAM - Müslüm Calar
                                                                </option>
                                                                <option value="1645">
                                                                    HAM - Paulina Alejandra Urra
                                                                    Leyton
                                                                </option>
                                                                <option value="891">
                                                                    HAM - Ronni Alexis Montero
                                                                    Escalante
                                                                </option>
                                                                <option value="1529">
                                                                    HAM - Suzan Adrian
                                                                </option>
                                                                <option value="1707">
                                                                    HAM - Thu Huong Do
                                                                </option>
                                                                <option value="1761">
                                                                    HAM - Vania Assuncao Barreira
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="staffBtns d-flex text-end">
                                                            <button class="button ms-1 border-0 bg-transparent">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    viewBox="0 0 24 24" class="icon">
                                                                    <path
                                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                                        stroke-width="1.5"></path>
                                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                                </svg>
                                                            </button>
                                                            <button class="button border-0 bg-transparent">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    viewBox="0 0 24 24" class="iconMinus">
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-7"></div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 p-0">
                                                <div class="row">
                                                    <div class="col pe-0 ps-5">
                                                        <p class="no-padding staffTime mt-2 h-6px">
                                                            Start Time
                                                            <span
                                                                class="label label-warning-slaStaff default-label-staff">SLA</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex mb-2">
                                                        <div class="input rounded h-25px">2024-03-31</div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col pe-0 ps-5">
                                                        <p class="no-padding staffTime mt-1 h-6px">
                                                            Start Time
                                                            <span
                                                                class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col pe-0 ps-5">
                                                        <p class="no-padding staffTime mt-3">
                                                            Start Time
                                                            <span
                                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 mt-2 d-flex">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 p-0">
                                                <div class="row">
                                                    <div class="col px-0">
                                                        <p class="no-padding staffTime mt-1 mb-2 h-6px">
                                                            Release Time
                                                            <span
                                                                class="label label-warning-slaStaff default-label-staff">SLA</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex mb-2">
                                                        <div class="input rounded h-25px">2024-03-31</div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col px-0">
                                                        <p class="no-padding staffTime mt-1 h-6px">
                                                            Release Time
                                                            <span
                                                                class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col px-0">
                                                        <p class="no-padding staffTime mt-3">
                                                            Release Time
                                                            <span
                                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-6 d-flex mt-2">
                                                        <div class="no-padding">
                                                            <input type="text" name="text"
                                                                autocomplete="off"
                                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                                        </div>
                                                        <a
                                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6 h-20px">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- STAFF End --}}
                </div>

            </div>
        </div>

        <div class="upperTrc tab-pane" id="kt_tab_pane_1">
            <div class="d-flex flex-stack m-3">
                <div class="width100 align-items-center ms-2">
                    <div class="row">
                        <div class="col-lg-1 col-sm-6 px-1">
                            <label class="control-label">Flight No</label>
                            <div class="greysmallFeild text-start border-0 ps-2 width100 h-20px">
                                {{ $flight_details['flight']['flight_info'] }}
                            </div>
                        </div>
                        <div class="col-lg-1 col-sm-6 px-1">
                            <label class="control-label">Callsign</label>
                            <div class="greysmallFeild text-start border-0 ps-2 width100 h-20px"></div>
                        </div>
                        <div class="col-lg-2 col-sm-6 px-1">
                            <label class="control-label">Date</label>
                            <div class="greysmallFeild text-start border-0 ps-2">
                                {{ $flight_details['scheduled_departure_date'] ?? '' }}</div>
                        </div>
                        <div class="col-lg-1 col-sm-6 px-1">
                            <label class="control-label">A/C Type</label>
                            <div class="greysmallFeild text-start border-0 ps-2 width100 h-20px">
                                {{ $flight_details['aircraft']['aircraftType']['icao'] }}
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 px-1">
                            <label class="control-label">A/C REGN</label>
                            <div class="greysmallFeild text-start border-0 ps-2 width100 h-20px">
                                {{ $flight_details['aircraft']['aircraftType']['iata'] }}
                            </div>
                        </div>

                        <div class="col-lg-1 col-sm-6 px-1">
                            <label class="control-label">Gate</label>
                            <div class="greysmallFeild text-start border-0 ps-2 width69">
                                {{ $flight_details['flight']['trcs']['gate_trc'] }}</div>
                        </div>
                        <div class="col-lg-1 col-sm-6 px-0">
                            <label class="control-label">POS</label>
                            <div class="greysmallFeild text-start border-0 ps-2 width69">
                                {{ $flight_details['flight']['trcs']['pos_trc'] }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tables-structure d-flex justify-content-around tabLowerTrc1 min-h-95px  m-2">
                <table class=" tabLowerTrc2 float-start w-25">
                    <tbody>
                        <tr class="h-lg-25px">
                            <td class="tabLowerTrc3trc border border-0">
                            </td>
                            <td class="tabLowerTrc4trc">
                                <div
                                    class="input-field h-20px fw-bold fs-8 w-30px text-center border-0   tabLowerTrc5 pt-0">
                                    F</div>
                            </td>
                            <td class="tabLowerTrc4trc">
                                <div
                                    class="input-field tabLowerTrc5 h-20px fw-bold fs-8 w-30px text-center border-0  pt-0">
                                    C</div>
                            </td>
                            <td class="tabLowerTrc4trc">
                                <div
                                    class="input-field tabLowerTrc5 h-20px fw-bold fs-8 w-30px text-center border-0  pt-0">
                                    W</div>
                            </td>
                            <td class="tabLowerTrc4trc">
                                <div
                                    class="input-field tabLowerTrc5 h-20px fw-bold fs-8 w-30px text-center border-0  pt-0">
                                    Y</div>
                            </td>
                        </tr>
                        <tr class="h-lg-25px">
                            <td class=" text-start ps-0 fs-8 fw-bold border-0">
                                CFG</td>
                            <td class="tabLowerTrc4trc">
                                <div class="input-field tabLowerTrc5 h-20px fs-8 w-30px text-center border-0 ">
                                    559
                                </div>
                            </td>
                            <td class="tabLowerTrc4trc">
                                <div class="input-field tabLowerTrc5 h-20px fs-8 w-30px text-center border-0 ">
                                    321
                                </div>
                            </td>
                            <td class="tabLowerTrc4trc">
                                <div class="input-field tabLowerTrc5 h-20px fs-8 w-30px text-center border-0 ">
                                    095
                                </div>
                            </td>
                            <td class="tabLowerTrc4trc">
                                <div class="input-field tabLowerTrc5 h-20px w-30px fs-8 text-center border-0 ">
                                    861
                                </div>
                            </td>
                        </tr>
                        <tr class="h-lg-25px">
                            <td class=" text-start ps-0 fs-8 fw-bold border-0">
                                BKD</td>
                            <td class="tabLowerTrc4trc">
                                <div class="input-field tabLowerTrc5 h-20px fs-8 w-30px text-center border-0 ">
                                    895
                                </div>
                            </td>
                            <td class="tabLowerTrc4trc">
                                <div class="input-field tabLowerTrc5 h-20px fs-8 w-30px text-center border-0 ">
                                    762
                                </div>
                            </td>
                            <td class="tabLowerTrc4trc">
                                <div class="input-field tabLowerTrc5 h-20px fs-8 w-30px text-center border-0 ">
                                    302
                                </div>
                            </td>
                            <td class="tabLowerTrc4trc">
                                <div class="input-field tabLowerTrc5 h-20px fs-8 w-30px text-center border-0 ">
                                    951
                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>
                <table class="tabLowerTrc2 float-start w-75 ps-5">

                    <tbody>
                        <tr class="h-lg-30px">
                            <td class=" text-start ps-0 border-0 fs-8 fw-bold ps-lg-15 w-125px">
                                TRC</td>
                            <td colspan="4" class="tabLowerTrc4trc">
                                <div
                                    class="input-field tabLowerTrc5 fs-8 h-20px w-100 border-0  text-start ps-1 pt-0">
                                    {{ $flight_details['flight']['trcs']['name'] }}</div>
                            </td>
                        </tr>

                        <tr class="h-lg-25px">
                            <td class=" text-start ps-0 fs-8 fw-bold border-0 ps-lg-15 w-125px align-top">
                                TRC RMKS</td>
                            <td colspan="4" class="tabLowerTrc4trc">
                                <div
                                    class="input-field tabLowerTrc5 w-100 fs-8 h-20px border border-secondary text-start ps-1 min-h-50px pt-0">
                                    {{ $flight_details['flight']['trcs']['remarks'] }}</div>
                            </td>

                        </tr>
                        {{-- <tr>
                        </tr> --}}
                    </tbody>
                </table>
            </div>
            <div class="d-flex flex-stack trcTableMain  m-2">

                <div class=" me-5 table-responsive mt-1">
                    <table class="table table-striped-columns table-sm table-light table-bordered border-gray">
                        <thead>
                            <tr>
                                <th colspan="8" class="table-heading-conf border-bottom border-dark fw-bold">A/C
                                    Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class=" text-start ps-2 border-white">CREW</td>
                                <td class=" text-center border-0 w-60px">
                                    {{ $flight_details['flight']['trcs']['crew'] }}
                                </td>
                                <td class=" text-start ps-2 border-white">PANTRY</td>
                                <td class=" text-center border-0 w-60px">
                                    {{ $flight_details['flight']['trcs']['pantry'] }}
                                </td>
                                <td class=" text-start ps-2 border-white">Captain</td>
                                <td class=" text-center border-0 w-100 text-start ps-2 pt-1">
                                    {{ $flight_details['flight']['trcs']['captain'] }}
                                </td>
                                <td class=" text-start ps-2 border-white">UPLIFTED</td>
                                <td class=" text-center border-0 w-60px">
                                    {{ $flight_details['flight']['trcs']['uplifted'] }}
                                </td>
                            </tr>

                            <tr>

                                <td class=" text-start ps-2 border-white">DOW</td>
                                <td class=" text-center border-0 w-60px">
                                    {{ $flight_details['flight']['trcs']['dow'] }}
                                </td>
                                <td class=" text-start ps-2 border-white">DOI</td>
                                <td class=" text-center border-0 w-60px">
                                    {{ $flight_details['flight']['trcs']['doi_trc'] }}
                                </td>
                                <td class=" text-start ps-2 border-white">MTOW</td>
                                <td class=" text-center border-0 w-60px">
                                    {{ $flight_details['flight']['trcs']['mtow'] }}
                                </td>
                                <td class=" text-start ps-2 border-white">RTOW</td>
                                <td class=" text-center border-0 w-60px">
                                    {{ $flight_details['flight']['trcs']['rtow'] }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <table class="table table-striped-columns table-sm table-light table-bordered border-gray">
                        <thead>
                            <tr>
                                <th colspan="6" class="table-heading-conf border-bottom border-dark fw-bold">Fuel
                                    Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class=" text-start ps-2 border-white">TAXI+APU</td>
                                <td class=" text-center border-0 w-60px">
                                    {{ $flight_details['flight']['trcs']['taxi'] }}
                                </td>
                                <td class=" text-start ps-2 border-white">BLOCK</td>
                                <td class=" text-center border-0 w-60px">
                                    {{ $flight_details['flight']['trcs']['block'] }}
                                </td>
                                <td class=" text-start ps-2 border-white">TRIP</td>
                                <td class=" text-center border-0 w-60px">
                                    {{ $flight_details['flight']['trcs']['trip'] }}
                                </td>

                            </tr>
                            <tr>

                                <td class=" text-start ps-2 border-white">TAKE OFF</td>
                                <td class=" text-center border-0 w-60px">
                                    {{ $flight_details['flight']['trcs']['take_off'] }}
                                </td>
                                <td class=" text-start ps-2 border-white">ALTN</td>
                                <td class=" text-center border-0 w-60px">
                                    {{ $flight_details['flight']['trcs']['altn'] }}
                                </td>
                                <td class=" text-start ps-2 border-white">EET</td>
                                <td class=" text-center border-0 w-60px">
                                    {{ $flight_details['flight']['trcs']['eet'] }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex mt-n5">
                    <div class=" tabLowerTrc1 rounded w-100">
                        <div class="fs-7 border-bottom fw-bold ps-2 border-2">
                            TOTAL ONBOARD
                        </div>
                        <table class="w-100 border-0">
                            <tbody>
                                <tr>
                                    <td class="text-danger y-row fw-bold py-17 fs-2 border-0 w-100 px-5">
                                        123+4 INF + 1 J/S</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="d-flex flex-stack  m-2">
                <div class="d-flex table-responsive w-100">
                    <table class="w-100 table table-striped table-sm table-light table-bordered border-gray">
                        <thead>
                            <tr>
                                <th>DEST</th>
                                <th>POS</th>
                                <th>L/R</th>
                                <th>CONTENT</th>
                                <th>ULD ID</th>
                                <th>OWNER</th>
                                <th>PCS</th>
                                <th>WT</th>
                                <th>VR</th>
                                <th>NOTOC</th>
                                <th>DETAILS</th>
                            </tr>
                        </thead>
                        <tbody>


                            <tr>
                                <td class=" text-start ps-2 border-white">
                                    {{ $flight_details['flight']['trcs']['crew'] }}</td>
                                {{-- <td class=" text-center border-0 w-60px">{{$flight_details['flight']['trcs']['crew']}}</td> --}}
                                <td class=" text-center border-0 w-60px">
                                    {{ $flight_details['flight']['trcs']['pos_2'] }}</td>
                                <td class=" border-0  text-start ps-2 pt-1">
                                    {{ $flight_details['flight']['trcs']['lr'] }} </td>
                                <td class=" border-0  text-start ps-2 pt-1">
                                    {{ $flight_details['flight']['trcs']['content'] }} </td>
                                <td class=" border-0  text-start ps-2 pt-1">
                                    {{ $flight_details['flight']['trcs']['uld_id'] }} </td>
                                <td class=" border-0  text-start ps-2 pt-1">
                                    {{ $flight_details['flight']['trcs']['owner'] }} </td>
                                <td class=" border-0  text-start ps-2 pt-1">
                                    {{ $flight_details['flight']['trcs']['pcs'] }} </td>
                                <td class=" border-0  text-start ps-2 pt-1">
                                    {{ $flight_details['flight']['trcs']['wt'] }} </td>
                                <td class=" border-0  text-start ps-2 pt-1">
                                    {{ $flight_details['flight']['trcs']['vr'] }} </td>
                                <td class=" border-0  text-start ps-2 pt-1">
                                    {{ $flight_details['flight']['trcs']['noctoc'] }} </td>
                                <td class=" border-0  text-start ps-2 pt-1">
                                    {{ $flight_details['flight']['trcs']['details'] }} </td>
                                {{-- <td class=" border-0  text-start ps-2 pt-1"> NAAAME </td>
                                <td class=" border-0  text-start ps-2 pt-1"> NAAAME </td>
                                <td class=" border-0  text-start ps-2 pt-1"> NAAAME </td>
                                <td class=" border-0  text-start ps-2 pt-1"> NAAAME </td>
                                <td class=" border-0  text-start ps-2 pt-1"> NAAAME </td> --}}
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="upperCkin tab-pane" id="kt_tab_pane_2">
            <div class="d-flex flex-stack m-3">
                <div class="width100 align-items-center ms-2">
                    <div class="row">
                        <div class="col-lg-1 col-sm-6 px-1">
                            <label class="control-label">Flight No</label>
                            <div class="greysmallFeild text-start border-0 ps-2 width100 h-20px">
                                {{ $flight_details['flight']['flight_info'] }}
                            </div>
                        </div>
                        <div class="col-lg-1 col-sm-6 px-1">
                            <label class="control-label">Callsign</label>
                            <div class="greysmallFeild text-start border-0 ps-2 width100 h-20px"></div>
                        </div>
                        <div class="col-lg-2 col-sm-6 px-1">
                            <label class="control-label">Date</label>
                            <div class="greysmallFeild text-start border-0 ps-2">
                                {{ $flight_details['scheduled_departure_date'] ?? '' }}</div>
                        </div>
                        <div class="col-lg-1 col-sm-6 px-1">
                            <label class="control-label">A/C Type</label>
                            <div class="greysmallFeild text-start border-0 ps-2 width100 h-20px">
                                {{ $flight_details['aircraft']['aircraftType']['icao'] }}
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 px-1">
                            <label class="control-label">A/C REGN</label>
                            <div class="greysmallFeild text-start border-0 ps-2 width100 h-20px">
                                {{ $flight_details['aircraft']['aircraftType']['iata'] }}
                            </div>
                        </div>

                        <div class="col-lg-1 col-sm-6 px-1">
                            <label class="control-label">Gate</label>
                            <div class="greysmallFeild text-start border-0 ps-2 width69">
                                {{ $flight_details['flight']['gate'] }}</div>
                        </div>
                        <div class="col-lg-1 col-sm-6 px-0">
                            <label class="control-label">POS</label>
                            <div class="greysmallFeild text-start border-0 ps-2 width69">
                                {{ $flight_details['flight']['pos'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="tabLowerTrc1 p-1 rounded py-2 mt-5">
                    <div class="row w-100 ms-1 mt-2">
                        <div class="col d-flex p-0">
                            <label class="fs-8 fw-bold">CFG</label>
                            <div class=" d-flex">
                                <div class="fs-8 w-50px h-20px border-0 ms-1 ps-1">569</div>
                                <div class="fs-8 w-50px h-20px border-0 ms-1 ps-1">565</div>
                                <div class="fs-8 w-50px h-20px border-0 ms-1 ps-1">132</div>
                                <div class="fs-8 w-50px h-20px border-0 ms-1 ps-1">789</div>
                            </div>
                        </div>
                        <div class="col d-flex p-0">
                            <label class="fs-8 fw-bold">CKIN DESK No.</label>
                            <div class="input-field  checkinUpperField fs-8 h-20px border-0 ps-3 ms-2">
                                {{ $flight_details['flight']['ckin_desk_no'] }}</div>
                        </div>
                        <div class="col d-flex p-0">
                            <label class="fs-8 fw-bold">No OF CKIN DESK USED</label>
                            <div class="input-field fs-8 checkinUpperFieldsmall ps-3 h-20px">
                                {{ $flight_details['flight']['ckin_desk_used'] }}
                            </div>
                        </div>
                    </div>
                    <div class="row w-100 ms-1 mt-2">
                        <div class="col d-flex p-0">
                            <label class="fs-8 fw-bold">ALL MATERIAL SECURED AT CKIN</label>
                            <div class="input-field w-35px checkinUpperField fs-8 h-20px border-0 ps-2 ms-2">
                                {{ $flight_details['flight']['ckin_secured'] }}
                            </div>
                        </div>
                        <div class="col d-flex p-0">
                            <label class="fs-8 fw-bold">ALL MATERIAL SECURED AT GATE</label>
                            <div class="input-field w-35px checkinUpperField fs-8 h-20px border-0 ps-2 ms-2">
                                {{ $flight_details['flight']['secured_gate'] }}
                            </div>
                        </div>
                        <div class="col d-flex p-0">
                            <label class="fs-8 fw-bold">CKIN OPENED &nbsp; &nbsp; </label>
                            <div class="input-field  checkinUpperField fs-8 h-20px border-0 ps-3 ms-2">
                                {{ $flight_details['flight']['ckin_opened']['time'] }}</div>
                        </div>
                    </div>
                    <div class="row w-100 ms-1 mt-2">
                        <div class="col d-flex p-0">
                            <label class="fs-8 fw-bold">CKIN CLOSED</label>
                            <div class="input-field w-85px checkinUpperField fs-8 h-20px border-0 ps-3 ms-2">
                                {{ $flight_details['flight']['ckin_closed']['time'] }}
                            </div>
                        </div>
                        <div class="col d-flex p-0">
                            <label class="fs-8 fw-bold">BDG GATE OPENED</label>
                            <div class="input-field w-55px checkinUpperField fs-8 h-20px border-0 ps-3 ms-2">
                                {{ $flight_details['flight']['bdg_gate_opened']['time'] }}
                            </div>
                        </div>
                        <div class="col d-flex p-0">
                            <label class="fs-8 fw-bold">BDG STARTED</label>
                            <div class="input-field w-85px checkinUpperField fs-8 h-20px border-0 ps-3 ms-2">
                                {{ $flight_details['flight']['bdg_gate_started']['time'] }}
                            </div>
                        </div>
                        <div class="col d-flex p-0">
                            <label class="fs-8 fw-bold">BDG COMPLETED</label>
                            <div class="input-field ms-1 w-65px checkinUpperField fs-8 h-20px border-0 ps-3 ms-2">
                                {{ $flight_details['flight']['bdg_gate_completed']['time'] }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tabLowerTrc1 p-1 rounded py-2 mt-3">
                    <div class="row w-100 ms-1 mt-2">
                        <div class="col d-flex p-0">
                            <label class="fs-8 fw-bold">CKIN STAFF</label>
                            <div class="input-field width88 checkinUpperField fs-8 h-20px border-0 ps-4 ms-2">
                                {{ $flight_details['flight']['ckin_staff'] }}
                            </div>
                        </div>
                    </div>
                    <div class="row w-100 ms-1 mt-2">
                        <div class="col d-flex p-0">
                            <label class="fs-8 fw-bold">GATE STAFF</label>
                            <div class="input-field width88 checkinUpperField fs-8 h-20px border-0 ps-3 ms-2">
                                {{ $flight_details['flight']['gate_staff'] }}
                            </div>
                        </div>
                    </div>
                    <div class="row w-100 ms-1 mt-2">
                        <div class="col d-flex p-0">
                            <label class="fs-8 fw-bold w-75px">SPVR</label>
                            <div class="input-field width88 me-1 checkinUpperField fs-8 h-20px border-0 ps-3 ms-2">
                                {{ $flight_details['flight']['spvr'] }}
                            </div>
                        </div>
                        <div class="col d-flex p-0">
                            <label class="fs-8 fw-bold">SPVR RMKS</label>
                            <div class="input-field width76 checkinUpperField fs-8 h-20px border-0 ps-3 ms-2">
                                {{ $flight_details['flight']['spvr_remarks'] }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row w-100 ms-0 mt-3">
                    <div class="col-lg-4 col-sm-6 pe-2 ps-0">
                        <div class="upperckinTable tabLowerTrc1 rounded p-1">
                            <div class="fs-7 border-bottom fw-bold ps-2 border-2">
                                BOOKED PAX
                            </div>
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
                                            865
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            236
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            789
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            323
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            456
                                        </div>
                                    </td>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 pe-2 ps-0">
                        <div class="upperckinTable tabLowerTrc1 rounded p-1">
                            <div class="fs-7 border-bottom fw-bold ps-2 border-2">
                                ACTUAL PAX
                            </div>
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
                                            132
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            541
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            213
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            656
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            154
                                        </div>
                                    </td>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 p-0 pe-0 ">
                        <div class="upperckinTable tabLowerTrc1 rounded p-1">
                            <div class="fs-7 border-bottom fw-bold ps-2 border-2">
                                CATERING
                            </div>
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
                    <div class="col-lg-4 col-sm-6 pe-2 ps-0">
                        <div class="upperckinTable tabLowerTrc1 rounded">
                            <div class="fs-7 border-bottom fw-bold ps-2 border-2">
                                PAX TYPE
                            </div>
                            <table class="ms-5">
                                <thead>
                                    <th class="text-center p-0">A</th>
                                    <th class="text-center p-0">M</th>
                                    <th class="text-center p-0">F</th>
                                    <th class="text-center p-0">C</th>
                                    <th class="text-center p-0">I</th>
                                </thead>
                                <tbody>
                                    <td class="ps-3">
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            323
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            233
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            848
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            565
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            513
                                        </div>
                                    </td>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 pe-2 ps-0">
                        <div class="upperckinTable tabLowerTrc1 rounded">
                            <div class="fs-7 border-bottom fw-bold ps-2 border-2">
                                SEAT AREA
                            </div>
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
                                            328
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            232
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            452
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            401
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                            123
                                        </div>
                                    </td>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 pe-0 ps-0">
                        <div class="upperckinTable tabLowerTrc1 rounded">
                            <div class="fs-7 border-bottom fw-bold ps-2 border-2">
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
                                        </td>
                                        <td>
                                            <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                                236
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
                                        </td>
                                        <td>
                                            <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                                786
                                        </td>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row w-100 ms-0 mt-3">
                    <div class="col-lg-8 col-sm-6 pe-2 ps-0">
                        <div class="upperckinTable tabLowerTrc1 rounded">
                            <div class="fs-7 border-bottom fw-bold ps-2 border-2">
                                FLIGHT BRIEFING
                            </div>
                            <table class="width100 border-0">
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
                    <div class="col-lg-4 col-sm-6 pe-0 ps-0">
                        <div class=" tabLowerTrc1 rounded w-100 p-1">
                            <div class="fs-7  fw-bold">
                                TOTAL ONBOARD
                            </div>
                            <table class="w-100 border-0">
                                <tbody>
                                    <tr>
                                        <td class="text-danger y-row fw-bold py-19 fs-2 border-0 w-100">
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
                                {{ $flight_details['flight']['lofo'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="form-group mb-5 d-flex">
                            <label class=" h-20px text-start ps-2 w-100px">LOFO
                                RMKS</label>
                            <div class="greysmallFeild  w-100 border-0 ps-2 ms-3">
                                {{ $flight_details['flight']['lofo_remarks'] }}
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
                                {{ $flight_details['flight']['start_time'] }}</div>
                        </div>
                        <div class="form-group mb-2 d-flex ms-2">
                            <label class=" h-20px text-start ps-2 w-80px">END
                                TIME</label>
                            <div class="greysmallFeild  w-90px border-0 ps-2">
                                {{ $flight_details['flight']['end_time'] }}</div>
                        </div>
                    </div>
                    <div class="col d-flex pe-1">
                        <div class="form-group mb-2 d-flex">
                            <label class=" h-20px text-start ps-2 w-75px ">MHB
                                AHL </label>
                            <div class="greysmallFeild  w-45px me-3 border-0 ps-2">
                                {{ $flight_details['flight']['mhb_ahl'] }}</div>
                        </div>
                        <div class="form-group mb-2 d-flex">
                            <label class=" h-20px text-start ps-2 w-75px">OHD</label>
                            <div class="greysmallFeild  w-45px me-3 border-0 ps-2">
                                {{ $flight_details['flight']['ohd'] }}</div>
                        </div>
                        <div class="form-group mb-2 d-flex">
                            <label class=" h-20px text-start ps-2 w-75px">DPR</label>
                            <div class="greysmallFeild  w-45px me-3 border-0 ps-2">
                                {{ $flight_details['flight']['dpr'] }}</div>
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
                        <label class="user-label">message</label>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button class="  submitButton w-80px" data-bs-dismiss="modal" data-kt-element="send"
                        onclick="attach_send()">Attach</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="cateringModal" tabindex="-1" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Catering
                    </h5>

                    <button type="button" class="close w-40px rounded-circle deleteBtn" data-bs-dismiss="modal"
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
</div>
<script>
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
            success: function(response) {
                document.getElementById('chat_message').value = '';
                get_chat(flight_id);
            },
            error: function() {
                alert('An error occurred while sending chat.');
            },
        });
    }


    function attach_send() {

        var flight_id = document.getElementById('flight_id').value;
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
            success: function(response) {
                get_attach(flight_id);
            },
            error: function() {
                alert('An error occurred while sending chat.');
            },
        });
    }

    function get_attach(flight_id) {

        // var flight_id = document.getElementById('flight_id').value;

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


    function get_chat(flight_id) {

        var chat_message = document.getElementById('chat_message').value;
        // var flight_id = document.getElementById('flight_id').value;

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
                jQuery('.chat-body').html(response);
                setTimeout(function() {
                    var chatBody = jQuery('.chat-body');
                    chatBody.scrollTop(chatBody.prop('scrollHeight'));
                }, 100);
            },
            error: function() {
                console.log("error in getting chat");
            },
        });

    }

    function check_in_save() {
        var flight_id = document.getElementById('c_flight_id').value;
        var gate = document.getElementById('gate_c_in').value;
        var pos = document.getElementById('pos_c_in').value;
        var ckin_desk_no = document.getElementById('ckin_desk_no').value;
        if ($('#ckin_secured').is(':checked')) {
            var ckin_secured = "Yes";
        } else {
            var ckin_secured = null;
        }
        if ($('#secured_gate').is(':checked')) {
            var secured_gate = "Yes";
        } else {
            var secured_gate = null;
        }
        var ckin_desk_used = document.getElementById('ckin_desk_used').value;
        var ckin_opened = document.getElementById('ckin_opened').value;
        var ckin_closed = document.getElementById('ckin_closed').value;
        var bdg_gate_opened = document.getElementById('bdg_gate_opened').value;
        var bdg_gate_started = document.getElementById('bdg_gate_started').value;
        var bdg_gate_completed = document.getElementById('bdg_gate_completed').value;
        var ckin_staff = document.getElementById('ckin_staff').value;
        var gate_staff = document.getElementById('gate_staff').value;
        var spvr = document.getElementById('spvr_check').value;
        var flight_special = document.getElementById('flight_special').value;
        var flight_booking_status = document.getElementById('flight_booking_status').value;
        var flight_schedule_info = document.getElementById('flight_schedule_info').value;
        var flight_docs_check = document.getElementById('flight_docs_check').value;
        var flight_ramp = document.getElementById('flight_ramp').value;
        var flight_other = document.getElementById('flight_other').value;
        var spvr_remarks = document.getElementById('spvr_remarks').value;



        $.ajax({
            type: 'POST',
            url: 'flight-comm/check_in_save',
            data: {
                flight_id: flight_id,
                gate: gate,
                pos: pos,
                ckin_desk_no: ckin_desk_no,
                ckin_secured: ckin_secured,
                ckin_desk_used: ckin_desk_used,
                secured_gate: secured_gate,
                ckin_opened: ckin_opened,
                ckin_closed: ckin_closed,
                bdg_gate_opened: bdg_gate_opened,
                bdg_gate_started: bdg_gate_started,
                bdg_gate_completed: bdg_gate_completed,
                ckin_staff: ckin_staff,
                gate_staff: gate_staff,
                spvr: spvr,
                spvr_remarks: spvr_remarks,
                flight_other: flight_other,
                flight_ramp: flight_ramp,
                flight_docs_check: flight_docs_check,
                flight_schedule_info: flight_schedule_info,
                flight_booking_status: flight_booking_status,
                flight_special: flight_special
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log(response);
                get_chat(flight_id);
            },
            error: function() {
                alert('error occured .');
            },
        });
    }


    function ssr_save() {
        var flight_id = document.getElementById('c_flight_id').value;
        var ssr_name = document.getElementById('ssr_name').value;
        var umnr = document.getElementById('umnr').value;
        var vip = document.getElementById('vip').value;
        var maas = document.getElementById('maas').value;

        $.ajax({
            type: 'POST',
            url: 'flight-comm/ssr_save',
            data: {
                flight_id: flight_id,
                ssr_name: ssr_name,
                umnr: umnr,
                vip: vip,
                maas: maas,
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log(response);
                get_chat(flight_id);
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
            success: function(response) {
                console.log(response);
                get_chat(flight_id);
            },
            error: function() {
                alert('error occured .');
            },
        });
    }

    function dsr_save() {

        var flight_id = document.getElementById('c_flight_id').value;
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
            success: function(response) {
                console.log(response);
                get_chat(flight_id);
            },
            error: function() {
                alert('error occured .');
            },
        });
    }

    function fhr_save() {

        var flight_id = document.getElementById('c_flight_id').value;
        var missed_artsg = document.getElementById('missed_artsg').value;
        var delay_explanation = document.getElementById('delay_explanation').value;
        var checkin_issue = document.getElementById('checkin_issue').value;
        var ramp = document.getElementById('ramp').value;
        var safety = document.getElementById('safety').value;
        var other = document.getElementById('other').value;
        var invol_denied_boarding = document.getElementById('invol_denied_boarding').value;

        $.ajax({
            type: 'POST',
            url: 'flight-comm/fhr_save',
            data: {
                flight_id: flight_id,
                missed_artsg: missed_artsg,
                delay_explanation: delay_explanation,
                checkin_issue: checkin_issue,
                ramp: ramp,
                safety: safety,
                other: other,
                invol_denied_boarding: invol_denied_boarding
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log(response);
                get_chat(flight_id);
            },
            error: function() {
                alert('error occured .');
            },
        });
    }

    function occ_save() {

        var flight_id = document.getElementById('c_flight_id').value;
        var date = document.getElementById('date').value;
        var airline = document.getElementById('airline').value;
        var airport = document.getElementById('airport').value;
        var type_departure_arrival = document.getElementById('type_departure_arrival').value;
        var broadcast_message = document.getElementById('broadcast_message').value;

        $.ajax({
            type: 'POST',
            url: 'flight-comm/occ_save',
            data: {
                flight_id: flight_id,
                date: date,
                airline: airline,
                airport: airport,
                type_departure_arrival: type_departure_arrival,
                broadcast_message: broadcast_message,
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log(response);
                get_chat(flight_id);
            },
            error: function() {
                alert('error occured .');
            },
        });
    }

    function pts_save() {

        var flight_id = document.getElementById('c_flight_id').value;

        var utc_or_local = document.getElementById('utc_or_local').value;
        var jetway_steps = document.getElementById('jetway_steps').value;
        var jetway_on = document.getElementById('jetway_on').value;
        var back_steps_used = document.getElementById('back_steps_used').value;
        var first_pax_off = document.getElementById('first_pax_off').value;
        var last_pax_off = document.getElementById('last_pax_off').value;
        var clearners_on_board = document.getElementById('clearners_on_board').value;
        var clearners_off_board = document.getElementById('clearners_off_board').value;
        var fueling_start = document.getElementById('fueling_start').value;
        var fueling_completed = document.getElementById('fueling_completed').value;
        var gate_open = document.getElementById('gate_open').value;
        var crew_at_gate = document.getElementById('crew_at_gate').value;
        var boarding_start_time = document.getElementById('boarding_start_time').value;
        var pre_boarding_started = document.getElementById('pre_boarding_started').value;
        var first_pax_boarding_at_gate = document.getElementById('first_pax_boarding_at_gate').value;
        var last_pax_boarding_at_gate = document.getElementById('last_pax_boarding_at_gate').value;
        var first_pax_on_board = document.getElementById('first_pax_on_board').value;
        var last_pax_on_board = document.getElementById('last_pax_on_board').value;
        var accepted_pax = document.getElementById('accepted_pax').value;
        var first_bag_loaded = document.getElementById('first_bag_loaded').value;
        var last_bag_loaded = document.getElementById('last_bag_loaded').value;
        var gate_bags_collects_by_loading_team = document.getElementById('gate_bags_collects_by_loading_team').value;
        var bag_search_started = document.getElementById('bag_search_started').value;
        var bag_search_finished = document.getElementById('bag_search_finished').value;
        var loadsheet_on_board = document.getElementById('loadsheet_on_board').value;
        var all_doors_closed = document.getElementById('all_doors_closed').value;
        var jetway_steps_off = document.getElementById('jetway_steps_off').value;
        var tug_connected = document.getElementById('tug_connected').value;
        var final_walk_around = document.getElementById('final_walk_around').value;
        var pilot_headset = document.getElementById('pilot_headset').value;
        var ready_to_go = document.getElementById('ready_to_go').value;
        var pushback = document.getElementById('pushback').value;
        var cabin_bags_at_checkin = document.getElementById('cabin_bags_at_checkin').value;
        var cabin_bags_at_gate = document.getElementById('cabin_bags_at_gate').value;
        var all_doors_and_panels_are_closed = document.getElementById('all_doors_and_panels_are_closed').value;
        var ckin_open = document.getElementById('ckin_open').value;
        var ckin_closed = document.getElementById('ckin_closed_pts').value; //id changed for pts
        var mhb_ahl = document.getElementById('mhb_ahl_pts').value; //id changed for pts
        var mhb_ohd = document.getElementById('mhb_ohd_pts').value;
        var mhb_dhr = document.getElementById('mhb_dhr_pts').value;

        $.ajax({
            type: 'POST',
            url: 'flight-comm/pts_save',
            data: {
                flight_id: flight_id,
                utc_or_local: utc_or_local,
                jetway_steps: jetway_steps,
                jetway_on: jetway_on,
                back_steps_used: back_steps_used,
                first_pax_off: first_pax_off,
                last_pax_off: last_pax_off,
                clearners_on_board: clearners_on_board,
                clearners_off_board: clearners_off_board,
                fueling_start: fueling_start,
                fueling_completed: fueling_completed,
                gate_open: gate_open,
                crew_at_gate: crew_at_gate,
                boarding_start_time: boarding_start_time,
                pre_boarding_started: pre_boarding_started,
                first_pax_boarding_at_gate: first_pax_boarding_at_gate,
                last_pax_boarding_at_gate: last_pax_boarding_at_gate,
                first_pax_on_board: first_pax_on_board,
                last_pax_on_board: last_pax_on_board,
                accepted_pax: accepted_pax,
                first_bag_loaded: first_bag_loaded,
                last_bag_loaded: last_bag_loaded,
                gate_bags_collects_by_loading_team: gate_bags_collects_by_loading_team,
                bag_search_started: bag_search_started,
                bag_search_finished: bag_search_finished,
                loadsheet_on_board: loadsheet_on_board,
                all_doors_closed: all_doors_closed,
                jetway_steps_off: jetway_steps_off,
                tug_connected: tug_connected,
                final_walk_around: final_walk_around,
                pilot_headset: pilot_headset,
                ready_to_go: ready_to_go,
                pushback: pushback,
                cabin_bags_at_checkin: cabin_bags_at_checkin,
                cabin_bags_at_gate: cabin_bags_at_gate,
                all_doors_and_panels_are_closed: all_doors_and_panels_are_closed,
                ckin_open: ckin_open,
                ckin_closed: ckin_closed,
                mhb_ahl: mhb_ahl,
                mhb_ohd: mhb_ohd,
                mhb_dhr: mhb_dhr
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log(response);
                get_chat(flight_id);
            },
            error: function() {
                alert('Error occurred.');
            },
        });
    }

    function trc_save() {

        var flight_id = document.getElementById('c_flight_id').value;

        var name = document.getElementById('name').value;
        var gate_trc = document.getElementById('gate_trc').value;
        var pos_trc = document.getElementById('pos_trc').value;
        var remarks = document.getElementById('remarks').value;
        var crew = document.getElementById('crew').value;
        var pantry = document.getElementById('pantry').value;
        // var uplifted = document.getElementById('uplifted').value??"";
        var captain = document.getElementById('captain').value;
        var dow = document.getElementById('dow').value;
        var doi_trc = document.getElementById('doi_trc').value;
        var mtow = document.getElementById('mtow').value;
        var rtow = document.getElementById('rtow').value;
        var taxi = document.getElementById('taxi').value;
        var block = document.getElementById('block').value;
        var altn = document.getElementById('altn').value;
        var take_off = document.getElementById('take_off').value;
        var trip = document.getElementById('trip').value;
        var eet = document.getElementById('eet').value;

        var dest = document.getElementById('dest').value;
        var pos_2 = document.getElementById('pos_2').value;
        var lr = document.getElementById('lr').value;
        var content = document.getElementById('content').value;
        var uld_id = document.getElementById('uld_id').value;
        var owner = document.getElementById('owner').value;
        var pcs = document.getElementById('pcs').value;
        var wt = document.getElementById('wt').value;
        var vr = document.getElementById('vr').value;
        var noctoc = document.getElementById('noctoc').value;
        var details = document.getElementById('details').value;



        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: 'POST',
            url: 'flight-comm/trc_save',
            data: {
                flight_id: flight_id,
                name: name,
                remarks: remarks,
                crew: crew,
                pantry: pantry,
                // uplifted: uplifted,
                captain: captain,
                dow: dow,
                doi_trc: doi_trc,
                mtow: mtow,
                rtow: rtow,
                taxi: taxi,
                block: block,
                altn: altn,
                take_off: take_off,
                trip: trip,
                eet: eet,
                dest: dest,
                pos_2: pos_2,
                lr: lr,
                content: content,
                uld_id: uld_id,
                owner: owner,
                pcs: pcs,
                wt: wt,
                vr: vr,
                noctoc: noctoc,
                details: details,
                gate_trc: gate_trc,
                pos_trc: pos_trc,
            },
            success: function(response) {
                console.log(response);
                get_chat(flight_id);
            },
            error: function() {
                alert('Error occurred.');
            },
        });
    }

    $(".kt_datepicker_8").flatpickr({
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true,
    });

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
        $('.getTimeButton').click(function() {
            const utcTime = getCurrentUTCTime();
            let parentDiv = $(this).parent();
            parentDiv.find('.utcTimeInput').val(utcTime);
        });


        $("#toggleTabButton").click(function() {
            $("#toggleTab").slideToggle(1000);
        });
    });
</script>
