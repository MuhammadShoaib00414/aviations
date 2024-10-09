<x-default-layout>
    @section('title')
        Flight Tracker
    @endsection

    @push('styles')
        <style>
            label {
                display: inline-block;
                max-width: 100%;
                margin-bottom: 5px;
                margin-top: 0.15rem;
                font-weight: 500;
            }

            .input:focus~label,
            input:valid~label,
            select:valid~label,
            textarea:valid~label {
                display: inline-block !important;
                max-width: 100% !important;
                font-weight: 500 !important;
                color: black;
                transform: translateY(0%) scale(0.8);
            }

            .mt-1-3 {
                margin-top: 0.35rem
            }
            .card{
                --bs-card-box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, .1);
            }
            .lightBlueBtn {
                background: #075aaa !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 0.65rem !important;
            }

            .redBtn {
                background: #eb2226 !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 0.65rem !important;
            }

            .greenBtn {
                background: rgb(12, 175, 85) !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 0.65rem !important;
            }

            .yellowBtn {
                background: rgb(240, 160, 11) !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 0.65rem !important;
            }
        </style>
    @endpush

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" class="secondStep">Flight Tracker</a></li>
            </ul>
        </div>
    </div>

    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col mx-4 mt-4 ">
                    <label class="mb-0 w-60px">Airline</label>
                    <select class="input rounded h-25px">
                        <option value="2">
                            4R | SEK | Star East Airlines
                        </option>
                    </select>
                </div>

                <div class="col mx-4 mt-4  ">
                    <label class="mb-0 w-60px">Airport</label>
                    <select class="input  rounded h-25px">
                        <option>EDDF | FRA</option>
                        <option>EDDH | HAM</option>
                        <option>EDDL | DUS</option>
                    </select>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 ms-3 mb-0 mt-1 ms-7">Flight Number</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option>Flight Number 1</option>
                            <option>Flight Number 2</option>
                            <option>Flight Number 3</option>
                        </select>
                    </div>
                </div>
                <div class="col mx-4 mt-4 ">
                    <div>
                        <label class=" fs-7 my-0 ms-7">From</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <input class="datepicker  input  rounded h-25px ms-2  ">
                    </div>
                </div>
                <div class="col mx-4 mt-4   ">
                    <label class="my-0">To </label>
                    <input class="datepicker input  rounded h-25px" id="input4">
                </div>
            </div>
        </div>

        <div class="card-footer p-3">
            <div class="row justify-content-end pe-lg-6">
                <div class="col-lg-1 col-sm-6 mt-1 px-1">
                    <button type="submit" class="submitButton mx-0 submitButton-red">
                        Reset
                    </button>
                </div>
                <div class="col-lg-1 col-sm-6 mt-1 px-1">
                    <button type="submit" class="submitButton mx-0">
                        Generate
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card my-2">
        <div class="card-body py-3 px-5"> 
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            <li class="nav-item-inner px-0" role="presentation">
                <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active " data-bs-toggle="tab" href="#flights" aria-selected="true" role="tab" tabindex="-1"> Flights</button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 " data-bs-toggle="tab" href="#flightMessages" aria-selected="false" role="tab" tabindex="-1"> Flight Messages</button>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane show active" id="flights" role="tabpanel">

                <ul class="nav nav-tabs nav-line-tabs" role="tablist">
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-0  text-dark border-0 position-relative active"
                            role="tab" aria-selected="true" href="#departureTab" data-bs-toggle="tab" tabindex="-1">
                            Departure
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-0  text-dark border-0 position-relative"
                            role="tab" aria-selected="false" href="#arrivalTab" data-bs-toggle="tab" tabindex="-1">
                            Arrival
                            <span class="underline"></span>
                        </a>
                    </li>

                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-0  text-dark border-0 position-relative"
                            role="tab" aria-selected="false" href="#allFlightsTab" data-bs-toggle="tab" tabindex="-1">
                            All
                            <span class="underline"></span>
                        </a>
                    </li>
                </ul>

                <div class="tab-content mt-5">
                    {{-- Departure Begin --}}
                        <div class="tab-pane fade show active bg-color-white editable_div w-100" id="departureTab">
                            <div class="row exportBtnsRow">
                    <div class="col searchCol ps-12">
                        <div class="d-flex align-items-center position-relative mt-2 mb-0">
                            <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" id="mySearchButtonAllFlights" data-kt-docs-table-filter="search"
                                name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search"
                                fdprocessedid="v4yw7m">
                        </div>
                    </div>
                    <div class="col-sm-5 mt-1 mb-0">
                        <div class="d-flex justify-content-end exportBtns pe-9">
                            <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end" fdprocessedid="jw5s0b">
                                <i class="ki-duotone ki-exit-down fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                Export
                            </button>
                            <div id="kt_datatable_export_menu"
                                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                data-kt-menu="true">
                                <div class="menu-item px-3">
                                    <a class="menu-link px-3" data-kt-export="copy" id="flight_arrival_copy">Copy to
                                        clipboard</a>
                                </div>
                                <div class="menu-item px-3">
                                    <a class="menu-link px-3" data-kt-export="excel" id="flight_arrival_excel">Export as
                                        Excel</a>
                                </div>
                                <div class="menu-item px-3">
                                    <a class="menu-link px-3" data-kt-export="csv" id="flight_arrival_csv">Export as
                                        CSV</a>
                                </div>
                                <div class="menu-item px-3">
                                    <a class="menu-link px-3" data-kt-export="pdf" id="flight_arrival_pdf">Export as
                                        PDF</a>
                                </div>
                            </div>
                            <div id="kt_datatable_export_buttons" class="d-none"></div>
                            <div data-kt-docs-table-toolbar="base">
                                <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
                                    data-kt-menu-placement="bottom-end" fdprocessedid="zvnjzn">
                                    <i class="ki-duotone ki-filter fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    Filters
                                </button>
                                <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                                    id="kt-toolbar-filter">
                                    <div class="px-7 py-5">
                                        <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                    </div>
                                    <div class="separator border-gray-200"></div>
                                    <div class="px-7 py-5">
                                        <section class="mb-10">
                                            <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                            <div class="d-flex flex-column flex-wrap fw-semibold">
                                                <select class="form-select form-select-sm form-select-solid"
                                                    name="filter_status" id="filter_status">
                                                    <option selected="" value="Y">Online</option>
                                                    <option value="N">Offline</option>&gt;
                                                </select>
                                            </div>
                                        </section>

                                        <div class="d-flex justify-content-end">
                                            <button
                                                class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                data-kt-menu-dismiss="true"
                                                data-kt-docs-table-filter="reset">Reset</button>
                                            <button class="btn-filter-apply btn btn-sm btn-primary"
                                                data-kt-menu-dismiss="true"
                                                data-kt-docs-table-filter="filter">Apply</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-sm table-primary mt-0 tableStandard border-top no-footer dataTable"
                        id=" " role="grid" aria-describedby="">
                        <thead class="text-center" style="">
                            <tr>
                                <th class="text-center align-middle px-3 text-nowrap p-2 sorting sorting_asc"
                                    tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="Airline: activate to sort column descending" style="width: 58.8438px;"
                                    aria-sort="ascending">Airline</th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                    tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="Flt No: activate to sort column ascending" style="width: 43.7656px;">Flt
                                    No</th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                    tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="Notes: activate to sort column ascending" style="width: 43.7656px;">Notes
                                </th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                    tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="A/C REG (TYPE): activate to sort column ascending"
                                    style="width: 100.719px;">A/C REG (TYPE)</th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                    tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="ADEP: activate to sort column ascending" style="width: 41.7656px;">ADEP
                                </th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                    tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="STD: activate to sort column ascending" style="width: 43.7656px;">STD</th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                    tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="DEP: activate to sort column ascending" style="width: 67.875px;">DEP</th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                    tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="DL CODE: activate to sort column ascending" style="width: 57.8281px;">DL
                                    CODE</th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                    tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="TIME: activate to sort column ascending" style="width: 39.75px;">TIME</th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                    tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="GATE: activate to sort column ascending" style="width: 41.7656px;">GATE
                                </th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 sorting" tabindex="0"
                                    aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="POS: activate to sort column ascending" style="width: 36.7344px;">POS</th>
                                <th class="text-center align-middle px-3 text-nowrap text-start p-2 sorting"
                                    tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="PAX: activate to sort column ascending" style="width: 97.7656px;">PAX</th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                    tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="TOTAL: activate to sort column ascending" style="width: 50.7969px;">TOTAL
                                </th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                    tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="ADES: activate to sort column ascending" style="width: 41.7656px;">ADES
                                </th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 sorting" tabindex="0"
                                    aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="STA: activate to sort column ascending" style="width: 44.7812px;">STA</th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                    tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="ARR: activate to sort column ascending" style="width: 67.875px;">ARR</th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 text-start sorting"
                                    tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                    aria-label="FLT INFO: activate to sort column ascending" style="width: 81.4375px;">FLT
                                    INFO</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                        src="/storage/airline_img/UK.png" alt="Airline Logo"></td>
                                <td class=" text-nowrap p-2 td-alignment">
                                    <div class="td-flt-no">UK 25</div>
                                </td>
                                <td class=" p-2 td-alignment"></td>
                                <td class=" text-nowrap p-2 td-alignment">
                                    <div class="td-ac_registration">VT-TSN (B789)</div>
                                </td>
                                <td class=" text-nowrap p-2 td-alignment">
                                    <div class="td-adep">DEL</div>
                                </td>
                                <td class=" text-nowrap p-2 td-alignment">
                                    <div class="td-STD">20 07:20</div>
                                </td>
                                <td class=" text-nowrap p-2 td-alignment">
                                    <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 07:42</div>
                                </td>
                                <td class=" text-nowrap p-2 td-alignment">
                                    <div class="td-flight_delays"></div>
                                </td>
                                <td class=" p-2 td-alignment">
                                    <div class="td-delayTime"><span class="text-danger">00:22</span></div>
                                </td>
                                <td class=" p-2 td-alignment">
                                    <div class="td-gate">8</div>
                                </td>
                                <td class=" p-2"> </td>
                                <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C22
                                    S20 Y238 </td>
                                <td class=" text-nowrap p-2 td-alignment">
                                    <div class="td-pax_total">280+5 INF </div>
                                </td>
                                <td class=" p-2 td-alignment">
                                    <div class="td-ades">FRA</div>
                                </td>
                                <td class=" text-nowrap p-2 text-center">20 16:20</td>
                                <td class=" text-nowrap p-2 td-alignment">
                                    <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 16:26
                                    </div>
                                </td>
                                <td class=" text-nowrap p-2 text-start">Est. Arrival 16:26</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                        </div>
                    {{-- Departure Begin --}}
                </div>

                

            </div>

            <div class="tab-pane" id="flightMessages" role="tabpanel">
                <div class="table-responsive">
                    <table
                        class="table table-striped table-sm table-primary tableStandard border-top no-footer dataTable">
                        <thead class="text-center" style="">
                            <tr>
                                <th class="text-center align-middle px-3 text-nowrap p-2 sorting sorting_asc"
                                    aria-controls="flightMessages" rowspan="1" colspan="1"
                                    aria-label="Airline: activate to sort column descending" tabindex="0"
                                    style="width: 0px;" aria-sort="ascending">Airline</th>
                                <th class="text-center align-middle px-3 text-nowrap text-start p-2 sorting"
                                    aria-controls="flightMessages" rowspan="1" colspan="1"
                                    aria-label="Flt No: activate to sort column ascending" tabindex="0"
                                    style="width: 0px;">Flt No</th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 sorting"
                                    aria-controls="flightMessages" rowspan="1" colspan="1"
                                    aria-label="ADEP: activate to sort column ascending" tabindex="0"
                                    style="width: 0px;">ADEP</th>
                                <th class="text-center align-middle px-3 text-nowrap text-start p-2 sorting"
                                    aria-controls="flightMessages" rowspan="1" colspan="1"
                                    aria-label="DEP Time: activate to sort column ascending" tabindex="0"
                                    style="width: 0px;">DEP Time</th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 sorting"
                                    aria-controls="flightMessages" rowspan="1" colspan="1"
                                    aria-label="ADES: activate to sort column ascending" tabindex="0"
                                    style="width: 0px;">ADES</th>
                                <th class="text-center align-middle px-3 text-nowrap text-start p-2 sorting"
                                    aria-controls="flightMessages" rowspan="1" colspan="1"
                                    aria-label="ARR Time: activate to sort column ascending" tabindex="0"
                                    style="width: 0px;">ARR Time</th>
                                <th class="text-center align-middle px-3 text-nowrap p-2 w-50 text-start sorting"
                                    aria-controls="flightMessages" rowspan="1" colspan="1"
                                    aria-label="Messages: activate to sort column ascending" tabindex="0"
                                    style="width: 50%;">Messages</th>
                            </tr>
                        </thead>
                        <tbody style="">
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/AC.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">AC 836</td>
                                <td class=" p-2">YYZ</td>
                                <td class=" text-start text-nowrap p-2">-</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">-</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">PAL <span
                                            class="badge badge-primary rounded-pill">2</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/TU.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">TU 745</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">-</td>
                                <td class=" p-2">TUN</td>
                                <td class=" text-start text-nowrap p-2">-</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">PNL <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/EY.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">EY 125</td>
                                <td class=" p-2">AUH</td>
                                <td class=" text-start text-nowrap p-2">-</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">-</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">IB 8713</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ATD 04:30</td>
                                <td class=" p-2">MAD</td>
                                <td class=" text-start text-nowrap p-2">ATA 07:10</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">N/A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">EI 693</td>
                                <td class=" p-2">DUS</td>
                                <td class=" text-start text-nowrap p-2">ATD 08:31</td>
                                <td class=" p-2">DUB</td>
                                <td class=" text-start text-nowrap p-2">ATA 10:21</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">ADL <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">LDS <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-purple">PNL <span
                                            class="badge badge-primary rounded-pill">14</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">SLS <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">UCM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">VY 1896</td>
                                <td class=" p-2">BCN</td>
                                <td class=" text-start text-nowrap p-2">ATD 04:32</td>
                                <td class=" p-2">DUS</td>
                                <td class=" text-start text-nowrap p-2">ATA 06:36</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-red">LDM
                                        <span class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 963</td>
                                <td class=" p-2">HAM</td>
                                <td class=" text-start text-nowrap p-2">ATD 04:35</td>
                                <td class=" p-2">LHR</td>
                                <td class=" text-start text-nowrap p-2">ATA 06:07</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">MVA <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 901</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ATD 04:42</td>
                                <td class=" p-2">LHR</td>
                                <td class=" text-start text-nowrap p-2">ATA 06:25</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-red">LDM
                                        <span class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">MVA <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">6</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">VY 1812</td>
                                <td class=" p-2">BCN</td>
                                <td class=" text-start text-nowrap p-2">ATD 04:57</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ATA 06:57</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">EI 651</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ATD 09:00</td>
                                <td class=" p-2">DUB</td>
                                <td class=" text-start text-nowrap p-2">ATA 11:05</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">ADL <span
                                            class="badge badge-primary rounded-pill">5</span></span> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">LDS <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-purple">PDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">PNL <span
                                            class="badge badge-primary rounded-pill">16</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">UCM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">IB 3273</td>
                                <td class=" p-2">HAM</td>
                                <td class=" text-start text-nowrap p-2">ATD 05:00</td>
                                <td class=" p-2">MAD</td>
                                <td class=" text-start text-nowrap p-2">ATA 07:52</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">UCM <span
                                            class="badge badge-primary rounded-pill">3</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">IB 8827</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ATD 05:30</td>
                                <td class=" p-2">MAD</td>
                                <td class=" text-start text-nowrap p-2">ATA 08:09</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-purple">
                                        <span class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">ACTION FILE <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 935</td>
                                <td class=" p-2">DUS</td>
                                <td class=" text-start text-nowrap p-2">ATD 05:22</td>
                                <td class=" p-2">LHR</td>
                                <td class=" text-start text-nowrap p-2">ATA 06:47</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">MVA <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">IB 3137</td>
                                <td class=" p-2">DUS</td>
                                <td class=" text-start text-nowrap p-2">ATD 05:42</td>
                                <td class=" p-2">MAD</td>
                                <td class=" text-start text-nowrap p-2">ATA 08:22</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">5</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">EI 353</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ATD 10:02</td>
                                <td class=" p-2">DUB</td>
                                <td class=" text-start text-nowrap p-2">ETA 12:11</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">ADL <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">LDS <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">5</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">PNL <span
                                            class="badge badge-primary rounded-pill">13</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">UCM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">A3 824</td>
                                <td class=" p-2">ATH</td>
                                <td class=" text-start text-nowrap p-2">ATD 05:18</td>
                                <td class=" p-2">HAM</td>
                                <td class=" text-start text-nowrap p-2">ATA 08:20</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-purple">
                                        <span class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/UX.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">UX 1515</td>
                                <td class=" p-2">MAD</td>
                                <td class=" text-start text-nowrap p-2">ATD 05:10</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ETA 07:36</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 947</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ATD 05:41</td>
                                <td class=" p-2">LHR</td>
                                <td class=" text-start text-nowrap p-2">ATA 07:39</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">LDS <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">MVA <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">NOTOC <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">UCM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">VY 1820</td>
                                <td class=" p-2">BCN</td>
                                <td class=" text-start text-nowrap p-2">ATD 06:00</td>
                                <td class=" p-2">HAM</td>
                                <td class=" text-start text-nowrap p-2">ATA 08:45</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-purple">
                                        <span class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">EI 692</td>
                                <td class=" p-2">DUB</td>
                                <td class=" text-start text-nowrap p-2">ATD 06:00</td>
                                <td class=" p-2">DUS</td>
                                <td class=" text-start text-nowrap p-2">ATA 07:43</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">5</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">EI 650</td>
                                <td class=" p-2">DUB</td>
                                <td class=" text-start text-nowrap p-2">ATD 05:59</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ATA 08:05</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">UCM <span
                                            class="badge badge-primary rounded-pill">2</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">VY 1868</td>
                                <td class=" p-2">BCN</td>
                                <td class=" text-start text-nowrap p-2">ATD 06:21</td>
                                <td class=" p-2">STR</td>
                                <td class=" text-start text-nowrap p-2">ATA 08:16</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 948</td>
                                <td class=" p-2">LHR</td>
                                <td class=" text-start text-nowrap p-2">ATD 06:03</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ATA 08:11</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-purple">MVA <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 964</td>
                                <td class=" p-2">LHR</td>
                                <td class=" text-start text-nowrap p-2">ATD 06:05</td>
                                <td class=" p-2">HAM</td>
                                <td class=" text-start text-nowrap p-2">ATA 07:42</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">MVA <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 902</td>
                                <td class=" p-2">LHR</td>
                                <td class=" text-start text-nowrap p-2">ATD 06:06</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ATA 07:36</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">MVA <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">EI 352</td>
                                <td class=" p-2">DUB</td>
                                <td class=" text-start text-nowrap p-2">ATD 06:23</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ATA 08:46</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">5</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">IB 8706</td>
                                <td class=" p-2">MAD</td>
                                <td class=" text-start text-nowrap p-2">ATD 06:35</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ATA 09:08</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">IB 3140</td>
                                <td class=" p-2">MAD</td>
                                <td class=" text-start text-nowrap p-2">ATD 06:38</td>
                                <td class=" p-2">DUS</td>
                                <td class=" text-start text-nowrap p-2">ATA 09:07</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">UCM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">VY 1896</td>
                                <td class=" p-2">BCN</td>
                                <td class=" text-start text-nowrap p-2">-</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ATA 06:36</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-blue">MVT
                                        A <span class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">IB 8684</td>
                                <td class=" p-2">MAD</td>
                                <td class=" text-start text-nowrap p-2">ATD 06:55</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ATA 09:26</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-purple">PDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 8732</td>
                                <td class=" p-2">LCY</td>
                                <td class=" text-start text-nowrap p-2">ATD 07:06</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ATA 08:22</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">MVA <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 950</td>
                                <td class=" p-2">LHR</td>
                                <td class=" text-start text-nowrap p-2">ATD 07:45</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ATA 09:38</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-purple">MVA <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">VY 1897</td>
                                <td class=" p-2">DUS</td>
                                <td class=" text-start text-nowrap p-2">ATD 07:32</td>
                                <td class=" p-2">BCN</td>
                                <td class=" text-start text-nowrap p-2">ATA 09:41</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-red">LDM
                                        <span class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">LDS <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">A3 530</td>
                                <td class=" p-2">SKG</td>
                                <td class=" text-start text-nowrap p-2">-</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ATA 07:48</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-blue">MVT
                                        A <span class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">VY 1813</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ATD 07:50</td>
                                <td class=" p-2">BCN</td>
                                <td class=" text-start text-nowrap p-2">ATA 09:50</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-red">LDM
                                        <span class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">LDS <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/MS.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">MS 785</td>
                                <td class=" p-2">CAI</td>
                                <td class=" text-start text-nowrap p-2">ATD 08:10</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ETA 12:27</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">A3 830</td>
                                <td class=" p-2">ATH</td>
                                <td class=" text-start text-nowrap p-2">-</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ATA 08:13</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-blue">MVT
                                        A <span class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/AI.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">AI 121</td>
                                <td class=" p-2">DEL</td>
                                <td class=" text-start text-nowrap p-2">ATD 08:44</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ETA 17:04</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">CREW <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">UCM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 903</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ATD 09:05</td>
                                <td class=" p-2">LHR</td>
                                <td class=" text-start text-nowrap p-2">ATA 11:44</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-red">LDM
                                        <span class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">MVA <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">VY 1869</td>
                                <td class=" p-2">STR</td>
                                <td class=" text-start text-nowrap p-2">ATD 09:00</td>
                                <td class=" p-2">BCN</td>
                                <td class=" text-start text-nowrap p-2">ATA 10:44</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-red">LDM
                                        <span class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">LDS <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 949</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ATD 09:10</td>
                                <td class=" p-2">LHR</td>
                                <td class=" text-start text-nowrap p-2">ATA 11:25</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">LDS <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">MVA <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">NOTOC <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">UCM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 965</td>
                                <td class=" p-2">HAM</td>
                                <td class=" text-start text-nowrap p-2">ATD 09:17</td>
                                <td class=" p-2">LHR</td>
                                <td class=" text-start text-nowrap p-2">ATA 11:30</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">MVA <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">EI 392</td>
                                <td class=" p-2">DUB</td>
                                <td class=" text-start text-nowrap p-2">ATD 09:41</td>
                                <td class=" p-2">HAM</td>
                                <td class=" text-start text-nowrap p-2">ATA 11:25</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">5</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 8733</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ATD 09:21</td>
                                <td class=" p-2">LCY</td>
                                <td class=" text-start text-nowrap p-2">ATA 10:46</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">MVA <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">IB 8664</td>
                                <td class=" p-2">MAD</td>
                                <td class=" text-start text-nowrap p-2">-</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">-</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-purple">
                                        <span class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/EY.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">EY 126</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ATD 09:42</td>
                                <td class=" p-2">AUH</td>
                                <td class=" text-start text-nowrap p-2">ETA 15:27</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-purple">LDS <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-purple">N/A <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-purple">NOTOC <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">SLS <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">UCM <span
                                            class="badge badge-primary rounded-pill">2</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">IB 8707</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ATD 10:08</td>
                                <td class=" p-2">MAD</td>
                                <td class=" text-start text-nowrap p-2">ETA 12:58</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">N/A <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">VY 1821</td>
                                <td class=" p-2">HAM</td>
                                <td class=" text-start text-nowrap p-2">ATD 09:23</td>
                                <td class=" p-2">BCN</td>
                                <td class=" text-start text-nowrap p-2">ATA 11:52</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-red">LDM
                                        <span class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">LDS <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-blue">MVT A <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">A3 831</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ATD 09:19</td>
                                <td class=" p-2">ATH</td>
                                <td class=" text-start text-nowrap p-2">ETA 12:03</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">IB 3141</td>
                                <td class=" p-2">DUS</td>
                                <td class=" text-start text-nowrap p-2">ATD 10:07</td>
                                <td class=" p-2">MAD</td>
                                <td class=" text-start text-nowrap p-2">ETA 12:37</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">UCM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">IB 3270</td>
                                <td class=" p-2">MAD</td>
                                <td class=" text-start text-nowrap p-2">ATD 09:58</td>
                                <td class=" p-2">HAM</td>
                                <td class=" text-start text-nowrap p-2">ETA 12:50</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">ASM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">UCM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">A3 531</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ATD 09:30</td>
                                <td class=" p-2">SKG</td>
                                <td class=" text-start text-nowrap p-2">ETA 11:50</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">IB 8685</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ATD 10:20</td>
                                <td class=" p-2">MAD</td>
                                <td class=" text-start text-nowrap p-2">ETA 12:39</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-purple">
                                        <span class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">A3 825</td>
                                <td class=" p-2">HAM</td>
                                <td class=" text-start text-nowrap p-2">ATD 09:43</td>
                                <td class=" p-2">ATH</td>
                                <td class=" text-start text-nowrap p-2">ETA 12:43</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-purple">
                                        <span class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">2</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 962</td>
                                <td class=" p-2">LHR</td>
                                <td class=" text-start text-nowrap p-2">ATD 10:55</td>
                                <td class=" p-2">HAM</td>
                                <td class=" text-start text-nowrap p-2">ETA 12:19</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">2</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">VY 3840</td>
                                <td class=" p-2">PMI</td>
                                <td class=" text-start text-nowrap p-2">ATD 11:33</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ETA 13:36</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 938</td>
                                <td class=" p-2">LHR</td>
                                <td class=" text-start text-nowrap p-2">ATD 11:26</td>
                                <td class=" p-2">DUS</td>
                                <td class=" text-start text-nowrap p-2">ETA 12:48</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">3</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">A3 430</td>
                                <td class=" p-2">HER</td>
                                <td class=" text-start text-nowrap p-2">-</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">ATA 11:26</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-blue">MVT
                                        A <span class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">VY 1824</td>
                                <td class=" p-2">BCN</td>
                                <td class=" text-start text-nowrap p-2">ATD 11:50</td>
                                <td class=" p-2">HAM</td>
                                <td class=" text-start text-nowrap p-2">ETA 14:31</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CRF <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/UX.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">UX 1516</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">-</td>
                                <td class=" p-2">MAD</td>
                                <td class=" text-start text-nowrap p-2">ATA 11:40</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-blue">MVT
                                        A <span class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 951</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ATD 11:42</td>
                                <td class=" p-2">LHR</td>
                                <td class=" text-start text-nowrap p-2">ETA 13:23</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-purple">CPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-red">LDM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">LDS <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">MVA <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">4</span></span> <span
                                        class="py-2 label bg-color-purple">NOTOC <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-yellow">PSM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-pink">PTM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-grayDark">TPM <span
                                            class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">UCM <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/AI.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">AI 120</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">-</td>
                                <td class=" p-2">DEL</td>
                                <td class=" text-start text-nowrap p-2">ETA 02:51</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="even">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">BA 952</td>
                                <td class=" p-2">LHR</td>
                                <td class=" text-start text-nowrap p-2">ATD 12:20</td>
                                <td class=" p-2">MUC</td>
                                <td class=" text-start text-nowrap p-2">ETA 14:16</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span
                                        class="py-2 label bg-color-green">MVT D <span
                                            class="badge badge-primary rounded-pill">1</span></span></td>
                            </tr>
                            <tr class="odd">
                                <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                        src="/storage/airline_img/MS.png" alt="Airline Logo"></td>
                                <td class=" text-start text-nowrap p-2">MS 786</td>
                                <td class=" p-2">FRA</td>
                                <td class=" text-start text-nowrap p-2">-</td>
                                <td class=" p-2">CAI</td>
                                <td class=" text-start text-nowrap p-2">-</td>
                                <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-blue">MVT
                                        A <span class="badge badge-primary rounded-pill">1</span></span> <span
                                        class="py-2 label bg-color-purple">N/A <span
                                            class="badge badge-primary rounded-pill">2</span></span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</x-default-layout>
