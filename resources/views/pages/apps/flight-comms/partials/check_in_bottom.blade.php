<div class="tab-pane fade bg-color-white editable_div " id="chkin" role="tabpanel">
    <div class="row mt-1 px-2">
        <div class="col-lg-2 col-sm-6 px-2 ">
            <div class="table-heading-conf fw-semibold ps-2">
                Flight No.
            </div>
            <div class="d-flex">
                <div class="input-group">
                    <select class="input rounded h-25px fs-8 ps-0" data-control="select2" data-close-on-select="false"
                        data-placeholder="Select Flight No" data-allow-clear="true" id="flight_number"
                        name="flight_number">

                        @foreach ($flight_numbers as $flight)
                            @php
                                $airport_detail = $flight->departureAirport?->iata_code ?? null;
                                $airport_detail .= ' - ' . $flight->arrivalAirport?->iata_code ?? null;
                                // $flight_info = substr($flight->flight_info, 2);
                            @endphp

                            <option {{ $flight_details['flight']['flight_info'] == $flight->id ? 'selected' : '' }}
                                value="{{ $flight->id }}">
                                {{ $flight_details['flight']['flight_info'] . ' ' . $airport_detail }}
                            </option>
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
                <input type="text" name="text" autocomplete="off" class="input rounded fs-8 h-25px"
                    value="{{ $flight_details['flight']['call_sign'] }}">
            </div>
        </div>
        <div class="col px-2">
            <div class="table-heading-conf fw-semibold ps-2">
                Date
            </div>
            <div class="input-group">
                <input type="text" name="text" autocomplete="off" class="input rounded fs-8 h-25px"
                    value='{{ $flight_details['scheduled_departure_date'] ?? '' }}'>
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
        <div class="col px-2">
            <div class="table-heading-conf fw-semibold ps-2">
                Baggage Belt
            </div>
            <div class="input-group">
                <input type="text" name="baggage_belt_trc" autocomplete="off" class="input rounded fs-8 h-25px"
                    id="baggage_belt_trc" value="{{ $flight_details['flight']['baggage'] }}">
            </div>
        </div>
    </div>
    <div class="card px-2 py-3 mt-4 w-100">
        <div class="row">
            <div class="col-12">
                <div class="fs-6 fw-bold text-decoration-underline px-1">
                    STAFF INFO
                </div>
            </div>
            <div class="col-12 mt-3">
                <table class="w-100">
                    <tbody>
                        <tr>
                            <td>
                                <div class="input-group">
                                    @php
                                        $selectedStaffIds = $lastCkin
                                            ? json_decode($lastCkin->ckin_staff, true) ?? []
                                            : [];
                                    @endphp
                                    {{--                                    <input type="text" name="text" autocomplete="off" --}}
                                    {{--                                        class="input rounded mb-1" id="ckin_staff"> --}}
                                    {{--                                    <label class="user-label">CKIN STAFF</label> --}}

                                    <select class="input rounded mb-1 multiselect" id="ckin_staff" name="ckin_staff[]"
                                        multiple>
                                        @foreach ($staffs as $staff)
                                            <option value="{{ $staff->id }}"
                                                {{ in_array($staff->id, $selectedStaffIds) ? 'selected' : '' }}>
                                                {{ $staff->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-12 mt-3">
                <table class="w-100">
                    <tbody>
                        <tr>
                            <td>
                                <div class="input-group">
                                    @php
                                        $selectedStaffIds = $lastCkin
                                            ? json_decode($lastCkin->gate_staff, true) ?? []
                                            : [];
                                    @endphp

                                    {{--                                    <label class="user-label">GATE STAFF</label> --}}

                                    <select class="input rounded mb-1 multiselect" id="gate_staff" name="gate_staff[]"
                                        multiple>
                                        @foreach ($staffs as $staff)
                                            <option value="{{ $staff->id }}"
                                                {{ in_array($staff->id, $selectedStaffIds) ? 'selected' : '' }}>
                                                {{ $staff->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-12 mt-3">
                <table class="w-100">
                    <tbody>
                        <tr>
                            <td>
                                <div class="input-group">
                                    @php
                                        $selectedStaffIds = $lastCkin ? json_decode($lastCkin->spvr, true) ?? [] : [];
                                    @endphp
                                    {{--                                    <label class="user-label">SPVR</label> --}}

                                    <select class="input rounded mb-1 multiselect" id="spvr" name="spvr[]"
                                        multiple>
                                        @foreach ($staffs as $staff)
                                            <option value="{{ $staff->id }}"
                                                {{ in_array($staff->id, $selectedStaffIds) ? 'selected' : '' }}>
                                                {{ $staff->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-12 mt-3">
                <table class="w-100">
                    <tbody>
                        <tr>
                            <td>
                                <div class="input-group mb-2">
                                    <textarea type="text" name="spvr_remarks" autocomplete="off" class="input rounded" rows="2"
                                        id="spvr_remarks">{{ !empty($lastCkin) ? $lastCkin->spvr_remark : '' }}</textarea>
                                    <label class="user-label">SPVR RMKS</label>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="card p-2 mt-4 w-100">
        <table class="w-100">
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
                                <input type="checkbox" name="radios15_1" class="mt-1" data-bs-toggle="modal"
                                    data-bs-target="#cateringModal" />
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
                    <td class="pt-4 border border-0 d-flex">
                        <div class="input-group mb-2">
                            <textarea type="text" name="flight_special" autocomplete="off" class="input rounded" id="flight_special"
                                rows="2">{{ $flight_details['flight']['flight_special'] }}</textarea>
                            <label class="user-label">SPECIALS</label>
                        </div>
                    </td>
                </tr>
                <tr class="border border-0">
                    <td class="pt-2 border border-0 d-flex">
                        <div class="input-group mb-2">
                            <textarea type="text" name="flight_booking_status" autocomplete="off" class="input rounded"
                                id="flight_booking_status" rows="2">{{ $flight_details['flight']['flight_booking_status'] }}</textarea>
                            <label class="user-label">BOOKING STATUS</label>
                        </div>
                    </td>
                </tr>
                <tr class="border border-0">
                    <td class="pt-2 border border-0 d-flex">
                        <div class="input-group mb-2">
                            <textarea type="text" name="flight_schedule_info" autocomplete="off" class="input rounded"
                                id="flight_schedule_info" rows="2">{{ $flight_details['flight']['flight_schedule_info'] }}</textarea>
                            <label class="user-label">SCHEDULE INFO</label>
                        </div>
                    </td>
                </tr>
                <tr class="border border-0">
                    <td class="pt-2 border border-0 d-flex">
                        <div class="input-group mb-2">
                            <textarea type="text" name="flight_docs_check" autocomplete="off" class="input rounded" id="flight_docs_check"
                                rows="2">{{ $flight_details['flight']['flight_docs_check'] }}</textarea>
                            <label class="user-label">DOCS CHECK</label>
                        </div>
                    </td>
                </tr>
                <tr class="border border-0">
                    <td class="pt-2 border border-0 d-flex">
                        <div class="input-group mb-2">
                            <textarea type="text" name="flight_ramp" autocomplete="off" class="input rounded" id="flight_ramp"
                                rows="2">{{ $flight_details['flight']['flight_ramp'] }}</textarea>
                            <label class="user-label">RAMP (SPECIAL)</label>
                        </div>
                    </td>
                </tr>
                <tr class="border border-0">
                    <td class="pt-2 border border-0 d-flex">
                        <div class="input-group mb-2">
                            <textarea type="text" name="flight_other" autocomplete="off" class="input rounded" id="flight_other"
                                rows="2">{{ $flight_details['flight']['flight_other'] }}</textarea>
                            <label class="user-label">OTHERS</label>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="card p-2 mt-4 w-100">
        <div class="row justify-content-between">
            <div class="col-lg-5 col-sm-12">
                <div class="fs-6 fw-bold text-decoration-underline px-1">
                    CONFIGURATION
                </div>
                <table class="inline-table border-0 w-100">
                    <thead>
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
                        @php
                            $aircraft = App\Models\Admin\Aircraft::where(
                                'id',
                                $flight_details['aircraft']['id'],
                            )->first();
                        @endphp

                        @if (!empty($aircraft))
                            <tr class="h-30px">
                                <td class=" text-dark fs-8">CAP</td>
                                @if ($flight_details['flight']['capacity_f'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="config_a" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $aircraft->config_a }}" id="aircraft_config_a">
                                    </td>
                                @else
                                    <td class="border-0 text-center">
                                        <input type="text" name="config_a" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="" disabled>
                                    </td>
                                @endif


                                @if ($flight_details['flight']['capacity_j'] != null || $flight_details['flight']['capacity_c'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="config_c" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $aircraft->config_c }}" id="aircraft_config_c">
                                    </td>
                                @else
                                    <td class="border-0 text-center">
                                        <input type="text" name="config_c" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="" disabled>
                                    </td>
                                @endif


                                @if ($flight_details['flight']['capacity_s'] != null || $flight_details['flight']['capacity_w'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="config_w" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $aircraft->config_w }}" id="aircraft_config_w">
                                    </td>
                                @else
                                    <td class="border-0 text-center">
                                        <input type="text" name="config_w" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="" disabled>
                                    </td>
                                @endif



                                @if (
                                    $flight_details['flight']['capacity_m'] != null ||
                                        $flight_details['flight']['capacity_y'] != null ||
                                        $flight_details['airline']['flag_mvt_ldm'] == 1)

                                    @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                        <td class="border-0 text-center">
                                            <input type="text" name="config_y" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ $aircraft->config_y }}" id="aircraft_config_y1">
                                        </td>
                                    @else
                                        <td class="border-0 text-center">
                                            <input type="text" name="config_y" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ $aircraft->config_y }}" id="aircraft_config_y2">
                                        </td>
                                    @endif
                                @else
                                    <td class="border-0 text-center">
                                        <input type="text" name="config_y" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="" disabled>
                                    </td>
                                @endif
                            </tr>
                        @endif
                        <tr>
                            <td class=" text-dark fs-8">CFG</td>
                            <td class="border-0 text-center">
                                @if ($flight_details['flight']['capacity_f'] != null)
                                    <input type="text" name="cfg_capacity_a" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['flight']['capacity_f'] }}" id="cfg_capacity_a_ci">
                                @else
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        disabled>
                                @endif
                            </td>

                            @if ($flight_details['flight']['capacity_j'] == null)
                                @if ($flight_details['flight']['capacity_c'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="cfg_capacity_c" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $flight_details['flight']['capacity_c'] }}"
                                            id="cfg_capacity_c_ci">
                                    </td>
                                @else
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            disabled>
                                    </td>
                                @endif
                            @else
                                @if ($flight_details['flight']['capacity_j'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="cfg_capacity_j" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $flight_details['flight']['capacity_j'] }}"
                                            id="cfg_capacity_j_ci">
                                    </td>
                                @else
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            disabled>
                                    </td>
                                @endif
                            @endif

                            @if ($flight_details['flight']['capacity_s'] == null)
                                @if ($flight_details['flight']['capacity_w'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="cfg_capacity_w" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $flight_details['flight']['capacity_w'] }}"
                                            id="cfg_capacity_w_ci">
                                    </td>
                                @else
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            disabled>
                                    </td>
                                @endif
                            @else
                                @if ($flight_details['flight']['capacity_s'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="cfg_capacity_s" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $flight_details['flight']['capacity_s'] }}"
                                            id="cfg_capacity_s_ci">
                                    </td>
                                @else
                                    <td>
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            disabled>
                                    </td>
                                @endif

                            @endif

                            @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                @if ($flight_details['flight']['capacity_y'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="cfg_capacity_y" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $flight_details['flight']['capacity_y'] }}"
                                            id="cfg_capacity_y_ci">
                                    </td>
                                @else
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            disabled>
                                    </td>
                                @endif
                            @else
                                @if ($flight_details['flight']['capacity_m'] == null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="cfg_capacity_y" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $flight_details['flight']['capacity_y'] }}"
                                            id="cfg_capacity_y_ci">
                                    </td>
                                @else
                                    @if ($flight_details['flight']['capacity_m'] != null)
                                        <td class="border-0 text-center">
                                            <input type="text" name="cfg_capacity_m" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ $flight_details['flight']['capacity_m'] }}"
                                                id="cfg_capacity_m_ci">
                                        </td>
                                    @else
                                        <td class="border-0 text-center">
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                disabled>
                                        </td>
                                    @endif
                                @endif
                            @endif
                        </tr>
                    </tbody>
                </table>

            </div>
            <div class="col-lg-6 col-sm-12 pe-2">
                {{-- <div class="row me-0">
                    <div class="col mt-2">
                        <div class="table-heading-conf fw-semibold ps-2">
                            Gate
                        </div>
                        <div class="input-group">
                            <input type="text" name="gate" autocomplete="off"
                                class="input rounded fs-8 h-25px" id="gate_c_in"
                                value="{{ $flight_details['flight']['gate'] }}">
                        </div>
                    </div>
                    <div class="col mt-2">
                        <div class="table-heading-conf fw-semibold ps-2">
                            Stand
                        </div>
                        <div class="input-group">
                            <input type="text" name="stand_ci" autocomplete="off"
                                class="input rounded fs-8 h-25px" id="stand_ci"
                                value="{{ $flight_details['flight']['pos'] }}">
                        </div>
                    </div>
                    <div class="col mt-2">
                        <div class="table-heading-conf fw-semibold ps-2">
                            Baggage Belt
                        </div>
                        <div class="input-group">
                            <input type="text" name="baggage_belt_ci" id="baggage_belt_ci" autocomplete="off"
                                class="input rounded fs-8 h-25px" value="{{ $flight_details['flight']['baggage'] }}">
                        </div>
                    </div>
                </div> --}}
                <div class="table-responsive payloadTableMain">
                    <table class=" inline-table mt-4 w-100">
                        <tbody>
                            <tr>
                                <th></th>
                            </tr>
                        </tbody>
                        <thead>
                            <tr>
                                <th colspan="2"
                                    class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">
                                    BAGGAGE AT CKIN
                                </th>
                                <th colspan="2"
                                    class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">
                                    BAGGAGE AT GATE
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="fw-normal">
                                <td class="text-center fs-8 border-0">PCS</td>
                                <td class="text-center fs-8 border-0">WT</td>
                                <td class="text-center fs-8 border-0 ps-5">PCS</td>
                                <td class="text-center fs-8 border-0">WT</td>
                        </tbody>
                        <tbody>
                            <tr class="h-30px">

                                <td class="text-center">
                                    <input type="number"
                                        value="{{ !empty($lastCkin) ? $lastCkin->baggage_ckin_pcs : '' }}"
                                        autocomplete="off" name="baggage_ckin_pcs" id="baggage_ckin_pcs"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-65px w-xxl-70px fs-8">
                                </td>
                                <td class="text-center">
                                    <input type="number"
                                        value="{{ !empty($lastCkin) ? $lastCkin->baggage_ckin_wt : '' }}"
                                        autocomplete="off" name="baggage_ckin_wt" id="baggage_ckin_wt"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-65px w-xxl-70px fs-8">
                                </td>
                                <td class="ps-5 text-center">
                                    <input type="text"
                                        value="{{ !empty($lastCkin) ? $lastCkin->baggage_gate_pcs : '' }}"
                                        autocomplete="off" name="baggage_gate_pcs" id="baggage_gate_pcs"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-65px w-xxl-70px fs-8">
                                </td>
                                <td class="text-center">
                                    <input type="text"
                                        value="{{ !empty($lastCkin) ? $lastCkin->baggage_gate_wt : '' }}"
                                        autocomplete="off" name="baggage_gate_wt" id="baggage_gate_wt"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-65px w-xxl-70px fs-8">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="row justify-content-between">
            <div class="col-lg-5 col-sm-12">
                <div class=" mt-2 mx-0 h-175px">
                    {{-- Booked Pax --}}
                    <table class=" inline-table h-175px w-100">
                        <thead>
                            <tr>
                                <th colspan="7"
                                    class="table-heading-conf border-bottom py-0 border-dark fw-semibold ">
                                    Booked Pax
                                </th>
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
                                @php
                                    $booked_pax_row1_total = 0;
                                @endphp
                                <td class="fs-9 text-dark text-nowrap">
                                    {{ $flight_details['departure_airport']['iata_code'] }}
                                    -{{ $flight_details['arrival_airport']['iata_code'] }}
                                </td>
                                @if ($flight_details['flight']['capacity_f'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="pax_a_booked" autocomplete="off"
                                            class="bookpax-input book-a-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            placeholder="-" value="{{ $flight_details['flight']['pax_a_booked'] }}"
                                            id="pax_a_booked">
                                        @php
                                            $booked_pax_row1_total += is_numeric(
                                                $flight_details['flight']['pax_a_booked'],
                                            )
                                                ? $flight_details['flight']['pax_a_booked']
                                                : 0;
                                        @endphp
                                    </td>
                                @else
                                    <td class="border-0 text-center">
                                        <input type="text" name="pax_a_booked" autocomplete="off"
                                            class="bookpax-input book-a-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            placeholder="-" disabled>

                                    </td>
                                @endif


                                <td class="border-0 text-center">
                                    <input type="text" name="pax_c_booked" autocomplete="off"
                                        class="bookpax-input book-b-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        placeholder="-" value="{{ $flight_details['flight']['pax_c_booked'] }}"
                                        id="pax_c_booked">
                                    @php
                                        $booked_pax_row1_total += is_numeric($flight_details['flight']['pax_c_booked'])
                                            ? $flight_details['flight']['pax_c_booked']
                                            : 0;
                                    @endphp
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="pax_w_booked" autocomplete="off"
                                        class="bookpax-input book-c-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        placeholder="-" value="{{ $flight_details['flight']['pax_w_booked'] }}"
                                        id="pax_w_booked">
                                    @php
                                        $booked_pax_row1_total += is_numeric($flight_details['flight']['pax_w_booked'])
                                            ? $flight_details['flight']['pax_w_booked']
                                            : 0;
                                    @endphp
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="pax_y_booked" autocomplete="off"
                                        class="bookpax-input book-d-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        placeholder="-" value="{{ $flight_details['flight']['pax_y_booked'] }}"
                                        id="pax_y_booked">

                                    @php
                                        $booked_pax_row1_total += is_numeric($flight_details['flight']['pax_y_booked'])
                                            ? $flight_details['flight']['pax_y_booked']
                                            : 0;
                                    @endphp
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off" id="bookpax_total"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        placeholder="-" value="{{ $booked_pax_row1_total }}">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="pax_inf_booked" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        placeholder="-" value="{{ $flight_details['flight']['pax_inf_booked'] }}"
                                        id="pax_inf_booked">
                                </td>
                            </tr>
                            <tr>
                                @php
                                    $booked_pax_row2_total = 0;
                                @endphp
                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="fs-9 text-dark text-nowrap">
                                            {{ $flight_details['departure_airport']['iata_code'] }}
                                            -{{ $item->arrivalAirport->iata_code }}
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center"></td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="pax_a_booked_sector"
                                                value="{{ $item->pax_a_booked }}" autocomplete="off"
                                                class="book-a-pax border  border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                id="pax_a_booked_sector">
                                        </td>
                                        @php
                                            $booked_pax_row2_total += is_numeric($item->pax_a_booked)
                                                ? $item->pax_a_booked
                                                : 0;
                                        @endphp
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
                                            <input type="text" name="pax_c_booked_sector"
                                                value="{{ $item->pax_c_booked }}" autocomplete="off"
                                                class="book-b-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                id="pax_c_booked_sector">
                                        </td>
                                        @php
                                            $booked_pax_row2_total += is_numeric($item->pax_c_booked)
                                                ? $item->pax_c_booked
                                                : 0;
                                        @endphp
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
                                            <input type="text" name="pax_w_booked_sector"
                                                value="{{ $item->pax_w_booked }}" autocomplete="off"
                                                class="book-c-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                id="pax_w_booked_sector">
                                        </td>

                                        @php
                                            $booked_pax_row2_total += is_numeric($item->pax_w_booked)
                                                ? $item->pax_w_booked
                                                : 0;
                                        @endphp
                                    @endforeach
                                @else
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="book-d-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                            disabled value='-'>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="pax_y_booked_sector"
                                                value="{{ $item->pax_y_booked }}" autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                id="pax_y_booked_sector">
                                        </td>

                                        @php
                                            $booked_pax_row2_total += is_numeric($item->pax_y_booked)
                                                ? $item->pax_y_booked
                                                : 0;
                                        @endphp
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
                                                value="{{ $booked_pax_row2_total }}" autocomplete="off"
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
                                            <input type="text" name="pax_inf_booked_sector"
                                                value="{{ $item->pax_inf_booked }}" autocomplete="off"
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
                                @php
                                    $booked_pax_final_total = 0;
                                @endphp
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
                                    $total_value += is_numeric($flight_details['flight']['pax_a_booked'])
                                        ? $flight_details['flight']['pax_a_booked']
                                        : 0;

                                    $booked_pax_final_total += $total_value;
                                @endphp
                                <td class="border-0 text-center">
                                    <input type="text" name="text" placeholder="-" id="bookpaxatotal"
                                        value="{{ $total_value == 0 ? '' : $total_value }}" autocomplete="off"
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
                                        $total_value += is_numeric($flight_details['flight']['pax_c_booked'])
                                            ? $flight_details['flight']['pax_c_booked']
                                            : 0;
                                        $booked_pax_final_total += $total_value;
                                    @endphp
                                    <input type="text" name="text" placeholder="-" id="bookpaxbtotal"
                                        value="{{ $total_value == 0 ? '' : $total_value }}" autocomplete="off"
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
                                        $total_value += is_numeric($flight_details['flight']['pax_w_booked'])
                                            ? $flight_details['flight']['pax_w_booked']
                                            : 0;

                                        $booked_pax_final_total += $total_value;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off" id="bookpaxctotal"
                                        value="{{ $total_value == 0 ? '' : $total_value }}" placeholder="-"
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
                                        $total_value += is_numeric($flight_details['flight']['pax_y_booked'])
                                            ? $flight_details['flight']['pax_y_booked']
                                            : 0;

                                        $booked_pax_final_total += $total_value;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off" id="bookpaxdtotal"
                                        value="{{ $total_value == 0 ? '' : $total_value }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        placeholder="-">
                                </td>
                                <td class="border-0 text-center">

                                    <input type="text" name="text" autocomplete="off" id="all_book_pax_total"
                                        value="{{ $booked_pax_final_total == 0 ? '' : $booked_pax_final_total }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        placeholder="-">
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
                                        $total_value += is_numeric($flight_details['flight']['pax_inf_booked'])
                                            ? $flight_details['flight']['pax_inf_booked']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $total_value == 0 ? '' : $total_value }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        placeholder="-">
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

            {{-- Actual Pax --}}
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
                                <td class="border-0">JMP</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="h-30px">
                                <td class="fs-9 text-dark text-nowrap ">
                                    {{ $flight_details['departure_airport']['iata_code'] }}
                                    -{{ $flight_details['arrival_airport']['iata_code'] }}
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="pax_a_actual"
                                        value="{{ $flight_details['flight']['pax_a_actual'] }}" autocomplete="off"
                                        class="actual-pax-input actual-a-pax  border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        id="pax_a_actual" placeholder="-">
                                </td>
                                <td class="border-0 text-center">

                                    <input type="text" name="pax_c_actual"
                                        value="{{ $flight_details['flight']['pax_c_actual'] }}" autocomplete="off"
                                        class="actual-pax-input actual-b-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        id="pax_c_actual" placeholder="-">

                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="pax_w_actual"
                                        value="{{ $flight_details['flight']['pax_w_actual'] }}" autocomplete="off"
                                        class="actual-pax-input actual-c-pax  border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        id="pax_w_actual" placeholder="-">
                                </td>
                                <td class="border-0 text-center">

                                    @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                        <input type="text" name="pax_y_actual"
                                            value="{{ $flight_details['flight']['pax_mvt_total'] }}"
                                            autocomplete="off"
                                            class="actual-pax-input actual-d-pax border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            id="pax_y_actual" placeholder="-">
                                    @else
                                        <input type="text" name="pax_y_actual"
                                            value="{{ $flight_details['flight']['pax_y_actual'] }}"
                                            autocomplete="off"
                                            class="actual-pax-input actual-d-pax border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            id="pax_y_actual" placeholder="-">
                                    @endif
                                </td>
                                <td class="border-0 text-center">
                                    <?php
                                    $actual_pax_row1_total = 0;

                                    $actual_pax_row1_total += $flight_details['flight']['pax_a_actual'] != '' && $flight_details['flight']['pax_a_actual'] != '-' ? $flight_details['flight']['pax_a_actual'] : 0;

                                    $actual_pax_row1_total += $flight_details['flight']['pax_c_actual'] != '' && $flight_details['flight']['pax_c_actual'] != '-' ? $flight_details['flight']['pax_c_actual'] : 0;

                                    $actual_pax_row1_total += $flight_details['flight']['pax_w_actual'] != '' && $flight_details['flight']['pax_w_actual'] != '-' ? $flight_details['flight']['pax_w_actual'] : 0;

                                    if ($flight_details['airline']['flag_mvt_ldm'] == 1) {
                                        $actual_pax_row1_total += $flight_details['flight']['pax_mvt_total'] != '' && $flight_details['flight']['pax_mvt_total'] != '-' ? $flight_details['flight']['pax_mvt_total'] : 0;
                                    } else {
                                        $actual_pax_row1_total += $flight_details['flight']['pax_y_actual'] != '' && $flight_details['flight']['pax_y_actual'] != '-' ? $flight_details['flight']['pax_y_actual'] : 0;
                                    }
                                    ?>
                                    <input type="text" name="text" value="{{ $actual_pax_row1_total }}"
                                        autocomplete="off" id="actualpax_total"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="pax_inf_actual"
                                        value="{{ $flight_details['flight']['pax_inf_actual'] }}" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                        id="pax_inf_actual" placeholder="-">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="pax_jmp_actual"
                                        value="{{ $flight_details['flight']['pax_jmp_actual'] }}" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                        id="pax_jmp_actual" placeholder="-">
                                </td>
                            </tr>
                            <tr class="h-30px">
                                @php
                                    $actual_pax_row2_total = 0;
                                @endphp
                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="fs-9 text-dark text-nowrap ">
                                            {{ $flight_details['departure_airport']['iata_code'] }}
                                            -{{ $item->arrivalAirport->iata_code }}
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center"></td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            @php
                                                $actual_pax_row2_total += is_numeric($item->pax_a_actual)
                                                    ? $item->pax_a_actual
                                                    : 0;
                                            @endphp
                                            <input type="text" name="pax_a_actual_sector"
                                                value="{{ $item->pax_a_actual }}" autocomplete="off"
                                                class="actual-a-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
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
                                            @php
                                                $actual_pax_row2_total += is_numeric($item->pax_c_actual)
                                                    ? $item->pax_c_actual
                                                    : 0;
                                            @endphp
                                            <input type="text" name="pax_c_actual_sector"
                                                value="{{ $item->pax_c_actual }}" autocomplete="off"
                                                class="actual-b-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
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
                                            @php
                                                $actual_pax_row2_total += is_numeric($item->pax_w_actual)
                                                    ? $item->pax_w_actual
                                                    : 0;
                                            @endphp
                                            <input type="text" name="pax_w_actual_sector"
                                                value="{{ $item->pax_w_actual }}" autocomplete="off"
                                                class="actual-c-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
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
                                            @php
                                                $actual_pax_row2_total += is_numeric($item->pax_y_actual)
                                                    ? $item->pax_y_actual
                                                    : 0;
                                            @endphp
                                            <input type="text" name="pax_y_actual_sector"
                                                value="{{ $item->pax_y_actual }}" autocomplete="off"
                                                class="actual-d-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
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
                                            <input type="text" name="text"
                                                value="{{ $actual_pax_row2_total > 0 ? $actual_pax_row2_total : '-' }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            value="{{ $actual_pax_row2_total > 0 ? $actual_pax_row2_total : '-' }}"
                                            disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="pax_inf_actual_sector"
                                                value="{{ $item->pax_inf_actual }}" autocomplete="off"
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
                                            <input type="text" name="text" value="" autocomplete="off"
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
                                @php
                                    $actual_pax_row3_total = 0;
                                @endphp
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
                                    $total_value += is_numeric($flight_details['flight']['pax_a_actual'])
                                        ? $flight_details['flight']['pax_a_actual']
                                        : 0;

                                    $actual_pax_row3_total += $total_value;
                                @endphp
                                <td class="border-0 text-center">
                                    <input type="text" name="text" id="actualpaxatotal"
                                        value="{{ $total_value == 0 ? '-' : $total_value }}" autocomplete="off"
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
                                        $total_value += is_numeric($flight_details['flight']['pax_c_actual'])
                                            ? $flight_details['flight']['pax_c_actual']
                                            : 0;

                                        $actual_pax_row3_total += $total_value;
                                    @endphp
                                    <input type="text" name="text" id="actualpaxbtotal"
                                        value="{{ $total_value == 0 ? '-' : $total_value }}" autocomplete="off"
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
                                        $total_value += is_numeric($flight_details['flight']['pax_w_actual'])
                                            ? $flight_details['flight']['pax_w_actual']
                                            : 0;

                                        $actual_pax_row3_total += $total_value;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off" id="actualpaxctotal"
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
                                        $total_value += is_numeric($flight_details['flight']['pax_y_actual'])
                                            ? $flight_details['flight']['pax_y_actual']
                                            : 0;

                                        $actual_pax_row3_total += $total_value;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off" id="actualpaxdtotal"
                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $actual_pax_row3_total }}" id="all_actual_pax_total"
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
                                        $total_value += is_numeric($flight_details['flight']['pax_inf_actual'])
                                            ? floatval($flight_details['flight']['pax_inf_actual'])
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>

                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off" value=" "
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                            </tr>
                            <tr class="h-30px">
                                @php
                                    $actual_pax_row4_total = 0;
                                @endphp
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
                                        $total_value += is_numeric($flight_details['flight']['pax_a_actual'])
                                            ? floatval($flight_details['flight']['pax_a_actual']) // Cast the value to a float
                                            : 0;
                                    @endphp

                                    @php
                                        $result = intval($flight_details['flight']['capacity_f']) - $total_value;
                                        $actual_pax_row4_total += $result;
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
                                        $total_value += is_numeric($flight_details['flight']['pax_c_actual'])
                                            ? $flight_details['flight']['pax_c_actual']
                                            : 0;
                                    @endphp
                                    @if ($flight_details['flight']['capacity_j'] == null)
                                        @php
                                            $result = intval($flight_details['flight']['capacity_c']) - $total_value;
                                            $actual_pax_row4_total += $result;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            @php
