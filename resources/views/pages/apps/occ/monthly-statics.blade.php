<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Monthly Statistics
    @endsection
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
                <li><a href="#" class="secondStep w-200px">Monthly Statistics</a></li>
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
                    <label class="my-0 ms-2" >To </label>
                    <input class="datepicker input  rounded h-25px" id="input4">
                </div>
                <div class="col mx-4 mt-4   ">
                    <div class=" d-flex align-items-center">
                        <input type="checkbox" class="h-15px w-17px mt-8">
                        <label class="bg-transparent fs-3 mt-8">
                            Include SSR </label>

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
        <div class="col-sm-5 mt-1 ">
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
                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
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
        <table class="table  dataTable mt-4 tableStandard">
            <thead>
                <tr>
                    <th rowspan="3" class="px-4 align-middle">Date</th>
                    <th rowspan="3" class="px-4 align-middle text-nowrap">Station</th>
                    <th rowspan="3" class="px-4 align-middle text-nowrap">DEP FLT No</th>
                    <th rowspan="3" class="px-4 align-middle">TO</th>
                    <th rowspan="3" class="px-4 align-middle">STD</th>
                    <th rowspan="3" class="px-4 align-middle text-nowrap">ARR FLT No</th>
                    <th rowspan="3" class="px-4 align-middle ">FROM</th>
                    <th rowspan="3" class="px-4 align-middle">STA</th>
                    <th rowspan="3" class="px-4 align-middle text-nowrap">A/C Reg</th>
                    <th rowspan="3" class="px-4 align-middle text-nowrap">A/C Type</th>
                    <th rowspan="3" class="px-4 align-middle">ATA</th>
                    <th colspan="2" class="px-4 align-middle text-nowrap">DL Code</th>
                    <th colspan="4" class="px-4 align-middle">PAX</th>
                    <th colspan="4" class="px-4 align-middle">Baggage</th>
                    <th colspan="4" class="px-4 align-middle">Cargo</th>
                    <th rowspan="3" class="px-4 align-middle text-nowrap">No. of CKIN Counters</th>
                    <th colspan="2" class="px-4 align-middle">WCHR</th>
                    <th colspan="2" class="px-4 align-middle">WCHS</th>
                    <th colspan="2" class="px-4 align-middle">BLND</th>
                    <th colspan="2" class="px-4 align-middle">MEDA</th>
                    <th colspan="2" class="px-4 align-middle">DEPU</th>
                    <th colspan="2" class="px-4 align-middle">MAAS</th>
                    <th colspan="2" class="px-4 align-middle">WCHC</th>
                    <th colspan="2" class="px-4 align-middle">DEAF</th>
                    <th colspan="2" class="px-4 align-middle">OTHS</th>
                    <th colspan="2" class="px-4 align-middle">SEMN</th>
                    <th colspan="2" class="px-4 align-middle">WCMP</th>
                    <th colspan="2" class="px-4 align-middle">TIER</th>
                    <th colspan="2" class="px-4 align-middle">PETC</th>
                    <th colspan="2" class="px-4 align-middle">SPBG</th>
                    <th colspan="2" class="px-4 align-middle">BIKE</th>
                    <th colspan="2" class="px-4 align-middle">DPNA</th>
                    <th colspan="2" class="px-4 align-middle">LIMO</th>
                    <th colspan="2" class="px-4 align-middle">WCLB</th>
                </tr>
                <tr>
                    <th rowspan="2" class="px-4 align-middle">Code</th>
                    <th rowspan="2" class="px-4 align-middle">Time</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">INF</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">INF</th>
                    <th class="px-4 align-middle" colspan="2">IN</th>
                    <th class="px-4 align-middle" colspan="2">OUT</th>
                    <th class="px-4 align-middle" colspan="2">IN</th>
                    <th class="px-4 align-middle" colspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                </tr>
                <tr>
                    <th class="px-4 align-middle"> PCs</th>
                    <th class="px-4 align-middle"> Wt</th>
                    <th class="px-4 align-middle"> PCs</th>
                    <th class="px-4 align-middle"> Wt</th>
                    <th class="px-4 align-middle"> PCs</th>
                    <th class="px-4 align-middle"> Wt</th>
                    <th class="px-4 align-middle"> PCs</th>
                    <th class="px-4 align-middle"> Wt</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td  class="text-nowrap">
                        2024-05-16</td>
                    <td  class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td  class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                       1	 </td>
                    <td>
                      173	 </td>
                    <td>
                      1 </td>
                    <td>
                      1274 </td>
                    <td>
                     1758 </td>
                    <td>
                    20 </td>
                    <td>
                    12 </td>
                    <td>
                    3 </td>
                    <td>
                   1 </td>
                    <td>
                   1 </td>
                    <td>
                  1 </td>
                    <td>
                        1
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>
                     </td>
                    <td>1
                     </td>
                </tr>
            </tbody>
        </table>
    </div>
</x-default-layout>
