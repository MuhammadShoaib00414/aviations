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
                                {{ $flight_details['flight']['cargo_pcs'] }}
                            </div>
                        </td>
                        <td>
                            <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                {{ $flight_details['flight']['cargo'] }}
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
                                {{ $flight_details['flight']['baggage_pcs'] }}
                            </div>
                        </td>
                        <td>
                            <div class="input-field w-35px h-20px border-0 ms-1 greysmallFeild ps-1 ">
                                {{ $flight_details['flight']['baggage'] }}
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
                            {{ Str::limit($flight_details['flight']['flight_special'], 20, '...') }}
                        </td>
                    </tr>
                    <tr class="border border-0">
                        <td class="p-2 border border-0">BOOKING STATUS: &nbsp;&nbsp;&nbsp;
                            {{ Str::limit($flight_details['flight']['flight_booking_status'], 20, '...') }}
                        </td>
                    </tr>
                    <tr class="border border-0">
                        <td class="p-2 border border-0">SCHEDULE INFO: &nbsp;&nbsp;&nbsp;
                            {{ Str::limit($flight_details['flight']['flight_schedule_info'], 20, '...') }}
                    </tr>
                    <tr class="border border-0">
                        <td class="p-2 border border-0">DOCS CHECK: &nbsp;&nbsp;&nbsp;
                            {{ Str::limit($flight_details['flight']['flight_docs_check'], 20, '...') }}
                    </tr>
                    <tr class="border border-0">
                        <td class="p-2 border border-0">RAMP (SPECIAL): &nbsp;&nbsp;&nbsp;
                            {{ Str::limit($flight_details['flight']['flight_ramp'], 20, '...') }}
                        </td>
                    </tr>
                    <tr class="border border-0">
                        <td class="p-2 border border-0">OTHERS: &nbsp;&nbsp;&nbsp;
                            {{ Str::limit($flight_details['flight']['flight_other'], 20, '...') }}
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
                                            <p class="text-wrap fs-7">
                                               {{$flight_details['flight']['flight_special']}}<br>
                                            </p>
                                            <h6>BOOKING STATUS:</h6>
                                            <p class="text-wrap fs-7">
                                                {{$flight_details['flight']['flight_booking_status']}}<br></p>
                                            <h6>SCHEDULE INFO:</h6>
                                            <p class="text-wrap fs-7">
                                                {{$flight_details['flight']['flight_booking_status']}}
                                                <br>
                                            </p>
                                            <h6>DOCS CHECK:</h6>
                                            <p class="text-wrap fs-7">   {{$flight_details['flight']['flight_booking_status']}}<br></p>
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
                    @php
                        $total_value = 0;
                        $total_bags = 0;
                        if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                $total_value += is_numeric($item['pax_a_actual']) ? $item['pax_a_actual'] : 0;
                                $total_value += is_numeric($item['pax_c_actual']) ? $item['pax_c_actual'] : 0;
                                $total_value += is_numeric($item['pax_w_actual']) ? $item['pax_w_actual'] : 0;
                                $total_value += is_numeric($item['pax_y_actual']) ? $item['pax_y_actual'] : 0;
                                $total_bags += is_numeric($item['baggage_pcs']) ? $item['baggage_pcs'] : 0;
                            }
                        }
                        $total_value += is_numeric($flight_details['flight']['pax_a_actual']) ? $flight_details['flight']['pax_a_actual'] : 0;
                        $total_value += is_numeric($flight_details['flight']['pax_c_actual']) ? $flight_details['flight']['pax_c_actual'] : 0;
                        $total_value += is_numeric($flight_details['flight']['pax_w_actual']) ? $flight_details['flight']['pax_w_actual'] : 0;
                        $total_value += is_numeric($flight_details['flight']['pax_y_actual']) ? $flight_details['flight']['pax_y_actual'] : 0;
                        $total_bags += is_numeric($flight_details['flight']['baggage_pcs']) ? $flight_details['flight']['baggage_pcs'] : 0;

                        $total_value_inf = 0;
                        if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                $total_value_inf += is_numeric($item['pax_inf_actual']) ? $item['pax_inf_actual'] : 0;
                            }
                        }
                        $total_value_inf += is_numeric($flight_details['flight']['pax_inf_actual']) ? $flight_details['flight']['pax_inf_actual'] : 0;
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
</div>
