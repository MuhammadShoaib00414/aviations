<x-default-layout>
    @section('title')
        Pax Report Detail
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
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
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" aria-current="page">Pax Report</a></li>
                <li><a href="#">Details</a></li>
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
                        <option value="21">
                            O8 | MTO | Marathon Airlines
                        </option>
                        <option value="32">
                            KK | NGN | Leav Aviation
                        </option>
                        <option value="37">
                            A3 | AEE | Aegean Airlines
                        </option>
                        <option value="38">
                            EI | EIN | Aer Lingus
                        </option>
                        <option value="39">
                            AH | DAH | Air Algerie
                        </option>
                        <option value="40">
                            KC | KZR | Air Astana
                        </option>
                        <option value="41">
                            AC | ACA | Air Canada
                        </option>
                        <option value="43">
                            AI | AIC | Air India
                        </option>
                        <option value="44">
                            YW | ANE | Air Nostrum
                        </option>
                        <option value="45">
                            YP | APZ | Air Premia
                        </option>
                        <option value="47">
                            AA | AAL | American Airlines
                        </option>
                        <option value="48">
                            CJ | CFE | BA CityFlyer
                        </option>
                        <option value="49">
                            BA | BAW | British Airways
                        </option>
                        <option value="51">
                            MS | MSR | Egyptair
                        </option>
                        <option value="52">
                            EY | ETD | Etihad Airways
                        </option>
                        <option value="53">
                            ZQ | GER | German Airways
                        </option>
                        <option value="54">
                            HG | HBN | Hibernian Airlines
                        </option>
                        <option value="55">
                            IB | IBE | Iberia
                        </option>
                        <option value="56">
                            I2 | IBS | IBERIA EXPRESS
                        </option>
                        <option value="57">
                            LA | LAN | LATAM Airlines
                        </option>
                        <option value="58">
                            NE | NMA | Nesma Airlines
                        </option>
                        <option value="59">
                            WY | OMA | Oman Air
                        </option>
                        <option value="60">
                            QR | QTR | Qatar Airways
                        </option>
                        <option value="61">
                            SK | SAS | Scandinavian Airlines
                        </option>
                        <option value="62">
                            QS | TVS | Smartwings
                        </option>
                        <option value="63">
                            6D | TVQ | Smartwings Slovakia
                        </option>
                        <option value="65">
                            TU | TAR | Tunisair
                        </option>
                        <option value="66">
                            HY | UZB | Uzbekistan Airways
                        </option>
                        <option value="67">
                            UK | VTI | Vistara
                        </option>
                        <option valgue="68">
                            VY | VY | Vueling Airlines
                        </option>
                        <option value="72">
                            UX | AEA | Air Europa
                        </option>
                        <option value="73">
                            IV | GPX | GP Aviation
                        </option>
                        <option value="74">
                            VN | HVN | Vietnam Airlines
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
                        <label class=" fs-7 ms-3 mb-0 mt-1 ms-lg-9">Type</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option> Departure </option>
                            <option> Arrival </option>
                            <option> All </option>
                        </select>
                    </div>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 ms-3 mb-0 mt-1 ms-lg-9">Sector</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option value="airline1">Sector 1</option>
                            <option value="airline2">Sector 2</option>
                            <option value="airline3">Sector 3</option>
                        </select>
                    </div>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 ms-3 mb-0 mt-1 ms-lg-9">Flight Number</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option value="airline1">Flight Number 1</option>
                            <option value="airline2">Flight Number 2</option>
                            <option value="airline3">Flight Number 3</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col mx-4 mt-4 ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">From</label>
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
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">Year</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option value="flight1">2023</option>
                            <option value="flight2">2022</option>
                            <option value="flight3">2021</option>
                        </select>
                    </div>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">Month</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option value="flight1">Jan</option>
                        <option value="flight2">Feb</option>
                        <option value="flight3">Mar</option>
                        </select>
                    </div>
                </div>

                <div class="col mx-4 mt-4   ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">Period</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option>Yearly</option>
                            <option>Monthly</option>
                            <option>Daily</option>
                        </select>
                    </div>
                </div>

            </div>
        </div>
        <div class="card-footer p-3">
            <div class="row justify-content-end pe-lg-6">
                <div class="col-lg-1 col-sm-6 mt-1 px-1 me-2">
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
    <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                data-bs-toggle="tab" href="#Arrival" aria-selected="true" role="tab" tabindex="-1">
                Arrivals</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#Departure" aria-selected="false" role="tab" tabindex="-1">
                Departures</button>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane show  active" id="Arrival" role="Arrival">
                    <div class="row mt-2">
                        <div class="col searchCol ps-12">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                    class="input rounded py-2 w-250px ps-15" placeholder="Search">
                            </div>
                        </div>
                        <div class="col mt-1 ">
                            <div class="d-flex justify-content-end exportBtns pe-9">
                                <button type="button" class="btn btn-primary btn-sm  me-5" data-kt-menu-trigger="click"
                                    data-kt-menu-placement="bottom-end">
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
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                                    </div>
                                </div>
                                <div id="kt_datatable_export_buttons" class="d-none"></div>
                                <div data-kt-docs-table-toolbar="base">
                                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
                                        data-kt-menu-placement="bottom-end">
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
                    <div class="data-table table-responsive  ">
                        <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                            <thead>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-1 w-1" rowspan="2">No</th>
                                    <th class="text-center align-middle text-nowrap px-3" rowspan="2"> Flight Number
                                    </th>
                                    <th class="text-center align-middle text-nowrap px-3" rowspan="2">Sector</th>
                                    <th class="text-center align-middle text-nowrap px-2" rowspan="2">Departures</th>
                                    <th class="text-center align-middle text-nowrap px-3" rowspan="2">A/C</th>
                                    <th class="text-center align-middle text-nowrap px-3"colspan="3">Capacity</th>
                                    <th class="text-center align-middle text-nowrap px-3"colspan="3">Pax</th>
                                    <th class="text-center align-middle text-nowrap px-3" rowspan="2">SF</th>
                                </tr>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-3">C</th>
                                    <th class="text-center align-middle text-nowrap px-3">Y</th>
                                    <th class="text-center align-middle text-nowrap  px-2">TOTAL</th>
                                    <th class="text-center align-middle text-nowrap px-3">C</th>
                                    <th class="text-center align-middle text-nowrap px-3">Y</th>
                                    <th class="text-center align-middle text-nowrap  px-2">TOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        3
                                    </td>
                                    <td>
                                        HY-231
                                    </td>
                                    <td>
                                        ATH-HAM
                                    </td>
                                    <td>
                                        17:26
                                    </td>
                                    <td class="text-nowrap text-start">
                                        UK-70701
                                    </td>
                                    <td>

                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        3
                                    </td>
                                    <td>
                                        HY-231
                                    </td>
                                    <td>
                                        ATH-HAM
                                    </td>
                                    <td>
                                        17:26
                                    </td>
                                    <td class="text-nowrap text-start">
                                        UK-70701
                                    </td>
                                    <td>

                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        3
                                    </td>
                                    <td>
                                        HY-231
                                    </td>
                                    <td>
                                        ATH-HAM
                                    </td>
                                    <td>
                                        17:26
                                    </td>
                                    <td class="text-nowrap text-start">
                                        UK-70701
                                    </td>
                                    <td>

                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        3
                                    </td>
                                    <td>
                                        HY-231
                                    </td>
                                    <td>
                                        ATH-HAM
                                    </td>
                                    <td>
                                        17:26
                                    </td>
                                    <td class="text-nowrap text-start">
                                        UK-70701
                                    </td>
                                    <td>

                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        3
                                    </td>
                                    <td>
                                        HY-231
                                    </td>
                                    <td>
                                        ATH-HAM
                                    </td>
                                    <td>
                                        17:26
                                    </td>
                                    <td class="text-nowrap text-start">
                                        UK-70701
                                    </td>
                                    <td>

                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        3
                                    </td>
                                    <td>
                                        HY-231
                                    </td>
                                    <td>
                                        ATH-HAM
                                    </td>
                                    <td>
                                        17:26
                                    </td>
                                    <td class="text-nowrap text-start">
                                        UK-70701
                                    </td>
                                    <td>

                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        3
                                    </td>
                                    <td>
                                        HY-231
                                    </td>
                                    <td>
                                        ATH-HAM
                                    </td>
                                    <td>
                                        17:26
                                    </td>
                                    <td class="text-nowrap text-start">
                                        UK-70701
                                    </td>
                                    <td>

                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        3
                                    </td>
                                    <td>
                                        HY-231
                                    </td>
                                    <td>
                                        ATH-HAM
                                    </td>
                                    <td>
                                        17:26
                                    </td>
                                    <td class="text-nowrap text-start">
                                        UK-70701
                                    </td>
                                    <td>

                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card py-3">
                        <h4>PAX ACT</h4>
                        <div class="BlueBg px-2 py-1 text-light">Seat Factors (Arrival), %</div>
                        <div id="kt_charts_widget_18_chart" class="h-325px w-100 min-h-auto"></div>
                    </div>
        </div>
        <div class="tab-pane" id="Departure">
                    <div class="row mt-2">
                        <div class="col searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                    class="input rounded py-2 w-250px ps-15" placeholder="Search">
                            </div>
                        </div>
                        <div class="col mt-1 ">
                            <div class="d-flex justify-content-end exportBtns pe-9">
                                <button type="button" class="btn btn-primary btn-sm  me-5" data-kt-menu-trigger="click"
                                    data-kt-menu-placement="bottom-end">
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
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                                    </div>
                                </div>
                                <div id="kt_datatable_export_buttons" class="d-none"></div>
                                <div data-kt-docs-table-toolbar="base">
                                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
                                        data-kt-menu-placement="bottom-end">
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
                    <div class="data-table table-responsive  ">
                        <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                            <thead>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-1 w-1" rowspan="2">No</th>
                                    <th class="text-center align-middle text-nowrap px-3" rowspan="2"> Flight Number
                                    </th>
                                    <th class="text-center align-middle text-nowrap px-3" rowspan="2">Sector</th>
                                    <th class="text-center align-middle text-nowrap px-2" rowspan="2">Departures</th>
                                    <th class="text-center align-middle text-nowrap px-3" rowspan="2">A/C</th>
                                    <th class="text-center align-middle text-nowrap px-3"colspan="3">Capacity</th>
                                    <th class="text-center align-middle text-nowrap px-3"colspan="3">Pax</th>
                                    <th class="text-center align-middle text-nowrap px-3" rowspan="2">SF</th>
                                </tr>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-3">C</th>
                                    <th class="text-center align-middle text-nowrap px-3">Y</th>
                                    <th class="text-center align-middle text-nowrap  px-2">TOTAL</th>
                                    <th class="text-center align-middle text-nowrap px-3">C</th>
                                    <th class="text-center align-middle text-nowrap px-3">Y</th>
                                    <th class="text-center align-middle text-nowrap  px-2">TOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        3
                                    </td>
                                    <td>
                                        HY-231
                                    </td>
                                    <td>
                                        ATH-HAM
                                    </td>
                                    <td>
                                        17:26
                                    </td>
                                    <td class="text-nowrap text-start">
                                        UK-70701
                                    </td>
                                    <td>

                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        3
                                    </td>
                                    <td>
                                        HY-231
                                    </td>
                                    <td>
                                        ATH-HAM
                                    </td>
                                    <td>
                                        17:26
                                    </td>
                                    <td class="text-nowrap text-start">
                                        UK-70701
                                    </td>
                                    <td>

                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        3
                                    </td>
                                    <td>
                                        HY-231
                                    </td>
                                    <td>
                                        ATH-HAM
                                    </td>
                                    <td>
                                        17:26
                                    </td>
                                    <td class="text-nowrap text-start">
                                        UK-70701
                                    </td>
                                    <td>

                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        3
                                    </td>
                                    <td>
                                        HY-231
                                    </td>
                                    <td>
                                        ATH-HAM
                                    </td>
                                    <td>
                                        17:26
                                    </td>
                                    <td class="text-nowrap text-start">
                                        UK-70701
                                    </td>
                                    <td>

                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        3
                                    </td>
                                    <td>
                                        HY-231
                                    </td>
                                    <td>
                                        ATH-HAM
                                    </td>
                                    <td>
                                        17:26
                                    </td>
                                    <td class="text-nowrap text-start">
                                        UK-70701
                                    </td>
                                    <td>

                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        3
                                    </td>
                                    <td>
                                        HY-231
                                    </td>
                                    <td>
                                        ATH-HAM
                                    </td>
                                    <td>
                                        17:26
                                    </td>
                                    <td class="text-nowrap text-start">
                                        UK-70701
                                    </td>
                                    <td>

                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        3
                                    </td>
                                    <td>
                                        HY-231
                                    </td>
                                    <td>
                                        ATH-HAM
                                    </td>
                                    <td>
                                        17:26
                                    </td>
                                    <td class="text-nowrap text-start">
                                        UK-70701
                                    </td>
                                    <td>

                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>
                                        0
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        2
                                    </td>
                                    <td>
                                        VY-1995
                                    </td>
                                    <td class="text-start">
                                        BCN-DUS
                                    </td>
                                    <td>
                                        06:55
                                    </td>
                                    <td class="text-nowrap text-start">
                                        EC-MUM
                                    </td>
                                    <td>

                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td>
                                        100
                                    </td>
                                    <td class="bg-success">
                                        0
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td class="bg-success">
                                        162
                                    </td>
                                    <td>
                                        90%
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card py-3">
                        <h4>PAX ACT</h4>
                        <div class="BlueBg px-2 py-1 text-light">Seat Factors (Departure), %</div>
                        <div id="kt_charts_widget_18_chart_1" class="h-325px w-100 min-h-auto"></div>
                    </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/d3/7.8.5/d3.min.js"></script>
    <script src="https://d3js.org/d3.v5.min.js"></script>
</x-default-layout>
