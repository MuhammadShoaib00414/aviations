<style>
    .w-26px { width: 26px;}
</style>
<div class="modal fade modal" tabindex="-1" id="kt_modal_scrollable_2">
    <div class="modal-dialog modal-xl modal-dialog-scrollable mobileModal" style="width: 50%;">
        <div class="modal-content">
            <div class="modal-title">
                <div class="modal-header" style="padding: 1px;height:45px;border:none" id="modal_title">
                    <div class="col-md-12">
                        <table style="width: 100%;">
                            <tbody>
                                <tr>

                                    <td rowspan="4" class="h-20px m-0 p-0">
                                        <a style="font-size: 1.35rem;font-weight: bold;color: #032E66;margin-top:7px;margin-left:7px" href="#" id="flight-number"></a>
                                        <a style="padding-left: 5px;font-size: 12px;" href="#" id="aircraft-reg"></a>
                                    </td>
                                    <td style="text-align: end;">
                                        <a class="flightCommBtn popupHbtn mx-1" target="_blank" href="#" style="color:black;padding:5px;border-radius:3px;background-color: lightgrey;font-size: 0.8rem;margin-left:45px">
                                            <i class="fa-solid fa-plane-up" style="color: black"></i> Flight Comms
                                        </a>
                                        <a class="popupHbtn" target="_blank" href="#" style="color:#fff;padding:5px;border-radius:3px;background-color: #032E66;font-size: 0.8rem;">
                                            Flight Tracker
                                        </a>
                                        <a class="mx-1 popupHbtn" href="#" onclick="this.return = false;open_fligtaware();" style="color:#fff;padding:5px;border-radius:3px;background-color: #032E66;font-size: 0.8rem;">
                                            Flight Aware
                                        </a>
                                    </td>
                                    <td>
                                        <div class="btn btn-active-light-primary crossbtn" data-bs-dismiss="modal" aria-label="Close">
                                            <i class="fa-solid fa-circle-xmark" style="background-color: white;color:red;"></i>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-body">
                <div class="container">
                    <div class="row">
                        <div class="col-md-1 pe-0 w-60px">
                            <h3 id="m_dep_airport" style="font-weight: revert;"></h3>
                        </div>
                        <div class="col p-0">
                            <div class="ata d-flex justify-content-between">
                                <div class="atd" style="font-size:10px;color:black" id="std-heading">STD<span style="color: black;font-size:10px" id="std-time"></span>
                                &nbsp;&nbsp;&nbsp;<span style="font-weight: lighter;color:#000" id="std-date"></span>
                                </div>
                                <div class="atd me-5 pe-5" style="font-size:10px;color:black" id="sta-heading">STA<span style="color: black;font-size:10px" id="sta-time"></span>
                                    &nbsp;&nbsp;&nbsp;<span style="font-weight: lighter;color:#000" id="sta-date"></span>
                                </div>
                            </div>
                            <hr class="m-0" style="border: 1.5px dashed #377d04;color: green;width: 96%;float: left;">
                            <img src="{{asset('assets/media/1.png')}}" style="width: 4%;height: auto;margin-top:-16px">
                            <div class="ata d-flex justify-content-between" style="margin-top: -15px">
                                <div class="atd" style="font-size:10px;color:black" id="bottom-departure"></div>
                                <div class="atd me-5 pe-5" style="font-size:10px;color:black" id="bottom-arrival"></div>
                            </div>
                        </div>
                        <div class="col-md-1 pe-2 ps-0 w-55px">
                            <h3 id="m_arrv_airport" style="float: right;font-weight: revert;"></h3>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 cityInfo">
                            <div class="city" style="font-weight: 900;color:black" id="dept-city-country"></div>
                            <div class="airport" id="dept-airport"></div>
                        </div>
                        <div class="col-md-4"></div>
                        <div class="col-md-4 pe-2 cityInfo" style="text-align:end">
                            <div class="city" style="font-weight: 900;color:black" id="arrv-city-country"></div>
                            <div class="airport" id="arrv-airport"></div>
                        </div>
                    </div>
                    <div class="row flight-info-body">
                        <div class="col-md-6">
                            <div class="aircraft-defect-badge" style="color: red;font-size:0.8rem;font-weight: 900"></div>
                        </div>
                        <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6 popupNav" id="popupNav_id" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" data-bs-toggle="tab" href="#kt_tab_pane_0" aria-selected="true" role="tab">FLT</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_1" aria-selected="false" role="tab" tabindex="-1" id="prl_tab">PRL</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_2" aria-selected="false" role="tab" tabindex="-1" id="pnl_tab">PNL</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_4" aria-selected="false" role="tab" tabindex="-1" id="mvt_tab">MVT</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_3" aria-selected="false" role="tab" tabindex="-1" id="ldm_tab">LDM</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_5" aria-selected="false" role="tab" tabindex="-1" id="lir_tab">LIR</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_6" aria-selected="false" tabindex="-1" role="tab" id="lds_tab">LDS</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_7" aria-selected="false" tabindex="-1" role="tab" id="notoc_tab">NOTOC</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_9" aria-selected="false" tabindex="-1" role="tab" id="pal_cal_tab">PAL CAL</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_8" aria-selected="false" tabindex="-1" role="tab" id="cpm_tab">CPM</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_10" aria-selected="false" role="tab" tabindex="-1" id="psm_tab">PSM</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_11" aria-selected="false" tabindex="-1" role="tab" id="ptm_tab">PTM</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_12" aria-selected="false" tabindex="-1" role="tab" id="ucm_tab">UCM</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_13" aria-selected="false" tabindex="-1" role="tab" id="tpm_tab">TPM</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_14" aria-selected="false" role="tab" tabindex="-1" id="crew_tab">CREW</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_15" aria-selected="false" tabindex="-1" role="tab" id="oths_tab">OTHS</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_16" aria-selected="false" role="tab" tabindex="-1" id="sod_tab">SOD</a>
                            </li>
                        </ul>
                        <div class="tab-content p-0" id="myTabContent">
                            <div class="container ">
                                <div class="tab-pane fade show active" id="kt_tab_pane_0" role="tabpanel">
                                    <div class="flight-info-header p-0" style="padding:0px; background-color: #ffffff">
                                        <table class="table-responsive flight-details" style="width: 40%;" id="flight-details-table">
                                            <tbody>
                                                <tr>
                                                    <th colspan="4" class="table-heading border-3 border-white border-end">FLIGHT DETAILS</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="2" class="table-heading border-3 border-white border-end"> DEPARTURE</th>
                                                    <th colspan="2" class="table-heading">ARRIVAL</th>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2" style="width: 2%;">
                                                        <div class="d-flex h-10px w-65px">
                                                            <span class="w-26px me-1">SOBT</span> | <span class="w-26px ms-1">STD</span>
                                                        </div>
                                                    </td>
                                                    <td class="g-row" style="width: 9.5%;">--</td>
                                                    <td class="y-row text-start ps-2" style="width: 2%;">
                                                        <div class="d-flex h-10px w-65px">
                                                            <span class="w-26px me-1">SIBT</span> | <span class="w-26px ms-1">STA</span>
                                                        </div>
                                                    </td>
                                                    <td class="g-row" style="width: 9.5%;">--</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2">
                                                        <div class="d-flex h-10px">
                                                            <span class="w-26px me-1"> </span> | <span class="w-26px ms-1">PTD</span>
                                                        </div>
                                                    </td>
                                                    <td class="g-row">--</td>
                                                    <td class="y-row text-start ps-2">
                                                        <div class="d-flex h-10px">
                                                            <span class="w-26px me-1"> </span> | <span class="w-26px ms-1">PTA</span>
                                                        </div>
                                                    </td>
                                                    <td class="g-row">--</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2">
                                                        <div class="d-flex h-10px">
                                                            <span class="w-26px me-1">EOBT</span> | <span class="w-26px ms-1">ETD</span>
                                                        </div>
                                                    </td>
                                                    <td class="g-row">--</td>
                                                    <td class="y-row text-start ps-2">
                                                        <div class="d-flex h-10px">
                                                            <span class="w-26px me-1">ELDT</span> | <span class="w-26px ms-1">ETA</span>
                                                        </div>
                                                    </td>
                                                    <td class="g-row">--</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2">
                                                        <div class="d-flex h-10px">
                                                            <span class="w-26px me-1">TSAT</span> | <span class="w-26px ms-1"> </span>
                                                        </div>
                                                    </td>
                                                    <td class="g-row">--</td>
                                                    <td class="y-row text-start ps-2">
                                                        <div class="d-flex h-10px">
                                                            <span class="w-26px me-1">ALDT</span> | <span class="w-26px ms-1">TDN</span>
                                                        </div>
                                                    </td>
                                                    <td class="g-row">--</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2">
                                                        <div class="d-flex h-10px">
                                                            <span class="w-26px me-1">TOBT</span> | <span class="w-26px ms-1"> </span>
                                                        </div>
                                                    </td>
                                                    <td class="g-row">--</td>
                                                    <td class="y-row text-start ps-2">
                                                        <div class="d-flex h-10px">
                                                            <span class="w-26px me-1">EIBT</span> | <span class="w-26px ms-1"> </span>
                                                        </div>
                                                    </td>
                                                    <td class="g-row">--</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2">
                                                        <div class="d-flex h-10px">
                                                            <span class="w-26px me-1">AOBT</span> | <span class="w-26px ms-1">ATD</span>
                                                        </div>
                                                    </td>
                                                    <td class="g-row">--</td>
                                                    <td class="y-row text-start ps-2">
                                                        <div class="d-flex h-10px">
                                                            <span class="w-26px me-1">AIBT</span> | <span class="w-26px ms-1">ATA</span>
                                                        </div>
                                                    </td>
                                                    <td class="g-row">--</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2">
                                                        <div class="d-flex h-10px">
                                                            <span class="w-26px me-1">ETOT</span> | <span class="w-26px ms-1"> </span>
                                                        </div>
                                                    </td>
                                                    <td class="g-row etot">--</td>
                                                    <td class="y-row text-start h-10px ps-2">--</td>
                                                    <td class="g-row">--</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2">
                                                        <div class="d-flex h-10px">
                                                            <span class="w-26px me-1">CTOT</span> | <span class="w-26px ms-1"> </span>
                                                        </div>
                                                    </td>
                                                    <td class="g-row">--</td>
                                                    <td class="y-row text-start h-10px ps-2">--</td>
                                                    <td class="g-row">--</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2">
                                                        <div class="d-flex h-10px">
                                                            <span class="w-26px me-1">ATOT</span> | <span class="w-26px ms-1">ABN</span>
                                                        </div>
                                                    </td>
                                                    <td class="g-row">--</td>
                                                    <td class="y-row text-start h-10px ps-2">--</td>
                                                    <td class="g-row">--</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive  pax-bkd-pnl-table" style="width: 30.2%;margin-left: -5px;">
                                            <tbody>
                                                <tr>
                                                    <th colspan="3"
                                                        class="table-heading border-3 border-white border-bottom">PAX BOOKED - PNL</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="1" class="table-heading"></th>
                                                    <th colspan="1"
                                                        class="table-heading border-3 border-white border-end">
                                                        TOTAL</th>
                                                    <th colspan="1" class="table-heading" style="width: 9.5%;">
                                                        SAW-FRA</th>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2" style="width: 25%;">F</td>
                                                    <td class="g-row" style="width: 34.5%;"></td>
                                                    <td class="g-row" style="width: 34.5%;"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2">C</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2">W</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2">Y</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2">INF</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <th colspan="3" class="table-heading">PAX - MVT</th>
                                                </tr>
                                                <tr>
                                                    <td class="pax-mvt y-row text-start ps-2">PAX</td>
                                                    <td class="g-row" colspan="2"></td>
                                                </tr>
                                                <tr>
                                                    <td class="pax-mvt y-row text-start ps-2">INF</td>
                                                    <td class="g-row" colspan="2"></td>
                                                </tr>
                                                <tr>
                                                    <td class="pax-mvt y-row text-start ps-2">TOTAL</td>
                                                    <td class="g-row" colspan="2"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive pax-bkd-ldm" style="width: 29.2%;margin-left: -5px;">
                                            <tbody>
                                                <tr>
                                                    <th colspan="3" class="table-heading border-3 border-white border-bottom">PAX ACTUAL - LDM</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="1" class="table-heading"></th>
                                                    <th colspan="1"
                                                        class="table-heading border-3 border-white border-end">
                                                        TOTAL</th>
                                                    <th colspan="1" class="table-heading flt-stations">SAW-FRA</th>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2 pax-ldm-capacity-f" style="width:25%;">F</td>
                                                    <td class="g-row" style="width: 34.5%;"></td>
                                                    <td class="g-row" style="width: 34.5%;"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2 pax-ldm-capacity-c">C</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2 pax-ldm-capacity-w">W</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2 pax-ldm-capacity-y">Y</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2 pax-ldm-inf">INF</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2 pax-ldm-ch">CH</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2 pax-ldm-ad">AD</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2 pax-ldm-m">M</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2 pax-ldm-f">F</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 27%;">
                                            <tbody>
                                                <tr>
                                                    <th colspan="1" class="table-heading"></th>
                                                    <th colspan="1" class="table-heading">BAGGAGE PCs/WT</th>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2 flt-stations">SAW-FRA</td>
                                                    <td class="g-row baggage">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row text-start ps-2">TOTAL</td>
                                                    <td class="g-row">-</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 18.7%;margin-left: -5px;">
                                            <tbody>
                                                <tr>
                                                    <th colspan="2" class="table-heading">CARGO PCs/WT</th>
                                                </tr>
                                                <tr>
                                                    <td class="g-row cargo">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 18.7%;margin-left: -5px;">
                                            <tbody>
                                                <tr>
                                                    <th colspan="2" class="table-heading">EIC PCs/WT</th>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 18.7%;margin-left: -5px;">
                                            <tbody>
                                                <tr>
                                                    <th colspan="2" class="table-heading">MAIL PCs/WT</th>
                                                </tr>
                                                <tr>
                                                    <td class="g-row mail">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 16.7%;margin-left: -5px;">
                                            <tbody>
                                                <tr>
                                                    <th colspan="2" class="table-heading">TOTAL</th>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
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
                                                        <th colspan="2" class="table-heading">TRIP FUEL</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="g-row trip-fuel">-</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table-responsive" style="width: 11%;margin-left: -5px;">
                                                <tbody>
                                                    <tr>
                                                        <th colspan="2" class="table-heading">TAXI FUEL</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="g-row">-</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table-responsive" style="width: 13.5%;margin-left: -5px;">
                                                <tbody>
                                                    <tr>
                                                        <th colspan="2" class="table-heading">TAKE-OFF FUEL</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="g-row">-</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table-responsive" style="width: 11%;margin-left: -5px;">
                                                <tbody>
                                                    <tr>
                                                        <th colspan="2" class="table-heading">TRIP FUEL</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="g-row">-</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table-responsive" style="width: 11%;margin-left: -5px;">
                                                <tbody>
                                                    <tr>
                                                        <th colspan="2" class="table-heading">E.E.T.</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="g-row">-</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table-responsive" style="width: 11%;margin-left: -5px;">
                                                <tbody>
                                                    <tr>
                                                        <th colspan="2" class="table-heading">CREW</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="g-row crew">-</td>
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
                                    <ul class="nav nav-tabs nav-line-tabs fs-6" style="padding-top: 0px;"
                                        role="tablist">
                                        <li class="nav-item-inner" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_17"
                                                aria-selected="false" role="tab"
                                                style="color: black;background: #faf8ee;margin: 3px;font-weight: 500;font-size: 0.75em;"
                                                tabindex="-1">Messages<span
                                                    style="color: green;margin-left: 10px;font-weight: bold;">10</span></a>
                                        </li>
                                        <li class="nav-item-inner" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_18"
                                                aria-selected="false" role="tab"
                                                style="color: black;background: #faf8ee;margin: 3px;font-weight: 500;font-size: 0.75em;"
                                                tabindex="-1">Passengers<span
                                                    style="color: green;margin-left: 10px;font-weight: bold;">120+1</span></a>
                                        </li>
                                        <li class="nav-item-inner" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_19"
                                                aria-selected="false" role="tab"
                                                style="color: black;background: #faf8ee;margin: 3px;font-weight: 500;font-size: 0.75em;"
                                                tabindex="-1">Details<span
                                                    style="margin-left: 10px;font-weight: bold;">10
                                                </span></a>
                                        </li>
                                        <li class="class=" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_20"
                                                aria-selected="false" role="tab"
                                                style="color: black;background: #faf8ee;margin: 3px;font-weight: 500;font-size: 0.75em;"
                                                tabindex="-1">In-bound<span
                                                    style="margin-left: 10px;font-weight: bold;">10
                                                </span></a>
                                        </li>
                                        <li class="class=" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_21"
                                                aria-selected="false" role="tab"
                                                style="color: black;background: #faf8ee;margin: 3px;font-weight: 500;font-size: 0.75em;"
                                                tabindex="-1">Out-bound<span
                                                    style="margin-left: 10px;font-weight: bold;">10
                                                </span></a>
                                        </li>
                                        <li class="class=" role="presentation">
                                            <a class="nav-link active" data-bs-toggle="tab" href="#kt_tab_pane_22"
                                                aria-selected="true" role="tab"
                                                style="color: black;background: #d4d4d4;margin: 3px;border-radius: 0;border-top: 1px solid black;font-weight: 500;font-size: 0.75em;">XBAG
                                                <span style="color: green;margin-left: 10px;font-weight: bold;border-bottom: 1px solid green;">10</span></a>
                                        </li>

                                    </ul>
                                    <div class="tab-pane fade" id="kt_tab_pane_17" role="tabpanel">
                                    </div>
                                    <div class="tab-pane fade" id="kt_tab_pane_18" role="tabpanel">

                                        <div class="col-md-12 mt-4 mb-4">
                                            <h4 class="pnl">
                                                <span class="margin-right-10"><span class="color-item inbound"></span>
                                                    -
                                                    Inbound</span>
                                                <span class="margin-right-10"><span
                                                        class="color-item outbound"></span> -
                                                    Outbound</span>
                                                <span class="margin-right-10"><span
                                                        class="color-item outbound-inbound"></span>
                                                    - Inbound/Outbound</span>
                                                <span class="margin-right-10"><span class="color-item inf"></span> -
                                                    Infant</span>
                                                <span class="margin-right-10"><i class="fa fa-md fa-suitcase"></i> -
                                                    Extra
                                                    Baggage</span>
                                            </h4>
                                        </div>

                                        <div class="clearfix"></div>

                                        <div id="PRL-container"
                                            style="min-height: 200px ; max-height: 436px; overflow: auto;">
                                            <table id="PRL-table" class="table table-bordered table-striped table-hover" data-opened="1">
                                                <thead>
                                                    <tr>
                                                        <th width="5%">No</th>
                                                        <th width="5%">SEQ</th>
                                                        <th><i class="fa fa-md fa-suitcase"></i></th>
                                                        <th>First Name</th>
                                                        <th>Last Name</th>
                                                        <th>G</th>
                                                        <th>Seat</th>
                                                        <th>GRP</th>
                                                        <th>Ticket No</th>
                                                        <th>CPN</th>
                                                        <th>PNR</th>
                                                        <th>FQTV</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="PRL-table-body"></tbody>
                                            </table>
                                        </div>

                                    </div>
                                    <div class="tab-pane fade" id="kt_tab_pane_19" role="tabpanel">
                                        <div id="PRL-details-container"
                                            style="min-height: 300px ; max-height: 436px; overflow: auto;">
                                            <table id="PRL-details-table"
                                                class="table table-bordered table-striped table-hover"
                                                data-opened="0">
                                                <thead>
                                                    <tr>
                                                        <th rowspan="2" width="5%">No</th>
                                                        <th rowspan="2">First Name</th>
                                                        <th rowspan="2">Last Name</th>
                                                        <th colspan="3" data-center="">Baggage</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Pcs</th>
                                                        <th>Weight</th>
                                                        <th>Tag Number</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="PRL-details-table-body"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="kt_tab_pane_20" role="tabpanel">
                                        <div id="PRL-inbound-container"
                                            style="min-height: 300px ; max-height: 436px; overflow: auto;">
                                            <table id="PRL-inbound-table"
                                                class="table table-bordered table-striped table-hover"
                                                data-opened="0">
                                                <thead>
                                                    <tr>
                                                        <th width="5%">No</th>
                                                        <th>First Name</th>
                                                        <th>Last Name</th>
                                                        <th>Flight Number</th>
                                                        <th>RBD</th>
                                                        <th>Arrival</th>
                                                        <th>Origin</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="PRL-inbound-table-body"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="kt_tab_pane_21" role="tabpanel">
                                        <div id="PRL-outbound-container"
                                            style="min-height: 300px ; max-height: 436px; overflow: auto;">
                                            <table id="PRL-outbound-table"
                                                class="table table-bordered table-striped table-hover"
                                                data-opened="0">
                                                <thead>
                                                    <tr>
                                                        <th rowspan="2">No</th>
                                                        <th colspan="2">Passenger</th>
                                                        <th colspan="4">Flight Details</th>
                                                        <th colspan="2">PTM Data</th>
                                                        <th colspan="2">Baggage</th>
                                                    </tr>
                                                    <tr>
                                                        <th>First Name</th>
                                                        <th>Last Name</th>
                                                        <th rowspan="2">Flight Number</th>
                                                        <th rowspan="2">RBD</th>
                                                        <th rowspan="2">Departure</th>
                                                        <th rowspan="2">Destination</th>
                                                        <th>Other Info</th>
                                                        <th>PAX</th>
                                                        <th>PCS</th>
                                                        <th>WT</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="PRL-outbound-table-body"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade active show" id="kt_tab_pane_22" role="tabpanel">
                                        <table class="table table-bordered table-striped table-responsive">
                                            <tbody>
                                                <tr>
                                                    <th class="table-heading" style="width: 6%">No</th>
                                                    <th class="table-heading" style="width: 30%">First Name</th>
                                                    <th class="table-heading" style="width: 25%;">Last Name</th>
                                                    <th class="table-heading" style="width: 40%;">Weight</th>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">1</td>
                                                    <td class="y-row" >JANWALTERSDORPH</td>
                                                    <td class="y-row">Jai</td>
                                                    <td class="y-row">Paid 20kg</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">2</td>
                                                    <td class="y-row">Nico</td>
                                                    <td class="y-row">Jai</td>
                                                    <td class="y-row">Paid 20kg</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">3</td>
                                                    <td class="y-row" >JANWALTERSDORPH</td>
                                                    <td class="y-row">Jai</td>
                                                    <td class="y-row">Paid 20kg</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">4</td>
                                                    <td class="y-row" >JANWALTERSDORPH</td>
                                                    <td class="y-row">Jai</td>
                                                    <td class="y-row">Paid 20kg</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">5</td>
                                                    <td class="y-row" >JANWALTERSDORPH</td>
                                                    <td class="y-row">Jai</td>
                                                    <td class="y-row">Paid 20kg</td>
                                                </tr>
                                            </tbody>
                                        </table>

                                    </div>

                                </div>
                                <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel">
                                    {{-- <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link active" data-bs-toggle="tab" href="#kt_tab_pane_23"
                                                aria-selected="true" role="tab">Message</a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_24"
                                                aria-selected="false" tabindex="-1" role="tab">Passengers</a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_25"
                                                aria-selected="false" tabindex="-1" role="tab">Details</a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_26"
                                                aria-selected="false" tabindex="-1" role="tab">Inbound</a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_27"
                                                aria-selected="false" tabindex="-1" role="tab">Outbound</a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_28"
                                                aria-selected="false" tabindex="-1" role="tab">XBAG</a>
                                        </li>

                                    </ul> --}}

                                </div>
                                <div class="tab-pane fade" id="kt_tab_pane_23" role="tabpanel"></div>
                                <div class="tab-pane fade" id="kt_tab_pane_24" role="tabpanel">

                                    <div class="col-md-12 mt-5">
                                        <h4 class="pnl">
                                            <span class="margin-right-10"><span class="color-item inbound"></span>
                                                -
                                                Inbound</span>
                                            <span class="margin-right-10"><span class="color-item outbound"></span> -
                                                Outbound</span>
                                            <span class="margin-right-10"><span
                                                    class="color-item outbound-inbound"></span>
                                                - Inbound/Outbound</span>
                                            <span class="margin-right-10"><span class="color-item inf"></span> -
                                                Infant</span>
                                            <span class="margin-right-10"><i class="fa fa-md fa-suitcase"></i> -
                                                Extra
                                                Baggage</span>
                                        </h4>
                                    </div>

                                    <div class="clearfix"></div>

                                    <div id="PRL-container"
                                        style="min-height: 200px ; max-height: 436px; overflow: auto;">
                                        <table id="PRL-table" class="table table-bordered table-striped table-hover"
                                            data-opened="1">
                                            <thead>
                                                <tr>
                                                    <th width="5%">No</th>
                                                    <th width="5%">SEQ</th>
                                                    <th><i class="fa fa-md fa-suitcase"></i></th>
                                                    <th>First Name</th>
                                                    <th>Last Name</th>
                                                    <th>G</th>
                                                    <th>Seat</th>
                                                    <th>GRP</th>
                                                    <th>Ticket No</th>
                                                    <th>CPN</th>
                                                    <th>PNR</th>
                                                    <th>FQTV</th>
                                                </tr>
                                            </thead>
                                            <tbody id="PRL-table-body"></tbody>
                                        </table>
                                    </div>

                                </div>
                                <div class="tab-pane fade" id="kt_tab_pane_25" role="tabpanel">
                                    <div id="PRL-details-container"
                                        style="min-height: 300px ; max-height: 436px; overflow: auto;">
                                        <table id="PRL-details-table"
                                            class="table table-bordered table-striped table-hover" data-opened="0">
                                            <thead>
                                                <tr>
                                                    <th rowspan="2" width="5%">No</th>
                                                    <th rowspan="2">First Name</th>
                                                    <th rowspan="2">Last Name</th>

                                                    <th colspan="3" data-center="">Baggage</th>
                                                </tr>
                                                <tr>
                                                    <th>Pcs</th>
                                                    <th>Weight</th>
                                                    <th>Tag Number</th>
                                                </tr>
                                            </thead>
                                            <tbody id="PRL-details-table-body"></tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="kt_tab_pane_26" role="tabpanel">
                                    <div id="PRL-inbound-container"
                                        style="min-height: 300px ; max-height: 436px; overflow: auto;">
                                        <table id="PRL-inbound-table"
                                            class="table table-bordered table-striped table-hover" data-opened="0">
                                            <thead>
                                                <tr>
                                                    <th width="5%">No</th>
                                                    <th>First Name</th>
                                                    <th>Last Name</th>
                                                    <th>Flight Number</th>
                                                    <th>RBD</th>
                                                    <th>Arrival</th>
                                                    <th>Origin</th>
                                                </tr>
                                            </thead>
                                            <tbody id="PRL-inbound-table-body"></tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="kt_tab_pane_27" role="tabpanel">
                                    <div id="PRL-outbound-container"
                                        style="min-height: 300px ; max-height: 436px; overflow: auto;">
                                        <table id="PRL-outbound-table"
                                            class="table table-bordered table-striped table-hover" data-opened="0">
                                            <thead>
                                                <tr>
                                                    <th rowspan="2">No</th>
                                                    <th colspan="2">Passenger</th>
                                                    <th colspan="4">Flight Details</th>
                                                    <th colspan="2">PTM Data</th>
                                                    <th colspan="2">Baggage</th>
                                                </tr>
                                                <tr>
                                                    <th>First Name</th>
                                                    <th>Last Name</th>

                                                    <th rowspan="2">Flight Number</th>
                                                    <th rowspan="2">RBD</th>
                                                    <th rowspan="2">Departure</th>
                                                    <th rowspan="2">Destination</th>

                                                    <th>Other Info</th>
                                                    <th>PAX</th>

                                                    <th>PCS</th>
                                                    <th>WT</th>
                                                </tr>
                                            </thead>
                                            <tbody id="PRL-outbound-table-body"></tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="kt_tab_pane_28" role="tabpanel">
                                    <div id="PRL-xbag-container"
                                        style="min-height: 300px ; max-height: 436px; overflow: auto;">
                                        <table id="PRL-xbag-table"
                                            class="table table-bordered table-striped table-hover" data-opened="0">
                                            <thead>
                                                <tr>
                                                    <th width="5%">No</th>
                                                    <th>First Name</th>
                                                    <th>Last Name</th>
                                                    <th>Weight</th>
                                                </tr>
                                            </thead>
                                            <tbody id="PRL-xbag-table-body"></tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade " id="kt_tab_pane_3" role="tabpanel">
                                    <div class="flight-info-header p-0" style="padding:0px; background-color: #ffffff" id="ldm-msg">
                                        <table class="table-responsive" style="width: 34%;">
                                            <tbody>
                                                <tr>
                                                    <th colspan="4" class="table-heading border-3 border-white border-bottom">FLIGHT DETAILS</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="2"
                                                        class="table-heading"style="border-right: 2px solid white">
                                                        DEPARTURE</th>
                                                    <th colspan="2" class="table-heading">ARRIVAL</th>
                                                </tr>
                                                <tr>
                                                    <td class="y-row" style="width: 6%;">STD</td>
                                                    <td class="g-row" style="width: 8.5%;">Aug 26, 06:00
                                                    </td>
                                                    <td class="y-row" style="width: 6%;">STA</td>
                                                    <td class="g-row" style="width: 9.5%;">Aug 26, 08:15</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">PTD</td>
                                                    <td class="g-row">06:00</td>
                                                    <td class="y-row">PTA</td>
                                                    <td class="g-row">08:15</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">ETD</td>
                                                    <td class="g-row">--</td>
                                                    <td class="y-row">ETA
                                                    </td>
                                                    <td class="g-row">08:28</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">ATD</td>
                                                    <td class="g-row">06:09</td>
                                                    <td class="y-row">TDN
                                                    </td>
                                                    <td class="g-row">08:11</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">ABN</td>
                                                    <td class="g-row">06:45</td>
                                                    <td class="y-row">ATA
                                                    </td>
                                                    <td class="g-row">08:23</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">--</td>
                                                    <td class="g-row">--</td>
                                                    <td class="y-row">--
                                                    </td>
                                                    <td class="g-row">--</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">--</td>
                                                    <td class="g-row">--</td>
                                                    <td class="y-row">--
                                                    </td>
                                                    <td class="g-row">--</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">--</td>
                                                    <td class="g-row">--</td>
                                                    <td class="y-row">--
                                                    </td>
                                                    <td class="g-row">--</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">--</td>
                                                    <td class="g-row">--</td>
                                                    <td class="y-row">--
                                                    </td>
                                                    <td class="g-row">--</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 33.2%;margin-left: -5px;">
                                            <tbody>
                                                <tr>
                                                    <th colspan="4" class="table-heading border-3 border-white border-bottom">PAX BOOKED - PNL</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="1" class="table-heading"></th>
                                                    <th colspan="1"
                                                        class="table-heading border-3 border-white border-end">
                                                        TOTAL</th>
                                                    <th colspan="1" class="table-heading border-3 border-white border-end"
                                                        style="width: 9.5%">
                                                        SAW-FRA</th>
                                                    <th colspan="1" class="table-heading" style="width: 9.5%;">
                                                        SAW-LHR</th>
                                                </tr>
                                                <tr>
                                                    <td class="y-row" style="width: 25%;">F</td>
                                                    <td class="g-row" style="width:25.5%;"></td>
                                                    <td class="g-row" style="width:25.5%;"></td>
                                                    <td class="g-row" style="width: 34.5%;"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">C</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">W</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">Y</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">INF</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <th colspan="4" class="table-heading">PAX - MVT</th>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">PAX</td>
                                                    <td class="g-row" colspan="3">137</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">INF</td>
                                                    <td class="g-row" colspan="3"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">TOTAL</td>
                                                    <td class="g-row" colspan="3"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 32.2%;margin-left: -5px;">
                                            <tbody>
                                                <tr>
                                                    <th colspan="4" class="table-heading border-3 border-white border-bottom">PAX ACTUAL - LDM</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="1" class="table-heading"></th>
                                                    <th colspan="1"
                                                        class="table-heading border-3 border-white border-end">
                                                        TOTAL</th>
                                                    <th colspan="1" class="table-heading border-3 border-white border-end">SAW-FRA</th>
                                                    <th colspan="1" class="table-heading">SAW-LHR</th>
                                                </tr>
                                                <tr>
                                                    <td class="y-row" style="width:25%;">F</td>
                                                    <td class="g-row" style="width: 25.5%;"></td>
                                                    <td class="g-row" style="width: 25.5%;"></td>
                                                    <td class="g-row" style="width: 34.5%;"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">C</td>
                                                    <td class="g-row">2</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">W</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">Y</td>
                                                    <td class="g-row">135</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">INF</td>
                                                    <td class="g-row">1</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">CH</td>
                                                    <td class="g-row">5</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">AD</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">M</td>
                                                    <td class="g-row">66</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">F</td>
                                                    <td class="g-row">66</td>
                                                    <td class="g-row"></td>
                                                    <td class="g-row"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 27%;">
                                            <tbody>
                                                <tr>
                                                    <th colspan="1" class="table-heading"></th>
                                                    <th colspan="1" class="table-heading">BAGGAGE PCs/WT</th>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">SAW-FRA</td>
                                                    <td class="g-row">999/10000</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">SAW-LHR</td>
                                                    <td class="g-row">999/10000</td>
                                                </tr>
                                                <tr>
                                                    <td class="y-row">TOTAL</td>
                                                    <td class="g-row">---</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 18.7%;margin-left: -5px;">
                                            <tbody>
                                                <tr>
                                                    <th colspan="2" class="table-heading">CARGO PCs/WT</th>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 18.7%;margin-left: -5px;">
                                            <tbody>
                                                <tr>
                                                    <th colspan="2" class="table-heading">EIC PCs/WT</th>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 18.7%;margin-left: -5px;">
                                            <tbody>
                                                <tr>
                                                    <th colspan="2" class="table-heading">MAIL PCs/WT</th>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 16.7%;margin-left: -5px;">
                                            <tbody>
                                                <tr>
                                                    <th colspan="2" class="table-heading">TOTAL</th>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="g-row">-</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 11%;margin-bottom:18px;">
                                            <tbody>
                                                <tr>
                                                    <th colspan="2" class="table-heading">FUEL INFO</th>
                                                </tr>
                                            </tbody>
                                            <table class="table-responsive" style="width: 11%;">
                                                <tbody>
                                                    <tr>
                                                        <th colspan="2" class="table-heading">TRIP FUEL</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="g-row">999,999</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table-responsive" style="width: 11%;margin-left: -5px;">
                                                <tbody>
                                                    <tr>
                                                        <th colspan="2" class="table-heading">TAXI FUEL</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="g-row">99,000</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table-responsive" style="width: 13.5%;margin-left: -5px;">
                                                <tbody>
                                                    <tr>
                                                        <th colspan="2" class="table-heading">TAKE-OFF FUEL</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="g-row">999,000</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table-responsive" style="width: 11%;margin-left: -5px;">
                                                <tbody>
                                                    <tr>
                                                        <th colspan="2" class="table-heading">TRIP FUEL</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="g-row">999,999</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table-responsive" style="width: 11%;margin-left: -5px;">
                                                <tbody>
                                                    <tr>
                                                        <th colspan="2" class="table-heading">E.E.T.</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="g-row">15:30</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table-responsive" style="width: 11%;margin-left: -5px;">
                                                <tbody>
                                                    <tr>
                                                        <th colspan="2" class="table-heading">CREW</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="g-row">4/22</td>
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
                                <div class="tab-pane fade" id="kt_tab_pane_4" role="tabpanel">
                                    <div class="row mt-3">
                                        <div class="col ">
                                            <div class="upperHead">
                                                <div class="square1 mt-1"></div> &nbsp;- Departure
                                            </div>
                                            <div id="departure-msg">
                                                <div class="departureBody p-3 mb-2">
                                                    MVT<br>
                                                    AY1482/09.OHLZL.MUC<br>
                                                    AD8932/8945 EA1151 HEL<br>
                                                    DL81/8882<br>
                                                    <br>
                                                    <br>
                                                    --b1_a61d13d5c12304c1488982eeebdcc3d7--<br>
                                                    Source: MUC Operations /MUC.Operations@swissportlosch.com/<br>
                                                    Received: 09-Nov-23 10:21:04
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col ">
                                            <div class="upperHead">
                                                <div class="square2 mt-1"></div>&nbsp; - Arrival
                                            </div>
                                            <div id="arrival-msg">
                                                <div class="arrivalBody p-3 mb-2">
                                                    MVT<br>
                                                    AY1482/09.OHLZL.MUC<br>
                                                    AD8932/8945 EA1151 HEL<br>
                                                    <br>
                                                    Source: MUC Operations /MUC.Operations@swissportlosch.com/<br>
                                                    Received: 09-Nov-23 10:21:04
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="kt_tab_pane_5" role="tabpanel">
                                    <div class="popupYellowBody mt-3 p-3 mb-2">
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
                                <div class="tab-pane fade" id="kt_tab_pane_6" role="tabpanel">
                                    <div class="popupYellowBody mt-3 p-3 mb-2">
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
                                <div class="tab-pane fade" id="kt_tab_pane_7" role="tabpanel">
                                    <div class="popupYellowBody mt-3 p-3 mb-2">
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
                                <div class="tab-pane fade" id="kt_tab_pane_8" role="tabpanel">
                                    <div class="popupYellowBody mt-3 p-3 mb-2">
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
                                <div class="tab-pane fade" id="kt_tab_pane_9" role="tabpanel">
                                    <div class="popupYellowBody mt-3 p-3 mb-2">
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
                                <div class="tab-pane fade" id="kt_tab_pane_10" role="tabpanel">
                                    <div class="popupYellowBody mt-3 p-3 mb-2">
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
                                <div class="tab-pane fade" id="kt_tab_pane_11" role="tabpanel">
                                    <div class="popupYellowBody mt-3 p-3 mb-2">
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
                                <div class="tab-pane fade" id="kt_tab_pane_12" role="tabpanel">
                                    <div class="popupYellowBody mt-3 p-3 mb-2">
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
                                <div class="tab-pane fade" id="kt_tab_pane_13" role="tabpanel">
                                    <div class="popupYellowBody mt-3 p-3 mb-2">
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
                                <div class="tab-pane fade" id="kt_tab_pane_14" role="tabpanel">
                                    <div class="popupYellowBody mt-3 p-3 mb-2">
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
                                <div class="tab-pane fade" id="kt_tab_pane_15" role="tabpanel">
                                    <div class="popupYellowBody mt-3 p-3 mb-2">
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
                                <div class="tab-pane fade" id="kt_tab_pane_16" role="tabpanel">
                                    <div class="col-lg-12 staff-container" data-type=""
                                        style="min-height: 165px; max-height:500px; overflow: auto; padding: 0;">
                                        <table class="table-responsive" style="width: 11%;">
                                            <tbody>
                                                <tr>
                                                    <th class="table-heading">SLA</th>

                                                </tr>
                                                <tr>
                                                    <td class="even-row"><span
                                                            class="label font-sm bg-blue">B-COOR</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="even-row"><span
                                                            class="label font-sm bg-blue">C-COOR</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="odd-row">1</td>
                                                </tr>
                                                <tr>
                                                    <td class="odd-row">2</td>
                                                </tr>
                                                <tr>
                                                    <td class="even-row"><span
                                                            class="label font-sm bg-blue">GATE</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="odd-row">1</td>
                                                </tr>
                                                <tr>
                                                    <td class="even-row"><span
                                                            class="label font-sm bg-blue">TRC</span>
                                                    </td>
                                                </tr>

                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 29%;margin-left: -5px">
                                            <tbody>
                                                <tr>
                                                    <th class="table-heading">Staff</th>

                                                </tr>
                                                <tr>
                                                    <td class="even-row">
                                                        <span class="label bg-blue">DEPARTURE</span>
                                                        <span class="label text-black-require">Required : 1</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="even-row">
                                                        <span class="label bg-blue">DEPARTURE</span>
                                                        <span class="label text-black-require">Required : 1</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="odd-row">FRA - Jasmina Nikoloska</td>
                                                </tr>
                                                <tr>
                                                    <td class="odd-row">FRA - Jasmina Nikoloska</td>
                                                </tr>
                                                <tr>

                                                    <td class="even-row">
                                                        <span class="label bg-blue">DEPARTURE</span>
                                                        <span class="label text-black-require">Required : 1</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="odd-row">FRA - Jasmina Nikoloska</td>
                                                </tr>
                                                <tr>

                                                    <td class="even-row">
                                                        <span class="label bg-blue">DEPARTURE</span>
                                                        <span class="label text-black-require">Required : 1</span>
                                                    </td>
                                                </tr>

                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 22%;margin-left: -5px">
                                            <tbody>
                                                <tr>
                                                    <th class="table-heading">Start Time</th>

                                                </tr>
                                                <tr>
                                                    <td class="even-row">
                                                        <span class="label text-black-date">Aug 28, 06:30</span><span
                                                            class="label label-warning-sla">SLA</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="even-row">
                                                        <span class="label text-black-date">Aug 28, 06:30</span><span
                                                            class="label label-warning-sla">SLA</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="odd-row">
                                                        <span class="label text-black-date">Aug 28, 06:30</span><span
                                                            class="label label-success pln">PLN</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="odd-row">
                                                        <span class="label text-black-date">Aug 28, 06:30</span><span
                                                            class="label label-success pln">PLN</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="even-row">
                                                        <span class="label text-black-date">Aug 28, 06:30</span><span
                                                            class="label label-warning-sla">SLA</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="odd-row">
                                                        <span class="label text-black-date">Aug 28, 06:30</span><span
                                                            class="label label-success pln">PLN</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="even-row">
                                                        <span class="label text-black-date">Aug 28, 06:30</span><span
                                                            class="label label-warning-sla">SLA</span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 22%;margin-left: -5px">
                                            <tbody>
                                                <tr>
                                                    <th class="table-heading">Release Time</th>

                                                </tr>
                                                <tr>
                                                    <td class="even-row">
                                                        <span class="label text-black-date">Aug 28, 06:30</span><span
                                                            class="label label-warning-sla">SLA</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="even-row">
                                                        <span class="label text-black-date">Aug 28, 06:30</span><span
                                                            class="label label-warning-sla">SLA</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="odd-row">
                                                        <span class="label text-black-date">Aug 28, 06:30</span><span
                                                            class="label label-success pln">PLN</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="odd-row">
                                                        <span class="label text-black-date">Aug 28, 06:30</span><span
                                                            class="label label-success pln">PLN</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="even-row">
                                                        <span class="label text-black-date">Aug 28, 06:30</span><span
                                                            class="label label-warning-sla">SLA</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="odd-row">
                                                        <span class="label text-black-date">Aug 28, 06:30</span><span
                                                            class="label label-success pln">PLN</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="even-row">
                                                        <span class="label text-black-date">Aug 28, 06:30</span><span
                                                            class="label label-warning-sla">SLA</span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-responsive" style="width: 15.9%;margin-left: -5px">
                                            <tbody>
                                                <tr>
                                                    <th class="table-heading">Duration</th>

                                                </tr>
                                                <tr>
                                                    <td class="even-row">
                                                        <span class="label text-black-date">06:30</span><span
                                                            class="label label-warning-sla">SLA</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="even-row">
                                                        <span class="label text-black-date">06:30</span><span
                                                            class="label label-warning-sla">SLA</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="odd-row">
                                                        <span class="label text-black-date">06:30</span><span
                                                            class="label label-success pln">PLN</span>
                                                    </td>
                                                </tr>

                                                <tr>

                                                    <td class="odd-row">
                                                        <span class="label text-black-date">06:30</span><span
                                                            class="label label-success pln">PLN</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="even-row">
                                                        <span class="label text-black-date">06:30</span><span
                                                            class="label label-warning-sla">SLA</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="odd-row">
                                                        <span class="label text-black-date">06:30</span><span
                                                            class="label label-success pln">PLN</span>
                                                    </td>
                                                </tr>
                                                <tr>

                                                    <td class="even-row">
                                                        <span class="label text-black-date">06:30</span><span
                                                            class="label label-warning-sla">SLA</span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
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
<style>
    #kt_tab_pane_22 .y-row{
