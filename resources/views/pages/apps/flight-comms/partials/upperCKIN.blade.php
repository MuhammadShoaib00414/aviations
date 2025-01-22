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
        <div class="col-lg-6 col-sm-6 mt-3">
            <div class="tables-structure tabLowerTrc1 min-h-95px ms-2 my-0 me-0 ps-0">
                <div class="mt-n6 ps-1 ms-6 bg-white fs-7 w-75px">CKIN INFO</div>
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
                    <div class="col-lg-6 col-sm-6 d-flex justify-content-between">
                        <label class="fs-9 w-115px">CKIN DESK No.</label>
                        <div
                            class="input-field  border-bottom border-white border-4 greysmallFeild w-60px fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->desk_no : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex justify-content-between">
                        <label class="fs-9 w-150px">No OF CKIN DESK USED</label>
                        <div
                            class="input-field w-70px fs-8 border-bottom border-white border-4 greysmallFeild w-100pxsmall ps-3 h-20px">
                            {{ !empty($lastCkin) ? $lastCkin->desk_used : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex justify-content-between">
                        <label class="fs-9 w-150px">ALL MATERIAL SECURED CKIN</label>
                        <div
                            class="input-field w-25px border-bottom border-white border-4 greysmallFeild fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->secured_at_ckin : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex justify-content-between">
                        <label class="fs-9 w-150px">ALL MATERIAL SECURED GATE</label>
                        <div
                            class="input-field w-25px border-bottom border-white border-4 greysmallFeild fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->secured_at_gate : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex justify-content-between">
                        <label class="fs-9 w-115px">CKIN OPENED &nbsp; &nbsp; </label>
                        <div
                            class="input-field border-bottom border-white border-4 greysmallFeild w-60px fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->ckin_opened : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex justify-content-between">
                        <label class="fs-9 w-115px">CKIN CLOSED</label>
                        <div
                            class="input-field border-bottom border-white border-4 greysmallFeild w-60px fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->ckin_closed : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex justify-content-between">
                        <label class="fs-9 w-115px">BDG GATE OPENED</label>
                        <div
                            class="input-field border-bottom border-white border-4 greysmallFeild w-60px fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->gate_opened : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex justify-content-between">
                        <label class="fs-9 w-115px">BDG STARTED</label>
                        <div
                            class="input-field border-bottom border-white border-4 greysmallFeild w-60px fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->bdg_started : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex justify-content-between">
                        <label class="fs-9 w-115px">BDG COMPLETED</label>
                        <div
                            class="input-field border-bottom border-white border-4 greysmallFeild w-60px fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->bdg_completed : '' }}
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 d-flex justify-content-between">
                        <label class="fs-9 w-115px">BDG GATE CLOSED</label>
                        <div
                            class="input-field border-bottom border-white border-4 greysmallFeild w-60px fs-8 h-20px border-0">
                            {{ !empty($lastCkin) ? $lastCkin->gate_opened : '' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-sm-6 mt-3">
            <div class="tables-structure tabLowerTrc1 min-h-125px ms-2 my-0 me-0">
                <div class="mt-n6 ps-1 ms-4 bg-white fs-7 w-85px">STAFF INFO</div>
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
                            @php
                                $selectedStaffIds = $lastCkin ? json_decode($lastCkin->gate_staff, true) ?? [] : [];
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
                        <label class="fs-9 w-100px fw-bold w-75px">SPVR</label>
                        <div class="input-field width88 me-1 checkinUpperField fs-8 h-20px border-0 ps-3 ms-2">
                            @php
                                $selectedStaffIds = $lastCkin ? json_decode($lastCkin->spvr, true) ?? [] : [];
                                $selectedStaffNames = $staffs
                                    ->whereIn('id', $selectedStaffIds)
                                    ->pluck('name')
                                    ->toArray();
                            @endphp
                            {{ implode(', ', $selectedStaffNames) }}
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
                <div class="mt-n6 ps-1 ms-6 bg-white fs-7 w-90px">BOOKED PAX</div>
                <div class="d-flex justify-content-center">
                    <table>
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
        </div>
        <div class="col-lg-4 col-sm-6 pe-2 ps-0 mt-3">
            <div class="upperckinTable tables-structure tabLowerTrc1 min-h-65px ms-2 my-0 me-0 ps-0">
                <div class="mt-n6 ps-1 ms-6 bg-white fs-7 w-90px">ACTUAL PAX</div>
                <div class="d-flex justify-content-center">
                    <table>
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
        </div>
        <div class="col-lg-4 col-sm-6 pe-2 ps-0 mt-3 ">
            <div class="upperckinTable tables-structure tabLowerTrc1 min-h-65px ms-2 my-0 me-0 ps-0">
                <div class="mt-n6 ps-1 ms-6 bg-white fs-7 w-75px">CATERING</div>
                <div class="d-flex justify-content-center">
                    <table>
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
    </div>
    <div class="row w-100 ms-0 mt-3">
        <div class="col-lg-4 col-sm-6 pe-2 ps-0 mt-3">
            <div class="upperckinTable tables-structure tabLowerTrc1 min-h-65px ms-2 my-0 me-0 ps-0">
                <div class="mt-n6 ps-1 ms-6 bg-white fs-7 w-70px">PAX TYPE</div>
                <div class="d-flex justify-content-center">
                    <table>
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
        </div>
        <div class="col-lg-4 col-sm-6 pe-2 ps-0 mt-3">
            <div class="upperckinTable tables-structure tabLowerTrc1 min-h-65px ms-2 my-0 me-0 ps-0">
                <div class="mt-n6 ps-1 ms-6 bg-white fs-7 w-80px">SEAT AREA</div>
                <div class="d-flex justify-content-center">
                    <table>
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
        </div>
        <div class="col-lg-4 col-sm-6 pe-2 ps-0 mt-3">
            <div class="upperckinTable tables-structure tabLowerTrc1 min-h-65px ms-2 my-0 me-0 ps-0">
                <div class="d-flex justify-content-center">
                    <div class="mt-n6 ps-1 ms-4 bg-white fs-7 w-115px">
                        BAGGAGE AT CKIN
                    </div>
                    <div class="mt-n6 ps-1 ms-6 bg-white fs-7 w-125px">
                        BAGGAGE AT GATE
                    </div>
                </div>
                <div class="tables d-flex justify-content-around">
                    <table>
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
                    <table>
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
            <div class="upperckinTable tables-structure tabLowerTrc1 min-h-65px py-0 ms-2 my-0 me-0 ps-0">
                <div class="mt-n4 ps-1 ms-6 bg-white fs-7 w-115px">
                    FLIGHT BRIEFING
                </div>
                <table class="w-100 border-0">
                    <tbody>
                        <tr>
                            <td class="p-4 border border-0 position-relative">
                                <div class="textWrap">
                                    SPECIALS: &nbsp;&nbsp;&nbsp;
                                    {{ $flight_details['flight']['flight_special'] }}
                                </div>
                            </td>
                        </tr>
                        <tr class=" borderborder-0">
                            <td class="p-4 border border-0 position-relative">
                                <div class="textWrap">
                                    BOOKING STATUS: &nbsp;&nbsp;&nbsp;
                                    {{ $flight_details['flight']['flight_booking_status'] }}
                                </div>
                            </td>
                        </tr>
                        <tr class="border border-0">
                            <td class="p-4 border border-0 position-relative">
                                <div class="textWrap">
                                    SCHEDULE INFO: &nbsp;&nbsp;&nbsp;
                                    {{ $flight_details['flight']['flight_schedule_info'] }}
                            </td>
                        </tr>
                        <tr class="border border-0">
                            <td class="p-4 border border-0 position-relative">
                                <div class="textWrap">
                                    DOCS CHECK: &nbsp;&nbsp;&nbsp;
                                    {{ $flight_details['flight']['flight_docs_check'] }}
                            </td>
                        </tr>
                        <tr class="border border-0">
                            <td class="p-4 border border-0 position-relative">
                                <div class="textWrap">
                                    RAMP (SPECIAL): &nbsp;&nbsp;&nbsp;
                                    {{ $flight_details['flight']['flight_ramp'] }}
                                </div>
                            </td>
                        </tr>
                        <tr class="border border-0">
                            <td class="p-4 border border-0 position-relative">
                                <div class="textWrap">
                                    OTHERS: &nbsp;&nbsp;&nbsp;
                                    {{ $flight_details['flight']['flight_other'] }}
                            </td>
                        </tr>
                        <tr class="border border-0">
                            <td class="b-row pb-3 pt-0 border border-0">
                                <button class="submitButton float-end me-2" data-bs-toggle="modal" type="button"
                                    data-bs-target="#kt_modal_scrollable_1">View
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
                                                            class="path1"></span><span class="path2"></span></i>
                                                </div>
                                            </div>

                                            <div class="modal-body m-3 min-h-700px">

                                                <div class="tables-structure tabLowerTrc1 min-h-100px ms-2 me-0">
                                                    <div class="mt-n6 ps-1 ms-2 bg-white fs-7 w-70px">SPECIALS</div>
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
                                                </div>

                                                <div class="tables-structure tabLowerTrc1 min-h-100px ms-2 me-0">
                                                    <div class="mt-n6 ps-1 ms-2 bg-white fs-7 w-125px">BOOKING STATUS
                                                    </div>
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
                                                </div>

                                                <div class="tables-structure tabLowerTrc1 min-h-100px ms-2 me-0">
                                                    <div class="mt-n6 ps-1 ms-2 bg-white fs-7 w-125px">SCHEDULE INFO
                                                    </div>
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
                                                </div>

                                                <div class="tables-structure tabLowerTrc1 min-h-100px ms-2 me-0">
                                                    <div class="mt-n6 ps-1 ms-2 bg-white fs-7 w-100px">DOCS CHECK</div>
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
                                                </div>

                                                <div class="tables-structure tabLowerTrc1 min-h-100px ms-2 me-0">
                                                    <div class="mt-n6 ps-1 ms-2 bg-white fs-7 w-125px">RAMP (SPECIAL)
                                                    </div>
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
                                                </div>

                                                <div class="tables-structure tabLowerTrc1 min-h-100px ms-2 me-0">
                                                    <div class="mt-n6 ps-1 ms-2 bg-white fs-7 w-70px">OTHERS</div>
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
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6 pe-0 ps-0 mt-3">
            <div class=" tables-structure tabLowerTrc1 min-h-65px ms-2 my-0 me-0 ps-0">
                <div class="mt-n6 ps-1 ms-6 bg-white fs-7 w-115px">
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
