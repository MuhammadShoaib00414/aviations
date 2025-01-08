<x-default-layout>
    @section('title')
        FLIGHT HANDLING REPORT
    @endsection
    <style>
        i.bi,
        i[class^="fonticon-"],
        i[class*=" fonticon-"],
        i[class^="fa-"],
        i[class^="la-"],
        i[class*=" la-"] {
            color: black !important;
            line-height: 0;
            font-size: 1.3rem;
        }

        table,
        td {
            border: 0px !important;
            border-right: 0px !important;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" onclick="window.history.go(-1); return false;" aria-current="page">Airline
                        Details</a></li>
                <li><a href="#">FHR</a></li>
            </ul>
        </div>
    </div>
    <div class="row mt-4 justify-content-between px-5 align-items-center">
        <div class="col-2">
            <img class="logo-img w-125px" src="{{ asset('storage/airline_img/BA.png') }}" alt="">
        </div>
        <div class="col-2 text-center">
            <div class="fw-bold fs-5">
                Company Name
            </div>
            <div class="fw-semibold fs-8">
                Frankfurt, Germany </div>
        </div>
        <div class="col-2">
            <div class="border rounded p-1 border-dark border-opacity-25">
                <div class=" fs-7">
                    Date : <span class="fw-bold fs-6">11 May 2024 </span>
                </div>
                <hr class="my-1">
                <div class=" fs-7">
                    Airport : <span class="fw-bold fs-6">FRA/EDDF </span>
                </div>
            </div>
        </div>
    </div>
 
    <div class="row ">
        <div class="col-lg-5 col-sm-12 mt-4">
            <div class="tabLowerTrc1 tables-structure h-md-100">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="table-heading-conf border-bottom py-0 border-dark fw-semibold" colspan="2">
                                <i class="fa-solid text-dark me-3 ms-1 fa-plane"></i> <b>FLIGHTS INFORMATION </b>
                            </th>
                        </tr>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <table class="w-100">
                                    <tbody>
                                        <tr>
                                            <td>
                                                Airline <span class="mb-0 ms-12">:</span> <b>British Airways </b>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <table>
                                                    <tr>
                                                        <td colspan="2"><b> Outbound Flight</b></td>
                                                    </tr>
                                                    <tr>
                                                        <td> Flight No</td>
                                                        <td> : BA 963</td>
                                                    </tr>
                                                    <tr>
                                                        <td> Aircraft Type</td>
                                                        <td> : A319</td>
                                                    </tr>
                                                    <tr>
                                                        <td> Aircraft Reg</td>
                                                        <td> : G-EUPW</td>
                                                    </tr>
                                                    <tr>
                                                        <td> STD</td>
                                                        <td> : 08 05:51</td>
                                                    </tr>
                                                    <tr>
                                                        <td> ATD </td>
                                                        <td> : 08 07:39</td>
                                                    </tr>
                                                    <tr>
                                                        <td> DL CODE</td>
                                                        <td class="text-danger"> : DL86/0011</td>
                                                    </tr>
                                                    <tr>
                                                        <td> DL TIME </td>
                                                        <td class="text-danger"> : 00:11</td>
                                                    </tr>
                                                </table>
                                            </td>
                                            <td class="align-top">
                                                <table>
                                                    <tr>
                                                        <td colspan="2"><b> Inbound Flight</b></td>
                                                    </tr>
                                                    <tr>
                                                        <td> Flight No</td>
                                                        <td> : 1234</td>
                                                    </tr>
                                                    <tr>
                                                        <td> Aircraft Type</td>
                                                        <td> : 1234</td>
                                                    </tr>
                                                    <tr>
                                                        <td> Aircraft Reg</td>
                                                        <td> : 1234</td>
                                                    </tr>
                                                    <tr>
                                                        <td> STA</td>
                                                        <td> : 1234</td>
                                                    </tr>
                                                    <tr>
                                                        <td> ATA </td>
                                                        <td>: 2:04 PM</td>
                                                    </tr>
                                                </table>
                                            </td>

                                        </tr>

                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-7 col-sm-12 mt-4">
            <div class="tabLowerTrc1 tables-structure h-md-100">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="table-heading-conf border-bottom py-0 border-dark fw-semibold" colspan="4">
                                <i class="fa-solid text-dark me-3 ms-1 fa-briefcase"></i> <b>PASSENGERS, BAGGAGE, CARGO,
                                    MAIL EIC
                                </b>
                            </th>
                        </tr>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="row">
                                    <div class="col-lg-4 col-sm-6 mt-2">
                                        <div class="border border-dark border-opacity-50 rounded p-2">
                                            <div><b>CFG</b></div>
                                            <div class="row">
                                                <div class="col-3 text-center">
                                                    F
                                                </div>
                                                <div class="col-3 text-center">
                                                    C
                                                </div>
                                                <div class="col-3 text-center">
                                                    W
                                                </div>
                                                <div class="col-3 text-center">
                                                    Y
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-3">
                                                    122
                                                </div>
                                                <div class="col-3">
                                                    53
                                                </div>
                                                <div class="col-3">
                                                    32
                                                </div>
                                                <div class="col-3">
                                                    09
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                   
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-sm-6 mt-2">
                                        <div class="border border-dark border-opacity-50 rounded p-2">
                                            <div><b>Booked Pax</b></div>
                                            <div class="row">
                                                <div class="col-2 text-center">
                                                    F
                                                </div>
                                                <div class="col-2 text-center">
                                                    C
                                                </div>
                                                <div class="col-2 text-center">
                                                    W
                                                </div>
                                                <div class="col-2 text-center">
                                                    Y
                                                </div>
                                                <div class="col-2 text-center">
                                                    Total
                                                </div>
                                                <div class="col-2 text-center">
                                                    INF
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2">
                                                    122
                                                </div>
                                                <div class="col-2">
                                                    53
                                                </div>
                                                <div class="col-2">
                                                    32
                                                </div>
                                                <div class="col-2">
                                                    09
                                                </div>
                                                <div class="col-2">
                                                    216
                                                </div>
                                                <div class="col-2">
                                                    02
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-6 mt-2">
                                        <div class="border border-dark border-opacity-50 rounded p-2">
                                            <div><b>Actual Pax</b></div>
                                            <div class="row">
                                                <div class="col-2 text-center">
                                                    F
                                                </div>
                                                <div class="col-2 text-center">
                                                    C
                                                </div>
                                                <div class="col-2 text-center">
                                                    W
                                                </div>
                                                <div class="col-2 text-center">
                                                    Y
                                                </div>
                                                <div class="col-2 text-center">
                                                    Total
                                                </div>
                                                <div class="col-2 text-center">
                                                    INF
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2">
                                                    122
                                                </div>
                                                <div class="col-2">
                                                    53
                                                </div>
                                                <div class="col-2">
                                                    32
                                                </div>
                                                <div class="col-2">
                                                    09
                                                </div>
                                                <div class="col-2">
                                                    216
                                                </div>
                                                <div class="col-2">
                                                    02
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12 col-sm-12 mt-2">
                                        <div class="border border-dark border-opacity-50 rounded p-2">
                                            <div><b>Payload</b></div>
                                            <div class="row">
                                                <div class="col-2 text-center">
                                                    CARGO
                                                </div>
                                                <div class="col-2 text-center">
                                                    BAG	
                                                </div>
                                                <div class="col-2 text-center">
                                                    MAIL
                                                </div>
                                                <div class="col-2 text-center">
                                                    EIC
                                                </div>
                                                <div class="col-2 text-center">
                                                    TRANSIT
                                                </div>
                                                <div class="col-2 text-center">
                                                    TOTAL
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-1 text-center">
                                                    PCS
                                                </div>
                                                <div class="col-1 text-center">
                                                    WT
                                                </div>
                                                <div class="col-1 text-center">
                                                    PCS
                                                </div>
                                                <div class="col-1 text-center">
                                                    WT
                                                </div>
                                                <div class="col-1 text-center">
                                                    PCS
                                                </div>
                                                <div class="col-1 text-center">
                                                    WT
                                                </div>
                                                <div class="col-1 text-center">
                                                    PCS
                                                </div>
                                                <div class="col-1 text-center">
                                                    WT
                                                </div>
                                                <div class="col-1 text-center">
                                                    PCS
                                                </div>
                                                <div class="col-1 text-center">
                                                    WT
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-1">
                                                    1000
                                                </div>
                                                <div class="col-1">
                                                    2000
                                                </div>
                                                <div class="col-1">
                                                    1000
                                                </div>
                                                <div class="col-1">
                                                    2000
                                                </div>
                                                <div class="col-1">
                                                    1000
                                                </div>
                                                <div class="col-1">
                                                    2000
                                                </div>
                                                <div class="col-1">
                                                    1000
                                                </div>
                                                <div class="col-1">
                                                    2000
                                                </div>
                                                <div class="col-1">
                                                    1000
                                                </div>
                                                <div class="col-1">
                                                    2000
                                                </div>
                                                <div class="col-2  text-center">
                                                    1000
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
    </div>
    <div class="row ">
        <div class="col-lg-12 col-sm-12 mt-8">
            <div class="tabLowerTrc1 tables-structure">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="table-heading-conf border-bottom py-0 border-dark fw-semibold" colspan="2">
                                <i class="fa-solid text-dark me-3 ms-1 fa-plane"></i> <b>FHR Details </b>
                            </th>
                        </tr>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="">
                                    <div class="input-group my-4">
                                        <textarea type="text" name="MISSED ARTSG 5 EXPLANATION" autocomplete="off" class="input rounded" rows="2" disabled></textarea>
                                        <label class="user-label">MISSED ARTSG 5 EXPLANATION</label>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="input-group mb-4">
                                        <textarea type="text" name="DELAY EXPLANATION" autocomplete="off" class="input rounded" rows="2" disabled></textarea>
                                        <label class="user-label">DELAY EXPLANATION</label>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="input-group mb-4">
                                        <textarea type="text" name="CHECK-IN/TKTG ISSUES" autocomplete="off" class="input rounded" rows="2" disabled></textarea>
                                        <label class="user-label">CHECK-IN/TKTG ISSUES</label>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="input-group mb-4">
                                        <textarea type="text" name="RAMP/CREWDISRUPTIVE PAX ETC" autocomplete="off" class="input rounded" rows="2" disabled></textarea>
                                        <label class="user-label">RAMP/CREWDISRUPTIVE PAX ETC</label>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="input-group mb-4">
                                        <textarea type="text" name="SAFETY/SECURITY/SYSTEM" autocomplete="off" class="input rounded" rows="2" disabled></textarea>
                                        <label class="user-label">SAFETY/SECURITY/SYSTEM</label>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="input-group mb-4">
                                        <textarea type="text" name="OTHER" autocomplete="off" class="input rounded" rows="2" disabled></textarea>
                                        <label class="user-label">OTHER</label>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="input-group mb-4">
                                        <textarea type="text" name="INVOL DENIED BOARDING" autocomplete="off" class="input rounded" rows="2" disabled></textarea>
                                        <label class="user-label">INVOL DENIED BOARDING</label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="row ">
        <div class="col-lg-5 col-sm-12">
            <div class="tabLowerTrc1 tables-structure h-md-100 mt-4">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="table-heading-conf border-bottom py-0 border-dark fw-semibold" colspan="6">
                                <i class="fa-solid text-dark me-3 ms-1 fa-chart-simple"></i> <b>TOTAL TIME SPENT </b>
                            </th>
                        </tr>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                Total Time on land
                            </td>
                            <td>
                                1:07 </td>
                        </tr>
                        <tr>
                            <td>
                                Total Cleaning
                            </td>
                            <td>
                                0:20 </td>
                        </tr>
                        <tr>
                            <td>
                                Total time Loaded
                            </td>
                            <td>
                                0:17 </td>
                        </tr>
                        <tr>
                            <td>
                                Total time Boarding
                            </td>
                            <td>
                                0:05 </td>
                        </tr>
                    </tbody>
                </table>
            </div>
          
        </div>
        <div class="col-lg-7 col-sm-12">
            <div class="tabLowerTrc1 tables-structure h-md-100 mt-4">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="table-heading-conf border-bottom py-0 border-dark fw-semibold" colspan="4">
                                <i class="fa-solid text-dark me-3 ms-1 fa-user-plus"></i> <b>STAFF </b>
                            </th>
                        </tr>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                Mechanic FAA / JAAR - Hrs.
                            </td>
                            <td class="w-70px">
                                1
                            </td>
                            <td rowspan="8" class="w-25"> Notes:
                                <div class="fw-bold">
                                    Delay 223
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Local Mechanic - Hrs. </td>
                            <td class="w-70px">
                                1
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Supervisor - Hrs
                            </td>
                            <td class="w-70px">
                                3
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Overnight toilet </td>
                            <td class="w-70px">
                                4
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Aseo turn around </td>
                            <td class="w-70px">
                                9
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Ramp Agents </td>
                            <td class="w-70px">
                                8
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Ramp makeup agents </td>
                            <td class="w-70px">
                                4
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Terminal Ramp Agents </td>
                            <td class="w-70px">
                                4
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Ramp agents check-in </td>
                            <td class="w-70px">
                                6
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Additional personnel requested </td>
                            <td class="w-70px">
                                1
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="row mb-5">
        <div class="col-lg-5 col-sm-12 mt-4">
            <div class="tabLowerTrc1 tables-structure mt-8">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="table-heading-conf border-bottom py-0 border-dark fw-semibold" colspan="2">
                                <i class="fa-regular text-dark me-3 ms-1 fa-clock"></i> <b>TIMES </b>
                            </th>
                        </tr>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="d-flex justify-content-between">
                                <div class="">
                                    F.O.D.
                                </div>
                                <table>
                                    <tbody>
                                        <tr>
                                            <td class="w-150px">
                                                Before Arrival
                                            </td>
                                            <td class="px-5">
                                                14:02
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-150px">
                                                Before Departure </td>
                                            <td class="px-5">
                                                14:57
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-150px">
                                                After Departure </td>
                                            <td class="px-5">
                                                15:02
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td class="d-flex justify-content-between">
                                <div class="">
                                    Arrival
                                </div>

                                <table>
                                    <tbody>
                                        <tr>
                                            <td class="w-150px">
                                                TOUCHDOWN
                                            </td>
                                            <td class="px-5">
                                                14:16
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-150px">
                                                IN-BLOCKS </td>
                                            <td class="px-5">
                                                14:08
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td class="d-flex justify-content-between">
                                <div class="">
                                    Baggage
                                </div>

                                <table>
                                    <tbody>
                                        <tr>
                                            <td class="w-150px">
                                                AM Open
                                            </td>
                                            <td class="px-5">
                                                14:19
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-150px">
                                                First BAG Off-loaded</td>
                                            <td class="px-5">
                                                14:22
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-150px">
                                                Last BAG Off-loaded</td>
                                            <td class="px-5">
                                                14:24
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-150px">
                                                First suitcase loaded</td>
                                            <td class="px-5">
                                                14:25
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-150px">
                                                BIN closed</td>
                                            <td class="px-5">
                                                14:42
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td class="d-flex justify-content-between">
                                <div class="">
                                    Baggage in
                                    Terminal
                                </div>

                                <table>
                                    <tbody>
                                        <tr>
                                            <td class="w-150px">
                                                First bag delivered
                                            </td>
                                            <td class="px-5">
                                                14:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-150px">
                                                Last Bag delivered</td>
                                            <td class="px-5">
                                                14:39
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td class="d-flex justify-content-between">
                                <div class="">
                                    Cleaning
                                </div>

                                <table>
                                    <tbody>
                                        <tr>
                                            <td class="w-150px">
                                                Started </td>
                                            <td class="px-5">
                                                13:29
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-150px">
                                                Finished </td>
                                            <td class="px-5">
                                                13:49
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-7 col-sm-12 mt-4">
            <div class="tabLowerTrc1 tables-structure mt-8">
                <div class="mt-4">
                    <div class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                        <i class="fa-regular text-dark me-3 ms-1 fa-chart-bar"></i><b>GRAPH </b>
                    </div>
                    <div id="kt_charts_widget_6" class="h-325px w-100 ps-4 pe-6"></div>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>
