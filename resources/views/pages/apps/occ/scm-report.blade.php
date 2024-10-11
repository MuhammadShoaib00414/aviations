<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
   Scm-Report
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" class="secondStep">Scm Report</a></li>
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
                <div class="col mx-4 mt-4   ">
                    <label class="my-0">Datetime </label>
                    <input class="datepicker input  rounded h-25px" id="input4">
                </div>
                <div class="col mx-4 mt-4  ">
                </div>
                <div class="col mx-4 mt-4  ">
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
    <div class="add-search row align-items-center mt-md-1">
        <div class="add-button px-1 col-11 ms-2 col-lg-2 text-center text-md-start">
            <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
                <li class="nav-item-inner px-0" role="presentation">
                    <button
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active"
                        data-bs-toggle="tab" href="#tabcreate" aria-selected="false"
                        role="tab" tabindex="-1">
                        Create</button>
                </li>
                <li class="nav-item-inner px-0" role="presentation">
                    <button
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                        data-bs-toggle="tab" href="#tabscm" aria-selected="true"
                        role="tab" tabindex="-1">
                        SCM</button>
                </li>
            </ul>
        </div>
    </div>
    <div class="tab-content">
        <div class="tab-pane fade  " id="tabscm" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  ">
            </div>
        </div>
        <div class="tab-pane fade show active" id="tabcreate" role="tabpanel" aria-labelledby="flightsTab-tab">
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
            <div class="table-responsive">
                <div class="container-fluid mt-2">
                    <div class="row">
                        <div class="col-lg-6 col-sm-12 ps-lg-0">
                            <table class="table table-bordered border-dark mt-0 align-middle">
                                <thead>
                                    <div class="modal-header BlueBg  p-0">
                                        <h5 class="modal-title text-white" id="toddlersLabel">
                                            <img class="py-1 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                                            Calculated stack
                                        </h5>
                                    </div>
                                </thead>
                                <tr>
                                    <th>No</th>
                                    <th>ID</th>
                                    <th>In Stock</th>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td><a class="text-danger" target="_blank" href="{{url('Report')}}">PAG3728AI</a></td>
                                    <td>
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td><a class="text-danger" target="_blank" href="{{url('Report')}}">PAG3728AI</a></td>
                                    <td>
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td><a class="text-danger" target="_blank" href="{{url('Report')}}">PAG3728AI</a></td>
                                    <td> <input type="checkbox" class="form-check-input" id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td><a class="text-danger" target="_blank" href="{{url('Report')}}">PAG3728AI</a></td>
                                    <td> <input type="checkbox" class="form-check-input" id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td><a class="text-danger" target="_blank" href="{{url('Report')}}">PAG3728AI</a></td>
                                    <td> <input type="checkbox" class="form-check-input" id="exampleCheck1">
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-lg-6 col-sm-12 pe-lg-0">
                            <table class="table table-bordered border-dark mt-0 align-middle">
                                <thead>
                                    <div class="modal-header BlueBg p-0">
                                        <h5 class="modal-title text-white" id="toddlersLabel">
                                            <img class="py-1 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                                            Manual Input
                                        </h5>
                                    </div>
                                </thead>
                                <tr>
                                    <th>No</th>
                                    <th colspan="2">Type</th>
                                    <th>ID</th>
                                    <th>Owner</th>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>
                                        <select type="text" class="input rounded h-25px w-100px">
                                            <option>Select</option>
                                            <option>AKE</option>
                                        </select>
                                    </td>
                                    <td><input placeholder="Type" type="text" class="input rounded h-25px">
                                    </td>
                                    <td><input placeholder="ULD ID" type="text" class="input rounded h-25px">
                                    </td>
                                    <td><input placeholder="AI" type="text" class="input rounded h-25px">
                                    </td>
                                </tr>
                                <tr>
                                    <td> </td>
                                    <td colspan="4">
                                        <div class="d-flex align-items-center">
                                            <button class="button border-0 bg-transparent" fdprocessedid="86skg">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button class="button border-0 bg-transparent" fdprocessedid="d3plna">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                            <button class="submitButton float-end">Save
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</x-default-layout>
