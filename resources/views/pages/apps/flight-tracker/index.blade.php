<x-default-layout>
    @section('title')
        Flight Tracker
    @endsection

    @push('styles')
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <style>
            #flightMessages_filter {display: none;}.buttons-csv {display: none;}.buttons-excel {display: none;}.buttons-pdf {display: none;}.buttons-copy {display: none;}.buttons-print{display:none}#departure_all_filter {display: none;}#arrival_all_filter {display: none;}#all_flights_filter {display: none;}.departure_all_filter{display:none}

            .dataTables_wrapper .btn-group {
                display: none;
            }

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
            div.dataTables_wrapper div.bottom {
                display: flex;
                justify-content: space-between;
                margin-top: 10px;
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
            div.dataTables_wrapper div.bottom {
                display: flex;
                justify-content: space-between;
                margin-top: 10px;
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
        <form action="javascript:void(0)" id="searchForm">
            <div class="card-body py-3 px-5">
                <div class="row justify-content-center">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col col-md-3 mx-4 mt-4 ">
                        <label class="mb-0 w-60px" for="airline_id">Airline</label>
                        <select name="airline_id" multiple id="airline_id" class="multiselect">
                            @if(isset($airlines) && count($airlines) > 0)
                                @foreach ($airlines as $airline)
                                    <option value="{{$airline->id}}"><span>{{ $airline->icao }}</span> | <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> | {{ $airline->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

<<<<<<< HEAD
                    <div class="col col-md-2 mx-4 mt-4  ">
                        <label class="mb-0 w-60px" for="airport_id">Airport</label>
                        <select name="airport_id" multiple id="airport_id" class="multiselect">
                            @if(isset($airports) && count($airports) > 0)
                                @foreach ($airports as $airport)
                                    <option value="{{$airport->id}}"><span>{{ $airport->icao_code ?? 'X' }}</span> | <span>{{ $airport->iata_code ?? 'X' }}</span></option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="col mx-4 mt-4 col-md-2">
                        <div>
                            <label class=" fs-7 ms-3 mb-0 mt-1 ms-7" for="flight_no">Flight Number</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3" type="radio">

                            <select name="flight_no" multiple id="flight_no" class="multiselect">
                                @if(isset($flight_numbers) && count($flight_numbers) > 0)
                                    @foreach ($flight_numbers as $flight_number)
                                        @php
                                            $airport_detail = $flight_number->departureAirport?->iata_code ?? null;
                                            $airport_detail .= ' - ' . $flight_number->arrivalAirport?->iata_code ?? null;
                                            $flight_info = substr($flight_number->flight_info, 2);
                                        @endphp
                                        <option value="{{ $flight_number->id }}">
                                            {{ $flight_info . ' ' . $airport_detail }}</option>
                                    @endforeach
                                @endif
                            </select>

                        </div>
                    </div>

                    <div class="col mx-4 mt-4 ">
                        <div>
                            <label class=" fs-7 my-0 ms-7" for="start_date">From</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                            <input id="start_date" name="start_date" class="datepicker  input  rounded h-25px ms-2  " value="{{ date('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="col mx-4 mt-4   ">
                        <label class="my-0" for="end_date">To </label>
                        <input id="end_date" name="end_date" class="datepicker input  rounded h-25px" value="{{ date('Y-m-d') }}">
                    </div>
=======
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
>>>>>>> e784441b67a00d2bdb13dfb37ae534d98e6f4038
                </div>
            </div>

            <div class="card-footer p-3">
                <div class="row justify-content-end pe-lg-3">
                    <div class="col-lg-1 col-md-6 mt-1 px-1">
                        <button type="button" class="resetSearchForm submitButton mx-0 submitButton-red">
                            Reset
                        </button>
                    </div>
                    <div class="col-lg-1 col-md-6 mt-1 px-1">
                        <button type="submit" class="submitButton mx-0">
                            Generate
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="card my-2">
<<<<<<< HEAD
        <div class="card-body py-3 px-5"> 
            <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
                <li class="nav-item-inner px-0" role="presentation">
                    <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active " data-bs-toggle="tab" href="#flights" aria-selected="true" role="tab" tabindex="-1"> Flights</button>
                </li>
                <li class="nav-item-inner px-0" role="presentation">
                    <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 " data-bs-toggle="tab" href="#flightMessagesTab" aria-selected="false" role="tab" tabindex="-1"> Flight Messages</button>
                </li>
            </ul>
=======
        <div class="card-body py-3 px-5">
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            <li class="nav-item-inner px-0" role="presentation">
                <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active " data-bs-toggle="tab" href="#flights" aria-selected="true" role="tab" tabindex="-1"> Flights</button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 " data-bs-toggle="tab" href="#flightMessages" aria-selected="false" role="tab" tabindex="-1"> Flight Messages</button>
            </li>
        </ul>
>>>>>>> e784441b67a00d2bdb13dfb37ae534d98e6f4038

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
                            <div class="tab-pane fade show active bg-color-white  w-100" id="departureTab">
                                <div class="row">
                                    <div class="col searchCol">
                                        <div class="d-flex align-items-center position-relative mt-2 mb-0">
                                            <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <input type="text" id="mySearchButtonDeparture" data-kt-docs-table-filter="search"
                                                name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search"
                                                fdprocessedid="v4yw7m">
                                        </div>
                                    </div>
                                    <div class="col-sm-5 mt-1 mb-0">
                                        <div class="d-flex justify-content-end exportBtns">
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
                                    <table class="table table-striped table-sm table-primary dataTable tableStandard border-top" id="departure_all" role="grid">
                                        <thead class="text-center">
                                            <tr>
                                                <th class="text-center align-middle px-3 text-nowrap">Airline
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">Flt No
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">Notes
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">A/C REG
                                                    (TYPE)</th>
                                                <th class="text-center align-middle px-3 text-nowrap">ADEP</th>
                                                <th class="text-center align-middle px-3 text-nowrap">STD</th>
                                                <th class="text-center align-middle px-3 text-nowrap">DEP</th>
                                                <th class="text-center align-middle px-3 text-nowrap">DELAY CODE</th>
                                                <th class="text-center align-middle px-3 text-nowrap">TIME</th>
                                                <th class="text-center align-middle px-3 text-nowrap">GATE</th>
                                                <th class="text-center align-middle px-3 text-nowrap">POS</th>
                                                <th class="text-center align-middle px-3 text-nowrap">PAX</th>
                                                <th class="text-center align-middle px-3 text-nowrap">TOTAL</th>

                                                <th class="text-center align-middle px-3 text-nowrap">ADES</th>
                                                <th class="text-center align-middle px-3 text-nowrap">STA</th>
                                                <th class="text-center align-middle px-3 text-nowrap">ARR</th>
                                                <th class="text-center align-middle px-3 text-nowrap">FLT INFO
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        {{-- Departure Begin --}}

                        {{-- Arrival Begin --}}
                            <div class="tab-pane fade show bg-color-white  w-100" id="arrivalTab">
                                <div class="row">
                                    <div class="col searchCol">
                                        <div class="d-flex align-items-center position-relative mt-2 mb-0">
                                            <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <input type="text" id="mySearchButtonArrival" data-kt-docs-table-filter="search"
                                                name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search"
                                                fdprocessedid="v4yw7m">
                                        </div>
                                    </div>
                                    <div class="col-sm-5 mt-1 mb-0">
                                        <div class="d-flex justify-content-end exportBtns">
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
                                    <table class="table table-striped table-sm table-primary dataTable tableStandard border-top" id="arrival_all" role="grid">
                                        <thead class="text-center">
                                            <tr>
                                                <th class="text-center align-middle px-3 text-nowrap">Airline
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">Flt No
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">Notes
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">A/C REG
                                                    (TYPE)</th>
                                                <th class="text-center align-middle px-3 text-nowrap">ADEP</th>
                                                <th class="text-center align-middle px-3 text-nowrap">STD</th>
                                                <th class="text-center align-middle px-3 text-nowrap">DEP</th>
                                                <th class="text-center align-middle px-3 text-nowrap">DELAY CODE</th>
                                                <th class="text-center align-middle px-3 text-nowrap">TIME</th>
                                                <th class="text-center align-middle px-3 text-nowrap">GATE</th>
                                                <th class="text-center align-middle px-3 text-nowrap">POS</th>
                                                <th class="text-center align-middle px-3 text-nowrap">PAX</th>
                                                <th class="text-center align-middle px-3 text-nowrap">TOTAL</th>

                                                <th class="text-center align-middle px-3 text-nowrap">ADES</th>
                                                <th class="text-center align-middle px-3 text-nowrap">STA</th>
                                                <th class="text-center align-middle px-3 text-nowrap">ARR</th>
                                                <th class="text-center align-middle px-3 text-nowrap">FLT INFO
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        {{-- Arrival End --}}

                        {{-- All Flights Begin --}}
                            <div class="tab-pane fade show bg-color-white  w-100" id="allFlightsTab">
                                <div class="row">
                                    <div class="col searchCol">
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
                                        <div class="d-flex justify-content-end exportBtns">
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
                                    <table class="table table-striped table-sm table-primary dataTable tableStandard border-top" id="all_flights" role="grid">
                                        <thead class="text-center">
                                            <tr>
                                                <th class="text-center align-middle px-3 text-nowrap">Airline
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">Flt No
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">Notes
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">A/C REG
                                                    (TYPE)</th>
                                                <th class="text-center align-middle px-3 text-nowrap">ADEP</th>
                                                <th class="text-center align-middle px-3 text-nowrap">STD</th>
                                                <th class="text-center align-middle px-3 text-nowrap">DEP</th>
                                                <th class="text-center align-middle px-3 text-nowrap">DELAY CODE</th>
                                                <th class="text-center align-middle px-3 text-nowrap">TIME</th>
                                                <th class="text-center align-middle px-3 text-nowrap">GATE</th>
                                                <th class="text-center align-middle px-3 text-nowrap">POS</th>
                                                <th class="text-center align-middle px-3 text-nowrap">PAX</th>
                                                <th class="text-center align-middle px-3 text-nowrap">TOTAL</th>

                                                <th class="text-center align-middle px-3 text-nowrap">ADES</th>
                                                <th class="text-center align-middle px-3 text-nowrap">STA</th>
                                                <th class="text-center align-middle px-3 text-nowrap">ARR</th>
                                                <th class="text-center align-middle px-3 text-nowrap">FLT INFO
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        {{-- All Flights End --}}
                    </div>
                </div>

                <div class="tab-pane" id="flightMessagesTab" role="tabpanel">
                    <div class="row exportBtnsRow">
                        <div class="col searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" id="mySearchButtonMessages"
                                    data-kt-docs-table-filter="search" name="datatables-search"
                                    class="input rounded py-2 w-250px ps-15" placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 mb-2">
                            <div class="d-flex justify-content-end exportBtns pe-9">
                                <button type="button" class="btn btn-primary btn-sm  me-3"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                        <a class="menu-link px-3" data-kt-export="copy"
                                            id="flight_message_copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a class="menu-link px-3" data-kt-export="excel"
                                            id="flight_message_excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a class="menu-link px-3" data-kt-export="csv"
                                            id="flight_message_csv">Export as
                                            CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a class="menu-link px-3" data-kt-export="pdf"
                                            id="flight_message_pdf">Export as
                                            PDF</a>
                                    </div>
                                </div>
                                <div id="kt_datatable_export_buttons" class="d-none"></div>
                                <div data-kt-docs-table-toolbar="base">
                                    <button type="button" class="btn btn-primary btn-sm"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                        data-kt-menu="true" id="kt-toolbar-filter">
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
                    {{-- flightmessagestable --}}
                    <div class="table-responsive">
                        <table class="table table-striped table-sm table-primary dataTable tableStandard border-top"
                            id="flightMessages" role="grid" aria-describedby="flightMessages_info">
                            <thead class="text-center">
                                <tr>
                                    <th class="text-center align-middle px-3 text-nowrap"
                                        aria-controls="flightMessages" rowspan="1" colspan="1"
                                        aria-label="AIRLINE: activate to sort column ascending">Airline
                                    </th>
                                    <th class="text-center align-middle px-3 text-nowrap"
                                        aria-controls="flightMessages" rowspan="1" colspan="1"
                                        aria-label="FLT: activate to sort column ascending">Flt. No
                                    </th>
                                    <th class="text-center align-middle px-3 text-nowrap"
                                        aria-controls="flightMessages" rowspan="1" colspan="1"
                                        aria-label="FLT: activate to sort column ascending">ADEP
                                    </th>
                                    <th class="text-center align-middle px-3 text-nowrap"
                                        aria-controls="flightMessages" rowspan="1" colspan="1"
                                        aria-label="FLT: activate to sort column ascending">DEP Time
                                    </th>
                                    <th class="text-center align-middle px-3 text-nowrap"
                                        aria-controls="flightMessages" rowspan="1" colspan="1"
                                        aria-label="FLT: activate to sort column ascending">ADES
                                    </th>
                                    <th class="text-center align-middle px-3 text-nowrap"
                                        aria-controls="flightMessages" rowspan="1" colspan="1"
                                        aria-label="FLT: activate to sort column ascending">ARR Time
                                    </th>
                                    <th class="text-center align-middle px-3 text-nowrap"
                                        aria-controls="flightMessages" rowspan="1" colspan="1"
                                        aria-label="FLT: activate to sort column ascending">Messages
                                    </th>

                                </tr>
                            </thead>
                            <tbody>

<<<<<<< HEAD
                            </tbody>
                        </table>
                    </div>
=======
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
>>>>>>> e784441b67a00d2bdb13dfb37ae534d98e6f4038
                </div>
            </div>
        </div>
    </div>

     @push('scripts')
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            jQuery(document).ready(function() {
                $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
                    $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust().fixedHeader.adjust();
                });

                var baseUrl = "{{ asset('') }}";

                $(document).on('submit','#searchForm',function(){
                    loadFlights();
                });

                $(document).on('click','.resetSearchForm',function(){
                    $("#searchForm")[0].reset();
                    loadFlights();
                });

                loadFlights();

                var flightColumns = [
                    {
                        "data": null,
                        "title": "Airline",
                        className: "p-2 text-center",
                        "render": function(data) {
                            var url = "/storage/airline_img/" + data.logo;
                            return "<img class='w-65px mh-21px' src='" + url + "' alt='Airline Logo'/>";
                        }
                    },
                    {
                        "data": "fltflt_no",
                        "title": "Flt No",
                        className: "text-nowrap",
                        "render": function(data) {
                            return "<div class='td-flt-no'>" + data + "</div>";
                        }
                    },
                    {
                        "data": "notes",
                        "title": "Notes",
                        className: "",
                    },
                    {
                        "data": "ac_registration",
                        "title": "A/C REG (TYPE)",
                        className: "text-nowrap",
                        "render": function(data) {
                            return "<div class='td-ac_registration'>" + data + "</div>";
                        }
                    },
                    {
                        "data": "adep",
                        "title": "ADEP",
                        className: "text-nowrap",
                        "render": function(data) {
                            return "<div class='td-adep'>" + data + "</div>";
                        }
                    },
                    {
                        "data": null,
                        "title": "STD",
                        className: "text-nowrap",
                        "render": function(data) {
                            return data.std.day_time !== '--' ? "<div class='td-STD'>" + data.std.day_time + "</div>" : ' ';
                        }
                    },
                    {
                        "data": "dep_time",
                        "title": "DEP",
                        className: "text-nowrap",
                        "render": function(data) {
                            return "<div class='td-dep_time'>" + data + "</div>";
                        }
                    },
                    {
                        "data": "flight_delays",
                        "title": "DL CODE",
                        className: "text-nowrap",
                        "render": function(data) {
                            return "<div class='td-flight_delays'>" + data + "</div>";
                        }
                    },
                    {
                        "data": "delayTime",
                        "title": "TIME",
                        className: "",
                        "render": function(data) {
                            return "<div class='td-delayTime'>" + data + "</div>";
                        }
                    },
                    {
                        "data": "gate",
                        "title": "GATE",
                        className: "",
                        "render": function(data) {
                            return data ? "<div class='td-gate'>" + data + "</div>" : "";
                        }
                    },
                    {
                        "data": "pos",
                        "title": "POS",
                        className: "p-2"
                    },
                    {
                        "data": "pax_string",
                        "title": "PAX",
                        className: "text-nowrap",
                        "render": function(data) {
                            return "<div class='td-pax_string'>" + data + "</div>";
                        }
                    },
                    {
                        "data": "pax_total",
                        "title": "TOTAL",
                        className: "text-nowrap",
                        "render": function(data) {
                            return data != 0 ? "<div class='td-pax_total'>" + data + "</div>" : "";
                        }
                    },
                    {
                        "data": "ades",
                        "title": "ADES",
                        className: "",
                        "render": function(data) {
                            return "<div class='td-ades'>" + data + "</div>";
                        }
                    },
                    {
                        "data": null,
                        "title": "STA",
                        className: "text-nowrap p-2 text-center",
                        "render": function(data) {
                            return data.sta.day_time !== '--' ? data.sta.day_time : ' ';
                        }
                    },
                    {
                        "data": "arr_time",
                        "title": "ARR",
                        className: "text-nowrap",
                        "render": function(data) {
                            return "<div class='td-arr_time'>" + data + "</div>";
                        }
                    },
                    {
                        "data": "flt_info",
                        "title": "FLT INFO",
                        className: "text-nowrap p-2 text-start",
                        "render": function(data) {
                            return data;
                        }
                    }
                ];

                async function loadFlights() {
                    try {
                        var filter = {
                            airline_id: $('select[name="airline_id"]').val()??"",
                            airport_id: $('select[name="airport_id"]').val()??"",
                            flight_no: $('select[name="flight_no"]').val()??"",
                            start_date: $('input[name="start_date"]').val()??"",
                            end_date:   $('input[name="end_date"]').val()??"",
                        };

                        var requestData = {
                            type: "GET",
                            dataType: "JSON",
                            url: baseUrl + "flight-tracker-data",
                            data: filter
                        };

                        const data = await $.ajax(requestData);

                        if (typeof data.success !== "undefined") {
                            var flightTables = data.flightTables;
                            
                            var table_1 = $('#departure_all').DataTable();
                            table_1.destroy();
                            var table_1 = $('#departure_all').DataTable({
                                "data": flightTables["DEPARTURE"],
                                "bPaginate": true,
                                lengthChange: true,
                                fixedHeader: true,
                                scrollX: true,
                                // dom: 'lfrtip',                                
                                dom: 't<"bottom"ilp>',
                                buttons: [
                                    'copy', 'csv', 'excel', 'pdf', 'print'
                                ],
                                fixedColumns: {
                                    leftColumns:2,
                                },
                                paging: true,
                                pageLength: 500,
                                dom: 't<"top"ilp>',
                                lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                                columns: flightColumns
                            });

                            $('#mySearchButtonDeparture').on('keyup', function() {
                                table_1.search($('#mySearchButtonDeparture').val()).draw();
                            });

                            var table_2 = $('#arrival_all').DataTable();
                            table_2.destroy();
                            var table_2 = $('#arrival_all').DataTable({
                                "data": flightTables["ARRIVAL"],
                                "bPaginate": true,
                                lengthChange: true,
                                fixedHeader: true,
                                scrollX: true,
                                // dom: 'lfrtip',                                
                                dom: 't<"bottom"ilp>',
                                buttons: [
                                    'copy', 'csv', 'excel', 'pdf', 'print'
                                ],
                                fixedColumns: {
                                    leftColumns:2,
                                },
                                paging: true,
                                pageLength: 500,
                                dom: 't<"top"ilp>',
                                lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                                columns: flightColumns
                            });
                            $('#mySearchButtonArrival').on('keyup', function() {
                                table_2.search($('#mySearchButtonArrival').val()).draw();
                            });


                            var table_3 = $('#all_flights').DataTable();
                            table_3.destroy();
                            var table_3 = $('#all_flights').DataTable({
                                "data": flightTables["ALL"],
                                "bPaginate": true,
                                lengthChange: true,
                                fixedHeader: true,
                                scrollX: true,
                                // dom: 'lfrtip',                                
                                dom: 't<"bottom"ilp>',
                                buttons: [
                                    'copy', 'csv', 'excel', 'pdf', 'print'
                                ],
                                fixedColumns: {
                                    leftColumns:2,
                                },
                                paging: true,
                                pageLength: 500,
                                dom: 't<"top"ilp>',
                                lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                                columns: flightColumns
                            });
                            $('#mySearchButtonAllFlights').on('keyup', function() {
                                table_3.search($('#mySearchButtonAllFlights').val()).draw();
                            });

                            $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
                                $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust().fixedHeader.adjust();
                            });
                        } else {
                            toastr.error(data.text, "Error!");
                        }
                    } catch (error) {
                        toastr.error("Request failed: " + error.statusText, "Error!");
                    } finally {
                        //Call Messages
                        flightMessages(filter);
                    }
                }

                function flightMessages(filter) {
                    var request;
                    var requestData = {
                        type: "GET",
                        dataType: "JSON",
                        url: baseUrl + "ft-flight-messages",
                        data: filter
                    };

                    request = $.ajax(requestData);
                    request.done(function(responseData) {
                        if ($.fn.DataTable.isDataTable('#flightMessages')) {
                            $('#flightMessages').DataTable().destroy();
                        }
                        
                        var table = $('#flightMessages').DataTable({
                            columnDefs: [{
                                "defaultContent": "-",
                                "targets": "_all"
                            }],
                            "data": responseData,
                            "bPaginate": true,
                            lengthChange: true,
                            fixedHeader: true,
                            scrollX: true,
                            // dom: 'lfrtip',                                
                            dom: 't<"bottom"ilp>',
                            buttons: [
                                'copy', 'csv', 'excel', 'pdf', 'print'
                            ],
                            fixedColumns: {
                                leftColumns:2,
                            },
                            paging: true,
                            pageLength: 500,
                            dom: 't<"top"ilp>',
                            lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],


                            // fixedHeader: true,
                            // scrollX: true,
                            // "bPaginate": false,
                            // dom: 'Bfrtip',
                            // buttons: [
                            //     'copy', 'csv', 'excel', 'pdf', 'print'
                            // ],
                            columns: [

                                {
                                    "data": null,
                                    "title": "Airline",
                                    className: "p-2 text-center",
                                    "render": function(data) {
                                        var url = baseUrl + "storage/airline_img/" + data.logo;
                                        return "<img class='ops-airline-logo w-60px mt-n1' src='" + url +
                                            "' alt='Airline Logo'/>";
                                    }
                                },
                                {
                                    "data": "fltflt_no",
                                    "title": "Flt No",
                                    className: "text-start text-nowrap p-2"
                                },
                                {
                                    "data": "adep",
                                    "title": "ADEP",
                                    className: "p-2"
                                },
                                {
                                    "data": null,
                                    "title": "DEP Time",
                                    className: "text-start text-nowrap p-2",
                                    "render": function(data) {
                                        if (data.atd.time != '--') {
                                            return 'ATD  ' + data.atd.time;
                                        } else if (data.etd.time != '--') {
                                            return 'ETD  ' + data.etd.time;
                                        } else if (data.ptd.time != '--') {
                                            return 'PTD  ' + data.ptd.time;
                                        }
                                    }
                                },
                                {
                                    "data": "ades",
                                    "title": "ADES",
                                    className: "p-2"
                                },
                                {
                                    "data": null,
                                    "title": "ARR Time",
                                    className: "text-start text-nowrap p-2",
                                    "render": function(data) {
                                        if (data.ata.time != '--') {
                                            return 'ATA  ' + data.ata.time;
                                        } else if (data.eta.time != '--') {
                                            return 'ETA  '+ data.eta.time;
                                        } else if (data.pta.time != '--') {
                                            return 'PTA  ' + data.pta.time;
                                        }
                                    }
                                },
                                {
                                    "data": "message_type_count",
                                    "title": "Messages",
                                    className: "p-2 w-50 text-start text-nowrap",
                                    "render": function(data) {
                                        if (Array.isArray(data)) {
                                            var messageTypes = data.map(function(item) {
                                                if (item.message_type == 'MVT' && item.is_arrival ==
                                                    0) {
                                                    return " <span class='py-2 label bg-color-green'>MVT D <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                } else if (item.message_type == 'MVT' && item
                                                    .is_arrival == 1) {
                                                    return " <span class='py-2 label bg-color-blue'>MVT A <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                } else if (item.message_type == 'PSM') {
                                                    return " <span class='py-2 label bg-color-yellow'>" +
                                                        item.message_type +
                                                        " <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                } else if (item.message_type == 'PSM') {
                                                    return " <span class='py-2 label bg-color-yellow'>" +
                                                        item.message_type +
                                                        " <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                } else if (item.message_type == 'PTM') {
                                                    return " <span class='py-2 label bg-color-pink'>" +
                                                        item.message_type +
                                                        " <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                } else if (item.message_type == 'TPM') {
                                                    return " <span class='py-2 label bg-color-grayDark'>" +
                                                        item.message_type +
                                                        " <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                } else if (item.message_type == 'LDM') {
                                                    return " <span class='py-2 label bg-color-red'>" +
                                                        item.message_type +
                                                        " <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                } else {
                                                    return " <span class='py-2 label bg-color-purple'>" +
                                                        item.message_type +
                                                        " <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                }
                                            }).join('  '); // Join message types with commas
                                            return messageTypes;
                                        } else {
                                            return "no data available"; // Return the data as is if it's not an array
                                        }
                                    }
                                },
                            ]
                        });
                        $('#mySearchButtonMessages').on('keyup', function() {
                            table.search($('#mySearchButtonMessages').val()).draw();
                        });
                    });
                    request.fail(function(jqXHR, textStatus) {
                        // showMessage("Request failed: " + textStatus, "Error!", MESSAGE_DANGER, messageBlock);
                    });
                    request.always(function() {
                        // loading.delay(2000).fadeOut(500);
                    });
                }

                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });
            });
        </script>
    @endpush
</x-default-layout>
