<x-default-layout>

    @section('title')
        Aircraft Registration
    @endsection
    <style>
    .dataTables_wrapper {
        overflow: visible !important;
    }

    /* Aircraft Type group header (sticks above Name/IATA/ICAO) */
    #kt_table_handling_aircraft_registration_wrapper .dataTables_scrollHead tr:first-child th:nth-of-type(2) {
        position: sticky;
        left: 40px;
        z-index: 3;
        background: #fff;
    }
        #kt_table_handling_aircraft_registration_wrapper .dataTables_scrollHead tr:first-child th:nth-of-type(4) {
            position: sticky;
            left: 220px;
            z-index: 3;
            background: #fff;
        }
    </style>
    <div id="flash-message-container">
        {!! Flasher::render() !!} <!-- Initial message rendering if available -->
    </div>

    @php

        // For Table Header
        $symbols = getCabinSymbolsByAirline($id);

        $typeMap = [
            'First class' => 'config_a',
            'Business class' => 'config_c',
            'Premium economy' => 'config_w',
            'Economy class' => 'config_y',
        ];

        $configColumns = [];

        foreach ($symbols as $item) {
            $type = $item['type'];
            if (isset($typeMap[$type])) {
                $configColumns[] = $typeMap[$type];
            }
        }

        // For Model Data

        $datamap = [
            'First class' => [
                'class' => 'First Class',
                'config' => 'config_a',
                'code' => 'F',
                'id' => 'firstclass',
                'prefix' => 'f_',
            ],
            'Business class' => [
                'class' => 'Business Class',
                'config' => 'config_c',
                'code' => 'B',
                'id' => 'businessclass',
                'prefix' => 'b_',
            ],
            'Premium economy' => [
                'class' => 'Premium Class',
                'config' => 'config_w',
                'code' => 'W',
                'id' => 'premiumeconomyclass',
                'prefix' => 'p_',
            ],
            'Economy class' => [
                'class' => 'Economy Class',
                'config' => 'config_y',
                'code' => 'Y',
                'id' => 'economyclass',
                'prefix' => 'e_',
            ],
        ];

        $availableClasses = [];
        $dataColumns = [];

        foreach ($symbols as $item) {
            $type = $item['type'];
            if (isset($datamap[$type])) {
                $dataColumns[] = $datamap[$type]['config'];
                $availableClasses[] = $datamap[$type];
            }
        }

        // If no classes are available, set defaults (all classes)
        if (empty($availableClasses)) {
            $availableClasses = array_values($datamap);
        }

    @endphp

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="{{ route('admin.airlines.index') }}" aria-current="page">Airlines</a></li>
                @php
                    $id = request('id');

                    $GLOBALS['airline'] = $airlines->where('id', $id)->first();

                    $airlineName = $GLOBALS['airline']->name;
                @endphp


                @if ($airlineName)
                    <li class="text-nowrap "><a href="#" class="px-5">{{ $airlineName }}</a></li>
                @endif
            </ul>
        </div>
    </div>

    <ul class="nav nav-tabs nav-line-tabs" role="tablist">

        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="true" href="#tabactype2" data-bs-toggle="tab"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2 text-dark border-0 position-relative text-center active"
                tabindex="-1"> Airline
                <span class="underline"></span>
            </a>
        </li>


        <li class="nav-item-inner ms-1" role="presentation">
            <a role="tab" aria-selected="false" href="#other_operator_tab" data-bs-toggle="tab" id="other_operator"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2 text-dark border-0 position-relative text-center ">
                Other Operators
                <span class="underline"></span>
            </a>
        </li>

    </ul>

    <div class="tab-content mb-2">
        <div class="tab-pane fade show active" id="tabactype2" role="tabpanel" aria-labelledby="flightsTab-tab">
            @can('Airline Detail A/C Registrations Create')
                <div class="add-button px-0 col-sm-6 ms-0 my-2 col-lg-4 text-md-start">
                    <!-- <a href="{{ url('/add-aircraft_reg') }}"> -->
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                        data-bs-target="#addNewaircraftreg">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                        Add New Aircraft
                    </button>
                    <!-- </a> -->
                </div>
            @endcan


            <div class="row">
                <div class="col mt-1 m-t-1">
                    <div class="d-flex justify-content-end exportBtns">
                        @can('Airline Detail A/C Registrations Delete')
                            <button type="button" class="submitButton mt-0 submitButton-red me-3" id="bulk-delete-btn">
                                Delete
                            </button>
                        @endcan

                        @can('Airline Detail A/C Registration Bulk Change View')
                            <button type="button" class="submitButton mt-0 submitButton-orange me-4 w-125px"
                                id="bulk-change-btn">
                                Bulk Change
                            </button>
                        @endcan


                        <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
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
                                <button class="menu-link px-3 tableExportBtns copyToClipboardAircraftReg">Copy to
                                    Clipboard
                                </button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportExcelAircraftReg">Export to
                                    Excel
                                </button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportCsvAircraftReg">Export to
                                    CSV
                                </button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportPdfAircraftReg">Export to
                                    PDF
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table mt-4 align-middle tableStandard" id="kt_table_handling_aircraft_registration">
                    <thead class="text-center h-20px">
                        <tr>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap"><input type="checkbox"
                                    id="selectAll"> Sel
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">No</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">AC Reg</th>
                            <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">A/C Type IATA</th>
                            <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">A/C Type ICAO</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">MVT</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">HEX Code</th>
                            <th colspan="2" class="text-center align-middle px-5 text-nowrap">Aircraft Type</th>
                            <th colspan="3" class="text-center align-middle px-5 text-nowrap">Airline</th>
                            <th colspan="{{ count($symbols) ?: 1 }}" class="text-center align-middle px-5 text-nowrap">
                                Configuration
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Flexi Config
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Body Type</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Engine</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Delivered
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">MSN</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Line Number
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">First Flight
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Status</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Email
                                Forwarding
                            </th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Action</th>
                        </tr>
                        <tr>
                            <th class="text-center align-middle px-5 text-nowrap">Name</th>
                            <th class="text-center align-middle px-5 text-nowrap">Subfleet</th>
                            <th class="text-center align-middle px-5 text-nowrap">Name</th>
                            <th class="text-center align-middle px-5 text-nowrap">IATA</th>
                            <th class="text-center align-middle px-5 text-nowrap">ICAO</th>
                            @forelse($symbols as $item)
                                <th class="px-5 align-middle" nowrap="nowrap">{{ $item['symbol'] }}</th>
                            @empty
                                <th class="px-5 align-middle" nowrap="nowrap">-</th>
                            @endforelse

                        </tr>
                    </thead>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="other_operator_tab" role="tabpanel" aria-labelledby="other_operator">

            <div class="row mt-2">
                <div class="col-lg-12 col-sm-6 mt-1 m-t-1 ">
                    <div class="d-flex justify-content-end exportBtns">

                        <button type="button" class="submitButton mt-0 submitButton-red bulk-operator-btn me-3">
                            Delete
                        </button>
                        <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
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
                                <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to
                                    Clipboard
                                </button>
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
                <table class="table mt-4 align-middle tableStandard" id="kt_table_other_operator">
                    <thead class="text-center h-25px">
                        <tr>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap"><input type="checkbox"
                                    id="selectAllOperator"> Sel
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">No</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">AC Reg</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">MVT</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">HEX Code</th>
                            <th colspan="4" class="text-center align-middle px-5 text-nowrap">Type</th>
                            <th colspan="3" class="text-center align-middle px-5 text-nowrap">Owner
                                Operator
                            </th>
                            <th colspan="{{ count($symbols) ?: 1 }}"
                                class="text-center align-middle px-5 text-nowrap">Configuration
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Flexi Config</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Engine</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Delivered
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">MSN</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Line Number
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">First Flight
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Status</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Email
                                Forwarding
                            </th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Action</th>
                        </tr>
                        <tr>
                            <th class="text-center align-middle px-5 text-nowrap">Name</th>
                            <th class="text-center align-middle px-5 text-nowrap">IATA</th>
                            <th class="text-center align-middle px-5 text-nowrap">ICAO</th>
                            <th class="text-center align-middle px-5 text-nowrap">Subfleet</th>
                            <th class="text-center align-middle px-5 text-nowrap">Name</th>
                            <th class="text-center align-middle px-5 text-nowrap">IATA</th>
                            <th class="text-center align-middle px-5 text-nowrap">ICAO</th>
                            @forelse($symbols as $item)
                                <th class="px-5 align-middle" nowrap="nowrap">{{ $item['symbol'] }}</th>
                            @empty
                                <th class="px-5 align-middle" nowrap="nowrap">-</th>
                            @endforelse
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

    </div>


    <div class="modal fade" id="addNewaircraftreg" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content bg-light">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-ligh" id="editEmailGroupLabel">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Add Aircraft Registration
                        </h5>
                        <button type="button"
                            class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body">
                    <form id="aircraftRegForm">
                        <div class="row d-flex">
                            <div class="col-sm-12 col-lg-5">
                                <div class="row">
                                    <div class="col-sm-11 d-flex mt-6">
                                        <input type="hidden" id="editAcreg">
                                        <label class="w-175px">Name</label>
                                        <div class="input-group w-200px ">
                                            <input type="text" id="name" name="text" autocomplete="off"
                                                class="input rounded w-200px" value="">
                                        </div>

                                    </div>
                                    <div class="col-sm-11 d-flex mt-6">

                                        <label class="w-175px">MVT Name</label>
                                        <div class="input-group w-200px ">
                                            <input type="text" id="mvt_name" name="text" autocomplete="off"
                                                class="input rounded w-200px" value="">
                                        </div>

                                    </div>
                                    <div class="col-sm-11 d-flex mt-6">

                                        <label class="w-175px">HEX Code</label>
                                        <div class="input-group w-200px ">
                                            <input type="Email" id="hex_code" name="text" autocomplete="off"
                                                class="input rounded w-200px" value="">
                                        </div>

                                    </div>
                                    <div class="col-sm-11 d-flex mt-6">
                                        <label class="w-175px">Owner Operator</label>
                                        <div class="input-group w-200px">

                                            <select class="input rounded w-200px" id="owner_operator_id"
                                                data-control="select2" data-placeholder="Select Owner Operator">
                                                <option value=""></option>
                                                @foreach ($other_operators as $airline)
                                                    <option value="{{ $airline->id }}"
                                                        data-iata="{{ $airline->iata }}"
                                                        data-icao="{{ $airline->icao }}"
                                                        data-name="{{ $airline->name }}">
                                                        {{ $airline->iata }} | {{ $airline->icao }}
                                                        | {{ $airline->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-11 d-flex mt-6">
                                        <label class="w-175px">Airline</label>
                                        <div class="input-group w-200px">
                                            <select class="input rounded w-200px" id="airline_aircraft_id"
                                                data-control="select2" data-placeholder="Select airline">
                                                <option value=""></option>
                                                @foreach ($airlines as $airline)
                                                    <option value="{{ $airline->id }}"
                                                        data-iata="{{ $airline->iata }}"
                                                        data-icao="{{ $airline->icao }}"
                                                        data-name="{{ $airline->name }}">
                                                        {{ $airline->iata }}|{{ $airline->icao }}|{{ $airline->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-11 d-flex mt-6">
                                        <label class="w-175px">Type</label>
                                        <div class="input-group w-200px">
                                            <select id="aircraft_type" class="input rounded w-200px"
                                                data-control="select2">
                                                <option value="" selected disabled="">Select Type</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-11 d-flex mt-6">

                                        <label class="w-175px">Engine</label>
                                        <div class="input-group w-200px">
                                            <select type="text" class="input rounded w-200px"
                                                data-control="select2" id="engine_id">
                                                <option value="" selected="" disabled="">Select Engine
                                                </option>
                                                @foreach ($engines as $engine)
                                                    <option value="{{ $engine->id }}">{{ $engine->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>

                                    <div class="col-sm-11 d-flex mt-6">

                                        <label class="w-175px">Delivery Date</label>
                                        <div class="input-group w-200px ">
                                            <input type="text" id="delivery_date" name="text"
                                                autocomplete="off" class="input rounded w-200px datepicker"
                                                value="">
                                        </div>
                                    </div>
                                    <div class="col-sm-11 d-flex mt-6">

                                        <label class="w-175px">Description</label>
                                        <div class="input-group w-200px ">
                                            <textarea type="text area" id="description" name="text" autocomplete="off" class="input rounded w-200px"
                                                value=""></textarea>
                                        </div>
                                    </div>
                                    <div class="col-sm-11 d-flex mt-6">

                                        <label class="w-175px">Construction Number MSN</label>
                                        <div class="input-group w-200px ">
                                            <input type="text" id="msn" name="text" autocomplete="off"
                                                class="input rounded w-200px" value="">
                                        </div>
                                    </div>
                                    <div class="col-sm-11 d-flex mt-6">

                                        <label class="w-175px">Line Number</label>
                                        <div class="input-group w-200px">
                                            <input type="text" id="line_number" name="text" autocomplete="off"
                                                class="input rounded w-200px" value="">
                                        </div>
                                    </div>
                                    <div class="col-sm-11 d-flex mt-6">
                                        <label class="w-175px">First Flight</label>
                                        <div class="input-group w-200px">
                                            <input type="text" id="first_flight" name="text"
                                                autocomplete="off" class="input rounded w-200px datepicker"
                                                value="">
                                        </div>
                                    </div>
                                    <div class="col-sm-11 d-flex mt-6">
                                        <label class="w-175px">Airline Status</label>
                                        <div class="input-group w-200px">
                                            <select id="status_select" data-control="select2" type="text"
                                                class="input rounded w-200px">
                                                <option value="" selected="" disabled="">Select Status
                                                </option>

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-11 d-flex mt-6">
                                        <label class="w-175px">Noise Category</label>
                                        <div class="input-group w-200px ">
                                            <input type="text" id="noise_category" name="text"
                                                autocomplete="off" class="input rounded w-200px" value="">
                                        </div>
                                    </div>
                                    <div class="col-sm-11 d-flex mt-6">
                                        <label class="w-175px">Cargo Compartments
                                        </label>
                                        <div class="input-group w-200px ">
                                            <input type="text" id="cargo_compartments" name="text"
                                                autocomplete="off" class="input rounded w-200px" value="">
                                        </div>
                                    </div>
                                    <div class="col-sm-11 d-flex mt-6">
                                        <label class="w-175px">Total Cargo Volume
                                        </label>
                                        <div class="input-group w-200px ">
                                            <input type="text" id="cargo_volume" name="text"
                                                autocomplete="off" class="input rounded w-200px" value="">
                                        </div>
                                    </div>
                                    <div class="col-sm-11 d-flex mt-6">
                                        <label class="w-175px">Hourly Feul Consumption
                                        </label>
                                        <div class="input-group w-200px ">
                                            <input type="text" id="hourly_fuel_consumption" name="text"
                                                autocomplete="off" class="input rounded w-200px" value="">
                                        </div>
                                    </div>
                                    <div class="col-sm-11 d-flex mt-6">
                                        <label class="w-175px">Email Recipients
                                        </label>
                                        <div class="input-group w-200px ">
                                            <textarea type="text area" id="email_recipients" name="text" autocomplete="off" class="input rounded w-200px"
                                                value=""></textarea>
                                        </div>
                                    </div>
                                    <div class="col-sm-11 d-flex mt-6">
                                        <label class="w-325px">Stop Email Forwarding</label>
                                        <div class="input-group w-200px">
                                            <span class="d-flex">
                                                <input type="checkbox" id="stop_emails" name="text"
                                                    class="input rounded w-20px h-20px">
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-sm-12 col-lg-7">
                                <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                                    @foreach ($availableClasses as $index => $class)
                                        <li class="nav-item-inner {{ $index > 0 ? 'ms-2' : '' }}"
                                            role="presentation">
                                            <a role="tab" aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                                href="#{{ $class['id'] }}" data-bs-toggle="tab"
                                                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2 text-dark border-0 position-relative {{ $index === 0 ? 'active' : '' }}">
                                                {{ $class['class'] }}
                                                <span class="underline"></span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>

                                @foreach ($availableClasses as $index => $class)
                                    <div class="tab-content">
                                        <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}"
                                            id="{{ $class['id'] }}" role="tabpanel"
                                            aria-labelledby="flightsTab-tab">
                                            <div class="row">
                                                <input type="hidden"
                                                    id="{{ strtolower(str_replace(' ', '_', array_search($class, $typeMap))) }}"
                                                    value="{{ strtolower(str_replace(' ', '_', array_search($class, $typeMap))) }}">

                                                <div class="col-sm-10 d-flex mt-6">
                                                    <label class="w-175px">Capacity</label>
                                                    <div class="input-group w-200px">
                                                        <input type="text" id="{{ $class['prefix'] }}capacity"
                                                            name="text" autocomplete="off"
                                                            class="input rounded w-200px" value="">
                                                    </div>
                                                </div>

                                                <div class="col-sm-10 d-flex mt-6">
                                                    <label class="w-175px">Row Starts</label>
                                                    <div class="input-group w-200px">
                                                        <input type="text" id="{{ $class['prefix'] }}row_starts"
                                                            name="text" autocomplete="off"
                                                            class="input rounded w-200px" value="">
                                                    </div>
                                                </div>

                                                <div class="col-sm-10 d-flex mt-6">
                                                    <label class="w-175px">Row End</label>
                                                    <div class="input-group w-200px">
                                                        <input type="text" id="{{ $class['prefix'] }}row_end"
                                                            name="text" autocomplete="off"
                                                            class="input rounded w-200px" value="">
                                                    </div>
                                                </div>

                                                <div class="col-sm-10 d-flex mt-6">
                                                    <label class="w-175px">Seat Letters</label>
                                                    <div class="d-flex align-items-center w-200px">
                                                        <div class="input-group w-80px">
                                                            <input type="text"
                                                                id="{{ $class['prefix'] }}seat_letters_1"
                                                                name="text" autocomplete="off"
                                                                class="input rounded h-25px w-40px" value="">
                                                        </div>
                                                        <div class="input-group w-80px justify-content-center">
                                                            <input type="text"
                                                                id="{{ $class['prefix'] }}seat_letters_2"
                                                                name="text" autocomplete="off"
                                                                class="input rounded h-25px w-40px" value="">
                                                        </div>
                                                        <div class="input-group w-80px justify-content-center">
                                                            <input type="text"
                                                                id="{{ $class['prefix'] }}seat_letters_3"
                                                                name="text" autocomplete="off"
                                                                class="input rounded h-25px w-40px" value="">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-10 d-flex mt-6">
                                                    <label class="w-175px">Empty Rows</label>
                                                    <div class="input-group w-200px">
                                                        <input type="text" id="{{ $class['prefix'] }}empty_rows"
                                                            name="text" autocomplete="off"
                                                            class="input rounded w-200px" value="">
                                                    </div>
                                                </div>

                                                <div class="col-sm-10 d-flex mt-6">
                                                    <label class="w-175px">Empty Seats</label>
                                                    <div class="input-group w-200px">
                                                        <input type="text" id="{{ $class['prefix'] }}empty_seats"
                                                            name="text" autocomplete="off"
                                                            class="input rounded w-200px" value="">
                                                    </div>
                                                </div>

                                                <div class="col-sm-10 d-flex mt-6">
                                                    <label class="w-175px">Extra Space</label>
                                                    <div class="input-group w-200px">
                                                        <input type="text" id="{{ $class['prefix'] }}extra_seat"
                                                            name="text" autocomplete="off"
                                                            class="input rounded w-200px" value="">
                                                    </div>
                                                </div>

                                                <div class="col-sm-10 d-flex mt-6">
                                                    <label class="w-175px">Flexi Config</label>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input"
                                                            id="{{ $class['prefix'] }}flexi_config" type="checkbox"
                                                            role="switch">
                                                    </div>
                                                </div>

                                                <div class="col-sm-10 d-flex mt-6">
                                                    <label class="w-175px">Number Of Decks</label>
                                                    <div class="input-group w-200px">
                                                        <input type="text" id="{{ $class['prefix'] }}number_decks"
                                                            name="text" autocomplete="off"
                                                            class="input rounded w-200px" value="">
                                                    </div>
                                                </div>

                                                <div class="col-sm-10 d-flex mt-6">
                                                    <label class="w-175px">Set As Aircraft Default
                                                        Configuration</label>
                                                    <div class="input-group w-200px">
                                                        <input type="checkbox"
                                                            id="{{ $class['prefix'] }}default_configuration"
                                                            name="text" class="input rounded w-20px h-20px">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        </div>
                    </form>

                </div>
                <div class="modal-footer pt-0">
                    <div class="col-sm-8 d-flex mt-4 justify-content-end">
                        <button type="button" onclick="Aircraftreg_save()"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">
                            Save
                            Changes<i class="fa-save fa-solid"></i></button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="quickeditaircraft" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-ligh" id="editEmailGroup">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Bulk Change
                        </h5>
                        <button type="button" class="close w-30px rounded-circle closebulk deleteBtn"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body" id="bulkChanges">
                    <form id="bulkchangeForm">
                        <div class="row">
                            <input type="hidden" id="QeditAcreg">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-150px">Airline</label>
                                <div class="input-group ms-6">
                                    <select class="input rounded h-25px" id="airlineID" data-allow-clear="true"
                                        data-placeholder="Select airline">
                                        <option value=""></option>
                                        @foreach ($airlines as $airline)
                                            <option value="{{ $airline->id }}" data-iata="{{ $airline->iata }}"
                                                data-icao="{{ $airline->icao }}" data-name="{{ $airline->name }}">
                                                {{ $airline->iata }}|{{ $airline->icao }}|{{ $airline->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{--                            <div class="col-sm-12 d-flex mt-4"> --}}
                            {{--                                <label class="w-150px">Aircraft Type</label> --}}
                            {{--                                <div class="input-group ms-6" id="type"> --}}
                            {{--                                    <select id="aircraftType" data-control="select2" class="input rounded"> --}}
                            {{--                                        <option value="" selected disabled>Select Type</option> --}}
                            {{--                                    </select> --}}
                            {{--                                </div> --}}
                            {{--                            </div> --}}

                            <div class="col-sm-12 d-flex mt-6">
                                <label class="w-150px">Aircraft ICAO</label>
                                <div class="input-group ms-6" id="type">
                                    <select id="aircraftICAO" data-control="select2" class="input rounded">
                                        <option value="" selected disabled>Select ICAO</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-6">
                                <label class="w-150px">Aircraft IATA</label>
                                <div class="input-group ms-6" id="type">
                                    <select id="aircraftIATA" data-control="select2" class="input rounded">
                                        <option value="" selected disabled>Select IATA</option>
                                    </select>
                                </div>
                            </div>



                            <div class="col-sm-12 d-flex mt-6">
                                <label class="w-150px">Owner Operator</label>
                                <div class="input-group ms-6">

                                    <select class="input rounded" id="owner_operator_ID" data-control="select2"
                                        data-placeholder="Select Owner Operator">
                                        <option value=""></option>
                                        @foreach ($other_operators as $airline)
                                            <option value="{{ $airline->id }}" data-iata="{{ $airline->iata }}"
                                                data-icao="{{ $airline->icao }}" data-name="{{ $airline->name }}">
                                                {{ $airline->iata }}|{{ $airline->icao }}|{{ $airline->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-6">
                                <label class="w-150px">Body Type</label>
                                <div class="input-group ms-6">
                                    <select class="input rounded" id="air_body_type" name="body_type"
                                        data-control="select2" data-placeholder="Select Body Type">
                                        <option value=""></option>
                                        <option value="narrow body">Narrow Body</option>
                                        <option value="wide body">Wide Body</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-6">
                                <label class="w-150px">Sub Fleet</label>
                                <div class="input-group ms-6" id="type">
                                    <select id="subfleet_id" data-control="select2" class="input rounded">
                                        <option value="" selected disabled>Select Sub Fleet</option>
                                        @foreach ($subfleets as $subfleet)
                                            <option value="{{ $subfleet->id }}">
                                                {{ $subfleet->name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-6">
                                <label class="w-150px"><b>Default Configuration</b></label>
                            </div>

                            <div class="col-sm-12 d-flex mt-6">
                                @forelse($symbols as $item)
                                    <div class="col-lg-3">
                                        <label class="w-150px"
                                            for="{{ strtolower($item['symbol']) }}Input">{{ $item['symbol'] }}</label>
                                        <div class="input-group">
                                            <input type="number" class="rounded input w-85px me-2 config-input"
                                                id="{{ strtolower($item['type']) }}"
                                                name="config[{{ strtolower($item['symbol']) }}]"
                                                data-symbol="{{ $item['type'] }}">
                                        </div>
                                    </div>
                                @empty
                                    <label class="w-150px">-</label>
                                @endforelse
                            </div>


                            <div class="col-sm-12 d-flex mt-6">
                                <label class=" w-125px">Flexi Config
                                </label>
                                <div class="form-check form-switch ms-4">
                                    <input class="form-check-input " id="flexi_config" type="checkbox"
                                        role="switch" id="flexSwitchCheckDefault">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer pt-0">
                    <div class=" d-flex ">
                        <button
                            class="bulk_save  submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">
                            Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @push('scripts')
        <script>
             $(document).ready(function() {
            function updateAircraftHeader() {
                let table = $('#kt_table_handling_aircraft_registration');
                let idWidth = table.find('.dataTables_scrollHead tr:first-child th:first-of-type').outerWidth();
                table.find('.dataTables_scrollHead tr:first-child th:nth-of-type(2)')
                    .css('left', idWidth + 'px');
            }

            $(window).on('resize', updateAircraftHeader);
            setTimeout(updateAircraftHeader, 500);

        });
            $(document).ready(function() {

                $('#airlineID').select2({
                    dropdownParent: $('#bulkChanges'),
                    dropdownAutoWidth: true,
                    templateResult: formatbulkOption,
                    templateSelection: formatbulkSelection
                });

                $('#airline_aircraft_id').select2({
                    dropdownParent: $('#addNewaircraftreg'),
                    dropdownAutoWidth: true,
                    templateResult: formatbulkOption,
                    templateSelection: formatbulkSelection
                });


                function formatbulkOption(option) {
                    if (!option.id) return option.text;
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');
                    const name = $(option.element).data('name');

                    return $(
                        `<div style="display: grid; grid-template-columns: 20px 5px 30px 5px 2fr; gap: 3px;">
                                    <span>${iata}</span>
                                    <span>|</span>
                                    <span>${icao}</span>
                                    <span>|</span>
                                    <span>${name}</span>
                            </div>`
                    );
                }

                // Format the selected option
                function formatbulkSelection(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');
                    const name = $(option.element).data('name');

                    return `${iata} | ${icao} | ${name}`;
                }


                $('#owner_operator_Id').select2({
                    dropdownParent: $('#bulkChanges'),
                    dropdownAutoWidth: true,
                    templateResult: formatOperatorBulkResult,
                    templateSelection: formatOperatorBulkSelection
                });

                $('#owner_operator_ID').select2({
                    dropdownParent: $('#bulkChanges'),
                    dropdownAutoWidth: true,
                    templateResult: formatOperatorBulkResult,
                    templateSelection: formatOperatorBulkSelection
                });

                function formatOperatorBulkResult(option) {
                    if (!option.id) return option.text;
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');
                    const name = $(option.element).data('name');

                    return $(`
                    <div style="display: grid; grid-template-columns: 20px 5px 30px 5px 2fr; gap: 3px;">
                        <span>${iata}</span>
                        <span>|</span>
                        <span>${icao}</span>
                        <span>|</span>
                        <span>${name}</span>
                    </div>
                `);
                }

                function formatOperatorBulkSelection(option) {
                    if (!option.id) return option.text;
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');
                    const name = $(option.element).data('name');

                    return `${iata} | ${icao} | ${name}`;
                }
            });
        </script>

        <script>
            $(document).ready(function() {



                $('#selectAll').off('change').on('change', function() {
                    const isChecked = $(this).prop('checked');
                    $('.row-select').prop('checked', isChecked);
                });

                aircraftRegTable = $('#kt_table_handling_aircraft_registration').DataTable({
                    processing: true,
                    searching: true,
                    serverSide: false,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    initComplete: function() {
                        const $tableWrapper = $('#kt_table_handling_aircraft_registration').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    fixedHeader: true,
                    scrollX: true,
                    dom: 'lfrtip',

                    // autoWidth: false,
                    fixedColumns: {
                        leftColumns: 5
                    },
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Aircraft-Registration",
                            filename: 'Aircraft-Registration_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Aircraft-Registration"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Aircraft-Registration",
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
                    ajax: "{{ route('admin.airport-aircraft_registration.index', ['id' => $id]) }}",
                    columns: [{
                            "data": null,
                            "orderable": false,
                            "searchable": false,
                            "sortable": false,
                            "class": "text-center",
                            "render": function(data, type, row) {
                                return '<input type="checkbox" class="row-select" data-id="' + row.id +
                                    '">';
                            }
                        },
                        {
                            data: null,
                            name: 'serial',
                            orderable: false,
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },

                        {
                            data: 'name',
                            class: 'text-nowrap px-5 text-start'
                        },
                        {
                            data: 'iata'
                        },
                        {
                            data: 'icao'
                        },
                        {
                            data: "mvt_name",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "hex_code",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            "data": 'aircraft_name'
                        },
                        {
                            data: "type_subfleet",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },

                        {
                            data: "airline_name",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },

                        {
                            data: 'airline_iata'
                        },
                        {
                            data: 'airline_icao'
                        },

                        @foreach ($configColumns as $configKey)
                            {
                                data: '{{ $configKey }}',
                                name: '{{ $configKey }}',
                                className: 'text-center'
                            },
                        @endforeach

                        @if (count($configColumns) === 0)
                            {
                                data: 'config_placeholder',
                                name: 'config_placeholder',
                                defaultContent: '-',
                                className: 'text-center'
                            },
                        @endif

                        {
                            data: "flexi_config",
                            class: "text-nowrap px-5",
                            render: function(data, type, row) {
                                var status = data === 1 ? 'Yes' : 'No';
                                var badgeClass = data === 1 ? 'badge-light-success' :
                                    'badge-light-danger';

                                return '<span class="flexiConfigEdit  badge ' + badgeClass +
                                    ' editable-flexi" data-id="' + row.id + '" data-value="' + data +
                                    '">' + status + '</span>';
                            }
                        },
                        {
                            data: "body_type",
                        },
                        {
                            data: "engine_name",
                            class: "text-nowrap px-5",
                            render: function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "delivery_date",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "msn",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "line_number",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "first_flight",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        // {
                        //     data: "airframe_status",
                        //     class: 'text-nowrap px-5',
                        //     "render": function (data, type, row) {
                        //         if (data === 1) {
                        //             return '<span class="badge badge-light-success">Active</span>';
                        //         } else {
                        //             return '<span class="badge badge-light-danger">Inactive</span>';
                        //         }
                        //     }
                        // },
                        {
                            data: "airframe_status",
                            class: 'text-nowrap px-5',
                            render: function(data, type, row) {
                                var statusText = (data === 1) ? 'Active' : 'Inactive';
                                var badgeClass = (data === 1) ? 'badge-light-success' :
                                    'badge-light-danger';

                                return '<span class="badge ' + badgeClass + ' airframeStatusEdit" ' +
                                    'data-id="' + row.id + '" data-value="' + data + '" ' +
                                    'style="cursor:pointer;">' + statusText + '</span>';
                            }
                        },
                        {
                            data: "stop_emails",
                            "render": function(data, type, row) {
                                if (data === null || data === 0) {
                                    return '❌';
                                } else {
                                    return '✔️';
                                }
                            }
                        },
                        {
                            "data": null,
                            "class": "text-nowrap px-5",
                            "orderable": false,
                            "searchable": false,
                            "render": function(data, type, row) {
                                var editBtnId = 'editBtn_' + row.id;
                                var deleteBtnId = 'deleteBtn_' + row.id;

                                var action = '';

                                var canEdit = @json(auth()->user()->can('Airline Detail A/C Registrations Edit'));
                                var canDelete = @json(auth()->user()->can('Airline Detail A/C Registrations Delete'));
                                var showFlight = @json(auth()->user()->can('Airline Detail A/c Registrations Show Flight View'));
                                var view = @json(auth()->user()->can('Airline Detail A/C Registrations View'));

                                if (showFlight) {
                                    action += '<a href="/admin/aircraft_registration/show-flight/' + row
                                        .id +
                                        '"><button class="greenBtn rounded-start">Show Flight</button></a>';
                                }

                                if (canEdit) {
                                    action += '<button id="' + editBtnId +
                                        '" class="editBtn w-55px" onclick="editAircraftreg(' + row.id +
                                        ')">Edit</button>';
                                }

                                if (view) {
                                    // if no delete permission, then view should have rounded-end
                                    var viewClass = canDelete ? 'blueBtn w-55px' :
                                        'blueBtn w-55px rounded-end';
                                    action += '<button type="button" class="' + viewClass +
                                        '">View</button>';
                                }

                                if (canDelete) {
                                    action += '<button type="button" id="' + deleteBtnId +
                                        '" class="removeBtn aircraftDelBtn rounded-end w-55px" data-id="' +
                                        row.id + '">Remove</button>';
                                }

                                return action;
                            }

                        }

                        // { data: 'actions' },
                    ],
                    order: [
                        [2, 'asc']
                    ],
                    drawCallback: function(settings) {
                        var api = this.api();
                        api.column(1, {
                            page: 'current'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
                });

                aircraftRegTable.fixedHeader.adjust();
                // Export to CSV
                $('.exportCsvAircraftReg').on('click', function() {
                    aircraftRegTable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcelAircraftReg').on('click', function() {
                    aircraftRegTable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdfAircraftReg').on('click', function() {
                    aircraftRegTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboardAircraftReg').on('click', function() {
                    aircraftRegTable.button('.buttons-copy').trigger();
                });


                $('#kt_table_handling_aircraft_registration').on('click', '.config-edit.editable', function() {
                    var $this = $(this);
                    var currentValue = $this.data('value');
                    var column = $this.data('column');
                    var rowId = $this.data('id');

                    // Create inline input
                    var $input = $('<input type="text" class="input rounded px-2" />')
                        .val(currentValue)
                        .css('width', '40px');

                    $this.replaceWith($input);
                    $input.focus();

                    // Save on blur / enter
                    $input.on('blur keypress', function(e) {
                        if (e.type === 'blur' || e.which === 13) {
                            var newValue = $input.val();

                            if (newValue === '-') {
                                // Do nothing, reset back
                                $input.replaceWith('<span class="config-edit editable" data-id="' +
                                    rowId + '" data-column="' + column + '" data-value="' +
                                    currentValue + '">' + currentValue + '</span>');
                                return;
                            }

                            $.ajax({
                                url: '/admin/aircraft_registration/update-config',
                                method: 'POST',
                                data: {
                                    id: rowId,
                                    key: column,
                                    value: newValue,
                                    _token: $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(response) {
                                    if (response.success) {
                                        $('#flash-message-container').html(response
                                        .flasher);
                                        $('#kt_table_handling_aircraft_registration')
                                            .DataTable().ajax.reload();
                                    }
                                },
                                error: function() {
                                    alert('Update failed');
                                }
                            });
                        }
                    });
                });

                $(document).on("click", "#other_operator", function() {
                    loadOtherOperators();
                });

                // Airline Change in Add Form
                $('#airline_aircraft_id').on('change', function() {
                    var airlineId = $(this).val();

                    if (airlineId) {
                        $.ajax({
                            url: '/aircraft/types/' + airlineId,
                            method: 'GET',
                            success: function(data) {
                                var $typeSelect = $('#aircraft_type');
                                var $statusSelect = $('#status_select');

                                $typeSelect.empty();
                                $statusSelect.empty();

                                $typeSelect.append();
                                $.each(data.types, function(index, type) {
                                    $typeSelect.append('<option value="' + type.id + '">' +
                                        type.name +
                                        '</option>');
                                });

                                $statusSelect.append();
                                if (data.airline_status === 'Y') {
                                    $statusSelect.append('<option value="Y">Active</option>');
                                } else {
                                    $statusSelect.append('<option value="N">Inactive</option>');
                                }
                            },
                            error: function(xhr) {
                                console.error('Failed to fetch aircraft types and airline status',
                                    xhr);
                            }
                        });
                    } else {
                        $('#type_select').empty().append('<option selected disabled>Select Type</option>');
                        $('#status_select').empty().append('<option selected disabled>Select Status</option>');
                    }
                });

                // Select Aircraft Data For Bulk Change
                $('#airlineID').on('change', function() {
                    var airlineId = $(this).val();
                    if (airlineId) {
                        $.ajax({
                            url: '/airline/types/' + airlineId,
                            method: 'GET',
                            success: function(data) {
                                var $typeSelect = $('#aircraftType');
                                var $iataSelect = $('#aircraftIATA');
                                var $icaoSelect = $('#aircraftICAO');
                                $typeSelect.empty(); // Clear previous options
                                $iataSelect.empty(); // Clear previous options
                                $icaoSelect.empty(); // Clear previous options

                                $typeSelect.append();
                                $iataSelect.append();
                                $icaoSelect.append();

                                $.each(data, function(index, type) {
                                    // $typeSelect.append('<option value="' + type.id + '">' + type.name +
                                    //     '</option>');

                                    if (type.iata_name) {
                                        $iataSelect.append('<option value="' + type
                                            .iata_name + '">' + type.iata_name +
                                            '</option>');
                                    }

                                    // Aircraft ICAO (agar null ho to skip)
                                    if (type.icao) {
                                        $icaoSelect.append('<option value="' + type.icao +
                                            '">' + type.icao + '</option>');
                                    }

                                });
                            },
                            error: function(xhr) {
                                console.error('Failed to fetch aircraft types', xhr);
                            }
                        });
                    } else {
                        $('#aircraftType').empty().append('<option selected disabled>Select Type</option>');
                    }
                });


                // For Delete Aircraft Registration
                $(document).on('click', '.aircraftDelBtn', function() {
                    if (confirm('Are you sure you want to delete aircraft registration?')) {
                        var id = $(this).data('id');
                        $.ajax({
                            url: '/airline-aircraft/delete/' + id,
                            type: 'POST',
                            data: {
                                '_method': 'DELETE'
                            },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#flash-message-container').html(response.flasher);
                                    aircraftRegTable.ajax.reload();
                                } else {
                                    $('#flash-message-container').html(response.flasher);

                                }
                            },
                            error: function(xhr, status, error) {
                                console.error('Error deleting aircraft registration:', error);
                                toastr.error("Failed to delete aircraft registration.");
                            }
                        });
                    }
                });

                // Flex Config Change

                $(document).on('click', '.flexiConfigEdit', function() {
                    var currentValue = parseInt($(this).data('value'));
                    var recordId = $(this).data('id');
                    var newValue = currentValue === 1 ? 0 : 1;

                    if (!confirm('Are you sure you want to change Flexi Config?')) {
                        return;
                    }

                    $.ajax({
                        url: "{{ route('admin.update-flexi-config') }}",
                        type: 'POST',
                        data: {
                            id: recordId,
                            flexi_config: newValue,
                            _token: '{{ csrf_token() }}',
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#kt_table_handling_aircraft_registration').DataTable().ajax
                                    .reload();
                                $('#flash-message-container').html(response.flasher);
                            } else {
                                alert("Failed to delete records.");
                            }
                        },
                        error: function(xhr) {
                            alert('Something went wrong!');
                        }
                    });
                });

                // Aircraft Reg Status Change

                $(document).on('click', '.airframeStatusEdit', function() {
                    var currentValue = parseInt($(this).data('value'));
                    var recordId = $(this).data('id');
                    var newValue = currentValue === 1 ? 0 : 1;

                    if (!confirm('Are you sure you want to change Status?')) {
                        return; // Cancel kar diya to kuch nahi hoga
                    }

                    $.ajax({
                        url: "{{ route('admin.update-aircraftReg-status') }}",
                        type: 'POST',
                        data: {
                            id: recordId,
                            airframe_status: newValue,
                            _token: '{{ csrf_token() }}',
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#kt_table_handling_aircraft_registration').DataTable().ajax
                                    .reload();
                                $('#flash-message-container').html(response.flasher);
                            } else {
                                alert("Failed to delete records.");
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                            alert('Something went wrong!');
                        }
                    });
                });

                // For Bulk Delete
                $('#bulk-delete-btn').on('click', function() {
                    var selectedIds = [];
                    $('.row-select:checked').each(function() {
                        selectedIds.push($(this).data('id'));
                    });

                    if (selectedIds.length > 0) {
                        if (confirm('Are you sure you want to delete the selected records?')) {
                            $.ajax({
                                url: '{{ route('admin.bulk-change-delete') }}',
                                type: "GET",
                                data: {
                                    ids: selectedIds // Send selected IDs
                                },
                                success: function(response) {
                                    if (response.success) {
                                        $('#kt_table_handling_aircraft_registration').DataTable()
                                            .ajax
                                            .reload();
                                        $('#flash-message-container').html(response.flasher);
                                    } else {
                                        alert("Failed to delete records.");
                                    }
                                },
                                error: function(xhr) {
                                    alert("An error occurred: " + xhr.responseText);
                                }
                            });
                        }
                    } else {
                        alert('No rows selected for deletion.');
                    }

                });

                // For Bulk Change
                $('#bulk-change-btn').on('click', function() {


                    var selectedIds = [];
                    $('.row-select:checked').each(function() {
                        selectedIds.push($(this).data('id'));
                    });

                    if (selectedIds.length > 0) {
                        let airlineId = "{{ request('id') }}"; // Laravel se inject kar diya

                        if (airlineId) {
                            $('#airlineID').val(airlineId).trigger('change');
                        }


                        $('#quickeditaircraft').modal('show'); // Show the modal
                        // Optionally prefill or adjust modal contents based on selected IDs
                    } else {
                        alert('No rows selected for bulk change.');
                    }
                });

                // Save bulk changes
                $('.bulk_save').on('click', function() {

                    event.preventDefault();

                    var selectedIds = [];
                    $('.row-select:checked').each(function() {
                        selectedIds.push($(this).data('id'));
                    });

                    var airlineId = $('#airlineID').val();
                    var aircraftType = $('#aircraftType').val();
                    var iata = $('#aircraftIATA').val();
                    var icao = $('#aircraftICAO').val();
                    var owner_operator_id = $('#owner_operator_ID').val();
                    var bodyType = $('#air_body_type').val();
                    var subFleet = $('#subfleet_id').val();
                    // var fInput = $('#fInput').val();
                    // var cInput = $('#cInput').val();
                    // var wInput = $('#wInput').val();
                    // var yInput = $('#yInput').val();

                    const config = {};
                    document.querySelectorAll('.config-input').forEach(input => {

                        const symbol = input.id.replace('Input', '');
                        const cabinType = input.getAttribute('data-symbol');
                        config[symbol] = {
                            value: input.value,
                            type: cabinType
                        };
                    });

                    var flexiConfig = $('#flexi_config').is(':checked') ? 1 : 0;


                    $.ajax({
                        url: '/aircraf/bulk-change',
                        method: 'POST',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            ids: selectedIds,
                            airline_id: airlineId,
                            aircraft_type: aircraftType,
                            iata: iata,
                            icao: icao,
                            owner_operator_id: owner_operator_id,
                            body_type: bodyType,
                            subfleet_id: subFleet,
                            config: config,

                            // f_input: fInput,
                            // c_input: cInput,
                            // w_input: wInput,
                            // y_input: yInput,
                            flexi_config: flexiConfig
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                $('#kt_table_handling_aircraft_registration').DataTable().ajax
                                    .reload();
                                $('#quickeditaircraft').modal('hide');
                                $('#bulkchangeForm')[0].reset();
                                $('#owner_operator_ID').val(null).trigger('change');
                                $('#airline_id').val(null).trigger('change');
                                $('#subfleet_id').val(null).trigger('change');
                                $('#aircraft_type').html(
                                        '<option value="" selected disabled>Select Type</option>')
                                    .trigger('change');
                            } else {
                                alert("Failed to update records.");
                            }
                        },
                        error: function(xhr) {
                            console.error('Failed to apply bulk changes', xhr);
                        }
                    });
                });


            });

            function loadOtherOperators() {
                if ($.fn.DataTable.isDataTable('#kt_table_other_operator')) {
                    $('#kt_table_other_operator').DataTable().destroy();
                }
                var aircraftRegTable = $('#kt_table_other_operator').DataTable({
                    processing: true,
                    searching: true,
                    serverSide: false,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    initComplete: function() {
                        const $tableWrapper = $('#kt_table_other_operator').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    fixedHeader: true,
                    scrollX: true,
                    dom: 'lfrtip',

                    // autoWidth: false,
                    fixedColumns: {
                        leftColumns: 4
                    },

                    ajax: "{{ route('admin.airport-aircraft_operator.index', ['id' => $id]) }}",
                    columns: [

                        {
                            "data": null,
                            "orderable": false,
                            "searchable": false,
                            "class": "text-center",
                            "render": function(data, type, row) {
                                return '<input type="checkbox" class="rowCheckbox" data-id="' + row.id +
                                    '">';
                            }
                        },

                        {
                            data: null,
                            name: 'serial',
                            orderable: false,
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },

                        {
                            data: 'name',
                            class: 'text-nowrap px-5 text-start'
                        },
                        {
                            data: "mvt_name",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "hex_code",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            "data": 'aircraft_name'
                        },
                        {
                            data: 'icao'
                        },
                        {
                            data: 'iata'
                        },
                        {
                            data: "type_subfleet",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            "data": "owner_operator_name",
                            "class": "text-nowrap px-5 align-middle",
                            "render": function(data, type, row) {
                                return '<a href="' + '{{ url('/admin/airlines/list') }}/' + row
                                    .owner_operator_id + '">' + data + '</a>';
                            }
                        },
                        {
                            "data": "owner_operator_iata",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return '<a href="' + '{{ url('/admin/airlines/list') }}/' + row
                                    .owner_operator_id + '">' + data + '</a>';
                            }
                        },
                        {
                            "data": "owner_operator_icao",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return '<a href="' + '{{ url('/admin/airlines/list') }}/' + row
                                    .owner_operator_id + '">' + data + '</a>';
                            }
                        },

                        @foreach ($configColumns as $configKey)
                            {
                                data: '{{ $configKey }}',
                                name: '{{ $configKey }}',
                                className: 'text-center'
                            },
                        @endforeach

                        @if (count($configColumns) === 0)
                            {
                                data: 'config_placeholder',
                                name: 'config_placeholder',
                                defaultContent: '-',
                                className: 'text-center'
                            },
                        @endif

                        {
                            data: "flexi_config",
                            class: "text-nowrap px-5",
                            render: function(data, type, row) {
                                if (data === 1) {
                                    return '<span class="badge badge-light-success">Yes</span>';
                                } else {
                                    return '<span class="badge badge-light-danger">No</span>';
                                }
                            }
                        },
                        {
                            data: "engine_name",
                            class: "text-nowrap px-5",
                            render: function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "delivery_date",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "msn",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "line_number",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "first_flight",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            data: "airframe_status",
                            class: 'text-nowrap px-5',
                            "render": function(data, type, row) {
                                if (data === 1) {
                                    return '<span class="badge badge-light-success">Active</span>';
                                } else {
                                    return '<span class="badge badge-light-danger">Inactive</span>';
                                }
                            }
                        },
                        {
                            data: "stop_emails",
                            "render": function(data, type, row) {
                                if (data === null || data === 0) {
                                    return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px" viewBox="0 0 16 16">' +
                                        '<path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path>' +
                                        '</svg>';
                                } else {
                                    return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-lg text-success w-15px h-16px" viewBox="0 0 16 16">' +
                                        '<path d="M6.61 11.22a.75.75 0 0 0 1.08 0l5.5-5.5a.75.75 0 0 0-1.06-1.06L7.5 9.44 5.97 7.91a.75.75 0 0 0-1.06 1.06l2.5 2.5z"></path>' +
                                        '</svg>';
                                }
                            }
                        },

                        {
                            "data": null,
                            "class": "text-nowrap px-5",
                            "orderable": false,
                            "searchable": false,
                            "render": function(data, type, row) {
                                var editBtnId = 'editBtn_' + row.id;
                                var deleteBtnId = 'deleteBtn_' + row.id;

                                var action = '';

                                var canEdit = @json(auth()->user()->can('Airline Detail A/C Registrations Edit'));
                                var canDelete = @json(auth()->user()->can('Airline Detail A/C Registrations Delete'));
                                var showFlight = @json(auth()->user()->can('Airline Detail A/c Registrations Show Flight View'));
                                var view = @json(auth()->user()->can('Airline Detail A/C Registrations View'));

                                if (showFlight) {
                                    action += '<a href="/admin/aircraft_registration/show-flight/' + row
                                        .id +
                                        '"><button class="greenBtn rounded-start">Show Flight</button></a>';
                                }

                                if (canEdit) {
                                    action += '<button id="' + editBtnId +
                                        '" class="editBtn w-55px" onclick="editAircraftreg(' + row.id +
                                        ')">Edit</button>';
                                }

                                if (view) {
                                    action +=
                                        '<button type="button" class="blueBtn w-55px">View</button>';
                                }

                                if (canDelete) {
                                    action += '<button id="' + deleteBtnId +
                                        '" class="removeBtn delAircraftBtn rounded-end w-55px" data-id="' + row
                                        .id +
                                        '">Remove</button>';
                                }

                                return action;

                            }
                        }

                        // { data: 'actions' },
                    ],
                    order: [
                        [2, 'asc']
                    ],
                    drawCallback: function(settings) {
                        var api = this.api();
                        api.column(1, {
                            page: 'current'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
                });

                // $('[data-kt-filter="search"]').on('keyup', function () {
                //     var searchText = $(this).val();
                //     aircraftRegTable.search(searchText).draw();
                // });
                // $.fn.dataTable.tables({ visible: true, api: true }).fixedHeader.adjust();
                aircraftRegTable.fixedHeader.adjust();
            }

            // For Aircraft Operator
            $('#selectAllOperator').off('change').on('change', function() {
                const isChecked = $(this).prop('checked');
                $('.rowCheckbox').prop('checked', isChecked);
            });

            // For Bulk Operator Delete
            $('.bulk-operator-btn').on('click', function() {
                var selectedIds = [];
                $('.rowCheckbox:checked').each(function() {
                    selectedIds.push($(this).data('id'));
                });

                if (selectedIds.length > 0) {
                    if (confirm('Are you sure you want to delete the selected records?')) {
                        $.ajax({
                            url: '/aircraft-bulk-delete',
                            type: "GET",
                            data: {
                                ids: selectedIds // Send selected IDs
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#kt_table_other_operator').DataTable().ajax
                                        .reload();
                                    $('#flash-message-container').html(response.flasher);
                                } else {
                                    alert("Failed to delete records.");
                                }
                            },
                            error: function(xhr) {
                                alert("An error occurred: " + xhr.responseText);
                            }
                        });
                    }
                } else {
                    alert('No rows selected for deletion.');
                }

            });

            // For Edit Aircraft Registration
            function editAircraftreg(id) {
                $.ajax({
                    url: '/aircraft_registration/edit/' + id,
                    type: 'GET',
                    success: function(response) {
                        $("#editEmailGroupLabel").text("Edit Aircraft Registration")
                        var aircraftreg = response.aircraftreg;
                        var aircraftClasses = response.aircraftClass;

                        // Populate general aircraft registration fields
                        $('#editAcreg').val(aircraftreg.id);
                        $('#name').val(aircraftreg.name);
                        $('#mvt_name').val(aircraftreg.mvt_name);
                        $('#hex_code').val(aircraftreg.hex_code);
                        $('#aircraft_type').val(aircraftreg.type_select);

                        var selectedValue = aircraftreg.owner_operator_id;
                        if (selectedValue) {
                            $('#owner_operator_id').val(selectedValue).trigger('change');
                        }

                        var airline_value = aircraftreg.airline_id;
                        if (airline_value) {
                            $('#airline_aircraft_id').val(airline_value).trigger('change');
                        }

                        $('#engine_id').val(aircraftreg.engine_id);
                        $('#delivery_date').val(aircraftreg.delivery_date);
                        $('#description').val(aircraftreg.description);
                        $('#msn').val(aircraftreg.msn);
                        $('#line_number').val(aircraftreg.line_number);
                        $('#first_flight').val(aircraftreg.first_flight);
                        $('#status_select').val(aircraftreg.status_select);
                        $('#noise_category').val(aircraftreg.noise_category);
                        $('#cargo_compartments').val(aircraftreg.cargo_compartments);
                        $('#cargo_volume').val(aircraftreg.cargo_volume);
                        $('#hourly_fuel_consumption').val(aircraftreg.hourly_fuel_consumption);
                        $('#email_recipients').val(aircraftreg.email_recipients);
                        $('#stop_emails').val(aircraftreg.stop_emails);

                        // Populate class-specific fields
                        aircraftClasses.forEach(function(aircraftClass) {
                            if (aircraftClass.class_type === 'First Class') {
                                $('#f_capacity').val(aircraftClass.capacity);
                                $('#f_row_starts').val(aircraftClass.row_starts);
                                $('#f_row_end').val(aircraftClass.row_end);

                                var seatLetters = JSON.parse(aircraftClass.seat_letters);
                                $('#f_seat_letters').val(seatLetters[0] || '');
                                $('#f_seat_letters_2').val(seatLetters[1] || '');
                                $('#f_seat_letters_3').val(seatLetters[2] || '');
                                $('#f_empty_rows').val(aircraftClass.empty_rows);
                                $('#f_empty_seats').val(aircraftClass.empty_seats);
                                $('#f-extra_seat').val(aircraftClass.extra_space);
                                $('#flexi_config').prop('checked', aircraftClass.flexi_config);
                                $('#f_number_decks').val(aircraftClass.number_decks);
                                $('#f_default_configuration').prop('checked', aircraftClass
                                    .set_aircraft_default);
                            }
                            if (aircraftClass.class_type === 'Business Class') {
                                $('#b_capacity').val(aircraftClass.capacity);
                                $('#b_row_starts').val(aircraftClass.row_starts);
                                $('#b_row_end').val(aircraftClass.row_end);

                                // Parse the seat letters from JSON
                                var seatLetters = JSON.parse(aircraftClass.seat_letters);

                                $('#b_seat_letters_1').val(seatLetters[0] || '');
                                $('#b_seat_letters_2').val(seatLetters[1] || '');
                                $('#b_seat_letters_3').val(seatLetters[2] || '');

                                $('#b_empty_rows').val(aircraftClass.empty_rows);
                                $('#b_empty_seats').val(aircraftClass.empty_seats);
                                $('#b_extra_seat').val(aircraftClass.extra_space);
                                $('#b_flexi_config').prop('checked', aircraftClass.flexi_config);
                                $('#b_number_decks').val(aircraftClass.number_decks);
                                $('#b_default_configuration').prop('checked', aircraftClass
                                    .default_configuration);
                            }
                            if (aircraftClass.class_type === 'Premium Economy') {
                                $('#p_capacity').val(aircraftClass.capacity);
                                $('#p_row_starts').val(aircraftClass.row_starts);
                                $('#p_row_end').val(aircraftClass.row_end);

                                var seatLetters = JSON.parse(aircraftClass.seat_letters);

                                $('#p_seat_letters_1').val(seatLetters[0] || '');
                                $('#p_seat_letters_2').val(seatLetters[1] || '');
                                $('#p_seat_letters_3').val(seatLetters[2] || '');

                                $('#p_empty_rows').val(aircraftClass.empty_rows);
                                $('#p_empty_seats').val(aircraftClass.empty_seats);
                                $('#p_extra_seat').val(aircraftClass.extra_space);
                                $('#p_flexi_config').prop('checked', aircraftClass.flexi_config);
                                $('#p_number_decks').val(aircraftClass.number_decks);
                                $('#p_default_configuration').prop('checked', aircraftClass
                                    .default_configuration);
                            }
                            if (aircraftClass.class_type === 'Economy') {
                                $('#e_capacity').val(aircraftClass.capacity);
                                $('#e_row_starts').val(aircraftClass.row_starts);
                                $('#e_row_end').val(aircraftClass.row_end);

                                // Parse the seat letters from JSON
                                var seatLetters = JSON.parse(aircraftClass.seat_letters);

                                $('#e_seat_letters_1').val(seatLetters[0] || '');
                                $('#e_seat_letters_2').val(seatLetters[1] || '');
                                $('#e_seat_letters_3').val(seatLetters[2] || '');

                                $('#e_empty_rows').val(aircraftClass.empty_rows);
                                $('#e_empty_seats').val(aircraftClass.empty_seats);
                                $('#e_extra_seat').val(aircraftClass.extra_space);
                                $('#e_flexi_config').prop('checked', aircraftClass.flexi_config);
                                $('#e_number_decks').val(aircraftClass.number_decks);
                                $('#e_default_configuration').prop('checked', aircraftClass
                                    .default_configuration);
                            }
                        });

                        // Show the modal for editing
                        $('#addNewaircraftreg').modal('show');
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching aircraft registration:', error);
                    }
                });
            }


            function Aircraftreg_save() {
                // Get all form values with proper null checks
                const getId = (id) => {
                    const element = document.getElementById(id);
                    return element ? (element.value || '') : '';
                };

                const getChecked = (id) => {
                    const element = document.getElementById(id);
                    return element ? (element.checked ? 1 : 0) : 0;
                };

                // Main aircraft fields
                const id = getId('editAcreg');
                const name = getId('name');
                const mvt_name = getId('mvt_name');
                const hex_code = getId('hex_code');
                const owner_operator_id = getId('owner_operator_id');
                const airline_id = getId('airline_aircraft_id');
                const type_select = getId('aircraft_type');
                const engine_id = getId('engine_id');
                const delivery_date = getId('delivery_date');
                const status_select = getId('status_select');
                const description = getId('description');
                const msn = getId('msn');
                const line_number = getId('line_number');
                const first_flight = getId('first_flight');
                const noise_category = getId('noise_category');
                const cargo_compartments = getId('cargo_compartments');
                const cargo_volume = getId('cargo_volume');
                const hourly_fuel_consumption = getId('hourly_fuel_consumption');
                const email_recipients = getId('email_recipients');
                const stop_emails = getChecked('stop_emails');

                // First class specific fields
                const fcapacity = getId('f_capacity');
                const frowStarts = getId('f_row_starts');
                const frowEnd = getId('f_row_end');
                // Safe way to get seat letters
                let fseatLetters = [];
                const firstclassInputs = document.querySelectorAll('#firstclass input.h-25px');
                if (firstclassInputs && firstclassInputs.length > 0) {
                    fseatLetters = Array.from(firstclassInputs).map(input => input.value);
                }
                const femptyRows = getId('f_empty_rows');
                const femptySeats = getId('f_empty_seats');
                const fextraSpace = getId('f-extra_seat');
                const fflexiConfig = getChecked('f_flexi_config');
                const fnumberDecks = getId('f_number_decks');
                const fdefaultConfig = getChecked('f_default_configuration');

                // Business class specific fields
                const bcapacity = getId('b_capacity');
                const browStarts = getId('b_row_starts');
                const browEnd = getId('b_row_end');
                const bseatLetters1 = getId('b_seat_letters_1');
                const bseatLetters2 = getId('b_seat_letters_2');
                const bseatLetters3 = getId('b_seat_letters_3');
                const bemptyRows = getId('b_empty_rows');
                const bemptySeats = getId('b_empty_seats');
                const bextraSpace = getId('b_extra_seat');
                const bflexiConfig = getChecked('b_flexi_config');
                const bnumberDecks = getId('b_number_decks');
                const bdefaultConfig = getChecked('b_default_configuration');

                // Premium economy class specific fields
                const pcapacity = getId('p_capacity');
                const prowStarts = getId('p_row_starts');
                const prowEnd = getId('p_row_end');
                const pseatLetters1 = getId('p_seat_letters_1');
                const pseatLetters2 = getId('p_seat_letters_2');
                const pseatLetters3 = getId('p_seat_letters_3');
                const pemptyRows = getId('p_empty_rows');
                const pemptySeats = getId('p_empty_seats');
                const pextraSpace = getId('p_extra_seat');
                const pflexiConfig = getChecked('p_flexi_config');
                const pnumberDecks = getId('p_number_decks');
                const pdefaultConfig = getChecked('p_default_configuration');

                // Economy class specific fields
                const ecapacity = getId('e_capacity');
                const erowStarts = getId('e_row_starts');
                const erowEnd = getId('e_row_end');
                const eseatLetters1 = getId('e_seat_letters_1');
                const eseatLetters2 = getId('e_seat_letters_2');
                const eseatLetters3 = getId('e_seat_letters_3');
                const eemptyRows = getId('e_empty_rows');
                const eemptySeats = getId('e_empty_seats');
                const eextraSpace = getId('e_extra_seat');
                const eflexiConfig = getChecked('e_flexi_config');
                const enumberDecks = getId('e_number_decks');
                const edefaultConfig = getChecked('e_default_configuration');

                const payload = {
                    id: id,
                    name: name,
                    mvt_name: mvt_name,
                    hex_code: hex_code,
                    owner_operator_id: owner_operator_id,
                    airline_id: airline_id,
                    engine_id: engine_id,
                    type_select: type_select,
                    delivery_date: delivery_date,
                    description: description,
                    msn: msn,
                    status_select: status_select,
                    line_number: line_number,
                    first_flight: first_flight,
                    noise_category: noise_category,
                    cargo_compartments: cargo_compartments,
                    cargo_volume: cargo_volume,
                    hourly_fuel_consumption: hourly_fuel_consumption,
                    email_recipients: email_recipients,
                    stop_emails: stop_emails,

                    // Include First class specific fields
                    // Removed the undefined "first_class" variable
                    fcapacity: fcapacity,
                    frowStarts: frowStarts,
                    frowEnd: frowEnd,
                    fseatLetters: fseatLetters,
                    femptyRows: femptyRows,
                    femptySeats: femptySeats,
                    fextraSpace: fextraSpace,
                    fflexiConfig: fflexiConfig,
                    fnumberDecks: fnumberDecks,
                    fdefaultConfig: fdefaultConfig,

                    // Business class specific fields
                    bcapacity: bcapacity,
                    browStarts: browStarts,
                    browEnd: browEnd,
                    bseatLetters: [bseatLetters1, bseatLetters2, bseatLetters3],
                    bemptyRows: bemptyRows,
                    bemptySeats: bemptySeats,
                    bextraSpace: bextraSpace,
                    bflexiConfig: bflexiConfig,
                    bnumberDecks: bnumberDecks,
                    bdefaultConfig: bdefaultConfig,

                    // Premium economy class specific fields
                    pcapacity: pcapacity,
                    prowStarts: prowStarts,
                    prowEnd: prowEnd,
                    pseatLetters: [pseatLetters1, pseatLetters2, pseatLetters3],
                    pemptyRows: pemptyRows,
                    pemptySeats: pemptySeats,
                    pextraSpace: pextraSpace,
                    pflexiConfig: pflexiConfig,
                    pnumberDecks: pnumberDecks,
                    pdefaultConfig: pdefaultConfig,

                    // Economy class specific fields
                    ecapacity: ecapacity,
                    erowStarts: erowStarts,
                    erowEnd: erowEnd,
                    eseatLetters: [eseatLetters1, eseatLetters2, eseatLetters3],
                    eemptyRows: eemptyRows,
                    eemptySeats: eemptySeats,
                    eextraSpace: eextraSpace,
                    eflexiConfig: eflexiConfig,
                    enumberDecks: enumberDecks,
                    edefaultConfig: edefaultConfig
                };

                // For debugging
                console.log('Sending payload:', payload);

                const method = id ? 'PUT' : 'POST';

                $.ajax({
                    type: method,
                    url: '/aircraft_registration/' + (id ? 'update/' + id : 'add'),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: JSON.stringify(payload),
                    contentType: 'application/json',
                    success: function(response) {
                        if (response.success) {
                            $("#aircraftRegForm")[0].reset();
                            $('#airline_aircraft_id').val(null).trigger('change');
                            $('#aircraft_type').html('<option value="" selected disabled>Select Type</option>')
                                .trigger('change');
                            $('#kt_table_handling_aircraft_registration').DataTable().ajax.reload();
                            $('#addNewaircraftreg').modal('hide');
                            $('#flash-message-container').html(response.flasher);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error saving aircraft registration:', error);
                        // Show error message to user
                        alert('Error saving aircraft registration. Please check the form and try again.');
                    }
                });
            }
        </script>
    @endpush


</x-default-layout>
