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
                    {{ $flight_details['flight']['gate'] }}
                </div>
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
<div class="row">
    <div class="col-lg-8 col-sm-6 mt-3">
        <div class="tables-structure tabLowerTrc1 min-h-95px ms-2 my-0 me-0">
            <div class="mt-n6 ps-1 ms-2 bg-white fs-7 w-75px"> TRC INFO</div>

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
                                {{!empty( $lastTrc ) ? $lastTrc->mobile : ''}}
                            </div>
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
                        {{!empty( $lastTrc ) ? date('H:i', strtotime($lastTrc->before_arrival)) : ''}}
                    </td>
                </tr>
                <tr>
                    <td class="fs-8 text-dark ps-2 h-25px">Before Departure:</td>
                    <td class="border-0 text-center">
                        {{!empty( $lastTrc ) ? date('H:i', strtotime($lastTrc->before_departure)) : ''}}
                    </td>
                </tr>
                <tr>
                    <td class="fs-8 text-dark ps-2 h-25px">After Departure:</td>
                    <td class="border-0 text-center">
                        {{!empty( $lastTrc ) ? date('H:i', strtotime($lastTrc->after_departure)) : ''}}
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
            <div class="mt-n6 ps-1 ms-2 bg-white fs-7 w-70px">A/C Data</div>
            <table class="table mb-0">
                <tbody>
                    <tr>
                        <td class="fs-8 text-start ps-2">CREW</td>
                        <td
                            class="fs-8 text-center w-85px border-bottom border-white border-4 greysmallFeild">
                            {{ $flight_details['flight']['trcs']['crew'] }}
                        </td>
                        <td class="fs-8 text-start ps-2">PANTRY</td>
                        <td
                            class="fs-8 text-center w-85px border-bottom border-white border-4 greysmallFeild">
                            {{ $flight_details['flight']['trcs']['pantry'] }}
                        </td>

                        <td class="fs-8 text-start ps-2">UPLIFTED</td>
                        <td colspan="3"
                            class="fs-8 text-center w-85px border-bottom border-white border-4 greysmallFeild">
                            {{ $flight_details['flight']['trcs']['uplifted'] }}
                        </td>
                    </tr>
                    <tr>
                        <td class="fs-8 text-start ps-2">DOW</td>
                        <td
                            class="fs-8 text-center w-85px border-bottom border-white border-4 greysmallFeild">
                            {{ $flight_details['flight']['trcs']['dow'] }}
                        </td>
                        <td class="fs-8 text-start ps-2">DOI</td>
                        <td
                            class="fs-8 text-center w-85px border-bottom border-white border-4 greysmallFeild">
                            {{ $flight_details['flight']['trcs']['doi_trc'] }}
                        </td>
                        <td class="fs-8 text-start ps-2">MTOW</td>
                        <td
                            class="fs-8 text-center w-85px border-bottom border-white border-4 greysmallFeild">
                            {{ $flight_details['flight']['trcs']['mtow'] }}
                        </td>
                        <td class="fs-8 text-start ps-2">RTOW</td>
                        <td
                            class="fs-8 text-center w-85px border-bottom border-white border-4 greysmallFeild">
                            {{ $flight_details['flight']['trcs']['rtow'] }}
                        </td>
                    </tr>
                    <tr>
                        <td class="fs-8 text-start ps-2">Captain</td>
                        <td colspan="7" class="fs-8 border-top border-white border-4 greysmallFeild">
                            {{ $flight_details['flight']['trcs']['captain'] }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="tables-structure tabLowerTrc1 min-h-70px ms-2 me-0 mt-3">
            <div class="mt-n6 ps-1 ms-2 bg-white fs-7 w-70px">Fuel Data</div>
            <table class="table mb-0">
                <tbody>
                    <tr>
                        <td style="width:13%" class="fs-8 text-start ps-2">TAXI+APU</td>
                        <td style="width:16.66%"
                            class="fs-8 text-center w-60px text-center w-60px border-bottom border-white border-4 greysmallFeild">
                            {{ $flight_details['flight']['trcs']['taxi'] }}
                        </td>
                        <td style="width:13%" class="fs-8 text-start ps-5">BLOCK</td>
                        <td style="width:16.66%"
                            class="fs-8 text-center w-60px text-center w-60px border-bottom border-white border-4 greysmallFeild">
                            {{ $flight_details['flight']['trcs']['block'] }}
                        </td>
                        <td style="width:13%" class="fs-8 text-start ps-5">TRIP</td>
                        <td style="width:16.66%"
                            class="fs-8 text-center w-60px text-center w-60px border-bottom border-white border-4 greysmallFeild">
                            {{ $flight_details['flight']['trcs']['trip'] }}
                        </td>

                    </tr>
                    <tr>

                        <td style="width:13%" class="fs-8 text-start ps-2">TAKE OFF</td>
                        <td style="width:16.66%"
                            class="fs-8 text-center w-60px text-center w-60px border-bottom border-white border-4 greysmallFeild">
                            {{ $flight_details['flight']['trcs']['take_off'] }}
                        </td>
                        <td style="width:13%" class="fs-8 text-start ps-5">ALTN</td>
                        <td style="width:16.66%"
                            class="fs-8 text-center w-60px text-center w-60px border-bottom border-white border-4 greysmallFeild">
                            {{ $flight_details['flight']['trcs']['altn'] }}
                        </td>
                        <td style="width:13%" class="fs-8 text-start ps-5">EET</td>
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
            <div class="mt-n6 ps-1 ms-2 bg-white fs-7 w-125px">TOTAL ONBOARD</div>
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
