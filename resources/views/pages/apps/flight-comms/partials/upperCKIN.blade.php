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
                <div class="greysmallFeild fs-8 text-start border-0 ps-2 w-100 h-20px">
                    {{ $flight_details['flight']['call_sign'] }}
                </div>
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
                    {{ $flight_details['flight']['gate'] }}</div>
            </div>
            <div class="col">
                <label class="ps-2 fs-8">Stand</label>
                <div class="greysmallFeild fs-8 text-start border-0 ps-2">
                    {{ $flight_details['flight']['pos'] }}</div>
            </div>
            <div class="col">
                <label class="ps-2 fs-8">Baggage Belt</label>
                <div class="greysmallFeild fs-8 text-start border-0 ps-2">
                    {{ $flight_details['flight']['baggage'] }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-lg-6 col-sm-6 mt-3 pe-4">
            <div class="tables-structure tabLowerTrc1 min-h-125px m-0 ps-0">
                <div class="mt-n6 ps-1 ms-6 bg-white fs-8 w-55px">Staff Info</div>
                <div class="row w-100 ms-1 mt-2">
                    <div class="col d-flex p-0">
                        <div class="fs-9 w-100px ps-6 mb-0">CKIN</div>
                        <div class="input-field width88 checkinUpperField fs-8 min-h-20px border-0"
                            style="margin-top: -0.15rem">
                            @php

                                $selectedStaffNames = $lastCkin
                                    ? json_decode($lastCkin->ckin_staff_names, true) ?? []
                                    : [];
                                //                                $selectedStaffNames = $staffs
                                //                                    ->whereIn('id', $selectedStaffIds)
                                //                                    ->pluck('name')
                                //                                    ->toArray();
                            @endphp
                            {{ implode(', ', $selectedStaffNames) }}
                        </div>
                    </div>
                </div>
                <div class="row w-100 ms-1 mt-2">
                    <div class="col d-flex p-0">
                        <div class="fs-9 w-100px ps-6 mb-0">GATE</div>
                        <div class="input-field width88 checkinUpperField fs-8 min-h-20px border-0"
                            style="margin-top: -0.15rem">
                            @php
                                $selectedStaffNames = $lastCkin
                                    ? json_decode($lastCkin->gate_staff_names, true) ?? []
                                    : [];
                            @endphp
                            {{ implode(', ', $selectedStaffNames) }}
                        </div>
                    </div>
                </div>
                <div class="row w-100 ms-1 mt-2">
                    <div class="col d-flex p-0">
                        <div class="fs-9 w-100px ps-6 mb-0">GATE SPVR</div>
                        <div class="input-field width88 checkinUpperField fs-8 min-h-20px border-0"
                             style="margin-top: -0.15rem">
                            @php
                                $selectedStaffNames = $lastCkin
                                    ? json_decode($lastCkin->gate_spvr_staff_names, true) ?? []
                                    : [];
                            @endphp
                            {{ implode(', ', $selectedStaffNames) }}
                        </div>
                    </div>
                </div>

                <div class="row w-100 ms-1 mt-2">
                    <div class="col d-flex p-0">
                        <div class="fs-9 w-100px ps-6 mb-0 w-75px">SPVR</div>
                        <div class="input-field width88 me-1 checkinUpperField fs-8 min-h-20px border-0"
                            style="margin-top: -0.15rem">
                            @php
                                $selectedStaffNames = $lastCkin ? json_decode($lastCkin->spvr_names, true) ?? [] : [];
                            @endphp
                            {{ implode(', ', $selectedStaffNames) }}
                        </div>
                    </div>
                </div>
                <div class="row w-100 ms-1 mt-2">
                    <div class="col d-flex p-0">
                        <div class="fs-9 w-100px ps-6 mb-0">SPVR RMKS</div>
                        <div class="input-field width88 checkinUpperField fs-8 min-h-20px border-0"
                            style="margin-top: -0.15rem">
                            {{ !empty($lastCkin) ? $lastCkin->spvr_remark : '' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-sm-6 mt-3 ps-4">
            <div class="tables-structure tabLowerTrc1 min-h-125px pt-2 m-0 p-0">
                <div class="mt-n5 ps-1 ms-6 bg-white fs-8 w-55px">CKIN Info</div>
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
                    <div class="col-lg-6 col-sm-6 d-flex">
                        <label class="fs-9 w-125px text-end pe-2">CKIN DESK No.</label>
                        <div
                            class="input-field  border-bottom border-white border-4 ps-4 greysmallFeild w-50px fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->desk_no : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex">
                        <label class="fs-9 w-125px text-end pe-2">No OF CKIN DESK USED</label>
                        <div
                            class="input-field border-bottom border-white border-4 ps-4 greysmallFeild w-50px fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->desk_used : '' }}
                        </div>
                    </div>

                    <div class="col-lg-6 col-sm-6 d-flex">
                        <label class="fs-9 w-125px text-end pe-2">CKIN OPENED</label>
                        <div
                            class="input-field border-bottom border-white border-4 ps-4 greysmallFeild w-50px fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->ckin_opened : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex">
                        <label class="fs-9 w-125px text-end pe-2">CKIN CLOSED</label>
                        <div
                            class="input-field border-bottom border-white border-4 ps-4 greysmallFeild w-50px fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->ckin_closed : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex">
                        <label class="fs-9 w-125px text-end pe-2">GATE OPENED</label>
                        <div
                            class="input-field border-bottom border-white border-4 ps-4 greysmallFeild w-50px fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->gate_opened : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex">
                        <label class="fs-9 w-125px text-end pe-2">GATE CLOSED</label>
                        <div
                            class="input-field border-bottom border-white border-4 ps-4 greysmallFeild w-50px fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->gate_opened : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex">
                        <label class="fs-9 w-125px text-end pe-2">BOARDING STARTED</label>
                        <div
                            class="input-field border-bottom border-white border-4 ps-4 greysmallFeild w-50px fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->bdg_started : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex">
                        <label class="fs-9 w-125px text-end pe-2">BOARDING COMPLETED</label>
                        <div
                            class="input-field border-bottom border-white border-4 ps-4 greysmallFeild w-50px fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->bdg_completed : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex">
                        <label class="fs-9 w-125px text-end pe-2">ALL MATERIAL SECURED CKIN</label>
                        <div
                            class="input-field w-50px border-bottom border-white border-4 ps-4 greysmallFeild fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->secured_at_ckin : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex">
                        <label class="fs-9 w-125px text-end pe-2">ALL MATERIAL SECURED GATE</label>
                        <div
                            class="input-field w-50px border-bottom border-white border-4 ps-4 greysmallFeild fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->secured_at_gate : '' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="row">
        <div class="col-lg-8 col-sm-6 mt-6 pe-4">
            <div class="upperckinTable tables-structure tabLowerTrc1 min-h-200px py-0 m-0 ps-0">
                <div class="mt-n3 ps-1 ms-6 bg-white fs-8 w-80px">
                    Flight Briefing
                </div>
                <table class="w-100 border-0">
                    <tbody>
                        <tr>
                            <td class="px-3 py-4 border border-0 position-relative">
                                <div class="textWrap fs-9 ps-4">
                                    SPECIALS: &nbsp;&nbsp;&nbsp;
                                    {{ $flight_details['flight']['flight_special'] }}
                                </div>
                            </td>
                        </tr>
                        <tr class=" borderborder-0">
                            <td class="px-3 py-4 border border-0 position-relative">
                                <div class="textWrap fs-9 ps-4">
                                    BOOKING STATUS: &nbsp;&nbsp;&nbsp;
                                    {{ $flight_details['flight']['flight_booking_status'] }}
                                </div>
                            </td>
                        </tr>
                        <tr class="border border-0">
                            <td class="px-3 py-4 border border-0 position-relative">
                                <div class="textWrap fs-9 ps-4">
                                    SCHEDULE INFO: &nbsp;&nbsp;&nbsp;
                                    {{ $flight_details['flight']['flight_schedule_info'] }}
                            </td>
                        </tr>
                        <tr class="border border-0">
                            <td class="px-3 py-4 border border-0 position-relative">
                                <div class="textWrap fs-9 ps-4">
                                    DOCS CHECK: &nbsp;&nbsp;&nbsp;
                                    {{ $flight_details['flight']['flight_docs_check'] }}
                            </td>
                        </tr>
                        <tr class="border border-0">
                            <td class="px-3 py-4 border border-0 position-relative">
                                <div class="textWrap fs-9 ps-4">
                                    RAMP (SPECIAL): &nbsp;&nbsp;&nbsp;
                                    {{ $flight_details['flight']['flight_ramp'] }}
                                </div>
                            </td>
                        </tr>
                        <tr class="border border-0">
                            <td class="p-3 border border-0 position-relative">
                                <div class="textWrap fs-9 ps-4">
                                    OTHERS: &nbsp;&nbsp;&nbsp;
                                    {{ $flight_details['flight']['flight_other'] }}
                            </td>
                        </tr>
                        <tr class="border border-0">
                            <td class="b-row py-0 border border-0">
                                <button class="submitButton float-end me-2" data-bs-toggle="modal" type="button"
                                    data-bs-target="#kt_modal_scrollable_1">View
                                    More</button>
                                <div class="modal fade" tabindex="-1" id="kt_modal_scrollable_1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header darkbluebg text-white px-2 py-0">
                                                <h5 class="modal-title fs-6 text-white fw-bold">
                                                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                                                   Flight Briefing
                                                </h5>
                                                <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
                                                    aria-label="Close">
                                                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                                </button>
                                            </div>

                                            <div class="modal-body m-3 mt-0 py-0">

                                                <div class="tables-structure tabLowerTrc1 min-h-70px ms-2 me-0 my-6">
                                                    <div class="mt-n6 ps-1 ms-2 bg-white fs-7 w-70px">SPECIALS</div>
                                                    <p class="text-wrap fs-7 ps-2">
                                                        {{ $flight_details['flight']['flight_special'] }}<br>
                                                    </p>
                                                </div>

                                                <div class="tables-structure tabLowerTrc1 min-h-70px ms-2 me-0 my-6">
                                                    <div class="mt-n6 ps-1 ms-2 bg-white fs-7 w-115px">BOOKING STATUS
                                                    </div>
                                                    <p class="text-wrap fs-7 ps-2">
                                                        {{ $flight_details['flight']['flight_booking_status'] }}<br>
                                                    </p>
                                                </div>

                                                <div class="tables-structure tabLowerTrc1 min-h-70px ms-2 me-0 my-6">
                                                    <div class="mt-n6 ps-1 ms-2 bg-white fs-7"style="width:108px" >SCHEDULE INFO
                                                    </div>
                                                    <p class="text-wrap fs-7 ps-2">
                                                        {{ $flight_details['flight']['flight_schedule_info'] }}<br>
                                                    </p>
                                                </div>

                                                <div class="tables-structure tabLowerTrc1 min-h-70px ms-2 me-0 my-6">
                                                    <div class="mt-n6 ps-1 ms-2 bg-white fs-7 w-90px">DOCS CHECK</div>
                                                    <p class="text-wrap fs-7 ps-2">
                                                        {{ $flight_details['flight']['flight_docs_check'] }}<br></p>
                                                </div>

                                                <div class="tables-structure tabLowerTrc1 min-h-70px ms-2 me-0 my-6">
                                                    <div class="mt-n6 ps-1 ms-2 bg-white fs-7"style="width:108px" >RAMP (SPECIAL)
                                                    </div>
                                                    <p class="text-wrap fs-7 ps-2">
                                                        {{ $flight_details['flight']['flight_ramp'] }}<br>
                                                    </p>
                                                </div>

                                                <div class="tables-structure tabLowerTrc1 min-h-70px ms-2 me-0 my-6">
                                                    <div class="mt-n6 ps-1 ms-2 bg-white fs-7 w-60px">OTHERS</div>
                                                    <p class="text-wrap fs-7 ps-2">
                                                        {{ $flight_details['flight']['flight_other'] }}</p>
                                                </div>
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
        <div class="col-lg-4 col-sm-6 mt-6 ps-4">
            <div class=" tables-structure tabLowerTrc1 min-h-200px m-0 ps-0">
                <div class="mt-n6 ps-1 ms-6 bg-white fs-8 w-80px">
                    Total Onboard
                </div>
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
                            <td class="d-flex pt-6 fs-xxl-3 fs-lg-5 fw-bolder text-danger ps-7">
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
                            <td class="d-flex pt-2 fs-xxl-3 fs-lg-5 fw-bolder text-danger ps-7">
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
    <div class="row w-100 ms-0 mt-3">
        <div class="col-lg-4 col-sm-6 ps-0 mt-3">
            <div class="upperckinTable tables-structure tabLowerTrc1 min-h-75px m-0 ps-0">
                <div class="mt-n6 ps-1 ms-6 bg-white fs-8 w-80px">Configuration</div>
                <div class="d-flex justify-content-center">
                    <table>
                        <thead>
                            @if ($flight_details['flight']['capacity_f'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">F</th>
                            @else
                                <th class="text-center fs-8 fw-semibold ps-2 d-none"></th>
                            @endif

                            @if ($flight_details['flight']['capacity_j'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">J</th>
                            @elseif($flight_details['flight']['capacity_c'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">C</th>
                            @else
                                <td class="d-none"></td>
                            @endif
                            @if ($flight_details['flight']['capacity_s'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">S</th>
                            @elseif($flight_details['flight']['capacity_w'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">W</th>
                            @else
                                <td class="border-0 d-none"></td>
                            @endif

                            @if ($flight_details['flight']['capacity_m'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">M</th>
                            @elseif($flight_details['flight']['capacity_y'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">Y</th>
                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                <th class="text-center fs-8 fw-semibold ps-2">Y</th>
                            @else
                                <td class="d-none"></td>
                            @endif
                            <th class="text-center fs-8 fw-semibold ps-2">Total</th>

                        </thead>
                        <tbody>
                            <tr>
                                @if ($flight_details['flight']['capacity_f'] != null)
                                    <td class="border-bottom border-white border-3 ps-2">
                                        <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                            {{ $flight_details['flight']['capacity_f'] }}
                                        </div>
                                    </td>
                                @else
                                    <td class="text-center fs-8 fw-semibold d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_j'] != null)
                                    <td class="border-bottom border-white border-3 ps-2">
                                        <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                            {{ $flight_details['flight']['capacity_j'] }}
                                        </div>

                                    </td>
                                @elseif($flight_details['flight']['capacity_c'] != null)
                                    <td class="border-bottom border-white border-3 ps-2">
                                        <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                            {{ $flight_details['flight']['capacity_c'] }}
                                        </div>
                                    </td>
                                @else
                                    <td class="d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_s'] != null)
                                    <td class="border-bottom border-white border-3 ps-2">
                                        <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                            {{ $flight_details['flight']['capacity_s'] }}
                                        </div>
                                    </td>
                                @elseif($flight_details['flight']['capacity_w'] != null)
                                    <td class="border-bottom border-white border-3 ps-2">
                                        <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                            {{ $flight_details['flight']['capacity_w'] }}
                                        </div>
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_m'] != null)
                                    <td class="border-bottom border-white border-3 ps-2">
                                        @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                            @if ($flight_details['flight']['capacity_y'] != null)
                                                <div
                                                    class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                                    {{ $flight_details['flight']['capacity_y'] }}
                                                </div>
                                            @endif
                                        @else
                                            @if ($flight_details['flight']['capacity_m'] == null)
                                                <div
                                                    class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                                    {{ $flight_details['flight']['capacity_y'] }}
                                                </div>
                                            @elseif ($flight_details['flight']['capacity_m'] != null)
                                                <div
                                                    class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                                    {{ $flight_details['flight']['capacity_m'] }}
                                                </div>
                                            @endif
                                        @endif
                                    </td>
                                @elseif($flight_details['flight']['capacity_y'] != null)
                                    <td class="border-bottom border-white border-3 ps-2">
                                        @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                            @if ($flight_details['flight']['capacity_y'] != null)
                                                <div
                                                    class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                                    {{ $flight_details['flight']['capacity_y'] }}
                                                </div>
                                            @endif
                                        @else
                                            @if ($flight_details['flight']['capacity_m'] == null)
                                                <div
                                                    class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                                    {{ $flight_details['flight']['capacity_y'] }}
                                                </div>
                                            @elseif ($flight_details['flight']['capacity_m'] != null)
                                                <div
                                                    class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                                    {{ $flight_details['flight']['capacity_m'] }}
                                                </div>
                                            @endif
                                        @endif
                                    </td>
                                @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                    <td class="border-bottom border-white border-3 ps-2">
                                        @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                            @if ($flight_details['flight']['capacity_y'] != null)
                                                <div
                                                    class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                                    {{ $flight_details['flight']['capacity_y'] }}
                                                </div>
                                            @endif
                                        @else
                                            @if ($flight_details['flight']['capacity_m'] == null)
                                                <div
                                                    class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                                    {{ $flight_details['flight']['capacity_y'] }}
                                                </div>
                                            @elseif ($flight_details['flight']['capacity_m'] != null)
                                                <div
                                                    class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                                    {{ $flight_details['flight']['capacity_m'] }}
                                                </div>
                                            @endif
                                        @endif
                                    </td>
                                @else
                                    <td class="d-none"></td>
                                @endif
                                <td class="border-bottom border-white border-3 ps-2">
                                    @php
                                        $f = (int) ($flight_details['flight']['capacity_f'] ?? 0);
                                        $j = (int) ($flight_details['flight']['capacity_j'] ?? 0);
                                        $c = (int) ($flight_details['flight']['capacity_c'] ?? 0);
                                        $s = (int) ($flight_details['flight']['capacity_s'] ?? 0);
                                        $w = (int) ($flight_details['flight']['capacity_w'] ?? 0);
                                        $m = (int) ($flight_details['flight']['capacity_m'] ?? 0);
                                        $y = (int) ($flight_details['flight']['capacity_y'] ?? 0);

                                        // Pick business class
                                        $business = $j != 0 ? $j : $c;

                                        // Pick premium economy
                                        $premium = $s != 0 ? $s : $w;

                                        // Economy selection
                                        if ($flight_details['airline']['flag_mvt_ldm'] == 1 && $y != 0) {
                                            $economy = $y;
                                        } elseif ($m != 0) {
                                            $economy = $m;
                                        } elseif ($y != 0) {
                                            $economy = $y;
                                        } else {
                                            $economy = 0;
                                        }

                                        $total_capacity = $f + $business + $premium + $economy;
                                    @endphp

                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $total_capacity }}
                                    </div>
                                </td>

                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6 mt-3">
            <div class="upperckinTable tables-structure tabLowerTrc1 min-h-75px ms-2 m-0 ps-0">
                <div class="mt-n6 ps-1 ms-6 bg-white fs-8 w-70px">Booked Pax</div>
                <div class="d-flex justify-content-center">
                    <table>
                        <thead>
                            @if ($flight_details['flight']['capacity_f'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">F</th>
                            @else
                                <th class="text-center fs-8 fw-semibold ps-2 d-none"></th>
                            @endif

                            @if ($flight_details['flight']['capacity_j'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">J</th>
                            @elseif($flight_details['flight']['capacity_c'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">C</th>
                            @else
                                <td class="d-none"></td>
                            @endif
                            @if ($flight_details['flight']['capacity_s'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">S</th>
                            @elseif($flight_details['flight']['capacity_w'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">W</th>
                            @else
                                <td class="border-0 d-none"></td>
                            @endif

                            @if ($flight_details['flight']['capacity_m'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">M</th>
                            @elseif($flight_details['flight']['capacity_y'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">Y</th>
                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                <th class="text-center fs-8 fw-semibold ps-2">Y</th>
                            @else
                                <td class="d-none"></td>
                            @endif
                            <th class="text-center fs-8 fw-semibold ps-2">INF</th>

                        </thead>
                        <tbody>
                            @if ($flight_details['flight']['capacity_f'] != null)
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $flight_details['flight']['pax_a_booked'] ?? '-' }}
                                    </div>
                                </td>
                            @else
                                <th class="text-center fs-8 fw-semibold ps-2 d-none"></th>
                            @endif
                            @if ($flight_details['flight']['capacity_j'] != null)
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $flight_details['flight']['pax_c_booked'] ?? '-' }}
                                    </div>
                                </td>
                            @elseif($flight_details['flight']['capacity_c'] != null)
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $flight_details['flight']['pax_c_booked'] ?? '-' }}
                                    </div>
                                </td>
                            @else
                                <td class="d-none"></td>
                            @endif
                            @if ($flight_details['flight']['capacity_s'] != null)
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $flight_details['flight']['pax_w_booked'] ?? '-' }}
                                    </div>
                                </td>
                            @elseif($flight_details['flight']['capacity_w'] != null)
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $flight_details['flight']['pax_w_booked'] ?? '-' }}
                                    </div>
                                </td>
                            @else
                                <td class="border-0 d-none"></td>
                            @endif
                            @if ($flight_details['flight']['capacity_m'] != null)
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $flight_details['flight']['pax_y_booked'] ?? '-' }}
                                    </div>
                                </td>
                            @elseif($flight_details['flight']['capacity_y'] != null)
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $flight_details['flight']['pax_y_booked'] ?? '-' }}
                                    </div>
                                </td>
                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $flight_details['flight']['pax_y_booked'] ?? '-' }}
                                    </div>
                                </td>
                            @else
                                <td class="d-none"></td>
                            @endif

                            <td class="ps-2">
                                <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $flight_details['flight']['pax_inf_booked'] ?? '-' }}
                                </div>
                            </td>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6 pe-0 mt-3">
            <div class="upperckinTable tables-structure tabLowerTrc1 min-h-75px ms-2 my-0 me-0 ps-0">
                <div class="mt-n6 ps-1 ms-6 bg-white fs-8 w-60px">Actual Pax</div>
                <div class="d-flex justify-content-center">
                    <table>
                        <thead>
                            @if ($flight_details['flight']['capacity_f'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">F</th>
                            @else
                                <th class="text-center fs-8 fw-semibold ps-2 d-none"></th>
                            @endif

                            @if ($flight_details['flight']['capacity_j'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">J</th>
                            @elseif($flight_details['flight']['capacity_c'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">C</th>
                            @else
                                <td class="d-none"></td>
                            @endif
                            @if ($flight_details['flight']['capacity_s'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">S</th>
                            @elseif($flight_details['flight']['capacity_w'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">W</th>
                            @else
                                <td class="border-0 d-none"></td>
                            @endif

                            @if ($flight_details['flight']['capacity_m'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">M</th>
                            @elseif($flight_details['flight']['capacity_y'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">Y</th>
                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                <th class="text-center fs-8 fw-semibold ps-2">Y</th>
                            @else
                                <td class="d-none"></td>
                            @endif
                            <th class="text-center fs-8 fw-semibold ps-2">INF</th>
                            <th class="text-center fs-8 fw-semibold ps-2">JMP</th>

                        </thead>
                        <tbody>
                            @if ($flight_details['flight']['capacity_f'] != null)
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $flight_details['flight']['pax_a_actual'] ?? '-' }}
                                    </div>
                                </td>
                            @else
                                <th class="text-center fs-8 fw-semibold ps-2 d-none"></th>
                            @endif
                            @if ($flight_details['flight']['capacity_j'] != null)
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $flight_details['flight']['pax_c_actual'] ?? '-' }}
                                    </div>
                                </td>
                            @elseif($flight_details['flight']['capacity_c'] != null)
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $flight_details['flight']['pax_c_actual'] ?? '-' }}
                                    </div>
                                </td>
                            @else
                                <td class="d-none"></td>
                            @endif
                            @if ($flight_details['flight']['capacity_s'] != null)
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $flight_details['flight']['pax_w_actual'] ?? '-' }}
                                    </div>
                                </td>
                            @elseif($flight_details['flight']['capacity_w'] != null)
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $flight_details['flight']['pax_w_actual'] ?? '-' }}
                                    </div>
                                </td>
                            @else
                                <td class="border-0 d-none"></td>
                            @endif
                            @if ($flight_details['flight']['capacity_m'] != null)
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $flight_details['flight']['pax_y_actual'] ?? '-' }}
                                    </div>
                                </td>
                            @elseif($flight_details['flight']['capacity_y'] != null)
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $flight_details['flight']['pax_y_actual'] ?? '-' }}
                                    </div>
                                </td>
                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                        {{ $flight_details['flight']['pax_y_actual'] ?? '-' }}
                                    </div>
                                </td>
                            @else
                                <td class="d-none"></td>
                            @endif

                            <td class="ps-2">
                                <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $flight_details['flight']['pax_inf_actual'] ?? '-' }}
                                </div>
                            </td>
                            <td class="ps-2">
                                <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $flight_details['flight']['pax_jmp_actual'] ?? '-' }}
                                </div>
                            </td>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    <div class="row w-100 ms-0 mt-3">
        <div class="col-lg-4 col-sm-6 ps-0 mt-3">
            <div class="upperckinTable tables-structure tabLowerTrc1 min-h-75px m-0 ps-0">
                <div class="mt-n6 ps-1 ms-6 bg-white fs-8 w-55px">Pax Type</div>
                <div class="d-flex justify-content-center">
                    <table>
                        <thead>
                            <th class="text-center fs-8 fw-semibold">A</th>
                            <th class="text-center fs-8 fw-semibold">M</th>
                            <th class="text-center fs-8 fw-semibold">F</th>
                            <th class="text-center fs-8 fw-semibold">C</th>
                            <th class="text-center fs-8 fw-semibold">INF</th>
                        </thead>
                        <tbody>
                            <td>
                                <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $flight_details['flight']['pax_adults_actual'] ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $flight_details['flight']['pax_m_actual'] ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $flight_details['flight']['pax_f_actual'] ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $flight_details['flight']['pax_ch_actual'] ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $flight_details['flight']['pax_inf_actual'] ?? '-' }}
                                </div>
                            </td>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6 mt-3">
            <div class="upperckinTable tables-structure tabLowerTrc1 min-h-75px ms-2 my-0 me-0 ps-0">
                <div class="mt-n6 ps-1 ms-6 bg-white fs-8 w-55px">Seat Area</div>
                <div class="d-flex justify-content-center">
                    <table>
                        <thead>
                            <th class="text-center fs-8 fw-semibold">OA</th>
                            <th class="text-center fs-8 fw-semibold">OB</th>
                            <th class="text-center fs-8 fw-semibold">OC</th>
                            <th class="text-center fs-8 fw-semibold">OD</th>
                            <th class="text-center fs-8 fw-semibold">OE</th>
                        </thead>
                        <tbody>
                            <td>
                                <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $flight_details['flight']['zone_seating']['oa'] ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $flight_details['flight']['zone_seating']['ob'] ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $flight_details['flight']['zone_seating']['oc'] ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $flight_details['flight']['zone_seating']['od'] ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $flight_details['flight']['zone_seating']['oe'] ?? '-' }}
                                </div>
                            </td>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6 pe-0 mt-3">
            <div class="upperckinTable tables-structure tabLowerTrc1 min-h-75px ms-2 my-0 me-0 ps-0">
                <div class="d-flex justify-content-around">
                    <div class="mt-n6 ps-1 ms-3 bg-white fs-8 w-100px">
                        Baggage At GATE
                    </div>
                    <div class="mt-n6 ps-1 ms-3 bg-white fs-8 w-100px">
                        Baggage At CKIN
                    </div>
                </div>
                <div class="tables d-flex justify-content-around">

                    <table>
                        <thead>
                            <th class="text-center fs-8 fw-semibold">PCs</th>
                            <th class="text-center fs-8 fw-semibold">WT</th>
                        </thead>
                        <tbody>
                            <td>
                                <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $lastCkin->baggage_gate_pcs ?? '' }}
                                </div>
                            </td>
                            <td>
                                <div class="input-field w-50px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $lastCkin->baggage_gate_wt ?? '' }}
                                </div>
                            </td>
                        </tbody>
                    </table>
                    <table>
                        <thead>
                            <th class="text-center fs-8 fw-semibold">PCs</th>
                            <th class="text-center fs-8 fw-semibold">WT</th>
                        </thead>
                        <tbody>
                            <td>
                                <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $lastCkin->baggage_ckin_pcs ?? '' }}
                                </div>
                            </td>
                            <td>
                                <div class="input-field w-50px h-20px border-0 ms-1 greysmallFeild text-center ">
                                    {{ $lastCkin->baggage_ckin_wt ?? '' }}
                                </div>
                            </td>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="row w-100 ms-0 mt-3">
        <div class="col-lg-8 col-sm-6 ps-0 mt-3">
            <div class="upperckinTable tables-structure tabLowerTrc1 min-h-75px py-0 m-0 ps-0">
                <div class="mt-n3 ps-1 ms-6 bg-white fs-8 w-45px">
                    Payload
                </div>
                <div class="d-flex justify-content-xxl-center">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="2"
                                    class="text-center border-bottom border-dark fs-xxl-7 fs-9 py-0 fw-semibold">
                                    CARGO
                                </th>
                                <th colspan="2"
                                    class="text-center border-bottom border-dark fs-xxl-7 fs-9 py-0 fw-semibold">
                                    BAG
                                </th>
                                <th colspan="2"
                                    class="text-center border-bottom border-dark fs-xxl-7 fs-9 py-0 fw-semibold">
                                    MAIL
                                </th>
                                <th colspan="2"
                                    class="text-center border-bottom border-dark fs-xxl-7 fs-9 py-0 fw-semibold">
                                    EIC
                                </th>
                                <th colspan="2"
                                    class="text-center border-bottom border-dark fs-xxl-7 fs-9 py-0 fw-semibold">
                                    TRANSIT
                                </th>
                                <th colspan="2"
                                    class="text-center border-bottom border-dark fs-xxl-7 fs-9 py-0 fw-semibold">
                                    TOTAL
                                </th>
                            </tr>
                            <tr class="fw-normal">
                                <td class="text-center fs-xxl-7 fs-9 border-0">PCS</td>
                                <td class="text-center fs-xxl-7 fs-9 border-0">WT</td>
                                <td class="text-center fs-xxl-7 fs-9 border-0 ps-lg-2">PCS</td>
                                <td class="text-center fs-xxl-7 fs-9 border-0">WT</td>
                                <td class="text-center fs-xxl-7 fs-9 border-0 ps-lg-2">PCS</td>
                                <td class="text-center fs-xxl-7 fs-9 border-0">WT</td>
                                <td class="text-center fs-xxl-7 fs-9 border-0 ps-lg-2">PCS</td>
                                <td class="text-center fs-xxl-7 fs-9 border-0">WT</td>
                                <td class="text-center fs-xxl-7 fs-9 border-0 ps-lg-2">PCS</td>
                                <td class="text-center fs-xxl-7 fs-9 border-0">WT</td>
                                <td class="text-center fs-xxl-7 fs-9 border-0 ps-lg-2">PCS</td>
                                <td class="text-center fs-xxl-7 fs-9 border-0">WT</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div
                                        class="input-field w-xxl-35px w-lg-25px h-20px border-0 ms-1 greysmallFeild fs-xxl-7 fs-9 text-center">
                                        {{ $flight_details['flight']['cargo_pcs'] }}
                                    </div>
                                </td>
                                <td>
                                    <div class="input-field w-50px h-20px border-0 ms-1 greysmallFeild fs-xxl-7 fs-9 text-center">
                                        {{ $flight_details['flight']['cargo'] }}
                                    </div>
                                </td>
                                <td>
                                    <div
                                        class="input-field w-xxl-35px w-lg-25px h-20px border-0 ms-1 greysmallFeild fs-xxl-7 fs-9 text-center">
                                        {{ $flight_details['flight']['baggage_pcs'] }}
                                    </div>
                                </td>
                                <td>
                                    <div class="input-field w-50px h-20px border-0 ms-1 greysmallFeild fs-xxl-7 fs-9 text-center">
                                        {{ $flight_details['flight']['baggage'] }}
                                    </div>
                                </td>
                                <td>
                                    <div
                                        class="input-field w-xxl-35px w-lg-25px h-20px border-0 ms-1 greysmallFeild fs-xxl-7 fs-9 text-center">
                                        {{ $flight_details['flight']['mail_pcs'] }}
                                    </div>
                                </td>
                                <td>
                                    <div class="input-field w-50px h-20px border-0 ms-1 greysmallFeild fs-xxl-7 fs-9 text-center">
                                        {{ $flight_details['flight']['mail'] }}
                                    </div>
                                </td>
                                <td>
                                    <div
                                        class="input-field w-xxl-35px w-lg-25px h-20px border-0 ms-1 greysmallFeild fs-xxl-7 fs-9 text-center">
                                        {{ $flight_details['flight']['eic_pcs'] }}
                                    </div>
                                </td>
                                <td>
                                    <div class="input-field w-50px h-20px border-0 ms-1 greysmallFeild fs-xxl-7 fs-9 text-center">
                                        {{ $flight_details['flight']['eic'] }}
                                    </div>
                                </td>
                                <td>
                                    <div
                                        class="input-field w-xxl-35px w-lg-25px h-20px border-0 ms-1 greysmallFeild fs-xxl-7 fs-9 text-center">
                                        {{ $flight_details['flight']['transit_pcs'] }}
                                    </div>
                                </td>
                                <td>
                                    <div class="input-field w-50px h-20px border-0 ms-1 greysmallFeild fs-xxl-7 fs-9 text-center">
                                        {{ $flight_details['flight']['transit'] }}
                                    </div>
                                </td>
                                <td>
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild fs-xxl-7 fs-9 text-center">
                                        @php
                                            $cargo_pcs = $flight_details['flight']['cargo_pcs'] ?? 0;
                                            $baggage_pcs = $flight_details['flight']['baggage_pcs'] ?? 0;
                                            $mail_pcs = $flight_details['flight']['mail_pcs'] ?? 0;
                                            $eic_pcs = $flight_details['flight']['eic_pcs'] ?? 0;
                                            $transit_pcs = $flight_details['flight']['transit_pcs'] ?? 0;

                                            // Clean and convert to float
                                            $total =
                                                floatval(str_replace(',', '', $cargo_pcs)) +
                                                floatval(str_replace(',', '', $baggage_pcs)) +
                                                floatval(str_replace(',', '', $mail_pcs)) +
                                                floatval(str_replace(',', '', $eic_pcs)) +
                                                floatval(str_replace(',', '', $transit_pcs));

                                            $formatted_total = number_format($total);
                                        @endphp

                                        {{ $formatted_total }}
                                    </div>
                                </td>
                                <td>
                                    <div class="input-field w-50px h-20px border-0 ms-1 greysmallFeild fs-xxl-7 fs-9 text-center">
                                        @php
                                            $cargo    = $flight_details['flight']['cargo'] ?? 0;
                                            $baggage  = $flight_details['flight']['baggage'] ?? 0;
                                            $mail     = $flight_details['flight']['mail'] ?? 0;
                                            $eic      = $flight_details['flight']['eic'] ?? 0;
                                            $transit  = $flight_details['flight']['transit'] ?? 0;

                                            // Calculate total after stripping commas and casting to float
                                            $total =
                                                floatval(str_replace(',', '', $cargo)) +
                                                floatval(str_replace(',', '', $baggage)) +
                                                floatval(str_replace(',', '', $mail)) +
                                                floatval(str_replace(',', '', $eic)) +
                                                floatval(str_replace(',', '', $transit));

                                            // Format total with commas
                                            $formatted_WTtotal = number_format($total);
                                        @endphp

                                        {{ $formatted_WTtotal }}
                                    </div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6 pe-0 mt-3">
            <div class="upperckinTable tables-structure tabLowerTrc1 min-h-75px ms-2 my-0 me-0 ps-0">
                <div class="mt-n6 ps-1 ms-6 bg-white fs-8 w-50px">Catering</div>
                <div class="d-flex justify-content-center">
                    <table>
                        <thead>
                            @if ($flight_details['flight']['capacity_f'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">F</th>
                            @else
                                <th class="text-center fs-8 fw-semibold ps-2 d-none"></th>
                            @endif

                            @if ($flight_details['flight']['capacity_j'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">J</th>
                            @elseif($flight_details['flight']['capacity_c'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">C</th>
                            @else
                                <td class="d-none"></td>
                            @endif
                            @if ($flight_details['flight']['capacity_s'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">S</th>
                            @elseif($flight_details['flight']['capacity_w'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">W</th>
                            @else
                                <td class="border-0 d-none"></td>
                            @endif

                            @if ($flight_details['flight']['capacity_m'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">M</th>
                            @elseif($flight_details['flight']['capacity_y'] != null)
                                <th class="text-center fs-8 fw-semibold ps-2">Y</th>
                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                <th class="text-center fs-8 fw-semibold ps-2">Y</th>
                            @else
                                <td class="d-none"></td>
                            @endif
                            <th class="text-center fs-8 fw-semibold ps-2">Total</th>
                            <th class="text-center fs-8 fw-semibold ps-2">INF</th>
                        </thead>
                        <tbody>
                            <tr>
                                @if ($flight_details['flight']['capacity_f'] != null)
                                    <td class="ps-2">
                                        <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center">
                                            {{ isset($flight_details['flight']['catering']['std_meal_f']) ||
                                            isset($flight_details['flight']['catering']['spcl_meal_f'])
                                                ? (floatval($flight_details['flight']['catering']['std_meal_f'] ?? 0) +
                                                floatval($flight_details['flight']['catering']['spcl_meal_f'] ?? 0) ?:
                                                    '')
                                                : '' }}
                                        </div>
                                    </td>
                                @else
                                    <th class="text-center fs-8 fw-semibold d-none"></th>
                                @endif

                                @if ($flight_details['flight']['capacity_j'] != null)
                                    <td class="ps-2">
                                        <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center">
                                            {{ isset($flight_details['flight']['catering']['std_meal_c']) ||
                                            isset($flight_details['flight']['catering']['spcl_meal_c'])
                                                ? (floatval($flight_details['flight']['catering']['std_meal_c'] ?? 0) +
                                                floatval($flight_details['flight']['catering']['spcl_meal_c'] ?? 0) ?:
                                                    '')
                                                : '' }}
                                        </div>
                                    </td>
                                @elseif($flight_details['flight']['capacity_c'] != null)
                                    <td class="ps-2">
                                        <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center">
                                            {{ isset($flight_details['flight']['catering']['std_meal_c']) ||
                                            isset($flight_details['flight']['catering']['spcl_meal_c'])
                                                ? (floatval($flight_details['flight']['catering']['std_meal_c'] ?? 0) +
                                                floatval($flight_details['flight']['catering']['spcl_meal_c'] ?? 0) ?:
                                                    '')
                                                : '' }}
                                        </div>
                                    </td>
                                @else
                                    <td class="d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_s'] != null)
                                    <td class="ps-2">
                                        <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center">
                                            {{ isset($flight_details['flight']['catering']['std_meal_w']) ||
                                            isset($flight_details['flight']['catering']['spcl_meal_w'])
                                                ? (floatval($flight_details['flight']['catering']['std_meal_w'] ?? 0) +
                                                floatval($flight_details['flight']['catering']['spcl_meal_w'] ?? 0) ?:
                                                    '')
                                                : '' }}
                                        </div>
                                    </td>
                                @elseif($flight_details['flight']['capacity_w'] != null)
                                    <td class="ps-2">
                                        <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center">
                                            {{ isset($flight_details['flight']['catering']['std_meal_w']) ||
                                            isset($flight_details['flight']['catering']['spcl_meal_w'])
                                                ? (floatval($flight_details['flight']['catering']['std_meal_w'] ?? 0) +
                                                floatval($flight_details['flight']['catering']['spcl_meal_w'] ?? 0) ?:
                                                    '')
                                                : '' }}
                                        </div>
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_m'] != null)
                                    <td class="ps-2">
                                        <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center">
                                            {{ isset($flight_details['flight']['catering']['std_meal_y']) ||
                                            isset($flight_details['flight']['catering']['spcl_meal_y'])
                                                ? (floatval($flight_details['flight']['catering']['std_meal_y'] ?? 0) +
                                                floatval($flight_details['flight']['catering']['spcl_meal_y'] ?? 0) ?:
                                                    '')
                                                : '' }}
                                        </div>
                                    </td>
                                @elseif($flight_details['flight']['capacity_y'] != null)
                                    <td class="ps-2">
                                        <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center">
                                            {{ isset($flight_details['flight']['catering']['std_meal_y']) ||
                                            isset($flight_details['flight']['catering']['spcl_meal_y'])
                                                ? (floatval($flight_details['flight']['catering']['std_meal_y'] ?? 0) +
                                                floatval($flight_details['flight']['catering']['spcl_meal_y'] ?? 0) ?:
                                                    '')
                                                : '' }}
                                        </div>
                                    </td>
                                @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                    <td class="ps-2">
                                        <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center">
                                            {{ isset($flight_details['flight']['catering']['std_meal_y']) ||
                                            isset($flight_details['flight']['catering']['spcl_meal_y'])
                                                ? (floatval($flight_details['flight']['catering']['std_meal_y'] ?? 0) +
                                                floatval($flight_details['flight']['catering']['spcl_meal_y'] ?? 0) ?:
                                                    '')
                                                : '' }}
                                        </div>
                                    </td>
                                @else
                                    <td class="d-none"></td>
                                @endif


                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center">
                                        @php
                                            $meal_f   = floatval($flight_details['flight']['catering']['std_meal_f'] ?? 0) + floatval($flight_details['flight']['catering']['spcl_meal_f'] ?? 0);
                                            $meal_c   = floatval($flight_details['flight']['catering']['std_meal_c'] ?? 0) + floatval($flight_details['flight']['catering']['spcl_meal_c'] ?? 0);
                                            $meal_w   = floatval($flight_details['flight']['catering']['std_meal_w'] ?? 0) + floatval($flight_details['flight']['catering']['spcl_meal_w'] ?? 0);
                                            $meal_y   = floatval($flight_details['flight']['catering']['std_meal_y'] ?? 0) + floatval($flight_details['flight']['catering']['spcl_meal_y'] ?? 0);
                                            $meal_inf = floatval($flight_details['flight']['catering']['std_meal_inf'] ?? 0) + floatval($flight_details['flight']['catering']['spcl_meal_inf'] ?? 0);

                                            // Total catering calculation (excluding INF if you want)
                                            $total_meals = $meal_f + $meal_c + $meal_w + $meal_y;
                                        @endphp

                                        {{ $total_meals }}

                                    </div>
                                </td>
                                <td class="ps-2">
                                    <div class="input-field w-30px h-20px border-0 ms-1 greysmallFeild text-center">
                                        {{ isset($flight_details['flight']['catering']['std_meal_inf']) ||
                                        isset($flight_details['flight']['catering']['spcl_meal_inf'])
                                            ? (floatval($flight_details['flight']['catering']['std_meal_inf'] ?? 0) +
                                            floatval($flight_details['flight']['catering']['spcl_meal_inf'] ?? 0) ?:
                                                '')
                                            : '' }}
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
