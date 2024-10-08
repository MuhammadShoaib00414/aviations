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
    tr{
        height: 33px !important;
    }
</style>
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
                    <select class="input rounded h-25px ms-2" id="tabSelector">
                        <option value="yearly" selected>Yearly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="monthly">Monthly</option>
                        <option value="weekly">Weekly</option>
                        <option value="weekdays">Weekdays</option>
                        <option value="daily">Daily</option>
                    </select>
                </div>
            </div>

        </div>
    </div>
    <div class="card-footer p-3">
        <div class="row justify-content-end pe-6">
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
<div class="row ps-7">
    <div class="col">
        <div class="form-check">
            <input class="w-15px h-15px" type="checkbox" id="flexCheckChecked">
            <label class="fs-5" for="flexCheckChecked" style="transform: translateY(-8%) scale(0.8);">
                Group by airport
            </label>
        </div>
    </div>
</div>
<div class="row">
    <div class="col searchCol ps-12">
        <div class="d-flex align-items-center position-relative my-1">
            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                class="input rounded py-2 w-250px ps-15" placeholder="Search ">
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

<div id="content-sections">
    <div class="content-section" id="yearly">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5 w-20px">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                        <th class="text-center align-middle text-nowrap px-5">2024</th>
                        <th class="text-center align-middle text-nowrap px-5">2023</th>
                        <th class="text-center align-middle text-nowrap px-5">2022</th>
                        <th class="text-center align-middle text-nowrap px-5">2021</th>
                        <th class="text-center align-middle text-nowrap px-5">2020</th>
                        <th class="text-center align-middle text-nowrap px-5">2019</th>
                        <th class="text-center align-middle text-nowrap px-5">2018</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bgLightGrey">
                        <td>1</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">AEE</td>
                        <td class="text-center">A3</td>
                        <td class="bgLightBlue b bgLightBluegLightBlue text-end pe-3">885</td>
                        <td class=" text-end pe-3">88</td>
                        <td class=" text-end pe-3">84</td>
                        <td class=" text-end pe-3">86</td>
                        <td class=" text-end pe-3">90</td>
                        <td class=" text-end pe-3">93</td>
                        <td class=" text-end pe-3">90</td>
                        <td class=" text-end pe-3">90</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>2</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/BA.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">BAW</td>
                        <td class="text-center">BA</td>
                        <td class="bgLightBlue text-end pe-3">2,054</td>
                        <td class=" text-end pe-3">116</td>
                        <td class=" text-end pe-3">131</td>
                        <td class=" text-end pe-3">175</td>
                        <td class=" text-end pe-3">283</td>
                        <td class=" text-end pe-3">200</td>
                        <td class=" text-end pe-3">241</td>
                        <td class=" text-end pe-3">241</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>3</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/Vy.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">VLG</td>
                        <td class="text-center">VY</td>
                        <td class="bgLightBlue text-end pe-3">591</td>
                        <td class=" text-end pe-3">60</td>
                        <td class=" text-end pe-3">52</td>
                        <td class=" text-end pe-3">61</td>
                        <td class=" text-end pe-3">60</td>
                        <td class=" text-end pe-3">62</td>
                        <td class=" text-end pe-3">77</td>
                        <td class=" text-end pe-3">77</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>4</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/IB.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">IBE</td>
                        <td class="text-center">IB</td>
                        <td class="bgLightBlue text-end pe-3">686</td>
                        <td class=" text-end pe-3">51</td>
                        <td class=" text-end pe-3">67</td>
                        <td class=" text-end pe-3">71</td>
                        <td class=" text-end pe-3">57</td>
                        <td class=" text-end pe-3">83</td>
                        <td class=" text-end pe-3">74</td>
                        <td class=" text-end pe-3">74</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>1</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">AEE</td>
                        <td class="text-center">A3</td>
                        <td class="bgLightBlue b bgLightBluegLightBlue text-end pe-3">885</td>
                        <td class=" text-end pe-3">88</td>
                        <td class=" text-end pe-3">84</td>
                        <td class=" text-end pe-3">86</td>
                        <td class=" text-end pe-3">90</td>
                        <td class=" text-end pe-3">93</td>
                        <td class=" text-end pe-3">90</td>
                        <td class=" text-end pe-3">90</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>2</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/BA.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">BAW</td>
                        <td class="text-center">BA</td>
                        <td class="bgLightBlue text-end pe-3">2,054</td>
                        <td class=" text-end pe-3">116</td>
                        <td class=" text-end pe-3">131</td>
                        <td class=" text-end pe-3">175</td>
                        <td class=" text-end pe-3">283</td>
                        <td class=" text-end pe-3">200</td>
                        <td class=" text-end pe-3">241</td>
                        <td class=" text-end pe-3">241</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>3</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/Vy.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">VLG</td>
                        <td class="text-center">VY</td>
                        <td class="bgLightBlue text-end pe-3">591</td>
                        <td class=" text-end pe-3">60</td>
                        <td class=" text-end pe-3">52</td>
                        <td class=" text-end pe-3">61</td>
                        <td class=" text-end pe-3">60</td>
                        <td class=" text-end pe-3">62</td>
                        <td class=" text-end pe-3">77</td>
                        <td class=" text-end pe-3">77</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>4</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/IB.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">IBE</td>
                        <td class="text-center">IB</td>
                        <td class="bgLightBlue text-end pe-3">686</td>
                        <td class=" text-end pe-3">51</td>
                        <td class=" text-end pe-3">67</td>
                        <td class=" text-end pe-3">71</td>
                        <td class=" text-end pe-3">57</td>
                        <td class=" text-end pe-3">83</td>
                        <td class=" text-end pe-3">74</td>
                        <td class=" text-end pe-3">74</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="content-section" id="quarterly" style="display: none;">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-2 w-20px">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                        <th class="text-center align-middle text-nowrap px-5">Q1, 2024</th>
                        <th class="text-center align-middle text-nowrap px-5">Q2, 2024</th>
                        <th class="text-center align-middle text-nowrap px-5">Q3, 2024</th>
                        <th class="text-center align-middle text-nowrap px-5">Q4, 2024</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bgLightGrey">
                        <td>1</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">AEE</td>
                        <td class="text-center">A3</td>
                        <td class="bgLightBlue b bgLightBluegLightBlue text-end pe-3">885</td>
                        <td class=" text-end pe-3">88</td>
                        <td class=" text-end pe-3">84</td>
                        <td class=" text-end pe-3">86</td>
                        <td class=" text-end pe-3">90</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>2</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/BA.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">BAW</td>
                        <td class="text-center">BA</td>
                        <td class="bgLightBlue text-end pe-3">2,054</td>
                        <td class=" text-end pe-3" >116</td>
                        <td class=" text-end pe-3" >131</td>
                        <td class=" text-end pe-3" >175</td>
                        <td class=" text-end pe-3" >283</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>3</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/Vy.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">VLG</td>
                        <td class="text-center">VY</td>
                        <td class="bgLightBlue text-end pe-3">591</td>
                        <td class=" text-end pe-3">60</td>
                        <td class=" text-end pe-3">52</td>
                        <td class=" text-end pe-3">61</td>
                        <td class=" text-end pe-3">60</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>4</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/IB.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">IBE</td>
                        <td class="text-center">IB</td>
                        <td class="bgLightBlue text-end pe-3">686</td>
                        <td class=" text-end pe-3" >51</td>
                        <td class=" text-end pe-3" >67</td>
                        <td class=" text-end pe-3" >71</td>
                        <td class=" text-end pe-3" >57</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>1</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">AEE</td>
                        <td class="text-center">A3</td>
                        <td class="bgLightBlue b bgLightBluegLightBlue text-end pe-3">885</td>
                        <td class=" text-end pe-3">88</td>
                        <td class=" text-end pe-3">84</td>
                        <td class=" text-end pe-3">86</td>
                        <td class=" text-end pe-3">90</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>2</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/BA.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">BAW</td>
                        <td class="text-center">BA</td>
                        <td class="bgLightBlue text-end pe-3">2,054</td>
                        <td class=" text-end pe-3" >116</td>
                        <td class=" text-end pe-3" >131</td>
                        <td class=" text-end pe-3" >175</td>
                        <td class=" text-end pe-3" >283</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>3</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/Vy.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">VLG</td>
                        <td class="text-center">VY</td>
                        <td class="bgLightBlue text-end pe-3">591</td>
                        <td class=" text-end pe-3">60</td>
                        <td class=" text-end pe-3">52</td>
                        <td class=" text-end pe-3">61</td>
                        <td class=" text-end pe-3">60</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>4</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/IB.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">IBE</td>
                        <td class="text-center">IB</td>
                        <td class="bgLightBlue text-end pe-3">686</td>
                        <td class=" text-end pe-3" >51</td>
                        <td class=" text-end pe-3" >67</td>
                        <td class=" text-end pe-3" >71</td>
                        <td class=" text-end pe-3" >57</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="content-section" id="monthly" style="display: none;">
        <div class="data-table table-responsive  ">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                        <th class="text-center align-middle text-nowrap px-5">Jan, 2024</th>
                        <th class="text-center align-middle text-nowrap px-5">Feb, 2024</th>
                        <th class="text-center align-middle text-nowrap px-5">Mar, 2024</th>
                        <th class="text-center align-middle text-nowrap px-5">Apr, 2024</th>
                        <th class="text-center align-middle text-nowrap px-5">Jun, 2024</th>
                        <th class="text-center align-middle text-nowrap px-5">Jul, 2024</th>
                        <th class="text-center align-middle text-nowrap px-5">Aug, 2024</th>
                        <th class="text-center align-middle text-nowrap px-5">Sep, 2024</th>
                        <th class="text-center align-middle text-nowrap px-5">Oct, 2024</th>
                        <th class="text-center align-middle text-nowrap px-5">Nov, 2024</th>
                        <th class="text-center align-middle text-nowrap px-5">Dec, 2024</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bgLightGrey">
                        <td>1</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">AEE</td>
                        <td class="text-center">A3</td>
                        <td class="bgLightBlue text-end pe-3">885</td>
                        <td class="text-end pe-3">88</td>
                        <td class="text-end pe-3">84</td>
                        <td class="text-end pe-3">86</td>
                        <td class="text-end pe-3">90</td>
                        <td class="text-end pe-3">93</td>
                        <td class="text-end pe-3">90</td>
                        <td class="text-end pe-3">93</td>
                        <td class="text-end pe-3">90</td>
                        <td class="text-end pe-3">78</td>
                        <td class="text-end pe-3"></td>
                        <td class="text-end pe-3"></td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>2</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/BA.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">BAW</td>
                        <td class="text-center">BA</td>
                        <td class="text-end pe-3 bgLightBlue">2,054</td>
                        <td class="text-end pe-3">116</td>
                        <td class="text-end pe-3">131</td>
                        <td class="text-end pe-3">175</td>
                        <td class="text-end pe-3">283</td>
                        <td class="text-end pe-3">200</td>
                        <td class="text-end pe-3">241</td>
                        <td class="text-end pe-3">248</td>
                        <td class="text-end pe-3">248</td>
                        <td class="text-end pe-3">200</td>
                        <td class="text-end pe-3">209</td>
                        <td class="text-end pe-3">4</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>3</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/Vy.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">VLG</td>
                        <td class="text-center">VY</td>
                        <td class="text-end pe-3 bgLightBlue">591</td>
                        <td class="text-end pe-3">60</td>
                        <td class="text-end pe-3">52</td>
                        <td class="text-end pe-3">61</td>
                        <td class="text-end pe-3">60</td>
                        <td class="text-end pe-3">62</td>
                        <td class="text-end pe-3">77</td>
                        <td class="text-end pe-3">72</td>
                        <td class="text-end pe-3">75</td>
                        <td class="text-end pe-3">75</td>
                        <td class="text-end pe-3">63</td>
                        <td class="text-end pe-3">79</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>4</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/IB.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">IBE</td>
                        <td class="text-center">IB</td>
                        <td class="text-end pe-3 bgLightBlue">686</td>
                        <td class="text-end pe-3">51</td>
                        <td class="text-end pe-3">67</td>
                        <td class="text-end pe-3">71</td>
                        <td class="text-end pe-3">57</td>
                        <td class="text-end pe-3">83</td>
                        <td class="text-end pe-3">74</td>
                        <td class="text-end pe-3">55</td>
                        <td class="text-end pe-3">51</td>
                        <td class="text-end pe-3">80</td>
                        <td class="text-end pe-3">61</td>
                        <td class="text-end pe-3"></td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>1</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">AEE</td>
                        <td class="text-center">A3</td>
                        <td class="bgLightBlue text-end pe-3">885</td>
                        <td class="text-end pe-3">88</td>
                        <td class="text-end pe-3">84</td>
                        <td class="text-end pe-3">86</td>
                        <td class="text-end pe-3">90</td>
                        <td class="text-end pe-3">93</td>
                        <td class="text-end pe-3">90</td>
                        <td class="text-end pe-3">93</td>
                        <td class="text-end pe-3">90</td>
                        <td class="text-end pe-3">78</td>
                        <td class="text-end pe-3"></td>
                        <td class="text-end pe-3"></td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>2</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/BA.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">BAW</td>
                        <td class="text-center">BA</td>
                        <td class="text-end pe-3 bgLightBlue">2,054</td>
                        <td class="text-end pe-3">116</td>
                        <td class="text-end pe-3">131</td>
                        <td class="text-end pe-3">175</td>
                        <td class="text-end pe-3">283</td>
                        <td class="text-end pe-3">200</td>
                        <td class="text-end pe-3">241</td>
                        <td class="text-end pe-3">248</td>
                        <td class="text-end pe-3">248</td>
                        <td class="text-end pe-3">200</td>
                        <td class="text-end pe-3">209</td>
                        <td class="text-end pe-3">4</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>3</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/Vy.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">VLG</td>
                        <td class="text-center">VY</td>
                        <td class="text-end pe-3 bgLightBlue">591</td>
                        <td class="text-end pe-3">60</td>
                        <td class="text-end pe-3">52</td>
                        <td class="text-end pe-3">61</td>
                        <td class="text-end pe-3">60</td>
                        <td class="text-end pe-3">62</td>
                        <td class="text-end pe-3">77</td>
                        <td class="text-end pe-3">72</td>
                        <td class="text-end pe-3">75</td>
                        <td class="text-end pe-3">75</td>
                        <td class="text-end pe-3">63</td>
                        <td class="text-end pe-3">79</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>4</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/IB.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">IBE</td>
                        <td class="text-center">IB</td>
                        <td class="text-end pe-3 bgLightBlue">686</td>
                        <td class="text-end pe-3">51</td>
                        <td class="text-end pe-3">67</td>
                        <td class="text-end pe-3">71</td>
                        <td class="text-end pe-3">57</td>
                        <td class="text-end pe-3">83</td>
                        <td class="text-end pe-3">74</td>
                        <td class="text-end pe-3">55</td>
                        <td class="text-end pe-3">51</td>
                        <td class="text-end pe-3">80</td>
                        <td class="text-end pe-3">61</td>
                        <td class="text-end pe-3"></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="content-section" id="weekly" style="display: none;">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                        <th class="text-center align-middle text-nowrap px-5">WEEK 35<br>26 AUG - 01 SEP 24</th>
                        <th class="text-center align-middle text-nowrap px-5">WEEK 36<br>02 SEP - 08 SEP 24</th>
                        <th class="text-center align-middle text-nowrap px-5">WEEK 37<br>09 SEP - 15 SEP 24</th>
                        <th class="text-center align-middle text-nowrap px-5">WEEK 38<br>16 SEP - 22 SEP 24</th>
                        <th class="text-center align-middle text-nowrap px-5">WEEK 39<br>23 SEP - 29 SEP 24</th>
                        <th class="text-center align-middle text-nowrap px-5">WEEK 40<br>30 SEP - 06 OCT 24</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bgLightGrey">
                        <td>1</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">AEE</td>
                        <td class="text-center">A3</td>
                        <td class="bgLightBlue text-end pe-3">885</td>
                        <td class="text-end pe-3">88</td>
                        <td class="text-end pe-3">84</td>
                        <td class="text-end pe-3">86</td>
                        <td class="text-end pe-3">90</td>
                        <td class="text-end pe-3">93</td>
                        <td class="text-end pe-3">90</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>2</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/BA.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">BAW</td>
                        <td class="text-center">BA</td>
                        <td class="text-end pe-3 bgLightBlue">2,054</td>
                        <td class="text-end pe-3">116</td>
                        <td class="text-end pe-3">131</td>
                        <td class="text-end pe-3">175</td>
                        <td class="text-end pe-3">283</td>
                        <td class="text-end pe-3">200</td>
                        <td class="text-end pe-3">241</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>3</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/Vy.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">VLG</td>
                        <td class="text-center">VY</td>
                        <td class="text-end pe-3 bgLightBlue">591</td>
                        <td class="text-end pe-3">60</td>
                        <td class="text-end pe-3">52</td>
                        <td class="text-end pe-3">61</td>
                        <td class="text-end pe-3">60</td>
                        <td class="text-end pe-3">62</td>
                        <td class="text-end pe-3">77</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>4</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/IB.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">IBE</td>
                        <td class="text-center">IB</td>
                        <td class="text-end pe-3 bgLightBlue">686</td>
                        <td class="text-end pe-3">51</td>
                        <td class="text-end pe-3">67</td>
                        <td class="text-end pe-3">71</td>
                        <td class="text-end pe-3">57</td>
                        <td class="text-end pe-3">83</td>
                        <td class="text-end pe-3">74</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>1</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">AEE</td>
                        <td class="text-center">A3</td>
                        <td class="bgLightBlue text-end pe-3">885</td>
                        <td class="text-end pe-3">88</td>
                        <td class="text-end pe-3">84</td>
                        <td class="text-end pe-3">86</td>
                        <td class="text-end pe-3">90</td>
                        <td class="text-end pe-3">93</td>
                        <td class="text-end pe-3">90</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>2</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/BA.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">BAW</td>
                        <td class="text-center">BA</td>
                        <td class="text-end pe-3 bgLightBlue">2,054</td>
                        <td class="text-end pe-3">116</td>
                        <td class="text-end pe-3">131</td>
                        <td class="text-end pe-3">175</td>
                        <td class="text-end pe-3">283</td>
                        <td class="text-end pe-3">200</td>
                        <td class="text-end pe-3">241</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>3</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/Vy.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">VLG</td>
                        <td class="text-center">VY</td>
                        <td class="text-end pe-3 bgLightBlue">591</td>
                        <td class="text-end pe-3">60</td>
                        <td class="text-end pe-3">52</td>
                        <td class="text-end pe-3">61</td>
                        <td class="text-end pe-3">60</td>
                        <td class="text-end pe-3">62</td>
                        <td class="text-end pe-3">77</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>4</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/IB.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">IBE</td>
                        <td class="text-center">IB</td>
                        <td class="text-end pe-3 bgLightBlue">686</td>
                        <td class="text-end pe-3">51</td>
                        <td class="text-end pe-3">67</td>
                        <td class="text-end pe-3">71</td>
                        <td class="text-end pe-3">57</td>
                        <td class="text-end pe-3">83</td>
                        <td class="text-end pe-3">74</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="content-section" id="weekdays" style="display: none;">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                        <th class="text-center align-middle text-nowrap px-5">Monday</th>
                        <th class="text-center align-middle text-nowrap px-5">Tuesday</th>
                        <th class="text-center align-middle text-nowrap px-5">Wednesday</th>
                        <th class="text-center align-middle text-nowrap px-5">Thursday</th>
                        <th class="text-center align-middle text-nowrap px-5">Friday</th>
                        <th class="text-center align-middle text-nowrap px-5">Saturday</th>
                        <th class="text-center align-middle text-nowrap px-5">Sunday</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bgLightGrey">
                        <td>1</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">AEE</td>
                        <td class="text-center">A3</td>
                        <td class="bgLightBlue text-end pe-3">885</td>
                        <td class="text-end pe-3">88</td>
                        <td class="text-end pe-3">84</td>
                        <td class="text-end pe-3">86</td>
                        <td class="text-end pe-3">90</td>
                        <td class="text-end pe-3">93</td>
                        <td class="text-end pe-3">90</td>
                        <td class="text-end pe-3">90</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>2</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/BA.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">BAW</td>
                        <td class="text-center">BA</td>
                        <td class="text-end pe-3 bgLightBlue">2,054</td>
                        <td class="text-end pe-3">116</td>
                        <td class="text-end pe-3">131</td>
                        <td class="text-end pe-3">175</td>
                        <td class="text-end pe-3">283</td>
                        <td class="text-end pe-3">200</td>
                        <td class="text-end pe-3">241</td>
                        <td class="text-end pe-3">241</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>3</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/Vy.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">VLG</td>
                        <td class="text-center">VY</td>
                        <td class="text-end pe-3 bgLightBlue">591</td>
                        <td class="text-end pe-3">60</td>
                        <td class="text-end pe-3">52</td>
                        <td class="text-end pe-3">61</td>
                        <td class="text-end pe-3">60</td>
                        <td class="text-end pe-3">62</td>
                        <td class="text-end pe-3">77</td>
                        <td class="text-end pe-3">77</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>4</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/IB.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">IBE</td>
                        <td class="text-center">IB</td>
                        <td class="text-end pe-3 bgLightBlue">686</td>
                        <td class="text-end pe-3">51</td>
                        <td class="text-end pe-3">67</td>
                        <td class="text-end pe-3">71</td>
                        <td class="text-end pe-3">57</td>
                        <td class="text-end pe-3">83</td>
                        <td class="text-end pe-3">74</td>
                        <td class="text-end pe-3">74</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>1</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">AEE</td>
                        <td class="text-center">A3</td>
                        <td class="bgLightBlue text-end pe-3">885</td>
                        <td class="text-end pe-3">88</td>
                        <td class="text-end pe-3">84</td>
                        <td class="text-end pe-3">86</td>
                        <td class="text-end pe-3">90</td>
                        <td class="text-end pe-3">93</td>
                        <td class="text-end pe-3">90</td>
                        <td class="text-end pe-3">90</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>2</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/BA.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">BAW</td>
                        <td class="text-center">BA</td>
                        <td class="text-end pe-3 bgLightBlue">2,054</td>
                        <td class="text-end pe-3">116</td>
                        <td class="text-end pe-3">131</td>
                        <td class="text-end pe-3">175</td>
                        <td class="text-end pe-3">283</td>
                        <td class="text-end pe-3">200</td>
                        <td class="text-end pe-3">241</td>
                        <td class="text-end pe-3">241</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>3</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/Vy.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">VLG</td>
                        <td class="text-center">VY</td>
                        <td class="text-end pe-3 bgLightBlue">591</td>
                        <td class="text-end pe-3">60</td>
                        <td class="text-end pe-3">52</td>
                        <td class="text-end pe-3">61</td>
                        <td class="text-end pe-3">60</td>
                        <td class="text-end pe-3">62</td>
                        <td class="text-end pe-3">77</td>
                        <td class="text-end pe-3">77</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>4</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/IB.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">IBE</td>
                        <td class="text-center">IB</td>
                        <td class="text-end pe-3 bgLightBlue">686</td>
                        <td class="text-end pe-3">51</td>
                        <td class="text-end pe-3">67</td>
                        <td class="text-end pe-3">71</td>
                        <td class="text-end pe-3">57</td>
                        <td class="text-end pe-3">83</td>
                        <td class="text-end pe-3">74</td>
                        <td class="text-end pe-3">74</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="content-section" id="daily" style="display: none;">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                        <th class="text-center align-middle text-nowrap px-5">2024-09-20</th>
                        <th class="text-center align-middle text-nowrap px-5">2024-09-21</th>
                        <th class="text-center align-middle text-nowrap px-5">2024-09-22</th>
                        <th class="text-center align-middle text-nowrap px-5">2024-09-23</th>
                        <th class="text-center align-middle text-nowrap px-5">2024-09-24</th>
                        <th class="text-center align-middle text-nowrap px-5">2024-09-25</th>
                        <th class="text-center align-middle text-nowrap px-5">2024-09-26</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bgLightGrey">
                        <td>1</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">AEE</td>
                        <td class="text-center">A3</td>
                        <td class="bgLightBlue text-end pe-3">885</td>
                        <td class="text-end pe-3">88</td>
                        <td class="text-end pe-3">84</td>
                        <td class="text-end pe-3">86</td>
                        <td class="text-end pe-3">90</td>
                        <td class="text-end pe-3">93</td>
                        <td class="text-end pe-3">90</td>
                        <td class="text-end pe-3">90</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>2</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/BA.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">BAW</td>
                        <td class="text-center">BA</td>
                        <td class="text-end pe-3 bgLightBlue">2,054</td>
                        <td class="text-end pe-3">116</td>
                        <td class="text-end pe-3">131</td>
                        <td class="text-end pe-3">175</td>
                        <td class="text-end pe-3">283</td>
                        <td class="text-end pe-3">200</td>
                        <td class="text-end pe-3">241</td>
                        <td class="text-end pe-3">241</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>3</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/Vy.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">VLG</td>
                        <td class="text-center">VY</td>
                        <td class="text-end pe-3 bgLightBlue">591</td>
                        <td class="text-end pe-3">60</td>
                        <td class="text-end pe-3">52</td>
                        <td class="text-end pe-3">61</td>
                        <td class="text-end pe-3">60</td>
                        <td class="text-end pe-3">62</td>
                        <td class="text-end pe-3">77</td>
                        <td class="text-end pe-3">77</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>4</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/IB.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">IBE</td>
                        <td class="text-center">IB</td>
                        <td class="text-end pe-3 bgLightBlue">686</td>
                        <td class="text-end pe-3">51</td>
                        <td class="text-end pe-3">67</td>
                        <td class="text-end pe-3">71</td>
                        <td class="text-end pe-3">57</td>
                        <td class="text-end pe-3">83</td>
                        <td class="text-end pe-3">74</td>
                        <td class="text-end pe-3">74</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>1</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">AEE</td>
                        <td class="text-center">A3</td>
                        <td class="bgLightBlue text-end pe-3">885</td>
                        <td class="text-end pe-3">88</td>
                        <td class="text-end pe-3">84</td>
                        <td class="text-end pe-3">86</td>
                        <td class="text-end pe-3">90</td>
                        <td class="text-end pe-3">93</td>
                        <td class="text-end pe-3">90</td>
                        <td class="text-end pe-3">90</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>2</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/BA.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">BAW</td>
                        <td class="text-center">BA</td>
                        <td class="text-end pe-3 bgLightBlue">2,054</td>
                        <td class="text-end pe-3">116</td>
                        <td class="text-end pe-3">131</td>
                        <td class="text-end pe-3">175</td>
                        <td class="text-end pe-3">283</td>
                        <td class="text-end pe-3">200</td>
                        <td class="text-end pe-3">241</td>
                        <td class="text-end pe-3">241</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>3</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/Vy.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">VLG</td>
                        <td class="text-center">VY</td>
                        <td class="text-end pe-3 bgLightBlue">591</td>
                        <td class="text-end pe-3">60</td>
                        <td class="text-end pe-3">52</td>
                        <td class="text-end pe-3">61</td>
                        <td class="text-end pe-3">60</td>
                        <td class="text-end pe-3">62</td>
                        <td class="text-end pe-3">77</td>
                        <td class="text-end pe-3">77</td>
                    </tr>
                    <tr class="bgLightYellow">
                        <td>4</td>
                        <td>
                            <img src="{{ asset('storage/airline_img/IB.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td class="text-center">IBE</td>
                        <td class="text-center">IB</td>
                        <td class="text-end pe-3 bgLightBlue">686</td>
                        <td class="text-end pe-3">51</td>
                        <td class="text-end pe-3">67</td>
                        <td class="text-end pe-3">71</td>
                        <td class="text-end pe-3">57</td>
                        <td class="text-end pe-3">83</td>
                        <td class="text-end pe-3">74</td>
                        <td class="text-end pe-3">74</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="content-section" id="groupAirport" style="display: none;">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-2 w-30px">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Airport</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                        <th class="text-center align-middle text-nowrap px-5">Q1, 2024</th>
                        <th class="text-center align-middle text-nowrap px-5">Q2, 2024</th>
                        <th class="text-center align-middle text-nowrap px-5">Q3, 2024</th>
                        <th class="text-center align-middle text-nowrap px-5">Q4, 2024</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bgLightGrey">
                        <td rowspan="5">1</td>
                        <td rowspan="4" class=" text-center">
                            <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td rowspan="4" class=" text-center">
                            AEE
                        </td>
                        <td rowspan="4" class=" text-center">
                            A3
                        </td>
                        <td class=" text-center">FRA</td>
                        <td class=" text-end pe-3">885</td>
                        <td class=" text-end pe-3">88</td>
                        <td class=" text-end pe-3">84</td>
                        <td class=" text-end pe-3">86</td>
                        <td class=" text-end pe-3">90</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td class=" text-center">MUC</td>
                        <td class=" text-end pe-3">2,054</td>
                        <td class=" text-end pe-3">116</td>
                        <td class=" text-end pe-3">131</td>
                        <td class=" text-end pe-3">175</td>
                        <td class=" text-end pe-3">283</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td class=" text-center">HAM</td>
                        <td class=" text-end pe-3">591</td>
                        <td class=" text-end pe-3">60</td>
                        <td class=" text-end pe-3">52</td>
                        <td class=" text-end pe-3">61</td>
                        <td class=" text-end pe-3">60</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td class=" text-center">DUS</td>
                        <td class=" text-end pe-3">686</td>
                        <td class=" text-end pe-3">51</td>
                        <td class=" text-end pe-3">67</td>
                        <td class=" text-end pe-3">71</td>
                        <td class=" text-end pe-3">57</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>Total</td>
                        <td></td>
                        <td></td>
                        <td class="bgLightBlue text-end pe-3"></td>
                        <td class="bgLightBlue  text-end pe-3">5,568</td>
                        <td class="bgLightBlue text-end pe-3"></td>
                        <td class="bgLightBlue text-end pe-3"></td>
                        <td class="bgLightBlue text-end pe-3"></td>
                        <td class="bgLightBlue text-end pe-3"></td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td rowspan="4">2</td>
                        <td rowspan="3" class=" text-center">
                            <img src="{{ asset('storage/airline_img/BA.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td rowspan="3" class=" text-center">

                            BAW </td>
                        <td rowspan="3" class=" text-center">

                            BA </td>
                        <td class=" text-center">FRA</td>
                        <td class=" text-end pe-3">116</td>
                        <td class=" text-end pe-3">131</td>
                        <td class=" text-end pe-3">175</td>
                        <td class=" text-end pe-3">283</td>
                        <td class=" text-end pe-3">45</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td class=" text-center">STR</td>
                        <td class=" text-end pe-3">591</td>
                        <td class=" text-end pe-3">60</td>
                        <td class=" text-end pe-3">52</td>
                        <td class=" text-end pe-3">61</td>
                        <td class=" text-end pe-3">60</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td class=" text-center">DUS</td>
                        <td class=" text-end pe-3">456</td>
                        <td class=" text-end pe-3">51</td>
                        <td class=" text-end pe-3">67</td>
                        <td class=" text-end pe-3">71</td>
                        <td class=" text-end pe-3">57</td>
                    </tr>
                    <tr class="bgLightGrey">
                        <td>Total</td>
                        <td></td>
                        <td></td>
                        <td class="bgLightBlue text-end pe-3"></td>
                        <td class="bgLightBlue  text-end pe-3">1,150</td>
                        <td class="bgLightBlue text-end pe-3"></td>
                        <td class="bgLightBlue text-end pe-3"></td>
                        <td class="bgLightBlue text-end pe-3"></td>
                        <td class="bgLightBlue text-end pe-3"></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabSelector = document.getElementById('tabSelector');
        const checkbox = document.getElementById('flexCheckChecked');
        const contentSections = document.querySelectorAll('.content-section');

        // Function to hide all content sections
        function hideAllSections() {
            contentSections.forEach(section => {
                section.style.display = 'none';
            });
        }

        // Event listener for select dropdown changes
        tabSelector.addEventListener('change', function() {
            // Hide all sections before showing the selected one
            hideAllSections();

            // Show the selected section from dropdown
            const selectedSection = document.getElementById(this.value);
            if (selectedSection) {
                selectedSection.style.display = 'block';
            }
        });

        // Event listener for checkbox changes
        checkbox.addEventListener('change', function() {
            // Hide all sections before showing the groupAirport section
            hideAllSections();

            // Show or hide the groupAirport section based on checkbox status
            const groupAirportSection = document.getElementById('groupAirport');
            if (this.checked) {
                groupAirportSection.style.display = 'block';
            }
        });
    });
</script>
