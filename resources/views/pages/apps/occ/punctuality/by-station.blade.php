<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        OTP-By Station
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

        .card {
            --bs-card-box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, .1);
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" aria-current="page">OTP</a></li>
                <li><a href="#">By Station</a></li>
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
    <div class="BlueBg px-2 py-1 text-light">Punctuality By Station</div>
    <div class="data-table table-responsive  ">
        <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">Station</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">FRA</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">HAM</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">DUS</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">MUC</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">STR</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="colorBox w-60px h-20px bg-success"></div>
                    </td>
                    <td class="text-start">On-Time</td>
                    <td>12</td>
                    <td>52%</td>
                    <td>2</td>
                    <td>18%</td>
                    <td>5</td>
                    <td>42%</td>
                    <td>13</td>
                    <td>59%</td>
                    <td>2</td>
                    <td>67%</td>
                </tr>
                <tr>
                    <td>
                        <div class="colorBox w-60px h-20px bg-success bg-opacity-50"></div>
                    </td>
                    <td class="text-start">Within 15 mins</td>
                    <td>4</td>
                    <td>70%</td>
                    <td>6</td>
                    <td>73%</td>
                    <td>1</td>
                    <td>50%</td>
                    <td>5</td>
                    <td>82%</td>
                    <td>1</td>
                    <td>100%</td>
                </tr>
                <tr>
                    <td>
                        <div class="colorBox w-60px h-20px bg-danger bg-opacity-25"></div>
                    </td>
                    <td class="text-start">Within 30 mins</td>
                    <td>4</td>
                    <td>70%</td>
                    <td>6</td>
                    <td>73%</td>
                    <td>1</td>
                    <td>50%</td>
                    <td>5</td>
                    <td>82%</td>
                    <td>1</td>
                    <td>100%</td>
                </tr>
                <tr>
                    <td>
                        <div class="colorBox w-60px h-20px bg-danger bg-opacity-50"></div>
                    </td>
                    <td class="text-start">Within 60 mins</td>
                    <td>12</td>
                    <td>52%</td>
                    <td>2</td>
                    <td>18%</td>
                    <td>5</td>
                    <td>42%</td>
                    <td>13</td>
                    <td>59%</td>
                    <td>2</td>
                    <td>67%</td>
                </tr>
                <tr>
                    <td>
                        <div class="colorBox w-60px h-20px bg-danger"></div>
                    </td>
                    <td class="text-start">Above 60 mins</td>
                    <td>12</td>
                    <td>52%</td>
                    <td>2</td>
                    <td>18%</td>
                    <td>5</td>
                    <td>42%</td>
                    <td>13</td>
                    <td>59%</td>
                    <td>2</td>
                    <td>67%</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="row">
        <div class="col-lg-4 col-sm-12 mt-4 px-1">
            <div class="card pt-4 ps-0 pe-2 pb-0">
                <h4 class="ps-4 mb-0">On-Time</h4>
                <div id="kt_charts_widget_27" class="min-h-auto mb-3 h-250px"></div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12 mt-4 px-1">
            <div class="card pt-4 ps-0 pe-2 pb-0">
                <h4 class="ps-4 mb-0">Within 15 mins</h4>
                <div id="kt_charts_widget_27_1" class="min-h-auto mb-3 h-250px"></div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12 mt-4 px-1">
            <div class="card pt-4 ps-0 pe-2 pb-0">
                <h4 class="ps-4 mb-0">Within 30 mins</h4>
                <div id="kt_charts_widget_27_2" class="min-h-auto mb-3 h-250px"></div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12 mt-4 px-1">
            <div class="card pt-4 ps-0 pe-2 pb-0">
                <h4 class="ps-4 mb-0">Within 60 mins</h4>
                <div id="kt_charts_widget_27_3" class="min-h-auto mb-3 h-250px"></div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12 mt-4 px-1">
            <div class="card py-4 ps-0 pe-2 pb-0">
                <h4 class="ps-4 mb-0">Above 60 mins</h4>
                <div id="kt_charts_widget_27_4" class="min-h-auto mb-3 h-250px"></div>
            </div>
        </div>
    </div>
</x-default-layout>
