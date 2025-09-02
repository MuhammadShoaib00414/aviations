<x-default-layout>
    @section('title')
        Flight Tracker
    @endsection

    @push('styles')
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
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

            div.dataTables_wrapper div.bottom {
                display: flex;
                justify-content: space-between;
                margin-top: 10px;
            }

            .mt-1-3 {
                margin-top: 0.35rem
            }

            .card {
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
            #all_flights tr,
            #departure_all tr,
            #flightMessages tr,
            #arrival_all tr {
                height: 40px !important;
            }
        </style>
    @endpush

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Operations</a></li>
                <li><a href="#" class="secondStep">Flight Tracker</a></li>
            </ul>
        </div>
    </div>

    @php
        $airline_id = request()->input('airline_id') ?? '';
        $airlineIds = !empty($airline_id) ? explode('-', $airline_id) : [];

        $airport_id = request()->input('airport_id');
        $airportIds = !empty($airport_id) ? explode('-', $airport_id) : [];

        $flight_no = request()->input('flight_no');
        $flightNos = !empty($flight_no) ? explode('-', $flight_no) : [];

        $startDate = request()->input('start_date') ?? date('Y-m-d');
        $endDate = request()->input('end_date') ?? date('Y-m-d');
    @endphp

    <div class="card my-2">
        <form action="javascript:void(0)" id="searchForm">
            <div class="card-body py-3 px-5">
                <div class="row">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col-lg-2 col-sm-6 mt-4 ">
                        <label class="mb-0 ps-2 w-60px" for="airline_id">Airline</label>
                        <select autocomplete="off" class="input rounded" name="airline_id" data-close-on-select="false"
                            data-placeholder="Select Airline" data-allow-clear="true" id="airline_id"
                            multiple="multiple">
                            <option value="select-all" class="airline-option">select all</option>
                            @foreach ($airlines as $airline)
                                <option value="{{ $airline->id }}" class="airline-option"
                                    data-icao="{{ $airline->icao }}"
                                    data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}">
                                    <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> |
                                    <span>{{ $airline->icao }}</span> | {{ $airline->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-sm-6 mt-4 ps-lg-7">
                        <label class="mb-0 ps-2 w-60px" for="airport_id">Airport</label>
                        <select class="input rounded h-25px" id="airport_id" name="airport_id"
                            data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true"
                            multiple="multiple">
                            <option value="select-all">Select All</option>
                            @foreach ($airports as $airport)
                                <option value="{{ $airport->id }}" data-icao="{{ $airport->icao_code }}"
                                    data-iata="{{ $airport->iata_code }}">
                                    {{ $airport->icao_code }} | {{ $airport->iata_code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4 col-md-2">
                        <div>
                            <label class=" fs-7 ms-3 mb-0 mt-1 ms-9" for="flight_no">Flight Number</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3 me-3" type="radio">

                            <select name="flight_no" multiple id="flight_no" class="multiselect ms-2">
                                <option value="">Select</option>
                            </select>

                        </div>
                    </div>

                    <div class="col-lg-2 col-sm-6 mt-4">
                        <div>
                            <label class=" fs-7 mb-0 ms-9" for="start_date">From</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3 me-2" type="radio">
                            <input id="start_date" name="start_date" class="datepicker  input  rounded h-25px"
                                value="{{ $startDate ?? date('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="col-lg-2 col-sm-6 mt-4 ps-lg-7">
                        <label class="mb-0 ps-2" for="end_date">To </label>
                        <input id="end_date" name="end_date" class="datepicker input  rounded h-25px"
                            value="{{ $endDate ?? date('Y-m-d') }}">
                    </div>
                </div>
            </div>

            <div class="card-footer p-3">
                <div class="d-flex justify-content-end">
                    <button type="submit"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4"
                        fdprocessedid="vg8z6f">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px"
                        fdprocessedid="8uokhd">
                        Search <i class="fa-search fa-solid"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
                @can('Flight Tracker Flights View')
                    <li class="nav-item-inner px-0" role="presentation">
                        <button
                            class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 active "
                            data-bs-toggle="tab" href="#flights" aria-selected="true" role="tab" tabindex="-1">
                            Flights</button>
                    </li>
                @endcan

                @can('Flights Messages View')
                    <li class="nav-item-inner px-0" role="presentation">
                        <button
                            class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 "
                            data-bs-toggle="tab" href="#flightMessagesTab" aria-selected="false" role="tab"
                            tabindex="-1"> Flight Messages</button>
                    </li>
                @endcan
            </ul>

            <div class="tab-content">
                @can('Flight Tracker Flights View')
                    <div class="tab-pane show active" id="flights" role="tabpanel">

                        <ul class="nav nav-tabs nav-line-tabs ps-5" role="tablist">
                            <li class="nav-item-inner ms-2" role="presentation">
                                <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-0  text-dark border-0 position-relative active"
                                    role="tab" aria-selected="false" href="#allFlightsTab" data-bs-toggle="tab"
                                    tabindex="-1">
                                    All
                                    <span class="underline"></span>
                                </a>
                            </li>

                            <li class="nav-item-inner ms-2" role="presentation">
                                <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-0  text-dark border-0 position-relative"
                                    role="tab" aria-selected="true" href="#departureTab" data-bs-toggle="tab"
                                    tabindex="-1">
                                    Departure
                                    <span class="underline"></span>
                                </a>
                            </li>
                            <li class="nav-item-inner ms-2" role="presentation">
                                <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-0  text-dark border-0 position-relative"
                                    role="tab" aria-selected="false" href="#arrivalTab" data-bs-toggle="tab"
                                    tabindex="-1">
                                    Arrival
                                    <span class="underline"></span>
                                </a>
                            </li>

                        </ul>

                        <div class="tab-content mt-5">
                            {{-- All Flights Begin --}}
                            <div class="tab-pane fade show active bg-color-white  w-100" id="allFlightsTab">
                                <div class="row">
                                    <div class="col-12 mt-1 mb-0">
                                        <div class="d-flex justify-content-end exportBtns mt-1">
                                            <button type="button" class="btn btn-primary btn-sm w-95px"
                                                data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                                    <button class="menu-link px-3 tableExportBtns copyToClipboard1">Copy to
                                                        Clipboard</button>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <button class="menu-link px-3 tableExportBtns exportExcel1">Export to
                                                        Excel</button>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <button class="menu-link px-3 tableExportBtns exportCsv1">Export to
                                                        CSV</button>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <button class="menu-link px-3 tableExportBtns exportPdf1">Export to
                                                        PDF</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped table-sm  dataTable tableStandard border-top"
                                        id="all_flights" role="grid">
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

                            {{-- Departure Begin --}}
                            <div class="tab-pane fade show  bg-color-white  w-100" id="departureTab">
                                <div class="row">
                                    <div class="col-12 mt-1 mb-0">
                                        <div class="d-flex justify-content-end exportBtns mt-1">
                                            <button type="button" class="btn btn-primary btn-sm w-95px"
                                                data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                                    <button class="menu-link px-3 tableExportBtns copyToClipboard2">Copy to
                                                        Clipboard</button>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <button class="menu-link px-3 tableExportBtns exportExcel2">Export to
                                                        Excel</button>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <button class="menu-link px-3 tableExportBtns exportCsv2">Export to
                                                        CSV</button>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <button class="menu-link px-3 tableExportBtns exportPdf2">Export to
                                                        PDF</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped table-sm  dataTable tableStandard border-top"
                                        id="departure_all" role="grid">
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
                                    <div class="col-12 mt-1 mb-0">
                                        <div class="d-flex justify-content-end exportBtns mt-1">
                                            <button type="button" class="btn btn-primary btn-sm w-95px"
                                                data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                                    <button class="menu-link px-3 tableExportBtns copyToClipboard3">Copy to
                                                        Clipboard</button>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <button class="menu-link px-3 tableExportBtns exportExcel3">Export to
                                                        Excel</button>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <button class="menu-link px-3 tableExportBtns exportCsv3">Export to
                                                        CSV</button>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <button class="menu-link px-3 tableExportBtns exportPdf3">Export to
                                                        PDF</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped table-sm  dataTable tableStandard border-top"
                                        id="arrival_all" role="grid">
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


                        </div>
                    </div>
                @endcan


                @can('Flights Messages View')
                    <div class="tab-pane" id="flightMessagesTab" role="tabpanel">
                        <div class="row">
                            <div class="col-12 mt-1 mb-0">
                                <div class="d-flex justify-content-end exportBtns mt-1">
                                    <button type="button" class="btn btn-primary btn-sm w-95px"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                            <button class="menu-link px-3 tableExportBtns copyToClipboard4">Copy to
                                                Clipboard</button>
                                        </div>
                                        <div class="menu-item px-3">
                                            <button class="menu-link px-3 tableExportBtns exportExcel4">Export to
                                                Excel</button>
                                        </div>
                                        <div class="menu-item px-3">
                                            <button class="menu-link px-3 tableExportBtns exportCsv4">Export to
                                                CSV</button>
                                        </div>
                                        <div class="menu-item px-3">
                                            <button class="menu-link px-3 tableExportBtns exportPdf4">Export to
                                                PDF</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- flightmessagestable --}}
                        <div class="table-responsive">
                            <table class="table table-striped table-sm  dataTable tableStandard border-top"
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

                                </tbody>
                            </table>
                        </div>
                    </div>
                @endcan

            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            $('#airport_id').select2({
                dropdownAutoWidth: true,
                templateResult: formatAirportOption,
                templateSelection: formatAirportSelection,
                closeOnSelect: false
            });

            function formatAirportOption(option) {
                if (!option.id) {
                    return option.text;
                }
                if (option.text === "Select All") {
                    return $('<div class="airport-option">Select All</div>');
                } else {
                    return $(
                        '<div class="airport-option">' +
                        '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') +
                        '</span> | ' +
                        '<span class="airport-option-icao">' + option.element.dataset.icao + '</span>' +
                        '</div>'
                    );
                }
            }


            function formatAirportSelection(option) {
                if (!option.id) {
                    return option.text;
                }
                if (option.text === "Select All") {
                    return "Select All";
                } else {
                    return option.element.dataset.iata + ' | ' + option.element.dataset.icao; // Display ICAO | IATA
                }
            }


            $('#airport_id').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {

                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                        true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });


            $('#airport_id').on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.val()?.length || 0;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("Unselect All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`);
                }
            });



            $('#airline_id').select2({
                dropdownAutoWidth: true,
                templateResult: formatAirlineOption,
                templateSelection: formatAirlineOption,
                closeOnSelect: false
            });

            function formatAirlineOption(option) {
                if (!option.id) {
                    return option.text;
                }
                if (option.text === "select all") {
                    var $option = $('<div class="airline-option">Select All</div>');
                } else {
                    var $option = $(
                        '<div class="airline-option">' +
                        '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') + '</span> | ' +
                        '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
                        option.text.split('|')[2].trim() +
                        '</div>'
                    );
                }
                return $option;
            }

            $('#airline_id').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {
                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected', true);
                    $select.trigger('change');
                    $select.select2("close");
                    console.log(selectedValue)
                }
            });

            $('#airline_id').on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.val()?.length || 0;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("select All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`);
                }
            });

            jQuery(document).ready(function() {
                var baseUrl = "{{ asset('') }}";

                $(document).on("change", "#airline_id", function() {
                    var airline_ids = $(this).val();
                    var request;
                    var requestData = {
                        type: "GET",
                        dataType: "JSON",
                        url: baseUrl + "ft-airline-flight-numbers",
                        data: {
                            "airline_ids": airline_ids
                        }
                    };
                    request = $.ajax(requestData);
                    request.done(function(response) {
                        if (response && response.length) {
                            $('#flight_no').empty();
                            var flight_no = "{{ $flight_no }}";
                            let flightNumbers = flight_no.split('-');
                            response.forEach(function(flight) {
                                let airportDetail = (flight.departure_airport?.iata_code ||
                                        '') +
                                    ' - ' +
                                    (flight.arrival_airport?.iata_code || '');
                                let flightInfo = flight.flight_info.substring(2);
                                let isSelected = flightNumbers.includes(flight.id.toString());
                                let option = $('<option>', {
                                    value: flight.id,
                                    text: flightInfo + ' ' + airportDetail,
                                    selected: isSelected
                                });

                                $('#flight_no').append(option);
                            });

                            $('#flight_no').multiselect('reload');
                        }
                    });
                    request.fail(function(jqXHR, textStatus) {
                        console.log(textStatus);
                    });
                });

                loadFilter()

                function loadFilter() {
                    var airline_ids = {!! json_encode($airlineIds) !!};
                    var request;
                    var requestData = {
                        type: "GET",
                        dataType: "JSON",
                        url: baseUrl + "ft-airline-flight-numbers",
                        data: {
                            "airline_ids": airline_ids
                        }
                    };
                    request = $.ajax(requestData);
                    request.done(function(response) {
                        if (response && response.length) {
                            $('#flight_no').empty();
                            var flight_no = "{{ $flight_no }}";
                            let flightNumbers = flight_no.split('-');
                            response.forEach(function(flight) {
                                let airportDetail = (flight.departure_airport?.iata_code || '') +
                                    ' - ' +
                                    (flight.arrival_airport?.iata_code || '');
                                let flightInfo = flight.flight_info.substring(2);
                                let isSelected = flightNumbers.includes(flight.id.toString());
                                let option = $('<option>', {
                                    value: flight.id,
                                    text: flightInfo + ' ' + airportDetail,
                                    selected: isSelected
                                });

                                $('#flight_no').append(option);
                            });

                            $('#flight_no').multiselect('reload');
                        }
                    });
                    request.fail(function(jqXHR, textStatus) {
                        console.log(textStatus);
                    });
                }

                $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                    $.fn.dataTable.tables({
                        visible: true,
                        api: true
                    }).columns.adjust().fixedHeader.adjust();
                });


                $(document).on('submit', '#searchForm', function() {
                    loadFlights();
                });

                $(document).on('click', '.resetSearchForm', function() {
                    $("#searchForm")[0].reset();
                    loadFlights();
                });

                loadFlights();

                var flightColumns = [{
                        "data": null,
                        "title": "Airline",
                        className: "p-2",
                        "render": function(data) {
                            var url = "/storage/airline_img/" + data.logo;
                            var airlineUrl = "/admin/airline-list?id=" + data.id +
                                "&mode=edit"; // Adjust as needed

                            return '<a target="_blank" href="' + airlineUrl + '">' +
                                '<img class="mw-75px mh-35px" src="' + url + '" alt="Airline Logo"/>' +
                                '</a>';
                        }
                    },
                    {
                        "data": null,
                        "title": "Flt No",
                        className: "text-nowrap",
                        render: function(data, type, row) {
                            return `<a href="/flight-tracker-history/${row.flight_id}" target="_blank">
                                        <div class='td-flt-no'>${row.fltflt_no}</div>
                                    </a>`;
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
                            return data.std.day_time !== '--' ? "<div class='td-STD'>" + data.std.day_time +
                                "</div>" : ' ';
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
                        var flight_no = "{{ $flight_no }}";
                        flight_no = flight_no != "" ? flight_no.split('-') : "";

                        if ($('select[name="flight_no"]').val() != "") {
                            flight_no = $('select[name="flight_no"]').val();
                        }

                        var filter = {
                            airline_id: $('select[name="airline_id"]').val() ?? "",
                            airport_id: $('select[name="airport_id"]').val() ?? "",
                            flight_no: flight_no,
                            start_date: $('input[name="start_date"]').val() ?? "",
                            end_date: $('input[name="end_date"]').val() ?? "",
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
                                scrollX: true,
                                enableExport: true,
                                fixedColumns: {
                                    leftColumns: 2,
                                },
                                initComplete: function() {
                                    const $tableWrapper = $('#departure_all').closest(
                                        '.dataTables_wrapper');
                                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                        .first(); // Use first to avoid multiple matches
                                    enableHorizontalScrollOnDrag($scrollBody);
                                },
                                buttons: [{
                                        extend: 'excelHtml5',
                                        title: () => "Flight-Tracker-Departure",
                                        filename: 'Flight-Tracker-Departure_' + new Date().toISOString()
                                            .slice(0,
                                                10),
                                        exportOptions: {
                                            columns: ':visible' // Export only visible columns
                                        }
                                    },
                                    {
                                        extend: 'csvHtml5',
                                        text: 'CSV',
                                        title: () => "Flight-Tracker-Departure"
                                    },
                                    {
                                        extend: 'pdfHtml5',
                                        title: () => "Flight-Tracker-Departure",
                                        orientation: 'landscape',
                                        pageSize: 'A2',
                                        customize: (doc) => {
                                            doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                                            doc.content[1].layout = {
                                                hLineWidth: () => 0.5,
                                                vLineWidth: () => 0.1,
                                                paddingLeft: () => 4,
                                                paddingRight: () => 4
                                            };
                                        }
                                    },
                                    {
                                        extend: 'copyHtml5', // Add Copy Button
                                        text: 'Copy to Clipboard', // Customize button text
                                        exportOptions: {
                                            columns: ':visible' // Export only visible columns
                                        }
                                    }
                                ],
                                processing: true,
                                searching: true,
                                paging: true,
                                pageLength: 500,
                                lengthMenu: [
                                    [10, 25, 50, 100, 500, -1],
                                    [10, 25, 50, 100, 500, "All"]
                                ],
                                dom: 'lfrtip',
                                fixedHeader: true,
                                columns: flightColumns
                            });
                            // Export to CSV
                            $('.exportCsv2').on('click', function() {
                                table_1.button('.buttons-csv').trigger(); // Trigger CSV export
                            });

                            // Export to Excel
                            $('.exportExcel2').on('click', function() {
                                table_1.button('.buttons-excel').trigger(); // Trigger Excel export
                            });

                            // Export to PDF
                            $('.exportPdf2').on('click', function() {
                                table_1.button('.buttons-pdf').trigger(); // Trigger PDF export
                            });

                            // Trigger Copy to Clipboard
                            $('.copyToClipboard2').on('click', function() {
                                table_1.button('.buttons-copy').trigger();
                            });
                            $('#mySearchButtonDeparture').on('keyup', function() {
                                table_1.search($('#mySearchButtonDeparture').val()).draw();
                            });

                            var table_2 = $('#arrival_all').DataTable();
                            table_2.destroy();
                            var table_2 = $('#arrival_all').DataTable({
                                "data": flightTables["ARRIVAL"],
                                "bPaginate": true,
                                scrollX: true,
                                enableExport: true,
                                fixedColumns: {
                                    leftColumns: 2,
                                },
                                initComplete: function() {
                                    const $tableWrapper = $('#arrival_all').closest(
                                        '.dataTables_wrapper');
                                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                        .first(); // Use first to avoid multiple matches
                                    enableHorizontalScrollOnDrag($scrollBody);
                                },
                                processing: true,
                                searching: true,
                                paging: true,
                                pageLength: 500,
                                lengthMenu: [
                                    [10, 25, 50, 100, 500, -1],
                                    [10, 25, 50, 100, 500, "All"]
                                ],
                                buttons: [{
                                        extend: 'excelHtml5',
                                        title: () => "Flight-Tracker-Arrival",
                                        filename: 'Flight-Tracker-Arrival_' + new Date().toISOString()
                                            .slice(0,
                                                10),
                                        exportOptions: {
                                            columns: ':visible' // Export only visible columns
                                        }
                                    },
                                    {
                                        extend: 'csvHtml5',
                                        text: 'CSV',
                                        title: () => "Flight-Tracker-Arrival"
                                    },
                                    {
                                        extend: 'pdfHtml5',
                                        title: () => "Flight-Tracker-Arrival",
                                        orientation: 'landscape',
                                        pageSize: 'A2',
                                        customize: (doc) => {
                                            doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                                            doc.content[1].layout = {
                                                hLineWidth: () => 0.5,
                                                vLineWidth: () => 0.1,
                                                paddingLeft: () => 4,
                                                paddingRight: () => 4
                                            };
                                        }
                                    },
                                    {
                                        extend: 'copyHtml5', // Add Copy Button
                                        text: 'Copy to Clipboard', // Customize button text
                                        exportOptions: {
                                            columns: ':visible' // Export only visible columns
                                        }
                                    }
                                ],
                                dom: 'lfrtip',
                                fixedHeader: true,
                                columns: flightColumns
                            });
                            // Export to CSV
                            $('.exportCsv3').on('click', function() {
                                table_2.button('.buttons-csv').trigger(); // Trigger CSV export
                            });

                            // Export to Excel
                            $('.exportExcel3').on('click', function() {
                                table_2.button('.buttons-excel').trigger(); // Trigger Excel export
                            });

                            // Export to PDF
                            $('.exportPdf3').on('click', function() {
                                table_2.button('.buttons-pdf').trigger(); // Trigger PDF export
                            });

                            // Trigger Copy to Clipboard
                            $('.copyToClipboard3').on('click', function() {
                                table_2.button('.buttons-copy').trigger();
                            });
                            $('#mySearchButtonArrival').on('keyup', function() {
                                table_2.search($('#mySearchButtonArrival').val()).draw();
                            });


                            var table_3 = $('#all_flights').DataTable();
                            table_3.destroy();
                            var table_3 = $('#all_flights').DataTable({
                                "data": flightTables["ALL"],
                                "bPaginate": true,
                                scrollX: true,
                                enableExport: true,
                                fixedColumns: {
                                    leftColumns: 2,
                                },
                                initComplete: function() {
                                    const $tableWrapper = $('#all_flights').closest(
                                        '.dataTables_wrapper');
                                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                        .first(); // Use first to avoid multiple matches
                                    enableHorizontalScrollOnDrag($scrollBody);
                                },
                                processing: true,
                                searching: true,
                                paging: true,
                                pageLength: 500,
                                lengthMenu: [
                                    [10, 25, 50, 100, 500, -1],
                                    [10, 25, 50, 100, 500, "All"]
                                ],
                                buttons: [{
                                        extend: 'excelHtml5',
                                        title: () => "Flight-Tracker-All",
                                        filename: 'Flight-Tracker-All_' + new Date().toISOString()
                                            .slice(0,
                                                10),
                                        exportOptions: {
                                            columns: ':visible' // Export only visible columns
                                        }
                                    },
                                    {
                                        extend: 'csvHtml5',
                                        text: 'CSV',
                                        title: () => "Flight-Tracker-All"
                                    },
                                    {
                                        extend: 'pdfHtml5',
                                        title: () => "Flight-Tracker-All",
                                        orientation: 'landscape',
                                        pageSize: 'A2',
                                        customize: (doc) => {
                                            doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                                            doc.content[1].layout = {
                                                hLineWidth: () => 0.5,
                                                vLineWidth: () => 0.1,
                                                paddingLeft: () => 4,
                                                paddingRight: () => 4
                                            };
                                        }
                                    },
                                    {
                                        extend: 'copyHtml5', // Add Copy Button
                                        text: 'Copy to Clipboard', // Customize button text
                                        exportOptions: {
                                            columns: ':visible' // Export only visible columns
                                        }
                                    }
                                ],
                                dom: 'lfrtip',
                                fixedHeader: true,
                                columns: flightColumns
                            });
                            // Export to CSV
                            $('.exportCsv1').on('click', function() {
                                table_3.button('.buttons-csv').trigger(); // Trigger CSV export
                            });

                            // Export to Excel
                            $('.exportExcel1').on('click', function() {
                                table_3.button('.buttons-excel').trigger(); // Trigger Excel export
                            });

                            // Export to PDF
                            $('.exportPdf1').on('click', function() {
                                table_3.button('.buttons-pdf').trigger(); // Trigger PDF export
                            });

                            // Trigger Copy to Clipboard
                            $('.copyToClipboard1').on('click', function() {
                                table_3.button('.buttons-copy').trigger();
                            });
                            $('#mySearchButtonAllFlights').on('keyup', function() {
                                table_3.search($('#mySearchButtonAllFlights').val()).draw();
                            });

                            $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                                $.fn.dataTable.tables({
                                    visible: true,
                                    api: true
                                }).columns.adjust().fixedHeader.adjust();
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
                            scrollX: true,
                            enableExport: true,
                            fixedColumns: {
                                leftColumns: 2,
                            },
                            initComplete: function() {
                                const $tableWrapper = $('#flightMessages').closest(
                                    '.dataTables_wrapper');
                                const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                    .first(); // Use first to avoid multiple matches
                                enableHorizontalScrollOnDrag($scrollBody);
                            },
                            buttons: [{
                                    extend: 'excelHtml5',
                                    title: () => "Flight-Messages",
                                    filename: 'Flight-Messages_' + new Date().toISOString().slice(0,
                                        10),
                                    exportOptions: {
                                        columns: ':visible' // Export only visible columns
                                    }
                                },
                                {
                                    extend: 'csvHtml5',
                                    text: 'CSV',
                                    title: () => "Flight-Messages"
                                },
                                {
                                    extend: 'pdfHtml5',
                                    title: () => "Flight-Messages",
                                    orientation: 'landscape',
                                    pageSize: 'A2',
                                    customize: (doc) => {
                                        doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                                        doc.content[1].layout = {
                                            hLineWidth: () => 0.5,
                                            vLineWidth: () => 0.1,
                                            paddingLeft: () => 4,
                                            paddingRight: () => 4
                                        };
                                    }
                                },
                                {
                                    extend: 'copyHtml5', // Add Copy Button
                                    text: 'Copy to Clipboard', // Customize button text
                                    exportOptions: {
                                        columns: ':visible' // Export only visible columns
                                    }
                                }
                            ],
                            processing: true,
                            searching: true,
                            paging: true,
                            pageLength: 500,
                            lengthMenu: [
                                [10, 25, 50, 100, 500, -1],
                                [10, 25, 50, 100, 500, "All"]
                            ],
                            dom: 'lfrtip',
                            fixedHeader: true,
                            columns: [

                                {
                                    "data": null,
                                    "title": "Airline",
                                    className: "p-2 ",
                                    "render": function(data) {
                                        var url = baseUrl + "storage/airline_img/" + data.logo;
                                        return "<img class='ops-airline-logo mw-75px mh-35px' src='" +
                                            url +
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
                                            return 'ETA  ' + data.eta.time;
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
                                                if (item.message_type == 'MVT' && item
                                                    .is_arrival ==
                                                    0) {
                                                    return " <span class='py-2 label bg-color-green'>MVT D <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                } else if (item.message_type == 'MVT' &&
                                                    item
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
                        // Export to CSV
                        $('.exportCsv4').on('click', function() {
                            table.button('.buttons-csv').trigger(); // Trigger CSV export
                        });

                        // Export to Excel
                        $('.exportExcel4').on('click', function() {
                            table.button('.buttons-excel').trigger(); // Trigger Excel export
                        });

                        // Export to PDF
                        $('.exportPdf4').on('click', function() {
                            table.button('.buttons-pdf').trigger(); // Trigger PDF export
                        });

                        // Trigger Copy to Clipboard
                        $('.copyToClipboard4').on('click', function() {
                            table.button('.buttons-copy').trigger();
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
