<div class="tab-pane fade bg-color-white editable_div active show" id="trc" role="tabpanel">

    <div class="row mt-1 px-3">
        <div class="col-lg-2 col-sm-6 px-2 ">
            <div class="table-heading-conf fw-semibold ps-2">
                Flight No.
            </div>
            <div class="d-flex">
                <div class="input-group">

                    <input type="text" name="text" autocomplete="off" class="input rounded fs-8 h-25px"
                        value="{{ $flight_details['flight']['flight_info'] }}" disabled>
                    {{--                    <select class="input rounded h-25px fs-8 ps-0" data-control="select2" data-close-on-select="false" --}}
                    {{--                        data-placeholder="Select Flight No" data-allow-clear="true" id="flight_number" --}}
                    {{--                        name="flight_number"> --}}

                    {{--                        @foreach ($flight_numbers as $flight) --}}
                    {{--                            @php --}}
                    {{--                                $airport_detail = $flight->departureAirport?->iata_code ?? null; --}}
                    {{--                                $airport_detail .= ' - ' . $flight->arrivalAirport?->iata_code ?? null; --}}
                    {{--                                // $flight_info = substr($flight->flight_info, 2); --}}
                    {{--                            @endphp --}}

                    {{--                            <option {{ $flight_details['flight']['flight_info'] == $flight->id ? 'selected' : '' }} --}}
                    {{--                                value="{{ $flight->id }}"> --}}
                    {{--                                {{ $flight_details['flight']['flight_info'] . ' ' . $airport_detail }} --}}
                    {{--                            </option> --}}
                    {{--                        @endforeach --}}
                    {{--                    </select> --}}
                </div>
            </div>
        </div>
        <div class="col px-2">
            <div class="table-heading-conf fw-semibold ps-2">
                Callsign
            </div>
            <div class="input-group">
                <input type="text" name="text" autocomplete="off" class="input rounded fs-8 h-25px"
                    value="{{ $flight_details['flight']['call_sign'] }}" disabled>
            </div>
        </div>
        <div class="col px-2">
            <div class="table-heading-conf fw-semibold ps-2">
                Date
            </div>
            <div class="input-group">
                <input type="text" name="text" autocomplete="off" class="input rounded fs-8 h-25px"
                    value='{{ $flight_details['scheduled_departure_date'] ?? '' }}' disabled>
            </div>
        </div>
        <div class="col px-2 ">
            <div class="table-heading-conf fw-semibold ps-2">
                A/C Type
            </div>
            <div class="d-flex">
                <div class="input-group">
                    <select class="input rounded h-25px fs-8" data-control="select2" data-close-on-select="false"
                        data-placeholder="Select A/C Type" data-allow-clear="true" name="aircraft_type_id"
                        id="aircraft_type_id_trc">
                        <option disabled selected>Select A/C Type</option>

                        @foreach ($aircraftTypes as $aircraftType)
                            <option {{ $aircraftType->id == $flight_details['aircraft_type_id'] ? 'selected' : '' }}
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
                    <select autocomplete="off" class="input rounded h-25px fs-8" name="aircraft_id"
                        id="aircraft_id_trc">
                        <option disabled selected>A/C REGN</option>

                        @foreach ($aircrafts as $aircraft)
                            <option {{ $aircraft->id == $flight_details['aircraft_id'] ? 'selected' : '' }}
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
                <input type="text" name="gate_trc" autocomplete="off" class="input rounded fs-8 h-25px"
                    id="gate_trc" value="{{ $flight_details['flight']['gate'] }}">
            </div>
        </div>
        <div class="col px-2">
            <div class="table-heading-conf fw-semibold ps-2">
                Stand
            </div>
            <div class="input-group">
                <input type="text" name="stand" autocomplete="off" class="input rounded fs-8 h-25px" id="stand_trc"
                    value="{{ $flight_details['flight']['pos'] }}">
            </div>
        </div>
        <div class="col ps-2 pe-0">
            <div class="table-heading-conf fw-semibold ps-2">
                Baggage Belt
            </div>
            <div class="input-group">
                <input type="text" name="baggage_belt_trc" autocomplete="off" class="input rounded fs-8 h-25px"
                    id="baggage_belt_trc" value="{{ $flight_details['flight']['baggage'] }}">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 col-sm-6 mt-3 ">
            <div class="tables-structure tabLowerTrc1 min-h-100px py-3 ms-2 me-0 pe-6">
                <div class="mt-n6 ps-1 fw-semibold ms-2 bg-white fs-8 w-50px"> TRC Info</div>
                <table class="tabLowerTrc2 float-start w-100 ms-3 mt-1">
                    <tbody>
                        <tr>
                            <td class=" border border-0 fs-9 text-end pe-1 w-55px">
                                TRC</td>
                            <td class="tabLowerTrc4trc">
                                <div class="input-group pe-2">
                                    <input type="text" name="name" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded" id="trc_name"
                                        value="{{ !empty($lastTrc) ? $lastTrc->name : '' }}">
                                    <label class="user-label">Name</label>
                                </div>
                            </td>
                            <td class="tabLowerTrc4trc">
                                <div class="input-group">
                                    <input type="text" name="mobile" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded" id="trc_mobile"
                                        value="{{ !empty($lastTrc) ? $lastTrc->mobile : '' }}">
                                    <label class="user-label">Moblie No</label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class=" border border-0 fs-9 text-end pe-1">
                                TRC RMKS</td>
                            <td class="tabLowerTrc4trc " colspan="2">
                                <textarea type="text" name="remarks" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded mt-2" rows="2" id="trc_remarks">{{ !empty($lastTrc) ? $lastTrc->remarks : '' }}</textarea>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6 mt-3 ">
            <div class="tables-structure tabLowerTrc1 min-h-100px py-3 ms-2 me-0">
                {{--                 <div class="mt-n6 ps-1 fw-semibold ms-2 bg-white fs-8 w-35px"> F.O.D</div> --}}
                <table class="tabLowerTrc2 float-start w-100 ms-3">
                    <tbody>
                        <tr>
                            <td class="fs-9 text-dark">
                                <label class="w-90px">TSAT</label>
                            </td>
                            <td class="border-0 text-center">
                                <input type="input" value="" name="tsat" autocomplete="off"
                                    class="kt_datepicker_8 border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-2 w-55px fs-8"
                                    id="tsat">
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-9 text-dark"><label class="w-90px">TOBT</label> </td>
                            <td class="border-0 text-center">
                                <input type="input" value="" name="tobt" autocomplete="off"
                                    class="kt_datepicker_8 border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-2 w-55px fs-8"
                                    id="tobt">
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-9 text-dark"><label class="w-90px">CTOT</label> </td>
                            <td class="border-0 text-center">
                                <input type="input" value="" name="ctot" autocomplete="off"
                                    class="kt_datepicker_8 border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-2 w-55px fs-8"
                                    id="ctot">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-8 col-sm-6">
            <div class="tables-structure tabLowerTrc1 min-h-95px ms-2 me-0">
                <div class="mt-n6 ps-1 fw-semibold ms-2 bg-white fs-8 w-55px">A/C Data</div>
                <table class="w-100 mb-0 mt-3">
                    <tbody>
                        <tr>
                            <td class="fs-9 text-dark text-end pe-1 ps-3 mb-5 w-65px">CREW</td>
                            <td class="border-0 ">
                                <input type="input"
                                    value="{{ !empty($flight_details['flight']['crew']) ? $flight_details['flight']['crew'] : '' }}"
                                    name="crew" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 my-2 fs-8 w-xxl-85px w-lg-75px w-45px"
                                    id="crew" oninput="formatNumber(this)">
                            </td>
                            <td class="fs-9 text-dark text-end pe-1 ps-3 mb-5">PANTRY</td>
                            <td class="border-0 ">
                                <input type="text" name="pantry" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 my-2 fs-8 w-xxl-85px w-lg-75px w-45px"
                                    value="{{ !empty($lastTrc) ? $lastTrc->pantry : '' }}" id="pantry"
                                    oninput="formatNumber(this)">
                            </td>
                            <td class="fs-9 text-dark text-end pe-1 ps-3 mb-5">CAPTAIN</td>
                            <td class="border-0 " colspan="3">
                                <input type="text" value="{{ !empty($lastTrc) ? $lastTrc->captain : '' }}"
                                    name="captain" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded  mb-1  fs-8"
                                    id="captain" oninput="formatNumber(this)">
                            </td>

                        </tr>

                        <tr>
                            <td class="fs-9 text-dark text-end pe-1 ps-3 mb-5">DOW</td>
                            <td class="border-0 ">
                                <input type="text" name="dow" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 my-2 fs-8 w-xxl-85px w-lg-75px w-45px"
                                    value="{{ !empty($lastTrc) ? $lastTrc->dow : '' }}" id="dow"
                                    oninput="formatNumber(this)">
                            </td>
                            <td class="fs-9 text-dark text-end pe-1 ps-3 mb-5">DOI</td>
                            <td class="border-0 ">
                                <input type="text" name="doi_trc" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 my-2 fs-8 w-xxl-85px w-lg-75px w-45px"
                                    value="{{ !empty($lastTrc) ? $lastTrc->doi_trc : '' }}" id="doi_trc"
                                    oninput="formatNumber(this)">
                            </td>
                            <td class="fs-9 text-dark text-end pe-1 ps-3 mb-5">MTOW</td>
                            <td class="border-0 ">
                                <input type="text" name="mtow" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 my-2 fs-8 w-xxl-85px w-lg-75px w-45px"
                                    value="{{ !empty($lastTrc) ? $lastTrc->mtow : '' }}" id="mtow"
                                    oninput="formatNumber(this)">
                            </td>
                            <td class="fs-9 text-dark text-end pe-1 ps-3 mb-5">RTOW</td>
                            <td class="border-0 text-end">
                                <input type="text" name="rtow" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 my-2 fs-8 w-xxl-85px w-lg-75px w-45px"
                                    value="{{ !empty($lastTrc) ? $lastTrc->rtow : '' }}" id="rtow"
                                    oninput="formatNumber(this)">
                            </td>

                        </tr>

                    </tbody>
                </table>
            </div>
            <div class="tables-structure tabLowerTrc1 min-h-95px ms-2 me-0 mt-lg-7 mt-3">
                <div class="mt-n6 ps-1 fw-semibold ms-2 bg-white fs-8 w-55px">Fuel Data</div>
                <table class="w-100 mb-0 mt-3">
                    <tbody>
                        <tr>
                            <td class="fs-9 text-dark text-end pe-1 ps-3 mb-5 text-nowrap w-65px">TAXI+APU </td>
                            <td class="border-0 ">
                                <input type="text" name="taxi" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 my-2 fs-8 w-xxl-85px w-lg-75px w-45px"
                                    value="{{ !empty($lastTrc) ? $lastTrc->taxi : '' }}" id="taxi"
                                    oninput="formatNumber(this)">
                            </td>
                            <td class="fs-9 text-dark text-end pe-1 ps-3 mb-5 text-nowrap">BLOCK FUEL</td>
                            <td class="border-0">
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
                                        $block = '';
                                    }
                                @endphp
                                <input type="text" name="block" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 my-2 fs-8 w-xxl-85px w-lg-75px w-45px"
                                    value="{{ !empty($lastTrc) ? $lastTrc->block : '' }}" id="block"
                                    oninput="formatNumber(this)">
                            </td>
                            <td class="fs-9 text-dark text-end pe-1 ps-3 mb-5">TRIP</td>
                            <td class="border-0 ">
                                <input type="text" name="trip" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 my-2 fs-8 w-xxl-85px w-lg-75px w-45px"
                                    value="{{ !empty($lastTrc) ? $lastTrc->trip : '' }}" id="trip"
                                    oninput="formatNumber(this)">
                            </td>
                            <td class="fs-9 text-dark text-end pe-1 ps-3 mb-5">E.E.T</td>
                            <td class="border-0 text-end">
                                <input type="text" name="eet" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 my-2 fs-8 w-xxl-85px w-lg-75px w-45px"
                                    value="{{ !empty($lastTrc) ? $lastTrc->eet : '' }}" id="eet"
                                    oninput="formatNumber(this)">
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-9 text-dark text-end pe-1 ps-3 mb-5 text-nowrap ">TAKE OFF </td>
                            <td class="border-0 ">
                                <input type="text" name="tof_fuel" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 my-2 fs-8 w-xxl-85px w-lg-75px w-45px"
                                    value="{{ !empty($lastTrc) ? $lastTrc->take_off : '' }}" id="tof_fuel"
                                    oninput="formatNumber(this)">
                            </td>
                            <td class="fs-9 text-dark text-end pe-1 ps-3 mb-5">UPLIFTED</td>
                            <td class="border-0 ">
                                <input type="text" name="uplifted" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 my-2 fs-8 w-xxl-85px w-lg-75px w-45px"
                                    value="{{ !empty($flight_details['flight']['trcs']['uplifted']) ? $flight_details['flight']['trcs']['uplifted'] : '' }} "
                                    id="uplifted" oninput="formatNumber(this)">
                            </td>
                            <td class="fs-9 text-dark text-end pe-1 ps-3 mb-5">ALTN</td>
                            <td class="border-0 ">
                                <input type="text" name="altn" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 my-2 fs-8 w-xxl-85px w-lg-75px w-45px"
                                    value="{{ !empty($lastTrc) ? $lastTrc->altn : '' }}" id="altn"
                                    oninput="formatNumber(this)">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6">
            <div class="tables-structure tabLowerTrc1 min-h-100px ms-2 me-0">
                <div class="mt-n6 ps-1 fw-semibold ms-2 bg-white fs-8 w-35px"> F.O.D</div>
                <table class="tabLowerTrc2 float-start w-100 ms-3">
                    <tbody>
                        <tr>
                            <td class="fs-9 text-dark"><label class="w-90px">Before Arrival</label></td>
                            <td class="border-0 text-center">
                                <input type="input" value="{{ !empty($lastTrc) ? $lastTrc->before_arrival : '' }}"
                                    name="before_arrival" autocomplete="off"
                                    class="kt_datepicker_8 border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-2 w-55px fs-8"
                                    id="before_arrival">
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-9 text-dark"><label class="w-90px">Before Departure</label></td>
                            <td class="border-0 text-center">
                                <input type="text" name="before_departure" autocomplete="off"
                                    class="kt_datepicker_8 border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-2 w-55px fs-8"
                                    value="{{ !empty($lastTrc) ? $lastTrc->before_departure : '' }}"
                                    id="before_departure">
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-9 text-dark"><label class="w-90px">After Departure</label></td>
                            <td class="border-0 text-center">
                                <input type="text" name="after_departure" autocomplete="off"
                                    class="kt_datepicker_8 border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-2 w-55px fs-8"
                                    value="{{ !empty($lastTrc) ? $lastTrc->after_departure : '' }}"
                                    id="after_departure">
                            </td>

                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="tables-structure tabLowerTrc1 min-h-100px ms-2 me-0 mt-lg-7 mt-3">
                <div class="mt-n6 ps-1 fw-semibold ms-2 bg-white fs-8 w-80px">Total Onboard</div>
                <table class="w-100 border-0">
                    <tbody>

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
                                    $total_value_inf += is_numeric($item['pax_inf_actual'])
                                        ? $item['pax_inf_actual']
                                        : 0;
                                }
                            }
                            $total_value_inf += is_numeric($flight_details['flight']['pax_inf_actual'])
                                ? $flight_details['flight']['pax_inf_actual']
                                : 0;

                            $total_value_jmp = 0;
                            if (
                                !empty($flight_details['flight']['sector_ldm']) &&
                                $flight_details['flight']['sector_ldm'] != '-'
                            ) {
                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                    $total_value_jmp += is_numeric($item['pax_jmp_actual'])
                                        ? $item['pax_jmp_actual']
                                        : 0;
                                }
                            }
                            $total_value_jmp += is_numeric($flight_details['flight']['pax_jmp_actual'])
                                ? $flight_details['flight']['pax_jmp_actual']
                                : 0;
                        @endphp
                        <tr>
                            <td class="d-flex pt-6 fs-3 fw-bolder text-danger">
                                @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                    PAX &nbsp; &nbsp;:
                                    {{ $flight_details['flight']['pax_mvt_total'] }} +
                                    {{ $total_value_inf }} INF +
                                    {{ $total_value_jmp }} JMP
                                @else
                                    @if ($total_value == 0 and $total_value_inf == 0)
                                    @else
                                        PAX &nbsp; &nbsp;:
                                        {{ $total_value }}
                                        @if ($total_value_inf > 0)
                                            + {{ $total_value_inf }} INF
                                        @else
                                        @endif
                                        @if ($total_value_jmp > 0)
                                            + {{ $total_value_jmp }} JMP
                                        @else
                                        @endif
                                    @endif
                                @endif
                            </td>
                            <td class="d-flex pt-2 fs-3 fw-bolder text-danger">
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


    <div class="row mt-8 ps-5">

        <div class="col px-1">
            <div class="input-group">
                <input type="text" name="text" autocomplete="off" class="input rounded" id="dest">
                <label class="user-label">DEST</label>
            </div>
        </div>
        <div class="col px-1">
            <div class="input-group">
                <select type="text" name="text" autocomplete="off" class="input rounded" id="pos_2">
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
                <select type="text" name="text" autocomplete="off" class="input rounded" id="lr">
                    <option>L</option>
                    <option>R</option>
                </select>
                <label class="user-label">L/R</label>
            </div>
        </div>
        <div class="col px-1">
            <div class="input-group">
                <select type="text" name="text" autocomplete="off" class="input rounded" id="content">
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
                <select type="text" name="text" autocomplete="off" class="input rounded" id="uld_id">
                    <option></option>
                </select>
                <label class="user-label">ULD ID</label>
            </div>
        </div>
        <div class="col px-1">
            <div class="input-group">
                <input type="text" name="text" autocomplete="off" class="input rounded" id="owner">
                <label class="user-label">OWNER</label>
            </div>
        </div>
        <div class="col px-1">
            <div class="input-group">
                <input type="text" name="text" autocomplete="off" class="input rounded" id="pcs">
                <label class="user-label">PCS</label>
            </div>
        </div>
        <div class="col px-1">
            <div class="input-group">
                <input type="text" name="text" autocomplete="off" class="input rounded" id="wt">
                <label class="user-label">WT</label>
            </div>
        </div>
        <div class="col px-1">
            <div class="input-group">
                <select type="text" name="text" autocomplete="off" class="input rounded" id="vr">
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
                <input type="text" name="text" autocomplete="off" class="input rounded" id="noctoc">
                <label class="user-label">NOTOC</label>
            </div>
        </div>
        <div class="col px-1">
            <div class="input-group">
                <input type="text" name="text" autocomplete="off" class="input rounded" id="details">
                <label class="user-label">DETAILS</label>
            </div>
        </div>
        <div class="col px-1">
            <button class="button ps-1 pe-0 border-0 bg-transparent">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
            <button class="button border-0 bg-transparent px-0">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </button>
        </div>
    </div>


    <div class="d-flex flex-stackmb-2 mt-5">

        <div class="d-flex">
            <div class="row ps-3">
                <div class="col-md-5 pe-0">
                    <label class="control-label w-125px">Remove
                        Position:</label>
                </div>
                <div class="col-md-6 ps-0 d-flex">
                    <input type="text" name="text" autocomplete="off" class="input rounded h-25px">
                    <button class="button ms-1 border-0 bg-transparent">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                            <path
                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                stroke-width="1.5"></path>
                            <path d="M8 12H16" stroke-width="1.5"></path>
                            <path d="M12 16V8" stroke-width="1.5"></path>
                        </svg>
                    </button>
                    <button class="button border-0 bg-transparent px-0">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @can('TRC Edit')
        <div class="d-flex justify-content-end">
            <button class="submitButton saveChangesBtn submitButton-green w-100px me-0 float-end"
                onclick="trc_save()">Save
                Changes</button>
        </div>
    @endcan
</div>
