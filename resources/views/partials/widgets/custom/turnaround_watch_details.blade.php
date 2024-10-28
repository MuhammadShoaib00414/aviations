<style>
    .ldm-body {
        background-color: #FFF9CF;
        min-height: 100px;
        font-size: 0.8rem;
    }

    .pnl-body {
        background-color: #FFF9CF;
        min-height: 100px;
        font-size: 0.8rem;
    }
</style>
<div class="flight_watch_container">
    <div id="form_and_time_container">
        <div id="time_container" class="text-center">
            <span class="timeNow">Today: {{ date('D, d M y') }}</span>
            <h4 class="timeNow redTime">
                Time Now: <span class="timeNow" id="timeNow" style="color: #ff0400"></span>
            </h4>
        </div>
        <div class="col-12 rounded mt-5 p-5 border">
            <div class="d-flex flex-row weeklyDates">
                <div class="d-flex gap-4 justify-content-center flex-grow-1">
                    @foreach ($dates as $date)
                        <div class="p-2 text-center {{ now()->format('d M y') === \Carbon\Carbon::parse($date)->format('d M y') ? 'current-date' : '' }}"
                            style="background-color: #C1DCFF;border-radius:5px; border:1px solid #ececec;">
                            <a href="#" class="custom_date_selector" id="{{ $date }}">
                                <p class="m-0 p-0 fw-bold">{{ $date }}</p>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div id="fleetwatch_message_block" style="clear: both"></div>
    <div id="mytimeline" class="position-relative" style="min-height: 50px; width: 100%; margin-bottom: 20px;"></div>
    <div class="col-sm-12">
        <span class="color_item"><span class="flight_color available"></span> - Scheduled</span>
        <span class="color_item"><span class="flight_color on_time"></span> - On Time</span>
        <span class="color_item"><span class="flight_color delayed"></span> - Delayed</span>
        <span class="color_item"><span class="flight_color et_delayed"></span> - ETD/ETA</span>
        <span class="color_item"><span class="flight_color diversion"></span> - Diversion</span>
        <span class="color_item"><span class="flight_color created_by_email"></span> - Auto Created</span>
        <span class="color_item"><span class="flight_color edited_by_email"></span> - Auto Edited</span>
        <span class="color_item"><span class="flight_color edited"></span> - Schedule Update</span>
        <span class="color_item"><span class="flight_color manually_created"></span> - Manually Created</span>
        <span style="display: none;" class="my-2" id="loading-fleetwatch-form">
            <div class="d-flex align-items-center">
                {!! getSvgIcon('custom/loader.svg', 'svg-icon svg-icon-3hx svg-icon-primary') !!} Loading, please wait...
            </div>
        </span>
    </div>
    <div class="clearfix"></div>
    <hr>
    <div class="main">
        <ul class="nav nav-tabs nav-line-tabs fs-6 p-0" role="tablist">
            <li class="nav-item-inner px-0" role="presentation">
                <a data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                    href="#turnaroundTable" role="tab" aria-selected="true" id="turnarounTable-na">Turnaround
                    Service</a>
            </li>
            <li class="nav-item-inner" role="presentation">
                <a data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  "
                    href="#turnaroundTable2" role="tab" aria-selected="false" tabindex="-1"
                    id="turnarounTable2-na">Turnaround Details</a>
            </li>
        </ul>
        <div class="tab-content" id="turnAroundTables">
            <div id="turnaroundTable" role="tabpanel" class="tab-pane fade show active tableStandard">
                <div class="container-fluid">
                    <div class="row px-1">
                        <div class="col-xl-3 col-xxl-2 w-xxl-300px col-sm-6 pe-2 mt-3">
                            <div class="table-heading-conf fw-semibold ps-2">Airline / Operator</div>
                            <div class="d-flex">
                                <div class="input-group">
                                    <select class="form-select fs-8 h-25px input rounded" data-control="select2"
                                        data-close-on-select="false" data-placeholder="Select Airport"
                                        data-allow-clear="true" id="airline_id">
                                        {{-- @foreach ($airlines as $airline)
                                            <option value="{{ $airline->id }}"
                                                {{ $airline->id == $flight_details['airline_id'] ? 'selected' : '' }}>
                                                <span class="w-30px"> {{ $airline->icao }}</span>
                                                |<span class="w-30px"> {{ empty($airline->iata) ? ' ' : $airline->iata }}</span>
                                                | {{ $airline->name }}
                                            </option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="d-flex align-items-center">
                                    <a class="button bg-transparent border-0 ms-1" data-bs-toggle="modal"
                                        data-bs-target="#addoperator">
                                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 23px; height: 23px;"
                                            viewBox="0 0 24 24" class="icon">
                                            <path
                                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                stroke-width="1.5"></path>
                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 w-lg-175px px-2 mt-3 ">
                            <div class="table-heading-conf fw-semibold ps-2">
                                Flight No.
                            </div>
                            <div class="d-flex">
                                <div class="input-group">
                                    <select class="input rounded h-25px fs-8" data-control="select2"
                                        data-close-on-select="false" data-placeholder="Select Flight No"
                                        data-allow-clear="true" id="flight_number" name="flight_number">
                                        {{-- @foreach ($flight_numbers as $flight)
                                            @php
                                                $airport_detail = $flight->departureAirport?->iata_code ?? null;
                                                $airport_detail .= ' - ' . $flight->arrivalAirport?->iata_code ?? null;
                                                $flight_info = substr($flight->flight_info, 2);
                                            @endphp
                                            <option @selected($flight_details['flight']['master_id'] == $flight->id) value="{{ $flight->id }}">{{ $flight_info . ' ' . $airport_detail }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>

                                <div class="d-flex align-items-center">
                                    <a class="button bg-transparent border-0 ms-1" id="addFlightNo">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon "
                                            style="width: 23px; height: 23px;">
                                            <path
                                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                stroke-width="1.5"></path>
                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col px-2 mt-3">
                            <div class="table-heading-conf fw-semibold ps-2">Callsign</div>
                            <div class="input-group">
                                <input autocomplete="off"
                                    class="input rounded h-25px border border-dark fs-8 border-opacity-50"
                                    {{-- id="call_sign" value="{{ $flight_details['flight']['call_sign'] }}" --}} />
                            </div>
                        </div>
                        <div class="col px-2 mt-3">
                            <div class="table-heading-conf fw-semibold ps-2">Date</div>
                            <div class="input-group">
                                <input autocomplete="off"
                                    class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker"
                                    {{-- value="{{ $flight_details['scheduled_departure_date_format']?date('d-M-Y', strtotime($flight_details['scheduled_departure_date_format'])):'' }}"
                                  name="flight_datetime" id="flight_datetime" type="text" --}} />
                            </div>
                        </div>
                        <div class="col px-2 mt-3 ">
                            <div class="table-heading-conf fw-semibold ps-2">A/C Type</div>
                            <div class="d-flex">
                                <div class="input-group">
                                    <select class="input rounded h-25px fs-8" data-control="select2"
                                        data-close-on-select="false" data-placeholder="Select A/C Type"
                                        data-allow-clear="true" id="aircraft_type_id">
                                        {{-- @if (isset($flight_details['aircraft']['aircraftType']['id']))
                                            <option value="{{ $flight_details['aircraft']['aircraftType']['id'] }}">{{ $flight_details['aircraft']['aircraftType']['icao'] }}</option>
                                        @elseif(isset($flight_details['flight']['aircraft_type_id']) && !empty($flight_details['flight']['aircraft_type_id']))
                                            <option value="{{ $flight_details['aircraftType']['id'] }}">{{ $flight_details['aircraftType']['icao'] }}</option>
                                        @else
                                            <option disabled selected>Select A/C Type</option>
                                        @endif
                                        @foreach ($aircraftTypes as $aircraftType)
                                            <option value="{{ $aircraftType->id }}">{{ $aircraftType->icao }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="d-flex align-items-center">
                                    <a class="button bg-transparent border-0 ms-1" id="addAircraftType">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon "
                                            style="width: 23px; height: 23px;">
                                            <path
                                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                stroke-width="1.5"></path>
                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col px-2 mt-3">
                            <div class="table-heading-conf fw-semibold ps-2">A/C REGN</div>
                            <div class="d-flex">
                                <div class="input-group">
                                    <select class="input rounded h-25px fs-8" data-control="select2"
                                        data-close-on-select="false" data-placeholder="Select A/C REGN"
                                        data-allow-clear="true" id="aircraft_regn_id">
                                        {{-- @if (isset($flight_details['aircraft_id']))
                                            <option selected value="{{ $flight_details['aircraft']['id'] }}">{{ $flight_details['aircraft']['name'] }}</option>
                                        @else
                                            <option selected disabled>Select Aircraft Regn</option>
                                        @endif
                                        @foreach ($aircrafts as $aircraft)
                                            <option value="{{ $aircraft->id }}">{{ $aircraft->name }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="d-flex align-items-center">
                                    <a class="button bg-transparent border-0 ms-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon "
                                            style="width: 23px; height: 23px;" data-bs-toggle="modal"
                                            data-bs-target="#addaircraftRegn">
                                            <path
                                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                stroke-width="1.5"></path>
                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col px-2 mt-3">
                            <div class="table-heading-conf fw-semibold ps-2">Gate</div>
                            <div class="input-group">
                                <input autocomplete="off"
                                    class="input rounded h-25px border border-dark fs-8 border-opacity-50"
                                    {{-- value="{{ $flight_details['flight']['gate'] }}" id="gate"  --}} />
                            </div>
                        </div>
                        <div class="col px-2 mt-3">
                            <div class="table-heading-conf fw-semibold ps-2">Stand</div>
                            <div class="input-group">
                                <input autocomplete="off"
                                    class="input rounded h-25px border border-dark fs-8 border-opacity-50"
                                    {{-- value="{{ $flight_details['flight']['pos'] }}" id="pos" --}} />
                            </div>
                        </div>
                        <div class="col px-2 mt-3">
                            <div class="table-heading-conf fw-semibold ps-2">Baggage Belt</div>
                            <div class="input-group">
                                <input autocomplete="off"
                                    class="input rounded h-25px border border-dark fs-8 border-opacity-50"
                                    id=" " name=" " />
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4 mb-0">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                    class="input rounded py-2 w-250px ps-15" placeholder="Search "
                                    fdprocessedid="950jj">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 ps-0 ">
                            <div class="d-flex justify-content-end exportBtns pe-9">
                                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end"
                                    fdprocessedid="naejdv">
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
                                    <button type="button" class="btn btn-primary btn-sm w-95px"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end"
                                        fdprocessedid="ug6avu">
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
                    <div class="table-responsive">
                        <table
                            class="table table-bordered border-dark text-center dataTable no-footer tableStandard"
                            role="grid">
                            <thead class="text-center">
                                <tr>
                                    <th class="text-nowrap px-5" rowspan="3">AIRLINE</th>
                                    <th class="text-nowrap px-5" rowspan="3">FLT No.</th>
                                    <th class="text-nowrap px-5" rowspan="3">FLT date</th>
                                    <th class="text-nowrap px-5" rowspan="3">Airport</th>
                                    <th class="text-nowrap px-5" colspan="3"><img
                                            src="{{ asset('storage/turnIcon/arrPicc.png') }}" height="40px"></th>
                                    <th class="text-nowrap px-5" colspan="11"><img
                                            src="{{ asset('storage/turnIcon/depPic.png') }}"></th>
                                </tr>
                                <tr>
                                    <th class="text-nowrap px-5">AIBT | ATA</th>
                                    <th class="text-nowrap px-5">Open Pax Door</th>
                                    <th class="text-nowrap px-5">Last Deboarded Pax</th>
                                    <th class="text-nowrap px-5">1st Agent Gate</th>
                                    <th class="text-nowrap px-5">2nd Agent Gate</th>
                                    <th class="text-nowrap px-5">1st Pax Boarded</th>
                                    <th class="text-nowrap px-5">Pax no show indentification</th>
                                    <th class="text-nowrap px-5">Waiting List Clear</th>
                                    <th class="text-nowrap px-5">Last Pax Boarded</th>
                                    <th class="text-nowrap px-5">Last Baggage On Aircraft</th>
                                    <th class="text-nowrap px-5">Close Pax Door</th>
                                    <th class="text-nowrap px-5">AOBT | ATD</th>
                                </tr>
                                <tr>
                                    <th class="flightTh"><img src="{{ asset('storage/turnIcon/arrPicc.png') }}"
                                            height="27px"></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-door-open"></i></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-user-slash"></i></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-person"></i></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-person"></i></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-user-group"></i></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-user-check"></i></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-clock"></i></th>
                                    <th class="flightTh"><svg fill="#646464" height="25px" width="25px"
                                            version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 128 128"
                                            xml:space="preserve">
                                            <path d="M44.7,46.3c-2.1-13.7,17.6-17.8,20.8-3.9l5.4,26.8l20.1,0c5.8,0,8.9,4.7,8.9,9v36.4c0,8.9-12.6,8.8-12.6-0.2V86.2H61.6
                                   c-6,0-9.7-4.1-10.6-8.8L44.7,46.3z" />
                                            <path
                                                d="M54.1,30.3c6.5,0,11.8-5.2,11.9-11.8C66,12,60.7,6.7,54.1,6.7c-6.5,0-11.8,5.2-11.8,11.7C42.3,25,47.5,30.3,54.1,30.3" />
                                            <path
                                                d="M28.4,60.6c-1.4-7.6,8.6-9.4,10-1.8l4.4,23.9c1,5,4.6,9.2,9.8,10.8c1.6,0.5,3.3,0.5,4.8,0.6l14.5,0.1
                                   c7.7,0,7.7,10.1-0.1,10.1l-15.2-0.1c-2.3,0-4.7-0.3-7-1c-9-2.7-15.3-10.1-16.9-18.7L28.4,60.6z" />
                                        </svg></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-briefcase"></i></th>
                                    <th class="flightTh"><i class="turnTableIcon fa-solid fa-door-closed"></i></th>
                                    <th class="flightTh"><img src="{{ asset('storage/turnIcon/depPic.png') }}"
                                            height="25px"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-center="">
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="{{ asset('storage/airline_img/fn.png') }}">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>HAM</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-center">-</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-danger">0%</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td class="text-success">100%</td>
                                </tr>
                                <tr>
                                    <td data-center="">
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="{{ asset('storage/airline_img/fn.png') }}">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>FRA</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-center">-</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td class="text-warning"> 57%</td>
                                    <td class="text-danger">0%</td>
                                </tr>
                                <tr>
                                    <td data-center="">
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="{{ asset('storage/airline_img/fn.png') }}">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>HAM</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-center">-</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td class="text-danger">0%</td>
                                    <td class="text-success">100%</td>
                                </tr>
                                <tr>
                                    <td data-center="">
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="{{ asset('storage/airline_img/fn.png') }}">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>SAW</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-center">-</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-warning"> 57%</td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td class="text-success">100%</td>
                                </tr>
                                <tr>
                                    <td data-center="">
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="{{ asset('storage/airline_img/fn.png') }}">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>MUC</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-success">100%</td>
                                    <td class="text-center">-</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td class="text-warning"> 57%</td>
                                    <td class="text-success">100%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div id="turnaroundTable2" role="tabpanel" class="tab-pane fade tableStandard">
                <div class="container-fluid">
                    <div class="row px-1">
                        <div class="col-xl-3 col-xxl-2 w-xxl-300px col-sm-6 pe-2 mt-3">
                            <div class="table-heading-conf fw-semibold ps-2">Airline / Operator</div>
                            <div class="d-flex">
                                <div class="input-group">
                                    <select class="form-select fs-8 h-25px input rounded" data-control="select2"
                                        data-close-on-select="false" data-placeholder="Select Airport"
                                        data-allow-clear="true" id="airline_id">
                                        {{-- @foreach ($airlines as $airline)
                                            <option value="{{ $airline->id }}"
                                                {{ $airline->id == $flight_details['airline_id'] ? 'selected' : '' }}>
                                                <span class="w-30px"> {{ $airline->icao }}</span>
                                                |<span class="w-30px"> {{ empty($airline->iata) ? ' ' : $airline->iata }}</span>
                                                | {{ $airline->name }}
                                            </option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="d-flex align-items-center">
                                    <a class="button bg-transparent border-0 ms-1" data-bs-toggle="modal"
                                        data-bs-target="#addoperator">
                                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 23px; height: 23px;"
                                            viewBox="0 0 24 24" class="icon">
                                            <path
                                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                stroke-width="1.5"></path>
                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 w-lg-175px px-2 mt-3 ">
                            <div class="table-heading-conf fw-semibold ps-2">
                                Flight No.
                            </div>
                            <div class="d-flex">
                                <div class="input-group">
                                    <select class="input rounded h-25px fs-8" data-control="select2"
                                        data-close-on-select="false" data-placeholder="Select Flight No"
                                        data-allow-clear="true" id="flight_number" name="flight_number">
                                        {{-- @foreach ($flight_numbers as $flight)
                                            @php
                                                $airport_detail = $flight->departureAirport?->iata_code ?? null;
                                                $airport_detail .= ' - ' . $flight->arrivalAirport?->iata_code ?? null;
                                                $flight_info = substr($flight->flight_info, 2);
                                            @endphp
                                            <option @selected($flight_details['flight']['master_id'] == $flight->id) value="{{ $flight->id }}">{{ $flight_info . ' ' . $airport_detail }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>

                                <div class="d-flex align-items-center">
                                    <a class="button bg-transparent border-0 ms-1" id="addFlightNo">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon "
                                            style="width: 23px; height: 23px;">
                                            <path
                                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                stroke-width="1.5"></path>
                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col px-2 mt-3">
                            <div class="table-heading-conf fw-semibold ps-2">Callsign</div>
                            <div class="input-group">
                                <input autocomplete="off"
                                    class="input rounded h-25px border border-dark fs-8 border-opacity-50"
                                    {{-- id="call_sign" value="{{ $flight_details['flight']['call_sign'] }}" --}} />
                            </div>
                        </div>
                        <div class="col px-2 mt-3">
                            <div class="table-heading-conf fw-semibold ps-2">Date</div>
                            <div class="input-group">
                                <input autocomplete="off"
                                    class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker"
                                    {{-- value="{{ $flight_details['scheduled_departure_date_format']?date('d-M-Y', strtotime($flight_details['scheduled_departure_date_format'])):'' }}"
                                  name="flight_datetime" id="flight_datetime" type="text" --}} />
                            </div>
                        </div>
                        <div class="col px-2 mt-3 ">
                            <div class="table-heading-conf fw-semibold ps-2">A/C Type</div>
                            <div class="d-flex">
                                <div class="input-group">
                                    <select class="input rounded h-25px fs-8" data-control="select2"
                                        data-close-on-select="false" data-placeholder="Select A/C Type"
                                        data-allow-clear="true" id="aircraft_type_id">
                                        {{-- @if (isset($flight_details['aircraft']['aircraftType']['id']))
                                            <option value="{{ $flight_details['aircraft']['aircraftType']['id'] }}">{{ $flight_details['aircraft']['aircraftType']['icao'] }}</option>
                                        @elseif(isset($flight_details['flight']['aircraft_type_id']) && !empty($flight_details['flight']['aircraft_type_id']))
                                            <option value="{{ $flight_details['aircraftType']['id'] }}">{{ $flight_details['aircraftType']['icao'] }}</option>
                                        @else
                                            <option disabled selected>Select A/C Type</option>
                                        @endif
                                        @foreach ($aircraftTypes as $aircraftType)
                                            <option value="{{ $aircraftType->id }}">{{ $aircraftType->icao }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="d-flex align-items-center">
                                    <a class="button bg-transparent border-0 ms-1" id="addAircraftType">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon "
                                            style="width: 23px; height: 23px;">
                                            <path
                                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                stroke-width="1.5"></path>
                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col px-2 mt-3">
                            <div class="table-heading-conf fw-semibold ps-2">A/C REGN</div>
                            <div class="d-flex">
                                <div class="input-group">
                                    <select class="input rounded h-25px fs-8" data-control="select2"
                                        data-close-on-select="false" data-placeholder="Select A/C REGN"
                                        data-allow-clear="true" id="aircraft_regn_id">
                                        {{-- @if (isset($flight_details['aircraft_id']))
                                            <option selected value="{{ $flight_details['aircraft']['id'] }}">{{ $flight_details['aircraft']['name'] }}</option>
                                        @else
                                            <option selected disabled>Select Aircraft Regn</option>
                                        @endif
                                        @foreach ($aircrafts as $aircraft)
                                            <option value="{{ $aircraft->id }}">{{ $aircraft->name }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="d-flex align-items-center">
                                    <a class="button bg-transparent border-0 ms-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon "
                                            style="width: 23px; height: 23px;" data-bs-toggle="modal"
                                            data-bs-target="#addaircraftRegn">
                                            <path
                                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                stroke-width="1.5"></path>
                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col px-2 mt-3">
                            <div class="table-heading-conf fw-semibold ps-2">Gate</div>
                            <div class="input-group">
                                <input autocomplete="off"
                                    class="input rounded h-25px border border-dark fs-8 border-opacity-50"
                                    {{-- value="{{ $flight_details['flight']['gate'] }}" id="gate"  --}} />
                            </div>
                        </div>
                        <div class="col px-2 mt-3">
                            <div class="table-heading-conf fw-semibold ps-2">Stand</div>
                            <div class="input-group">
                                <input autocomplete="off"
                                    class="input rounded h-25px border border-dark fs-8 border-opacity-50"
                                    {{-- value="{{ $flight_details['flight']['pos'] }}" id="pos" --}} />
                            </div>
                        </div>
                        <div class="col px-2 mt-3">
                            <div class="table-heading-conf fw-semibold ps-2">Baggage Belt</div>
                            <div class="input-group">
                                <input autocomplete="off"
                                    class="input rounded h-25px border border-dark fs-8 border-opacity-50"
                                    id=" " name=" " />
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4 mb-0">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                    class="input rounded py-2 w-250px ps-15" placeholder="Search "
                                    fdprocessedid="950jj">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 ps-0 ">
                            <div class="d-flex justify-content-end exportBtns pe-9">
                                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end"
                                    fdprocessedid="naejdv">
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
                                    <button type="button" class="btn btn-primary btn-sm w-95px"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end"
                                        fdprocessedid="ug6avu">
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
                    <div class="table-responsive">
                        <table
                            class="table table-bordered border-dark text-center dataTable no-footer turnAroundTable1"
                            role="grid">
                            <thead class="text-center">
                                <tr>
                                    <th class="flightTh" rowspan="2">AIRLINE</th>
                                    <th class="flightTh" rowspan="2">FLT No.</th>
                                    <th class="flightTh" rowspan="2">FLT date</th>
                                    <th class="flightTh" rowspan="2">Airport</th>
                                    <th class="flightTh" colspan="2"><img
                                            src="{{ asset('storage/turnIcon/arrPicc.png') }}" height="35px"></th>
                                    <th class="flightTh" colspan="5"><img
                                            src="{{ asset('storage/turnIcon/depPic.png') }}"></th>
                                    <th class="flightTh" colspan="1"><img
                                            src="{{ asset('storage/turnIcon/arrPicc.png') }}" height="35px"></th>
                                    <th class="flightTh" colspan="1"><img
                                            src="{{ asset('storage/turnIcon/depPic.png') }}"></th>
                                </tr>
                                <tr>
                                    <th class="flightTh">P1</th>
                                    <th class="flightTh">P2</th>
                                    <th class="flightTh">P4</th>
                                    <th class="flightTh">P5</th>
                                    <th class="flightTh">P6</th>
                                    <th class="flightTh">P7</th>
                                    <th class="flightTh">P8</th>
                                    <th class="flightTh">P3</th>
                                    <th class="flightTh">P9</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-center="">
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="{{ asset('storage/airline_img/fn.png') }}">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>HAM</td>
                                    <td class="text-success"></td>
                                    <td class="text-success"></td>
                                    <td class="text-center"></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-danger"></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                </tr>
                                <tr>
                                    <td data-center="">
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="{{ asset('storage/airline_img/fn.png') }}">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>FRA</td>
                                    <td class="text-success"></td>
                                    <td class="text-success"></td>
                                    <td class="text-center"></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-danger"></td>
                                    <td class="text-danger">0%</td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                </tr>
                                <tr>
                                    <td data-center="">
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="{{ asset('storage/airline_img/fn.png') }}">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>HAM</td>
                                    <td class="text-success"></td>
                                    <td class="text-success"></td>
                                    <td class="text-center"></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-danger"></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td class="text-danger">0%</td>
                                </tr>
                                <tr>
                                    <td data-center="">
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="{{ asset('storage/airline_img/fn.png') }}">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>SAW</td>
                                    <td class="text-success"></td>
                                    <td class="text-success"></td>
                                    <td class="text-center"></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-danger"></td>
                                    <td class="text-warning">57%</td>
                                    <td></td>
                                    <td class="text-success">100%</td>
                                </tr>
                                <tr>
                                    <td data-center="">
                                        <a target="_blank" href="#" class="">
                                            <img class="ops-airline-logo w-70px"
                                                src="{{ asset('storage/airline_img/fn.png') }}">
                                        </a>
                                    </td>
                                    <td>AI 143</td>
                                    <td>11 NOV, 2023</td>
                                    <td>MUC</td>
                                    <td class="text-success"></td>
                                    <td class="text-success"></td>
                                    <td class="text-center"></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-danger"></td>
                                    <td class="text-success">100%</td>
                                    <td></td>
                                    <td class="text-warning">57%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.flight_details_popup')
@push('scripts')
    <script type="text/javascript">
        jQuery(function() {
            jQuery('#airline').on('change', function() {
                const $select = $(this);
                const numSelected = $select.select2('data').length;
                if (numSelected > 0) {
                    $select.next('span.select2').find('ul').html(function() {
                        return `<li class="class="select2-selection__choice">${numSelected} selected</li>`;
                    });
                }
            });
            jQuery('#airport').on('change', function() {
                const $select = $(this);
                const numSelected = $select.select2('data').length;
                if (numSelected > 0) {
                    $select.next('span.select2').find('ul').html(function() {
                        return `<li class="class="select2-selection__choice">${numSelected} selected</li>`;
                    });
                }
            });

            jQuery('#airline').on('change', function() {
                var inputDate = document.getElementById('input_date').value;
                var airlines = jQuery(this).val();
                customMethod(inputDate, airlines)
            });

            jQuery('#airport').on('change', function() {
                var inputDate = document.getElementById('input_date').value;
                var airports = jQuery(this).val();
                customMethod(inputDate, [], airports)
            });

            jQuery('#go_to_date_form').on('submit', function(e) {
                e.preventDefault();
                var inputDate = document.getElementById('input_date').value;
                customMethod(inputDate)
            });

            jQuery('.custom_date_selector').on('click', function(e) {
                e.preventDefault();
                let selected_date = jQuery(this).attr('id');
                // $('#input_date').val(selected_date);
                customMethod(selected_date)
            })

            $('#btn_next_date').on('click', function() {
                // var inputDate = document.getElementById('input_date');
                var currentDate = new Date($('#input_date').val());
                currentDate.setDate(currentDate.getDate() + 1);
                nextdate = formatDate(currentDate)
                $('#input_date').val(nextdate);
                // customMethod(nextdate)
            })

            $('#btn_prev_date').on('click', function() {
                // var inputDate = document.getElementById('input_date');
                var currentDate = new Date($('#input_date').val());
                currentDate.setDate(currentDate.getDate() - 1);
                prevdate = formatDate(currentDate)
                $('#input_date').val(prevdate);
                // customMethod(prevdate)
            });

            var FlightInfoModal = document.getElementById('kt_modal_scrollable_2');
            FlightInfoModal.addEventListener('show.bs.modal', function(event) {
                var firstTab = document.querySelector('#popupNav_id .nav-link:first-child');
                var firstTabPane = document.querySelector('#myTabContent .tab-pane:first-child');
                document.querySelectorAll('#popupNav_id .nav-link').forEach(function(tab) {
                    tab.classList.remove('active');
                });
                document.querySelectorAll('#myTabContent .tab-pane').forEach(function(tabPane) {
                    tabPane.classList.remove('show');
                    tabPane.classList.remove('active');
                });
                firstTab.classList.add('active');
                firstTabPane.classList.add('show');
                firstTabPane.classList.add('active');
            });
        });


        function formatDate(currentDate) {
            var year = currentDate.getFullYear();
            var month = ('0' + (currentDate.getMonth() + 1)).slice(-2);
            var day = ('0' + currentDate.getDate()).slice(-2);
            return formattedDate = year + '-' + month + '-' + day;
        }

        function formatDateString(inputDate) {
            const date = new Date(inputDate);
            if (isNaN(date)) {
                throw new Error('Invalid date');
            }
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');
            const seconds = String(date.getSeconds()).padStart(2, '0');

            return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
        }

        function customMethod(date, airline = [], airport = []) {
            let start_date = date + " 00:00:00";
            let end_date = date + " 23:59:59";
            let formattedStartDate = formatDateString(start_date);
            let formattedEndDate = formatDateString(end_date);
            timeline.setVisibleChartRange(formattedStartDate, formattedEndDate);
            timeline.redraw();
            var request, loading = $("#loading-fleetwatch-data");
            var requestData = {
                type: "GET",
                dataType: "JSON",
                url: baseUrl + "/api/turn-around/ajax-get-range",
                data: {
                    start_date: formattedStartDate,
                    end_date: formattedEndDate,
                    airline: airline,
                    airport: airport
                }
            };
            loading.show();
            request = $.ajax(requestData);
            request.done(function(data) {
                if (typeof data.success !== "undefined") {
                    var flights = [],
                        flightItem, maintenanceItem, flt, jsonData = data.jsonData;
                    flights = prepareDataForTimeline(jsonData, true);
                    timeline.setData(flights);
                    timeline.redraw();
                    updateFlightTracker(data);
                }
            });
            request.fail(function(jqXHR, textStatus) {
                showMessage("Request failed: " + textStatus, "Error!", MESSAGE_DANGER, messageBlock);
            });
            request.always(function() {
                loading.delay(2000).fadeOut(500);
            });
        }

        function open_fligtaware() {
            window.open('https://flightaware.com/live/flight/' + flightNumber.replace(/\s/g, ''), '_blank');
        }
    </script>
@endpush
