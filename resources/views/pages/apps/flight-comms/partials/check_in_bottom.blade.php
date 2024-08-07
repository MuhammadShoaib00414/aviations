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
                            class="input rounded fs-8 h-25px" id="gate_c_in"
                            value="{{ $flight_details['flight']['gate'] }}">
                    </div>
                </div>

                <div class="col px-2">
                    <div class="table-heading-conf fw-semibold ps-2">
                        Stand
                    </div>
                    <div class="input-group">
                        <input required="" type="text" name="stand" autocomplete="off"
                            class="input rounded fs-8 h-25px" id="stand_ci" value="{{ $flight_details['flight']['stand'] }}">
                    </div>
                </div>

                <div class="col px-2">
                    <div class="table-heading-conf fw-semibold ps-2">
                        Baggage Belt
                    </div>
                    <div class="input-group">
                        <input required="" type="text" name="baggage_belt" id="baggage_belt_ci" autocomplete="off" class="input rounded fs-8 h-25px" value="{{ $flight_details['flight']['baggage_belt'] }}">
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
                                id="cfg_capacity_a_ci">
                        </td>

                        @if ($flight_details['flight']['capacity_j'] == null)
                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ $flight_details['flight']['capacity_c'] }}"
                                    id="cfg_capacity_c_ci">
                            </td>
                        @else
                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8" value="{{ $flight_details['flight']['capacity_j'] }}"
                                    id="cfg_capacity_j_ci">
                            </td>
                        @endif

                        @if ($flight_details['flight']['capacity_s'] == null)
                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ $flight_details['flight']['capacity_w'] }}"
                                    id="cfg_capacity_w_ci">
                            </td>
                        @else
                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ $flight_details['flight']['capacity_s'] }}"
                                    id="cfg_capacity_s_ci">
                            </td>
                        @endif


                        @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ $flight_details['flight']['capacity_y'] }}"
                                    id="cfg_capacity_y_ci">
                            </td>
                        @else
                            @if ($flight_details['flight']['capacity_m'] == null)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['flight']['capacity_y'] }}"
                                        id="cfg_capacity_y_ci">
                                </td>
                            @else
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['flight']['capacity_m'] }}"
                                        id="cfg_capacity_m_ci">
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
        <div class="col px-0 mt-3">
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
        <div class="col px-0 mt-3">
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
        <div class="col px-0 mt-3">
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
                                    id="bdg_gate_closed">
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
        <div class="col pe-0 mt-3">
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
        <div class="col-12 pe-0 mt-3">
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
        <div class="col-12 pe-0 mt-3">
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
        <div class="col-12 pe-0 mt-3">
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
                            <th colspan="7" class="table-heading-conf border-bottom py-0 border-dark fw-semibold ">Booked Pax</th>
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
