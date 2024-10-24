<div class="modal-title">
    <div class="modal-header pt-3" style="padding: 1px;border:none;display:block !important" id="modal_title">
        <div class="row">
            <div class="col-md-12">
                <table style="width: 100%;">
                    <tbody>
                        <tr>
                            <td rowspan="4" class="h-20px m-0 p-0">
                                <a style="font-size: 1.35rem;font-weight: bold;color: #032E66;margin-top:7px;margin-left:7px"
                                    href="#" id="flight-number">
                                    {{ $flight_details['flight']['flight_info'] }}
                                </a>
                                <a style="padding-left: 5px;font-size: 12px;" href="#" id="aircraft-reg">
                                    {{ $flight_details['aircraft_aircraft_gate'] }}
                                </a>
                            </td>
                            <td style="text-align: end;">
                                <a class="flightCommBtn popupHbtn mx-1" target="_blank"
                                    href="{{ url('/flight-comms?date=' . \Carbon\Carbon::parse($flight_details['flight_datetime'])->format('d-M-Y') . '&flight_id=' . $flight_details['id'] . '&tab=' . $tab) }}"
                                    style="color:black;padding:5px;border-radius:3px;background-color: lightgrey;font-size: 0.8rem;margin-left:45px">
                                    <i class="fa-solid fa-plane-up" style="color: black"></i> Flight Comms
                                </a>
                                <a class="popupHbtn" target="_blank" href="#"
                                    style="color:#fff;padding:5px;border-radius:3px;background-color: #032E66;font-size: 0.8rem;">
                                    Flight Tracker
                                </a>
                                <a class="mx-1 popupHbtn" target="_blank"
                                    href="https://flightaware.com/live/flight/{{ $flight_details['flight']['flight_no_icao'] }}"
                                    style="color:#fff;padding:5px;border-radius:3px;background-color: #032E66;font-size: 0.8rem;">
                                    Flight Aware
                                </a>
                            </td>
                            <td class="d-flex justify-content-end">
                                <button type="button" class="close w-30px rounded-circle deleteBtn"
                                    data-bs-dismiss="modal" aria-label="Close">
                                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-1 pe-0 w-60px">
                    <h3 id="m_dep_airport" style="font-weight: revert;">
                        {{ $flight_details['departure_airport']['iata_code'] }}</h3>
                </div>
                <div class="col p-0">
                    <div class="ata d-flex justify-content-between">
                        <div class="fw-bolder" style="font-size:10px;color:black" id="std-heading">STD
                            @if (isset($flight_details['flight']['std']['time']) and
                                    !empty($flight_details['flight']['std']['time']) and
                                    $flight_details['flight']['std']['time'] != '--')
                                <span
                                    style="color: black; font-size: 10px">{{ $flight_details['flight']['std']['time'] }}</span>
                                <span
                                    style="font-weight: lighter; color: #000">{{ $flight_details['flight']['std']['date'] }}</span>
                            @endif
                        </div>
                        <div class="fw-bolder me-6 pe-6" style="font-size:10px;color:black" id="sta-heading">STA
                            @if (isset($flight_details['flight']['sta']['time']) and
                                    !empty($flight_details['flight']['sta']['time']) and
                                    $flight_details['flight']['sta']['time'] != '--')
                                <span
                                    style="color: black; font-size: 10px">{{ $flight_details['flight']['sta']['time'] }}</span>
                                <span
                                    style="font-weight: lighter; color: #000">{{ $flight_details['flight']['sta']['date'] }}</span>
                            @endif
                        </div>
                    </div>
                    <hr class="m-0" style="border: 1.5px dashed #377d04;color: green;width: 96%;float: left;">
                    <img src="{{ asset('assets/media/1.png') }}" alt=""
                        style="width: 4%;height: auto;margin-top:-16px">
                    <div class="ata d-flex justify-content-between" style="margin-top: -15px">
                        <div class="fw-bolder" style="font-size:10px;color:black" id="bottom-departure">
                            @if (isset($flight_details['flight']['atd']['time']) and
                                    !empty($flight_details['flight']['atd']['time']) and
                                    $flight_details['flight']['atd']['time'] != '--')
                                ATD <span
                                    style="color: black; font-size: 10px">{{ $flight_details['flight']['atd']['time'] }}</span>
                                <span
                                    style="font-weight: lighter; color: #000">{{ $flight_details['flight']['atd']['date'] }}</span>
                            @elseif(isset($flight_details['flight']['etd']['time']) and
                                    !empty($flight_details['flight']['etd']['time']) and
                                    $flight_details['flight']['etd']['time'] != '--')
                                ETD <span
                                    style="color: black; font-size: 10px">{{ $flight_details['flight']['etd']['time'] }}</span>
                                <span
                                    style="font-weight: lighter; color: #000">{{ $flight_details['flight']['etd']['date'] }}</span>
                            @elseif(isset($flight_details['flight']['ptd']['time']) and
                                    !empty($flight_details['flight']['ptd']['time']) and
                                    $flight_details['flight']['ptd']['time'] != '--')
                                PTD <span
                                    style="color: black; font-size: 10px">{{ $flight_details['flight']['ptd']['time'] }}</span>
                                <span
                                    style="font-weight: lighter; color: #000">{{ $flight_details['flight']['ptd']['date'] }}</span>
                            @endif
                        </div>
                        <div class="fw-bolder me-6 pe-6" style="font-size:10px;color:black" id="bottom-arrival">
                            @if (isset($flight_details['flight']['ata']['time']) and
                                    !empty($flight_details['flight']['ata']['time']) and
                                    $flight_details['flight']['ata']['time'] != '--')
                                ATA <span
                                    style="color: black; font-size: 10px">{{ $flight_details['flight']['ata']['time'] }}</span>
                                <span
                                    style="font-weight: lighter; color: #000">{{ $flight_details['flight']['ata']['date'] }}</span>
                            @elseif(isset($flight_details['flight']['eta']['time']) and
                                    !empty($flight_details['flight']['eta']['time']) and
                                    $flight_details['flight']['eta']['time'] != '--')
                                ETA <span
                                    style="color: black; font-size: 10px">{{ $flight_details['flight']['eta']['time'] }}</span>
                                <span
                                    style="font-weight: lighter; color: #000">{{ $flight_details['flight']['eta']['date'] }}</span>
                            @elseif(isset($flight_details['flight']['pta']['time']) and
                                    !empty($flight_details['flight']['pta']['time']) and
                                    $flight_details['flight']['pta']['time'] != '--')
                                PTA <span
                                    style="color: black; font-size: 10px">{{ $flight_details['flight']['pta']['time'] }}</span>
                                <span
                                    style="font-weight: lighter; color: #000">{{ $flight_details['flight']['pta']['date'] }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-1 pe-2 ps-0 w-55px">
                    <h3 id="m_arrv_airport" style="float: right;font-weight: revert;">
                        {{ $flight_details['arrival_airport']['iata_code'] }}</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 cityInfo">
                    <div class="city" style="font-weight: 900;color:black" id="dept-city-country">
                        {{ $flight_details['departure_airport']['city'] }},
                        {{ $flight_details['departure_airport']['country']['name'] }}</div>
                    <div class="airport" id="dept-airport">{{ $flight_details['departure_airport']['name'] }}</div>
                </div>
                <div class="col-md-4"></div>
                <div class="col-md-4 pe-2 cityInfo" style="text-align:end">
                    <div class="city" style="font-weight: 900;color:black" id="arrv-city-country">
                        {{ $flight_details['arrival_airport']['city'] }},
                        {{ $flight_details['arrival_airport']['country']['name'] }}</div>
                    <div class="airport" id="arrv-airport">{{ $flight_details['arrival_airport']['name'] }}</div>
                </div>
            </div>
            <div class="col-md-6">
                @foreach ($flight_delays as $delay)
                    <div class="aircraft-defect-badge" style="color: red;font-size:0.8rem;">
                        {{-- DL 41 | TD | 00:09 | AIRCRAFT DEFECTS --}}
                        {{ $delay->delay_type }} | {{ $delay->delay_code }} | {{ $delay->delay_date }}
                    </div>
                @endforeach
            </div>
            <ul class="nav nav-tabs nav-line-tabs mb-0 fs-6 popupNav w-100 px-0 pt-1" id="popupNav_id"
                role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" data-bs-toggle="tab" href="#kt_tab_pane_0" aria-selected="true"
                        role="tab">FLT</a>
                </li>
                <li class="nav-item" role="presentation" {!! check_msg_available($flight_messages, 'PRL') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_1" aria-selected="false"
                        role="tab" tabindex="-1" id="prl_tab">PRL</a>
                </li>
                
                <li class="nav-item" role="presentation" {!! check_msg_available($flight_messages, 'PNL') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_2" aria-selected="false"
                        role="tab" tabindex="-1" id="pnl_tab">PNL</a>
                </li>
                <li class="nav-item" role="presentation" {!! check_msg_available($flight_messages, ['MVT', 'MVA', 'DIV']) !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_4" aria-selected="false"
                        role="tab" tabindex="-1" id="mvt_tab">MVT</a>
                </li>
                <li class="nav-item" role="presentation" {!! check_msg_available($flight_messages, 'LDM') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_3" aria-selected="false"
                        role="tab" tabindex="-1" id="ldm_tab">LDM</a>
                </li>
                <li class="nav-item" role="presentation" {!! check_msg_available($flight_messages, 'LIR') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_5" aria-selected="false"
                        role="tab" tabindex="-1" id="lir_tab">LIR</a>
                </li>
                <li class="nav-item" role="presentation" {!! check_msg_available($flight_messages, 'LDS') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_6" aria-selected="false"
                        tabindex="-1" role="tab" id="lds_tab">LDS</a>
                </li>
                <li class="nav-item" role="presentation" {!! check_msg_available($flight_messages, 'NOTOC') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_7" aria-selected="false"
                        tabindex="-1" role="tab" id="notoc_tab">NOTOC</a>
                </li>
                <li class="nav-item" role="presentation" {!! check_msg_available($flight_messages, ['PAL', 'CAL']) !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_9" aria-selected="false"
                        tabindex="-1" role="tab" id="pal_cal_tab">PAL CAL</a>
                </li>
                <li class="nav-item" role="presentation" {!! check_msg_available($flight_messages, 'CPM') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_8" aria-selected="false"
                        tabindex="-1" role="tab" id="cpm_tab">CPM</a>
                </li>
                <li class="nav-item" role="presentation" {!! check_msg_available($flight_messages, 'PSM') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_10" aria-selected="false"
                        role="tab" tabindex="-1" id="psm_tab">PSM</a>
                </li>
                <li class="nav-item" role="presentation" {!! check_msg_available($flight_messages, 'PTM') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_11" aria-selected="false"
                        tabindex="-1" role="tab" id="ptm_tab">PTM</a>
                </li>
                <li class="nav-item" role="presentation" {!! check_msg_available($flight_messages, 'UCM') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_12" aria-selected="false"
                        tabindex="-1" role="tab" id="ucm_tab">UCM</a>
                </li>
                <li class="nav-item" role="presentation" {!! check_msg_available($flight_messages, 'TPM') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_13" aria-selected="false"
                        tabindex="-1" role="tab" id="tpm_tab">TPM</a>
                </li>
                <li class="nav-item" role="presentation" {!! check_msg_available($flight_messages, 'CREW') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_14" aria-selected="false"
                        role="tab" tabindex="-1" id="crew_tab">CREW</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_17" aria-selected="false"
                        role="tab" tabindex="-1" id="acdm_tab">ACDM</a>
                </li>
                <li class="nav-item" role="presentation" {!! check_msg_available($flight_messages, 'OTHS') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_15" aria-selected="false"
                        tabindex="-1" role="tab" id="oths_tab">OTHS</a>
                </li>
                <li class="nav-item" role="presentation" {!! check_msg_available($flight_messages, 'SOD') !!}>
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_16" aria-selected="false"
                        role="tab" tabindex="-1" id="sod_tab">SOD</a>
                </li>
            </ul>
        </div>
    </div>
</div>
<div class="modal-body p-0 modalHeight">
    <div class="container">
        <div class="row flight-info-body">
            <div class="tab-content p-0" id="myTabContent">
                <div class="container ">
                    <div class="tab-pane fade show active" id="kt_tab_pane_0" role="tabpanel">
                        <div class="flight-info-header p-0" style="padding:0px; background-color: #ffffff">
                            <table class="table-responsive flight-details" style="width: 38%;"
                                id="flight-details-table">
                                <tbody>
                                    <tr>
                                        <th colspan="4" class="table-heading border-3 border-white border-end">
                                            FLIGHT DETAILS</th>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="table-heading border-3 border-white border-end">
                                            DEPARTURE</th>
                                        <th colspan="2" class="table-heading">ARRIVAL</th>
                                    </tr>
                                    <tr>
                                        <td class="y-row text-start ps-2" style="width: 2%;">
                                            <div class="d-flex h-10px w-65px">
                                                <span class="w-26px me-1">SOBT</span> | <span
                                                    class="w-26px ms-1">STD</span>
                                            </div>
                                        </td>
                                        <td class="g-row" style="width: 9.5%;">
                                            {{ $flight_details['flight']['std']['day_time'] ?? '--' }}
                                        </td>
                                        <td class="y-row text-start ps-2" style="width: 2%;">
                                            <div class="d-flex h-10px w-65px">
                                                <span class="w-26px me-1">SIBT</span> | <span
                                                    class="w-26px ms-1">STA</span>
                                            </div>
                                        </td>
                                        <td class="g-row" style="width: 9.5%;">
                                            {{ $flight_details['flight']['sta']['day_time'] ?? '--' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="y-row text-start ps-2">
                                            <div class="d-flex h-10px">
                                                <span class="w-26px me-1"> </span> | <span
                                                    class="w-26px ms-1">PTD</span>
                                            </div>
                                        </td>
                                        <td class="g-row">
                                            {{ $flight_details['flight']['ptd']['day_time'] ?? '--' }}
                                        </td>
                                        <td class="y-row text-start ps-2">
                                            <div class="d-flex h-10px">
                                                <span class="w-26px me-1"> </span> | <span
                                                    class="w-26px ms-1">PTA</span>
                                            </div>
                                        </td>
                                        <td class="g-row">
                                            {{ $flight_details['flight']['pta']['day_time'] ?? '--' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="y-row text-start ps-2">
                                            <div class="d-flex h-10px">
                                                <span class="w-26px me-1">EOBT</span> | <span
                                                    class="w-26px ms-1">ETD</span>
                                            </div>
                                        </td>
                                        <td class="g-row">
                                            {{ $flight_details['flight']['etd']['day_time'] ?? '--' }}
                                        </td>
                                        <td class="y-row text-start ps-2">
                                            <div class="d-flex h-10px">
                                                <span class="w-26px me-1">ELDT</span> | <span
                                                    class="w-26px ms-1">ETA</span>
                                            </div>
                                        </td>
                                        <td class="g-row">
                                            {{ $flight_details['flight']['eta']['day_time'] ?? '--' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="y-row text-start ps-2">
                                            <div class="d-flex h-10px">
                                                <span class="w-26px me-1">TSAT</span> | <span class="w-26px ms-1">
                                                </span>
                                            </div>
                                        </td>
                                        <td class="g-row">
                                            {{ $flight_details['flight']['tsat']['day_time'] ?? '--' }}</td>
                                        <td class="y-row text-start ps-2">
                                            <div class="d-flex h-10px">
                                                <span class="w-26px me-1">ALDT</span> | <span
                                                    class="w-26px ms-1">TDN</span>
                                            </div>
                                        </td>
                                        <td class="g-row">
                                            {{ $flight_details['flight']['tdn']['day_time'] ?? '--' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="y-row text-start ps-2">
                                            <div class="d-flex h-10px">
                                                <span class="w-26px me-1">TOBT</span> | <span class="w-26px ms-1">
                                                </span>
                                            </div>
                                        </td>
                                        <td class="g-row">{{ $flight_details['flight']['tobt']['day_time'] ?? '--' }}
                                        </td>
                                        <td class="y-row text-start ps-2">
                                            <div class="d-flex h-10px">
                                                <span class="w-26px me-1">EIBT</span> | <span class="w-26px ms-1">
                                                </span>
                                            </div>
                                        </td>
                                        <td class="g-row">{{ $flight_details['flight']['eibt']['day_time'] ?? '--' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="y-row text-start ps-2">
                                            <div class="d-flex h-10px">
                                                <span class="w-26px me-1">AOBT</span> | <span
                                                    class="w-26px ms-1">ATD</span>
                                            </div>
                                        </td>
                                        <td class="g-row">
                                            <span style="color:{{$flight_details['flight']['update_atd']?'blue':''}}">{{ $flight_details['flight']['atd']['day_time'] ?? '--' }}</span>
                                        </td>
                                        <td class="y-row text-start ps-2">
                                            <div class="d-flex h-10px">
                                                <span class="w-26px me-1">AIBT</span> | <span
                                                    class="w-26px ms-1">ATA</span>
                                            </div>
                                        </td>
                                        <td class="g-row">
                                            
                                            <span style="color:{{$flight_details['flight']['update_ata']?'blue':''}}">{{ $flight_details['flight']['ata']['day_time'] ?? '--' }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="y-row text-start ps-2">
                                            <div class="d-flex h-10px">
                                                <span class="w-26px me-1">ETOT</span> | <span class="w-26px ms-1">
                                                </span>
                                            </div>
                                        </td>
                                        <td class="g-row etot">
                                            {{ $flight_details['flight']['etot']['day_time'] ?? '--' }}
                                        </td>
                                        <td class="y-row text-start h-10px ps-2">--</td>
                                        <td class="g-row">--</td>
                                    </tr>
                                    <tr>
                                        <td class="y-row text-start ps-2">
                                            <div class="d-flex h-10px">
                                                <span class="w-26px me-1">CTOT</span> | <span class="w-26px ms-1">
                                                </span>
                                            </div>
                                        </td>
                                        <td class="g-row">
                                            {{ $flight_details['flight']['ctot']['day_time'] ?? '--' }}</td>
                                        <td class="y-row text-start h-10px ps-2">--</td>
                                        <td class="g-row">--</td>
                                    </tr>
                                    <tr>
                                        <td class="y-row text-start ps-2">
                                            <div class="d-flex h-10px">
                                                <span class="w-26px me-1">ATOT</span> | <span
                                                    class="w-26px ms-1">ABN</span>
                                            </div>
                                        </td>
                                        <td class="g-row">
                                            {{ $flight_details['flight']['abn']['day_time'] ?? '--' }}
                                        </td>
                                        <td class="y-row text-start h-10px ps-2">--</td>
                                        <td class="g-row">--</td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table-responsive  pax-bkd-pnl-table" style="width: 31%;margin-left: -5px;">
                                <tbody>
                                    <tr>
                                        <th colspan="4" class="table-heading border-3 border-white border-bottom">
                                            PAX BOOKED - PNL</th>
                                    </tr>
                                    <tr>
                                        <th colspan="1" class="table-heading"></th>
                                        @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                            <th colspan="1" class="table-heading border-3 border-white border-end">
                                                TOTAL</th>
                                        @endif
                                        <th colspan="1" class="table-heading" style="width: 9.5%;">
                                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                                        </th>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] === '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <th colspan="1"
                                                    class="table-heading border-3 border-white border-end text-nowrap"
                                                    style="width: 9.5%;">
                                                    {{ $flight_details['departure_airport']['iata_code'] }}-{{ $item->arrivalAirport->iata_code }}
                                                </th>
                                            @endforeach
                                        @endif
                                    </tr>
                                    <tr>
                                        @if ($flight_details['flight']['capacity_f'] != null)
                                            <td class="y-row text-start ps-2" style="width: 25%;">F</td>
                                        @else
                                            <td class="y-row text-start ps-2" style="width: 25%;"></td>
                                        @endif
                                        @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                            @php
                                                $total_value = 0;
                                                if (
                                                    !empty($flight_details['flight']['sector_ldm']) &&
                                                    $flight_details['flight']['sector_ldm'] != '-'
                                                ) {
                                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                        $total_value += is_numeric($item['pax_a_booked'])
                                                            ? $item['pax_a_booked']
                                                            : 0;
                                                    }
                                                }
                                                $total_value += is_numeric($flight_details['flight']['pax_a_booked'])
                                                    ? $flight_details['flight']['pax_a_booked']
                                                    : 0;
                                            @endphp
                                            <td class="g-row" style="width: 34.5%;">
                                                {{ $total_value == 0 ? '-' : $total_value }}</td>
                                        @endif
                                        <td class="g-row" style="width: 34.5%;">
                                            {{ $flight_details['flight']['pax_a_booked'] == '-' ? '-' : $flight_details['flight']['pax_a_booked'] }}
                                        </td>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row" style="width: 34.5%;">
                                                    {{ isset($item->pax_a_booked) && !empty($item->pax_a_booked) ? $item->pax_a_booked : '-' }}
                                                </td>
                                            @endforeach
                                        @endif
                                    </tr>
                                    <tr>

                                        @if ($flight_details['flight']['capacity_j'] != null)
                                            <td class="y-row text-start ps-2" style="width: 25%;">J</td>
                                        @elseif($flight_details['flight']['capacity_c'] != null)
                                            <td class="y-row text-start ps-2" style="width: 25%;">C</td>
                                        @else
                                            <td class="y-row text-start ps-2" style="width: 25%;"></td>
                                        @endif
                                        @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                            @php
                                                $total_value = 0;
                                                if (
                                                    !empty($flight_details['flight']['sector_ldm']) &&
                                                    $flight_details['flight']['sector_ldm'] != '-'
                                                ) {
                                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                        $total_value += is_numeric($item['pax_c_booked'])
                                                            ? $item['pax_c_booked']
                                                            : 0;
                                                    }
                                                }
                                                $total_value += is_numeric($flight_details['flight']['pax_c_booked'])
                                                    ? $flight_details['flight']['pax_c_booked']
                                                    : 0;
                                            @endphp
                                            <td class="g-row">{{ $total_value == 0 ? '-' : $total_value }}</td>
                                        @endif
                                        <td class="g-row">{{ $flight_details['flight']['pax_c_booked'] }}</td>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row" style="width: 34.5%;">
                                                    {{ isset($item->pax_c_booked) && !empty($item->pax_c_booked) ? $item->pax_c_booked : '-' }}
                                                </td>
                                            @endforeach
                                        @endif
                                    </tr>


                                    <tr>
                                        @if ($flight_details['flight']['capacity_s'] != null)
                                            <td class="y-row text-start ps-2" style="width: 25%;">S</td>
                                        @elseif($flight_details['flight']['capacity_w'] != null)
                                            <td class="y-row text-start ps-2" style="width: 25%;">W</td>
                                        @else
                                            <td class="y-row text-start ps-2" style="width: 25%;"></td>
                                        @endif

                                        {{-- @if ($flight_details['flight']['capacity_s'] == null)
                                        <td class="y-row text-start ps-2">W</td>
                                        @else
                                        <td class="y-row text-start ps-2">S</td>
                                        @endif --}}
                                        @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                            @php
                                                $total_value = 0;
                                                if (
                                                    !empty($flight_details['flight']['sector_ldm']) &&
                                                    $flight_details['flight']['sector_ldm'] != '-'
                                                ) {
                                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                        $total_value += is_numeric($item['pax_w_booked'])
                                                            ? $item['pax_w_booked']
                                                            : 0;
                                                    }
                                                }
                                                $total_value += is_numeric($flight_details['flight']['pax_w_booked'])
                                                    ? $flight_details['flight']['pax_w_booked']
                                                    : 0;
                                            @endphp
                                            <td class="g-row">{{ $total_value == 0 ? '-' : $total_value }}</td>
                                        @endif
                                        <td class="g-row">{{ $flight_details['flight']['pax_w_booked'] }}</td>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row" style="width: 34.5%;">
                                                    {{ isset($item->pax_w_booked) && !empty($item->pax_w_booked) ? $item->pax_w_booked : '-' }}
                                                </td>
                                            @endforeach
                                        @endif
                                    </tr>
                                    <tr>
                                        @if ($flight_details['flight']['capacity_m'] != null)
                                            <td class="y-row text-start ps-2" style="width: 25%;">M</td>
                                        @elseif($flight_details['flight']['capacity_y'] != null)
                                            <td class="y-row text-start ps-2" style="width: 25%;">Y</td>
                                        @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                            <td class="y-row text-start ps-2" style="width: 25%;">Y</td>
                                        @else
                                            <td class="y-row text-start ps-2" style="width: 25%;"></td>
                                        @endif
                                        @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                            @php
                                                $total_value = 0;
                                                if (
                                                    !empty($flight_details['flight']['sector_ldm']) &&
                                                    $flight_details['flight']['sector_ldm'] != '-'
                                                ) {
                                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                        $total_value += is_numeric($item['pax_y_booked'])
                                                            ? $item['pax_y_booked']
                                                            : 0;
                                                    }
                                                }
                                                $total_value += is_numeric($flight_details['flight']['pax_y_booked'])
                                                    ? $flight_details['flight']['pax_y_booked']
                                                    : 0;
                                            @endphp
                                            <td class="g-row">{{ $total_value == 0 ? '-' : $total_value }}</td>
                                        @endif
                                        <td class="g-row">{{ $flight_details['flight']['pax_y_booked'] }}</td>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row" style="width: 34.5%;">
                                                    {{ isset($item->pax_y_booked) && !empty($item->pax_y_booked) ? $item->pax_y_booked : '-' }}
                                                </td>
                                            @endforeach
                                        @endif
                                    </tr>
                                    <tr>
                                        <td class="y-row text-start ps-2">INF</td>
                                        @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                            @php
                                                $total_value = 0;
                                                if (
                                                    !empty($flight_details['flight']['sector_ldm']) &&
                                                    $flight_details['flight']['sector_ldm'] != '-'
                                                ) {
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
                                            <td class="g-row">{{ $total_value == 0 ? '-' : $total_value }}</td>
                                        @endif
                                        <td class="g-row">{{ $flight_details['flight']['pax_inf_booked'] }}</td>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row" style="width: 34.5%;">
                                                    {{ isset($item->pax_inf_booked) && !empty($item->pax_inf_booked) ? $item->pax_inf_booked : '-' }}
                                                </td>
                                            @endforeach
                                        @endif
                                    </tr>
                                    <tr>
                                        <th colspan="4" class="table-heading">PAX - MVT</th>
                                    </tr>
                                    <tr>
                                        <td class="pax-mvt y-row text-start ps-2">PAX</td>
                                        <td class="g-row" colspan="3">
                                            {{ $flight_details['flight']['pax_mvt_total'] ?? 0 }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="pax-mvt y-row text-start ps-2">INF</td>
                                        <td class="g-row" colspan="3">
                                            {{ $flight_details['flight']['pax_mvt_inf'] ?? 0 }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="pax-mvt y-row text-start ps-2">TOTAL</td>
                                        <td class="g-row" colspan="3">
                                            {{ $flight_details['flight']['pax_total'] ?? 0 }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table-responsive pax-bkd-ldm" style="width: 31%;margin-left: -5px;">
                                <tbody>
                                    <tr>
                                        <th colspan="4" class="table-heading border-3 border-white border-bottom">
                                            PAX ACTUAL - LDM</th>
                                    </tr>
                                    @php
                                        $has_sectors = false;
                                        $inner_column_width = '34.5%';
                                        if (
                                            !empty($flight_details['flight']['sector_ldm']) ||
                                            $flight_details['flight']['sector_ldm'] === '-'
                                        ) {
                                            $has_sectors = true;
                                            $inner_column_width = '25%';
                                        }
                                    @endphp
                                    <tr>
                                        <th colspan="1" style="width: {{ $inner_column_width }};"
                                            class="table-heading"></th>
                                        @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                            <th colspan="1" style="width: {{ $inner_column_width }};"
                                                class="table-heading border-3 border-white border-end">TOTAL</th>
                                        @endif
                                        <th colspan="1" style="width: {{ $inner_column_width }};"
                                            class="table-heading flt-stations @if ($has_sectors)  @endif">
                                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                                        </th>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] === '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <th colspan="1" style="width: {{ $inner_column_width }};"
                                                    class="table-heading flt-stations border-3 border-white border-end text-nowrap">
                                                    {{ $flight_details['departure_airport']['iata_code'] }}-{{ $item->arrivalAirport->iata_code }}
                                                </th>
                                            @endforeach
                                        @endif
                                    </tr>
                                    <tr>
                                        @if ($flight_details['flight']['capacity_f'] != null)
                                            <td class="y-row text-start ps-2 pax-ldm-capacity-f`">F</td>
                                        @else
                                            <td class="y-row text-start ps-2 pax-ldm-capacity-f"> </td>
                                        @endif
                                        @php
                                            $total_value = 0;
                                            if (
                                                !empty($flight_details['flight']['sector_ldm']) &&
                                                $flight_details['flight']['sector_ldm'] != '-'
                                            ) {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_a_actual'])
                                                        ? $item['pax_a_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_a_actual'])
                                                ? $flight_details['flight']['pax_a_actual']
                                                : 0;
                                        @endphp
                                        @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                            <td class="g-row" style="width: 34.5%;">
                                                {{ $total_value == 0 ? '-' : $total_value }}</td>
                                        @endif
                                        <td class="g-row" style="width: 34.5%;">
                                            {{ isset($flight_details['flight']['pax_a_actual']) && !empty($flight_details['flight']['pax_a_actual']) ? $flight_details['flight']['pax_a_actual'] : '-' }}
                                        </td>

                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row" style="width: 34.5%;">
                                                    {{ isset($item->pax_a_actual) && !empty($item->pax_a_actual) ? $item->pax_a_actual : '-' }}
                                                </td>
                                            @endforeach
                                        @endif
                                    </tr>
                                    <tr>

                                        @if ($flight_details['flight']['capacity_j'] != null)
                                            <td class="y-row text-start ps-2 pax-ldm-capacity-c">J</td>
                                        @elseif($flight_details['flight']['capacity_c'] != null)
                                            <td class="y-row text-start ps-2 pax-ldm-capacity-c">C</td>
                                        @else
                                            <td class="y-row text-start ps-2 pax-ldm-capacity-c"></td>
                                        @endif
                                        @php
                                            $total_value = 0;
                                            if (
                                                !empty($flight_details['flight']['sector_ldm']) &&
                                                $flight_details['flight']['sector_ldm'] != '-'
                                            ) {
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
                                        @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                            <td class="g-row" style="width: 34.5%;">
                                                {{ $total_value == 0 ? '-' : $total_value }}</td>
                                        @endif
                                        <td class="g-row">
                                            {{ isset($flight_details['flight']['pax_c_actual']) && !empty($flight_details['flight']['pax_c_actual']) ? $flight_details['flight']['pax_c_actual'] : '-' }}
                                        </td>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row" style="width: 34.5%;">
                                                    {{ isset($item->pax_c_actual) && !empty($item->pax_c_actual) ? $item->pax_c_actual : '-' }}
                                                </td>
                                            @endforeach
                                        @endif
                                    </tr>
                                    <tr>
                                        @if ($flight_details['flight']['capacity_w'] != null)
                                            <td class="y-row text-start ps-2 pax-ldm-capacity-w">W</td>
                                        @elseif($flight_details['flight']['capacity_s'] != null)
                                            <td class="y-row text-start ps-2 pax-ldm-capacity-w">S</td>
                                        @else
                                            <td class="y-row text-start ps-2 pax-ldm-capacity-w"></td>
                                        @endif

                                        @php
                                            $total_value = 0;
                                            if (
                                                !empty($flight_details['flight']['sector_ldm']) &&
                                                $flight_details['flight']['sector_ldm'] != '-'
                                            ) {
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
                                        @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                            <td class="g-row" style="width: 34.5%;">
                                                {{ $total_value == 0 ? '-' : $total_value }}</td>
                                        @endif
                                        <td class="g-row">
                                            {{ isset($flight_details['flight']['pax_w_actual']) && !empty($flight_details['flight']['pax_w_actual']) ? $flight_details['flight']['pax_w_actual'] : '-' }}
                                        </td>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row" style="width: 34.5%;">
                                                    {{ isset($item->pax_w_actual) && !empty($item->pax_w_actual) ? $item->pax_w_actual : '-' }}
                                                </td>
                                            @endforeach
                                        @endif
                                    </tr>
                                    <tr>
                                        @if ($flight_details['flight']['capacity_m'] != null)
                                            <td class="y-row text-start ps-2 pax-ldm-capacity-w">M</td>
                                        @elseif($flight_details['flight']['capacity_y'] != null)
                                            <td class="y-row text-start ps-2 pax-ldm-capacity-w">Y</td>
                                        @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                            <td class="y-row text-start ps-2 pax-ldm-capacity-w">Y</td>
                                        @else
                                            <td class="y-row text-start ps-2 pax-ldm-capacity-w"></td>
                                        @endif
                                        @php
                                            $total_value = 0;
                                            if (
                                                !empty($flight_details['flight']['sector_ldm']) &&
                                                $flight_details['flight']['sector_ldm'] != '-'
                                            ) {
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
                                        {{-- {{$flight_details['airline']['flag_mvt_ldm']}} --}}
                                        @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                            <td class="g-row" style="width: 34.5%;">
                                                {{ $total_value == 0 ? '-' : $total_value }}</td>
                                        @endif

                                        @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                            <td class="g-row">
                                                {{ isset($flight_details['flight']['pax_mvt_total']) && !empty($flight_details['flight']['pax_mvt_total']) ? $flight_details['flight']['pax_mvt_total'] : '-' }}
                                            </td>
                                        @else
                                            <td class="g-row">
                                                {{ isset($flight_details['flight']['pax_y_actual']) && !empty($flight_details['flight']['pax_y_actual']) ? $flight_details['flight']['pax_y_actual'] : '-' }}
                                            </td>
                                        @endif
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row" style="width: 34.5%;">
                                                    {{ isset($item->pax_y_actual) && !empty($item->pax_y_actual) ? $item->pax_y_actual : '-' }}
                                                </td>
                                            @endforeach
                                        @endif
                                    </tr>
                                    <tr>
                                        <td class="y-row text-start ps-2 pax-ldm-inf">INF</td>
                                        @php
                                            $total_value = 0;
                                            if (
                                                !empty($flight_details['flight']['sector_ldm']) &&
                                                $flight_details['flight']['sector_ldm'] != '-'
                                            ) {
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
                                        @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                            <td class="g-row" style="width: 34.5%;">
                                                {{ $total_value == 0 ? '-' : $total_value }}</td>
                                        @endif
                                        <td class="g-row">
                                            {{ isset($flight_details['flight']['pax_inf_actual']) && !empty($flight_details['flight']['pax_inf_actual']) ? $flight_details['flight']['pax_inf_actual'] : '-' }}
                                        </td>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row" style="width: 34.5%;">
                                                    {{ isset($item->pax_inf_actual) && !empty($item->pax_inf_actual) ? $item->pax_inf_actual : '-' }}
                                                </td>
                                            @endforeach
                                        @endif
                                    </tr>
                                    <tr>
                                        <td class="y-row text-start ps-2 pax-ldm-ch">CH</td>
                                        @php
                                            $total_value = 0;
                                            if (
                                                !empty($flight_details['flight']['sector_ldm']) &&
                                                $flight_details['flight']['sector_ldm'] != '-'
                                            ) {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_ch_actual'])
                                                        ? $item['pax_ch_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_ch_actual'])
                                                ? $flight_details['flight']['pax_ch_actual']
                                                : 0;
                                        @endphp
                                        @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                            <td class="g-row" style="width: 34.5%;">
                                                {{ $total_value == 0 ? '-' : $total_value }}</td>
                                        @endif
                                        <td class="g-row">
                                            {{ isset($flight_details['flight']['pax_ch_actual']) && !empty($flight_details['flight']['pax_ch_actual']) ? $flight_details['flight']['pax_ch_actual'] : '-' }}
                                        </td>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row" style="width: 34.5%;">
                                                    {{ isset($item->pax_ch_actual) && !empty($item->pax_ch_actual) ? $item->pax_ch_actual : '-' }}
                                                </td>
                                            @endforeach
                                        @endif
                                    </tr>
                                    <tr>
                                        <td class="y-row text-start ps-2 pax-ldm-ad">AD</td>
                                        @php
                                            $total_value = 0;
                                            if (
                                                !empty($flight_details['flight']['sector_ldm']) &&
                                                $flight_details['flight']['sector_ldm'] != '-'
                                            ) {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_adults_actual'])
                                                        ? $item['pax_adults_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_adults_actual'])
                                                ? $flight_details['flight']['pax_adults_actual']
                                                : 0;
                                        @endphp
                                        @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                            <td class="g-row" style="width: 34.5%;">
                                                {{ $total_value == 0 ? '-' : $total_value }}</td>
                                        @endif
                                        <td class="g-row">
                                            {{ isset($flight_details['flight']['pax_adults_actual']) && !empty($flight_details['flight']['pax_adults_actual']) ? $flight_details['flight']['pax_adults_actual'] : '-' }}
                                        </td>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row">{{ $item->pax_adults_actual ?? '-' }}</td>
                                            @endforeach
                                        @endif
                                    </tr>
                                    <tr>
                                        <td class="y-row text-start ps-2 pax-ldm-f">F</td>
                                        @php
                                            $total_value = 0;
                                            if (
                                                !empty($flight_details['flight']['sector_ldm']) &&
                                                $flight_details['flight']['sector_ldm'] != '-'
                                            ) {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_f_actual'])
                                                        ? $item['pax_f_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_f_actual'])
                                                ? $flight_details['flight']['pax_f_actual']
                                                : 0;
                                        @endphp
                                        @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                            <td class="g-row">{{ $total_value == 0 ? '-' : $total_value }}</td>
                                        @endif

                                        <td class="g-row">
                                            {{ isset($flight_details['flight']['pax_f_actual']) && !empty($flight_details['flight']['pax_f_actual']) ? $flight_details['flight']['pax_f_actual'] : '-' }}
                                        </td>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row" style="width: 34.5%;">
                                                    {{ $item->pax_f_actual ?? '-' }}</td>
                                            @endforeach
                                        @endif
                                    </tr>
                                    <tr>
                                        <td class="y-row text-start ps-2 pax-ldm-m">M</td>

                                        @php
                                            $total_value = 0;
                                            if (
                                                !empty($flight_details['flight']['sector_ldm']) &&
                                                $flight_details['flight']['sector_ldm'] != '-'
                                            ) {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_m_actual'])
                                                        ? $item['pax_m_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_m_actual'])
                                                ? $flight_details['flight']['pax_m_actual']
                                                : 0;
                                        @endphp
                                        @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                            <td class="g-row">{{ $total_value == 0 ? '-' : $total_value }}</td>
                                        @endif
                                        <td class="g-row" style="width: 34.5%;">
                                            {{ isset($flight_details['flight']['pax_m_actual']) && !empty($flight_details['flight']['pax_m_actual']) ? $flight_details['flight']['pax_m_actual'] : '-' }}
                                        </td>
                                        @if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row" style="width: 34.5%;">
                                                    {{ isset($item['pax_m_actual']) ? $item['pax_m_actual'] : '-' }}
                                                </td>
                                            @endforeach
                                        @endif
                                    </tr>

                                </tbody>
                            </table>
                            <table class="table-responsive"style="width: 24%;">
                                <tbody>
                                    <tr>
                                        <th colspan="1" class="table-heading"></th>
                                        <th colspan="2" class="table-heading">CARGO PCs/WT</th>
                                    </tr>
                                    <tr>
                                        <td class="y-row text-start ps-2 flt-stations">
                                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                                        </td>
                                        <td class="g-row cargo">
                                            {{ $flight_details['flight']['cargo_pcs'] }}/{{ $flight_details['flight']['cargo'] }}
                                        </td>
                                    </tr>
                                    <tr>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="y-row text-start ps-2">
                                                    {{ $flight_details['departure_airport']['iata_code'] }}-{{ $item->arrivalAirport->iata_code }}
                                                </td>
                                            @endforeach
                                        @endif
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row cargo">
                                                    {{ $item->cargo_pcs }}/{{ $item->cargo }}
                                                </td>
                                            @endforeach
                                        @endif

                                    </tr>

                                    @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                        <tr>
                                            <td class="y-row text-start ps-2">TOTAL</td>
                                            @php
                                                $total_cargo_pcs = 0;
                                                $total_cargo = 0;
                                                if (
                                                    !empty($flight_details['flight']['sector_ldm']) &&
                                                    $flight_details['flight']['sector_ldm'] != '-'
                                                ) {
                                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                        $total_cargo_pcs += is_numeric($item['cargo_pcs'])
                                                            ? $item['cargo_pcs']
                                                            : 0;
                                                        $total_cargo += is_numeric($item['cargo']) ? $item['cargo'] : 0;
                                                    }
                                                }
                                                $total_cargo_pcs += is_numeric($flight_details['flight']['cargo_pcs'])
                                                    ? $flight_details['flight']['cargo_pcs']
                                                    : 0;
                                                $total_cargo += is_numeric($flight_details['flight']['cargo'])
                                                    ? $flight_details['flight']['cargo']
                                                    : 0;
                                            @endphp
                                            <td class="g-row">{{ $total_cargo_pcs }}/{{ $total_cargo }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            <table class="table-responsive" style="width: 15.7%;margin-left: -5px;">
                                <tbody>
                                    <tr>
                                        <th colspan="2" class="table-heading">MAIL PCs/WT</th>
                                    </tr>
                                    <tr>
                                        <td class="g-row mail">
                                            {{ $flight_details['flight']['mail_pcs'] }}/{{ $flight_details['flight']['mail'] }}
                                        </td>
                                    </tr>
                                    <tr>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')

                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row mail">
                                                    {{ $item->mail_pcs }} / {{ $item->mail }}
                                                </td>
                                            @endforeach
                                        @endif

                                    </tr>
                                    @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                        <tr>
                                            @php
                                                $total_mail_pcs = 0;
                                                $total_mail = 0;
                                                if (
                                                    !empty($flight_details['flight']['sector_ldm']) &&
                                                    $flight_details['flight']['sector_ldm'] != '-'
                                                ) {
                                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                        $total_mail_pcs += is_numeric($item['mail_pcs'])
                                                            ? $item['mail_pcs']
                                                            : 0;
                                                        $total_mail += is_numeric($item['mail']) ? $item['mail'] : 0;
                                                    }
                                                }
                                                $total_mail_pcs += is_numeric($flight_details['flight']['mail_pcs'])
                                                    ? $flight_details['flight']['mail_pcs']
                                                    : 0;
                                                $total_mail += is_numeric($flight_details['flight']['mail'])
                                                    ? $flight_details['flight']['mail']
                                                    : 0;
                                            @endphp
                                            <td class="g-row">{{ $total_mail_pcs }}/{{ $total_mail }}</td>
                                        </tr>
                                    @endif

                                </tbody>
                            </table>
                            <table class="table-responsive" style="width: 15.7%;margin-left: -5px;">
                                <tbody>
                                    <tr>
                                        <th colspan="1" class="table-heading">BAGGAGE PCs/WT</th>
                                    </tr>
                                    <tr>

                                        <td class="g-row baggage">
                                            {{ $flight_details['flight']['baggage_pcs'] }}/{{ $flight_details['flight']['baggage'] }}
                                        </td>
                                    </tr>
                                    <tr>

                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')

                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row ">
                                                    {{ $item->baggage_pcs }}/{{ $item->baggage }}
                                                </td>
                                            @endforeach
                                        @endif

                                    </tr>
                                    @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                        <tr>
                                            @php
                                                $total_baggage_pcs = 0;
                                                $total_baggage = 0;
                                                if (
                                                    !empty($flight_details['flight']['sector_ldm']) &&
                                                    $flight_details['flight']['sector_ldm'] != '-'
                                                ) {
                                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                        $total_baggage_pcs += is_numeric($item['baggage_pcs'])
                                                            ? $item['baggage_pcs']
                                                            : 0;
                                                        $total_baggage += is_numeric($item['baggage'])
                                                            ? $item['baggage']
                                                            : 0;
                                                    }
                                                }
                                                $total_baggage_pcs += is_numeric(
                                                    $flight_details['flight']['baggage_pcs'],
                                                )
                                                    ? $flight_details['flight']['baggage_pcs']
                                                    : 0;
                                                $total_baggage += is_numeric($flight_details['flight']['baggage'])
                                                    ? $flight_details['flight']['baggage']
                                                    : 0;
                                            @endphp
                                            <td class="g-row">{{ $total_baggage_pcs }}/{{ $total_baggage }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            <table class="table-responsive" style="width: 15.7%;margin-left: -5px;">
                                <tbody>
                                    <tr>
                                        <th colspan="2" class="table-heading">EIC PCs/WT</th>
                                    </tr>
                                    <tr>
                                        <td class="g-row">
                                            {{ $flight_details['flight']['eic_pcs'] }}/{{ $flight_details['flight']['eic'] }}
                                        </td>
                                    </tr>
                                    <tr>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')

                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row ">
                                                    {{ $item->eic_pcs ? $item->eic_pcs : 0 }}/{{ $item->eic ? $item->eic : 0 }}
                                                </td>
                                            @endforeach
                                        @endif
                                    </tr>
                                    @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                        <tr>
                                            @php
                                                $total_eic = 0;
                                                if (
                                                    !empty($flight_details['flight']['sector_ldm']) &&
                                                    $flight_details['flight']['sector_ldm'] != '-'
                                                ) {
                                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                        $total_eic += is_numeric($item['eic']) ? $item['eic'] : 0;
                                                    }
                                                }
                                                $total_eic += is_numeric($flight_details['flight']['eic'])
                                                    ? $flight_details['flight']['eic']
                                                    : 0;
                                            @endphp
                                            <td class="g-row">{{ $total_eic }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            <table class="table-responsive" style="width: 14.7%;margin-left: -5px;">
                                <tbody>
                                    <tr>
                                        <th colspan="2" class="table-heading">TRANSIT WT</th>
                                    </tr>
                                    <tr>
                                        <td class="g-row">
                                            {{ $flight_details['flight']['transit_pcs'] }}/{{ $flight_details['flight']['transit'] }}
                                        </td>
                                    </tr>
                                    <tr>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')

                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row">
                                                    {{ $item->transit_pcs ? $item->transit_pcs : 0 }}/{{ $item->transit ? $item->transit : 0 }}
                                                </td>
                                            @endforeach
                                        @endif
                                    </tr>
                                    @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                        <tr>
                                            @php
                                                $total_transit = 0;
                                                if (
                                                    !empty($flight_details['flight']['sector_ldm']) &&
                                                    $flight_details['flight']['sector_ldm'] != '-'
                                                ) {
                                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                        $total_transit += is_numeric($item['transit'])
                                                            ? $item['transit']
                                                            : 0;
                                                    }
                                                }
                                                $total_transit += is_numeric($flight_details['flight']['transit'])
                                                    ? $flight_details['flight']['transit']
                                                    : 0;
                                            @endphp
                                            <td class="g-row">{{ $total_transit }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            <table class="table-responsive" style="width: 14.7%;margin-left: -5px;">
                                <tbody>

                                    <tr>
                                        <th colspan="2" class="table-heading">TOTAL</th>
                                    </tr>
                                    <tr>
                                        <td class="g-row">{{ $flight_details['flight']['total_bcem'] }}</td>
                                    </tr>
                                    <tr>
                                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')

                                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                                <td class="g-row ">
                                                    {{ $item->total_dead_weight }}
                                                </td>
                                            @endforeach
                                        @endif
                                    </tr>
                                    @if (!empty($flight_details['flight']['sector_ldm']) and $flight_details['flight']['sector_ldm'] != '[]')
                                        <tr>
                                            @php
                                                $total_dead_weight = 0;
                                                if (
                                                    !empty($flight_details['flight']['sector_ldm']) &&
                                                    $flight_details['flight']['sector_ldm'] != '-'
                                                ) {
                                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                        $total_dead_weight += is_numeric($item['total_dead_weight'])
                                                            ? $item['total_dead_weight']
                                                            : 0;
                                                    }
                                                }
                                                $total_dead_weight += is_numeric(
                                                    $flight_details['flight']['total_bcem'],
                                                )
                                                    ? $flight_details['flight']['total_bcem']
                                                    : 0;
                                            @endphp
                                            <td class="g-row">{{ $total_dead_weight }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            <table class="table-responsive" style="width: 11%;margin-bottom:25px;">
                                <tbody>
                                    <tr>
                                        <th colspan="2" class="table-heading">FUEL INFO</th>
                                    </tr>
                                </tbody>
                                <table class="table-responsive fuel-table" style="width: 11%;">
                                    <tbody>
                                        <tr>
                                            <th colspan="2" class="table-heading">BLOCK</th>
                                        </tr>
                                        <tr>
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
                                            <td class="g-row trip-fuel">
                                                {{ $block }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table-responsive" style="width: 11%;margin-left: -5px;">
                                    <tbody>
                                        <tr>
                                            <th colspan="2" class="table-heading">TAXI </th>
                                        </tr>
                                        <tr>
                                            <td class="g-row">{{ $flight_details['flight']['trcs']['taxi'] }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table-responsive" style="width: 13.5%;margin-left: -5px;">
                                    <tbody>
                                        <tr>
                                            <th colspan="2" class="table-heading">TAKE-OFF FUEL</th>
                                        </tr>
                                        <tr>
                                            <td class="g-row">{{ $flight_details['flight']['trcs']['tof_fuel'] }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table-responsive" style="width: 11%;margin-left: -5px;">
                                    <tbody>
                                        <tr>
                                            <th colspan="2" class="table-heading">TRIP FUEL</th>
                                        </tr>
                                        <tr>
                                            <td class="g-row">{{ $flight_details['flight']['trcs']['trip'] }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table-responsive" style="width: 11%;margin-left: -5px;">
                                    <tbody>
                                        <tr>
                                            <th colspan="2" class="table-heading">E.E.T.</th>
                                        </tr>
                                        <tr>
                                            <td class="g-row">{{ $flight_details['flight']['trcs']['eet'] }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table-responsive" style="width: 11%;margin-left: -5px;">
                                    <tbody>
                                        <tr>
                                            <th colspan="2" class="table-heading">CREW</th>
                                        </tr>
                                        <tr>
                                            <td class="g-row crew">
                                                {{ $flight_details['flight']['crew'] }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table-responsive" style="width: 10.5%;margin-left: -5px;">
                                    <tbody>
                                        <tr>
                                            <th colspan="2" class="table-heading">-</th>
                                        </tr>
                                        <tr>
                                            <td class="g-row">-</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table-responsive" style="width: 10.5%;margin-left: -5px;">
                                    <tbody>
                                        <tr>
                                            <th colspan="2" class="table-heading">-</th>
                                        </tr>
                                        <tr>
                                            <td class="g-row">-</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="clearfix"></div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_1" role="tabpanel">
                        {{-- PRL --}}
                        @forelse($flight_messages->where('message_type','PRL') as $message)
                            <div class="popupYellowBody mt-2 prl-body p-3 mb-2">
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
                            <div class=" mt-2 prl-body p-3 mb-2">No PRL data available</div>
                        @endforelse
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel">
                        {{-- PNL --}}
                        @forelse($flight_messages->where('message_type','PNL') as $message)
                            <div class="popupYellowBody mt-2  p-3 mb-2">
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
                            <div class=" mt-2 p-3 mb-2" style="background: white">No PNL data available</div>
                        @endforelse
                    </div>
                    <div class="tab-pane fade " id="kt_tab_pane_3" role="tabpanel">
                        {{-- LDM --}}
                        @forelse($flight_messages->where('message_type','LDM') as $message)
                            <div class="popupYellowBody mt-2 ldm-body p-3 mb-2">
                                {!! nl2br(utf8_decode($message['message'])) !!}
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
                            <div class=" mt-2 ldm-body p-3 mb-2">No LDM data available</div>
                        @endforelse
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_4" role="tabpanel">
                        {{-- MVT --}}
                        <div class="row mt-3">
                            <div class="col">
                                <div class="upperHead d-flex">
                                    <div class="square1 mt-1"></div> &nbsp;- Departure
                                </div>
                                <div id="departure-msg">
                                    @forelse($flight_messages->whereIn('message_type',['MVT','MVA'])->where('is_arrival',0) as $mvt_message)
                                        <div class="departureBody p-3 mb-2" style="position: relative;">
                                            {!! nl2br($mvt_message['message']) !!}
                                            @if ($mvt_message['merge_message'])
                                                <hr>
                                                Source: {{ $mvt_message['merge_message']['source'] }}<br>
                                                Received: {{ $mvt_message['merge_message']['received_datetime'] }}<br>
                                                Updated:
                                                {{ _format_date($mvt_message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                                            @endif
                                            <hr>
                                            Source: {{ $mvt_message['source'] }}<br>
                                            Received: {{ $mvt_message['received_datetime'] }}<br>
                                            Updated: {{ _format_date($mvt_message['updated_at'], 'Y-m-d H:i:s') }}

                                        </div>
                                    @empty
                                    @endforelse
                                </div>
                            </div>
                            <div class="col">
                                <div class="upperHead d-flex">
                                    <div class="square2 mt-1"></div>&nbsp; - Arrival
                                </div>
                                <div id="arrival-msg">
                                    @forelse($flight_messages->whereIn('message_type',['MVT','MVA'])->where('is_arrival',1) as $mvt_message)
                                        <div class="arrivalBody p-3 mb-2" style="position: relative;">
                                            {!! nl2br($mvt_message['message']) !!}
                                            @if ($mvt_message['merge_message'])
                                                <hr>
                                                Source: {{ $mvt_message['merge_message']['source'] }}<br>
                                                Received: {{ $mvt_message['merge_message']['received_datetime'] }}<br>
                                                Updated:
                                                {{ _format_date($mvt_message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                                            @endif
                                            <hr>
                                            Source: {{ $mvt_message['source'] }}<br>
                                            Received: {{ $mvt_message['received_datetime'] }}<br>
                                            Updated: {{ _format_date($mvt_message['updated_at'], 'Y-m-d H:i:s') }}
                                            <hr>
                                        </div>
                                    @empty
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_5" role="tabpanel">
                        {{-- LIR --}}
                        @forelse($flight_messages->where('message_type','LIR') as $message)
                            <div class="popupYellowBody mt-2 lir-body p-3 mb-2">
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
                    <div class="tab-pane fade" id="kt_tab_pane_6" role="tabpanel">
                        {{-- LDS --}}
                        @forelse($flight_messages->where('message_type','LDS') as $message)
                            <div class="popupYellowBody mt-2 lds-body p-3 mb-2">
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
                    <div class="tab-pane fade" id="kt_tab_pane_7" role="tabpanel">
                        {{-- NOTOC --}}
                        @forelse($flight_messages->where('message_type','NOTOC') as $message)
                            <div class="popupYellowBody mt-2 notoc-body p-3 mb-2">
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
                            <div class=" mt-2 notoc-body p-3 mb-2">No NOTOC data available</div>
                        @endforelse
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_8" role="tabpanel">
                        {{-- CPM --}}
                        @forelse($flight_messages->where('message_type','CPM') as $message)
                            <div class="popupYellowBody mt-2 cpm-body p-3 mb-2">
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
                    <div class="tab-pane fade" id="kt_tab_pane_9" role="tabpanel">
                        {{-- PAL CAL --}}
                        @forelse($flight_messages->whereIn('message_type',['PAL','CAL']) as $message)
                            <div class="arrivalBody p-3 mb-2">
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
                            <div class=" mt-2 pal-body p-3 mb-2">No PAL/CAL data available</div>
                        @endforelse
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_10" role="tabpanel">
                        {{-- PSM --}}
                        @forelse($flight_messages->where('message_type','PSM') as $message)
                            <div class="arrivalBody p-3 mb-2">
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
                            <div class=" mt-2 psm-body p-3 mb-2">No PSM data available</div>
                        @endforelse
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_11" role="tabpanel">
                        {{-- PTM --}}
                        @forelse($flight_messages->where('message_type','PTM') as $message)
                            <div class="arrivalBody p-3 mb-2">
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
                            <div class=" mt-2 ptm-body p-3 mb-2">No PTM data available</div>
                        @endforelse
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_12" role="tabpanel">
                        {{-- UCM --}}
                        @forelse($flight_messages->where('message_type','UCM') as $message)
                            <div class="arrivalBody p-3 mb-2">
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
                            <div class=" mt-2 ucm-body p-3 mb-2">No UCM data available</div>
                        @endforelse
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_13" role="tabpanel">
                        {{-- TPM --}}
                        @forelse($flight_messages->where('message_type','TPM') as $message)
                            <div class="arrivalBody p-3 mb-2">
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
                            <div class=" mt-2 tpm-body p-3 mb-2">No TPM data available</div>
                        @endforelse
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_14" role="tabpanel">
                        {{-- CREW --}}
                        @forelse($flight_messages->where('message_type','CREW') as $message)
                            <div class="arrivalBody p-3 mb-2">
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
                            <div class=" mt-2 crew-body p-3 mb-2">No CREW data available</div>
                        @endforelse
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_15" role="tabpanel">
                        {{-- OTHS --}}
                        @forelse($flight_messages->where('message_type','OTHS') as $message)
                            <div class="arrivalBody p-3 mb-2">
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
                            <div class=" mt-2 oths-body p-3 mb-2">No OTHS data available</div>
                        @endforelse
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_16" role="tabpanel">
                        {{-- SOD --}}
                        @forelse($flight_messages->where('message_type','SOD') as $message)
                            <div class="arrivalBody p-3 mb-2">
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
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12 staff-container p-0 mh-500px min-h-175px" data-type="">
                                        <table class="table-responsive border-bottom w-100 tableStandard">
                                            <thead>
                                                <tr>
                                                    <th class="fw-bold text-center fs-6 text-dark bg-gray-200">SLA
                                                    </th>
                                                    <th class="fw-bold text-center fs-6 text-dark bg-gray-200">
                                                        Staff</th>
                                                    <th class="fw-bold text-center fs-6 text-dark bg-gray-200">
                                                        Start Time</th>
                                                    <th class="fw-bold text-center fs-6 text-dark bg-gray-200">
                                                        Release Time</th>
                                                    <th class="fw-bold text-center fs-6 text-dark bg-gray-200">
                                                        Duration</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="bgLightYellow ">
                                                    <td><span
                                                            class="label font-sm label-warning-ActStaff rounded p-1 text-light fw-normal fs-9   ">CKIN</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9">DEPARTURE</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Required :
                                                            1</span>
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">
                                                            06:30</span>
                                                    </td>
                                                </tr>
                                                <tr class="bgLightGrey">
                                                    <td class="">1
                                                    </td>
                                                    <td>
                                                        DUS - Jane Moris
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">
                                                            06:30</span>
                                                    </td>
                                                </tr>
                                                <tr class="bgLightGrey">
                                                    <td rowspan="2">2
                                                    </td>
                                                    <td rowspan="2">
                                                        DUS - Ali Haq
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>

                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>

                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">
                                                            06:30</span>

                                                    </td>
                                                </tr>
                                                <tr class="bgLightGrey">
                                                    <td>
                                                        <span class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9 ms-10">ACT</span>
                                                        <span class="label mt-2 fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9 ms-10">ACT</span>
                                                        <span class="label mt-2 fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>
                                                    </td>
                                                    <td>
                                                        <span  class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9 ms-10">ACT</span>
                                                        <span class="label mt-2 fw-bold fs-9 text-dark ps-3">
                                                            06:30</span>
                                                    </td>
                                                </tr>
                                                <tr class="bgLightYellow ">
                                                    <td><span
                                                            class="label font-sm label-warning-ActStaff rounded p-1 text-light fw-normal fs-9   ">GATE</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9">DEPARTURE</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Required :
                                                            0</span>
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">
                                                            06:30</span>
                                                    </td>
                                                </tr>
                                                <tr class="bgLightYellow ">
                                                    <td><span
                                                            class="label font-sm label-warning-ActStaff rounded p-1 text-light fw-normal fs-9   ">ADMIN</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9">DEPARTURE</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Required :
                                                            1</span>
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">
                                                            06:30</span>
                                                    </td>
                                                </tr>
                                                <tr class="bgLightGrey">
                                                    <td>1
                                                    </td>
                                                    <td>
                                                        DUS - Jane Moris
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">
                                                            06:30</span>
                                                    </td>
                                                </tr>
                                                <tr class="bgLightGrey">
                                                    <td rowspan="2">2
                                                    </td>
                                                    <td rowspan="2">
                                                        DUS - Ali Haq
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>

                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>

                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                        <span class="label fw-bold fs-9 text-dark ps-3">
                                                            06:30</span>

                                                    </td>
                                                </tr>
                                                <tr class="bgLightGrey">
                                                    <td>
                                                        <span class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9 ms-10">ACT</span>
                                                        <span class="label mt-2 fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>
                                                    </td>
                                                    <td>
                                                        <span class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9 ms-10">ACT</span>
                                                        <span class="label mt-2 fw-bold fs-9 text-dark ps-3">Aug 28,
                                                            06:30</span>
                                                    </td>
                                                    <td>
                                                        <span  class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9 ms-10">ACT</span>
                                                        <span class="label mt-2 fw-bold fs-9 text-dark ps-3">
                                                            06:30</span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_17" role="tabpanel">
                        {{-- SOD --}}
                        @forelse($flight_messages->where('message_type','ACDM') as $message)
                            <div class="arrivalBody p-3 mb-2">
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
                            <div class=" mt-2 acdm-body p-3 mb-2">No ACDM data available</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