text-align: left !important
    }
    #kt_modal_scrollable_2 img.header-airline-logo {
        width: 7%;
        border: 1px solid #00000047;
        border-radius: 5px;
    }

    #kt_modal_scrollable_2 fieldset {
        display: none;
    }

    #kt_modal_scrollable_2 fieldset.show {
        display: block;
    }

    #kt_modal_scrollable_2 select:focus,
    #kt_modal_scrollable_2 input:focus {
        -moz-box-shadow: none !important;
        -webkit-box-shadow: none !important;
        box-shadow: none !important;
        border: 1px solid #2196F3 !important;
        outline-width: 0 !important;
        font-weight: 400;
    }

    #kt_modal_scrollable_2 button:focus {
        -moz-box-shadow: none !important;
        -webkit-box-shadow: none !important;
        box-shadow: none !important;
        outline-width: 0;
    }

    #kt_modal_scrollable_2 .tabs {
        margin: 0px 10px 6px 2px;
        cursor: pointer;
        background: #efefef6b;
    }

    #kt_modal_scrollable_2 .tabs:hover,
    #kt_modal_scrollable_2 .tabs.active {
        border-bottom: 1px solid #2196F3;
    }

    #kt_modal_scrollable_2 a:hover {
        text-decoration: none;
        color: #1565C0;
    }

    #kt_modal_scrollable_2 .box {
        margin-bottom: 10px;
        border-radius: 5px;
        padding: 10px;
    }

    #kt_modal_scrollable_2 .modal-backdrop {
        background-color: #64B5F6;
    }

    #kt_modal_scrollable_2 .line {
        background-color: #CFD8DC;
        height: 1px;
        width: 100%;
    }

    @media screen and (max-width: 768px) {
        #kt_modal_scrollable_2 .tabs h6 {
            font-size: 12px;
        }
    }

    #kt_modal_scrollable_2 .flight_color {
        display: inline-block;
        width: 20px;
        height: 20px;
        line-height: 20px;
        box-shadow: none !important;
    }

    #kt_modal_scrollable_2 div.timeline-frame div.available,
    #kt_modal_scrollable_2 .available {
        background: #3a3a3a;
        background: -webkit-linear-gradient(#3a3a3a, #949494);
        background: -o-linear-gradient(#3a3a3a, #949494);
        background: -moz-linear-gradient(#3a3a3a, #949494);
        background: linear-gradient(#3a3a3a, #949494);
        border-color: #000;
        border-width: 2px;
        box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);
    }

    #kt_modal_scrollable_2 div.timeline-frame div.on_time,
    #kt_modal_scrollable_2 .on_time {
        background: #003f00;
        background: -webkit-linear-gradient(#003f00, #007107);
        background: -o-linear-gradient(#003f00, #007107);
        background: -moz-linear-gradient(#003f00, #007107);
        background: linear-gradient(#003f00, #007107);
        border-color: #000;
        border-width: 2px;
        box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);
    }

    #kt_modal_scrollable_2 div.timeline-frame div.delayed,
    #kt_modal_scrollable_2 .delayed {
        background: #BC2423;
        background: -webkit-linear-gradient(#690007, #BC2423);
        background: -o-linear-gradient(#690007, #BC2423);
        background: -moz-linear-gradient(#690007, #BC2423);
        background: linear-gradient(#690007, #BC2423);
        border-color: #000;
        border-width: 2px;
        box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);
    }

    #kt_modal_scrollable_2 div.timeline-frame div.diversion,
    #kt_modal_scrollable_2 .diversion {
        background: #1fb4e0;
        background: -webkit-linear-gradient(#1fb4e0, #006a8a);
        background: -o-linear-gradient(#1fb4e0, #006a8a);
        background: -moz-linear-gradient(#1fb4e0, #006a8a);
        background: linear-gradient(#1fb4e0, #006a8a);
        border-color: #000 !important;
        border-width: 2px !important;
        box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);
    }

    #kt_modal_scrollable_2 div.timeline-frame div.created_by_email,
    #kt_modal_scrollable_2 .created_by_email {
        background: #0014ff;
        background: -webkit-linear-gradient(#0014ff, #005fd4);
        background: -o-linear-gradient(#0014ff, #005fd4);
        background: -moz-linear-gradient(#0014ff, #005fd4);
        background: linear-gradient(#0014ff, #005fd4);
        border-color: #000;
        border-width: 2px;
        box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);
    }

    #kt_modal_scrollable_2 div.timeline-frame div.edited_by_email,
    #kt_modal_scrollable_2 .edited_by_email {
        background: #563901;
        background: -webkit-linear-gradient(#563901, #9e8200);
        background: -o-linear-gradient(#563901, #9e8200);
        background: -moz-linear-gradient(#563901, #9e8200);
        background: linear-gradient(#563901, #9e8200);
        border-color: #000;
        border-width: 2px;
        box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);
    }

    #kt_modal_scrollable_2 div.timeline-frame div.edited,
    #kt_modal_scrollable_2 .edited {
        background: #c852c8;
        background: -webkit-linear-gradient(#81007f, #c852c8);
        background: -o-linear-gradient(#81007f, #c852c8);
        background: -moz-linear-gradient(#81007f, #c852c8);
        background: linear-gradient(#81007f, #c852c8);
        border-color: #000;
        border-width: 2px;
        box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);
    }

    #kt_modal_scrollable_2 div.timeline-frame div.manually_created,
    #kt_modal_scrollable_2 .manually_created {
        background: #ff6500;
        background: -webkit-linear-gradient(#e25d00, #ff6500);
        background: -o-linear-gradient(#e25d00, #ff6500);
        background: -moz-linear-gradient(#e25d00, #ff6500);
        background: linear-gradient(#e25d00, #ff6500);
        border-color: #000;
        border-width: 2px;
        box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);
    }

    #kt_modal_scrollable_2 div.timeline-frame div.et_delayed,
    #kt_modal_scrollable_2 .et_delayed {
        background: #934a00;
        background: -webkit-linear-gradient(#934a00, #b75d00);
        background: -o-linear-gradient(#934a00, #b75d00);
        background: -moz-linear-gradient(#934a00, #b75d00);
        background: linear-gradient(#934a00, #b75d00);
        border-color: #000;
        border-width: 2px;
        box-shadow: 1px 2px 1px rgba(0, 0, 0, 0.5);
    }

    #kt_modal_scrollable_2 .modal {
        --bs-modal-width: 75%;
    }

    #kt_modal_scrollable_2 th.inbound,
    #kt_modal_scrollable_2 tr.inbound,
    #kt_modal_scrollable_2 span.inbound {
        background-color: #4494d2 !important;
        color: #ffffff;
    }

    #kt_modal_scrollable_2 .color-item {
        width: 10px;
        height: 10px;
        display: inline-block;
    }

    #kt_modal_scrollable_2 th.outbound,
    #kt_modal_scrollable_2 tr.outbound,
    #kt_modal_scrollable_2 span.outbound {
        background-color: #d38b9b !important;
        color: #ffffff;
    }

    #kt_modal_scrollable_2 th.outbound-inbound,
    #kt_modal_scrollable_2 tr.outbound-inbound,
    #kt_modal_scrollable_2 span.outbound-inbound {
        background-image: -webkit-linear-gradient(top, #D38B9B 0%, #4494D2 100%) !important;
        background-image: -o-linear-gradient(top, #D38B9B 0%, #4494D2 100%) !important;
        background-image: -webkit-gradient(linear, left top, left bottom, from(#D38B9B), to(#4494D2)) !important;
        background-image: linear-gradient(to bottom, #D38B9B 0%, #4494D2 100%) !important;
        background-repeat: repeat-x;
        color: #ffffff;
    }

    #kt_modal_scrollable_2 tr.inf,
    #kt_modal_scrollable_2 td.inf,
    #kt_modal_scrollable_2 th.inf,
    #kt_modal_scrollable_2 span.inf {
        background-color: #bb6800 !important;
        color: #fff !important;
    }

    #kt_modal_scrollable_2 .has-message {
        background-color: #00ff2d;
        color: #000;
    }

    #kt_modal_scrollable_2 table.pax-modal>tbody>tr>td {
        border-bottom: 1px solid #ffffff;
        padding-left: 5px;
        padding-right: 5px;
        margin: 0;
        vertical-align: baseline;
        background-color: #3380ff;
        color: #fff;
        height: 19px;
    }

    #kt_modal_scrollable_2 table.pax-modal {
        margin: 0;
        padding: 0;
        border-right: 1px solid #ffffff;
        vertical-align: baseline;
        width: 100%;
    }

    #kt_modal_scrollable_2 table.pax-modal>tbody>tr>td.data {
        background-color: #cdedff;
        color: #ff4b00 !important;
    }

    #kt_modal_scrollable_2 .fade:not(.show) {
        opacity: 0;
        display: none;
    }

    #kt_modal_scrollable_2 .table-striped>tbody>tr:nth-of-type(odd) {
        background-color: #f9f9f9;
    }

    #kt_modal_scrollable_2 span.label.font-sm.label-primary {
        color: #fff;
        background-color: #004dcc !important;
        border-color: #004dcc !important;
    }

    #kt_modal_scrollable_2 span.label.label-warning {
        color: #fff;
        background-color: #e27d00 !important;
        border-color: #e27d00 !important;
    }

    #kt_modal_scrollable_2 span.label.label-success {
        color: #fff;
        background-color: #0c9a1b !important;
        border-color: #0c9a1b !important;
    }

    #kt_modal_scrollable_2 .label {
        display: inline;
        padding: 0.2em 0.6em 0.3em;
        font-size: 75%;
        font-weight: 700;
        line-height: 1;
        color: #fff;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: 0.25em;
    }

    #kt_modal_scrollable_2 .table-bordered,
    #kt_modal_scrollable_2 .table-bordered>tbody>tr>td,
    #kt_modal_scrollable_2 .table-bordered>tbody>tr>th,
    #kt_modal_scrollable_2 .table-bordered>tfoot>tr>td,
    #kt_modal_scrollable_2 .table-bordered>tfoot>tr>th,
    #kt_modal_scrollable_2 .table-bordered>thead>tr>td,
    #kt_modal_scrollable_2 .table-bordered>thead>tr>th {
        border: 1px solid #ddd;
    }

    #kt_modal_scrollable_2 .fc-border-separate thead tr,
    #kt_modal_scrollable_2 .table thead tr {
        background-color: #eee;
        background-image: -webkit-gradient(linear, 0 0, 0 100%, from(#f2f2f2), to(#fafafa));
        background-image: -webkit-linear-gradient(top, #f2f2f2 0, #fafafa 100%);
        background-image: -moz-linear-gradient(top, #f2f2f2 0, #fafafa 100%);
        background-image: -ms-linear-gradient(top, #f2f2f2 0, #fafafa 100%);
        background-image: -o-linear-gradient(top, #f2f2f2 0, #fafafa 100%);
        background-image: -linear-gradient(top, #f2f2f2 0, #fafafa 100%);
        font-size: 12px;
    }

    #kt_modal_scrollable_2 table.table>tbody>tr.sla-header>td {
        background-color: #dbffdc;
    }

    #kt_modal_scrollable_2 span.label.label-primary {
        color: #fff;
        background-color: #004dcc !important;
        border-color: #004dcc !important;
    }

    #kt_modal_scrollable_2 .margin-left-10 {
        margin-left: 10px !important;
    }
</style>