$result = intval($flight_details['flight']['capacity_c']) - $total_value; @endphp
                                            value="{{ $result == 0 ? '-' : $result }}">
                                    @else
                                        @php
                                            $result = intval($flight_details['flight']['capacity_j']) - $total_value;
                                            $actual_pax_row4_total += $result;
                                        @endphp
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
                                        $total_value += is_numeric($flight_details['flight']['pax_w_actual'])
                                            ? $flight_details['flight']['pax_w_actual']
                                            : 0;
                                    @endphp
                                    @if ($flight_details['flight']['capacity_s'] == null)
                                        @php
                                            $result = intval($flight_details['flight']['capacity_w']) - $total_value;
                                            $actual_pax_row4_total += $result;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            @php
$result = intval($flight_details['flight']['capacity_w']) - $total_value; @endphp
                                            value="{{ $result == 0 ? '-' : $result }}">
                                    @else
                                        @php
                                            $result = intval($flight_details['flight']['capacity_s']) - $total_value;
                                            $actual_pax_row4_total += $result;
                                        @endphp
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
                                        $total_value += is_numeric($flight_details['flight']['pax_y_actual'])
                                            ? $flight_details['flight']['pax_y_actual']
                                            : 0;
                                    @endphp

                                    @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                        @php
                                            $actual_pax_row4_total +=
                                                intval($flight_details['flight']['capacity_y']) - $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ intval($flight_details['flight']['capacity_y']) - $total_value }}">
                                    @elseif($flight_details['flight']['capacity_m'] == null)
                                        @php
                                            $actual_pax_row4_total +=
                                                intval($flight_details['flight']['capacity_y']) - $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ intval($flight_details['flight']['capacity_y']) - $total_value }}">
                                    @else
                                        @php
                                            $actual_pax_row4_total +=
                                                intval($flight_details['flight']['capacity_m']) - $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ intval($flight_details['flight']['capacity_m']) - $total_value }}">
                                    @endif
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $actual_pax_row4_total }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off" value=" "
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off" value=" "
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>

    <div class="card p-2 mt-4 w-100">
        <div class="row">
            <div class="col-12 mb-2">
                <div class="fs-6 fw-bold text-decoration-underline px-1">
                    CKIN INFO
                </div>
            </div>
            <div class="col-lg-2 col-sm-6">
                <div class="input-group mt-1">
                    <input type="text" name="ckin_desk_no" class="input rounded mb-1" placeholder="Ctr"
                        id="ckin_desk_no" value="{{ !empty($lastCkin) ? $lastCkin->desk_no : '' }}">
                    <label class="user-label fs-9">CKIN DESKS NO.</label>
                </div>
                <div class="input-group mt-4">
                    <input type="text" name="ckin_desk_used" class="input rounded mb-1" placeholder="How many?"
                        id="ckin_desk_used" value="{{ !empty($lastCkin) ? $lastCkin->desk_used : '' }}">
                    <label class="user-label fs-9 text-nowrap">No OF CKIN DESKS USED</label>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="mt-2 d-flex fs-9">
                    <p class="mb-0">ALL MATERIAL SECURED AT CKIN</p>
                    <input class="h-15px w-15px ms-2" type="checkbox" name="ckin_secured" id="ckin_secured"
                        {{ isset($lastCkin) && $lastCkin->secured_at_ckin == 'yes' ? 'checked' : '' }}>
                </div>
                <div class="mt-8 d-flex fs-9">
                    <p class="mb-0">ALL MATERIAL SECURED AT GATE</p>
                    <input class="h-15px w-15px ms-2" type="checkbox" name="secured_gate" id="secured_gate"
                        {{ isset($lastCkin) && $lastCkin->secured_at_gate == 'yes' ? 'checked' : '' }}>
                </div>
            </div>
            <div class="col-lg-7 col-sm-12 pe-0">
                <div class="row w-100">
                    <div class="col-lg-4 col-sm-6 pe-0 ps-1">
                        <table class="w-100">
                            <tbody>
                                <tr>
                                    <td class="w-100px text-end pe-2" style="font-size:0.7rem">
                                        CKIN OPENED
                                    </td>
                                    <td>
                                        <div class=" d-flex">
                                            <input type="text" id="ckin_opened" name="ckin_opened"
                                                autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-65px w-50px"
                                                value="{{ !empty($lastCkin) ? $lastCkin->ckin_opened : '' }}">
                                            <a
                                                class="darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-6 h-6 h-20px ">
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
                    <div class="col-lg-4 col-sm-6 pe-0 ps-1">
                        <table class="w-100">
                            <tbody>
                                <tr>
                                    <td class="w-125px text-end pe-2" style="font-size:0.7rem">
                                        CKIN CLOSED
                                    </td>
                                    <td>
                                        <div class=" d-flex">
                                            <input type="text" id="ckin_closed" name="ckin_closed"
                                                autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-65px w-50px"
                                                value="{{ !empty($lastCkin) ? $lastCkin->ckin_closed : '' }}">
                                            <a
                                                class=" darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-6 h-6 h-20px ">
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
                    <div class="col-lg-4 col-sm-6 pe-0 ps-1">
                        <table class="w-100">
                            <tbody>
                                <tr>
                                    <td class="w-125px text-end pe-2" style="font-size:0.7rem">
                                        BDG GATE OPENED
                                    </td>
                                    <td>
                                        <div class=" d-flex">
                                            <input type="text" id="bdg_gate_opened" name="bdg_gate_opened"
                                                autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-65px w-50px"
                                                value="{{ !empty($lastCkin) ? $lastCkin->gate_opened : '' }}">
                                            <a
                                                class=" darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-6 h-6 h-20px ">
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
                <div class="row w-100">
                    <div class="col-lg-4 col-sm-6 mt-4 pe-0 ps-1">
                        <table class="w-100">
                            <tbody>
                                <tr>
                                    <td class="w-100px text-end pe-2" style="font-size:0.7rem">
                                        BOARDING STARTED
                                    </td>
                                    <td>
                                        <div class=" d-flex">
                                            <input type="text" id="bdg_gate_started" name="bdg_gate_started"
                                                autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-65px w-50px"
                                                value="{{ !empty($lastCkin) ? $lastCkin->bdg_started : '' }}">
                                            <a
                                                class=" darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-6 h-6 h-20px ">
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
                    <div class="col-lg-4 col-sm-6 mt-4 pe-0 ps-1">
                        <table class="w-100">
                            <tbody>
                                <tr>
                                    <td class="w-125px text-end pe-2" style="font-size:0.7rem">
                                        BOARDING COMPLETE
                                    </td>
                                    <td>
                                        <div class=" d-flex">
                                            <input type="text" id="bdg_gate_completed" name="bdg_gate_completed"
                                                autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-65px w-50px"
                                                value="{{ !empty($lastCkin) ? $lastCkin->bdg_completed : '' }}">
                                            <a
                                                class=" darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-6 h-6 h-20px ">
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
                    <div class="col-lg-4 col-sm-6 mt-4 pe-0 ps-1">
                        <table class="w-100">
                            <tbody>
                                <tr>
                                    <td class="w-125px text-end pe-2" style="font-size:0.7rem">
                                        BDG GATE CLOSED
                                    </td>
                                    <td>
                                        <div class=" d-flex">
                                            <input type="text" name="bdg_gate_closed" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-65px w-50px"
                                                id="bdg_gate_closed"
                                                value="{{ !empty($lastCkin) ? $lastCkin->gate_closed : '' }}">
                                            <a
                                                class=" darkBlueBtn w-35px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-6 h-6 h-20px ">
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
            </div>

        </div>
    </div>




                        <td class="border-0 text-center">
                            <input type="text" name="pax_c_booked" autocomplete="off"
                                   class="bookpax-input book-b-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                   placeholder="-" value="{{ $flight_details['flight']['pax_c_booked'] }}"
                                   id="pax_c_booked">
                            @php
                                $booked_pax_row1_total += is_numeric($flight_details['flight']['pax_c_booked'])
                                    ? $flight_details['flight']['pax_c_booked']
                                    : 0;
                            @endphp
                        </td>
                        <td class="border-0 text-center">
                            <input type="text" name="pax_w_booked" autocomplete="off"
                                   class="bookpax-input book-c-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                   placeholder="-" value="{{ $flight_details['flight']['pax_w_booked'] }}"
                                   id="pax_w_booked">
                            @php
                                $booked_pax_row1_total += is_numeric($flight_details['flight']['pax_w_booked'])
                                    ? $flight_details['flight']['pax_w_booked']
                                    : 0;
                            @endphp
                        </td>
                        <td class="border-0 text-center">
                            <input type="text" name="pax_y_booked" autocomplete="off"
                                   class="bookpax-input book-d-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                   placeholder="-" value="{{ $flight_details['flight']['pax_y_booked'] }}"
                                   id="pax_y_booked">

                            @php
                                $booked_pax_row1_total += is_numeric($flight_details['flight']['pax_y_booked'])
                                    ? $flight_details['flight']['pax_y_booked']
                                    : 0;
                            @endphp
                        </td>
                        <td class="border-0 text-center">
                            <input type="text" name="text" autocomplete="off" id="bookpax_total"
                                   class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                   placeholder="-" value="{{ $booked_pax_row1_total }}">
                        </td>
                        <td class="border-0 text-center">
                            <input type="text" name="pax_inf_booked" autocomplete="off"
                                   class="booked-inf border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                   placeholder="-" value="{{ $flight_details['flight']['pax_inf_booked'] }}"
                                   id="pax_inf_booked">
                        </td>
                    </tr>
                    <tr>
                        @php
                            $booked_pax_row2_total = 0;
                        @endphp
                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="fs-9 text-dark text-nowrap">
                                    {{ $flight_details['departure_airport']['iata_code'] }}
                                    -{{ $item->arrivalAirport->iata_code }}
                                </td>
                            @endforeach
                        @else
                            <td class="fs-9 text-dark text-nowrap text-center"></td>
                        @endif

                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="border-0 text-center">
                                    <input type="text" name="pax_a_booked_sector"
                                           value="{{ $item->pax_a_booked }}" autocomplete="off"
                                           class="book-a-pax border  border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                           id="pax_a_booked_sector">
                                </td>
                                @php
                                    $booked_pax_row2_total += is_numeric($item->pax_a_booked)
                                        ? $item->pax_a_booked
                                        : 0;
                                @endphp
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
                                    <input type="text" name="pax_c_booked_sector"
                                           value="{{ $item->pax_c_booked }}" autocomplete="off"
                                           class="book-b-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                           id="pax_c_booked_sector">
                                </td>
                                @php
                                    $booked_pax_row2_total += is_numeric($item->pax_c_booked)
                                        ? $item->pax_c_booked
                                        : 0;
                                @endphp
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
                                    <input type="text" name="pax_w_booked_sector"
                                           value="{{ $item->pax_w_booked }}" autocomplete="off"
                                           class="book-c-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                           id="pax_w_booked_sector">
                                </td>

                                @php
                                    $booked_pax_row2_total += is_numeric($item->pax_w_booked)
                                        ? $item->pax_w_booked
                                        : 0;
                                @endphp
                            @endforeach
                        @else
                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                       class="book-d-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                       disabled value='-'>
                            </td>
                        @endif

                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="border-0 text-center">
                                    <input type="text" name="pax_y_booked_sector"
                                           value="{{ $item->pax_y_booked }}" autocomplete="off"
                                           class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                           id="pax_y_booked_sector">
                                </td>

                                @php
                                    $booked_pax_row2_total += is_numeric($item->pax_y_booked)
                                        ? $item->pax_y_booked
                                        : 0;
                                @endphp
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
                                    <input type="text" name="text" value="{{ $booked_pax_row2_total }}"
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
                                    <input type="text" name="pax_inf_booked_sector"
                                           value="{{ $item->pax_inf_booked }}" autocomplete="off"
                                           class="bookINFTotal border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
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
                        @php
                            $booked_pax_final_total = 0;
                        @endphp
                        <td class="fs-9 text-dark text-nowrap">Total</td>
                        @php
                            $total_value = 0;
                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                    $total_value += is_numeric($item['pax_a_booked']) ? $item['pax_a_booked'] : 0;
                                }
                            }
                            $total_value += is_numeric($flight_details['flight']['pax_a_booked'])
                                ? $flight_details['flight']['pax_a_booked']
                                : 0;

                            $booked_pax_final_total += $total_value;
                        @endphp
                        <td class="border-0 text-center">
                            <input type="text" name="text" placeholder="-" id="bookpaxatotal"
                                   value="{{ $total_value == 0 ? '' : $total_value }}" autocomplete="off"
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
                                $total_value += is_numeric($flight_details['flight']['pax_c_booked'])
                                    ? $flight_details['flight']['pax_c_booked']
                                    : 0;
                                $booked_pax_final_total += $total_value;
                            @endphp
                            <input type="text" name="text" placeholder="-" id="bookpaxbtotal"
                                   value="{{ $total_value == 0 ? '' : $total_value }}" autocomplete="off"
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
                                $total_value += is_numeric($flight_details['flight']['pax_w_booked'])
                                    ? $flight_details['flight']['pax_w_booked']
                                    : 0;

                                $booked_pax_final_total += $total_value;
                            @endphp
                            <input type="text" name="text" autocomplete="off" id="bookpaxctotal"
                                   value="{{ $total_value == 0 ? '' : $total_value }}" placeholder="-"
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
                                $total_value += is_numeric($flight_details['flight']['pax_y_booked'])
                                    ? $flight_details['flight']['pax_y_booked']
                                    : 0;

                                $booked_pax_final_total += $total_value;
                            @endphp
                            <input type="text" name="text" autocomplete="off" id="bookpaxdtotal"
                                   value="{{ $total_value == 0 ? '' : $total_value }}"
                                   class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                   placeholder="-">
                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off" id="all_book_pax_total"
                                   value="{{ $booked_pax_final_total == 0 ? '' : $booked_pax_final_total }}"
                                   class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                   placeholder="-">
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
                                $total_value += is_numeric($flight_details['flight']['pax_inf_booked'])
                                    ? $flight_details['flight']['pax_inf_booked']
                                    : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                   value="{{ $total_value == 0 ? '' : $total_value }}" id="bookedINFTotal"
                                   class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                   placeholder="-">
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

        {{-- Actual Pax --}}
        <div class="col-lg-6 col-sm-12">
            <div class="table-responsive payloadTableMain">
                <table class=" inline-table w-100 h-175px mt-2">
                    <thead>
                    <tr>
                        <th colspan="8" class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                            Actual Pax
                        </th>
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
                        <td class="border-0">JMP</td>
                    </tr>
                    </thead>
                    <tbody>
                    <tr class="h-30px">
                        <td class="fs-9 text-dark text-nowrap ">
                            {{ $flight_details['departure_airport']['iata_code'] }}
                            -{{ $flight_details['arrival_airport']['iata_code'] }}
                        </td>
                        <td class="border-0 text-center">
                            <input type="text" name="pax_a_actual"
                                   value="{{ $flight_details['flight']['pax_a_actual'] }}" autocomplete="off"
                                   class="actual-pax-input actual-a-pax  border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                   id="pax_a_actual" placeholder="-">
                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="pax_c_actual"
                                   value="{{ $flight_details['flight']['pax_c_actual'] }}" autocomplete="off"
                                   class="actual-pax-input actual-b-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                   id="pax_c_actual" placeholder="-">

                        </td>
                        <td class="border-0 text-center">
                            <input type="text" name="pax_w_actual"
                                   value="{{ $flight_details['flight']['pax_w_actual'] }}" autocomplete="off"
                                   class="actual-pax-input actual-c-pax  border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                   id="pax_w_actual" placeholder="-">
                        </td>
                        <td class="border-0 text-center">

                            @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                <input type="text" name="pax_y_actual"
                                       value="{{ $flight_details['flight']['pax_mvt_total'] }}" autocomplete="off"
                                       class="actual-pax-input actual-d-pax border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                       id="pax_y_actual" placeholder="-">
                            @else
                                <input type="text" name="pax_y_actual"
                                       value="{{ $flight_details['flight']['pax_y_actual'] }}" autocomplete="off"
                                       class="actual-pax-input actual-d-pax border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                       id="pax_y_actual" placeholder="-">
                            @endif
                        </td>
                        <td class="border-0 text-center">
                            <?php
                            $actual_pax_row1_total = 0;

                            $actual_pax_row1_total += $flight_details['flight']['pax_a_actual'] != '' && $flight_details['flight']['pax_a_actual'] != '-' ? $flight_details['flight']['pax_a_actual'] : 0;

                            $actual_pax_row1_total += $flight_details['flight']['pax_c_actual'] != '' && $flight_details['flight']['pax_c_actual'] != '-' ? $flight_details['flight']['pax_c_actual'] : 0;

                            $actual_pax_row1_total += $flight_details['flight']['pax_w_actual'] != '' && $flight_details['flight']['pax_w_actual'] != '-' ? $flight_details['flight']['pax_w_actual'] : 0;

                            if ($flight_details['airline']['flag_mvt_ldm'] == 1) {
                                $actual_pax_row1_total += $flight_details['flight']['pax_mvt_total'] != '' && $flight_details['flight']['pax_mvt_total'] != '-' ? $flight_details['flight']['pax_mvt_total'] : 0;
                            } else {
                                $actual_pax_row1_total += $flight_details['flight']['pax_y_actual'] != '' && $flight_details['flight']['pax_y_actual'] != '-' ? $flight_details['flight']['pax_y_actual'] : 0;
                            }
                            ?>
                            <input type="text" name="text" value="{{ $actual_pax_row1_total }}"
                                   autocomplete="off" id="actualpax_total"
                                   class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0">
                        </td>
                        <td class="border-0 text-center">
                            <input type="text" name="pax_inf_actual"
                                   value="{{ $flight_details['flight']['pax_inf_actual'] }}" autocomplete="off"
                                   class="actual-inf border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                   id="pax_inf_actual" placeholder="-">
                        </td>
                        <td class="border-0 text-center">
                            <input type="text" name="pax_jmp_actual"
                                   value="{{ $flight_details['flight']['pax_jmp_actual'] }}" autocomplete="off"
                                   class="actual-jmp border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                   id="pax_jmp_actual" placeholder="-">
                        </td>
                    </tr>
                    <tr class="h-30px">
                        @php
                            $actual_pax_row2_total = 0;
                        @endphp
                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="fs-9 text-dark text-nowrap ">
                                    {{ $flight_details['departure_airport']['iata_code'] }}
                                    -{{ $item->arrivalAirport->iata_code }}
                                </td>
                            @endforeach
                        @else
                            <td class="fs-9 text-dark text-nowrap text-center"></td>
                        @endif

                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="border-0 text-center">
                                    @php
                                        $actual_pax_row2_total += is_numeric($item->pax_a_actual)
                                            ? $item->pax_a_actual
                                            : 0;
                                    @endphp
                                    <input type="text" name="pax_a_actual_sector"
                                           value="{{ $item->pax_a_actual }}" autocomplete="off"
                                           class="actual-a-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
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
                                    @php
                                        $actual_pax_row2_total += is_numeric($item->pax_c_actual)
                                            ? $item->pax_c_actual
                                            : 0;
                                    @endphp
                                    <input type="text" name="pax_c_actual_sector"
                                           value="{{ $item->pax_c_actual }}" autocomplete="off"
                                           class="actual-b-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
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
                                    @php
                                        $actual_pax_row2_total += is_numeric($item->pax_w_actual)
                                            ? $item->pax_w_actual
                                            : 0;
                                    @endphp
                                    <input type="text" name="pax_w_actual_sector"
                                           value="{{ $item->pax_w_actual }}" autocomplete="off"
                                           class="actual-c-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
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
                                    @php
                                        $actual_pax_row2_total += is_numeric($item->pax_y_actual)
                                            ? $item->pax_y_actual
                                            : 0;
                                    @endphp
                                    <input type="text" name="pax_y_actual_sector"
                                           value="{{ $item->pax_y_actual }}" autocomplete="off"
                                           class="actual-d-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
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
                                    <input type="text" name="text"
                                           value="{{ $actual_pax_row2_total > 0 ? $actual_pax_row2_total : '-' }}"
                                           autocomplete="off"
                                           class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0">
                                </td>
                            @endforeach
                        @else
                            <td class="fs-9 text-dark text-nowrap text-center">
                                <input type="text" name="text" autocomplete="off"
                                       class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                       value="{{ $actual_pax_row2_total > 0 ? $actual_pax_row2_total : '-' }}"
                                       disabled>
                            </td>
                        @endif

                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="border-0 text-center">
                                    <input type="text" name="pax_inf_actual_sector"
                                           value="{{ $item->pax_inf_actual }}" autocomplete="off"
                                           class="actual-inf border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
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
                                    <input type="text" name="text" value="" autocomplete="off"
                                           class="actual-jmp border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0">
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
                        @php
                            $actual_pax_row3_total = 0;
                        @endphp
                        <td class="fs-9 text-dark text-nowrap">Total</td>
                        @php
                            $total_value = 0;
                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                    $total_value += is_numeric($item['pax_a_actual']) ? $item['pax_a_actual'] : 0;
                                }
                            }
                            $total_value += is_numeric($flight_details['flight']['pax_a_actual'])
                                ? $flight_details['flight']['pax_a_actual']
                                : 0;

                            $actual_pax_row3_total += $total_value;
                        @endphp
                        <td class="border-0 text-center">
                            <input type="text" name="text" id="actualpaxatotal"
                                   value="{{ $total_value == 0 ? '-' : $total_value }}" autocomplete="off"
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
                                $total_value += is_numeric($flight_details['flight']['pax_c_actual'])
                                    ? $flight_details['flight']['pax_c_actual']
                                    : 0;

                                $actual_pax_row3_total += $total_value;
                            @endphp
                            <input type="text" name="text" id="actualpaxbtotal"
                                   value="{{ $total_value == 0 ? '-' : $total_value }}" autocomplete="off"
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
                                $total_value += is_numeric($flight_details['flight']['pax_w_actual'])
                                    ? $flight_details['flight']['pax_w_actual']
                                    : 0;

                                $actual_pax_row3_total += $total_value;
                            @endphp
                            <input type="text" name="text" autocomplete="off" id="actualpaxctotal"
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
                                $total_value += is_numeric($flight_details['flight']['pax_y_actual'])
                                    ? $flight_details['flight']['pax_y_actual']
                                    : 0;

                                $actual_pax_row3_total += $total_value;
                            @endphp
                            <input type="text" name="text" autocomplete="off" id="actualpaxdtotal"
                                   value="{{ $total_value == 0 ? '-' : $total_value }}"
                                   class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                        </td>
                        <td class="border-0 text-center">
                            <input type="text" name="text" autocomplete="off"
                                   value="{{ $actual_pax_row3_total }}" id="all_actual_pax_total"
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
                                $total_value += is_numeric($flight_details['flight']['pax_inf_actual'])
                                ? floatval($flight_details['flight']['pax_inf_actual'])
                                : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                   value="{{ $total_value == 0 ? '-' : $total_value }}" id="actualINFTotal"
                                   class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                        </td>

                        <td class="border-0 text-center">
                            <input type="text" name="text" autocomplete="off" value=" " id="actualJMPTotal"
                                   class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                        </td>
                    </tr>
                    <tr class="h-30px">
                        @php
                            $actual_pax_row4_total = 0;
                        @endphp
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
                                $total_value += is_numeric($flight_details['flight']['pax_a_actual'])
                                ? floatval($flight_details['flight']['pax_a_actual']) // Cast the value to a float
                                : 0;
                            @endphp

                            @php
                                $result = intval($flight_details['flight']['capacity_f']) - $total_value;
                                $actual_pax_row4_total += $result;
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
                                $total_value += is_numeric($flight_details['flight']['pax_c_actual'])
                                    ? $flight_details['flight']['pax_c_actual']
                                    : 0;
                            @endphp
                            @if ($flight_details['flight']['capacity_j'] == null)
                                @php
                                    $result = intval($flight_details['flight']['capacity_c']) - $total_value;
                                    $actual_pax_row4_total += $result;
                                @endphp
                                <input type="text" name="text" autocomplete="off"
                                       class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                       @php
                                           $result = intval($flight_details['flight']['capacity_c']) - $total_value; @endphp
                                       value="{{ $result == 0 ? '-' : $result }}">
                            @else
                                @php
                                    $result = intval($flight_details['flight']['capacity_j']) - $total_value;
                                    $actual_pax_row4_total += $result;
                                @endphp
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
                                $total_value += is_numeric($flight_details['flight']['pax_w_actual'])
                                    ? $flight_details['flight']['pax_w_actual']
                                    : 0;
                            @endphp
                            @if ($flight_details['flight']['capacity_s'] == null)
                                @php
                                    $result = intval($flight_details['flight']['capacity_w']) - $total_value;
                                    $actual_pax_row4_total += $result;
                                @endphp
                                <input type="text" name="text" autocomplete="off"
                                       class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                       @php
                                           $result = intval($flight_details['flight']['capacity_w']) - $total_value; @endphp
                                       value="{{ $result == 0 ? '-' : $result }}">
                            @else
                                @php
                                    $result = intval($flight_details['flight']['capacity_s']) - $total_value;
                                    $actual_pax_row4_total += $result;
                                @endphp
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
                                $total_value += is_numeric($flight_details['flight']['pax_y_actual'])
                                    ? $flight_details['flight']['pax_y_actual']
                                    : 0;
                            @endphp

                            @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                @php
                                    $actual_pax_row4_total +=
                                        intval($flight_details['flight']['capacity_y']) - $total_value;
                                @endphp
                                <input type="text" name="text" autocomplete="off"
                                       class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                       value="{{ intval($flight_details['flight']['capacity_y']) - $total_value }}">
                            @elseif($flight_details['flight']['capacity_m'] == null)
                                @php
                                    $actual_pax_row4_total +=
                                        intval($flight_details['flight']['capacity_y']) - $total_value;
                                @endphp
                                <input type="text" name="text" autocomplete="off"
                                       class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                       value="{{ intval($flight_details['flight']['capacity_y']) - $total_value }}">
                            @else
                                @php
                                    $actual_pax_row4_total +=
                                        intval($flight_details['flight']['capacity_m']) - $total_value;
                                @endphp
                                <input type="text" name="text" autocomplete="off"
                                       class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                       value="{{ intval($flight_details['flight']['capacity_m']) - $total_value }}">
                            @endif
                        </td>
                        <td class="border-0 text-center">
                            <input type="text" name="text" autocomplete="off"
                                   value="{{ $actual_pax_row4_total }}"
                                   class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                        </td>
                        <td class="border-0 text-center">
                            <input type="text" name="text" autocomplete="off" value=" "
                                   class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                        </td>
                        <td class="border-0 text-center">
                            <input type="text" name="text" autocomplete="off" value=" "
                                   class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>


    <div class="clearfix"></div>
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="text-danger bolder mt-5 w-75">CLOSE OUT</h1>
        <div class="d-flex flex-column mt-5">
            <table class="">
                <thead>
                    <tr>
                        <th colspan="5" class="table-heading-conf border-bottom border-dark fw-bold">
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
                                Pax Type
                            </th>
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
                            @php
                                $pax_type_row1_total = 0;
                            @endphp
                            <td class="fs-9 text-dark text-nowrap ">
                                {{ $flight_details['departure_airport']['iata_code'] }}
                                -{{ $flight_details['arrival_airport']['iata_code'] }}
                            </td>
                            <td class="border-0 text-center">
                                <input type="text" name="pax_adults_actual" autocomplete="off"
                                    class="pax-input a-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    value="{{ $flight_details['flight']['pax_adults_actual'] }}" placeholder="-"
                                    id="pax_adults_actual">

                                @php
                                    $pax_type_row1_total += is_numeric($flight_details['flight']['pax_adults_actual'])
                                        ? $flight_details['flight']['pax_adults_actual']
                                        : 0;
                                @endphp
                            </td>
                            <td class="border-0 text-center">
                                <input type="text" name="pax_m_actual" autocomplete="off"
                                    class="pax-input b-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    value="{{ $flight_details['flight']['pax_m_actual'] }}" id="pax_m_actual"
                                    placeholder="-">

                                @php
                                    $pax_type_row1_total += is_numeric($flight_details['flight']['pax_m_actual'])
                                        ? $flight_details['flight']['pax_m_actual']
                                        : 0;
                                @endphp
                            </td>
                            <td class="border-0 text-center">

                                <input type="text" name="pax_f_actual" autocomplete="off"
                                    class="pax-input c-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    value="{{ $flight_details['flight']['pax_f_actual'] }}" id="pax_f_actual"
                                    placeholder="-">
                                @php
                                    $pax_type_row1_total += is_numeric($flight_details['flight']['pax_f_actual'])
                                        ? $flight_details['flight']['pax_f_actual']
                                        : 0;
                                @endphp

                            </td>
                            <td class="border-0 text-center">

                                <input type="text" name="pax_ch_actual" autocomplete="off"
                                    class="pax-input d-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    value="{{ $flight_details['flight']['pax_ch_actual'] }}" id="pax_ch_actual"
                                    placeholder="-">
                                @php
                                    $pax_type_row1_total += is_numeric($flight_details['flight']['pax_ch_actual'])
                                        ? $flight_details['flight']['pax_ch_actual']
                                        : 0;
                                @endphp

                            </td>
                            <td class="border-0 text-center">

                                <input type="text" name="" autocomplete="off" id="pax_total"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    value="{{ $pax_type_row1_total == 0 ? '-' : $pax_type_row1_total }}" disabled>

                            </td>
                            <td class="border-0 text-center">

                                <input type="text" name="pax_inf_actual_pax" autocomplete="off"
                                    class=" border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    value="{{ $flight_details['flight']['pax_inf_actual'] }}"
                                    id="pax_inf_actual_pax" placeholder="-">

                            </td>
                            <td class="border-0 text-center">

                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    value="" placeholder="-">

                            </td>
                        </tr>
                        <tr class="h-30px">
                            @php
                                $pax_type_row2_total = 0;
                            @endphp
                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="fs-9 text-dark text-nowrap">
                                        {{ $flight_details['departure_airport']['iata_code'] }}
                                        -{{ $item->arrivalAirport->iata_code }}
                                    </td>
                                @endforeach
                            @else
                                <td class="fs-9 text-dark text-nowrap text-center">

                                </td>
                            @endif

                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="border-0 text-center">
                                        <input type="text" name="pax_adults_actual_sector"
                                            value="{{ $item->pax_adults_actual }}" autocomplete="off"
                                            class="a-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            id="pax_adults_actual_sector">
                                    </td>

                                    @php
                                        $pax_type_row2_total += is_numeric($item->pax_adults_actual)
                                            ? $item->pax_adults_actual
                                            : 0;
                                    @endphp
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
                                        <input type="text" name="pax_m_actual_sector"
                                            value="{{ $item->pax_m_actual }}" autocomplete="off"
                                            class="b-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            id="pax_m_actual_sector">
                                    </td>

                                    @php
                                        $pax_type_row2_total += is_numeric($item->pax_m_actual)
                                            ? $item->pax_m_actual
                                            : 0;
                                    @endphp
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
                                        <input type="text" name="pax_f_actual_sector"
                                            value="{{ $item->pax_f_actual }}" autocomplete="off"
                                            class="c-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            id="pax_f_actual_sector">
                                    </td>

                                    @php
                                        $pax_type_row2_total += is_numeric($item->pax_f_actual)
                                            ? $item->pax_f_actual
                                            : 0;
                                    @endphp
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
                                        <input type="text" name="pax_ch_actual_sector"
                                            value="{{ $item->pax_ch_actual }}" autocomplete="off"
                                            class="d-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            id="pax_ch_actual_sector">
                                    </td>
                                    @php
                                        $pax_type_row2_total += is_numeric($item->pax_ch_actual)
                                            ? $item->pax_ch_actual
                                            : 0;
                                    @endphp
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
                                            value="{{ $pax_type_row2_total == 0 ? '-' : $pax_type_row2_total }}"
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
                                        <input type="text" name="pax_inf_actual_sector_pax"
                                            value="{{ $item->pax_inf_actual }}" autocomplete="off"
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
                                        <input type="text" name="text" value="" autocomplete="off"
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
                            @php
                                $pax_type_totals = 0;
                            @endphp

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
                                $total_value += is_numeric($flight_details['flight']['pax_adults_actual'])
                                    ? $flight_details['flight']['pax_adults_actual']
                                    : 0;
                                $pax_type_totals += $total_value;
                            @endphp
                            <td class="border-0 text-center">
                                <input type="text" name="text" id="paxatotal"
                                    value="{{ $total_value == 0 ? '-' : $total_value }}" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                    disabled>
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
                                    $total_value += is_numeric($flight_details['flight']['pax_m_actual'])
                                        ? $flight_details['flight']['pax_m_actual']
                                        : 0;

                                    $pax_type_totals += $total_value;
                                @endphp
                                <input type="text" name="text" id="paxbtotal"
                                    value="{{ $total_value == 0 ? '-' : $total_value }}" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    disabled>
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
                                    $total_value += is_numeric($flight_details['flight']['pax_f_actual'])
                                        ? $flight_details['flight']['pax_f_actual']
                                        : 0;

                                    $pax_type_totals += $total_value;
                                @endphp
                                <input type="text" name="text" autocomplete="off" id="paxctotal"
                                    value="{{ $total_value == 0 ? '-' : $total_value }}"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    disabled>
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
                                    $total_value += is_numeric($flight_details['flight']['pax_ch_actual'])
                                        ? $flight_details['flight']['pax_ch_actual']
                                        : 0;

                                    $pax_type_totals += $total_value;
                                @endphp
                                <input type="text" name="text" autocomplete="off" id="paxdtotal"
                                    value="{{ $total_value == 0 ? '-' : $total_value }}"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    disabled>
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
                                    $total_value += is_numeric($flight_details['flight']['pax_inf_actual'])
                                        ? $flight_details['flight']['pax_inf_actual']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off" id="all_pax_total"
                                    value="{{ $pax_type_totals == 0 ? '-' : $pax_type_totals }}"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    disabled>
                            </td>
                            {{-- total --}}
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
                                    $total_value += is_numeric($flight_details['flight']['pax_inf_actual'])
                                        ? $flight_details['flight']['pax_inf_actual']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off"
                                    value="{{ $total_value == 0 ? '-' : $total_value }}"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    disabled>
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
                                    $total_value += is_numeric($flight_details['flight']['pax_inf_actual'])
                                        ? $flight_details['flight']['pax_inf_actual']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off" value=""
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    disabled>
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
                        <th colspan="7" class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                            Zone Seating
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
                        <td class="border-0">Total</td>
                    </tr>
                </thead>
                <tbody>
                    <tr class="h-30px">
                        @php
                            $zone_seating_row1_total = 0;
                        @endphp
                        <td class="fs-9 text-dark text-nowrap">
                            {{ $flight_details['departure_airport']['iata_code'] }}
                            -{{ $flight_details['arrival_airport']['iata_code'] }}
                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="oa" autocomplete="off"
                                class="zone-input oa-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['zone_seating']['oa'] }}" id="oa"
                                placeholder="-">

                            @php
                                $zone_seating_row1_total += is_numeric($flight_details['flight']['zone_seating']['oa'])
                                    ? $flight_details['flight']['zone_seating']['oa']
                                    : 0;
                            @endphp

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="ob" autocomplete="off"
                                class="zone-input ob-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['zone_seating']['ob'] }}" id="ob"
                                placeholder="-">

                            @php
                                $zone_seating_row1_total += is_numeric($flight_details['flight']['zone_seating']['ob'])
                                    ? $flight_details['flight']['zone_seating']['ob']
                                    : 0;
                            @endphp

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="oc" autocomplete="off"
                                class="zone-input oc-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['zone_seating']['oc'] }}" id="oc"
                                placeholder="-">
                            @php
                                $zone_seating_row1_total += is_numeric($flight_details['flight']['zone_seating']['oc'])
                                    ? $flight_details['flight']['zone_seating']['oc']
                                    : 0;
                            @endphp

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="pax_inf_actual_pax" autocomplete="off"
                                   class="pax-inf border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                   value="{{ $flight_details['flight']['pax_inf_actual'] }}"
                                   id="pax_inf_actual_pax" placeholder="-">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="total-zone border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $zone_seating_row1_total == 0 ? '-' : $zone_seating_row1_total }}"
                                id="zone_total" disabled>

                        </td>
                    </tr>
                    <tr class="h-30px">
                        @php
                            $zone_seating_row2_total = 0;
                        @endphp
                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="fs-9 text-dark text-nowrap">
                                    {{ $flight_details['departure_airport']['iata_code'] }}
                                    -{{ $item->arrivalAirport->iata_code }}
                                </td>
                            @endforeach
                        @else
                            <td class="fs-9 text-dark text-nowrap text-center">

                            </td>
                        @endif

                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="border-0 text-center">
                                    <input type="text" name="oa_sector" value="{{ $item->oa }}"
                                        autocomplete="off"
                                        class="oa-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        id="oa_sector">
                                </td>
                                @php
                                    $zone_seating_row2_total += is_numeric($item->oa) ? $item->oa : 0;
                                @endphp
                            @endforeach
                        @else
                            <td class="border-0 text-center">
                                <input type="text" name="text" value="-" autocomplete="off"
                                    class="oa-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    disabled>
                            </td>
                        @endif


                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="border-0 text-center">
                                    <input type="text" name="ob_sector" value="{{ $item->ob }}"
                                        autocomplete="off"
                                        class="ob-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        id="ob_sector">
                                </td>
                                @php
                                    $zone_seating_row2_total += is_numeric($item->ob) ? $item->ob : 0;
                                @endphp
                            @endforeach
                        @else
                            <td class="border-0 text-center">
                                <input type="text" name="text" value="-" autocomplete="off"
                                    class="ob-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    disabled>
                            </td>
                        @endif


                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="border-0 text-center">
                                    <input type="text" name="oc_sector" value="{{ $item->oc }}"
                                        autocomplete="off"
                                        class="oc-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        id="oc_sector">
                                </td>
                                @php
                                    $zone_seating_row2_total += is_numeric($item->oc) ? $item->oc : 0;
                                @endphp
                            @endforeach
                        @else
                            <td class="border-0 text-center">
                                <input type="text" name="text" value="-" autocomplete="off"
                                    class="oc-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    disabled>
                            </td>
                        @endif


                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="od-input border-0 text-center">
                                    <input type="text" name="od_sector" value="{{ $item->od }}"
                                        autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        id="od_sector">
                                </td>
                                @php
                                    $zone_seating_row2_total += is_numeric($item->od) ? $item->od : 0;
                                @endphp
                            @endforeach
                        @else
                            <td class="border-0 text-center">
                                <input type="text" name="text" value="-" autocomplete="off"
                                    class="od-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    disabled>
                            </td>
                        @endif


                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="oe-input border-0 text-center">
                                    <input type="text" name="oe_sector" value="{{ $item->oe }}"
                                        autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        id="oe_sector">
                                </td>
                                @php
                                    $zone_seating_row2_total += is_numeric($item->oe) ? $item->oe : 0;
                                @endphp
                            @endforeach
                        @else
                            <td class="border-0 text-center">
                                <input type="text" name="text" value="-" autocomplete="off"
                                    class="total-zone border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    disabled>
                            </td>
                        @endif
                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="border-0 text-center">
                                    <input type="text" name="text"
                                        value="{{ $zone_seating_row2_total == 0 ? '-' : $zone_seating_row2_total }}"
                                        autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        id=" ">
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
                                    <input type="text" name="pax_inf_actual_sector_pax"
                                           value="{{ $item->pax_inf_actual }}" autocomplete="off"
                                           class="pax-inf border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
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
                                    <input type="text" name="text" value="" autocomplete="off"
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
                        @php
                            $zone_seating_total = 0;
                        @endphp
                        <td class="fs-9 text-dark">Total</td>
                        <td class="border-0 text-center">
                            @php
                                $total_value = 0;
                                if ($flight_details['flight']['sector_ldm'] != '[]') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['oa']) ? $item['oa'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['zone_seating']['oa'])
                                    ? $flight_details['flight']['zone_seating']['oa']
                                    : 0;
                                $zone_seating_total += $total_value;
                            @endphp
                            <input type="text" name="text" autocomplete="off" id="oa_total"
                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                value="{{ $total_value == 0 ? '-' : $total_value }}" disabled>
                        </td>
                        <td class="border-0 text-center">
                            @php
                                $total_value = 0;
                                if ($flight_details['flight']['sector_ldm'] != '[]') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['ob']) ? $item['ob'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['zone_seating']['ob'])
                                    ? $flight_details['flight']['zone_seating']['ob']
                                    : 0;
                                $zone_seating_total += $total_value;
                            @endphp
                            <input type="text" name="text" autocomplete="off" id="ob_total"
                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                value="{{ $total_value == 0 ? '-' : $total_value }}" disabled>
                        </td>
                        <td class="border-0 text-center">
                            @php
                                $total_value = 0;
                                if ($flight_details['flight']['sector_ldm'] != '[]') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['oc']) ? $item['oc'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['zone_seating']['oc'])
                                    ? $flight_details['flight']['zone_seating']['oc']
                                    : 0;
                                $zone_seating_total += $total_value;
                            @endphp
                            <input type="text" name="text" autocomplete="off" id="oc_total"
                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                value="{{ $total_value == 0 ? '-' : $total_value }}" disabled>
                        </td>
                        <td class="border-0 text-center">
                            @php
                                $total_value = 0;
                                if ($flight_details['flight']['sector_ldm'] != '[]') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['od']) ? $item['od'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['zone_seating']['od'])
                                    ? $flight_details['flight']['zone_seating']['od']
                                    : 0;
                                $zone_seating_total += $total_value;
                            @endphp
                            <input type="text" name="text" autocomplete="off" id="od_total"
                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                value="{{ $total_value == 0 ? '-' : $total_value }}" disabled>
                        </td>
                        <td class="border-0 text-center">
                            @php
                                $total_value = 0;
                                if ($flight_details['flight']['sector_ldm'] != '[]') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['oe']) ? $item['oe'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['zone_seating']['oe'])
                                    ? $flight_details['flight']['zone_seating']['oe']
                                    : 0;
                                $zone_seating_total += $total_value;
                            @endphp
                            <input type="text" name="text" autocomplete="off" id="oe_total"
                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                value="{{ $total_value == 0 ? '-' : $total_value }}" disabled>
                        </td>
                        <td class="border-0 text-center">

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
                            $total_value += is_numeric($flight_details['flight']['pax_adults_actual'])
                                ? $flight_details['flight']['pax_adults_actual']
                                : 0;
                            $pax_type_totals += $total_value;
                        @endphp
                        <td class="border-0 text-center">
                            <input type="text" name="text" id="paxatotal"
                                   value="{{ $total_value == 0 ? '-' : $total_value }}" autocomplete="off"
                                   class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                   disabled>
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
                                $total_value += is_numeric($flight_details['flight']['pax_m_actual'])
                                    ? $flight_details['flight']['pax_m_actual']
                                    : 0;

                                $pax_type_totals += $total_value;
                            @endphp
                            <input type="text" name="text" id="paxbtotal"
                                   value="{{ $total_value == 0 ? '-' : $total_value }}" autocomplete="off"
                                   class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                   disabled>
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
                                $total_value += is_numeric($flight_details['flight']['pax_f_actual'])
                                    ? $flight_details['flight']['pax_f_actual']
                                    : 0;

                                $pax_type_totals += $total_value;
                            @endphp
                            <input type="text" name="text" autocomplete="off" id="paxctotal"
                                   value="{{ $total_value == 0 ? '-' : $total_value }}"
                                   class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                   disabled>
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
                                $total_value += is_numeric($flight_details['flight']['pax_ch_actual'])
                                    ? $flight_details['flight']['pax_ch_actual']
                                    : 0;

                                $pax_type_totals += $total_value;
                            @endphp
                            <input type="text" name="text" autocomplete="off" id="paxdtotal"
                                   value="{{ $total_value == 0 ? '-' : $total_value }}"
                                   class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                   disabled>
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
                                $total_value += is_numeric($flight_details['flight']['pax_inf_actual'])
                                    ? $flight_details['flight']['pax_inf_actual']
                                    : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off" id="all_pax_total"
                                   value="{{ $pax_type_totals == 0 ? '-' : $pax_type_totals }}"
                                   class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                   disabled>
                        </td>
                        {{-- total --}}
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
                                $total_value += is_numeric($flight_details['flight']['pax_inf_actual'])
                                    ? $flight_details['flight']['pax_inf_actual']
                                    : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                   value="{{ $total_value == 0 ? '-' : $total_value }}" id="paxINFTotal"
                                   class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                   disabled>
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
                                $total_value += is_numeric($flight_details['flight']['pax_inf_actual'])
                                    ? $flight_details['flight']['pax_inf_actual']
                                    : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off" value=""
                                   class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                   disabled>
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
                                Payload
                            </th>
                            <th colspan="2" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">
                                CARGO
                            </th>
                            <th colspan="2" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">
                                BAG
                            </th>
                            <th colspan="2" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">
                                MAIL
                            </th>
                            <th colspan="2" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">
                                EIC
                            </th>
                            <th colspan="2" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">
                                TRANSIT
                            </th>
                            <th colspan="1" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">
                                TOTAL
                            </th>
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
                            @php
                                $payload_total = 0;
                            @endphp
                            <td class="fs-9 text-dark text-nowrap border-">
                                {{ $flight_details['departure_airport']['iata_code'] }}
                                -{{ $flight_details['arrival_airport']['iata_code'] }}
                            </td>

                            <td class="text-center">

                                <input type="text" name="cargo_pcs"
                                    value="{{ $flight_details['flight']['cargo_pcs'] }}" autocomplete="off"
                                    class="payload-input cargo_pcs border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                    id="cargo_pcs" placeholder="-">

                                @php
                                    $payload_total += is_numeric($flight_details['flight']['cargo_pcs'])
                                        ? $flight_details['flight']['cargo_pcs']
                                        : 0;
                                @endphp

                            </td>
                            <td class="text-center">

                                <input type="text" name="cargo"
                                    value="{{ $flight_details['flight']['cargo'] }}" autocomplete="off"
                                    class="payload-input cargo_wt border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                    id="cargo" placeholder="-">
                                @php
                                    $payload_total += is_numeric($flight_details['flight']['cargo'])
                                        ? $flight_details['flight']['cargo']
                                        : 0;
                                @endphp

                            </td>
                            <td class="ps-5 text-center">

                                <input type="text" name="baggage_pcs"
                                    value="{{ $flight_details['flight']['baggage_pcs'] }}" autocomplete="off"
                                    class="payload-input bag_pcs border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                    id="baggage_pcs" placeholder="-">
                                @php
                                    $payload_total += is_numeric($flight_details['flight']['baggage_pcs'])
                                        ? $flight_details['flight']['baggage_pcs']
                                        : 0;
                                @endphp

                            </td>
                            <td class="text-center">

                                <input type="text" name="baggage"
                                    value="{{ $flight_details['flight']['baggage'] }}" autocomplete="off"
                                    class="payload-input bag_wt border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                    id="baggage" placeholder="-">
                                @php
                                    $payload_total += is_numeric($flight_details['flight']['baggage'])
                                        ? $flight_details['flight']['baggage']
                                        : 0;
                                @endphp

                            </td>
                            <td class="ps-5 text-center">

                                <input type="text" name="mail_pcs"
                                    value="{{ $flight_details['flight']['mail_pcs'] }}" autocomplete="off"
                                    class="payload-input mail_pcs border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                    id="mail_pcs" placeholder="-">
                                @php
                                    $payload_total += is_numeric($flight_details['flight']['mail_pcs'])
                                        ? $flight_details['flight']['mail_pcs']
                                        : 0;
                                @endphp

                            </td>
                            <td class="text-center">

                                <input type="text" name="mail" autocomplete="off"
                                    value="{{ $flight_details['flight']['mail'] }}"
                                    class="payload-input mail_wt border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                    id="mail" placeholder="-">
                                @php
                                    $payload_total += is_numeric($flight_details['flight']['mail'])
                                        ? $flight_details['flight']['mail']
                                        : 0;
                                @endphp
                            </td>

                            <td class="ps-5 text-center">

                                <input type="text" name="eic_pcs" autocomplete="off"
                                    value="{{ $flight_details['flight']['eic_pcs'] }}"
                                    class="payload-input eic_pcs border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                    id="eic_pcs" placeholder="-">
                                @php
                                    $payload_total += is_numeric($flight_details['flight']['eic_pcs'])
                                        ? $flight_details['flight']['eic_pcs']
                                        : 0;
                                @endphp
                            </td>


                            <td class="text-center">

                                <input type="text" name="eic" autocomplete="off"
                                    value="{{ $flight_details['flight']['eic'] }}"
                                    class="payload-input  eic_wt border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                    id="eic" placeholder="-">
                                @php
                                    $payload_total += is_numeric($flight_details['flight']['eic'])
                                        ? $flight_details['flight']['eic']
                                        : 0;
                                @endphp
                            </td>

                            <td class="ps-5 text-center">

                                <input type="text" name="transit_pcs" autocomplete="off"
                                    value="{{ $flight_details['flight']['transit_pcs'] }}"
                                    class="payload-input transit_pcs border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                    id="transit_pcs" placeholder="-">
                                @php
                                    $payload_total += is_numeric($flight_details['flight']['transit_pcs'])
                                        ? $flight_details['flight']['transit_pcs']
                                        : 0;
                                @endphp
                            </td>


                            <td class="text-center">

                                <input type="text" name="transit" autocomplete="off"
                                    value="{{ $flight_details['flight']['transit'] }}"
                                    class="payload-input transit_wt border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                    id="transit" placeholder="-">
                                @php
                                    $payload_total += is_numeric($flight_details['flight']['transit'])
                                        ? $flight_details['flight']['transit']
                                        : 0;
                                @endphp
                            </td>


                            <td class="ps-3">
                                <input type="text" name="text" autocomplete="off"
                                    value="{{ $payload_total }}" id="payload_total"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                    disabled>

                            </td>
                        </tr>
                        <tr class="h-30px">
                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="fs-9 text-dark text-nowrap">
                                        {{ $item->arrivalAirport->iata_code }}
                                        -{{ $flight_details['departure_airport']['iata_code'] }}
                                    </td>
                                @endforeach
                            @else
                                <td class="fs-9 text-dark text-nowrap ">

                                </td>
                            @endif

                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="text-center">
                                        <input type="text" name="cargo_pcs_sector"
                                            value="{{ $item->cargo_pcs }}" autocomplete="off"
                                            class="border cargo_pcs border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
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
                                        <input type="text" name="cargo_sector" value="{{ $item->cargo }}"
                                            autocomplete="off"
                                            class="border cargo_wt border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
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
                                        <input type="text" name="baggage_pcs_sector"
                                            value="{{ $item->baggage_pcs }}" autocomplete="off"
                                            class="bag_pcs border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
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
                                        <input type="text" name="baggage_sector" value="{{ $item->baggage }}"
                                            autocomplete="off"
                                            class="bag_wt border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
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
                                        <input type="text" name="mail_pcs_sector"
                                            value="{{ $item->mail_pcs }}" autocomplete="off"
                                            class="mail_pcs border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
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
                                        <input type="text" name="mail_sector" value="{{ $item->mail }}"
                                            autocomplete="off"
                                            class="mail_wt border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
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
                                        <input type="text" name="eic_pcs_sector" value="{{ $item->eic_pcs }}"
                                            autocomplete="off"
                                            class="eic_pcs border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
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
                                        <input type="text" name="eic_sector" value="{{ $item->eic }}"
                                            autocomplete="off"
                                            class="eic_wt border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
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
                                        <input type="text" name="transit_pcs_sector"
                                            value="{{ $item->transit_pcs }}" autocomplete="off"
                                            class="transit_pcs border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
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
                                        <input type="text" name="transit_sector" value="{{ $item->transit }}"
                                            autocomplete="off"
                                            class="transit_wt border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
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
                                            value="{{ $item->total_dead_weight }}" autocomplete="off"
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
                                            $total_value += is_numeric($item['cargo_pcs']) ? $item['cargo_pcs'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['cargo_pcs'])
                                        ? $flight_details['flight']['cargo_pcs']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off" id="cargo_pcs_total"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                    value="{{ $total_value }}" disabled>
                            </td>

                            <td class="text-center">
                                @php
                                    $total_value = 0;
                                    if (
                                        !empty($flight_details['flight']['sector_ldm']) &&
                                        $flight_details['flight']['sector_ldm'] != '-'
                                    ) {
                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                            $total_value += is_numeric($item['cargo']) ? $item['cargo'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['cargo'])
                                        ? $flight_details['flight']['cargo']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off" id="cargo_wt_total"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                    value="{{ $total_value }}" disabled>
                            </td>

                            <td class="ps-5 text-center">
                                @php
                                    $total_value = 0;
                                    if (
                                        !empty($flight_details['flight']['sector_ldm']) &&
                                        $flight_details['flight']['sector_ldm'] != '-'
                                    ) {
                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                            $total_value += is_numeric($item['baggage_pcs']) ? $item['baggage_pcs'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['baggage_pcs'])
                                        ? $flight_details['flight']['baggage_pcs']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off" id="bag_pcs_total"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                    value="{{ $total_value }}" disabled>
                            </td>

                            <td class="text-center">
                                @php
                                    $total_value = 0;
                                    if (
                                        !empty($flight_details['flight']['sector_ldm']) &&
                                        $flight_details['flight']['sector_ldm'] != '-'
                                    ) {
                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                            $total_value += is_numeric($item['baggage']) ? $item['baggage'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['baggage'])
                                        ? $flight_details['flight']['baggage']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off" id="bag_wt_total"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                    value="{{ $total_value }}" disabled>
                            </td>

                            <td class="ps-5 text-center">
                                @php
                                    $total_value = 0;
                                    if (
                                        !empty($flight_details['flight']['sector_ldm']) &&
                                        $flight_details['flight']['sector_ldm'] != '-'
                                    ) {
                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                            $total_value += is_numeric($item['mail_pcs']) ? $item['mail_pcs'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['mail_pcs'])
                                        ? $flight_details['flight']['mail_pcs']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off" id="mail_pcs_total"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                    value="{{ $total_value }}" disabled>
                            </td>

                            <td class="text-center">
                                @php
                                    $total_value = 0;
                                    if (
                                        !empty($flight_details['flight']['sector_ldm']) &&
                                        $flight_details['flight']['sector_ldm'] != '-'
                                    ) {
                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                            $total_value += is_numeric($item['mail']) ? $item['mail'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['mail'])
                                        ? $flight_details['flight']['mail']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off" id="mail_wt_total"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                    value="{{ $total_value }}" disabled>
                            </td>


                            <td class="ps-5 text-center">
                                @php
                                    $total_value = 0;
                                    if (
                                        !empty($flight_details['flight']['sector_ldm']) &&
                                        $flight_details['flight']['sector_ldm'] != '-'
                                    ) {
                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                            $total_value += is_numeric($item['eic']) ? $item['eic'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['eic'])
                                        ? $flight_details['flight']['eic']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off" id="eic_pcs_total"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                    value="{{ $total_value }}" disabled>
                            </td>

                            <td class="text-center">
                                @php
                                    $total_value = 0;
                                    if (
                                        !empty($flight_details['flight']['sector_ldm']) &&
                                        $flight_details['flight']['sector_ldm'] != '-'
                                    ) {
                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                            $total_value += is_numeric($item['eic']) ? $item['eic'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['eic'])
                                        ? $flight_details['flight']['eic']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off" id="eic_wt_total"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                    value="{{ $total_value }}" disabled>
                            </td>

                            <td class="ps-5 text-center">
                                @php
                                    $total_value = 0;
                                    if (
                                        !empty($flight_details['flight']['sector_ldm']) &&
                                        $flight_details['flight']['sector_ldm'] != '-'
                                    ) {
                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                            $total_value += is_numeric($item['transit']) ? $item['transit'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['transit'])
                                        ? $flight_details['flight']['transit']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off" id="transit_pcs_total"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                    value="{{ $total_value }}" disabled>
                            </td>


                            <td class="text-center">
                                @php
                                    $total_value = 0;
                                    if (
                                        !empty($flight_details['flight']['sector_ldm']) &&
                                        $flight_details['flight']['sector_ldm'] != '-'
                                    ) {
                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                            $total_value += is_numeric($item['transit']) ? $item['transit'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['transit'])
                                        ? $flight_details['flight']['transit']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off" id="transit_wt_total"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                    value="{{ $total_value }}" disabled>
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
                                    $total_value += is_numeric($flight_details['flight']['cmp_total_wt'])
                                        ? $flight_details['flight']['cmp_total_wt']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off" id="all_payload_total"
                                    value="{{ $payload_total }}"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                    disabled>
                            </td>

                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <input type="hidden" value="{{ $flight_details['flight_id'] }}" id="flight_id">
    <div class="d-flex mt-4">
        <button class="submitButton saveChangesBtn submitButton-green w-100px ms-1" onclick="check_in_save()">Save
            Changes
        </button>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#ckin_staff').select2({
            tags: true,
            placeholder: "Select or Add CKIN staff",
            tokenSeparators: [',', ' '], // Allow separating tags with commas or spaces
            width: '100%' // Make it responsive
        });

        $('#gate_staff').select2({
            tags: true,
            placeholder: "Select or Add Gate staff",
            tokenSeparators: [',', ' '], // Allow separating tags with commas or spaces
            width: '100%' // Make it responsive
        });

        $('#spvr').select2({
            tags: true,
            placeholder: "Select or Add SPVR staff",
            tokenSeparators: [',', ' '], // Allow separating tags with commas or spaces
            width: '100%' // Make it responsive
        });
    });

    //Booked Pax Total Calculation
    function calculateBookedPaxTotal() {
        let bookpaxtotal = 0;
        let bookatotal = 0;
        let bookbtotal = 0;
        let bookctotal = 0;
        let bookdtotal = 0;
        let bookINFTotal =0;


        document.querySelectorAll('.bookpax-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            bookpaxtotal += value;
        });
        document.querySelectorAll('.booked-inf').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            bookINFTotal += value;
        });
        document.querySelectorAll('.book-a-pax').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            bookatotal += value;
        });
        document.querySelectorAll('.book-b-pax').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            bookbtotal += value;
        });
        document.querySelectorAll('.book-c-pax').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            bookctotal += value;
        });
        document.querySelectorAll('.book-d-pax').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            bookdtotal += value;
        });


        // Update the total field
        document.getElementById('bookpax_total').value = bookpaxtotal;
        document.getElementById('bookpaxatotal').value = bookatotal;
        document.getElementById('bookpaxbtotal').value = bookbtotal;
        document.getElementById('bookpaxctotal').value = bookctotal;
        document.getElementById('bookpaxdtotal').value = bookdtotal;
        document.getElementById('all_book_pax_total').value = bookpaxtotal;
        document.getElementById('bookedINFTotal').value = bookINFTotal;
    }

    document.querySelectorAll('.bookpax-input').forEach(input => {
        input.addEventListener('input', calculateBookedPaxTotal);
    });
    document.querySelectorAll('.booked-inf').forEach(input => {
        input.addEventListener('input', calculateBookedPaxTotal);
    });
    document.querySelectorAll('.book-a-pax').forEach(input => {
        input.addEventListener('input', calculateBookedPaxTotal);
    });
    document.querySelectorAll('.book-b-pax').forEach(input => {
        input.addEventListener('input', calculateBookedPaxTotal);
    });
    document.querySelectorAll('.book-c-pax').forEach(input => {
        input.addEventListener('input', calculateBookedPaxTotal);
    });
    document.querySelectorAll('.book-d-pax').forEach(input => {
        input.addEventListener('input', calculateBookedPaxTotal);
    });
    // End Booked Pax Total Calculation


    //Actual Pax Total Calculation
    function calculateActualPaxTotal() {
        let actualpaxtotal = 0;
        let actualINFtotal = 0;
        let actualJMPtotal = 0;
        let actualatotal = 0;
        let actualbtotal = 0;
        let actualctotal = 0;
        let actualdtotal = 0;


        document.querySelectorAll('.actual-pax-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            actualpaxtotal += value;
        });
        document.querySelectorAll('.actual-inf').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            actualINFtotal += value;
        });
        document.querySelectorAll('.actual-jmp').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            actualJMPtotal += value;
        });
        document.querySelectorAll('.actual-a-pax').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            actualatotal += value;
        });
        document.querySelectorAll('.actual-b-pax').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            actualbtotal += value;
        });
        document.querySelectorAll('.actual-c-pax').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            actualctotal += value;
        });
        document.querySelectorAll('.actual-d-pax').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            actualdtotal += value;
        });


        // Update the total field
        document.getElementById('actualpax_total').value = actualpaxtotal;
        document.getElementById('actualINFTotal').value  = actualINFtotal;
        document.getElementById('actualJMPTotal').value  = actualJMPtotal;
        document.getElementById('actualpaxatotal').value = actualatotal;
        document.getElementById('actualpaxbtotal').value = actualbtotal;
        document.getElementById('actualpaxctotal').value = actualctotal;
        document.getElementById('actualpaxdtotal').value = actualdtotal;
        document.getElementById('all_actual_pax_total').value = actualpaxtotal;
    }

    document.querySelectorAll('.actual-pax-input').forEach(input => {
        input.addEventListener('input', calculateActualPaxTotal);
    });
    document.querySelectorAll('.actual-inf').forEach(input => {
        input.addEventListener('input', calculateActualPaxTotal);
    });
    document.querySelectorAll('.actual-jmp').forEach(input => {
        input.addEventListener('input', calculateActualPaxTotal);
    });
    document.querySelectorAll('.actual-a-pax').forEach(input => {
        input.addEventListener('input', calculateActualPaxTotal);
    });
    document.querySelectorAll('.actual-b-pax').forEach(input => {
        input.addEventListener('input', calculateActualPaxTotal);
    });
    document.querySelectorAll('.actual-c-pax').forEach(input => {
        input.addEventListener('input', calculateActualPaxTotal);
    });
    document.querySelectorAll('.actual-d-pax').forEach(input => {
        input.addEventListener('input', calculateActualPaxTotal);
    });
    // End Actual Pax Total Calculation


    // Pax Type Total Calculation
    function calculatePaxTotal() {
        let paxtotal = 0;
        let paxINFtotal=0;
        let atotal = 0;
        let btotal = 0;
        let ctotal = 0;
        let dtotal = 0;


        document.querySelectorAll('.pax-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            paxtotal += value;
        });
        document.querySelectorAll('.pax-inf').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            paxINFtotal += value;
        });
        document.querySelectorAll('.a-pax').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            atotal += value;
        });
        document.querySelectorAll('.b-pax').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            btotal += value;
        });
        document.querySelectorAll('.c-pax').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            ctotal += value;
        });
        document.querySelectorAll('.d-pax').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            dtotal += value;
        });


        // Update the total field
        document.getElementById('pax_total').value = paxtotal;
        document.getElementById('paxINFTotal').value = paxINFtotal;
        document.getElementById('paxatotal').value = atotal;
        document.getElementById('paxbtotal').value = btotal;
        document.getElementById('paxctotal').value = ctotal;
        document.getElementById('paxdtotal').value = dtotal;
        document.getElementById('all_pax_total').value = paxtotal;
    }

    document.querySelectorAll('.pax-input').forEach(input => {
        input.addEventListener('input', calculatePaxTotal);
    });
    document.querySelectorAll('.pax-inf').forEach(input => {
        input.addEventListener('input', calculatePaxTotal);
    });
    document.querySelectorAll('.a-pax').forEach(input => {
        input.addEventListener('input', calculatePaxTotal);
    });
    document.querySelectorAll('.b-pax').forEach(input => {
        input.addEventListener('input', calculatePaxTotal);
    });
    document.querySelectorAll('.c-pax').forEach(input => {
        input.addEventListener('input', calculatePaxTotal);
    });
    document.querySelectorAll('.d-pax').forEach(input => {
        input.addEventListener('input', calculatePaxTotal);
    });
    // End Pax Type Total Calculation


    // Zone Seating Total Calculation
    function calculateZoneTotal() {
        let total = 0;
        let oatotal = 0;
        let obtotal = 0;
        let octotal = 0;
        let odtotal = 0;
        let oetotal = 0;

        document.querySelectorAll('.zone-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            total += value;
        });
        document.querySelectorAll('.oa-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            oatotal += value;
        });
        document.querySelectorAll('.ob-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            obtotal += value;
        });
        document.querySelectorAll('.oc-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            octotal += value;
        });
        document.querySelectorAll('.od-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            odtotal += value;
        });
        document.querySelectorAll('.oe-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            oetotal += value;
        });

        // Update the total field
        document.getElementById('zone_total').value = total;
        document.getElementById('oa_total').value = oatotal;
        document.getElementById('ob_total').value = obtotal;
        document.getElementById('oc_total').value = octotal;
        document.getElementById('od_total').value = odtotal;
        document.getElementById('oe_total').value = oetotal;
        document.getElementById('allzonetotal').value = total;
    }

    // Add event listeners to all inputs to trigger total calculation on input change
    document.querySelectorAll('.zone-input').forEach(input => {
        input.addEventListener('input', calculateZoneTotal);
    });
    document.querySelectorAll('.oa-input').forEach(input => {
        input.addEventListener('input', calculateZoneTotal);
    });
    document.querySelectorAll('.ob-input').forEach(input => {
        input.addEventListener('input', calculateZoneTotal);
    });
    document.querySelectorAll('.oc-input').forEach(input => {
        input.addEventListener('input', calculateZoneTotal);
    });
    document.querySelectorAll('.od-input').forEach(input => {
        input.addEventListener('input', calculateZoneTotal);
    });
    // End Zone Seating Total Calculation

    // Paylod Total Calculation
    function calculatePayloadTotal() {
        let payloadtotal = 0;
        let cargo_pcstotal = 0;
        let cargo_wttotal = 0;
        let bag_pcstotal = 0;
        let bag_wttotal = 0;
        let mail_pcstotal = 0;
        let mail_wttotal = 0;
        let eic_pcstotal = 0;
        let eic_wttotal = 0;
        let transit_pcstotal = 0;
        let transit_wttotal = 0;

        document.querySelectorAll('.payload-input').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            payloadtotal += value;
        });
        document.querySelectorAll('.cargo_pcs').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            cargo_pcstotal += value;
        });
        document.querySelectorAll('.cargo_wt').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            cargo_wttotal += value;
        });
        document.querySelectorAll('.bag_pcs').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            bag_pcstotal += value;
        });
        document.querySelectorAll('.bag_wt').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            bag_wttotal += value;
        });
        document.querySelectorAll('.mail_pcs').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            mail_pcstotal += value;
        });
        document.querySelectorAll('.mail_wt').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            mail_wttotal += value;
        });
        document.querySelectorAll('.eic_pcs').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            eic_pcstotal += value;
        });
        document.querySelectorAll('.eic_wt').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            eic_wttotal += value;
        });
        document.querySelectorAll('.transit_pcs').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            transit_pcstotal += value;
        });
        document.querySelectorAll('.transit_wt').forEach(input => {
            const value = parseFloat(input.value) || 0; // Default to 0 if input is empty
            transit_wttotal += value;
        });


        // Update the total field
        document.getElementById('payload_total').value = payloadtotal;
        document.getElementById('cargo_pcs_total').value = cargo_pcstotal;
        document.getElementById('cargo_wt_total').value = cargo_wttotal;
        document.getElementById('bag_pcs_total').value = bag_pcstotal;
        document.getElementById('bag_wt_total').value = bag_wttotal;
        document.getElementById('mail_pcs_total').value = mail_pcstotal;
        document.getElementById('mail_wt_total').value = mail_wttotal;
        document.getElementById('eic_pcs_total').value = eic_pcstotal;
        document.getElementById('eic_wt_total').value = eic_wttotal;
        document.getElementById('transit_pcs_total').value = transit_pcstotal;
        document.getElementById('transit_wt_total').value = transit_wttotal;
        document.getElementById('all_payload_total').value = payloadtotal;

    }

    // Add event listeners to all inputs to trigger total calculation on input change
    document.querySelectorAll('.payload-input').forEach(input => {
        input.addEventListener('input', calculatePayloadTotal);
    });
    document.querySelectorAll('.cargo_pcs').forEach(input => {
        input.addEventListener('input', calculatePayloadTotal);
    });
    document.querySelectorAll('.cargo_wt').forEach(input => {
        input.addEventListener('input', calculatePayloadTotal);
    });
    document.querySelectorAll('.bag_pcs').forEach(input => {
        input.addEventListener('input', calculatePayloadTotal);
    });
    document.querySelectorAll('.bag_wt').forEach(input => {
        input.addEventListener('input', calculatePayloadTotal);
    });
    document.querySelectorAll('.mail_pcs').forEach(input => {
        input.addEventListener('input', calculatePayloadTotal);
    });
    document.querySelectorAll('.mail_wt').forEach(input => {
        input.addEventListener('input', calculatePayloadTotal);
    });
    document.querySelectorAll('.eic_pcs').forEach(input => {
        input.addEventListener('input', calculatePayloadTotal);
    });
    document.querySelectorAll('.eic_wt').forEach(input => {
        input.addEventListener('input', calculatePayloadTotal);
    });
    document.querySelectorAll('.transit_pcs').forEach(input => {
        input.addEventListener('input', calculatePayloadTotal);
    });
    document.querySelectorAll('.transit_wt').forEach(input => {
        input.addEventListener('input', calculatePayloadTotal);
    });
    // End Payload Total Calculation
</script>
