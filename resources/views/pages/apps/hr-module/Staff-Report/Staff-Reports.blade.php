<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />

    @section('title')
        Staff Report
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

        #staffExportRosterTable th,
        #staffExportRosterTable td {
            width: auto !important;
            min-width: 100px;
        }

        .mt-1-3 {
            margin-top: 0.35rem
        }

        .card {
            --bs-card-box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, .1);
        }

        #staffExportRosterTable tr,
        #staffAllocationTable tr {
            background: white !important
        }

        .airline-option span {
            display: inline-block;
        }

        .airline-option span.airline-option-iata {
            width: 20px;
        }

        .airline-option span.airline-option-icao {
            width: 27px;
        }


        .airport-option span {
            display: inline-block;
        }

        .airport-option span.airport-option-iata {
            width: 30px;
        }

        .airport-option span.airport-option-icao {
            width: 35px;
        }

        .select2-container--bootstrap5 .select2-selection--multiple:not(.form-select-sm):not(.form-select-lg) .select2-search__field {
            margin-top: 3px;
        }

        @media (min-width: 992px) {
            .col-lg-2_5 {
                flex: 0 0 auto;
                width: 20%;
            }
        }

        div.dataTables_wrapper div.dataTables_length {
            padding-right: 1.25rem !important
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">Staff Report</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
        @can('Roster & Hours Reports')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" href="#Roster-&-Hours-Reports" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0 active">
                    Roster & Hours Reports
                </a>
            </li>
        @endcan

        @can('Expiry Reports')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="false" href="#Expiry-Reports" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0"
                    id="airline_info" tabindex="-1">
                    Expiry Report
                </a>
            </li>
        @endcan

        @can('Expiry Summary Report View')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="false" href="#Expiry-Summary-Report" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0"
                    id="airline_service" tabindex="-1">
                    Expiry Summary Report
                </a>
            </li>
        @endcan
    </ul>
    <div class="tab-content">
        @can('Roster & Hours Reports')
            <div class="tab-pane fade show active " id="Roster-&-Hours-Reports" role="tabpanel"
                aria-labelledby="flightsTab-tab">
                <div class="card my-2">
                    <form id="FilterReportForm">
                        <div class="card-body py-3 px-5">
                            <div class="row">
                                <h4 class="text-muted">Filter Criteria</h4>
                                <hr class="m-0">
                                <div class="col-lg-2_5 col-sm-6 mt-4">
                                    <label class="mb-0 ms-2">Airline</label>

                                    <select autocomplete="off" class="input rounded" name="airline_ids[]"
                                        data-close-on-select="false" data-placeholder="Select Options"
                                        data-allow-clear="true" id="airline_id" multiple="multiple">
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

                                <div class="col-lg-2_5 col-sm-6 mt-4 ps-10">
                                    <label class="mb-0 ms-2">Airport</label>
                                    <select class="input rounded h-25px" id="airport_id">
                                        <option value="" selected disabled>Select airports</option>
                                        @foreach ($airports as $airport)
                                            <option value="{{ $airport->id }}" data-iata="{{ $airport->iata_code }}"
                                                data-icao="{{ $airport->icao_code }}">
                                                {{ $airport->iata_code }}|{{ $airport->icao_code }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-2_5 col-sm-6 mt-4 ps-10">
                                    <label class="mb-0 ms-2">SLA</label>
                                    <select class="input rounded h-25px multiselect" id="sla_service_id"
                                        name="sla_service_id[]" multiple>

                                        @foreach ($services as $service)
                                            <option value="{{ $service->id }}">
                                                {{ $service->abbr }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-lg-2_5 col-sm-6 mt-4 ps-10">
                                    <label class="mb-0 ms-2">Department</label>
                                    {{-- <select class="input rounded h-25px" id="department_id" multiple>
                                    <option value="" selected disabled>Select Department</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}" data-name=" {{ $department->name }}">
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select> --}}
                                    <select class="input rounded h-25px" id="department_id" multiple="multiple"
                                        data-close-on-select="false" data-allow-clear="true"
                                        data-placeholder="Select Department">
                                        <option value="select-all">Select All</option>
                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}" data-name=" {{ $department->name }}">
                                                {{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-lg-2_5 col-sm-6 mt-4">
                                    <div>
                                        <label class=" fs-7 ms-3 mb-0 mt-1 ms-lg-9">Flight Number</label>
                                    </div>
                                    <div class="d-flex">
                                        <input class="form-check-input w-17px h-15px mt-1-3 me-2" id="flightcheckbox"
                                            type="radio">
                                        <select class="input rounded h-25px flight_multiselect" data-close-on-select="false"
                                            data-placeholder="Select Options" data-allow-clear="true" id="flight_id"
                                            name="flight_id[]" multiple>
                                            <option value="select-all" class="airline-option">Select all</option>

                                        </select>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-lg-2_5 col-sm-6 mt-4">
                                    <div>
                                        <label class=" fs-7 my-0 ms-2">Period</label>
                                    </div>
                                    <div class="d-flex">
                                        <select id="periodSelect" class="input rounded h-25px">
                                            <option value="" selected disabled>Select Period</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2_5 col-sm-6 mt-4">
                                    <div>
                                        <label class=" fs-7 my-0 ms-lg-9">Year</label>
                                    </div>
                                    <?php
                                    $currentYear = date('Y');
                                    ?>
                                    <div class="d-flex">
                                        <input type="radio" name="dateToggle"
                                            class="form-check-input w-17px h-15px mt-1-3" id="fromToRadioyear" checked>
                                        <select name="year" id="yearSelect" class="input rounded h-25px ms-2">
                                            <option value="" selected disabled>Select Year</option>
                                            @for ($year = $currentYear; $year >= $currentYear - 2; $year--)
                                                <option value="{{ $year }}">{{ $year }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2_5 col-sm-6 mt-4 ps-10">
                                    <div>
                                        <label class=" fs-7 my-0 ms-2">Month</label>
                                    </div>
                                    <div class="d-flex">
                                        <select name="month" id="monthSelect" class="input rounded h-25px ">
                                            <option value="" selected disabled>Select Month</option>
                                            <option value="1">January</option>
                                            <option value="2">February</option>
                                            <option value="3">March</option>
                                            <option value="4">April</option>
                                            <option value="5">May</option>
                                            <option value="6">June</option>
                                            <option value="7">July</option>
                                            <option value="8">August</option>
                                            <option value="9">September</option>
                                            <option value="10">October</option>
                                            <option value="11">November</option>
                                            <option value="12">December</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2_5 col-sm-6 mt-4">
                                    <div>
                                        <label class=" fs-7 my-0 ms-lg-9">From</label>
                                    </div>
                                    <div class="d-flex">
                                        {{-- <input class="form-check-input w-17px h-15px mt-1-3" id="from_checkbox"
                                        type="radio"> --}}
                                        <input type="radio" name="dateToggle"
                                            class="form-check-input w-17px h-15px mt-1-3" id="fromToRadio">
                                        <input class="datepicker  input  rounded h-25px ms-2" id="from_date">
                                    </div>
                                </div>
                                <div class="col-lg-2_5 col-sm-6 mt-4 ps-10">
                                    <label class="my-0 ms-2">To </label>
                                    <input class="datepicker input  rounded h-25px" id="to_date">
                                </div>
                            </div>
                        </div>
                        <div class="card-footer p-3">
                            <div class="d-flex justify-content-end">
                                <button type="button" id="resetButton"
                                    class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5">
                                    Reset
                                    <i class="fa-refresh  fa-solid"></i></button>
                                <button type="submit"
                                    class="submitButton generateBtn h-30px d-flex justify-content-between align-items-center w-95px ms-0">
                                    Search
                                    <i class="fa-search  fa-solid"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <ul class="nav nav-tabs nav-line-tabs mb-3 ps-5" role="tablist">
                    @can('Hours Report View')
                        <li class="nav-item-inner" role="presentation">
                            <a role="tab" aria-selected="true" href="#Hours-Report" data-bs-toggle="tab"
                                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent active">
                                Hours Report
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endcan

                    @can('Export Roster View')
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                                role="tab" aria-selected="false" href="#Export-Roster" data-bs-toggle="tab"
                                tabindex="-1">
                                Export Roster
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endcan

                    @can('Staff Allocation Report View')
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                                role="tab" aria-selected="false" href="#Staff-Allocation-Report" data-bs-toggle="tab"
                                tabindex="-1">
                                Staff Allocation Report
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endcan

                    @can('By Staff View')
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                                role="tab" aria-selected="false" href="#By-Staff" data-bs-toggle="tab" tabindex="-1">
                                By Staff
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endcan

                    @can('Office Duties View')
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                                role="tab" aria-selected="false" href="#Office-Duties" data-bs-toggle="tab"
                                tabindex="-1">
                                Office Duties
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endcan

                    @can('By Airline View')
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                                role="tab" aria-selected="false" href="#By-Airline" data-bs-toggle="tab"
                                tabindex="-1">
                                By Airline
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endcan

                    @can('By Flight View')
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                                role="tab" aria-selected="false" href="#By-Flight" data-bs-toggle="tab" tabindex="-1">
                                By Flight
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endcan

                    @can('By Flight Date View')
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                                role="tab" aria-selected="false" href="#By-Flight-Date" data-bs-toggle="tab"
                                tabindex="-1">
                                By Flight Date
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endcan

                </ul>
                <div class="tab-content">
                    {{-- Hours Report Tab --}}
                    @can('Hours Report View')
                        <div class="tab-pane fade show active" id="Hours-Report" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            <div class="row mt-4">
                                <div class="col-12 mt-1 m-t-1 pe-lg-3">
                                    <div class="d-flex justify-content-end exportBtns pe-5 s9">
                                        <button type="button" class="btn btn-primary btn-sm  w-95px"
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
                                                <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to
                                                    Clipboard</button>
                                            </div>
                                            <div class="menu-item px-3">
                                                <button class="menu-link px-3 tableExportBtns exportExcel">Export to
                                                    Excel</button>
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
                            <div class="data-table table-responsive  ">
                                <table id="rosterHoursReportTable"
                                    class="table dataTable tableStandard table-bordered border-dark mt-0 align-middle">
                                    <thead class="text-center h-20px">
                                        <tr>
                                            {{--                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">No</th> --}}
                                            <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Airline</th>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Flight Number</th>
                                            <th class="px-5 align-middle" rowspan="2">Sector</th>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Service Type</th>
                                            <th class="px-5 align-middle" rowspan="2">Type</th>
                                            <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Date Time</th>
                                            <th class="px-5 align-middle" rowspan="2">Type</th>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Date Time</th>
                                            <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Staff Number</th>
                                            <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">First Name</th>
                                            <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Last Name</th>
                                            <th class="px-5 align-middle" rowspan="2">Department</th>
                                            <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Base</th>
                                            <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Service</th>
                                            <th class="px-5 align-middle" nowrap="nowrap" colspan="2">Start Date Time</th>
                                            <th class="px-5 align-middle" nowrap="nowrap" colspan="2">Release Date Time
                                            </th>
                                            <th class="px-5 align-middle" nowrap="nowrap" colspan="2">Total Duration</th>
                                        </tr>
                                        <tr>
                                            <th>PLN</th>
                                            <th>ACT</th>
                                            <th>PLN</th>
                                            <th>ACT</th>
                                            <th>Planned</th>
                                            <th>Actual</th>
                                        </tr>
                                    </thead>
                                    <tbody>


                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endcan

                    {{-- End Hours Report Tab --}}

                    {{-- Export Roster Tab --}}
                    @can('Export Roster View')
                        <div class="tab-pane fade" id="Export-Roster" role="tabpanel" aria-labelledby="flightsTab-tab">
                            <div class="row mt-4">
                                <div class="col-12 mt-1 m-t-1 pe-lg-3">
                                    <div class="d-flex justify-content-end exportBtns pe-5 s9">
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
                            <div class="data-table table-responsive  ">
                                <table id="staffExportRosterTable"
                                    class="table tableStandard table-bordered border-dark mt-0 align-middle">
                                    <thead class="text-center h-20px">
                                        <tr>
                                            <th rowspan="2" class="px-5 align-middle text-nowrap">Flight Number
                                                (Sector)
                                            </th>
                                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">STD</th>
                                            <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">STA</th>
                                            @foreach ($services as $service)
                                                <th class="px-5" colspan="3">{{ $service->abbr }}</th>
                                            @endforeach

                                        </tr>
                                        <tr>
                                            @foreach ($services as $service)
                                                <th nowrap="nowrap" class="px-5">Staff</th>
                                                <th nowrap="nowrap" class="px-5">Start - PLN</th>
                                                <th class="px-5" nowrap="nowrap">End - PLN</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody id="exportRostter">

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endcan

                    {{-- End Export Roster Tab --}}

                    {{-- Staff Allocation Tab --}}
                    @can('Staff Allocation Report View')
                        <div class="tab-pane fade" id="Staff-Allocation-Report" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            <div class="row mt-4">
                                <div class="col-12 mt-1">
                                    <div class="d-flex justify-content-end exportBtns pe-5 s9">
                                        <button type="button" class="btn btn-primary btn-sm  w-95px"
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
                            <div class="data-table table-responsive  ">
                                <table class="table tableStandard table-bordered border-dark mt-0 align-middle"
                                    id="staffAllocationTable">
                                    <thead class="text-center">
                                        <tr>
                                            <th class="px-5 text-nowrap">Flight Number (Sector)</th>
                                            <th class="px-5" nowrap="nowrap">STD</th>
                                            <th nowrap="nowrap" class="px-5">STA</th>

                                            @foreach ($services as $service)
                                                <th class="px-5" nowrap="nowrap">{{ $service->abbr }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody id="allocation_report">

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endcan

                    {{-- End Staff Allocation Tab --}}

                    {{-- By Staff Tab --}}
                    @can('By Staff View')
                        <div class="tab-pane fade " id="By-Staff" role="tabpanel" aria-labelledby="flightsTab-tab">
                            <div class="row mt-4">
                                <div class="col-12 mt-1 m-t-1">
                                    <div class="d-flex justify-content-end exportBtns pe-5 s9">
                                        <button type="button" class="btn btn-primary btn-sm  w-95px"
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
                            <div class="data-table table-responsive  ">
                                <table id="byStaffTable"
                                    class="table tableStandard table-bordered border-dark mt-0 align-middle">
                                    <thead class="text-center h-20px">
                                        <tr>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">No</th>
                                            <th class="px-5 align-middle" rowspan="3" nowrap="nowrap">Staff No</th>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">First Name</th>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">Last Name</th>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">Department</th>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">Cost Crnter</th>
                                            <th class="px-5 align-middle" rowspan="3" nowrap="nowrap">Company</th>
                                            <th class="px-5 align-middle" rowspan="3">Base</th>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">P/F</th>
                                            <th class="px-5 align-middle" colspan="4" nowrap="nowrap">Office Duties</th>
                                            <th class="px-5 align-middle" colspan="4" nowrap="nowrap">Roster Hours</th>
                                            <th class="px-5 align-middle" rowspan="3" nowrap="nowrap">Office Breaks</th>
                                            <th class="px-5 align-middle" colspan="2" nowrap="nowrap">Total Hours</th>
                                        </tr>
                                        <tr>
                                            <th nowrap="nowrap" class="px-5" colspan="2">
                                                Planned Hours
                                            </th>
                                            <th nowrap="nowrap" class="px-5" colspan="2">
                                                Actual Hours
                                            </th>
                                            <th nowrap="nowrap" class="px-5" colspan="2">
                                                Planned Hours
                                            </th>
                                            <th nowrap="nowrap" class="px-5" colspan="2">
                                                Actual Hours
                                            </th>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">
                                                Planned
                                            </th>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">
                                                Actual
                                            </th>

                                        </tr>
                                        <tr>
                                            <th nowrap="nowrap" class="px-5">
                                                With Overlap
                                            </th>
                                            <th nowrap="nowrap" class="px-5">
                                                Without Overlap
                                            </th>
                                            <th nowrap="nowrap" class="px-5">
                                                With Overlap
                                            </th>
                                            <th nowrap="nowrap" class="px-5">
                                                Without Overlap
                                            </th>

                                            <th nowrap="nowrap" class="px-5">
                                                With Overlap
                                            </th>
                                            <th nowrap="nowrap" class="px-5">
                                                Without Overlap
                                            </th>
                                            <th nowrap="nowrap" class="px-5">
                                                With Overlap
                                            </th>
                                            <th nowrap="nowrap" class="px-5">
                                                Without Overlap
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>


                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endcan

                    @can('Office Duties View')
                        <div class="tab-pane fade " id="Office-Duties" role="tabpanel" aria-labelledby="flightsTab-tab">
                            <div class="row mt-4">
                                <div class="col-12 mt-1 m-t-1">
                                    <div class="d-flex justify-content-end exportBtns pe-5 s9">
                                        <button type="button" class="btn btn-primary btn-sm  w-95px"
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
                                                <button class="menu-link px-3 tableExportBtns copyToClipboard5">Copy to
                                                    Clipboard</button>
                                            </div>
                                            <div class="menu-item px-3">
                                                <button class="menu-link px-3 tableExportBtns exportExcel5">Export to
                                                    Excel</button>
                                            </div>
                                            <div class="menu-item px-3">
                                                <button class="menu-link px-3 tableExportBtns exportCsv5">Export to
                                                    CSV</button>
                                            </div>
                                            <div class="menu-item px-3">
                                                <button class="menu-link px-3 tableExportBtns exportPdf5">Export to
                                                    PDF</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="data-table table-responsive  ">
                                <table id="officeDutyTable"
                                    class="table tableStandard table-bordered border-dark mt-0 align-middle">
                                    <thead class="text-center h-20px">
                                        <tr>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">No</th>
                                            <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Staff No</th>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">First Name</th>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Last Name</th>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Department</th>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Cost Crnter</th>
                                            <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Company</th>
                                            <th class="px-5 align-middle" rowspan="2">Base</th>
                                            <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Duty</th>
                                            <th class="px-5 align-middle" nowrap="nowrap" colspan="2">Planned</th>
                                            <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">PLN-Duration</th>
                                            <th class="px-5 align-middle" nowrap="nowrap" colspan="2">Actual</th>
                                            <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">ACT-Duration</th>
                                            <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">RMKS</th>
                                            <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Created At</th>
                                        </tr>
                                        <tr>
                                            <th class="px-5 align-middle" nowrap="nowrap">From</th>
                                            <th class="px-5 align-middle" nowrap="nowrap">To</th>
                                            <th class="px-5 align-middle" nowrap="nowrap">From</th>
                                            <th class="px-5 align-middle" nowrap="nowrap">To</th>
                                        </tr>
                                    </thead>
                                    <tbody>


                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endcan


                    @can('By Airline View')
                        {{-- By Airline Tab --}}
                        <div class="tab-pane fade " id="By-Airline" role="tabpanel" aria-labelledby="flightsTab-tab">
                            <div class="row mt-4">
                                <div class="col-12 mt-1 m-t-1">
                                    <div class="d-flex justify-content-end exportBtns pe-5 s9">
                                        <button type="button" class="btn btn-primary btn-sm  w-95px"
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
                                                <button class="menu-link px-3 tableExportBtns copyToClipboard6">Copy to
                                                    Clipboard</button>
                                            </div>
                                            <div class="menu-item px-3">
                                                <button class="menu-link px-3 tableExportBtns exportExcel6">Export to
                                                    Excel</button>
                                            </div>
                                            <div class="menu-item px-3">
                                                <button class="menu-link px-3 tableExportBtns exportCsv6">Export to
                                                    CSV</button>
                                            </div>
                                            <div class="menu-item px-3">
                                                <button class="menu-link px-3 tableExportBtns exportPdf6">Export to
                                                    PDF</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="data-table table-responsive  ">
                                <table id="airlineDataTable"
                                    class="table tableStandard table-bordered border-dark mt-0 align-middle">
                                    <thead class="text-center">
                                        <tr>
                                            <th nowrap="nowrap" class="px-5 align-middle w-1">No</th>
                                            <th class="px-5 align-middle" nowrap="nowrap">Logo</th>
                                            <th class="px-5 align-middle" nowrap="nowrap">IATA</th>
                                            <th class="px-5 align-middle" nowrap="nowrap">ICAO</th>
                                            {{--                                    <th nowrap="nowrap" class="px-5 align-middle">Airline</th> --}}
                                            <th nowrap="nowrap" class="px-5 align-middle">Planned Hours</th>
                                            <th nowrap="nowrap" class="px-5 align-middle">Actual Hours</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endcan


                    @can('By Flight View')
                        {{-- By Flight Tab --}}
                        <div class="tab-pane fade " id="By-Flight" role="tabpanel" aria-labelledby="flightsTab-tab">
                            <div class="row mt-4">
                                <div class="col-12 mt-1 m-t-1">
                                    <div class="d-flex justify-content-end exportBtns pe-5 s9">
                                        <button type="button" class="btn btn-primary btn-sm  w-95px"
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
                                                <button class="menu-link px-3 tableExportBtns copyToClipboard7">Copy to
                                                    Clipboard</button>
                                            </div>
                                            <div class="menu-item px-3">
                                                <button class="menu-link px-3 tableExportBtns exportExcel7">Export to
                                                    Excel</button>
                                            </div>
                                            <div class="menu-item px-3">
                                                <button class="menu-link px-3 tableExportBtns exportCsv7">Export to
                                                    CSV</button>
                                            </div>
                                            <div class="menu-item px-3">
                                                <button class="menu-link px-3 tableExportBtns exportPdf7">Export to
                                                    PDF</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="data-table table-responsive  ">
                                <table id="flightDataTable"
                                    class="table tableStandard table-bordered border-dark mt-0 align-middle">
                                    <thead class="text-center">
                                        <tr>
                                            <th nowrap="nowrap" class="px-5 align-middle w-1">No</th>
                                            <th class="px-5 align-middle" nowrap="nowrap">Flight</th>
                                            <th nowrap="nowrap" class="px-5 align-middle">Planned Hours</th>
                                            <th nowrap="nowrap" class="px-5 align-middle">Actual Hours</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endcan


                    @can('By Flight Date View')
                        {{-- By Flight Date Tab --}}
                        <div class="tab-pane fade " id="By-Flight-Date" role="tabpanel" aria-labelledby="flightsTab-tab">
                            <div class="row mt-4">
                                <div class="col-12 mt-1 m-t-1">
                                    <div class="d-flex justify-content-end exportBtns pe-5 s9">
                                        <button type="button" class="btn btn-primary btn-sm  w-95px"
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
                                                <button class="menu-link px-3 tableExportBtns copyToClipboard7">Copy to
                                                    Clipboard</button>
                                            </div>
                                            <div class="menu-item px-3">
                                                <button class="menu-link px-3 tableExportBtns exportExcel7">Export to
                                                    Excel</button>
                                            </div>
                                            <div class="menu-item px-3">
                                                <button class="menu-link px-3 tableExportBtns exportCsv7">Export to
                                                    CSV</button>
                                            </div>
                                            <div class="menu-item px-3">
                                                <button class="menu-link px-3 tableExportBtns exportPdf7">Export to
                                                    PDF</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="data-table table-responsive  ">
                                <table id="byFlightDateTable"
                                    class="table tableStandard table-bordered border-dark mt-0 align-middle">
                                    <thead class="text-center">
                                        <tr>
                                            <th nowrap="nowrap" class="px-5 align-middle w-1">No</th>
                                            <th class="px-5 align-middle" nowrap="nowrap">Flight Number</th>
                                            <th class="px-5 align-middle" nowrap="nowrap">SVC Type</th>
                                            <th nowrap="nowrap" class="px-5 align-middle">STA</th>
                                            <th nowrap="nowrap" class="px-5 align-middle">STD</th>
                                            <th class="px-5 align-middle" nowrap="nowrap">ATA</th>
                                            <th class="px-5 align-middle" nowrap="nowrap">ATD</th>
                                            <th nowrap="nowrap" class="px-5 align-middle">Planned Hours</th>
                                            <th nowrap="nowrap" class="px-5 align-middle">Actual Hours</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endcan

                    {{-- End By Flight Date Tab --}}


                </div>
            </div>
        @endcan

        @can('Expiry Reports')
            <div class="tab-pane fade" id="Expiry-Reports" role="tabpanel" aria-labelledby="flightsTab-tab">
                @include('pages.apps.hr-module.Staff-Report.expiry-reports')
            </div>
        @endcan

        @can('Expiry Summary Report View')
            <div class="tab-pane fade" id="Expiry-Summary-Report" role="tabpanel" aria-labelledby="flightsTab-tab">
                @include('pages.apps.hr-module.Staff-Report.expiry_summary_reports')
            </div>
        @endcan

    </div>
    {{--    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script> --}}
    {{--    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script> --}}

    @push('scripts')
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const yearSelect = document.getElementById("yearSelect");
                const monthSelect = document.getElementById("monthSelect");
                const periodSelect = document.getElementById("periodSelect");
                const fromToRadio = document.getElementById("fromToRadio");
                const fromDate = document.getElementById("from_date");
                const toDate = document.getElementById("to_date");
                const fromToRadioyear = document.getElementById("fromToRadioyear");

                fromToRadioyear.addEventListener("change", function() {
                    if (fromToRadioyear.checked) {
                        console.log("radioyear");
                        fromToRadio.checked = false;
                        yearSelect.disabled = false;

                        // Disable From/To fields
                        fromDate.disabled = true;
                        toDate.disabled = true;
                        $('#from_date').val('');
                        $('#to_date').val('');

                        monthSelect.disabled = false;
                        periodSelect.disabled = false;
                    } else {
                        console.log("dateyear");

                        fromDate.disabled = false;
                        toDate.disabled = false;
                    }
                });
                fromToRadio.addEventListener("change", function() {
                    if (fromToRadio.checked) {

                        yearSelect.value = "";
                        yearSelect.disabled = true;


                        monthSelect.disabled = true;
                        periodSelect.disabled = true;
                        $('#monthSelect').val('');
                        $('#periodSelect').val('');

                        fromDate.disabled = false;
                        toDate.disabled = false;
                    } else {
                        $('#from_date').val('');
                        $('#to_date').val('');
                        monthSelect.disabled = false;
                        periodSelect.disabled = false;
                    }
                });
            });
            document.addEventListener("DOMContentLoaded", function() {
                const monthSelect = document.getElementById('monthSelect');
                const yearSelect = document.getElementById('yearSelect');
                const periodSelect = document.getElementById('periodSelect');

                const currentDate = new Date();
                const currentYear = currentDate.getFullYear();
                const currentMonth = currentDate.getMonth() + 1;
                const currentDay = currentDate.getDate();

                yearSelect.value = currentYear;
                monthSelect.value = currentMonth;

                function updatePeriodOptions(selectedYear, selectedMonth) {
                    periodSelect.innerHTML = '<option value="" selected disabled>Select Period</option>';

                    const daysInMonth = new Date(selectedYear, selectedMonth, 0).getDate();

                    const monthlyOption = document.createElement('option');
                    monthlyOption.value = `monthly-${selectedYear}-${selectedMonth}`;
                    monthlyOption.textContent = 'Monthly';
                    periodSelect.appendChild(monthlyOption);

                    const biMonthly1Option = document.createElement('option');
                    biMonthly1Option.value = `bi-monthly-1-15-${selectedYear}-${selectedMonth}`;
                    biMonthly1Option.textContent = 'Bi-Monthly 1-15';
                    periodSelect.appendChild(biMonthly1Option);

                    const biMonthly2Option = document.createElement('option');
                    biMonthly2Option.value = `bi-monthly-16-${daysInMonth}-${selectedYear}-${selectedMonth}`;
                    biMonthly2Option.textContent = `Bi-Monthly 16-${daysInMonth}`;
                    periodSelect.appendChild(biMonthly2Option);

                    if (selectedYear === currentYear && selectedMonth === currentMonth) {
                        if (currentDay <= 15) {
                            biMonthly1Option.selected = true;
                        } else {
                            biMonthly2Option.selected = true;
                        }
                    }
                }


                yearSelect.addEventListener('change', function() {
                    const selectedYear = parseInt(this.value) || currentYear;
                    const selectedMonth = parseInt(monthSelect.value) || currentMonth;
                    updatePeriodOptions(selectedYear, selectedMonth);
                });

                monthSelect.addEventListener('change', function() {
                    const selectedMonth = parseInt(this.value) || currentMonth;
                    const selectedYear = parseInt(yearSelect.value) || currentYear;
                    updatePeriodOptions(selectedYear, selectedMonth);
                });

                updatePeriodOptions(currentYear, currentMonth);
            });



            $(document).ready(function() {
                $('#airport_id').select2({
                    minimumResultsForSearch: Infinity, // Hides the search box
                    maximumSelectionLength: 2,
                    placeholder: 'Select Airport',

                    dropdownAutoWidth: true,
                    templateResult: formatOption, // Customize option appearance
                    templateSelection: formatSelection // Customize selected item
                });
                // Format options with minimized spacing
                function formatOption(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');


                    return $(
                        `<div style="display: grid; grid-template-columns: 30px 5px 30px 5px 2fr; gap: 4px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${icao}</span>

                </div>`
                    );
                }
                // Format the selected option
                function formatSelection(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');


                    return `${iata} | ${icao}`;
                }

                MultiSelect2('#department_id');

                function MultiSelect2(element) {
                    $(element).select2({
                        dropdownAutoWidth: true,
                        closeOnSelect: false,
                        templateSelection: function(data) {
                            if (data.id === 'select-all') return data.text; // don't show × for select-all
                            return data.text;
                        }
                    });

                    $(element).on('select2:select', function(e) {
                        const selectedValue = e.params.data.id;
                        const $select = $(this);

                        if (selectedValue === "select-all") {
                            $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                                true);
                            $select.trigger('change');
                            $select.select2("close");
                        }
                    });

                    $(element).on('change', function() {
                        const $select = $(this);
                        const allOptions = $select.find('option:not([value="select-all"])');
                        const selectedOptions = $select.find('option:not([value="select-all"]):selected')
                            .length;
                        const allSelected = selectedOptions === allOptions.length;

                        if (allSelected) {
                            $select.find('option[value="select-all"]').prop('selected', true).text(
                                "Select All");
                        } else {
                            $select.find('option[value="select-all"]').prop('selected', false).text(
                                "Select All");
                        }

                        const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);
                        if (anyOptionUnselected) {
                            $select.find('option[value="select-all"]').prop('selected', false).text(
                                "Select All");
                        }

                        // Show count like "3 selected"
                        if (selectedOptions > 0) {
                            $select.next('span.select2').find('ul').html(
                                `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                            );
                        } else {
                            $select.next('span.select2').find('ul').html('');
                        }
                    });
                }

                $('#department_id').on('change', function() {
                    $(this).select2("close");
                });

                $('#flight_id').select2({
                    placeholder: 'Select Flight',
                    dropdownAutoWidth: true,
                });
                $('#flight_id').on('change', function() {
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
                $('#flight_id').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {
                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });
                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true, // Enable search
                    selectAll: true // Enable "Select All" option
                });
                //
                $('#airline_id').select2({

                    dropdownAutoWidth: true,
                    templateResult: formatAirlineOption,
                    templateSelection: formatAirlineOption,
                    //closeOnSelect: false // Allow multiple selections without closing the dropdown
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

                // $('#airport_id').select2({
                //     placeholder: "Select Airport",
                // });


                $('#month').select2({
                    placeholder: "Select Month",
                });

                $(document).on("change", "#airline_id", function() {
                    var airline_ids = $(this).val();
                    var request;
                    var requestData = {
                        type: "GET",
                        dataType: "JSON",
                        url: baseUrl + "/get-flights-by-airline",
                        data: {
                            "airline_ids": airline_ids
                        }
                    };

                    request = $.ajax(requestData);
                    request.done(function(response) {
                        if (response && response.length) {
                            $('#flight_id').empty();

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

                                $('#flight_id').append(option);
                            });

                            // $('#flight_id').multiselect('reload');
                        }
                    });
                    request.fail(function(jqXHR, textStatus) {
                        console.log(textStatus);
                    });
                });

            });
        </script>
    @endpush

</x-default-layout>


<script>
    $(document).ready(function() {



        // Reset button click handler
        $('#resetButton').on('click', function() {
            // Clear all form fields
            // Reset Select2 or multiselect fields

            $('.multiselect').each(function() {
                $(this).multiselect('reset'); // Reset the multiselect using its API
            });
            $('#airport_id').val(null).trigger('change');
            $('#airline_id').val(null).trigger('change');
            $('#department_id').val(null).trigger('change');
            $('#monthSelect').val(null).trigger('change');
            $('#flight_id').val(null).trigger('change');

            // Reset the stored form data for all tabs
            $('a[data-bs-toggle="tab"]').each(function() {
                $(this).removeData('form-data');
            });
            // Clear datepickers
            $('#from_date, #to_date').val('');

            // Uncheck checkboxes
            $('#flightcheckbox, #fromToRadioyear, #fromToRadio').prop('checked', false);

            // Clear period dropdown
            $('#periodSelect').val(null).trigger('change');
            $('#yearSelect').val(null).trigger('change');

        });

        // Submit the form on button click
        $('#FilterReportForm').on('submit', function(e) {
            e.preventDefault();
            $('a[data-bs-toggle="tab"]').each(function() {
                $(this).removeData('form-data');
            });
            // Collect form data with conditional checks for checkboxes
            var formData = {
                airline_id: $('#airline_id').val(),
                airport_id: $('#airport_id').val(),
                sla_service_id: $('#sla_service_id').val(),
                department_id: $('#department_id').val(),
                flight_id: $('#flightcheckbox').is(':checked') ? $('#flight_id').val() : null,
                from_date: $('#fromToRadio').is(':checked') ? $('#from_date').val() : null,
                to_date: $('#fromToRadio').is(':checked') ? $('#to_date').val() : null,
                year: $('#fromToRadioyear').is(':checked') ? $('#yearSelect').val() : null,
                month: $('#fromToRadioyear').is(':checked') ? $('#monthSelect').val() : null,
                period: $('#fromToRadioyear').is(':checked') ? $('#periodSelect').val() : null
            };

            // Define async function to handle loading all reports
            async function loadReports() {
                try {
                    // Run all report loading functions in parallel
                    await Promise.all([
                        loadHoursReport(formData),
                        loadExportReport(formData),
                        loadStaffAllocationReport(formData),
                        loadByStaffReport(formData),
                        loadOfficeDutiesReport(formData),
                        loadAirlineReport(formData),
                        loadFlightReport(formData),
                        loadFlightDateReport(formData)
                    ]);
                } catch (error) {
                    console.error("Error loading reports:", error);
                }
            }

            // Call loadReports to fetch data for all tabs
            loadReports();
        });


        $('.tab-selector').click(function() {
            let tab = $(this).data('tab');
            let formData = {
                /* gather relevant data here as done above */
            };

            switch (tab) {
                case 'hoursReport':
                    loadHoursReport(formData);
                    break;
                case 'exportReport':
                    loadExportReport(formData);
                    break;
                case 'staffAllocation':
                    loadStaffAllocationReport(formData);
                    break;
                case 'byStaffReport':
                    loadByStaffReport(formData);
                    break;
                case 'officeDutiesReport':
                    loadOfficeDutiesReport(formData);
                    break;
                case 'airlineReport':
                    loadAirlineReport(formData);
                    break;
                case 'flightReport':
                    loadFlightReport(formData);
                    break;
                case 'flightDateReport':
                    loadFlightDateReport(formData);
                    break;
                default:
                    console.log("Invalid tab selected");
                    break;
            }
        });


        // Load Roster Hours Report
        function loadHoursReport(formData) {

            // Destroy existing DataTable instance if it exists (this ensures the new data is loaded fresh)
            if ($.fn.DataTable.isDataTable('#rosterHoursReportTable')) {
                $('#rosterHoursReportTable').DataTable().destroy();
            }

            // Initialize the DataTable with the new form data
            var hoursTable = $('#rosterHoursReportTable').DataTable({
                serverSide: false,
                processing: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#rosterHoursReportTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 2
                },
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Hours-Report",
                        filename: 'Hours-Report_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Hours-Report"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Hours-Report",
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
                ajax: {
                    url: '/get-roster-hours-report',
                    type: 'GET',
                    data: formData,
                },

                // Columns configuration (assuming your response data matches these fields)
                columns: [
                    // { data: 'no', name: 'no' },

                    {
                        data: 'airline_logo', // Specify the data source
                        name: 'airline_logo', // Name it accordingly
                        render: function(data, type, row) {
                            return '<a target="_blank" href="' +
                                '{{ url('/admin/airlines/list') }}/' + row.airline_id + '">' +
                                '<img src="' + data + '" class="mw-80px" alt="Airline Logo">' +
                                '</a>';

                        }
                    },
                    {
                        data: 'flight_number',
                        name: 'flight_number'
                    },
                    {
                        data: 'sector',
                        name: 'sector'
                    },
                    {
                        data: 'service_type',
                        name: 'service_type'
                    },
                    {
                        data: 'std_type',
                        name: 'std_type'
                    },
                    {
                        data: 'std_date_time',
                        name: 'std_date_time'
                    },
                    {
                        data: 'atd_type',
                        name: 'atd_type'
                    },
                    {
                        data: 'atd_date_time',
                        name: 'atd_date_time'
                    },
                    {
                        data: 'staff_number',
                        name: 'staff_number'
                    },
                    {
                        data: 'first_name',
                        name: 'first_name'

                    },
                    {
                        data: 'last_name',
                        name: 'last_name'
                    },
                    {
                        data: 'position',
                        name: 'position'
                    },
                    {
                        data: 'base',
                        name: 'base'
                    },
                    {
                        data: 'service',
                        name: 'service'
                    },
                    {
                        data: 'start_date_time',
                        name: 'start_date_time'
                    },
                    {
                        data: 'actual_start_date_time',
                        name: 'actual_start_date_time'
                    },
                    {
                        data: 'release_date_time',
                        name: 'release_date_time'
                    },
                    {
                        data: 'actual_release_date_time',
                        name: 'actual_release_date_time'
                    },
                    {
                        data: 'total_hours',
                        name: 'total_hours'
                    },
                    {
                        data: 'total_actual_hours',
                        name: 'total_actual_hours'
                    },

                ],

            });
            // Export to CSV
            $('.exportCsv').on('click', function() {
                hoursTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel').on('click', function() {
                hoursTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf').on('click', function() {
                hoursTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard').on('click', function() {
                hoursTable.button('.buttons-copy').trigger();
            });
        }

        // Export Roster Report
        // $(document).on('shown.bs.tab', 'a[data-bs-toggle="tab"]', function(e) {
        //     var target = $(e.target).attr('href');
        //     var formData = {
        //         airline_id: $('#airline_id').val(),
        //         airport_id: $('#airport_id').val(),
        //         sla_service_id: $('#sla_service_id').val(),
        //         department_id: $('#department_id').val(),
        //         flight_id: $('#flightcheckbox').is(':checked') ? $('#flight_id').val() : null,
        //         from_date: $('#from_checkbox').is(':checked') ? $('#from_date').val() : null,
        //         to_date: $('#from_checkbox').is(':checked') ? $('#to_date').val() : null,
        //         year: $('#year_checkbox').is(':checked') ? $('#year').val() : null,
        //         month: $('#month_checkbox').is(':checked') ? $('#month').val() : null,
        //         period: $('#period_checkbox').is(':checked') ? $('#period').val() : null
        //     };
        //     if (target === '#Export-Roster') {
        //         console.log("Export-Roster tab shown");
        //         loadExportReport(formData);
        //     }
        //     if(target === '#Staff-Allocation-Report') {
        //         console.log("Staff-Allocation tab shown");
        //         loadStaffAllocationReport(formData);
        //     }
        // });
        $(document).on('shown.bs.tab', 'a[data-bs-toggle="tab"]', function(e) {
            var target = $(e.target).attr('href');
            var tabLink = $(e.target);

            // Get current form data
            var currentFormData = {
                airline_id: $('#airline_id').val(),
                airport_id: $('#airport_id').val(),
                sla_service_id: $('#sla_service_id').val(),
                department_id: $('#department_id').val(),
                flight_id: $('#flightcheckbox').is(':checked') ? $('#flight_id').val() : null,
                from_date: $('#fromToRadio').is(':checked') ? $('#from_date').val() : null,
                to_date: $('#fromToRadio').is(':checked') ? $('#to_date').val() : null,
                year: $('#fromToRadioyear').is(':checked') ? $('#yearSelect').val() : null,
                month: $('#fromToRadioyear').is(':checked') ? $('#monthSelect').val() : null,
                period: $('#fromToRadioyear').is(':checked') ? $('#periodSelect').val() : null
            };

            var previousFormData = tabLink.data('form-data');

            if (!previousFormData || JSON.stringify(previousFormData) !== JSON.stringify(
                    currentFormData)) {
                if (target === '#Hours-Report') {
                    loadHoursReport(currentFormData);
                }
                if (target === '#Export-Roster') {
                    loadExportReport(currentFormData);
                }
                if (target === '#Staff-Allocation-Report') {
                    loadStaffAllocationReport(currentFormData);
                }
                if (target === '#By-Staff') {
                    loadByStaffReport(currentFormData);
                }
                if (target === '#Office-Duties') {
                    loadOfficeDutiesReport(currentFormData);
                }
                if (target === '#By-Airline') {
                    loadAirlineReport(currentFormData);
                }
                if (target === '#By-Flight') {
                    loadFlightReport(currentFormData);
                }
                if (target === '#By-Flight-Date') {
                    loadFlightDateReport(currentFormData);
                }
                tabLink.data('form-data', currentFormData);
            } else {
                console.log("Tab already loaded and form data unchanged:", target);
            }
        });

        function loadExportReport(formData) {
            // $('a[href="#Export-Roster"]').on('shown.bs.tab', function () {

            // Destroy existing DataTable instance if it exists (this ensures the new data is loaded fresh)
            if ($.fn.DataTable.isDataTable('#staffExportRosterTable')) {
                $('#staffExportRosterTable').DataTable().destroy();
            }

            // Initialize DataTable if it hasn't been initialized already
            var staffExportTable = $('#staffExportRosterTable').DataTable({
                serverSide: false,
                processing: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#staffExportRosterTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Export-Roters",
                        filename: 'Export-Roters_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Export-Roters"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Export-Roters",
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
                scrollX: true,
                fixedColumns: {
                    leftColumns: 3
                },
                ajax: {
                    url: '/export-report',
                    type: 'GET',
                    data: formData,
                    dataSrc: '',
                    error: function(xhr, status, error) {
                        console.error('Error fetching staff export data:', error);
                    }
                },
                columns: [{
                        "data": "flight_number"
                    },
                    {
                        "data": "std"
                    },
                    {
                        "data": "sta"
                    },
                    @foreach ($services as $service)
                        {
                            "data": "{{ $service->abbr }}_staff"
                        }, {
                            "data": "{{ $service->abbr }}_time_in"
                        }, {
                            "data": "{{ $service->abbr }}_time_out"
                        },
                    @endforeach
                ],
                columnDefs: [{
                    targets: '_all',
                    className: 'align-middle',
                    createdCell: function(td, cellData, rowData, row, col) {
                        td.style.setProperty('border', '1px solid #dddd', 'important');
                    }
                }],
                drawCallback: function(settings) {
                    // Adjust column widths after table is drawn
                    this.api().columns.adjust();
                }
            });
            // Export to CSV
            $('.exportCsv2').on('click', function() {
                staffExportTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel2').on('click', function() {
                staffExportTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf2').on('click', function() {
                staffExportTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard2').on('click', function() {
                staffExportTable.button('.buttons-copy').trigger();
            });
        }

        console.log("DataTable initialized:", $.fn.DataTable.isDataTable(
            '#staffExportRosterTable')); // Should log `true`
        // Staff Allocation Report
        function loadStaffAllocationReport(formData) {
            // $('a[href="#Staff-Allocation-Report"]').on('shown.bs.tab', function () {
            // Check if DataTable is already initialized
            // Destroy existing DataTable instance if it exists (this ensures the new data is loaded fresh)
            if ($.fn.DataTable.isDataTable('#staffAllocationTable')) {
                $('#staffAllocationTable').DataTable().destroy();
            }

            var staffAllocationTable = $('#staffAllocationTable').DataTable({
                serverSide: false,
                processing: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#staffAllocationTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 3
                },
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Staff-Allocation",
                        filename: 'Staff-Allocation_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Staff-Allocation"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Staff-Allocation",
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
                ajax: {
                    url: '/staff-allocation-report',
                    type: 'GET',
                    data: formData,
                    dataSrc: '',
                    error: function(xhr, status, error) {
                        console.error('Error fetching staff allocation data:', error);
                    }
                },
                columns: [{
                        "data": "flight_number"
                    },
                    {
                        "data": "std"
                    },
                    {
                        "data": "sta"
                    },
                    @foreach ($services as $service)
                        {
                            "data": "{{ $service->abbr }}"
                        },
                    @endforeach
                ],
                columnDefs: [{
                    targets: '_all',
                    className: 'align-middle',
                    createdCell: function(td, cellData, rowData, row, col) {
                        td.style.setProperty('border', '1px solid #dddd',
                            'important'); // Apply border with !important
                    }
                }]
            });
            // Export to CSV
            $('.exportCsv3').on('click', function() {
                staffAllocationTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel3').on('click', function() {
                staffAllocationTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf3').on('click', function() {
                staffAllocationTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard3').on('click', function() {
                staffAllocationTable.button('.buttons-copy').trigger();
            });

        }


        // By Staff Report
        function loadByStaffReport(formData) {
            // $('a[href="#By-Staff"]').on('shown.bs.tab', function () {

            if ($.fn.DataTable.isDataTable('#byStaffTable')) {
                $('#byStaffTable').DataTable().destroy(); // Destroy previous instance if it exists
            }

            var byStafftable = $('#byStaffTable').DataTable({
                processing: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 4
                },
                initComplete: function() {
                    const $tableWrapper = $('#byStaffTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "By-Staff",
                        filename: 'By-Staff_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "By-Staff"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "By-Staff",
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
                ajax: {
                    url: '/get-staff-data',
                    type: 'GET',
                    data: formData,

                    error: function(xhr, status, error) {
                        console.error('Error fetching staff data:', error);
                    }
                },
                "columns": [{
                        "data": "no"
                    },
                    {
                        "data": "staff_no"
                    },
                    {
                        "data": "first_name"
                    },
                    {
                        "data": "last_name"
                    },
                    {
                        "data": "position"
                    },
                    {
                        "data": "cost_center"
                    },
                    {
                        "data": "company"
                    },
                    {
                        "data": "base"
                    },
                    {
                        "data": "pf"
                    },
                    {
                        "data": "planned_hours_with_overlap"
                    },
                    {
                        "data": "planned_hours_without_overlap"
                    },
                    {
                        "data": "actual_hours_with_overlap"
                    },
                    {
                        "data": "actual_hours_without_overlap"
                    },
                    {
                        "data": "roster_hours_planned_with_overlap"
                    },
                    {
                        "data": "roster_hours_planned_without_overlap"
                    },
                    {
                        "data": "roster_hours_actual_with_overlap"
                    },
                    {
                        "data": "roster_hours_actual_without_overlap"
                    },
                    {
                        "data": "office_breaks"
                    },
                    {
                        "data": "total_hours"
                    },
                    {
                        "data": "total_office_hours"
                    }

                ],
                drawCallback: function(settings) {
                    var table = this.api();
                    table.column(0, {
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }
            });
            // Export to CSV
            $('.exportCsv4').on('click', function() {
                byStafftable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel4').on('click', function() {
                byStafftable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf4').on('click', function() {
                byStafftable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard4').on('click', function() {
                byStafftable.button('.buttons-copy').trigger();
            });
        }

        // By Office Duty Report
        function loadOfficeDutiesReport(formData) {
            // $('a[href="#Office-Duties"]').on('shown.bs.tab', function () {

            if ($.fn.DataTable.isDataTable('#officeDutyTable')) {
                $('#officeDutyTable').DataTable()
                    .destroy(); // Destroy previous instance if it exists
            }

            var officeDutyTable = $('#officeDutyTable').DataTable({
                processing: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#officeDutyTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 4
                },
                ajax: {
                    url: '/get-office-duty-data',
                    type: 'GET',
                    data: formData,
                    dataType: 'json',
                    error: function(xhr, status, error) {
                        console.error('Error fetching office duty data:', error);
                    }
                },
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Office-Duties",
                        filename: 'Office-Duties_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Office-Duties"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Office-Duties",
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
                columns: [{
                        data: 'no',
                        title: 'No'
                    },
                    {
                        data: 'staff_no',
                        title: 'Staff No'
                    },
                    {
                        data: 'first_name',
                        title: 'First Name'
                    },
                    {
                        data: 'last_name',
                        title: 'Last Name'
                    },
                    {
                        data: 'position',
                        title: 'Position'
                    },
                    {
                        data: 'cost_center',
                        title: 'Cost Center'
                    },
                    {
                        data: 'company',
                        title: 'Company'
                    },
                    {
                        data: 'base',
                        title: 'Base'
                    },
                    {
                        data: 'duty',
                        title: 'Duty'
                    },
                    {
                        data: 'planned_from',
                        title: 'Planned From'
                    },
                    {
                        data: 'planned_to',
                        title: 'Planned To'
                    },
                    {
                        data: 'planned_duration',
                        title: 'PLN-Duration'
                    },
                    {
                        data: 'actual_from',
                        title: 'Actual From'
                    },
                    {
                        data: 'actual_to',
                        title: 'Actual To'
                    },
                    {
                        data: 'actual_duration',
                        title: 'ACT-Duration'
                    },
                    {
                        data: 'remarks',
                        title: 'Remarks'
                    },
                    {
                        data: 'created_at',
                        title: 'Created At'
                    }
                ],
                drawCallback: function(settings) {
                    var table = this.api();
                    table.column(0, {
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }
            });
            // Export to CSV
            $('.exportCsv5').on('click', function() {
                officeDutyTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel5').on('click', function() {
                officeDutyTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf5').on('click', function() {
                officeDutyTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard5').on('click', function() {
                officeDutyTable.button('.buttons-copy').trigger();
            });

        }

        // By Airline Report

        function loadAirlineReport(formData) {
            // $('a[href="#By-Airline"]').on('shown.bs.tab', function () {

            if ($.fn.DataTable.isDataTable('#airlineDataTable')) {
                $('#airlineDataTable').DataTable()
                    .destroy(); // Destroy previous instance if it exists
            }

            var airlineTable = $('#airlineDataTable').DataTable({
                serverSide: false,
                processing: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#airlineDataTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                fixedHeader: true,
                ajax: {
                    url: '/get-airline-data',
                    type: 'GET',
                    data: formData,
                    dataType: 'json',
                    error: function(xhr, status, error) {
                        console.error('Error fetching airline data:', error);
                    }
                },
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "By-Airline",
                        filename: 'By-Airline_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "By-Airline"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "By-Airline",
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
                columns: [

                    {
                        title: "No",
                        data: null,
                        render: function(data, type, row, meta) {
                            return meta.row + 1; // Auto-incremented index
                        }
                    },
                    {
                        data: 'logo',
                        class: 'text-start',
                        title: 'Logo',
                        render: function(data, type, row) {

                            {{-- return '<a target="_blank" href="' + --}}
                            {{--    '{{ url('/admin/airlines/list') }}/' + row.airline_id + '">' + --}}
                            {{--    '<img src="' + data + '" class="mw-80px" alt="Airline Logo">' + --}}
                            {{--    '</a>'; --}}
                            return '<a target="_blank" href="/admin/airlines/list/' + row
                                .airline_id + '">' +
                                '<img src="' + data + '" class="mw-80px" alt="Airline Logo" ' +
                                'data-bs-toggle="tooltip" title="' + row.airline + '">' +
                                '</a>';
                        }
                    },
                    // {
                    //     data: 'airline',
                    //     class: 'text-start',
                    //     title: 'Airline'
                    // },
                    {
                        data: 'iata',
                        class: 'text-start',
                        title: 'IATA'
                    },
                    {
                        data: 'icao',
                        class: 'text-start',
                        title: 'ICAO'
                    },
                    {
                        data: 'planned_hours',
                        class: 'text-center',
                        title: 'Planned Hours'
                    },
                    {
                        data: 'actual_hours',
                        class: 'text-center',
                        title: 'Actual Hours'
                    }
                ],
                drawCallback: function(settings) {
                    var table = this.api();
                    table.column(0, {
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }
            });
            // Export to CSV
            $('.exportCsv6').on('click', function() {
                airlineTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel6').on('click', function() {
                airlineTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf6').on('click', function() {
                airlineTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard6').on('click', function() {
                airlineTable.button('.buttons-copy').trigger();
            });

        }

        // $('#airlineDataTable').on('draw.dt', function() {
        //     var tooltipTriggerList = [].slice.call(document.querySelectorAll(
        //         '[data-bs-toggle="tooltip"]'));
        //     tooltipTriggerList.map(function(tooltipTriggerEl) {
        //         return new bootstrap.Tooltip(tooltipTriggerEl);
        //     });
        // });

        $('#airlineDataTable').on('draw.dt', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll(
                '[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        // By Flight


        function loadFlightReport(formData) {
            // $('a[href="#By-Flight"]').on('shown.bs.tab', function () {

            if ($.fn.DataTable.isDataTable('#flightDataTable')) {
                $('#flightDataTable').DataTable()
                    .destroy(); // Destroy previous instance if it exists
            }


            var flighttable = $('#flightDataTable').DataTable({
                serverSide: false,
                processing: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#flightDataTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                info: true,
                language: {
                    info: "Showing _START_ to _END_ of _TOTAL_ Flights",
                    infoEmpty: "No Flights Available",
                    infoFiltered: "(filtered from _MAX_ total flights)"
                },
                fixedHeader: true,
                ajax: {
                    url: '/get-flight-data',
                    type: 'GET',
                    data: formData,
                    error: function(xhr, status, error) {
                        console.error('Error fetching flight data:', error);
                    }
                },
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "By-Flight",
                        filename: 'By-Flight_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "By-Flight"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "By-Flight",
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
                columns: [{
                        data: 'no',
                        class: 'text-center'
                    },
                    {
                        data: 'flight',
                        class: 'text-start'
                    },
                    {
                        data: 'planned_hours',
                        class: 'text-center'
                    },
                    {
                        data: 'actual_hours',
                        class: 'text-center'
                    }
                ],
                drawCallback: function(settings) {
                    var table = this.api();
                    table.column(0, {
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }
            });
            // Export to CSV
            $('.exportCsv7').on('click', function() {
                flighttable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel7').on('click', function() {
                flighttable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf7').on('click', function() {
                flighttable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard7').on('click', function() {
                flighttable.button('.buttons-copy').trigger();
            });
        }


        // By Flight Date
        function loadFlightDateReport(formData) {
            // $('a[href="#By-Flight-Date"]').on('shown.bs.tab', function () {
            var byFlightDate;

            if ($.fn.DataTable.isDataTable('#byFlightDateTable')) {
                $('#byFlightDateTable').DataTable()
                    .destroy(); // Destroy previous instance if it exists
            }

            byFlightDate = $('#byFlightDateTable').DataTable({
                serverSide: false,
                processing: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#byFlightDateTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                info: true,
                language: {
                    info: "Showing _START_ to _END_ of _TOTAL_ Flights",
                    infoEmpty: "No Flights Available",
                    infoFiltered: "(filtered from _MAX_ total flights)"
                },
                fixedHeader: true,
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "By-Flight-Date",
                        filename: 'By-Flight-Date_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "By-Flight-Date"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "By-Flight-Date",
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
                ajax: {
                    url: '/get-flight-by-date', // URL to fetch flight data by date
                    type: 'GET',
                    data: formData,

                    error: function(xhr, status, error) {
                        console.error('Error fetching flight data:', error);
                    }
                },
                columns: [{
                        data: 'no',
                        class: 'text-center'
                    },
                    {
                        data: 'flight_number',
                        class: 'text-start'
                    },
                    {
                        data: 'svc_type',
                        class: 'text-start'
                    },
                    {
                        data: 'sta',
                        class: 'text-start'
                    },
                    {
                        data: 'std',
                        class: 'text-start'
                    },
                    {
                        data: 'ata',
                        class: 'text-start'
                    },
                    {
                        data: 'atd',
                        class: 'text-start'
                    },
                    {
                        data: 'planned_hours',
                        class: 'text-center'
                    },
                    {
                        data: 'actual_hours',
                        class: 'text-center'
                    }
                ],
                drawCallback: function(settings) {
                    var table = this.api();
                    table.column(0, {
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }
            });

            // Export to CSV
            $('.exportCsv8').on('click', function() {
                byFlightDate.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel8').on('click', function() {
                byFlightDate.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf8').on('click', function() {
                byFlightDate.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard8').on('click', function() {
                byFlightDate.button('.buttons-copy').trigger();
            });

            // });
        }


    });
</script>
