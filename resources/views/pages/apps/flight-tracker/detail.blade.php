<x-default-layout>

    @section('title')
        Flight Tracker
    @endsection

    @push('styles')
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <style>
            /*label {
                                                                                                                            display: inline-block;
                                                                                                                            max-width: 100%;
                                                                                                                            margin-bottom: 5px;
                                                                                                                            text-align: end;
                                                                                                                            margin-top: 0.15rem;
                                                                                                                            padding-right: 8px;
                                                                                                                            font-weight: 500;
                                                                                                                        }*/

            .highlighted-row {
                background-color: #ffff00 !important;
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
                <li><a href="#">Operations</a></li>
                <li><a href="#" class="secondStep">Flight Tracker</a></li>
            </ul>
        </div>
    </div>

    <div class="card my-2">
        <form action="{{ route('occ.flight-tracker.index') }}" id="searchForm">
            <div class="card-body py-3 px-5">
                <div class="row">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col-lg-2 col-sm-6 me-4 mt-4 ">
                        <label class="mb-0 ms-2 w-60px" for="airline_id">Airline</label>
                        {{-- <select name="airline_id" multiple id="airline_id" class="multiselect">
                            @if (isset($airlines) && count($airlines) > 0)
                                @foreach ($airlines as $airline)
                                    <option value="{{ $airline->id }}"><span>{{ $airline->icao }}</span> |
                                        <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span>
                                        | {{ $airline->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select> --}}
                        <select autocomplete="off" class="input rounded" name="airline_id[]"
                            data-close-on-select="false" data-placeholder="Select Options" data-allow-clear="true"
                            id="airline_id" multiple="multiple">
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

                    <div class="col-lg-2 col-sm-6 mx-4 mt-4  ">
                        <label class="mb-0 ms-2 w-60px" for="airport_id">Airport</label>
                        <select class="input rounded h-25px" id="airport_id" name="airport_id[]"
                            data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true"
                            multiple="multiple">
                            <option value="select-all">Select All</option>
                            @foreach ($airports as $codes)
                                <option value="{{ $codes->id }}" data-icao="{{ $codes->icao_code }}"
                                    data-iata="{{ $codes->iata_code }}">
                                    {{ $codes->iata_code }} | {{ $codes->icao_code }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-sm-6 mx-4 mt-4">
                        <div>
                            <label class=" fs-7 ms-3 mb-0 mt-1 ms-9" for="flight_no">Flight Number</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3 me-2" type="radio">

                            <select name="flight_no" multiple id="flight_no" class="multiselect ms-2">

                            </select>

                        </div>
                    </div>

                    <div class="col-lg-2 col-sm-6 mx-4 mt-4 ">
                        <div>
                            <label class=" fs-7 my-0 ms-9" for="start_date">From</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                            <input id="start_date" name="start_date" class="datepicker  input  rounded h-25px ms-2  "
                                value="{{ date('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="col-lg-2 col-sm-6 mx-4 mt-4   ">
                        <label class="my-0 ms-2" for="end_date">To </label>
                        <input id="end_date" name="end_date" class="datepicker input  rounded h-25px"
                            value="{{ date('Y-m-d') }}">
                    </div>
                </div>
            </div>

            <div class="card-footer p-3">
                <div class="d-flex justify-content-end pe-4">
                    <button type="submit"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4"
                        fdprocessedid="vg8z6f">
                        Reset
                        <i class="fa-refresh  fa-solid"></i></button>
                    <button type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px"
                        fdprocessedid="8uokhd">
                        Search <i class="fa-search fa-solid"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <hr>

    <div class="row detailHtmlContent">

        <div class="col-lg-8 col-sm-6">
            <div class="container m-0 ps-0">
                <div class="row mt-4">
                    <div class="col-3"><img class="ops-airline-logo w-150px"
                            src="{{ asset('storage/airline_img/' . $flight_details['airline']['picture']) }}">
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <h3 class="w-275px">
                            {{ $flight_details['airline'] ? $flight_details['airline']['name'] : '' }}<br>
                            <h6 class="flights-trckers-9">{{ $flight_details['flight']['flight_info'] }}
                                | {{ $flight_details['aircraft_aircraft_gate'] }}</h6>
                            <h6 class="flights-trckers-9">SVC TYPE;</h6>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="container-fluid m-0 ps-0">
                <div class="row">
                    <div class="col-lg-3 col-sm-6">
                        <h1 class="flights-trckers-12">{{ $flight_details['departure_airport']['iata_code'] }}
                            &nbsp;&nbsp;&nbsp;</h1>
                        <P><B>{{ $flight_details['departure_airport']['city'] }},
                                {{ $flight_details['departure_airport']['country']['name'] }}</B><br>{{ $flight_details['departure_airport']['name'] }}
                            <br><b>STD:</b>
                            @if (isset($flight_details['flight']['std']['time']) and
                                    !empty($flight_details['flight']['std']['time']) and
                                    $flight_details['flight']['std']['time'] != '--')
                                <span style="color: black;">{{ $flight_details['flight']['std']['time'] }}</span>
                                <span
                                    style="font-weight: lighter; color: #000">{{ $flight_details['flight']['std']['date'] }}</span>
                            @endif
                        </P>
                        <P class="mb-0">
                            <b>ATD:</b>
                            @if (isset($flight_details['flight']['atd']['time']) and
                                    !empty($flight_details['flight']['atd']['time']) and
                                    $flight_details['flight']['atd']['time'] != '--')
                                <span style="color: black;">{{ $flight_details['flight']['atd']['time'] }}</span>
                                <span
                                    style="font-weight: lighter; color: #000">{{ $flight_details['flight']['atd']['date'] }}</span>
                            @endif
                        </P>
                    </div>
                    <div class="col-6">
                        <hr class="flights-trckers-14">
                        <img src="{{ asset('assets/media/1.png') }}" class="air-logo-1 flights-trckers-15 mt-3">
                    </div>
                    <div class="col-lg-3 col-sm-6 text-end">
                        <h1 class="flights-trckers-12">
                            {{ $flight_details['arrival_airport']['iata_code'] }}</h1>
                        <P><B>{{ $flight_details['arrival_airport']['city'] }},
                                {{ $flight_details['arrival_airport']['country']['name'] }}</B><br>{{ $flight_details['arrival_airport']['name'] }}
                            <br> <b>STA:</b>
                            @if (isset($flight_details['flight']['sta']['time']) and
                                    !empty($flight_details['flight']['sta']['time']) and
                                    $flight_details['flight']['sta']['time'] != '--')
                                <span style="color: black;">{{ $flight_details['flight']['sta']['time'] }}</span>
                                <span
                                    style="font-weight: lighter; color: #000">{{ $flight_details['flight']['sta']['date'] }}</span>
                            @endif
                        </P>
                        <P class="mb-0"><b>ETA:</b>
                            @if (isset($flight_details['flight']['eta']['time']) and
                                    !empty($flight_details['flight']['eta']['time']) and
                                    $flight_details['flight']['eta']['time'] != '--')
                                <span style="color: black;">{{ $flight_details['flight']['eta']['time'] }}</span>
                                <span
                                    style="font-weight: lighter; color: #000">{{ $flight_details['flight']['eta']['date'] }}</span>
                            @endif
                        </P>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6">

        </div>
    </div>

    <div class="d-flex justify-content-between">
        <ul class="nav nav-tabs nav-line-tabs flights-trckers-20 " role="tablist">
            @can('Single Airline Flights View')
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="true" href="#tabactype" data-bs-toggle="tab"
                        class="active nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0">
                        Flight
                    </a>
                </li>
            @endcan
            @can('Single Airline Flight Messages View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#tabmess" data-bs-toggle="tab" tabindex="-1">
                        Flight Messages
                    </a>
                </li>
            @endcan

            @can('Single Airline Flight PRL View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, 'PRL') !!} role="tab" aria-selected="false" href="#kt_tab_pane_1"
                        data-bs-toggle="tab" tabindex="-1" id="prl_tab">PRL</a>
                </li>
            @endcan

            @can('Single Airline Flight PNL View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, 'PNL') !!} role="tab" aria-selected="false" href="#kt_tab_pane_2"
                        data-bs-toggle="tab" tabindex="-1" id="pnl_tab">PNL</a>
                </li>
            @endcan

            @can('Single Airline Flight MVT View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, ['MVT', 'MVA', 'DIV']) !!} role="tab" aria-selected="false" id="mvt_tab"
                        href="#kt_tab_pane_3" data-bs-toggle="tab" tabindex="-1">MVT</a>
                </li>
            @endcan

            @can('Single Airline Flight LDM View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2  fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, 'LDM') !!} role="tab" aria-selected="false" href="#kt_tab_pane_4"
                        data-bs-toggle="tab" tabindex="-1" id="ldm_tab">LDM</a>
                </li>
            @endcan

            @can('Single Airline Flight LIR View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2  fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, 'LIR') !!} role="tab" aria-selected="false" href="#kt_tab_pane_5"
                        data-bs-toggle="tab" tabindex="-1" id="lir_tab">LIR</a>
                </li>
            @endcan

            @can('Single Airline Flight LDS View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2  fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, 'LDS') !!} role="tab" aria-selected="false" href="#kt_tab_pane_6"
                        data-bs-toggle="tab" tabindex="-1" id="lds_tab">LDS</a>
                </li>
            @endcan

            @can('Single Airline Flight NOCTOC View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2  fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, 'NOTOC') !!} role="tab" aria-selected="false" href="#kt_tab_pane_7"
                        data-bs-toggle="tab" tabindex="-1" id="notoc_tab">NOTOC</a>
                </li>
            @endcan

            @can('Single Airline Flight PAL CAL View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2  fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, ['PAL', 'CAL']) !!} role="tab" aria-selected="false" href="#kt_tab_pane_9"
                        data-bs-toggle="tab" tabindex="-1" id="pal_cal_tab">PAL CAL</a>
                </li>
            @endcan

            @can('Single Airline Flight CPM View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2  fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, 'CPM') !!} role="tab" aria-selected="false" href="#kt_tab_pane_8"
                        data-bs-toggle="tab" tabindex="-1" id="cpm_tab">CPM</a>
                </li>
            @endcan

            @can('Single Airline Flight PSM View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2  fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, 'PSM') !!} role="tab" aria-selected="false" href="#kt_tab_pane_10"
                        data-bs-toggle="tab" tabindex="-1" id="psm_tab">PSM</a>
                </li>
            @endcan

            @can('Single Airline Flight PTM View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2  fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, 'PTM') !!} role="tab" aria-selected="false" href="#kt_tab_pane_11"
                        data-bs-toggle="tab" tabindex="-1" id="ptm_tab">PTM</a>
                </li>
            @endcan

            @can('Single Airline Flight UCM View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2  fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, 'UCM') !!} role="tab" aria-selected="false" href="#kt_tab_pane_12"
                        data-bs-toggle="tab" tabindex="-1" id="ucm_tab">UCM</a>
                </li>
            @endcan

            @can('Single Airline Flight TPM View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2  fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, 'TPM') !!} role="tab" aria-selected="false" href="#kt_tab_pane_13"
                        data-bs-toggle="tab" tabindex="-1" id="tpm_tab">TPM</a>
                </li>
            @endcan

            @can('Single Airline Flight CREW View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2  fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, 'CREW') !!} role="tab" aria-selected="false" href="#kt_tab_pane_14"
                        data-bs-toggle="tab" tabindex="-1" id="crew_tab">CREW</a>
                </li>
            @endcan

            @can('Single Airline Flight ACDM View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2  fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, 'ACDM') !!} role="tab" aria-selected="false" href="#kt_tab_pane_17"
                        data-bs-toggle="tab" tabindex="-1" id="acdm_tab">ACDM</a>
                </li>
            @endcan

            @can('Single Airline Flight OTHS View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2  fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, 'OTHS') !!} role="tab" aria-selected="false" href="#kt_tab_pane_15"
                        data-bs-toggle="tab" tabindex="-1" id="oths_tab">OTHS</a>
                </li>
            @endcan

            @can('Single Airline Flight SOD View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2  fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        {!! check_msg_available($flight_messages, 'SOD') !!} role="tab" aria-selected="false" href="#kt_tab_pane_16"
                        data-bs-toggle="tab" tabindex="-1" id="sod_tab">SOD</a>
                </li>
            @endcan

        </ul>
        @can('Single Airline Flight History View')
            <span class="p-2 pe-0">
                <a class="submitButton submitButton-green me-0 mt-0 w-95px pt-3 px-2 text-center"
                    href="{{ url('Flight-History') }}">
                    Flight History
                </a>
            </span>
        @endcan
    </div>

    <div class="tab-content">

        @can('Single Airline Flights View')
            {{-- FLIGHTS --}}
            <div class="tab-pane fade show active" id="tabactype" role="tabpanel" aria-labelledby="flightsTab-tab">
                <div class="row">
                    <div class="col-12 mt-1 mb-0">
                        <div class="d-flex justify-content-end exportBtns">
                            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end" fdprocessedid="jw5s0b">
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
                                    <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to
                                        Clipboard</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportExcel">Export to Excel</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportCsv">Export to CSV</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportPdf">Export to PDF</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-sm  dataTable tableStandard border-top" id="all_flights"
                        role="grid">
                        <thead class="text-center">
                            <tr>
                                <th class="text-center align-middle px-3 text-nowrap">Airline
                                </th>
                                <th class="text-center align-middle px-3 text-nowrap">Flt No
                                </th>
                                <th class="text-center align-middle px-3 text-nowrap">Notes
                                </th>
                                <th class="text-center align-middle px-3 text-nowrap">A/C REG
                                    (TYPE)
                                </th>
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
            {{-- FLIGHTS --}}
        @endcan


        @can('Single Airline Flight Messages View')
            {{-- FLIGHT MESSAGES --}}
            <div class="tab-pane fade " id="tabmess" role="tabpanel" aria-labelledby="flightsTab-tab">
                <div class="row">
                    <div class="col-12 mt-1 mb-0">
                        <div class="d-flex justify-content-end exportBtns">
                            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end" fdprocessedid="jw5s0b">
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
                                    <button class="menu-link px-3 tableExportBtns exportExcel2">Export to Excel</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportCsv2">Export to CSV</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportPdf2">Export to PDF</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-sm  dataTable tableStandard border-top" id="flightMessages"
                        role="grid">
                        <thead class="text-center">
                            <tr>
                                <th class="text-center align-middle px-3 text-nowrap">Airline
                                </th>
                                <th class="text-center align-middle px-3 text-nowrap">Flt No
                                </th>
                                <th class="text-center align-middle px-3 text-nowrap">ADEP
                                </th>
                                <th class="text-center align-middle px-3 text-nowrap">DEP Time</th>
                                <th class="text-center align-middle px-3 text-nowrap">ADES</th>
                                <th class="text-center align-middle px-3 text-nowrap">ARR Time</th>
                                <th class="text-center align-middle px-3 text-nowrap">Messages</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
            {{-- FLIGHT MESSAGES --}}
        @endcan


        @can('Single Airline Flight PRL View')
            {{-- PRL BEGIN --}}
            <div class="tab-pane fade" id="kt_tab_pane_1" role="tabpanel">
                @forelse($flight_messages->where('message_type','PRL') as $message)
                    <div class="popupYellowBody mt-2 prl-body p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 prl-body p-3 mb-2">No PRL data available</div>
                @endforelse
            </div>
            {{-- PRL END --}}
        @endcan


        @can('Single Airline Flight PNL')
            {{-- PNL BEGIN --}}
            <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel">
                @forelse($flight_messages->where('message_type','PNL') as $message)
                    <div class="popupYellowBody mt-2  p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 p-3 mb-2" style="background: white">No PNL data available</div>
                @endforelse
            </div>
            {{-- PNL END --}}
        @endcan


        @can('Single Airline Flight MVT View')
            {{-- MVT BEGIN --}}
            <div class="tab-pane fade" id="kt_tab_pane_3" role="tabpanel">
                <div class="row mt-3">
                    <div class="col">
                        <div class="upperHead">
                            <div class="square1 mt-1"></div> &nbsp;- Departure
                        </div>
                        <div id="departure-msg">
                            @forelse($flight_messages->whereIn('message_type',['MVT','MVA'])->where('is_arrival',0) as $mvt_message)
                                <div class="departureBody p-3 mb-2" style="position: relative;">
                                    {!! nl2br($mvt_message['message']) !!}
                                    @if ($mvt_message['merge_message'])
                                        <hr>
                                        Source: {{ $mvt_message['merge_message']['source'] }}<br>
                                        Received: {{ $mvt_message['merge_message']['received_datetime'] }}<br>
                                        Updated:
                                        {{ _format_date($mvt_message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                                    @endif
                                    <hr>
                                    Source: {{ $mvt_message['source'] }}<br>
                                    Received: {{ $mvt_message['received_datetime'] }}<br>
                                    Updated: {{ _format_date($mvt_message['updated_at'], 'Y-m-d H:i:s') }}

                                </div>
                            @empty
                            @endforelse
                        </div>
                    </div>
                    <div class="col">
                        <div class="upperHead">
                            <div class="square2 mt-1"></div>&nbsp; - Arrival
                        </div>
                        <div id="arrival-msg">
                            @forelse($flight_messages->whereIn('message_type',['MVT','MVA'])->where('is_arrival',1) as $mvt_message)
                                <div class="arrivalBody p-3 mb-2" style="position: relative;">
                                    {!! nl2br($mvt_message['message']) !!}
                                    @if ($mvt_message['merge_message'])
                                        <hr>
                                        Source: {{ $mvt_message['merge_message']['source'] }}<br>
                                        Received: {{ $mvt_message['merge_message']['received_datetime'] }}<br>
                                        Updated:
                                        {{ _format_date($mvt_message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                                    @endif
                                    <hr>
                                    Source: {{ $mvt_message['source'] }}<br>
                                    Received: {{ $mvt_message['received_datetime'] }}<br>
                                    Updated: {{ _format_date($mvt_message['updated_at'], 'Y-m-d H:i:s') }}
                                    <hr>
                                </div>
                            @empty
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            {{-- MVT END --}}
        @endcan


        @can('Single Airline Flight LDM View')
            {{-- LDM BEGIN --}}
            <div class="tab-pane fade " id="kt_tab_pane_4" role="tabpanel">
                @forelse($flight_messages->where('message_type','LDM') as $message)
                    <div class="popupYellowBody mt-2 ldm-body p-3 mb-2">
                        {!! nl2br(utf8_decode($message['message'])) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 ldm-body p-3 mb-2">No LDM data available</div>
                @endforelse
            </div>
            {{-- LDM END --}}
        @endcan


        @can('Single Airline Flight LIR View')
            {{-- LIR BEGIN --}}
            <div class="tab-pane fade" id="kt_tab_pane_5" role="tabpanel">
                @forelse($flight_messages->where('message_type','LIR') as $message)
                    <div class="popupYellowBody mt-2 lir-body p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 lir-body p-3 mb-2">No LIR data available</div>
                @endforelse
            </div>
            {{-- LIR END --}}
        @endcan


        @can('Single Airline Flight LDS View')
            {{-- LDS --}}
            <div class="tab-pane fade" id="kt_tab_pane_6" role="tabpanel">
                @forelse($flight_messages->where('message_type','LDS') as $message)
                    <div class="popupYellowBody mt-2 lds-body p-3 mb-2">
                        <pre class="bg-transparent fs-8">{!! $message['message'] !!}</pre>
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 lds-body p-3 mb-2">No LDS data available</div>
                @endforelse
            </div>
            {{-- LDS --}}
        @endcan

        @can('Single Airline Flight NOCTOC View')
            {{-- NOTOC --}}
            <div class="tab-pane fade" id="kt_tab_pane_7" role="tabpanel">
                @forelse($flight_messages->where('message_type','NOTOC') as $message)
                    <div class="popupYellowBody mt-2 notoc-body p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 notoc-body p-3 mb-2">No NOTOC data available</div>
                @endforelse
            </div>
            {{-- NOTOC --}}
        @endcan



        @can('Single Airline Flight PAL CAL View')
            {{-- PAL CAL --}}
            <div class="tab-pane fade" id="kt_tab_pane_9" role="tabpanel">
                @forelse($flight_messages->whereIn('message_type',['PAL','CAL']) as $message)
                    <div class="arrivalBody p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 pal-body p-3 mb-2">No PAL/CAL data available</div>
                @endforelse
            </div>
            {{-- PAL CAL --}}
        @endcan



        @can('Single Airline Flight CPM View')
            {{-- CPM --}}
            <div class="tab-pane fade" id="kt_tab_pane_8" role="tabpanel">
                @forelse($flight_messages->where('message_type','CPM') as $message)
                    <div class="popupYellowBody mt-2 cpm-body p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 cpm-body p-3 mb-2">No CPM data available</div>
                @endforelse
            </div>
            {{-- CPM --}}
        @endcan


        @can('Single Airline Flight PSM View')
            {{-- PSM --}}
            <div class="tab-pane fade" id="kt_tab_pane_10" role="tabpanel">
                @forelse($flight_messages->where('message_type','PSM') as $message)
                    <div class="arrivalBody p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 psm-body p-3 mb-2">No PSM data available</div>
                @endforelse
            </div>
            {{-- PSM --}}
        @endcan


        @can('Single Airline Flight PTM View')
            {{-- PTM --}}
            <div class="tab-pane fade" id="kt_tab_pane_11" role="tabpanel">
                @forelse($flight_messages->where('message_type','PTM') as $message)
                    <div class="arrivalBody p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 ptm-body p-3 mb-2">No PTM data available</div>
                @endforelse
            </div>
            {{-- PTM --}}
        @endcan


        @can('Single Airline Flight UCM View')
            {{-- UCM --}}
            <div class="tab-pane fade" id="kt_tab_pane_12" role="tabpanel">
                @forelse($flight_messages->where('message_type','UCM') as $message)
                    <div class="arrivalBody p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 ucm-body p-3 mb-2">No UCM data available</div>
                @endforelse
            </div>
            {{-- UCM --}}
        @endcan


        @can('Single Airline Flight TPM View')
            {{-- TPM --}}
            <div class="tab-pane fade" id="kt_tab_pane_13" role="tabpanel">
                @forelse($flight_messages->where('message_type','TPM') as $message)
                    <div class="arrivalBody p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 tpm-body p-3 mb-2">No TPM data available</div>
                @endforelse
            </div>
            {{-- TPM --}}
        @endcan


        @can('Single Airline Flight CREW View')
            {{-- CREW --}}
            <div class="tab-pane fade" id="kt_tab_pane_14" role="tabpanel">
                @forelse($flight_messages->where('message_type','CREW') as $message)
                    <div class="arrivalBody p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 crew-body p-3 mb-2">No CREW data available</div>
                @endforelse
            </div>
            {{-- CREW --}}
        @endcan


        @can('Single Airline Flight ACDM View')
            {{-- ACDM --}}
            <div class="tab-pane fade" id="kt_tab_pane_17" role="tabpanel">
                @forelse($flight_messages->where('message_type','ACDM') as $message)
                    <div class="arrivalBody p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 acdm-body p-3 mb-2">No ACDM data available</div>
                @endforelse
            </div>
            {{-- ACDM --}}
        @endcan



        @can('Single Airline Flight OTHS View')
            {{-- OTHS --}}
            <div class="tab-pane fade" id="kt_tab_pane_15" role="tabpanel">
                @forelse($flight_messages->where('message_type','OTHS') as $message)
                    <div class="arrivalBody p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class=" mt-2 oths-body p-3 mb-2">No OTHS data available</div>
                @endforelse
            </div>
            {{-- OTHS --}}
        @endcan


        @can('Single Airline Flight SOD View')
            {{-- SOD --}}
            <div class="tab-pane fade" id="kt_tab_pane_16" role="tabpanel">
                @forelse($flight_messages->where('message_type','SOD') as $message)
                    <div class="arrivalBody p-3 mb-2">
                        {!! nl2br($message['message']) !!}
                        @if ($message['merge_message'])
                            <hr>
                            Source: {{ $message['merge_message']['source'] }}<br>
                            Received: {{ $message['merge_message']['received_datetime'] }}<br>
                            Updated:
                            {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                        @endif
                        <hr>
                        Source: {{ $message['source'] }}<br>
                        Received: {{ $message['received_datetime'] }}<br>
                        Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                    </div>
                @empty
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12 staff-container p-0 mh-500px min-h-175px" data-type="">
                                <table class="table-responsive border-bottom w-100 tableStandard">
                                    <thead>
                                        <tr>
                                            <th class="fw-bold text-center fs-6 text-dark bg-gray-200">SLA
                                            </th>
                                            <th class="fw-bold text-center fs-6 text-dark bg-gray-200">
                                                Staff
                                            </th>
                                            <th class="fw-bold text-center fs-6 text-dark bg-gray-200">
                                                Start Time
                                            </th>
                                            <th class="fw-bold text-center fs-6 text-dark bg-gray-200">
                                                Release Time
                                            </th>
                                            <th class="fw-bold text-center fs-6 text-dark bg-gray-200">
                                                Duration
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="bgLightYellow ">
                                            <td><span
                                                    class="label font-sm label-warning-ActStaff rounded p-1 text-light fw-normal fs-9   ">CKIN</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9">DEPARTURE</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Required :
                                                    1</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">
                                                    06:30</span>
                                            </td>
                                        </tr>
                                        <tr class="bgLightGrey">
                                            <td class="">1
                                            </td>
                                            <td>
                                                DUS - Jane Moris
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">
                                                    06:30</span>
                                            </td>
                                        </tr>
                                        <tr class="bgLightGrey">
                                            <td rowspan="2">2
                                            </td>
                                            <td rowspan="2">
                                                DUS - Ali Haq
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>

                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>

                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">
                                                    06:30</span>

                                            </td>
                                        </tr>
                                        <tr class="bgLightGrey">
                                            <td>
                                                <span
                                                    class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9 ms-10">ACT</span>
                                                <span class="label mt-2 fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9 ms-10">ACT</span>
                                                <span class="label mt-2 fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9 ms-10">ACT</span>
                                                <span class="label mt-2 fw-bold fs-9 text-dark ps-3">
                                                    06:30</span>
                                            </td>
                                        </tr>
                                        <tr class="bgLightYellow ">
                                            <td><span
                                                    class="label font-sm label-warning-ActStaff rounded p-1 text-light fw-normal fs-9   ">GATE</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9">DEPARTURE</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Required :
                                                    0</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">
                                                    06:30</span>
                                            </td>
                                        </tr>
                                        <tr class="bgLightYellow ">
                                            <td><span
                                                    class="label font-sm label-warning-ActStaff rounded p-1 text-light fw-normal fs-9   ">ADMIN</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9">DEPARTURE</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Required :
                                                    1</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-9 ms-10">SLA</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">
                                                    06:30</span>
                                            </td>
                                        </tr>
                                        <tr class="bgLightGrey">
                                            <td>1
                                            </td>
                                            <td>
                                                DUS - Jane Moris
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">
                                                    06:30</span>
                                            </td>
                                        </tr>
                                        <tr class="bgLightGrey">
                                            <td rowspan="2">2
                                            </td>
                                            <td rowspan="2">
                                                DUS - Ali Haq
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>

                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>

                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-PlnStaff rounded p-1 text-light fw-normal fs-9 ms-10">PLN</span>
                                                <span class="label fw-bold fs-9 text-dark ps-3">
                                                    06:30</span>

                                            </td>
                                        </tr>
                                        <tr class="bgLightGrey">
                                            <td>
                                                <span
                                                    class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9 ms-10">ACT</span>
                                                <span class="label mt-2 fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9 ms-10">ACT</span>
                                                <span class="label mt-2 fw-bold fs-9 text-dark ps-3">Aug 28,
                                                    06:30</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-warning-ActStaff rounded p-1 text-light fw-normal fs-9 ms-10">ACT</span>
                                                <span class="label mt-2 fw-bold fs-9 text-dark ps-3">
                                                    06:30</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
            {{-- SOD --}}
        @endcan

    </div>

    @push('scripts')
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            $(document).ready(function() {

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
                            '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') +
                            '</span> | ' +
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
                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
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
                        return option.element.dataset.icao + ' | ' + option.element.dataset.iata; // Display ICAO | IATA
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

                            response.forEach(function(flight) {
                                let airportDetail = (flight.departure_airport?.iata_code ||
                                        '') +
                                    ' - ' +
                                    (flight.arrival_airport?.iata_code || '');
                                let flightInfo = flight.flight_info.substring(2);

                                let option = $('<option>', {
                                    value: flight.id,
                                    text: flightInfo + ' ' + airportDetail,
                                    selected: flight
                                        .isSelected // Optional: Check if flight is pre-selected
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

                $(document).on('submit', '#searchForm', function(e) {
                    e.preventDefault();

                    var airline_id = $('select[name="airline_id"]').val() ?? [],
                        airport_id = $('select[name="airport_id"]').val() ?? [],
                        flight_no = $('select[name="flight_no"]').val() ?? [],
                        start_date = $('input[name="start_date"]').val() ?? "",
                        end_date = $('input[name="end_date"]').val() ?? "";

                    let airlineIdsString = airline_id.join('-');
                    let airportIdsString = airport_id.join('-');
                    let flightNoIdsString = flight_no.join('-');

                    let queryParams = $.param({
                        airline_id: airlineIdsString,
                        airport_id: airportIdsString,
                        flight_no: flightNoIdsString,
                        start_date: start_date,
                        end_date: end_date
                    });

                    // Set the target URL (replace with your target route)
                    let targetUrl = $(this).attr('action') + `?${queryParams}`;

                    // Redirect to the new URL
                    window.location.href = targetUrl;
                });

                $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                    $.fn.dataTable.tables({
                        visible: true,
                        api: true
                    }).columns.adjust().fixedHeader.adjust();
                });
                var id = "{{ $flight_details['flight']['master_id'] }}";
                var flightId = "{{ $flight_details['flight']['id'] }}";

                loadFlights()

                var flightColumns = [{
                        "data": null,
                        "title": "Airline",
                        className: "p-2 text-center",
                        "render": function(data) {
                            var url = "/storage/airline_img/" + data.logo;
                            return "<img class='mw-75px mh-35px' src='" + url + "' alt='Airline Logo'/>";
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

                        var requestData = {
                            type: "GET",
                            dataType: "JSON",
                            url: baseUrl + "fth-flights",
                            data: {
                                id: id
                            }
                        };

                        const data = await $.ajax(requestData);

                        if (typeof data.success !== "undefined") {
                            var table_1 = $('#all_flights').DataTable();
                            table_1.destroy();
                            var table_1 = $('#all_flights').DataTable({
                                "data": data.flights,
                                createdRow: function(row, data) {
                                    if (data.flight_id == flightId) {
                                        $(row).addClass('highlighted-row');
                                    }
                                },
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
                                buttons: [{
                                        extend: 'excelHtml5',
                                        title: () => "Flights",
                                        filename: 'Flights' + new Date().toISOString().slice(0, 10),
                                        exportOptions: {
                                            columns: ':visible' // Export only visible columns
                                        }
                                    },
                                    {
                                        extend: 'csvHtml5',
                                        text: 'CSV',
                                        title: () => "Flights"
                                    },
                                    {
                                        extend: 'pdfHtml5',
                                        title: () => "Flights",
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
                            $('.exportCsv').on('click', function() {
                                table_1.button('.buttons-csv').trigger(); // Trigger CSV export
                            });

                            // Export to Excel
                            $('.exportExcel').on('click', function() {
                                table_1.button('.buttons-excel').trigger(); // Trigger Excel export
                            });

                            // Export to PDF
                            $('.exportPdf').on('click', function() {
                                table_1.button('.buttons-pdf').trigger(); // Trigger PDF export
                            });

                            // Trigger Copy to Clipboard
                            $('.copyToClipboard').on('click', function() {
                                table_1.button('.buttons-copy').trigger();
                            });
                            $('#searchFlights').on('keyup', function() {
                                table_1.search($('#searchFlights').val()).draw();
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
                        flightMessages();
                    }
                }

                function flightMessages() {
                    var requestData = {
                        type: "GET",
                        dataType: "JSON",
                        url: baseUrl + "fth-flight-messages",
                        data: {
                            id: id
                        }
                    };

                    request = $.ajax(requestData);

                    request.done(function(responseData) {
                        if ($.fn.DataTable.isDataTable('#flightMessages')) {
                            $('#flightMessages').DataTable().destroy();
                        }
                        var baseUrl = "{{ asset('') }}";

                        var table = $('#flightMessages').DataTable({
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
                            dom: 'lfrtip',
                            fixedHeader: true,
                            columns: [{
                                    "data": null,
                                    "title": "Airline",
                                    className: "p-2 text-center",
                                    "render": function(data) {
                                        var url = baseUrl + "storage/airline_img/" + data.logo;
                                        return "<img class='ops-airline-logo mw-60px mt-n1' src='" +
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
                                        if (data.atd != null && data.atd.day_time != '--') {
                                            return 'ATD  ' + data.atd.day_time;
                                        } else if (data.etd != null && data.etd.day_time !=
                                            '--') {
                                            return 'ETD  ' + data.etd.day_time;
                                        } else if (data.ptd != null && data.ptd.day_time !=
                                            '--') {
                                            return 'PTD  ' + data.ptd.day_time;
                                        } else {
                                            return "";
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
                                        if (data.ata != null && data.ata.day_time != '--') {
                                            return 'ATA  ' + data.ata.day_time;
                                        } else if (data.eta != null && data.eta.day_time !=
                                            '--') {
                                            return 'ETA  ' + data.eta.day_time;
                                        } else if (data.pta != null && data.pta.day_time !=
                                            '--') {
                                            return 'PTA  ' + data.pta.day_time;
                                        } else {
                                            return "";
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
                            ],
                            createdRow: function(row, data) {
                                if (data.flight_id == flightId) {
                                    $(row).addClass('highlighted-row');
                                }
                            }
                        });

                        // Export to CSV
                        $('.exportCsv2').on('click', function() {
                            table.button('.buttons-csv').trigger(); // Trigger CSV export
                        });

                        // Export to Excel
                        $('.exportExcel2').on('click', function() {
                            table.button('.buttons-excel').trigger(); // Trigger Excel export
                        });

                        // Export to PDF
                        $('.exportPdf2').on('click', function() {
                            table.button('.buttons-pdf').trigger(); // Trigger PDF export
                        });

                        // Trigger Copy to Clipboard
                        $('.copyToClipboard2').on('click', function() {
                            table.button('.buttons-copy').trigger();
                        });
                        $('#searchMessages').on('keyup', function() {
                            table.search($('#searchMessages').val()).draw();
                        });
                    });
                    request.fail(function(jqXHR, textStatus) {
                        showMessage("Request failed: " + textStatus, "Error!", MESSAGE_DANGER, messageBlock);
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
