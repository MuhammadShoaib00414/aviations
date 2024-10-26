<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Finance
    @endsection
    <style>
        label {
            display: inline-block;
            max-width: 100%;
            margin-bottom: 5px;
            text-align: end;
            margin-top: 0.15rem;
            padding-right: 8px;
            font-weight: 500;
        }

        .input:focus~label,
        input:valid~label,
        select:valid~label,
        textarea:valid~label {
            display: inline-block !important;
            max-width: 100% !important;
            text-align: end !important;
            padding-right: 8px !important;
            font-weight: 500 !important;
            color: black
        }

        .mt-1-3 {
            margin-top: 0.35rem
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Finance</a></li>
                <li><a href="#" class="secondStep">Billing Report</a></li>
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

                </div>
                <div class="col mx-4 mt-4  ">

                </div>
                <div class="col mx-4 mt-4  ">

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
                    <label class="my-0 ms-2">To </label>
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
                    <button type="submit" class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-100px">
                        Reset
                    </button>
                </div>
                <div class="col-lg-1 col-sm-6 mt-1 px-1">
                    <button type="submit" class="submitButton h-30px d-flex justify-content-between align-items-center w-100px">
                        Generate
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col ms-0 searchCol ps-lg-10">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                    class="py-2 input rounded w-250px ps-15" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 m-t-1 pe-lg-8">
            <div class="d-flex justify-content-end exportBtns pe-4">
                    <button type="button" class="btn btn-primary btn-sm  me-5" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-up fs-2">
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
                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                            CSV</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                            PDF</a>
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
                                    <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                        id="filter_status">
                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                    data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                    data-kt-docs-table-filter="filter">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive  ">
        <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="tableFltDepartures"
            aria-describedby="tableFltDepartures_info">
            <thead>
                <tr>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Date</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Station</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Flight</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">A/C Reg</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">A/C Type</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">I/B FLT No</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Origin</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">STA</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">ATA</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Late ARR MINs</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Destination</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">STD</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">ATD</th>
                    <th class="text-nowrap px-5 align-middle" colspan="4">Delay / Reason</th>
                    <th class="text-nowrap px-5 align-middle" colspan="6">PAX</th>
                    <th class="text-nowrap px-5 align-middle" colspan="2">UMNR</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">No Of CKIN Counters</th>
                    <th class="text-nowrap px-5 align-middle" colspan="4">Cancelled</th>
                <tr>
                    <th class="text-nowrap px-5 align-middle">DL Code</th>
                    <th class="text-nowrap px-5 align-middle">Minutes</th>
                    <th class="text-nowrap px-5 align-middle">Total Delay MINs</th>
                    <th class="text-nowrap px-5 align-middle">Ind.Min</th>
                    <th class="text-nowrap px-5 align-middle">IN</th>
                    <th class="text-nowrap px-5 align-middle">INF</th>
                    <th class="text-nowrap px-5 align-middle">TRA</th>
                    <th class="text-nowrap px-5 align-middle">INF</th>
                    <th class="text-nowrap px-5 align-middle">OUT</th>
                    <th class="text-nowrap px-5 align-middle">INF</th>
                    <th class="text-nowrap px-5 align-middle">IN</th>
                    <th class="text-nowrap px-5 align-middle">OUT</th>
                    <th class="text-nowrap px-5 align-middle">By</th>
                    <th class="text-nowrap px-5 align-middle">Date Time</th>
                    <th class="text-nowrap px-5 align-middle">Received at</th>
                    <th class="text-nowrap px-5 align-middle">Reason</th>
                </tr>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="text-nowrap ps-3">2023-09-01</td>
                    <td>FAR</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>YR-ABA</td>
                    <td>A319</td>
                    <td><a class="text-success" target="_blank" href="#">BT-244</a></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td></td>
                    <td>RIX</td>
                    <td>06:55</td>
                    <td>06:55</td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td><a class="text-danger" target="_blank" href="#">BT-244</a></td>
                    <td>16</td>
                    <td>0.5</td>
                    <td>124</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>89</td>
                    <td></td>
                    <td>1</td>
                    <td></td>
                    <td>2</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>
</x-default-layout>
